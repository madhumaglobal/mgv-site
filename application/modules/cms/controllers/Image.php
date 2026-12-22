<?php

(defined('BASEPATH')) OR exit('No direct script access allowed');

class Image extends MY_Controller {

    function __construct() {
        parent::__construct();
        redirectStaffNotLogin();
        $this->load->database();
        $this->load->model('cms/media_model');
    }


     /**
     *  This function will Add of image
     *
     * @param integer $m_subdomain  Use Condition for site wise image 
     *
     * @author  Pawan Patidar
     * @return This will return Add and Update image
    */ 


    function add_image($m_subdomain)
    {
        $data['page_title'] = lang('cms_image_upload_new');
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['m_subdomain'] = $m_subdomain;
        $is_allow = is_action_allow('p_add_update_images','CMS');
        if(!empty($is_allow) && $is_allow == 1)
        {
            $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/cms/upload_image', $data);
        }
        else
        {   
            $data['page_title'] = lang('p_add_update_images_dt');
            $data['page_description'] = lang('p_add_update_images_dd');   
            $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/error_permission');
        }
    }

    /**
     *  This function will Add of external image
     *
     * @param integer $m_subdomain  Use Condition for site wise external image 
     *
     * @author  Pawan Patidar
     * @return This will return Add and Update external image
    */ 


