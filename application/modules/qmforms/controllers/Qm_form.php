<?php

(defined('BASEPATH')) OR exit('No direct script access allowed');

class Qm_form extends MY_Controller {

    function __construct() {
        parent::__construct();
        redirectStaffNotLogin();
        $this->load->database();
        $this->load->model('qmforms/qm_form_model');
        $this->load->helper('mgv_contact_form');
        mgv_ensure_contact_form_schema();

    }


    /**
     * Adding New qm form for the Application.
     *
     * @author Pawan Patidar
     * @return This will return all necessary data for view 'add_qm_form'
     *
     **/ 

    function add_qm_form($m_subdomain) 
    {
      
    
        $data['page_title'] = 'Add New Contact Form';
        $data['m_subdomain'] = $m_subdomain;
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        $data['edit_data'] = NULL;

        if (!empty($_POST))
        {
            $this->save_contact_form($m_subdomain, 0, $site_details);
        }

        $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/qmforms/edit_contact_form', $data);

    }


  
    /**
     * This function will display list of Qm Forms
     *
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'list_qm_form'
    */ 

    function list_qm_form($m_subdomain) 
    {

        $data['page_title'] = 'Contact Forms';
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['m_subdomain'] = $m_subdomain;
    
            $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
            $data['search_value'] = !empty($_POST['search_value']) ? $_POST['search_value'] : '';
            $search_value = !empty($_POST['search_value']) ? $_POST['search_value'] : '';
            $total_count = $this->qm_form_model->qmFormList(array('site_id'=>$site_details->id,'m_sub_domain'=>$site_details->m_sub_domain),$search_value)->num_rows();
            $pagination_url = site_url('qm/site/'.$m_subdomain.'/qmforms');
            $pagination_link = pagination_link($pagination_url,$total_count,10,6);
            $data['pagenum'] = $page = $pagination_link['page'];
            $per_page = $pagination_link['per_page'];
            $data["links"] = $pagination_link['links'];
            $data["qm_forms_data"]  = $this->qm_form_model->qmFormList(array('site_id'=>$site_details->id,'m_sub_domain'=>$site_details->m_sub_domain),$search_value,$per_page, $page)->result();
            $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/qmforms/list_qm_form', $data);
      
    }

    function redirect_legacy_form_elements($m_subdomain, $form_id)
    {
        redirect(mgv_contact_form_admin_url($m_subdomain, 'form/edit/'.$form_id));
    }


    /**
     * Updating New qm form for the Application.
     *
     * @author Pawan Patidar
     * @return This will return all necessary data for view 'edit_qm_form'
     *
     **/ 

    function edit_qm_form($m_subdomain,$id) 
    {
        $data['page_title'] = 'Edit Contact Form';
        $data['id'] = $id;
        $data['m_subdomain'] = $m_subdomain;
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        $data['edit_data'] = $this->qm_form_model->getQmForm($id);

        if (!empty($_POST))
        {
            $this->save_contact_form($m_subdomain, $id, $site_details);
        }

        $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/qmforms/edit_contact_form', $data);
    }

    function save_contact_form($m_subdomain, $id, $site_details)
    {
        $title = trim((string) $this->input->post('title'));
        if ($title === '')
        {
            $title = 'Contact Form';
        }

        $messages = $this->input->post('messages');
        if (!is_array($messages))
        {
            $messages = mgv_contact_form_default_messages();
        }

        $form_data = array(
            'title' => $title,
            'description' => '',
            'form_template' => (string) $this->input->post('form_template'),
            'email_id' => (string) $this->input->post('email_id'),
            'mail_from' => (string) $this->input->post('mail_from'),
            'email_subject' => (string) $this->input->post('email_subject'),
            'cc_email' => (string) $this->input->post('cc_email'),
            'bcc_email' => (string) $this->input->post('bcc_email'),
            'email_body' => (string) $this->input->post('email_body'),
            'messages' => json_encode($messages),
            'additional_settings' => (string) $this->input->post('additional_settings'),
            'site_id' => !empty($site_details->id) ? $site_details->id : 0,
            'm_sub_domain' => !empty($site_details->m_sub_domain) ? $site_details->m_sub_domain : NULL,
            'updated_at' => date('Y-m-d H:i:s'),
        );

        if (empty($id))
        {
            $id = $this->qm_form_model->addQmForm($form_data);
            if (!empty($id))
            {
                $this->qm_form_model->updateQmForm(array('form_code' => 'QM_FORM_'.$id), $id);
            }
        }
        else
        {
            $this->qm_form_model->updateQmForm($form_data, $id);
        }

        redirect(mgv_contact_form_admin_url($m_subdomain, 'form/edit/'.$id));
    }

