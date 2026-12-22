<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');


function getOptionValue($mailer_key,$option_key)
{
    $ci = &get_instance();
    $mailer_option = $ci->db->get_where('mailer_options',array('mailer_key' => $mailer_key,'m_option_key' =>$option_key))->row();
    return (!empty($mailer_option->option_value) ?  $mailer_option->option_value : '' );
}

function getMailerData($mailer_key)
{
    $ci = &get_instance();
    $mailer_data = $ci->db->get_where('mailers',array('mailer_key' => $mailer_key))->row();
    return $mailer_data;
}

function email_sender($mailer_key = 'DEFAULT_MAILER',$email_data=array())
{
 
	switch ($mailer_key) {
        case '1':
        break;
        default:
        $ci = &get_instance();
        $config = Array(
            'protocol' =>  'smtp', //'smtp',
            'smtp_host' => getOptionValue('OTHER_SMTP','SMTP_HOST'), //smtp.gmail.com',
            'smtp_port' => getOptionValue('OTHER_SMTP','SMTP_PORT'),//587,
            'smtp_user' => getOptionValue('OTHER_SMTP','SMTP_USERNAME'), //'support@shipinspectors.com', // change it to yours
            'smtp_pass' => getOptionValue('OTHER_SMTP','SMTP_PASSWORD'), // 'support@$2022@', // change it to yours
            'mailtype' => "html", //'html',
            'charset' => "utf-8",
            'wordwrap' => TRUE,
            // 'send_multipart' => TRUE,
            'smtp_crypto' => 'tls',
            'newline' => "\r\n"
        );
        $mailer_data = getMailerData('OTHER_SMTP');
        $ci->load->library('email');
        $ci->email->initialize($config);
        if (!empty($email_data['from_email']))
        {
            $ci->email->from($email_data['from_email'], !empty($email_data['from_name']) ? $email_data['from_name'] : '');
        }
        else
        {
            $ci->email->from($mailer_data->from_email, $mailer_data->from_name);
        }
        $ci->email->to($email_data['email_id']);
		if (!empty($email_data['cc_email'])) 
		{
			$ci->email->cc($email_data['cc_email']);
		}
		if (!empty($email_data['bcc_email'])) 
		{
			$ci->email->bcc($email_data['bcc_email']);
		}
        $ci->email->subject($email_data['email_subject']);
        $ci->email->message($email_data['email_body']);
        if (!empty($email_data['attachments']) && is_array($email_data['attachments']))
        {
            foreach ($email_data['attachments'] as $attachment)
            {
                if (is_string($attachment) && is_file($attachment))
                {
                    $ci->email->attach($attachment);
                }
            }
        }
        if ($ci->email->send()) 
        {
            return 1 ;
        }
        else
        {
            return 0 ; 
        }

    }
}

