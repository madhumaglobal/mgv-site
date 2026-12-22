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

    function get_count_data($table,$option = array())
    {
       return $result= $this->db->get_where($table,$option)->num_rows();   
    }

    function getSiteUserCountData($site_id)
    {
        $this->db->select('users.*');
        $this->db->join('users', 'site_users.user_id = '.'users.id','inner');
        $this->db->where('site_users.site_id', $site_id);
        return $result = $this->db->get('site_users')->num_rows();
    }


    function getLatestLeadData($site_details)
    {
        return $result= $this->db->order_by('created_at','desc')->limit('10')->get_where('leads',array('site_id' => $site_details['site_id']))->result();  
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
	* This will give All Monitor Page Url Hits count.
	*
	* @author Pawan Patidar
	* @return All Monitor Page Url Hits for desired contry
	*/

	public function GetErrorMonitorPageUrlHitsCount()
	{  
        $this->db->select('error_monitor.*');
        $this->db->group_by('error_monitor.page_url');
        $this->db->where('error_monitor.status', '0');  
        return $result = $this->db->get_where('error_monitor')->num_rows();
		 
	}



    /**
	* This will give Latest 10 Support Tickets.
	*
	* @author Pawan Patidar
	* @return Latest 10 Support Tickets for desired application
	*/

    function openSupportTicketsCountData($site_details)
    {
        $user_id = $this->session->userdata('id');
        $this->db->select("tickets.id");
        $this->db->from('tickets');
        $this->db->where('tickets.create_by', $user_id);
        $this->db->group_start();
        $this->db->where('tickets.site_id', $site_details['site_id']);
        $this->db->or_where('tickets.site_id','0');
        $this->db->where('tickets.status','1');
        $this->db->group_end();
        return $result= $this->db->get()->num_rows();  
    }

    /**
	* This will give Latest 10 Support Tickets.
	*
	* @author Pawan Patidar
	* @return Latest 10 Support Tickets for desired application
	*/

    function GetLatestSupportTicketsData($site_details)
    {
        $user_id = $this->session->userdata('id');
        $this->db->select("*,tickets.id");
        $this->db->from('tickets');
        $this->db->group_start();
        $this->db->where('tickets.site_id', $site_details['site_id']);
        $this->db->or_where('tickets.site_id','0');
        $this->db->group_end();
        $this->db->group_by('tickets.id');
        $this->db->order_by('tickets.id','desc');
        $this->db->limit('5');
        return $result= $this->db->get()->result();  
    }


    /**
	* This will give Latest 5 Blog.
	*
	* @author Pawan Patidar
	* @return Latest 5 Blog for desired application
	*/

    function getLatestBlogData($site_details)
    {
        $this->db->select('qm_content_v.*,images.upload_path');
        $this->db->join('images','qm_content_v.featured_img = images.id','left');
        $this->db->where('qm_content_v.site_id',$site_details['site_id']);
        $this->db->where('qm_content_v.content_type_key',$site_details['content_type_key']);
        $this->db->order_by('qm_content_v.created_at','desc');
        $this->db->limit('5');
        return $result= $this->db->get('qm_content_v')->result(); 
     
    }

    function getLatestContent($site_id, $content_type_key, $status = NULL, $limit = 5)
    {
        $this->db->from('content');
        $this->db->where('site_id', $site_id);
        $this->db->where('content_type_key', $content_type_key);
        if ($status !== NULL && $status !== '')
        {
            $this->db->where('status', $status);
        }
        $this->db->order_by('created_at', 'desc');
        $this->db->limit((int) $limit);
        return $this->db->get()->result();
    }

    function getRecentComments($site_id, $limit = 5)
    {
        $this->db->select('comments.*, content.title_inter, content.content_type_key');
        $this->db->from('comments');
        $this->db->join('content', 'content.id = comments.content_id', 'left');
        $this->db->where('comments.site_id', $site_id);
        $this->db->order_by('comments.id', 'desc');
        $this->db->limit((int) $limit);
        return $this->db->get()->result();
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
}
