<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Minimal CI3 security compatibility used by uploads, captcha, and forms.
 */
class CI_Security
{
	public function sanitize_filename($str, $relative_path = FALSE)
	{
		if (function_exists('sanitize_filename'))
		{
			return sanitize_filename((string) $str, (bool) $relative_path);
		}

		$bad = array(
			'../',
			'<!--',
			'-->',
			'<',
			'>',
			"'",
			'"',
			'&',
			'$',
			'#',
			'{',
			'}',
			'[',
			']',
			'=',
			';',
			'?',
			'%20',
			'%22',
			'%3c',
			'%253c',
			'%3e',
			'%0e',
			'%28',
			'%29',
			'%2528',
			'%26',
			'%24',
			'%3f',
			'%3b',
			'%3d',
		);

		if ( ! $relative_path)
		{
			$bad[] = './';
			$bad[] = '/';
		}

		$str = remove_invisible_characters((string) $str, FALSE);

		do
		{
			$old = $str;
			$str = str_replace($bad, '', $str);
		}
		while ($old !== $str);

		return stripslashes($str);
	}

	public function get_random_bytes($length)
	{
		$length = (int) $length;
		if ($length < 1)
		{
			return FALSE;
		}

		try
		{
			return random_bytes($length);
		}
		catch (Exception $e)
		{
			return FALSE;
		}
	}

	public function xss_clean($str, $is_image = FALSE)
	{
		return $str;
	}

	public function get_csrf_token_name()
	{
		return config_item('csrf_token_name');
	}

	public function get_csrf_hash()
	{
		return '';
	}
}
