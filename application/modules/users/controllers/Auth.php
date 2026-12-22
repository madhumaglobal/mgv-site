<?php

(defined('BASEPATH')) OR exit('No direct script access allowed');

class Auth extends MY_Controller {

   
    function __construct() {
        parent::__construct();
        $checkStaffUserType = checkStaffUserType($this->session->userdata('user_login'));
        $checkCustomerUserType = checkCustomerUserType($this->session->userdata('user_login'));
        $this->load->model('users/login_model');
        if (!empty($checkStaffUserType->user_type_key) && ($this->session->userdata('user_login') == $checkStaffUserType->user_type_key)) {
            $site_data = $this->db->where('main_site', '1')->get('sites')->row();
            $dashboard = site_url('qm/site/'.get_m_subdomain(!empty($site_data->id) ? $site_data->id : '').'/dashboard');
            redirect((!empty($_POST['redirect_to']) ? $_POST['redirect_to'] : (!empty($_GET['redirect_to']) ?  $_GET['redirect_to'] :  $dashboard)));
        }

        if (!empty($checkCustomerUserType->user_type_key) && ($this->session->userdata('user_login') == $checkCustomerUserType->user_type_key)) {
            redirect(site_url('auth'));
            //exit();
        }
        date_default_timezone_set('Asia/Calcutta');
        $this->load->database();

    }

    function index() {
        if (!empty($_SERVER['MGV_PUBLIC_URI']) && ($_SERVER['MGV_PUBLIC_URI'] == '/auth' || $_SERVER['MGV_PUBLIC_URI'] == '/inter/auth')) {
            redirect(site_url('auth'));
        }
        $this->load->library('user_agent');
        $data['active_theme'] = $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        if (!empty($_SESSION['site_id'])) 
        {
            $data['site_details'] = get_site_data_by_site_id($_SESSION['site_id']);   
        }
        $this->load->helper('captcha');
        $captcha = create_captcha(array(
                'img_path'      => 'captcha/',
                'img_url'       => base_url('/captcha/'),
                'font_path'     => 'captcha/fonts/captcha.ttf',
                'img_width'     => 300,
                'img_height'    => 64,
                'expiration'    => 600, //5 min
                'word_length'   => 4,
                'font_size'     => 16,
                'img_id'        => 'captcha_image_id',
                'pool'          => '0123456789abcdefghijklmnopqrstuvwxyz',
                'colors'        => array(
                        'background' => array(255, 255, 255),
                        'border' => array(228, 229, 231),
                        'text' => array(49, 141, 1),
                        'grid' => array(240, 240, 240)
                )
            ));

            $data['captcha_word'] = $captcha['word'];
            $data['captcha_image'] = $captcha['image'];
            $this->session->set_userdata('captcha', $captcha['word']);

        $data['redirect_to'] = (!empty($_GET['redirect_to']) ? $_GET['redirect_to'] : '' );
        $data['page_title'] = lang('users_login_title');
        $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/login_layout', ADMIN_THEME_PREFIX.$active_theme.'/users/login', $data);


    }


