<?php

(defined('BASEPATH')) OR exit('No direct script access allowed');

class Dashboard extends MY_Controller {

    function __construct() {
        parent::__construct();
        redirectStaffNotLogin();
        date_default_timezone_set('Asia/Kolkata');
        $this->load->database();
        $this->load->model('qmcore/dashboard_model');
    }

    /*
    * Code By Madhuma Corporation Limited
    * www.madhuma.com, 
    * Programmer : Pawan Patidar
    * Code Start
    */
    function index($m_subdomain) 
    {  
        $this->load->model('users/license_model');
        $checkLicenseKey = $this->license_model->checkLicenseKey();
        $site_details = $data['site_details']  = get_site_details_by_msubdomain($m_subdomain);
        checkLicenseLog();
        if (!empty($checkLicenseKey)) 
        {
            $this->blog_website_dashboard($m_subdomain);            
        }
        else
        {
            $data['license_data'] = $this->license_model->getLicenseData();
            $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
            $data['m_subdomain'] = $m_subdomain;
            $data['license_not_activated_class'] = 'license_not_activated';
            $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/users/add_license', $data);
        }
    }


    function blog_website_dashboard($m_subdomain) 
    {
        $data['m_subdomain'] = $m_subdomain;
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['page_title'] = lang('qmcore_dashboard_title');
        $data['draft_content_count'] = $this->dashboard_model->get_count_data('content', array('status'=>'0','site_id'=>$site_details->id,'content_type_key'=>'BLOGS'));
        $data['published_content_count'] = $this->dashboard_model->get_count_data('content', array('status'=>'1','site_id'=>$site_details->id,'content_type_key'=>'BLOGS'));
        $data['published_page_count'] = $this->dashboard_model->get_count_data('content', array('status'=>'1','site_id'=>$site_details->id,'content_type_key'=>'PAGES'));
        $data['comments_awaiting_count'] = $this->dashboard_model->get_count_data('comments', array('status'=>'0','site_id'=>$site_details->id));
        $data['approved_comments_count'] = $this->dashboard_model->get_count_data('comments', array('status'=>'1','site_id'=>$site_details->id));
        $data['total_comments_count'] = $this->dashboard_model->get_count_data('comments', array('site_id'=>$site_details->id));
       
        $is_allow = is_action_allow('p_404_error_monitor');
        if(!empty($is_allow) && $is_allow == 1)
        {
            $data['error_monitors_log_count_count'] = $this->dashboard_model->get_count_data('error_monitor');
            $data['error_monitors_url_hits_count'] = $this->dashboard_model->GetErrorMonitorPageUrlHitsCount();
        }
        $selected_language = (!empty($this->uri->segment(1)) ? $this->uri->segment(1)  : 'inter');
        $data['title_column'] = 'title_'.$selected_language; 
        $data['open_lead_count'] = $this->dashboard_model->get_count_data('leads', array('status'=>'1','site_id'=>$site_details->id));
        $data['latest_blogs'] = $this->dashboard_model->getLatestBlogData(array('site_id'=>$site_details->id,'content_type_key'=>'BLOGS'));
        $data['recent_published'] = $this->dashboard_model->getLatestContent($site_details->id, 'BLOGS', '1', 5);
        $data['recent_drafts'] = $this->dashboard_model->getLatestContent($site_details->id, 'BLOGS', '0', 5);
        $data['recent_comments'] = $this->dashboard_model->getRecentComments($site_details->id, 5);
        $data['today_todos_data'] = $this->dashboard_model->GetTodayToDoData();
        $theme_key = $this->setting_model->get_site_setting('CMS_ACTIVE_THEME', array('site_id' => $site_details->id));
        $data['active_site_theme'] = !empty($theme_key) ? $theme_key : 'QM_BOOTSTRAP_5';
        $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/qmcore/blog_website_dashboard', $data);

    }

    function quick_draft($m_subdomain)
    {
        $site_details = get_site_details_by_msubdomain($m_subdomain);
        $is_allow = is_action_allow('p_add_new_content', 'CMS');
        if (empty($is_allow) || $is_allow != 1)
        {
            echo json_encode(array('status' => 400, 'msg' => lang('qmcore_msg_permission_denied'), 'msg_type' => get_alert_message_type()));
            exit();
        }

        $title = trim((string) $this->input->post('title'));
        if ($title === '')
        {
            echo json_encode(array('status' => 400, 'msg' => lang('cms_content_msg_title_required'), 'msg_type' => get_alert_message_type()));
            exit();
        }

        $this->load->model('cms/content_model');
        $selected_language = (!empty($this->uri->segment(1)) ? $this->uri->segment(1) : 'inter');
        $title_column = 'title_'.$selected_language;
        $description_column = 'description_'.$selected_language;
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title), '-'));
        if ($slug === '')
        {
            $slug = 'draft';
        }
        $base_slug = $slug;
        $suffix = 2;
        while ($this->content_model->checkContentSlugExist(array('slug' => $slug)))
        {
            $slug = $base_slug.'-'.$suffix;
            $suffix++;
        }

        $header_default = $this->content_model->getDefaultContentdata($site_details->id, 'HEADER');
        $footer_default = $this->content_model->getDefaultContentdata($site_details->id, 'FOOTER');
        $user_id = $this->session->userdata('id');
        $content_details = array(
            $title_column => $title,
            $description_column => (string) $this->input->post('content'),
            'slug' => $slug,
            'content_type_key' => 'BLOGS',
            'site_id' => $site_details->id,
            'm_sub_domain' => $site_details->m_sub_domain,
            'status' => 0,
            'created_at' => date('Y-m-d H:i:s'),
            'header_id' => !empty($header_default->id) ? $header_default->id : NULL,
            'footer_id' => !empty($footer_default->id) ? $footer_default->id : NULL,
            'created_by' => $user_id,
            'updated_by' => $user_id,
        );

        $content_id = $this->content_model->addContent($content_details);
        if (empty($content_id))
        {
            echo json_encode(array('status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type' => get_alert_message_type()));
            exit();
        }

        echo json_encode(array(
            'status' => 201,
            'msg' => 'Draft saved.',
            'msg_type' => get_alert_message_type(),
            'url' => site_url('qm/site/'.$m_subdomain.'/dashboard'),
            'manage_url' => site_url('qm/site/'.$m_subdomain.'/cms/blogs/manage/'.$content_id),
            'title' => $title,
        ));
        exit();
    }
    /* Code End */
}
