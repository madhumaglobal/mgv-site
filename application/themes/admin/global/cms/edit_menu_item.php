      <!-- Main Content -->
      <div class="main-content">
        <section class="section">
          <div class="section-body">
            <?php /*
            <p style="padding-top: 4%;"> <?php echo  (!empty($site_details->title) ? $site_details->title : 'All Site' ); ?>
              &nbsp;
              <a class="btn-primary btn-sm" target="_blank" href="<?php echo (isset($_SERVER['HTTPS']) ? "https://" : "http://").getSiteurlBySiteId($site_details->id); ?>" style="color: white;">View Site</a>
            </p>
           */ ?>
            <div class="row">
              <div class="col-12">
                <div class="card mgv-settings-card">
                    <form id="edit_form_menu_item" class="needs-validation" novalidate="">
                        <div class="card-header">
                          <h4><?php echo lang('cms_nav_edit_nav_menu_item_title').' - '.lang($menu_data->menu_name); ?></h4>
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
                                <li class="breadcrumb-item"><a href="<?= site_url('qm/site/'.$m_subdomain.'/dashboard'); ?>"><?php echo lang('qmcore_home_title'); ?></a></li>
                                <li class="breadcrumb-item"><a href="<?= site_url('qm/site/'.$m_subdomain.'/dashboard'); ?>"><?=  lang(get_module_title('cms')); ?></a></li>
                                <li class="breadcrumb-item"><a href="<?= site_url('qm/site/'.$m_subdomain.'/cms/menus'); ?>"><?php echo lang($menu_data->menu_name); ?></a></li>
                                <li class="breadcrumb-item"><a href="<?= site_url('qm/site/'.$m_subdomain.'/cms/menu-items/'.$menu_id); ?>"><?php echo lang('cms_nav_menu_item_list_title'); ?></a></li>
                                <li class="breadcrumb-item active" aria-current="page"><?= lang('cms_nav_edit_nav_menu_item_title').' - '.lang($menu_data->menu_name); ?></li>
                              </ol>
                            </nav>

                            <div class="form-group row">
                              <label class="col-sm-3 col-form-label"><?php echo lang('cms_nav_item_field_title'); ?></label>
                              <div class="col-sm-9">
                                <input type="text" id="title" name="title" class="form-control" value="<?php echo  $edit_data->title;?>"  required="">
                              </div>
                            </div>

                            <div class="form-group row">
                                <input type="hidden" name="menu_id" value="<?php echo $menu_id ; ?>">
                            </div>


                            <div class="form-group row">
                                <label class="col-sm-3 col-form-label"><?php echo lang('cms_nav_item_field_desc'); ?></label>
                                <div class="col-sm-9">
                                    <textarea class="form-control" name="description" id="description"><?php echo  $edit_data->description;?> </textarea>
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
                                      <option value="<?php echo (!empty($menu_item->id) ? $menu_item->id : ''); ?>" <?php echo (!empty($edit_data->parent_id) && ($menu_item->id == $edit_data->parent_id) ? 'selected' : ''); ?>><?php echo (!empty($menu_item->title) ? $menu_item->title : ''); ?></option>
                                  <?php 
                                    }
                                  } ?>
                                </select>
                              </div>
                            </div>

                            <div class="form-group row">
                              <label class="col-sm-3 col-form-label"><?php echo lang('cms_nav_item_field_link'); ?></label>
                              <div class="col-sm-9 link_selected">
                                <input type="text" id="link" name="link" class="form-control" value="<?php echo  $edit_data->link;?>"  required="">
                              </div>
                            </div>

                            <div class="form-group row">
                              <label class="col-sm-3 col-form-label"><?php echo lang('cms_nav_item_field_icon_class'); ?></label>
                              <div class="col-sm-9">
                                <input type="text" id="icon_class" name="icon_class" value="<?php echo  $edit_data->icon_class;?>"  class="form-control"  required="">
                              </div>
                            </div>

                            <div class="form-group row">
                              <label class="col-sm-3 col-form-label"><?php echo lang('cms_nav_item_field_item_order'); ?></label>
                              <div class="col-sm-9">
                                <input type="number" id="menu_order" name="menu_order"  value="<?php echo  (!empty($edit_data->menu_order) ? $edit_data->menu_order : '' );?>" class="form-control"  required="">
                              </div>
                            </div>

                            <div class="card-footer text-right">
                                 <?php  $url = site_url('qm/site/'.$m_subdomain.'/cms/menu-item/edit/'.$menu_id.'/'.$edit_data->id); ?>
                                <button type="button" onclick="add_update_image_details('edit_form_menu_item','<?php echo $url  ?>')" class="btn btn-primary qm_submit_btn"><?php echo lang('qmcore_update'); ?></button>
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
