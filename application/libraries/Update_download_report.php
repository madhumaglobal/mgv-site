<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Tells Madhuma Global that this site downloaded an update.
 *
 * Reporting is optional. If Madhuma Global is unreachable, the update still
 * continues from the release archive.
 */
class Update_download_report
{
	/** @var callable|null */
	private $sender;

	private $store_path;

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

	public function record($version)
	{
		if ($this->sender === NULL && ENVIRONMENT === 'testing')
		{
			return;
		}

		try
		{
			$payload = $this->payload($version);

			if ($this->sender !== NULL)
			{
				call_user_func($this->sender, $payload);

				return;
			}

			$this->send($payload);
		}
		catch (Throwable $e)
		{
			// The site update must not depend on this report.
		}
	}

	/**
	 * @return array<string, mixed>
	 */
	private function payload($version)
	{
		$base_url = rtrim((string) config_item('base_url'), '/');
		$host = parse_url($base_url, PHP_URL_HOST);

		$payload = array(
			'product_version' => $version,
			'site_url' => $base_url !== '' ? $base_url.'/' : NULL,
			'domain' => is_string($host) ? $host : NULL,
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
	 */
	private function send(array $payload)
	{
		$base = rtrim(MGONE_API_URL, '/');
		if ($base === '' OR ! function_exists('curl_init'))
		{
			return;
		}

		$curl = curl_init($base.'/products/mgv-site/public/downloads');
		if ($curl === FALSE)
		{
			return;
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

		curl_exec($curl);
		curl_close($curl);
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
}