    function list_submissions($m_subdomain)
    {
        $data['page_title'] = 'Contact Form Submissions';
        $data['m_subdomain'] = $m_subdomain;
        $data['site_details'] = get_site_details_by_msubdomain($m_subdomain);
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['submissions'] = $this->db->order_by('id', 'DESC')->get('contact_form_submissions')->result();
        $data['form_titles'] = array();
        foreach ($this->db->get('qm_forms')->result() as $form)
        {
            $data['form_titles'][$form->id] = $form->title;
        }
        $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/qmforms/list_submissions', $data);
    }


    /**
     * Submit qm form element action Data for the Application.
     *
     * @author Pawan Patidar
     * @return This method will always return 1.
     *
     **/ 


    function check_unique_field($form_type_key,$field_name) 
    {

     
        if(!empty($getQmForm->form_type_key) && ($getQmForm->form_type_key == 'LEAD_FORM'))
        {
            
            $check_data = array('field_name' => $field_name,'value' => $_POST['value'],'table'=>'leads' );

        }
        else if(!empty($getQmForm->form_type_key) && ($getQmForm->form_type_key == 'SUPPORT_TICKET_FORM'))
        {
          
            $check_data = array('field_name' => $field_name,'value' => $_POST['value'],'table'=>'tickets' );

        }
        else if(!empty($getQmForm->form_type_key) && ($getQmForm->form_type_key == 'USER_REGISTRATION'))
        {
           
            $check_data = array('field_name' => $field_name,'value' => $_POST['value'],'table'=>'users' );
        }
        else
        {
            $check_data = array('field_name' => $field_name,'value' => $_POST['value'],'table'=>'users' );
        }

        $check_unique_field_data =  $this->qm_form_model->checkQmFormElementUnique($check_data);

        if (empty($check_unique_field_data)) 
        {
            echo json_encode(['status' => 201]);
            exit();
        }
        else
        {
            echo json_encode(['status' => 401]);
            exit();
        }

    }


    /**
     * Submit qm form Data for the Application.
     *
     * @author Pawan Patidar
     * @return This method will always return 1.
     *
     **/ 

