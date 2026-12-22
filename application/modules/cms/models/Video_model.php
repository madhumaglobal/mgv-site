<?php

if (!defined('BASEPATH'))

    exit('No direct script access allowed');

class Video_model extends CI_Model

{

    function __construct()
    {
        parent::__construct();

    }
   
    function addVideoData($data)
    {
         $this->db->insert('videos', $data);
         return $this->db->insert_id();
    }

    function update_data($table,$id,$data)
    {
       return $this->db->update($table, $data, "id = {$id}");
    }

    function search_video_list($default_site,$search_value,$offset = null, $limit = null)
    {
        $this->db->select("*");
        $this->db->from('videos');
        if (isset($search_value) && !empty($search_value))
        {
            $this->db->group_start();
            $this->db->or_like('videos.title', $search_value);
            $this->db->or_like('videos.video_name', $search_value);
            $this->db->group_end(); //close bracket
        }
        $this->db->where('videos.site_id', $default_site['site_id']);
        if (!empty($default_site['m_sub_domain'])) 
        {
        $this->db->where('videos.m_sub_domain', $default_site['m_sub_domain']);
        }
        $this->db->group_by('videos.id');
        $this->db->order_by('id','desc');
        $this->db->limit($offset, $limit);
        return $this->db->get();
    }

    function count_video_list($default_site, $search_value = '')
    {
        if (isset($search_value) && $search_value !== '')
        {
            $this->db->group_start();
            $this->db->like('videos.title', $search_value);
            $this->db->or_like('videos.video_name', $search_value);
            $this->db->group_end();
        }
        $this->db->where('videos.site_id', $default_site['site_id']);
        if (!empty($default_site['m_sub_domain']))
        {
            $this->db->where('videos.m_sub_domain', $default_site['m_sub_domain']);
        }
        return $this->db->count_all_results('videos');
    }

    function video_library_page($default_site, $search_value, $limit, $offset)
    {
        $this->db->select("*");
        $this->db->from('videos');
        if (isset($search_value) && $search_value !== '')
        {
            $this->db->group_start();
            $this->db->like('videos.title', $search_value);
            $this->db->or_like('videos.video_name', $search_value);
            $this->db->group_end();
        }
        $this->db->where('videos.site_id', $default_site['site_id']);
        if (!empty($default_site['m_sub_domain']))
        {
            $this->db->where('videos.m_sub_domain', $default_site['m_sub_domain']);
        }
        $this->db->order_by('videos.id','desc');
        $this->db->limit((int) $limit, (int) $offset);
        return $this->db->get();
    }


    function videoList($default_site,$offset = null, $limit = null)
    {

        $this->db->select("*");
        $this->db->from('videos');
        $this->db->where('videos.site_id', $default_site['site_id']);
        $this->db->where('videos.m_sub_domain', $default_site['m_sub_domain']);
        $this->db->group_by('videos.id');
        $this->db->order_by('videos.id','desc');
        $this->db->limit($offset, $limit);
        return $this->db->get();
    }


    function preview_video($id)
    {
        $this->db->select("videos.upload_thumb_path,id,site_id");
        $this->db->from('videos');
        $this->db->where('id',$id);
        return $this->db->get()->row();
    }


   /**
     * This function get video single record.
     *
     * @param integer $video_id image_id contain video_id of video which will be get record.
     * 
     * @author Pawan Patidar
     * @return data of single video_id
    */

    function GetVideo($video_id)
    {   
        return $this->db->get_where('videos',array('id'=>$video_id))->row();  
    }


    
}