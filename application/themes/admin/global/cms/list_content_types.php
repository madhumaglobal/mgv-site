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
              <div class="col-12 col-md-12 col-lg-12">
                <div class="card mgv-settings-card">
                  <div class="card-header">
                      <h4><?php echo lang('cms_content_type_list_title'); ?>   <?php $is_allow = is_action_allow('p_add_update_content_type');
                        if(!empty($is_allow) && $is_allow == 1)
                        { ?>
                            <a href="<?php echo site_url('qm/site/'.$m_subdomain.'/cms/content-type/add-new'); ?>" class="page-title-action"><?php echo lang('qmcore_add_new'); ?></a>
                        <?php 
                        } ?>
                      </h4>
                  </div>
                <div class="card-body">
                  <div class="row mgv-settings-layout">
                    <?php $this->load->view(ADMIN_THEME_PREFIX.$active_theme.'/qmcore/settings_nav'); ?>
                    <div class="col-lg-9 col-md-8 mgv-settings-content">
                        <div class="card-body p-2">
                        <div class="tablenav top">
                          <form method="post" action="<?php echo site_url('qm/site/'.$m_subdomain.'/cms/content-types'); ?>" class="search-box">
                            <input type="search" name="search_value" value="<?php echo htmlspecialchars($search_value); ?>" placeholder="<?php echo lang('qmcore_search') ?>">
                            <button class="button" type="submit"><?php echo lang('qmcore_search'); ?></button>
                          </form>
                        </div>
                        <table class="table table-bordered wp-list-table widefat striped">
                          <thead>
                            <tr>
                              <th class="column-title"><?php echo lang('cms_content_type_field_content_type'); ?></th>
                              <th><?php echo lang('cms_content_field_status'); ?></th>
                            </tr>
                          </thead>
                          <tbody>
                          <?php
                          if (!empty($content_types_data)) {
                            $x=1;  
                            foreach ($content_types_data as $content_type_data) {?>
                            <tr>
                              <td class="column-title">
                                <strong><?php echo lang(!empty($content_type_data->content_type) ? ucfirst($content_type_data->content_type) : ''); ?></strong>
                                <div class="table-links row-actions">
                                  <?php 
                                  $row_actions = array();
                                  $is_allow = is_action_allow('p_add_update_content_type');
                                  if(!empty($is_allow) && $is_allow == 1)
                                  {
                                    if (empty($content_type_data->global_record)) 
                                    {
                                      $row_actions[] = '<span class="edit"><a href="'.site_url('qm/site/'.$m_subdomain.'/cms/content-type/edit/'.$content_type_data->id).'">'.lang('qmcore_edit_action').'</a></span>';
                                    }
                                  }
                                  $is_allow = is_action_allow('p_content_types_taxonomies');
                                  if(!empty($is_allow) && $is_allow == 1 && function_exists('mgv_content_type_has_taxonomies') && mgv_content_type_has_taxonomies($content_type_data->content_type_key))
                                  {
                                    $row_actions[] = '<span class="taxonomies"><a href="'.site_url('qm/site/'.$m_subdomain.'/cms/taxonomy-list/'.$content_type_data->content_type_key.'/CATEGORY/manage').'">'.lang(mgv_taxonomy_title_key($content_type_data->content_type_key, 'CATEGORY')).'</a></span>';
                                    $row_actions[] = '<span class="taxonomies"><a href="'.site_url('qm/site/'.$m_subdomain.'/cms/taxonomy-list/'.$content_type_data->content_type_key.'/TAG/manage').'">'.lang(mgv_taxonomy_title_key($content_type_data->content_type_key, 'TAG')).'</a></span>';
                                  }
                                  $is_allow = is_action_allow('p_content_list');
                                  if(!empty($is_allow) && $is_allow == 1)
                                  {
                                    $row_actions[] = '<span class="content"><a target="_blank" href="'.site_url('qm/site/'.$m_subdomain.'/cms/'.$content_type_data->content_type_key).'">'.lang('cms_content_type_manage_content_action').'</a></span>';
                                  }
                                  $row_actions[] = '<span class="bookmark"><a href="javascript:void(0)" onclick="content_type_bookmark(\''.$content_type_data->id.'\',\''.(!empty($content_type_data->bookmark) ?  '0' : '1' ).'\');">'.lang('cms_content_type_bookmark_action').'</a></span>';
                                  echo implode(' | ', $row_actions);
                                ?>
                                </div>
                              </td>
                              <td>
                                  <div class="pretty p-switch">
                                    <input type="checkbox" name="content_type_status" <?php echo (($content_type_data->content_type_status == 1 ) ? 'checked' : ''); ?> onchange="content_type_status_change('<?php echo $content_type_data->id;  ?>');" id="status_content_status<?php echo $content_type_data->id;  ?>"/>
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
                              <td class="colspanchange" colspan="2"><?php echo lang('cms_list_no_items'); ?></td>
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
          </div>
        </section>
      </div>
      

      <script type="text/javascript">
        function content_type_status_change(content_type_id)
        {
              if($('input[id="status_content_status'+content_type_id+'"]').is(':checked'))
              {
                  var status = 1;
              }
              else
              {
                  var status = 0;
              }
              $.ajax({
                  url: '<?php echo base_url(); ?>/cms/content/contentTypeStatusUpdate/'+ content_type_id +'/'+ status,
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
        
        function content_type_bookmark(content_type_id,status)
        {
             
              $.ajax({
                  url: '<?php echo base_url(); ?>/cms/content/contentTypeBookmarkUpdate/'+ content_type_id +'/'+status,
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
