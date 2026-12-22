<?php

(defined('BASEPATH')) OR exit('No direct script access allowed');

class Country extends MY_Controller {

    function __construct() {
        parent::__construct();
        redirectStaffNotLogin();
        $this->load->database();
        $this->load->model('qmcore/country_model');
    }

 


    /**
     * This function will Add And Delete of country
     *
     * @param integer $id its for country id 
     * @param integer $site_id  Use Condition for site wise country 
     * @param integer $status  country status 1 = add, 0 = delete  
     *
     * @author  Pawan Patidar
     * @return This will return Add and Update country
    */ 

    function add_country($country_code,$site_id,$status) {

    
            if (!empty($status)) 
            {
                $is_update = $this->country_model->AddCountries(array('site_id' => $site_id,'country_code'=>$country_code,'country'=>$_POST['country'],'phone_code'=>$_POST['phone_code']));

            }
            else
            {
                $is_update = $this->country_model->DeleteCountry($id,$site_id);
            
            }

            if (!empty($is_update)) 
            {
                exit();
            }
            else
            {
                echo json_encode(['status' => 400, 'msg' => lang('qmcore_countries_add_new_country_popup_msg_disable'), 'msg_type'=>get_alert_message_type()]);  
                exit();
            }

     }


      /**
     * This function will display add Country detail
     *
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'add_country_detail_model'
    */ 

    function add_country_model($m_subdomain)
    {
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');

        $licenses_details = $this->db->get('licenses')->row();
    
        //API URL
        $url = QM_MANAGER_API_END_POINT.'/api/Setting/getcountriesdetails';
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
    
        $data["countries_all_data"]  = (!empty($decode_result['data']) ? $decode_result['data'] : '' );
        $data["site_details"]  = get_site_details_by_msubdomain($m_subdomain);
        $data['m_subdomain'] = $m_subdomain;
        echo $this->load->view(ADMIN_THEME_PREFIX.$active_theme.'/qmcore/add_countries_detail_model', $data);
    }


}
