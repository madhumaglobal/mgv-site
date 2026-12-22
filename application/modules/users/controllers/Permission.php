<?php

(defined('BASEPATH')) OR exit('No direct script access allowed');

class Permission extends MY_Controller {

    function __construct() {
        parent::__construct();
        redirectStaffNotLogin();
        $this->load->database();
        $this->load->model('users/permission_model');
    }


    //    ============== its for Permission view ============
    
    function view($m_subdomain,$id) {
        $data['id'] = $id;
        $data['page_title'] =  lang('per_list_title');
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['m_subdomain'] =$m_subdomain;
        $data['role_data'] = $this->permission_model->get_data('roles','s',array('roles.id'=>$id));
        $data['modules_data'] = $this->permission_model->get_data('modules','L',array('modules.status'=>1,'modules.is_permission_list'=>1));
        $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/users/view_permission', $data);
    }

        
    function update_permission($m_subdomain,$id) {
        $data['id'] = $id;
        $data['page_title'] =  lang('title_edit_permission');
     
        if(!empty($_POST['permission_id']))
        { 
        
            $this->db->where('role_id',$id)->update('role_permissions',array('status'=>0));
            
            foreach ($_POST['permission_id'] as $permission_id => $permission) {
                $permission_details['role_id'] = $id;
                $permission_details['permission_id'] = $permission_id;
                $permission_details['status'] = $permission;
                $permission_details['created_by'] = $this->session->userdata('id');
                $permission_details['updated_by'] = $this->session->userdata('id');

                $check_permissions = $this->permission_model->get_data('role_permissions','s',array('role_permissions.permission_id'=>$permission_id,'role_permissions.role_id'=>$id));
               
                if (!empty($check_permissions)) {
                    $is_update =  $this->permission_model->update_data('role_permissions',$check_permissions->id,$permission_details);
                }else{
                    $is_update = $this->permission_model->add_data('role_permissions',$permission_details);
                }

            }

            if (!empty($is_update)) {
                $url = site_url('qm/site/'.$m_subdomain.'/permissions/'.$id);
                echo json_encode(['status' => 201, 'msg' => lang('qmcore_msg_update_success'),'msg_type'=>get_alert_message_type(),'url' => $url]);
                exit();

            }else{
                 echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
                exit();
            }
         
        }
    }

}
