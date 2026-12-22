<?php 
function get_alert_message_type()
{
	$CI =& get_instance();
	$alert_setting = $CI->setting_model->get_setting('ALERT_NOTIFICATION_TYPE');
	$alert_response = strtolower(str_replace(' ', '_', $alert_setting));
	return (!empty($alert_response) ? $alert_response : 'sweet_alert') ;
}


?>
