<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH.'modules/mgv/controllers/Mgv_admin.php';

class Updates extends Mgv_admin
{
	public function __construct()
	{
		parent::__construct();
		$this->load->library(array('update_check', 'installation_report'));
	}

	public function index($m_subdomain)
	{
		$data = $this->boot($m_subdomain);
		$data['page_title'] = 'Updates';
		$data['installed_version'] = PRODUCT_VERSION;
		$data['available_update'] = $this->update_check->available();
		$this->render('updates', $data);
	}

	public function check($m_subdomain)
	{
		$this->require_post();
		$this->update_check->forget();
		$this->installation_report->forget();
		$this->update_check->available();
		$this->installation_report->report();
		$this->flash('success', 'Checked for a new release.');
		redirect(mgv_admin_path($m_subdomain, 'updates'));
	}

	public function install($m_subdomain)
	{
		$this->require_post();
		$update = $this->update_check->available();

		if ($update === NULL)
		{
			$this->flash('danger', 'There is no update to install.');
			redirect(mgv_admin_path($m_subdomain, 'updates'));
		}

		try
		{
			$this->release_updater->install($update['version']);
		}
		catch (Update_exception $exception)
		{
			$this->flash('danger', $exception->getMessage());
			redirect(mgv_admin_path($m_subdomain, 'updates'));
		}
		catch (Throwable $exception)
		{
			log_message('error', 'Release install failed: '.$exception->getMessage());
			$this->flash('danger', 'The update could not be installed. Nothing was changed.');
			redirect(mgv_admin_path($m_subdomain, 'updates'));
		}

		$this->update_check->forget();
		$this->installation_report->forget();
		$this->flash('success', PRODUCT_NAME.' '.$update['version'].' is installed. A backup of the previous release was saved first.');
		redirect(mgv_admin_path($m_subdomain, 'updates'));
	}
}
