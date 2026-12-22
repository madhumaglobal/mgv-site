<?php

(defined('BASEPATH')) OR exit('No direct script access allowed');

class Theme extends MY_Controller {

    function __construct() {
        parent::__construct();
        redirectStaffNotLogin();
        date_default_timezone_set('Asia/Kolkata');
        $this->load->database();
        $this->load->model('cms/theme_model');
    }
   
    /**
     * This function will display list admin_theme
     *
     * @param integer $site_id Use Condition for get site wise admin_theme 
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'admin_theme'
    */ 


    public function admin_theme()
    {
        $data['page_title'] = lang('list_admin_theme');
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');

        $data['admin_active_theme'] = $active_theme;
        $data['search_value'] = !empty($_POST['search_value']) ? $_POST['search_value'] : '';
        $search_value = !empty($_POST['search_value']) ? $_POST['search_value'] : '';
    
        $total_count = $this->theme_model->search_admin_theme_list($search_value)->num_rows();

        $config["base_url"] = site_url('qm/cms/themes');
        $config["total_rows"] = $total_count;
        $config["per_page"] = 10;
        $config["uri_segment"] = 4;
        $config['use_page_numbers'] = TRUE;
        $config["last_link"] = "Last";
        $config["first_link"] = "First";
        $config['next_link'] = 'Next';
        $config['prev_link'] = 'Prev';
        $config['full_tag_open'] = '<div class="pagging text-center"><nav><ul class="pagination">';
        $config['full_tag_close'] = '</ul></nav></div>';
        $config['num_tag_open'] = '<li class="page-item"><span class="page-link">';
        $config['num_tag_close'] = '</span></li>';
        $config['cur_tag_open'] = '<li class="page-item active"><span class="page-link">';
        $config['cur_tag_close'] = '<span class="sr-only">(current)</span></span></li>';
        $config['next_tag_open'] = '<li class="page-item"><span class="page-link">';
        $config['next_tagl_close'] = '<span aria-hidden="true">&raquo;</span></span></li>';
        $config['prev_tag_open'] = '<li class="page-item"><span class="page-link">';
        $config['prev_tagl_close'] = '</span></li>';
        $config['first_tag_open'] = '<li class="page-item"><span class="page-link">';
        $config['first_tagl_close'] = '</span></li>';
        $config['last_tag_open'] = '<li class="page-item"><span class="page-link">';
        $config['last_tagl_close'] = '</span></li>';
        /* ends of bootstrap */
        $this->pagination->initialize($config);

        $page = ((int) $this->uri->segment(4) > 0) ? ((((int) $this->uri->segment(4)) - 1) * 10) : 0;
        $data["admin_themes_data"]  = $this->theme_model->search_admin_theme_list($search_value,$config["per_page"], $page)->result();

        $data["links"] = $this->pagination->create_links();
        $data['pagenum'] = $page;
        $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/cms/admin_theme', $data);

    }
    
    //   ============== its for Active Admin Theme ============
    function active_admin_theme($m_subdomain,$id) {
        $theme_details= $this->db->select('*')->from('admin_theme')->where('id', $id)->get()->row();
      
        if ($theme_details->id == $id) {
           $is_update= $this->theme_model->update_admin_theme_data('settings',$id,array('setting_value'=>$theme_details->unique_key));
        }    

        if (!empty($is_update)) {
            $url = site_url('qm/site/'.$m_subdomain.'/app-super/themes');
            echo json_encode(['status' => 201, 'msg' =>  lang('theme_update_successfully'),'msg_type'=>get_alert_message_type(),'url' => $url]);
            exit();

        }else{
             echo json_encode(['status' => 400, 'msg' => lang('update_failed'), 'msg_type'=>get_alert_message_type()]);  
            exit();
        }

    }


}
