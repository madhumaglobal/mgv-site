<?php

if (!defined('BASEPATH'))

    exit('No direct script access allowed');

class Role_model extends CI_Model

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


    function roleList($site_details,$search_value,$offset = null, $limit = null)
    {
        $this->db->select('*');
        if (isset($search_value) && !empty($search_value))
        {   
            $this->db->group_start();
            $this->db->like('roles.role_name', $search_value);
            $this->db->group_end(); //close bracket
        }
        $this->db->where('roles.site_id',$site_details['site_id']);
        $this->db->where('roles.user_type_key',$site_details['user_type_key']);
        $this->db->order_by('roles.created_at');
        $this->db->limit($offset, $limit);
        return $result= $this->db->get_where('roles');  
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

    function get_record_data($table,$Type='L',$option = array())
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

    
}
