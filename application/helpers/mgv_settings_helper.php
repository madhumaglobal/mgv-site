<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Site Settings chrome helpers for screens that used to live under Website.
 */

function mgv_site_settings_group_settings()
{
	$CI =& get_instance();
	return $CI->db
		->where('display_status', 1)
		->where('active_status', 1)
		->where('parent_group_key', NULL)
		->where('global_setting', '0')
		->order_by('serial_no', 'asc')
		->get('setting_group')
		->result();
}

function mgv_site_settings_bookmark_types()
{
	$CI =& get_instance();
	return $CI->db
		->where('content_type_status', '1')
		->where('bookmark', '1')
		->where_not_in('content_type_key', array('PRODUCTS', 'PAGES', 'BLOGS', 'COMMENTS', 'HEADER', 'FOOTER'))
		->get('content_types')
		->result();
}

function mgv_is_site_settings_content_type($content_type_key)
{
	$key = strtoupper(trim((string) $content_type_key));
	if ($key === '')
	{
		return FALSE;
	}

	foreach (mgv_site_settings_bookmark_types() as $content_type)
	{
		if (strtoupper((string) $content_type->content_type_key) === $key)
		{
			return TRUE;
		}
	}

	return FALSE;
}

function mgv_attach_site_settings_context(&$data, $active_group)
{
	$CI =& get_instance();
	$data['active_theme'] = !empty($data['active_theme']) ? $data['active_theme'] : $CI->setting_model->get_setting('ADMIN_ACTIVE_THEME');
	$data['active_setting_group'] = $active_group;
	if (empty($data['group_settings']))
	{
		$data['group_settings'] = mgv_site_settings_group_settings();
	}
	$data['in_site_settings'] = TRUE;
}
