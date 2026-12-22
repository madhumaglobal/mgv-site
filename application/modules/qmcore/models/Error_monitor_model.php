<?php

if (!defined('BASEPATH'))

    exit('No direct script access allowed');

class Error_monitor_model extends CI_Model

{
    function __construct()
    {
        parent::__construct();

    }

       
    function addRedirectManagerData($data)
    {   
        $this->db->insert('redirect_manager', $data);
        return $this->db->insert_id();
    }

    function updateErrorMonitordata($source_url,$data)
    {
       return $this->db->where('page_url',$source_url)->update('error_monitor', $data);
    }

    function search_error_monitor_list($site_details,$search_value,$offset = null, $limit = null)
    {
        $this->db->select('error_monitor.*');
         if (isset($search_value['to_date']) || !empty($search_value['from_date']))
        {
            $this->db->group_start();
                if (!empty($search_value['to_date']) && !empty($search_value['from_date'])) 
                {
                    $this->db->where('error_monitor.date_time <=',  date('Y-m-d H:i:s',strtotime($search_value['to_date'])));   
                    $this->db->where('error_monitor.date_time >=',  date('Y-m-d H:i:s',strtotime($search_value['from_date'])));   
   
                }
                else if(!empty($search_value['to_date']) && empty($search_value['from_date']))
                {
                    $this->db->where('error_monitor.date_time',  date('Y-m-d H:i:s',strtotime($search_value['to_date'])));

                }else if(empty($search_value['to_date']) && !empty($search_value['from_date']))
                {
                    $this->db->where('error_monitor.date_time',  date('Y-m-d H:i:s',strtotime($search_value['from_date'])));
                }
                
            $this->db->group_end(); //close bracket
        }
        $this->db->order_by('error_monitor.date_time','desc');
        $this->db->limit($offset, $limit);
        return $result= $this->db->get_where('error_monitor');  
    }


    function search_url_hits_list($site_details,$search_value,$offset = null, $limit = null)
    {
        $this->db->select('error_monitor.*');
         if (isset($search_value['to_date']) || !empty($search_value['from_date']))
        {
            $this->db->group_start();
                if (!empty($search_value['to_date']) && !empty($search_value['from_date'])) 
                {
                    $this->db->where('error_monitor.date_time <=',  date('Y-m-d H:i:s',strtotime($search_value['to_date'])));   
                    $this->db->where('error_monitor.date_time >=',  date('Y-m-d H:i:s',strtotime($search_value['from_date'])));   
   
                }
                else if(!empty($search_value['to_date']) && empty($search_value['from_date']))
                {
                    $this->db->where('error_monitor.date_time',  date('Y-m-d H:i:s',strtotime($search_value['to_date'])));

                }else if(empty($search_value['to_date']) && !empty($search_value['from_date']))
                {
                    $this->db->where('error_monitor.date_time',  date('Y-m-d H:i:s',strtotime($search_value['from_date'])));
                }
                
            $this->db->group_end(); //close bracket
        }
        $this->db->where('error_monitor.status', '0');   
        $this->db->group_by('page_url');
        $this->db->order_by('error_monitor.date_time','desc');
        $this->db->limit($offset, $limit);
        return $result= $this->db->get_where('error_monitor');  
    }
}
