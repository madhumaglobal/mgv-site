<?php
$media_kind = 'image';
$library_heading = 'Insert Media';
$select_type = !empty($image_type) ? $image_type : 'single';
$hidden_id = !empty($image_hidden_id) ? $image_hidden_id : '';
$insert_callback = 'content_preview_media_image';
$insert_type = $select_type.(!empty($hidden_id) ? '-'.$hidden_id : '');
$load_url = base_url('cms/image/media_load_library_image_model/'.$front_image_type.(!empty($front_site_id) ? '/'.$front_site_id : ''));
$m_subdomain = !empty($m_subdomain) ? $m_subdomain : mgv_media_site_subdomain(isset($site_details) ? $site_details : null);
$upload_url = base_url(get_lang().'/qm/site/'.$m_subdomain.'/cms/image/upload');
$upload_accept = 'image/gif,image/jpeg,image/png,image/webp';
include APPPATH.'themes/admin/global/cms/media_modal.php';
