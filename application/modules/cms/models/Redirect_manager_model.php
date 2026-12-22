<?php

if (!defined('BASEPATH'))

    exit('No direct script access allowed');

class Redirect_manager_model extends CI_Model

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



    /**
     * This function get QM Form record.
     *
     * @param array   $search_value  search_value contain search_value of QM Form which will be fillter QM Form.
     * @param integer $offset offset contain offset of QM Form which will be get QM Form starting id.
     * @param integer $limit limit contain limit of QM Form which will be get QM Form one page limit.
     * 
     * @author Pawan Patidar
     * @return data of QM Form record
    */

    function search_redirect_manager_list($site_details,$search_value,$offset = null, $limit = null)
    {
        $table = 'redirect_manager';
        $this->db->select($table.'.*');
        if (isset($search_value) && !empty($search_value))
        {
            $this->db->group_start();
            $this->db->like($table.'.source_url', $search_value);
            $this->db->group_end(); //close bracket
        }
	    $this->db->order_by($table.'.created_at');
        $this->db->limit($offset, $limit);
        return $result= $this->db->get_where($table);  
    }

}
