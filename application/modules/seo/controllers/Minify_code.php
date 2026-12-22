<?php

(defined('BASEPATH')) OR exit('No direct script access allowed');

class Minify_code extends MY_Controller {

    function __construct() {
        parent::__construct();
        redirectStaffNotLogin();
        $this->load->database();
        $this->load->helper('minify_code');
        $this->lang->load("content",get_lang_directory());

    }

    // ============== its for Minify ============
    function js_css_minify() {
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');    
        $data['page_title'] = lang('title_minified');

        if(!empty($_POST)){
            if(!empty($_POST['minifies_css'])){
                $is_update = minify_css_code();
            }
            if(!empty($_POST['minifies_js'])){
                $is_update = minify_js_code();
            }

            if (!empty($is_update)) {
                $url = base_url(get_lang().'/seo/minifies');
                if(!empty($_POST['minifies_css'])){
                    echo json_encode(['status' => 201, 'msg' => lang('css_minifi_update_successfully'),'msg_type'=>get_alert_message_type(),'url' => $url]);
                    exit();
                }
                if(!empty($_POST['minifies_js'])){
                    echo json_encode(['status' => 201, 'msg' => lang('js_minifi_update_successfully'),'msg_type'=>get_alert_message_type(),'url' => $url]);
                    exit();
                }
            }else{
                 echo json_encode(['status' => 400, 'msg' => lang('updated_failed'), 'msg_type'=>get_alert_message_type()]);  
                exit();
            }
        }

        $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout',ADMIN_THEME_PREFIX.$active_theme.'/list_minified', $data);
    }

}
