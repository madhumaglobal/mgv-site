<?php

if (!defined('BASEPATH'))

    exit('No direct script access allowed');

class Login_model extends CI_Model

{

    function __construct()
    {
        parent::__construct();

    }
    
    function add_data($table,$data)
    {
         $this->db->insert($table, $data);
         return $this->db->insert_id();
    }

    function update_data($table,$id,$data)
    {
       return $this->db->update($table, $data, "id = {$id}");
    }

    function get_data($table,$Type='L',$option = array())
    {
        $result= $this->db->get_where($table,$option)->result();  
        if($Type == 'L')
       {
           return $result;
       }
       else
       {
           if(!empty($result))
           return $result[0];
           else
           return $result;
       }     
    }

    function user_login($data,$check_username = array())
    {

            $mobile_number = $data['mobile_number'];
            $password = $data['password'];
            $allow_login_field = array();
            if (!empty($check_username->apply_site_wise_login_rules)) {
              
                $allow_login_settings = $this->setting_model->getGroupSettings('LOGIN_SETTINGS',$_SESSION['site_id']);

                foreach ($allow_login_settings as $allow_login_setting) {
                    
                    if (($allow_login_setting->setting_key == 'ALLOW_USER_NUMBER_LOGIN') && (!empty($allow_login_setting->setting_value)) ){
                       $allow_login_field[] = 'user_number';
                    }
                    if (($allow_login_setting->setting_key == 'ALLOW_EMAIL_LOGIN') && (!empty($allow_login_setting->setting_value)) ){
                        $allow_login_field[] = 'email_id';
                    }
                    if (($allow_login_setting->setting_key == 'ALLOW_MOBILE_NUMBER_LOGIN') && (!empty($allow_login_setting->setting_value)) ){
                        $allow_login_field[] = 'mobile_number';
                    }
                    if (($allow_login_setting->setting_key == 'ALLOW_USERNAME_LOGIN') && (!empty($allow_login_setting->setting_value)) ){
                        $allow_login_field[] = 'username';
                    }
                }

            }
            else
            {

                $allow_login_settings = $this->setting_model->getGroupSettings('GLOBAL_LOGIN_SETTINGS');

                foreach ($allow_login_settings as $allow_login_setting) {
                    if (($allow_login_setting->setting_key == 'ALLOW_USER_NUMBER_LOGIN_GLOBAL') && (!empty($allow_login_setting->setting_value)) ){
                        $allow_login_field[] = 'user_number';
                    }
                    if (($allow_login_setting->setting_key == 'ALLOW_EMAIL_LOGIN_GLOBAL') && (!empty($allow_login_setting->setting_value)) ){
                        $allow_login_field[] = 'email_id';
                    }
                    if (($allow_login_setting->setting_key == 'ALLOW_MOBILE_NUMBER_LOGIN_GLOBAL') && (!empty($allow_login_setting->setting_value)) ){
                        $allow_login_field[] = 'mobile_number';
                    }
                    if (($allow_login_setting->setting_key == 'ALLOW_USERNAME_LOGIN_GLOBAL') && (!empty($allow_login_setting->setting_value)) ){
                        $allow_login_field[] = 'username';
                    }

                }
            }


            if (!empty($allow_login_field)) {
              
                $this->db->select('users.*,site_users.user_type');
                $this->db->join('site_users', 'users.id = '.'site_users.user_id','left');
                $this->db->where('site_users.site_id',$_SESSION['site_id']);
                $this->db->group_start();
                foreach ($allow_login_field as $key => $allow_login) {
                    if ($key == 0) {
                        $this->db->where('users.'.$allow_login, $mobile_number);
                    }
                    else
                    {
                        $this->db->or_where('users.'.$allow_login, $mobile_number);
                    }
                }
                $this->db->group_end(); 
                $query = $this->db->get('users');
                $records = $query->num_rows();


                if(!empty($records))
                {
                    $result = $query->row();
                
    
                    if (empty($result->status)) {
                        $user_password = $result->password;

                        $password_hash_parts = explode(':', $user_password);
                        $password_sha = $password_hash_parts[0];
                        $password_salt = $password_hash_parts[1];
                        $current_password_hash = md5($password_salt.$password).':'.$password_salt;
            
                        if($current_password_hash == $user_password) 
                        {
                            
                            setUserTypeSession($result->user_type);
                            if (!empty($data['remember_me'])) {
                                $this->session->set_userdata('remember_me', '1');
                            }
                            $this->session->set_userdata('company_name', $result->company_name);    
                            $this->session->set_userdata('id', $result->id);
                            $this->session->set_userdata('username', $result->username);
                            $this->session->set_userdata('mobile_number', $result->mobile_number);
                            $this->session->set_userdata('first_name', $result->first_name);
                            $this->session->set_userdata('last_name', $result->last_name);
                            $this->session->set_userdata('mini_sidebar', $result->mini_sidebar);

                            return 'success';
                        }
                        else
                        {
                            return 'wrongpassword';
                        }

                    }
                    else
                    {
                        return 'locked';
                    }

                }
                else
                {
                    return 'notfound';
                }

            }
            else
            {
                return 'notfound';
            }
        
    }
 

    /**
	* This will give All Sites for that application.
	*
	* @author Pawan Patidar
	* @return All Aailable Sites for desired application
	*/

	public function countAllActiveSites()
	{  
     
		return $this->db->get_where('sites',array('status' => '1'));
		
    }

    /**
	* This will give single user for that application.
	*
	* @author Pawan Patidar
	* @return All Aailable single user for desired application
	*/
    
    public function checkUserWithUserType($mobile_number)
	{
        $this->db->select('users.*,user_types.user_type_key,user_types.apply_site_wise_login_rules,user_types.allow_login');
        $this->db->join('site_users', 'users.id = '.'site_users.user_id','left');
        $this->db->join('user_types', 'site_users.user_type = '.'user_types.user_type_key','left');
        $this->db->where('user_types.allow_login','1');
        $this->db->where('site_users.site_id',$_SESSION['site_id']);
        $this->db->group_start();
        $this->db->where('users.mobile_number', $mobile_number);
        $this->db->or_where('users.username', $mobile_number);
        $this->db->or_where('users.user_number', $mobile_number);
        $this->db->or_where('users.email_id', $mobile_number);
        $this->db->group_end(); 
        return $this->db->get('users')->row();
 
    }


}


