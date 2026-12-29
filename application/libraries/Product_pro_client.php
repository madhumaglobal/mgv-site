<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Checks a Pro license with Madhuma Global. Free core never depends on this call.
 */
class Product_pro_client
{
	/**
	 * @return array{valid: bool, expires_at: string|null}
	 */
	public function validate($license_key, $site_url)
	{
		$base = rtrim(MGONE_API_URL, '/');
		if ($base === '')
		{
			throw new Product_pro_exception('The license API URL is not configured.');
		}

		if ( ! function_exists('curl_init'))
		{
			throw new Product_pro_exception('The license service could not be reached. Please try again.');
		}

		$url = $base.'/products/mgv-site/pro/validate';
		$ch = curl_init($url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
		curl_setopt($ch, CURLOPT_TIMEOUT, 15);
		curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 3);
		curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
		curl_setopt($ch, CURLOPT_HTTPHEADER, array(
			'Accept: application/json',
			'Content-Type: application/json',
			'User-Agent: MGV-Site-Pro',
		));
		curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(array(
			'license_key' => $license_key,
			'site_url' => $site_url,
		)));
		$raw = curl_exec($ch);
		$status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
		curl_close($ch);

		if ($raw === FALSE)
		{
			throw new Product_pro_exception('The license service could not be reached. Please try again.');
		}

		$decoded = json_decode((string) $raw, TRUE);
		if ($status >= 400 || ! is_array($decoded) || ! is_array($decoded['data'] ?? NULL))
		{
			throw new Product_pro_exception('The Pro license could not be checked. Please try again.');
		}

		$expires = $decoded['data']['expires_at'] ?? NULL;

		return array(
			'valid' => ! empty($decoded['data']['valid']),
			'expires_at' => is_string($expires) && $expires !== '' ? $expires : NULL,
		);
	}
}
