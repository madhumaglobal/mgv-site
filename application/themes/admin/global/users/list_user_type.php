     <!-- Main Content -->
     <div class="main-content">
        <section class="section">
          <div class="section-body">
            <div class="row">
              <div class="col-12 col-md-12 col-lg-12">
                <div class="card mgv-settings-card">
                  <div class="card-header">
                    <h4><?php echo lang('users_manage_user_types'); ?> &nbsp; &nbsp;
                         
                              <a href="<?php echo site_url('qm/site/'.$m_subdomain.'/user-type/add-new'); ?>" class="page-title-action"><?php echo lang('qmcore_add_new'); ?></a>
                        </h4>  
                  </div>
                  <div class="card-body">
                    <div class="row mgv-settings-layout">
                    <?php $this->load->view(ADMIN_THEME_PREFIX.$active_theme.'/qmcore/settings_nav'); ?>
                      <div class="col-lg-9 col-md-8 mgv-settings-content">

                        <div class="card-body p-2">

                          <table class="table table-bordered wp-list-table widefat striped">
                            <thead>
                              <tr>
                                <th class="column-title"><?php echo lang('users_filter_user_types'); ?></th>
                                <th><?php echo lang('users_field_user_type_key'); ?></th>
                                <th><?php echo lang('cms_content_field_status'); ?></th>
                              </tr>
                            </thead>
                            <tbody>
                            <?php
                            if (!empty($user_types_data)) {
                              $x=1;  
                              foreach ($user_types_data as $user_type_data) {?>
                              <tr>
                                  <td class="column-title">
                                      <strong><?php echo (!empty($user_type_data->user_type) ? lang($user_type_data->user_type) : '') ; ?></strong>
                                      <div class="table-links row-actions">
                                        <span class="edit"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/user-type/edit/'.$user_type_data->id); ?>"><?php echo lang('qmcore_edit_action'); ?></a></span>
                                        <span class="roles"> | <a href="<?php echo site_url('qm/site/'.$m_subdomain.'/'.strtolower($user_type_data->user_type_key).'/roles'); ?>"><?php echo lang('users_manage_user_roles'); ?></a></span>
                                      </div>
                                  </td>
                                  <td>
                                      <?php echo (!empty($user_type_data->user_type_key) ? $user_type_data->user_type_key : ''); ?>
                                  </td>
                                  <td>
                                      <div class="pretty p-switch">
                                        <input type="checkbox" name="user_type_status" <?php echo (($user_type_data->user_type_status == 1 ) ? 'checked' : ''); ?> onchange="user_type_status_change('<?php echo $user_type_data->id;  ?>');" id="user_type_status<?php echo $user_type_data->id;  ?>"/>
                                        <div class="state p-primary">
                                          <label></label>
                                        </div>
                                      </div>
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
                        </div>
                  </div>
                </div>
              </div> 
            </div>
          </div>
        </section>
      </div>

      <script type="text/javascript">
        function user_type_status_change(user_type_id)
        {

             if(!$('input:checkbox#user_type_status'+user_type_id).is(':checked')){
                var status = 0;
             }else{
                var status = 1;
             }
          
              $.ajax({
                  url: '<?php echo base_url(); ?>/users/user_type/userTypeStatusUpdate/'+user_type_id +'/'+ status,
                  type: 'get',
                  dataType: 'JSON',
                  success: function (data)
                  {

                      if (data.status == 400)
                      {
                          error_message(data.msg, data.msg_type, "");
                      }
                      if (data.status == 401)
                      {
                          error_message(data.msg, data.msg_type, data.url);
                      }
                      if (data.status == 200)
                      {
                          success_message(data.msg, data.msg_type);
                      }
                      if (data.status == 201)
                      {
                          var r_url = data.url;

                          success_message(data.msg, data.msg_type, 1, r_url);
                      }
                  }
              });
         }
        
      </script>  
