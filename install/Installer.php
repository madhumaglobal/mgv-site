<?php

/**
 * First-run installer for MGV Site.
 *
 * Loaded before CodeIgniter boots. A fresh copy has no installed lock and no
 * usable database.php, so the first visit shows this setup wizard.
 */
final class MGVInstaller
{
	const MIN_PHP = '8.2.0';

	/** @var string[] */
	private static $extensions = array('mysqli', 'mbstring', 'json', 'curl', 'openssl', 'gd', 'zip', 'intl');

	public static function needsInstall($root)
	{
		$root = rtrim($root, DIRECTORY_SEPARATOR);

		if (is_file($root.DIRECTORY_SEPARATOR.'writable'.DIRECTORY_SEPARATOR.'installed.lock'))
		{
			return FALSE;
		}

		return ! self::hasConfiguredDatabase($root);
	}

	public static function markInstalledIfConfigured($root)
	{
		$root = rtrim($root, DIRECTORY_SEPARATOR);
		if (is_file($root.DIRECTORY_SEPARATOR.'writable'.DIRECTORY_SEPARATOR.'installed.lock'))
		{
			return;
		}

		if ( ! self::hasConfiguredDatabase($root))
		{
			return;
		}

		self::ensureWritable($root);
		@file_put_contents(
			$root.DIRECTORY_SEPARATOR.'writable'.DIRECTORY_SEPARATOR.'installed.lock',
			'installed_at='.gmdate('c')."\n",
			LOCK_EX
		);
	}

	public static function serve($root)
	{
		$root = rtrim($root, DIRECTORY_SEPARATOR);

		if (session_status() !== PHP_SESSION_ACTIVE)
		{
			session_name('mgv_install');
			session_start();
		}

		$requirements = self::requirements($root);
		$errors = array();
		$old = self::defaults();
		$done = NULL;

		if ((isset($_SERVER['REQUEST_METHOD']) ? $_SERVER['REQUEST_METHOD'] : 'GET') === 'POST')
		{
			$token = (string) (isset($_POST['install_token']) ? $_POST['install_token'] : '');

			if ($token === '' OR ! hash_equals((string) (isset($_SESSION['install_token']) ? $_SESSION['install_token'] : ''), $token))
			{
				$errors['form'] = 'The setup form expired. Please submit it again.';
			}
			elseif (self::failedRequirements($requirements) !== array())
			{
				$errors['form'] = 'Fix the server requirements below before installing.';
			}
			else
			{
				$old = self::submitted();
				$errors = self::validate($old);

				if ($errors === array())
				{
					try
					{
						$done = self::install($root, $old);
					}
					catch (Throwable $e)
					{
						$errors['form'] = $e->getMessage();
					}
				}
			}
		}

		self::render($requirements, $errors, $old, $done);
	}

	/**
	 * @param array<string, string> $input
	 * @return array{site_name: string, admin_username: string, login_url: string}
	 */
	public static function install($root, array $input)
	{
		$root = rtrim($root, DIRECTORY_SEPARATOR);

		if ( ! self::needsInstall($root))
		{
			throw new RuntimeException('MGV Site is already installed.');
		}

		$input = self::normalize($input);
		$errors = self::validate($input);
		if ($errors !== array())
		{
			throw new RuntimeException((string) reset($errors));
		}

		$mysqli = self::connect($input);
		self::assertDatabaseIsEmpty($mysqli);
		self::importSql($mysqli, $root.DIRECTORY_SEPARATOR.'database'.DIRECTORY_SEPARATOR.'install.sql');
		self::applySiteSettings($mysqli, $input);
		$mysqli->close();

		self::writeEnv($root, $input);
		self::writeDatabaseConfig($root, $input);
		self::writeDomainConstant($root, $input);
		self::ensureWritable($root);

		$lock = $root.DIRECTORY_SEPARATOR.'writable'.DIRECTORY_SEPARATOR.'installed.lock';
		if (file_put_contents($lock, 'installed_at='.gmdate('c')."\n", LOCK_EX) === FALSE)
		{
			throw new RuntimeException('The database was created, but the install lock could not be written. Make writable/ writable and run setup again with an empty database.');
		}

		$login = rtrim($input['site_url'], '/').'/admin/login';

		return array(
			'site_name' => $input['site_name'],
			'admin_username' => $input['admin_username'],
			'login_url' => $login,
		);
	}

