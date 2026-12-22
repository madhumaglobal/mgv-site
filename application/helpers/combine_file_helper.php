<?php 
function combine_css_helper($content_id,$m_subdomain) 
{	

	$site_details = get_site_details_by_msubdomain($m_subdomain);
	$document_root =  UPLOAD_DIR.$m_subdomain.'/css';
	$file_name =  (!empty($site_details->domain) ? $site_details->domain : $m_subdomain ).'-'.rand(0,99999999).$content_id.'-min.css';

	$CI =& get_instance();
	$CI->load->model('web/web_template_system_model');
	$CI->load->model('cms/content_model');
	$CI->load->model('web/web_setting_model');
	$get_content_data = $CI->content_model->getContentdata($content_id);
	$site_template_system = $CI->web_setting_model->getSiteWiseSetting('SITE_TEMPLATE_SYSTEM');
	$get_template_system_css_files = $CI->web_template_system_model->get_template_system_css_files($get_content_data,$site_template_system);
	
	if (!empty($get_content_data->page_css)) 
	{
		$old_file_path = $document_root.'/'.$get_content_data->page_css;
		if (file_exists($old_file_path)) {
			unlink($old_file_path);
		} 
	}
	$CI->content_model->updateContentStatus($content_id,array('page_css' => $file_name));
	$content_condition['content_id'] = $content_id;
	$content_condition['header_id'] = $get_content_data->header_id;
	$content_condition['footer_id'] = $get_content_data->footer_id;
	$content_condition['right_sidebar_id'] = $get_content_data->right_sidebar_id;
	$content_condition['left_sidebar_id'] = $get_content_data->left_sidebar_id;

	$component_sections = $CI->content_model->contentAllComponentList($content_condition);

	$combine_css = '';
	if (!empty($get_template_system_css_files['get_template_system_css_files'])) 
	{
		foreach ($get_template_system_css_files['get_template_system_css_files'] as $get_template_system_css_file) 
		{
			if (!empty($get_template_system_css_file->asset_path)) {
				if (filter_var($get_template_system_css_file->asset_path, FILTER_VALIDATE_URL) === FALSE) {
					
					$combine_css .=  file_get_contents(base_url().'assets/vendors/'.$get_template_system_css_file->asset_path);
					
				} else {

					$combine_css .=  file_get_contents($get_template_system_css_file->asset_path);
				}
			}
		}
	}
	create_combine_file_directories($m_subdomain);
	if(file_exists('assets/hello_qm/css/style.css'))
	{ 
		$combine_css .= file_get_contents('assets/hello_qm/css/style.css');

	}
	if(file_exists(UPLOAD_DIR.$m_subdomain.'/css/'.strtolower($site_template_system).'-style.css'))
	{ 
		$combine_css .= file_get_contents(UPLOAD_DIR.$m_subdomain.'/css/'.strtolower($site_template_system).'-style.css');
	}
	if(file_exists(UPLOAD_DIR.$m_subdomain.'/css/'.$m_subdomain.'-'.$content_id.'.css'))
	{ 	
		$combine_css .= file_get_contents(UPLOAD_DIR.$m_subdomain.'/css/'.$m_subdomain.'-'.$content_id.'.css');
	}

	if (!empty($component_sections)) 
	{
		foreach ($component_sections as $component_section) 
		{
			if (!empty($component_section->color_scheme_no)) 
			{
				if(file_exists('assets/color-schemes/0'.$component_section->color_scheme_no.'-qm-style.css'))
				{
					
					$combine_css .= file_get_contents('assets/color-schemes/0'.$component_section->color_scheme_no.'-qm-style.css');
					
				}

			}		
		}
	}
	$min_combine_css = minify_css($combine_css);
	$fp = fopen($document_root."/".$file_name,"wb");
	fwrite($fp,$min_combine_css);
	fclose($fp);
	return true;
	
}

function minify_css($css) {
	// Remove comments
	$css = preg_replace('!/\*[^*]*\*+([^/][^*]*\*+)*/!', '', $css);
	// Remove spaces before and after selectors, braces, and colons
	$css = preg_replace('/\s*([{}|:;,])\s+/', '$1', $css);
	// Remove remaining spaces and line breaks
	$css = str_replace(array("\r\n", "\r", "\n", "\t", '  ', '    ', '    '), '',$css);
   
   return $css;
}



function create_combine_file_directories($m_subdomain)
{
	if (!is_dir(UPLOAD_DIR.$m_subdomain))
	{
		@mkdir(UPLOAD_DIR.$m_subdomain, 0777, TRUE);
	}
	if (!is_dir(UPLOAD_DIR.$m_subdomain.'/css'))
	{
		@mkdir(UPLOAD_DIR.$m_subdomain.'/css', 0777, TRUE);
	}
}
