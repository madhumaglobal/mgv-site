<?php

if (!defined('BASEPATH'))

    exit('No direct script access allowed');

class Dashboard_model extends CI_Model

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

    function get_count_data($table,$option = array())
    {
       return $result= $this->db->get_where($table,$option)->num_rows();   
    }

    function check_column_exist($where, $id_field, $id, $table) { 

        $this->db->where($where);
        $this->db->where($id_field . '!=', $id);
        $data = $this->db->get($table)->row();
        return $data;
    }


    function get_latest_lead_data($tabel)
    {
        $this->db->select('*');
        $this->db->group_by('id');
        $this->db->order_by('created_at','desc');
        $this->db->limit('10');
        return $result= $this->db->get_where('leads')->result();  
    }

    function custom_query($query,$status=0)/*status 1 = delete*/
    {
 

      $data = $this->db->query($query);

      if(empty($status)) 
      {
        return $data->result_array();
      }
    }



    /**
     * This function get ToDoList record.
     *
     * @param array   $search_value  search_value contain search_value of ToDoList which will be fillter ToDoList.
     * @param integer $offset offset contain offset of ToDoList which will be get ToDoList starting id.
     * @param integer $limit limit contain limit of ToDoList which will be get ToDoList one page limit.
     * 
     * @author Pawan Patidar
     * @return data of ToDoList record
    */


    function ToDoList($search_value,$offset = null, $limit = null)
    {   
        $user_id = $this->session->userdata('id');
        $this->db->select('*');
            if (isset($search_value) && !empty($search_value))
            {
               $this->db->group_start();
               $this->db->like('to_do_lists.created_at', $search_value);
               $this->db->group_end();
            }
        $this->db->where('created_by',$user_id);
        $this->db->order_by('created_at','desc');
        $this->db->limit($offset, $limit);
        $result= $this->db->get_where('to_do_lists');  
        return $result;
    
    }


}
