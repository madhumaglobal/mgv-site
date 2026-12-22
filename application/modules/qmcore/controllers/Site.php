<?php

(defined('BASEPATH')) OR exit('No direct script access allowed');

class Site extends MY_Controller {

    function __construct() {
        parent::__construct();
        redirectStaffNotLogin();
        $this->load->database();
        $this->load->model('qmcore/domain_model');
        $this->load->model('qmcore/site_model');
    }

    /**
     *  This function will Add of Site
     *
     * @author  Pawan Patidar
     * @return This will return Add Site
    */ 

    function add() {
        redirect(site_url('qm/site/'.get_m_subdomain().'/dashboard'));
        $data['page_title'] = lang('qmcore_sites_add_new_site_title');
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['currencies'] = $this->site_model->get_data('currency'); 
        $data['languages'] = $this->site_model->get_data('site_languages');
        if(!empty($_POST))
        {   
            $this->form_validation->set_rules('title', lang('title'), 'required|max_length[50]');
            $this->form_validation->set_rules('sub_domain', lang('sub_domain'), 'required|is_unique[sites.m_sub_domain]');
            
            $user_sites = $this->site_model->get_data_primarty_database('sites','s',array('m_sub_domain'=>$this->input->post('sub_domain')));
           
            if (!empty($user_sites)) {
                echo json_encode(['status' => $user_sites->id]);
                exit();
            }else{
                if ($this->form_validation->run() == true) {
                  
                    $get_primary_user_details = $this->site_model->get_data_primarty_database('users','s',array('username'=>$this->session->userdata('username')));
                    $user_id = $this->session->userdata('id');
                    $user_site_details['domain'] = '';
                    $user_site_details['sub_domain'] = '';
                    $user_site_details['m_sub_domain'] = $this->input->post('sub_domain');
                    $user_site_details['user_id'] = (!empty($get_primary_user_details->id) ? $get_primary_user_details->id : $user_id );
                    $user_site_id = $this->site_model->add_site_data_primary_database('sites',$user_site_details);

            
                    $site_details['id'] = $user_site_id;
                    $site_details['title'] = $this->input->post('title');
                    $site_details['m_sub_domain'] = $this->input->post('sub_domain');
                    $site_details['sub_domain'] = '';
                    $site_details['domain'] = '';
                    $site_details['status'] = 0;
                    $site_details['created_by'] = $user_id;
                    $site_details['updated_by'] = $user_id;
             
                    $is_add = $this->site_model->add_data('sites',$site_details);
                 
                    if (!empty($is_add)) {
                        $this->site_model->add_data('site_users',array('user_id'=> (!empty($get_primary_user_details->id) ? $get_primary_user_details->id : $user_id ),'user_type'=>'ADMIN','site_id'=> $user_site_id,'m_sub_domain'=>(!empty($this->input->post('sub_domain')) ? $this->input->post('sub_domain') : NULL )));
                        setSiteSetting($user_site_id);
                        $site_folder = get_site_folder($user_site_id);
                        $year = date('Y');
                        $month = date('m');
                        $day = date('d');
                
                        if (!is_dir(UPLOAD_DIR.$site_folder)) {
                            @mkdir(UPLOAD_DIR.$site_folder, 0777, TRUE);
                        }
                        
                        if (!is_dir('application/cache/'.$site_folder)) {
                            @mkdir('application/cache/'.$site_folder, 0777, TRUE);
                        }
                    
                        echo json_encode(['status' => $is_add]);
                        exit();

                    }else{
                        echo json_encode(['status' => '']);  
                        exit();
                    }
                }else{
                    $error_arr = $this->form_validation->error_array();
                    foreach ($error_arr as $key => $msg) {
                        echo json_encode(['status' => 400, 'msg' => $msg, 'msg_type'=>get_alert_message_type()]);
                        exit();
                        break;
                    }
                } 
            }

        }

        $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/dashboard-layout', ADMIN_THEME_PREFIX.$active_theme.'/qmcore/add_site', $data);
    }


    function adding_dummy_data_process($site_id) {

        $get_data=$this->site_model->getSite($site_id);

        $site_folder = get_m_subdomain($get_data->id);
        if (!empty($theme_unique_data->theme_m_sub_domain)) 
        {
            $source = UPLOAD_DIR.$theme_unique_data->theme_m_sub_domain;  
            $destination = UPLOAD_DIR.$site_folder; 
            $this->recursiveCopy($source,$destination);
        }

        if (!empty($site_id)) {
            echo json_encode(['status' => $site_id]);  
            exit();
        }else{
            echo json_encode(['status' => '']);  
            exit();
        }
    }

    
    /**
     *  This function will Edit of Site
     *
     * @author  Pawan Patidar
     * @return This will return Edit Site
    */ 

