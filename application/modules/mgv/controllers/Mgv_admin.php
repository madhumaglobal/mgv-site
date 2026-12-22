<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mgv_admin extends MY_Controller
{
	protected $m_subdomain = '';

	public function __construct()
	{
		parent::__construct();
		redirectStaffNotLogin();
		$this->load->helper('mgv_product');
		$this->load->library('release_updater');
		$this->release_updater->recover_if_needed();
		mgv_report_installation();
	}

	protected function boot($m_subdomain)
	{
		$this->m_subdomain = $m_subdomain;
		$data = array(
			'm_subdomain' => $m_subdomain,
			'site_details' => get_site_details_by_msubdomain($m_subdomain),
		);

		return $data;
	}

	protected function render($view, array $data)
	{
		$active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
		$this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/mgv/'.$view, $data);
	}

	protected function flash($type, $message)
	{
		$this->session->set_flashdata('mgv_flash', array(
			'type' => $type,
			'message' => $message,
		));
	}

	protected function require_post()
	{
		if (strtoupper((string) $this->input->method()) !== 'POST')
		{
			show_error('This action requires a POST request.', 405);
		}
	}
}
