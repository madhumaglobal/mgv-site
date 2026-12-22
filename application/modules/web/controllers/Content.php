<?php

(defined('BASEPATH')) OR exit('No direct script access allowed');

class Content extends MY_Controller {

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

    function index()
    {
        echo "MGV Site Loaded";
    }

    function page($parameter_1='',$parameter_2='',$parameter_3='',$parameter_4='') {
        
        $seo_base_url = $this->web_setting_model->getSiteWiseSetting('SEO_BASE_URL');
        $multilingual_site = $this->web_setting_model->getSiteWiseSetting('MULTILINGUAL_SITE');
        $countrywise_multilingual_site = $this->web_setting_model->getSiteWiseSetting('COUNTRYWISE_MULTILINGUAL_SITE');
        $site_details = $this->web_setting_model->getSiteDetails();
        $site_template_system = $this->web_setting_model->getSiteWiseSetting('SITE_TEMPLATE_SYSTEM');
     
            if (!empty($multilingual_site) &&  !empty($countrywise_multilingual_site)) 
            {
                $header_theme_data['lang_url_type'] = '3';
                $language_code['language_code'] = getLang();
                if((!empty(explode('/',$_SERVER['REQUEST_URI'])[2]) && explode('.',explode('/',$_SERVER['REQUEST_URI'])[2])[0] == getLang())){
                    $checkSupportLanguage =  $this->web_setting_model->checkSiteSupportLanguage($parameter_1);
                    
                    if (!empty($checkSupportLanguage)) 
                    {
                        $header_theme_data['lang_code'] = (!empty($checkSupportLanguage->language_code) ? $checkSupportLanguage->language_code : $site_details->language);
                        redirect(base_url((!empty($checkSupportLanguage->language_code) ? $checkSupportLanguage->language_code : $site_details->language).(!empty($parameter_2) ? '/'.$parameter_2 : '' )),'location',301);
                    
                    }
                    else
                    {
                        $checkSupportLanguage =  $this->web_setting_model->checkSiteSupportLanguage(explode('/',$_SERVER['REQUEST_URI'])[1]);
                        $header_theme_data['lang_code'] = (!empty($checkSupportLanguage->language_code) ? $checkSupportLanguage->language_code : $site_details->language);
                        redirect(base_url((!empty($checkSupportLanguage->language_code) ? $checkSupportLanguage->language_code : $site_details->language).(!empty($parameter_1) ? '/'.$parameter_1 : '' ).(!empty($parameter_2) ? '/'.$parameter_2 : '' ).$this->config->item('url_suffix')),'location',301);
                    }
                }

                if(explode('/',$_SERVER['REQUEST_URI'])[1] != getLang())
                {
                    $checkSupportLanguage =  $this->web_setting_model->checkSiteSupportLanguage($parameter_1);
                    $language_code['language_code'] ='';
                    if (!empty($checkSupportLanguage)) 
                    {
                        if (!empty(explode('/',$_SERVER['REQUEST_URI'])[1])) 
                        {
                            $header_theme_data['lang_code'] = (!empty($checkSupportLanguage->language_code) ? $checkSupportLanguage->language_code : $site_details->language);
                            redirect(base_url((!empty($checkSupportLanguage->language_code) ? $checkSupportLanguage->language_code : $site_details->language).(!empty($parameter_2) ? '/'.$parameter_2 : '' )),'location',301);
                
                        }
                    
                    }
                    else
                    {
                        $checkSupportLanguage =  $this->web_setting_model->checkSiteSupportLanguage(explode('/',$_SERVER['REQUEST_URI'])[1]);
                        
                        if (!empty($checkSupportLanguage)) 
                        {
                            $header_theme_data['lang_code'] = (!empty($checkSupportLanguage->language_code) ? $checkSupportLanguage->language_code : $site_details->language);
                            redirect(base_url((!empty($checkSupportLanguage->language_code) ? $checkSupportLanguage->language_code : $site_details->language).(!empty($parameter_1) ? '/'.$parameter_1 : '' ).(!empty($parameter_2) ? '/'.$parameter_2 : '' ).$this->config->item('url_suffix')),'location',301);
                        }
                        else
                        {
                            if (!empty(explode('/',$_SERVER['REQUEST_URI'])[2])) 
                            {

                                $getContentTypeSlugInfo =  $this->web_home_model->getContentTypeSlugInfo(explode('/',$_SERVER['REQUEST_URI'])[1]);
                                if(empty($getContentTypeSlugInfo))
                                {
                                    show_404();
                                }
                            
                            }
                        }
                    }
                }
            }
      
            if(!empty($countrywise_multilingual_site) && empty($multilingual_site))
            {
                $header_theme_data['lang_url_type'] = '3';
                $language_code['language_code'] = getLang();
                if((!empty(explode('/',$_SERVER['REQUEST_URI'])[2]) && explode('.',explode('/',$_SERVER['REQUEST_URI'])[2])[0] == getLang())){
                    $checkSupportLanguage =  $this->web_setting_model->checkSiteSupportLanguage($parameter_1);
                        
                    if (!empty($checkSupportLanguage)) 
                    {
                        $header_theme_data['lang_code'] = (!empty($checkSupportLanguage->language_code) ? $checkSupportLanguage->language_code : $site_details->language);
                        redirect(base_url((!empty($checkSupportLanguage->language_code) ? $checkSupportLanguage->language_code : $site_details->language).(!empty($parameter_2) ? '/'.$parameter_2 : '' )),'location',301);
                    
                    }
                    else
                    {
                        $checkSupportLanguage =  $this->web_setting_model->checkSiteSupportLanguage(explode('/',$_SERVER['REQUEST_URI'])[1]);
                        $header_theme_data['lang_code'] = (!empty($checkSupportLanguage->language_code) ? $checkSupportLanguage->language_code : $site_details->language);
                        redirect(base_url((!empty($checkSupportLanguage->language_code) ? $checkSupportLanguage->language_code : $site_details->language).(!empty($parameter_1) ? '/'.$parameter_1 : '' ).(!empty($parameter_2) ? '/'.$parameter_2 : '' ).$this->config->item('url_suffix')),'location',301);
                    }
                }
                
                if(explode('/',$_SERVER['REQUEST_URI'])[1] != getLang())
                {
                    
                    $checkSupportLanguage =  $this->web_setting_model->checkSiteSupportLanguage($parameter_1);
                    $language_code['language_code'] ='';
                    if (!empty($checkSupportLanguage)) 
                    {
                        if (!empty(explode('/',$_SERVER['REQUEST_URI'])[1])) 
                        {
                            $header_theme_data['lang_code'] = (!empty($checkSupportLanguage->language_code) ? $checkSupportLanguage->language_code : $site_details->language);
                            redirect(base_url((!empty($checkSupportLanguage->language_code) ? $checkSupportLanguage->language_code : $site_details->language).(!empty($parameter_2) ? '/'.$parameter_2 : '' )),'location',301);
                        }
                    }
                    else
                    {
                        $checkSupportLanguage =  $this->web_setting_model->checkSiteSupportLanguage(explode('/',$_SERVER['REQUEST_URI'])[1]);
                    
                        if (!empty($checkSupportLanguage)) 
                        {
                            $header_theme_data['lang_code'] = (!empty($checkSupportLanguage->language_code) ? $checkSupportLanguage->language_code : $site_details->language);
                            redirect(base_url((!empty($checkSupportLanguage->language_code) ? $checkSupportLanguage->language_code : $site_details->language).(!empty($parameter_1) ? '/'.$parameter_1 : '' ).(!empty($parameter_2) ? '/'.$parameter_2 : '' ).$this->config->item('url_suffix')),'location',301);
                        }
                        else
                        {
                            if (!empty(explode('/',$_SERVER['REQUEST_URI'])[2])) 
                            {

                                $getContentTypeSlugInfo =  $this->web_home_model->getContentTypeSlugInfo(explode('/',$_SERVER['REQUEST_URI'])[1]);
                                if(empty($getContentTypeSlugInfo))
                                {
                                    show_404();
                                }
                            
                            }
                        }
                    }
                }
            }
       
            if(!empty($multilingual_site) && empty($countrywise_multilingual_site))
            {   
            
                $header_theme_data['lang_url_type'] = '2';
                $header_theme_data['lang_code'] =explode('-',$this->uri->segment(1))[0];
                $checkSupportLanguage =  $this->web_setting_model->checkSiteSupportLanguage(explode('/',$_SERVER['REQUEST_URI'])[1]);
                if (!empty($checkSupportLanguage)) 
                {
                    $language_code['language_code'] = explode('-',$this->uri->segment(1))[0];
                }
                else
                {
                    $language_code['language_code'] = '';
                }
                    

                if(explode('/',$_SERVER['REQUEST_URI'])[1] != explode('-',$this->uri->segment(1))[0])
                {
                

                    $checkSupportLanguage =  $this->web_setting_model->checkSiteSupportLanguage($parameter_1);
                    
                

                    if (!empty($checkSupportLanguage)) 
                    {
                        $header_theme_data['lang_code'] = explode('-',(!empty($checkSupportLanguage->language_code) ? $checkSupportLanguage->language_code : $site_details->language))[0];
                        redirect(base_url(explode('-',(!empty($checkSupportLanguage->language_code) ? $checkSupportLanguage->language_code : $site_details->language))[0].(!empty($parameter_2) ? '/'.$parameter_2 : '' )),'location',301);
                    }
                    else
                    {
                        $checkSupportLanguage =  $this->web_setting_model->checkSiteSupportLanguage(explode('/',$_SERVER['REQUEST_URI'])[1]);
                        if (!empty($checkSupportLanguage)) 
                        {
                            $header_theme_data['lang_code'] = explode('-',(!empty($checkSupportLanguage->language_code) ? $checkSupportLanguage->language_code : $site_details->language))[0];
                            redirect(base_url(explode('-',(!empty($checkSupportLanguage->language_code) ? $checkSupportLanguage->language_code : $site_details->language))[0].(!empty($parameter_1) ? '/'.$parameter_1 : '' ).(!empty($parameter_2) ? '/'.$parameter_2 : '' ).$this->config->item('url_suffix')),'location',301);
                        }
                        else
                        {
                            if (!empty(explode('/',$_SERVER['REQUEST_URI'])[2])) 
                            {

                                $getContentTypeSlugInfo =  $this->web_home_model->getContentTypeSlugInfo(explode('/',$_SERVER['REQUEST_URI'])[1]);
                                if(empty($getContentTypeSlugInfo))
                                {
                                    show_404();
                                }
                            
                            }
                        }
                    }
                    
                }

            }

            if(empty($multilingual_site) && empty($countrywise_multilingual_site)) 
            {
                $header_theme_data['lang_url_type'] = '1';
                $language_code['language_code'] = '';
                if (!empty(explode('/',$_SERVER['REQUEST_URI'])[1])) 
                {
                
                    $checkSupportLanguage =  $this->web_setting_model->checkSupportLanguage(explode('/',$_SERVER['REQUEST_URI'])[1]);
                
                    if (!empty($checkSupportLanguage)) 
                    {
                        $checkSupportLanguage =  $this->web_setting_model->checkSupportLanguage($parameter_1);
                        if (!empty($checkSupportLanguage)) 
                        {
                            
                            $header_theme_data['lang_code'] = '';
                            redirect(base_url((!empty($parameter_2) ? '/'.$parameter_2 : '' )),'location',301);
                        }
                        else
                        {
                            $header_theme_data['lang_code'] = '';
                            redirect(base_url((!empty($parameter_1) ? '/'.$parameter_1 : '' ).(!empty($parameter_2) ? '/'.$parameter_2 : '' ).$this->config->item('url_suffix')),'location',301);
                        }
                    }
                }
            }


        
       

            $this->load->model('web/web_template_system_model');
            $this->load->model('web/web_component_model');
            $component_setup_value_column = $this->web_setting_model->getComponentValueColumn();
            $content_value_column = $this->web_setting_model->getContentValueColumn();
            $component_setup_value_default_column = $this->web_setting_model->getComponentValueDefaultColumn();

            $cache_parmission = $this->web_setting_model->getSiteWiseSetting('ALLOW_WEBSITE_PAGE_CACHE');
            if (!empty($cache_parmission) && ($cache_parmission == 'YES')) 
            {
                $cache_timing_in_minutes= $this->web_setting_model->getSiteWiseSetting('WEBSITE_PAGE_CACHE_TIMING_IN_MINUTES');
                $this->output->cache( (!empty($cache_timing_in_minutes) ? $cache_timing_in_minutes : CACHE_TIMING_IN_MINUTES ));
            }
            $preview_data = array();
            $preview_data = $_GET;
            $resolved = mgv_resolve_public_request();
            if (!empty($resolved['redirect']))
            {
                redirect($resolved['redirect'], 'location', 301);
            }
            if (!empty($resolved['not_found']))
            {
                show_404();
            }
            if (!empty($resolved['content']->id))
            {
                $check_homepage = 0;
                $slug = $resolved['content']->slug;
                $page_details = $this->web_home_model->getPageById($resolved['content']->id, $preview_data);
                if (empty($page_details))
                {
                    $page_details = $this->web_home_model->getPageBySlug($slug, $preview_data);
                }
                if (!empty($page_details->content_type_key) && mgv_ecommerce_content_type($page_details->content_type_key))
                {
                    show_404();
                }
                if(!empty($page_details->homepage))
                {
                    redirect(mgv_content_permalink($page_details), 'location', 301);
                }
            }
            else
            {
                $check_homepage = 1;
                $slug = '';
                $page_details =  $this->web_home_model->getHomePage();
            }

        if (empty($site_details->site_suspended)) 
        {
               
            if (!empty($check_homepage) && empty($page_details)) 
            {
              
                $header_theme_data['page_details'] = 'Default Homepage';
                $this->load->view(strtolower($site_template_system).'/default_homepage',$header_theme_data);
            }
            else
            {

                $getLicenseKey = $this->web_home_model->getLicenseData();
                if (!empty($getLicenseKey)) 
                {
                

                    $checkLicenseKey = $this->web_home_model->checkLicenseKey();
                    if (!empty($checkLicenseKey))
                    {

                        if (!empty($page_details)) 
                        {   

                                $user_details = $this->db->select('users.*, images.upload_path')->join('images', 'users.image_id = images.id','left')->get_where('users',array('users.id' => $page_details->created_by))->row();
                                $page_details->user_details = (!empty($user_details) ? $user_details : '');
                                $page_details->seo_base_url = (!empty($seo_base_url) ? $seo_base_url : '' );  
                                $page_details->title_column = 'title_'.$content_value_column;
                                $page_details->description_column = 'description_'.$content_value_column; 
                                $page_details->short_description_column = 'short_description_'.$content_value_column; 
                                $page_details->meta_title_column = 'meta_title_'.$content_value_column; 
                                $page_details->meta_description_column = 'meta_description_'.$content_value_column; 
                                $page_details->currency = (!empty($currency) ? $currency : 'USD' );  
                                if (empty($page_details->homepage))
                                {
                                    $canonical_url = mgv_content_permalink($page_details, !empty($_GET['preview']));
                                    $canonical_path = parse_url($canonical_url, PHP_URL_PATH);
                                    $current_path = parse_url(isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '/', PHP_URL_PATH);
                                    if (!empty($canonical_path) && !empty($current_path) && rtrim($canonical_path, '/') !== rtrim($current_path, '/') && empty($_GET['p']) && empty($_GET['page_id']))
                                    {
                                        redirect($canonical_url, 'location', 301);
                                    }
                                }

                            
                            $get_content_components = array();
                            if ($page_details->content_format != 'WEB_STORY') 
                            {
                                $get_content_rows_header = $this->web_component_model->get_content_row_header_footer_data($page_details->header_id,'HEADER');
                        
                                foreach ($get_content_rows_header as  $get_content_row_header) 
                                {

                                    $row_start = '';
                                    $row_end = '';
                                    $col_start = '';
                                    $get_content_component_header = $this->web_component_model->get_component_header_footer_data($page_details->header_id,'HEADER',$get_content_row_header->id);
                                    if (!empty($get_content_component_header)) 
                                    {
                                        $total_component_header = 1;
                                        $header_num_of_colum = 1;
                                        foreach ($get_content_component_header as $content_component_header) 
                                        {
                                            if ($get_content_row_header->no_of_columns < $header_num_of_colum) 
                                            {
                                                $header_num_of_colum = 1;
                                            }
                                            $row_start = (($header_num_of_colum == 1) ? 'div class="row">' : '')  ;
                                            $row_end = (($header_num_of_colum == $get_content_row_header->no_of_columns) ? '/div>' : ((count($get_content_component_header) == $total_component_header) ? '/div>' : ''));
                                            $header_colum = 'col_'.$header_num_of_colum;
                                            $col_class = $get_content_row_header->{$header_colum};
                                            $content_component_header->row_start = $row_start;
                                            $content_component_header->row_end = $row_end;
                                            $content_component_header->col_class = $col_class;

                                            $get_content_components[] = (!empty($content_component_header) ? $content_component_header : '' );
                                        
                                            $total_component_header++;
                                            $header_num_of_colum++;
                                        }

                                    }

                                }
                            
                                
                                
                                if (!empty($page_details->content_format) && ($page_details->content_format == 'PAGE')) 
                                {

                                    $get_content_rows_content = $this->web_component_model->get_content_row_header_footer_data($page_details->id,'CONTENT');
                                    foreach ($get_content_rows_content as  $get_content_row_content) 
                                    {
                                        $row_start = '';
                                        $row_end = '';
                                        $col_start = '';
                                        $main_row_start = (empty($page_details->left_sidebar_id) ? 'div class="row">' : '');
                                        $main_col_colum = 12;
                                        $main_col_colum = (!empty($page_details->left_sidebar_id) ? $main_col_colum - 3  : 12 );
                                        $main_col_colum = (!empty($page_details->right_sidebar_id) ? $main_col_colum - 3 : 12 );
                                        $main_col_start = 'div class="col-md-'.$main_col_colum.'">';
                    
                                        $get_content_component_content = $this->web_component_model->get_component_data($page_details->id,$page_details->content_type_key,$get_content_row_content->id);
                                        if (!empty($get_content_component_content)) 
                                        {
                                            $total_component_content = 1;
                                            $content_num_of_colum = 1;

                                            foreach ($get_content_component_content as $get_content_component) 
                                            {

                                                if ($get_content_row_content->no_of_columns < $content_num_of_colum) 
                                                {
                                                    $content_num_of_colum = 1;
                                                }
                                                $row_start = (($content_num_of_colum == 1) ? 'div class="row">' : '')  ;
                                                $row_end = (($content_num_of_colum == $get_content_row_content->no_of_columns) ? '/div>' : ((count($get_content_component_content) == $total_component_content) ? '/div>' : ''));
                                                $header_colum = 'col_'.$content_num_of_colum;
                                                $col_class = $get_content_row_content->{$header_colum};
                                                $get_content_component->row_start = $row_start;
                                                $get_content_component->row_end = $row_end;
                                                $get_content_component->col_class = $col_class;
                                                if (!empty($page_details->right_sidebar_id) || !empty($page_details->left_sidebar_id)) 
                                                {
                                                $get_content_component->main_row_start = ($total_component_content == '1' ? $main_row_start : ''); 
                                                $get_content_component->main_col_start = ($total_component_content == '1' ? $main_col_start : ''); 
                                                $get_content_component->main_row_end = (empty($page_details->right_sidebar_id) ? ((count($get_content_component_content) == $total_component_content) ? '/div>' : '')  : '' );
                                                $get_content_component->main_col_end =  ((count($get_content_component_content) == $total_component_content) ? '/div>' : '');
                                                }
                                                $get_content_components[] = $get_content_component;

                                                $total_component_content++;
                                                $content_num_of_colum++;
                                            }

                                        }

                                    }
                                }
            

                                    $get_content_rows_footer = $this->web_component_model->get_content_row_header_footer_data($page_details->footer_id,'FOOTER');
                                    $total_content_rows_footer = count($get_content_rows_footer);
                                    $total_footer_row = 1;
                                    foreach ($get_content_rows_footer as  $get_content_row_footer) 
                                    {
                                    

                                        if ($total_footer_row == 1)
                                        {
                                        
                                            $footer_start_class = 'footer class="pt-5"><div class="container">';
                                        }
                                        else
                                        {
                                            $footer_start_class = '';
                                        }
                                    
                                        
                                        if ($total_content_rows_footer == $total_footer_row) 
                                        {
                                            $footer_end_class = '/div></footer>';
                                        }
                                        else
                                        {
                                            $footer_end_class = '';
                                        }
                                    
                                        $row_start = '';
                                        $row_end = '';
                                        $col_start = '';
                                        $get_content_component_footer = $this->web_component_model->get_component_header_footer_data($page_details->footer_id,'FOOTER',$get_content_row_footer->id);
                                        if (!empty($get_content_component_footer)) 
                                        {
                                            $total_component_footer = 1;
                                            $footer_num_of_colum = 1;
                                            foreach ($get_content_component_footer as $content_component_footer) 
                                            {
                                                if ($get_content_row_footer->no_of_columns < $footer_num_of_colum) 
                                                {
                                                    $footer_num_of_colum = 1;
                                                }
                                                $row_start = (($footer_num_of_colum == 1) ? 'div class="row">' : '')  ;
                                                $row_end = (($footer_num_of_colum == $get_content_row_footer->no_of_columns) ? '/div>' : ((count($get_content_component_footer) == $total_component_footer) ? '/div>' : ''));
                                                $header_colum = 'col_'.$footer_num_of_colum;
                                                $col_class = $get_content_row_footer->{$header_colum};
                                                $content_component_footer->row_start = $row_start;
                                                $content_component_footer->row_end = $row_end;
                                                $content_component_footer->col_class = $col_class;
                                                $content_component_footer->footer_start_class =  (($footer_num_of_colum == 1) ? $footer_start_class : '');
                                                $content_component_footer->footer_end_class =    (($footer_num_of_colum == $get_content_row_footer->no_of_columns) ? $footer_end_class : ((count($get_content_component_footer) == $total_component_footer) ? $footer_end_class : ''));
                                                $get_content_components[] = (!empty($content_component_footer) ? $content_component_footer : '' );
                                            
                                                $total_component_footer++;
                                                $footer_num_of_colum++;
                                            }
                    
                                        }
                    
                                        $total_footer_row++;
                                    }
                            
                                /* Component view section -- Start */
                                $getActiveLanguage =  $this->web_setting_model->getActiveLanguage($site_details->id);
                                $header_theme_data['page_details'] = $page_details;
                                $header_theme_data['active_language_details'] = $getActiveLanguage;
                                if (!empty($page_details->page_css)) 
                                {
                                    $combine_css_file_url = UPLOAD_DIR.$this->web_setting_model->getSiteFolder($site_details->id).'/css/'.$page_details->page_css;
                                }
                                if(!empty($combine_css_file_url) && file_exists($combine_css_file_url))
                                { 
                                    $header_theme_data['combine_css_file_url'] = $combine_css_file_url;
                                }
                                else
                                {
                                    $active_template_system = $this->web_setting_model->getSiteWiseSetting('SITE_TEMPLATE_SYSTEM');
                                    $get_template_system_css_files = $this->web_template_system_model->get_template_system_css_files($page_details,$active_template_system);
                                    $header_theme_data['get_template_system_css_files'] = $get_template_system_css_files;
                                    $header_theme_data['get_color_scheme_css_files'] = $get_content_components;
                                    $header_theme_data['global_custom_css_file_url'] = UPLOAD_DIR.$this->web_setting_model->getSiteFolder($page_details->site_id).'/css/'.strtolower($site_template_system).'-style.css';
                                    $header_theme_data['custom_css_file_url'] = UPLOAD_DIR.$this->web_setting_model->getSiteFolder($site_details->id).'/css/'.$this->web_setting_model->getSiteFolder($site_details->id).'-'.$page_details->id.'.css';
                                }
                                $get_template_system_js_files = $this->web_template_system_model->get_template_system_js_files($page_details);
                                $this->load->view(strtolower($site_template_system).'/layout/header', $header_theme_data);

                                if (!empty($get_content_components)) 
                                {
                            
                                    $content_component_array = array();
                                    $content_component_all_data_array = array();
                                    
                                    $check_comment_view_load = '';
                                    foreach ($get_content_components as $key => $get_content_component) 
                                    {

                                        /* comments view start */

                                        // if ($get_content_component->content_type_key == 'FOOTER') 
                                        // {

                                    
                                        //     if (empty($check_comment_view_load) && !empty($page_details->allow_comments)) 
                                        //     {
                                        //         $comment_data = $this->web_home_model->getCommentData($page_details->id);
                                        //         $this->load->view(strtolower($site_template_system).'/comments',array('content_id'=>$page_details->id,'comment_data'=>$comment_data));
                                                
                                        //     }
                                            
                                        //     $check_comment_view_load = '1';
                                        
                                        // }

                                        /* comments view end */

                                        
                                        $component_key = strtolower(trim($get_content_component->component_key));

                                        $content_component_setups = $this->web_component_model->get_component_meta_data($get_content_component->id,$component_setup_value_column,$component_setup_value_default_column);
                                        $content_component_data['content_component'] = $get_content_component;


                                        $content_component_setup_data = array();
                                        foreach ($content_component_setups as $content_component_setup) {

                                            $content_component_setup_data[$content_component_setup->component_setup_key]= $content_component_setup;
                                        
                                        }
                                        $content_component_data['language_code'] = $language_code;
                                        $content_component_data['content_component_setup'] = $content_component_setup_data;
                                        $content_component_data['site_folder'] = $this->web_setting_model->getSiteFolder($_SESSION['site_id']);
                                        $content_component_data['component_colors'] = array();
                                        if ($get_content_component->content_type_key == 'FOOTER') {
                                            $content_component_data['footer_content_data'] = $this->web_component_model->get_content_data($get_content_component->content_id);
                                        }
                                        if ($get_content_component->content_type_key == 'HEADER') {
                                            $content_component_data['header_content_data'] = $this->web_component_model->get_content_data($get_content_component->content_id);
                                        }
                                        if (!empty($get_content_component->color_scheme_id)) 
                                        {
                                            $content_component_data['component_colors'] = $this->web_component_model->get_component_color_scheme_data($get_content_component->color_scheme_id);
                                        }
                            
                                        if((!empty($page_details->display_featured_img) || !empty($page_details->display_description_on_single_content) || !empty($page_details->display_title_on_single_content)) && $get_content_component->content_type_key != 'HEADER' && empty($allow_display_featured_img_description))
                                        {
                                            $allow_display_featured_img_description = '1';
                                            $this->load->view(strtolower($site_template_system).'/content',$page_details);
                                        
                                        }

                                        if (!empty($page_details->content_format) && empty($content_format_description) && $get_content_component->content_type_key != 'LEFT_SIDEBAR'  && $get_content_component->content_type_key != 'HEADER' && ($page_details->content_format != 'PAGE')) 
                                        {

                                            if ($page_details->content_format == 'BLOG') 
                                            {
                                                $page_details->content_taxonomy_details = $this->web_home_model->getTaxonomyDetails($page_details->content_type_key);
                                                if (!empty($page_details->content_taxonomy_details->content_type_key) && !empty($page_details->content_taxonomy_details->taxonomy_key)) 
                                                {
                                                    $page_details->get_content_taxonomy_list  = $this->web_home_model->getTaxonomyContentList($page_details->content_taxonomy_details->content_type_key,$page_details->content_taxonomy_details->taxonomy_key);
                                                }   
                                                $page_details->main_col_start = (!empty($page_details->left_sidebar_id) && (!empty($page_details->right_sidebar_id)) ? 'div class="col-md-6">' : (!empty($page_details->left_sidebar_id) ? 'div class="col-md-9">' : (!empty($page_details->right_sidebar_id) ? 'div class="row"><div class="col-md-9">' : '' )));  
                                                $page_details->main_col_end = '/div>';        
                                                $blog_view_data = (array) $page_details;
                                                $blog_view_data['page_details'] = $page_details;
                                                $this->load->view(strtolower($site_template_system).'/blog-templates/'.(!empty($page_details->content_template_key) ? strtolower($page_details->content_template_key) : 'default_template' ), $blog_view_data);
                                            }
                                
                                            if ($page_details->content_format == 'DOCUMENTATION') 
                                            {   
                                        
                                                $doc_view_data = (array) $page_details;
                                                $doc_view_data['page_details'] = $page_details;
                                                $this->load->view(strtolower($site_template_system).'/documentation-templates/'.(!empty($page_details->content_template_key) ? strtolower($page_details->content_template_key) : 'default_template' ), $doc_view_data);
                                            }

                                            $content_format_description = '1';
                                            if ($get_content_component->content_type_key != 'RIGHT_SIDEBAR') 
                                            {
                                                /* comments view start */
                                                if (!empty($page_details->allow_comments)) 
                                                {
                                                    $comment_data = $this->web_home_model->getCommentData($page_details->id);
                                                    $this->load->view(strtolower($site_template_system).'/comments',array('content_id'=>$page_details->id,'comment_data'=>$comment_data));
                                                    
                                                }
                                                /* comments view end */
                                            
                                            }
                                    
                                        }


                                        if (!in_array($component_key, $content_component_array))
                                        {
                                            
                                            $this->load->view(strtolower($site_template_system).'/components/'.$component_key.'/header');
                                        
                                        }

                                        $this->load->view(strtolower($site_template_system).'/components/'.$component_key.'/content',$content_component_data);
                                    
                                        
                                        $content_component_array[$key] = $component_key;

                                        $content_component_all_data_array[$component_key] = $content_component_setup_data;

                                    }     
                                    $getColorSchemeData = array();
                                    if (!empty($content_component_array)) 
                                    {
                                    $getColorSchemeData = $this->web_component_model->getColorSchemeData($content_component_array);
                                    }
                                    $footer_data['get_color_scheme_data'] = $getColorSchemeData;
                                    $footer_data['get_template_system_js_files'] = $get_template_system_js_files;
                                    $this->load->view(strtolower($site_template_system).'/layout/footer', $footer_data);

                                    if (!empty($content_component_array)) 
                                    {
                                        foreach (array_unique($content_component_array) as $component_key) 
                                        {
                                            
                                            $content_footer_component_data['content_component_setup'] = $content_component_all_data_array[$component_key];
                                            $this->load->view(strtolower($site_template_system).'/components/'.$component_key.'/footer',$content_footer_component_data);
                                        }
                                        
                                    }

                                }
                                if (empty($get_content_components) || (!empty($get_content_components) && $get_content_components[0]->content_type_key == 'HEADER' && (count($get_content_components) == 1))) 
                                {
                                
                                    if (!empty($page_details->content_format) && empty($content_format_description)  && ($page_details->content_format == 'BLOG')) 
                                    {
                                        $content_format_description = '1';
                                        $page_details->content_taxonomy_details = $this->web_home_model->getTaxonomyDetails($page_details->content_type_key);
                                        if (!empty($page_details->content_taxonomy_details->content_type_key) && !empty($page_details->content_taxonomy_details->taxonomy_key)) 
                                        {
                                            $page_details->get_content_taxonomy_list  = $this->web_home_model->getTaxonomyContentList($page_details->content_taxonomy_details->content_type_key,$page_details->content_taxonomy_details->taxonomy_key);
                                        }
                                        $blog_view_data = (array) $page_details;
                                        $blog_view_data['page_details'] = $page_details;
                                        $this->load->view(strtolower($site_template_system).'/blog-templates/'.(!empty($page_details->content_template_key) ? strtolower($page_details->content_template_key) : 'default_template' ), $blog_view_data);
                                    }

                                    $footer_data['get_color_scheme_data'] = '';
                                    $footer_data['get_template_system_js_files'] = $this->web_template_system_model->get_template_system_js_files($page_details);
                                    /* comments view start */
                                
                                        if (!empty($page_details->allow_comments)) 
                                        {
                                            $comment_data = $this->web_home_model->getCommentData($page_details->id);
                                            $this->load->view(strtolower($site_template_system).'/comments',array('content_id'=>$page_details->id,'comment_data'=>$comment_data));
                                            
                                        }
                                    /* comments view end */
                                    $this->load->view(strtolower($site_template_system).'/layout/footer', $footer_data);
                                }
                                /* Component view section -- End */
                            }
                            else
                            {
                                $page_details->favicon = $this->web_setting_model->getSiteWiseSetting('favicon');
                                $page_details->site_folder = $this->web_setting_model->getSiteFolder($_SESSION['site_id']);
                                $page_details->web_story_logo = $this->web_setting_model->getSiteWiseSetting('WEB_STORY_LOGO');
                                $page_details->web_story_publisher_name = $this->web_setting_model->getSiteWiseSetting('WEB_STORY_PUBLISHER_NAME');
                                $page_details->ws_slides = $this->web_home_model->getwsSlidesData($page_details->id);
                                $this->load->view(strtolower($site_template_system).'/web_story',$page_details);
                            }
                        }
                        else
                        {
                            show_404();
                        }

                    }
                    else
                    {

                        $header_theme_data['page_details'] = $page_details;
                        $this->load->view(strtolower($site_template_system).'/licenses_expired',$header_theme_data);
                    }
                }
                else
                {
                    $header_theme_data['page_details'] = $page_details;
                    $this->load->view(strtolower($site_template_system).'/add_license',$header_theme_data);
                }

            }
        }
        else
        {
            $header_theme_data['page_details'] = $page_details;
            $header_theme_data['site_details'] = $site_details;
            $this->load->view(strtolower($site_template_system).'/site_suspended',$header_theme_data);
        }
            
    }



