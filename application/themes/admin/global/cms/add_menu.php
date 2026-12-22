      <div class="main-content">
        <section class="section">
          <div class="section-body">
            <div class="row">
              <div class="col-12">
                <div class="card mgv-settings-card">
                  <div class="card-header">
                    <h4><?php echo lang('cms_nav_add_new_menu_title'); ?></h4>
                  </div>
                  <div class="card-body">
                    <div class="row mgv-settings-layout">
                    <?php
                      if (empty($active_theme)) {
                        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
                      }
                      $this->load->view(ADMIN_THEME_PREFIX.$active_theme.'/qmcore/settings_nav');
                    ?>
                    <div class="col-lg-9 col-md-8 mgv-settings-content">
                      <div class="mgv-nav-menus">
                        <div class="mgv-nav-manage">
                          <a href="<?php echo site_url('qm/site/'.$m_subdomain.'/cms/menus'); ?>">edit your current menu</a>
                        </div>
                        <div class="mgv-nav-create">
                          <h2>Create a new menu</h2>
                          <p>Give your menu a name, then click Create Menu.</p>
                          <form id="add_form_menu" class="mgv-nav-create-form">
                            <div class="mgv-nav-field">
                              <label for="menu_name"><?php echo lang('cms_nav_field_menu_name'); ?></label>
                              <input type="text" id="menu_name" name="menu_name" class="form-control" required>
                            </div>
                            <button type="button" class="btn btn-primary qm_submit_btn" onclick="add_update_image_details('add_form_menu','<?php echo site_url('qm/site/'.$m_subdomain.'/cms/menu/add-new'); ?>')">Create Menu</button>
                          </form>
                        </div>
                      </div>
                    </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
      </div>