	public static function requirements($root)
	{
		$root = rtrim($root, DIRECTORY_SEPARATOR);
		self::ensureWritable($root);

		$items = array(array(
			'label' => 'PHP '.self::MIN_PHP.' or newer',
			'ok' => version_compare(PHP_VERSION, self::MIN_PHP, '>='),
			'detail' => 'Current version: '.PHP_VERSION,
		));

		foreach (self::$extensions as $extension)
		{
			$items[] = array(
				'label' => 'PHP extension: '.$extension,
				'ok' => extension_loaded($extension),
				'detail' => extension_loaded($extension) ? 'Loaded' : 'Missing',
			);
		}

		$writable = array(
			$root => 'Site folder (so setup can write .env)',
			$root.'/application/config' => 'application/config/',
			$root.'/application/cache' => 'application/cache/',
			$root.'/application/logs' => 'application/logs/',
			$root.'/uploads' => 'uploads/',
			$root.'/captcha' => 'captcha/',
			$root.'/writable' => 'writable/',
			$root.'/writable/cache' => 'writable/cache/',
			$root.'/writable/logs' => 'writable/logs/',
			$root.'/writable/session' => 'writable/session/',
			$root.'/writable/updates' => 'writable/updates/',
			$root.'/writable/backups' => 'writable/backups/',
		);

		foreach ($writable as $path => $label)
		{
			$items[] = array(
				'label' => $label.' is writable',
				'ok' => is_dir($path) && is_writable($path),
				'detail' => is_dir($path) ? $path : 'Missing directory',
			);
		}

		$items[] = array(
			'label' => 'Installer database file',
			'ok' => is_file($root.'/database/install.sql'),
			'detail' => is_file($root.'/database/install.sql') ? 'Ready' : 'database/install.sql is missing',
		);

		$example = $root.'/application/config/database.php.example';
		$items[] = array(
			'label' => 'Database settings template',
			'ok' => is_file($example),
			'detail' => is_file($example) ? 'Ready' : 'application/config/database.php.example is missing',
		);

		return $items;
	}

	public static function validate(array $input)
	{
		$input = self::normalize($input);
		$errors = array();

		if (preg_match('/^[A-Za-z0-9.-]{1,253}$/', $input['db_host']) !== 1)
		{
			$errors['db_host'] = 'Enter a valid database host.';
		}

		$port = (int) $input['db_port'];
		if ($port < 1 OR $port > 65535)
		{
			$errors['db_port'] = 'Enter a database port from 1 to 65535.';
		}

		if (preg_match('/^[A-Za-z0-9_-]{1,64}$/', $input['db_name']) !== 1)
		{
			$errors['db_name'] = 'Use a database name with letters, numbers, dashes, or underscores.';
		}

		if ($input['db_user'] === '' OR strlen($input['db_user']) > 80 OR preg_match('/[\r\n]/', $input['db_user']) === 1)
		{
			$errors['db_user'] = 'Enter the database username.';
		}

		if (strlen($input['db_pass']) > 200 OR preg_match('/[\r\n]/', $input['db_pass']) === 1)
		{
			$errors['db_pass'] = 'The database password cannot contain line breaks.';
		}

		if (strlen($input['site_name']) < 2 OR mb_strlen($input['site_name']) > 150)
		{
			$errors['site_name'] = 'Enter a site name between 2 and 150 characters.';
		}

		if (filter_var($input['site_url'], FILTER_VALIDATE_URL) === FALSE OR ! preg_match('#\Ahttps?://#i', $input['site_url']) OR strlen($input['site_url']) > 255)
		{
			$errors['site_url'] = 'Enter the full site URL, including http:// or https://.';
		}

		if (preg_match('/^[A-Za-z0-9._-]{3,80}$/', $input['admin_username']) !== 1)
		{
			$errors['admin_username'] = 'Use an administrator username with letters, numbers, dots, dashes, or underscores.';
		}

		if (filter_var($input['admin_email'], FILTER_VALIDATE_EMAIL) === FALSE OR strlen($input['admin_email']) > 100)
		{
			$errors['admin_email'] = 'Enter a valid administrator email of up to 100 characters.';
		}

		if (strlen($input['admin_password']) < 10)
		{
			$errors['admin_password'] = 'Use an administrator password of at least 10 characters.';
		}
		elseif (strlen($input['admin_password']) > 72)
		{
			$errors['admin_password'] = 'Use an administrator password of 72 characters or fewer.';
		}

		if ($input['admin_password'] !== $input['admin_password_confirm'])
		{
			$errors['admin_password_confirm'] = 'The administrator passwords do not match.';
		}

		return $errors;
	}

