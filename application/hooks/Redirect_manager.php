<?php
    function check_redirect_manager(){
        
        /*
        Redirect manager -- start
        */
        $CI =& get_instance();
        /* Loading Global/Manager Database */
        check_site_id();
        $CI->load->model('web/web_setting_model');
        $multilingual_site = $CI->web_setting_model->getSiteWiseSetting('MULTILINGUAL_SITE');
        $countrywise_multilingual_site = $CI->web_setting_model->getSiteWiseSetting('COUNTRYWISE_MULTILINGUAL_SITE');
        if (!empty($_SERVER['REDIRECT_URL'])) 
        {
            if (!empty($multilingual_site) && !empty($countrywise_multilingual_site)) 
            {
                $redirect_url = str_replace('/'.get_lang().'/', '', $_SERVER['REDIRECT_URL']);
            }
            if (!empty($multilingual_site) && empty($countrywise_multilingual_site)) 
            {
                $redirect_url = str_replace('/'.explode('-',get_lang())[0].'/', '', $_SERVER['REDIRECT_URL']);
            
            }
            if (empty($multilingual_site) && !empty($countrywise_multilingual_site)) 
            {
                $redirect_url = str_replace('/'.get_lang().'/', '', $_SERVER['REDIRECT_URL']);
                
            }
            if (empty($multilingual_site) && empty($countrywise_multilingual_site)) 
            {
                $redirect_url = substr($_SERVER['REDIRECT_URL'], 1);
            }
            if (empty($redirect_url)) 
            {
                $redirect_url = substr($_SERVER['REDIRECT_URL'], 1);
            }

            if ($redirect_url == $_SERVER['REDIRECT_URL']) 
            {
                $redirect_url = substr($_SERVER['REDIRECT_URL'], 1);
            }
        
           $redirect_url = str_replace('.html', '', $redirect_url);
           $redirect_url = $redirect_url;
            $check_redirect_manager = $CI->db->like('source_url',$redirect_url,'after')->get('redirect_manager')->row();
            if (!empty($check_redirect_manager)) 
            {
            
                if($check_redirect_manager->source_url == $redirect_url)
                {
                    redirect($check_redirect_manager->destination_url);
                    
                }
                
            }
            
        }
        /*
        Redirect manager -- end
        */
    
}
