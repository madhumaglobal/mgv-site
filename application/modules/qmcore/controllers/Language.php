<?php

(defined('BASEPATH')) OR exit('No direct script access allowed');

class Language extends MY_Controller {

    function __construct() {
        parent::__construct();
        redirectStaffNotLogin();
        $this->load->database();
        $this->load->model('qmcore/language_model');
    }

  
    /**
     *  This function will Add And Delete of Language
     *
     * @param integer $language_key its for Language language_key 
     * @param integer $site_id  Use Condition for site wise Language 
     * @param integer $status  Language status 1 = add, 0 = delete  
     *
     * @author  Pawan Patidar
     * @return This will return Add and Update Language
    */ 

    function add_language($language_key,$site_id,$status) {

        $multilingual_site = $this->setting_model->get_setting('MULTILINGUAL_SITE');
        $countrywise_multilingual_site = $this->setting_model->get_setting('COUNTRYWISE_MULTILINGUAL_SITE');
        $site_language_details = $this->language_model->countSiteAllLanguages($site_id); 
      
        if ((empty($multilingual_site) && empty($countrywise_multilingual_site)) && !empty($site_language_details))
        {
            echo json_encode(['status' => 400, 'msg' => lang('qmcore_languages_add_new_popup_msg_lng_disabled'), 'msg_type'=>get_alert_message_type()]);  
            exit();
        }
        else
        {
                if (!empty($status)) 
                {   
                    
                    if (empty($site_language_details)) 
                    {
                        $this->language_model->UpdateSiteLanguage($site_id,array('language_code'=>$language_key));
                    }
                    if (!empty($multilingual_site) && empty($countrywise_multilingual_site)) 
                    {
                        $getLanguage = $this->language_model->getLanguage(array('site_id' => $site_id,'lang_code' => $_POST['lang_code']));
                        
                        if (empty($getLanguage)) 
                        {
                            $is_update = $this->language_model->AddLanguage(array('site_id' => $site_id,'language_code'=>$language_key,'language_name'=>$_POST['language_name'],'country_code'=>$_POST['country_code'],'lang_code'=>$_POST['lang_code']));
                  
                        }
                        else
                        {
                            echo json_encode(['status' => 400, 'msg' => lang('qmcore_language_already_exists'), 'msg_type'=>get_alert_message_type()]);  
                            exit();
                        }
                        
                    }
                    else
                    {
                       
                        $is_update = $this->language_model->AddLanguage(array('site_id' => $site_id,'language_code'=>$language_key,'language_name'=>$_POST['language_name'],'country_code'=>$_POST['country_code'],'lang_code'=>$_POST['lang_code']));
                    }
                }
                else
                {
                    $is_update = $this->language_model->DeleteLanguage($language_key,$site_id);
                }
  
            
            if (!empty($is_update)) 
            {
            
                exit();

            }
            else
            {
                echo json_encode(['status' => 400, 'msg' => lang('qmcore_languages_add_new_popup_msg_lng_disabled'), 'msg_type'=>get_alert_message_type()]);  
                exit();
            }

        }
    }



    /**
     * This function will display add Language detail
     *
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'add_language_detail_model'
    */ 

    function add_language_model($m_subdomain)
    {
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');

        $licenses_details = $this->db->get('licenses')->row();
    
        //API URL
        $url = QM_MANAGER_API_END_POINT.'/api/Setting/getlanguagedetails';
        //API key
        $LicenseKey = $licenses_details->license_key; 
            
        //Auth credentials
        $username = QM_MANAGER_USERNAME;
        $password = QM_MANAGER_PASSWORD;

        //create a new cURL resource
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);
        curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array("qm-api-key: " . $LicenseKey));
        curl_setopt($ch, CURLOPT_USERPWD, "$username:$password");
        
        $result = curl_exec($ch);
        

        //close cURL resource
        curl_close($ch);

        $decode_result = json_decode($result,true);
        $data["language_all_data"]  = (!empty($decode_result['data']) ? $decode_result['data'] : '' );
        $data["site_details"]  = get_site_details_by_msubdomain($m_subdomain);
        $data['m_subdomain'] = $m_subdomain;
        echo $this->load->view(ADMIN_THEME_PREFIX.$active_theme.'/qmcore/add_language_detail_model', $data);
    }

}
