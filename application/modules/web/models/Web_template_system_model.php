<?php

if (!defined('BASEPATH'))

    exit('No direct script access allowed');

class Web_template_system_model extends CI_Model

{
    function __construct()
    {
        parent::__construct();

    }

    /**
	* This will All Template System Js Files for that Theme.
	*
	* @author Pawan Patidar
	* @return single Template System Js Files for desired Theme
	*/

    function get_template_system_js_files($page_details = array())
    {
        $active_template_system = $this->web_setting_model->getSiteWiseSetting('SITE_TEMPLATE_SYSTEM');
        if (!empty($page_details->content_format) && ($page_details->content_format == 'BLOG')) 
        {
            $this->db->select('*');
            $this->db->group_start();
            $this->db->where('load_location','BLOG_SINGLE');
            $this->db->or_where('load_location',NULL);
            $this->db->group_end();
            $this->db->where('ts_key',$active_template_system);
            $this->db->where('file_type', 'JS');
            $get_template_system_js_files= $this->db->get_where('template_sys_files')->result();  

    
        }
        else
        {
            $get_template_system_js_files = $this->db->where(array('ts_key' => $active_template_system,'file_type' => 'JS'))
            ->get('template_sys_files')
            ->result();
    
        }

        return array('get_template_system_js_files'=>$get_template_system_js_files);

    }

    
    /**
	* This will All Template System Css Files for that Theme.
	*
	* @author Pawan Patidar
	* @return single Template System Css Files for desired Theme
	*/

    function get_template_system_css_files($page_details = array(),$active_template_system)
    {
        
        if (!empty($page_details->content_format) && ($page_details->content_format == 'BLOG')) 
        {
            $this->db->select('*');
            $this->db->group_start();
            $this->db->where('load_location','BLOG_SINGLE');
            $this->db->or_where('load_location',NULL);
            $this->db->group_end();
            $this->db->where('ts_key',$active_template_system);
            $this->db->where('file_type', 'CSS');
            $get_template_system_css_files= $this->db->get_where('template_sys_files')->result();  
        }
        else
        {
            $get_template_system_css_files = $this->db->where(array('ts_key' => $active_template_system,'file_type' => 'CSS','load_location' => NULL))
            ->get('template_sys_files')
            ->result();
        }
        return array('get_template_system_css_files'=>$get_template_system_css_files);
    }


}
