<?php

(defined('BASEPATH')) OR exit('No direct script access allowed');

class Webpage extends MY_Controller {

    function __construct() {
        parent::__construct();
        redirectStaffNotLogin();
        /* Load Cache Driver */
        $this->load->model('caching/web_model');
        $this->load->driver('cache');
    }


    /**
     * Generate Cache for given webpage/function.
     *
     * @author Amit Kumar
     * @return This function will create cache and preload page for webpage.
     *
     **/ 

    function generate_cache() 
    {
       $this->output->cache(CACHE_TIMING_IN_MINUTES);
    }

    /**
     * Delete Cache for given webpage/function.
     *
     * @author Amit Kumar
     * @return This function will delete all cache and preload page for webpage.
     *
     **/
    function custom_purge($m_subdomain='')
    {     
        $is_allow = is_action_allow('p_cache_settings') || is_action_allow('p_site_settings');
        if (empty($is_allow))
        {
            echo json_encode(['status' => 400, 'msg' => lang('p_cache_settings_dd'), 'msg_type'=>get_alert_message_type()]);
            exit();
        }

        $this->form_validation->set_rules('cache_path', lang('cache_path'), 'required', array('required' => lang('caching_custom_purge_urls')));
        if ($this->form_validation->run() == true) {
            if($this->output->delete_cache($_POST['cache_path'])){
                $redirect_subdomain = !empty($m_subdomain) ? $m_subdomain : (!empty($_POST['m_subdomain']) ? $_POST['m_subdomain'] : '');
                $url = site_url('qm/site/'.$redirect_subdomain.'/caching/manage');
                echo json_encode(['status' => 201, 'msg' => lang('cache_deleted_successfully'),'msg_type'=>get_alert_message_type(),'url'=>$url]);
                exit();
            }
            else
            {
                echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);
                exit();
            }
            
        }else{
            $error_arr = $this->form_validation->error_array();
            foreach ($error_arr as $key => $msg) {
                echo json_encode(['status' => 400, 'msg' => $msg, 'msg_type'=>get_alert_message_type()]);
                exit();
                break;
            }
        }
    }

    /**
     * Delete Full Cache.
     *
     * @author Amit Kumar
     * @return This function will delete all cache and preload page for webpage.
     *
     **/
    function full_purge($m_subdomain='')
    {
        $is_allow = is_action_allow('p_cache_settings') || is_action_allow('p_site_settings');
        if (empty($is_allow))
        {
            echo json_encode(['status' => 400, 'msg' => lang('p_cache_settings_dd'), 'msg_type'=>get_alert_message_type()]);
            exit();
        }

        if($this->output->clear_all_cache())
        {
            $redirect_subdomain = !empty($m_subdomain) ? $m_subdomain : (!empty($_POST['m_subdomain']) ? $_POST['m_subdomain'] : '');
            $url = site_url('qm/site/'.$redirect_subdomain.'/caching/manage');
            echo json_encode(['status' => 201, 'msg' => lang('cache_deleted_successfully'),'msg_type'=>get_alert_message_type(),'url'=>$url]);
            exit();
        }
        else
        {
            echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);
            exit();
        }
    }



    /**
     * Manage Cache for given webpage/function.
     *
     * @author Amit Kumar
     * @return This function will Manage all cache and preload page for webpage.
     *
     **/
    function manage_cache($m_subdomain)
    {
        $data['page_title'] =  lang('caching_full_purge');
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['m_subdomain'] = $m_subdomain;
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        $is_allow = is_action_allow('p_cache_settings');
        if(!empty($is_allow) && $is_allow == 1)
        {
            $data['search_value'] = !empty($_POST) ? $_POST : '';
            $search_value = !empty($_POST) ? $_POST : '';
            $data['getSlugData'] = $this->web_model->generateSlugData($site_details->id,$search_value);
            $data['language_list'] = $this->web_model->LanguageList($site_details->id);
            $data['content_types'] = $this->web_model->contentTypesList($site_details->id);
            $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/caching/manage_cache', $data);
        }
        else
        {
            $data['page_title'] =  lang('p_cache_settings_dt');
            $data['page_description'] = lang('p_cache_settings_dd');
            $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/error_permission', $data);
        }
    }
}
