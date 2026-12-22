<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Contact Form 7-style contact forms for MGV Site.
 */

function mgv_contact_form_admin_url($m_subdomain, $path = '')
{
	$path = trim((string) $path, '/');
	$internal = 'qm/site/'.$m_subdomain.'/qmforms'.($path !== '' ? '/'.$path : '');
	return site_url($internal);
}

function mgv_contact_form_default_template()
{
	return "<label> Your name\n    [text* your-name autocomplete:name] </label>\n\n<label> Your email\n    [email* your-email autocomplete:email] </label>\n\n<label> Subject\n    [text* your-subject] </label>\n\n<label> Your message (optional)\n    [textarea your-message] </label>\n\n[submit \"Send\"]";
}

function mgv_contact_form_default_mail($title = 'Contact Form')
{
	$site = defined('SYS_NAME') ? SYS_NAME : 'MGV Site';
	return array(
		'email_id' => '',
		'mail_from' => $site.' <noreply@localhost>',
		'email_subject' => $site.' "[your-subject]"',
		'cc_email' => '',
		'bcc_email' => '',
		'email_body' => "From: [your-name] <[your-email]>\nSubject: [your-subject]\n\nMessage Body:\n[your-message]\n\n-- \nThis e-mail was sent from a contact form on ".$site." (".$title.")",
	);
}

function mgv_contact_form_default_messages()
{
	return array(
		'mail_sent_ok' => 'Thank you for your message. It has been sent.',
		'mail_sent_ng' => 'There was an error trying to send your message. Please try again later.',
		'validation_error' => 'One or more fields have an error. Please check and try again.',
		'spam' => 'There was an error trying to send your message. Please try again later.',
		'accept_terms' => 'You must accept the terms and conditions before sending your message.',
		'invalid_required' => 'Please fill out this field.',
		'invalid_too_long' => 'This field has a too long input.',
		'invalid_too_short' => 'This field has a too short input.',
		'invalid_email' => 'Please enter an email address.',
		'invalid_url' => 'Please enter a URL.',
		'invalid_tel' => 'Please enter a telephone number.',
		'invalid_number' => 'Please enter a number.',
		'invalid_date' => 'Please enter a date in YYYY-MM-DD format.',
		'quiz_answer_not_correct' => 'Your answer is not correct.',
		'upload_failed' => 'There was an unknown error uploading the file.',
	);
}

function mgv_ensure_contact_form_schema()
{
	static $ready = FALSE;
	if ($ready)
	{
		return;
	}

	$CI =& get_instance();
	if (empty($CI->db) || ! $CI->db->table_exists('qm_forms'))
	{
		return;
	}

	$columns = array(
		'form_template' => 'MEDIUMTEXT NULL',
		'mail_from' => 'VARCHAR(255) NULL',
		'messages' => 'TEXT NULL',
		'additional_settings' => 'TEXT NULL',
	);
	foreach ($columns as $column => $definition)
	{
		if ( ! $CI->db->field_exists($column, 'qm_forms'))
		{
			$CI->db->query('ALTER TABLE `qm_forms` ADD `'.$column.'` '.$definition);
		}
	}

	if ( ! $CI->db->table_exists('contact_form_submissions'))
	{
		$CI->db->query("CREATE TABLE `contact_form_submissions` (
			`id` int NOT NULL AUTO_INCREMENT,
			`form_id` int NOT NULL,
			`submitted_data` mediumtext,
			`mail_status` varchar(32) DEFAULT NULL,
			`remote_ip` varchar(64) DEFAULT NULL,
			`created_at` datetime DEFAULT NULL,
			PRIMARY KEY (`id`),
			KEY `form_id` (`form_id`)
		) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
	}

	mgv_seed_contact_forms();
	mgv_ensure_contact_form_labels();
	$ready = TRUE;
}

function mgv_ensure_contact_form_labels()
{
	if ( ! function_exists('mgv_ensure_label_translation'))
	{
		return;
	}

	$labels = array(
		'nav_site_qm_forms' => 'Contact',
		'qmforms_module' => 'Contact Form',
		'qmforms_forms_list_title' => 'Contact Forms',
		'qmforms_add_new_form_title' => 'Add New Contact Form',
		'qmforms_edit_form_title' => 'Edit Contact Form',
		'cms_comp_set_type_qm_form' => 'Contact Form',
	);
	foreach ($labels as $key => $label)
	{
		mgv_ensure_label_translation($key, $label, 'QMFORMS');
	}
}

