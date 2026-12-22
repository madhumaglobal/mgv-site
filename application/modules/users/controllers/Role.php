<?php

(defined('BASEPATH')) OR exit('No direct script access allowed');

class Role extends MY_Controller {

    function __construct() {
        parent::__construct();
        redirectStaffNotLogin();
        $this->load->database();
        $this->load->model('users/role_model');
    }

   
    /**
     *  This function will Add of role
     *
     * @param string $m_subdomain Use Condition for get site wise role 
     * @param string $user_type_key Use Condition for get user_type wise role  
     *
     * @author  Pawan Patidar
     * @return This will return Add and Update role
    */ 


    function add($m_subdomain,$user_type_key) {
 
        $data['page_title'] = lang('u_rnew');
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['m_subdomain'] =$m_subdomain;
        $data['user_type_key'] =$user_type_key;
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
            if(!empty($_POST))
            {   
                $this->form_validation->set_rules('role_name', lang('role_name'), 'required');
                $this->form_validation->set_rules('description', lang('description'), 'required');


                if ($this->form_validation->run() == true) {
                    
                            $role_details['role_name'] = $this->input->post('role_name');
                            $role_details['description'] = $this->input->post('description');
                            $role_details['user_type_key'] = strtoupper($user_type_key);
                            $role_details['site_id'] = $site_details->id;
                            $role_details['m_sub_domain'] = $site_details->m_sub_domain;
                            $role_details['created_by'] = $this->session->userdata('id');
                            $role_details['updated_by'] = $this->session->userdata('id');
                
                            $is_add = $this->role_model->add_data('roles',$role_details);

                            if (!empty($is_add)) {
                                $url = site_url('qm/site/'.$m_subdomain.'/'.strtolower($user_type_key).'/roles');
                                echo json_encode(['status' => 201, 'msg' => lang('qmcore_msg_update_success'),'msg_type'=>get_alert_message_type(),'url' => $url]);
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

            $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/users/add_role', $data);
    }


     /**
     * This function will display list role
     *
     * @param string $m_subdomain Use Condition for get site wise role 
     * @param string $user_type_key Use Condition for get user_type wise role 
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'list_role'
    */ 

    function list($m_subdomain,$user_type_key) 
    {
    
        $data['page_title'] = lang('u_rlist');
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
            $data['m_subdomain'] = $m_subdomain;
            $data['user_type_key'] = $user_type_key;
            $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
            $data['search_value'] = !empty($_POST['search_value']) ? $_POST['search_value'] : '';
            $search_value = !empty($_POST['search_value']) ? $_POST['search_value'] : '';
            $total_count = $this->role_model->roleList(array('m_sub_domain'=>$site_details->m_sub_domain,'user_type_key'=>$user_type_key,'site_id'=>$site_details->id),$search_value)->num_rows();
            $pagination_url = base_url(get_lang().'/qm/site/'.$m_subdomain.'/roles');
            $pagination_link = pagination_link($pagination_url,$total_count,10,8);
            $data['pagenum'] = $page = $pagination_link['page'];
            $per_page = $pagination_link['per_page'];
            $data["links"] = $pagination_link['links'];
            $data["roles_data"]  = $this->role_model->roleList(array('m_sub_domain'=>$site_details->m_sub_domain,'user_type_key'=>$user_type_key,'site_id'=>$site_details->id),$search_value,$per_page, $page)->result();
            $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/users/list_role', $data);
    }


    /**
     *  This function will Update of role
     *
     * @param string $m_subdomain Use Condition for get site wise role 
     * @param string $user_type_key Use Condition for get user_type wise role  
     *
     * @author  Pawan Patidar
     * @return This will return  Update role
    */ 


    function edit($m_subdomain,$user_type_key,$id) {
      
        $data['page_title'] =  lang('u_redit');
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['m_subdomain'] =$m_subdomain;
        $data['user_type_key'] =$user_type_key;
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);

        $data['edit_data'] = $this->role_model->get_data('roles','s',array('roles.id'=>$id));
      
        if(!empty($_POST))
        {   
          
            $this->form_validation->set_rules('role_name', lang('role_name'), 'required');
            $this->form_validation->set_rules('description', lang('description'), 'required');

            if ($this->form_validation->run() == true) {
                $role_details['role_name'] = $this->input->post('role_name');
                $role_details['description'] = $this->input->post('description');
                $role_details['user_type_key'] = strtoupper($user_type_key);
                $role_details['site_id'] = $site_details->id;
                $role_details['m_sub_domain'] = $site_details->m_sub_domain;
                $role_details['created_by'] = $this->session->userdata('id');
                $role_details['updated_by'] = $this->session->userdata('id');
                
                $is_update = $this->role_model->update_data('roles',$id,$role_details);

                if (!empty($is_update)) {
            
                    $url = site_url('qm/site/'.$m_subdomain.'/role/edit/'.$user_type_key.'/'.$id);
                    echo json_encode(['status' => 201, 'msg' => lang('qmcore_msg_update_success'),'msg_type'=>get_alert_message_type(),'url' => $url]);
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
      
        $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/users/edit_role', $data);
    }


     /**
     * This function delete role record.
     *
     * 
     * @author Pawan Patidar
     * @return true and false of delete role
    */

    function delete($m_subdomain,$user_type_key,$id) {
      
        $role_details = $this->db->select('*')->from('roles')->where('id', $id)->get()->row();

        if ($role_details->id == $id) {
           $is_delete = $this->db->where('id', $id)->delete('roles');
        }    

        if (!empty($is_delete)) {
            echo json_encode(['status' => 201, 'msg' =>  lang('role_delete_successfully'),'msg_type'=>get_alert_message_type(),'url' => $_SERVER['HTTP_REFERER']]);
            exit();

        }else{
             echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
            exit();
        }
    }


    /**
     * This function will display assign Staff Role Details  
     *
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'list_role'
    */ 

    function assign_staff_permission_details($role_id) 
    {
        $permission_html = '';
        $modules_data = $this->db->where('is_permission_list',1)->get('modules')->result(); 
        if (!empty($modules_data)) 
        {
            foreach ($modules_data as $module_data) 
            {
                 
                $this->db->select('permissions.*');
                $this->db->join('permissions','role_permissions.permission_id = permissions.id','left');
                $this->db->where('role_permissions.role_id', $role_id);
                $this->db->where('role_permissions.status', 1);
                $this->db->where('permissions.module_key',$module_data->module_key);
                $role_permissions= $this->db->get('role_permissions')->result(); 
                if (!empty($role_permissions)) 
                {


                    $permission_html .= '<a  class="list-group-item list-group-item-action flex-column align-items-start">
                                <div class="d-flex w-100 justify-content-between">
                                    <h5 class="mb-1">'.lang($module_data->module).'</h5>
                                </div>';
                               
                                foreach ($role_permissions as $role_permission) 
                                {
                             
                    $permission_html .= '<p class="mb-1"><i class="fas fa-check text-success"></i> '.lang($role_permission->permission_key).'</p>';
                               
                                } 
                             
    
                    $permission_html .=  '</a>';

                }
            }
        }
        echo $permission_html;
        die();
    }
}
