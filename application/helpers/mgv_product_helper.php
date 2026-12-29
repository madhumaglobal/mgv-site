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

/** MG icon that opens the vendor website in a new tab. */
function mgv_vendor_logo($size = 32)
{
	$size = (int) $size;
	$url = htmlspecialchars(rtrim(MGONE_VENDOR_URL, '/').'/', ENT_QUOTES, 'UTF-8');
	$icon = htmlspecialchars(base_url('assets/defaults/mg-favicon.png'), ENT_QUOTES, 'UTF-8');
	return '<a href="'.$url.'" target="_blank" rel="noopener noreferrer" aria-label="MG website" data-vendor-logo class="d-inline-flex flex-shrink-0 align-middle">'
		.'<img src="'.$icon.'" alt="" width="'.$size.'" height="'.$size.'">'
		.'</a>';
}

/** Whether a displayed name refers to the vendor, so the MG icon can stand in for it. */
function mgv_is_vendor_name($name)
{
	return strpos(strtolower(trim((string) $name)), 'madhuma global') === 0;
}
