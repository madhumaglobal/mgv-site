<?php
/**
 * Single-site public URLs.
 *
 * Controllers and routes still use the legacy internal paths.
 * Incoming requests are rewritten before routing, and generated links
 * are published without the language, qm, site, and subdomain prefixes.
 */

function mgv_url_state($refresh = FALSE)
{
	static $state = NULL;
	if ($state !== NULL && $refresh === FALSE)
	{
		return $state;
	}

	$state = array(
		'ready' => FALSE,
		'lang' => 'inter',
		'subdomain' => 'qm',
		'site_id' => 0,
		'cms_segments' => array(),
	);

	$root = defined('APPPATH') ? dirname(APPPATH) : dirname(dirname(__DIR__));
	$db_file = $root.DIRECTORY_SEPARATOR.'application'.DIRECTORY_SEPARATOR.'config'.DIRECTORY_SEPARATOR.'database.php';
	if ( ! is_file($db_file))
	{
		return $state;
	}

	$db_source = file_get_contents($db_file);
	$read_db = function ($key) use ($db_source) {
		if (preg_match("/'".$key."'\\s*=>\\s*'((?:\\\\'|[^'])*)'/", $db_source, $match))
		{
			return stripcslashes($match[1]);
		}
		return '';
	};
	$hostname = $read_db('hostname');
	$username = $read_db('username');
	$password = $read_db('password');
	$database = $read_db('database');
	if ($database === '' || $username === '')
	{
		return $state;
	}

	$port = preg_match("/'port'\\s*=>\\s*'?(\\d+)'?/", $db_source, $port_match) ? (int) $port_match[1] : NULL;

	$mysqli = @new mysqli(
		$hostname !== '' ? $hostname : 'localhost',
		$username,
		$password,
		$database,
		$port
	);
	if ($mysqli->connect_errno)
	{
		return $state;
	}

	$site = $mysqli->query("SELECT id, m_sub_domain FROM sites WHERE main_site = '1' ORDER BY id ASC LIMIT 1");
	if ($site && ($row = $site->fetch_assoc()))
	{
		$state['site_id'] = (int) $row['id'];
		if ( ! empty($row['m_sub_domain']))
		{
			$state['subdomain'] = $row['m_sub_domain'];
		}
	}

	$cms = array(
		'comments', 'media', 'images', 'image', 'files', 'file', 'docs', 'doc',
		'videos', 'video', 'gallery', 'gallery-image', 'menus', 'menu',
		'menu-item', 'menu-items', 'content-types', 'content-type',
		'taxonomy', 'taxonomy-list', 'redirect-manager', 'redirect-url',
		'template', 'theme-menus', 'view-edit-menu',
		'view-edit-menu-get-method', 'create-combine-css',
		'create-cart-page-data', 'create-checkout-page-data', 'create-watchlist-page-data',
	);

	$types = $mysqli->query('SELECT content_type_key FROM content_types');
	if ($types)
	{
		while ($type = $types->fetch_assoc())
		{
			if ( ! empty($type['content_type_key']))
			{
				$cms[] = strtolower($type['content_type_key']);
			}
		}
	}

	$mysqli->close();
	$state['cms_segments'] = array_values(array_unique($cms));
	$state['ready'] = TRUE;
	return $state;
}

function mgv_qmcore_segments()
{
	return array(
		'applications', 'application',
		'data-updater', 'color-scheme', 'language', 'country',
		'email-configration', 'site-edit', 'translation-updates',
		'run-translation-updates', 'processing-update-dataupdater',
	);
}

function mgv_base_path()
{
	$script = isset($_SERVER['SCRIPT_NAME']) ? str_replace('\\', '/', $_SERVER['SCRIPT_NAME']) : '/index.php';
	$dir = str_replace('\\', '/', dirname($script));
	if ($dir === '/' || $dir === '.' || $dir === '\\')
	{
		return '';
	}
	return rtrim($dir, '/');
}

