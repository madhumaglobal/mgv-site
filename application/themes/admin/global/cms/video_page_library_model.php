<?php
$media_kind = 'video';
$library_heading = 'Insert Video';
$select_type = !empty($video_type) ? $video_type : 'single';
$hidden_id = !empty($video_hidden_id) ? $video_hidden_id : '';
$insert_callback = 'preview_setting_video';
$insert_type = $select_type.(!empty($hidden_id) ? '-'.$hidden_id : '');
$load_url = base_url('cms/video/video_load_library_model/'.$front_video_type.(!empty($front_site_id) ? '/'.$front_site_id : ''));
$m_subdomain = !empty($m_subdomain) ? $m_subdomain : mgv_media_site_subdomain(isset($site_details) ? $site_details : null);
$upload_url = base_url(get_lang().'/qm/site/'.$m_subdomain.'/cms/video/upload');
$upload_accept = 'video/mp4,video/quicktime,video/x-msvideo,video/x-matroska';
include APPPATH.'themes/admin/global/cms/media_modal.php';
