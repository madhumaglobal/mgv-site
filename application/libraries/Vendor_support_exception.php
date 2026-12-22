<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Vendor_support_exception extends RuntimeException
{
	private $http_status = 0;

	public function __construct($message = '', $http_status = 0, $previous = NULL)
	{
		parent::__construct($message, (int) $http_status, $previous);
		$this->http_status = (int) $http_status;
	}

	public function http_status()
	{
		return $this->http_status;
	}

	public function is_unauthorized()
	{
		return $this->http_status === 401;
	}
}
