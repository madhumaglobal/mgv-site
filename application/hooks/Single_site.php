<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Single_site
{
	public function rewrite_request()
	{
		require_once APPPATH.'helpers/mgv_urls.php';
		require_once APPPATH.'helpers/mgv_ecommerce_helper.php';
		mgv_rewrite_incoming_request();
		mgv_block_ecommerce_request();
	}

	public function publish_urls()
	{
		require_once APPPATH.'helpers/mgv_urls.php';
		$CI =& get_instance();
		$output = $CI->output->get_output();
		if ($output !== '')
		{
			$CI->output->set_output(mgv_publicize_text($output));
		}
	}
}
