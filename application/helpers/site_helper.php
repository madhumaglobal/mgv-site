<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');


function get_site_data()
{
    $CI =& get_instance();
    $CI->load->database();
    $default_site = $CI->db->where('main_site',1)->get('sites')->row();
    return (!empty($default_site->id) ? $default_site->id : '');
}



    function get_site_folder($site_id='')
    {	
        $CI =& get_instance();
        $CI->load->database();
        if (!empty($site_id)) {
            $site_details = $CI->db->where('id',$site_id)->get('sites')->row(); 
        }else{
            $site_details = $CI->db->where('main_site','1')->get('sites')->row(); 
        }
        return (!empty($site_details->m_sub_domain) ? $site_details->m_sub_domain : DEFAULT_QM_SUBDOMAIN );
    }


    function get_site_data_by_site_id($site_id='')
    {	
        $CI =& get_instance();
        $CI->load->database();
        if (!empty($site_id)) {
            $site_details = $CI->db->where('id',$site_id)->get('sites')->row(); 
        }else{
            $site_details = $CI->db->where('main_site','1')->get('sites')->row(); 
        }
        return (!empty($site_details) ? $site_details : '' );
    }


    function geturlLanguage($site_id)
    {

        $CI =& get_instance();
        $CI->load->database();
        $site_details = $CI->db->where('id',$site_id)->get('sites')->row();
        $multilingual_site = $CI->setting_model->get_site_setting('MULTILINGUAL_SITE',array('site_id' => $site_details->id));
        $countrywise_multilingual_site = $CI->setting_model->get_site_setting('COUNTRYWISE_MULTILINGUAL_SITE',array('site_id' => $site_details->id));

        if (!empty($multilingual_site) &&  !empty($countrywise_multilingual_site)) 
        {
            return (!empty(get_lang()) ? '/'.get_lang().'/' : (!empty($site_details->language) ? '/'.$site_details->language.'/' : '' ));
        }

        if(!empty($countrywise_multilingual_site) && empty($multilingual_site))
        {
            return (!empty(get_lang()) ? '/'.get_lang().'/' : (!empty($site_details->language) ? '/'.$site_details->language.'/' : '' ));
        }

        if(!empty($multilingual_site) && empty($countrywise_multilingual_site))
        {   
            return '/'.explode('-',(!empty(get_lang()) ? get_lang() : (!empty($site_details->language) ? $site_details->language : '' )))[0].'/';
        }

        if(empty($multilingual_site) && empty($countrywise_multilingual_site)) 
        {
            return '/';
        }
    }


    function getCanonicalUrlLanguage($page_details)
    {
        $CI =& get_instance();
        $CI->load->database();
        $multilingual_site = $CI->setting_model->get_site_setting('MULTILINGUAL_SITE',array('site_id' => $_SESSION['site_id']));
        $countrywise_multilingual_site = $CI->setting_model->get_site_setting('COUNTRYWISE_MULTILINGUAL_SITE',array('site_id' => $_SESSION['site_id']));
        $checkSupportLanguage = '';
        if (!empty(explode('/',$_SERVER['REQUEST_URI'])[1])) 
        {
            $checkSupportLanguage= $CI->db->like('language_code', explode('/',$_SERVER['REQUEST_URI'])[1], 'after')->where('site_id',$_SESSION['site_id'])->get_where('site_languages')->row(); 

        }
        if (function_exists('mgv_content_permalink'))
        {
            return mgv_content_permalink($page_details);
        }
        return (!empty($page_details->homepage) ? (!empty($page_details->seo_base_url) ? $page_details->seo_base_url : '' ).(!empty($_SERVER['PATH_INFO']) ? (!empty($checkSupportLanguage) ? substr(geturlLanguage($_SESSION['site_id']),0,-1) : '' ) : '' ) : (!empty($page_details->seo_base_url) ? $page_details->seo_base_url : '' ).(!empty($checkSupportLanguage) ? geturlLanguage($_SESSION['site_id']) : '/' ).(!empty($page_details->content_type_slug) ? $page_details->content_type_slug.'/' : '' ).(isset($page_details->slug) ? $page_details->slug : '').$CI->config->item('url_suffix'));
    }

    function getLangCode($site_id)
    {

        $CI =& get_instance();
        $CI->load->database();
        $site_details = $CI->db->where('id',$site_id)->get('sites')->row();
        $site_languages = $CI->db->where('site_id',$site_id)->get('site_languages')->row();
        $checkSupportLanguage =  $CI->web_setting_model->checkSupportLanguage(explode('/',$_SERVER['REQUEST_URI'])[1]);
        if (!empty($checkSupportLanguage)) 
        {
            return (!empty($checkSupportLanguage->lang_code) ? $checkSupportLanguage->lang_code : '' );
        }
        else
        {
            return explode('-',(!empty(get_lang()) ? get_lang() : (!empty($site_details->language) ? $site_details->language : '' )))[0];
        }
    }


    function getSiteurlBySiteId($site_id='')
    {	
        $CI =& get_instance();
        $site_details = $CI->db->where('id',$site_id)->get('sites')->row(); 
        $common_domain_details = $CI->db->where('m_sub_domain','')->get('sites')->row(); 

        if (!empty($site_details->m_sub_domain)) 
        {

            if (!empty($site_details->sub_domain)) 
            {
                if (!empty($site_details->domain)) 
                {
                    $site_url = $site_details->sub_domain.'.'.$site_details->domain;
                }
                else
                {
                    $site_url = $site_details->m_sub_domain.'.'.$common_domain_details->domain;
                }

            }
            else
            {
                if (!empty($site_details->domain)) 
                {
                    $site_url = $site_details->domain;
                }
                else
                {
                    $site_url = $site_details->m_sub_domain.'.'.$common_domain_details->domain;
                }
            }
        }
        else
        {
            $site_url = $site_details->domain;
        }
        return $site_url;
    }



    function setSiteSetting($site_id='')
    {	
        $CI =& get_instance();
        $CI->load->model('qmcore/site_model');
        $get_site = $CI->db->where('id',$site_id)->get('sites')->row(); 
        $site_setting_groups = $CI->site_model->getSiteSettingGroups();
     
 
        /* Inserting/Updating Setting Groups for Super Apps */
        foreach ($site_setting_groups as $site_setting_group) 
        {

            $check_setting_group = $CI->site_model->checkSiteSettingGroupExist($site_setting_group);
          
      
            if (empty($check_setting_group))
            {
                $CI->site_model->addSiteSettingGroup($site_setting_group);
          
            }else{
      
                $CI->site_model->updateSiteSettingGroup($site_setting_group,$site_setting_group->id);
     
            }

            $site_settings = $CI->site_model->getSiteSettings($site_setting_group->setting_group_key);
         
            foreach ($site_settings as $site_setting) {
             
          
                if (!empty($get_site)) {
                    $site_settings_data = array();

                    $check_setting = $CI->site_model->checkSiteSettingExist($site_setting,$get_site);
                
                    
                    $site_settings_data['setting_group_key'] = $site_setting->setting_group_key;
                    $site_settings_data['setting_key'] = $site_setting->setting_key;
                    $site_settings_data['global_setting'] = $site_setting->global_setting;
                    $site_settings_data['setting_title'] = $site_setting->setting_title;
                    $site_settings_data['field_type'] = $site_setting->field_type;
                    $site_settings_data['setting_option'] = $site_setting->setting_option;
                    $site_settings_data['serial_no'] = $site_setting->serial_no;
                    $site_settings_data['site_id'] = $get_site->id;
                    $site_settings_data['m_sub_domain'] = (!empty($get_site->m_sub_domain) ? $get_site->m_sub_domain : NULL );
                 
                  
                
                    if (empty($check_setting))
                    { 
                        $site_settings_data['setting_value'] = '';
                        $site_settings_data['created_by'] = '1';
                        $site_settings_data['updated_by'] = '1';

                        $CI->site_model->addSiteSetting($site_settings_data);
                
                    }else{
          
                        $CI->site_model->updateSiteSetting($site_settings_data,$check_setting->id);
                    }

                }
            }



        }
 
    }



    function create_images_docs_directories($site_id='')
    {
  
        $site_folder = get_site_folder($site_id);

        if (!is_dir(UPLOAD_DIR.$site_folder.'/docs'))
        {
            @mkdir(UPLOAD_DIR.$site_folder.'/docs', 0777, TRUE);
        }

        if (!is_dir(UPLOAD_DIR.$site_folder.'/docs/'.date('Y')))
        {
            @mkdir(UPLOAD_DIR.$site_folder.'/docs/'.date('Y'), 0777, TRUE);
        }

        if (!is_dir(UPLOAD_DIR.$site_folder.'/docs/'.date('Y').'/'.date('m')))
        {
            @mkdir(UPLOAD_DIR.$site_folder.'/docs/'.date('Y').'/'.date('m'), 0777, TRUE);
        }

        if (!is_dir(UPLOAD_DIR.$site_folder.'/docs/'.date('Y').'/'.date('m').'/'.date('d')))
        {
            @mkdir(UPLOAD_DIR.$site_folder.'/docs/'.date('Y').'/'.date('m').'/'.date('d'), 0777, TRUE);
        }
    }




    function get_m_subdomain($site_id='')
    {	
        $CI =& get_instance();
        $CI->load->database();
        if (!empty($site_id)) {
            $site_details = $CI->db->where('id',$site_id)->get('sites')->row(); 
        }else{
            $site_details = $CI->db->where('main_site','1')->get('sites')->row(); 
        }
        return (!empty($site_details->m_sub_domain) ?  ($site_details->m_sub_domain === null) ?  DEFAULT_QM_SUBDOMAIN  :  $site_details->m_sub_domain  : DEFAULT_QM_SUBDOMAIN );
    }


    function get_site_details_by_msubdomain($m_subdomain = '')
    {	
        
        $CI =& get_instance();
        $CI->load->database();
        if (!empty($m_subdomain)) {
            $site_details = $CI->db->where('m_sub_domain',$m_subdomain)->get('sites')->row(); 
        }
        else
        {
            $site_details = $CI->db->where('main_site','1')->get('sites')->row();
        }
        if (empty($site_details)) {
            $site_details = $CI->db->where('main_site','1')->get('sites')->row(); 
        }
        return (!empty($site_details) ? $site_details : '' );
    }



    function get_module_title($module_key)
    {	
        $CI =& get_instance();
        $CI->load->database();
        $module_details = $CI->db->where('module_key',$module_key)->get('modules')->row();
        return (!empty($module_details->module) ? $module_details->module : '' );
    }


   
    function get_table_of_content($page_id,$content_type_key)
    {	
        $CI =& get_instance();
        $CI->load->database();
        $component_setup_value_column = $CI->web_setting_model->getComponentValueColumn();
        $component_setup_value_default_column = $CI->web_setting_model->getComponentValueDefaultColumn();
        $get_content_rows_content = $CI->web_component_model->get_content_row_header_footer_data($page_id,'CONTENT');
        foreach ($get_content_rows_content as  $get_content_row_content) 
        {
            $get_content_component_content = $CI->web_component_model->get_component_data($page_id,$content_type_key,$get_content_row_content->id);
            if (!empty($get_content_component_content)) 
            {
                $get_content_components = array();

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

                        if ($get_content_component->component_key == 'TABLE_OF_CONTENTS') {
                            $get_content_components = array();
                        }

                }
                /* Component view section -- Start */
                if (!empty($get_content_components)) 
                {
                    $html = '';
                    foreach ($get_content_components as $key => $get_content_component) 
                    {

                        $component_key = strtolower(trim($get_content_component->component_key));

                        $content_component_setups = $CI->web_component_model->get_component_meta_data($get_content_component->id,$component_setup_value_column,$component_setup_value_default_column);
                        $content_component_data['content_component'] = $get_content_component;
                      

                        $content_component_setup_data = array();
                        foreach ($content_component_setups as $content_component_setup) {

                            $content_component_setup_data[$content_component_setup->component_setup_key]= $content_component_setup;
                          
                        }
                        $content_component_data['content_component_setup'] = $content_component_setup_data;
                        $content_component_data['site_folder'] = $CI->web_setting_model->getSiteFolder($_SESSION['site_id']);
                        $content_component_data['component_colors'] = array();

                        if (!empty($get_content_component->color_scheme_id)) 
                        {
                            $content_component_data['component_colors'] = $CI->web_component_model->get_component_color_scheme_data($get_content_component->color_scheme_id);
                        }

                      $html .=   $CI->load->view('components/'.$component_key.'/content',$content_component_data,TRUE);
                       
        
                    }

            
                }
                
                /* Component view section -- End */

                if (!empty($html)) 
                {

                    preg_match_all('/<h([1-6])*[^>]*>(.*?)<\/h[1-6]>/',$html,$matches);

                    $index = "<ul class='list-group'>";
                    $prev = 2;
                
                    foreach ($matches[0] as $i => $match)
                    {
                      
                        $curr = $matches[1][$i];
                       
                        $text = strip_tags($matches[2][$i]);
                        $slug = strtolower(str_replace("--","-",preg_replace('/[^\da-z]/i', '-', $text)));
                        $anchor = '<a name="'.$slug.'">'.$text.'</a>';
                        $html = str_replace($text,$anchor,$html);
                     
                        $prev <= $curr ?: $index .= str_repeat('</ul>',($prev - $curr));
                        $prev >= $curr ?: $index .= "<ul role='list'>";
                        $slug_text = "'".$text."'";
                 
                        $index .= '<li class="list-group-item"><a  onclick="searchText('.$slug_text.','.$curr.','.$i.')" href="#">'.$text.'</a></li>';
            
                     
                        $prev = $curr;
                    }
                    
                    $index .= "</ul>";

                
                    return $index;
                }

            }
        }
       
    }

    function getContentComponentDescription($content_id)
    {
        $CI =& get_instance();
        $CI->load->database();
        $content_data = $CI->db->where('id',$content_id)->get('qm_content_v')->row();
        $content_components = $CI->db->where('content_id',$content_id)->where('status',1)->get('content_components')->row();
        return (!empty($content_components->component_description_key) ? lang($content_components->component_description_key) : '');
    }
