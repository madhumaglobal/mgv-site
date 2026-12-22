<?php

if (!defined('BASEPATH'))

    exit('No direct script access allowed');

class Home_model extends CI_Model

{
    function __construct()
    {
        parent::__construct();

    }


    function add_to_do_data($data)
    {
         $this->db->insert('to_do_lists', $data);
         return $this->db->insert_id();
    }



    function get_count_data($table,$option = array())
    {
       return $result= $this->db->get_where($table,$option)->num_rows();   
    }



	/**
	* This will give All User Lead for contry.
	*
	* @author Pawan Patidar
	* @return All User Lead for desired contry
	*/

	public function GetCountryWiseUserLead()
	{  
        $this->db->select('companies.*');
        $this->db->join('companies', 'users.company_id = companies.id');
        return $result = $this->db->get_where('users')->result();
		 
	}


    /**
     * This function get Today ToDoList record.
     *
     * @param array   $search_value  search_value contain search_value of ToDoList which will be fillter ToDoList.
     * @param integer $offset offset contain offset of ToDoList which will be get ToDoList starting id.
     * @param integer $limit limit contain limit of ToDoList which will be get ToDoList one page limit.
     * 
     * @author Pawan Patidar
     * @return data of ToDoList record
    */


    function GetTodayToDoData()
    {   
       $user_id = $this->session->userdata('id');
       $result= $this->db->limit('10')->order_by('created_at','desc')->get_where('to_do_lists',array('created_by'=>$user_id,'status'=>'0'))->result();  
       return $result;
    
    }

    function update_data($table,$id,$data)
    {
       return $this->db->update($table, $data, "id = {$id}");
    }
}