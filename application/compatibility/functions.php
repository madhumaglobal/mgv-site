<?php

defined('BASEPATH') OR exit('No direct script access allowed');

defined('EXT') OR define('EXT', '.php');
defined('CI_VERSION') OR define('CI_VERSION', '4.7.7');

if (is_file(APPPATH.'config/constants.php'))
{
	require_once APPPATH.'config/constants.php';
}

if ( ! function_exists('get_instance'))
{
	function &get_instance()
	{
		return CI_Controller::get_instance();
	}
}

if ( ! function_exists('log_message'))
{
	function log_message($level, $message, array $context = array())
	{
		$level = strtoupper((string) $level);
		$line = date('Y-m-d H:i:s').' --> '.$level.' --> '.$message.PHP_EOL;
		$file = APPPATH.'logs/log-'.date('Y-m-d').'.php';
		if (is_dir(APPPATH.'logs') && is_really_writable_compat(APPPATH.'logs'))
		{
			@file_put_contents($file, $line, FILE_APPEND);
		}
	}
}

if ( ! function_exists('is_really_writable_compat'))
{
	function is_really_writable_compat($path)
	{
		return is_dir($path) ? is_writable($path) : is_writable(dirname($path));
	}
}

if ( ! function_exists('show_error'))
{
	function show_error($message, $status_code = 500, $heading = 'An Error Was Encountered')
	{
		if ( ! headers_sent())
		{
			http_response_code((int) $status_code);
		}
		echo '<h1>'.htmlspecialchars((string) $heading).'</h1>';
		echo '<p>'.(is_array($message) ? implode('<br>', $message) : $message).'</p>';
		exit(1);
	}
}

if ( ! function_exists('show_404'))
{
	function show_404($page = '', $log_error = TRUE)
	{
		if ($log_error)
		{
			log_message('error', '404 Page Not Found: '.$page);
		}
		if ( ! headers_sent())
		{
			http_response_code(404);
		}
		echo '<h1>404 Page Not Found</h1>';
		echo '<p>The page you requested was not found.</p>';
		exit(4);
	}
}

if ( ! function_exists('config_item'))
{
	function config_item($item)
	{
		$CI =& get_instance();
		return $CI->config->item($item);
	}
}

if ( ! function_exists('set_status_header'))
{
	function set_status_header($code = 200, $text = '')
	{
		if ( ! headers_sent())
		{
			http_response_code((int) $code);
		}
	}
}

if ( ! function_exists('site_url'))
{
	function site_url($uri = '', $protocol = NULL)
	{
		return get_instance()->config->site_url($uri, $protocol);
	}
}

if ( ! function_exists('base_url'))
{
	function base_url($uri = '', $protocol = NULL)
	{
		return get_instance()->config->base_url($uri, $protocol);
	}
}

if ( ! function_exists('current_url'))
{
	function current_url($language = '')
	{
		$CI =& get_instance();
		if ($language == '')
		{
			return $CI->config->site_url($CI->uri->uri_string());
		}
		return $CI->config->i18n_url($CI->uri->uri_string(), $language);
	}
}

if ( ! function_exists('redirect'))
{
	function redirect($uri = '', $method = 'auto', $code = NULL)
	{
		if ( ! preg_match('#^(\w+:)?//#i', (string) $uri))
		{
			$uri = site_url($uri);
		}
		if (empty($code) OR ! is_numeric($code))
		{
			$code = 302;
		}
		header('Location: '.$uri, TRUE, (int) $code);
		exit;
	}
}

if (is_file(APPPATH.'helpers/MY_language_helper.php'))
{
	require_once APPPATH.'helpers/MY_language_helper.php';
}

if ( ! function_exists('remove_invisible_characters'))
{
	function remove_invisible_characters($str, $url_encoded = TRUE)
	{
		$non_displayables = array();
		if ($url_encoded)
		{
			$non_displayables[] = '/%0[0-8bcef]/i';
			$non_displayables[] = '/%1[0-9a-f]/i';
		}
		$non_displayables[] = '/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]+/S';
		do
		{
			$str = preg_replace($non_displayables, '', (string) $str, -1, $count);
		}
		while ($count);
		return $str;
	}
}

if ( ! function_exists('html_escape'))
{
	function html_escape($var, $double_encode = TRUE)
	{
		if (empty($var))
		{
			return $var;
		}
		if (is_array($var))
		{
			foreach (array_keys($var) as $key)
			{
				$var[$key] = html_escape($var[$key], $double_encode);
			}
			return $var;
		}
		return htmlspecialchars((string) $var, ENT_QUOTES, 'UTF-8', $double_encode);
	}
}

if ( ! function_exists('is_php'))
{
	function is_php($version)
	{
		static $_is_php;
		$version = (string) $version;
		if ( ! isset($_is_php[$version]))
		{
			$_is_php[$version] = version_compare(PHP_VERSION, $version, '>=');
		}
		return $_is_php[$version];
	}
}

if ( ! function_exists('is_really_writable'))
{
	function is_really_writable($file)
	{
		if (DIRECTORY_SEPARATOR === '/' && (is_php('5.4') OR ! ini_get('safe_mode')))
		{
			return is_writable($file);
		}
		if (is_dir($file))
		{
			$file = rtrim($file, '/').'/'.md5(mt_rand());
			if (($fp = @fopen($file, 'ab')) === FALSE)
			{
				return FALSE;
			}
			fclose($fp);
			@chmod($file, 0777);
			@unlink($file);
			return TRUE;
		}
		if ( ! is_file($file) OR ($fp = @fopen($file, 'ab')) === FALSE)
		{
			return FALSE;
		}
		fclose($fp);
		return TRUE;
	}
}

if ( ! function_exists('get_mimes'))
{
	function &get_mimes()
	{
		static $_mimes;
		if (empty($_mimes))
		{
			$_mimes = file_exists(APPPATH.'config/mimes.php')
				? include APPPATH.'config/mimes.php'
				: array();
			if (defined('ENVIRONMENT') && file_exists(APPPATH.'config/'.ENVIRONMENT.'/mimes.php'))
			{
				$_mimes = array_merge($_mimes, include APPPATH.'config/'.ENVIRONMENT.'/mimes.php');
			}
		}
		return $_mimes;
	}
}

if ( ! function_exists('is_https'))
{
	function is_https()
	{
		if ( ! empty($_SERVER['HTTPS']) && strtolower($_SERVER['HTTPS']) !== 'off')
		{
			return TRUE;
		}
		if (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower($_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https')
		{
			return TRUE;
		}
		if ( ! empty($_SERVER['HTTP_FRONT_END_HTTPS']) && strtolower($_SERVER['HTTP_FRONT_END_HTTPS']) !== 'off')
		{
			return TRUE;
		}
		return FALSE;
	}
}

if ( ! function_exists('is_cli'))
{
	function is_cli()
	{
		return (PHP_SAPI === 'cli' OR defined('STDIN'));
	}
}

if ( ! function_exists('_stringify_attributes'))
{
	function _stringify_attributes($attributes, $js = FALSE)
	{
		$atts = NULL;
		if (empty($attributes))
		{
			return $atts;
		}
		if (is_string($attributes))
		{
			return ' '.$attributes;
		}
		$attributes = (array) $attributes;
		foreach ($attributes as $key => $val)
		{
			$atts .= ($js) ? $key.'='.$val.',' : ' '.$key.'="'.$val.'"';
		}
		return rtrim($atts, ',');
	}
}

if ( ! function_exists('function_usable'))
{
	function function_usable($function_name)
	{
		return function_exists($function_name);
	}
}