function mgv_request_parts()
{
	$raw = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '/';
	$path = parse_url($raw, PHP_URL_PATH);
	if ($path === NULL || $path === FALSE || $path === '')
	{
		$path = '/';
	}
	$path = rawurldecode($path);
	$query = parse_url($raw, PHP_URL_QUERY);

	$base = mgv_base_path();
	if ($base !== '' && strpos($path, $base) === 0)
	{
		$path = substr($path, strlen($base));
		if ($path === '' || $path === FALSE)
		{
			$path = '/';
		}
	}

	if (strpos($path, '/index.php') === 0)
	{
		$path = substr($path, strlen('/index.php'));
		if ($path === '' || $path === FALSE)
		{
			$path = '/';
		}
	}

	$path = '/'.trim($path, '/');
	if ($path !== '/')
	{
		$path = rtrim($path, '/');
	}

	return array($path, $query);
}

function mgv_is_lang_prefix($segment)
{
	$segment = strtolower($segment);
	if ($segment === 'inter')
	{
		return TRUE;
	}

	$reserved = array('qm', 'admin', 'auth', 'page', 'cart', 'user', 'cms');
	if (in_array($segment, $reserved, TRUE))
	{
		return FALSE;
	}

	return (bool) preg_match('/^[a-z]{2}(-[a-z]{2})?$/', $segment);
}

function mgv_strip_lang($path)
{
	$trimmed = trim($path, '/');
	if ($trimmed === '')
	{
		return array('', '');
	}
	$parts = explode('/', $trimmed);
	if (mgv_is_lang_prefix($parts[0]))
	{
		$lang = array_shift($parts);
		return array($lang, implode('/', $parts));
	}
	return array('', $trimmed);
}

function mgv_legacy_admin_path($path)
{
	list($lang, $rest) = mgv_strip_lang($path);
	if ($rest === 'auth' || strpos($rest, 'auth/') === 0)
	{
		return TRUE;
	}
	if ($rest === 'analytics/admin/logout' || strpos($rest, 'analytics/admin/logout') === 0)
	{
		return TRUE;
	}
	if ($rest === 'qm' || strpos($rest, 'qm/') === 0)
	{
		return TRUE;
	}
	if ($path === '/auth' || strpos($path, '/auth/') === 0)
	{
		return TRUE;
	}
	return FALSE;
}

function mgv_public_admin_rest($rest)
{
	$rest = trim($rest, '/');
	if ($rest === '' || $rest === 'dashboard')
	{
		return '';
	}
	if (strpos($rest, 'cms/') === 0)
	{
		$rest = substr($rest, 4);
	}
	elseif ($rest === 'cms')
	{
		$rest = '';
	}

	if ($rest === 'qmforms' || strpos($rest, 'qmforms/') === 0)
	{
		$rest = 'contact'.substr($rest, strlen('qmforms'));
	}
	elseif ($rest === 'qmcore/applications' || strpos($rest, 'qmcore/applications/') === 0)
	{
		$rest = 'applications'.substr($rest, strlen('qmcore/applications'));
	}
	elseif ($rest === 'qmcore/application' || strpos($rest, 'qmcore/application/') === 0)
	{
		$rest = 'application'.substr($rest, strlen('qmcore/application'));
	}

	return $rest;
}

function mgv_internal_admin_rest($rest)
{
	$state = mgv_url_state();
	$rest = trim($rest, '/');
	if ($rest === '' || $rest === 'dashboard')
	{
		return 'dashboard';
	}

	$parts = explode('/', $rest);
	$first = strtolower($parts[0]);

	if ($first === 'cms')
	{
		return $rest;
	}
	if ($first === 'contact' || $first === 'forms')
	{
		$parts[0] = 'qmforms';
		return implode('/', $parts);
	}
	if ($first === 'applications' || $first === 'application')
	{
		return 'qmcore/'.$rest;
	}
	if ($first === 'qmcore' || $first === 'qmforms')
	{
		return $rest;
	}
	if (in_array($first, $state['cms_segments'], TRUE))
	{
		return 'cms/'.$rest;
	}
	if (in_array($first, mgv_qmcore_segments(), TRUE) || strpos($first, 'update-') === 0 || strpos($first, 'update_') === 0)
	{
		return 'qmcore/'.$rest;
	}

	return $rest;
}

