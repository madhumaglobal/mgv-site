<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH.'modules/mgv/controllers/Mgv_admin.php';

class Support extends Mgv_admin
{
	public function __construct()
	{
		parent::__construct();
		$this->load->library(array('vendor_support_exception', 'vendor_support_client', 'vendor_support_account', 'vendor_offer_catalog', 'product_pro_license'));
	}

	public function index($m_subdomain)
	{
		$data = $this->boot($m_subdomain);
		$api_ready = $this->vendor_support_client->portal_api_ready();
		$signed_in = $api_ready && $this->vendor_support_account->is_connected();
		$data = array_merge($data, $this->page_data($signed_in));

		if ( ! $api_ready)
		{
			$this->render('support_fallback', $data);
			return;
		}

		if ( ! $signed_in)
		{
			$this->render('support_login', $data);
			return;
		}

		$tickets = array();
		$load_error = NULL;
		try
		{
			$tickets = $this->vendor_support_account->tickets();
		}
		catch (Vendor_support_exception $e)
		{
			if ($e->is_unauthorized())
			{
				$this->flash('danger', $e->getMessage());
				redirect(mgv_admin_path($m_subdomain, 'support'));
			}
			$load_error = $e->getMessage();
		}

		$data['account'] = $this->vendor_support_account->user() ?: array('name' => 'Madhuma Global account', 'email' => NULL);
		$data['tickets'] = $tickets;
		$data['load_error'] = $load_error;
		$data['signed_in'] = TRUE;
		$this->render('support', $data);
	}

	public function login($m_subdomain)
	{
		$this->require_post();
		$email = strtolower(trim((string) $this->input->post('email')));
		$password = (string) $this->input->post('password');
		if ($email === '' || $password === '')
		{
			$this->flash('danger', 'Enter your Madhuma Global login email and password.');
			redirect(mgv_admin_path($m_subdomain, 'support'));
		}

		try
		{
			$this->vendor_support_account->login($email, $password);
		}
		catch (Vendor_support_exception $e)
		{
			$this->flash('danger', $e->getMessage());
			redirect(mgv_admin_path($m_subdomain, 'support'));
		}

		$this->flash('success', 'You are signed in with your Madhuma Global account.');
		redirect(mgv_admin_path($m_subdomain, 'support'));
	}

	public function connect($m_subdomain)
	{
		$this->require_post();
		redirect($this->vendor_support_account->start_connect(mgv_admin_url($m_subdomain, 'support/callback')));
	}

	public function callback($m_subdomain)
	{
		$code = trim((string) $this->input->get('code'));
		$state = trim((string) $this->input->get('state'));
		if ($code === '' || $state === '')
		{
			$this->flash('danger', 'Madhuma Global did not return a sign-in code. Please try again.');
			redirect(mgv_admin_path($m_subdomain, 'support'));
		}

		try
		{
			$this->vendor_support_account->complete_connect($code, $state);
		}
		catch (Vendor_support_exception $e)
		{
			$this->flash('danger', $e->getMessage());
			redirect(mgv_admin_path($m_subdomain, 'support'));
		}

		$this->flash('success', 'You are signed in with your Madhuma Global account.');
		redirect(mgv_admin_path($m_subdomain, 'support'));
	}

	public function logout($m_subdomain)
	{
		$this->require_post();
		$this->vendor_support_account->disconnect();
		$this->flash('success', 'You are signed out of your Madhuma Global account.');
		redirect(mgv_admin_path($m_subdomain, 'support'));
	}

	public function create($m_subdomain)
	{
		if ($this->require_account($m_subdomain))
		{
			return;
		}

		$service_slug = trim((string) $this->input->get('service'));
		$service = $service_slug !== '' ? $this->vendor_offer_catalog->find_service($service_slug) : NULL;
		$data = $this->boot($m_subdomain);
		$data['page_title'] = 'New ticket';
		$data['vendor'] = $this->vendor_offer_catalog->vendor();
		$data['service'] = $service;
		$data['prefill_subject'] = is_array($service) ? $service['name'] : '';
		$data['prefill_body'] = is_array($service) ? $service['summary']."\n\nPlease contact me about this for MGV Site." : '';
		$this->render('support_create', $data);
	}

