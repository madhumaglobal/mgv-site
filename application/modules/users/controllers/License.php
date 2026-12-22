<?php

(defined('BASEPATH')) OR exit('No direct script access allowed');

class License extends MY_Controller {

    function __construct() {
        parent::__construct();
        $this->load->database();
        redirectStaffNotLogin();
        $this->load->model('users/license_model');
    }

    /**
     *  This function will Update of License Key
     *
     * @author  Pawan Patidar
     * @return This will return Update License Key
    */ 


    function updateLicenseKeyDetails() 
    {

        $licenses_details = $this->db->get('licenses')->row();

        //API URL
        $url = QM_MANAGER_API_END_POINT.'/api/License/validitycheck';
        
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

        if (!empty($decode_result['status']) && ($decode_result['status'] == 1)) 
        {

            $this->license_model->updateLicenseData($licenses_details->id,$decode_result['data'][0]);

            echo 'License is Valid. Update Successfully';
            die();  
            
        }
        else
        {
            print_r($result);
            die();
        } 
    
    }


    function addLicenseKeyDetails($m_subdomain) 
    {
        if(!empty($_POST))
        {   
            
            $this->form_validation->set_rules('email_id', lang('email_id'), 'required', array('required' => lang('users_invalid_email_id')));
            $this->form_validation->set_rules('licenses_key', lang('licenses_key'), 'required', array('required' => lang('users_invalid_license_key')));
                if ($this->form_validation->run() == true) 
                {            
                    if (!empty($_POST['email_id'])) 
                    {
                        $this->db->where('id',$_SESSION['id'])->update('users', array('email_id'=>$_POST['email_id']));
                    }   
                    
                    //API URL
                    $url = QM_MANAGER_API_END_POINT.'/api/License/validitycheck';
        
                    //API key
                    $LicenseKey = $_POST['licenses_key'];
            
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
             
                    if (!empty($decode_result['status']) && ($decode_result['status'] == 1)) 
                    {
                        if (!empty($_POST['licenses_id'])) 
                        {
                            $is_add = $this->license_model->updateLicenseData($_POST['licenses_id'],$decode_result['data'][0]);
                        
                        }
                        else
                        {
                            $is_add = $this->license_model->addLicenseData($decode_result['data'][0]);
                        
                        }
                   
                        if (!empty($is_add)) 
                        {
                            $url = site_url('qm/site/'.$m_subdomain.'/dashboard');
                            echo json_encode(['status' => 201, 'msg' => lang('users_license_activated'),'msg_type'=>get_alert_message_type(),'url' => $url]);
                            exit();
                        }
                        else
                        {
                            echo json_encode(['status' => 400, 'msg' => lang('users_invalid_license_key'), 'msg_type'=>get_alert_message_type()]);  
                            exit();
                        }
                    }
                    else
                    {
                        echo json_encode(['status' => 400, 'msg' => lang('users_invalid_license_key'), 'msg_type'=>get_alert_message_type()]);  
                        exit();
                    } 
                }
                else
                {
                    $error_arr = $this->form_validation->error_array();
                    foreach ($error_arr as $key => $msg) 
                    {
                        echo json_encode(['status' => 400, 'msg' => $msg, 'msg_type'=>get_alert_message_type()]);
                        exit();
                        break;
                    }
                }
        }

    }



    function checkLicenseKeyActivation($m_subdomain) 
    {
        $license_details = $this->db->get('licenses')->row();
        if (!empty($license_details)) 
        {
        
            //API URL
			$url = QM_MANAGER_API_END_POINT.'/api/License/getlicensedetails';
			//API key
			$LicenseKey =  $license_details->license_key;
		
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

			if (!empty($decode_result['data']['end_date'])) 
			{
				$this->db->update('licenses', array('license_type'=>$decode_result['data']['license_type'],'start_date'=>$decode_result['data']['start_date'],'end_date'=>$decode_result['data']['end_date']));
			}

            $url = site_url('qm/site/'.$m_subdomain.'/dashboard');
            redirect($url);
        }

    }


    // <!--end -  License data --!>

}
