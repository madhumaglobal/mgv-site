<!DOCTYPE html>
<html lang="en">
<?php 
$CI =& get_instance();
$CI->load->model('web_setting_model');
$favicon = $CI->web_setting_model->getSiteWiseSetting('favicon');
$site_folder = $CI->web_setting_model->getSiteFolder($_SESSION['site_id']);
?>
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
<title><?php echo (!empty(!empty($page_details->meta_title)) ? $page_details->meta_title : (!empty($page_details->title) ? $page_details->title : '' )); ?></title>
<meta name="description" content="<?php echo (!empty(!empty($page_details->meta_description)) ? strip_tags($page_details->meta_description) : (!empty($page_details->description) ? strip_tags(substr($page_details->description,0,160)) : '' )); ?>">
<!-- Favicon -->
<link rel="icon" type="image/png" sizes="64x64" href="<?php echo (!empty($favicon) ? base_url().getImageData($site_folder,$favicon) : base_url('assets/defaults/mg-favicon.png')) ?>"  alt="<?php echo (!empty($favicon) ? getImageData($site_folder,$favicon,'image_name') : 'MGV Site') ?>" >
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body class="d-flex h-100 text-center text-white bg-dark">
	<div class="cover-container d-flex w-100 h-100 p-3 mx-auto flex-column mt-5">
	  <main class="px-3">
	    <h1>Website Home Page Unavailable - Page Create Required</h1>
	    <p class="lead">This website is temporarily unavailable as the license is not active.<br/>Please contact the administrator or support team to resolve the issue and restore access.</p>
	    <p class="lead">Login to your admin panel and start live chat for any guidance.</p>
	    <!-- <p class="lead">
	      <a href="#" class="btn btn-lg btn-secondary fw-bold border-white bg-white text-dark">Contact Us</a>
	    </p> -->
	  </main>
	  <footer class="mt-auto text-white-50">
	    <p>Build with MGV Site</p>
	  </footer>
	</div>
	<?php include('layout/global-css.php'); ?>
	<?php // include('layout/global-js.php'); ?>
</body>
</html>