function mgv_to_public_path($path)
{
	$state = mgv_url_state();
	$path = '/'.trim($path, '/');
	if ($path === '/')
	{
		return '/';
	}

	list($lang, $rest) = mgv_strip_lang($path);
	if ($rest === '' && $lang !== '')
	{
		return '/';
	}

	if ($rest === 'auth' || $rest === 'auth/login')
	{
		return '/admin/login';
	}
	if ($rest === 'auth/refreshcaptcha')
	{
		return '/admin/login/captcha';
	}
	if ($rest === 'analytics/admin/logout')
	{
		return '/admin/logout';
	}
	if ($path === '/auth' || $path === '/auth/login')
	{
		return '/admin/login';
	}

	if ($rest === 'qm/sites' || strpos($rest, 'qm/sites/') === 0 || $rest === 'qm/site/add' || strpos($rest, 'qm/domain') === 0)
	{
		return '/admin';
	}

	$sub = preg_quote($state['subdomain'], '/');
	if (preg_match('#^qm/site/'.$sub.'(?:/(.*))?$#', $rest, $match))
	{
		$public_rest = mgv_public_admin_rest(isset($match[1]) ? $match[1] : '');
		return $public_rest === '' ? '/admin' : '/admin/'.$public_rest;
	}
	if (preg_match('#^qm/site/[^/]+(?:/(.*))?$#', $rest, $match))
	{
		$public_rest = mgv_public_admin_rest(isset($match[1]) ? $match[1] : '');
		return $public_rest === '' ? '/admin' : '/admin/'.$public_rest;
	}

	if (strpos($rest, 'qm/') === 0)
	{
		return '/admin/'.substr($rest, 3);
	}

	if ($lang === 'inter')
	{
		return $rest === '' ? '/' : '/'.$rest;
	}

	return $path;
}

function mgv_to_internal_path($path)
{
	$state = mgv_url_state();
	$path = '/'.trim($path, '/');
	$lang = $state['lang'];
	$sub = $state['subdomain'];

	if ($path === '/admin/login' || $path === '/admin/login/')
	{
		return '/'.$lang.'/auth';
	}
	if ($path === '/admin/login/captcha')
	{
		return '/'.$lang.'/auth/refreshcaptcha';
	}
	if ($path === '/admin/logout')
	{
		return '/'.$lang.'/analytics/admin/logout';
	}
	if ($path === '/admin' || strpos($path, '/admin/') === 0)
	{
		$rest = ($path === '/admin') ? '' : substr($path, strlen('/admin/'));
		if ($rest === 'companies' || strpos($rest, 'companies/') === 0 || $rest === 'company' || strpos($rest, 'company/') === 0)
		{
			return '/'.$lang.'/qm/'.$rest;
		}
		$internal_rest = mgv_internal_admin_rest($rest);
		return '/'.$lang.'/qm/site/'.$sub.'/'.$internal_rest;
	}

	if (mgv_legacy_admin_path($path))
	{
		list($prefix, $rest) = mgv_strip_lang($path);
		if ($rest === 'auth' || $rest === 'auth/login' || $path === '/auth')
		{
			return '/'.$lang.'/auth';
		}
		if ($rest === 'auth/refreshcaptcha')
		{
			return '/'.$lang.'/auth/refreshcaptcha';
		}
		if ($prefix === '')
		{
			return '/'.$lang.'/'.$rest;
		}
	}

	return $path;
}