     function submit_qm_form() 
     {
        $this->load->helper('email');
        if(!empty($_POST))
        {  

            if (!empty($_POST['captcha_value'])) {
                $oldCaptcha = $this->session->userdata('captcha');
                if($oldCaptcha != $_POST['captcha_value']){
                    echo json_encode(['status' => 402, 'msg' => lang('users_auth_msg_invalid_captcha'), 'msg_type'=>get_alert_message_type()]); 
                    exit();
                }
            }else{
                echo json_encode(['status' => 402, 'msg' => lang('users_auth_msg_invalid_captcha'), 'msg_type'=>get_alert_message_type()]); 
                exit(); 
            }

            unset($_POST['captcha_value']);
            $validation = '';
            foreach ($_POST as $element_id => $element_value) 
            {
                $checkQmFormElement = $this->qm_form_model->checkQmFormElementRequired($element_id);
                
                if (!empty($checkQmFormElement)) 
                {
                   if (empty($element_value[1])) 
                   {
                        $validation = $element_value[0];
                   }
                }
            }

            if (empty($validation)) 
            {
                $getQmForm = $this->qm_form_model->getQmForm($_POST['form_id']);
               
                if (!empty($_POST)) 
                {
                   
                    $email_subject = (!empty($getQmForm->email_subject) ? $getQmForm->email_subject : '' );
                    $email_body = (!empty($getQmForm->email_body) ? $getQmForm->email_body : '' );
                  
                    foreach ($_POST as $element_id => $element_value) 
                    {
                   
                        $this->load->model('qmforms/qm_form_element_model');
                        $getQmFormElement = $this->qm_form_element_model->getQmFormElement($element_id);
                        
                        if (!empty($getQmFormElement->element_key)) 
                        {
                            $QmForm_element_key = '{'.$getQmFormElement->element_key.'}';
                            $email_body = str_replace($QmForm_element_key,(!empty($element_value[1]) ? $element_value[1] : '' ),$email_body);
                            $email_subject = str_replace($QmForm_element_key,(!empty($element_value[1]) ? $element_value[1] : '' ),$email_subject);

                        }        
                    }   
                }
                
                $is_add = email_sender('default',array('email_id' =>$getQmForm->email_id,'cc_email' =>$getQmForm->cc_email,'bcc_email' =>$getQmForm->bcc_email,'email_subject' =>$email_subject,'email_body' => $email_body));
              
                if (!empty($is_add)) 
                {

                    $thankyou_page_menu = (str_replace('{$base_url}/',base_url(),$getQmForm->thankyou_page));
                    $thankyou_page_menu = (str_replace('{$lang}',get_lang(),$thankyou_page_menu));
                    $thankyou_page_menu = mgv_rewrite_menu_href($thankyou_page_menu);
                    $thankyou_page_url = (!empty($getQmForm->thankyou_page) ? $thankyou_page_menu : site_url('qm/thankyou'));
                    
                    echo json_encode(['status' => 201,'url' => $thankyou_page_url]);
                    exit();
                }
                else
                {
                    $error_page_menu = (str_replace('{$base_url}/',base_url(),$getQmForm->error_page));
                    $error_page_menu = (str_replace('{$lang}',get_lang(),$error_page_menu));
                    $error_page_menu = mgv_rewrite_menu_href($error_page_menu);
                    $error_page_url =  (!empty($getQmForm->error_page) ? $error_page_menu : site_url('qm/erroe'));
                    echo json_encode(['status' => 401,'url' => $error_page_url]);  
                    exit();
                }

            }
            else
            {
                echo json_encode(['status' => 400,'qm_form_message' => $validation.' Is  Required']);  
                exit();
            }
        } 
    }


    function qm_form_error_page(){
        $page_data ='';

        $blog_list_page = $this->setting_model->get_setting('BLOG_LIST_PAGE');
        $blog_single_page = $this->setting_model->get_setting('BLOG_SINGLE_PAGE');
        $product_list_page = $this->setting_model->get_setting('PRODUCT_LIST_PAGE');
        $product_single_page = $this->setting_model->get_setting('PRODUCT_SINGLE_PAGE');
        $home_page = $this->setting_model->get_setting('HOME_PAGE');
        $service_list_page = $this->setting_model->get_setting('SERVICE_LIST_PAGE');
        $service_single_page = $this->setting_model->get_setting('SERVICE_SINGLE_PAGE');
        $get_pages_data = $this->qm_form_model->getPagesData()->result();
        $url_suffix=$this->config->item('url_suffix');
   
        $page_data .='<div class="form-group row">
                            <label class="col-sm-3 col-form-label">error_page <span class="text-danger">*</span></label>
                            <div class="col-sm-9">';

        $page_data=" <select class='form-control' name='error_page' required>";
                        foreach ($get_pages_data as $get_page_data) { 

                            if (!empty($home_page) && ($home_page == $get_page_data->slug)) {
                                $link = '{$base_url}/{$lang}'.$url_suffix;
                                $page_data .=	"<option value=".$link." ".((!empty($_GET['link']) && $_GET['link'] == $link) ? 'selected' : '')."> ".$get_page_data->title." </option>"; 	

                            }else if(!empty($blog_list_page) && ($blog_list_page == $get_page_data->slug)){
                                $link = '{$base_url}/{$lang}/blogs'.$url_suffix;
                                $page_data .=	"<option value=".$link." ".((!empty($_GET['link']) && $_GET['link'] == $link) ? 'selected' : '')."> ".$get_page_data->title." </option>"; 	

                            }else if(!empty($blog_single_page) && ($blog_single_page == $get_page_data->slug)){
                              
                            }else if(!empty($product_list_page) && ($product_list_page == $get_page_data->slug)){
                                $link ='{$base_url}/{$lang}/products'.$url_suffix;
                                $page_data .=	"<option value=".$link." ".((!empty($_GET['link']) && $_GET['link'] == $link) ? 'selected' : '')."> ".$get_page_data->title." </option>"; 	

                            }else if(!empty($product_single_page) && ($product_single_page == $get_page_data->slug)){
                            }else if(!empty($service_list_page) && ($service_list_page == $get_page_data->slug)){
                                $link = '{$base_url}/{$lang}/services'.$url_suffix;
                                $page_data .=	"<option value=".$link." ".((!empty($_GET['link']) && $_GET['link'] == $link) ? 'selected' : '')."> ".$get_page_data->title." </option>"; 	
                            
                            }else if(!empty($service_single_page) && ($service_single_page == $get_page_data->slug)){ 
                            }else{
                                $link = mgv_menu_permalink_token($get_page_data);
                                $page_data .=	"<option value=".$link." ".((!empty($_GET['link']) && $_GET['link'] == $link) ? 'selected' : '')."> ".$get_page_data->title." </option>"; 	

                            } 
                        } 
        $page_data .=		"</select>";

        $page_data .= '</div></div>';
        echo json_encode(['html' => $page_data]);
        exit();
    }

