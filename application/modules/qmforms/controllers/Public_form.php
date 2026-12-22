<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Public_form extends MY_Controller {

	function __construct()
	{
		parent::__construct();
		$this->load->database();
		$this->load->helper('mgv_contact_form');
	}

	function submit()
	{
		header('Content-Type: application/json; charset=utf-8');
		echo json_encode(mgv_submit_contact_form());
		exit();
	}
}