function mgv_publicize_url($url)
{
	if ($url === NULL || $url === '')
	{
		return $url;
	}

	$state = mgv_url_state();
	if (empty($state['ready']))
	{
		return $url;
	}

	$parts = parse_url($url);
	if ($parts === FALSE)
	{
		return $url;
	}

	$path = isset($parts['path']) ? $parts['path'] : '';
	$query = isset($parts['query']) ? $parts['query'] : '';
	$fragment = isset($parts['fragment']) ? $parts['fragment'] : '';

	if ($path === '' && empty($parts['scheme']) && empty($parts['host']))
	{
		$path = $url;
		$query = '';
		if (strpos($url, '?') !== FALSE)
		{
			list($path, $query) = explode('?', $url, 2);
		}
	}

	$base = mgv_base_path();
	$relative = $path;
	if ($base !== '' && strpos($relative, $base) === 0)
	{
		$relative = substr($relative, strlen($base));
	}
	if ($relative === '' || $relative === FALSE)
	{
		$relative = '/';
	}

	$public = mgv_to_public_path($relative);
	if ($public === $relative || ($public === '/'.trim($relative, '/') && $relative !== '/'))
	{
		// Still publish when only a trailing slash or language prefix changed.
	}

	$new_path = ($base !== '' ? $base : '').($public === '/' ? '/' : $public);
	if ( ! empty($parts['scheme']) || ! empty($parts['host']))
	{
		$rebuilt = '';
		if ( ! empty($parts['scheme']))
		{
			$rebuilt .= $parts['scheme'].'://';
		}
		if ( ! empty($parts['host']))
		{
			$rebuilt .= $parts['host'];
		}
		if ( ! empty($parts['port']))
		{
			$rebuilt .= ':'.$parts['port'];
		}
		$rebuilt .= $new_path;
	}
	else
	{
		$rebuilt = ltrim($new_path, '/');
		if (isset($url[0]) && $url[0] === '/')
		{
			$rebuilt = $new_path;
		}
	}

	if ($query !== '' && $query !== NULL)
	{
		$rebuilt .= '?'.$query;
	}
	if ($fragment !== '' && $fragment !== NULL)
	{
		$rebuilt .= '#'.$fragment;
	}

	return $rebuilt;
}

function mgv_publicize_text($text)
{
	$state = mgv_url_state();
	if ($text === '' || $text === NULL || empty($state['ready']))
	{
		return $text;
	}

	$sub = preg_quote($state['subdomain'], '/');
	$patterns = array(
		'#/(?:inter|[a-z]{2}(?:-[a-z]{2})?)/qm/site/'.$sub.'/(cms/)?#i' => '/admin/',
		'#/(?:inter|[a-z]{2}(?:-[a-z]{2})?)/qm/site/'.$sub.'(?=["\'\s?\#]|$)#i' => '/admin',
		'#/qm/site/'.$sub.'/(cms/)?#i' => '/admin/',
		'#/(?:inter|[a-z]{2}(?:-[a-z]{2})?)/qm/sites(?=["\'\s?\#/]|$)#i' => '/admin',
		'#/(?:inter|[a-z]{2}(?:-[a-z]{2})?)/auth/refreshcaptcha#i' => '/admin/login/captcha',
		'#/(?:inter|[a-z]{2}(?:-[a-z]{2})?)/auth(?=["\'\s?\#/]|$)#i' => '/admin/login',
		'#/(?:inter|[a-z]{2}(?:-[a-z]{2})?)/analytics/admin/logout#i' => '/admin/logout',
		'#/analytics/admin/logout#i' => '/admin/logout',
	);

	foreach ($patterns as $pattern => $replacement)
	{
		$text = preg_replace($pattern, $replacement, $text);
	}

	$text = preg_replace('#/admin/qmforms#', '/admin/contact', $text);
	$text = preg_replace('#/admin/forms(?=["\'\s?\#/]|$)#', '/admin/contact', $text);
	$text = preg_replace('#/admin/qmcore/applications#', '/admin/applications', $text);
	$text = preg_replace('#/admin/qmcore/application/#', '/admin/application/', $text);
	$text = preg_replace('#/admin/dashboard(?=["\'\s?\#/]|$)#', '/admin', $text);

	return $text;
}

