<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Tells an admin when a newer MGV Site release has been published.
 *
 * The source of truth is Madhuma Global. The result is cached for a day,
 * including "nothing newer" and "Madhuma Global could not be reached", so an
 * admin page does not call out on every request. If Madhuma Global is down,
 * the site keeps running and simply shows no update notice. The product page
 * URL is built here; a URL in the response is never shown.
 */
class Update_check
{
	const CACHE_TTL = 86400;

	private $resolved = FALSE;

	/** @var array{version: string, url: string, notes: string}|null */
	private $resolved_update = NULL;

	/** @var callable|null */
	private $fetcher;

	/**
	 * @param array{fetcher?: callable} $params
	 */
	public function __construct($params = array())
	{
		$this->fetcher = isset($params['fetcher']) && is_callable($params['fetcher']) ? $params['fetcher'] : NULL;
	}

	/**
	 * @return array{version: string, url: string, notes: string}|null
	 */
	public function available()
	{
		if ($this->resolved)
		{
			return $this->resolved_update;
		}

		$this->resolved = TRUE;
		$this->resolved_update = $this->lookup();

		return $this->resolved_update;
	}

	public function forget()
	{
		$file = $this->cacheFile();
		if (is_file($file))
		{
			@unlink($file);
		}
		$this->resolved = FALSE;
		$this->resolved_update = NULL;
	}

	/**
	 * @return array{version: string, url: string, notes: string}|null
	 */
	private function lookup()
	{
		if ($this->fetcher === NULL && ENVIRONMENT === 'testing')
		{
			return NULL;
		}

		if ($this->fetcher === NULL)
		{
			$preview = $this->previewUpdate();
			if ($preview !== NULL)
			{
				return $preview;
			}
		}

		$cached = $this->readCache();
		if (is_array($cached) && isset($cached['source']) && $cached['source'] === 'madhuma' && array_key_exists('update', $cached) && $this->cacheIsCurrent($cached['update']))
		{
			return $cached['update'] === NULL ? NULL : $this->notice($cached['update']);
		}

		try
		{
			$release = $this->fetcher !== NULL ? call_user_func($this->fetcher) : $this->fetchLatestRelease();
		}
		catch (Throwable $e)
		{
			$release = NULL;
		}

		$update = is_array($release) ? $this->noticeFromRelease($release) : NULL;
		$this->writeCache($update);

		return $update;
	}

	/**
	 * @return array<string, mixed>|null
	 */
	private function fetchLatestRelease()
	{
		$base = rtrim(MGONE_API_URL, '/');
		if ($base === '' OR ! function_exists('curl_init'))
		{
			return NULL;
		}

		$url = $base.'/products/mgv-site/public/updates/check';
		$curl = curl_init($url);
		if ($curl === FALSE)
		{
			return NULL;
		}

		$payload = json_encode(array(
			'current_version' => PRODUCT_VERSION,
			'channel' => 'stable',
		));

		curl_setopt_array($curl, array(
			CURLOPT_RETURNTRANSFER => TRUE,
			CURLOPT_FOLLOWLOCATION => FALSE,
			CURLOPT_CONNECTTIMEOUT => 2,
			CURLOPT_TIMEOUT => 3,
			CURLOPT_POST => TRUE,
			CURLOPT_POSTFIELDS => is_string($payload) ? $payload : '{}',
			CURLOPT_HTTPHEADER => array(
				'Accept: application/json',
				'Content-Type: application/json',
				'User-Agent: MGV-Site/'.PRODUCT_VERSION,
			),
		));

		$body = curl_exec($curl);
		$status = (int) curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
		curl_close($curl);

		if ($body === FALSE OR $status !== 200)
		{
			return NULL;
		}

		$decoded = json_decode((string) $body, TRUE);
		$data = is_array($decoded) ? (isset($decoded['data']) ? $decoded['data'] : NULL) : NULL;

		return is_array($data) ? $data : NULL;
	}

	/**
	 * @param array<string, mixed> $release
	 * @return array{version: string, url: string, notes: string}|null
	 */
	private function noticeFromRelease(array $release)
	{
		$latest = isset($release['latest_release']) && is_array($release['latest_release']) ? $release['latest_release'] : array();
		$version = $this->normalizeVersion(
			isset($release['latest_version']) ? $release['latest_version'] : (isset($latest['version']) ? $latest['version'] : (isset($release['version']) ? $release['version'] : NULL))
		);

		if ($version === NULL OR version_compare(PRODUCT_VERSION, $version, '>='))
		{
			return NULL;
		}

		$notes = isset($latest['changelog']) ? $latest['changelog'] : (isset($release['changelog']) ? $release['changelog'] : (isset($release['notes']) ? $release['notes'] : ''));

		return array(
			'version' => $version,
			'url' => $this->productPageUrl(),
			'notes' => $this->plainNotes($notes),
		);
	}

