<?php

(defined('BASEPATH')) OR exit('No direct script access allowed');

class Content extends MY_Controller {

    function __construct() {
        parent::__construct();
        redirectStaffNotLogin();
        $this->load->database();
        $this->load->model('cms/content_model');
        if (function_exists('mgv_ensure_page_parent_schema'))
        {
            mgv_ensure_page_parent_schema();
        }
    }

    /**
     *  This function will Add of Content
     *
     * @param integer $site_id  Use Condition for site wise Content 
     *
     * @author  Pawan Patidar
     * @return This will return Add and Update Content
    */ 

    function add($m_subdomain,$module_key,$content_type_key) 
    {
        if (mgv_ecommerce_content_type($content_type_key))
        {
            redirect(site_url('qm/site/'.$m_subdomain.'/cms/pages'));
        }

        $data['m_subdomain'] = $m_subdomain;
        $data['module_key'] = $module_key;
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        $data['content_type_data'] = $content_type_data = $this->content_model->getContentTypedata($content_type_key,$site_details->id);
        $data['page_title'] = lang('qmcore_add_new').' '.lang($content_type_data->content_type);
        $checkContentTypeKey = $this->content_model->checkContentTypeKeyExist(array('content_type_key'=>$content_type_key),$site_details->id);

        if (!empty($checkContentTypeKey)) 
        {
            $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
            $is_allow = is_action_allow('p_add_new_content','CMS');
            if(!empty($is_allow) && $is_allow == 1)
            {
                // if(!empty($site_details->language))
                // {
                    $data['content_type_key'] = $content_type_key;
                    $data['url_suffix']=$this->config->item('url_suffix');
                    $data['taxonomy_data'] = $this->content_model->taxonomyList($content_type_key);
                    $data['footer_content_data'] = $this->content_model->getContentWidthContentTypedata($site_details->id,'FOOTER');
                    $data['header_content_data'] = $this->content_model->getContentWidthContentTypedata($site_details->id,'HEADER');
                    $data['left_content_data'] = $this->content_model->getContentWidthContentTypedata($site_details->id,'LEFT_SIDEBAR');
                    $data['right_content_data'] = $this->content_model->getContentWidthContentTypedata($site_details->id,'RIGHT_SIDEBAR');
                    $data['parent_pages'] = (strtoupper($content_type_key) === 'PAGES' && function_exists('mgv_page_parent_choices')) ? mgv_page_parent_choices($site_details->id) : array();
                    $selected_language = (!empty($this->uri->segment(1)) ? $this->uri->segment(1)  : 'inter');
                    if(!empty($_POST))
                    {       
                    
                        $this->form_validation->set_rules('title', lang('title'), 'required', array('required' => lang('cms_content_msg_title_required')));
                       
                            if ($this->form_validation->run() == true) 
                            {   
                                if (!empty($content_type_data->allow_slug)) 
                                {
                                 
                                    if (!empty($_POST['slug'])) 
                                    {
                                
                                        $check = $this->content_model->checkContentSlugExist(array('slug' => $_POST['slug']));
                                    
                                        if(!empty($check))
                                        {
                                            echo json_encode(['status' => 400, 'msg' => lang('cms_content_msg_slug_already_used'), 'msg_type'=>get_alert_message_type()]);  
                                            exit();
                                        }
                                    }
                                    $content_details['slug'] = (!empty($this->input->post('slug')) ? $this->input->post('slug') : NULL );
                                }

                                $footer_default_content_data = $this->content_model->getDefaultContentdata($site_details->id,'FOOTER');
                                $header_default_content_data = $this->content_model->getDefaultContentdata($site_details->id,'HEADER');
                                $title_column = 'title_'.$selected_language; 
                                $content_details[$title_column] = $this->input->post('title');
                                $content_details['content_type_key'] = strtoupper($content_type_key);
                                $content_details['site_id'] = $site_details->id;
                                $content_details['m_sub_domain'] = $site_details->m_sub_domain;
                                $content_details['status'] = (!empty($this->input->post('status')) ? $this->input->post('status') : 0 );
                                $content_details['created_at'] = $this->input->post('created_at');
                                $content_details['header_id'] = (!empty($header_default_content_data->id) ? $header_default_content_data->id : NULL );
                                $content_details['footer_id'] = (!empty($footer_default_content_data->id) ? $footer_default_content_data->id : NULL );
                                $content_details['content_order'] = (!empty($this->input->post('content_order')) ? (int) $this->input->post('content_order') : 0 );
                                if (strtoupper($content_type_key) === 'PAGES' && $this->db->field_exists('parent_id', 'content'))
                                {
                                    $content_details['parent_id'] = function_exists('mgv_sanitize_page_parent') ? mgv_sanitize_page_parent(0, $this->input->post('parent_id'), $site_details->id) : (int) $this->input->post('parent_id');
                                    if (!empty($this->input->post('homepage')))
                                    {
                                        $content_details['parent_id'] = 0;
                                    }
                                }

                                if (!empty($_POST['header_id'])) 
                                {
                                    $content_details['header_id'] = $this->input->post('header_id');
                    
                                }
                                if (!empty($_POST['footer_id'])) 
                                {
                                    $content_details['footer_id'] = $this->input->post('footer_id');
                                }
                                if (!empty($_POST['homepage'])) 
                                {
                                    $this->content_model->resetActiveHomePageSettingdata($site_details->id);
                                    $content_details['homepage'] = $this->input->post('homepage');
                                }
                                if (!empty($_POST['image_id'])) 
                                {
                                    $content_details['featured_img'] = $this->input->post('image_id');
                    
                                }
                                if (empty($content_type_data->allow_meta_fields)) 
                                {
                                    $content_details['sitemap_index'] = 0;
                                }
                                $content_details['display_featured_img'] = (!empty($this->input->post('display_featured_img')) ? $this->input->post('display_featured_img') : '0' );
                                if (!empty($_POST['display_description_on_single_content'])) 
                                {
                                    $content_details['display_description_on_single_content'] = (!empty($this->input->post('display_description_on_single_content')) ? $this->input->post('display_description_on_single_content') : '0' );
                                }

                                if (!empty($_POST['display_title_on_single_content'])) 
                                {
                                    $content_details['display_title_on_single_content'] = (!empty($this->input->post('display_title_on_single_content')) ? $this->input->post('display_title_on_single_content') : '0' );
                                }
                                $content_details['created_by'] = $this->session->userdata('id');
                                $content_details['updated_by'] = $this->session->userdata('id');

                                $is_add = $this->content_model->addContent($content_details);  

                                if (!empty($is_add)) 
                                {

                                    if (!empty($_POST['taxonomy_data'])) {
                                    
                                        foreach ($_POST['taxonomy_data'] as $content_type => $taxonomy_data) {
                                            $taxonomy_content_data['content_id'] = $is_add;
                                            $taxonomy_content_data['content_type_key'] = strtoupper($content_type);
                                            if (!empty($taxonomy_data)) 
                                            {
                                                foreach ($taxonomy_data as $taxonomy_key => $taxonomy_list) 
                                                {
                                                    $taxonomy_content_data['taxonomy_key'] = $taxonomy_key;
                                                    foreach ($taxonomy_list as $taxonomy_list_id => $taxonomy) {
                                                        $taxonomy_content_data['taxonomy_list_id'] = $taxonomy_list_id;
                                                        $this->content_model->addContentTaxonomyList($taxonomy_content_data);  
                                                    }
                                                }
                                            }
                                        
                                        }
                                    
                                    }

                                    $url = site_url('qm/site/'.$m_subdomain.'/cms/'.strtolower($content_type_key).'/manage/'.$is_add);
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
                                foreach ($error_arr as $key => $msg) 
                                {
                                    echo json_encode(['status' => 400, 'msg' => $msg, 'msg_type'=>get_alert_message_type()]);
                                    exit();
                                    break;
                                }
                            } 

                    }
                    
                    $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/cms/add_content', $data);
                // }
                // else
                // {
                //     $data['page_title'] = lang('p_add_new_content_dt');
                //     $data['page_description'] = lang('p_add_new_content_dd');
                //     $data['msg_title'] = lang('cms_msg_update_language_in_site_settings');
                //     $data['msg_desc'] = lang('cms_msg_update_language_in_site_settings_desc');
                //     $data['msg_action_link_title'] = lang('qmcore_update');
                //     $data['msg_action_link'] = site_url('qm/site/'.$m_subdomain.'/setting/languages');
                //     $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/error_permission', $data);
                // }

            }
            else
            {
                $data['page_title'] = lang('p_add_new_content_dt');
                $data['page_description'] = lang('p_add_new_content_dd');
                $data['msg_title'] = lang('qmcore_msg_permission_denied');
                $data['msg_desc'] = lang('qmcore_msg_permission_denied_desc');
                $data['msg_action_link_title'] = '';
                $data['msg_action_link'] = '';
                $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/error_permission', $data);
            }
        }
        else
        {
          redirect(site_url('qm/site/'.$m_subdomain.'/cms/PAGES'));
        }
    }



    /**
     *  This function will Duplicate of Content
     *
     * @param integer $m_subdomain  Use Condition for site wise Content 
     * @param integer $content_id  Use Condition for Content 
     *
     * @author  Pawan Patidar
     * @return This will return Add and Update Content
    */ 

    function add_duplicate_content($selected_language,$m_subdomain,$content_id) 
    {
        if(!empty($_POST))
        {   
            $content_data = $this->content_model->getContentdata($content_id);
         
            $this->form_validation->set_rules('title', '', 'required', array('required' => lang('cms_content_msg_title_required')));
            if(strtolower($content_data->content_type_key) != 'footer' && strtolower($content_data->content_type_key) != 'header' && strtolower($content_data->content_type_key) != 'left_sidebar' && strtolower($content_data->content_type_key) != 'right_sidebar')
            {
            $this->form_validation->set_rules('slug', '', 'required', array('required' => lang('cms_content_msg_slug_required')));
            }
            if ($this->form_validation->run() == true) 
            {   
                $site_details = get_site_details_by_msubdomain($m_subdomain);
                $content_array_data = $this->content_model->getContentArraydata($content_id);

    
                $title = $this->input->post('title');

                if(strtolower($content_data->content_type_key) != 'footer' && strtolower($content_data->content_type_key) != 'header' && strtolower($content_data->content_type_key) != 'left_sidebar' && strtolower($content_data->content_type_key) != 'right_sidebar')
                {
                    if (!empty($_POST['slug'])) 
                    {
                
                        $check = $this->content_model->checkContentSlugExist(array('slug' => $_POST['slug']));
                    
                        if(!empty($check))
                        {
                            echo json_encode(['status' => 400, 'msg' => lang('cms_content_msg_slug_already_used'), 'msg_type'=>get_alert_message_type()]);  
                            exit();
                        }
                        $slug = $this->input->post('slug');
                    }
                    $content_array_data['slug'] = $slug;
                }

                $selected_title_language = 'title_'.(!empty($selected_language) ? $selected_language  : 'inter');
                unset($content_array_data['id'], $content_array_data['title'], $content_array_data['meta_title'], $content_array_data['meta_description'], $content_array_data['short_description'], $content_array_data['description']);
                $content_array_data['title_inter'] = $title;
                $content_array_data[$selected_title_language] = $title;
                
        
                    $this->db->insert('content',$content_array_data);
                    $copy_content_id =  $this->db->insert_id();

                if (!empty($copy_content_id)) 
                {

                    $this->db->query('INSERT content_taxonomy SELECT NULL,"'.$copy_content_id.'", `content_type_key`, `taxonomy_key`, `taxonomy_list_id` FROM `content_taxonomy` WHERE `content_id` = '.$content_id);

                    if (!empty($content_data->content_format) && ($content_data->content_format == 'WEB_STORY')) 
                    {
                        $this->db->query('INSERT web_story_slides SELECT NULL, `title`, `description`, "'.$copy_content_id.'", `slide_order`, `status`, `ws_image`, `font_size_title`, `font_size_desc`, `bg_title`, `bg_desc`, `color_title`, `color_desc` FROM `web_story_slides` WHERE `content_id` = '.$content_id);
                    }
                    if (!empty($content_data->content_format) && ($content_data->content_format == 'PAGE')) 
                    {
                        if(strtolower($content_data->content_type_key) != 'footer' && strtolower($content_data->content_type_key) != 'header' && strtolower($content_data->content_type_key) != 'left_sidebar' && strtolower($content_data->content_type_key) != 'right_sidebar')
                        {
                        $content_row_sections  = $this->content_model->contentRowList($content_id,$site_details);
                        }
                        else
                        {
                            $content_row_sections  = $this->content_model->contentRowList($content_id,$site_details,$content_data->content_type_key);
                        }
                       
                        if (!empty($content_row_sections)) 
                        {
                            foreach ($content_row_sections as $content_row_section) 
                            {
                                $this->db->query('INSERT content_rows SELECT NULL,"'.$copy_content_id.'", `no_of_columns`, `row_order`, `status`, `component_position`, `col_1`, `col_2`, `col_3`, `col_4`, `col_5`, `col_6`, `content_row_structure_id`, `site_id`, `m_sub_domain` FROM `content_rows` WHERE `id` = '.$content_row_section->id);
                                $copy_content_row_id =  $this->db->insert_id();
                                if (!empty($copy_content_row_id)) 
                                {
                                    
                                    $component_sections = $this->content_model->contentComponentList($content_id,$site_details,$content_row_section->id);
                                    if (!empty($component_sections)) 
                                    {
                                        foreach ($component_sections as $component_section) 
                                        {

                                            $this->db->query('INSERT content_components SELECT NULL, `component_key`, `component_title_key`, `component_description_key`, `status`, `content_type_key`,"'.$copy_content_id.'", `component_order`, `site_id`, `m_sub_domain`, `color_scheme_id`,"'.$copy_content_row_id.'", `last_updated_at` FROM `content_components` WHERE `id` = '.$component_section->id);
                                            $copy_content_component_id =  $this->db->insert_id();
                                            if (!empty($copy_content_component_id)) 
                                            {
                                                
                                                $this->db->query('INSERT content_component_meta SELECT NULL, `lang_code`,"'.$copy_content_component_id.'", `component_setup_key`, `meta_options`, `component_setup_title_key`, `component_setup_type`, `parent_key`, `level`, `field_number`, `field_order`, `display_field`, `comp_meta_value_inter`, `comp_meta_value_en-in`, `comp_meta_value_fr-fr`, `comp_meta_value_hi-in`, `comp_meta_value_af-za`, `comp_meta_value_sq-al`, `comp_meta_value_am-et`,`comp_meta_value_ar-dz`,`comp_meta_value_ar-bh`,`comp_meta_value_ar-eg`,`comp_meta_value_ar-iq`,`comp_meta_value_ar-il`,`comp_meta_value_ar-jo`,`comp_meta_value_ar-kw`,`comp_meta_value_ar-lb`,`comp_meta_value_ar-mr`,`comp_meta_value_ar-ma`,`comp_meta_value_ar-om`,`comp_meta_value_ar-qa`,`comp_meta_value_ar-sa`,`comp_meta_value_ar-ps`,`comp_meta_value_ar-tn`,`comp_meta_value_ar-ae`,`comp_meta_value_ar-ye`,`comp_meta_value_hy-am`,`comp_meta_value_az-az`,`comp_meta_value_eu-es`,`comp_meta_value_bn-bd`,`comp_meta_value_bn-in`,`comp_meta_value_bs-ba`,`comp_meta_value_bg-bg`,`comp_meta_value_my-mm`,`comp_meta_value_ca-es`,`comp_meta_value_yue-hant-hk`,`comp_meta_value_zh-cn`,`comp_meta_value_zh-tw`,`comp_meta_value_hr-hr`,`comp_meta_value_cs-cz`,`comp_meta_value_da-dk`,`comp_meta_value_nl-be`,`comp_meta_value_nl-nl`,`comp_meta_value_en-au`,`comp_meta_value_en-ca`,`comp_meta_value_en-gh`,`comp_meta_value_en-hk`,`comp_meta_value_en-us`,`comp_meta_value_en-ie`,`comp_meta_value_en-ke`,`comp_meta_value_en-nz`,`comp_meta_value_en-ng`,`comp_meta_value_en-pk`,`comp_meta_value_en-ph`,`comp_meta_value_en-sg`,`comp_meta_value_en-za`,`comp_meta_value_en-tz`,`comp_meta_value_en-gb`,`comp_meta_value_et-ee`,`comp_meta_value_fil-ph`,`comp_meta_value_fi-fi`,`comp_meta_value_fr-be`,`comp_meta_value_fr-ca`,`comp_meta_value_fr-ch`,`comp_meta_value_gl-es`,`comp_meta_value_ka-ge`,`comp_meta_value_de-at`,`comp_meta_value_de-de`,`comp_meta_value_de-ch`,`comp_meta_value_el-gr`,`comp_meta_value_gu-in`,`comp_meta_value_iw-il`,`comp_meta_value_hu-hu`,`comp_meta_value_is-is`,`comp_meta_value_id-id`,`comp_meta_value_it-it`,`comp_meta_value_it-ch`,`comp_meta_value_ja-jp`,`comp_meta_value_jv-id`,`comp_meta_value_kn-in`,`comp_meta_value_kk-kz`,`comp_meta_value_km-kh`,`comp_meta_value_ko-kr`,`comp_meta_value_lo-la`,`comp_meta_value_lv-lv`,`comp_meta_value_lt-lt`,`comp_meta_value_mk-mk`,`comp_meta_value_ms-my`,`comp_meta_value_ml-in`,`comp_meta_value_mr-in`,`comp_meta_value_mn-mn`,`comp_meta_value_ne-np`,`comp_meta_value_no-no`,`comp_meta_value_fa-ir`,`comp_meta_value_pl-pl`,`comp_meta_value_pt-br`,`comp_meta_value_pt-pt`,`comp_meta_value_pa-in`,`comp_meta_value_ro-ro`,`comp_meta_value_ru-ru`,`comp_meta_value_rw-rw`,`comp_meta_value_sr-rs`,`comp_meta_value_si-lk`,`comp_meta_value_sk-sk`,`comp_meta_value_sl-si`,`comp_meta_value_ss-za`,`comp_meta_value_st-za`,`comp_meta_value_es-ar`,`comp_meta_value_es-bo`,`comp_meta_value_es-cl`,`comp_meta_value_es-co`,`comp_meta_value_es-cr`,`comp_meta_value_es-do`,`comp_meta_value_es-ec`,`comp_meta_value_es-sv`,`comp_meta_value_es-gt`,`comp_meta_value_es-hn`,`comp_meta_value_es-mx`,`comp_meta_value_es-ni`,`comp_meta_value_es-pa`,`comp_meta_value_es-py`,`comp_meta_value_es-pe`,`comp_meta_value_es-pr`,`comp_meta_value_es-es`,`comp_meta_value_es-us`,`comp_meta_value_es-uy`,`comp_meta_value_es-ve`,`comp_meta_value_su-id`,`comp_meta_value_sw-ke`,`comp_meta_value_sw-tz`,`comp_meta_value_sv-se`,`comp_meta_value_ta-in`,`comp_meta_value_ta-my`,`comp_meta_value_ta-sg`,`comp_meta_value_ta-lk`,`comp_meta_value_te-in`,`comp_meta_value_th-th`,`comp_meta_value_tn-za`,`comp_meta_value_tr-tr`,`comp_meta_value_ts-za`,`comp_meta_value_uk-ua`,`comp_meta_value_ur-in`,`comp_meta_value_ur-pk`,`comp_meta_value_uz-uz`,`comp_meta_value_ve-za`,`comp_meta_value_vi-vn`,`comp_meta_value_xh-za`,`comp_meta_value_zu-za`, `content_component_meta`, `title_heading_type`, `heading_field`  FROM `content_component_meta` WHERE `content_component_id` = '.$component_section->id);

                                            }

                                        }
                                    }

                                }
                            }
                        }
                    }

                    $url = $_SERVER['HTTP_REFERER']; 
                    echo json_encode(['status' => 201, 'msg' => lang('cms_content_duplicated'),'msg_type'=>get_alert_message_type(),'url' => $url]);
                    exit();
                }
                else
                {
                    echo json_encode(['status' => 400, 'msg' => lang('cms_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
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
     * This function will display list content
     *
     * @param integer $site_id Use Condition for get site wise content 
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'list_content'
    */ 

    function list($m_subdomain,$module_key,$content_type_key) 
    {
        if (mgv_ecommerce_content_type($content_type_key))
        {
            redirect(site_url('qm/site/'.$m_subdomain.'/cms/pages'));
        }

        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        $checkContentTypeKey = $this->content_model->checkContentTypeKeyExist(array('content_type_key'=>$content_type_key),$site_details->id);
        
        if (!empty($checkContentTypeKey)) 
        {
            $data['url_suffix']=$this->config->item('url_suffix');
            $data['m_subdomain'] = $m_subdomain;
            $data['module_key'] = $module_key;
            $data['content_type_key'] = $content_type_key;
            $data['content_type_data'] =  $content_type_data = $this->content_model->getContentTypedata($content_type_key,$site_details->id);
            $data['page_title'] = lang($content_type_data->content_type);
            $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
            $is_allow = is_action_allow('p_content_list','CMS');
            if(!empty($is_allow) && $is_allow == 1)
            {
                $selected_language = (!empty($this->uri->segment(1)) ? $this->uri->segment(1)  : 'inter');
                $data['selected_language'] = $selected_language;
                $data['title_column'] = $title_column = 'title_'.$selected_language; 
                $data['search_value'] = !empty($_POST['search_value']) ? $_POST['search_value'] : '';
                $search_value = !empty($_POST['search_value']) ? $_POST['search_value'] : '';
                $list_status = !empty($_GET['post_status']) ? $_GET['post_status'] : '';
                $status_filter = '';
                if ($list_status === 'publish' || $list_status === 'published')
                {
                    $list_status = 'publish';
                    $status_filter = '1';
                }
                elseif ($list_status === 'draft')
                {
                    $status_filter = '0';
                }
                else
                {
                    $list_status = '';
                }
                $list_filters = array(
                    'site_id'=>$site_details->id,
                    'm_sub_domain'=>$site_details->m_sub_domain,
                    'content_type_key'=>$content_type_key,
                    'taxonomy_key'=> (!empty($_GET['taxonomy_key']) ? $_GET['taxonomy_key'] : '' ),
                    'taxonomy_list_id'=>(!empty($_GET['taxonomy_list_id']) ? $_GET['taxonomy_list_id'] : '' )
                );
                $data['count_all'] = $this->content_model->getContentList($list_filters,'')->num_rows();
                $published_filters = $list_filters;
                $published_filters['status'] = '1';
                $data['count_published'] = $this->content_model->getContentList($published_filters,'')->num_rows();
                $draft_filters = $list_filters;
                $draft_filters['status'] = '0';
                $data['count_draft'] = $this->content_model->getContentList($draft_filters,'')->num_rows();
                $data['list_status'] = $list_status;
                if ($status_filter !== '')
                {
                    $list_filters['status'] = $status_filter;
                }
                $is_pages_list = (strtoupper((string) $content_type_key) === 'PAGES');
                $hierarchical_pages = ($is_pages_list && empty($search_value) && function_exists('mgv_flatten_page_tree'));
                if ($hierarchical_pages)
                {
                    $all_pages = $this->content_model->getContentList($list_filters,$search_value)->result();
                    $all_pages = mgv_flatten_page_tree($all_pages);
                    $total_count = count($all_pages);
                }
                else
                {
                    $total_count = $this->content_model->getContentList($list_filters,$search_value)->num_rows();
                }
                $pagination_url = base_url(get_lang().'/qm/site/'.$m_subdomain.'/'.$module_key.'/'.$content_type_key);
                $pagination_link = pagination_link($pagination_url,$total_count,10,7);
                $data['pagenum'] = $page = $pagination_link['page'];
                $per_page = $pagination_link['per_page'];
                $data["links"] = $pagination_link['links'];
                if ($hierarchical_pages)
                {
                    $data["contents_data"] = array_slice($all_pages, (int) $page, (int) $per_page);
                }
                else
                {
                    $data["contents_data"]  = $this->content_model->getContentList($list_filters,$search_value,$per_page, $page)->result();
                }
                $data['taxonomy_data'] = $this->content_model->taxonomyList($content_type_key);
                if (function_exists('mgv_is_site_settings_content_type') && mgv_is_site_settings_content_type($content_type_key))
                {
                    mgv_attach_site_settings_context($data, strtolower($content_type_key));
                }
                $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/cms/list_content', $data);
            }
            else
            {
                $data['page_title'] = lang('p_content_list_dt');
                $data['page_description'] = lang('p_content_list_dd');
                $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/error_permission', $data);
            }
        }
        else
        {
            redirect(site_url('qm/site/'.$m_subdomain.'/cms/PAGES'));
        
        }
    }


    /**
     *  This function will Add of Content Type
     *
     * @param integer $site_id  Use Condition for site wise Content 
     *
     * @author  Pawan Patidar
     * @return This will return Add and Update Content
    */ 

    function add_content_type($m_subdomain,$module_key) 
    {

        $data['page_title'] = lang('cms_add_new_content_type');
        $data['m_subdomain'] = $m_subdomain;
        $data['module_key'] = $module_key;
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        $data['active_theme'] = $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['active_setting_group'] = 'content_types'; 
        $data['group_settings'] = $this->db->where('display_status',1)->where('active_status',1)->where('parent_group_key',NULL)->where('global_setting','0')->order_by('serial_no','asc')->get('setting_group')->result();
        $data['content_templates'] = $this->db->where('status',1)->where('content_format','PAGE')->get('content_templates')->result();
        $is_allow = is_action_allow('p_add_update_content_type');
        if(!empty($is_allow) && $is_allow == 1)
        {
            if(!empty($_POST))
            {   
            

                $this->form_validation->set_rules('content_type_key', '', 'required', array('required' => lang('cms_content_type_msg_ct_key_required')));
                $this->form_validation->set_rules('content_type_slug', '', 'required', array('required' => lang('cms_content_type_msg_ct_slug_required')));
                $this->form_validation->set_rules('content_type', '', 'required', array('required' => lang('cms_content_type_msg_content_type_required')));

                    if ($this->form_validation->run() == true) 
                    {   
                     
                        $where_content_type_key['content_type_key'] = $_POST['content_type_key'];
                
                        $check = $this->content_model->checkContentTypeKeyExist($where_content_type_key,$site_details->id);
                      
                        if(!empty($check))
                        {
                            echo json_encode(['status' => 400, 'msg' => lang('cms_content_type_msg_ct_key_unique'), 'msg_type'=>get_alert_message_type()]);  
                            exit();
                        }
                       
                        if (!empty($_POST['content_type_slug'])) {
                  
                            $where_content_type_slug['content_type_slug'] = $_POST['content_type_slug'];
                            $check = $this->content_model->checkContentTypeSlugExist($where_content_type_slug,$site_details->id);
                        
                            if(!empty($check))
                            {
                                echo json_encode(['status' => 400, 'msg' => lang('cms_content_type_msg_ct_slug_unique'), 'msg_type'=>get_alert_message_type()]);  
                                exit();
                            }
                        }
                       
                        $content_type_details['content_type_key'] = strtoupper($this->input->post('content_type_key'));
                        $content_type_details['content_type_slug'] = $this->input->post('content_type_slug');
                        $content_type_details['content_type'] = mgv_resolve_label_key($this->input->post('content_type'), 'cms_content_type_');
                        $content_type_details['content_type_status'] = $this->input->post('content_type_status');
                        $content_type_details['content_format'] = $this->input->post('content_format');
                        $content_type_details['content_template_key'] = (!empty($this->input->post('content_template_key')) ? $this->input->post('content_template_key') : NULL );
                        $content_type_details['site_id'] = $site_details->id;
                        $content_type_details['m_sub_domain'] = (!empty($site_details->m_sub_domain) ? $site_details->m_sub_domain : NULL );
                        $content_type_details['allow_header_footer'] = (!empty($this->input->post('allow_header_footer')) ? $this->input->post('allow_header_footer') : '0' );
                        $content_type_details['allow_left_sidebar'] = (!empty($this->input->post('allow_left_sidebar')) ? $this->input->post('allow_left_sidebar') : '0' );
                        $content_type_details['allow_right_sidebar'] = (!empty($this->input->post('allow_right_sidebar')) ? $this->input->post('allow_right_sidebar') : '0' );
                        $content_type_details['allow_slug'] = (!empty($this->input->post('allow_slug')) ? $this->input->post('allow_slug') : '0' );
                        $content_type_details['allow_featured_img'] = (!empty($this->input->post('allow_featured_img')) ? $this->input->post('allow_featured_img') : '0' );
                        $content_type_details['allow_meta_fields'] = (!empty($this->input->post('allow_meta_fields')) ? $this->input->post('allow_meta_fields') : '0' );
                        $content_type_details['allow_homepage'] = (!empty($this->input->post('allow_homepage')) ? $this->input->post('allow_homepage') : '0' );
                        $content_type_details['allow_comments'] = (!empty($this->input->post('allow_comments')) ? $this->input->post('allow_comments') : '0' );
                        $content_type_details['allow_helpful_flag_check'] = (!empty($this->input->post('allow_helpful_flag_check')) ? $this->input->post('allow_helpful_flag_check') : '0' );
                        $content_type_details['allow_related_content'] = (!empty($this->input->post('allow_related_content')) ? $this->input->post('allow_related_content') : '0' );
                        $content_type_details['related_content_title'] = (!empty($this->input->post('related_content_title')) ? $this->input->post('related_content_title') :  NULL );
                        $content_type_details['number_of_content'] = (!empty($this->input->post('number_of_content')) ? $this->input->post('number_of_content') : '0' );
                        $content_type_details['related_article_img_positon'] = (!empty($this->input->post('related_article_img_positon')) ? $this->input->post('related_article_img_positon') : 'Top' );
                        $content_type_details['allow_related_article_excerpt'] = (!empty($this->input->post('allow_related_article_excerpt')) ? $this->input->post('allow_related_article_excerpt') : '0' );
                        $content_type_details['related_articles_in_one_row'] = (!empty($this->input->post('related_articles_in_one_row')) ? $this->input->post('related_articles_in_one_row') : '4' );
                        $content_type_details['allowed_in_navigation'] = (!empty($this->input->post('allowed_in_navigation')) ? $this->input->post('allowed_in_navigation') : '0' );
                        $content_type_details['featured_img_bg_color'] = (!empty($this->input->post('featured_img_bg_color')) ? $this->input->post('featured_img_bg_color') :  NULL );
                        $content_type_details['show_breadcrumbs'] = (!empty($this->input->post('show_breadcrumbs')) ? $this->input->post('show_breadcrumbs') : '0' );
                        $content_type_details['display_content_meta_values'] = (!empty($this->input->post('display_content_meta_values')) ? $this->input->post('display_content_meta_values') : '0' );
                        $content_type_details['allow_social_share'] = (!empty($this->input->post('allow_social_share')) ? $this->input->post('allow_social_share') : '0' );
                        $content_type_details['social_share_title'] = (!empty($this->input->post('social_share_title')) ? $this->input->post('social_share_title') : NULL );
                        $content_type_details['display_author_bio'] = (!empty($this->input->post('display_author_bio')) ? $this->input->post('display_author_bio') :  '0' );
                        $content_type_details['allow_lang_tagging'] = (!empty($this->input->post('allow_lang_tagging')) ? $this->input->post('allow_lang_tagging') :  '0' );
        
                      
        
                        if (!empty($_POST['content_format']) && ($_POST['content_format'] == 'WEB_STORY')) 
                        {
                            $content_type_details['allow_header_footer'] = 0;
                            $content_type_details['allow_left_sidebar'] = 0;
                            $content_type_details['allow_right_sidebar'] = 0;
                            $content_type_details['allow_homepage'] = 0;
                            $content_type_details['allow_comments'] = 0;
                            $content_type_details['allow_helpful_flag_check'] = 0;
                            $content_type_details['allow_related_content'] = 0;
                            $content_type_details['related_content_title'] = NULL;
                            $content_type_details['number_of_content'] = 0;
                            $content_type_details['related_article_img_positon'] = NULL;
                            $content_type_details['allow_related_article_excerpt'] = 0;
                            $content_type_details['related_articles_in_one_row'] = 0;
                            $content_type_details['allowed_in_navigation'] = 0;
                            $content_type_details['featured_img_bg_color'] =NULL;
                            $content_type_details['allow_social_share'] = 0;
                            $content_type_details['social_share_title'] = NULL;
                            $content_type_details['display_author_bio'] = 0;
                        }



                        $is_add = $this->content_model->addContentType($content_type_details);  
                       
                     
                        if (!empty($is_add)) 
                        {
                            if (function_exists('mgv_ensure_content_type_taxonomies'))
                            {
                                mgv_ensure_content_type_taxonomies($content_type_details['content_type_key']);
                            }
                            $url = site_url('qm/site/'.$m_subdomain.'/cms/content-types');
                           
                            echo json_encode(['status' => 201, 'msg' => lang('cms_content_type_msg_added'),'msg_type'=>get_alert_message_type(),'url' => $url]);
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
            
            $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/cms/add_content_type', $data);

        }
        else
        {
            $data['page_title'] = lang('p_add_update_content_type_dt');
            $data['page_description'] = lang('p_add_update_content_type_dd');
            $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/error_permission', $data);
        }
    }



    /**
     * This function update content type details record.
     * 
     * 
     * @param integer $id Use Condition for get content type
     * @param integer $site_id Use Condition for get site wise content type
     * 
     * @author Pawan Patidar
     * @return id of updated content details
    */

     function edit_content_type($m_subdomain,$module_key,$id) {


        $data['active_theme'] = $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        $data['site_folder'] = get_site_folder($site_details->id);
        $data['m_subdomain'] = $m_subdomain;
        $data['module_key'] = $module_key;
        $is_allow = is_action_allow('p_add_update_content_type');
        if(!empty($is_allow) && $is_allow == 1)
        {
        $data['active_setting_group'] = 'content_types'; 
        $data['group_settings'] = $this->db->where('display_status',1)->where('active_status',1)->where('parent_group_key',NULL)->where('global_setting','0')->order_by('serial_no','asc')->get('setting_group')->result();
        $data['edit_data'] = $edit_data = $this->content_model->get_data('content_types','s',array('content_types'.'.id'=>$id));
        if (!empty($edit_data->content_type_key) && mgv_ecommerce_content_type($edit_data->content_type_key))
        {
            redirect(site_url('qm/site/'.$m_subdomain.'/cms/content-types'));
        }
        $data['page_title'] = lang('cms_edit_content_type').' ( '.lang((!empty($edit_data->content_type) ? $edit_data->content_type : '' )).' )';
        $data['content_templates'] = $this->db->where('status',1)->where('content_format',$edit_data->content_format)->get('content_templates')->result();
        if(!empty($_POST))
        {
            $this->form_validation->set_rules('content_type_key', lang('content_type_key'), 'required', array('required' => lang('cms_content_type_msg_ct_key_required')));
            
            $this->form_validation->set_rules('content_type', lang('content_type'), 'required', array('required' => lang('cms_content_type_msg_content_type_required')));
    

            if ($this->form_validation->run() == true) {
              
                $where_content_type_key['content_type_key'] = $_POST['content_type_key'];
                
                $check = $this->content_model->checkContentTypeKeyExist($where_content_type_key,$site_details->id,$id);
              
                if(!empty($check))
                {
                    echo json_encode(['status' => 400, 'msg' => lang('cms_content_type_msg_ct_key_unique'), 'msg_type'=>get_alert_message_type()]);  
                    exit();
                }
               
                if (!empty($_POST['content_type_slug'])) {
          
                    $where_content_type_slug['content_type_slug'] = $_POST['content_type_slug'];
                    $check = $this->content_model->checkContentTypeSlugExist($where_content_type_slug,$site_details->id,$id);
                
                    if(!empty($check))
                    {
                        echo json_encode(['status' => 400, 'msg' => lang('cms_content_type_msg_ct_slug_unique'), 'msg_type'=>get_alert_message_type()]);  
                        exit();
                    }
                }


                $content_type_details['content_type_key'] = strtoupper($this->input->post('content_type_key'));
                $content_type_details['content_type_slug'] = $this->input->post('content_type_slug');
                $content_type_details['content_type'] = mgv_resolve_label_key($this->input->post('content_type'), 'cms_content_type_', !empty($edit_data->content_type) ? $edit_data->content_type : '');
                $content_type_details['content_type_status'] = $this->input->post('content_type_status');
                $content_type_details['content_format'] = $this->input->post('content_format');
                $content_type_details['content_template_key'] = (!empty($this->input->post('content_template_key')) ? $this->input->post('content_template_key') : NULL );
                $content_type_details['site_id'] = $site_details->id;
                $content_type_details['m_sub_domain'] = (!empty($site_details->m_sub_domain) ? $site_details->m_sub_domain : NULL );
                $content_type_details['allow_header_footer'] = (!empty($this->input->post('allow_header_footer')) ? $this->input->post('allow_header_footer') : '0' );
                $content_type_details['allow_left_sidebar'] = (!empty($this->input->post('allow_left_sidebar')) ? $this->input->post('allow_left_sidebar') : '0' );
                $content_type_details['allow_right_sidebar'] = (!empty($this->input->post('allow_right_sidebar')) ? $this->input->post('allow_right_sidebar') : '0' );
                $content_type_details['allow_slug'] = (!empty($this->input->post('allow_slug')) ? $this->input->post('allow_slug') : '0' );
                $content_type_details['allow_featured_img'] = (!empty($this->input->post('allow_featured_img')) ? $this->input->post('allow_featured_img') : '0' );
                $content_type_details['allow_meta_fields'] = (!empty($this->input->post('allow_meta_fields')) ? $this->input->post('allow_meta_fields') : '0' );
                $content_type_details['allow_homepage'] = (!empty($this->input->post('allow_homepage')) ? $this->input->post('allow_homepage') : '0' );
                $content_type_details['allow_comments'] = (!empty($this->input->post('allow_comments')) ? $this->input->post('allow_comments') : '0' );
                $content_type_details['allow_helpful_flag_check'] = (!empty($this->input->post('allow_helpful_flag_check')) ? $this->input->post('allow_helpful_flag_check') : '0' );
                $content_type_details['allow_related_content'] = (!empty($this->input->post('allow_related_content')) ? $this->input->post('allow_related_content') : '0' );
                $content_type_details['related_content_title'] = (!empty($this->input->post('related_content_title')) ? $this->input->post('related_content_title') :  NULL );
                $content_type_details['number_of_content'] = (!empty($this->input->post('number_of_content')) ? $this->input->post('number_of_content') : '0' );
                $content_type_details['related_article_img_positon'] = (!empty($this->input->post('related_article_img_positon')) ? $this->input->post('related_article_img_positon') : 'Top' );
                $content_type_details['allow_related_article_excerpt'] = (!empty($this->input->post('allow_related_article_excerpt')) ? $this->input->post('allow_related_article_excerpt') : '0' );
                $content_type_details['related_articles_in_one_row'] = (!empty($this->input->post('related_articles_in_one_row')) ? $this->input->post('related_articles_in_one_row') : '4' );
                $content_type_details['allowed_in_navigation'] = (!empty($this->input->post('allowed_in_navigation')) ? $this->input->post('allowed_in_navigation') : '0' );
                $content_type_details['featured_img_bg_color'] = (!empty($this->input->post('featured_img_bg_color')) ? $this->input->post('featured_img_bg_color') :  NULL );
                $content_type_details['show_breadcrumbs'] = (!empty($this->input->post('show_breadcrumbs')) ? $this->input->post('show_breadcrumbs') : '0' );
                $content_type_details['display_content_meta_values'] = (!empty($this->input->post('display_content_meta_values')) ? $this->input->post('display_content_meta_values') : '0' );
                $content_type_details['allow_social_share'] = (!empty($this->input->post('allow_social_share')) ? $this->input->post('allow_social_share') : '0' );
                $content_type_details['social_share_title'] = (!empty($this->input->post('social_share_title')) ? $this->input->post('social_share_title') : NULL );
                $content_type_details['display_author_bio'] = (!empty($this->input->post('display_author_bio')) ? $this->input->post('display_author_bio') :  '0' );
                $content_type_details['allow_lang_tagging'] = (!empty($this->input->post('allow_lang_tagging')) ? $this->input->post('allow_lang_tagging') :  '0' );

              

                if (!empty($_POST['content_format']) && ($_POST['content_format'] == 'WEB_STORY')) 
                {
                    $content_type_details['allow_header_footer'] = 0;
                    $content_type_details['allow_left_sidebar'] = 0;
                    $content_type_details['allow_right_sidebar'] = 0;
                    $content_type_details['allow_homepage'] = 0;
                    $content_type_details['allow_comments'] = 0;
                    $content_type_details['allow_helpful_flag_check'] = 0;
                    $content_type_details['allow_related_content'] = 0;
                    $content_type_details['related_content_title'] = NULL;
                    $content_type_details['number_of_content'] = 0;
                    $content_type_details['related_article_img_positon'] = 'Top';
                    $content_type_details['allow_related_article_excerpt'] = 0;
                    $content_type_details['related_articles_in_one_row'] = 0;
                    $content_type_details['allowed_in_navigation'] = 0;
                    $content_type_details['featured_img_bg_color'] =NULL;
                    $content_type_details['allow_social_share'] = 0;
                    $content_type_details['social_share_title'] = NULL;
                    $content_type_details['display_author_bio'] = 0;
                }


                $is_update = $this->content_model->update_data('content_types',$id,$content_type_details);

                if (!empty($is_update)) {

                   
                    $url = site_url('qm/site/'.$m_subdomain.'/cms/content-type/edit/'.$id);
                    echo json_encode(['status' => 201, 'msg' => lang('cms_content_type_msg_updated'),'msg_type'=>get_alert_message_type(),'url' => $url]);
                    exit();

                }else{
                     echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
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
      
        $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/cms/edit_content_type', $data);
        }
        else
        {
            $data['page_title'] =  lang('p_add_update_content_type_dt');
            $data['page_description'] =  lang('p_add_update_content_type_dd');
            $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/error_permission', $data);
        }
    }




    /**
     * This function will display list content type
     *
     * @param integer $site_id Use Condition for get site wise content type
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'list_content_types'
    */ 

    function list_content_type($m_subdomain,$module_key) 
    {
       
        $data['page_title'] = lang('cms_content_type_list_title');
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        $data['m_subdomain'] = $m_subdomain;
        $data['module_key'] = $module_key;
        $data['active_theme'] = $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['active_setting_group'] = 'content_types'; 
        $data['group_settings'] = $this->db->where('display_status',1)->where('active_status',1)->where('parent_group_key',NULL)->where('global_setting','0')->order_by('serial_no','asc')->get('setting_group')->result();
        $is_allow = is_action_allow('p_content_types');
        if(!empty($is_allow) && $is_allow == 1)
        {
            $data['search_value'] = !empty($_POST['search_value']) ? $_POST['search_value'] : '';
            $search_value = !empty($_POST['search_value']) ? $_POST['search_value'] : '';
            if (function_exists('mgv_ensure_all_content_type_taxonomies'))
            {
                mgv_ensure_all_content_type_taxonomies();
            }
            $data["content_types_data"]  = $this->content_model->getContentTypeList(array('site_id'=>$site_details->id,'m_sub_domain'=>$site_details->m_sub_domain),$search_value)->result();
            $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/cms/list_content_types', $data);
        }
        else
        {
            $data['page_title'] = lang('p_content_types_dt');
            $data['page_description'] = lang('p_content_types_dd');
            $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/error_permission', $data);
        }
    }


    function add_content_to_taxonomy_model($selected_language,$m_subdomain,$content_type_key,$taxonomy_key,$taxonomy_list_id)
    {
        $data['taxonomy_key'] = $taxonomy_key;
        $data['content_type_key'] = $content_type_key;
        $data['taxonomy_list_id'] = $taxonomy_list_id;
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data["taxonomy_list_data"] = $this->content_model->getSingleTaxonomy($taxonomy_list_id);
        $data["contents_data"] = $this->content_model->getContentList(array('site_id'=>$site_details->id,'m_sub_domain'=>$site_details->m_sub_domain,'content_type_key'=>$content_type_key),$search_value=array())->result();
        $data['title_column'] = $title_column = 'title_'.$selected_language; 
        echo $this->load->view(ADMIN_THEME_PREFIX.$active_theme.'/cms/content_to_taxonomy_model', $data);
    }


    function submit_content_taxonomy()
    {
        $content_data = $_POST['content_id'];
        $taxonomy_content_data['taxonomy_key'] = $_POST['taxonomy_key'];
        $taxonomy_content_data['content_type_key'] = strtoupper($_POST['content_type_key']);
        $taxonomy_content_data['taxonomy_list_id'] = $_POST['taxonomy_list_id'];
        $this->content_model->deleteContentTaxonomyList($_POST['taxonomy_list_id']);

        if (!empty($content_data))
        {
            foreach ($content_data as $content_id => $content_list)
            {
                $taxonomy_content_data['content_id'] = $content_id;
                $this->content_model->addContentTaxonomyList($taxonomy_content_data);
            }
        }

        $url = $_SERVER['HTTP_REFERER'];
        echo json_encode(['status' => 201, 'msg' => lang('qmcore_msg_update_success'),'msg_type'=>get_alert_message_type(),'url' => $url]);
        exit();
    }


    /**
     * This function will display list Taxonomy
     *
     * @param integer $site_id Use Condition for get site wise Taxonomy
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'list_taxonomy_list'
    */

    function taxonomy_list($m_subdomain,$module_key,$content_type_key,$taxonomy_key)
    {
        $data['url_suffix']=$this->config->item('url_suffix');
        $data['m_subdomain'] = $m_subdomain;
        $data['module_key'] = $module_key;
        $data['content_type_key'] = $content_type_key;
        $data['taxonomy_key'] = $taxonomy_key;
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        $data['content_type_data'] =  $content_type_data = $this->content_model->getContentTypedata($content_type_key,$site_details->id);
        $is_allow = is_action_allow('p_content_types_taxonomies');
        if(!empty($is_allow) && $is_allow == 1)
        {
            $data['selected_language'] = (!empty($this->uri->segment(1)) ? $this->uri->segment(1)  : 'inter');
            if (function_exists('mgv_ensure_content_type_taxonomies'))
            {
                mgv_ensure_content_type_taxonomies($content_type_key);
            }
            if ( ! function_exists('mgv_is_fixed_taxonomy_key') || ! mgv_is_fixed_taxonomy_key($taxonomy_key) || ! mgv_content_type_has_taxonomies($content_type_key))
            {
                redirect(site_url('qm/site/'.$m_subdomain.'/cms/'.strtolower($content_type_key)));
            }
            $data['taxonomy_data'] = $taxonomy_data = $this->content_model->getTaxonomydata($taxonomy_key, $content_type_key);
            if (empty($taxonomy_data))
            {
                redirect(site_url('qm/site/'.$m_subdomain.'/cms/'.strtolower($content_type_key)));
            }
            $data['page_title'] = lang($taxonomy_data->taxonomy_title_key).' ( '.lang($content_type_data->content_type).' ) ';
            $data['search_value'] = !empty($_POST['search_value']) ? $_POST['search_value'] : '';
            $search_value = !empty($_POST['search_value']) ? $_POST['search_value'] : '';
            $total_count = $this->content_model->getTaxonomyContentList($content_type_key,$taxonomy_key,$search_value)->num_rows();
            $pagination_url = base_url(get_lang().'/qm/site/'.$m_subdomain.'/cms/taxonomy-list/'.$content_type_key.'/'.$taxonomy_key.'/manage');
            $pagination_link = pagination_link($pagination_url,$total_count,10,10);
            $data['pagenum'] = $page = $pagination_link['page'];
            $per_page = $pagination_link['per_page'];
            $data["links"] = $pagination_link['links'];
            $data["taxonomy_list_data"]  = $this->content_model->getTaxonomyContentList($content_type_key,$taxonomy_key,$search_value,$per_page, $page)->result();
            if (function_exists('mgv_is_site_settings_content_type') && mgv_is_site_settings_content_type($content_type_key))
            {
                mgv_attach_site_settings_context($data, strtolower($content_type_key));
            }
            $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/cms/list_taxonomy_list', $data);
        }
        else
        {
            $data['page_title'] = lang("p_content_types_taxonomies_dt").' ( '.$content_type_key.' ) ';
            $data['page_description'] = lang("p_content_types_taxonomies_dd");
            $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/error_permission', $data);
        }
    }


    /**
     * This function update taxonomy list details record.
     *
     * @param integer $id Use Condition for get content type
     * @param integer $site_id Use Condition for get site wise content type
     *
     * @author Pawan Patidar
     * @return id of updated content details
    */
    function edit_taxonomy_list($m_subdomain,$module_key,$content_type_key,$taxonomy_key,$id)
    {
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        $data['site_folder'] = get_site_folder($site_details->id);
        $data['url_suffix']=$this->config->item('url_suffix');
        $data['edit_data'] = $edit_data = $this->content_model->get_data('taxonomy_list','s',array('taxonomy_list'.'.id'=>$id));
        $data['m_subdomain'] = $m_subdomain;
        $data['module_key'] = $module_key;
        $data['taxonomy_key'] = $taxonomy_key;
        $data['content_type_key'] = $content_type_key;
        $data['id'] = $id;
        if (function_exists('mgv_ensure_content_type_taxonomies'))
        {
            mgv_ensure_content_type_taxonomies($content_type_key);
        }
        if ( ! function_exists('mgv_is_fixed_taxonomy_key') || ! mgv_is_fixed_taxonomy_key($taxonomy_key) || ! mgv_content_type_has_taxonomies($content_type_key))
        {
            redirect(site_url('qm/site/'.$m_subdomain.'/cms/'.strtolower($content_type_key)));
        }
        $data['taxonomy_data'] = $taxonomy_data = $this->content_model->getTaxonomydata($taxonomy_key, $content_type_key);
        if (empty($taxonomy_data))
        {
            redirect(site_url('qm/site/'.$m_subdomain.'/cms/'.strtolower($content_type_key)));
        }
        $data['content_data'] = $this->content_model->getContentWidthContentTypedata($site_details->id,'PAGES');
        $data['selected_lang_code'] = (!empty($this->uri->segment(1)) ? $this->uri->segment(1)  : 'inter');
        $data['page_title'] =  lang('qmcore_edit').' '.(!empty($edit_data->taxonomy_content) ? '- '.$edit_data->taxonomy_content : '' ).' ('.lang($taxonomy_data->taxonomy_title_key).')';
        if(!empty($_POST))
        {
                $this->form_validation->set_rules('content_type_key', '', 'required', array('required' => lang('cms_content_type_msg_ct_key_required')));
                $this->form_validation->set_rules('taxonomy_key', '', 'required', array('required' => lang('cms_taxonomy_msg_key_required')));
                $this->form_validation->set_rules('taxonomy_content', '', 'required', array('required' => lang('cms_content_msg_title_required')));

            if ($this->form_validation->run() == true) {

                $taxonomy_list_details['content_type_key'] = strtoupper($this->input->post('content_type_key'));
                $taxonomy_list_details['taxonomy_key'] = $this->input->post('taxonomy_key');
                $taxonomy_list_details['taxonomy_content'] = $this->input->post('taxonomy_content');
                $taxonomy_list_details['taxonomy_status'] = $this->input->post('taxonomy_status');
                $taxonomy_list_details['content_slug'] = (!empty($this->input->post('content_slug')) ? $this->input->post('content_slug') : NULL );

                $is_update = $this->content_model->update_data('taxonomy_list',$id,$taxonomy_list_details);

                if (!empty($is_update))
                {
                    $url = site_url('qm/site/'.$m_subdomain.'/cms/taxonomy-list/'.$content_type_key.'/'.$taxonomy_key.'/edit/'.$id);
                    echo json_encode(['status' => 201, 'msg' => lang('qmcore_msg_update_success'),'msg_type'=>get_alert_message_type(),'url' => $url]);
                    exit();
                }else{
                     echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);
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

        $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/cms/edit_taxonomy_list', $data);
    }


    /**
     *  This function will Add of taxonomy List
     *
     * @param integer $site_id  Use Condition for site wise Content 
     *
     * @author  Pawan Patidar
     * @return This will return Add and Update Content
    */ 

    function add_taxonomy_list($m_subdomain,$module_key,$content_type_key,$taxonomy_key) 
    {
     
        
        $data['m_subdomain'] = $m_subdomain;
        $data['module_key'] = $module_key;
        $data['content_type_key'] = $content_type_key;
        $data['taxonomy_key'] = $taxonomy_key;
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        if (function_exists('mgv_ensure_content_type_taxonomies'))
        {
            mgv_ensure_content_type_taxonomies($content_type_key);
        }
        if ( ! function_exists('mgv_is_fixed_taxonomy_key') || ! mgv_is_fixed_taxonomy_key($taxonomy_key) || ! mgv_content_type_has_taxonomies($content_type_key))
        {
            redirect(site_url('qm/site/'.$m_subdomain.'/cms/'.strtolower($content_type_key)));
        }
        $data['taxonomy_data'] = $taxonomy_data = $this->content_model->getTaxonomydata($taxonomy_key, $content_type_key);
        if (empty($taxonomy_data))
        {
            redirect(site_url('qm/site/'.$m_subdomain.'/cms/'.strtolower($content_type_key)));
        }
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['page_title'] = lang('qmcore_add_new').' '.lang($taxonomy_data->taxonomy_title_key);
        $data['url_suffix']=$this->config->item('url_suffix');
        $selected_language = (!empty($this->uri->segment(1)) ? $this->uri->segment(1)  : 'inter');
        $footer_default_content_data = $this->content_model->getDefaultContentdata($site_details->id,'FOOTER');
        $header_default_content_data = $this->content_model->getDefaultContentdata($site_details->id,'HEADER');
        $content_type_data = $this->content_model->getContentTypedata($content_type_key,$site_details->id);

            if(!empty($_POST))
            {   
              
                $this->form_validation->set_rules('content_type_key', '', 'required', array('required' => lang('cms_content_type_msg_ct_key_required')));
                $this->form_validation->set_rules('taxonomy_key', '', 'required', array('required' => lang('cms_taxonomy_msg_key_required')));
                $this->form_validation->set_rules('taxonomy_content', '', 'required', array('required' => lang('cms_content_msg_title_required')));
              
                    if ($this->form_validation->run() == true) 
                    {   
                    
                        $taxonomy_list_details['content_type_key'] = strtoupper($this->input->post('content_type_key'));
                        $taxonomy_list_details['taxonomy_key'] = $this->input->post('taxonomy_key');
                        $taxonomy_list_details['taxonomy_content'] = $this->input->post('taxonomy_content');
                        $taxonomy_list_details['taxonomy_status'] = $this->input->post('taxonomy_status');

                      
                        $is_add = $this->content_model->addTaxonomyList($taxonomy_list_details);  
                       
                     
                        if (!empty($is_add)) 
                        {

                            $content_details = array();
                            $content_slug = preg_replace('/[^A-Za-z0-9\-]/', '', $this->input->post('taxonomy_content')); 

                            if (!empty($content_slug)) 
                            {
                        
                                $check = $this->content_model->checkContentSlugExist(array('slug' => $content_slug));
                            
                                if(!empty($check))
                                {
                                    $content_slug = $content_slug.date('ymdHis');
        
                                }
                            }
                            $content_details['slug'] = strtolower($content_slug);
                            $title_column = 'title_'.$selected_language; 
                            $content_details[$title_column] = $this->input->post('taxonomy_content');
                            $content_details['content_type_key'] = 'PAGES';
                            $content_details['site_id'] = $site_details->id;
                            $content_details['m_sub_domain'] = $site_details->m_sub_domain;
                            $content_details['status'] = 1;
                            $content_details['created_at'] = date('y-m-d H;i:s');
                            $content_details['header_id'] = (!empty($header_default_content_data->id) ? $header_default_content_data->id : NULL );
                            $content_details['footer_id'] = (!empty($footer_default_content_data->id) ? $footer_default_content_data->id : NULL );
                            $content_details['content_order'] = 0;
                            $content_details['content_source'] = 'TAXONOMY';
                            if (empty($content_type_data->allow_meta_fields)) 
                            {
                                $content_details['sitemap_index'] = 0;
                            }
                            $content_details['display_featured_img'] = 0;
                            $content_details['created_by'] = $this->session->userdata('id');
                            $content_details['updated_by'] = $this->session->userdata('id');

                            $content_id = $this->content_model->addContent($content_details);  

                            if (!empty($content_id)) 
                            {
                                $content_row_id = $this->content_model->addContentRow(array('content_id'=>$content_id,'no_of_columns'=>1,'row_order'=>'0','status'=>'0','component_position'=>'CONTENT','col_1'=>'col-sm-12','content_row_structure_id'=>'1','site_id'=>$site_details->id,'color_scheme_id'=>'0','m_sub_domain'=>$site_details->m_sub_domain));  
                                if (!empty($content_row_id)) 
                                {
                                    $component_key = 'UNLIMITED_TAXONOMY_CONTENT';
                                    $get_global_component=$this->db->where('component_key',$component_key)->get('components')->row();
                                    $default_color_scheme_data = $this->content_model->getDefaultColorSchemedata($site_details->id); 

                                    $component_details['component_key'] = $component_key;
                                    $component_details['status'] = '0';
                                    $component_details['content_row_id'] = $content_row_id;
                                    $component_details['content_type_key'] = 'PAGES';
                                    $component_details['component_title_key'] = (!empty($get_global_component->component_title_key) ? $get_global_component->component_title_key : '' );
                                    $component_details['component_description_key'] = (!empty($get_global_component->component_description_key) ? $get_global_component->component_description_key : '' );
                                    $component_details['content_id'] = $content_id;
                                    $component_details['site_id'] = $site_details->id;
                                    $component_details['m_sub_domain'] = $site_details->m_sub_domain;
                                    $component_details['color_scheme_id'] = (!empty($default_color_scheme_data->id) ? $default_color_scheme_data->id : NULL );

                                    $content_component_id = $this->content_model->add_data('content_components',$component_details);  
                                    $this->content_model->updateContentdata(array('updated_at'=>date('Y-m-d H:i:s')),$content_id);  
                                    if(!empty($content_component_id))
                                    {
                                        $global_component_setup_list  = $this->content_model->globalComponentSetupList($component_key);
                                        if (!empty($global_component_setup_list)) 
                                        {
                                            foreach ($global_component_setup_list as $global_component_setup) 
                                            {
                                                $comp_meta_value = '';
                                                switch ($global_component_setup['component_setup_key']) {
                                                    case "UNLIMITED_TAXO_CONTENT_TITLE":
                                                        $comp_meta_value = json_encode('Unlimited taxonomy Content');
                                                        break;
                                                    case "UNLIMITED_TAXO_CONTENT_DESC":
                                                        $comp_meta_value = json_encode('Unlimited taxonomy Content Description');
                                                        break;
                                                    case "UNLIMITED_TAXO_CONTENT_NO_OF_ITEMS_PER_PAGE":
                                                        $comp_meta_value = json_encode('2');
                                                        break;
                                                    case "UNLIMITED_TAXO_CONTENT_NO_OF_ITEMS_IN_A_ROW":
                                                        $comp_meta_value = json_encode('2');
                                                        break;
                                                    case "UNLIMITED_TAXO_CONTENT_TYPE":
                                                        $comp_meta_value = json_encode($content_type_key);
                                                        break;
                                                    case "UNLIMITED_TAXO_CONTENT_TAXONOMY":
                                                        $comp_meta_value = json_encode($is_add);
                                                        break;
                                                    case "UNLIMITED_TAXO_CONTENT_IMG_POSITION":
                                                        $comp_meta_value = json_encode('Left');
                                                        break;
                                                    
                                                }

                                                $comp_meta_column = 'comp_meta_value_'.$selected_language; 
                                                $global_component_setup_details['content_component_id'] = $content_component_id;
                                                $global_component_setup_details['component_setup_key'] = $global_component_setup['component_setup_key'];
                                                $global_component_setup_details['meta_options'] = (!empty($global_component_setup['meta_options']) ? $global_component_setup['meta_options'] : NULL);
                                                $global_component_setup_details['component_setup_title_key'] = $global_component_setup['component_setup_title_key'];
                                                $global_component_setup_details['component_setup_type'] = $global_component_setup['component_setup_type_key'];
                                                $global_component_setup_details[$comp_meta_column] = $comp_meta_value;
                                                $global_component_setup_details['parent_key'] = $global_component_setup['parent_key'];
                                                $global_component_setup_details['level'] = $global_component_setup['level'];
                                                $global_component_setup_details['field_number'] = $global_component_setup['field_number'];
                                                $global_component_setup_details['field_order'] = $global_component_setup['field_order'];
                                                $global_component_setup_details['display_field'] = $global_component_setup['display_field'];
                                                $global_component_setup_details['heading_field'] = (!empty($global_component_setup['heading_field']) ? $global_component_setup['heading_field'] : 0 );
                                                $global_component_setup_details['content_component_meta'] = (!empty($comp_meta_value) ? $comp_meta_value : '');
                            
                                                $checkContentComponentMeta = $this->content_model->checkContentComponentMetaExist($global_component_setup['component_setup_key'],$content_component_id);  
                                                
                                                if (empty($checkContentComponentMeta)) 
                                                {
                                                    $this->content_model->add_data('content_component_meta',$global_component_setup_details);  
                                                }
                                                else
                                                {
                                                    $this->content_model->update_data('content_component_meta',$checkContentComponentMeta->id,$global_component_setup_details);
                                                }
                            
                                            }
                                        }

                                    }
                                }

                                $this->content_model->updateTaxonomyList(array('content_slug'=>strtolower($content_slug)),$is_add);  
    
                            }
                           
                            $url = site_url('qm/site/'.$m_subdomain.'/cms/taxonomy-list/'.$content_type_key.'/'.$taxonomy_key.'/manage');
                           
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
                        foreach ($error_arr as $key => $msg) 
                        {
                            echo json_encode(['status' => 400, 'msg' => $msg, 'msg_type'=>get_alert_message_type()]);
                            exit();
                            break;
                        }
                    } 

            }
            
            $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/cms/add_taxonomy_list', $data);
    }



    /**
     * This function will display edit content detail
     *
     * @param integer $site_id Use Condition for get site wise content 
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'content_detail_model'
    */ 

     function content_details_model($content_id,$m_subdomain)
     {
       
            $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
            $data['url_suffix']=$this->config->item('url_suffix');
            $data['redirect_url'] = $_POST['redirect_url'];
            $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
            $data['page_hidden_id'] = $content_id;
            $data['m_subdomain'] = $m_subdomain;
            $data['edit_data'] = $this->content_model->getContentdata($content_id);  
            $data['taxonomy_data'] = $this->content_model->taxonomyList($data['edit_data']->content_type_key);
            $data['content_type_data'] = $this->content_model->getContentTypedata($data['edit_data']->content_type_key,$site_details->id);
            $data['footer_content_data'] = $this->content_model->getContentWidthContentTypedata($site_details->id,'FOOTER');
            $data['header_content_data'] = $this->content_model->getContentWidthContentTypedata($site_details->id,'HEADER');
            $data['left_content_data'] = $this->content_model->getContentWidthContentTypedata($site_details->id,'LEFT_SIDEBAR');
            $data['right_content_data'] = $this->content_model->getContentWidthContentTypedata($site_details->id,'RIGHT_SIDEBAR');
            $data['parent_pages'] = (!empty($data['edit_data']->content_type_key) && strtoupper($data['edit_data']->content_type_key) === 'PAGES' && function_exists('mgv_page_parent_choices')) ? mgv_page_parent_choices($site_details->id, $content_id) : array();
            echo $this->load->view(ADMIN_THEME_PREFIX.$active_theme.'/cms/content_detail_model', $data);
    }



    /**
     * This function will display edit content seo meta detail
     *
     * @param integer $content_id Use Condition for get content  
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'content_seo_meta_detail_model'
    */ 

    function content_seo_meta_details_model($selected_language,$content_id,$m_subdomain)
    {
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        $data['url_suffix']=$this->config->item('url_suffix');
        $data['redirect_url'] = $_POST['redirect_url'];
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['m_subdomain'] = $m_subdomain;
        $data['edit_data'] = $this->content_model->getContentdata($content_id);  
        $data['content_type_data'] = $this->content_model->getContentTypedata($data['edit_data']->content_type_key,$site_details->id);
        $data['selected_language'] = $selected_language;
        $data['title_column'] = 'title_'.$selected_language; 
        $data['description_column'] = 'description_'.$selected_language; 
        $data['meta_title_column'] = 'meta_title_'.$selected_language; 
        $data['meta_description_column'] = 'meta_description_'.$selected_language; 
        echo $this->load->view(ADMIN_THEME_PREFIX.$active_theme.'/cms/content_seo_meta_detail_model', $data);
   }

                
    /**
     * This function will display model of components library
     *
     * @param integer $component_position Use Condition for get site wise component position  List 
     * @param integer $content_id Use Condition for get content id 
     * @param integer $content_row_id Use Condition for get content row id 
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'component_library_model'
    */ 

    function components_load_model($component_position,$content_id,$m_subdomain,$content_row_id)
    {
        /*start*/ 
   
        $site_details = get_site_details_by_msubdomain($m_subdomain);

        if (!empty($component_position) && ($component_position == 'CONTENT')) {        
        
            $global_component_list  = $this->content_model->getComponentContentList($component_position);   
        }
        else if(!empty($component_position) && ($component_position == 'LEFT_SIDEBAR'))
        {
            $global_component_list  = $this->content_model->getComponentLeftSidebarList($component_position);  
        }
        else if(!empty($component_position) && ($component_position == 'RIGHT_SIDEBAR'))
        {
            $global_component_list  = $this->content_model->getComponentRightSidebarList($component_position);
        }
        else if(!empty($component_position) && ($component_position == 'HEADER'))
        {
            $global_component_list  = $this->content_model->getComponentHeaderList($component_position);
        }
        else if(!empty($component_position) && ($component_position == 'FOOTER'))
        {
            $global_component_list  = $this->content_model->getComponentFooterList($component_position);
        }
      
        $components_html = '';
        if (!empty($global_component_list)) 
        { 

            foreach ($global_component_list as $global_component) 
            { 

                $url = base_url('cms/content/add_component_details/'.$m_subdomain.'/'.$content_id);
                $component_key = trim($global_component['component_key']);
                $component_title = !empty($global_component['component_title_key']) ? lang($global_component['component_title_key']) : $component_key;
                $component_description = !empty($global_component['component_description_key']) ? lang($global_component['component_description_key']) : '';
                $component_icon = $this->mgv_component_icon($component_key, !empty($global_component['component_icon']) ? lang($global_component['component_icon']) : '');
                $components_html .= '<a href="javascript:void(0)" class="mgv-component-card" data-search="'.htmlspecialchars(strtolower($component_title.' '.$component_description.' '.$component_key)).'" onclick="add_update_image_details(`update_component_details'.$component_key.'`,`'.$url.'`)">
                                        <form id="update_component_details'.$component_key.'" class="needs-validation" novalidate="">
                                            <div class="preview">
                                                <input type="hidden" name="content_row_id"  value="'.(!empty($content_row_id) ? $content_row_id : '' ).'" class="form-control">
                                                <input type="hidden" name="redirect_url"  value="'.(!empty($_POST['redirect_url']) ? $_POST['redirect_url'] : '' ).'" class="form-control">
                                                <input type="hidden" name="component_key"  value="'.htmlspecialchars($component_key).'" class="form-control">
                                                <input type="hidden" name="content_id"  value="'.(!empty($content_id) ? $content_id : '' ).'" class="form-control">
                                                <input type="hidden" name="component_title_key"  value="'.(!empty($global_component['component_title_key']) ? $global_component['component_title_key'] : '' ).'" class="form-control">
                                                <input type="hidden" name="component_description_key"  value="'.(!empty($global_component['component_description_key']) ? $global_component['component_description_key'] : '' ).'" class="form-control">
                                                <div class="icon-preview">
                                                    <i class="'.htmlspecialchars($component_icon).'"></i>
                                                </div>
                                                <div class="icon-class">
                                                    <strong>'.htmlspecialchars($component_title).'</strong>
                                                    <span>'.htmlspecialchars($component_description).'</span>
                                                </div>
                                            </div>
                                        </form>
                                    </a>';
            }
        }
    
        echo $components_html;
        die();
    }

    private function mgv_component_icon($component_key, $icon_class = '')
    {
        $icon_class = trim((string) $icon_class);
        if ($icon_class !== '' && $icon_class !== $component_key) {
            return $icon_class;
        }

        $icons = array(
            'IMAGE_SLIDER' => 'fas fa-images',
            'DATA_COUNTER' => 'fas fa-sort-numeric-up',
            'FEATURED_TAXONOMY_CONTENT' => 'fas fa-th-large',
            'RICH_TEXT' => 'fas fa-align-left',
            'CUSTOM_HTML_CODE' => 'fas fa-code',
            'PHOTOSWIPE_GALLERY' => 'fas fa-camera',
            'DATE_COUNTER' => 'fas fa-clock',
            'TAXONOMY_LIST' => 'fas fa-list',
            'IMAGE_WITH_TEXT' => 'fas fa-image',
            'IMAGE_BANNER' => 'fas fa-flag',
            'MULTI_COLUMN' => 'fas fa-columns',
            'COLLAPSIBLE_CONTENT' => 'fas fa-bars',
            'CONTACT_FORM' => 'fas fa-envelope',
            'VIDEO' => 'fas fa-play-circle',
            'UNLIMITED_TAXONOMY_CONTENT' => 'fas fa-layer-group',
            'HTML_CODE_WITH_TEXT' => 'fas fa-file-code',
            'HEADER_NAVIGATION_MENU' => 'fas fa-bars',
            'HEADER_CUSTOM_HTML' => 'fas fa-code',
            'HEADER_ANNOUNCEMENT_BAR' => 'fas fa-bullhorn',
            'FOOTER_NAVIGATION_MENU' => 'fas fa-bars',
            'FOOTER_CUSTOM_HTML' => 'fas fa-code',
        );

        return !empty($icons[$component_key]) ? $icons[$component_key] : 'fas fa-puzzle-piece';
    }

    private function mgv_structure_col_label($class, $label)
    {
        $fractions = array(
            1 => '1/12',
            2 => '1/6',
            3 => '1/4',
            4 => '1/3',
            5 => '5/12',
            6 => '1/2',
            7 => '7/12',
            8 => '2/3',
            9 => '3/4',
            10 => '5/6',
            11 => '11/12',
            12 => '1/1',
        );

        if (preg_match('/(\d+)\s*$/', (string) $class, $match)) {
            $span = (int) $match[1];
            if (isset($fractions[$span])) {
                return $fractions[$span];
            }
        }

        return $label;
    }


    /**
     * This function will display add New Component in Model
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'component_detail_model'
    */ 

    function add_components_model($component_position,$content_id,$m_subdomain,$content_row_id)
    {   
      
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['m_subdomain'] = $m_subdomain;
        $data['content_row_id'] = $content_row_id;
        $data['component_position'] = $component_position;
        $data['redirect_url'] = $_POST['redirect_url'];
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        $data['content_id'] = $content_id;
        if (!empty($component_position) && ($component_position == 'CONTENT')) {        
            
            $data["global_component_list"]  = $this->content_model->getComponentContentList($component_position);   
        }
        else if(!empty($component_position) && ($component_position == 'LEFT_SIDEBAR'))
        {
            $data["global_component_list"]  = $this->content_model->getComponentLeftSidebarList($component_position);  
        }
        else if(!empty($component_position) && ($component_position == 'RIGHT_SIDEBAR'))
        {
            $data["global_component_list"]  = $this->content_model->getComponentRightSidebarList($component_position);
        }
        else if(!empty($component_position) && ($component_position == 'HEADER'))
        {
            $data["global_component_list"]  = $this->content_model->getComponentHeaderList($component_position);
        }
        else if(!empty($component_position) && ($component_position == 'FOOTER'))
        {
            $data["global_component_list"]  = $this->content_model->getComponentFooterList($component_position);
        }
        echo $this->load->view(ADMIN_THEME_PREFIX.$active_theme.'/cms/component_detail_model', $data);
    }


    /**
     * This function will display add New Content rows in Model
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'add_content_row_detail_model'
    */ 

    function add_content_rows_model($component_position,$content_id,$m_subdomain)
    {   
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['m_subdomain'] = $m_subdomain;
        $data['redirect_url'] = $_POST['redirect_url'];
        $data['component_position'] = $component_position;
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        $data['content_id'] = $content_id;
        echo $this->load->view(ADMIN_THEME_PREFIX.$active_theme.'/cms/add_content_row_detail_model', $data);
    }


    /**
     * This function will display get row structure html
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data row structure html'
    */ 

    function get_row_structure($no_of_columns)
    {   

        $row_structure_data = $this->content_model->getRowStructure($no_of_columns);
        $selected_structure_id = !empty($_POST['row_structure_id']) ? (int) $_POST['row_structure_id'] : 0;
        $has_selected_structure = false;
        if (!empty($row_structure_data) && $selected_structure_id > 0) {
            foreach ($row_structure_data as $row_structure_option) {
                if ((int) $row_structure_option->id === $selected_structure_id) {
                    $has_selected_structure = true;
                    break;
                }
            }
        }

        $row_structure_html = '<div class="mgv-row-structure">';
        $row_structure_html .= '<label class="mgv-row-structure-label">'.htmlspecialchars(lang("cms_content_row_structure")).' <span class="text-danger">*</span></label>';
        $row_structure_html .= '<div class="mgv-row-structure-list">';

        if (!empty($row_structure_data)) 
        {
            $structure_index = 0;
            foreach ($row_structure_data as $row_structure) {
                $is_checked = false;
                if ($has_selected_structure) {
                    $is_checked = ((int) $row_structure->id === $selected_structure_id);
                } else {
                    $is_checked = ($structure_index === 0);
                }
                $structure_index++;

                $structure_caption = array();
                $row_structure_html .= '<label class="mgv-row-structure-card'.($is_checked ? ' is-selected' : '').'" for="row_structure_'.$row_structure->id.'">';
                $row_structure_html .= '<input type="radio" id="row_structure_'.$row_structure->id.'" name="row_structure_id" '.($is_checked ? 'checked' : '').' value="'.$row_structure->id.'">';
                $row_structure_html .= '<span class="mgv-row-structure-preview">';

                for ($col_index = 1; $col_index <= 6; $col_index++) {
                    $class_key = 'col_'.$col_index.'_class';
                    $label_key = 'col_'.$col_index.'_label';
                    if (!empty($row_structure->$class_key) && !empty($row_structure->$label_key)) {
                        $col_span = 12;
                        if (preg_match('/(\d+)\s*$/', $row_structure->$class_key, $col_match)) {
                            $col_span = max(1, min(12, (int) $col_match[1]));
                        }
                        $col_percent = (int) round(($col_span / 12) * 100);
                        $col_label = $this->mgv_structure_col_label($row_structure->$class_key, $row_structure->$label_key);
                        $structure_caption[] = $col_label;
                        $row_structure_html .= '<span class="row_column_style mgv-row-structure-col" style="flex:'.$col_span.' 1 0">';
                        $row_structure_html .= '<strong>'.htmlspecialchars($col_label).'</strong>';
                        $row_structure_html .= '<em>'.$col_percent.'%</em>';
                        $row_structure_html .= '</span>';
                    }
                }

                $row_structure_html .= '</span>';
                $row_structure_html .= '<span class="mgv-row-structure-caption">'.htmlspecialchars(implode(' + ', $structure_caption)).'</span>';
                $row_structure_html .= '</label>';
            }
        }

        $row_structure_html .= '</div></div>';
        echo $row_structure_html;
        die();
    }


    /**
     * This function will display Edit Content rows in Model
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'edit_content_row_detail_model'
    */ 

    function edit_content_rows_model($component_position,$content_id,$m_subdomain,$content_row_id)
    {   
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['m_subdomain'] = $m_subdomain;
        $data['redirect_url'] = $_POST['redirect_url'];
        $data['component_position'] = $component_position;
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        $data['content_id'] = $content_id;
        $data['content_row_id'] = $content_row_id;
        $data['content_row_data'] = $this->content_model->getContentRowdata($content_row_id);  
        echo $this->load->view(ADMIN_THEME_PREFIX.$active_theme.'/cms/edit_content_row_detail_model', $data);
    }

    /**
     * Save a new page-builder row.
     *
     * @return JSON status for the add-row modal.
     */
    function submit_content_row()
    {
        if (empty($_POST))
        {
            echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type' => get_alert_message_type()]);
            exit();
        }

        $this->form_validation->set_rules('no_of_columns', lang('no_of_columns'), 'required', array('required' => lang('cms_content_msg_no_of_cols_required')));
        $this->form_validation->set_rules('row_structure_id', lang('row_structure'), 'required', array('required' => lang('cms_content_msg_structure_id_required')));
        $this->form_validation->set_rules('content_id', lang('content_id'), 'required');

        if ($this->form_validation->run() == true)
        {
            $content_row_details = $this->_mgv_content_row_details_from_post();
            $content_row_details['status'] = 1;
            $content_row_details['color_scheme_id'] = 0;
            $content_row_details['row_order'] = $this->_mgv_next_content_row_order(
                $content_row_details['content_id'],
                $content_row_details['site_id'],
                $content_row_details['component_position']
            );

            $is_add = $this->content_model->add_data('content_rows', $content_row_details);

            if (!empty($is_add))
            {
                $this->content_model->updateContentdata(array('updated_at' => date('Y-m-d H:i:s')), $content_row_details['content_id']);
                $url = !empty($_POST['redirect_url']) ? base_url($_POST['redirect_url']) : (!empty($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '');
                echo json_encode(['status' => 201, 'msg' => lang('qmcore_msg_added_success'), 'msg_type' => get_alert_message_type(), 'url' => $url]);
                exit();
            }

            echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type' => get_alert_message_type()]);
            exit();
        }

        $error_arr = $this->form_validation->error_array();
        foreach ($error_arr as $msg)
        {
            echo json_encode(['status' => 400, 'msg' => $msg, 'msg_type' => get_alert_message_type()]);
            exit();
        }
    }

    /**
     * Update an existing page-builder row.
     *
     * @param integer $content_row_id Row id to update.
     * @return JSON status for the edit-row modal.
     */
    function edit_content_row($content_row_id)
    {
        if (empty($_POST) || empty($content_row_id))
        {
            echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type' => get_alert_message_type()]);
            exit();
        }

        $this->form_validation->set_rules('no_of_columns', lang('no_of_columns'), 'required');
        $this->form_validation->set_rules('row_structure_id', lang('row_structure'), 'required');

        if ($this->form_validation->run() == true)
        {
            $content_row_details = $this->_mgv_content_row_details_from_post();
            $is_update = $this->content_model->updateContentRow($content_row_id, $content_row_details);

            if (!empty($is_update))
            {
                if (!empty($content_row_details['content_id']))
                {
                    $this->content_model->updateContentdata(array('updated_at' => date('Y-m-d H:i:s')), $content_row_details['content_id']);
                }

                $url = !empty($_POST['redirect_url']) ? base_url($_POST['redirect_url']) : (!empty($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '');
                echo json_encode(['status' => 201, 'msg' => lang('qmcore_msg_update_success'), 'msg_type' => get_alert_message_type(), 'url' => $url]);
                exit();
            }

            echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type' => get_alert_message_type()]);
            exit();
        }

        $error_arr = $this->form_validation->error_array();
        foreach ($error_arr as $msg)
        {
            echo json_encode(['status' => 400, 'msg' => $msg, 'msg_type' => get_alert_message_type()]);
            exit();
        }
    }

    /**
     * Build content_rows fields from the add/edit row modal.
     *
     * @return array
     */
    function _mgv_content_row_details_from_post()
    {
        $structure = $this->content_model->getContentRowStructuredata($this->input->post('row_structure_id'));
        $m_sub_domain = $this->input->post('m_sub_domain');
        if ($m_sub_domain === NULL || $m_sub_domain === '')
        {
            $m_sub_domain = $this->input->post('m_subdomain');
        }

        return array(
            'm_sub_domain' => $m_sub_domain,
            'site_id' => $this->input->post('site_id'),
            'component_position' => $this->input->post('component_position'),
            'content_id' => $this->input->post('content_id'),
            'no_of_columns' => $this->input->post('no_of_columns'),
            'content_row_structure_id' => $this->input->post('row_structure_id'),
            'col_1' => (!empty($structure->col_1_class) ? $structure->col_1_class : NULL),
            'col_2' => (!empty($structure->col_2_class) ? $structure->col_2_class : NULL),
            'col_3' => (!empty($structure->col_3_class) ? $structure->col_3_class : NULL),
            'col_4' => (!empty($structure->col_4_class) ? $structure->col_4_class : NULL),
            'col_5' => (!empty($structure->col_5_class) ? $structure->col_5_class : NULL),
            'col_6' => (!empty($structure->col_6_class) ? $structure->col_6_class : NULL),
        );
    }

    /**
     * Next row_order for a content position.
     *
     * @param integer $content_id
     * @param integer $site_id
     * @param string  $component_position
     * @return integer
     */
    function _mgv_next_content_row_order($content_id, $site_id, $component_position)
    {
        $row = $this->db->select('MAX(row_order) AS row_order', FALSE)
            ->where('content_id', $content_id)
            ->where('site_id', $site_id)
            ->where('component_position', $component_position)
            ->get('content_rows')
            ->row();

        return (!empty($row->row_order) ? ((int) $row->row_order + 1) : 1);
    }


    /**
     * This function will Update Component in Model
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for Update
    */ 

    function add_component_details($m_subdomain,$content_id)
    {

        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        $content_data = $this->content_model->getContentdata($content_id);  
        $default_color_scheme_data = $this->content_model->getDefaultColorSchemedata($site_details->id);  
        $content_details['component_key'] = (!empty($this->input->post('component_key')) ? $this->input->post('component_key') : '' );
        $content_details['status'] = '1';
        $content_details['content_row_id'] = (!empty($this->input->post('content_row_id')) ? $this->input->post('content_row_id') : 0 );
        $content_details['content_type_key'] = (!empty($content_data->content_type_key) ? $content_data->content_type_key : '' );
        $content_details['component_title_key'] = (!empty($this->input->post('component_title_key')) ? $this->input->post('component_title_key') : '' );
        $content_details['component_description_key'] = (!empty($this->input->post('component_description_key')) ? $this->input->post('component_description_key') : '' );
        $content_details['content_id'] = $content_id;
        $content_details['site_id'] = $site_details->id;
        $content_details['m_sub_domain'] = $site_details->m_sub_domain;
        $content_details['color_scheme_id'] = (!empty($default_color_scheme_data->id) ? $default_color_scheme_data->id : NULL );


       $content_component_id = $this->content_model->add_data('content_components',$content_details);  
       
       $this->content_model->updateContentdata(array('updated_at'=>date('Y-m-d H:i:s')),$content_id);  
                        
       if (!empty($content_component_id)) 
       {
            $global_component_setup_list  = $this->content_model->globalComponentSetupList((!empty($this->input->post('component_key')) ? $this->input->post('component_key') : '' ));
        
            if (!empty($global_component_setup_list)) 
            {
                foreach ($global_component_setup_list as $global_component_setup) 
                {
                    
                    $global_component_setup_details['content_component_id'] = $content_component_id;
                    $global_component_setup_details['component_setup_key'] = $global_component_setup['component_setup_key'];
                    $global_component_setup_details['meta_options'] = (!empty($global_component_setup['meta_options']) ? $global_component_setup['meta_options'] : NULL);
                    $global_component_setup_details['component_setup_title_key'] = $global_component_setup['component_setup_title_key'];
                    $global_component_setup_details['component_setup_type'] = $global_component_setup['component_setup_type_key'];
                    $global_component_setup_details['parent_key'] = $global_component_setup['parent_key'];
                    $global_component_setup_details['level'] = $global_component_setup['level'];
                    $global_component_setup_details['field_number'] = $global_component_setup['field_number'];
                    $global_component_setup_details['field_order'] = $global_component_setup['field_order'];
                    $global_component_setup_details['display_field'] = $global_component_setup['display_field'];
                    $global_component_setup_details['heading_field'] = (!empty($global_component_setup['heading_field']) ? $global_component_setup['heading_field'] : 0 );
                    $global_component_setup_details['content_component_meta'] = '';

                    $checkContentComponentMeta = $this->content_model->checkContentComponentMetaExist($global_component_setup['component_setup_key'],$content_component_id);  
                    if (empty($checkContentComponentMeta)) 
                    {
                        $this->content_model->add_data('content_component_meta',$global_component_setup_details);  
                    }
                    else
                    {
                        $this->content_model->update_data('content_component_meta',$checkContentComponentMeta->id,$global_component_setup_details);
                    }


                }
            }
            
            $url = base_url($_POST['redirect_url']);

            echo json_encode(['status' => 201, 'msg' => lang('cms_content_component_added_to_page'),'msg_type'=>get_alert_message_type(),'url' => $url]);
            exit();

       }
       else
       {
            echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
             exit();

       }
      
   }


    /**
     * This function will display edit content component detail
     *
     * @param integer $site_id Use Condition for get site wise content 
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'content_component_detail_model'
    */ 

     function content_component_section_details_model($content_id,$content_component_id,$component_key,$m_subdomain,$selected_language)
     {
       
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['m_subdomain'] = $m_subdomain;
        $data['selected_language'] = $selected_language;
        $data['page_id'] = $content_id;
        $data['qm_forms_data'] = $this->content_model->getQMForms();
        $data['gallery_data'] = $this->content_model->getGallery($site_details->id);
        $data['content_types_data'] = $this->content_model->getContentTypes($site_details->id);
        $data['sell_content_types_data'] = $this->content_model->getSellContentTypes($site_details->id);
        $data['menus'] = $this->setting_model->get_data('menu');
        $data['component_meta_data'] = $this->content_model->contentComponentMeta($content_component_id);
        $data['component_data'] = $this->content_model->getContentComponent($content_component_id);
        echo $this->load->view(ADMIN_THEME_PREFIX.$active_theme.'/cms/content_component_detail_model', $data);
    }



    /**
     * This function will display of preview media image
     *
     * @param integer $image_type Use Condition for get site wise media library 
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'preview_media_image'
    */ 

    function delete_media_image(){
        $image_html = '';
        $image_html .= '<div id="aniimated-thumbnials" class="list-unstyled row clearfix">';
        $image_html .=  '<div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">';
        $image_html .=  '<img src="'.getImageUrlByImageId('0').'">';
        $image_html .=  '</div>';
        $image_html .= '</div>';
        echo $image_html;
        die();
    }


    /**
     * This function will display color schema detail
     *
     * @param integer $content_id Use Condition for get content wise content 
     * @param integer $site_id Use Condition for get site wise content 
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'color_schema_detail_model'
    */ 

    function color_schema_details_model($content_id,$site_id)
    {
       $site_id = $this->encryption->decrypt($site_id);
       $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
       $data['site_id'] = $site_id;
       $data['m_subdomain'] = get_m_subdomain($site_id);
       $data['content_id'] = $content_id;
       $data['color_schema_data'] = $this->content_model->getColorSchemaSite($site_id);
       $data['content_component_data'] = $this->content_model->getContentComponent($content_id);
       echo $this->load->view(ADMIN_THEME_PREFIX.$active_theme.'/cms/color_schema_detail_model', $data);
    }

    /**
     * This function will display row color schema detail
     *
     * @param integer $row_id Use Condition for get Row wise Row 
     * @param integer $site_id Use Condition for get site wise content 
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'row_color_schema_detail_model'
    */ 

    function row_color_schema_details_model($row_id,$site_id)
    {
       $site_id = $this->encryption->decrypt($site_id);
       $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
       $data['site_id'] = $site_id;
       $data['m_subdomain'] = get_m_subdomain($site_id);
       $data['row_id'] = $row_id;
       $data['color_schema_data'] = $this->content_model->getColorSchemaSite($site_id);
       $data['content_row_data'] = $this->content_model->getContentRowdata($row_id);
       echo $this->load->view(ADMIN_THEME_PREFIX.$active_theme.'/cms/row_color_schema_detail_model', $data);
    }

    

    /**
     * This function will display color schema detail
     *
     * @param integer $content_id Use Condition for get content wise content 
     * @param integer $site_id Use Condition for get site wise content 
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'color_schema_detail_model'
    */ 

    function update_color_schema($content_component_id,$color_schema_id)
    {

        if (!empty($content_component_id)) 
        {
            $content_component_data = $this->content_model->getContentComponent($content_component_id);
         
            $this->content_model->resetDefaultColorSchemeSettingdata($content_component_data->site_id);

            $is_update = $this->content_model->updateContentComponentColorSchemes($content_component_id,array('color_scheme_id'=>(!empty($_POST['color_schema_checked']) ? $color_schema_id :  '0' )));
          
            if (!empty($is_update)) {
                
              
                echo json_encode(['status' => 200, 'msg' => lang('cms_content_color_scheme_updated_in_component'),'msg_type'=>get_alert_message_type()]);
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
             echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
              exit();
 
        }
      
    }

     /**
     * This function will display row color schema detail
     *
     * @param integer $content_row_id Use Condition for get content row wise content 
     * @param integer $site_id Use Condition for get site wise content 
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'color_schema_detail_model'
    */ 

    function update_row_color_schema($content_row_id,$color_schema_id)
    {

        if (!empty($content_row_id)) 
        {
            $content_component_data = $this->content_model->getContentRowdata($content_row_id);
         
            $this->content_model->resetDefaultColorSchemeSettingdata($content_component_data->site_id);

            $is_update = $this->content_model->updateContentRow($content_row_id,array('color_scheme_id'=>(!empty($_POST['color_schema_checked']) ? $color_schema_id :  '0' )));
          
            if (!empty($is_update)) {
                
              
                echo json_encode(['status' => 200, 'msg' => lang('cms_content_row_color_scheme_updated_in_component'),'msg_type'=>get_alert_message_type()]);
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
             echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
              exit();
 
        }
      
    }

     /**
     *  This function will Add content component sub fields
     *
     * @param integer $site_id  Use Condition for site wise content component 
     *
     * @author  Pawan Patidar
     * @return This will return Add and Update content component sub fields
    */ 


    function add_content_component_sub_fields($site_id) 
    {
        $site_id =  $this->encryption->decrypt($site_id);
        $string =  explode("-", $_POST['field_id']);
        $cms_active_theme = $this->setting_model->get_site_setting('CMS_ACTIVE_THEME',array('site_id'=>$site_id));
        $row_count = $_POST['field_count'];
        $main_component_id =  $string[0];
        $child_component_data = $this->content_model->getChildContentComponent(array('content_component_id'=>$string[2],'parent_key'=>$string[3],'level'=>'2'));    
        $menus = $this->setting_model->get_data('menu');
        $html='';
        $level_key = 1;
        foreach ($child_component_data as $child_component) 
        { 

            $html .=  '<td class="pb-2 pt-2">';
                switch ($child_component->component_setup_type)
                {
                    case 'TEXT':

                    if (!empty($child_component->heading_field)) 
                    {


                        $html .=   '<div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <select class="custom-select" id="title_heading_type_'.$main_component_id.'_'.$child_component->id.'_'.$row_count.'"  name="title_heading_type['.$child_component->id.']['.$row_count.']">
                                    <option value="1">H1</option>
                                    <option value="2">H2</option>
                                    <option value="3">H3</option>
                                    <option value="4">H4</option>
                                    <option value="5">H5</option>
                                    <option value="6">H6</option>
                                </select>
                            </div>
                            <input type="text" id="component_setup_value_'.$main_component_id.'_'.$child_component->id.'_'.$row_count.'" name="component_setup_value['.$child_component->id.']['.$row_count.']" class="form-control" placeholder="'.(!empty($child_component->component_setup_title_key) ? lang($child_component->component_setup_title_key) : '' ).'" required="">
                        </div>';

                    }
                    else
                    {
                        $html .=   '<input type="text" id="component_setup_value_'.$main_component_id.'_'.$child_component->id.'_'.$row_count.'" name="component_setup_value['.$child_component->id.']['.$row_count.']" class="form-control" placeholder="'.(!empty($child_component->component_setup_title_key) ? lang($child_component->component_setup_title_key) : '' ).'" required="">';

                    }
                        
                    break;
                    case 'NUMBER':
    
                        $html .=   '<input type="number" id="component_setup_value_'.$main_component_id.'_'.$child_component->id.'_'.$row_count.'" name="component_setup_value['.$child_component->id.']['.$row_count.']" class="form-control" placeholder="'.(!empty($child_component->component_setup_title_key) ? lang($child_component->component_setup_title_key) : '' ).'" required="">';
    
                    break;
                    case 'VIDEO':
        
                        $html .=   '<input type="text" id="component_setup_value_'.$main_component_id.'_'.$child_component->id.'_'.$row_count.'" name="component_setup_value['.$child_component->id.']['.$row_count.']" class="form-control" placeholder="'.(!empty($child_component->component_setup_title_key) ? lang($child_component->component_setup_title_key) : '' ).'" required="">';
        
                    break;
                    case 'EMAIL':
            
                        $html .=   '<input type="email" id="component_setup_value_'.$main_component_id.'_'.$child_component->id.'_'.$row_count.'" name="component_setup_value['.$child_component->id.']['.$row_count.']" class="form-control" placeholder="'.(!empty($child_component->component_setup_title_key) ? lang($child_component->component_setup_title_key) : '' ).'" required="">';
            
                    break;
                    case 'URL':
            
                        $html .=   '<input type="text" id="component_setup_value_'.$main_component_id.'_'.$child_component->id.'_'.$row_count.'" name="component_setup_value['.$child_component->id.']['.$row_count.']" class="form-control" placeholder="'.(!empty($child_component->component_setup_title_key) ? lang($child_component->component_setup_title_key) : '' ).'" required="">';
            
                    break;
                    case 'DATE_PICKER':
            
                        $html .=   '<input type="text" id="component_setup_value_'.$main_component_id.'_'.$child_component->id.'_'.$row_count.'" name="component_setup_value['.$child_component->id.']['.$row_count.']" class="form-control datepicker" placeholder="'.(!empty($child_component->component_setup_title_key) ? lang($child_component->component_setup_title_key) : '' ).'" required="">';
            
                    break;
                    case 'DATE_TIME_PICKER':
                
                        $html .=   '<input type="text" id="component_setup_value_'.$main_component_id.'_'.$child_component->id.'_'.$row_count.'" name="component_setup_value['.$child_component->id.']['.$row_count.']" class="form-control datetimepicker" placeholder="'.(!empty($child_component->component_setup_title_key) ? lang($child_component->component_setup_title_key) : '' ).'" required="">';
                
                    break;
                    case 'TIME_PICKER':
                    
                        $html .=   '<input type="text" id="component_setup_value_'.$main_component_id.'_'.$child_component->id.'_'.$row_count.'" name="component_setup_value['.$child_component->id.']['.$row_count.']" class="form-control timepicker" placeholder="'.(!empty($child_component->component_setup_title_key) ? lang($child_component->component_setup_title_key) : '' ).'" required="">';
                    
                    break;
                    case 'COLOR_PICKER':
                    
                        $html .=   '<div class="form-group">
                                        <label></label>
                                        <div class="input-group colorpickerinput">
                                            <input type="text" class="form-control" id="component_setup_value_'.$main_component_id.'_'.$child_component->id.'_'.$row_count.'"  name="component_setup_value['.$child_component->id.']['.$row_count.']" >
                                            <div class="input-group-append">
                                            <div class="input-group-text">
                                                <i class="fas fa-fill-drip"></i>
                                            </div>
                                            </div>
                                        </div>
                                    </div>';
                    break;
                    case 'TEXTAREA_WITH_EDITOR':

                        $html .=  '<textarea  class="tinymce-editor"  name="component_setup_value['.$child_component->id.']['.$row_count.']"id="component_setup_value_'.$main_component_id.'_'.$child_component->id.'_'.$row_count.'"></textarea>';

                      
                    break;
                    case 'DOCUMENT': 


                        $hidden_image_id =  "'component_setup_value_".$main_component_id."_".$child_component->id."_".$row_count."'";
                        $encrypt_site_id =  "'".$this->encryption->encrypt($site_id)."'";
                        $html .= '<input type="hidden" id="component_setup_value_'.$main_component_id.'_'.$child_component->id.'_'.$row_count.'" name="component_setup_value['.$child_component->id.']['.$row_count.']"  required="">';
                        $html .= '<a href="javascript:void(0)"  class="btn btn-secondary mgv-media-pick" onclick="viewComponentDocumentModel('.$hidden_image_id.','.$encrypt_site_id.')";><i class="fas fa-file"></i> '.lang('cms_content_select_document').'</a>
                                <div class="form-group row mb-4">
                                    <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3"></label>
                                    <div class="col-sm-12 col-md-7" id="preview_component_setup_value_'.$main_component_id.'_'.$child_component->id.'_'.$row_count.'">
                                        <div id="aniimated-thumbnials" class="list-unstyled row clearfix">
                                        
                                        </div>
                                    </div>
                                </div>';

                    break;
                    case 'VIDEO': 


                        $hidden_image_id =  "'component_setup_value_".$main_component_id."_".$child_component->id."_".$row_count."'";
                        $encrypt_site_id =  "'".$this->encryption->encrypt($site_id)."'";
                        $html .= '<input type="hidden" id="component_setup_value_'.$main_component_id.'_'.$child_component->id.'_'.$row_count.'" name="component_setup_value['.$child_component->id.']['.$row_count.']"  required="">';
                        $html .= '<a href="javascript:void(0)"  class="btn btn-secondary mgv-media-pick" onclick="viewComponentVideoModel('.$hidden_image_id.','.$encrypt_site_id.')";><i class="fas fa-video"></i> '.lang('cms_content_select_video').'</a>
                                <div class="form-group row mb-4">
                                    <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3"></label>
                                    <div class="col-sm-12 col-md-7" id="preview_component_setup_value_'.$main_component_id.'_'.$child_component->id.'_'.$row_count.'">
                                        <div id="aniimated-thumbnials" class="list-unstyled row clearfix">
                                        
                                        </div>
                                    </div>
                                </div>';

                    break;
                    case 'IMAGE': 

                        $hidden_image_id =  "'component_setup_value_".$main_component_id."_".$child_component->id."_".$row_count."'";
                        $encrypt_site_id =  "'".$this->encryption->encrypt($site_id)."'";
                        $html .= '<input type="hidden" id="component_setup_value_'.$main_component_id.'_'.$child_component->id.'_'.$row_count.'" name="component_setup_value['.$child_component->id.']['.$row_count.']"  required="">';
                        $html .= '<a href="javascript:void(0)"  class="btn btn-secondary mgv-media-pick" onclick="viewComponentMediaModel('.$hidden_image_id.','.$encrypt_site_id.')";><i class="fas fa-image"></i> '.lang('cms_content_select_image').'</a>
                                <div class="form-group row mb-4">
                                    <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3"></label>
                                    <div class="col-sm-12 col-md-7" id="preview_component_setup_value_'.$main_component_id.'_'.$child_component->id.'_'.$row_count.'">
                                    <div id="aniimated-thumbnials" class="list-unstyled row clearfix">
                                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <img src="'.base_url().'assets/admin/global/img/no-image.jpg">
                                        </div>
                                    </div>
                                    </div>
                                </div>';

                    break;
                    case 'TABLE':
                        $hidden_image_id =  "'component_setup_value_".$main_component_id."_".$child_component->id."_".$row_count."'";
                        $encrypt_site_id =  "'".$this->encryption->encrypt($site_id)."'";
                        $html .= '<input type="hidden" id="table_class_component_setup_value_'.$main_component_id.'_'.$child_component->id.'_'.$row_count.'" name="table_class_component_setup_value['.$child_component->id.']['.$row_count.']"  required="">';
                        $html .= '<input type="hidden" id="component_setup_value_'.$main_component_id.'_'.$child_component->id.'_'.$row_count.'" name="component_setup_value['.$child_component->id.']['.$row_count.']"  required="">';
                        $html .= '<a href="javascript:void(0)"  class="btn btn-secondary mgv-media-pick" onclick="viewComponentMediaModel('.$hidden_image_id.','.$encrypt_site_id.')";><i class="fas fa-table"></i> '.lang('cms_content_edit_table').'</a>';

                    break;
                    case 'NAVIGATION_MENU':
                        $html .=    '<select class="form-control" name="component_setup_value['.$child_component->id.']['.$row_count.']" id="component_setup_value_'.$main_component_id.'_'.$child_component->id.'_'.$row_count.'" >
                        <option value="">'.lang('qmcore_dropdown_choose_text').'</option>';
                        
                            foreach ($menus as $menu) 
                            { 
                        $html .=        '<option value="'.$menu->id.'">'.$menu->menu_name.'</option>';
                                    
                            } 

                        $html .=    '</select>';  


                    break;
                    case 'TEXTAREA':

                        $html .=  '<textarea class="form-control"   name="component_setup_value['.$child_component->id.']['.$row_count.']"id="component_setup_value_'.$main_component_id.'_'.$child_component->id.'_'.$row_count.'"></textarea>';     
                    
                    break;
                    default:
                    break;
                }


            
             $html .= '</td>';

            $level_key++;
        } 
          
        $html .='<td width="4%" class="pb-2 pt-2"><a  class="text-danger cls_delete_row has-icon" value="Delete" onclick="field_deleteRow(this)"><i class="fas fa-times"></i></a></td>';
        
        echo json_encode($html);
        die();
    }
    

     
    /**
     * This function will display list of content
     *
     * @param integer $site_id Use Condition for get site wise content 
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'manage_content'
    */ 

    function manage($m_subdomain,$module_key,$content_type_key,$id) 
    {
        if (mgv_ecommerce_content_type($content_type_key))
        {
            redirect(site_url('qm/site/'.$m_subdomain.'/cms/pages'));
        }

        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        $checkContentTypeKey = $this->content_model->checkContentTypeKeyExist(array('content_type_key'=>$content_type_key),$site_details->id);
        $this->load->model('cms/comment_model');
        if (!empty($checkContentTypeKey)) 
        {
            $data['m_subdomain'] = $m_subdomain;
            $data['module_key'] = $module_key;
            $data['content_type_key'] = $content_type_key;
            $data['get_selected_language'] =  $this->content_model->get_data('site_languages','s',array('language_code'=> $this->uri->segment(1)));
            $data['url_suffix']=$this->config->item('url_suffix');
            $data['get_languages'] =  $this->setting_model->getLanguages();
            $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
            $cms_active_theme = $this->setting_model->get_site_setting('CMS_ACTIVE_THEME',array('site_id'=>$site_details->id));
           $data["language_data"]  = $this->content_model->getLanguageListForContent($site_details->id)->result();
                $data['cms_active_theme'] = $cms_active_theme; 
                $data['edit_data'] = $edit_data = $content_details =  $this->content_model->getContentdata($id);
         
                if (!empty($content_details->header_id)) 
                {
                    $data['header_content_row_sections'] = $this->content_model->contentRowList($content_details->header_id,$site_details,'HEADER');
                }

                if (!empty($content_details->left_sidebar_id)) 
                {
                    $data['left_content_row_sections'] = $this->content_model->contentRowList($content_details->left_sidebar_id,$site_details,'LEFT_SIDEBAR');
                }
                if (!empty($content_details->right_sidebar_id)) 
                {
                    $data['right_content_row_sections'] = $this->content_model->contentRowList($content_details->right_sidebar_id,$site_details,'RIGHT_SIDEBAR');
                }

                if (!empty($content_type_key) && (strtolower($content_type_key) == 'header')) 
                {
                    $data['content_row_sections'] = $this->content_model->contentRowList($id,$site_details,'HEADER');

                }
                else if(!empty($content_type_key) && (strtolower($content_type_key) == 'footer'))
                {
                    $data['content_row_sections'] = $this->content_model->contentRowList($id,$site_details,'FOOTER');
                }
                else if(!empty($content_type_key) && (strtolower($content_type_key) == 'left_sidebar'))
                {
                    $data['content_row_sections'] = $this->content_model->contentRowList($id,$site_details,'LEFT_SIDEBAR');
               
                }
                else if(!empty($content_type_key) && (strtolower($content_type_key) == 'right_sidebar'))
                {
                    $data['content_row_sections'] = $this->content_model->contentRowList($id,$site_details,'RIGHT_SIDEBAR');
               
                }
                else
                {
                    $data['content_row_sections'] = $this->content_model->contentRowList($id,$site_details);
                }
                
                if (!empty($content_details->footer_id)) {
                $data['footer_content_row_sections'] = $this->content_model->contentRowList($content_details->footer_id,$site_details,'FOOTER');
                }
                $data['id'] = $id;
                $data['header_id'] = $content_details->header_id;
                $data['left_sidebar_id'] = $content_details->left_sidebar_id;
                $data['right_sidebar_id'] = $content_details->right_sidebar_id;
                $data['footer_id'] = $content_details->footer_id;

                if (!empty($content_details->header_id)) 
                {
                    $data['header_content'] = $this->content_model->getContentdata($content_details->header_id);
                }
                if (!empty($content_details->left_sidebar_id)) 
                {
                    $data['left_sidebar_content'] = $this->content_model->getContentdata($content_details->left_sidebar_id);
                }
                if (!empty($content_details->right_sidebar_id)) 
                {
                    $data['right_sidebar_content'] = $this->content_model->getContentdata($content_details->right_sidebar_id);
                }
                if (!empty($content_details->footer_id)) 
                {
                    $data['footer_content'] = $this->content_model->getContentdata($content_details->footer_id);
                }
                $data['selected_language'] = $selected_language = (!empty($this->uri->segment(1)) ? $this->uri->segment(1)  : 'inter');
                $data['title_column'] = $title_column = 'title_'.$selected_language; 
                $data['description_column'] = 'description_'.$selected_language; 
                $data['short_description_column'] = 'short_description_'.$selected_language; 
                $data['meta_title_column'] = 'meta_title_'.$selected_language; 
                $data['meta_description_column'] = 'meta_description_'.$selected_language; 
                $data['page_title'] = (isset($content_details->{$title_column}) ? $content_details->{$title_column}  : '');
                $data["language_data"]  = $this->content_model->getLanguageListForContent($site_details->id)->result();
                $data['taxonomy_data'] = $this->content_model->taxonomyList($content_details->content_type_key);
                $data['content_type_data'] = $this->content_model->getContentTypedata($content_details->content_type_key,$site_details->id);
                $data['footer_content_data'] = $this->content_model->getContentWidthContentTypedata($site_details->id,'FOOTER');
                $data['header_content_data'] = $this->content_model->getContentWidthContentTypedata($site_details->id,'HEADER');
                $data['left_content_data'] = $this->content_model->getContentWidthContentTypedata($site_details->id,'LEFT_SIDEBAR');
                $data['right_content_data'] = $this->content_model->getContentWidthContentTypedata($site_details->id,'RIGHT_SIDEBAR');
                $data['parent_pages'] = (strtoupper((string) $content_details->content_type_key) === 'PAGES' && function_exists('mgv_page_parent_choices')) ? mgv_page_parent_choices($site_details->id, $id) : array();
                $data["comments_data"]  = $this->comment_model->getCommentList(array('site_id'=>$site_details->id,'content_id'=>$id))->result();
                $data["getActiveUserdata"] = $this->content_model->getActiveUserdata();
                if(file_exists(UPLOAD_DIR.get_site_folder().'/css/'.$m_subdomain.'-'.$id.'.css'))
                { 
                $data['custom_css'] = file_get_contents(UPLOAD_DIR.get_site_folder().'/css/'.$m_subdomain.'-'.$id.'.css');
                }

                $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/cms/manage_content', $data);  
        }
        else
        {
            redirect(site_url('qm/site/'.$m_subdomain.'/cms/PAGES'));
        }
    }


    
    /**
     * This function delete content record.
     *
     * @param integer $id id contain content  of content which will be delete.
     * @param integer $site_id site_id contain id of content which will be delete.
     * 
     * @author Pawan Patidar
     * @return true and false of delete content 
    */

    function delete($m_subdomain,$module_key,$content_type_key,$id) 
    {   
        if (mgv_ecommerce_content_type($content_type_key))
        {
            redirect(site_url('qm/site/'.$m_subdomain.'/cms/pages'));
        }

        $is_allow = is_action_allow('p_delete_content','CMS');
    
        if(!empty($is_allow) && $is_allow == 1)
        {
            $content_details = $this->db->select('*')->where('id', $id)->get('content')->row();
      
            if ($content_details->id == $id) 
            {
                if (strtoupper((string) $content_details->content_type_key) === 'PAGES' && function_exists('mgv_reparent_page_children'))
                {
                    mgv_reparent_page_children($id);
                }
                $is_delete = $this->db->where('id', $id)->delete('content');
            }    

            if (!empty($is_delete)) 
            {

                echo json_encode(['status' => 201, 'msg' =>  lang('qmcore_msg_delete_success'),'msg_type'=>get_alert_message_type(),'url' => $_SERVER['HTTP_REFERER']]);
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
            $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/error_permission', $data);
        }

    }



    /**
     * This function update focus keywords details record.
     * 
     * @author Pawan Patidar
     * @return id of updated focus keywords details
    */

    function add_update_focus_keywords($m_subdomain,$content_id) 
    {   
            $raw = $this->input->post('focus_keyword');
            if ($raw === NULL)
            {
                $raw = $this->input->post('focus_keywords');
            }
            if (is_array($raw))
            {
                $raw = isset($raw[0]) ? $raw[0] : '';
            }

            $focus_keyword = trim((string) $raw);
            if (strpos($focus_keyword, ',') !== FALSE)
            {
                $focus_keyword_parts = explode(',', $focus_keyword);
                $focus_keyword = trim($focus_keyword_parts[0]);
            }

            $this->content_model->updateContentdata(array('focus_keywords' => ($focus_keyword !== '' ? $focus_keyword : NULL)), $content_id);
            echo json_encode(['focus_keywords' => $focus_keyword]);  
            exit();
    }

    /**
     * This function update content meta details record.
     * 
     * @author Pawan Patidar
     * @return id of updated content meta details
    */

    function update_content_meta_details($selected_language,$m_subdomain,$content_id) 
    {   
        $this->form_validation->set_rules('meta_title', '', 'required', array('required' => lang('cms_content_msg_meta_title_required')));
        $this->form_validation->set_rules('meta_description', '', 'required', array('required' => lang('cms_content_msg_meta_desc_required')));

        if ($this->form_validation->run() == true) 
        {
            $meta_title_column = 'meta_title_'.$selected_language; 
            $meta_description_column = 'meta_description_'.$selected_language; 
            $content_details[$meta_title_column] =   (!empty($this->input->post('meta_title')) ? $this->input->post('meta_title') : '' );
            $content_details[$meta_description_column] =  (!empty($this->input->post('meta_description')) ? $this->input->post('meta_description') : '' );
            $content_details['updated_at'] = date('y-m-d H:i:s');
         
            $is_update = $this->content_model->updateContentdata($content_details,$content_id);
            
            if (!empty($is_update)) 
            {
                $url = base_url($_POST['redirect_url']);
                echo json_encode(['status' => 201, 'msg' => lang('qmcore_msg_update_success'),'msg_type'=>get_alert_message_type(),'url' => $url]);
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
     * This function update content layout details record.
     * 
     * @author Pawan Patidar
     * @return id of updated content layout details
    */

    function update_content_layout_details($m_subdomain,$content_id) 
    {

        if(!empty($_POST))
        {

            $content_details['header_id'] = (!empty($this->input->post('header_id')) ? $this->input->post('header_id') : 0 );
            $content_details['footer_id'] = (!empty($this->input->post('footer_id')) ? $this->input->post('footer_id') : 0 ); 
            $content_details['left_sidebar_id'] = (!empty($this->input->post('left_sidebar_id')) ? $this->input->post('left_sidebar_id') : 0 );
            $content_details['right_sidebar_id'] = (!empty($this->input->post('right_sidebar_id')) ? $this->input->post('right_sidebar_id') : 0 ); 

            $is_update = $this->content_model->updateContentdata($content_details,$content_id);
            
            if (!empty($is_update)) 
            {
                  
                    echo json_encode(['status' => 200, 'msg' => lang('qmcore_msg_update_success'),'msg_type'=>get_alert_message_type()]);
                    exit();
            }
            else
            {
                    echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
                    exit();
            }

        }
     
    }

    function update_content_page_attributes($m_subdomain,$content_id)
    {
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        $content_data = $this->content_model->getContentdata($content_id);
        if (empty($content_data) || strtoupper((string) $content_data->content_type_key) !== 'PAGES')
        {
            echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);
            exit();
        }

        if(!empty($_POST))
        {
            $parent_id = 0;
            if (empty($content_data->homepage) && function_exists('mgv_sanitize_page_parent'))
            {
                $parent_id = mgv_sanitize_page_parent($content_id, $this->input->post('parent_id'), $site_details->id);
            }
            $content_details = array(
                'parent_id' => $parent_id,
                'content_order' => (int) $this->input->post('content_order'),
                'updated_at' => date('Y-m-d H:i:s'),
            );
            $is_update = $this->content_model->updateContentdata($content_details,$content_id);
            if (!empty($is_update))
            {
                if (function_exists('mgv_update_menu_permalinks'))
                {
                    mgv_update_menu_permalinks();
                }
                $redirect = ! empty($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : site_url('qm/site/'.$m_subdomain.'/cms/pages/manage/'.$content_id);
                echo json_encode(['status' => 201, 'msg' => lang('qmcore_msg_update_success'),'msg_type'=>get_alert_message_type(),'url' => $redirect]);
                exit();
            }

            echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);
            exit();
        }
    }


    /**
     * This function update content featured img details record.
     * 
     * @author Pawan Patidar
     * @return id of updated content featured img details
    */

    function update_content_featured_img_details($m_subdomain,$content_id) 
    {
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        $content_data = $this->content_model->getContentdata($content_id); 

        if(!empty($_POST['image_id']))
        { 
            $content_details['featured_img'] = $this->input->post('image_id');

            $is_update = $this->content_model->updateContentdata($content_details,$content_id);
            
            if (!empty($is_update)) 
            {
                echo json_encode(['status' => 200, 'msg' => lang('qmcore_msg_update_success'),'msg_type'=>get_alert_message_type()]);
                exit();
            }
            else
            {
                    echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
                    exit();
            }
        }
    }

      /**
     * This function update content featured img details record.
     * 
     * @author Pawan Patidar
     * @return id of updated content featured img details
    */

    function publishImmediatelyUpdate() 
    {
        if(!empty($_POST['created_at']))
        { 
            $content_details['created_at'] = $this->input->post('created_at');
          
            $is_update = $this->content_model->updateContentdata($content_details,$_POST['content_id']);
            
            if (!empty($is_update)) 
            {
                echo json_encode(['status' => 200, 'msg' => lang('qmcore_msg_update_success'),'msg_type'=>get_alert_message_type()]);
                exit();
            }
            else
            {
                echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
                exit();
            }
        }
    }


        /**
     * This function update content basic details record.
     * 
     * @author Pawan Patidar
     * @return id of updated content basic details
    */

    function update_content_basic_details($m_subdomain,$content_id) 
    {
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        $content_data = $this->content_model->getContentdata($content_id); 
        $content_type_data = $this->content_model->getContentTypedata($content_data->content_type_key,$site_details->id);
        $data['selected_language'] = $selected_language = (function_exists('get_lang') && get_lang() !== '') ? get_lang() : 'inter';
        if ( ! $this->db->field_exists('title_'.$selected_language, 'content'))
        {
            $selected_language = 'inter';
            $data['selected_language'] = $selected_language;
        }
        $title_column = 'title_'.$selected_language; 
    
        if(!empty($_POST))
        { 
  
            $this->form_validation->set_rules('title', lang('title'), 'required', array('required' => lang('cms_content_msg_title_required')));
          
            if ($this->form_validation->run() == true) 
            {
                if (!empty($content_type_data->allow_slug)) 
                {
                 
                    if (!empty($_POST['slug'])) 
                    {
                        $check = $this->content_model->checkContentSlugExist(array('slug' => $_POST['slug']),$content_id);
                    
                        if(!empty($check))
                        {
                            echo json_encode(['status' => 400, 'msg' => lang('cms_content_msg_slug_already_used'), 'msg_type'=>get_alert_message_type()]);  
                            exit();
                        }
                    }
                    
                    if (empty($_POST['slug'])) 
                    {
                        echo json_encode(['status' => 400, 'msg' => lang('cms_content_msg_slug_required'), 'msg_type'=>get_alert_message_type()]);  
                        exit();
                    }
                    $content_details['slug'] = (!empty($this->input->post('slug')) ? $this->input->post('slug') : NULL );
                }
                $content_details[$title_column] = $this->input->post('title');
                $content_details['site_id'] = $site_details->id;
                $content_details['m_sub_domain'] = $site_details->m_sub_domain;
                $content_details['updated_at'] = date('Y-m-d H:i:s');
           
           
                $is_update = $this->content_model->updateContentdata($content_details,$content_id);
            
                if (!empty($is_update)) 
                {
                    if (function_exists('mgv_update_menu_permalinks'))
                    {
                        mgv_update_menu_permalinks();
                    }
                   
                    if (!empty($_POST['slug'])) 
                    {
                        echo json_encode(['status' => 200, 'msg' => lang('qmcore_msg_update_success'),'msg_type'=>get_alert_message_type(),'slug'=>$_POST['slug']]);
                        exit();
                    }
                    else
                    {
                        echo json_encode(['status' => 200, 'msg' => lang('qmcore_msg_update_success'),'msg_type'=>get_alert_message_type()]);
                        exit();
                    }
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
     * This function update tagged lang details tagged_lang record.
     * 
     * @author Pawan Patidar
     * @return id of updated tagged_lang details tagged_lang
    */

    function update_tagged_lang_details($m_subdomain,$content_id) 
    {
        if(!empty($_POST))
        { 
            $this->form_validation->set_rules('tagged_lang[]', lang('tagged_lang'), 'required', array('required' => lang('cms_content_msg_tagged_lang_required')));
            if ($this->form_validation->run() == true) 
            {
                $tagged_lang = implode(',',$_POST['tagged_lang']);

                $is_update = $this->content_model->updateContentdata(array('tagged_lang' => $tagged_lang),$content_id);
            
                if (!empty($is_update)) 
                {
                   
                    echo json_encode(['status' => 200, 'msg' => lang('qmcore_msg_update_success'),'msg_type'=>get_alert_message_type()]);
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
     * This function update content details content format record.
     * 
     * @author Pawan Patidar
     * @return id of updated content details content format
    */

    function update_content_content_format_details($m_subdomain,$content_id) 
    {
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        $content_data = $this->content_model->getContentdata($content_id); 
        $selected_language = (!empty($this->uri->segment(1)) ? $this->uri->segment(1)  : 'inter');
        $title_column = 'title_'.$selected_language; 
        $description_column = 'description_'.$selected_language; 
        $short_description_column = 'short_description_'.$selected_language; 
        if(!empty($_POST))
        { 
            $this->form_validation->set_rules('title', lang('title'), 'required', array('required' => lang('cms_content_msg_title_required')));
            $this->form_validation->set_rules('content_description', lang('content_description'), 'required', array('required' => lang('cms_content_msg_description_required')));
          
            if ($this->form_validation->run() == true) 
            {
                $content_details[$title_column] = $this->input->post('title');
                $content_details[$description_column] = (!empty($this->input->post('content_description')) ? $this->input->post('content_description') : '' );
                if (empty($content_data->original_content)) 
                {
                    $content_details['original_content'] = (!empty($content_data->{$description_column}) ? $content_data->{$description_column} : '' );
                }
                $content_details[$short_description_column] = (!empty($this->input->post('short_description')) ? $this->input->post('short_description') : '' );
                $content_details['updated_at'] = date('Y-m-d H:i:s');
           
           
                $is_update = $this->content_model->updateContentdata($content_details,$content_id);
            
                if (!empty($is_update)) 
                {
                   
                    echo json_encode(['status' => 200, 'msg' => lang('qmcore_msg_update_success'),'msg_type'=>get_alert_message_type()]);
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
     * This function update content details record.
     * 
     * @author Pawan Patidar
     * @return id of updated content details
    */

    function update_content_taxonomy_details($m_subdomain,$content_id) 
    {
        
        if (!empty($_POST['taxonomy_data'])) {
            $this->content_model->deleteContentTaxonomy($content_id);   
            foreach ($_POST['taxonomy_data'] as $content_type => $taxonomy_data) {
                $taxonomy_content_data['content_id'] = $content_id;
                $taxonomy_content_data['content_type_key'] = strtoupper($content_type);
                if (!empty($taxonomy_data)) 
                {
                    foreach ($taxonomy_data as $taxonomy_key => $taxonomy_list) 
                    {
                        $taxonomy_content_data['taxonomy_key'] = $taxonomy_key;
                        foreach ($taxonomy_list as $taxonomy_list_id => $taxonomy) {
                            $taxonomy_content_data['taxonomy_list_id'] = $taxonomy_list_id;
                            $is_update = $this->content_model->addContentTaxonomyList($taxonomy_content_data);  
                        }
                    }
                }
               
            }
         
        }
        if (!empty($is_update)) 
        {
            echo json_encode(['status' => 200, 'msg' => lang('qmcore_msg_update_success'),'msg_type'=>get_alert_message_type()]);
            exit();
        }
        else
        {
            echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
            exit();
        }
           
    }


    /**
     * This function update content details record.
     * 
     * @author Pawan Patidar
     * @return id of updated content details
    */

    function update_content_details($m_subdomain,$content_id) 
    {

        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        $content_data = $this->content_model->getContentdata($content_id); 

        if(!empty($_POST))
        { 
  
            $this->form_validation->set_rules('title', lang('title'), 'required', array('required' => lang('cms_content_msg_title_required')));
          
            if ($this->form_validation->run() == true) 
            {
                if (!empty($_POST['slug'])) 
                {
                    $check = $this->content_model->checkContentSlugExist(array('slug' => $_POST['slug']),$content_id);
                   
                    if(!empty($check))
                    {
                        echo json_encode(['status' => 400, 'msg' => msg('cms_content_msg_slug_already_used'), 'msg_type'=>get_alert_message_type()]);  
                        exit();
                    }
                }
                
                $content_details['title'] = $this->input->post('title');
                $content_details['slug'] = (!empty($this->input->post('slug')) ? $this->input->post('slug') : NULL );
                $content_details['description'] = (!empty($this->input->post('description')) ? $this->input->post('description') : '' );
                $content_details['meta_title'] =   (!empty($this->input->post('meta_title')) ? $this->input->post('meta_title') : '' );
                $content_details['meta_description'] =  (!empty($this->input->post('meta_description')) ? $this->input->post('meta_description') : '' );
                $content_details['site_id'] = $site_details->id;
                $content_details['m_sub_domain'] = $site_details->m_sub_domain;
                $content_details['created_at'] = $this->input->post('created_at');
                if (!empty($_POST['homepage'])) 
                {
                    $this->content_model->resetActiveHomePageSettingdata($site_details->id);
                    $content_details['homepage'] = $this->input->post('homepage');
                }
                if (!empty($_POST['header_id'])) 
                {
                    $content_details['header_id'] = $this->input->post('header_id');
     
                }
                if (!empty($_POST['footer_id'])) 
                {
                    $content_details['footer_id'] = $this->input->post('footer_id');
                }
                if (!empty($_POST['image_id'])) 
                {
                    $content_details['featured_img'] = $this->input->post('image_id');
    
                }
                $content_details['left_sidebar_id'] = (!empty($this->input->post('left_sidebar_id')) ? $this->input->post('left_sidebar_id') : 0 );
                $content_details['right_sidebar_id'] = (!empty($this->input->post('right_sidebar_id')) ? $this->input->post('right_sidebar_id') : 0 ); 
                $content_details['display_featured_img'] = (!empty($this->input->post('display_featured_img')) ? $this->input->post('display_featured_img') : '0' );
                if (!empty($_POST['display_description_on_single_content'])) 
                {
                $content_details['display_description_on_single_content'] = (!empty($this->input->post('display_description_on_single_content')) ? $this->input->post('display_description_on_single_content') : '0' );
                }
                if (!empty($_POST['display_title_on_single_content'])) 
                {
                    $content_details['display_title_on_single_content'] = (!empty($this->input->post('display_title_on_single_content')) ? $this->input->post('display_title_on_single_content') : '0' );
                }
                $content_details['created_by'] = 1;
                $content_details['updated_by'] =1;
                if (!empty($content_data->content_type_key) && strtoupper($content_data->content_type_key) === 'PAGES' && $this->db->field_exists('parent_id', 'content'))
                {
                    $content_details['parent_id'] = (!empty($this->input->post('homepage')) || !empty($content_data->homepage)) ? 0 : (function_exists('mgv_sanitize_page_parent') ? mgv_sanitize_page_parent($content_id, $this->input->post('parent_id'), $site_details->id) : (int) $this->input->post('parent_id'));
                    if ($this->input->post('content_order') !== NULL && $this->input->post('content_order') !== '')
                    {
                        $content_details['content_order'] = (int) $this->input->post('content_order');
                    }
                }
             
                $is_update = $this->content_model->updateContentdata($content_details,$content_id);
            
                if (!empty($is_update)) 
                {
                    if (!empty($_POST['taxonomy_data'])) {
                        $this->content_model->deleteContentTaxonomy($content_id);   
                        foreach ($_POST['taxonomy_data'] as $content_type => $taxonomy_data) {
                            $taxonomy_content_data['content_id'] = $content_id;
                            $taxonomy_content_data['content_type_key'] = strtoupper($content_type);
                            if (!empty($taxonomy_data)) 
                            {
                                foreach ($taxonomy_data as $taxonomy_key => $taxonomy_list) 
                                {
                                    $taxonomy_content_data['taxonomy_key'] = $taxonomy_key;
                                    foreach ($taxonomy_list as $taxonomy_list_id => $taxonomy) {
                                        $taxonomy_content_data['taxonomy_list_id'] = $taxonomy_list_id;
                                        $this->content_model->addContentTaxonomyList($taxonomy_content_data);  
                                    }
                                }
                            }
                           
                        }
                     
                    }
            
                    $url = base_url($_POST['redirect_url']);
                    echo json_encode(['status' => 201, 'msg' => lang('qmcore_msg_update_success'),'msg_type'=>get_alert_message_type(),'url' => $url]);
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
     * This function update content components new tab meta record.
     * 
     * @author Pawan Patidar
     * @return id of updateed content new tab components
    */

    function update_content_components_tab_meta($m_subdomain,$component_key,$content_id) 
    {
      
        $content_data = $this->content_model->getContentdata($content_id); 
        if (!empty($_POST['component_setup_value'])) 
        {
            $comp_meta_value = 'comp_meta_value_'.$_POST['selected_language'];
            $this->content_model->resetContentComponentSetupdata($_POST['component_id'],$_POST['selected_language']);
            $components_setup = array();
            foreach ($_POST['component_setup_value'] as $id => $component_setup_value) 
            {
                
                $content_component_meta = $this->content_model->getContentComponentMeta($id);
                
              

                
                if ($content_component_meta->component_setup_type == 'IMAGE') 
                {
                    
                        $image_data = array(); 
                        if (!empty($component_setup_value)) 
                        {
                   

                            if ($content_component_meta->level == '1') 
                            {
                                $image_data['image_data'] = $this->content_model->getImageByID($component_setup_value);
                            }
                            else
                            {

                                $parent_content_component_meta = $this->content_model->getParentContentComponentMeta($content_component_meta->parent_key);


                                if ($parent_content_component_meta->component_setup_type == 'GROUP') 
                                {
                                    $image_data['image_data'] = $this->content_model->getImageByID($component_setup_value);
                                }
                                else
                                {
                                    foreach ($component_setup_value as $key => $component_setup_val) {

                                        $image_data[$key]['image_data'] = $this->content_model->getImageByID($component_setup_val);
                                    
                                    } 
                                }

                            
                            }

                        }

                        $components_setup[$comp_meta_value] = json_encode($image_data);

                }
                else if($content_component_meta->component_setup_type == 'TABLE')
                {
                            
                    $table_data = array(); 
                    if (!empty($component_setup_value)) 
                    {
                        

                        if ($content_component_meta->level == '1') 
                        {
                            $table_data['table_data'] = $component_setup_value;
                            $table_data['table_class'] = $_POST['table_class_component_setup_value'][$id];
                        }
                        else
                        {

                            $parent_content_component_meta = $this->content_model->getParentContentComponentMeta($content_component_meta->parent_key);

                        
                            if ($parent_content_component_meta->component_setup_type == 'GROUP') 
                            {
                                $table_data['table_data'] = $component_setup_value;
                                $table_data['table_class'] = $_POST['table_class_component_setup_value'][$id];

                            }
                            else
                            {
                                foreach ($component_setup_value as $key => $component_setup_val) {



                                    $table_data[$key]['table_data'] = $component_setup_value;
                                    $table_data[$key]['table_class'] = $_POST['table_class_component_setup_value'][$id][$key];


                                
                                } 
                            }

                        }

                    }

                    $components_setup[$comp_meta_value] = json_encode($table_data);

                }
                else if($content_component_meta->component_setup_type == 'NAVIGATION_MENU')
                {

                    if (!empty($component_setup_value)) {
                   

                        if ($content_component_meta->level == '1') 
                        {
                            $menu_data = $this->content_model->getMenudata($component_setup_value);

                            $menu_item_data = $this->content_model->getMenuItemsdata($component_setup_value);
                            $menu_items_data_in_array = array();

                            foreach ($menu_item_data as $key => $menu_item) {

                                $child_menu_items_data = $this->content_model->getChildMenuItemsdata($component_setup_value,$menu_item->id);
                            
        
                                if (!empty($child_menu_items_data)) {
                                    $menu_item->child_menu_items_data =$child_menu_items_data; 
                            
                                }

                                $menu_items_data_in_array[] = $menu_item;
                
                            }


                            $navigation_menu_data = array();
                            $navigation_menu_data['menu_data'] = $menu_data;
                            $navigation_menu_data['menu_items_data'] = (!empty($menu_items_data_in_array) ? $menu_items_data_in_array : '' );

                        }
                        else
                        {
                            $parent_content_component_meta = $this->content_model->getParentContentComponentMeta($content_component_meta->parent_key);


                            if ($parent_content_component_meta->component_setup_type == 'GROUP') 
                            {

                                $menu_data = $this->content_model->getMenudata($component_setup_value);

                                $menu_item_data = $this->content_model->getMenuItemsdata($component_setup_value);
                                $menu_items_data_in_array = array();

                                foreach ($menu_item_data as $key => $menu_item) 
                                {

                                    $child_menu_items_data = $this->content_model->getChildMenuItemsdata($component_setup_value,$menu_item->id);
                                
            
                                    if (!empty($child_menu_items_data)) 
                                    {
                                        $menu_item->child_menu_items_data =$child_menu_items_data; 
                                    }

                                    $menu_items_data_in_array[] = $menu_item;
                    
                                }


                                $navigation_menu_data = array();
                                $navigation_menu_data['menu_data'] = $menu_data;
                                $navigation_menu_data['menu_items_data'] = (!empty($menu_items_data_in_array) ? $menu_items_data_in_array : '' );

                            }
                            else
                            {

                                $navigation_menu_data = array();
                                foreach ($component_setup_value as $key => $component_setup_val) 
                                {
                                
                                        $menu_data = $this->content_model->getMenudata($component_setup_val);

                                        $menu_item_data = $this->content_model->getMenuItemsdata($component_setup_val);
                                        $menu_items_data_in_array = array();
                                        
                                        foreach ($menu_item_data as $menu_item) 
                                        {

                                            $child_menu_items_data = $this->content_model->getChildMenuItemsdata($component_setup_val,$menu_item->id);
                                        
                    
                                            if (!empty($child_menu_items_data)) 
                                            {
                                                $menu_item->child_menu_items_data =$child_menu_items_data; 
                                        
                                            }

                                            $menu_items_data_in_array[] = $menu_item;
                            
                                        }

                                        
                                        $navigation_menu_data[$key]['menu_data'] = $menu_data;
                                        $navigation_menu_data[$key]['menu_items_data'] = (!empty($menu_items_data_in_array) ? $menu_items_data_in_array : '' );
                                }
                            }

                        }
                      
                        $components_setup[$comp_meta_value] = json_encode($navigation_menu_data);


                    }
                
                }
                else if($content_component_meta->component_setup_type == 'URL')
                {
                    $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);

                    if (is_array($component_setup_value)) 
                    {

                        $component_setup_values = array();
                        foreach ($component_setup_value as $key => $component_set_value) 
                        {

                            $url_link = (str_replace('{$base_url}/',(isset($_SERVER['HTTPS']) ? "https://" : "http://").getSiteurlBySiteId($site_details->id).'/',$component_set_value));
                            $url_link = (str_replace('{$lang}',get_lang(),$url_link));
                                      
                            $component_setup_values[$key] = $url_link;
                           
            
                        }

                        $components_setup[$comp_meta_value] = json_encode($component_setup_values);


                    }
                    else
                    {
                        $url_link = (str_replace('{$base_url}/',(isset($_SERVER['HTTPS']) ? "https://" : "http://").getSiteurlBySiteId($site_details->id).'/',$component_setup_value));
                        $url_link = (str_replace('{$lang}',get_lang(),$url_link));
                        $components_setup[$comp_meta_value] = json_encode($url_link);
                    }
                }
                else
                {

                    $components_setup['title_heading_type'] = (!empty($_POST['title_heading_type'][$id]) ? json_encode($_POST['title_heading_type'][$id]) : 0 );
                    $components_setup[$comp_meta_value] = (!empty($component_setup_value) ?  json_encode($component_setup_value) : NULL ); 
                }

                $is_update = $this->content_model->update_data('content_component_meta',$id,$components_setup);
            }
         

            if (!empty($is_update)) 
            {

                $this->content_model->updateContentdata(array('updated_at'=>date('Y-m-d H:i:s')),$content_id);  

                echo json_encode(['status' => 201, 'msg' => lang('cms_content_component_updated'),'msg_type'=>get_alert_message_type(),'url' => $_SERVER['HTTP_REFERER']]);
                exit();

            }
            else
            {
                 echo json_encode(['status' => 400, 'msg' => lang('updated_failed'), 'msg_type'=>get_alert_message_type()]);  
                exit();
            }
        }
  
    } 



    /**
     * This function update content components meta record.
     * 
     * @author Pawan Patidar
     * @return id of updateed content components
    */

    function update_content_components_meta($m_subdomain,$content_id) 
    {
        
        $content_data = $this->content_model->getContentdata($content_id); 
    
        if (!empty($_POST['component_setup_value'])) 
        {
            $comp_meta_value = 'comp_meta_value_'.$_POST['selected_language'];
            $this->content_model->resetContentComponentSetupdata($_POST['component_id'],$_POST['selected_language']);
            $components_setup = array();
            foreach ($_POST['component_setup_value'] as $id => $component_setup_value) 
            {
                
                $content_component_meta = $this->content_model->getContentComponentMeta($id);
                
              

                
                if ($content_component_meta->component_setup_type == 'IMAGE') 
                {
                    
                        $image_data = array(); 
                        if (!empty($component_setup_value)) 
                        {
                   

                            if ($content_component_meta->level == '1') 
                            {
                                $image_data['image_data'] = $this->content_model->getImageByID($component_setup_value);
                            }
                            else
                            {

                                $parent_content_component_meta = $this->content_model->getParentContentComponentMeta($content_component_meta->parent_key);


                                if ($parent_content_component_meta->component_setup_type == 'GROUP') 
                                {
                                    $image_data['image_data'] = $this->content_model->getImageByID($component_setup_value);
                                }
                                else
                                {
                                    foreach ($component_setup_value as $key => $component_setup_val) {

                                        $image_data[$key]['image_data'] = $this->content_model->getImageByID($component_setup_val);
                                    
                                    } 
                                }

                            
                            }

                        }

                        $components_setup[$comp_meta_value] = json_encode($image_data);

                }
                else if($content_component_meta->component_setup_type == 'TABLE')
                {

                    
                    $table_data = array(); 
                    if (!empty($component_setup_value)) 
                    {
                     

                        if ($content_component_meta->level == '1') 
                        {
                            $table_data['table_data'] = $component_setup_value;
                            $table_data['table_class'] = $_POST['table_class_component_setup_value'][$id];
                        }
                        else
                        {

                            $parent_content_component_meta = $this->content_model->getParentContentComponentMeta($content_component_meta->parent_key);

                       
                            if ($parent_content_component_meta->component_setup_type == 'GROUP') 
                            {
                                $table_data['table_data'] = $component_setup_value;
                                $table_data['table_class'] = $_POST['table_class_component_setup_value'][$id];

                            }
                            else
                            {
                                foreach ($component_setup_value as $key => $component_setup_val) {



                                    $table_data[$key]['table_data'] = $component_setup_value;
                                    $table_data[$key]['table_class'] = $_POST['table_class_component_setup_value'][$id][$key];


                                
                                } 
                            }

                        }

                    }

              
                    $components_setup[$comp_meta_value] = json_encode($table_data);



                   
                    
                }
                else if($content_component_meta->component_setup_type == 'VIDEO')
                {
                
                  
                        $video_data = array(); 
                        if (!empty($component_setup_value)) 
                        {
                   

                            if ($content_component_meta->level == '1') 
                            {
                                $video_data['video_data'] = $this->content_model->getVideoByID($component_setup_value);
                            }
                            else
                            {

                                $parent_content_component_meta = $this->content_model->getParentContentComponentMeta($content_component_meta->parent_key);


                                if ($parent_content_component_meta->component_setup_type == 'GROUP') 
                                {
                                    $video_data['video_data'] = $this->content_model->getVideoByID($component_setup_value);
                                }
                                else
                                {
                                    foreach ($component_setup_value as $key => $component_setup_val) {

                                        $video_data[$key]['video_data'] = $this->content_model->getVideoByID($component_setup_val);
                                    
                                    } 
                                }

                            
                            }

                        }
                  
                        $components_setup[$comp_meta_value] = json_encode($video_data);

                    }
                    else if($content_component_meta->component_setup_type == 'DOCUMENT')
                    {

                
                            $document_data = array(); 
                            if (!empty($component_setup_value)) 
                            {
                       
    
                                if ($content_component_meta->level == '1') 
                                {
                                    $document_data['document_data'] = $this->content_model->getDocByID($component_setup_value);
                                }
                                else
                                {
    
                                    $parent_content_component_meta = $this->content_model->getParentContentComponentMeta($content_component_meta->parent_key);
    
    
                                    if ($parent_content_component_meta->component_setup_type == 'GROUP') 
                                    {
                                        $document_data['document_data'] = $this->content_model->getDocByID($component_setup_value);
                                    }
                                    else
                                    {
                                        foreach ($component_setup_value as $key => $component_setup_val) {
    
                                            $document_data[$key]['document_data'] = $this->content_model->getDocByID($component_setup_val);
                                        
                                        } 
                                    }
    
                                
                                }
    
                            }
                      
                            $components_setup[$comp_meta_value] = json_encode($document_data);
    
           
             


                }
                else if($content_component_meta->component_setup_type == 'NAVIGATION_MENU')
                {

                    if (!empty($component_setup_value)) {
                   

                        if ($content_component_meta->level == '1') 
                        {
                            $menu_data = $this->content_model->getMenudata($component_setup_value);

                            $menu_item_data = $this->content_model->getMenuItemsdata($component_setup_value);
                            $menu_items_data_in_array = array();

                            foreach ($menu_item_data as $key => $menu_item) {

                                $child_menu_items_data = $this->content_model->getChildMenuItemsdata($component_setup_value,$menu_item->id);
                            
        
                                if (!empty($child_menu_items_data)) {
                                    $menu_item->child_menu_items_data =$child_menu_items_data; 
                            
                                }

                                $menu_items_data_in_array[] = $menu_item;
                
                            }


                            $navigation_menu_data = array();
                            $navigation_menu_data['menu_data'] = $menu_data;
                            $navigation_menu_data['menu_items_data'] = (!empty($menu_items_data_in_array) ? $menu_items_data_in_array : '' );

                        }
                        else
                        {
                            $parent_content_component_meta = $this->content_model->getParentContentComponentMeta($content_component_meta->parent_key);


                            if ($parent_content_component_meta->component_setup_type == 'GROUP') 
                            {

                                $menu_data = $this->content_model->getMenudata($component_setup_value);

                                $menu_item_data = $this->content_model->getMenuItemsdata($component_setup_value);
                                $menu_items_data_in_array = array();

                                foreach ($menu_item_data as $key => $menu_item) 
                                {

                                    $child_menu_items_data = $this->content_model->getChildMenuItemsdata($component_setup_value,$menu_item->id);
                                
            
                                    if (!empty($child_menu_items_data)) 
                                    {
                                        $menu_item->child_menu_items_data =$child_menu_items_data; 
                                    }

                                    $menu_items_data_in_array[] = $menu_item;
                    
                                }


                                $navigation_menu_data = array();
                                $navigation_menu_data['menu_data'] = $menu_data;
                                $navigation_menu_data['menu_items_data'] = (!empty($menu_items_data_in_array) ? $menu_items_data_in_array : '' );

                            }
                            else
                            {

                                $navigation_menu_data = array();
                                foreach ($component_setup_value as $key => $component_setup_val) 
                                {
                                
                                        $menu_data = $this->content_model->getMenudata($component_setup_val);

                                        $menu_item_data = $this->content_model->getMenuItemsdata($component_setup_val);
                                        $menu_items_data_in_array = array();
                                        
                                        foreach ($menu_item_data as $menu_item) 
                                        {

                                            $child_menu_items_data = $this->content_model->getChildMenuItemsdata($component_setup_val,$menu_item->id);
                                        
                    
                                            if (!empty($child_menu_items_data)) 
                                            {
                                                $menu_item->child_menu_items_data =$child_menu_items_data; 
                                        
                                            }

                                            $menu_items_data_in_array[] = $menu_item;
                            
                                        }

                                        
                                        $navigation_menu_data[$key]['menu_data'] = $menu_data;
                                        $navigation_menu_data[$key]['menu_items_data'] = (!empty($menu_items_data_in_array) ? $menu_items_data_in_array : '' );
                                }
                            }

                        }
                      
                        $components_setup[$comp_meta_value] = json_encode($navigation_menu_data);


                    }
                
                }
                else if($content_component_meta->component_setup_type == 'URL')
                {
                    $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);

                    if (is_array($component_setup_value)) 
                    {

                        $component_setup_values = array();
                        foreach ($component_setup_value as $key => $component_set_value) 
                        {

                            $url_link = (str_replace('{$base_url}/',(isset($_SERVER['HTTPS']) ? "https://" : "http://").getSiteurlBySiteId($site_details->id).'/',$component_set_value));
                            $url_link = (str_replace('{$lang}',get_lang(),$url_link));
                                      
                            $component_setup_values[$key] = $url_link;
                           
            
                        }

                        $components_setup[$comp_meta_value] = json_encode($component_setup_values);


                    }
                    else
                    {
                        $url_link = (str_replace('{$base_url}/',(isset($_SERVER['HTTPS']) ? "https://" : "http://").getSiteurlBySiteId($site_details->id).'/',$component_setup_value));
                        $url_link = (str_replace('{$lang}',get_lang(),$url_link));
                        $components_setup[$comp_meta_value] = json_encode($url_link);
                    }
                }
                else
                {

                    $components_setup['title_heading_type'] = (!empty($_POST['title_heading_type'][$id]) ? json_encode($_POST['title_heading_type'][$id]) : 0 );
                    $components_setup[$comp_meta_value] = (!empty($component_setup_value) ? json_encode($component_setup_value) : NULL );
                }

                
                 
                
                $is_update = $this->content_model->update_data('content_component_meta',$id,$components_setup);
            }
         

            if (!empty($is_update)) 
            {
                $this->content_model->updateContentdata(array('updated_at'=>date('Y-m-d H:i:s')),$content_id);  
                echo json_encode(['status' => 201, 'msg' => lang('cms_content_component_updated'),'msg_type'=>get_alert_message_type(),'url' => $_SERVER['HTTP_REFERER']]);
                exit();

            }
            else
            {
                 echo json_encode(['status' => 400, 'msg' => lang('updated_failed'), 'msg_type'=>get_alert_message_type()]);  
                exit();
            }
        }
  
    } 


    /**
     * This function delete content components record.
     *
     * 
     * @author Pawan Patidar
     * @return true and false of delete content components
    */

    function delete_content_components_meta() 
    {
    
        
        if (!empty($_POST['component_setup_value'])) 
        {
            
            $components_setup = array();
            foreach ($_POST['component_setup_value'] as $id => $component_setup_value) 
            {
                
                    $components_setup['component_setup_value']= json_encode($component_setup_value);
                    $is_update = $this->content_model->update_data('content_component_meta',$id,$components_setup);
            }

            if (!empty($is_update)) 
            {
            
                echo json_encode(['status' => 200, 'msg' => lang('cms_content_component_updated'),'msg_type'=>get_alert_message_type()]);
                exit();

            }
            else
            {
                    echo json_encode(['status' => 400, 'msg' => lang('updated_failed'), 'msg_type'=>get_alert_message_type()]);  
                exit();
            }
        }
    
    } 


    /**
     * This function delete taxonomy list record.
     *
     * @param integer $id id contain taxonomy List of taxonomy which will be delete.
     * @param integer $site_id site_id contain id of taxonomy which will be delete.
     * 
     * @author Pawan Patidar
     * @return true and false of delete taxonomy 
    */

    function delete_taxonomy_list($m_subdomain,$module_key,$content_type_key,$taxonomy_key,$id) 
    {   
   
        $taxonomy_list_details = $this->db->select('*')->from('taxonomy_list')->where('id', $id)->get()->row();
        if ($taxonomy_list_details->id == $id) 
        {

            $is_delete = $this->db->where('id', $id)->delete('taxonomy_list');
        }    

        if (!empty($is_delete)) 
        {
            
            $url = site_url('qm/site/'.$m_subdomain.'/cms/taxonomy-list/'.$content_type_key.'/'.$taxonomy_key.'/manage');

            echo json_encode(['status' => 201, 'msg' =>  lang('qmcore_msg_delete_success'),'msg_type'=>get_alert_message_type(),'url' => $url]);
            exit();

        }
        else
        {
            echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
            exit();
        }

    }


     /**
     * This function delete content component record.
     *
     * @param integer $component_id component_id contain component of component which will be delete.
     * 
     * @author Pawan Patidar
     * @return true and false of delete content component
    */

    function delete_content_component($m_subdomain,$component_id,$content_id) 
    {
      
        
        if (!empty($component_id)) 
        {


            $component_details = $this->content_model->getContentComponent($component_id);

          
            if ($component_details->id == $component_id) 
            {
                
                $is_delete = $this->content_model->deleteContentComponent($component_id);

                $this->content_model->deleteContentComponentMeta($component_id);
            }    

            if (!empty($is_delete)) 
            {
                $this->content_model->updateContentdata(array('updated_at'=>date('Y-m-d H:i:s')),$content_id);  

                $url = site_url('qm/site/'.$m_subdomain.'/cms/'.$component_details->content_type_key.'/manage/'.$content_id);
                echo json_encode(['status' => 201, 'msg' => lang('cms_content_component_msg_component_deleted'),'msg_type'=>get_alert_message_type(),'url' => $url]);
                exit();

            }
            else
            {
                    echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
                exit();
            }
        }
    
    } 



     /**
     * This function delete content Row record.
     *
     * @param integer $content_row_id content_row_id contain row of row which will be delete.
     * 
     * @author Pawan Patidar
     * @return true and false of delete content Row
    */

    function delete_content_row($m_subdomain,$content_row_id) 
    {
      
        if (!empty($content_row_id)) 
        {

            $component_row_details = $this->content_model->getContentRowdata($content_row_id);
            if (!empty($component_row_details)) 
            {
                
                $is_delete = $this->content_model->deleteContentRow($content_row_id);

                $component_details = $this->content_model->getRowContentComponent($content_row_id);

                if (!empty($component_details)) 
                {
                    $component_delete_details = $this->content_model->deleteContentComponentRow($content_row_id);
                        foreach ($component_details as $component_detail) 
                        {
                            $this->content_model->deleteContentComponentMeta($component_detail->id);
                        
                        }
                }
                                      
                if (!empty($is_delete)) 
                {
                    $this->content_model->updateContentdata(array('updated_at'=>date('Y-m-d H:i:s')),$component_row_details->content_id);  
                    echo json_encode(['status' => 201, 'msg' => lang('cms_content_row_msg_row_deleted'),'msg_type'=>get_alert_message_type(),'url' => $_SERVER['HTTP_REFERER']]);
                    exit();

                }
                else
                {
                        echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
                    exit();
                }
            }
        }
    
    } 



    /**
     * This function will display model of Copy Component 
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'copy_component_detail_model'
    */ 

    function copyContentComponentDetailsModel($component_id)
    {
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['redirect_url'] = $_POST['redirect_url'];
        $data['component_id'] = $component_id;
        $data['component_data'] = $this->content_model->getContentComponent($component_id);
        echo $this->load->view(ADMIN_THEME_PREFIX.$active_theme.'/cms/copy_component_detail_model', $data);
   }



   /**
     * This function will Copy Component 
     *
     * @author  Pawan Patidar
     * @return This will return true false
    */ 

    function copy_component_form_details($component_id)
    {
 
        $data['component_id'] = $component_id;
        $component_data = $this->content_model->getContentComponent($component_id);
        
        if(!empty($_POST))
        {   
           
            $this->form_validation->set_rules('component_key', lang('component_key'), 'required');
        
            if ($this->form_validation->run() == true) 
            {
               
                $component_details['component_key'] = $this->input->post('component_key');
                $component_details['status'] = (!empty($component_data->status) ? $component_data->status : '0' );
                $component_details['content_type_key'] = (!empty($component_data->content_type_key) ? strtoupper($component_data->content_type_key) : '' );
                $component_details['component_title_key'] = (!empty($component_data->component_title_key) ? $component_data->component_title_key : '' );
                $component_details['component_description_key'] = (!empty($component_data->component_description_key) ? $component_data->component_description_key : '' );
                $component_details['content_id'] =  (!empty($component_data->content_id) ? $component_data->content_id : '0' );
                $component_details['component_order'] = (!empty($component_data->component_order) ? $component_data->component_order : NULL );
                $component_details['site_id'] = (!empty($component_data->site_id) ? $component_data->site_id : '0' );
                $component_details['m_sub_domain'] = (!empty($component_data->m_sub_domain) ? $component_data->m_sub_domain : '' );
                $component_details['color_scheme_id'] = (!empty($component_data->color_scheme_id) ? $component_data->color_scheme_id : NULL );
                $component_details['content_row_id'] = (!empty($component_data->content_row_id) ? $component_data->content_row_id : '0' );

                $is_add_component_id = $this->content_model->addComponentForm('content_components',$component_details);
              
                if (!empty($is_add_component_id)) 
                {   
                    $contentAllComponentMetadetails =  $this->content_model->contentAllComponentMeta($component_id);
                 
                    foreach ($contentAllComponentMetadetails as $contentAllComponentMetadetail) {
                        $contentAllComponentMetadetail->content_component_id = $is_add_component_id;
                        $this->content_model->addComponentMeta($contentAllComponentMetadetail);
                 
                    }
                    $url = base_url($_POST['redirect_url']);
                    echo json_encode(['status' => 201, 'msg' => lang('component_copy_successfully'),'msg_type'=>get_alert_message_type(),'url' => $url]);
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
     *  This function will Check Content Slug
     *
     * @author  Pawan Patidar
     * @return This will return Check Content Slug
    */ 

    function check_unique_content_slug($content_id='') {
  
        if(!empty($_POST['slug']))
        { 
            $check = $this->content_model->checkContentSlugExist($_POST,$content_id);
          
            if (!empty($check)) 
            {
                echo json_encode(['status' => 400, 'msg' => lang('cms_content_msg_slug_already_used'), 'msg_type'=>get_alert_message_type()]);  
                exit();
            }
            else
            {
                echo json_encode(['status' => 201]);  
                exit(); 
            }
        }     
        else
        {
            echo json_encode(['status' => 400, 'msg' => lang('cms_content_msg_slug_required'), 'msg_type'=>get_alert_message_type()]);  
            exit();

        }
       
    }

    /**
     *  This function will Check taxonomy list Slug
     *
     * @author  Pawan Patidar
     * @return This will return Check taxonomy list Slug
    */ 

    function check_unique_taxonomy_list_slug($taxonomy_list_id='') {
  
        if(!empty($_POST['slug']))
        { 
            $check = $this->content_model->checkTaxonomyListSlugExist($_POST,$taxonomy_list_id);
          
            if (!empty($check)) 
            {
                echo json_encode(['status' => 400, 'msg' => lang('cms_content_msg_slug_already_used'), 'msg_type'=>get_alert_message_type()]);  
                exit();
            }
            else
            {
                echo json_encode(['status' => 201]);  
                exit(); 
            }
        }     
        else
        {
            echo json_encode(['status' => 400, 'msg' => lang('cms_content_msg_slug_required'), 'msg_type'=>get_alert_message_type()]);  
            exit();

        }
       
    }

     /**
     *  This function will Add content component sub fields
     *
     * @param integer $site_id  Use Condition for site wise content component 
     *
     * @author  Pawan Patidar
     * @return This will return Add and Update content component sub fields
    */ 


    function taxonomy_data_content_type_dropdowwn($taxonomy_id,$content_type_key) 
    {
        $options = '<option value="">'.lang('qmcore_dropdown_choose_text').'</option>';
        if (!empty($content_type_key)) {
            $taxonomy_data = $this->content_model->taxonomyList($content_type_key);
            foreach ($taxonomy_data as $taxonomy) {
                $taxonomy_list_data = $this->content_model->getTaxonomyList($taxonomy->content_type_key,$taxonomy->taxonomy_key);
               
                if (!empty($taxonomy_list_data))
                {
                    $options .= '<optgroup label="'.(!empty($taxonomy->taxonomy_title_key) ? htmlspecialchars(mgv_display_label($taxonomy->taxonomy_title_key), ENT_QUOTES, 'UTF-8') : '' ).'">';
                   
                    foreach ($taxonomy_list_data as $taxonomy_list) 
                    {
                 
                        $options .= '<option value="'.$taxonomy_list->id.'">'.(!empty($taxonomy_list->taxonomy_content) ? $taxonomy_list->taxonomy_content : '' ).'</option>';

                    }
                }
            }

        }
        
        echo $options;
        die();
    }


    /**
     * This function will update Component Order detail
     *
     * @param integer $content_id Use Condition for get content wise content 
     * @param integer $site_id Use Condition for get site wise content 
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'color_schema_detail_model'
    */ 

    function contentComponentOrderUpdate()
    {
        $content_component_ids = json_decode($_POST['content_component_ids']);

        if (!empty($content_component_ids)) 
        {
            
        
            $component_order = 1;
            foreach ($content_component_ids as $content_component_id) 
            {
            
                $is_update = $this->content_model->updateContentComponentOrder($content_component_id->id,array('component_order'=>$component_order,'content_row_id'=>$_POST['row_id']));
               
                $component_order++;
            }
          
            if (!empty($is_update)) {
               
              
                exit();

            }
            else
            {
                 echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
                  exit();
     
            }
        }
  
      
    }


    /**
     * This function delete content image record.
     *
     * @param int $id Use Condition for get content  
     * 
     * @author Pawan Patidar
     * @return true and false of delete content
    */
    
    function delete_content_image($id) {
        $content_details= $this->db->select('*')->from('content')->where('id', $id)->get()->row();
        if ($content_details->id == $id) 
        {
           $is_delete = $this->content_model->update_data('content',$id,array('featured_img'=>NULL));
        }    
        if (!empty($is_delete))
        {
            echo json_encode(['status' => 200, 'msg' =>  lang('content_featured_img_delete_successfully'),'msg_type'=>get_alert_message_type()]);
            exit();
        }
        else
        {
             echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
            exit();
        }

    }


    /**
     * This function will update Component Order detail
     *
     * @param integer $content_id Use Condition for get content wise content 
     * @param integer $site_id Use Condition for get site wise content 
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'color_schema_detail_model'
    */ 

    function contentRowOrderUpdate()
    {

        if (!empty($_POST['row_order'])) 
        {
            $row_order =1;
            foreach ($_POST['row_order'] as $content_row_id) 
            {
                $is_update = $this->content_model->updateContentRowOrder($content_row_id,array('row_order'=>$row_order));
          
                $row_order++;
            }
           
            if (!empty($is_update)) {
               
            
                echo json_encode(['status' => 200, 'msg' => lang('qm_content_msg_row_order_updated'),'msg_type'=>get_alert_message_type()]);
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
             echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
              exit();
 
        }
      
    }

        /**
     * This function will update Component status detail
     *
     * @param integer $content_component_id Use Condition for get content wise content 
     * @param integer $status Use Condition for get site wise content 
     *
     * @author  Pawan Patidar
    */ 

    function contentComponentStatusUpdate($content_component_id,$status)
    {


        $is_update = $this->content_model->updateContentComponentStatus($content_component_id,array('status'=>$status));

        
        if (!empty($is_update)) {
        
            echo json_encode(['status' => 200, 'msg' => lang('cms_content_component_msg_status_updated'),'msg_type'=>get_alert_message_type()]);
            exit();
        

        }
        else
        {
                echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
                exit();
    
        }

      
    }

        /**
     * This function will update Row status detail
     *
     * @param integer $content_row_id Use Condition for get content wise content 
     * @param integer $status Use Condition for get site wise content 
     *
     * @author  Pawan Patidar
    */ 

    function contentRowStatusUpdate($content_row_id,$status)
    {


        $is_update = $this->content_model->updateContentRowStatus($content_row_id,array('status'=>$status));

        
        if (!empty($is_update)) {
        
            echo json_encode(['status' => 200, 'msg' => lang('cms_content_msg_row_status_updated'),'msg_type'=>get_alert_message_type()]);
            exit();
        

        }
        else
        {
                echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
                exit();
    
        }

      
    }

    
    /**
     * This function will update Content status detail
     *
     * @param integer $content_id Use Condition for get content wise content 
     * @param integer $status Use Condition for get site wise content 
     *
     * @author  Pawan Patidar
    */ 

    function contentStatusUpdate($content_id,$status)
    {


        $is_update = $this->content_model->updateContentStatus($content_id,array('status'=>$status));

        
        if (!empty($is_update)) {
        
            $this->content_model->updateContentdata(array('updated_at'=>date('Y-m-d H:i:s')),$content_id);  

            echo json_encode(['status' => 200, 'msg' => lang('qmcore_msg_status_updated'),'msg_type'=>get_alert_message_type()]);
            exit();
        

        }
        else
        {
                echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
                exit();
    
        }

      
    }

    /**
     * This function will update Content homepage detail
     *
     * @param integer $content_id Use Condition for get content wise content 
     * @param integer $homepage Use Condition for get site wise content 
     *
     * @author  Pawan Patidar
    */ 

    function contentHomepageUpdate($content_id,$homepage)
    {

        $content_data = $this->content_model->getContentdata($content_id);  
        $this->content_model->resetActiveHomePageSettingdata($content_data->site_id);
        $homepage_update = array('homepage'=>$homepage);
        if (!empty($homepage) && $this->db->field_exists('parent_id', 'content'))
        {
            $homepage_update['parent_id'] = 0;
        }
        $is_update = $this->content_model->updateContentStatus($content_id,$homepage_update);

        
        if (!empty($is_update)) {
        
            $this->content_model->updateContentdata(array('updated_at'=>date('Y-m-d H:i:s')),$content_id);  
            echo json_encode(['status' => 200, 'msg' => lang('cms_content_homepage_msg_status_updated'),'msg_type'=>get_alert_message_type()]);
            exit();
        

        }
        else
        {
                echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
                exit();
    
        }

      
    }


    /**
     * This function will update Content Default detail
     *
     * @param integer $content_id Use Condition for get content wise content 
     * @param integer $content_type_key Use Condition for get content type key  wise content 
     * @param integer $homepage Use Condition for get site wise content 
     *
     * @author  Pawan Patidar
    */ 

    function contentDefaultUpdate($content_id,$content_type_key,$default_content)
    {

        $this->db->where('content_type_key',$content_type_key)->update('content',array('default_content'=>0));

        $is_update = $this->content_model->updateContentStatus($content_id,array('default_content'=>$default_content));

        
        if (!empty($is_update)) {
        
            $this->content_model->updateContentdata(array('updated_at'=>date('Y-m-d H:i:s')),$content_id);  
            echo json_encode(['status' => 200, 'msg' => lang('cms_content_default_marked'),'msg_type'=>get_alert_message_type()]);
            exit();
        

        }
        else
        {
                echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
                exit();
    
        }

      
    }


    

    /**
     * This function will update Content sitemap index detail
     *
     * @param integer $content_id Use Condition for get content wise content 
     * @param integer $sitemap_index Use Condition for get site sitemap index 
     *
     * @author  Pawan Patidar
    */ 

    function contentSitemapIndexUpdate($content_id,$sitemap_index)
    {

        $is_update = $this->content_model->updateContentStatus($content_id,array('sitemap_index'=>$sitemap_index));

        
        if (!empty($is_update)) {
        
            echo json_encode(['status' => 200, 'msg' => lang('cms_content_msg_indexed_in_sitemap'),'msg_type'=>get_alert_message_type()]);
            exit();
        

        }
        else
        {
                echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
                exit();
    
        }

      
    }
       /**
     * This function will update Type status detail
     *
     * @param integer $content_type_id Use Condition for get content wise content 
     * @param integer $status Use Condition for get site wise content 
     *
     * @author  Pawan Patidar
    */ 

    function contentTypeStatusUpdate($content_type_id,$status)
    {
        $content_type = $this->db->select('content_type_key')->get_where('content_types', array('id' => $content_type_id))->row();
        if (!empty($content_type->content_type_key) && mgv_ecommerce_content_type($content_type->content_type_key))
        {
            echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);
            exit();
        }

        $is_update = $this->content_model->updateContentTypeStatus($content_type_id,array('content_type_status'=>$status));

        
        if (!empty($is_update)) {
        
            echo json_encode(['status' => 200, 'msg' => lang('cms_content_type_msg_status_updated'),'msg_type'=>get_alert_message_type()]);
            exit();
        

        }
        else
        {
                echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
                exit();
    
        }

      
    }

       /**
     * This function will update Type Bookmark detail
     *
     * @param integer $content_type_id Use Condition for get content wise content 
     * @param integer $Bookmark Use Condition for get site wise content 
     *
     * @author  Pawan Patidar
    */ 

    function contentTypeBookmarkUpdate($content_type_id,$status)
    {


        $is_update = $this->content_model->updateContentTypeStatus($content_type_id,array('bookmark'=>$status));

        
        if (!empty($is_update)) {
        
            echo json_encode(['status' => 200, 'msg' => lang('cms_content_type_msg_bookmark_updated'),'msg_type'=>get_alert_message_type()]);
            exit();
        

        }
        else
        {
                echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
                exit();
    
        }

      
    }


    function oldContentRowCreated()
    {

        $content_data = $this->content_model->get_data('content','L');
        if (!empty($content_data)) 
        {   
            
            foreach ($content_data as $content) 
            {


                $content_row_data = $this->content_model->get_data('content_rows','S',array('content_id'=>$content->id,'site_id'=>$content->site_id));
                if (empty($content_row_data)) 
                {
                    $component_position = 'CONTENT';
                    if ($content->content_type_key == 'HEADER') {
                        $component_position = 'HEADER';
                    }
                    if ($content->content_type_key == 'FOOTER') {
                        $component_position = 'FOOTER';
                    }
                 
                    $content_row_details['content_id'] = $content->id;
                    $content_row_details['no_of_columns'] = '1';
                    $content_row_details['row_order'] = '1';
                    $content_row_details['status'] = '1';
                    $content_row_details['component_position'] = $component_position;
                    $content_row_details['col_1'] = '12';
                    $content_row_details['site_id'] = $content->site_id;
                    $content_row_details['m_sub_domain'] = (!empty($content->m_sub_domain) ? $content->m_sub_domain : NULL );

                    $content_row_id = $this->content_model->add_data('content_rows',$content_row_details);
                }
                else
                {
                    $content_row_id = $content_row_data->id;
                }


                 $this->db->update('content_components',array('content_row_id'=>$content_row_id),array('content_id'=>$content->id,'site_id'=>$content->site_id));
               
            }
          
        }

        echo 'Successfully updated Content Rows';
        die();
    }



    /**
     * This function delete content components meta record.
     * 
     * @author Pawan Patidar
     * @return id of deleted content components
    */

    function delete_content_component_meta($m_subdomain,$selected_language,$component_id) 
    {
        if (!empty($component_id)) 
        {

            $getContentComponentMeta = $this->content_model->getContentComponentMeta($component_id);

            if (!empty($getContentComponentMeta)) 
            {
            
                $is_delete = $this->content_model->resetContentComponentdata($component_id,$selected_language);

                if (!empty($is_delete)) {
            
                        echo json_encode(['status' => 200, 'msg' => lang('cms_content_component_msg_deleted'),'msg_type'=>get_alert_message_type()]);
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
                echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
                exit();
            }
            }
        }

    /**
     * This function will display model of create table library
     *
     * @param integer $table_type Use Condition for get site wise table library 
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'create_table_model'
    */ 

    function create_table_model($site_id,$field_id,$selected_language,$content_component_id,$check_child)
    {
        $site_id =   $this->encryption->decrypt($site_id);
        $default_site = get_site_data_by_site_id($site_id);
        $data['site_folder'] = get_site_folder($default_site->id);
        $data['site_id'] = $site_id;
        $data['check_child'] = $check_child;
        $data['table_hidden_id'] = $field_id;
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['selected_language'] = $selected_language;
        $data['component_data'] = $this->content_model->getContentComponentMeta($content_component_id);
        $data['content_component_id'] = $content_component_id;
  
        echo $this->load->view(ADMIN_THEME_PREFIX.$active_theme.'/cms/create_component_table_model', $data);
    }
  

    /**
     * This function will display model of create table library
     *
     * @param integer $table_type Use Condition for get site wise table library 
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'create_table_model'
    */ 

    function table_colum_data()
    {
        if (!empty($_POST['data_id'])) 
        {

            $row_post =  explode("_",$_POST['data_id'])[0];
            $col_post =  explode("_",$_POST['data_id'])[1];
         
    
            $content_component_id = $_POST['content_component_id'];
            $component_data = $this->content_model->getContentComponentMeta($content_component_id);



            $component_setup_value = 'comp_meta_value_'.$_POST['selected_language']; 
   
           
            $component_meta_value = json_decode($component_data->{$component_setup_value},true);
         
            if (!empty($component_meta_value)) 
            {
               
            
                if (!empty($_POST['check_child'])) 
                {
                    $table_data = json_decode($component_meta_value[$_POST['check_child']]['table_data'][1]);
                }
                else
                {
                    $table_data = json_decode($component_meta_value['table_data']);
                }
                
              
            
                if (!empty($table_data)) 
                {
                    $Rows = count($table_data);
                    $row = 1;
                    foreach ($table_data as $key => $table_row) 
                    {

                        
                            foreach ($table_row as $col_id => $table_col) 
                            {
                                

                                if (($row_post == $row) && ($col_post == $col_id))  {

                                    echo json_encode(['table_col_data' => $table_col, 'data_id' => $_POST['data_id']]);
                                    exit();
                                }

                            }
            
                            $Columns =  count((array)$table_row);
        
                        $row++;
                    }
        
                }
            }

        }
      
    }

    /**
     * This function will display of preview media image
     *
     * @param integer $image_type Use Condition for get site wise media library 
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'preview_create_table'
    */ 

    function preview_create_table($site_folder){
        $table_data = json_decode($_POST['table_data'],true);
        echo json_encode($table_data);
        exit();
       
    }


    /**
     * Updating Comment Status for the Super App.
     *
     * @author Pawan Patidar
     * @return This method will always return 1.
     *
     **/ 

     function commentStatusChange($id,$status) {
        $this->load->model('cms/comment_model');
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


    /**
     * This function will display add New Comments in Model
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'comment_detail_model'
    */ 

    function add_comments_model($content_id,$m_subdomain)
    {   
      
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['m_subdomain'] = $m_subdomain;
        $data['redirect_url'] = $_POST['redirect_url'];
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        $data['content_id'] = $content_id;
        $data["getActiveUserdata"] = $this->content_model->getActiveUserdata();
        echo $this->load->view(ADMIN_THEME_PREFIX.$active_theme.'/cms/comment_detail_model', $data);
    }



    function add_comments($m_subdomain,$content_id) 
    {
        $site_details = get_site_details_by_msubdomain($m_subdomain);
        if(!empty($_POST))
        {  

            $this->form_validation->set_rules('name', '', 'required', array('required' => lang('cms_com_msg_name_required')));
            $this->form_validation->set_rules('email', '', 'required', array('required' => lang('cms_com_msg_email_required')));
            $this->form_validation->set_rules('comment', '', 'required', array('required' => lang('cms_com_msg_comment_required')));
            if ($this->form_validation->run() == true) 
            {


                $comments_data['content_id'] = $this->input->post('content_id');
                $comments_data['name'] = (!empty($this->input->post('name')) ? $this->input->post('name') : null);
                $comments_data['email'] = (!empty($this->input->post('email')) ? $this->input->post('email') : null);
                $comments_data['website'] = (!empty($this->input->post('website')) ? $this->input->post('website') : null);
                $comments_data['comment'] = (!empty($this->input->post('comment')) ? $this->input->post('comment') : null);
                $comments_data['site_id'] = $site_details->id;
                $comments_data['m_sub_domain'] = $site_details->m_sub_domain;    
            
                $is_add = $this->content_model->addCommentFormData($comments_data);

                if (!empty($is_add)) 
                {   
                   
                    echo json_encode(['status' => 201, 'msg' => lang('qm_comment_added_successfully'),'msg_type'=>get_alert_message_type(),'url'=>$_SERVER['HTTP_REFERER']]);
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


    /**
     * This function Add Custom Css details record.
     * 
     * @author Pawan Patidar
     * @return id of insert Custom Css details
    */

    function add_custom_css($m_subdomain,$content_id) 
    {   

        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        $content = (!empty($_POST['custom_css']) ? $_POST['custom_css'] : '' );
        $document_root =  UPLOAD_DIR.get_site_folder().'/css';
        $file_name = $m_subdomain.'-'.$content_id.'.css';
        $fp = fopen($document_root."/".$file_name,"wb");
        fwrite($fp,$content);
        fclose($fp);
        echo json_encode(['status' => 201, 'msg' => lang('qmcore_msg_update_success'),'msg_type'=>get_alert_message_type(),'url'=>$_SERVER['HTTP_REFERER']]);
        exit();

    }



    /**
     * Adding/Updating Template custom css.
     *
     * @author Pawan Patidar
     * @return This method will always return 1.
     *
    **/ 
    
    function create_custom_css($m_subdomain) 
    {

        $data['getActiveTemplatedata'] = $getActiveTemplatedata = $this->content_model->getActiveTemplatedata();
        $ts_key = strtolower((!empty($getActiveTemplatedata->ts_key) ? $getActiveTemplatedata->ts_key : 'DEFAULT_TEMPLATE' ));
     
        $file_path = UPLOAD_DIR.$m_subdomain.'/css/'.$ts_key.'-style.css';
        if(!file_exists($file_path))
        { 
        
            if (!is_dir(UPLOAD_DIR.$m_subdomain.'/css'))
            {
                @mkdir(UPLOAD_DIR.$m_subdomain.'/css', 0777, TRUE);
            }

            fopen($file_path, "w");
        } 
   
        if(!empty($_POST))
        {
            $this->form_validation->set_rules('custom_css', lang('custom_css'), 'required', array('required' => lang('theme_msg_custom_css_required'))); 

            if ($this->form_validation->run() == true) 
            {
                $upload_path = './'.$file_path;
                $custom_css = $_POST['custom_css'];

              

                $file = fopen($upload_path, "w");
      
                if ($file) {
                    fwrite($file,$custom_css);
                    fclose($file);

                    $url = site_url('qm/site/'.$m_subdomain.'/cms/template/custom-css');
                    echo json_encode(['status' => 200, 'msg' => lang('qmcore_msg_update_success'),'msg_type'=>get_alert_message_type(),'url' => $url]);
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

        $data['page_title'] = lang('cms_themes_custom_css');
        $data['m_subdomain'] = $m_subdomain;
        $data['ts_key'] = $ts_key;
        $data['file_path'] = $file_path;
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        mgv_attach_site_settings_context($data, 'custom_css');
        $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/cms/create_custom_css', $data);
    }


    /**
     * Adding/Updating create combine css.
     *
     * @author Pawan Patidar
     * @return This method will always return 1.
     *
    **/ 

    function create_combine_css($m_subdomain,$id) 
    {
    
        $this->load->helper('combine_file');
        $is_added =  combine_css_helper($id,$m_subdomain);
        if ($is_added) 
        {
            echo json_encode(['status' => 200, 'msg' => lang('combine_css_msg_update_success'),'msg_type'=>get_alert_message_type()]);
            exit();
        }
        else
        {
            echo json_encode(['status' => 400, 'msg' => lang('cms_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
            exit();
        }
    }


    /**
     * This function will display add New Web Story Sliders in Model
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'web_story_sliders_model'
    */ 

    function add_web_story_sliders_model($m_subdomain,$content_id)
    {   
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['site_details'] = get_site_details_by_msubdomain($m_subdomain);
        $data['m_subdomain'] = $m_subdomain;
        $data['content_id'] = $content_id;
        echo $this->load->view(ADMIN_THEME_PREFIX.$active_theme.'/cms/web_story_sliders_model', $data);
    }


    /**
     * This function will display edit New Web Story Sliders in Model
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'edit_web_story_sliders_model'
    */ 

    function edit_web_story_sliders_model($m_subdomain,$content_id,$web_story_slide_id)
    {   
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['site_details'] = get_site_details_by_msubdomain($m_subdomain);
        $data['m_subdomain'] = $m_subdomain;
        $data['content_id'] = $content_id;
        $data['web_story_slide_id'] = $web_story_slide_id;
        $data['web_story_slide_details'] = $this->db->where('content_id',$content_id)->where('id',$web_story_slide_id)->get('web_story_slides')->row();
        echo $this->load->view(ADMIN_THEME_PREFIX.$active_theme.'/cms/edit_web_story_sliders_model', $data);
    }


    function add_web_story_slide($m_subdomain,$content_id) 
    {
      
        $site_details = get_site_details_by_msubdomain($m_subdomain);
        if(!empty($_POST))
        {  
        
            $this->form_validation->set_rules('title', '', 'required', array('required' => lang('cms_ws_title_req')));
           
            if ($this->form_validation->run() == true) 
            {
                $web_story_data['content_id'] = $content_id;
                $web_story_data['status'] = '1';
                $web_story_data['title'] = (!empty($this->input->post('title')) ? $this->input->post('title') : null);
                $web_story_data['slide_order'] = (!empty($this->input->post('slide_order')) ? $this->input->post('slide_order') : 0);
                $web_story_data['description'] = (!empty($this->input->post('description')) ? $this->input->post('description') : null);
                $web_story_data['ws_image'] = (!empty($this->input->post('image_id')) ? $this->input->post('image_id') : null);
                $web_story_data['font_size_title'] = (!empty($this->input->post('font_size_title')) ? $this->input->post('font_size_title') : null);
                $web_story_data['font_size_desc'] = (!empty($this->input->post('font_size_desc')) ? $this->input->post('font_size_desc') : null);
                $web_story_data['bg_title'] = (!empty($this->input->post('bg_title')) ? $this->input->post('bg_title') : null);
                $web_story_data['bg_desc'] = (!empty($this->input->post('bg_desc')) ? $this->input->post('bg_desc') : null);
                $web_story_data['color_title'] = (!empty($this->input->post('color_title')) ? $this->input->post('color_title') : null);
                $web_story_data['color_desc'] = (!empty($this->input->post('color_desc')) ? $this->input->post('color_desc') : null);
                

                $is_add = $this->content_model->addWebStoryData($web_story_data);

                if (!empty($is_add)) 
                {   
                   
                    echo json_encode(['status' => 201, 'msg' => lang('qmcore_msg_added_success'),'msg_type'=>get_alert_message_type(),'url'=>$_SERVER['HTTP_REFERER']]);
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



    function edit_web_story_slide($m_subdomain,$content_id,$web_story_slide_id) 
    {
      
        $site_details = get_site_details_by_msubdomain($m_subdomain);
        if(!empty($_POST))
        {  
          
        
            $this->form_validation->set_rules('title', '', 'required', array('required' => lang('cms_ws_title_req')));
           
            if ($this->form_validation->run() == true) 
            {
                $web_story_data['title'] = (!empty($this->input->post('title')) ? $this->input->post('title') : null);
                $web_story_data['slide_order'] = (!empty($this->input->post('slide_order')) ? $this->input->post('slide_order') : 0);
                $web_story_data['description'] = (!empty($this->input->post('description')) ? $this->input->post('description') : null);
                $web_story_data['ws_image'] = (!empty($this->input->post('image_id')) ? $this->input->post('image_id') : null);
                $web_story_data['font_size_title'] = (!empty($this->input->post('font_size_title')) ? $this->input->post('font_size_title') : null);
                $web_story_data['font_size_desc'] = (!empty($this->input->post('font_size_desc')) ? $this->input->post('font_size_desc') : null);
                $web_story_data['bg_title'] = (!empty($this->input->post('bg_title')) ? $this->input->post('bg_title') : null);
                $web_story_data['bg_desc'] = (!empty($this->input->post('bg_desc')) ? $this->input->post('bg_desc') : null);
                $web_story_data['color_title'] = (!empty($this->input->post('color_title')) ? $this->input->post('color_title') : null);
                $web_story_data['color_desc'] = (!empty($this->input->post('color_desc')) ? $this->input->post('color_desc') : null);
                

                $is_update = $this->content_model->updateWsStatus($web_story_slide_id,$web_story_data);

                if (!empty($is_update)) 
                {   
                   
                    echo json_encode(['status' => 201, 'msg' => lang('qmcore_msg_update_success'),'msg_type'=>get_alert_message_type(),'url'=>$_SERVER['HTTP_REFERER']]);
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
    /**
     * This function will update ws Status status detail
     *
     * @param integer $ws_id Use Condition for get ws wise status 
     * @param integer $status Use Condition for get site wise ws 
     *
     * @author  Pawan Patidar
    */ 

    function wsStatusUpdate($ws_id,$status)
    {
        $is_update = $this->content_model->updateWsStatus($ws_id,array('status'=>$status));
        
        if (!empty($is_update)) {
        
            echo json_encode(['status' => 200, 'msg' => lang('qmcore_msg_update_success'),'msg_type'=>get_alert_message_type()]);
            exit();
        }
        else
        {
            echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
            exit();
    
        }
    }

    /**
     * This function delete ws slide record.
     *
     * @param int $id Use Condition for get ws slide  
     * 
     * @author Pawan Patidar
     * @return true and false of delete ws slide
    */
    
    function ws_slide_delete($id) {

        $ws_details= $this->db->select('*')->from('web_story_slides')->where('id', $id)->get()->row();
        if ($ws_details->id == $id) 
        {
           $is_delete = $this->db->where('id',$ws_details->id)->delete('web_story_slides');
        }    
        if (!empty($is_delete))
        {

            echo json_encode(['status' => 201, 'msg' => lang('qmcore_msg_delete_success'),'msg_type'=>get_alert_message_type(),'url'=>$_SERVER['HTTP_REFERER']]);
            exit();
        }
        else
        {
             echo json_encode(['status' => 400, 'msg' => lang('cms_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
            exit();
        }

    }


    /**
     * This function will display duplicate Content Model
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'duplicate_content_model'
    */ 

    function duplicate_content_model($selected_language,$m_subdomain,$content_id)
    {   
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['m_subdomain'] = $m_subdomain;
        $data['url_suffix']=$this->config->item('url_suffix');
        $data['selected_language']=$selected_language;
        $data['title_column']='title_'.$selected_language;
        $data['content_id'] = $content_id;
        $data['content_details'] =  $this->content_model->getContentdata($content_id);
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        echo $this->load->view(ADMIN_THEME_PREFIX.$active_theme.'/cms/duplicate_content_model', $data);
    }

    /**
     * This function will display model of Comment 
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'edit_comment_model'
    */ 

    function edit_content_comment_model($m_subdomain,$comment_id)
    {
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['m_subdomain'] = $m_subdomain;
        $data['comment_id'] = $comment_id;
        $data['comment_data'] = $this->content_model->getComment($comment_id);
        echo $this->load->view(ADMIN_THEME_PREFIX.$active_theme.'/cms/edit_comment_model', $data);
   }


    /**
     * This function update data comment record.
     * 
     * 
     * @param integer $m_subdomain Use Condition for get m_subdomain 
     * @param integer $comment_id Use Condition for get site wise comment id
     * 
     * @author Pawan Patidar
     * @return id of updated comment details
    */

    function edit_comment($m_subdomain,$comment_id)
    {
        
        if(!empty($_POST))
        {  
           
           
            $this->form_validation->set_rules('name', lang('name'), 'required');
            $this->form_validation->set_rules('email_id', lang('email_id'), 'required');
            $this->form_validation->set_rules('contact_no', lang('contact_no'), 'required');
            $this->form_validation->set_rules('website', lang('website'), 'required');
            $this->form_validation->set_rules('comment', lang('comment'), 'required');
         
                if ($this->form_validation->run() == true) 
                {   

                    $comment_data['name'] = (!empty($this->input->post('name')) ? $this->input->post('name') : null);
                    $comment_data['email'] = (!empty($this->input->post('email_id')) ? $this->input->post('email_id') : null);
                    $comment_data['website'] = (!empty($this->input->post('website')) ? $this->input->post('website') : null);
                    $comment_data['comment'] = (!empty($this->input->post('comment')) ? $this->input->post('comment') : null);

                    $is_update = $this->content_model->updateComment($comment_id,$comment_data);

                    if (!empty($is_update)) 
                    {   
                       
                        echo json_encode(['status' => 201, 'msg' => lang('qmcore_msg_update_success'),'msg_type'=>get_alert_message_type(),'url'=>$_SERVER['HTTP_REFERER']]);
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
}
