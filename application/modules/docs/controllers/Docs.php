<?php

(defined('BASEPATH')) OR exit('No direct script access allowed');

class Docs extends MY_Controller {

    function __construct() {
        parent::__construct();
        redirectStaffNotLogin();
        date_default_timezone_set('Asia/Kolkata');
        $this->load->database();
        $this->load->model('docs/docs_model');
    }

    
    /**
     * This function will display list docs
     *
     * @param integer $m_subdomain Use Condition for get site wise docs 
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'list_docs'
    */ 

    public function list_docs($m_subdomain, $page = NULL)
    {
        $url = site_url('qm/site/'.$m_subdomain.'/cms/media');
        if (!empty($page) && ctype_digit((string) $page)) {
            $url .= '/'.$page;
        }
        $query = $_GET;
        $query['type'] = 'document';
        redirect($url.'?'.http_build_query($query));
    }

    /**
     * This function delete docs record.
     *
     * @param integer $m_subdomain m_subdomain contain id of Menu item which will be delete.
     * @param integer $id id contain  Menu item  of Menu item which will be delete.
     * 
     * @author Pawan Patidar
     * @return true and false of delete  Menu item 
    */

    function delete_docs($m_subdomain,$doc_id) {
     
        $docs_details= $this->db->select('*')->from('docs')->where('id', $doc_id)->get()->row();

        if ($docs_details->id == $doc_id) {
           $is_delete = $this->db->where('id', $doc_id)->delete('docs');
        }    

        if (!empty($is_delete)) {

            echo json_encode(['status' => 201, 'msg' =>  lang('doc_delete_successfully'),'msg_type'=>get_alert_message_type(),'url' => $_SERVER['HTTP_REFERER']]);
            exit();

        }else{
             echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
            exit();
        }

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

    function edit($m_subdomain,$id) {

        $this->form_validation->set_rules('document_name', lang('document_name'), 'required', array('required' => lang('cms_docs_msg_title_required')));
      
        if ($this->form_validation->run() == true)
        {
           
            $document_details['document_name'] = $this->input->post('document_name');
      

            $is_update = $this->docs_model->update_data('docs',$id,$document_details);

            if (!empty($is_update))
            {
            
                $url = site_url('qm/site/'.$m_subdomain.'/cms/media?type=document');
                echo json_encode(['status' => 201, 'msg' => lang('cms_docs_msg_doc_updated'),'msg_type'=>get_alert_message_type(),'url' => $url]);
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
     *  This function will Add of image
     *
     * @param integer $m_subdomain  Use Condition for site wise image 
     *
     * @author  Pawan Patidar
     * @return This will return Add and Update image
    */ 


    function add_doc($m_subdomain)
    {
        
        $data['page_title'] = lang('cms_docs_add_title');
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['m_subdomain'] = $m_subdomain;
        $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/docs/upload_doc', $data);
    }


    /**
     *  This function will upload of doc
     *
     * @param integer $m_subdomain  Use Condition for site wise doc 
     *
     * @author  Pawan Patidar
     * @return This will return upload doc
    */ 

    function upload($m_subdomain) 
    {
     
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['m_subdomain'] = $m_subdomain;

            if(!empty($_FILES))
            {   
             
                $site_data = get_site_details_by_msubdomain($m_subdomain);
                $document_file_name = pathinfo($_FILES["file"]["name"]);
                $extension = $document_file_name['extension'];
                $id = $this->session->userdata('id');
                create_images_docs_directories($site_data->id);
                $site_folder = get_site_folder($site_data->id);
         
                $file_name = (!empty($site_data->m_sub_domain) ? $site_data->m_sub_domain : DEFAULT_QM_SUBDOMAIN).'-'.$id.rand().date('dmYhis').rand().time();
       
                $file_destination_path = UPLOAD_DIR.$site_folder.'/docs'.'/'.date('Y').'/'.date('m').'/'.date('d').'/';
           
                $upload_config = array('upload_path'    => $file_destination_path,
                                        'allowed_types' => 'gif|mp3|pdf|doc|xlsx|jpg|png|jpeg|webp|pptx',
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
                 
                    $is_add = $this->docs_model->add_data('docs',array(
                        'document_name' => $image_data['file_name'],
                        'document_type' => $extension,
                        'upload_path'   => $file_destination_path.$image_data['file_name']
                       
                    ));

                    echo $is_add;
                    die();
                    
                }

                if ( ! headers_sent())
                {
                    http_response_code(400);
                    header('Content-Type: application/json; charset=UTF-8');
                }
                echo json_encode(array('error' => trim(strip_tags($this->upload->display_errors('', '')))));
                die();
                  
            }
        
    }



    /**
     * This function will display model of page docs library
     *
     * @param integer $doc_type Use Condition for get site wise docs library 
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'doc_page_library_model'
    */ 

    function docs_page_library_model($doc_type,$site_id,$field_id){
        $site_id = mgv_resolve_library_site_id($site_id);
        $default_site = get_site_data_by_site_id($site_id);
        $data['site_folder'] = get_site_folder($default_site->id);
        $data['front_site_id'] = $site_id;
        $data['front_doc_type'] = $doc_type;
        $data['doc_type'] = explode('-',$doc_type)[0];
        $data['doc_hidden_id'] = $field_id;
        $data['site_details'] = $default_site;
        $data['m_subdomain'] = mgv_media_site_subdomain($default_site);
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        echo $this->load->view(ADMIN_THEME_PREFIX.$active_theme.'/docs/doc_page_library_model', $data);
    }


                
    /**
     * This function will display model of doc library
     *
     * @param integer $doc_type Use Condition for get site wise doc library 
     * @param integer $site_id Use Condition for get site wise site id 
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'doc_library_model'
    */ 

    function doc_load_library_model($doc_type,$site_id='')
    {
        $limit = mgv_media_page_limit($this->input->post('limit'));
        $start = mgv_media_page_start($this->input->post('start'));
        $search = trim((string) $this->input->post('search'));
        $docs_library = $this->docs_model->docs_library_page($search, $limit, $start)->result();

        $docs_html = '';
        if (!empty($docs_library))
        {
            foreach ($docs_library as $doc_library)
            {
                $docs_html .= mgv_render_doc_attachment($doc_library);
            }
        }

        $count = is_array($docs_library) ? count($docs_library) : 0;
        header('Content-Type: application/json');
        echo json_encode(array(
            'html' => $docs_html,
            'count' => $count,
            'has_more' => ($count >= $limit),
            'start' => $start,
            'limit' => $limit
        ));
        die();
    }

    /**
     * This function will display of preview doc
     *
     * @param integer $doc_type Use Condition for get site wise doc library 
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'doc_page_library_model'
    */ 

    function preview_doc_file($doc_type,$site_folder){
        $hidden_doc_id = (!empty(explode('-',$doc_type)[1]) ? explode('-',$doc_type)[1] : '' );
        $doc_type = explode('-',$doc_type)[0];
        $docs_id = explode(",",$_POST['doc_id']);
       
        $doc_html = '';
        $doc_html .= '<div id="aniimated-thumbnials" class="list-unstyled row clearfix">';
        foreach ($docs_id  as $doc_id) {
            if (!empty($doc_id)) {
                $docs_details = $this->docs_model->preview_doc($doc_id);

               
                $url = "'".$doc_type.(!empty($hidden_doc_id) ?  "-".$hidden_doc_id : '' )."'".",".$doc_id.(!empty($hidden_doc_id) ?  ",'".$hidden_doc_id."'" : ",''" ).(!empty($site_folder) ?  ",'".$site_folder."'" : '' ) ;
                $doc_html .=  '<div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">';
                $doc_html .=  '<a href="'.getDocPathByDocId($docs_details->id,get_site_folder()).'"><img src="'.base_url('assets/admin/global/img/default-docs.webp').'"></a>';
                $doc_html .=  '<button type="button" onclick="delete_preview_doc('.$url.');" class="btn btn-icon btn-primary"><i class="fas fa-prescription-bottle" ></i></button></div>';
            }
        }
        $doc_html .= '</div>';
        echo $doc_html;
        die();
    }

}
