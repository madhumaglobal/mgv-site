<?php

if (!defined('BASEPATH'))

    exit('No direct script access allowed');

class Web_Comment_model extends CI_Model
{
    function __construct()
    {
        parent::__construct();

    }

    function get_comments_data($limit)
    {   
        $this->db->select('comments.*');
        $this->db->where('comments.site_id',$_SESSION['site_id']);
        $this->db->where('comments.status','1');
        $this->db->limit($limit);
        $this->db->order_by('comments.created_at');
        return $result= $this->db->get_where('comments')->result();  
       
    } 
}