function mgv_seed_contact_forms()
{
	$CI =& get_instance();
	$forms = $CI->db->get('qm_forms')->result();
	$defaults = mgv_contact_form_default_mail();
	$messages = json_encode(mgv_contact_form_default_messages());

	foreach ($forms as $form)
	{
		$update = array();
		if (empty($form->form_template))
		{
			$update['form_template'] = mgv_contact_form_default_template();
		}
		if (empty($form->form_code))
		{
			$update['form_code'] = 'QM_FORM_'.$form->id;
		}
		if (empty($form->email_subject))
		{
			$mail = mgv_contact_form_default_mail(! empty($form->title) ? $form->title : 'Contact Form');
			$update['email_subject'] = $mail['email_subject'];
			$update['email_body'] = $mail['email_body'];
			$update['mail_from'] = $mail['mail_from'];
		}
		if (empty($form->mail_from))
		{
			$update['mail_from'] = $defaults['mail_from'];
		}
		if (empty($form->messages))
		{
			$update['messages'] = $messages;
		}
		if ( ! empty($update))
		{
			$CI->db->where('id', $form->id)->update('qm_forms', $update);
		}
	}

	if ($CI->db->table_exists('content') && $CI->db->table_exists('content_components') && $CI->db->table_exists('content_component_meta'))
	{
		$contact = $CI->db->where('slug', 'contact-us')->where('content_type_key', 'PAGES')->get('content')->row();
		if ( ! empty($contact->id))
		{
			$components = $CI->db->where('content_id', $contact->id)->where('component_key', 'CUSTOM_HTML_CODE')->get('content_components')->result();
			foreach ($components as $component)
			{
				$row = $CI->db->where('content_component_id', $component->id)
					->where('component_setup_key', 'CONTENT_CUSTOM_HTML_CODE')
					->get('content_component_meta')
					->row();
				if ( ! empty($row->comp_meta_value_inter) && strpos($row->comp_meta_value_inter, '[contact-form') === FALSE)
				{
					$html = json_encode('<div class="container py-4"><p>Send us a message and we will get back to you.</p>[contact-form id="1" title="Contact Form"]</div>');
					$CI->db->where('id', $row->id)->update('content_component_meta', array(
						'comp_meta_value_inter' => $html,
					));
				}
			}
		}
	}
}

function mgv_contact_form_messages($form)
{
	$defaults = mgv_contact_form_default_messages();
	if (empty($form->messages))
	{
		return $defaults;
	}
	$decoded = json_decode($form->messages, TRUE);
	if ( ! is_array($decoded))
	{
		return $defaults;
	}
	return array_merge($defaults, $decoded);
}

function mgv_contact_form_shortcode($form)
{
	$id = ! empty($form->id) ? (int) $form->id : 0;
	$title = ! empty($form->title) ? $form->title : 'Contact Form';
	return '[contact-form id="'.$id.'" title="'.str_replace('"', '', $title).'"]';
}

function mgv_parse_contact_form_tags($template)
{
	$tags = array();
	if ( ! preg_match_all('/\[([a-zA-Z][a-zA-Z0-9_-]*)(\*)?(?:\s+([^\]]+))?\]/', (string) $template, $matches, PREG_SET_ORDER))
	{
		return $tags;
	}

	foreach ($matches as $match)
	{
		$type = strtolower($match[1]);
		$required = ! empty($match[2]);
		$rest = isset($match[3]) ? trim($match[3]) : '';
		$name = '';
		$options = array();
		$values = array();

		if ($type === 'submit')
		{
			if (preg_match('/"([^"]*)"/', $rest, $label))
			{
				$values[] = $label[1];
			}
			$tags[] = array(
				'raw' => $match[0],
				'type' => 'submit',
				'required' => FALSE,
				'name' => 'submit',
				'options' => $options,
				'values' => $values,
			);
			continue;
		}

		if (preg_match('/^([a-zA-Z][a-zA-Z0-9_-]*)(.*)$/', $rest, $name_match))
		{
			$name = $name_match[1];
			$rest = trim($name_match[2]);
		}

		if ($rest !== '' && preg_match_all('/([a-zA-Z][a-zA-Z0-9_-]*):([^\s"\']+)|"([^"]*)"|\'([^\']*)\'|([^\s]+)/', $rest, $opt_matches, PREG_SET_ORDER))
		{
			foreach ($opt_matches as $opt)
			{
				if ($opt[1] !== '')
				{
					$options[$opt[1]] = $opt[2];
				}
				elseif ($opt[3] !== '')
				{
					$values[] = $opt[3];
				}
				elseif ($opt[4] !== '')
				{
					$values[] = $opt[4];
				}
				elseif ($opt[5] !== '')
				{
					$options[$opt[5]] = TRUE;
				}
			}
		}

		$tags[] = array(
			'raw' => $match[0],
			'type' => $type,
			'required' => $required,
			'name' => $name,
			'options' => $options,
			'values' => $values,
		);
	}

	return $tags;
}

