<?php

if (!defined('BASEPATH'))

    exit('No direct script access allowed');

class User_model extends CI_Model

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


    function countdata($table,$option = array())
    {
        return $this->db->get_where($table,$option)->num_rows();  
    }

    function search_user_list($search_value=array(),$site_details,$offset = null, $limit = null)
    {
        $user_id = $this->session->userdata('id');
        $table_images = 'images';
        $this->db->select('users.*, '.$table_images.'.upload_path,user_types.user_type,user_types.user_type_key');
        $this->db->join('users', 'site_users.user_id = '.'users.id');
        $this->db->join('user_types', 'site_users.user_type = '.'user_types.user_type_key','left');
        $this->db->join($table_images, 'users.image_id = '.$table_images.'.id','left');

        if (!empty($search_value['user_type']))
        {
            $this->db->where('site_users.user_type', $search_value['user_type']);
        }
        if (!empty($search_value['company']))
        {
            $this->db->like('users.company_name', $search_value['company']);
        }
        if (!empty($search_value['email']))
        {
            $search = $search_value['email'];
            $this->db->group_start();
            $this->db->like('users.email_id', $search);
            $this->db->or_like('users.display_name', $search);
            $this->db->or_like('users.username', $search);
            $this->db->or_like('users.first_name', $search);
            $this->db->or_like('users.last_name', $search);
            $this->db->or_like('users.mobile_number', $search);
            $this->db->group_end();
        }

        $this->db->where('site_users.site_id', $site_details['site_id']);
        $this->db->group_by('users.id');
        
        $this->db->limit($offset, $limit);
        return $result = $this->db->get('site_users');

    }

    function count_users_by_type($site_details)
    {
        $this->db->select('site_users.user_type, COUNT(DISTINCT site_users.user_id) AS total');
        $this->db->where('site_users.site_id', $site_details['site_id']);
        $this->db->group_by('site_users.user_type');
        $rows = $this->db->get('site_users')->result();
        $counts = array();
        if (!empty($rows))
        {
            foreach ($rows as $row)
            {
                $counts[$row->user_type] = (int) $row->total;
            }
        }
        return $counts;
    }


    function check_column_exist($where, $id_field, $id, $table) { 

        $this->db->where($where);
        $this->db->where($id_field . '!=', $id);
        $data = $this->db->get($table)->row();
        return $data;
    }

    function get_user_data($table,$Type='L',$id)
    {
        $table_images = 'images';
        $this->db->select('users.*, '.$table_images.'.upload_path');
        $this->db->join($table_images, 'users.image_id = '.$table_images.'.id');
        $result = $this->db->get_where('users',array('users.id' => $id))->result();
        if (empty($result)) {
           $this->db->select('*');
           $result = $this->db->get_where('users',array('id' => $id))->result();
        }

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

    function addUserdata($data)
    {   
      
        $this->db->insert('users', $data);
        return $this->db->insert_id();
    }


    function getUserdata($username)
    {
        return $this->db->get_where('users',array('username'=>$username))->row();  
    }


    function getUserbyEmaildata($email_id)
    {
        return $this->db->get_where('users',array('email_id'=>$email_id))->row();  
    }

    function getUserbyMobileNumberdata($mobile_number)
    {
        return $this->db->get_where('users',array('mobile_number'=>$mobile_number))->row();  
    }

    function get_site_notifications($where_condition = array())
    {
        $this->db->select('notifications.*');
        $this->db->join('notification_user_type', 'notifications.id = notification_user_type.notification_id','left');
        $this->db->where('notifications.site_id',$where_condition['site_id']);
        $this->db->where('notification_user_type.user_type_key',$where_condition['user_type_key']);
        return $result= $this->db->get('notifications')->result();  
    }

    function addSiteUserdata($data)
    {   
        $this->db->insert('site_users', $data);
        return $this->db->insert_id();
    }


    function create_user_front_order($user_data)
    {
        $check_users = $this->getUserbyEmaildata($this->input->post('email_id'));
        if (empty($check_users)) {
            $check_users = $this->getUserbyMobileNumberdata($this->input->post('mobile_number'));
        }
       
        if(empty($check_users)){
        
            $user_type = 'CLIENTS';  
            $user_details['first_name'] = $user_data['first_name'];
            $user_details['last_name'] = $user_data['last_name'];
            $user_details['email_id'] = $this->input->post('email_id');
            $user_details['mobile_number'] = $this->input->post('mobile_number');
            $user_details['display_name'] = (!empty($this->input->post('first_name')) ? $this->input->post('first_name') : '' ).(!empty($this->input->post('last_name')) ? ' '.$this->input->post('last_name') : '' );

            $user_id = $this->addUserdata($user_details);

            if (!empty($user_id)) 
            {
                $site_user_details['user_id'] = $user_id;
                $site_user_details['user_type'] = $user_type;
                $site_user_details['site_id'] = $_SESSION['site_id'];
                $site_user_details['m_sub_domain'] = $_SESSION['m_sub_domain'];

                $this->addSiteUserdata($site_user_details); 
                if (!empty($user_type)) 
                {

                    $user_type_data = $this->get_data('user_types','s',array('user_type_key'=>$user_type,'site_id' => $_SESSION['site_id'])); 
                }
                
                $user_number_created = $this->userNumberCreated($user_type_data);
                $this->db->update('users',array('user_number'=>(!empty($user_number_created) ? $user_number_created : '' )), array('id' => $user_id));

            }
        }
        else
        {
            $user_id = $check_users->id;
        }

        return $user_id;
    }


    function userNumberCreated($user_type_data)
    {
        $number = sprintf('%0'.$user_type_data->number_length.'d',($user_type_data->last_insert_number));
        if (!empty($user_type_data->prefix)) 
        {
            
           $number_prefix1 = str_replace('{YYYY}',date('Y'),$user_type_data->prefix);
           $number_prefix2 = str_replace('{MM}',date('m'),$number_prefix1);
           $number_prefix3 = str_replace('{YY}',date('y'),$number_prefix2);
           $number_prefix4 = str_replace('{YY-YY}',date('y').'-'.date('y', strtotime('+1 year')),$number_prefix3);
           $number_prefix5 = str_replace('{MM-YY}',date('m').'-'.date('y'),$number_prefix4);
           $number_prefix6 = str_replace('{MMYY}',date('m').date('y'),$number_prefix5);
           $number_prefix = $number_prefix6;
        
            $number_prefix_with_separator = $number_prefix.(!empty($user_type_data->part_separator) ? $user_type_data->part_separator : '' );
        }

        if (!empty($user_type_data->suffix)) 
        {

            $number_suffix1 = str_replace('{YYYY}',date('Y'),$user_type_data->suffix);
            $number_suffix2 = str_replace('{MM}',date('m'),$number_suffix1);
            $number_suffix3 = str_replace('{YY}',date('y'),$number_suffix2);
            $number_suffix4 = str_replace('{YY-YY}',date('y').'-'.date('y', strtotime('+1 year')),$number_suffix3);
            $number_suffix5 = str_replace('{MM-YY}',date('m').'-'.date('y'),$number_suffix4);
            $number_suffix6 = str_replace('{MM-YY}',date('m').date('y'),$number_suffix5);
            $number_suffix = $number_suffix6;

            $number_suffix_with_separator = (!empty($user_type_data->part_separator) ? $user_type_data->part_separator : '' ).$number_suffix;
        }
    

        $user_number = (!empty($number_prefix_with_separator) ? $number_prefix_with_separator : '' ).(!empty($number) ? $number : '' ).(!empty($number_suffix_with_separator) ? $number_suffix_with_separator : '' );

        return $user_number;
    }



    function get_profile_data($table,$Type='L',$id)
    {
        $this->db->select('users.*, images.upload_path');
        $this->db->join('images', 'users.image_id = images.id');
        $result = $this->db->get_where('users',array('users.id' => $id))->result();
        if (empty($result)) {
           $this->db->select('*');
           $result = $this->db->get_where('users',array('id' => $id))->result();
        }
       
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

}
