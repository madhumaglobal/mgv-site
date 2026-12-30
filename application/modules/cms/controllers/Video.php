<?php

(defined('BASEPATH')) OR exit('No direct script access allowed');

class Video extends MY_Controller {

    function __construct() {
        parent::__construct();
        redirectStaffNotLogin();
        $this->load->database();
        $this->load->model('cms/video_model');
    }


     /**
     *  This function will Add of Video
     *
     * @param integer $m_subdomain  Use Condition for site wise Video 
     *
     * @author  Pawan Patidar
     * @return This will return Add and Update Video
    */ 


    function add_video($m_subdomain)
    {
        $data['page_title'] = lang('cms_video_upload_new');
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['m_subdomain'] = $m_subdomain;
        $is_allow = is_action_allow('p_add_update_videos','CMS');
        if(!empty($is_allow) && $is_allow == 1)
        {
            $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/cms/upload_video', $data);
        }
        else
        {
             
            $data['page_title'] = lang('p_add_update_videos_dt');
            $data['page_description'] = lang('p_add_update_videos_dd') ;
            $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/error_permission');
        }
    }

    function create_video_directories($site_id)
    {
        $site_folder = get_site_folder($site_id);
  
        if (!is_dir(UPLOAD_DIR.$site_folder.'/video'))
        {
            @mkdir(UPLOAD_DIR.$site_folder.'/video', 0777, TRUE);
        }

        if (!is_dir(UPLOAD_DIR.$site_folder.'/video/'.date('Y')))
        {
            @mkdir(UPLOAD_DIR.$site_folder.'/video/'.date('Y'), 0777, TRUE);
        }

        if (!is_dir(UPLOAD_DIR.$site_folder.'/video/'.date('Y').'/'.date('m')))
        {
            @mkdir(UPLOAD_DIR.$site_folder.'/video/'.date('Y').'/'.date('m'), 0777, TRUE);
        }

        if (!is_dir(UPLOAD_DIR.$site_folder.'/video/'.date('Y').'/'.date('m').'/'.date('d')))
        {
            @mkdir(UPLOAD_DIR.$site_folder.'/video/'.date('Y').'/'.date('m').'/'.date('d'), 0777, TRUE);
        }
    }

    function create_video_thumbs_directories($site_id)
    {
        $site_folder = get_site_folder($site_id);
  
        if (!is_dir(UPLOAD_DIR.$site_folder.'/video_thumbs'))
        {
            @mkdir(UPLOAD_DIR.$site_folder.'/video_thumbs', 0777, TRUE);
        }

        if (!is_dir(UPLOAD_DIR.$site_folder.'/video_thumbs/'.date('Y')))
        {
            @mkdir(UPLOAD_DIR.$site_folder.'/video_thumbs/'.date('Y'), 0777, TRUE);
        }

        if (!is_dir(UPLOAD_DIR.$site_folder.'/video_thumbs/'.date('Y').'/'.date('m')))
        {
            @mkdir(UPLOAD_DIR.$site_folder.'/video_thumbs/'.date('Y').'/'.date('m'), 0777, TRUE);
        }

        if (!is_dir(UPLOAD_DIR.$site_folder.'/video_thumbs/'.date('Y').'/'.date('m').'/'.date('d')))
        {
            @mkdir(UPLOAD_DIR.$site_folder.'/video_thumbs/'.date('Y').'/'.date('m').'/'.date('d'), 0777, TRUE);
        }
    }
    

    /**
     *  This function will video of video
     *
     * @param integer $m_subdomain  Use Condition for site wise video 
     *
     * @author  Pawan Patidar
     * @return This will return upload video
    */ 

