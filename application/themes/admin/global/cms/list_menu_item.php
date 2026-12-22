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
                  <div class="card-header">
                    <h4><?php echo lang('cms_nav_menu_item_list_title'); ?> 
                
                    <a href="<?php echo site_url('qm/site/'.$m_subdomain.'/cms/menu-item/add-new/'.$menu_id); ?>" class="page-title-action"><?php echo lang('qmcore_add_new'); ?></a>
                  </h4>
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
                  <div class="card-body p-2">
                    <nav aria-label="breadcrumb">
                      <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/dashboard'); ?>"><?php echo lang('qmcore_home_title'); ?></a></li>
                        <li class="breadcrumb-item"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/dashboard'); ?>"><?=  lang(get_module_title('cms')); ?></a></li>
                        <li class="breadcrumb-item"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/cms/menus'); ?>"><?php echo lang($menu_data->menu_name); ?></a></li>
                        <li class="breadcrumb-item active" aria-current="page"><?php echo lang('cms_nav_menu_item_list_title'); ?></li>
                      </ol>

                    </nav>

                    <div class="tablenav top">
                      <form method="post" action="<?php echo site_url('qm/site/'.$m_subdomain.'/cms/menu-items/'.$menu_id); ?>" class="search-box">
                        <input type="search" name="search_value" value="<?php echo htmlspecialchars($search_value); ?>" placeholder="<?php echo lang('qmcore_search') ?>">
                        <button class="button" type="submit"><?php echo lang('qmcore_search'); ?></button>
                      </form>
                    </div>
                    <table class="table table-bordered wp-list-table widefat striped">
                      <thead>
                        <tr>
                          <th class="column-title"><?php echo lang('cms_nav_item_field_title'); ?></th>
                          <th><?php echo lang('cms_nav_item_field_desc'); ?></th>
                        </tr>
                      </thead>
                      <tbody>
                      <?php
                      if (!empty($menu_items_data)) {
                        $x=1 + $pagenum;  
                        foreach ($menu_items_data as $menu_item) {?>
                        <tr>
                             <td class="column-title">
                              <strong><?php echo (!empty($menu_item->title) ? htmlspecialchars($menu_item->title) : ''); ?></strong>
                              <div class="table-links row-actions">
                                <span class="edit"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/cms/menu-item/edit/'.$menu_id.'/'.$menu_item->id);?>"><?php echo lang('qmcore_edit_action'); ?></a></span>
                                <?php  $url = site_url('qm/site/'.$m_subdomain.'/cms/menu-item/delete/'.$menu_id.'/'.$menu_item->id); ?>
                                <span class="trash"> | <a href="javascript:void(0)" onclick="delete_details('<?php echo $url ; ?>')" class="text-danger"><?php echo lang('qmcore_delete_action'); ?></a></span>
                              </div>
                            </td>
                             <td>
                              <?php echo (!empty($menu_item->description) ? $menu_item->description : ''); ?>
                            </td>
                        </tr>
                    <?php $x++; 
                        } 
                    } else { ?>
                        <tr class="no-items">
                          <td class="colspanchange" colspan="2"><?php echo lang('cms_list_no_items'); ?></td>
                        </tr>
                    <?php } ?>
                      </tbody>
                    </table>
                    <div class="tablenav bottom">
                      <div class="tablenav-pages">
                        <?php echo $links; ?>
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
      
