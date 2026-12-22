<?php

(defined('BASEPATH')) OR exit('No direct script access allowed');

class Gallery extends MY_Controller {

    function __construct() {
        parent::__construct();
        redirectStaffNotLogin();
        $this->load->database();
        $this->load->model('cms/gallery_model');
    }

    
    /**
     * This function will display list gallery
     *
     * @param integer $m_subdomain Use Condition for get site wise gallery 
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'list_gallery'
    */ 

    function gallery_list($m_subdomain)
    {
        $data['page_title'] = lang('cms_gallery_list_title');
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        $data['site_folder'] = get_site_folder($site_details->id);
        $data['search_value'] = !empty($_POST['search_value']) ? $_POST['search_value'] : '';
        $search_value = !empty($_POST['search_value']) ? $_POST['search_value'] : '';
        $total_count = $this->gallery_model->getGalleryList(array('site_id'=>$site_details->id,'m_sub_domain'=>$site_details->m_sub_domain),$search_value)->num_rows();
        $pagination_url = base_url(get_lang().'/qm/site/'.$m_subdomain.'/cms/gallery');
        $pagination_link = pagination_link($pagination_url,$total_count,10,7);
        $data['pagenum'] = $page = $pagination_link['page'];
        $per_page = $pagination_link['per_page'];
        $data["links"] = $pagination_link['links'];
        $data["gallery_datas"]  = $this->gallery_model->getGalleryList(array('site_id'=>$site_details->id,'m_sub_domain'=>$site_details->m_sub_domain),$search_value,$per_page, $page)->result();
        $data['m_subdomain'] = $m_subdomain;
        $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/cms/list_gallery', $data);
    }


    function media_load_image($m_subdomain,$gallery_id=null) 
    {
        
        $default_site = get_site_details_by_msubdomain($m_subdomain);
        $site_folder  = get_site_folder($default_site->id);
        if(isset($_POST["limit"], $_POST["start"]))
        {
            $this->load->model('cms/media_model');
            $default_site = get_site_details_by_msubdomain($m_subdomain);
            $images_data  = $this->media_model->imageList(array('site_id'=>$default_site->id,'m_sub_domain'=>(!empty($default_site->m_sub_domain) ? $default_site->m_sub_domain : '' )),$_POST["limit"],$_POST["start"])->result();
           
            if (!empty($gallery_id)) 
            {
                $gallery_images_data  = $this->gallery_model->listGalleryImages($gallery_id)->result();
            }
            

            $images_html = '<div class="row">';
            if (!empty($images_data)) 
            { 
                foreach ($images_data as $image_data) 
                { 
                    $images_html .= '<div class="col-12 col-sm-6 col-md-6 col-lg-3">
                        <article class="article">
                        <div class="article-header">
                            <div class="article-image" data-background="'.(!empty($image_data->upload_path) ? getImageUrlByImageId($image_data->id,$site_folder)  : base_url().'assets/admin/global/img/no-image.jpg' ).'" style="background-image: url(&quot;'.(!empty($image_data->upload_path) ? getImageUrlByImageId($image_data->id,$site_folder) : base_url().'assets/admin/global/img/no-image.jpg' ).'&quot;);">
                            </div>
                            <div class="article-title">
                            <h2></h2>
                            </div>
                        </div>
                        <div class="article-details">
                           
                            <div class="article-cta">
                                <div class="pretty p-icon p-smooth">
                                    <input type="checkbox" name="image_id['.$image_data->id.']" id="image_id'.(!empty($image_data->id) ? $image_data->id : '' ).'"';
                                    
                                    if (!empty($gallery_images_data)) 
                                    { 
                                        foreach ($gallery_images_data as $image) 
                                        { 
                                            $images_html .= (($image->id == $image_data->id) ? 'checked ' : '');
                                        }
                                    }
                    $images_html .=  'value="1">
                                    <div class="state p-primary">
                                        <i class="icon fa fa-check"></i>
                                        <label></label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        </article>
                    </div>';
                }
            }
            $images_html .= '</div>';
         
            echo $images_html;
            die();
        }
     
    }