    function upload($m_subdomain) {

        
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $is_allow = is_action_allow('p_add_update_videos','CMS');
        $data['m_subdomain'] = $m_subdomain;

        if(!empty($is_allow) && $is_allow == 1){
            if(!empty($_FILES))
            {
               

                $site_data = get_site_details_by_msubdomain($m_subdomain);
                $id = $this->session->userdata('id');
             
                $this->create_video_directories($site_data->id);
             
                $site_folder = get_site_folder($site_data->id);
              
                $file_name = (!empty($site_data->m_sub_domain) ? $site_data->m_sub_domain : DEFAULT_QM_SUBDOMAIN).'-'.$id.rand().date('dmYhis').rand().time();
                $file_destination_path = UPLOAD_DIR.$site_folder.'/video'.'/'.date('Y').'/'.date('m').'/'.date('d').'/';
              
                $upload_config = array('upload_path'    => $file_destination_path,
                                        'allowed_types' => 'mp4|MP4|WMV|MOV|FLV|FebM|AVI|MKV',
                                        'max_size'      => 51200,
                                        'file_name'     => $file_name,
                                        'file_ext_tolower' => TRUE,
                                        'overwrite' => TRUE
                                    );


                                   
                $this->load->library('upload');
                $this->upload->initialize($upload_config);
                if($this->upload->do_upload('file'))
                {
                    
                    $video_data = $this->upload->data();
                    
                    /*-- Start --*/
                    $this->create_video_thumbs_directories($site_data->id);

                    $file_destination_new_path = UPLOAD_DIR.$site_folder.'/video_thumbs'.'/'.date('Y').'/'.date('m').'/'.date('d').'/';
                    shell_exec("ffmpeg -i ".$file_destination_path.$video_data['file_name']."  -y -an -sameq -f image2 -s 400x270 ".$file_destination_new_path.$video_data['raw_name'].'.jpg');

                    $config2 = array(
                        'image_library' => 'gd2',
                        'source_image' => $file_destination_path.$video_data['file_name'],
                        'create_thumb' => TRUE,
                        'maintain_ratio' => true,
                        'width' => 100,
                        'height' => 100,
                        'new_image' => $file_destination_new_path.$video_data['file_name'],
                    );

                    $this->load->library('image_lib');
                    $this->image_lib->initialize($config2);
                    $this->image_lib->resize();
                    $this->image_lib->clear();
                    $file_destination_new_path = UPLOAD_DIR.'{$video_upload_dir}'.'/video_thumbs'.'/'.date('Y').'/'.date('m').'/'.date('d').'/';
                    /*-- End --*/
                   
                    $file_destination_path = UPLOAD_DIR.'{$video_upload_dir}'.'/video'.'/'.date('Y').'/'.date('m').'/'.date('d').'/';
                    $is_add = $this->video_model->addVideoData(array(
                                                                            'title'         => $video_data['client_name'],
                                                                            'description'   => $video_data['client_name'],
                                                                            'site_id'       => $site_data->id,
                                                                            'm_sub_domain'  => $site_data->m_sub_domain,
                                                                            'video_name'    => $video_data['file_name'],
                                                                            'upload_path'   => $file_destination_path.$video_data['file_name'] ,
                                                                            'upload_thumb_path'   => $file_destination_new_path.$video_data['file_name'] ,
                                                                            'created_by'    => $id,
                                                                            'updated_by'    => $id
                                                                        ));

                    if ( ! headers_sent())
                    {
                        header('Content-Type: application/json; charset=UTF-8');
                    }
                    echo json_encode(array('status' => 200, 'id' => (int) $is_add));
                    exit();
                }

                if ( ! headers_sent())
                {
                    http_response_code(400);
                    header('Content-Type: application/json; charset=UTF-8');
                }
                echo json_encode(array('error' => trim(strip_tags($this->upload->display_errors('', '')))));
                exit();
                   
            }
        }
    }

    /**
     *  This function will compress of image
     *
     * @param integer $image_full_path  image_full_path Condition for site wise image 
     *
     * @author  Pawan Patidar
     * @return This will return compress image
    */ 

    function compress_image($image_full_path)
    {
        $config['image_library'] = 'gd2';
        $config['source_image'] = $image_full_path;
        $config['quality'] = '70%';
        $config['maintain_ratio'] = TRUE;
        $this->load->library('image_lib', $config);
        $this->image_lib->resize();


    }

