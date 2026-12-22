<?php

if (!defined('BASEPATH'))

    exit('No direct script access allowed');

class Setting_model extends CI_Model

{
    /*	
	 *	Developed by: Pawan Patel
	 */   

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



    function get_setting($setting_key,$arg=array())
    {
        $this->db->from('settings');
        $this->db->where('setting_key', $setting_key);
        $query = $this->db->get();
        $records = $query->row();
        if ($setting_key == 'ADMIN_ACTIVE_THEME') {
            return (!empty($records->setting_value) ? $records->setting_value : 'global');
        }else{
            if ($setting_key == 'CMS_ACTIVE_THEME') {

                if (!empty($this->get_cms_active_site_theme())) {
                    return strtolower($this->get_cms_active_site_theme());
                }else{
                    return (!empty($records->setting_value) ? strtolower($records->setting_value) : '');
                }

            }else{
                return (!empty($records->setting_value) ? $records->setting_value : ''); 
            }
        }
    }

    function get_site_wise_setting($setting_key,$arg=array())
    {
        $this->db->from('settings');
        $this->db->where('setting_key', $setting_key);
        $this->db->where('settings.m_sub_domain',$_SESSION['m_sub_domain']);
        $this->db->where('settings.site_id',$_SESSION['site_id']);
        $query = $this->db->get();
        $records = $query->row();
        if ($setting_key == 'ADMIN_ACTIVE_THEME') {
            return (!empty($records->setting_value) ? $records->setting_value : 'global');
        }else{
            if ($setting_key == 'CMS_ACTIVE_THEME') {

                if (!empty($this->get_cms_active_site_theme())) {
                    return strtolower($this->get_cms_active_site_theme());
                }else{
                    return (!empty($records->setting_value) ? strtolower($records->setting_value) : '');
                }

            }else{
                return (!empty($records->setting_value) ? $records->setting_value : ''); 
            }
        }
    }



    function get_site_setting($setting_key,$arg=array())
    {
        $this->db->from('settings');
        $this->db->where('setting_key', $setting_key);
        if (!empty($arg['m_sub_domain'])) {
            $this->db->where('settings.m_sub_domain',$arg['m_sub_domain']);
        }
        if (!empty($arg['site_id'])) {
            $this->db->where('settings.site_id',$arg['site_id']);
        }
        $query = $this->db->get();
        $records = $query->row();
        if ($setting_key == 'ADMIN_ACTIVE_THEME') {
            return (!empty($records->setting_value) ? $records->setting_value : 'global');
        }else{
            if ($setting_key == 'CMS_ACTIVE_THEME') {
                return (!empty($records->setting_value) ? strtolower($records->setting_value) : '');
            }else{
                return (!empty($records->setting_value) ? $records->setting_value : ''); 
            }
        }
    }


    function getUserData()
    {
        return $result= $this->db->get_where('users',array('id' => $_SESSION['id']))->row();  
    }


    function get_cms_active_site_theme()
    {
        $CI =& get_instance();
        $server_name = strstr($_SERVER['HTTP_HOST'],TOP_LEVEL_WILDCARD_DOMAIN, true);
        $site_details = $CI->db->like('m_sub_domain',$_SESSION['m_sub_domain'])->get('sites')->row();
        if (!empty($site_details)) {
            return $site_details->theme_unique_key;
        }
    } 
   

    function cms_menu_items_without_location($menu_id)
    {
        $menu_items = 'menu_items';

        $this->db->select($menu_items.'.*');
        $this->db->where($menu_items.'.menu_id', $menu_id);
        $this->db->order_by($menu_items.'.menu_order', 'asc');
        return $this->db->get($menu_items)->result(); 
    }

    function get_settings_by_setting_group($setting_group_key)
    {
        $this->db->select('settings.*');
        $this->db->where('setting_group_key', $setting_group_key);
        $this->db->where('settings.global_setting','1');
        $this->db->order_by('serial_no','asc');
        return $this->db->get('settings')->result(); 

    }


