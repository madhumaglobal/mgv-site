<?php

(defined('BASEPATH')) OR exit('No direct script access allowed');

class Home extends MY_Controller {

    function __construct() {
        parent::__construct();
        redirectStaffNotLogin();
        date_default_timezone_set('Asia/Kolkata');
        $this->load->database();
        $this->load->model('qmcore/home_model');
    }

    /*
    * Code By Madhuma Corporation Limited
    * www.madhuma.com, 
    * Programmer : Pawan Patidar
    * Code Start
    */

    function index() {
        $site_data = $this->db->where('main_site', '1')->get('sites')->row();
        redirect(site_url('qm/site/'.get_m_subdomain(!empty($site_data->id) ? $site_data->id : '').'/dashboard'));

        $this->load->model('qmcore/site_model');
        $this->load->model('qmcore/domain_model');
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['page_title'] = lang('qmcore_sites_list_title');
        $data['sites_count'] = $this->home_model->get_count_data('sites');
        $data['verified_domains_count'] = $this->home_model->get_count_data('domains', array('status'=>'1'));
        $data['panding_for_verification_count'] = $this->home_model->get_count_data('domains', array('status'=>'0'));
        $data['all_users_count'] = $this->home_model->get_count_data('site_users');
        $data['open_lead_count'] = $this->home_model->get_count_data('leads', array('status'=>'1'));
        $data['open_ticket_count'] = $this->home_model->get_count_data('tickets', array('status'=>'1'));
        $data['to_do_lists_count'] = $this->home_model->get_count_data('to_do_lists', array('status'=>'0'));
        $data['country_wise_users'] = $this->home_model->GetCountryWiseUserLead();
        $data['today_todos_data'] = $this->home_model->GetTodayToDoData();
        $data["sites_data"] = $site_data  = $this->site_model->getSitelist();
        $data["domains_data"]  = $this->domain_model->getDomainList();
        $data['group_settings'] = $this->db->where('display_status',1)->where('active_status',1)->where('parent_group_key',NULL)->where('global_setting','1')->order_by('serial_no','asc')->get('setting_group')->result();
        $data['menus'] = $this->setting_model->get_data('menu');
        if (!empty($site_data[0]->id)) 
        {
            $data['m_subdomain'] =  get_m_subdomain($site_data[0]->id);
        }
        $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/dashboard-layout', ADMIN_THEME_PREFIX.$active_theme.'/qmcore/dashboard', $data);
    }


    function add_to_do() {
     
        $id = $this->session->userdata('id');
        $data['page_title'] = lang('title_add_site');
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        if(!empty($_POST))
        {   
        
            $this->form_validation->set_rules('task', lang('task'), 'required', array('required' => lang('qmcore_todo_msg_title_required')));
            $this->form_validation->set_rules('date', lang('date'), 'required', array('required' => lang('qmcore_todo_msg_date_required')));


            if ($this->form_validation->run() == true) {

                $to_do_details['task'] = $this->input->post('task');
                $to_do_details['comment'] = (!empty($this->input->post('comment')) ? $this->input->post('comment') :  '');
                $to_do_details['created_at'] = $this->input->post('date');
                $to_do_details['created_by'] = $id;
              
            
                $is_add = $this->home_model->add_to_do_data($to_do_details);

                if (!empty($is_add)) {
                    $url = base_url($_POST['current_url']);
                    echo json_encode(['status' => 201, 'msg' => lang('qmcore_todo_msg_task_added'),'msg_type'=>get_alert_message_type(),'url' => $url]);
                    exit();
                }else{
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

    }



    //    ============== its for Qmcore set language============
    
    public function set_language($language_code)
    {
        $language_data = $this->setting_model->get_data('site_languages','s',array('language_code' => $language_code ));
        if(empty($language_data) && $language_code == 'inter')
        {
            $url_current = (!empty($_POST['url_current']) ? '/'.$_POST['url_current'] : '/qm/sites' );
            $url = base_url($language_code.$url_current.$this->config->item('url_suffix'));
        
            echo json_encode(['status' => 201, 'msg' => '','msg_type'=>'','url' => $url]);
            exit();
        }
        else
        {

            if (!empty($language_data)) 
            {
                $url_current = (!empty($_POST['url_current']) ? '/'.$_POST['url_current'] : '/qm/sites' );
                $url = base_url($language_code.$url_current.$this->config->item('url_suffix'));
            
                echo json_encode(['status' => 201, 'msg' => '','msg_type'=>'','url' => $url]);
                exit();
            }
            else
            {  
                echo json_encode(['status' => 400, 'msg' => webLang('updated_failed'),'msg_type'=>get_alert_message_type()]);
                exit();
            } 
          
        }
    }

    //    ============== its for set min sidebar============
    public function set_min_sidebar($status)
    {
        $id = $this->session->userdata('id');
        $is_update_profile = $this->home_model->update_data('users',$id,array('mini_sidebar' => $status));
        $this->session->set_userdata('mini_sidebar', $status);
    
    }

    /* Code End */
}
