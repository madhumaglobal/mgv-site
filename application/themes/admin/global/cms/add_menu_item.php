      <!-- Main Content -->
      <div class="main-content">
        <section class="section">
          <div class="section-body">
            <div class="row">
              <div class="col-12">
                <div class="card mgv-settings-card">
                    <form id="add_form_menu_item" class="needs-validation" novalidate="">
                        <div class="card-header">
                          <h4> <?php echo lang('cms_nav_add_new_menu_item_title'); ?></h4>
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
                            <nav aria-label="breadcrumb">
                              <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/dashboard'); ?>"><?php echo lang('qmcore_home_title'); ?></a></li>
                                <li class="breadcrumb-item"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/dashboard'); ?>"><?=  lang(get_module_title('cms')); ?></a></li>
                                <li class="breadcrumb-item"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/cms/menus'); ?>"><?php echo lang($menu_data->menu_name); ?></a></li>
                                <li class="breadcrumb-item"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/cms/menu-items/'. $menu_id); ?>"><?php echo lang('cms_nav_menu_item_list_title'); ?></a></li>
                                <li class="breadcrumb-item active" aria-current="page"><?php echo lang('cms_nav_add_new_menu_item_title'); ?></li>
                              </ol>
                            </nav>

                            <div class="form-group row">
                              <label class="col-sm-3 col-form-label"><?php echo lang('cms_nav_item_field_title'); ?></label>
                              <div class="col-sm-9">
                                <input type="text" id="title" name="title" class="form-control"  required="">
                              </div>
                            </div>

                            <div class="form-group row">
                              <div class="col-sm-9">
                               <input type="hidden" name="menu_id" value="<?php echo $menu_id ; ?>">
                              </div>
                            </div>


                            <div class="form-group row">
                                <label class="col-sm-3 col-form-label"><?php echo lang('cms_nav_item_field_desc'); ?></label>
                                <div class="col-sm-9">
                                    <textarea class="form-control"  name="description" id="description"></textarea>
                                </div>
                            </div>

                            <div class="form-group row">
                              <label class="col-sm-3 col-form-label"><?php echo lang('cms_nav_item_field_parent_menu_item'); ?></label>
                              <div class="col-sm-9">
                                <select class="form-control" name="parent_id" id="parent_id">
                                <option value="0"><?php echo lang('qmcore_dropdown_choose_text'); ?></option>
                                  <?php 
                                  if (!empty($menu_items)) 
                                  {
                                    foreach ($menu_items as $menu_item) 
                                    { ?>
                                      <option value="<?php echo (!empty($menu_item->id) ? $menu_item->id : ''); ?>"><?php echo (!empty($menu_item->title) ? $menu_item->title : ''); ?></option>
                                  <?php 
                                    }
                                  } ?>
                                </select>
                              </div>
                            </div>

                            <div class="form-group row">
                              <label class="col-sm-3 col-form-label"><?php echo lang('cms_nav_item_field_link'); ?></label>
                              <div class="col-sm-9 link_selected">
                                <input type="text" id="link" name="link" class="form-control" required="">
                              </div>
                            </div>  

                            <div class="form-group row">
                              <label class="col-sm-3 col-form-label"><?php echo lang('cms_nav_item_field_icon_class'); ?></label>
                              <div class="col-sm-9">
                                <input type="text" id="icon_class" name="icon_class" class="form-control" required="">
                              </div>
                            </div>

                            <div class="form-group row">
                              <label class="col-sm-3 col-form-label"><?php echo lang('cms_nav_item_field_item_order'); ?></label>
                              <div class="col-sm-9">
                                <input type="number" id="menu_order" name="menu_order" class="form-control" required="">
                              </div>
                            </div>

                            <div class="card-footer text-right">
                                 <?php  $url = site_url('qm/site/'.$m_subdomain.'/cms/menu-item/add-new/'.$menu_id); ?>
                                <button type="button" onclick="add_update_image_details('add_form_menu_item','<?php echo $url  ?>')" class="btn btn-primary qm_submit_btn"><?php echo lang('qmcore_submit_btn'); ?></button>
                            </div>

                    </div>
                    </div>
                        </div>
                    </form>
                </div>
              </div>
            </div>
        </section>
      </div>


