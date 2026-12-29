<?php
/**
 * Framework-free checks for the installer and the helpers it depends on.
 *   php tests/install.php
 */
define('BASEPATH', __DIR__);
$root = dirname(__DIR__);
require $root.'/install/Installer.php';
require $root.'/application/helpers/auth_helper.php';
require $root.'/application/helpers/database_connection_helper.php';

$pass = 0;
$fail = 0;
function check($name, $got, $want)
{
	global $pass, $fail;
	if ($got === $want)
	{
		$pass++;
		echo "  ok   $name\n";
	}
	else
	{
		$fail++;
		echo "  FAIL $name\n       got:  ".var_export($got, TRUE)."\n       want: ".var_export($want, TRUE)."\n";
	}
}

$input = array(
	'db_host' => 'localhost',
	'db_port' => '3306',
	'db_name' => 'mgv_site',
	'db_user' => 'root',
	'db_pass' => '',
	'site_name' => 'Example',
	'site_url' => 'https://www.example.com/',
	'admin_username' => 'admin',
	'admin_email' => 'admin@example.com',
	'admin_password' => 'correct-horse',
	'admin_password_confirm' => 'correct-horse',
);

echo "Validation\n";
check('valid input', MGVInstaller::validate($input), array());
check('short password', isset(MGVInstaller::validate(array_merge($input, array('admin_password' => '12345678', 'admin_password_confirm' => '12345678')))['admin_password']), TRUE);
check('long email', isset(MGVInstaller::validate(array_merge($input, array('admin_email' => str_repeat('a', 60).'@'.str_repeat('b', 50).'.com')))['admin_email']), TRUE);
check('long url', isset(MGVInstaller::validate(array_merge($input, array('site_url' => 'https://example.com/'.str_repeat('a', 250))))['site_url']), TRUE);
check('missing fields', isset(MGVInstaller::validate(array())['db_name']), TRUE);

echo "Environment\n";
$key = str_repeat('ab', 32);
$env = MGVInstaller::renderEnv($input, $key, "CI_ENVIRONMENT = development\nMGONE_API_URL = https://example.test/api/v1\n");
check('production', strpos($env, 'CI_ENVIRONMENT = production') !== FALSE && strpos($env, 'development') === FALSE, TRUE);
check('encryption key', strpos($env, 'MGV_ENCRYPTION_KEY = '.$key) !== FALSE, TRUE);
check('secure cookie', strpos($env, 'cookie.secure = true') !== FALSE, TRUE);
check('keeps other settings', strpos($env, 'MGONE_API_URL = https://example.test/api/v1') !== FALSE, TRUE);
$http = MGVInstaller::renderEnv(array_merge($input, array('site_url' => 'http://example.com/')), $key);
check('plain http cookie', strpos($http, 'cookie.secure = false') !== FALSE, TRUE);

echo "Detected URL\n";
$_SERVER['HTTP_HOST'] = 'example.com';
$_SERVER['SCRIPT_NAME'] = '/site/index.php';
$_SERVER['HTTP_X_FORWARDED_PROTO'] = 'https';
check('proxy and subfolder', MGVInstaller::detectedSiteUrl(), 'https://example.com/site/');

echo "Domain redirect\n";
check('www host', mgv_site_redirect_host('www.example.com', 'example.com', 'www.example.com'), NULL);
check('subdomain', mgv_site_redirect_host('blog.example.com', 'example.com', 'blog.example.com'), NULL);
check('custom port', mgv_site_redirect_host('example.com:8080', 'example.com:8080', 'example.com'), NULL);
check('other host', mgv_site_redirect_host('other.com', 'other.com', 'example.com'), 'example.com');
check('www to apex', mgv_site_redirect_host('www.example.com', 'example.com', 'example.com'), NULL);

echo "Passwords\n";
$hash = mgv_hash_password('correct-horse');
check('fits column', strlen($hash) <= 100, TRUE);
check('bcrypt match', mgv_verify_password('correct-horse', $hash), TRUE);
check('bcrypt mismatch', mgv_verify_password('wrong-horse', $hash), FALSE);
$legacy = md5('salt'.'admin123').':salt';
check('legacy match', mgv_verify_password('admin123', $legacy), TRUE);
check('legacy mismatch', mgv_verify_password('nope', $legacy), FALSE);
check('legacy upgrade', mgv_password_needs_upgrade($legacy), TRUE);
check('empty hash', mgv_verify_password('x', ''), FALSE);

echo "Starter database\n";
$sql = (string) file_get_contents($root.'/database/install.sql');
check('portable collation', strpos($sql, 'utf8mb4_0900'), FALSE);

echo "\n$pass passed, $fail failed\n";
exit($fail === 0 ? 0 : 1);
