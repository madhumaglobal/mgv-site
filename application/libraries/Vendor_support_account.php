<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Vendor_support_account
{
	const SESSION_TOKEN = 'mgone_portal_token';
	const SESSION_USER = 'mgone_portal_user';
	const SESSION_STATE = 'mgone_connect_state';

	private $CI;

	public function __construct()
	{
		$this->CI =& get_instance();
		$this->CI->load->library(array('vendor_support_exception', 'vendor_support_client'));
	}

	public function is_connected()
	{
		return $this->token() !== '';
	}

	public function token()
	{
		$token = $this->CI->session->userdata(self::SESSION_TOKEN);
		return is_string($token) ? $token : '';
	}

	public function user()
	{
		$user = $this->CI->session->userdata(self::SESSION_USER);
		return is_array($user) ? $user : NULL;
	}

	public function login($email, $password)
	{
		$session = $this->CI->vendor_support_client->login($email, $password);
		$this->store($session['token'], $session['user']);
	}

	public function start_connect($callback_url)
	{
		$state = bin2hex(random_bytes(16));
		$this->CI->session->set_userdata(self::SESSION_STATE, $state);

		return $this->CI->vendor_support_client->connect_url($callback_url, $state, PRODUCT_NAME);
	}

	public function complete_connect($code, $state)
	{
		$expected = (string) $this->CI->session->userdata(self::SESSION_STATE);
		$this->CI->session->unset_userdata(self::SESSION_STATE);
		if ($expected === '' || ! hash_equals($expected, $state))
		{
			throw new Vendor_support_exception('This sign-in request expired. Please connect your Madhuma Global account again.');
		}

		$session = $this->CI->vendor_support_client->exchange_connect_code($code);
		$this->store($session['token'], $session['user']);
	}

	public function disconnect()
	{
		$token = $this->token();
		if ($token !== '')
		{
			try
			{
				$this->CI->vendor_support_client->logout($token);
			}
			catch (Vendor_support_exception $e)
			{
				// Local sign-out still succeeds if the remote token is already gone.
			}
		}

		$this->forget();
	}

	public function tickets()
	{
		return $this->with_token(function ($token) {
			return $this->CI->vendor_support_client->tickets($token);
		});
	}

	public function ticket($ticket_id)
	{
		return $this->with_token(function ($token) use ($ticket_id) {
			return $this->CI->vendor_support_client->ticket($token, $ticket_id);
		});
	}

	public function create_ticket(array $data)
	{
		return $this->with_token(function ($token) use ($data) {
			return $this->CI->vendor_support_client->create_ticket($token, $data);
		});
	}

	public function reply($ticket_id, $body)
	{
		return $this->with_token(function ($token) use ($ticket_id, $body) {
			return $this->CI->vendor_support_client->reply($token, $ticket_id, $body);
		});
	}

	private function store($token, array $user)
	{
		$this->CI->session->set_userdata(array(
			self::SESSION_TOKEN => $token,
			self::SESSION_USER => $user,
		));
	}

	private function forget()
	{
		$this->CI->session->unset_userdata(array(self::SESSION_TOKEN, self::SESSION_USER, self::SESSION_STATE));
	}

	private function with_token($callback)
	{
		$token = $this->token();
		if ($token === '')
		{
			throw new Vendor_support_exception('Sign in with your Madhuma Global account to continue.', 401);
		}

		try
		{
			return $callback($token);
		}
		catch (Vendor_support_exception $e)
		{
			if ($e->is_unauthorized())
			{
				$this->forget();
			}
			throw $e;
		}
	}
}
