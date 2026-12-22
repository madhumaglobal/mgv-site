<?php

(defined('BASEPATH')) OR exit('No direct script access allowed');

class User_type extends MY_Controller {

    function __construct() {
        parent::__construct();
        redirectStaffNotLogin();
        $this->load->database();
        $this->load->model('users/user_type_model');
    }



    /**
     *  This function will Add of user type
     *
     * @param string $m_subdomain Use Condition for get site wise user type 
     *
     * @author  Pawan Patidar
     * @return This will return Add and Update user type
    */ 

     function add($m_subdomain) {
 
        $data['page_title'] = lang('users_add_new_user_type');
        $active_theme = $data['active_theme'] = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['m_subdomain'] =$m_subdomain;
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        $data['active_setting_group'] = 'user_types'; 
        $data['group_settings'] = $this->db->where('display_status',1)->where('active_status',1)->where('parent_group_key',NULL)->where('global_setting','0')->order_by('serial_no','asc')->get('setting_group')->result();
   
            if(!empty($_POST))
            {   

                $this->form_validation->set_rules('user_type_key', lang('user_type_key'), 'required|is_unique[user_types.user_type_key]', array('required' => lang('users_msg_user_type_key_required'), 'is_unique' => lang('users_msg_user_type_key_unique')));
                $this->form_validation->set_rules('user_type', lang('user_type_title'), 'required', array('required' => lang('users_msg_users_type_required')));
                $this->form_validation->set_rules('number_length', lang('number_length'), 'required', array('required' => lang('users_msg_number_length_required')));
                $this->form_validation->set_rules('prefix', lang('prefix'), 'required', array('required' => lang('users_msg_prefix_required')));
                $this->form_validation->set_rules('suffix', lang('suffix'), 'required', array('required' => lang('users_msg_suffix_required')));
                $this->form_validation->set_rules('part_separator', lang('part_separator'), 'required', array('required' => lang('users_msg_part_separator_required')));
                $this->form_validation->set_rules('reference', lang('reference'), 'required', array('required' => lang('users_msg_reference_required')));


                if ($this->form_validation->run() == true) {


                        if (!empty($_POST['prefix']) && !empty($_POST['suffix'])) 
                        {
                
                            $where_user_number_unique_key['prefix'] = $_POST['prefix'];
                            $where_user_number_unique_key['suffix'] = $_POST['suffix'];
                    
                            $check = $this->user_type_model->checkUniquePrefixSufix($where_user_number_unique_key,$site_details->id);
                    
                    
                            if (!empty($check)) 
                            {
                                echo json_encode(['status' => 400, 'msg' => lang('user_type_msg_prefix_sufix_key_unique'), 'msg_type'=>get_alert_message_type()]);  
                                exit();

                            }
                        }
                

                            $user_type_details['user_type_key'] = $this->input->post('user_type_key');
                            $user_type_details['user_type'] = $this->input->post('user_type');
                            $user_type_details['site_id'] = $site_details->id;
                            $user_type_details['m_sub_domain'] = $site_details->m_sub_domain;
                            $user_type_details['global_user_type'] = '0';
                            $user_type_details['user_type_status'] = '1';
                            $user_type_details['number_length'] = $this->input->post('number_length');
                            $user_type_details['prefix'] = $this->input->post('prefix');
                            $user_type_details['suffix'] =  $this->input->post('suffix');
                            $user_type_details['part_separator'] =  $this->input->post('part_separator');
                            $user_type_details['reference'] =  $this->input->post('reference');
                
                            $is_add = $this->user_type_model->addUserType($user_type_details);

                            if (!empty($is_add)) {
                                $url = site_url('qm/site/'.$m_subdomain.'/user-types');
                                echo json_encode(['status' => 201, 'msg' => lang('users_msg_user_type_added'),'msg_type'=>get_alert_message_type(),'url' => $url]);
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

            $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/users/add_user_type', $data);
  
    }

    
     /**
     * This function will display list user type
     *
     * @param string $m_subdomain Use Condition for get site wise user type 
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'list_user_type'
    */ 

    function list($m_subdomain) 
    {  
        $data['page_title'] = lang('users_manage_user_types');
        $data['m_subdomain'] = $m_subdomain;
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        $data['active_setting_group'] = 'user_types'; 
        $active_theme = $data['active_theme'] = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $is_allow = is_action_allow('p_user_types');
        if(!empty($is_allow) && $is_allow == 1)
        {
            $data['group_settings'] = $this->db->where('display_status',1)->where('active_status',1)->where('parent_group_key',NULL)->where('global_setting','0')->order_by('serial_no','asc')->get('setting_group')->result();
            $data['search_value'] = !empty($_POST) ? $_POST : '';
            $search_value = !empty($_POST) ? $_POST : '';
            $data["user_types_data"]  = $this->user_type_model->UserTypeList($site_details->id,$search_value)->result();   
            $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout',ADMIN_THEME_PREFIX.$active_theme.'/users/list_user_type', $data);
        }
        else
        {
            $data['page_title'] = lang('p_user_types_dt');
            $data['page_description'] = lang('p_user_types_dd');
            $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/error_permission', $data);
        }
    }




    /**
     *  This function will edit of user type
     *
     * @param string $m_subdomain Use Condition for get site wise user type 
     *
     * @author  Pawan Patidar
     * @return This will return edit and Update user type
    */ 

    function edit($m_subdomain,$id) {
 
  
        $data['page_title'] = lang('users_user_types_edit');
        $active_theme = $data['active_theme'] = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['m_subdomain'] =$m_subdomain;
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        $data['active_setting_group'] = 'user_types'; 
        $data['group_settings'] = $this->db->where('display_status',1)->where('active_status',1)->where('parent_group_key',NULL)->where('global_setting','0')->order_by('serial_no','asc')->get('setting_group')->result();

            $data['edit_data'] = $this->user_type_model->get_data('user_types','s',array('user_types'.'.id'=>$id));
            if(!empty($_POST))
            {   
                $this->form_validation->set_rules('user_type', lang('user_type_title'), 'required', array('required' => lang('users_msg_users_type_required')));
                $this->form_validation->set_rules('number_length', lang('number_length'), 'required', array('required' => lang('users_msg_number_length_required')));
                $this->form_validation->set_rules('prefix', lang('prefix'), 'required', array('required' => lang('users_msg_prefix_required')));
                $this->form_validation->set_rules('suffix', lang('suffix'), 'required', array('required' => lang('users_msg_suffix_required')));
                $this->form_validation->set_rules('part_separator', lang('part_separator'), 'required', array('required' => lang('users_msg_part_separator_required')));
                $this->form_validation->set_rules('reference', lang('reference'), 'required', array('required' => lang('users_msg_reference_required')));
             

                if ($this->form_validation->run() == true) {


                        if (!empty($_POST['prefix']) && !empty($_POST['suffix'])) 
                        {
                
                            $where_user_number_unique_key['prefix'] = $_POST['prefix'];
                            $where_user_number_unique_key['suffix'] = $_POST['suffix'];
                    
                            $check = $this->user_type_model->checkUniquePrefixSufix($where_user_number_unique_key,$site_details->id,$id);
                    
                    
                            if (!empty($check)) 
                            {
                                echo json_encode(['status' => 400, 'msg' => lang('user_type_msg_prefix_sufix_key_unique'), 'msg_type'=>get_alert_message_type()]);  
                                exit();

                            }
                        }
        
                            $user_type_details['user_type'] = $this->input->post('user_type');
                            $user_type_details['number_length'] = $this->input->post('number_length');
                            $user_type_details['prefix'] = $this->input->post('prefix');
                            $user_type_details['suffix'] =  $this->input->post('suffix');
                            $user_type_details['part_separator'] =  $this->input->post('part_separator');
                            $user_type_details['reference'] =  $this->input->post('reference');
    
                
                            $is_add = $this->user_type_model->updateUserType($id,$user_type_details);

                            if (!empty($is_add)) {
                                $url = site_url('qm/site/'.$m_subdomain.'/user-type/edit/'.$id);
                                echo json_encode(['status' => 201, 'msg' => lang('users_msg_user_type_updated'),'msg_type'=>get_alert_message_type(),'url' => $url]);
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

            $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/users/edit_user_type', $data);

    }



    /**
     * This function will update Type status detail
     *
     * @param integer $user_type_id Use Condition for get user type  wise user type 
     * @param integer $status Use Condition for get site wise status 
     *
     * @author  Pawan Patidar
    */ 

    function userTypeStatusUpdate($user_type_id,$status)
    {


        $is_update = $this->user_type_model->updateUserTypeStatus($user_type_id,array('user_type_status'=>$status));

        
        if (!empty($is_update)) {
        
            echo json_encode(['status' => 200, 'msg' => lang('user_type_msg_status_updated'),'msg_type'=>get_alert_message_type()]);
            exit();
        

        }
        else
        {
                echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
                exit();
    
        }

      
    }

}
