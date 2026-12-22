<?php 
    function active_site()
    {
        $CI =& get_instance();
        $CI->load->database();
         if (!empty($_COOKIE['set_site'])) {
            $CI->db->from('sites');
            $CI->db->where('id',$_COOKIE['set_site']);
            $site_details = $CI->db->get()->row();
            if (!empty($site_details)) {
                if (empty($site_details->main_site)) {
                    return $site_details->id;
                }else{
                    return '0';
                }
            }else{
                return '0';
            }
        }else{
            return '0';
        }
    } 

    function cms_active_site()
    {
        $CI =& get_instance();
        $server_name = strstr($_SERVER['HTTP_HOST'],TOP_LEVEL_WILDCARD_DOMAIN, true);
        $site_details = $CI->db->like('sub_domain',$server_name)->get('sites')->row();
        if (!empty($site_details)) {
            return $site_details->id;
        }
    } 
?>
