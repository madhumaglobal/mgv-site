<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Vendor_support_client
{
	private $uses_central_workspace = NULL;

	public function vendor_site_url()
	{
		return rtrim(MGONE_VENDOR_URL, '/');
	}

	public function portal_login_url()
	{
		return $this->vendor_site_url().($this->uses_central_workspace() ? '/login' : '/portal/login');
	}

	public function portal_tickets_url()
	{
		return $this->vendor_site_url().($this->uses_central_workspace() ? '/central/tickets' : '/portal/tickets');
	}

	/**
	 * Live madhumaglobal.com currently serves the customer workspace at /portal.
	 * After MG One is updated, /central is available and /login is the customer sign-in.
	 */
	public function uses_central_workspace()
	{
		if ($this->uses_central_workspace !== NULL)
		{
			return $this->uses_central_workspace;
		}

		if ( ! function_exists('curl_init'))
		{
			$this->uses_central_workspace = TRUE;
			return TRUE;
		}

		$ch = curl_init($this->vendor_site_url().'/central');
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
		curl_setopt($ch, CURLOPT_TIMEOUT, 5);
		curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 3);
		curl_setopt($ch, CURLOPT_FOLLOWLOCATION, FALSE);
		curl_exec($ch);
		$status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
		curl_close($ch);

		$this->uses_central_workspace = ($status !== 404 && $status !== 0);

		return $this->uses_central_workspace;
	}

	public function connect_url($return_url, $state, $site_name)
	{
		return $this->vendor_site_url().'/central/connect?'.http_build_query(array(
			'return' => $return_url,
			'state' => $state,
			'site' => $site_name,
			'product' => 'mgv-site',
		));
	}

	public function portal_api_ready()
	{
		try
		{
			$this->request('GET', '/portal/tickets');
			return TRUE;
		}
		catch (Vendor_support_exception $e)
		{
			return $e->http_status() === 401;
		}
	}

	public function login($email, $password, $device_name = 'MGV Site')
	{
		return $this->session_from_payload($this->request('POST', '/portal/login', array(
			'email' => $email,
			'password' => $password,
			'device_name' => $device_name,
		)));
	}

	public function exchange_connect_code($code, $device_name = 'MGV Site')
	{
		return $this->session_from_payload($this->request('POST', '/portal/connect', array(
			'code' => $code,
			'device_name' => $device_name,
		)));
	}

	public function logout($token)
	{
		try
		{
			$this->request('POST', '/portal/logout', array(), $token);
		}
		catch (Vendor_support_exception $e)
		{
			if ( ! $e->is_unauthorized())
			{
				throw $e;
			}
		}
	}

	public function tickets($token)
	{
		$payload = $this->request('GET', '/portal/tickets', array(), $token);
		$rows = isset($payload['data']) ? $payload['data'] : array();
		if ( ! is_array($rows))
		{
			throw new Vendor_support_exception('Madhuma Global returned an unexpected ticket list.');
		}

		return array_values(array_filter($rows, function ($row) {
			return is_array($row);
		}));
	}

	public function ticket($token, $ticket_id)
	{
		$payload = $this->request('GET', '/portal/tickets/'.rawurlencode($ticket_id), array(), $token);
		$ticket = isset($payload['data']) && is_array($payload['data']) ? $payload['data'] : $payload;
		if ( ! is_array($ticket) || empty($ticket['id']))
		{
			throw new Vendor_support_exception('That ticket could not be loaded.');
		}

		return $ticket;
	}

	public function create_ticket($token, array $data)
	{
		$payload = $this->request('POST', '/portal/tickets', $data, $token);
		$ticket = isset($payload['data']) && is_array($payload['data']) ? $payload['data'] : $payload;
		if ( ! is_array($ticket) || empty($ticket['id']))
		{
			throw new Vendor_support_exception('The ticket was created, but Madhuma Global did not return it.');
		}

		return $ticket;
	}

	public function reply($token, $ticket_id, $body)
	{
		$payload = $this->request('POST', '/portal/tickets/'.rawurlencode($ticket_id).'/reply', array(
			'body' => $body,
		), $token);
		$ticket = isset($payload['data']) && is_array($payload['data']) ? $payload['data'] : $payload;
		if ( ! is_array($ticket) || empty($ticket['id']))
		{
			throw new Vendor_support_exception('The reply was sent, but the ticket could not be reloaded.');
		}

		return $ticket;
	}

	private function session_from_payload(array $payload)
	{
		$data = isset($payload['data']) && is_array($payload['data']) ? $payload['data'] : $payload;
		$token = isset($data['token']) && is_string($data['token']) ? $data['token'] : '';
		$user = isset($data['user']) && is_array($data['user']) ? $data['user'] : array();
		if ($token === '')
		{
			throw new Vendor_support_exception('Madhuma Global did not return a sign-in token.');
		}

		return array(
			'token' => $token,
			'user' => array(
				'id' => isset($user['id']) && is_string($user['id']) ? $user['id'] : '',
				'name' => isset($user['name']) && is_string($user['name']) ? $user['name'] : 'Madhuma Global account',
				'email' => isset($user['email']) && is_string($user['email']) ? $user['email'] : NULL,
			),
		);
	}

	private function request($method, $path, array $body = array(), $token = NULL)
	{
		$base = rtrim(MGONE_API_URL, '/');
		if ($base === '')
		{
			throw new Vendor_support_exception('The Madhuma Global API URL is not configured.');
		}

		if ( ! function_exists('curl_init'))
		{
			throw new Vendor_support_exception('Madhuma Global could not be reached. Please try again.');
		}

		$url = $base.'/'.ltrim($path, '/');
		$headers = array('Accept: application/json', 'User-Agent: MGV-Site-Support');
		if (is_string($token) && $token !== '')
		{
			$headers[] = 'Authorization: Bearer '.$token;
		}

		$ch = curl_init($url);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
		curl_setopt($ch, CURLOPT_TIMEOUT, 15);
		curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
		if ($method !== 'GET')
		{
			$headers[] = 'Content-Type: application/json';
			curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
		}
		curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
		$raw = curl_exec($ch);
		$status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
		$error = curl_error($ch);
		curl_close($ch);

		if ($raw === FALSE)
		{
			throw new Vendor_support_exception('Madhuma Global could not be reached. Please try again.'.($error !== '' ? '' : ''));
		}

		$decoded = json_decode((string) $raw, TRUE);
		if ($status >= 400)
		{
			throw new Vendor_support_exception($this->error_message($decoded, $status), $status);
		}
		if ( ! is_array($decoded))
		{
			throw new Vendor_support_exception('Madhuma Global returned an invalid response.', $status);
		}

		return $decoded;
	}

	private function error_message($decoded, $status)
	{
		if (is_array($decoded))
		{
			$error = isset($decoded['error']) ? $decoded['error'] : NULL;
			if (is_array($error) && ! empty($error['message']) && is_string($error['message']))
			{
				$details = isset($error['details']['errors']) ? $error['details']['errors'] : NULL;
				if (is_array($details))
				{
					foreach ($details as $messages)
					{
						if (is_array($messages) && isset($messages[0]) && is_string($messages[0]) && $messages[0] !== '')
						{
							return $messages[0];
						}
					}
				}

				return $error['message'];
			}
		}

		if ($status === 401)
		{
			return 'Sign in with your Madhuma Global account to continue.';
		}
		if ($status === 404)
		{
			return 'Madhuma Global account tickets are not available from this site yet.';
		}
		if ($status === 429)
		{
			return 'Too many attempts. Please try again later.';
		}

		return 'The Madhuma Global request failed ('.$status.').';
	}
}
