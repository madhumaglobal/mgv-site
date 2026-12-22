<?php

(defined('BASEPATH')) OR exit('No direct script access allowed');

class Home extends MY_Controller {

    function __construct() {
        parent::__construct();

        date_default_timezone_set('Asia/Kolkata');
        $this->load->database();
        $this->load->model('web/web_home_model');
        $this->load->model('web/web_setting_model');
        $this->load->helper(array('web','web_script'));
        /* Load Cache Driver */
        $this->load->driver('cache'); 

    }

    //    ============== its for cms set language============
    public function set_language($language_code)
    {
    
        $language_data = $this->web_home_model->get_data('site_languages','s',array('language_code' => $language_code ));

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
