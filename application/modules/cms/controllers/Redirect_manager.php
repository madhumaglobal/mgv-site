<?php

(defined('BASEPATH')) OR exit('No direct script access allowed');

class Redirect_manager extends MY_Controller {

    function __construct() {
        parent::__construct();
        redirectStaffNotLogin();
        $this->load->database();
        $this->load->model('cms/redirect_manager_model');
    }


    /**
     *  This function will Add of Redirect
     *
     * @param integer $m_subdomain  Use Condition for site wise subdomain 
     *
     * @author  Pawan Patidar
     * @return This will return Add and Update Redirect
    */ 

    function add_redirect_url($m_subdomain) 
    {
       
        $data['page_title'] = lang('cms_rm_add_new_url');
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

                    $redirect_manager_details['source_url'] = str_replace('.html', '', $this->input->post('source_url')).'.html';
                    $redirect_manager_details['destination_url'] = $this->input->post('destination_url');
                    
                    $is_add = $this->redirect_manager_model->add_data('redirect_manager',$redirect_manager_details);
                
                    if (!empty($is_add)) 
                    {   
                        $url = site_url('qm/site/'.$m_subdomain.'/cms/redirect-manager');

			            echo json_encode(['status' => 201, 'msg' => lang('cms_rm_msg_redirect_url_added'),'menu_id'=>$is_add,'url'=>$url,'msg_type'=>get_alert_message_type()]);
                        exit();

                    }
                    else
                    {
                        $url=site_url('qm/site/'.$m_subdomain.'/cms/menus');
                        echo json_encode(['status' => 401, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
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
            else
            {

                mgv_attach_site_settings_context($data, 'redirect_manager');
                $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/cms/add_redirect_manager', $data);

            }

        }
        else
        {
            $data['page_title'] = lang('p_add_redirect_url_dt');
            $data['page_description'] = lang('p_add_redirect_url_dd');
            $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/error_permission', $data);
        }
    }

    
    /**
     * This function will display list of Menu
     *
     * @param integer $m_subdomain Use Condition for get site wise Menu 
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'list_menu'
    */ 

    function list_redirect_urls($m_subdomain) {
        
        $data['page_title'] = lang('cms_redirect_manager_list_title');
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['m_subdomain'] = $m_subdomain;
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        $is_allow = is_action_allow('p_redirect_manager');
        if(!empty($is_allow) && $is_allow == 1)
        {
            $data['search_value'] = !empty($_POST['search_value']) ? $_POST['search_value'] : '';
            $search_value = !empty($_POST['search_value']) ? $_POST['search_value'] : '';
            $total_count = $this->redirect_manager_model->search_redirect_manager_list(array('site_id'=>$site_details->id,'m_sub_domain'=>$site_details->m_sub_domain),$search_value)->num_rows();
            $pagination_url = base_url(get_lang().'/qm/site/'.$m_subdomain.'/cms/redirect-manager');
            $pagination_link = pagination_link($pagination_url,$total_count,10,7);
            $data['pagenum'] = $page = $pagination_link['page'];
            $per_page = $pagination_link['per_page'];
            $data["links"] = $pagination_link['links'];
            $data["redirect_managers_data"]  = $this->redirect_manager_model->search_redirect_manager_list(array('site_id'=>$site_details->id,'m_sub_domain'=>$site_details->m_sub_domain),$search_value,$per_page, $page)->result();
            mgv_attach_site_settings_context($data, 'redirect_manager');
            $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/cms/list_redirect_manager_data', $data);
        }
        else
        {
            $data['page_title'] = lang('p_redirect_manager_dt');
            $data['page_description'] = lang('p_redirect_manager_dd');
            $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/error_permission', $data);
        }
    }

    /**
     * This function delete rm record.
     *
     * @param integer $id id contain content  of content which will be delete.
     * 
     * @author Pawan Patidar
     * @return true and false of delete rm 
    */

    function delete($m_subdomain,$id) 
    {
        $is_allow = is_action_allow('p_delete_redirect_url');
        if(!empty($is_allow) && $is_allow == 1)
        {
            $redirect_manager_details= $this->db->select('*')->from('redirect_manager')->where('id', $id)->get()->row();
            if ($redirect_manager_details->id == $id) {
                $is_delete = $this->db->where('id', $id)->delete('redirect_manager');
            }    

            if (!empty($is_delete)) 
            {
            
                echo json_encode(['status' => 201, 'msg' =>  lang('qmcore_msg_delete_success'),'msg_type'=>get_alert_message_type(),'url' => $_SERVER['HTTP_REFERER']]);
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
            $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/error_permission', $data);
        }
    }

}
