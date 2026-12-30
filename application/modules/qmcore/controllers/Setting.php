<?php

(defined('BASEPATH')) OR exit('No direct script access allowed');

class Setting extends MY_Controller {

    function __construct() {
        parent::__construct();
        redirectStaffNotLogin();
        $this->load->database();
    }

    //    ============== its for Settings view============
    function view($m_subdomain) {
        $data['page_title'] = lang('qmcore_settings_title');
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        $data['m_subdomain'] = $m_subdomain;
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['group_settings'] = $this->db->where('display_status',1)->where('active_status',1)->where('parent_group_key',NULL)->where('global_setting','1')->order_by('serial_no','asc')->get('setting_group')->result();
        $data['menus'] = $this->setting_model->get_data('menu');
        $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/qmcore/settings', $data);
    }

        //    ============== its for Site Settings view============
        function siteSettingView($m_subdomain,$setting_group_type) 
        {

            $data['m_subdomain'] = $m_subdomain;
            $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
            $data['site_folder'] = get_site_folder($site_details->id);
            $active_theme = $data['active_theme'] = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
           if (!empty($setting_group_type)) 
            {   
                $data['group_settings'] = $this->db->where('display_status',1)->where('active_status',1)->where('parent_group_key',NULL)->where('global_setting','0')->order_by('serial_no','asc')->get('setting_group')->result();
                $data['pages'] = $this->setting_model->get_pages(array('site_id'=>$site_details->id,'m_sub_domain'=>$site_details->m_sub_domain))->result();
                $data['header_content_data'] = $this->setting_model->getHeaderdata($site_details->id);
                $data['footer_content_data'] = $this->setting_model->getFooterdata($site_details->id);
                $setting_group_detail = $this->setting_model->getSettingGroup($setting_group_type);
                $selected_language = (!empty($this->uri->segment(1)) ? $this->uri->segment(1)  : 'inter');
                $data['title_column'] = 'title_'.$selected_language; 
                switch ($setting_group_type) {
                   
                    case 'general_settings':
                        
                        $data['active_setting_group'] = 'general_settings';   
                        $data['page_title'] = lang($setting_group_detail->group_title);
                        $data['setting_fields'] = $this->setting_model->get_site_settings_by_setting_group(array('site_id'=>$site_details->id,'m_sub_domain'=>(!empty($site_details->m_sub_domain) ? $site_details->m_sub_domain : NULL)),'GENERAL_SETTINGS');
                        $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/qmcore/'.$setting_group_type, $data);
                    break;
                    case 'login_settings':
                        $data['active_setting_group'] = 'login_settings';   
                        $data['page_title'] = lang($setting_group_detail->group_title);
                        $data['setting_fields'] = $this->setting_model->get_site_settings_by_setting_group(array('site_id'=>$site_details->id,'m_sub_domain'=>(!empty($site_details->m_sub_domain) ? $site_details->m_sub_domain : NULL)),'LOGIN_SETTINGS');
                        $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/qmcore/'.$setting_group_type, $data);
                    break;
                    case 'social_media_accounts':
                        $data['active_setting_group'] = 'social_media_accounts';  
                        $data['page_title'] = lang($setting_group_detail->group_title);
                        $data['setting_fields'] = $this->setting_model->get_site_settings_by_setting_group(array('site_id'=>$site_details->id,'m_sub_domain'=>(!empty($site_details->m_sub_domain) ? $site_details->m_sub_domain : NULL)),'SOCIAL_MEDIA_ACCOUNTS');
                        $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/qmcore/'.$setting_group_type, $data);
                    break;
                    case 'cache_settings':
                        $is_allow = is_action_allow('p_cache_settings') || is_action_allow('p_site_settings');
                        $data['active_setting_group'] = 'cache_settings';  
                        $data['page_title'] = lang($setting_group_detail->group_title);
                        if (empty($is_allow))
                        {
                            $data['page_title'] = lang('p_cache_settings_dt');
                            $data['page_description'] = lang('p_cache_settings_dd');
                            $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/error_permission', $data);
                            break;
                        }
                        $data['setting_fields'] = $this->setting_model->get_site_settings_by_setting_group(array('site_id'=>$site_details->id,'m_sub_domain'=>(!empty($site_details->m_sub_domain) ? $site_details->m_sub_domain : NULL)),'CACHE_SETTINGS');
                        $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/qmcore/'.$setting_group_type, $data);
                    break;
                    case 'color-scheme':
                        $this->load->model('qmcore/color_scheme_model');
                        $data['active_setting_group'] = 'color-scheme';  
                        $data['page_title'] = lang('qmcore_color_schemes_title');
                        $data["color_scheme_data"]  = $this->color_scheme_model->colorSchemeList($site_details->id)->result();
                        $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/qmcore/color_scheme_setting', $data);
                    break;
                    case 'site-settings':
                        $this->load->model('qmcore/language_model');
                        $this->load->model('qmcore/currency_model');
                        $this->load->model('qmcore/site_model');
                        $this->currency_model->EnsureSiteCurrencies($site_details->id);
                        $data['active_setting_group'] = 'site-settings';  
                        $data['page_title'] = lang('set_group_site_settings');
                        $data["language_data"]  = $this->language_model->LanguageList($site_details->id)->result();
                        $data["currency_data"]  = $this->currency_model->CurrencyList($site_details->id)->result();
                        $data["site_setting_data"]  = $this->site_model->getSite($site_details->id);
                        $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/qmcore/site_setting', $data);
                    break;
                    case 'languages':
                        $this->load->model('qmcore/language_model');
                        $data['active_setting_group'] = 'languages'; 
                        $data['page_title'] = lang('qmcore_languages_title'); 
                        $data['multilingual_site'] = $this->setting_model->get_setting('MULTILINGUAL_SITE');
                        $data['countrywise_multilingual_site'] = $this->setting_model->get_setting('COUNTRYWISE_MULTILINGUAL_SITE');
                        $data["language_data"]  = $this->language_model->LanguageList($site_details->id)->result();
                        $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/qmcore/languages_setting', $data);
                    break;
                    case 'currencies':
                    case 'units':
                    case 'customfield-settings':
                        redirect(site_url('qm/site/'.$m_subdomain.'/settings'));
                    break;
                    case 'countries':
                        $this->load->model('qmcore/country_model');
                        $data['active_setting_group'] = 'countries';  
                        $data['page_title'] = lang('qmcore_countries_title');
                        $data["countries_data"]  = $this->country_model->CountryList($site_details->id)->result();
                        $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/qmcore/countries_setting', $data);
                    break;
                    case 'permalinks':
                    case 'permalink_settings':
                        $data['active_setting_group'] = 'permalinks';
                        $permalink_title = lang('set_group_permalinks');
                        $data['page_title'] = ($permalink_title === 'set_group_permalinks' || $permalink_title === '') ? 'Permalinks' : $permalink_title;
                        $data['permalink_structure'] = mgv_permalink_setting('PERMALINK_STRUCTURE');
                        $data['permalink_custom'] = mgv_permalink_setting('PERMALINK_CUSTOM');
                        $data['permalink_category_base'] = mgv_permalink_setting('PERMALINK_CATEGORY_BASE');
                        $data['permalink_tag_base'] = mgv_permalink_setting('PERMALINK_TAG_BASE');
                        $data['permalink_examples'] = mgv_permalink_example_urls();
                        $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/qmcore/permalink_settings', $data);
                    break;
                }

            }
        }

