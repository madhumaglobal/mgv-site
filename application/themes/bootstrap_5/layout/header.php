<?php 
$CI =& get_instance();
$CI->load->model('web_setting_model');
$favicon = $CI->web_setting_model->getSiteWiseSetting('favicon');
$site_folder = $CI->web_setting_model->getSiteFolder($_SESSION['site_id']);
?>
<!DOCTYPE html>
<html lang="<?= (!empty(getLangCode($_SESSION['site_id']) && (getLangCode($_SESSION['site_id']) != 'inter')) ? getLangCode($_SESSION['site_id']) : 'en' ); ?>">
<head>
		<meta charset="UTF-8">
		<!-- For IE -->
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<!-- For Resposive Device -->
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<!-- For Window Tab Color -->
		<!-- Chrome, Firefox OS and Opera -->
		<meta name="theme-color" content="#002970">
		<!-- Windows Phone -->
		<meta name="msapplication-navbutton-color" content="#002970">
		<!-- iOS Safari -->
		<meta name="apple-mobile-web-app-status-bar-style" content="#002970"> 
		<title><?= (!empty($page_details->{$page_details->meta_title_column}) ? $page_details->{$page_details->meta_title_column} :  (!empty($page_details->{$page_details->title_column}) ? $page_details->{$page_details->title_column} : '' )); ?></title>
        <meta name="description" content="<?= (!empty($page_details->{$page_details->meta_description_column}) ? $page_details->{$page_details->meta_description_column} :  (!empty($page_details->{$page_details->short_description_column}) ? $page_details->{$page_details->short_description_column} : '' )); ?>">
		<meta name="keywords" content="<?= (!empty($page_details->focus_keywords) ? $page_details->focus_keywords : '' ) ?>">
		<!-- Canonical -->
		<link rel="canonical" href="<?= getCanonicalUrlLanguage($page_details)?>" />
		<!-- Favicon -->
		<link rel="icon" type="image/png" sizes="64x64" href="<?php echo (!empty($favicon) ? base_url().getImageData($site_folder,$favicon) : base_url('assets/defaults/mg-favicon.png')) ?>"  alt="<?php echo (!empty($favicon) ? getImageData($site_folder,$favicon,'image_name') : 'MGV Site') ?>" >
		
		<!-- Hreflang Code -- Start -->
		<?php
		if (!empty($lang_url_type) && $lang_url_type != 1) 
		{
			foreach ($active_language_details as $language_detail) 
			{
			
		?>
			<link rel="alternate" hreflang="<?= (!empty($language_detail->language_code) ? $language_detail->language_code : '' ) ?>" href="<?= (isset($_SERVER['HTTPS']) ? "https://" : "http://").getSiteurlBySiteId($page_details->site_id).(!empty($language_detail->language_code) ? '/'.(($lang_url_type == 2) ? explode('-',$language_detail->language_code)[0] : $language_detail->language_code) : '' ).(empty($page_details->homepage) ? (!empty($page_details->content_type_slug) ? '/'.$page_details->content_type_slug.'/' : '' ).(isset($page_details->slug) ? '/'.$page_details->slug : '').$this->config->item('url_suffix') : '' ); ?>">
		<?php 
			}
		}
		?>
			<link rel="alternate" hreflang="x-default" href="<?= (isset($_SERVER['HTTPS']) ? "https://" : "http://").(!empty($page_details->site_id) ? getSiteurlBySiteId($page_details->site_id) :  '' ).(empty($page_details->homepage) ? '/'.(!empty($page_details->content_type_slug) ? $page_details->content_type_slug.'/' : '' ).(isset($page_details->slug) ? $page_details->slug : '').$this->config->item('url_suffix') : '' ); ?>">		
		<!-- Hreflang Code -- End -->

		<?php 
			
			$lang = '';		
			if(!empty($combine_css_file_url) &&  file_exists($combine_css_file_url))
			{ 
				echo '<link rel="stylesheet" type="text/css" href="'.base_url($combine_css_file_url).'">';
			}
			else
			{


				if (!empty($get_template_system_css_files['get_template_system_css_files'])) {
					foreach ($get_template_system_css_files['get_template_system_css_files'] as $get_template_system_css_file) {
			
						if (!empty($get_template_system_css_file->asset_path)) {
							if (filter_var($get_template_system_css_file->asset_path, FILTER_VALIDATE_URL) === FALSE) {
								
								echo '<link rel="stylesheet" href="'.base_url().'assets/vendors/'.$get_template_system_css_file->asset_path.'">';
								
							} else {
			
								echo '<link rel="stylesheet" href="'.$get_template_system_css_file->asset_path.'">';
							}
						}
					}
				}
				if(file_exists('assets/hello_qm/css/style.css'))
				{ 
					echo '<link rel="stylesheet" type="text/css" href="'.base_url('assets/hello_qm/css/style.css').'">';
				}
				if(file_exists('assets/hello_qm/css/mgv-contact-form.css'))
				{
					echo '<link rel="stylesheet" type="text/css" href="'.base_url('assets/hello_qm/css/mgv-contact-form.css').'">';
				}
				if(file_exists($global_custom_css_file_url))
				{ 
				
					echo '<link rel="stylesheet" type="text/css" href="'.base_url($global_custom_css_file_url).'">';
				}
				if(file_exists($custom_css_file_url))
				{ 
					echo '<link rel="stylesheet" type="text/css" href="'.base_url($custom_css_file_url).'">';
				}
				if (!empty($get_color_scheme_css_files)) 
				{
					foreach ($get_color_scheme_css_files as $get_color_scheme_css_file) 
					{
				
						if (!empty($get_color_scheme_css_file->color_scheme_id)) 
						{
						
							if(file_exists('assets/color-schemes/0'.$get_color_scheme_css_file->color_scheme_no.'-qm-style.css'))
							{
								
								echo '<link rel="stylesheet" href="'.base_url().'assets/color-schemes/0'.$get_color_scheme_css_file->color_scheme_no.'-qm-style.css">';
								
							}

						}		
					}
				}
			
			
				?>
	
				<?php 
			}
				
	
		?>
	</head>

	<body class="<?= (!empty($page_details->slug) ? $page_details->slug :  ''); ?>">
	<div class="main-page-wrapper">
