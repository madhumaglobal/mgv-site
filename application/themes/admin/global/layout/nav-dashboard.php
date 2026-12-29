<?php 
  $CI =& get_instance();
  $company_logo = $CI->setting_model->getAdminLogo((!empty($site_details->id) ? $site_details->id : ''));
  $site_folder =  get_site_folder(!empty($site_details->id) ? $site_details->id : '');
  $get_languages =  $this->setting_model->getLanguages();
?>
      
      <nav class="navbar navbar-expand-lg main-navbar" style="<?= (empty($global_navigation) ? 'left: 0px;' : '' ); ?>">
        <div class="form-inline mr-auto">
          <ul class="navbar-nav mr-3">
            <li>

              <?php 

              if (!empty($m_subdomain)) 
              {
              ?>
             
              <a href="#" data-toggle="sidebar" class="nav-link nav-link-lg collapse-btn" aria-label="Menu"> <i data-feather="menu"></i></a>
              <?php 
              } 
              else
              {

                if (!empty($company_logo))
                { 
              ?>
                <div class="sidebar-brand">
                  <a href="<?php echo site_url('qm/site/'.(!empty($m_subdomain) ? $m_subdomain : get_m_subdomain()).'/dashboard'); ?>"> <img style="height: 50px;" alt="" src="<?php echo (!empty($company_logo) ? base_url().getImageData($site_folder,$company_logo) : '') ?>" class="header-logo p-1" /></a>
                </div>

              <?php
                }
              }
              ?>
              </li>
             
        
              <?php 
              if(count($get_languages) > '1') 
              {
              ?>
              <li>
                <form id="set_language" class="form-inline mr-auto">
                    <input type="hidden" name="url_current" value="<?php echo (!empty($this->uri->segment(2)) ? $this->uri->segment(2) : '').(!empty($this->uri->segment(3)) ? '/'.$this->uri->segment(3) : '').(!empty($this->uri->segment(4)) ? '/'.$this->uri->segment(4) : '').(!empty($this->uri->segment(5)) ? '/'.$this->uri->segment(5) : '').(!empty($this->uri->segment(6)) ? '/'.$this->uri->segment(6) : '').(!empty($this->uri->segment(7)) ? '/'.$this->uri->segment(7) : '').(!empty($this->uri->segment(8)) ? '/'.$this->uri->segment(8) : '').(!empty($this->uri->segment(9)) ? '/'.$this->uri->segment(9) : '').(!empty($this->uri->segment(10)) ? '/'.$this->uri->segment(10) : '') ?>">
                    <select class="form-control" onchange="change_language('set_language','<?php echo base_url(get_lang().'/qmcore/home/set_language/'); ?>'+this.value)">
                        <?php 
                        foreach ($get_languages as $get_language) 
                        { 
                        ?>
                            <option value="<?php echo $get_language->language_code; ?>" <?php echo ((!empty($this->uri->segment(1)) && $this->uri->segment(1) == $get_language->language_code)  ? 'selected="selected"'  : ''  ) ; ?>><?php echo (isset($get_language->language_name) ? ucfirst($get_language->language_name) : ''); ?></option>
                        <?php 
                        } 
                        ?>
                    </select>
                </form>
              </li>
              <?php 
              } 
              ?>
            <li class="mgv-adminbar-site-item">
              <?php 
                if (!empty($_COOKIE['set_site'])){
                  $default_site = $this->db->where('id',$_COOKIE['set_site'])->get('sites')->row(); 
               
                }else{
                    $default_site = $this->db->where('main_site',1)->get('sites')->row(); 
                  
                    setcookie('set_site', $default_site->id, time() + (86400 * 30), "/", "", (bool) config_item('cookie_secure'));
                }
                $adminbar_site_name = !empty($site_details->title) ? $site_details->title : (!empty($default_site->title) ? $default_site->title : SYS_NAME);
                $adminbar_dashboard = site_url('qm/site/'.(!empty($m_subdomain) ? $m_subdomain : get_m_subdomain()).'/dashboard');
                $adminbar_logo = !empty($company_logo) ? base_url().getImageData($site_folder, $company_logo) : base_url('assets/defaults/mg-logo.png');
                $visit_site_id = !empty($site_details->id) ? $site_details->id : (!empty($default_site->id) ? $default_site->id : 0);
                $visit_site_url = '';
                if (!empty($visit_site_id)) {
                  $visit_site_url = mgv_visit_site_url($visit_site_id);
                }
              ?>
              <a class="mgv-adminbar-site" href="<?= $adminbar_dashboard ?>">
                <img class="mgv-adminbar-logo" src="<?= htmlspecialchars($adminbar_logo, ENT_QUOTES, 'UTF-8') ?>" alt="">
                <span><?= htmlspecialchars($adminbar_site_name, ENT_QUOTES, 'UTF-8') ?></span>
              </a>
              <?php if ($visit_site_url !== '') { ?>
              <div class="mgv-adminbar-submenu">
                <a href="<?= htmlspecialchars($visit_site_url, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer">Visit Site</a>
              </div>
              <?php } ?>
            </li>
          </ul>
        </div>
        <ul class="navbar-nav navbar-right">
          <?php /*
        <p><b><?php echo !empty($user_details->first_name) ? strtoupper($user_details->first_name) : ''; ?><?php echo !empty($user_details->last_name) ? ' '.strtoupper($user_details->last_name) : ''; ?></b>  
                            <?php if (!empty($user_details->user_type) && ($user_details->user_type == 's')) {  
                              $staff_role = $this->db->where('staff_role.staff_id',$user_details->id)->get('staff_role')->row();
                         
                              if (!empty($staff_role)) {
                                $staff_roles = $this->db->where('roles.id',$staff_role->role_id)->get('roles')->row(); 
                              } ?><br><span style="margin-left: -9%;"> ( <?php echo $staff_roles->role_name; ?> )</span> <?php } ?>
                              </p>
                             */ 
          ?>
          <li class="dropdown dropdown-list-toggle">
            <a href="#" class="nav-link notification-toggle nav-link-lg" data-toggle="tooltip" data-placement="top" data-original-title="<?php echo lang('qmcore_home_support'); ?>">
              <i data-feather="help-circle" class="help-circle"></i>
            </a>
          </li>
          <?php /*
          <li class="dropdown dropdown-list-toggle"><a href="#" data-toggle="dropdown"
              class="nav-link nav-link-lg message-toggle"><i data-feather="mail"></i>
              <span class="badge headerBadge1">
                6 </span> </a>
            <div class="dropdown-menu dropdown-list dropdown-menu-right pullDown">
              <div class="dropdown-header">
                Messages
                <div class="float-right">
                  <a href="#">Mark All As Read</a>
                </div>
              </div>
              <div class="dropdown-list-content dropdown-list-message">
                <a href="#" class="dropdown-item"> <span class="dropdown-item-avatar
											text-white"> <img alt="image" src="<?php echo base_url() ?>assets/admin/global/img/users/user-1.png" class="rounded-circle">
                  </span> <span class="dropdown-item-desc"> <span class="message-user">John
                      Deo</span>
                    <span class="time messege-text">Please check your mail !!</span>
                    <span class="time">2 Min Ago</span>
                  </span>
                </a> <a href="#" class="dropdown-item"> <span class="dropdown-item-avatar text-white">
                    <img alt="image" src="<?php echo base_url() ?>assets/admin/global/img/users/user-2.png" class="rounded-circle">
                  </span> <span class="dropdown-item-desc"> <span class="message-user">Sarah
                      Smith</span> <span class="time messege-text">Request for leave
                      application</span>
                    <span class="time">5 Min Ago</span>
                  </span>
                </a> <a href="#" class="dropdown-item"> <span class="dropdown-item-avatar text-white">
                    <img alt="image" src="<?php echo base_url() ?>assets/admin/global/img/users/user-5.png" class="rounded-circle">
                  </span> <span class="dropdown-item-desc"> <span class="message-user">Jacob
                      Ryan</span> <span class="time messege-text">Your payment invoice is
                      generated.</span> <span class="time">12 Min Ago</span>
                  </span>
                </a> <a href="#" class="dropdown-item"> <span class="dropdown-item-avatar text-white">
                    <img alt="image" src="<?php echo base_url() ?>assets/admin/global/img/users/user-4.png" class="rounded-circle">
                  </span> <span class="dropdown-item-desc"> <span class="message-user">Lina
                      Smith</span> <span class="time messege-text">hii John, I have upload
                      doc
                      related to task.</span> <span class="time">30
                      Min Ago</span>
                  </span>
                </a> <a href="#" class="dropdown-item"> <span class="dropdown-item-avatar text-white">
                    <img alt="image" src="<?php echo base_url() ?>assets/admin/global/img/users/user-3.png" class="rounded-circle">
                  </span> <span class="dropdown-item-desc"> <span class="message-user">Jalpa
                      Joshi</span> <span class="time messege-text">Please do as specify.
                      Let me
                      know if you have any query.</span> <span class="time">1
                      Days Ago</span>
                  </span>
                </a> <a href="#" class="dropdown-item"> <span class="dropdown-item-avatar text-white">
                    <img alt="image" src="<?php echo base_url() ?>assets/admin/global/img/users/user-2.png" class="rounded-circle">
                  </span> <span class="dropdown-item-desc"> <span class="message-user">Sarah
                      Smith</span> <span class="time messege-text">Client Requirements</span>
                    <span class="time">2 Days Ago</span>
                  </span>
                </a>
              </div>
              <div class="dropdown-footer text-center">
                <a href="#">View All <i class="fas fa-chevron-right"></i></a>
              </div>
            </div>
          </li>

          <li class="dropdown dropdown-list-toggle"><a href="#" data-toggle="dropdown"
              class="nav-link notification-toggle nav-link-lg"><i data-feather="bell" class="bell"></i>
            </a>
            <div class="dropdown-menu dropdown-list dropdown-menu-right pullDown">
              <div class="dropdown-header">
                Notifications
                <div class="float-right">
                  <a href="#">Mark All As Read</a>
                </div>
              </div>
              <div class="dropdown-list-content dropdown-list-icons">
                <a href="#" class="dropdown-item dropdown-item-unread"> <span
                    class="dropdown-item-icon bg-primary text-white"> <i class="fas
                        fa-code"></i>
                  </span> <span class="dropdown-item-desc"> Template update is
                    available now! <span class="time">2 Min
                      Ago</span>
                  </span>
                </a> <a href="#" class="dropdown-item"> <span class="dropdown-item-icon bg-info text-white"> <i class="far
                        fa-user"></i>
                  </span> <span class="dropdown-item-desc"> <b>You</b> and <b>Dedik
                      Sugiharto</b> are now friends <span class="time">10 Hours
                      Ago</span>
                  </span>
                </a> <a href="#" class="dropdown-item"> <span class="dropdown-item-icon bg-success text-white"> <i
                      class="fas
                        fa-check"></i>
                  </span> <span class="dropdown-item-desc"> <b>Kusnaedi</b> has
                    moved task <b>Fix bug header</b> to <b>Done</b> <span class="time">12
                      Hours
                      Ago</span>
                  </span>
                </a> <a href="#" class="dropdown-item"> <span class="dropdown-item-icon bg-danger text-white"> <i
                      class="fas fa-exclamation-triangle"></i>
                  </span> <span class="dropdown-item-desc"> Low disk space. Let's
                    clean it! <span class="time">17 Hours Ago</span>
                  </span>
                </a> <a href="#" class="dropdown-item"> <span class="dropdown-item-icon bg-info text-white"> <i class="fas
                        fa-bell"></i>
                  </span> <span class="dropdown-item-desc"> Welcome to Otika
                    template! <span class="time">Yesterday</span>
                  </span>
                </a>
              </div>
              <div class="dropdown-footer text-center">
                <a href="#">View All <i class="fas fa-chevron-right"></i></a>
              </div>
            </div>
          </li>

         */ ?>
        
          <?php
            $adminbar_first_name = !empty($user_details->first_name) ? $user_details->first_name : 'Admin';
            $adminbar_display_name = trim((!empty($user_details->first_name) ? $user_details->first_name : '').' '.(!empty($user_details->last_name) ? $user_details->last_name : ''));
            if ($adminbar_display_name === '') {
              $adminbar_display_name = 'Admin';
            }
            $adminbar_avatar = (!empty($user_details->upload_path) ? getImageUrlByImageId($user_details->image_id, $site_folder) : base_url().'assets/admin/global/img/no-image.jpg');
          ?>
          <li class="dropdown mgv-adminbar-account">
            <a href="#" data-toggle="dropdown" class="nav-link nav-link-user" aria-haspopup="true" aria-expanded="false">
              <span class="mgv-adminbar-welcome">Welcome Back, <?= htmlspecialchars($adminbar_first_name, ENT_QUOTES, 'UTF-8') ?></span>
              <img alt="" src="<?= htmlspecialchars($adminbar_avatar, ENT_QUOTES, 'UTF-8') ?>" class="user-img-radious-style">
            </a>
            <div class="dropdown-menu dropdown-menu-right mgv-account-menu">
              <div class="mgv-account-card">
                <img alt="" src="<?= htmlspecialchars($adminbar_avatar, ENT_QUOTES, 'UTF-8') ?>" class="mgv-account-avatar">
                <div class="mgv-account-meta">
                  <strong><?= htmlspecialchars($adminbar_display_name, ENT_QUOTES, 'UTF-8') ?></strong>
                  <?php if (!empty($m_subdomain)) { ?>
                  <a href="<?php echo site_url('qm/site/'.$m_subdomain.'/profile'); ?>">Edit Profile</a>
                  <a href="<?php echo site_url('qm/site/'.$m_subdomain.'/change-password'); ?>">Change password</a>
                  <?php } ?>
                </div>
              </div>
              <div class="mgv-account-footer">
                <a href="<?php echo site_url('analytics/admin/logout'); ?>">Log Out</a>
              </div>
            </div>
          </li>
        </ul>
      </nav>
