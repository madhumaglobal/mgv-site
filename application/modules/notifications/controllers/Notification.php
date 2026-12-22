<?php

(defined('BASEPATH')) OR exit('No direct script access allowed');

class Notification extends MY_Controller {

    function __construct() {
        parent::__construct();
        redirectStaffNotLogin();
        $this->load->database();
        $this->load->model('notifications/notification_model');
    }

    /**
     *  This function will Add of Content Type
     *
     * @param integer $site_id  Use Condition for site wise Content 
     *
     * @author  Pawan Patidar
     * @return This will return Add and Update Content
    */ 

    function add_notification($m_subdomain,$module_key) 
    {
   
        $data['page_title'] = lang('cms_add_new_notification');
        $data['m_subdomain'] = $m_subdomain;
        $data['module_key'] = $module_key;
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['site_notification_events'] = $this->notification_model->get_data('notification_events','L');
            if(!empty($_POST))
            {   
                

                $this->form_validation->set_rules('notification_event', 'Notification Event', 'required', array('required' => lang('app_super_notification_msg_notification_event_required')));
                $this->form_validation->set_rules('email_subject', 'email_subject', 'required', array('required' => lang('app_super_notification_msg_email_subject_required')));
            
                    if ($this->form_validation->run() == true) 
                    {   
 
                       
                        $notification_details['notification_event'] = $this->input->post('notification_event');
                        $notification_details['email_subject'] = $this->input->post('email_subject');
                        $notification_details['email_body'] = $this->input->post('email_body');
                        $notification_details['sms'] = $this->input->post('sms');
                        $notification_details['in_app_notification_title'] = $this->input->post('in_app_notification_title');
                        $notification_details['in_app_notification_description'] = $this->input->post('in_app_notification_description');
                        $notification_details['in_app_notification_destination_link'] = $this->input->post('in_app_notification_destination_links');
                        $notification_details['whatsapp_text'] = $this->input->post('whatsapp_text');    
                        $notification_details['site_id'] = $site_details->id;
                        $notification_details['m_sub_domain'] = (!empty($site_details->m_sub_domain) ? $site_details->m_sub_domain : NULL );
                      
                 
                        $is_add = $this->notification_model->addNotification($notification_details);  
                       
                     
                        if (!empty($is_add)) 
                        {
                            $url = site_url('qm/site/'.$m_subdomain.'/notifications');
                           
                            echo json_encode(['status' => 201, 'msg' => lang('cms_notification_msg_added'),'msg_type'=>get_alert_message_type(),'url' => $url]);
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
                        foreach ($error_arr as $key => $msg) 
                        {
                            echo json_encode(['status' => 400, 'msg' => $msg, 'msg_type'=>get_alert_message_type()]);
                            exit();
                            break;
                        }
                    } 

            }
            
            $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/notifications/add_notifications', $data);
    }

      /**
     * This function will display event field option select
     *
     * @param string $m_subdomain Use Condition for get site wise role 
     *
     * @author  Pawan Patidar
    */ 

    function event_field($m_subdomain) 
    {   
      
        if (!empty($_POST['notification_event_key'])) 
        {
            $site_notification_event = $this->notification_model->get_data('notification_events','s',array('notification_event_key' => $_POST['notification_event_key']));
           
            if (!empty($site_notification_event)) 
            {
                echo json_encode(array('email' => $site_notification_event->email,'sms' => $site_notification_event->sms,'whatsaap' => $site_notification_event->whatsaap,'in_app' => $site_notification_event->in_app));
            }
        }
        
        die();

    }


      /**
     * This function will display event field option select
     *
     * @param string $m_subdomain Use Condition for get site wise role 
     *
     * @author  Pawan Patidar
    */ 

    function notification_event_field($m_subdomain) 
    {   

        if (!empty($_POST['notification_id'])) 
        {
            $site_notification_data = $this->notification_model->get_data('notifications','s',array('id' => $_POST['notification_id']));
            $site_notification_event = $this->notification_model->get_data('notification_events','s',array('notification_event_key' => $site_notification_data->notification_event));
           
            if (!empty($site_notification_data)) 
            {

                
            $whatsapp_text = '';
            if (!empty($_POST['user_full_name'])) 
            {
                $whatsapp_text = (str_replace('{{USER_FULL_NAME}}',$_POST['user_full_name'],$site_notification_data->whatsapp_text));
            }

            if (!empty($_POST['user_number'])) 
            {
                $whatsapp_text = (str_replace('{{USER_NUMBER}}',$_POST['user_number'],$whatsapp_text));
            }
                


                echo json_encode(
                    array('email' => $site_notification_event->email,
                        'sms' => $site_notification_event->sms,
                        'whatsaap' => $site_notification_event->whatsaap,
                        'in_app' => $site_notification_event->in_app,
                        'email_subject' => (!empty($site_notification_data->email_subject) ? $site_notification_data->email_subject : '' ),
                        'email_body' => (!empty($site_notification_data->email_body) ? $site_notification_data->email_body : '' ),
                        'sms_text' => (!empty($site_notification_data->sms) ? $site_notification_data->sms : '' ),
                        'in_app_notification_title' => (!empty($site_notification_data->in_app_notification_title) ? $site_notification_data->in_app_notification_title : '' ),
                        'in_app_notification_description' => (!empty($site_notification_data->in_app_notification_description) ? $site_notification_data->in_app_notification_description : '' ),
                        'in_app_notification_destination_link' => (!empty($site_notification_data->in_app_notification_destination_link) ? $site_notification_data->in_app_notification_destination_link : '' ),
                        'whatsapp_text' => $whatsapp_text)
                );
            }
        }
        
        die();

    }

    /**
     * This function update content type details record.
     * 
     * 
     * @param integer $id Use Condition for get content type
     * @param integer $site_id Use Condition for get site wise content type
     * 
     * @author Pawan Patidar
     * @return id of updated content details
    */

     function edit_notification($m_subdomain,$module_key,$id) {

       
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        $data['site_folder'] = get_site_folder($site_details->id);
        $data['site_notification_events'] = $this->notification_model->get_data('notification_events','L');
        $data['edit_data'] = $edit_data = $this->notification_model->get_data('notifications','s',array('notifications'.'.id'=>$id));
        $data['page_title'] =   lang('notification_edit_notification').' - '.lang((!empty($edit_data->email_subject) ? $edit_data->email_subject : '' ));
        $data['m_subdomain'] = $m_subdomain;
        $data['module_key'] = $module_key;
      
        if(!empty($_POST))
        {
            $this->form_validation->set_rules('content_type_key', lang('content_type_key'), 'required', array('required' => lang('cms_content_type_msg_ct_key_required')));
            
            $this->form_validation->set_rules('content_type', lang('content_type'), 'required', array('required' => lang('cms_content_type_msg_content_type_required')));
    

            if ($this->form_validation->run() == true) {
              
                $where_content_type_key['content_type_key'] = $_POST['content_type_key'];
                
                $check = $this->content_model->checkContentTypeKeyExist($where_content_type_key,$site_details->id,$id);
              
                if(!empty($check))
                {
                    echo json_encode(['status' => 400, 'msg' => lang('cms_content_type_msg_ct_key_unique'), 'msg_type'=>get_alert_message_type()]);  
                    exit();
                }
               
                if (!empty($_POST['content_type_slug'])) {
          
                    $where_content_type_slug['content_type_slug'] = $_POST['content_type_slug'];
                    $check = $this->content_model->checkContentTypeSlugExist($where_content_type_slug,$site_details->id,$id);
                
                    if(!empty($check))
                    {
                        echo json_encode(['status' => 400, 'msg' => lang('cms_content_type_msg_ct_slug_unique'), 'msg_type'=>get_alert_message_type()]);  
                        exit();
                    }
                }


                $content_type_details['content_type_key'] = strtoupper($this->input->post('content_type_key'));
                $content_type_details['content_type_slug'] = $this->input->post('content_type_slug');
                $content_type_details['content_type'] = $this->input->post('content_type');
                $content_type_details['content_type_status'] = $this->input->post('content_type_status');
                $content_type_details['site_id'] = $site_details->id;
                $content_type_details['m_sub_domain'] = (!empty($site_details->m_sub_domain) ? $site_details->m_sub_domain : NULL );
                $content_type_details['allow_header_footer'] = (!empty($this->input->post('allow_header_footer')) ? $this->input->post('allow_header_footer') : '0' );
                $content_type_details['allow_slug'] = (!empty($this->input->post('allow_slug')) ? $this->input->post('allow_slug') : '0' );
                $content_type_details['allow_featured_img'] = (!empty($this->input->post('allow_featured_img')) ? $this->input->post('allow_featured_img') : '0' );
                $content_type_details['allow_meta_fields'] = (!empty($this->input->post('allow_meta_fields')) ? $this->input->post('allow_meta_fields') : '0' );
                $content_type_details['allow_homepage'] = (!empty($this->input->post('allow_homepage')) ? $this->input->post('allow_homepage') : '0' );
    

              
                $is_update = $this->content_model->update_data('content_types',$id,$content_type_details);

                if (!empty($is_update)) {

                   
                    $url = site_url('qm/site/'.$m_subdomain.'/cms/content-types');
                    echo json_encode(['status' => 201, 'msg' => lang('cms_content_type_msg_updated'),'msg_type'=>get_alert_message_type(),'url' => $url]);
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
      
        $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/notifications/edit_notifications', $data);

    }


    /**
     * This function will display list notification
     *
     * @param integer $site_id Use Condition for get site wise notification
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'list_notifications'
    */ 

    function list_notification($m_subdomain,$module_key) 
    {
        $data['page_title'] = lang('notification_list_title');
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        $data['m_subdomain'] = $m_subdomain;
        $data['module_key'] = $module_key;
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['search_value'] = !empty($_POST['search_value']) ? $_POST['search_value'] : '';
        $search_value = !empty($_POST['search_value']) ? $_POST['search_value'] : '';
        $total_count = $this->notification_model->getNotificationList(array('site_id'=>$site_details->id,'m_sub_domain'=>$site_details->m_sub_domain),$search_value)->num_rows();
        $pagination_url = base_url(get_lang().'/qm/site/'.$m_subdomain.'/notifications');
        $pagination_link = pagination_link($pagination_url,$total_count,10,7);
        $data['pagenum'] = $page = $pagination_link['page'];
        $per_page = $pagination_link['per_page'];
        $data["links"] = $pagination_link['links'];
        $data["notifications_data"]  = $this->notification_model->getNotificationList(array('site_id'=>$site_details->id,'m_sub_domain'=>$site_details->m_sub_domain),$search_value,$per_page, $page)->result();
        $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/notifications/list_notifications', $data);
      
    }


       
    function notification_user_type_model($m_subdomain,$notification_id){
        $site_details = get_site_details_by_msubdomain($m_subdomain);
        $data['m_subdomain'] = $m_subdomain;
        $data['notification_id'] = $notification_id;
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['get_available_motification_user_types'] = $this->notification_model->getNotificationUserType($notification_id,$site_details->id);
        $data['all_user_types'] = $this->notification_model->getAllUserType($site_details->id);
        echo $this->load->view(ADMIN_THEME_PREFIX.$active_theme.'/notifications/notification_user_type_model', $data);
    }



    function notification_user_type_add_update($m_subdomain,$notification_id){

        $site_details = get_site_details_by_msubdomain($m_subdomain);

        $this->form_validation->set_rules('user_type_key[]', lang('user_type_key'), 'required', array('required' => lang('notifications_msg_user_type_key_required')));
      
        if ($this->form_validation->run() == true) {

          
            $this->db->where('notification_id',$notification_id)->where('site_id',$site_details->id)->delete('notification_user_type');
            $user_type_keys = (!empty($this->input->post('user_type_key')) ? $this->input->post('user_type_key') : '' );

            foreach ($user_type_keys as  $user_type_key) {
                $is_update = $this->notification_model->addUserTypeKey(array('site_id'=>$site_details->id,'m_sub_domain'=>(!empty($site_details->m_sub_domain) ? $site_details->m_sub_domain : NULL ),'notification_id'=>$notification_id,'user_type_key'=>$user_type_key));
            }
      
            if (!empty($is_update)) {
            
                $url = site_url('qm/site/'.$m_subdomain.'/notifications');
                echo json_encode(['status' => 201, 'msg' => lang('notifications_user_type_done'),'msg_type'=>get_alert_message_type(),'url' => $url]);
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


        
}