    function register()
    {
        $data['page_title'] = lang('users_registration_title');
        if(!empty($_POST))
        {   
        $this->form_validation->set_rules('company_name', lang('company_name'), 'required|max_length[50]|is_unique[company.company_name]');
        $this->form_validation->set_rules('frist_name', lang('frist_name'), 'required|max_length[50]');
        $this->form_validation->set_rules('last_name',  lang('last_name'), 'required|max_length[50]');
        $this->form_validation->set_rules('email', lang('email'), 'required|valid_email|max_length[100]');
        $this->form_validation->set_rules('username', lang('username'), 'required|is_unique[users.username]|max_length[100]');
        $this->form_validation->set_rules('password', lang('password'), 'required|max_length[32]');
        
           if ($this->form_validation->run() == true) {

                $company_name =$this->input->post('company_name');
                $username =$this->input->post('username');
                $password = $this->input->post('password');
                $password_confirm = $this->input->post('password_confirm');


                    if($password==$password_confirm)
                    {
                         $company_details['company_name'] = $this->input->post('company_name'); 
                         $company_details['company_email'] = $this->input->post('email');
                         $company_details['created_at'] = date("Y-m-d H:i:s");
                         $is_register_company = $this->login_model->add_data('company',$company_details);


                        if (!empty($is_register_company)) {
                            $password_salt = md5(rand());
                            $password_hash = md5($password_salt.$password).':'.$password_salt;
                            $user_details['password'] = $password_hash;
                            $user_details['company_id'] = $is_register_company;
                            $user_details['username'] = $this->input->post('username');
                            $user_details['first_name'] = $this->input->post('frist_name');
                            $user_details['last_name'] = $this->input->post('last_name');
                            $user_details['email_id'] = $this->input->post('email');
                            $user_details['user_type'] = 'c';
                            $user_details['create_by'] = $is_register_company;
                            $user_details['created_at'] = date("Y-m-d H:i:s");
                            $is_register_user = $this->login_model->add_data('users',$user_details);

                            if (!empty($is_register_user)) {
                                 $is_update_company = $this->login_model->update_data('company',$is_register_company,array('admin_id' => $is_register_user,'created_by'=>$is_register_user)); 
                                 
                                $url = site_url('auth');
                                echo json_encode(['status' => 201, 'msg' => lang('customer_add_successfully'),'msg_type'=>get_alert_message_type(),'url' => $url]);
                                exit();

                            }else{
                                 echo json_encode(['status' => 400, 'msg' => lang('registration_failed'), 'msg_type'=>get_alert_message_type()]);  
                                exit();
                            }
                        }
                    }else{
                       echo json_encode(['status' => 400, 'msg' => lang('mismatch_password'), 'msg_type'=>get_alert_message_type()]); 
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
        $this->layout->load(ADMIN_THEME_PREFIX.'global/layout/login', ADMIN_THEME_PREFIX.'global/register', $data);       
    }

    function forget()
    {
        $data['page_title'] = lang('users_forget_password_title');
        $this->layout->load(ADMIN_THEME_PREFIX.'global/layout/login', 'global/forget', $data);   
    }




    function login() {
        $this->load->model('users/login_model');
 
        if(!empty($_POST['mobile_number'])) {
            
           /* if (!empty($_COOKIE['wrong_password_attempt']) && ($_COOKIE['wrong_password_attempt'] >= '2' && $_COOKIE['wrong_password_attempt'] <= '4')) 
            { */
                if (!empty($_POST['captcha_value'])) 
                {
                        $oldCaptcha = $this->session->userdata('captcha');
                        if($oldCaptcha != $_POST['captcha_value'])
                        {
                            echo json_encode(['status' => 400, 'msg' => lang('users_auth_msg_invalid_captcha'), 'msg_type'=>get_alert_message_type()]); 
                            exit();
                        }
                }
                else
                {
                    echo json_encode(['status' => 400, 'msg' => lang('users_auth_msg_invalid_captcha'), 'msg_type'=>get_alert_message_type()]); 
                    exit(); 
                }
            /*
            }
            */

            $check_username = $this->login_model->checkUserWithUserType($_POST['mobile_number']);
           
            if (!empty($check_username)) 
            {


                if (!empty($_COOKIE['wrong_password_attempt']) && ($_COOKIE['wrong_password_attempt'] >= '50'))
                { 
                    if (!empty($check_username->id)) 
                    {
                        $this->login_model->update_data('users',$check_username->id,array('status' =>1));
                    }
                }

                $login_data['mobile_number'] = $_POST['mobile_number'];
                $login_data['password'] = $_POST['password'];
                if (!empty($_POST['remember_me'])) 
                {
                    $login_data['remember_me'] = $_POST['remember_me'];
                }
    
                $loginResult = $this->login_model->user_login($login_data,$check_username);
        
                if($loginResult == 'success')
                {   
                    if (!empty($this->session->userdata('user_login')))
                    {   
                        $site_data = $this->db->where('main_site', '1')->get('sites')->row();
                        $dashboard = site_url('qm/site/'.get_m_subdomain(!empty($site_data->id) ? $site_data->id : '').'/dashboard');
                        echo json_encode(['status' => 201, 'msg' => lang('users_auth_login_success'), 'msg_type'=>get_alert_message_type(), 'url'=> (!empty($_POST['redirect_to']) ? $_POST['redirect_to'] :  $dashboard)]);
                        exit();
                    }
                    else
                    {
                        echo json_encode(['status' => 201, 'msg' => lang('users_auth_login_success'), 'msg_type'=>get_alert_message_type(), 'url'=>site_url()]); 
                        exit(); 
                    }

                }
                else if($loginResult == 'locked')
                {  
                    echo json_encode(['status' => 400, 'msg' => lang('users_auth_msg_account_locked'), 'msg_type'=>get_alert_message_type()]); 
                    exit(); 
                }
                else if($loginResult == 'wrongpassword')
                {  
                    $url = site_url('auth');
                    setcookie('wrong_password_attempt', ((!empty($_COOKIE['wrong_password_attempt']) ? $_COOKIE['wrong_password_attempt'] : 0 ) +1), time() + (86400 * 30), "/");
                    echo json_encode(['status' => 401, 'msg' => lang('users_auth_msg_invalid_username_password'), 'msg_type'=>get_alert_message_type(), 'url'=>$url]); 
                    exit(); 
                }
                else
                {
                    echo json_encode(['status' => 400, 'msg' => lang('users_auth_msg_invalid_username_password'), 'msg_type'=>get_alert_message_type()]); 
                    exit(); 
                }

            }
            else
            {
                echo json_encode(['status' => 400, 'msg' => lang('users_auth_msg_invalid_username_password'), 'msg_type'=>get_alert_message_type()]); 
                exit(); 
             
            }
        
        }
        else
        {
            echo json_encode(['status' => 400, 'msg' => lang('users_auth_msg_invalid_username_password'), 'msg_type'=>get_alert_message_type()]); 
            exit(); 
           
        }

    }


    function refresh_captcha()
    {
        $this->load->helper('captcha');
        $captcha = create_captcha(array(
                'img_path'      => 'captcha/',
                'img_url'       => base_url('/captcha/'),
                'font_path'     => 'captcha/fonts/captcha.ttf',
                'img_width'     => 300,
                'img_height'    => 64,
                'expiration'    => 600, //5 min
                'word_length'   => 4,
                'font_size'     => 16,
                'img_id'        => 'captcha_image_id',
                'pool'          => '0123456789abcdefghijklmnopqrstuvwxyz',
                'colors'        => array(
                        'background' => array(255, 255, 255),
                        'border' => array(228, 229, 231),
                        'text' => array(49, 141, 1),
                        'grid' => array(240, 240, 240)
                )
            ));

            $data['captcha_word'] = $captcha['word'];
            $this->session->set_userdata('captcha', $captcha['word']); 
            echo $captcha['image'];
            die();      
    }

}
