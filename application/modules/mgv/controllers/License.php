<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH.'modules/mgv/controllers/Mgv_admin.php';

class License extends Mgv_admin
{
	public function __construct()
	{
		parent::__construct();
		$this->load->library(array('product_pro_exception', 'product_pro_license', 'vendor_offer_catalog'));
	}

	public function index($m_subdomain)
	{
		$data = $this->boot($m_subdomain);
		$data['page_title'] = 'Pro license';
		$data['vendor'] = $this->vendor_offer_catalog->vendor();
		$data['is_pro'] = $this->product_pro_license->is_pro();
		$data['prefix'] = $this->product_pro_license->prefix();
		$data['expires_at'] = $this->product_pro_license->expires_at();
		$data['can_encrypt'] = $this->product_pro_license->can_encrypt();
		$this->render('license', $data);
	}

	public function activate($m_subdomain)
	{
		$this->require_post();
		$key = trim((string) $this->input->post('license_key'));
		if (strlen($key) < 8 || strlen($key) > 191)
		{
			$this->flash('danger', 'Enter the Pro license key from your Madhuma Global account.');
			redirect(mgv_admin_path($m_subdomain, 'license'));
		}

		try
		{
			$this->product_pro_license->activate($key, site_url());
		}
		catch (Product_pro_exception $e)
		{
			$this->flash('danger', $e->getMessage());
			redirect(mgv_admin_path($m_subdomain, 'license'));
		}

		$this->flash('success', 'Pro is active on this site.');
		redirect(mgv_admin_path($m_subdomain, 'license'));
	}

	public function remove($m_subdomain)
	{
		$this->require_post();
		$this->product_pro_license->clear();
		$this->flash('success', 'The Pro license was removed from this site.');
		redirect(mgv_admin_path($m_subdomain, 'license'));
	}
}
