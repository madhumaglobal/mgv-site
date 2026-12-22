<?php

if (!defined('BASEPATH'))

    exit('No direct script access allowed');

class Theme_model extends CI_Model

{
    function __construct()
    {
        parent::__construct();

    }


    function search_admin_theme_list($search_value,$offset = null, $limit = null)
    {
        $this->db->select('admin_theme.*, images.upload_path');
        $this->db->join('images', 'admin_theme.screenshot = images.id','left');
        if (isset($search_value) && !empty($search_value))
        {
            $this->db->group_start();
            $this->db->like('admin_theme.title', $search_value);
            $this->db->group_end(); //close bracket
        }
        $this->db->limit($offset, $limit);
        $result = $this->db->get('admin_theme');
    
        return $result;
    }

    function update_admin_theme_data($table,$id,$data)
    {
       return $this->db->update($table, $data, "setting_key = 'ADMIN_ACTIVE_THEME'");
    }

}
