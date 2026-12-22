<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');


function lang($text = null)
{
	$ci =& get_instance();
    $ci->load->database();
    $table  = 'qm_lang_translation_v';
    $phrase = 'lang_key';
    $default_lang  = 'inter';

    //set language  
    $get_lang = $ci->lang->lang();
    if (!empty($get_lang)) {
        $language = $get_lang; 
    } else {
        $language = $default_lang; 
    } 
 
    if (!empty($text)) {
        if (LANGUAGE_LOG_API_CALL == '1') 
        {
            translation_log_api($text);
        }
        if ($ci->db->table_exists($table)) { 

            if ($ci->db->field_exists($phrase, $table)) { 

                if ($ci->db->field_exists($language, $table)) {

                    $row = $ci->db->select($language)
                          ->from($table)
                          ->where($phrase, $text)
                          ->get()
                          ->row(); 

                    if (!empty($row->$language)) {
                        return $row->$language;
                    } else {
                        if($language != $default_lang)
                        {
                            $row = $ci->db->select($default_lang)
                                  ->from($table)
                                  ->where($phrase, $text)
                                  ->get()
                                  ->row();
                                  if (!empty($row->$default_lang)) {
                                        return $row->$default_lang;
                                    }
                        }

                        if ($ci->db->field_exists('en-in', $table)) {
                            $fallback = $ci->db->select('en-in')
                                  ->from($table)
                                  ->where($phrase, $text)
                                  ->get()
                                  ->row();
                            if (!empty($fallback->{'en-in'})) {
                                return $fallback->{'en-in'};
                            }
                        }

                        return mgv_readable_lang($text);
                    }

                } else {
                    return false;
                }

            } else {
                return false;
            }

        } else {
            return false;
        }            
    } else {
        return false;
    }
	
	return $line;
}

function mgv_readable_lang($text)
{
	if (!is_string($text) || $text === '') {
		return $text;
	}

	if (strpos($text, '_') === false || preg_match('/\s/', $text)) {
		return $text;
	}

	if (!preg_match('/^[A-Za-z][A-Za-z0-9_]*(?:_[A-Za-z0-9]+)+$/', $text)) {
		return $text;
	}

	$label = strtolower($text);
	$label = preg_replace('/^(cms|qmcore|qmforms|qmform|users)_/', '', $label);
	$label = str_replace('_', ' ', $label);
	$label = preg_replace('/\s+/', ' ', trim($label));

	return ucwords($label);
}

function mgv_label_looks_like_key($value)
{
	return is_string($value) && preg_match('/^[A-Za-z][A-Za-z0-9]*(?:_[A-Za-z0-9]+)+$/', trim($value));
}

function mgv_display_label($value)
{
	$value = is_string($value) ? trim($value) : '';
	if ($value === '') {
		return '';
	}
	if (mgv_label_looks_like_key($value)) {
		return lang($value);
	}
	return $value;
}

function mgv_ensure_label_translation($key, $label, $module = 'CMS')
{
	$key = trim((string) $key);
	$label = trim((string) $label);
	if ($key === '' || $label === '') {
		return;
	}

	$ci =& get_instance();
	$row = $ci->db->where('lang_key', $key)->get('lang_translation')->row();
	if (empty($row)) {
		$ci->db->insert('lang_translation', array(
			'module_key' => $module,
			'lang_key' => $key,
			'user_updated' => 0,
			'inter' => $label,
			'en-in' => $label,
		));
		return;
	}

	if ((string) $row->inter !== $label) {
		$ci->db->where('lang_key', $key)->update('lang_translation', array(
			'inter' => $label,
			'en-in' => $label,
			'user_updated' => 1,
		));
	}
}

function mgv_resolve_label_key($posted, $prefix, $existing_key = '', $module = 'CMS')
{
	$posted = trim((string) $posted);
	$existing_key = trim((string) $existing_key);
	if ($posted === '') {
		return $existing_key;
	}

	if ($existing_key !== '') {
		$current = mgv_display_label($existing_key);
		if ($posted === $existing_key || $posted === $current) {
			if ($posted !== $existing_key) {
				mgv_ensure_label_translation($existing_key, $posted, $module);
			} elseif (mgv_label_looks_like_key($existing_key) && lang($existing_key) === $existing_key) {
				mgv_ensure_label_translation($existing_key, mgv_readable_lang($existing_key), $module);
			}
			return $existing_key;
		}

		if ( ! mgv_label_looks_like_key($posted)) {
			mgv_ensure_label_translation($existing_key, $posted, $module);
			return $existing_key;
		}

		return $posted;
	}

	if (mgv_label_looks_like_key($posted)) {
		if (lang($posted) === $posted) {
			mgv_ensure_label_translation($posted, mgv_readable_lang($posted), $module);
		}
		return $posted;
	}

	$slug = strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '_', $posted), '_'));
	if ($slug === '') {
		$slug = 'label';
	}
	$key = $prefix.$slug;
	mgv_ensure_label_translation($key, $posted, $module);
	return $key;
}

