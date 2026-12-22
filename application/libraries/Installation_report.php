<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Tells Madhuma Global that this MGV Site site is active.
 *
 * The report is optional for running the product. A failed check-in is cached
 * for an hour so a down vendor site does not slow the admin panel. The
 * installation key stays in writable storage, which an update does not replace.
 */
class Installation_report
{
	const CACHE_TTL = 86400;

	const FAILURE_TTL = 3600;

	/** @var callable|null */
	private $sender;

	private $store_path;

	private $reported = FALSE;

	/**
	 * @param array{sender?: callable, store_path?: string} $params
	 */
	public function __construct($params = array())
	{
		$this->sender = isset($params['sender']) && is_callable($params['sender']) ? $params['sender'] : NULL;
		$this->store_path = isset($params['store_path']) && is_string($params['store_path']) && $params['store_path'] !== ''
			? $params['store_path']
			: dirname(APPPATH).DIRECTORY_SEPARATOR.'writable'.DIRECTORY_SEPARATOR.'updates'.DIRECTORY_SEPARATOR.'installation.json';
	}

	public function report()
	{
		if ($this->reported)
		{
			return;
		}

		$this->reported = TRUE;

		if ($this->sender === NULL && ENVIRONMENT === 'testing')
		{
			return;
		}

		if ($this->readCache() !== NULL)
		{
			return;
		}

		$lock = $this->acquireLock();

		try
		{
			if ($this->readCache() !== NULL)
			{
				return;
			}

			$payload = $this->payload();
			$result = $this->sender !== NULL ? call_user_func($this->sender, $payload) : $this->send($payload);

			if ( ! is_array($result))
			{
				$this->writeCache(array('ok' => FALSE), self::FAILURE_TTL);

				return;
			}

			$key = isset($result['installation_key']) ? $result['installation_key'] : NULL;
			if (is_string($key) && $key !== '')
			{
				$this->storeKey($key);
			}

			$this->writeCache(array('ok' => TRUE), self::CACHE_TTL);
		}
		catch (Throwable $e)
		{
			$this->writeCache(array('ok' => FALSE), self::FAILURE_TTL);
		}
		finally
		{
			$this->releaseLock($lock);
		}
	}

	public function forget()
	{
		$file = $this->cacheFile();
		if (is_file($file))
		{
			@unlink($file);
		}
		$this->reported = FALSE;
	}

	/**
	 * @return array<string, mixed>
	 */
	private function payload()
	{
		$base_url = rtrim((string) config_item('base_url'), '/');
		$host = parse_url($base_url, PHP_URL_HOST);

		$payload = array(
			'site_url' => $base_url !== '' ? $base_url.'/' : NULL,
			'domain' => is_string($host) ? $host : NULL,
			'product_version' => PRODUCT_VERSION,
			'update_channel' => 'stable',
			'license_status' => 'none',
		);

		$key = $this->storedKey();
		if ($key !== NULL)
		{
			$payload['installation_key'] = $key;
		}

		return $payload;
	}

	/**
	 * @param array<string, mixed> $payload
	 * @return array<string, mixed>|null
	 */
	private function send(array $payload)
	{
		$base = rtrim(MGONE_API_URL, '/');
		if ($base === '' OR ! function_exists('curl_init'))
		{
			return NULL;
		}

		$curl = curl_init($base.'/products/mgv-site/public/installations/check-in');
		if ($curl === FALSE)
		{
			return NULL;
		}

		$body = json_encode($payload);
		curl_setopt_array($curl, array(
			CURLOPT_RETURNTRANSFER => TRUE,
			CURLOPT_FOLLOWLOCATION => FALSE,
			CURLOPT_CONNECTTIMEOUT => 2,
			CURLOPT_TIMEOUT => 3,
			CURLOPT_POST => TRUE,
			CURLOPT_POSTFIELDS => is_string($body) ? $body : '{}',
			CURLOPT_HTTPHEADER => array(
				'Accept: application/json',
				'Content-Type: application/json',
				'User-Agent: MGV-Site/'.PRODUCT_VERSION,
			),
		));

		$raw = curl_exec($curl);
		$status = (int) curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
		curl_close($curl);

		if ($raw === FALSE OR ($status !== 200 AND $status !== 201))
		{
			return NULL;
		}

		$decoded = json_decode((string) $raw, TRUE);
		$data = is_array($decoded) ? (isset($decoded['data']) ? $decoded['data'] : NULL) : NULL;

		return is_array($data) ? $data : NULL;
	}

	/**
	 * @return resource|null
	 */
	private function acquireLock()
	{
		$directory = dirname($this->store_path);
		if ( ! is_dir($directory) && ! mkdir($directory, 0750, TRUE) && ! is_dir($directory))
		{
			return NULL;
		}

		$handle = fopen($this->store_path.'.lock', 'c');
		if ($handle === FALSE)
		{
			return NULL;
		}

		flock($handle, LOCK_EX);

		return $handle;
	}

	/**
	 * @param resource|null $handle
	 */
	private function releaseLock($handle)
	{
		if ( ! is_resource($handle))
		{
			return;
		}

		flock($handle, LOCK_UN);
		fclose($handle);
	}

	private function storedKey()
	{
		if ( ! is_file($this->store_path))
		{
			return NULL;
		}

		$decoded = json_decode((string) file_get_contents($this->store_path), TRUE);
		$key = is_array($decoded) ? (isset($decoded['installation_key']) ? $decoded['installation_key'] : NULL) : NULL;

		return is_string($key) && $key !== '' ? $key : NULL;
	}

	private function storeKey($key)
	{
		$directory = dirname($this->store_path);
		if ( ! is_dir($directory) && ! mkdir($directory, 0750, TRUE) && ! is_dir($directory))
		{
			return;
		}

		file_put_contents(
			$this->store_path,
			json_encode(array('installation_key' => $key), JSON_UNESCAPED_SLASHES),
			LOCK_EX
		);
	}

	private function cacheFile()
	{
		return dirname(APPPATH).DIRECTORY_SEPARATOR.'writable'.DIRECTORY_SEPARATOR.'cache'.DIRECTORY_SEPARATOR.'mgv_install_report.json';
	}

	/**
	 * @return array<string, mixed>|null
	 */
	private function readCache()
	{
		$file = $this->cacheFile();
		if ( ! is_file($file))
		{
			return NULL;
		}

		$decoded = json_decode((string) file_get_contents($file), TRUE);
		if ( ! is_array($decoded) OR (int) (isset($decoded['expires']) ? $decoded['expires'] : 0) < time())
		{
			return NULL;
		}

		return $decoded;
	}

	private function writeCache(array $value, $ttl)
	{
		$file = $this->cacheFile();
		$dir = dirname($file);
		if ( ! is_dir($dir))
		{
			@mkdir($dir, 0755, TRUE);
		}

		$payload = json_encode(array(
			'expires' => time() + (int) $ttl,
			'value' => $value,
		));

		if (is_string($payload))
		{
			file_put_contents($file, $payload, LOCK_EX);
		}
	}
}
