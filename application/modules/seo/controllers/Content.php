<?php

(defined('BASEPATH')) OR exit('No direct script access allowed');

class Content extends MY_Controller {

    function __construct() {
        parent::__construct();
        redirectStaffNotLogin();
        $this->load->database();
        $this->load->model('seo/content_model');

    }

    //   ============== its for Scan Site ============
    function scan_site() {
        $data['page_title'] = lang('title_list_scan_site');
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');

      
            $data['search_value'] = !empty($_POST['search_value']) ? $_POST['search_value'] : '';
            $search_value = !empty($_POST['search_value']) ? $_POST['search_value'] : '';
            $total_count = $this->content_model->scan_content_site($search_value)->num_rows();
            $data["contents_data"]  = $this->content_model->scan_content_site($search_value)->result();
        
            if(!empty($total_count)){
                $scan_id = $this->content_model->add_data('scan_site',array('created_at'=> date('Y-m-d H:i:s')));
                $this->content_model->add_seo_data($data["contents_data"],$scan_id);
            }

            $data['languages'] = $this->setting_model->get_data('site_languages','L');
            $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/list_scan_site', $data);
    }

    //    ============== its for SEo List ============

    function list_seo($m_subdomain,$module_key) 
    {
       
        $data['m_subdomain'] = $m_subdomain;
        $data['module_key'] = $module_key;
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        $data['page_title'] = lang('seos_list_title');
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
       
            $data['search_value'] = !empty($_POST['search_value']) ? $_POST['search_value'] : '';
            $search_value = !empty($_POST['search_value']) ? $_POST['search_value'] : '';
            $total_count = $this->content_model->search_seo_data_list($search_value)->num_rows();
            $pagination_url = base_url(get_lang().'/qm/site/'.$m_subdomain.'/'.'seos');
            $pagination_link = pagination_link($pagination_url,$total_count,10,7);
            $data['pagenum'] = $page = $pagination_link['page'];
            $per_page = $pagination_link['per_page'];
            $data["links"] = $pagination_link['links'];
            $data["seos_data"]  = $this->content_model->search_seo_data_list($search_value,$per_page, $page)->result();
            $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/seo/list_seo', $data);
        
    }


    function view($m_subdomain,$module_key,$id) {

        $data['m_subdomain'] = $m_subdomain;
        $data['module_key'] = $module_key;
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        $data['page_title'] = lang('title_view_seo_data');
        
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');  
      
            $data['search_value'] = !empty($_POST['search_value']) ? $_POST['search_value'] : ''; 
            $search_value = !empty($_POST['search_value']) ? $_POST['search_value'] : '';
            $contents_data = $this->content_model->get_data('seo_data','s',array('id'=>$id));
            $data['http_code'] =  $this->content_model->get_http_code($contents_data->site_url); 
            $data['http_page_time'] =  $this->content_model->get_http_page_time($contents_data->site_url); 
            $data['file_contents'] =  $this->content_model->get_file_contents($contents_data->site_url); 
            $data['content_data'] = $contents_data;
            if(!empty($search_value)){
            
                $total_content_keyword = $this->content_model->search_keyword_webpage($contents_data->site_url,$search_value);
                $data['scan_focus_keyword'] =  $search_value; 
                $data['total_keyword'] = $total_content_keyword;   
            }
            $contents_data = explode("/",$contents_data->site_url);
            $data['id'] = $id;
            $prefix = (!empty($contents_data[4]) ? $contents_data[4] : '' );
            $slug = (!empty($contents_data[5]) ? $contents_data[5] : '' );
            $data['slug'] = $slug;
            $data['prefix'] = $prefix;
            if($slug && $prefix)
            {
                $slug_data = $this->content_model->get_data('slug','s',array('prefix'=>$prefix,'slug'=>$slug));
                $data['slug_data'] = $slug_data;
                $content_id = $slug_data->table_id;
                if($prefix=='page'){
                $content_type_id = '1'; 
                }elseif($prefix=='certificate'){
                $content_type_id = '5';     
                }elseif($prefix=='blog'){
                $content_type_id = '2';    
                }elseif($prefix=='category'){
                $content_type_id = '4';    
                }
                
                if(!empty($content_id)){
                    $data['focus_keywords'] = $this->content_model->get_data('focus_keyword','L',array('content_id'=>$content_id,'content_type_id'=>$content_type_id));
                
                }  

            }

            $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/seo/view_content', $data);
       
    }

