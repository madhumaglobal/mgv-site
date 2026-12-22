<?php defined('BASEPATH') OR exit('No direct script access allowed');

$localhosts = array(
            '::1',
            '127.0.0.1',
            'localhost'
            );
$protocol = 'mail';
            if (in_array($_SERVER['REMOTE_ADDR'], $localhosts)) {
            $protocol = 'smtp';
            }

$config = Array(
	'protocol' =>  'smtp', //'smtp',
	'smtp_host' => "", //smtp.gmail.com',
	'smtp_port' => 587,//587,
	'smtp_user' => "", //'support@shipinspectors.com', // change it to yours
	'smtp_pass' => "", // 'support@$2022@', // change it to yours
	'mailtype' => "html", //'html',
	'charset' => "utf-8",
	'wordwrap' => TRUE,
	// 'send_multipart' => TRUE,
	'smtp_crypto' => 'tls',
	'newline' => "\r\n"
);
