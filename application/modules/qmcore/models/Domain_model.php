<?php

if (!defined('BASEPATH'))

    exit('No direct script access allowed');

class Domain_model extends CI_Model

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


    function getDomainList()
    {
        $this->db->select('domains.*');
        $this->db->order_by('domains.created_at');
        return $result= $this->db->get_where('domains')->result();  
    }


    function get_data($table,$Type='L',$option = array())
    {

        $table = 'domains';
        $this->db->select($table.'.*,');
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
