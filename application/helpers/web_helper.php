<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

function getMenuDaynamicLang($field_name,$table_name,$id='')
{
	$site_id = cms_active_site();
	$CI =& get_instance();
	$get_lang = $CI->lang->lang();
	$active_theme = $CI->web_setting_model->getSiteWiseSetting('CMS_ACTIVE_THEME');

	if (!empty($id)){
		$get_lang_data = $CI->db->get_where('lang_data', array('field_name' => $field_name,'lang_code'=>$get_lang,'table_name'=>$table_name,'table_id'=>$id,'lang_type'=>'2','site_id'=> $site_id))->row();
		if (empty($get_lang_data)) {
			$get_data = $CI->db->get_where($table_name, array('id' => $id))->row();
		}
	}else{
		$get_lang_data =$CI->db->get_where('lang_data', array('field_name' => $field_name,'lang_code'=>$get_lang,'table_name'=>$table_name,'lang_type'=>'2','theme_unique_key'=>$active_theme,'site_id'=> $site_id))->row();
	}

	return (!empty($get_lang_data->lang_data) ? $get_lang_data->lang_data : (!empty($get_data->$field_name) ? $get_data->$field_name : '' ));
}


function getDaynamicLang($field_name,$table_name,$id='')
{
	$site_id = cms_active_site();
	$CI =& get_instance();
	$get_lang = $CI->lang->lang();
	$active_theme = $CI->web_setting_model->getSiteWiseSetting('CMS_ACTIVE_THEME');

	if (!empty($id)){
		$get_lang_data = $CI->db->get_where('lang_data', array('field_name' => $field_name,'lang_code'=>$get_lang,'table_name'=>$table_name,'table_id'=>$id,'lang_type'=>'1','site_id'=> $site_id))->row();
		if (empty($get_lang_data)) {
			$get_data = $CI->db->get_where($table_name, array('id' => $id))->row();
		}
	}else{
		$get_lang_data =$CI->db->get_where('lang_data', array('field_name' => $field_name,'lang_code'=>$get_lang,'table_name'=>$table_name,'lang_type'=>'1','theme_unique_key'=>$active_theme,'site_id'=> $site_id))->row();
	}

	return (!empty($get_lang_data->lang_data) ? $get_lang_data->lang_data : (!empty($get_data->$field_name) ? $get_data->$field_name : '' ));
}


function checkTemplateSectionFieldsData($coditions)
{
	
	$CI =& get_instance();
	$records_count = $CI->db->where(array('theme_unique_key' => $coditions['theme_unique_key'],
							 'template_key' => $coditions['template_key'],
							'section_key' => $coditions['section_key'],
							'level' => $coditions['level'],
							'field_number' => $coditions['field_number']

							))
			->get('content_template_section_fields')
			->row();
	return $records_count;
	 if(!empty($records_count))
		 return 1;
	 else
		 return 0;


}

function getLang()
{
	$CI =& get_instance();
	$lang = $CI->lang->lang();
	return strtolower($lang);
}



function webLang($text = null)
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
                        return $text;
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


function getSiteData()
{
   
        $CI =& get_instance();
        $CI->load->database();
       
        $CI->db->from('sites');
        $CI->db->like('domain',$_SERVER['HTTP_HOST']);
        $CI->db->where('main_site','1');
        $site_details = $CI->db->get()->row();
    if (!empty($site_details)) {
        return false;
    }else{
        $CI->db->from('sites');
        $CI->db->like('domain',$_SERVER['HTTP_HOST']);
        $site_details = $CI->db->get()->row();
        return (!empty($site_details->id) ? $site_details->id : '');
    }
}


function descriptionWithForm($description)
{
    if (function_exists('mgv_replace_contact_form_shortcodes'))
    {
        return mgv_replace_contact_form_shortcodes($description);
    }

    return $description;
}


function contains($str, array $arr)
{
    foreach($arr as $a) {
        if (stripos($str,$a) !== false) return true;
    }
    return false;
}
