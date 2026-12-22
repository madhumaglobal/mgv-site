<style>
  <?php 
    $site_folder = get_site_folder();
	
    $primary_color = $this->setting_model->get_setting('ADMIN_THEME_PRIMARY_COLOR');
    $primary_bg_color = $this->setting_model->get_setting('ADMIN_THEME_PRIMARY_BG_COLOR');

    $secondary_color = $this->setting_model->get_setting('ADMIN_THEME_SECONDARY_COLOR');
    $secondary_bg_color = $this->setting_model->get_setting('ADMIN_THEME_SECONDARY_BG_COLOR');

    $info_color = $this->setting_model->get_setting('ADMIN_THEME_INFO_COLOR');
    $info_bg_color = $this->setting_model->get_setting('ADMIN_THEME_INFO_BG_COLOR');

    $sidebar_color = $this->setting_model->get_setting('ADMIN_THEME_SIDEBAR_COLOR'); 
    $sidebar_bg_color = $this->setting_model->get_setting('ADMIN_THEME_SIDEBAR_BG_COLOR'); 

    $active_sidebar_color = $this->setting_model->get_setting('ADMIN_THEME_ACTIVE_SIDEBAR_COLOR');
    $active_sidebar_bg_color = $this->setting_model->get_setting('ADMIN_THEME_ACTIVE_SIDEBAR_BG_COLOR');

    $success_color = $this->setting_model->get_setting('ADMIN_THEME_SUCCESS_COLOR');
    $success_bg_color = $this->setting_model->get_setting('ADMIN_THEME_SUCCESS_BG_COLOR');

    $default_color = $this->setting_model->get_setting('ADMIN_THEME_DEFAULT_COLOR');
    $default_bg_color = $this->setting_model->get_setting('ADMIN_THEME_DEFAULT_BG_COLOR'); 

    $warning_color = $this->setting_model->get_setting('ADMIN_THEME_WARNING_COLOR');
    $warning_bg_color = $this->setting_model->get_setting('ADMIN_THEME_WARNING_BG_COLOR');

    $danger_color = $this->setting_model->get_setting('ADMIN_THEME_DANGER_COLOR');
    $danger_bg_color = $this->setting_model->get_setting('ADMIN_THEME_DANGER_BG_COLOR');

    $back_to_dashboard_color = $this->setting_model->get_setting('ADMIN_THEME_BACK_TO_DASHBOARD_COLOR');
    $back_to_dashboard_bg_color = $this->setting_model->get_setting('ADMIN_THEME_BACK_TO_DASHBOARD_BG_COLOR');  

  ?>
  :root{
    --primary-color: <?php echo (!empty($primary_color) ? $primary_color : '#FFFFFF' ); ?>;
    --primary-bg-color: <?php echo (!empty($primary_bg_color) ? $primary_bg_color : '#002970' ); ?>;

    --secondary-color: <?php echo (!empty($secondary_color) ? $secondary_color : '#FFFFFF' ); ?>;
    --secondary-bg-color: <?php echo (!empty($secondary_bg_color) ? $secondary_bg_color : '#007aee' ); ?>;

    --info-color: <?php echo (!empty($info_color) ? $info_color : '#FFFFFF' ); ?>;
    --info-bg-color: <?php echo (!empty($info_bg_color) ? $info_bg_color : '#299cdb' ); ?>;

    --sidebar-color: <?php echo (!empty($sidebar_color) ? $sidebar_color : '#cbd5e1' ); ?>;
    --sidebar-bg-color: <?php echo (!empty($sidebar_bg_color) ? $sidebar_bg_color : '#002970' ); ?>;

    --active-sidebar-color: <?php echo (!empty($active_sidebar_color) ? $active_sidebar_color : '#ffffff' ); ?>;
    --active-sidebar-bg-color: <?php echo (!empty($active_sidebar_bg_color) ? $active_sidebar_bg_color : '#007aee' ); ?>;

    --success-color: <?php echo (!empty($success_color) ? $success_color : '#FFFFFF' ); ?>;
    --success-bg-color: <?php echo (!empty($success_bg_color) ? $success_bg_color : '#54CA68' ); ?>;

    --default-color: <?php echo (!empty($default_color) ? $default_color : '#FFFFFF' ); ?>;
    --default-bg-color: <?php echo (!empty($default_bg_color) ? $default_bg_color : '#000000' ); ?>;

    --danger-color: <?php echo (!empty($danger_color) ? $danger_color : '#FFFFFF' ); ?>;
    --danger-bg-color: <?php echo (!empty($danger_bg_color) ? $danger_bg_color : '#f06548' ); ?>;

    --warning-color: <?php echo (!empty($warning_color) ? $warning_color : '#FFFFFF' ); ?>;
    --warning-bg-color: <?php echo (!empty($warning_bg_color) ? $warning_bg_color : '#f7b84b' ); ?>;

   /* --back-to-dashboard-color: <?php echo (!empty($back_to_dashboard_color) ? $back_to_dashboard_color : '#4a148c' ); ?>;
    --back-to-dashboard-bg-color: <?php echo (!empty($back_to_dashboard_bg_color) ? $back_to_dashboard_bg_color : '#4a148c' ); ?>; */

   /* --active-color: <?php echo (!empty($active_sidebar) ? $active_sidebar : '#fff2f6' ); ?>;*/
  }
</style>