    function add_external_image($m_subdomain)
    {
        $is_allow = is_action_allow('p_add_update_images','CMS');
        if(!empty($is_allow) && $is_allow == 1)
        {
            $site_data = get_site_details_by_msubdomain($m_subdomain);
            if(!empty($_POST))
            { 
                $id = $this->session->userdata('id');

                $this->form_validation->set_rules('upload_path', '', 'required', array('required' => lang('cms_img_msg_invalid_path')));
                $this->form_validation->set_rules('title', '', 'required', array('required' => lang('cms_img_msg_invalid_title')));
                if ($this->form_validation->run() == true) 
                {
                
                    $image_details['upload_path'] = $this->input->post('upload_path');
                    $image_details['image_name'] = $this->input->post('title');
                    $image_details['title'] = $this->input->post('title');
                    $image_details['description'] = $this->input->post('description');
                    $image_details['caption'] = $this->input->post('caption');
                    $image_details['img_source'] = 'EXTERNAL';
                    $image_details['site_id'] = $site_data->id;
                    $image_details['m_sub_domain'] = $site_data->m_sub_domain;
                    $image_details['created_by'] = $id;
                    $image_details['updated_by'] = $id;

                    $is_add = $this->media_model->add_data('images',$image_details);

                    if (!empty($is_add)) 
                    {
                        $url = site_url('qm/site/'.$m_subdomain.'/cms/media');
                        echo json_encode(['status' => 201, 'msg' => lang('cms_image_msg_image_added'),'msg_type'=>get_alert_message_type(),'url' => $url]);
                        exit();

                    }
                    else
                    {
                        echo json_encode(['status' => 400, 'msg' => lang('added_failed'), 'msg_type'=>get_alert_message_type()]);  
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
        else
        {
            $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/error_permission');
        }
       
    }


    function create_image_directories($site_id)
    {
        $site_folder = get_site_folder($site_id);
  
        if (!is_dir(UPLOAD_DIR.$site_folder.'/img'))
        {
            @mkdir(UPLOAD_DIR.$site_folder.'/img', 0777, TRUE);
        }

        if (!is_dir(UPLOAD_DIR.$site_folder.'/img/'.date('Y')))
        {
            @mkdir(UPLOAD_DIR.$site_folder.'/img/'.date('Y'), 0777, TRUE);
        }

        if (!is_dir(UPLOAD_DIR.$site_folder.'/img/'.date('Y').'/'.date('m')))
        {
            @mkdir(UPLOAD_DIR.$site_folder.'/img/'.date('Y').'/'.date('m'), 0777, TRUE);
        }

        if (!is_dir(UPLOAD_DIR.$site_folder.'/img/'.date('Y').'/'.date('m').'/'.date('d')))
        {
            @mkdir(UPLOAD_DIR.$site_folder.'/img/'.date('Y').'/'.date('m').'/'.date('d'), 0777, TRUE);
        }
    }


    /**
     *  This function will upload of image
     *
     * @param integer $m_subdomain  Use Condition for site wise image 
     *
     * @author  Pawan Patidar
     * @return This will return upload image
    */ 

    function upload($m_subdomain) 
    {

        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['m_subdomain'] = $m_subdomain;
        $is_allow = is_action_allow('p_add_update_images','CMS');
        if(!empty($is_allow) && $is_allow == 1)
        {
            if(!empty($_FILES))
            {
             
                $site_data = get_site_details_by_msubdomain($m_subdomain);

                $id = $this->session->userdata('id');
                $this->create_image_directories($site_data->id);
                $site_folder = get_site_folder($site_data->id);
                $file_name = (!empty($site_data->m_sub_domain) ? $site_data->m_sub_domain : DEFAULT_QM_SUBDOMAIN).'-'.$id.rand().date('dmYhis').rand().time();
                $file_destination_path = UPLOAD_DIR.$site_folder.'/img'.'/'.date('Y').'/'.date('m').'/'.date('d').'/';

                $upload_config = array('upload_path'    => $file_destination_path,
                                        'allowed_types' => 'gif|jpg|png|jpeg|webp',
                                        'max_size'      => 51200,
                                        'file_name'     => $file_name,
                                        'file_ext_tolower' => TRUE,
                                        'overwrite' => TRUE
                                    );

                $this->load->library('upload');
                $this->upload->initialize($upload_config);
                if($this->upload->do_upload('file'))
                {
                    $image_data = $this->upload->data();
                    // If the upload was successful, compress and convert the image
                    if ($image_data['file_type'] != 'image/webp') {
                        $convert_file_name = $this->convert_to_webp($image_data['file_path'], $image_data['file_name'], $image_data['raw_name']);
                        $this->compress_image($file_destination_path.$convert_file_name);
                    }

                    $file_destination_path = UPLOAD_DIR.'{$image_upload_dir}'.'/img'.'/'.date('Y').'/'.date('m').'/'.date('d').'/';

                    $is_add = $this->media_model->add_data('images',array(
                                                                            'title'         => $image_data['client_name'],
                                                                            'description'   => $image_data['client_name'],
                                                                            'caption'       => $image_data['client_name'],
                                                                            'site_id'       => $site_data->id,
                                                                            'm_sub_domain'  => $site_data->m_sub_domain,
                                                                            'image_name'    => (!empty($convert_file_name) ? $convert_file_name : $image_data['file_name'] ),
                                                                            'upload_path'   => $file_destination_path.(!empty($convert_file_name) ? $convert_file_name : $image_data['file_name'] ),
                                                                            'img_height'    => $image_data['image_height'],
                                                                            'img_width'    => $image_data['image_width'],
                                                                            'created_by'    => $id,
                                                                            'updated_by'    => $id
                                                                        ));

                    
                }
               /* else
                {
                    // If there is an error, display it
                    $error = array('error' => $this->upload->display_errors());
                    echo json_encode($error);
                } */   
                   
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
        imagepalettetotruecolor($img);
        imagewebp($img, $newName, '70');
        imagedestroy($img);
        unlink($file_path.$file_name);
        return $raw_name.".webp";
    }

    
    /**
     * This function will display list image
     *
     * @param integer $m_subdomain Use Condition for get site wise image 
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'library'
    */ 

    function library($m_subdomain, $page = NULL){
        $url = site_url('qm/site/'.$m_subdomain.'/cms/media');
        if (!empty($page) && ctype_digit((string) $page)) {
            $url .= '/'.$page;
        }
        $query = $_GET;
        $query['type'] = 'image';
        redirect($url.'?'.http_build_query($query));
    }


    /**
     * This function update image details record.
     * 
     * 
     * @param integer $m_subdomain Use Condition for get site wise image
     * @param integer $id Use Condition for get image type
     * 
     * @author Pawan Patidar
     * @return id of updated image details
    */

    function edit($m_subdomain,$id) 
    {
        $is_allow = is_action_allow('p_add_update_images','CMS');
        if(!empty($is_allow) && $is_allow == 1)
        {
            $this->form_validation->set_rules('title', lang('title'), 'required', array('required' => lang('cms_images_msg_title_required')));
            if ($this->form_validation->run() == true)
            {
            
                $media_details['title'] = $this->input->post('title');
                $media_details['description'] = $this->input->post('description');
                $media_details['caption'] = $this->input->post('caption');

                $is_update = $this->media_model->update_data('images',$id,$media_details);

                if (!empty($is_update))
                {
                    echo json_encode(['status' => 200, 'msg' => lang('cms_images_msg_img_data_updated'),'msg_type'=>get_alert_message_type()]);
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
        else
        {
            $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/error_permission', $data);
        }

    }


      /**
     * This function delete Image record.
     *
     * @param integer $m_subdomain site_id contain id of Image which will be delete.
     * @param integer $id id contain Image of Image which will be delete.
     * 
     * @author Pawan Patidar
     * @return true and false of delete Image 
    */

    function delete($m_subdomain,$id) {  
        $is_allow = is_action_allow('p_delete_images','CMS');
        if(!empty($is_allow) && $is_allow == 1)
        {
            $image_details= $this->media_model->GetImage($id);
            if (!empty($image_details)) {
                $site_details = get_site_details_by_msubdomain($m_subdomain);
                $delete_images = $this->db->where('id', $id)->delete('images');
            
                if (!empty($delete_images))
                {
                    $site_folder = get_site_folder($site_details->id);
                    $upload_path = str_replace('{$image_upload_dir}',$site_folder,$image_details->upload_path);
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

    }


             
    /**
     * This function will display model of media image library
     *
     * @param integer $image_type Use Condition for get site wise media library 
     * @param integer $site_id Use Condition for get site wise site id 
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'media_library_model'
    */ 

    function media_load_library_image_model($image_type,$site_id='')
    {
        $site_id = mgv_resolve_library_site_id($site_id);
        $default_site = get_site_data_by_site_id($site_id);
        $site_folder = get_site_folder($default_site->id);
        $limit = mgv_media_page_limit($this->input->post('limit'));
        $start = mgv_media_page_start($this->input->post('start'));
        $search = trim((string) $this->input->post('search'));
        $images_library = $this->media_model->image_library_page(
            array('site_id'=>$default_site->id,'m_sub_domain'=>(!empty($default_site->m_sub_domain) ? $default_site->m_sub_domain : '' )),
            $search,
            $limit,
            $start
        )->result();

        $images_html = '';
        if (!empty($images_library))
        {
            foreach ($images_library as $image_library)
            {
                $images_html .= mgv_render_image_attachment($image_library, $site_folder);
            }
        }

        $count = is_array($images_library) ? count($images_library) : 0;
        header('Content-Type: application/json');
        echo json_encode(array(
            'html' => $images_html,
            'count' => $count,
            'has_more' => ($count >= $limit),
            'start' => $start,
            'limit' => $limit
        ));
        die();
    }

         
    /**
     * This function will display model of media library
     *
     * @param integer $image_type Use Condition for get site wise media library 
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'media_library_model'
    */ 

    function media_library_model($image_type,$site_id=''){
        $data = $this->media_modal_view_data($image_type, $site_id);
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        echo $this->load->view(ADMIN_THEME_PREFIX.$active_theme.'/cms/media_library_model', $data);
    }

    /**
     * This function will display model of content media library
     *
     * @param integer $image_type Use Condition for get site wise media library 
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'content_media_library_model'
    */ 

    function content_media_library_model($image_type,$site_id=''){
        $data = $this->media_modal_view_data($image_type, $site_id);
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        echo $this->load->view(ADMIN_THEME_PREFIX.$active_theme.'/cms/content_media_library_model', $data);
    }


    /**
     * This function will display model of page media library
     *
     * @param integer $image_type Use Condition for get site wise media library 
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'media_page_library_model'
    */ 

    function media_page_library_model($image_type,$site_id,$field_id){
        $data = $this->media_modal_view_data($image_type, $site_id, $field_id);
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        echo $this->load->view(ADMIN_THEME_PREFIX.$active_theme.'/cms/media_page_library_model', $data);
    }
  


    /**
     * This function will display model of setting media library
     *
     * @param integer $image_type Use Condition for get site wise media library 
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'media_page_library_model'
    */ 

    function media_setting_library_model($image_type,$field_id,$site_id=''){
        $data = $this->media_modal_view_data($image_type, $site_id, $field_id);
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        echo $this->load->view(ADMIN_THEME_PREFIX.$active_theme.'/cms/media_page_library_model', $data);
    }

    private function media_modal_view_data($image_type, $site_id = '', $field_id = '')
    {
        $site_id = mgv_resolve_library_site_id($site_id);
        $default_site = get_site_data_by_site_id($site_id);
        $image_id = (!empty($field_id) ? $field_id : (!empty(explode('-',$image_type)[1]) ? explode('-',$image_type)[1] : '' ));
        $select_type = explode('-',$image_type)[0];
        return array(
            'site_folder' => get_site_folder($default_site->id),
            'front_site_id' => $site_id,
            'front_image_type' => $image_type,
            'image_type' => $select_type,
            'image_hidden_id' => $image_id,
            'site_details' => $default_site,
            'm_subdomain' => mgv_media_site_subdomain($default_site),
        );
    }
  
  
    /**
     * This function will display of preview media image
     *
     * @param integer $image_type Use Condition for get site wise media library 
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'preview_media_image'
    */ 

    function preview_media_image($image_type,$site_folder){
        $hidden_image_id = (!empty(explode('-',$image_type)[1]) ? explode('-',$image_type)[1] : '' );
        $image_type = explode('-',$image_type)[0];

        $image_ids = explode(",",$_POST['image_id']);
        $image_html = '';
        $image_html .= '<div id="aniimated-thumbnials" class="list-unstyled row clearfix">';
        foreach ($image_ids  as $image_id) {
            if (!empty($image_id)) {
                $images_details = $this->media_model->preview_media_image($image_id);
                $url = "'".$image_type.(!empty($hidden_image_id) ?  "-".$hidden_image_id : '' )."'".",".$image_id.(!empty($hidden_image_id) ?  ",'".$hidden_image_id."'" : ",''" ).(!empty($site_folder) ?  ",'".$site_folder."'" : '' ) ;
                $image_html .=  '<div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">';
                $image_html .=  '<img src="'.getImageUrlByImageId($images_details->id,get_site_folder($images_details->site_id)).'">';
                $image_html .=  '<button type="button" onclick="delete_preview_image('.$url.');" class="btn btn-secondary mgv-media-remove"><i class="fas fa-trash"></i> '.lang('qmcore_delete_action').'</button></div>';
            }
        }
        $image_html .= '</div>';
        echo $image_html;
        die();
    }

    /**
     * This function will display of content preview media image
     *
     * @param integer $image_type Use Condition for get site wise media library 
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'content_preview_media_image'
    */ 

    function content_preview_media_image($image_type,$site_folder){
        $hidden_image_id = (!empty(explode('-',$image_type)[1]) ? explode('-',$image_type)[1] : '' );
        $image_type = explode('-',$image_type)[0];

        $image_ids = explode(",",$_POST['image_id']);
        $image_html = '';
        $image_html .= '<div id="aniimated-thumbnials" class="list-unstyled row clearfix">';
        foreach ($image_ids  as $image_id) {
            if (!empty($image_id)) {
                $images_details = $this->media_model->preview_media_image($image_id);
                $url = "'".$image_type.(!empty($hidden_image_id) ?  "-".$hidden_image_id : '' )."'".",".$image_id.(!empty($hidden_image_id) ?  ",'".$hidden_image_id."'" : ",''" ).(!empty($site_folder) ?  ",'".$site_folder."'" : '' ) ;
                $image_html .=  '';
                $image_html .=  '<img src="'.getImageUrlByImageId($images_details->id,get_site_folder($images_details->site_id)).'" style="width:170px;height:120px">';
                $image_html .=  '<a href="javascript:void(0)" class="text-danger" onclick="deletePreviewFeacherdImage('.$url.');">Remove Cover/Featured Image</a>';
            }
        }
        $image_html .= '</div>';
        echo $image_html;
        die();
    }
     
    /**
     * This function will Download of media image in Zip
     *
     * @param integer $m_subdomain Use Condition for get site wise media library 
     *
     * @author  Pawan Patidar
     * @return This will return all media image
    */ 

    function download_images_zip($m_subdomain) 
    {

        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        $imageList = $this->media_model->imageList(array('site_id'=>$site_details->id,'m_sub_domain'=>$site_details->m_sub_domain))->result();
        $site_folder = get_site_folder($site_details->id);
        $createdzipname = $site_folder;
        $this->load->library('zip');
        $this->load->helper('download');

        //create new folder 
        foreach ($imageList as $file) {
          
            if (!empty($file->upload_path)) {
               
               $paths = base_url().str_replace('{$image_upload_dir}',$site_folder,$file->upload_path);
              
               if (!empty(@file_get_contents($paths))) {
                    $urls = str_replace('uploads/','',str_replace('{$image_upload_dir}',$site_folder,$file->upload_path));
                    // add data own data into the folder created
                    $this->zip->add_data($urls,file_get_contents($paths));  
               }
            }
             
        }
        $this->zip->download($createdzipname.'.zip');
      
    }
    // <!--end -  Media module data --!>

}