    function refresh_captcha()
    {
        $this->load->helper('captcha');
        $captcha = create_captcha(array(
                'img_path'      => 'captcha/',
                'img_url'       => base_url('/captcha/'),
                'font_path'     => 'captcha/fonts/captcha.ttf',
                'img_width'     => 300,
                'img_height'    => 64,
                'expiration'    => 600, //5 min
                'word_length'   => 4,
                'font_size'     => 16,
                'img_id'        => 'captcha_image_id',
                'pool'          => '0123456789abcdefghijklmnopqrstuvwxyz',
                'colors'        => array(
                        'background' => array(255, 255, 255),
                        'border' => array(228, 229, 231),
                        'text' => array(49, 141, 1),
                        'grid' => array(240, 240, 240)
                )
            ));

            $data['captcha_word'] = $captcha['word'];
            $this->session->set_userdata('captcha', $captcha['word']); 
            echo $captcha['image'];
            die();      
    }

    
    /**
     * This function will display model of qm Form
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'qm_form_detail_model'
    */ 

    function qmForm_details_model($qm_form_id){
        $form = $this->qm_form_model->getQmForm($qm_form_id);
        $m_subdomain = !empty($form->m_sub_domain) ? $form->m_sub_domain : '';
        redirect(mgv_contact_form_admin_url($m_subdomain, 'form/edit/'.$qm_form_id));
   }


   /**
     * This function will Copy qm Form 
     *
     * @author  Pawan Patidar
     * @return This will return true false
    */ 

