<?php

(defined('BASEPATH')) OR exit('No direct script access allowed');

class Admin extends MY_Controller {

    function __construct() {
        parent::__construct();
        redirectStaffNotLogin();
        date_default_timezone_set('Asia/Kolkata');
        $this->load->database();
        $this->load->model('analytics/dashboard_model');
    }
    
    
    



    /**
     * This function will display list of todo
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'list_todo'
    */ 

    function to_do_list($m_subdomain) 
    {
        $data['page_title'] = lang('qmcore_todo_list_title');
        $data['m_subdomain'] = $m_subdomain;
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['search_value'] = !empty($_POST['search_value']) ? $_POST['search_value'] : '';
        $search_value = !empty($_POST['search_value']) ? $_POST['search_value'] : '';
        $total_count = $this->dashboard_model->ToDoList($search_value)->num_rows();
        $pagination_url = base_url(get_lang().'/qm/site/'.$m_subdomain.'/to-do-list');
        $pagination_link = pagination_link($pagination_url,$total_count,10,6);
        $data['pagenum'] = $page = $pagination_link['page'];
        $per_page = $pagination_link['per_page'];
        $data["links"] = $pagination_link['links'];
        $data["todos_data"]  = $this->dashboard_model->ToDoList($search_value,$per_page, $page)->result();
        $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/analytics/list_to_do', $data);
    }


    /**
     * This function will display model of todo
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'todo_detail_model'
    */ 

     function to_do_list_details_model($m_subdomain,$todo_id){
     
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['todo_id'] = $todo_id;
        $data['m_subdomain'] = $m_subdomain;
        $data['edit_data'] = $this->dashboard_model->get_data('to_do_lists','s',array('id'=>$todo_id));   
          
        echo $this->load->view(ADMIN_THEME_PREFIX.$active_theme.'/analytics/todo_detail_model', $data);
   }


    function add_to_do() {

        $id = $this->session->userdata('id');
        $data['page_title'] = lang('title_add_site');
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        if(!empty($_POST))
        {   
          
            $this->form_validation->set_rules('task', lang('task'), 'required');
            $this->form_validation->set_rules('date', lang('date'), 'required');


            if ($this->form_validation->run() == true) {

                $to_do_details['task'] = $this->input->post('task');
                $to_do_details['comment'] = (!empty($this->input->post('comment')) ? $this->input->post('comment') :  '');
                $to_do_details['created_at'] = $this->input->post('date');
                $to_do_details['created_by'] = $id;
              
            
                $is_add = $this->dashboard_model->add_data('to_do_lists',$to_do_details);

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



    function update_to_do_details($m_subdomain,$id) {
       
      
        if(!empty($_POST))
        {   
        
            $this->form_validation->set_rules('task', lang('task'), 'required', array('required' => lang('qmcore_todo_msg_title_required')));
            $this->form_validation->set_rules('date', lang('date'), 'required', array('required' => lang('qmcore_todo_msg_date_required')));


            if ($this->form_validation->run() == true) {
             
                $to_do_details['task'] = $this->input->post('task');
                $to_do_details['comment'] = (!empty($this->input->post('comment')) ? $this->input->post('comment') :  '');
                $to_do_details['created_at'] = $this->input->post('date');

            
                $is_update = $this->dashboard_model->update_data('to_do_lists',$id,$to_do_details);

                if (!empty($is_update)) {
                    $url = site_url('qm/site/'.$m_subdomain.'/to-do-list');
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

    function update_to_do_status($id) {
        $is_update = $this->dashboard_model->update_data('to_do_lists',$id,array('status'=>$_POST['status']));
        echo $_POST['status'];
        die();

    }

    //    ============== its for admin logout============
    public function logout()
    {
        $this->session->sess_destroy();
        redirect(site_url('auth'), 'refresh');
    }

/* Code End */
}
