<?php

(defined('BASEPATH')) OR exit('No direct script access allowed');

class Comment extends MY_Controller {

    function __construct() {
        parent::__construct();
        redirectStaffNotLogin();
        $this->load->database();
        $this->load->model('cms/comment_model');
    }


    /**
     * This function will display list comment
     *
     * @param integer $site_id Use Condition for get site wise comment
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'list_comment'
    */ 

    function list_comment($m_subdomain) 
    {
        $data['page_title'] = lang('cms_comment_list_title');
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        $data['m_subdomain'] = $m_subdomain;
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['search_value'] = !empty($_POST['search_value']) ? $_POST['search_value'] : '';
        $search_value = !empty($_POST['search_value']) ? $_POST['search_value'] : '';
        $comment_status = isset($_GET['comment_status']) ? $_GET['comment_status'] : '';
        $status_filter = '';
        if ($comment_status === 'approved')
        {
            $status_filter = '1';
        }
        elseif ($comment_status === 'pending')
        {
            $status_filter = '0';
        }
        else
        {
            $comment_status = '';
        }
        $comment_filters = array(
            'site_id'=>$site_details->id,
            'm_sub_domain'=>$site_details->m_sub_domain,
            'content_id'=>(!empty($_GET['content_id']) ? $_GET['content_id'] : '' )
        );
        $data['count_all'] = $this->comment_model->getCommentList($comment_filters,'')->num_rows();
        $approved_filters = $comment_filters;
        $approved_filters['status'] = '1';
        $data['count_approved'] = $this->comment_model->getCommentList($approved_filters,'')->num_rows();
        $pending_filters = $comment_filters;
        $pending_filters['status'] = '0';
        $data['count_pending'] = $this->comment_model->getCommentList($pending_filters,'')->num_rows();
        $data['comment_status'] = $comment_status;
        if ($status_filter !== '')
        {
            $comment_filters['status'] = $status_filter;
        }
        $total_count = $this->comment_model->getCommentList($comment_filters,$search_value)->num_rows();
        $pagination_url = base_url(get_lang().'/qm/site/'.$m_subdomain.'/cms/comments');
        $pagination_link = pagination_link($pagination_url,$total_count,10,7);
        $data['pagenum'] = $page = $pagination_link['page'];
        $per_page = $pagination_link['per_page'];
        $data["links"] = $pagination_link['links'];
        $selected_language = (!empty($this->uri->segment(1)) ? $this->uri->segment(1)  : 'inter');
        $data['title_column'] = 'title_'.$selected_language; 
        $data["comments_data"]  = $this->comment_model->getCommentList($comment_filters,$search_value,$per_page, $page)->result();
        $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/cms/list_comments', $data);
    }


    /**
     * Updating Comment Status for the Super App.
     *
     * @author Pawan Patidar
     * @return This method will always return 1.
     *
     **/ 

    function commentStatusChange($id,$status) {

        $comment_details = $this->db->select('*')->from('comments')->where('id', $id)->get()->row();
   
        if ($comment_details->id == $id) {
            $is_update = $this->comment_model->updateCommentData($id,array('status' => $status));
        }    

        if (!empty($is_update)) {
            echo json_encode(['status' => 201, 'msg' =>  lang('cms_com_msg_status_updated'),'msg_type'=>get_alert_message_type(),'url' => $_SERVER['HTTP_REFERER']]);
            exit();

        }else{
            echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
            exit();
        }

    }



}