    function copy_qmForm_details($qm_form_id){
    
        

        $data['qm_form_id'] = $qm_form_id;
        $qm_form_data = $this->qm_form_model->getQmForm($qm_form_id);  

        if(!empty($_POST))
        {   

            $this->form_validation->set_rules('title', lang('title'), 'required', array('required' => 'qmforms_msg_title_required'));
        
            if ($this->form_validation->run() == true) 
            {
              
                $qm_form_details['title'] = $this->input->post('title');
                $qm_form_details['description'] = (!empty($this->input->post('description')) ? $this->input->post('description') : '' );
                $qm_form_details['submit_button_title'] = (!empty($qm_form_data->submit_button_title) ? $qm_form_data->submit_button_title : '' );
                $qm_form_details['form_class'] = (!empty($qm_form_data->form_class) ? $qm_form_data->form_class : '' );
                $qm_form_details['form_html_before_elements'] = (!empty($qm_form_data->form_html_before_elements) ? $qm_form_data->form_html_before_elements : '' );
                $qm_form_details['form_html_after_elements'] = (!empty($qm_form_data->form_html_after_elements) ? $qm_form_data->form_html_after_elements : '' );
                $qm_form_details['submit_button_class'] = (!empty($qm_form_data->submit_button_class) ? $qm_form_data->submit_button_class : '' );
                $qm_form_details['submit_button_pre_html'] = (!empty($qm_form_data->submit_button_pre_html) ? $qm_form_data->submit_button_pre_html : '' );
                $qm_form_details['submit_button_post_html'] = (!empty($qm_form_data->submit_button_post_html) ? $qm_form_data->submit_button_post_html : '' );
                $qm_form_details['thankyou_page'] = (!empty($qm_form_data->thankyou_page) ? $qm_form_data->thankyou_page : '' );
                $qm_form_details['error_page'] = (!empty($qm_form_data->error_page) ? $qm_form_data->error_page : '' );
                $qm_form_details['site_id'] = (!empty($qm_form_data->site_id) ? $qm_form_data->site_id : '0' );
                $qm_form_details['m_sub_domain'] = (!empty($qm_form_data->m_sub_domain) ? $qm_form_data->m_sub_domain : null );

                $is_add = $this->qm_form_model->addQmForm($qm_form_details);
      
                if (!empty($is_add)) 
                {
                    $edit_qm_form_details['form_code'] = 'QM_FORM_'.$is_add;
                    $this->qm_form_model->updateQmForm($edit_qm_form_details,$is_add);       
                   
                    $getQmFormsElement =  $this->qm_form_model->getQmFormsElement($qm_form_id);    
                    
                    foreach ($getQmFormsElement as $getQmFormElement) {

                          
                        $qm_form_element_details['form_id'] = $is_add;
                        $qm_form_element_details['element_title'] = (!empty($getQmFormElement->element_title) ? $getQmFormElement->element_title : '' );
                        $qm_form_element_details['element_title_class'] = (!empty($getQmFormElement->element_title_class) ? $getQmFormElement->element_title_class : '' );
                        $qm_form_element_details['element_title_pre_html'] = (!empty($getQmFormElement->element_title_pre_html) ? $getQmFormElement->element_title_pre_html : '' );
                        $qm_form_element_details['element_title_hide'] = (!empty($getQmFormElement->element_title_hide) ? $getQmFormElement->element_title_hide : '0' );
                        $qm_form_element_details['element_type'] = (!empty($getQmFormElement->element_type) ? $getQmFormElement->element_type : '' );
                        $qm_form_element_details['element_option'] = (!empty($getQmFormElement->element_option) ? $getQmFormElement->element_option : '' );
                        $qm_form_element_details['element_class'] = (!empty($getQmFormElement->element_class) ? $getQmFormElement->element_class : '' );
                        $qm_form_element_details['element_pre_html'] = (!empty($getQmFormElement->element_pre_html) ? $getQmFormElement->element_pre_html : '' );
                        $qm_form_element_details['element_post_html'] = (!empty($getQmFormElement->element_post_html) ? $getQmFormElement->element_post_html : '' );
                        $qm_form_element_details['is_required'] = (!empty($getQmFormElement->is_required) ? $getQmFormElement->is_required : '0' );
                        $qm_form_element_details['element_order'] = (!empty($getQmFormElement->element_order) ? $getQmFormElement->element_order : '0' );
                      
                        $is_add_qm_form_element = $this->qm_form_model->addQmformsElement($qm_form_element_details);
                    
                    }
                
                 
                    $url = site_url('qm/site/'.get_m_subdomain($qm_form_data->site_id).'/qmforms');
                    echo json_encode(['status' => 201, 'msg' => lang('qmforms_msg_form_duplicated'),'msg_type'=>get_alert_message_type(),'url' => $url]);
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

   }


    /**
     * Submit qm form element action Data for the Application.
     *
     * @author Pawan Patidar
     * @return This method will always return 1.
     *
     **/ 

    function get_qm_form_style_data($form_style_id='') 
    {
    $QmFormStyle = array();
    if (!empty($form_style_id)) {

        $QmFormStyle = $this->qm_form_model->getQmFormStyle($form_style_id);
    }
    echo json_encode($QmFormStyle);
    exit();
    
    }



    
}