function mgv_visit_site_url($site_id = 0)
{
	$path = '/';
	if ( ! empty($site_id) && function_exists('geturlLanguage') && function_exists('get_lang'))
	{
		$path = (( ! empty(get_lang()) && get_lang() == 'inter') ? '/' : geturlLanguage($site_id));
		if ($path === '' || $path === NULL)
		{
			$path = '/';
		}
	}

	return mgv_absolute_url($path);
}

function mgv_absolute_url($path, $query = NULL)
{
	$https = ( ! empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
	$host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost';
	$base = mgv_base_path();
	$url = ($https ? 'https://' : 'http://').$host.$base.$path;
	if ($query !== NULL && $query !== '')
	{
		$url .= '?'.$query;
	}
	return $url;
}

function mgv_apply_request_uri($path, $query = NULL)
{
	$base = mgv_base_path();
	$uri = $base.$path;
	if ($query !== NULL && $query !== '')
	{
		$uri .= '?'.$query;
	}
	$_SERVER['REQUEST_URI'] = $uri;
	if (isset($_SERVER['PATH_INFO']))
	{
		$_SERVER['PATH_INFO'] = $path;
	}
}

function mgv_rewrite_incoming_request()
{
	if ( ! empty($_SERVER['MGV_REWRITE_DONE']))
	{
		return;
	}

	$state = mgv_url_state();
	if (empty($state['ready']))
	{
		return;
	}

	$_SERVER['MGV_REWRITE_DONE'] = '1';

	list($path, $query) = mgv_request_parts();
	$_SERVER['MGV_PUBLIC_URI'] = $path.($query ? '?'.$query : '');

	$method = isset($_SERVER['REQUEST_METHOD']) ? strtoupper($_SERVER['REQUEST_METHOD']) : 'GET';

	if ($path === '/inter' || $path === '/')
	{
		if ($path === '/inter' && ($method === 'GET' || $method === 'HEAD'))
		{
			header('Location: '.mgv_absolute_url('/', $query), TRUE, 301);
			exit;
		}
		return;
	}

	$is_admin_public = ($path === '/admin' || strpos($path, '/admin/') === 0);
	$is_legacy = mgv_legacy_admin_path($path);

	if ( ! $is_admin_public && ! $is_legacy)
	{
		if ($method === 'GET' || $method === 'HEAD')
		{
			$public = mgv_to_public_path($path);
			if ($public !== $path && strpos($path, '/inter/') === 0)
			{
				header('Location: '.mgv_absolute_url($public, $query), TRUE, 301);
				exit;
			}
		}
		return;
	}

	if ($is_legacy && ($method === 'GET' || $method === 'HEAD'))
	{
		$public = mgv_to_public_path($path);
		if ($public !== $path)
		{
			header('Location: '.mgv_absolute_url($public, $query), TRUE, 301);
			exit;
		}
	}

	$internal = $is_admin_public ? mgv_to_internal_path($path) : mgv_to_internal_path($path);
	if ($is_legacy && ! $is_admin_public)
	{
		list($prefix, $rest) = mgv_strip_lang($path);
		if ($prefix === '')
		{
			$internal = '/'.$state['lang'].'/'.ltrim($path, '/');
		}
		else
		{
			$internal = $path;
		}

		if ($rest === 'qm/sites' || strpos($rest, 'qm/site/add') === 0 || strpos($rest, 'qm/domain') === 0)
		{
			$internal = '/'.$state['lang'].'/qm/site/'.$state['subdomain'].'/dashboard';
		}
	}

	mgv_apply_request_uri($internal, $query);
}
