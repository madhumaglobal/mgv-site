<?php

class system_limit_class{

    function check_system_limit(){
        $CI =& get_instance();
        $CI->load->model('setting_model');

        /* Loading Global/Manager Database */
        check_site_id();
     
        /* Matching Domains and Subdomians according to Madhuma and customer own domains */
        $subdomains = $domain = $_SERVER['HTTP_HOST'];
        if(preg_match("/(?P<domain>[a-z0-9][a-z0-9\-]{1,63}\.[a-z\.]{2,6})$/i", $domain, $matches))
        {
            $domain = $matches['domain'];
        }
        $subdomains = rtrim(strstr($subdomains, $domain, true), '.');
        // echo $subdomains;
        // echo "<br>";
        // echo $domain;
        // die();
        if(!empty($subdomains))
        {
            // echo $domain;
            // echo "<br>";
            // echo TOP_LEVEL_WILDCARD_DOMAIN;
            if(".".$domain == TOP_LEVEL_WILDCARD_DOMAIN)
            {
                $domain_user_site_data = $CI->db->where('m_sub_domain',$subdomains)->get('sites')->result();
            }
            else
            {
                $domain_user_site_data = $CI->db->where(array('sub_domain' => $subdomains, 'domain' => $domain))->get('sites')->result();
            }
        }
        else
        {
            if(".".$domain == TOP_LEVEL_WILDCARD_DOMAIN)
            {
                $domain_user_site_data = $CI->db->where('m_sub_domain','')->get('sites')->result();
            }
            else
            {
                $domain_user_site_data = $CI->db->where(array('sub_domain' => '', 'domain' => $domain))->get('sites')->result();
            }
        }
       // die();
      

        if (!empty($domain_user_site_data)) {
            $data = array();
 
            $limits = $CI->db->get_where('administrator_limit')->result();
       
            if (!empty($limits)) {
                foreach ($limits as $limit) {
                    $limit_key = $limit->limit_key;
                    $limit_value = $limit->limit_value;
                    $limit_type = $limit->limit_type;
                    $data[$limit_key] = $limit_value;
                    $limit_data[$limit_key]= $limit_type;
                }
            }
       
            if (!empty($limit_data)) {

                if((!empty(explode('/',$_SERVER['REQUEST_URI'])[3]) && explode('/',$_SERVER['REQUEST_URI'])[3] == 'template') && (explode('/',$_SERVER['REQUEST_URI'])[4] == 'add')){
                        $theme_key = $CI->setting_model->get_site_setting('cms_active_theme',array('site_id'=>$_SESSION['site_id']));
                
                        $count_templates = $CI->db->get_where('content_templates',array('content_type_key'=>$theme_key))->num_rows();
        
                        if(!empty($limit_data['ALLOWED_CONTENT_TEMPLATES'] == '2') && !empty($data['ALLOWED_CONTENT_TEMPLATES']) && ($count_templates < $data['ALLOWED_CONTENT_TEMPLATES'])){
                        }else if(!empty($limit_data['ALLOWED_CONTENT_TEMPLATES'] == '3') && !empty($data['ALLOWED_CONTENT_TEMPLATES'])){
                        }else{
                            redirect(base_url().get_lang().'/qm/upgrade-membership');
                        }
                }else if((!empty(explode('/',$_SERVER['REQUEST_URI'])[3]) && explode('/',$_SERVER['REQUEST_URI'])[3] == 'currency')  && (explode('/',$_SERVER['REQUEST_URI'])[4] == 'add')){
                        $count_currencies = $CI->db->get_where('currency')->num_rows();
                        if(!empty($limit_data['ALLOWED_CURRENCIES'] == '2') && !empty($data['ALLOWED_CURRENCIES']) && ($count_currencies < $data['ALLOWED_CURRENCIES'])){
                        }else if(!empty($limit_data['ALLOWED_CURRENCIES'] == '3') && !empty($data['ALLOWED_CURRENCIES'])){
                        }else{
                            redirect(base_url().get_lang().'/qm/upgrade-membership');
                        }
                }else if((!empty(explode('/',$_SERVER['REQUEST_URI'])[3]) && explode('/',$_SERVER['REQUEST_URI'])[3] == 'language')  && (explode('/',$_SERVER['REQUEST_URI'])[4] == 'add')){
                    
                    $count_languages = $CI->db->get_where('site_languages')->num_rows();
                    if(!empty($limit_data['ALLOWED_LANGUAGES'] == '2') && !empty($data['ALLOWED_LANGUAGES']) && ($count_languages < $data['ALLOWED_LANGUAGES'])){
                    }else if(!empty($limit_data['ALLOWED_LANGUAGES'] == '3') && !empty($data['ALLOWED_LANGUAGES'])){
                    }else{
                        redirect(base_url().get_lang().'/qm/upgrade-membership');
                    }

            
                }else if((!empty(explode('/',$_SERVER['REQUEST_URI'])[3]) && explode('/',$_SERVER['REQUEST_URI'])[3] == 'site')  && (explode('/',$_SERVER['REQUEST_URI'])[4] == 'add')){
                    $count_sites = $CI->db->get_where('sites')->num_rows();
                
                    if(!empty($limit_data['ADD_NEW_SITE'] == '2') && !empty($data['ADD_NEW_SITE']) && ($count_sites < $data['ADD_NEW_SITE'])){
                    }else if(!empty($limit_data['ADD_NEW_SITE'] == '3') && !empty($data['ADD_NEW_SITE'])){
                    }else{
                        redirect(base_url().get_lang().'/qm/upgrade-membership');
                    }

                }else if((!empty(explode('/',$_SERVER['REQUEST_URI'])[3]) && explode('/',$_SERVER['REQUEST_URI'])[3] == 'staff')  && (!empty(explode('/',$_SERVER['REQUEST_URI'])[5]) && explode('/',$_SERVER['REQUEST_URI'])[5] == 'add')){
        

                    $count_staff_accounts = $CI->db->get_where('users',array('user_type_key'=>$_SESSION['user_login']))->num_rows();

                    if(!empty($limit_data['ADD_NEW_STAFF_ACCOUNT'] == '2') && !empty($data['ADD_NEW_STAFF_ACCOUNT']) && ($count_staff_accounts < $data['ADD_NEW_STAFF_ACCOUNT'])){
                    }else if(!empty($limit_data['ADD_NEW_STAFF_ACCOUNT'] == '3') && !empty($data['ADD_NEW_STAFF_ACCOUNT'])){
                    }else{
                        redirect(base_url().get_lang().'/qm/upgrade-membership');
                    }

                }else{
                
                }
            }
        }
    }
}

?>
