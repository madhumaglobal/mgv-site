     <!-- Main Content -->
     <div class="main-content">
        <section class="section">
          <div class="section-body">
            <div class="row">
              <div class="col-12">
                <div class="card mgv-settings-card">
                  <div class="card-header">
                    <h4><?php echo lang('cms_redirect_manager_list_title') ?>
                    <?php $is_allow = is_action_allow('p_add_redirect_url');
                    if(!empty($is_allow) && $is_allow == 1){ ?>
                      <a href="<?php echo site_url('qm/site/'.$m_subdomain.'/cms/redirect-url/add-new'); ?>" class="page-title-action"><?php echo lang('qmcore_add_new'); ?></a>
                      <?php } ?>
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
                       <li class="breadcrumb-item active" > <?php echo lang('cms_redirect_manager_list_title'); ?></li>
                      </ol>
                    </nav>

                    <div class="tablenav top">
                      <form method="post" action="<?php echo site_url('qm/site/'.$m_subdomain.'/cms/redirect-manager'); ?>" class="search-box">
                        <input type="search" name="search_value" value="<?php echo htmlspecialchars($search_value); ?>" placeholder="<?php echo lang('qmcore_search') ?>">
                        <button class="button" type="submit"><?php echo lang('qmcore_search'); ?></button>
                      </form>
                    </div>

                    <table class="table table-bordered wp-list-table widefat striped">
                      <thead>
                        <tr>
                          <th class="column-title"><?php echo lang('cms_rm_field_source_url'); ?></th>
                          <th><?php echo lang('cms_rm_field_destination_url'); ?></th>
                          <th class="column-date"><?php echo lang('cms_list_date'); ?></th>
                        </tr>
                      </thead>
                      <tbody>
                      <?php
                      $is_allow_coloum = is_action_allow_array(array('p_delete_redirect_url'));
                      if (!empty($redirect_managers_data)) {
                        $x=1 + $pagenum;  
                        foreach ($redirect_managers_data as $redirect_manager) {
                          $date_stamp = !empty($redirect_manager->created_at) ? strtotime($redirect_manager->created_at) : FALSE;
                        ?>
                        <tr>
                          <td class="column-title">
                            <strong><?= htmlspecialchars(str_replace('.html', '', $redirect_manager->source_url)); ?></strong>
                            <?php if(!empty($is_allow_coloum) && $is_allow_coloum == 1) { ?>
                            <div class="table-links row-actions">
                              <?php  $url = site_url('qm/site/'.$m_subdomain.'/cms/redirect-manager/delete/'.$redirect_manager->id); ?>
                              <span class="trash"><a href="javascript:void(0)" onclick="delete_details('<?php echo $url ; ?>')" class="text-danger"><?php echo lang('qmcore_delete_action'); ?></a></span>
                            </div>
                            <?php } ?>
                          </td>
                          <td>
                            <?= htmlspecialchars($redirect_manager->destination_url); ?>
                          </td>
                          <td class="column-date">
                            <?php if (!empty($date_stamp)) { echo date('Y/m/d', $date_stamp).'<br>at '.date('g:i a', $date_stamp); } else { echo htmlspecialchars($redirect_manager->created_at); } ?>
                          </td>
                        </tr>
                    <?php $x++; 
                        } 
                    } else { ?>
                        <tr class="no-items">
                          <td class="colspanchange" colspan="3"><?php echo lang('cms_list_no_items'); ?></td>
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
