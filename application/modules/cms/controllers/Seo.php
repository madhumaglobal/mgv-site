<?php

(defined('BASEPATH')) OR exit('No direct script access allowed');

class Seo extends MY_Controller {

    function __construct() {
        parent::__construct();
        redirectStaffNotLogin();
        $this->load->database();
        //$this->load->model('cms/seo_model');
    }


    /**
     * This function will display of preview media image
     *
     * @param integer $image_type Use Condition for get site wise media library 
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'check_focus_keyword_title'
    */ 

    function check_focus_keyword_title($content_id)
    {
        $content_details = $this->db->where('id',$content_id)->get('content')->row();
        similar_text($content_details->meta_title, $_POST['focus_keyword'], $percentage);
        echo json_encode(['percentage' => $percentage]);
        exit();
    }

}
