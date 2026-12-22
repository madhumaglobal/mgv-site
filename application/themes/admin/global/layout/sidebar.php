<?php
  $CI =& get_instance();
  $company_logo = $CI->setting_model->getAdminLogo((!empty($site_details->id) ? $site_details->id : ''));
  $current_url  = base_url($_SERVER['REQUEST_URI']);
  $uri_path = $this->uri->uri_string();
  $nav_has = function ($needle) use ($uri_path) {
    return strpos($uri_path, $needle) !== FALSE;
  };

  $pages_url = site_url('qm/site/'.$m_subdomain.'/cms/pages');
  $blogs_url = site_url('qm/site/'.$m_subdomain.'/cms/blogs');
  $comments_url = site_url('qm/site/'.$m_subdomain.'/cms/comments');
  $forms_url = site_url('qm/site/'.$m_subdomain.'/qmforms');
  $form_submissions_url = site_url('qm/site/'.$m_subdomain.'/qmforms/submissions');
  $forms_active = $nav_has('/qmforms');
  $media_url = site_url('qm/site/'.$m_subdomain.'/cms/media');
  $media_add_url = site_url('qm/site/'.$m_subdomain.'/cms/media/add-new');
  $gallery_url = site_url('qm/site/'.$m_subdomain.'/cms/gallery');
  $users_url = site_url('qm/site/'.$m_subdomain.'/users');
  $settings_url = site_url('qm/site/'.$m_subdomain.'/settings');
  $dashboard_url = site_url('qm/site/'.$m_subdomain.'/dashboard');
  $menu_label = function ($text) {
    return htmlspecialchars(trim(strip_tags($text)), ENT_QUOTES, 'UTF-8');
  };

  $media_active = $nav_has('/cms/media') || $nav_has('/cms/images') || $nav_has('/cms/image') || $nav_has('/cms/files') || $nav_has('/cms/file') || $nav_has('/cms/docs') || $nav_has('/cms/doc') || $nav_has('/cms/videos') || $nav_has('/cms/video') || $nav_has('/cms/gallery');
  $pages_active = $nav_has('/cms/pages') || $nav_has('/cms/PAGES') || $nav_has('/cms/taxonomy-list/PAGES') || $nav_has('/cms/taxonomy-list/pages');
  $blogs_active = $nav_has('/cms/blogs') || $nav_has('/cms/BLOGS') || $nav_has('/cms/taxonomy-list/BLOGS') || $nav_has('/cms/taxonomy-list/blogs');
  $settings_active = $nav_has('/settings') || $nav_has('/setting/') || $nav_has('/cms/menus') || $nav_has('/cms/menu') || $nav_has('/cms/content-types') || $nav_has('/cms/content-type') || $nav_has('/cms/redirect') || $nav_has('/cms/template/custom-css');
  $bookmark_content_types = function_exists('mgv_site_settings_bookmark_types') ? mgv_site_settings_bookmark_types() : array();
  if (!empty($bookmark_content_types)) {
    foreach ($bookmark_content_types as $bookmark_content_type) {
      $bookmark_key = $bookmark_content_type->content_type_key;
      if ($nav_has('/cms/'.strtolower($bookmark_key)) || $nav_has('/cms/'.$bookmark_key) || $nav_has('/cms/taxonomy-list/'.$bookmark_key) || $nav_has('/cms/taxonomy-list/'.strtolower($bookmark_key))) {
        $settings_active = TRUE;
      }
    }
  }