function mgv_contact_form_field_html($tag)
{
	$type = $tag['type'];
	$name = htmlspecialchars($tag['name'], ENT_QUOTES, 'UTF-8');
	$required = ! empty($tag['required']);
	$options = $tag['options'];
	$values = $tag['values'];
	$id = ! empty($options['id']) ? $options['id'] : $tag['name'];
	$class = 'mgv-cf7-form-control wpcf7-form-control';
	if ( ! empty($options['class']))
	{
		$class .= ' '.$options['class'];
	}
	$placeholder = '';
	if ( ! empty($values[0]) && in_array($type, array('text', 'email', 'url', 'tel', 'number', 'date', 'textarea'), TRUE) && empty($options['placeholder']))
	{
		// Quoted values on input tags are treated as default values in CF7 when used that way.
	}
	if ( ! empty($options['placeholder']))
	{
		$placeholder = $options['placeholder'];
	}

	$attrs = ' name="'.$name.'" id="'.htmlspecialchars($id, ENT_QUOTES, 'UTF-8').'" class="'.htmlspecialchars($class, ENT_QUOTES, 'UTF-8').'"';
	if ($required)
	{
		$attrs .= ' aria-required="true"';
	}
	if ($placeholder !== '')
	{
		$attrs .= ' placeholder="'.htmlspecialchars($placeholder, ENT_QUOTES, 'UTF-8').'"';
	}
	if ( ! empty($options['autocomplete']))
	{
		$attrs .= ' autocomplete="'.htmlspecialchars($options['autocomplete'], ENT_QUOTES, 'UTF-8').'"';
	}

	$wrap_start = '<span class="wpcf7-form-control-wrap" data-name="'.$name.'">';
	$wrap_end = '</span>';

	switch ($type)
	{
		case 'textarea':
			return $wrap_start.'<textarea'.$attrs.' rows="6"></textarea>'.$wrap_end;
		case 'email':
		case 'url':
		case 'tel':
		case 'number':
		case 'date':
		case 'text':
			$input_type = ($type === 'text') ? 'text' : $type;
			return $wrap_start.'<input type="'.$input_type.'"'.$attrs.' value="">'.$wrap_end;
		case 'select':
		case 'dropdown':
			$html = $wrap_start.'<select'.$attrs.'>';
			if ( ! $required)
			{
				$html .= '<option value="">—</option>';
			}
			foreach ($values as $value)
			{
				$html .= '<option value="'.htmlspecialchars($value, ENT_QUOTES, 'UTF-8').'">'.htmlspecialchars($value, ENT_QUOTES, 'UTF-8').'</option>';
			}
			return $html.'</select>'.$wrap_end;
		case 'checkbox':
		case 'radio':
			$html = $wrap_start.'<span class="wpcf7-'.$type.'">';
			foreach ($values as $index => $value)
			{
				$input_name = ($type === 'checkbox') ? $name.'[]' : $name;
				$html .= '<label><input type="'.$type.'" name="'.$input_name.'" value="'.htmlspecialchars($value, ENT_QUOTES, 'UTF-8').'"> <span>'.htmlspecialchars($value, ENT_QUOTES, 'UTF-8').'</span></label>';
			}
			return $html.'</span>'.$wrap_end;
		case 'acceptance':
			return $wrap_start.'<label><input type="checkbox" name="'.$name.'" value="1"> <span>'.(! empty($values[0]) ? htmlspecialchars($values[0], ENT_QUOTES, 'UTF-8') : 'I accept the terms').'</span></label>'.$wrap_end;
		case 'quiz':
			$question = ! empty($values[0]) ? $values[0] : '1 + 1 = ?';
			$parts = explode('|', $question);
			return $wrap_start.'<label class="mgv-cf7-quiz-label">'.htmlspecialchars($parts[0], ENT_QUOTES, 'UTF-8').'</label> <input type="text"'.$attrs.' value="">'.$wrap_end;
		case 'file':
			if ( ! empty($options['filetypes']))
			{
				$accept = array();
				foreach (preg_split('/[|,]/', $options['filetypes']) as $ext)
				{
					$ext = strtolower(trim($ext, " \t."));
					if ($ext !== '')
					{
						$accept[] = '.'.$ext;
					}
				}
				if ( ! empty($accept))
				{
					$attrs .= ' accept="'.htmlspecialchars(implode(',', $accept), ENT_QUOTES, 'UTF-8').'"';
				}
			}
			return $wrap_start.'<input type="file"'.$attrs.'>'.$wrap_end;
		case 'submit':
			$label = ! empty($values[0]) ? $values[0] : 'Send';
			return '<input type="submit" value="'.htmlspecialchars($label, ENT_QUOTES, 'UTF-8').'" class="wpcf7-form-control wpcf7-submit mgv-cf7-submit">';
		default:
			return '';
	}
}

