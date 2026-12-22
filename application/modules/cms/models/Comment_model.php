<?php

if (!defined('BASEPATH'))

    exit('No direct script access allowed');

class Comment_model extends CI_Model

{
    function __construct()
    {
        parent::__construct();

    }

    /**
     * This function get Comment List record.
     *
     * @param integer $default_site  default_site contain default_site of Page List which will be get.
     * @param array   $search_value  search_value contain search_value of Page which will be fillter Page.
     * @param integer $offset offset contain offset of Page which will be get Page starting id.
     * @param integer $limit limit contain limit of Page which will be get Page one page limit.
     * 
     * @author Pawan Patidar
     * @return data of Comment List record
    */

    function getCommentList($default_site,$search_value=array(),$offset = null, $limit = null)
    {
        $this->db->select('qm_content_v.*,qm_content_v.id as content_id,qm_content_v.content_type_key,comments.*');
        $this->db->join('qm_content_v', 'comments.content_id = qm_content_v.id','left');
        if (isset($search_value) && !empty($search_value))
        {
            $this->db->group_start();
            $this->db->like('comments.name', $search_value);
            $this->db->or_like('comments.comment', $search_value);
            $this->db->group_end(); //close bracket
        }
        $this->db->where('comments.site_id', $default_site['site_id']);

        if (!empty($default_site['content_id'])) 
        {
            $this->db->where('comments.content_id', $default_site['content_id']);
        }
        if (isset($default_site['status']) && $default_site['status'] !== '' && $default_site['status'] !== NULL)
        {
            $this->db->where('comments.status', $default_site['status']);
        }
        $this->db->order_by('comments.id','desc');
        $this->db->limit($offset, $limit);
        return $this->db->get('comments');
    }


    function updateCommentData($id,$data)
    {
       return $this->db->update('comments', $data, "id = {$id}");
    }

}
