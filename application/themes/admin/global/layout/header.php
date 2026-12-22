<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
  <title><?= !empty($page_title) ? $page_title . ' |' : '' ?> <?= (!empty($site_details->title)  ? lang($site_details->title) : '' ) ?> <?= '&#8212;' ?> <?= SYS_NAME ?></title>
  <!-- General CSS Files -->
   <script src="//ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/global/css/app.min.css">
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/global/bundles/chocolat/dist/css/chocolat.css">
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/global/bundles/bootstrap-colorpicker/dist/css/bootstrap-colorpicker.min.css">
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/global/bundles/codemirror/lib/codemirror.css">
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/global/izitoast/css/iziToast.min.css">
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/global/bundles/jquery-selectric/selectric.css">
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/global/bundles/bootstrap-tagsinput/dist/bootstrap-tagsinput.css">
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/global/bundles/datatables/datatables.min.css">
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/global/bundles/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/global/bundles/pretty-checkbox/pretty-checkbox.min.css">
  <!-- Template CSS -->
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/global/css/style.css">
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/global/css/components.css">
  <!-- Custom style CSS -->
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/global/css/custom.css">
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/global/bundles/ionicons/css/ionicons.min.css">
  <?php $favicon = $this->setting_model->getAdminFavicon(!empty($site_details->id) ? $site_details->id : ''); ?>
  <link rel='shortcut icon' type='image/png' href='<?php echo (isset($favicon) ? base_url().getImageData(get_site_folder(!empty($site_details->id) ? $site_details->id : ''),$favicon) : base_url('assets/defaults/mg-favicon.png')) ?>' />
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/global/bundles/select2/dist/css/select2.min.css">
  <!--Image Dropzone CSS Files -->
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/global/bundles/dropzonejs/dropzone.css">
  <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css'>
  <!-- <script src="<?php echo base_url() ?>assets/admin/global/lang/hindi/keyboard.js"></script> -->
  <script src="<?php echo base_url() ?>assets/admin/global/speech-recognition/helper.js"></script>
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/global/lang/hindi/keyboard.css">
  <!-- Page daterangepicker Css File -->
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/global/bundles/bootstrap-daterangepicker/daterangepicker.css">
  <!-- Page Timepicker Css File -->
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/global/bundles/bootstrap-timepicker/css/bootstrap-timepicker.min.css">
  <script src="<?php echo base_url() ?>assets/admin/global/tinymce/js/tinymce/tinymce.min.js"></script>
    
  <?php include('css-colors.php'); ?>
  <?php $mgv_admin_css = FCPATH.'assets/admin/global/css/mgv-admin.css'; ?>
  <link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/global/css/mgv-admin.css?v=<?php echo file_exists($mgv_admin_css) ? filemtime($mgv_admin_css) : time(); ?>">








</head>
<?php 
  $user_id = $this->session->userdata('id');
  $user_data = $this->db->where('users.id',$user_id)->get('users')->row();
  if (!empty($user_data->image_id)) {
  $this->db->select('users.*, images.upload_path');
  $this->db->join('images', 'users.image_id = images.id');
  }else{
    $this->db->select('*');
  }
  $user_details = $this->db->where('users.id',$user_id)->get('users')->row();
?>
<body class="mgv-wp-admin <?= (!empty($_SESSION['mini_sidebar']) ? 'sidebar-mini' : '' );  ?>">
    <div id="app">
      <div class="main-wrapper main-wrapper-1">

        <?php 
          $licenses_details = $this->db->get('licenses')->row();
          if (!empty($licenses_details)) 
          {
            $licenses_expiry_days =   strtotime($licenses_details->end_date)-strtotime(date('Y-m-d'));
            $licenses_expiry_daysDiff = round($licenses_expiry_days / 86400);
            if (!empty($licenses_details->license_type) && ($licenses_details->license_type == 'FREE_TRIAL')) 
            {
              if($licenses_expiry_daysDiff >= 1 && $licenses_expiry_daysDiff <= 15)
              {
                echo '<div class="alert alert-danger text-center" style="margin-bottom: 0px;">'.str_replace('{{x}}',$licenses_expiry_daysDiff,lang('qmcore_site_license_expiring_in_x_days')).' &nbsp; <a href="'.site_url('qm/site/'.$m_subdomain.'/user/check-license-key-activation').'" class="btn btn-primary text-right btn-sm">'.lang('users_license_action_renew').'</a></div>';
              }
            }
            else
            {
              if (!empty($licenses_expiry_daysDiff)) 
              {
                if($licenses_expiry_daysDiff > 30 && $licenses_expiry_daysDiff <= 60)
                {
                  echo '<div class="alert alert-info text-center" style="margin-bottom: 0px;">'.str_replace('{{x}}',$licenses_expiry_daysDiff,lang('qmcore_site_license_expiring_in_x_days')).' &nbsp; <a href="'.site_url('qm/site/'.$m_subdomain.'/user/check-license-key-activation').'" class="btn btn-primary text-right btn-sm">'.lang('users_license_action_renew').'</a></div>';
                }
                else if($licenses_expiry_daysDiff > 15 && $licenses_expiry_daysDiff <= 30)
                {
                  echo '<div class="alert alert-warning text-center" style="margin-bottom: 0px;">'.str_replace('{{x}}',$licenses_expiry_daysDiff,lang('qmcore_site_license_expiring_in_x_days')).' &nbsp; <a href="'.site_url('qm/site/'.$m_subdomain.'/user/check-license-key-activation').'" class="btn btn-primary text-right btn-sm">'.lang('users_license_action_renew').'</a></div>';
                }
                else if($licenses_expiry_daysDiff >= 1 && $licenses_expiry_daysDiff <= 15)
                {
                  echo '<div class="alert alert-danger text-center" style="margin-bottom: 0px;">'.str_replace('{{x}}',$licenses_expiry_daysDiff,lang('qmcore_site_license_expiring_in_x_days')).' &nbsp; <a href="'.site_url('qm/site/'.$m_subdomain.'/user/check-license-key-activation').'" class="btn btn-primary text-right btn-sm">'.lang('users_license_action_renew').'</a></div>';
                }
              } 
            } 
          }
        ?>

        <?php include APPPATH.'themes/admin/global/mgv/_banners.php'; ?>

        <div class="navbar-bg"></div>
