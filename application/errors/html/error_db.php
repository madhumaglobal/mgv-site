<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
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
<title>Technical Error</title>
<!-- Favicon -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body class="d-flex h-100 text-center text-white bg-dark">
  <div class="cover-container d-flex w-100 h-100 mx-auto flex-column mt-5">
    <main class="px-3 mb-5">
      <?php if(ENVIRONMENT != 'development')
      {
        ?>
          <img src="<?php echo site_url() ?>assets/errors/tech.svg" style="height: 300px" class="mb-4">
          <h1>Technical Error - Something Went Wrong</h1>
          <p class="lead">Oops! We encountered a technical issue.<br/>Please try again later or contact our support team for assistance. We’re working to fix this as soon as possible.</p>
        <?php
      }
      else {
        ?>
          <!-- <img src="<?php echo site_url() ?>assets/errors/tech.svg" style="height: 300px" class="mb-4"> -->
          <h1><?php echo $heading; ?></h1>
          <p class="lead"><?php echo $message; ?></p>
        <?php
      }
      ?>
      <p class="lead">
        <a href="<?php echo site_url(); ?>" class="btn btn-lg btn-secondary fw-bold border-white bg-white text-dark">Back to Home</a>
      </p>
    </main>
    <footer class="mt-auto text-white-50">
      <p>Build with MGV Site</p>
    </footer>
  </div>
  <?php include(APPPATH.'/themes/bootstrap_5/layout/global-css.php'); ?>
  <?php // include('layout/global-js.php'); ?>
</body>
</html>
<script type="text/javascript">
$( document ).ready(function() {
    $.ajax({
        url: "<?php echo base_url(); ?>web/content/add_error_page_url",
        type:'post',
        data:{error_page_url:'<?= (isset($_SERVER["HTTPS"]) ? "https://" : "http://").$_SERVER['SERVER_NAME'] . $_SERVER['REQUEST_URI'] ?>'},
          success: function(result) {
          
        }
        
    });

});  
</script>