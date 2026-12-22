<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Vendor_offer_catalog
{
	private $CI;

	public function __construct()
	{
		$this->CI =& get_instance();
		$this->CI->load->library('vendor_support_client');
	}

	public function vendor()
	{
		$base = $this->CI->vendor_support_client->vendor_site_url();

		return array(
			'name' => 'Madhuma Global',
			'services_url' => $base.'/services',
			'product_url' => $base.'/products/mgv-site',
			'pro_url' => $base.'/products/mgv-site',
			'login_url' => $this->CI->vendor_support_client->portal_login_url(),
			'tickets_url' => $this->CI->vendor_support_client->portal_tickets_url(),
		);
	}

	public function plan_requests()
	{
		$vendor = $this->vendor();

		return array(
			array(
				'slug' => 'upgrade-pro',
				'name' => 'Upgrade to Pro',
				'summary' => 'Ask for the annual Pro license for this MGV Site. Price is quoted.',
				'action' => 'Upgrade',
				'href' => $vendor['pro_url'],
				'icon' => 'bi-award',
			),
			array(
				'slug' => 'managed-setup',
				'name' => 'Request Setup',
				'summary' => 'Ask for Managed Cloud or done-for-you setup of this site.',
				'action' => 'Request',
				'href' => '',
				'icon' => 'bi-cloud-check',
			),
			array(
				'slug' => 'custom-quote',
				'name' => 'Request Quote',
				'summary' => 'Ask for a custom quote for work beyond Pro and setup.',
				'action' => 'Request',
				'href' => '',
				'icon' => 'bi-chat-square-quote',
			),
		);
	}

	public function services()
	{
		return array(
			array(
				'slug' => 'managed-setup',
				'name' => 'Request Setup',
				'summary' => 'Managed Cloud or done-for-you setup of this MGV Site.',
				'icon' => 'bi-cloud-check',
			),
			array(
				'slug' => 'custom-quote',
				'name' => 'Request Quote',
				'summary' => 'A custom quote for work beyond the Pro license and setup.',
				'icon' => 'bi-chat-square-quote',
			),
			array(
				'slug' => 'site-setup',
				'name' => 'MGV Site setup',
				'summary' => 'Help installing, configuring, or hosting this MGV Site.',
				'icon' => 'bi-building',
			),
			array(
				'slug' => 'custom-apps',
				'name' => 'Custom Apps',
				'summary' => 'A custom app for this site: extra features, integrations, or workflows.',
				'icon' => 'bi-grid-3x3-gap',
			),
			array(
				'slug' => 'ai-chatbots',
				'name' => 'AI chatbots and agents',
				'summary' => 'An assistant on your website or WhatsApp that answers approved FAQs and captures leads.',
				'icon' => 'bi-chat-dots',
			),
			array(
				'slug' => 'workflow-automation',
				'name' => 'AI workflow automation',
				'summary' => 'Connect the tools you already use and automate everyday follow-up.',
				'icon' => 'bi-diagram-3',
			),
			array(
				'slug' => 'websites',
				'name' => 'Websites and landing pages',
				'summary' => 'A compact company website or campaign page, with accounts in your name.',
				'icon' => 'bi-globe2',
			),
			array(
				'slug' => 'software',
				'name' => 'Software and web apps',
				'summary' => 'Custom web applications, dashboards, APIs, and internal tools.',
				'icon' => 'bi-code-slash',
			),
		);
	}

	public function find_service($slug)
	{
		foreach ($this->services() as $service)
		{
			if ($service['slug'] === $slug)
			{
				return $service;
			}
		}

		return NULL;
	}
}
