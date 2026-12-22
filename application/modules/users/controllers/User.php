<?php

(defined('BASEPATH')) OR exit('No direct script access allowed');

class User extends MY_Controller {

    function __construct() {
        parent::__construct();
        redirectStaffNotLogin();
        $this->load->database();
        $this->load->model('users/user_model');
        $this->ensure_users_labels();
    }

    function ensure_users_labels()
    {
        if (!function_exists('mgv_ensure_label_translation'))
        {
            return;
        }

        $labels = array(
            'users_list_title' => 'Users',
            'users_add_user_title' => 'Add New User',
            'users_edit_user_title' => 'Edit User',
            'users_user_profile_title' => 'Profile',
            'users_personal_details' => 'Profile',
            'users_field_email' => 'Email',
            'users_field_user_type' => 'Role',
            'users_list_role' => 'Role',
            'users_field_bio' => 'Biographical Info',
            'users_search' => 'Search Users',
            'users_list_posts' => 'Posts',
            'users_display_name' => 'Display name publicly as',
        );
        foreach ($labels as $key => $label)
        {
            mgv_ensure_label_translation($key, $label, 'USERS');
        }
    }

    
    /**
     *  This function will Add of user
     *
     * @param string $m_subdomain Use Condition for get site wise role 
     *
     * @author  Pawan Patidar
     * @return This will return Add and Update user
    */ 