 function add_comments($content_id) 
    {
        if(!empty($_POST))
        {  
            $this->form_validation->set_rules('name', '', 'required', array('required' => lang('cms_com_msg_name_required')));
            $this->form_validation->set_rules('email', '', 'required', array('required' => lang('cms_com_msg_email_required')));
            $this->form_validation->set_rules('comment', '', 'required', array('required' => lang('cms_com_msg_comment_required')));

            if ($this->form_validation->run() == true) 
            {
                if (!empty($_POST['captcha_value'])) {
                    $oldCaptcha = $_POST['captcha'];
                    if($oldCaptcha != $_POST['captcha_value']){
                        echo json_encode(['status' => 402, 'msg' => lang('users_auth_msg_invalid_captcha'), 'msg_type'=>get_alert_message_type()]); 
                        exit();
                    }
                }else{
                    echo json_encode(['status' => 402, 'msg' => lang('users_auth_msg_invalid_captcha'), 'msg_type'=>get_alert_message_type()]); 
                    exit(); 
                }
                $comments_data['content_id'] = $content_id;
                $comments_data['name'] = (!empty($this->input->post('name')) ? $this->input->post('name') : null);
                $comments_data['email'] = (!empty($this->input->post('email')) ? $this->input->post('email') : null);
                $comments_data['website'] = (!empty($this->input->post('website')) ? $this->input->post('website') : null);
                $comments_data['comment'] = (!empty($this->input->post('comment')) ? $this->input->post('comment') : null);
                $comments_data['site_id'] = $_SESSION['site_id'];
                $comments_data['m_sub_domain'] =  (!empty($_SESSION['m_sub_domain']) ? $_SESSION['m_sub_domain'] : NULL );   
        
                $is_add = $this->web_home_model->addCommentFormData($comments_data);

                if (!empty($is_add)) 
                {
                    echo json_encode(['status' => 201, 'msg' => lang('qm_comment_added_successfully'),'msg_type'=>get_alert_message_type(),'url' => $_SERVER['HTTP_REFERER']]);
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
        else
        {
            echo json_encode(['status' => 400, 'msg' => lang('added_failed'), 'msg_type'=>get_alert_message_type()]);  
            exit();
        }
    }



    function sitemap($lang_code = 'default', $content_type = '') 
    {

        $checkSupportLanguage =  $this->web_setting_model->checkSiteSupportLanguageCode($lang_code);
        if (empty($checkSupportLanguage) && ($lang_code != 'default')) 
        {
                redirect(base_url('sitemap_index.xml'));
        }
        else
        {

            $getSitemapContentUrlData = $this->web_home_model->getSiteMapContentUrlData($content_type);
            $content_type_info = $this->web_home_model->getContentTypeInfo($content_type);

            $sitemap_data_html ='<?xml version="1.0" encoding="UTF-8"?><?xml-stylesheet type="text/xsl" href="'.base_url().'main-sitemap.xsl"?>
            <urlset xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1" xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9 http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd http://www.google.com/schemas/sitemap-image/1.1 http://www.google.com/schemas/sitemap-image/1.1/sitemap-image.xsd" xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

            $sitemap_data = array();
            if (!empty($getSitemapContentUrlData)) 
            {
                foreach ($getSitemapContentUrlData as $getSitemapContentUrl) 
                {
                    $content_link = '';
                    $content_update_at = '';  
                    if ($lang_code != 'default') 
                    {
                        if (empty($getSitemapContentUrl->homepage)) 
                        {
                            $content_link = mgv_content_permalink($getSitemapContentUrl);  
                            $content_update_at = (!empty($getSitemapContentUrl->updated_at) ? strtotime($getSitemapContentUrl->updated_at) : getlastmod() );
                        }
                        else
                        {
                            $content_link = base_url($lang_code); 
                            $content_update_at = (!empty($getSitemapContentUrl->updated_at) ? strtotime($getSitemapContentUrl->updated_at) : getlastmod() ); 
                        }
                    }
                    else
                    {   
                        if (empty($getSitemapContentUrl->homepage)) 
                        {
                            $content_link = mgv_content_permalink($getSitemapContentUrl);  
                            $content_update_at = (!empty($getSitemapContentUrl->updated_at) ? strtotime($getSitemapContentUrl->updated_at) : getlastmod() );
                        }
                        else
                        {
                            $content_link = rtrim(base_url(), '/'); 
                            $content_update_at = (!empty($getSitemapContentUrl->updated_at) ? strtotime($getSitemapContentUrl->updated_at) : getlastmod() );
                        }

                    }

                    $sitemap_data_html .= '<url>
                                                <loc>'.$content_link.'</loc>
                                                <lastmod>'.date('Y-m-d\TH:i:sP',(!empty($content_update_at) ? $content_update_at : getlastmod())).'</lastmod>
                                                <changefreq>weekly</changefreq>
                                                <priority>1.0</priority>
                                            </url>';

                }
            }


            $sitemap_data_html .= '</urlset>
            <!-- XML Sitemap generated by MGV Site -->'; 
            
            header("Content-type: text/xml");
            echo  $sitemap_data_html;
            die();
        }

    }

    function sitemap_index_lang() 
    {
        $multilingual_site = $this->web_setting_model->getSiteWiseSetting('MULTILINGUAL_SITE');
        $countrywise_multilingual_site = $this->web_setting_model->getSiteWiseSetting('COUNTRYWISE_MULTILINGUAL_SITE');
       // $site_details = $this->web_setting_model->getSiteDetails();

        $sitemap_index_data_html ='<?xml version="1.0" encoding="UTF-8"?><?xml-stylesheet type="text/xsl" href="'.base_url().'main-sitemap.xsl"?>
            <sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        
            $getSitemapIndexData = $this->web_home_model->getSiteMapIndexData();
            if (!empty($getSitemapIndexData)) 
            {   
                foreach ($getSitemapIndexData as $getSitemapIndex) 
                { 
                    $checkSitemapContentUrlData = $this->web_home_model->getSiteMapContentUrlData($getSitemapIndex->content_type_key);
                    if (!empty($checkSitemapContentUrlData)) 
                    {

                        $sitemap_index = base_url('sitemap/default/'.strtolower($getSitemapIndex->content_type_key).'.xml');

                        $sitemap_index_data_html .= '<sitemap>
                                                            <loc>'.$sitemap_index.'</loc>
                                                            <lastmod>'. date('Y-m-d\TH:i:sP').'</lastmod>
                                                            </sitemap>'; 
                    
                    }
                } 
            }


            if (!empty($countrywise_multilingual_site)) 
            {
                $SiteActiveLanguages = $this->web_setting_model->GetSiteLanguages();
                if (!empty($SiteActiveLanguages)) 
                {
                    if (!empty($countrywise_multilingual_site)) 
                    {
                        foreach ($SiteActiveLanguages as $SiteActiveLanguage) 
                        {

                            if (!empty($getSitemapIndexData)) 
                            {   
                                foreach ($getSitemapIndexData as $getSitemapIndex) 
                                { 
                                    $checkSitemapContentUrlData = $this->web_home_model->getSiteMapContentUrlData($getSitemapIndex->content_type_key);
                                    if (!empty($checkSitemapContentUrlData)) 
                                    {

                                        $sitemap_index = base_url('sitemap/'.$SiteActiveLanguage->language_code.'/'.strtolower($getSitemapIndex->content_type_key).'.xml');

                                        $sitemap_index_data_html .= '<sitemap>
                                                                            <loc>'.$sitemap_index.'</loc>
                                                                            <lastmod>'. date('Y-m-d\TH:i:sP').'</lastmod>
                                                                            </sitemap>'; 
                                    
                                    }
                                } 
                            }
                        }
                    }
                }
            }
            else if(empty($countrywise_multilingual_site) AND !empty($multilingual_site))
            {
                $SiteActiveLanguages = $this->web_setting_model->GetSiteLanguages();
                $site_languages = array();
                foreach ($SiteActiveLanguages as $SiteActiveLanguage) 
                {

                    $site_languages[explode('-',$SiteActiveLanguage->language_code)[0]] = explode('-',$SiteActiveLanguage->language_code)[0];
                }
                if (!empty($site_languages)) 
                {
                    foreach ($site_languages as $lang_code => $site_language) 
                    {   
                        if (!empty($getSitemapIndexData)) 
                        {   
                            foreach ($getSitemapIndexData as $getSitemapIndex) 
                            { 
                                $checkSitemapContentUrlData = $this->web_home_model->getSiteMapContentUrlData($getSitemapIndex->content_type_key);
                                if (!empty($checkSitemapContentUrlData)) 
                                {

                                    $sitemap_index = base_url('sitemap/'.$lang_code.'/'.strtolower($getSitemapIndex->content_type_key).'.xml');

                                    $sitemap_index_data_html .= '<sitemap>
                                                                        <loc>'.$sitemap_index.'</loc>
                                                                        <lastmod>'. date('Y-m-d\TH:i:sP').'</lastmod>
                                                                        <changefreq>weekly</changefreq>
                                                                        <priority>1.0</priority>
                                                                        </sitemap>'; 
                                
                                }
                            } 
                        }                           
                    }
                }
            }

            $sitemap_index_data_html .= '</sitemapindex>
            <!-- XML Sitemap generated by MGV Site -->'; 
            header("Content-type: text/xml");
            echo  $sitemap_index_data_html;
            die();
    }




    function add_error_page_url() 
    {
     
     
        if (!empty($_POST['error_page_url'] && empty($_SESSION['user_login'])))
        {

            $CI = & get_instance();
            $multilingual_site = $CI->web_setting_model->getSiteWiseSetting('MULTILINGUAL_SITE');
            $countrywise_multilingual_site = $CI->web_setting_model->getSiteWiseSetting('COUNTRYWISE_MULTILINGUAL_SITE');
            $current_url = str_replace(base_url(),"/",$_POST['error_page_url']);
            $checkSupportLanguage =  $CI->web_setting_model->checkSiteSupportLanguage(explode('/',$current_url)[1]);
           
            if (!empty($checkSupportLanguage)) 
            {
            
                if (!empty($multilingual_site) && !empty($countrywise_multilingual_site)) 
                {
                    $lang_code = substr($current_url, 1,5);
                    $current_url = substr($current_url, 7);
                }
                if (!empty($multilingual_site) && empty($countrywise_multilingual_site)) 
                {
                
                    $lang_code = substr($current_url, 1,2);
                    $current_url = substr($current_url, 4);
                
                
                }
                if (empty($multilingual_site) && !empty($countrywise_multilingual_site)) 
                {
                
                    $lang_code = substr($current_url, 1,5);
                    $current_url = substr($current_url, 7);
                    
                }
                if (empty($multilingual_site) && empty($countrywise_multilingual_site)) 
                {
                    $lang_code = NULL;
                    $current_url = substr($current_url, 1);
                }
            }
            else
            {
            $lang_code = NULL;
            $current_url = substr($current_url, 1);
            }
           // $current_url = str_replace('.html', '', $current_url);
            if (!empty($current_url)) 
            {
                $CI->web_setting_model->addErrorMonitorData(array('page_url' => $current_url,'lang_code' => $lang_code));  
            }
        }
    }

    function robots_index() 
    {   
       echo '#robots.txt <br>
       User-agent: *<br>
       Allow: /<br>
       Disallow: /*.php<br>
       Disallow: */qm/*<br><br>
       
       #Sitemaps<br>
       Sitemap:'.base_url().'sitemap_index.xml';
       die();
    }




    function global_search() 
    {
        $lang_code = $this->uri->segment(1);
        $searchTerm = trim($_GET['term']);
        $content_type_key = $_GET['content_type_key'];
        $searchTermlenth =  strlen($_GET['term']);
        $searchTermexplode =  $_GET['term'];
        // Generate skills data array
        $skillData = array();
        if ($searchTermlenth > 1) 
        {
            $title_column='title_'.$lang_code;
            $query = $this->db->where('content_type_key',$content_type_key)->like($title_column,$searchTermexplode)->where('status',1)->get('content');
            $search_data = $query->result_array();

            if($query->num_rows() > 0)
            {

                foreach ($search_data as $search) 
                {
                    
                    $data['id'] = $search['id'];
                    $data['value']=$_GET['content_type_key'].' '.$search[$title_column];
                    $data['name']=$search[$title_column];
                    $data['slug'] = $search['slug'];
                    $data['lang_code'] = $lang_code;
                    $data['content_type_key'] = $search['content_type_key'];
                    array_push($skillData, $data);
                }

            }
            else
            {
                $data['id'] = '0';
                $data['value']= 'No Data Found';
                array_push($skillData, $data);
            }
        }
        // Return results as json encoded array
        echo json_encode($skillData);
        die();
    }
}
