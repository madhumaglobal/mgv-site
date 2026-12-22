<?php
  if (empty($active_theme)) {
    $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
  }
  if (empty($group_settings)) {
    $group_settings = function_exists('mgv_site_settings_group_settings') ? mgv_site_settings_group_settings() : array();
  }
  if (!isset($active_setting_group)) {
    $active_setting_group = '';
  }

  $mgv_settings_label = function ($key, $fallback) {
    $label = lang($key);
    if ($label === $key || $label === '') {
      return $fallback;
    }
    return $label;
  };

  $mgv_settings_tab_class = function ($is_active) {
    return 'mgv-settings-tab'.(!empty($is_active) ? ' is-active' : '');
  };
?>
<nav class="mgv-settings-nav mgv-settings-tabs" aria-label="Site settings">
  <a class="<?php echo $mgv_settings_tab_class(!empty($active_setting_group) && ('site-settings' == $active_setting_group)); ?>" href="<?= site_url('qm/site/'.$m_subdomain.'/settings'); ?>"><?php echo $mgv_settings_label('set_group_site_settings', 'Site settings'); ?></a>
  <?php
  foreach ($group_settings as $key => $group_setting)
  {
      $settings = $this->setting_model->get_site_settings_by_setting_group(array('site_id'=>$site_details->id,'m_sub_domain'=>(!empty($site_details->m_sub_domain) ? $site_details->m_sub_domain : NULL)),$group_setting->setting_group_key);

      if (!empty($settings))
      {
          if ($group_setting->setting_group_key == 'GENERAL_SETTINGS')
          {
              $is_allow = is_action_allow('p_general_settings');
              if(!empty($is_allow) && $is_allow == 1)
              {
          ?>
              <a class="<?php echo $mgv_settings_tab_class(strtolower($group_setting->setting_group_key) == $active_setting_group); ?>" href="<?= site_url('qm/site/'.$m_subdomain.'/general-settings'); ?>"><?php echo lang($group_setting->group_title); ?></a>
          <?php
              }
          }
          else
          {
              if ($group_setting->setting_group_key != 'ECOMMERCE_SETTINGS')
              {
                  $is_allow = is_action_allow('p_site_settings');
                  if(!empty($is_allow) && $is_allow == 1)
                  {
                      ?>
                          <a class="<?php echo $mgv_settings_tab_class(strtolower($group_setting->setting_group_key) == $active_setting_group); ?>" href="<?= site_url('qm/site/'.$m_subdomain.'/setting/'.strtolower($group_setting->setting_group_key)); ?>"><?php echo lang($group_setting->group_title); ?></a>
                      <?php
                  }
              }
          }
      }
  }

  $is_allow = is_action_allow('p_site_settings');
  if(!empty($is_allow) && $is_allow == 1)
  {
  ?>
  <a class="<?php echo $mgv_settings_tab_class(!empty($active_setting_group) && ('permalinks' == $active_setting_group)); ?>" href="<?= site_url('qm/site/'.$m_subdomain.'/setting/permalinks'); ?>"><?php echo $mgv_settings_label('set_group_permalinks', 'Permalinks'); ?></a>
  <?php
  }
  $is_allow = is_action_allow('p_color_schemes');
  if(!empty($is_allow) && $is_allow == 1)
  {
  ?>
  <a class="<?php echo $mgv_settings_tab_class(!empty($active_setting_group) && ('color-scheme' == $active_setting_group)); ?>" href="<?= site_url('qm/site/'.$m_subdomain.'/setting/color-scheme'); ?>"><?php echo $mgv_settings_label('qmcore_color_schemes_title', 'Color schemes'); ?></a>
  <?php
  }
  $is_allow = is_action_allow('p_languages');
  if(!empty($is_allow) && $is_allow == 1)
  {
  ?>
  <a class="<?php echo $mgv_settings_tab_class(!empty($active_setting_group) && ('languages' == $active_setting_group)); ?>" href="<?= site_url('qm/site/'.$m_subdomain.'/setting/languages'); ?>"><?php echo $mgv_settings_label('qmcore_languages_title', 'Site languages'); ?></a>
  <?php
  }
  $is_allow = is_action_allow('p_countries');
  if(!empty($is_allow) && $is_allow == 1)
  {
  ?>
  <a class="<?php echo $mgv_settings_tab_class(!empty($active_setting_group) && ('countries' == $active_setting_group)); ?>" href="<?= site_url('qm/site/'.$m_subdomain.'/setting/countries'); ?>"><?php echo $mgv_settings_label('qmcore_countries_title', 'Countries'); ?></a>
  <?php
  }
  $is_allow = is_action_allow('p_content_types');
  if(!empty($is_allow) && $is_allow == 1)
  {
  ?>
  <a class="<?php echo $mgv_settings_tab_class(!empty($active_setting_group) && ('content_types' == $active_setting_group)); ?>" href="<?= site_url('qm/site/'.$m_subdomain.'/cms/content-types'); ?>"><?php echo $mgv_settings_label('cms_content_type_list_title', 'Content types'); ?></a>
  <?php
  }
  ?>
  <a class="<?php echo $mgv_settings_tab_class(!empty($active_setting_group) && ('menus' == $active_setting_group)); ?>" href="<?= site_url('qm/site/'.$m_subdomain.'/cms/menus'); ?>"><?php echo $mgv_settings_label('nav_site_menus', 'Navigation menus'); ?></a>
  <?php
  $bookmark_content_types = function_exists('mgv_site_settings_bookmark_types') ? mgv_site_settings_bookmark_types() : array();
  if (!empty($bookmark_content_types))
  {
      foreach ($bookmark_content_types as $bookmark_content_type)
      {
          $bookmark_group = strtolower($bookmark_content_type->content_type_key);
          $bookmark_label = lang($bookmark_content_type->content_type);
          if ($bookmark_label === $bookmark_content_type->content_type || $bookmark_label === '')
          {
              $bookmark_label = $bookmark_content_type->content_type_key;
          }
          ?>
          <a class="<?php echo $mgv_settings_tab_class(!empty($active_setting_group) && ($bookmark_group == $active_setting_group)); ?>" href="<?= site_url('qm/site/'.$m_subdomain.'/cms/'.$bookmark_content_type->content_type_key); ?>"><?php echo htmlspecialchars($bookmark_label, ENT_QUOTES, 'UTF-8'); ?></a>
          <?php
      }
  }
  $is_allow = is_action_allow('p_redirect_manager');
  if(!empty($is_allow) && $is_allow == 1)
  {
  ?>
  <a class="<?php echo $mgv_settings_tab_class(!empty($active_setting_group) && ('redirect_manager' == $active_setting_group)); ?>" href="<?= site_url('qm/site/'.$m_subdomain.'/cms/redirect-manager'); ?>"><?php echo $mgv_settings_label('nav_site_content_redirect_manager', 'Redirect manager'); ?></a>
  <?php
  }
  ?>
  <a class="<?php echo $mgv_settings_tab_class(!empty($active_setting_group) && ('custom_css' == $active_setting_group)); ?>" href="<?= site_url('qm/site/'.$m_subdomain.'/cms/template/custom-css'); ?>"><?php echo $mgv_settings_label('nav_site_add_custom_css', 'Custom CSS'); ?></a>
  <?php
  $email_settings_label = $mgv_settings_label('qmcore_email_settings', 'Email settings');
  ?>
  <a class="<?php echo $mgv_settings_tab_class(!empty($active_setting_group) && ('email_settings' == $active_setting_group)); ?>" href="<?= site_url('qm/site/'.$m_subdomain.'/setting/email-settings'); ?>"><?php echo $email_settings_label; ?></a>
</nav>
