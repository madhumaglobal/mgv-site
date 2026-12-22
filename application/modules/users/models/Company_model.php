<?php

if (!defined('BASEPATH'))

    exit('No direct script access allowed');

class Company_model extends CI_Model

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


    function search_company_list($search_value,$offset = null, $limit = null)
    {
        $table_images = 'images';
        $this->db->select('companies.*,'.$table_images.'.upload_path');
        $this->db->join($table_images, 'companies.logo_id = '.$table_images.'.id','left');
         if (isset($search_value) && !empty($search_value))
        {
            $this->db->group_start();
            $this->db->like('companies.company_name', $search_value);
            $this->db->group_end(); //close bracket
        }
        $this->db->group_by('companies.id');
        $this->db->order_by('companies.created_at');
        $this->db->limit($offset, $limit);
        return $result= $this->db->get_where('companies');  
    }

    function get_company_data($table,$id)
    {   
        $table_images = 'images';
        $this->db->select('companies.*,'.$table_images.'.upload_path');
        $this->db->join($table_images, 'companies.logo_id = '.$table_images.'.id','left');
        $this->db->where('companies.id',$id);
        $this->db->order_by('companies.created_at');
        return $result= $this->db->get_where('companies')->row();  
 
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

    function get_user_data($table,$Type='L')
    {
        $table_images = 'images';
        $this->db->select('users.*, '.$table_images.'.upload_path');
        $this->db->join($table_images, 'users.image_id = '.$table_images.'.id');
        $result = $this->db->get_where('users')->result();
    
           return $result;
    }
   
}
