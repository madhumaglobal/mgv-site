<?php

(defined('BASEPATH')) OR exit('No direct script access allowed');

class Application extends MY_Controller {

	function __construct() {
		parent::__construct();
		redirectStaffNotLogin();
	}

	function _remap($method, $params = array())
	{
		$m_subdomain = !empty($params[0]) ? $params[0] : '';
		$this->removed($m_subdomain);
	}

	function removed($m_subdomain = '')
	{
		if ($m_subdomain === '')
		{
			$site_details = get_site_details_by_msubdomain('');
			$m_subdomain = !empty($site_details->m_sub_domain) ? $site_details->m_sub_domain : '';
		}
		redirect(site_url('qm/site/'.$m_subdomain.'/dashboard'));
	}
}