    function edit($m_subdomain,$site_id) 
    {
        $data['page_title'] = lang('qmcore_settings_title');
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');

        if(!empty($_POST))
        {   
            $this->form_validation->set_rules('title', '', 'required|max_length[50]');
        
            if ($this->form_validation->run() == true) {
                
                $site_details['title'] = $this->input->post('title');
                $site_details['currency'] = (!empty($this->input->post('currency')) ? $this->input->post('currency') : NULL );
                $site_details['language'] = (!empty($this->input->post('language')) ? $this->input->post('language') : NULL );
                $site_description = trim(strip_tags((string) $this->input->post('description')));
                $site_details['description'] = ($site_description !== '' ? $site_description : NULL );
            
                $is_update = $this->site_model->update_data('sites',$site_id,$site_details);
                
                if (!empty($is_update)) {
                    $url = site_url('qm/site/'.$m_subdomain.'/setting/site-settings');
                    echo json_encode(['status' => 201, 'msg' => lang('qmcore_settings_msg_updated_successfully'),'msg_type'=>get_alert_message_type(),'url' => $url]);
                    exit();
                

                }else{
                    echo json_encode(['status' => '']);  
                    exit();
                }
            }else{
                $error_arr = $this->form_validation->error_array();
                foreach ($error_arr as $key => $msg) {
                    echo json_encode(['status' => 400, 'msg' => $msg, 'msg_type'=>get_alert_message_type()]);
                    exit();
                    break;
                }
            } 
        }
    }



    function updating_site_data($site_id) {
      
        if (!empty($_POST['theme_unique_key'])) 
        {
 
            $theme_unique_key = $_POST['theme_unique_key'];
         
            $get_data=$this->site_model->getSite($site_id);
     

    
            $this->session->set_userdata('default_user_schema',$theme_unique_data->theme_default_database);
            $config_app=database_new_config($theme_unique_data->theme_default_database);
            $this->db3 = $this->load->database($config_app,true);
        
    
            if (!empty($site_id)) {
                echo json_encode(['status' => $site_id]);  
                exit();
            }else{
                echo json_encode(['status' => '']);  
                exit();
            }
        }
    }



    function recursiveCopy($source, $destination)
    {
        if (!file_exists($destination)) {
            @mkdir($destination);
        }
    
        $splFileInfoArr = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($source), RecursiveIteratorIterator::SELF_FIRST);
    
        foreach ($splFileInfoArr as $fullPath => $splFileinfo) {
            //skip . ..
            if (in_array($splFileinfo->getBasename(), [".", ".."])) {
                continue;
            }
            //get relative path of source file or folder
            $path = str_replace($source, "", $splFileinfo->getPathname());
    
            if ($splFileinfo->isDir()) {
                @mkdir($destination . "/" . $path);
            } else {
            copy($fullPath, $destination . "/" . $path);
            }
        }
    }

   
    function doamin_integration_model($site_id){
        $data['site_id'] = $site_id;
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['get_available_domains'] = $this->site_model->getAvailableDomains();
        $data['all_domains'] = $this->site_model->getAllDomains();
        echo $this->load->view(ADMIN_THEME_PREFIX.$active_theme.'/qmcore/doamin_integration_model', $data);
    }


    function domain_site_integration($site_id){

        $this->form_validation->set_rules('select_type', lang('select_type'), 'required', array('required' => lang('qmcore_sites_msg_domain_level_required')));
        $this->form_validation->set_rules('domain', lang('domain'), 'required', array('required' => lang('qmcore_sites_msg_domain_required')));

        if ($this->form_validation->run() == true) {

            $site_id =  $this->encryption->decrypt($site_id);

            if (!empty($_POST['select_type']) && ($_POST['select_type'] == 'sub_domain')) {
                if (empty($_POST['sub_domain'])) {
                    echo json_encode(['status' => 400, 'msg' => lang('qmcore_sites_msg_sub_domain_required'), 'msg_type'=>get_alert_message_type()]);  
                    exit();
                }

               $checkSubDomainExist = $this->site_model->checkSubDomainExist($_POST);

                if (!empty($checkSubDomainExist)) {
                    echo json_encode(['status' => 400, 'msg' => lang('qmcore_sites_msg_domain_already_exist'), 'msg_type'=>get_alert_message_type()]);  
                    exit();
                }
            }

            $site_details['sub_domain'] = (!empty($this->input->post('sub_domain')) ? $this->input->post('sub_domain') : '' );
            $site_details['domain'] =  (!empty($this->input->post('domain')) ? $this->input->post('domain') : '' );
   
            $is_update = $this->site_model->update_data('sites',$site_id,$site_details);

            if (!empty($is_update)) {
                $this->site_model->updateUserSiteData($site_id,$site_details);
                $url = site_url('qm/sites');
                echo json_encode(['status' => 201, 'msg' => lang('qmcore_site_domain_integration_done'),'msg_type'=>get_alert_message_type(),'url' => $url]);
                exit();
            }else{
                 echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
                exit();
            }
        }else{
            $error_arr = $this->form_validation->error_array();
            foreach ($error_arr as $key => $msg) {
                echo json_encode(['status' => 400, 'msg' => $msg, 'msg_type'=>get_alert_message_type()]);
                exit();
                break;
            }
        } 

    }



    function check_valid_domain() { 
      
        if (!empty($_POST['sub_domain'])) {
            $get_user_site_data = $this->site_model->getGlobalUserSites($_POST['sub_domain']);
            if (!empty($get_user_site_data)) {
                echo json_encode(['valid_domain' => '1']); 
                exit(); 
            }else{
                $get_reserve_domain_data = $this->site_model->getGlobaleserveDomain($_POST['sub_domain']);
             
                if (!empty($get_reserve_domain_data)) {
                    echo json_encode(['valid_domain' => '1']); 
                    exit(); 
                }else{
                    echo json_encode(['valid_domain' => '0']); 
                    exit(); 
                }
            }
        }
    }

}