function mgv_render_contact_form($form_id)
{
	mgv_ensure_contact_form_schema();
	$CI =& get_instance();
	$form = $CI->db->where('id', (int) $form_id)->get('qm_forms')->row();
	if (empty($form))
	{
		return '';
	}

	$template = ! empty($form->form_template) ? $form->form_template : mgv_contact_form_default_template();
	$tags = mgv_parse_contact_form_tags($template);
	$html = $template;
	foreach ($tags as $tag)
	{
		$html = preg_replace('/'.preg_quote($tag['raw'], '/').'/', mgv_contact_form_field_html($tag), $html, 1);
	}

	$unit = 'wpcf7-f'.(int) $form->id;
	$nonce = mgv_contact_form_nonce((int) $form->id);
	$action = base_url('contact-form-submit');

	$out = '<div class="wpcf7 mgv-cf7" id="'.$unit.'">';
	$out .= '<form action="'.htmlspecialchars($action, ENT_QUOTES, 'UTF-8').'" method="post" enctype="multipart/form-data" class="wpcf7-form init" novalidate="novalidate" data-form-id="'.(int) $form->id.'">';
	$out .= '<input type="hidden" name="_wpcf7" value="'.(int) $form->id.'">';
	$out .= '<input type="hidden" name="_mgv_cf_nonce" value="'.htmlspecialchars($nonce, ENT_QUOTES, 'UTF-8').'">';
	$out .= '<div class="mgv-cf7-hp" hidden aria-hidden="true"><input type="text" name="_mgv_hp" value="" tabindex="-1" autocomplete="off" aria-hidden="true"></div>';
	$out .= $html;
	$out .= '<div class="wpcf7-response-output" aria-hidden="true"></div>';
	$out .= '</form></div>';
	return $out;
}

function mgv_contact_form_nonce($form_id)
{
	$CI =& get_instance();
	$key = 'mgv_cf7_nonce_'.$form_id;
	$nonce = $CI->session->userdata($key);
	if (empty($nonce))
	{
		$nonce = bin2hex(random_bytes(16));
		$CI->session->set_userdata($key, $nonce);
	}
	return $nonce;
}

