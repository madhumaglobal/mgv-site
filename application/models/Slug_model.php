<?php

if (!defined('BASEPATH'))

    exit('No direct script access allowed');

class Slug_model extends CI_Model

{
    /*	
	 *	Developed by: Pawan Patel
	 */   

    function __construct()
    {

        parent::__construct();

    }

    function generate_slug($prefix,$table_name,$table_id,$title,$site_id,$m_sub_domain)
    {
        $title = strtolower(preg_replace('/[^A-Za-z0-9-]+/', ' ', $title));
        $title = rtrim($title);
        $title = ltrim($title);
        $slug=preg_replace("/-+/", "-",strtolower(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
   
      
        $table='slug';
        $this->db->from($table);
        $this->db->where('slug', $slug);
        $this->db->where('prefix', $prefix);
        $this->db->where('slug.site_id', $site_id);
        $this->db->where('slug.m_sub_domain', $m_sub_domain);
        $query = $this->db->get();
        $records = $query->num_rows();

        if(empty($records))
        {
            $generate_slug = $slug;
          
            $this->db->insert($table, array('prefix'=>$prefix ,'slug'=>$generate_slug,'table_name'=>$table_name,'table_id'=>$table_id,'site_id'=>$site_id,'m_sub_domain'=>$m_sub_domain));

        }   
        else
        {
            $new_slug = $slug.'-'.rand();
            $check_slug = $this->slug_model->check_slug($prefix, $new_slug);
            
            if (!empty($check_slug)) {
                $generate_slug = $new_slug;
                $this->db->insert($table, array('prefix'=>$prefix ,'slug'=>$new_slug,'table_name'=>$table_name,'table_id'=>$table_id,'site_id'=>$site_id,'m_sub_domain'=>$m_sub_domain));
            }
        }

        return $generate_slug;
    }



    function check_slug($prefix,$slug)
    {
        $table='slug';
        $this->db->from($table);
        $this->db->where('prefix', $prefix);
        $this->db->where($table,$slug);
        $query = $this->db->get();
        $records = $query->num_rows();
        if(empty($records))
        {
            return true;
        }
        else
        {
           return false;
        }
    }


    function check_slug_not_id($slug_id,$prefix,$slug)
    {

        $this->db->from('slug');
        $this->db->where('prefix', $prefix);
        $this->db->where('slug',$slug);
        $this->db->where('id!=',$slug_id);
        $query = $this->db->get();
        $records = $query->num_rows();
        if(empty($records))
        {
            return true;
        }
        else
        {
           return false;
        }
    }
   
}
