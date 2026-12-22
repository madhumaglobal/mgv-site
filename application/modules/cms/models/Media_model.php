<?php

if (!defined('BASEPATH'))

    exit('No direct script access allowed');

class Media_model extends CI_Model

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

    function search_image_list($default_site,$search_value,$offset = null, $limit = null)
    {
     
        $this->db->select("*");
        $this->db->from('images');
        if (isset($search_value) && !empty($search_value))
        {
            $this->db->group_start();
            $this->db->like('images.title', $search_value);
            $this->db->or_like('images.description', $search_value);
            $this->db->or_like('images.caption', $search_value);
            $this->db->group_end(); //close bracket
        }
        $this->db->where('images.site_id', $default_site['site_id']);
        if (!empty($default_site['m_sub_domain'])) 
        {
        $this->db->where('images.m_sub_domain', $default_site['m_sub_domain']);
        }
        $this->db->group_by('images.id');
        $this->db->order_by('id','desc');
        $this->db->limit($offset, $limit);
        return $this->db->get();
    }

    function count_image_list($default_site, $search_value = '')
    {
        if (isset($search_value) && $search_value !== '')
        {
            $this->db->group_start();
            $this->db->like('images.title', $search_value);
            $this->db->or_like('images.description', $search_value);
            $this->db->or_like('images.caption', $search_value);
            $this->db->or_like('images.image_name', $search_value);
            $this->db->group_end();
        }
        $this->db->where('images.site_id', $default_site['site_id']);
        if (!empty($default_site['m_sub_domain']))
        {
            $this->db->where('images.m_sub_domain', $default_site['m_sub_domain']);
        }
        return $this->db->count_all_results('images');
    }

    function image_library_page($default_site, $search_value, $limit, $offset)
    {
        $this->db->select("*");
        $this->db->from('images');
        if (isset($search_value) && $search_value !== '')
        {
            $this->db->group_start();
            $this->db->like('images.title', $search_value);
            $this->db->or_like('images.description', $search_value);
            $this->db->or_like('images.caption', $search_value);
            $this->db->or_like('images.image_name', $search_value);
            $this->db->group_end();
        }
        $this->db->where('images.site_id', $default_site['site_id']);
        if (!empty($default_site['m_sub_domain']))
        {
            $this->db->where('images.m_sub_domain', $default_site['m_sub_domain']);
        }
        $this->db->order_by('images.id','desc');
        $this->db->limit((int) $limit, (int) $offset);
        return $this->db->get();
    }


    function imageList($default_site,$offset = null, $limit = null)
    {
        $this->db->select("*");
        $this->db->from('images');
        $this->db->where('images.site_id', $default_site['site_id']);
        if (!empty($default_site['m_sub_domain'])) 
        {
            $this->db->where('images.m_sub_domain', $default_site['m_sub_domain']);
        }
        $this->db->group_by('images.id');
        $this->db->order_by('id','desc');
        $this->db->limit($offset, $limit);
        return $this->db->get();
    }


    function preview_media_image($id)
    {
        $this->db->select("images.upload_path,id,site_id");
        $this->db->from('images');
        $this->db->where('id',$id);
        return $this->db->get()->row();
    }


   /**
     * This function get media single record.
     *
     * @param integer $image_id image_id contain image_id of image which will be get record.
     * 
     * @author Pawan Patidar
     * @return data of single image_id
    */

    function GetImage($image_id)
    {   
        return $this->db->get_where('images',array('id'=>$image_id))->row();  
    }


    
}