function mgv_replace_contact_form_shortcodes($content)
{
	if ($content === NULL || $content === '')
	{
		return $content;
	}

	mgv_ensure_contact_form_schema();
	$CI =& get_instance();
	$forms = $CI->db->get('qm_forms')->result();
	$by_id = array();
	foreach ($forms as $form)
	{
		$by_id[(int) $form->id] = $form;
	}

	$content = preg_replace_callback('/\[(?:contact-form|contact-form-7)(?:\s+[^\]]*)?\]/i', function ($match) use ($by_id) {
		$id = 0;
		if (preg_match('/id=["\']?(\d+)/i', $match[0], $id_match))
		{
			$id = (int) $id_match[1];
		}
		if ($id && isset($by_id[$id]))
		{
			return mgv_render_contact_form($id);
		}
		return $match[0];
	}, $content);

	foreach ($forms as $form)
	{
		$code = ! empty($form->form_code) ? $form->form_code : 'QM_FORM_'.$form->id;
		$content = str_ireplace('['.$code.']', mgv_render_contact_form($form->id), $content);
		$content = str_ireplace('[QM_FORM_'.$form->id.']', mgv_render_contact_form($form->id), $content);
	}

	return $content;
}

function mgv_contact_form_posted_value($name)
{
	$CI =& get_instance();
	$value = $CI->input->post($name);
	if (is_array($value))
	{
		return implode(', ', array_map('trim', $value));
	}
	return is_string($value) ? trim($value) : '';
}