        /**
     *  This function will convert_to_webp of image
     *
     * @param integer $file_path  file_path Condition for site wise image 
     * @param integer $file_name  file_name Condition for site wise image 
     * @param integer $raw_name  raw_name Condition for site wise image 
     *
     * @author  Pawan Patidar
     * @return This will return convert_to_webp image
    */ 

    function convert_to_webp($file_path, $file_name, $raw_name)
    {
        $info = getimagesize($file_path . $file_name);

        $newName= $file_path . $raw_name.".webp";
        if ($info['mime'] == 'image/jpeg') 
        $img = imagecreatefromjpeg($file_path . $file_name);
    
        elseif ($info['mime'] == 'image/gif') 
        $img = imagecreatefromgif($file_path . $file_name);
    
        elseif ($info['mime'] == 'image/png') 
        $img = imagecreatefrompng($file_path . $file_name);

        elseif ($info['mime'] == 'image/jpg') 
        $img = imagecreatefromjpg($file_path . $file_name);
        imagewebp($img, $newName, '70');
        imagedestroy($img);
        unlink($file_path.$file_name);
        return $raw_name.".webp";
    }

    
    /**
     * This function will display list video
     *
     * @param integer $m_subdomain Use Condition for get site wise video 
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'video_library'
    */ 

    function video_library($m_subdomain, $page = NULL)
    {
        $url = site_url('qm/site/'.$m_subdomain.'/cms/media');
        if (!empty($page) && ctype_digit((string) $page)) {
            $url .= '/'.$page;
        }
        $query = $_GET;
        $query['type'] = 'video';
        redirect($url.'?'.http_build_query($query));
    }


    /**
     * This function update video details record.
     * 
     * 
     * @param integer $m_subdomain Use Condition for get site wise video
     * @param integer $id Use Condition for get video type
     * 
     * @author Pawan Patidar
     * @return id of updated video details
    */

