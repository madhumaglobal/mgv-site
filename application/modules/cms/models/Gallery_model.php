<?php

if (!defined('BASEPATH'))

    exit('No direct script access allowed');

class Gallery_model extends CI_Model

{

    function __construct()
    {
        parent::__construct();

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


    function getGalleryList($site_details,$search_value= null,$offset = null, $limit = null)
    {
      
        $this->db->select("*");
        $this->db->from('gallery');
        if (isset($search_value) && !empty($search_value))
        {
            $this->db->group_start();
            $this->db->or_like('gallery.gallery_title', $search_value);
            $this->db->group_end(); //close bracket
        }
        $this->db->where('gallery.site_id', $site_details['site_id']);
        $this->db->group_by('gallery.id');
        $this->db->order_by('id','desc');
        $this->db->limit($offset, $limit);
        return $this->db->get();
    }


    function addGallery($data)
    {
         $this->db->insert('gallery', $data);
         return $this->db->insert_id();
    }

    function updateImage($id,$data)
    {
       return $this->db->update('images', $data, "id = {$id}");
    }

    function updateGallery($id,$data)
    {
       return $this->db->update('gallery', $data, "id = {$id}");
    }

    function addGalleryImage($data)
    {
         $this->db->insert('gallery_images', $data);
         return $this->db->insert_id();
    }


    function getAllImagesData($option = array())
    {
        return $this->db->get_where('images',$option)->result();  
    }

    function checkGalleryImagesData($option = array())
    {
        return $this->db->get_where('gallery_images',$option)->row();  
    }


    function listGalleryImage($gallery_id,$search_value,$offset = null, $limit = null)
    {
        $this->db->select("images.*");
        $this->db->join('images', 'gallery_images.image_id = images.id','left');
        $this->db->where('gallery_images.gallery_id',$gallery_id);
        $this->db->limit($offset, $limit);
        return $this->db->get('gallery_images');
    }

    function listGalleryImages($gallery_id,$offset = null, $limit = null)
    {
        $this->db->select("images.*");
        $this->db->join('images', 'gallery_images.image_id = images.id','left');
        $this->db->where('gallery_images.gallery_id',$gallery_id);
        $this->db->limit($offset, $limit);
        return $this->db->get('gallery_images');
    }

    function imageList($default_site,$offset = null, $limit = null)
    {
        $this->db->select("*");
        $this->db->from('images');
        $this->db->where('images.site_id', $default_site['site_id']);
        $this->db->where('images.m_sub_domain', $default_site['m_sub_domain']);
        $this->db->group_by('images.id');
        $this->db->order_by('id','desc');
        $this->db->limit($offset, $limit);
        return $this->db->get();
    }
}