        function edit_color_schemes_setting_model($m_subdomain,$color_schem_id){
            $is_allow = is_action_allow('p_update_color_scheme');
            if(!empty($is_allow) && $is_allow == 1)
            {
                $this->load->model('qmcore/color_scheme_model');
                $data['color_schem_id'] = $color_schem_id;
                $data['m_subdomain'] = $m_subdomain;
                $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
                $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
                $data['edit_data'] = $this->color_scheme_model->getColorScheme($color_schem_id);
                echo $this->load->view(ADMIN_THEME_PREFIX.$active_theme.'/qmcore/edit_color_scheme_setting_model', $data);
            }
        }



        function removed_feature($m_subdomain)
        {
            redirect(site_url('qm/site/'.$m_subdomain.'/settings'));
        }

     //    ============== its for Settings ============
    function update_settings() {
        $site_folder = get_site_folder().'/setting';
        if (!is_dir(UPLOAD_DIR.get_site_folder())) {
            @mkdir(UPLOAD_DIR.get_site_folder(), 0777, TRUE);
        }
        if (!is_dir(UPLOAD_DIR.$site_folder)) {
            @mkdir(UPLOAD_DIR.$site_folder, 0777, TRUE);
        }

        if (!empty($_POST['setting_value']) || !empty($_FILES['setting_value']['name'])) {
          
            if (!empty($_POST['setting_group_key']) && ($_POST['setting_group_key'] == 'GLOBAL_LOGIN_SETTINGS')) {
                $this->db->update('settings',array('setting_value'=>NULL),array('setting_group_key'=>'GLOBAL_LOGIN_SETTINGS'));
            }
            

            foreach ($_POST['setting_value'] as $key => $setting_value) {
               
                    $setting_values['setting_value']= $setting_value;

                    $is_update = $this->setting_model->update_data('settings',$key,$setting_values);
            }
            
            if(!empty($_FILES['setting_value']['name'])){
                foreach ($_FILES['setting_value']['name'] as $key => $setting_value) {

                    if (!empty($_FILES['setting_value']['name'][$key])) {
                        $id = $this->session->userdata('id');
                        $tempFile = $_FILES['setting_value']['tmp_name'][$key]; 
                        $filename = $_FILES['setting_value']['name'][$key];
                        $file_parts = explode(".", $filename);
                        $ext = end($file_parts);
                        $random=rand();
                        $img_name = $file_parts[0].'_'.$id.date('dmYhi').$random;
                        $target_file =  UPLOAD_DIR.$site_folder.'/'.$img_name. '.' . $ext;
                        $setting_img_path_temp =  UPLOAD_DIR.$site_folder.'/'.$img_name. '.' . $ext;

                        $uploadOk = 1;
                        $imageFileType = pathinfo($target_file,PATHINFO_EXTENSION);
                        // Check if image file is a actual image or fake image

                        $check = getimagesize($_FILES["setting_value"]["tmp_name"][$key]);

                        if($check !== false) {
                            $uploadOk = 1;
                        } else {
                            $uploadOk = 0;
                        }
                        
                        // Check if file already exists
                        if (file_exists($target_file)) {
                            unlink($target_file);
                        }

                        // Allow certain file formats
                        if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
                        && $imageFileType != "gif" && $imageFileType != "JPG") {
                            $uploadOk = 0;
                        }
            
                        // Check if $uploadOk is set to 0 by an error
                        if ($uploadOk == 1) {
                        
                        $movefile = move_uploaded_file($_FILES["setting_value"]["tmp_name"][$key], $target_file);

                            if(!empty($movefile))
                            {
                                $setting_values['setting_value'] = $setting_img_path_temp;

                            }
                        } 

                        $is_update = $this->setting_model->update_data('settings',$key,$setting_values);
                    }
                    
                }
                
            }

             if (!empty($is_update)) {
                $url = site_url('qm/sites');
                echo json_encode(['status' => 201, 'msg' => lang('qmcore_settings_msg_updated_successfully'),'msg_type'=>get_alert_message_type(),'url' => $url]);
                exit();

            }else{
                 echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
                exit();
            }

        }
    }




     //    ============== its for Settings ============
     function update_site_settings($m_subdomain) {
        $site_folder = get_site_folder().'/setting';
        if (!is_dir(UPLOAD_DIR.get_site_folder())) {
            @mkdir(UPLOAD_DIR.get_site_folder(), 0777, TRUE);
        }
        if (!is_dir(UPLOAD_DIR.$site_folder)) {
            @mkdir(UPLOAD_DIR.$site_folder, 0777, TRUE);
        }

        $site_details = get_site_details_by_msubdomain($m_subdomain);
        if (!empty($_POST['setting_value']) || !empty($_FILES['setting_value']['name'])) {

            if (!empty($_POST['setting_group_key']) && ($_POST['setting_group_key'] == 'LOGIN_SETTINGS')) {
                $this->db->update('settings',array('setting_value'=>NULL),array('setting_group_key'=>'LOGIN_SETTINGS'));
            }
            foreach ($_POST['setting_value'] as $key => $setting_value) {
               
                    $setting_values['setting_value']= $setting_value;

                    $is_update = $this->setting_model->update_data('settings',$key,$setting_values);
            }
            
            if(!empty($_FILES['setting_value']['name'])){
                foreach ($_FILES['setting_value']['name'] as $key => $setting_value) {

                    if (!empty($_FILES['setting_value']['name'][$key])) {
                        $id = $this->session->userdata('id');
                        $tempFile = $_FILES['setting_value']['tmp_name'][$key]; 
                        $filename = $_FILES['setting_value']['name'][$key];
                        $file_parts = explode(".", $filename);
                        $ext = end($file_parts);
                        $random=rand();
                        $img_name = $file_parts[0].'_'.$id.date('dmYhi').$random;
                        $target_file =  UPLOAD_DIR.$site_folder.'/'.$img_name. '.' . $ext;
                        $setting_img_path_temp =  UPLOAD_DIR.$site_folder.'/'.$img_name. '.' . $ext;

                        $uploadOk = 1;
                        $imageFileType = pathinfo($target_file,PATHINFO_EXTENSION);
                        // Check if image file is a actual image or fake image

                        $check = getimagesize($_FILES["setting_value"]["tmp_name"][$key]);

                        if($check !== false) {
                            $uploadOk = 1;
                        } else {
                            $uploadOk = 0;
                        }
                        
                        // Check if file already exists
                        if (file_exists($target_file)) {
                            unlink($target_file);
                        }

                        // Allow certain file formats
                        if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
                        && $imageFileType != "gif" && $imageFileType != "JPG") {
                            $uploadOk = 0;
                        }
            
                        // Check if $uploadOk is set to 0 by an error
                        if ($uploadOk == 1) {
                        
                        $movefile = move_uploaded_file($_FILES["setting_value"]["tmp_name"][$key], $target_file);

                            if(!empty($movefile))
                            {
                                $setting_values['setting_value'] = $setting_img_path_temp;

                            }
                        } 

                        $is_update = $this->setting_model->update_data('settings',$key,$setting_values);
                    }
                    
                }
                
            }

             if (!empty($is_update)) {
                $url = $_SERVER['HTTP_REFERER'];
                echo json_encode(['status' => 201, 'msg' => lang('qmcore_settings_msg_updated_successfully'),'msg_type'=>get_alert_message_type(),'url' => $url]);
                exit();

            }else{
                 echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
                exit();
            }

        }
    }

    /**
     * Clear stored page cache from Cache Settings.
     *
     * @param string $m_subdomain
     * @return void
     */
    function clear_cache($m_subdomain)
    {
        $is_allow = is_action_allow('p_cache_settings') || is_action_allow('p_site_settings');
        if (empty($is_allow))
        {
            echo json_encode(['status' => 400, 'msg' => lang('p_cache_settings_dd'), 'msg_type' => get_alert_message_type()]);
            exit();
        }

        if ($this->output->clear_all_cache())
        {
            $msg = lang('cache_deleted_successfully');
            if ($msg === 'cache_deleted_successfully' || $msg === '')
            {
                $msg = 'Cache deleted.';
            }
            $url = site_url('qm/site/'.$m_subdomain.'/setting/cache_settings');
            echo json_encode(['status' => 201, 'msg' => $msg, 'msg_type' => get_alert_message_type(), 'url' => $url]);
            exit();
        }

        echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type' => get_alert_message_type()]);
        exit();
    }

     function update_permalinks($m_subdomain) {
        $saved = mgv_save_permalink_settings($_POST);
        if (!empty($saved['ok'])) {
            $url = !empty($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : site_url('qm/site/'.$m_subdomain.'/setting/permalinks');
            echo json_encode(['status' => 201, 'msg' => lang('qmcore_settings_msg_updated_successfully'), 'msg_type' => get_alert_message_type(), 'url' => $url]);
            exit();
        }
        $msg = !empty($saved['msg']) ? $saved['msg'] : lang('qmcore_msg_add_update_technical_error');
        echo json_encode(['status' => 400, 'msg' => $msg, 'msg_type' => get_alert_message_type()]);
        exit();
    }


    function email_setting($m_subdomain)
    {
        $this->load->model('qmcore/email_setting_model');
        $data['active_setting_group'] = 'email_settings';  
        $data['page_title'] = lang('qmcore_email_settings'); 
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        $data['m_subdomain'] = $m_subdomain;
        $data['active_theme'] =  $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['first_mailer_data'] = $this->email_setting_model->getFirstMailer();
        $data['mailer_list_data'] = $this->email_setting_model->getMailerList();
        $data['group_settings'] = $this->db->where('display_status',1)->where('active_status',1)->where('parent_group_key',NULL)->where('global_setting','0')->order_by('serial_no','asc')->get('setting_group')->result();
        $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/qmcore/email_settings', $data);

    }

    function mailerOption($m_subdomain,$mailer_key)
    {
        $this->load->model('qmcore/email_setting_model');
        $data['m_subdomain'] = $m_subdomain;
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['mailer_data'] = $this->email_setting_model->getMailer($mailer_key);
        $data['mailer_options'] = $this->email_setting_model->getMailerOptions($mailer_key);
        echo $this->load->view(ADMIN_THEME_PREFIX.$active_theme.'/qmcore/mailer_option_view', $data);
       
    }



        //    ============== its for email configration ============
        function email_configration($m_subdomain,$mailer_key) 
        {
        $this->load->model('qmcore/email_setting_model');
        $mailer_data = $this->email_setting_model->getMailer($mailer_key);
        if(!empty($_POST))
        {   
            $site_details = get_site_details_by_msubdomain($m_subdomain);

            $this->form_validation->set_rules('from_email', lang('from_email'), 'required');
            $this->form_validation->set_rules('from_name', lang('from_name'), 'required');
            $this->form_validation->set_rules('option_key[]', lang('option_value'), 'required');
            
            if ($this->form_validation->run() == true) 
            {

                $update_id =  $this->email_setting_model->updateMailer(array('from_email' => $_POST['from_email'],'from_name' => $_POST['from_name']),$mailer_data->id);

                    if (!empty($update_id)) 
                    {
                        foreach ($_POST['option_key'] as $option_key => $option_value) 
                        {

                            $check_email_configration = $this->email_setting_model->checkMailerOptionExist($mailer_key,$option_key);
                        
                            if (empty($check_email_configration))
                            {
                                $update_id =  $this->email_setting_model->addMailerOption(array('mailer_key' => $mailer_key, 'm_option_key' => $option_key , 'option_value' => (!empty($option_value) ? $option_value : NULL )));
                            }
                            else
                            {
                                $update_id =  $this->email_setting_model->updateMailerOption(array('option_value' => (!empty($option_value) ? $option_value : '0' )),$check_email_configration->id);
                            }
                        }
            
                    }

                    if (!empty($update_id)) 
                    {
                        $url = site_url('qm/site/'.$m_subdomain.'/setting/email-settings');
                        echo json_encode(['status' => 201, 'msg' => lang('qmcore_email_settings_msg_updated_successfully'),'msg_type'=>get_alert_message_type(),'url' => $url]);
                        exit();
                    }
                    else
                    {
                        echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
                        exit();
                    }
                    
            }
            else
            {
                $error_arr = $this->form_validation->error_array();
                foreach ($error_arr as $key => $msg) {
                    echo json_encode(['status' => 400, 'msg' => $msg, 'msg_type'=>get_alert_message_type()]);
                    exit();
                    break;
                }
            } 
        }

    
    }
}
