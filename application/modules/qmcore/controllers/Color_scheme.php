<?php

(defined('BASEPATH')) OR exit('No direct script access allowed');

class Color_scheme extends MY_Controller {

    function __construct() {
        parent::__construct();
        redirectStaffNotLogin();
        $this->load->database();
        $this->load->model('qmcore/color_scheme_model');
    }


    /**
     *  This function will Add of Color Scheme
     *
     * @param integer $site_id  Use Condition for site wise Language 
     * @param integer $status  Language status 1 = add, 0 = delete  
     *
     * @author  Pawan Patidar
     * @return This will return Add Color Scheme
    */ 

    function add_color_scheme($m_subdomain) {
       
        $data['m_subdomain'] = $m_subdomain;
        $data['page_title'] = lang('add_color_scheme');
        $user_id = $this->session->userdata('id');
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        if(!empty($_POST))
        {   
          
            $this->form_validation->set_rules('scheme_name', lang('scheme_name'), 'required|max_length[50]');
        
            if ($this->form_validation->run() == true) {
              
                $color_scheme_details['scheme_name'] = $this->input->post('scheme_name');
                $color_scheme_details['background_color'] = $this->input->post('background_color');
                $color_scheme_details['background_gradient_color'] = $this->input->post('background_gradient_color');
                $color_scheme_details['text_color'] = $this->input->post('text_color');
                $color_scheme_details['solid_button_background_color'] = $this->input->post('solid_button_background_color');
                $color_scheme_details['solid_button_label_color'] = $this->input->post('solid_button_label_color');
                $color_scheme_details['outline_button_color'] = $this->input->post('outline_button_color');
                $color_scheme_details['shadow_color'] = $this->input->post('shadow_color');
                
                if (!empty($_POST['default_color_scheme'])) 
                {
                    $this->color_scheme_model->resetDefaultColorSchemeSettingdata($site_id);
                    $color_scheme_details['default_color_scheme'] = $this->input->post('default_color_scheme');
                }
                $color_scheme_details['site_id'] = $site_details->id;
                $color_scheme_details['m_sub_domain'] = $site_details->m_sub_domain;
              
                $is_add = $this->color_scheme_model->addColorScheme($color_scheme_details);

                if (!empty($is_add)) {
                    $url = site_url('qm/site/'.$m_subdomain.'/qmcore/color-scheme');
                    echo json_encode(['status' => 201, 'msg' => lang('color_scheme_add_successfully'),'msg_type'=>get_alert_message_type(),'url' => $url]);
                    exit();

                }else{
                     echo json_encode(['status' => 400, 'msg' => lang('added_failed'), 'msg_type'=>get_alert_message_type()]);  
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

      
        $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/qmcore/add_color_scheme', $data);
    
    }



     /**
     *  This function will Edit of Color Scheme
     *
     * @param integer $id Use Condition for id Color Scheme 
     * @param integer $site_id Use Condition for site wise Color Scheme 
     *
     * @author  Pawan Patidar
     * @return This will return Edit Color Scheme
    */ 

    function edit_color_scheme($m_subdomain,$id) {
      
        $data['m_subdomain'] =$m_subdomain; 
        $data['page_title'] = lang('title_edit_color_scheme');
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
            $data['edit_data'] = $this->color_scheme_model->getColorScheme($id);
            if(!empty($_POST))
            {   
                
                $this->form_validation->set_rules('scheme_name', lang('scheme_name'), 'required', array('required' => lang('qmcore_color_schemes_msg_name_required')));

                if ($this->form_validation->run() == true) {
                
                    $color_scheme_details['scheme_name'] = $this->input->post('scheme_name');
                    $color_scheme_details['background_color'] = $this->input->post('background_color');
                    $color_scheme_details['background_gradient_color'] = $this->input->post('background_gradient_color');
                    $color_scheme_details['text_color'] = $this->input->post('text_color');
                    $color_scheme_details['solid_button_background_color'] = $this->input->post('solid_button_background_color');
                    $color_scheme_details['solid_button_label_color'] = $this->input->post('solid_button_label_color');
                    $color_scheme_details['outline_button_color'] = $this->input->post('outline_button_color');
                    $color_scheme_details['shadow_color'] = $this->input->post('shadow_color');

                    $color_scheme_details['active_color'] = $this->input->post('active_color');
                    $color_scheme_details['active_bg_color'] = $this->input->post('active_bg_color');


                    $color_scheme_details['background_color_two'] = $this->input->post('background_color_two');
                    $color_scheme_details['text_color_two'] = $this->input->post('text_color_two');
                    $color_scheme_details['solid_button_background_color_two'] = $this->input->post('solid_button_background_color_two');
                    $color_scheme_details['solid_button_label_color_two'] = $this->input->post('solid_button_label_color_two');
                    $color_scheme_details['outline_button_color_two'] = $this->input->post('outline_button_color_two');

                    $color_scheme_details['active_color_two'] = $this->input->post('active_color_two');
                    $color_scheme_details['active_bg_color_two'] = $this->input->post('active_bg_color_two');


                    $color_scheme_details['background_color_three'] = $this->input->post('background_color_three');
                    $color_scheme_details['text_color_three'] = $this->input->post('text_color_three');
                    $color_scheme_details['solid_button_background_color_three'] = $this->input->post('solid_button_background_color_three');
                    $color_scheme_details['solid_button_label_color_three'] = $this->input->post('solid_button_label_color_three');
                    $color_scheme_details['outline_button_color_three'] = $this->input->post('outline_button_color_three');
                    
                    if (!empty($_POST['default_color_scheme'])) 
                    {
                        $this->color_scheme_model->resetDefaultColorSchemeSettingdata($site_details->id);
                        $color_scheme_details['default_color_scheme'] = $this->input->post('default_color_scheme');
                    }

                 
                    $is_update = $this->color_scheme_model->updateColorSchemes($id,$color_scheme_details);


                    if (!empty($is_update)) {
                        $url = site_url('qm/site/'.$m_subdomain.'/setting/color-scheme');
                        
                        echo json_encode(['status' => 201, 'msg' => lang('qmcore_color_schemes_msg_updated'),'msg_type'=>get_alert_message_type(),'url' => $url]);
                        exit();

                    }else{
                        
                        echo json_encode(['status' => 400, 'msg' => lang('updated_failed'), 'msg_type'=>get_alert_message_type()]);  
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

    
            $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/qmcore/edit_color_scheme', $data);

    }

    /**
     * This function will update color Scheme status detail
     *
     * @param integer $color_scheme_id Use Condition for get content wise content 
     * @param integer $status Use Condition for get site wise content 
     *
     * @author  Pawan Patidar
    */ 

    function colorSchemesStatusUpdate($color_scheme_id,$status)
    {


        $is_update = $this->color_scheme_model->updateColorSchemesStatus($color_scheme_id,array('status'=>$status));

        
        if (!empty($is_update)) {
        
            echo json_encode(['status' => 200, 'msg' => lang('color_schemes_status_update_successfully'),'msg_type'=>get_alert_message_type()]);
            exit();
        

        }
        else
        {
                echo json_encode(['status' => 400, 'msg' => lang('added_failed'), 'msg_type'=>get_alert_message_type()]);  
                exit();
    
        }

      
    }

    // <!--end - color scheme module data --!>

}