    function edit($m_subdomain,$id) {
     
        $this->form_validation->set_rules('title', lang('title'), 'required', array('required' => lang('cms_images_msg_title_required')));
      
        if ($this->form_validation->run() == true)
        {   
            
           
            $video_details['title'] = $this->input->post('title');
            $video_details['description'] = $this->input->post('description');
         
            if(!empty($_FILES['upload_thumb']['name']))
            {
                $getVideoData= $this->video_model->GetVideo($id);

                $site_data = get_site_details_by_msubdomain($m_subdomain);
                $this->create_video_thumbs_directories($site_data->id);
                $site_folder = get_site_folder($site_data->id);
             
                $file_name = (!empty($site_data->m_sub_domain) ? $site_data->m_sub_domain : DEFAULT_QM_SUBDOMAIN).'-'.$id.rand().date('dmYhis').rand().time();
                $file_destination_path = UPLOAD_DIR.$site_folder.'/video_thumbs'.'/'.date('Y').'/'.date('m').'/'.date('d').'/';
                $file_destination_new_path = UPLOAD_DIR.'{$video_upload_dir}'.'/video_thumbs'.'/'.date('Y').'/'.date('m').'/'.date('d').'/';
                $upload_config = array('upload_path'    => $file_destination_path,
                'allowed_types' => 'gif|jpg|png|jpeg|webp',
                'max_size'      => 51200,
                'file_name'     => $file_name,
                'file_ext_tolower' => TRUE,
                'overwrite' => TRUE
                );
                                   
                $this->load->library('upload');
                $this->upload->initialize($upload_config);
                unlink(str_replace('{$video_upload_dir}',$site_folder,$getVideoData->upload_thumb_path));
                if($this->upload->do_upload('upload_thumb'))
                {
                    $image_data = $this->upload->data();
                    $video_details['upload_thumb_path'] = $file_destination_new_path.$image_data['file_name'];
                }
            }
          
            $is_update = $this->video_model->update_data('videos',$id,$video_details);
         
            if (!empty($is_update))
            {
            
                $url = site_url('qm/site/'.$m_subdomain.'/cms/media?type=video');
                echo json_encode(['status' => 201, 'msg' => lang('cms_videos_msg_img_data_updated'),'msg_type'=>get_alert_message_type(),'url' => $url]);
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


      /**
     * This function delete Video record.
     *
     * @param integer $m_subdomain site_id contain id of Video which will be delete.
     * @param integer $id id contain Video of Video which will be delete.
     * 
     * @author Pawan Patidar
     * @return true and false of delete Video 
    */

    function delete($m_subdomain,$id) {  
      
        $video_details= $this->video_model->GetVideo($id);
        if (!empty($video_details)) {
            $site_details = get_site_details_by_msubdomain($m_subdomain);
            $delete_videos = $this->db->where('id', $id)->delete('videos');
         
            if (!empty($delete_videos))
            {
                $site_folder = get_site_folder($site_details->id);
                $upload_path = str_replace('{$video_upload_dir}',$site_folder,$video_details->upload_path);
                unlink($upload_path);
                echo json_encode(['status' => 201, 'msg' =>  lang('qmcore_msg_delete_success'),'msg_type'=>get_alert_message_type(),'url' => $_SERVER['HTTP_REFERER']]);
                exit();
            }
            else
            {
                echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
                exit();
            }
        }else{
            echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
            exit();
        }
    }


    /**
     * This function will display model of page video library
     *
     * @param integer $video_type Use Condition for get site wise video library 
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'video_page_library_model'
    */ 

    function video_page_library_model($video_type,$site_id,$field_id){
        $site_id = mgv_resolve_library_site_id($site_id);
        $default_site = get_site_data_by_site_id($site_id);
        $data['site_folder'] = get_site_folder($default_site->id);
        $data['front_site_id'] = $site_id;
        $data['front_video_type'] = $video_type;
        $data['video_type'] = explode('-',$video_type)[0];
        $data['video_hidden_id'] = $field_id;
        $data['site_details'] = $default_site;
        $data['m_subdomain'] = mgv_media_site_subdomain($default_site);
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        echo $this->load->view(ADMIN_THEME_PREFIX.$active_theme.'/cms/video_page_library_model', $data);
    }
  

               
    /**
     * This function will display model of video library
     *
     * @param integer $video_type Use Condition for get site wise video library 
     * @param integer $site_id Use Condition for get site wise site id 
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'video_library_model'
    */ 

    function video_load_library_model($video_type,$site_id='')
    {
        $site_id = mgv_resolve_library_site_id($site_id);
        $default_site = get_site_data_by_site_id($site_id);
        $site_folder = get_site_folder($default_site->id);
        $limit = mgv_media_page_limit($this->input->post('limit'));
        $start = mgv_media_page_start($this->input->post('start'));
        $search = trim((string) $this->input->post('search'));
        $videos_library = $this->video_model->video_library_page(
            array('site_id'=>$default_site->id,'m_sub_domain'=>(!empty($default_site->m_sub_domain) ? $default_site->m_sub_domain : '' )),
            $search,
            $limit,
            $start
        )->result();

        $videos_html = '';
        if (!empty($videos_library))
        {
            foreach ($videos_library as $video_library)
            {
                $videos_html .= mgv_render_video_attachment($video_library, $site_folder);
            }
        }

        $count = is_array($videos_library) ? count($videos_library) : 0;
        header('Content-Type: application/json');
        echo json_encode(array(
            'html' => $videos_html,
            'count' => $count,
            'has_more' => ($count >= $limit),
            'start' => $start,
            'limit' => $limit
        ));
        die();
    }

    /**
     * This function will display of preview video
     *
     * @param integer $video_type Use Condition for get site wise video library 
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'video_page_library_model'
    */ 

    function preview_video_thumbnail($video_type,$site_folder){
        $hidden_video_id = (!empty(explode('-',$video_type)[1]) ? explode('-',$video_type)[1] : '' );
        $video_type = explode('-',$video_type)[0];

        $videos_id = explode(",",$_POST['video_id']);
        $video_html = '';
        $video_html .= '<div id="aniimated-thumbnials" class="list-unstyled row clearfix">';
        foreach ($videos_id  as $video_id) {
            if (!empty($video_id)) {
                $videos_details = $this->video_model->preview_video($video_id);
                $url = "'".$video_type.(!empty($hidden_video_id) ?  "-".$hidden_video_id : '' )."'".",".$video_id.(!empty($hidden_video_id) ?  ",'".$hidden_video_id."'" : ",''" ).(!empty($site_folder) ?  ",'".$site_folder."'" : '' ) ;
                $video_html .=  '<div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">';
                $video_html .=  '<img src="'.getVideoThumbnailByVideoId($videos_details->id,get_site_folder($videos_details->site_id)).'">';
                $video_html .=  '<button type="button" onclick="delete_preview_video('.$url.');" class="btn btn-icon btn-primary"><i class="fas fa-prescription-bottle" ></i></button></div>';
            }
        }
        $video_html .= '</div>';
        echo $video_html;
        die();
    }



    function add_youtube_video($m_subdomain)
    {
        $site_data = get_site_details_by_msubdomain($m_subdomain);
        if(!empty($_POST))
        { 
        
            $id = $this->session->userdata('id');
            $this->form_validation->set_rules('cms_youtube_video_url', '', 'required', array('required' => lang('cms_img_msg_invalid_path')));
            if ($this->form_validation->run() == true) 
            {
              
                $video_details['upload_path'] = $this->input->post('cms_youtube_video_url');
                $video_details['video_source'] = 'YOUTUBE';
                $video_details['site_id'] = $site_data->id;
                $video_details['m_sub_domain'] = $site_data->m_sub_domain;
                $video_details['created_by'] = $id;
                $video_details['updated_by'] = $id;

                $is_add = $this->video_model->addVideoData($video_details);

                if (!empty($is_add)) 
                {
                    $url = site_url('qm/site/'.$m_subdomain.'/cms/media?type=video');
                    echo json_encode(['status' => 201, 'msg' => lang('qmcore_msg_added_success'),'msg_type'=>get_alert_message_type(),'url' => $url]);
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
                foreach ($error_arr as $key => $msg) {
                    echo json_encode(['status' => 400, 'msg' => $msg, 'msg_type'=>get_alert_message_type()]); 
                    exit();
                    break;
                }
            } 

        }
       
    }



    function add_vimeo_video($m_subdomain)
    {
        $site_data = get_site_details_by_msubdomain($m_subdomain);
        if(!empty($_POST))
        { 
            $id = $this->session->userdata('id');

            $this->form_validation->set_rules('cms_vimeo_url', '', 'required', array('required' => lang('cms_img_msg_invalid_path')));
            
            if ($this->form_validation->run() == true) 
            {
              
                $video_details['upload_path'] = $this->input->post('cms_vimeo_url');
                $video_details['video_source'] = 'VIMEO';
                $video_details['site_id'] = $site_data->id;
                $video_details['m_sub_domain'] = $site_data->m_sub_domain;
                $video_details['created_by'] = $id;
                $video_details['updated_by'] = $id;

                $is_add = $this->video_model->addVideoData($video_details);

                if (!empty($is_add)) 
                {
                    $url = site_url('qm/site/'.$m_subdomain.'/cms/media?type=video');
                    echo json_encode(['status' => 201, 'msg' => lang('qmcore_msg_added_success'),'msg_type'=>get_alert_message_type(),'url' => $url]);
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
                foreach ($error_arr as $key => $msg) {
                    echo json_encode(['status' => 400, 'msg' => $msg, 'msg_type'=>get_alert_message_type()]); 
                    exit();
                    break;
                }
            } 

        }
       
    }



    // <!--end -  Media module data --!>

}