	public function store($m_subdomain)
	{
		$this->require_post();
		if ($this->require_account($m_subdomain))
		{
			return;
		}

		$subject = trim((string) $this->input->post('subject'));
		$body = trim((string) $this->input->post('body'));
		$service_slug = trim((string) $this->input->post('service'));
		$service = $service_slug !== '' ? $this->vendor_offer_catalog->find_service($service_slug) : NULL;
		if (strlen($subject) < 4 || strlen($body) < 10)
		{
			$this->flash('danger', 'Enter a subject and a message of at least 10 characters.');
			redirect(mgv_admin_path($m_subdomain, 'support/tickets/new'));
		}

		try
		{
			$ticket = $this->vendor_support_account->create_ticket(array(
				'subject' => $subject,
				'body' => $body,
				'category' => is_array($service) ? 'service' : 'technical',
				'product_code' => PRODUCT_CODE,
				'metadata' => array(
					'site_url' => site_url(),
					'product' => PRODUCT_NAME,
					'service' => is_array($service) ? $service['slug'] : NULL,
					'service_name' => is_array($service) ? $service['name'] : NULL,
				),
			));
		}
		catch (Vendor_support_exception $e)
		{
			$this->flash('danger', $e->getMessage());
			redirect($e->is_unauthorized() ? mgv_admin_path($m_subdomain, 'support') : mgv_admin_path($m_subdomain, 'support/tickets/new'));
		}

		$this->flash('success', 'Ticket '.(isset($ticket['reference']) ? $ticket['reference'] : '').' was created.');
		redirect(mgv_admin_path($m_subdomain, 'support/tickets/'.$ticket['id']));
	}

	public function show($m_subdomain, $ticket_id)
	{
		if ($this->require_account($m_subdomain))
		{
			return;
		}

		try
		{
			$ticket = $this->vendor_support_account->ticket($ticket_id);
		}
		catch (Vendor_support_exception $e)
		{
			$this->flash('danger', $e->getMessage());
			redirect(mgv_admin_path($m_subdomain, 'support'));
		}

		$data = $this->boot($m_subdomain);
		$data['page_title'] = isset($ticket['subject']) ? $ticket['subject'] : 'Ticket';
		$data['vendor'] = $this->vendor_offer_catalog->vendor();
		$data['ticket'] = $ticket;
		$this->render('support_show', $data);
	}

	public function reply($m_subdomain, $ticket_id)
	{
		$this->require_post();
		if ($this->require_account($m_subdomain))
		{
			return;
		}

		$body = trim((string) $this->input->post('body'));
		if (strlen($body) < 2)
		{
			$this->flash('danger', 'Enter a reply.');
			redirect(mgv_admin_path($m_subdomain, 'support/tickets/'.$ticket_id));
		}

		try
		{
			$this->vendor_support_account->reply($ticket_id, $body);
		}
		catch (Vendor_support_exception $e)
		{
			$this->flash('danger', $e->getMessage());
			redirect($e->is_unauthorized() ? mgv_admin_path($m_subdomain, 'support') : mgv_admin_path($m_subdomain, 'support/tickets/'.$ticket_id));
		}

		$this->flash('success', 'Your reply was added to the ticket.');
		redirect(mgv_admin_path($m_subdomain, 'support/tickets/'.$ticket_id));
	}

	private function require_account($m_subdomain)
	{
		if ( ! $this->vendor_support_client->portal_api_ready() || ! $this->vendor_support_account->is_connected())
		{
			$this->flash('danger', 'Sign in with your Madhuma Global account to create tickets and see their progress.');
			redirect(mgv_admin_path($m_subdomain, 'support'));
			return TRUE;
		}

		return FALSE;
	}

	private function page_data($signed_in)
	{
		$is_pro = FALSE;
		try
		{
			$is_pro = $this->product_pro_license->is_pro();
		}
		catch (Exception $e)
		{
			$is_pro = FALSE;
		}

		return array(
			'page_title' => 'Support',
			'vendor' => $this->vendor_offer_catalog->vendor(),
			'plans' => $this->vendor_offer_catalog->plan_requests(),
			'services' => $this->vendor_offer_catalog->services(),
			'is_pro' => $is_pro,
			'signed_in' => (bool) $signed_in,
		);
	}
}