	public static function detectedSiteUrl()
	{
		$https = ( ! empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
			|| ((isset($_SERVER['HTTP_X_FORWARDED_PROTO']) ? $_SERVER['HTTP_X_FORWARDED_PROTO'] : '') === 'https');
		$host = (string) (isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost');
		$dir = rtrim(str_replace('\\', '/', dirname((string) (isset($_SERVER['SCRIPT_NAME']) ? $_SERVER['SCRIPT_NAME'] : '/'))), '/');

		if (substr($dir, -7) === '/public')
		{
			$dir = substr($dir, 0, -7);
		}

		return ($https ? 'https' : 'http').'://'.$host.($dir === '' ? '/' : $dir.'/');
	}

	private static function defaults()
	{
		return array(
			'db_host' => 'localhost',
			'db_port' => '3306',
			'db_name' => '',
			'db_user' => '',
			'db_pass' => '',
			'site_name' => 'MGV Site',
			'site_url' => self::detectedSiteUrl(),
			'admin_username' => 'admin',
			'admin_email' => '',
			'admin_password' => '',
			'admin_password_confirm' => '',
		);
	}

	private static function submitted()
	{
		$fields = array('db_host', 'db_port', 'db_name', 'db_user', 'db_pass', 'site_name', 'site_url', 'admin_username', 'admin_email', 'admin_password', 'admin_password_confirm');
		$input = array();
		foreach ($fields as $field)
		{
			$value = isset($_POST[$field]) ? $_POST[$field] : '';
			$input[$field] = is_string($value) ? $value : '';
		}

		return self::normalize($input);
	}

	private static function normalize(array $input)
	{
		$fields = array('db_host', 'db_port', 'db_name', 'db_user', 'db_pass', 'site_name', 'site_url', 'admin_username', 'admin_email', 'admin_password', 'admin_password_confirm');
		$secrets = array('db_pass', 'admin_password', 'admin_password_confirm');
		$normalized = array();
		foreach ($fields as $field)
		{
			$value = isset($input[$field]) && is_string($input[$field]) ? $input[$field] : '';
			$normalized[$field] = in_array($field, $secrets, TRUE) ? $value : trim($value);
		}
		$input = $normalized;
		$input['db_host'] = strtolower($input['db_host']);
		$input['admin_email'] = strtolower($input['admin_email']);

		if ($input['site_url'] !== '' && substr($input['site_url'], -1) !== '/')
		{
			$input['site_url'] .= '/';
		}

		if ($input['db_port'] === '')
		{
			$input['db_port'] = '3306';
		}

		return $input;
	}

	private static function failedRequirements(array $requirements)
	{
		$failed = array();
		foreach ($requirements as $item)
		{
			if (empty($item['ok']))
			{
				$failed[] = $item;
			}
		}

		return $failed;
	}

	private static function hasConfiguredDatabase($root)
	{
		$file = $root.DIRECTORY_SEPARATOR.'application'.DIRECTORY_SEPARATOR.'config'.DIRECTORY_SEPARATOR.'database.php';
		if ( ! is_file($file))
		{
			return FALSE;
		}

		$contents = (string) file_get_contents($file);
		return strpos($contents, 'YOUR_DB_NAME') === FALSE && strpos($contents, 'YOUR_DB_USER') === FALSE;
	}

	private static function ensureWritable($root)
	{
		$dirs = array(
			$root.'/application/cache',
			$root.'/application/logs',
			$root.'/uploads',
			$root.'/captcha',
			$root.'/writable',
			$root.'/writable/cache',
			$root.'/writable/logs',
			$root.'/writable/session',
			$root.'/writable/updates',
			$root.'/writable/backups',
		);

		foreach ($dirs as $path)
		{
			if ( ! is_dir($path))
			{
				@mkdir($path, 0755, TRUE);
			}
		}
	}

	private static function connect(array $input)
	{
		mysqli_report(MYSQLI_REPORT_OFF);
		$mysqli = mysqli_init();
		if ($mysqli === FALSE)
		{
			throw new RuntimeException('PHP could not start a database connection.');
		}

		$mysqli->options(MYSQLI_OPT_CONNECT_TIMEOUT, 5);
		$connected = @$mysqli->real_connect($input['db_host'], $input['db_user'], $input['db_pass'], $input['db_name'], (int) $input['db_port']);
		if ($connected !== TRUE)
		{
			throw new RuntimeException('Could not connect to the database. Check the host, name, username, and password. Create the empty database before continuing.');
		}

		if ( ! $mysqli->set_charset('utf8mb4'))
		{
			$mysqli->close();
			throw new RuntimeException('The database server does not accept the utf8mb4 character set.');
		}
		return $mysqli;
	}

	private static function assertDatabaseIsEmpty($mysqli)
	{
		$result = $mysqli->query('SHOW TABLES');
		if ($result === FALSE)
		{
			throw new RuntimeException('The database could not be inspected.');
		}

		if ($result->num_rows > 0)
		{
			throw new RuntimeException('Create an empty database before setup. This database already has tables.');
		}
	}

	private static function importSql($mysqli, $file)
	{
		if ( ! is_file($file))
		{
			throw new RuntimeException('database/install.sql is missing.');
		}

		$sql = file_get_contents($file);
		if ( ! is_string($sql) || trim($sql) === '')
		{
			throw new RuntimeException('database/install.sql could not be read.');
		}

		if ( ! $mysqli->multi_query($sql))
		{
			throw new RuntimeException('The starter database could not be imported. '.$mysqli->error);
		}

		do
		{
			if ($result = $mysqli->store_result())
			{
				$result->free();
			}
		}
		while ($mysqli->more_results() && $mysqli->next_result());

		if ($mysqli->errno)
		{
			throw new RuntimeException('The starter database could not be imported. '.$mysqli->error);
		}
	}

	private static function applySiteSettings($mysqli, array $input)
	{
		$host = parse_url($input['site_url'], PHP_URL_HOST);
		$domain = is_string($host) ? strtolower($host) : 'localhost';
		$hash = password_hash($input['admin_password'], PASSWORD_BCRYPT);

		self::exec($mysqli, 'UPDATE sites SET title = ?, domain = ?, m_sub_domain = ? WHERE id = 1', 'sss', array($input['site_name'], $domain, ''));
		self::exec($mysqli, "UPDATE settings SET setting_value = ? WHERE setting_key = 'SEO_BASE_URL' AND site_id = 1", 's', array(rtrim($input['site_url'], '/')));
		self::exec(
			$mysqli,
			'UPDATE users SET username = ?, email_id = ?, password = ?, first_name = ?, last_name = ?, display_name = ?, company_name = ? WHERE id = 1',
			'sssssss',
			array($input['admin_username'], $input['admin_email'], $hash, $input['admin_username'], 'Admin', $input['admin_username'], mb_substr($input['site_name'], 0, 100))
		);
	}

	private static function exec($mysqli, $sql, $types, array $values)
	{
		$stmt = $mysqli->prepare($sql);
		if ($stmt === FALSE)
		{
			throw new RuntimeException('Setup could not update the starter data.');
		}

		$bind = array($types);
		foreach ($values as $index => $value)
		{
			$bind[] = &$values[$index];
		}
		call_user_func_array(array($stmt, 'bind_param'), $bind);

		if ( ! $stmt->execute())
		{
			$stmt->close();
			throw new RuntimeException('Setup could not update the starter data.');
		}

		$stmt->close();
	}

	private static function writeDatabaseConfig($root, array $input)
	{
		$example = $root.DIRECTORY_SEPARATOR.'application'.DIRECTORY_SEPARATOR.'config'.DIRECTORY_SEPARATOR.'database.php.example';
		$target = $root.DIRECTORY_SEPARATOR.'application'.DIRECTORY_SEPARATOR.'config'.DIRECTORY_SEPARATOR.'database.php';
		$contents = is_file($example) ? (string) file_get_contents($example) : '';
		if ($contents === '')
		{
			throw new RuntimeException('application/config/database.php.example is missing.');
		}

		$contents = str_replace("'localhost'", self::phpString($input['db_host']), $contents);
		$contents = str_replace("'YOUR_DB_USER'", self::phpString($input['db_user']), $contents);
		$contents = str_replace("'YOUR_DB_PASSWORD'", self::phpString($input['db_pass']), $contents);
		$contents = str_replace("'YOUR_DB_NAME'", self::phpString($input['db_name']), $contents);

		if ($input['db_port'] !== '3306')
		{
			$contents = str_replace(
				"'hostname' => ".self::phpString($input['db_host']).",",
				"'hostname' => ".self::phpString($input['db_host']).",\n\t'port' => ".(int) $input['db_port'].",",
				$contents
			);
		}

		if (file_put_contents($target, $contents, LOCK_EX) === FALSE)
		{
			throw new RuntimeException('application/config/database.php could not be written.');
		}
		@chmod($target, 0640);
	}

	/**
	 * @param array<string, string> $input
	 */
	public static function renderEnv(array $input, $encryption_key, $existing = '')
	{
		$https = strpos(strtolower($input['site_url']), 'https://') === 0;
		$settings = array(
			'CI_ENVIRONMENT' => 'production',
			'MGV_ENCRYPTION_KEY' => $encryption_key,
			'encryption.key' => 'hex2bin:'.$encryption_key,
			'cookie.secure' => $https ? 'true' : 'false',
		);

		$lines = array();
		foreach ($settings as $name => $value)
		{
			$lines[] = $name.' = '.$value;
		}

		foreach (preg_split('/\r\n|\r|\n/', (string) $existing) as $line)
		{
			if (trim($line) === '')
			{
				continue;
			}
			if (preg_match('/^\s*([A-Za-z0-9_.]+)\s*=/', $line, $match) && isset($settings[$match[1]]))
			{
				continue;
			}
			$lines[] = $line;
		}

		return implode("\n", $lines)."\n";
	}

	private static function writeEnv($root, array $input)
	{
		$target = $root.DIRECTORY_SEPARATOR.'.env';
		$existing = is_file($target) ? (string) file_get_contents($target) : '';
		$env = self::renderEnv($input, bin2hex(random_bytes(32)), $existing);

		if (@file_put_contents($target, $env, LOCK_EX) === FALSE)
		{
			throw new RuntimeException('The database was created, but .env could not be written. Make the site folder writable by PHP and run setup again with an empty database.');
		}
		@chmod($target, 0640);
	}

	private static function writeDomainConstant($root, array $input)
	{
		$file = $root.DIRECTORY_SEPARATOR.'application'.DIRECTORY_SEPARATOR.'config'.DIRECTORY_SEPARATOR.'qm_constants.php';
		if ( ! is_file($file) || ! is_writable($file))
		{
			return;
		}

		$host = parse_url($input['site_url'], PHP_URL_HOST);
		if ( ! is_string($host) || $host === '')
		{
			return;
		}

		$contents = (string) file_get_contents($file);
		$updated = preg_replace(
			"/define\\('TOP_LEVEL_WILDCARD_DOMAIN',\\s*'[^']*'\\)/",
			"define('TOP_LEVEL_WILDCARD_DOMAIN', '.".addslashes($host)."')",
			$contents,
			1
		);

		if (is_string($updated))
		{
			file_put_contents($file, $updated, LOCK_EX);
		}
	}

	private static function phpString($value)
	{
		return "'".str_replace(array('\\', "'"), array('\\\\', "\\'"), $value)."'";
	}

	private static function render($requirements, $errors, $old, $done)
	{
		$_SESSION['install_token'] = bin2hex(random_bytes(16));

		if ( ! headers_sent())
		{
			header('Cache-Control: no-store, no-cache, must-revalidate');
			header('X-Frame-Options: DENY');
			header('X-Content-Type-Options: nosniff');
			header('Referrer-Policy: same-origin');
			header("Content-Security-Policy: default-src 'self'; style-src 'unsafe-inline'; img-src 'self' data:; form-action 'self'; frame-ancestors 'none'; base-uri 'self'");
		}

		$token = $_SESSION['install_token'];
		$blocked = self::failedRequirements($requirements) !== array();
		if ( ! defined('MGV_INSTALL_PAGE'))
		{
			define('MGV_INSTALL_PAGE', TRUE);
		}

		require __DIR__.DIRECTORY_SEPARATOR.'page.php';
	}
}
