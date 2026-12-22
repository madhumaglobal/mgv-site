<?php
defined('BASEPATH') OR exit('No direct script access allowed');

function mgv_admin_path($m_subdomain, $path)
{
	return 'qm/site/'.$m_subdomain.'/'.$path;
}

function mgv_admin_url($m_subdomain, $path)
{
	return site_url(mgv_admin_path($m_subdomain, $path));
}

function mgv_report_installation()
{
	if ( ! defined('ENVIRONMENT') OR ENVIRONMENT === 'testing')
	{
		return;
	}

	try
	{
		$CI =& get_instance();
		$CI->load->library('installation_report');
		$CI->installation_report->report();
	}
	catch (Exception $e)
	{
		// The site keeps running if Madhuma Global cannot be reached.
	}
}

function mgv_release_notice()
{
	try
	{
		$CI =& get_instance();
		$CI->load->library('update_check');
		return $CI->update_check->available();
	}
	catch (Exception $e)
	{
		return NULL;
	}
}