    function update_meta_data($id) {
       
        if(!empty($_POST))
        {
            $this->form_validation->set_rules('meta_title', lang('meta_title'), 'required|max_length[100]');
            if ($this->form_validation->run() == true) {
                $meta_data['meta_title'] = $this->input->post('meta_title');
                $meta_data['meta_description'] = $this->input->post('meta_description');
                $meta_data['meta_image_id'] = $this->input->post('meta_image_id');

                $is_update = $this->content_model->update_data('seo_data',$id,$meta_data);
                if (!empty($is_update)) {
                    $url = base_url(get_lang().'/seo/seo_view/'.$id);
                    echo json_encode(['status' => 201, 'msg' => lang('meta_update_successfully'),'msg_type'=>get_alert_message_type(),'url' => $url]);
                    exit();
                }else{
                    echo json_encode(['status' => 400, 'msg' => lang('updated_failed'), 'msg_type'=>get_alert_message_type()]);  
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

    function facebook_update_meta_data($id) {
       
        if(!empty($_POST))
        {
           
            $this->form_validation->set_rules('facebook_meta_title', lang('facebook_meta_title'), 'required|max_length[100]');
            if ($this->form_validation->run() == true) {
                $facebook_meta_data['facebook_meta_title'] = $this->input->post('facebook_meta_title');
                $facebook_meta_data['facebook_meta_description'] = $this->input->post('facebook_meta_description');
                $facebook_meta_data['facebook_meta_image_id'] = $this->input->post('facebook_meta_image_id');

                $is_update = $this->content_model->update_data('seo_data',$id,$facebook_meta_data);
                if (!empty($is_update)) {
                    $url = base_url(get_lang().'/seo/seo_view/'.$id);
                    echo json_encode(['status' => 201, 'msg' => lang('facebook_meta_update_successfully'),'msg_type'=>get_alert_message_type(),'url' => $url]);
                    exit();
                }else{
                    echo json_encode(['status' => 400, 'msg' => lang('updated_failed'), 'msg_type'=>get_alert_message_type()]);  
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

    function twitter_update_meta_data($id) {
       
        if(!empty($_POST))
        {
            $this->form_validation->set_rules('twitter_meta_title', lang('twitter_meta_title'), 'required|max_length[100]');
            if ($this->form_validation->run() == true) {
                $twitter_meta_data['twitter_meta_title'] = $this->input->post('twitter_meta_title');
                $twitter_meta_data['twitter_meta_description'] = $this->input->post('twitter_meta_description');
                $twitter_meta_data['twitter_meta_image_id'] = $this->input->post('twitter_meta_image_id');

                $is_update = $this->content_model->update_data('seo_data',$id,$twitter_meta_data);
                if (!empty($is_update)) {
                    $url = base_url(get_lang().'/seo/seo_view/'.$id);
                    echo json_encode(['status' => 201, 'msg' => lang('twitter_meta_update_successfully'),'msg_type'=>get_alert_message_type(),'url' => $url]);
                    exit();
                }else{
                    echo json_encode(['status' => 400, 'msg' => lang('updated_failed'), 'msg_type'=>get_alert_message_type()]);  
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


     //   ============== its for delete meta image delete ============
    
     function delete_meta_image($id) {
        $category_details= $this->db->select('*')->from('seo_data')->where('id', $id)->get()->row();
        if ($category_details->id == $id) {
           $is_delete = $this->content_model->update_data('seo_data',$id,array('meta_image_id'=>''));
        }    

        if (!empty($is_delete)) {
            $url = base_url(get_lang().'/seo/seo_view/'.$id);
            echo json_encode(['status' => 201, 'msg' =>  lang('meta_image_delete_successfully'),'msg_type'=>get_alert_message_type(),'url' => $url]);
            exit();

        }else{
             echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
            exit();
        }

    }

     //   ============== its for delete meta image delete ============
    
     function delete_facebook_meta_image($id) {
        $category_details= $this->db->select('*')->from('seo_data')->where('id', $id)->get()->row();
        if ($category_details->id == $id) {
           $is_delete = $this->content_model->update_data('seo_data',$id,array('facebook_meta_image_id'=>''));
        }    

        if (!empty($is_delete)) {
            $url = base_url(get_lang().'/seo/seo_view/'.$id);
            echo json_encode(['status' => 201, 'msg' =>  lang('facebook_meta_image_delete_successfully'),'msg_type'=>get_alert_message_type(),'url' => $url]);
            exit();

        }else{
             echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
            exit();
        }

    }

     //   ============== its for delete meta image delete ============
    
     function delete_twitter_meta_image($id) {
        $category_details= $this->db->select('*')->from('seo_data')->where('id', $id)->get()->row();
        if ($category_details->id == $id) {
           $is_delete = $this->content_model->update_data('seo_data',$id,array('twitter_meta_image_id'=>''));
        }    
        if (!empty($is_delete)) {
            $url = base_url(get_lang().'/seo/seo_view/'.$id);
            echo json_encode(['status' => 201, 'msg' =>  lang('twitter_meta_image_delete_successfully'),'msg_type'=>get_alert_message_type(),'url' => $url]);
            exit();

        }else{
             echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
            exit();
        }

    }

    function slug_update() {
        $this->form_validation->set_rules('slug', lang('slug'), 'required|max_length[50]');
        if ($this->form_validation->run() == true) {
          $check_slug = $this->slug_model->check_slug_not_id($_POST['slug_id'],$_POST['prefix'],$_POST['slug']);
         
          if(!empty($check_slug)){
            $slug_details = $this->db->where('id',$_POST['slug_id'])->get('slug')->row();
          
            $is_update = $this->content_model->update_data('slug',$_POST['slug_id'],array('slug'=> preg_replace("/-+/", "-",strtolower(preg_replace('/[^A-Za-z0-9-]+/', '-',$_POST['slug'])))));
           if (!empty($is_update)) {
            $languages_data = $this->content_model->get_data('site_languages','L');
                foreach ($languages_data as $language_data) {
                    $seo_meta_data = $this->db->like('site_url', $language_data->language_code.'/'.$slug_details->prefix.'/'.$slug_details->slug )->get('seo_data')->row();
                    $this->content_model->update_data('seo_data',$seo_meta_data->id,array('site_url'=>base_url().$language_data->language_code.'/'.$_POST['prefix'].'/'.preg_replace("/-+/", "-",strtolower(preg_replace('/[^A-Za-z0-9-]+/', '-',$_POST['slug'])))));   
                   
                }    
                $url = base_url(get_lang().'/seo/seo_view/'.$seo_meta_data->id);
                echo json_encode(['status' => 201, 'msg' => lang('slug_update_successfully'),'msg_type'=>get_alert_message_type(),'url' => $url]);
                exit();
            }else{
                echo json_encode(['status' => 400, 'msg' => lang('updated_failed'), 'msg_type'=>get_alert_message_type()]);  
                exit();  
            }
          }else{
            echo json_encode(['status' => 400, 'msg' => lang('slug_already_use'), 'msg_type'=>get_alert_message_type()]);  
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
