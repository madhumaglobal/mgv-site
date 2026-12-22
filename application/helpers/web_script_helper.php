<?php 
function get_header_content() {
    $CI =& get_instance();
    $CI->load->database();

	$header_content_active = $CI->db->where('application_key','custom_header_footer')->where('status',1)->get('applications')->row();
	if(!empty($header_content_active)){
		$header_content_setting = $CI->db->where('key','header_content')->where('application_key','custom_header_footer')->get('application_settings')->row(); 
		if(!empty($header_content_setting->value))
		{
			return $header_content_setting->value;
		}else{
			return FALSE;
		}	
	}else{
		return false;
	}
}

function get_footer_content() {
	$CI =& get_instance();
    $CI->load->database();

	$header_content_active = $CI->db->where('application_key','custom_header_footer')->where('status',1)->get('applications')->row();
	if(!empty($header_content_active)){
		$header_content_setting = $CI->db->where('key','footer_content')->where('application_key','custom_header_footer')->get('application_settings')->row(); 
		if(!empty($header_content_setting->value))
		{
			return $header_content_setting->value;
		}else{
			return FALSE;
		}	
	}else{
		return false;
	}
}