    function get_settings_by_setting_group_theme_setting($setting_group_key,$theme_supports_array=array())
    {
        if (!empty($theme_supports_array)) {
            $this->db->select('settings.*');
            $this->db->where('setting_group_key', $setting_group_key);
            $this->db->where('settings.global_setting','1');
                $this->db->group_start();
                foreach ($theme_supports_array as $theme_support_array) {
                    $this->db->or_where('settings.setting_key', $theme_support_array);
                }
                $this->db->group_end();
            
        
            $this->db->order_by('serial_no','asc');
            return $this->db->get('settings')->result(); 
        }
    }

    function get_site_settings_by_setting_group($default_site,$setting_group_key)
    {
        $this->db->select('settings.*');
        $this->db->where('settings.setting_group_key', $setting_group_key);
        $this->db->where('settings.global_setting','0');
        $this->db->where('settings.site_id', $default_site['site_id']);
        $this->db->where('settings.display_status','1');
        if (!empty($default_site['m_sub_domain'])) 
        {
            $this->db->where('settings.m_sub_domain', (!empty($default_site['m_sub_domain']) ? $default_site['m_sub_domain'] : NULL ));
        }
        $this->db->order_by('serial_no','asc');
        return $this->db->get('settings')->result(); 

    }


    function get_site_settings_by_setting_group_theme_setting($default_site,$setting_group_key,$theme_supports_array=array())
    {
        if (!empty($theme_supports_array)) {
            $this->db->select('settings.*');
            $this->db->where('setting_group_key', $setting_group_key);
            $this->db->where('settings.global_setting','0');
                $this->db->group_start();
                foreach ($theme_supports_array as $theme_support_array) {
                    $this->db->or_where('settings.setting_key', $theme_support_array);
                }
                $this->db->group_end();
           
            $this->db->where('settings.site_id', $default_site['site_id']);
            $this->db->where('settings.display_status','1');
            if (!empty($default_site['m_sub_domain'])) 
            {
            $this->db->where('settings.m_sub_domain', $default_site['m_sub_domain']);
            }
            $this->db->order_by('serial_no','asc');
            return $this->db->get('settings')->result(); 
        }
    }


    function get_pages($default_site)
    {
        $this->db->select('qm_content_v.*,');
        $this->db->where('qm_content_v.content_type_key','PAGES');
        $this->db->where('qm_content_v.site_id', $default_site['site_id']);
        $this->db->where('qm_content_v.m_sub_domain', $default_site['m_sub_domain']);
        return $this->db->get('qm_content_v');
    }


    function getSettingGroup($setting_group_type)
    {
        return $this->db->where('setting_group_key',$setting_group_type)->get('setting_group')->row();
    }

    /**
     * This function get languages language list record.
     *
     * @param integer $site_id site_id contain id of language which will be get record.
     * 
     * @author Pawan Patidar
     * @return data of site languages
    */

    function GetSiteLanguages()
    { 
        $this->db->select('*');
        $this->db->where('site_languages.site_id',$_SESSION['site_id']);
        $this->db->group_by('site_languages.id');
        return $result= $this->db->get_where('site_languages')->result();;  
    }


    /**
     * This function get admin favicon record.
     *
     * @param integer $site_id site_id  id of site wise setting which will be get record.
     * 
     * @author Pawan Patidar
     * @return data of Admin Favicon Settng
    */

    function getAdminFavicon($site_id='')
    {   
        $site_details = $this->getSiteAdminSetting($site_id);
        
                            $this->db->select('*');
                            $this->db->where('site_id',$site_details->id);
                            if (!empty($site_details->m_sub_domain)) 
                            {
                            $this->db->where('m_sub_domain',(!empty($site_details->m_sub_domain) ? $site_details->m_sub_domain : NULL));
                            }
                            $this->db->where('setting_value !=','');
                            $this->db->where('setting_key','FAVICON');
         $setting_favicon = $this->db->get('settings')->row();
       

        if (empty($setting_favicon->setting_value)) {
            $site_details = $this->getSiteAdminSetting();
           

                            $this->db->select('*');
                            $this->db->where('site_id',$site_details->id);
                            if (!empty($site_details->m_sub_domain)) 
                            {
                            $this->db->where('m_sub_domain',(!empty($site_details->m_sub_domain) ? $site_details->m_sub_domain : NULL));
                            }
                            $this->db->where('setting_value !=','');
                            $this->db->where('setting_key','FAVICON');
        $setting_favicon = $this->db->get('settings')->row();

         
        }

        if(!empty($setting_favicon->setting_value))
            return $setting_favicon->setting_value;
        else
            return '';
    }


