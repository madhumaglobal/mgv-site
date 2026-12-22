<?php

(defined('BASEPATH')) OR exit('No direct script access allowed');

class Error_monitor extends MY_Controller {

    function __construct() {
        parent::__construct();
        redirectStaffNotLogin();
        $this->load->database();
        $this->load->model('qmcore/error_monitor_model');
    }


    /**
     * This function will display list error_monitor
     *
     * @param integer $site_id Use Condition for get site wise error_monitor 
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'list_error_monitor'
    */ 

    function list($m_subdomain) {
        $data['page_title'] = lang('qmcore_dashboard_error_monitor');
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        $data['m_subdomain'] = $m_subdomain;
        $is_allow = is_action_allow('p_404_error_monitor');
        if(!empty($is_allow) && $is_allow == 1)
        {
            $data['url_suffix']=$this->config->item('url_suffix');
            $data['search_value'] = !empty($_POST) ? $_POST : '';
            $search_value = !empty($_POST) ? $_POST : '';
            $total_count = $this->error_monitor_model->search_error_monitor_list($site_details,$search_value)->num_rows();
            $pagination_url = base_url(get_lang().'/qm/site/'.$m_subdomain.'/error-url-logs');
            $pagination_link = pagination_link($pagination_url,$total_count,10,6);
            $data['pagenum'] = $page = $pagination_link['page'];
            $per_page = $pagination_link['per_page'];
            $data["links"] = $pagination_link['links'];
            $data["error_monitors_data"]  = $this->error_monitor_model->search_error_monitor_list($site_details,$search_value,$per_page,$page)->result();
        
            $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/qmcore/list_error_monitor', $data);
        }
        else
        {
            $data['page_title'] = lang('p_404_error_monitor_dt');
            $data['page_description'] = lang('p_404_error_monitor_dd') ;
            $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/error_permission', $data);
        }
    }



    /**
     * This function will display list url_hits
     *
     * @param integer $site_id Use Condition for get site wise url_hits 
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'list_url_hits'
    */ 

    function url_hits_list($m_subdomain) {
        
        $data['page_title'] = lang('qmcore_dashboard_error_monitor_url_hits');
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        $data['m_subdomain'] = $m_subdomain;
        $is_allow = is_action_allow('p_404_error_monitor');
        if(!empty($is_allow) && $is_allow == 1)
        {
            $data['url_suffix']=$this->config->item('url_suffix');
            $data['search_value'] = !empty($_POST) ? $_POST : '';
            $search_value = !empty($_POST) ? $_POST : '';
            $total_count = $this->error_monitor_model->search_url_hits_list($site_details,$search_value)->num_rows();
            $pagination_url = base_url(get_lang().'/qm/site/'.$m_subdomain.'/error-url-hits');
            $pagination_link = pagination_link($pagination_url,$total_count,10,6);
            $data['pagenum'] = $page = $pagination_link['page'];
            $per_page = $pagination_link['per_page'];
            $data["links"] = $pagination_link['links'];
            $data["error_monitors_data"]  = $this->error_monitor_model->search_url_hits_list($site_details,$search_value,$per_page,$page)->result();
            $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/qmcore/list_url_hit', $data);
        }
        else
        {
            $data['page_title'] = lang('p_404_error_monitor_dt');
            $data['page_description'] = lang('p_404_error_monitor_dd') ;
            $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/error_permission', $data);
        }


    }



    /**
     * This function will display edit redirect url detail
     *
     * @param integer $url Use Condition for get content  
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'redirect_manager_detail_model'
    */ 

    function redirect_url_details_model($id,$m_subdomain)
    {
        $is_allow = is_action_allow('p_add_redirect_url');
        if(!empty($is_allow) && $is_allow == 1)
        {
            $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
            $data['url_suffix']=$this->config->item('url_suffix');
            $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
            $data['m_subdomain'] = $m_subdomain;
            $data['id'] = $id;
            $data['url'] = $_POST['page_url'];
            $data['lang_code'] = $_POST['lang_code'];
            echo $this->load->view(ADMIN_THEME_PREFIX.$active_theme.'/qmcore/redirect_manager_detail_model', $data);
        }
        else
        {
            $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/error_permission', $data);
        }
   }




   /**
     *  This function will Add of Redirect
     *
     * @param integer $m_subdomain  Use Condition for site wise subdomain 
     *
     * @author  Pawan Patidar
     * @return This will return Add and Update Redirect
    */ 

    function add_redirect_url_details($id,$m_subdomain) {
  
        $data['m_subdomain']=$m_subdomain;
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        $is_allow = is_action_allow('p_add_redirect_url');
        if(!empty($is_allow) && $is_allow == 1)
        {
            $data['url_suffix']=$this->config->item('url_suffix');
            if(!empty($_POST))
            {    
                
                $this->form_validation->set_rules('source_url', '', 'required|is_unique[redirect_manager.source_url]', array('required' => lang('cms_rm_msg_source_url_required'), 'is_unique' => lang('cms_rm_msg_duplicate_source_url')));
                $this->form_validation->set_rules('destination_url', '', 'required', array('required' => lang('cms_rm_msg_destination_url_required')));

                if ($this->form_validation->run() == true) 
                {   

                    $redirect_manager_details['source_url'] = str_replace($this->config->item('url_suffix'), '', $this->input->post('source_url')).$this->config->item('url_suffix');
                    $redirect_manager_details['destination_url'] = $this->input->post('destination_url');
                    
                    $is_add = $this->error_monitor_model->addRedirectManagerData($redirect_manager_details);
                    
                    $this->error_monitor_model->updateErrorMonitordata(str_replace($this->config->item('url_suffix'), '', $this->input->post('source_url')),array('status'=>1));

                    if (!empty($is_add)) 
                    {    
                        $url = site_url('qm/site/'.$m_subdomain.'/error-url-hits');
                        echo json_encode(['status' => 201, 'msg' => lang('cms_rm_msg_redirect_url_added'),'url'=>$url,'msg_type'=>get_alert_message_type()]);
                        exit();

                    }
                    else
                    {
                        echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
                        exit();
                    }

                }
                else
                {
                    $error_arr = $this->form_validation->error_array();
                    foreach ($error_arr as $key => $msg) 
                    {
                        echo json_encode(['status' => 400, 'msg' => $msg, 'msg_type'=>get_alert_message_type()]);
                        exit();
                        break;
                    }
                } 

            }
        }
        else
        {
            $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/error_permission', $data);
        }
       
    }

    /**
     * This function url hits delete error url record.
     *
     * @param string $m_subdomain Use Condition for get site wise error url 
     * @param int $id Use Condition for get error url  
     * 
     * @author Pawan Patidar
     * @return true and false of delete url hits
    */

    function url_hits_delete($m_subdomain,$id) {

        $is_allow = is_action_allow('p_delete_404_error_url');
        if(!empty($is_allow) && $is_allow == 1)
        {
            $error_monitor_details= $this->db->select('*')->from('error_monitor')->where('id', $id)->get()->row();
            if ($error_monitor_details->id == $id) {
            $is_delete = $this->db->where('page_url', $error_monitor_details->page_url)->delete('error_monitor');
            }    

            if (!empty($is_delete)) {
                $url = site_url('qm/site/'.$m_subdomain.'/error-url-hits');
                echo json_encode(['status' => 201, 'msg' =>  lang('error_url_delete_successfully'),'msg_type'=>get_alert_message_type(),'url' => $url]);
                exit();

            }else{
                echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
                exit();
            }
        }
        else
        {
            $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/error_permission', $data);
        }


    }
}