    function add($m_subdomain) 
    {
        $data['page_title'] = lang('users_add_user_title');
        $data['m_subdomain'] = $m_subdomain;
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $is_allow = is_action_allow('p_add_user','users');
        if(!empty($is_allow) && $is_allow == 1)
        {
        if(!empty($_POST))
        {   
            $this->form_validation->set_rules('username', lang('username'), 'required|is_unique[users.username]', array('required' => lang('users_msg_username_required'), 'is_unique' => lang('users_msg_username_unique')));
            $this->form_validation->set_rules('first_name',  lang('first_name'), 'required', array('required' => lang('users_msg_firstname_required')));
            $this->form_validation->set_rules('password', lang('password'), 'required', array('required' => lang('users_msg_password_required')));
            $this->form_validation->set_rules('confirm_password', lang('confirm_password'), 'required', array('required' => lang('users_msg_confirm_password_required')));
            $this->form_validation->set_rules('user_type', lang('user_type'), 'required', array('required' => lang('users_msg_user_type_required')));
            $this->form_validation->set_rules('email_id', lang('email'), 'required', array('required' => lang('users_msg_email_required')));
         
            
            if ($this->form_validation->run() == true) {
                $password = $this->input->post('password');
                $confirm_password = $this->input->post('confirm_password');
                    if($password==$confirm_password)
                    {
                        $password_salt = md5(rand());
                        $password_hash = md5($password_salt.$password).':'.$password_salt;
                        $user_details['username'] = $this->input->post('username');   
                        $user_details['mobile_number'] = (string) $this->input->post('mobile_number');
                        $user_details['date_of_birth'] = (!empty($this->input->post('date_of_birth')) ? $this->input->post('date_of_birth') : NULL );
                        $user_details['password'] = $password_hash;
                        $user_details['first_name'] = $this->input->post('first_name');
                        $user_details['last_name'] = $this->input->post('last_name');
                        $user_details['display_name'] = $this->input->post('first_name').(!empty($this->input->post('last_name')) ? $this->input->post('last_name') : '');
                        $user_details['company_name'] = (!empty($this->input->post('company_name')) ? $this->input->post('company_name') : NULL );
                        $user_details['designation'] = (!empty($this->input->post('designation')) ? $this->input->post('designation') : NULL );
                        $user_details['bio'] = (!empty($this->input->post('bio')) ? $this->input->post('bio') : NULL );
                        $user_details['company_id'] = '0';
                        $user_details['email_id'] = $this->input->post('email_id');
                        $user_details['image_id'] = $this->input->post('image_id');

                        $is_add = $this->user_model->add_data('users',$user_details);
                      
                        $check_company = $this->user_model->get_data('companies','s',array('company_name'=>$_POST['company_name']));

                        if (empty($check_company)) {
                            $company_details['company_name'] = (!empty($this->input->post('company_name')) ? $this->input->post('company_name') : $this->input->post('first_name'));
                            $company_details['company_type'] =$this->input->post('user_type');
                            $company_details['company_code'] ='';
                            $company_details['phone_1'] = $this->input->post('mobile_number');
                            $company_details['email_1'] = $this->input->post('email_id');
                            $company_details['address'] = $this->input->post('address_1');
                            $company_details['city'] = $this->input->post('city');
                            $company_details['state'] = $this->input->post('state');
                           // $company_details['country'] = $this->input->post('country');
                            $company_details['country_code'] = $this->input->post('country_code');
                            $company_details['logo_id'] = '0';
                            $company_details['description'] = '';
                            $company_details['phone_2'] = '';
                            $company_details['email_2'] = '';
                            $company_details['currency'] = '';
                            $company_details['pin_code'] = '';
                            $company_details['website'] = '';
                            $company_details['created_by'] = $is_add;
                            $company_details['updated_by'] = $is_add;

                            $company_id = $this->user_model->add_data('companies',$company_details); 
                        }else{
                            $company_id = $check_company->id;
                        }

                        if (!empty($company_id)) {
                            $this->user_model->update_data('users',$is_add,array('company_id'=>$company_id));
                        }
                        if (!empty($is_add)) {

                            $site_user_details['user_id'] = $is_add;
                            $site_user_details['user_type'] =$this->input->post('user_type');
                            $site_user_details['site_id'] = $site_details->id;
                            $site_user_details['m_sub_domain'] = $site_details->m_sub_domain;

                            $this->user_model->add_data('site_users',$site_user_details); 


                            if (!empty($_POST['user_type'])) 
                            {
    
                               $check_user_type = $this->user_model->get_data('user_types','s',array('user_type_key'=>$_POST['user_type']));
                               if (!empty($check_user_type->last_insert_number)) 
                               {
    
                                    $this->db->update('user_types',array('last_insert_number'=>($check_user_type->last_insert_number + 1)), array('user_type_key' => $_POST['user_type'],'site_id' => $site_details->id));
                                    $user_type_data = $this->user_model->get_data('user_types','s',array('user_type_key'=>$_POST['user_type']));
    
                               }
                               else
                               {
    
                                    $number_count = $this->user_model->countdata('site_users',array('user_type'=>$_POST['user_type']));
                                    $this->db->update('user_types',array('last_insert_number'=>(!empty($number_count) ? $number_count : 1 )), array('user_type_key' => $_POST['user_type'],'site_id' => $site_details->id));
                                    $user_type_data = $this->user_model->get_data('user_types','s',array('user_type_key'=>$_POST['user_type']));
                               }
                              
                            }
                            
                            $user_number_created = $this->user_model->userNumberCreated($user_type_data);
                            $this->db->update('users',array('user_number'=>(!empty($user_number_created) ? $user_number_created : '' )), array('id' => $is_add));

                            $url = site_url('qm/site/'.$m_subdomain.'/users');
                            echo json_encode(['status' => 201, 'msg' => lang('users_msg_user_added'),'msg_type'=>get_alert_message_type(),'url' => $url]);
                            exit();
                        
                            

                        }else{
                             echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
                            exit();
                        }

                    }else{
                       echo json_encode(['status' => 400, 'msg' => lang('users_msg_password_mismatch'), 'msg_type'=>get_alert_message_type()]); 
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
        $data['images_library'] = $this->user_model->get_data('images','L');
        $data['user_types'] = $this->user_model->get_data('user_types','L',array('site_id'=>$site_details->id,'user_type_status'=>'1'));
        $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/users/add_user', $data);

    }else{
        $data['page_title'] = lang('p_add_user_dt');
        $data['page_description'] = lang('p_add_user_dd') ;
        $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/error_permission', $data);
    }
    }


    
     /**
     * This function will display list user
     *
     * @param string $m_subdomain Use Condition for get site wise role 
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'list_user'
    */ 

    function list($m_subdomain) {

        $data['page_title'] = lang('users_list_title') ;
        $data['m_subdomain'] = $m_subdomain;
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $is_allow = is_action_allow('p_users_list','users');
        if(!empty($is_allow) && $is_allow == 1)
        {
            $role = '';
            if (!empty($_GET['role']))
            {
                $role = (string) $_GET['role'];
            }
            elseif (!empty($_POST['user_type']))
            {
                $role = (string) $_POST['user_type'];
            }
            $search = '';
            if (isset($_GET['s']))
            {
                $search = trim((string) $_GET['s']);
            }
            elseif (!empty($_POST['email']))
            {
                $search = trim((string) $_POST['email']);
            }
            $search_value = array(
                'user_type' => $role,
                'email' => $search,
                'company' => !empty($_POST['company']) ? $_POST['company'] : '',
            );
            $site_filter = array('site_id'=>$site_details->id,'m_sub_domain'=>$site_details->m_sub_domain);
            $data['search_value'] = $search_value;
            $data['current_role'] = $role;
            $data['search_query'] = $search;
            $total_count = $this->user_model->search_user_list($search_value, $site_filter)->num_rows();
            $data['list_count'] = $total_count;
            $pagination_url = base_url(get_lang().'/qm/site/'.$m_subdomain.'/users');
            $pagination_link = pagination_link($pagination_url,$total_count,10,7);
            $data['pagenum'] = $page = $pagination_link['page'];
            $per_page = $pagination_link['per_page'];
            $data["links"] = $pagination_link['links'];
            $data["users_data"]  = $this->user_model->search_user_list($search_value, $site_filter, $per_page, $page)->result();
            $data['user_types'] = $this->user_model->get_data('user_types','L',array('site_id'=>$site_details->id,'user_type_status'=>'1'));
            $data['role_counts'] = $this->user_model->count_users_by_type($site_filter);
            $data['count_all'] = $this->user_model->search_user_list(array(), $site_filter)->num_rows();
            $data['post_counts'] = array();
            $post_rows = $this->db->select('created_by, COUNT(*) AS total')->group_by('created_by')->get('content')->result();
            if (!empty($post_rows))
            {
                foreach ($post_rows as $post_row)
                {
                    $data['post_counts'][(int) $post_row->created_by] = (int) $post_row->total;
                }
            }
            $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout',ADMIN_THEME_PREFIX.$active_theme.'/users/list_user', $data);
        }
        else
        {
            $data['page_title'] = lang('p_users_list_dt') ;
            $data['page_description'] = lang('p_users_list_dd') ;
            $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/error_permission', $data);
        }
    }


        /**
     *  This function will Update of user
     *
     * @param string $m_subdomain Use Condition for get site wise user 
     * @param int $id Use Condition for get user  
     *
     * @author  Pawan Patidar
     * @return This will return Update user
    */ 


    function edit($m_subdomain,$id=null) {

        if (empty($id)) 
        {
            $id = $_SESSION['id'];
        }
        $current_user_id = (int) $this->session->userdata('id');
        $editing_id = !empty($id) ? (int) $id : $current_user_id;
        $data['page_title'] = ($editing_id === $current_user_id) ? lang('users_user_profile_title') : lang('users_edit_user_title');
        $data['is_own_profile'] = ($editing_id === $current_user_id);
        $data['m_subdomain'] = $m_subdomain;
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        $this->load->model('qmforms/qm_form_model'); 
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['edit_data'] = $this->user_model->get_user_data('users','s',$id);
        $data['user_types'] = $user_types = $this->user_model->get_data('user_types','L',array('site_id'=>$site_details->id,'user_type_status'=>'1'));
        $data['site_users'] = $site_users =  $this->user_model->get_data('site_users','s',array('site_id'=>$site_details->id,'user_id'=>$id));
        $this->load->model('notifications/notification_model');
        $data['site_notifications'] = $this->user_model->get_site_notifications(array('user_id'=>$id,'user_type_key' => $site_users->user_type,'site_id' => $site_details->id));
        $data['user_address'] = $this->user_model->get_data('address','L',array('user_id'=>$id));
        if(!empty($_POST))
        {   
            $this->form_validation->set_rules('first_name', lang('first_name'), 'required', array('required' => lang('users_msg_firstname_required')));
        
            $this->form_validation->set_rules('email_id', lang('email'), 'required', array('required' => lang('users_msg_email_required')));
         

            if ($this->form_validation->run() == true) 
            {
            
                 
                $user_details['mobile_number'] = (string) $this->input->post('mobile_number');
                $user_details['first_name'] = $this->input->post('first_name');
                $user_details['last_name'] = $this->input->post('last_name');
                $display_name = trim((string) $this->input->post('display_name'));
                if ($display_name === '')
                {
                    $display_name = trim($this->input->post('first_name').' '.$this->input->post('last_name'));
                }
                $user_details['display_name'] = $display_name;
                $user_details['company_name'] = $this->input->post('company_name');
                $user_details['email_id'] = $this->input->post('email_id');
                $user_details['date_of_birth'] = (!empty($this->input->post('date_of_birth')) ? $this->input->post('date_of_birth') : NULL );
                $user_details['designation'] = (!empty($this->input->post('designation')) ? $this->input->post('designation') : NULL );
                $user_details['bio'] = (!empty($this->input->post('bio')) ? $this->input->post('bio') : NULL );

                if ($_POST['image_id']) {
                  $user_details['image_id'] = $this->input->post('image_id'); 
                }
                $is_update = $this->user_model->update_data('users',$id,$user_details);

                if (!empty($is_update)) {
                   
                    if (!empty($_POST['user_type']))
                    {
                        $this->db->where('user_id',$id)->update('site_users',array('user_type' => $_POST['user_type']));
                    }
        
                  
                    $url = site_url('qm/site/'.$m_subdomain.'/user/edit/'.$id);
                    echo json_encode(['status' => 201, 'msg' => lang('users_msg_user_updated'),'msg_type'=>get_alert_message_type(),'url' => $url]);
                    exit();
                    
                

                }
                else
                {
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
       
        $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/users/edit_user', $data);
    }


    /**
     * This function delete user record.
     *
     * @param string $m_subdomain Use Condition for get site wise user 
     * @param int $id Use Condition for get user  
     * 
     * @author Pawan Patidar
     * @return true and false of delete user
    */

    function delete($m_subdomain,$id) {

        $User_details= $this->db->select('*')->from('users')->where('id', $id)->get()->row();
        if ($User_details->id == $id) {
           $is_delete = $this->db->where('id', $id)->delete(' users');
        }    

        if (!empty($is_delete)) {
            echo json_encode(['status' => 201, 'msg' =>  lang('user_delete_successfully'),'msg_type'=>get_alert_message_type(),'url' => $_SERVER['HTTP_REFERER']]);
            exit();

        }else{
             echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
            exit();
        }

    }


    
    /**
     * This function delete user image record.
     *
     * @param int $id Use Condition for get user  
     * 
     * @author Pawan Patidar
     * @return true and false of delete user
    */
    
    function delete_user_image($id) {
        $user_details= $this->db->select('*')->from('users')->where('id', $id)->get()->row();
        if ($user_details->id == $id) {
           $is_delete = $this->user_model->update_data('users',$id,array('image_id'=>''));
        }    

        if (!empty($is_delete)) {
            $url = site_url('qm/user/edit/'.$id);
            echo json_encode(['status' => 201, 'msg' =>  lang('user_image_delete_successfully'),'msg_type'=>get_alert_message_type(),'url' => $url]);
            exit();

        }else{
             echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
            exit();
        }

    }


        //    ============== its for assign staff role model============
        function assign_staff_role_model($m_subdomain,$id){
            $data['id'] =$id;
            $data['m_subdomain'] = $m_subdomain;
            $data['staff_role'] = $this->user_model->get_data('staff_role','s',array('staff_id'=>$id));
            $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
            $data['site_user_details'] = $site_user_details = $this->user_model->get_data('site_users','s',array('user_id'=>$id));
            $data['roles'] = $this->user_model->get_data('roles','L',array('user_type_key' => $site_user_details->user_type));
            echo $this->load->view(ADMIN_THEME_PREFIX.$active_theme.'/users/assign_staff_role_model', $data);
        }

        function assign_role($m_subdomain,$id){
            if(!empty($_POST))
            {  
                $this->form_validation->set_rules('role_id', '', 'required', array('required' => lang('u_rassign_atleast_one')));

                if ($this->form_validation->run() == true) {

                    $role_details['staff_id'] = $id;
                    $role_details['role_id'] = $this->input->post('role_id');
                    $role_details['created_by'] = $this->session->userdata('id');
                    $role_details['updated_by'] = $this->session->userdata('id');
                 
                    $check_staff_role = $this->user_model->get_data('staff_role','s',array('staff_id'=>$id));
                     
                    if(!empty($check_staff_role)){
                        $is_add = $this->db->where('staff_id',$id)->update('staff_role',$role_details);
                    }else{
                        $is_add = $this->user_model->add_data('staff_role',$role_details);
                    }
          
                    if (!empty($is_add)) {
                        $url = site_url('qm/site/'.$m_subdomain.'/users');
                        echo json_encode(['status' => 201, 'msg' => lang('u_rassign_done'),'msg_type'=>get_alert_message_type(),'url' => $url]);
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



/*
    * Code By Madhuma Corporation Limited
    * www.madhuma.com, 
    * Programmer : Pawan Patidar
    * Code Start Change Password
    */

    function change_password($m_subdomain)
    {
        $data['page_title'] = lang('users_change_password_title');
        $data['site_details'] = get_site_details_by_msubdomain($m_subdomain);
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['m_subdomain'] = $m_subdomain;
        $id = $this->session->userdata('id');
        $data['user_details'] = $user_details = $this->user_model->get_profile_data('users','S',$id);
        
        if(!empty($_POST))
        {

            $this->form_validation->set_rules('old_password', '', 'required', array('required' => lang('users_msg_c_pass_required')));
            $this->form_validation->set_rules('new_password',  '', 'required', array('required' => lang('users_msg_n_pass_required')));
            $this->form_validation->set_rules('confirm_password', '', 'required', array('required' => lang('users_msg_cn_pass_required')));
            
            if ($this->form_validation->run() == true) {
                $old_password = $this->input->post('old_password');

                $user_password = $user_details->password;

                $password_hash_parts = explode(':', $user_password);
                $password_sha = $password_hash_parts[0];
                $password_salt = $password_hash_parts[1];
                $current_password_hash = md5($password_salt.$old_password).':'.$password_salt;
            

                if($current_password_hash == $user_password) 
                {

                    $password = $this->input->post('new_password');
                    $password_confirm = $this->input->post('confirm_password');

                    if($password==$password_confirm){
                        $password_salt = md5(rand());
                        $password_hash = md5($password_salt.$password).':'.$password_salt;
                        
                        $is_update = $this->user_model->update_data('users',$id,array('password'=>$password_hash,'temp_pass'=>'0'));
                        
                        if (!empty($is_update)) 
                        {
                            $url = site_url('qm/site/'.$m_subdomain.'/change-password');
                            echo json_encode(['status' => 201, 'msg' => lang('users_msg_pass_changed'),'msg_type'=>get_alert_message_type(),'url' => $url]);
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
                            echo json_encode(['status' => 400, 'msg' => lang('users_msg_password_mismatch'), 'msg_type'=>get_alert_message_type()]); 
                            exit();
                    }
                }
                else
                {
                    echo json_encode(['status' => 400, 'msg' => lang('users_msg_wrong_pass'), 'msg_type'=>get_alert_message_type()]); 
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
        
        $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/users/change_password', $data);
    }

    //   ============== its for profile_image delete ============
    
    function delete_profile_image($m_subdomain) {
        $id = $this->session->userdata('id');
        $user_details= $this->db->select('*')->from('users')->where('id', $id)->get()->row();
        if ($user_details->id == $id) {
           $is_delete = $this->user_model->update_data('users',$id,array('image_id'=>''));
        }    

        if (!empty($is_delete)) {
            $url = site_url('qm/site/'.$m_subdomain.'/profile');
            echo json_encode(['status' => 201, 'msg' =>  lang('profile_image_delete_successfully'),'msg_type'=>get_alert_message_type(),'url' => $url]);
            exit();

        }else{
             echo json_encode(['status' => 400, 'msg' => lang('deleted_failed'), 'msg_type'=>get_alert_message_type()]);  
            exit();
        }

}



    // <!--end -  User module data --!>

}