function mgv_replace_contact_form_mail_tags($text, $posted, $form)
{
	$site = defined('SYS_NAME') ? SYS_NAME : 'MGV Site';
	$replacements = array(
		'[_site_title]' => $site,
		'[_site_url]' => base_url(),
		'[_site_admin_email]' => ! empty($form->email_id) ? $form->email_id : '',
		'[_date]' => date('Y-m-d'),
		'[_time]' => date('H:i:s'),
		'[_remote_ip]' => isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '',
		'[_user_agent]' => isset($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : '',
		'[_contact_form_title]' => ! empty($form->title) ? $form->title : '',
	);
	foreach ($posted as $key => $value)
	{
		$replacements['['.$key.']'] = $value;
	}
	return strtr((string) $text, $replacements);
}

function mgv_contact_form_smtp_ready()
{
	if ( ! function_exists('getOptionValue'))
	{
		$CI =& get_instance();
		$CI->load->helper('email');
	}
	$host = function_exists('getOptionValue') ? getOptionValue('OTHER_SMTP', 'SMTP_HOST') : '';
	return $host !== '';
}

function mgv_contact_form_file_limit_bytes($tag)
{
	$limit = ! empty($tag['options']['limit']) ? strtolower((string) $tag['options']['limit']) : '2mb';
	if (preg_match('/^(\d+(?:\.\d+)?)(kb|mb|b)?$/', $limit, $match))
	{
		$size = (float) $match[1];
		$unit = isset($match[2]) ? $match[2] : 'b';
		if ($unit === 'mb')
		{
			return (int) round($size * 1048576);
		}
		if ($unit === 'kb')
		{
			return (int) round($size * 1024);
		}
		return (int) round($size);
	}
	return 2097152;
}

function mgv_contact_form_allowed_extensions($tag)
{
	$default = array('jpg', 'jpeg', 'png', 'gif', 'pdf', 'txt', 'doc', 'docx', 'zip');
	if (empty($tag['options']['filetypes']))
	{
		return $default;
	}
	$allowed = array();
	foreach (preg_split('/[|,]/', (string) $tag['options']['filetypes']) as $ext)
	{
		$ext = strtolower(trim($ext, " \t."));
		if ($ext !== '' && in_array($ext, $default, TRUE))
		{
			$allowed[] = $ext;
		}
	}
	return ! empty($allowed) ? $allowed : $default;
}

function mgv_contact_form_inspect_upload($tag)
{
	$name = $tag['name'];
	$result = array(
		'ok' => TRUE,
		'empty' => TRUE,
		'original' => '',
		'tmp' => '',
		'ext' => '',
		'error' => '',
	);

	if (empty($_FILES[$name]) || ! is_array($_FILES[$name]))
	{
		return $result;
	}

	$file = $_FILES[$name];
	$error = isset($file['error']) ? (int) $file['error'] : UPLOAD_ERR_NO_FILE;
	if ($error === UPLOAD_ERR_NO_FILE || empty($file['name']))
	{
		return $result;
	}

	$result['empty'] = FALSE;
	$result['original'] = basename((string) $file['name']);
	$result['tmp'] = isset($file['tmp_name']) ? (string) $file['tmp_name'] : '';
	$result['ext'] = strtolower(pathinfo($result['original'], PATHINFO_EXTENSION));

	if ($error !== UPLOAD_ERR_OK || $result['tmp'] === '' || ! is_uploaded_file($result['tmp']))
	{
		$result['ok'] = FALSE;
		$result['error'] = 'upload_failed';
		return $result;
	}

	$size = isset($file['size']) ? (int) $file['size'] : 0;
	if ($size <= 0 || $size > mgv_contact_form_file_limit_bytes($tag))
	{
		$result['ok'] = FALSE;
		$result['error'] = 'upload_failed';
		return $result;
	}

	if ($result['ext'] === '' || ! in_array($result['ext'], mgv_contact_form_allowed_extensions($tag), TRUE))
	{
		$result['ok'] = FALSE;
		$result['error'] = 'upload_failed';
		return $result;
	}

	return $result;
}

function mgv_contact_form_store_upload($inspect)
{
	$dir = FCPATH.'uploads/qm/contact-forms';
	if ( ! is_dir($dir))
	{
		mkdir($dir, 0755, TRUE);
	}
	$index = $dir.'/index.html';
	if ( ! is_file($index))
	{
		file_put_contents($index, "<!DOCTYPE html>\n<html><head><title>403 Forbidden</title></head><body><p>Directory access is forbidden.</p></body></html>\n");
	}

	$stored = bin2hex(random_bytes(16)).'.'.$inspect['ext'];
	$path = $dir.'/'.$stored;
	if ( ! move_uploaded_file($inspect['tmp'], $path))
	{
		return FALSE;
	}
	return $path;
}

function mgv_contact_form_parse_from($from)
{
	$from = trim((string) $from);
	$email = '';
	$name = '';
	if (preg_match('/^(.*)<([^>]+)>$/', $from, $match))
	{
		$name = trim($match[1], " \t\"'");
		$email = trim($match[2]);
	}
	elseif (filter_var($from, FILTER_VALIDATE_EMAIL))
	{
		$email = $from;
	}
	return array($email, $name);
}

function mgv_submit_contact_form()
{
	mgv_ensure_contact_form_schema();
	$CI =& get_instance();
	$form_id = (int) $CI->input->post('_wpcf7');
	$form = $CI->db->where('id', $form_id)->get('qm_forms')->row();
	$messages = mgv_contact_form_messages($form ? $form : (object) array());

	$response = array(
		'into' => '#wpcf7-f'.$form_id,
		'status' => 'validation_failed',
		'message' => $messages['validation_error'],
		'invalid_fields' => array(),
	);

	if (empty($form))
	{
		$response['status'] = 'spam';
		$response['message'] = $messages['spam'];
		return $response;
	}

	$nonce = (string) $CI->input->post('_mgv_cf_nonce');
	if ($nonce === '' || $nonce !== mgv_contact_form_nonce($form_id))
	{
		$response['status'] = 'spam';
		$response['message'] = $messages['spam'];
		return $response;
	}

	if (trim((string) $CI->input->post('_mgv_hp')) !== '')
	{
		$response['status'] = 'spam';
		$response['message'] = $messages['spam'];
		return $response;
	}

	$template = ! empty($form->form_template) ? $form->form_template : mgv_contact_form_default_template();
	$tags = mgv_parse_contact_form_tags($template);
	$posted = array();
	$invalid = array();
	$pending_files = array();

	foreach ($tags as $tag)
	{
		if (in_array($tag['type'], array('submit'), TRUE) || $tag['name'] === '')
		{
			continue;
		}

		$field_error = '';
		$value = '';

		if ($tag['type'] === 'file')
		{
			$inspect = mgv_contact_form_inspect_upload($tag);
			if ( ! $inspect['ok'])
			{
				$field_error = $messages['upload_failed'];
			}
			elseif ( ! empty($tag['required']) && ! empty($inspect['empty']))
			{
				$field_error = $messages['invalid_required'];
			}
			elseif (empty($inspect['empty']))
			{
				$value = $inspect['original'];
				$pending_files[$tag['name']] = $inspect;
			}
		}
		else
		{
			$value = mgv_contact_form_posted_value($tag['name']);
			if ( ! empty($tag['required']) && $value === '')
			{
				$field_error = ($tag['type'] === 'acceptance') ? $messages['accept_terms'] : $messages['invalid_required'];
			}
			elseif ($value !== '' && $tag['type'] === 'email' && ! filter_var($value, FILTER_VALIDATE_EMAIL))
			{
				$field_error = $messages['invalid_email'];
			}
			elseif ($value !== '' && $tag['type'] === 'url' && ! filter_var($value, FILTER_VALIDATE_URL))
			{
				$field_error = $messages['invalid_url'];
			}
			elseif ($value !== '' && $tag['type'] === 'tel' && ! preg_match('/^[0-9+\-\s().]{6,}$/', $value))
			{
				$field_error = $messages['invalid_tel'];
			}
			elseif ($value !== '' && $tag['type'] === 'number' && ! is_numeric($value))
			{
				$field_error = $messages['invalid_number'];
			}
			elseif ($value !== '' && $tag['type'] === 'date' && ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $value))
			{
				$field_error = $messages['invalid_date'];
			}
			elseif ($tag['type'] === 'quiz' && ! empty($tag['values'][0]))
			{
				$parts = explode('|', $tag['values'][0]);
				$answer = isset($parts[1]) ? trim($parts[1]) : '';
				if ($answer !== '' && strcasecmp($value, $answer) !== 0)
				{
					$field_error = $messages['quiz_answer_not_correct'];
				}
			}
		}

		$posted[$tag['name']] = $value;
		if ($field_error !== '')
		{
			$invalid[] = array(
				'field' => $tag['name'],
				'message' => $field_error,
			);
		}
	}

	if ( ! empty($invalid))
	{
		$response['invalid_fields'] = $invalid;
		return $response;
	}

	$attachments = array();
	foreach ($pending_files as $field_name => $inspect)
	{
		$stored = mgv_contact_form_store_upload($inspect);
		if ($stored === FALSE)
		{
			$response['status'] = 'mail_failed';
			$response['message'] = $messages['upload_failed'];
			$response['invalid_fields'][] = array(
				'field' => $field_name,
				'message' => $messages['upload_failed'],
			);
			return $response;
		}
		$attachments[] = $stored;
		$posted[$field_name] = $inspect['original'];
	}

	$additional = (string) $form->additional_settings;
	$skip_mail = (bool) preg_match('/skip_mail\s*:\s*on/i', $additional);
	$mail_status = 'stored';
	$mail_ok = TRUE;

	if ( ! $skip_mail && mgv_contact_form_smtp_ready())
	{
		$CI->load->helper('email');
		$to = ! empty($form->email_id) ? $form->email_id : '';
		$to = mgv_replace_contact_form_mail_tags($to, $posted, $form);
		$subject = mgv_replace_contact_form_mail_tags(! empty($form->email_subject) ? $form->email_subject : '', $posted, $form);
		$body = mgv_replace_contact_form_mail_tags(! empty($form->email_body) ? $form->email_body : '', $posted, $form);
		$body = nl2br(htmlspecialchars($body, ENT_QUOTES, 'UTF-8'));
		list($from_email, $from_name) = mgv_contact_form_parse_from(mgv_replace_contact_form_mail_tags(! empty($form->mail_from) ? $form->mail_from : '', $posted, $form));
		if ($to !== '')
		{
			$mail_ok = (bool) email_sender('default', array(
				'email_id' => $to,
				'cc_email' => ! empty($form->cc_email) ? $form->cc_email : '',
				'bcc_email' => ! empty($form->bcc_email) ? $form->bcc_email : '',
				'email_subject' => $subject,
				'email_body' => $body,
				'from_email' => $from_email,
				'from_name' => $from_name,
				'attachments' => $attachments,
			));
			$mail_status = $mail_ok ? 'sent' : 'failed';
		}
	}

	$CI->db->insert('contact_form_submissions', array(
		'form_id' => $form_id,
		'submitted_data' => json_encode($posted),
		'mail_status' => $mail_status,
		'remote_ip' => isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '',
		'created_at' => date('Y-m-d H:i:s'),
	));

	if ( ! $mail_ok)
	{
		$response['status'] = 'mail_failed';
		$response['message'] = $messages['mail_sent_ng'];
		return $response;
	}

	$response['status'] = 'mail_sent';
	$response['message'] = $messages['mail_sent_ok'];
	return $response;
}
