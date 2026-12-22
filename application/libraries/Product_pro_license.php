<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Site-level Pro license. The free MGV Site core stays available either way.
 */
class Product_pro_license
{
	const CACHE_SECONDS = 86400;
	const GRACE_SECONDS = 604800;

	private $CI;
	private $store_path;

	public function __construct()
	{
		$this->CI =& get_instance();
		$this->CI->load->library(array('product_pro_exception', 'product_pro_client', 'encryption'));
		$this->store_path = dirname(APPPATH).DIRECTORY_SEPARATOR.'writable'.DIRECTORY_SEPARATOR.'updates'.DIRECTORY_SEPARATOR.'pro_license.json';
	}

	public function is_pro()
	{
		if ( ! $this->has_key())
		{
			return FALSE;
		}

		$this->refresh_if_stale();
		$data = $this->read();

		if ((isset($data['status']) ? $data['status'] : '') !== 'valid')
		{
			return FALSE;
		}

		$expires = isset($data['expires_at']) ? $data['expires_at'] : '';
		if ($expires !== '' && strtotime($expires) !== FALSE && strtotime($expires) < time())
		{
			return FALSE;
		}

		return $this->has_key();
	}

	public function prefix()
	{
		$data = $this->read();
		return isset($data['prefix']) ? (string) $data['prefix'] : '';
	}

	public function expires_at()
	{
		$data = $this->read();
		$expires = isset($data['expires_at']) ? $data['expires_at'] : '';
		return $expires !== '' ? $expires : NULL;
	}

	public function can_encrypt()
	{
		return (string) config_item('encryption_key') !== '';
	}

	public function activate($license_key, $site_url)
	{
		$license_key = trim((string) $license_key);
		if ($license_key === '')
		{
			throw new Product_pro_exception('Enter the Pro license key from your Madhuma Global account.');
		}

		if ( ! $this->can_encrypt())
		{
			throw new Product_pro_exception('Set an encryption key before storing a license key.');
		}

		$result = $this->CI->product_pro_client->validate($license_key, $site_url);
		if (empty($result['valid']))
		{
			throw new Product_pro_exception('That Pro license is not valid for MGV Site.');
		}

		$this->write(array(
			'license_key' => $this->CI->encryption->encrypt($license_key),
			'status' => 'valid',
			'expires_at' => isset($result['expires_at']) ? $result['expires_at'] : '',
			'checked_at' => (string) time(),
			'prefix' => substr($license_key, 0, 12),
		));
	}

	public function clear()
	{
		if (is_file($this->store_path))
		{
			@unlink($this->store_path);
		}
	}

	private function has_key()
	{
		return $this->plain_key() !== '';
	}

	private function plain_key()
	{
		$data = $this->read();
		$stored = isset($data['license_key']) ? $data['license_key'] : '';
		if ($stored === '' || ! $this->can_encrypt())
		{
			return '';
		}

		$plain = $this->CI->encryption->decrypt($stored);
		return is_string($plain) ? $plain : '';
	}

	private function refresh_if_stale()
	{
		$data = $this->read();
		$checked = (int) (isset($data['checked_at']) ? $data['checked_at'] : 0);
		if ($checked > 0 && (time() - $checked) < self::CACHE_SECONDS)
		{
			return;
		}

		$key = $this->plain_key();
		if ($key === '')
		{
			return;
		}

		try
		{
			$result = $this->CI->product_pro_client->validate($key, site_url());
			$data['status'] = ! empty($result['valid']) ? 'valid' : 'invalid';
			$data['expires_at'] = isset($result['expires_at']) ? $result['expires_at'] : '';
			$data['checked_at'] = (string) time();
			$this->write($data);
		}
		catch (Product_pro_exception $e)
		{
			if ($checked > 0 && (time() - $checked) > self::GRACE_SECONDS)
			{
				$data['status'] = 'invalid';
				$this->write($data);
			}
		}
	}

	private function read()
	{
		if ( ! is_file($this->store_path))
		{
			return array();
		}

		$decoded = json_decode((string) file_get_contents($this->store_path), TRUE);
		return is_array($decoded) ? $decoded : array();
	}

	private function write(array $data)
	{
		$directory = dirname($this->store_path);
		if ( ! is_dir($directory) && ! mkdir($directory, 0750, TRUE) && ! is_dir($directory))
		{
			throw new Product_pro_exception('The Pro license could not be saved on this server.');
		}

		file_put_contents($this->store_path, json_encode($data, JSON_UNESCAPED_SLASHES), LOCK_EX);
	}
}