	/**
	 * @return array{version: string, url: string, notes: string}|null
	 */
	private function notice($cached)
	{
		if ( ! is_array($cached))
		{
			return NULL;
		}

		$version = $this->normalizeVersion(isset($cached['version']) ? $cached['version'] : NULL);
		$url = isset($cached['url']) ? $cached['url'] : NULL;

		if ($version === NULL OR $url !== $this->productPageUrl())
		{
			return NULL;
		}

		if (version_compare(PRODUCT_VERSION, $version, '>='))
		{
			return NULL;
		}

		return array(
			'version' => $version,
			'url' => $url,
			'notes' => $this->plainNotes(isset($cached['notes']) ? $cached['notes'] : ''),
		);
	}

	/**
	 * A cached GitHub release URL is from the previous update check.
	 *
	 * @param mixed $cached
	 */
	private function cacheIsCurrent($cached)
	{
		if ($cached === NULL)
		{
			return TRUE;
		}

		if ( ! is_array($cached))
		{
			return FALSE;
		}

		$url = isset($cached['url']) ? $cached['url'] : NULL;

		return $url === $this->productPageUrl();
	}

	private function plainNotes($body)
	{
		if ( ! is_string($body))
		{
			return '';
		}

		$without_code = preg_replace('/<(script|style)\b[^>]*>.*?<\/\1>/is', '', $body);
		$notes = strip_tags($without_code === NULL ? '' : $without_code);
		$notes = preg_replace('#https?://(?:www\.)?github\.com/\S+#i', '', $notes);
		$notes = preg_replace('/\bGitHub\b/i', '', $notes === NULL ? '' : $notes);
		$notes = trim(preg_replace('/\s+/u', ' ', $notes === NULL ? '' : $notes));
		$notes = trim(preg_replace('/(?:\s+\b(?:see|on|at|via)\b)+\s*\.?\s*$/i', '', $notes === NULL ? '' : $notes));

		if ($notes === '')
		{
			return '';
		}

		return function_exists('mb_substr') ? mb_substr($notes, 0, 2000) : substr($notes, 0, 2000);
	}

	/**
	 * @return array{version: string, url: string, notes: string}|null
	 */
	private function previewUpdate()
	{
		$version = $this->normalizeVersion(getenv('APP_PREVIEW_UPDATE') ?: '');
		if ($version === NULL OR version_compare(PRODUCT_VERSION, $version, '>='))
		{
			return NULL;
		}

		return array(
			'version' => $version,
			'url' => $this->productPageUrl(),
			'notes' => 'Temporary preview of the update notice. Remove APP_PREVIEW_UPDATE when you are finished reviewing it.',
		);
	}

	private function normalizeVersion($tag)
	{
		if ( ! is_string($tag))
		{
			return NULL;
		}

		$version = preg_replace('/^[vV]/', '', trim($tag));
		if ( ! is_string($version) OR ! preg_match('/^\d+\.\d+\.\d+(?:[-.][0-9A-Za-z.]+)?$/', $version))
		{
			return NULL;
		}

		return $version;
	}

	private function productPageUrl()
	{
		return defined('PRODUCT_URL') ? PRODUCT_URL : (rtrim(MGONE_VENDOR_URL, '/').'/products/mgv-site');
	}

	private function cacheFile()
	{
		return dirname(APPPATH).DIRECTORY_SEPARATOR.'writable'.DIRECTORY_SEPARATOR.'cache'.DIRECTORY_SEPARATOR.'mgv_release_check.json';
	}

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

	private function writeCache($update)
	{
		$file = $this->cacheFile();
		$dir = dirname($file);
		if ( ! is_dir($dir))
		{
			@mkdir($dir, 0755, TRUE);
		}

		$payload = json_encode(array(
			'expires' => time() + self::CACHE_TTL,
			'source' => 'madhuma',
			'update' => $update,
		));

		if (is_string($payload))
		{
			file_put_contents($file, $payload, LOCK_EX);
		}
	}
}
