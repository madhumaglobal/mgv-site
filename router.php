<?php
/**
 * Router for PHP's built-in server.
 * Usage: php -S 127.0.0.1:8090 router.php
 */
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$file = __DIR__ . $uri;

if (strpos($uri, '..') !== FALSE
	|| preg_match('#^/(?:app|application|database|install|scripts|tests|translations|vendor|writable)(?:/|$)#i', $uri)
	|| preg_match('#^/(?:\.env(?:\..*)?|\.gitignore|\.htaccess|composer\.(?:json|lock)|spark|router\.php|README\.md|INSTALL\.md|LICENSE)$#i', $uri))
{
	http_response_code(403);
	echo 'Forbidden';
	return TRUE;
}

if ($uri !== '/' && file_exists($file) && !is_dir($file)) {
    return false;
}

$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['PHP_SELF'] = '/index.php';
require __DIR__ . '/index.php';
