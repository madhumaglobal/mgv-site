     <!-- Main Content -->
     <div class="main-content">
        <section class="section">
          <div class="section-body">
            <div class="row">
              <div class="col-12 col-md-12 col-lg-12">
                <div class="card">
                  <div class="card-header">
                    <h4><?php echo lang('u_rlist'); ?> 
                  
                      <a href="<?php echo site_url('qm/site/'.$m_subdomain.'/role/'.$user_type_key.'/add-new'); ?>" class="page-title-action"><?php echo lang('qmcore_add_new'); ?></a>
                  </h4>
                  </div>

                  <div class="card-body p-2">

                    <nav aria-label="breadcrumb">
                      <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/dashboard'); ?>"><?php  echo lang('qmcore_home_title');  ?></a></li>
                        <li class="breadcrumb-item"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/user-types'); ?>"><?php echo lang('users_manage_user_types'); ?></a></li>
                        <li class="breadcrumb-item active"><?php echo lang('u_rlist'); ?></li>
                      </ol>
                    </nav>

                    <div class="tablenav top">
                      <form method="post" action="<?php echo site_url('qm/site/'.$m_subdomain.'/roles/'.$user_type_key); ?>" class="search-box">
                        <input type="search" name="search_value" value="<?php echo htmlspecialchars($search_value); ?>" placeholder="<?php echo lang('qmcore_search') ?>">
                        <button class="button" type="submit"><?php echo lang('qmcore_search'); ?></button>
                      </form>
                    </div>
                    <table class="table table-bordered wp-list-table widefat striped">
                      <thead>
                        <tr>
                          <th class="column-title"><?php echo lang('u_rlist'); ?></th>
                        </tr>
                      </thead>
                      <tbody>
                      <?php
                      if (!empty($roles_data)) {

                        $x=1 + $pagenum;  
                        foreach ($roles_data as $role) {?>
                        <tr>
                            <td class="column-title">
                              <strong><?php echo (!empty($role->role_name) ? ucfirst($role->role_name) : ''); ?></strong>
                              <?php if (!empty($role->description)) { ?>
                                <p class="description"><?php echo strip_tags($role->description); ?></p>
                              <?php } ?>
                              <div class="table-links row-actions">
                                <span class="permissions"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/permissions/'.$role->id);?>"><?php echo lang('u_rper'); ?></a></span>
                                <span class="edit"> | <a href="<?php echo site_url('qm/site/'.$m_subdomain.'/role/edit/'.$user_type_key.'/'.$role->id);?>"><?php echo lang('qmcore_edit_action'); ?></a></span>
                                <?php  $url = site_url('qm/site/'.$m_subdomain.'/role/delete/'.$user_type_key.'/'.$role->id); ?>
                                <span class="trash"> | <a href="javascript:void(0)" onclick="delete_details('<?php echo $url ; ?>')" class="text-danger"><?php echo lang('qmcore_delete_action'); ?></a></span>
                              </div>
                            </td>
                        </tr>
                    <?php $x++; 
                        } 
                    } else { ?>
                        <tr class="no-items">
                          <td class="colspanchange" colspan="1"><?php echo lang('cms_list_no_items'); ?></td>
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
        </section>
      </div>