?>
<div class="main-sidebar sidebar-style-2">
  <aside id="sidebar-wrapper">
    <ul class="sidebar-menu <?= (!empty($get_user_data->temp_pass) ? 'license_not_activated' : '' ); ?> <?= (!empty($license_not_activated_class) ? $license_not_activated_class : '' ) ?>">
      <li class="dropdown <?= (($dashboard_url == $current_url) || $nav_has('/dashboard') ? 'active' : '') ?>">
        <a href="<?= $dashboard_url ?>" class="nav-link" data-menu-label="<?= $menu_label(lang('nav_site_dashboard')) ?>"><i data-feather="monitor"></i><span><?= lang('nav_site_dashboard') ?></span></a>
      </li>

      <li class="wp-menu-separator" aria-hidden="true"></li>
      <li class="dropdown <?= (($pages_url == $current_url) || $pages_active ? 'active' : '') ?>">
        <a href="<?= $pages_url ?>" class="nav-link" data-menu-label="<?= $menu_label(lang('nav_site_content_pages')) ?>"><i data-feather="file-text"></i><span><?= lang('nav_site_content_pages') ?></span></a>
      </li>
      <li class="dropdown <?= (($blogs_url == $current_url) || $blogs_active ? 'active' : '') ?>">
        <a href="<?= $blogs_url ?>" class="nav-link" data-menu-label="<?= $menu_label(lang('nav_site_content_blogs')) ?>"><i data-feather="edit-3"></i><span><?= lang('nav_site_content_blogs') ?></span></a>
      </li>
      <li class="dropdown <?= ($media_active ? 'active' : '') ?>">
        <a href="#" class="menu-toggle nav-link has-dropdown" data-menu-label="<?= $menu_label(lang('nav_site_media')) ?>"><i data-feather="image"></i><span><?= lang('nav_site_media'); ?></span></a>
        <ul class="dropdown-menu" style="display: <?= ($media_active ? 'block' : 'none') ?>;">
          <li class="dropdown-title"><?= lang('nav_site_media'); ?></li>
          <li class="<?= (($media_url == $current_url) || (($nav_has('/cms/media') && !$nav_has('/cms/media/add-new')) || $nav_has('/cms/images') || $nav_has('/cms/files') || $nav_has('/cms/docs') || $nav_has('/cms/videos')) ? 'active' : '') ?>"><a class="nav-link" href="<?= $media_url ?>"><?php echo lang('cms_media_library_title'); ?></a></li>
          <li class="<?= ($nav_has('/cms/media/add-new') || $nav_has('/cms/image/add-new') || $nav_has('/cms/file/add-new') || $nav_has('/cms/doc/add-new') || $nav_has('/cms/video/add-new') ? 'active' : '') ?>"><a class="nav-link" href="<?= $media_add_url ?>"><?php echo lang('qmcore_add_new'); ?></a></li>
          <li class="<?= (($gallery_url == $current_url) || $nav_has('/cms/gallery') ? 'active' : '') ?>"><a class="nav-link" href="<?= $gallery_url ?>"><?php echo lang('cms_gallery_list_title'); ?></a></li>
        </ul>
      </li>
      <li class="dropdown <?= (($comments_url == $current_url) || $nav_has('/cms/comments') ? 'active' : '') ?>">
        <?php $not_approve_comment = $this->db->where('status','0')->get('comments')->num_rows(); ?>
        <a href="<?= $comments_url ?>" class="nav-link" data-menu-label="<?= $menu_label(lang('cms_comment_list_title')) ?>"><i data-feather="message-circle"></i><span><?= lang('cms_comment_list_title') ?><?php echo !empty($not_approve_comment) ? ' <span class="awaiting-mod"><span class="pending-count">'.$not_approve_comment.'</span></span>' : '' ?></span></a>
      </li>
      <li class="dropdown <?= ($forms_active ? 'active' : '') ?>">
        <a href="#" class="menu-toggle nav-link has-dropdown" data-menu-label="Contact"><i data-feather="mail"></i><span>Contact</span></a>
        <ul class="dropdown-menu" style="display: <?= ($forms_active ? 'block' : 'none') ?>;">
          <li class="dropdown-title">Contact</li>
          <li class="<?= (($forms_url == $current_url) || ($nav_has('/qmforms') && !$nav_has('/qmforms/submissions') && !$nav_has('/qmforms/form/add-new')) ? 'active' : '') ?>"><a class="nav-link" href="<?= $forms_url ?>">Contact Forms</a></li>
          <li class="<?= ($nav_has('/qmforms/form/add-new') ? 'active' : '') ?>"><a class="nav-link" href="<?= site_url('qm/site/'.$m_subdomain.'/qmforms/form/add-new') ?>">Add New</a></li>
          <li class="<?= ($nav_has('/qmforms/submissions') ? 'active' : '') ?>"><a class="nav-link" href="<?= $form_submissions_url ?>">Submissions</a></li>
        </ul>
      </li>

      <li class="wp-menu-separator" aria-hidden="true"></li>
      <li class="dropdown <?= (($users_url == $current_url) || $nav_has('/users') ? 'active' : '') ?>">
        <a href="<?= $users_url ?>" class="nav-link" data-menu-label="<?= $menu_label(lang('nav_site_users')) ?>"><i data-feather="users"></i><span><?= lang('nav_site_users') ?></span></a>
      </li>
      <li class="dropdown <?= (($settings_url == $current_url) || $settings_active ? 'active' : '') ?>">
        <a href="<?= $settings_url ?>" class="nav-link" data-menu-label="<?= $menu_label(lang('nav_site_settings')) ?>"><i data-feather="settings"></i><span><?= lang('nav_site_settings') ?></span></a>
      </li>

      <?php if ( ! empty($m_subdomain)): ?>
      <li class="wp-menu-separator" aria-hidden="true"></li>
      <li class="dropdown <?= ($nav_has('/updates') ? 'active' : '') ?>">
        <a href="<?= function_exists('mgv_admin_url') ? mgv_admin_url($m_subdomain, 'updates') : site_url('qm/site/'.$m_subdomain.'/updates') ?>" class="nav-link" data-menu-label="Updates"><i data-feather="download"></i><span>Updates</span></a>
      </li>
      <li class="dropdown <?= ($nav_has('/license') ? 'active' : '') ?>">
        <a href="<?= function_exists('mgv_admin_url') ? mgv_admin_url($m_subdomain, 'license') : site_url('qm/site/'.$m_subdomain.'/license') ?>" class="nav-link" data-menu-label="Pro license"><i data-feather="award"></i><span>Pro license</span></a>
      </li>
      <li class="dropdown <?= ($nav_has('/support') ? 'active' : '') ?>">
        <a href="<?= function_exists('mgv_admin_url') ? mgv_admin_url($m_subdomain, 'support') : site_url('qm/site/'.$m_subdomain.'/support') ?>" class="nav-link" data-menu-label="Support"><i data-feather="life-buoy"></i><span>Support</span></a>
      </li>
      <?php endif; ?>
      <li class="mgv-collapse-menu">
        <a href="#" data-toggle="sidebar" class="nav-link collapse-btn" data-menu-label="Collapse menu" aria-label="Collapse menu"><span class="mgv-collapse-icon" aria-hidden="true"></span><span>Collapse menu</span></a>
      </li>
    </ul>
  </aside>
</div>