        /**
     * This function get admin favicon record.
     *
     * @param integer $site_id site_id  id of site wise setting which will be get record.
     * 
     * @author Pawan Patidar
     * @return data of Admin Favicon Settng
    */

    function getAdminLogo($site_id='')
    {   
        $site_details = $this->getSiteAdminSetting($site_id);
        
                            $this->db->select('*');
                            $this->db->where('site_id',$site_details->id);
                            if (!empty($site_details->m_sub_domain)) 
                            {
                            $this->db->where('m_sub_domain',(!empty($site_details->m_sub_domain) ? $site_details->m_sub_domain : NULL));
                            }
                            $this->db->where('setting_key','COMPANY_LOGO');
                            $this->db->where('setting_value !=','');
        $setting_logo = $this->db->get('settings')->row();

        if (empty($setting_logo->setting_value)) 
        {
            $site_details = $this->getSiteAdminSetting();

                            $this->db->select('*');
                            $this->db->where('site_id',$site_details->id);
                            if (!empty($site_details->m_sub_domain)) 
                            {
                            $this->db->where('m_sub_domain',(!empty($site_details->m_sub_domain) ? $site_details->m_sub_domain : NULL));
                            }
                            $this->db->where('setting_value !=','');
                            $this->db->where('setting_key','COMPANY_LOGO');
            $setting_logo = $this->db->get('settings')->row();

        }
        if(!empty($setting_logo->setting_value))
            return $setting_logo->setting_value;
        else
            return '';
    }



    /**
     * This function get Site record.
     *
     * @param integer $site_id site_id  id of site wise setting which will be get record.
     * 
     * @author Pawan Patidar
     * @return data of site
    */

    function getSiteAdminSetting($site_id='')
    { 
        if (!empty($site_id)) {
            return $this->db->where('id',$site_id)
            ->get('sites')
            ->row();
        }else{
            return $this->db->where('main_site','1')
			->get('sites')
			->row();
        }
 
    }


    /**
     * This function get All site Lnaguage record.
     *
     * @author Pawan Patidar
     * @return data of site
    */

    function getLanguages()
    { 
        return $result= $this->db->group_by('language_code')->get_where('site_languages')->result();
    }


    /**
     * This function get all setting group setting record.
     *
     * @param integer $site_id site_id  id of site wise setting which will be get record.
     * 
     * @author Pawan Patidar
     * @return data of setting
    */

    function getGroupSettings($group_type_key,$site_id='')
    { 
        if (!empty($site_id)) {
            return $this->db->where('setting_group_key',$group_type_key)
            ->where('site_id',$site_id)
            ->get('settings')
            ->result();
        }else{
            return $this->db->where('setting_group_key',$group_type_key)
			->get('settings')
			->result();
        }
 
    }

     /**
     * This function get Header Content record.
     *
     * @author Pawan Patidar
     * @return data of Content Type
    */

    function getHeaderdata($site_id)
    { 
        return $result= $this->db->get_where('qm_content_v',array('content_type_key'=>'HEADER','site_id'=>$site_id,'status'=>1))->result(); 
    }
    
    /**
     * This function get Footer record.
     * 
     * @author Pawan Patidar
     * @return data of Content Type
    */

    function getFooterdata($site_id)
    { 
        return $result= $this->db->get_where('qm_content_v',array('content_type_key'=>'FOOTER','site_id'=>$site_id,'status'=>1))->result(); 
    }

}
