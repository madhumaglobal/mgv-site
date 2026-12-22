<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
  <title><?php echo !empty($page_title) ? $page_title . ' |' : '' ?> <?= (!empty($site_details->title)  ? lang($site_details->title) : '' ) ?> <?= '&#8212;' ?> <?= SYS_NAME ?></title>
  <!-- General CSS Files -->
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/global/css/app.min.css">
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/global/bundles/bootstrap-social/bootstrap-social.css">
  <!-- Template CSS -->
    <link rel="stylesheet" href="<?php echo base_url() ?>assets/global/izitoast/css/iziToast.min.css">
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/global/css/style.css">
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/global/css/components.css">
  <!-- Custom style CSS -->
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/global/css/custom.css">
  <?php $favicon = $this->setting_model->getAdminFavicon();
    $site_folder = get_site_folder();?>
  <link rel='shortcut icon' type='image/png' href='<?php echo !empty($favicon) ? base_url().getImageData($site_folder,$favicon) : base_url('assets/defaults/mg-favicon.png') ?>' />
  <?php $this->load->view(ADMIN_THEME_PREFIX.$active_theme.'/layout/css-colors.php'); ?>
  <?php $mgv_admin_css = FCPATH.'assets/admin/global/css/mgv-admin.css'; ?>
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/global/css/mgv-admin.css?v=<?php echo file_exists($mgv_admin_css) ? filemtime($mgv_admin_css) : time(); ?>">
</head>
<body class="mgv-login">
  <div id="app">
    <div class="mgv-login-shell">
      <div class="mgv-login-card">
            <div class="mgv-login-brand">
                <?php $logo = $this->setting_model->getAdminLogo(); ?>
                <?php if(!empty($logo)) { ?>
                    <img src="<?php echo base_url().getImageData($site_folder,$logo); ?>" alt="MGV Site">
                <?php } else { ?>
                  <h4>MGV Site</h4>
                <?php } ?>
              </div>
            <div class="card card-primary">
              <div class="card-body">
                <form id="login_form" class="needs-validation">
                  <div class="form-group">
                    <label for="email"><?php echo lang('users_auth_username'); ?></label>
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <div class="input-group-text">
                          <i class="fas fa-at"></i>
                        </div>
                      </div>
                    <input id="mobile_number" type="mobile_number" class="form-control" name="mobile_number" tabindex="1" required autofocus>
                    <input type="hidden" class="input-text" name="redirect_to" id="redirect_to" value="<?php echo (!empty($redirect_to) ? $redirect_to :''); ?>" />
                    <div class="invalid-feedback">
                      Please fill in your email
                    </div>
                  </div>
                  </div>
                  <div class="form-group">
                    <!-- <div class="d-block"> -->
                      <label for="password" class="control-label"><?php echo lang('users_auth_password'); ?></label>
                      <!-- <div class="float-right">
                        <a href="auth-forgot-password.html" class="text-small">
                          Forgot Password?
                        </a>
                      </div> -->
                    <!-- </div> -->
                    <div class="input-group">
                        <div class="input-group-prepend">
                          <div class="input-group-text">
                            <i class="fas fa-lock"></i>
                          </div>
                        </div>
                    <input id="password" type="password" class="form-control" name="password" tabindex="2" required>
                    <div class="invalid-feedback">
                      please fill in your password
                    </div>
                  </div>
                  </div>

                  <div class="form-group text-center">
                    <div class="input-group" id="captcha_img_div">
                      <?php echo $captcha_image ?>
                    </div>
                  </div>

                  <?php /* if (!empty($_COOKIE['wrong_password_attempt']) && ($_COOKIE['wrong_password_attempt'] >= '2' && $_COOKIE['wrong_password_attempt'] <= '4')) {  */ ?>
                  <div class="form-group">
                    <div class="input-group">
                        <input type="text" name="captcha_value" placeholder="<?php echo lang('users_auth_captcha') ?>" id="cap_sum" class="form-control" required>
                    </div>
                    </div>
                  <?php /* } */ ?>
                 
                 <?php /*
                   <div class="form-group">
                    <div class="custom-control custom-checkbox">
                      <input type="checkbox" checked name="remember_me" class="custom-control-input" tabindex="4" value="1" id="remember-me">
                      <label class="custom-control-label" for="remember-me"><?php echo lang('remember_me'); ?></label>
                    </div>
                  </div>
                 */ ?> 
                  <div class="form-group login-actions">
                  <?php $url = base_url('users/auth/login');
                  $captcha_refresh_url = site_url('auth/refreshcaptcha');
                   ?>
                    <button type="button" onclick="user_login('login_form','<?php echo $url  ?>', '<?php echo $captcha_refresh_url ?>');" class="btn btn-primary btn-lg qm_submit_btn" tabindex="4">
                      <?php
                        $login_btn = lang('users_auth_login_btn');
                        echo ($login_btn === 'users_auth_login_btn' || $login_btn === '' || strtoupper($login_btn) === 'SIGN IN') ? 'Log In' : $login_btn;
                      ?>
                    </button>
                  </div>
                </form>
              </div>
            </div>
            <p class="mgv-login-nav"><a href="<?php echo base_url(); ?>">&larr; Go to <?php echo SYS_NAME; ?></a></p>
      </div>
    </div>
  </div>
  <!-- General JS Scripts -->
   <script src="<?php echo base_url() ?>assets/admin/global/js/app.min.js"></script>
  <!-- JS Libraies -->
  <!-- Page Specific JS File -->
  <!-- Template JS File -->
  <script src="<?php echo base_url() ?>assets/admin/global/js/scripts.js"></script>
  <!-- Custom JS File -->
  <script src="<?php echo base_url() ?>assets/admin/global/js/custom.js"></script>
   <!-- Common JS Method File -->
  <script src="<?php echo base_url() ?>assets/admin/global/js/common_js_helper.js"></script>
     <!-- JS Libraies -->
  <script src="<?php echo base_url() ?>assets/global/sweetalert/sweetalert.min.js"></script>
  <!-- Page Specific JS File -->
  <script src="<?php echo base_url() ?>assets/global/js/page/sweetalert.js"></script>
  <!-- JS Libraies -->
  <script src="<?php echo base_url() ?>assets/global/izitoast/js/iziToast.min.js"></script>
  <!-- Page Specific JS File -->
  <script src="<?php echo base_url() ?>assets/global/js/page/toastr.js"></script>
    <!-- Page icon JS File -->
</body>

</html>