    function add_gallery($m_subdomain) 
    {
 
        $data['page_title'] = lang('cms_gallery_add_title');
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        $data['m_subdomain'] = $m_subdomain;
        $data["images_data"]  = $this->gallery_model->getAllImagesData();
        $data['site_folder'] = get_site_folder($site_details->id);
        if (!empty($_POST)) 
        {

    
            $this->form_validation->set_rules('gallery_title', lang('gallery_title'), 'required', array('required' => lang('cms_gallery_msg_title_required')));
            $this->form_validation->set_rules('image_id[]', lang('image'), 'required', array('required' => lang('cms_image_msg_title_required')));

            if ($this->form_validation->run() == true) 
            {
               
                $gallery_details['gallery_title'] = $this->input->post('gallery_title');
                $gallery_details['gallery_description'] = (!empty($this->input->post('gallery_description')) ? $this->input->post('gallery_description') :  '');
                $gallery_details['site_id'] = $site_details->id;
                $gallery_details['m_sub_domain'] = (!empty($site_details->m_sub_domain) ? $site_details->m_sub_domain : NULL );
             
                $is_add = $this->gallery_model->addGallery($gallery_details);

                if (!empty($is_add)) 
                {
                   
                    $this->db->where('gallery_id',$is_add)->delete('gallery_images');
                    foreach ($_POST['image_id'] as $image_id => $image_value)
                    {
                       
                        $gallery_image_details = array();
                        $gallery_image_details['gallery_id'] = $is_add;
                        $gallery_image_details['image_id'] = $image_id;
                       
                        $check_gallery_image = $this->gallery_model->checkGalleryImagesData($gallery_image_details);
                      
                        if (empty($check_gallery_image)) 
                        {
                             $this->gallery_model->addGalleryImage($gallery_image_details);
                        }
                    }

                    $url = site_url('qm/site/'.$m_subdomain.'/cms/gallery');
                    echo json_encode(['status' => 201, 'msg' => lang('cms_gallery_msg_gallery_created'),'msg_type'=>get_alert_message_type(),'url' => $url]);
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

        $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/cms/add_gallery', $data);

    }



    function edit_gallery($m_subdomain,$gallery_id)
    {
        $get_gallery = $this->gallery_model->get_data('gallery','s',array('id'=> $gallery_id));
        $data['page_title'] = lang('cms_gallery_edit_title').' - '.(($get_gallery->gallery_title) ? lang($get_gallery->gallery_title) : '');
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        $data['site_folder'] = get_site_folder($site_details->id);
        $data['gallery_id'] = $gallery_id;
        $data['m_subdomain'] = $m_subdomain;
            if (!empty($_POST)) 
            {
                $this->form_validation->set_rules('gallery_title', lang('gallery_title'), 'required', array('required' => lang('cms_gallery_msg_title_required')));
                $this->form_validation->set_rules('image_id[]', lang('image'), 'required', array('required' => lang('cms_image_msg_title_required')));

                if ($this->form_validation->run() == true) 
                {
    
                    $gallery_details['gallery_title'] = $this->input->post('gallery_title');
                    $gallery_details['gallery_description'] = (!empty($this->input->post('gallery_description')) ? $this->input->post('gallery_description') :  '');


                    $is_updated = $this->gallery_model->updateGallery($gallery_id,$gallery_details);

                    if (!empty($is_updated)) 
                    {

                        $this->db->where('gallery_id',$gallery_id)->delete('gallery_images');
                        foreach ($_POST['image_id'] as $image_id => $image_value)
                        {
                        
                            $gallery_image_details = array();
                            $gallery_image_details['gallery_id'] = $gallery_id;
                            $gallery_image_details['image_id'] = $image_id;
                        
                            $check_gallery_image = $this->gallery_model->checkGalleryImagesData($gallery_image_details);
                        
                            if (empty($check_gallery_image)) 
                            {
                                $this->gallery_model->addGalleryImage($gallery_image_details);
                            }
                        }

                        $url = site_url('qm/site/'.$m_subdomain.'/cms/gallery');
                        echo json_encode(['status' => 201, 'msg' => lang('cms_gallery_msg_gallery_updated'),'msg_type'=>get_alert_message_type(),'url' => $url]);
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
           
            $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/cms/edit_gallery', $data);
    }


    /**
     * This function update gallery image details record.
     * 
     * 
     * @param integer $m_subdomain Use Condition for get site wise gallery image
     * @param integer $id Use Condition for get gallery image type
     * 
     * @author Pawan Patidar
     * @return id of updated gallery image details
    */

    function edit_image($m_subdomain,$gallery_id,$id) {

        $this->form_validation->set_rules('title', lang('title'), 'required', array('required' => lang('cms_images_msg_title_required')));
      
        if ($this->form_validation->run() == true)
        {
           
            $media_details['title'] = $this->input->post('title');
            $media_details['description'] = $this->input->post('description');
            $media_details['caption'] = $this->input->post('caption');

            $is_update = $this->gallery_model->updateImage($id,$media_details);

            if (!empty($is_update))
            {
            
                $url = site_url('qm/site/'.$m_subdomain.'/cms/gallery/view/'.$gallery_id);
                echo json_encode(['status' => 201, 'msg' => lang('cms_images_msg_img_data_updated'),'msg_type'=>get_alert_message_type(),'url' => $url]);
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

    function delete_image($m_subdomain,$gallery_id,$image_id) 
    {
        $check_gallery_image = $this->gallery_model->checkGalleryImagesData(array('gallery_id'=>$gallery_id,'image_id'=>$image_id));
       
        if (!empty($check_gallery_image)) {
           
            $delete_images = $this->db->where('id', $check_gallery_image->id)->delete('gallery_images');
         
            if (!empty($delete_images))
            {
                $url = site_url('qm/site/'.$m_subdomain.'/cms/gallery/view/'.$gallery_id);
                echo json_encode(['status' => 201, 'msg' =>  lang('media_delete_successfully'),'msg_type'=>get_alert_message_type(),'url' => $url]);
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


    function delete($m_subdomain,$gallery_id) 
    {
      
        $check_gallery = $this->gallery_model->get_data('gallery',array('id'=>$gallery_id));
    
        if (!empty($check_gallery)) {
           
            $delete_gallery = $this->db->where('id', $check_gallery->id)->delete('gallery');
            $this->db->where('gallery_id', $check_gallery->id)->delete('gallery_images');
         
            if (!empty($delete_gallery))
            {
                echo json_encode(['status' => 201, 'msg' =>  lang('gallery_delete_successfully'),'msg_type'=>get_alert_message_type(),'url' => $_SERVER['HTTP_REFERER']]);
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


    function add_gallery_image($m_subdomain) 
    {
      
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);

        $this->form_validation->set_rules('image_id[]', lang('image'), 'required', array('required' => lang('cms_gallery_msg_select_atleast_one_img')));
     
        if ($this->form_validation->run() == true)
        {
            $gallery_image_details = array();
            $this->db->where('gallery_id',$this->input->post('gallery_id'))->delete('gallery_images');
            foreach ($_POST['image_id'] as $image_id => $image_value)
            {
                $gallery_image_details['gallery_id'] = $this->input->post('gallery_id');
                $gallery_image_details['image_id'] = $image_id;
               
                $check_gallery_image = $this->gallery_model->checkGalleryImagesData($gallery_image_details);
             
                if (empty($check_gallery_image)) 
                {
                    $is_add = $this->gallery_model->addGalleryImage($gallery_image_details);
                }
            }
          
            if (!empty($is_add)) 
            {
                $url = site_url('qm/site/'.$m_subdomain.'/cms/gallery/view/'.$_POST['gallery_id']);
                echo json_encode(['status' => 201, 'msg' => lang('cms_gallery_msg_img_added'),'msg_type'=>get_alert_message_type(),'url' => $url]);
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

    /**
     * This function will display add To Gallery Model in Model
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'add_to_gallery_model'
    */ 

    function addToGalleryModel($m_subdomain)
    {  

        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['m_subdomain'] = $m_subdomain;
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        $data['gallery_list'] = $this->gallery_model->getGalleryList(array('site_id'=>$site_details->id,'m_sub_domain'=>$site_details->m_sub_domain))->result();
        $data['images_id'] = (!empty($_POST['image_id']) ? implode(',',$_POST['image_id'])  : '' );
        echo $this->load->view(ADMIN_THEME_PREFIX.$active_theme.'/cms/add_to_gallery_model', $data);
      
    }

        /**
     * This function will display edit To Gallery Model in Model
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'edit_gallery_model'
    */ 

    function editGalleryModel($m_subdomain)
    {  
      
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['m_subdomain'] = $m_subdomain;
        $data['gallery_id'] = $_POST['gallery_id'];
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        $data['site_folder'] = get_site_folder($site_details->id);
        $data['get_gallery'] = $this->gallery_model->get_data('gallery','s',array('id'=> $_POST['gallery_id']));
        $data['gallery_images_data'] = $this->gallery_model->listGalleryImages($_POST['gallery_id'])->result();
        echo $this->load->view(ADMIN_THEME_PREFIX.$active_theme.'/cms/edit_gallery_model', $data);
      
    }


    function add_new_gallery_image($m_subdomain) 
    {
     
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);

        $this->form_validation->set_rules('images_id[]', '', 'required', array('required' => lang('cms_gallery_msg_select_atleast_one_img')));
        $this->form_validation->set_rules('gallery_id', '', 'required', array('required' => lang('cms_gal_msg_req')));
     
        if ($this->form_validation->run() == true)
        {
            $gallery_image_details = array();
            
            $images_id = explode(',',$_POST['images_id']);
        

            foreach ($images_id as $image_id => $image_value)
            {
                $gallery_image_details['gallery_id'] = $this->input->post('gallery_id');
                $gallery_image_details['image_id'] = $image_value;
            
                $check_gallery_image = $this->gallery_model->checkGalleryImagesData($gallery_image_details);
             
                if (empty($check_gallery_image)) 
                {
                    $is_add = $this->gallery_model->addGalleryImage($gallery_image_details);
                }
                else
                {
                    $is_add = $check_gallery_image->id;
                }
            }
          
            if (!empty($is_add)) 
            {
                $url = site_url('qm/site/'.$m_subdomain.'/cms/gallery');
                echo json_encode(['status' => 201, 'msg' => lang('cms_gallery_msg_img_added'),'msg_type'=>get_alert_message_type(),'url' => $url]);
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




    function add_new_gallery($m_subdomain) 
    {
     
     
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);

        $this->form_validation->set_rules('images_id[]', '', 'required', array('required' => lang('cms_gallery_msg_select_atleast_one_img')));
        $this->form_validation->set_rules('gallery_title', '', 'required', array('required' => lang('cms_gallery_msg_title_required')));
     
        if ($this->form_validation->run() == true)
        {

       

            $gallery_details['gallery_title'] = $this->input->post('gallery_title');
            $gallery_details['gallery_description'] = (!empty($this->input->post('gallery_description')) ? $this->input->post('gallery_description') :  '');
            $gallery_details['site_id'] = $site_details->id;
            $gallery_details['m_sub_domain'] = (!empty($site_details->m_sub_domain) ? $site_details->m_sub_domain : NULL );
         
            $is_add = $this->gallery_model->addGallery($gallery_details);
       
            if (!empty($is_add)) 
            {
               
                    $gallery_image_details = array();
                    
                    $images_id = explode(',',$_POST['images_id']);
                
               
                    foreach ($images_id as $image_id => $image_value)
                    {
                        $gallery_image_details['gallery_id'] = $is_add;
                        $gallery_image_details['image_id'] = $image_value;
                    
                        $check_gallery_image = $this->gallery_model->checkGalleryImagesData($gallery_image_details);
                    
                        if (empty($check_gallery_image)) 
                        {
                            $this->gallery_model->addGalleryImage($gallery_image_details);
                        }
                    }

                $url = site_url('qm/site/'.$m_subdomain.'/cms/gallery');
                echo json_encode(['status' => 201, 'msg' => lang('cms_gallery_msg_img_added'),'msg_type'=>get_alert_message_type(),'url' => $url]);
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