function str_replace_first($search_for, $replace_with, $in)
{
	$pos = strpos($in, $search_for);
	if($pos === false)
	{
		return $in;
	}
	else
	{
		return substr($in, 0, $pos) . $replace_with . substr($in, $pos + strlen($search_for), strlen($in));
	}
}

function get_lang()
{
	$CI =& get_instance();
	$lang = $CI->lang->lang();
	return strtolower($lang);
}


function translation_log_api($text = null)
{  
    $CI =& get_instance();
    $lang_translation_details = $CI->db->where('lang_key',$text)->get('lang_translation')->row();
    if (empty($lang_translation_details)) 
    {
        $licenses_details = $CI->db->get('licenses')->row();
        //API URL
        $url = QM_MANAGER_API_END_POINT.'/api/Langtranslation/getlangtranslationdetails';
        //API key
        $LicenseKey =  $licenses_details->license_key;
    
         //Auth credentials
         $username = QM_MANAGER_USERNAME;
         $password = QM_MANAGER_PASSWORD;
    
         //create a new cURL resource
         $ch = curl_init($url);
         curl_setopt($ch, CURLOPT_POST, 1);
         curl_setopt($ch, CURLOPT_TIMEOUT, 30);
         curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);
         curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
         curl_setopt($ch, CURLOPT_HTTPHEADER, array("qm-api-key: " . $LicenseKey,"lang_key: ".$text));
         curl_setopt($ch, CURLOPT_USERPWD, "$username:$password");
         
         
         $result = curl_exec($ch);
         //close cURL resource
         curl_close($ch);
      
         $decode_result = json_decode($result,true);
         $get_global_langtranslation_data = (!empty($decode_result['data']) ? $decode_result['data'] : '' );
      
    
        if (!empty($get_global_langtranslation_data))
        {
            unset($get_global_langtranslation_data['id']);
            unset($get_global_langtranslation_data['is_used']);
            $CI->db->insert('lang_translation', $get_global_langtranslation_data);
        }
    }

}

function translation_log_api_old($text = null)
{   
        $CI =& get_instance();
    
        $licenses_details = $CI->db->get('licenses')->row();
        //API URL
        $url = QM_MANAGER_API_END_POINT.'/api/Langtranslation/getlangtranslationdetails';
        //API key
        $LicenseKey =  $licenses_details->license_key;
    
        //Auth credentials
        $username = QM_MANAGER_USERNAME;
        $password = QM_MANAGER_PASSWORD;

        //create a new cURL resource
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);
        curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array("qm-api-key: " . $LicenseKey,"lang_key: ".$text));
        curl_setopt($ch, CURLOPT_USERPWD, "$username:$password");
        
        
        $result = curl_exec($ch);
        //close cURL resource
        curl_close($ch);

        $decode_result = json_decode($result,true);
        $get_global_langtranslation_data = (!empty($decode_result['data']) ? $decode_result['data'] : '' );
        
        if (!empty($get_global_langtranslation_data))
        {
            
            $lang_translation_details = $CI->db->where('lang_key',$text)->get('lang_translation')->row();
      
            if (empty($lang_translation_details)) 
            {
                unset($get_global_langtranslation_data['id']);
                unset($get_global_langtranslation_data['is_used']);
                $CI->db->insert('lang_translation', $get_global_langtranslation_data);
            }

            $licenses_details = $CI->db->get('licenses')->row();
            //API URL
            $url = QM_MANAGER_API_END_POINT.'/api/Langtranslation/updatelangtranslationdetails';
            //API key
            $LicenseKey =  $licenses_details->license_key;
        
            //Auth credentials
            $username = QM_MANAGER_USERNAME;
            $password = QM_MANAGER_PASSWORD;

            //create a new cURL resource
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_TIMEOUT, 30);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);
            curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array("qm-api-key: " . $LicenseKey,"lang_key: ".$text));
            curl_setopt($ch, CURLOPT_USERPWD, "$username:$password");
            
            
            $result = curl_exec($ch);
            //close cURL resource
            curl_close($ch);


        }
        else
        {


            $licenses_details = $CI->db->get('licenses')->row();
            //API URL
            $url = QM_MANAGER_API_END_POINT.'/api/Langtranslation/updatelangtranslationlogdetails';
            //API key
            $LicenseKey =  $licenses_details->license_key;
        
            //Auth credentials
            $username = QM_MANAGER_USERNAME;
            $password = QM_MANAGER_PASSWORD;

            //create a new cURL resource
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_TIMEOUT, 30);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);
            curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array("qm-api-key: " . $LicenseKey,"lang_key: ".$text));
            curl_setopt($ch, CURLOPT_USERPWD, "$username:$password");
            
            
            $result = curl_exec($ch);
            //close cURL resource
            curl_close($ch);


        }

    
}

/* End of file MY_language_helper.php */
/* Location: ./application/helpers/MY_language_helper */ 
