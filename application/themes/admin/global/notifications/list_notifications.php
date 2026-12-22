<!-- Main Content -->
<div class="main-content">
        <section class="section">
          <div class="section-body">
            <div class="row">
              <div class="col-12 col-md-12 col-lg-12">
                <div class="card">
                  <div class="card-header">
                    <h4><?php echo lang('notification_list_title'); ?>
                    
                   
                        <a href="<?php echo site_url('qm/site/'.$m_subdomain.'/notification/add-new'); ?>" class="page-title-action"><?php echo lang('qmcore_add_new'); ?></a>
                    </h4>
                  </div>

                  <div class="card-body p-2">
                    <nav aria-label="breadcrumb">
                      <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/dashboard'); ?>"><?php echo lang('qmcore_home_title'); ?></a></li>
                        <li class="breadcrumb-item"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/dashboard'); ?>"><?=  lang(get_module_title($module_key)); ?></a></li>
                        <li class="breadcrumb-item active" aria-current="content_types"><?php echo lang('notification_list_title'); ?></li>
                      </ol>
                    </nav>

                    <div class="tablenav top">
                      <form method="post" action="<?php echo site_url('qm/site/'.$m_subdomain.'/notifications'); ?>" class="search-box">
                        <input type="search" name="search_value" value="<?php echo htmlspecialchars($search_value); ?>" placeholder="<?php echo lang('qmcore_search') ?>">
                        <button class="button" type="submit"><?php echo lang('qmcore_search'); ?></button>
                      </form>
                    </div>
                    <table class="table table-bordered wp-list-table widefat striped">
                      <thead>
                        <tr>
                            <th class="column-title"><?php echo lang('email_subject'); ?></th>
                            <th><?php echo lang('notification_field_event'); ?></th>
                            <th><?php echo lang('notification_field_assign_user_type'); ?></th>
                        </tr>
                      </thead>
                      <tbody>
                      <?php
    
                      if (!empty($notifications_data)) {
                        $x=1 + $pagenum;  
                        foreach ($notifications_data as $notification_data) { 
                            $assign_user_types = $this->db->select('user_type_key')->where('site_id',$notification_data->site_id)->where('notification_id',$notification_data->id)->get('notification_user_type')->result();
                        
                     ?>
                        <tr>
                            <td class="column-title">
                            <strong><?php echo lang(!empty($notification_data->email_subject) ? ucfirst($notification_data->email_subject) : ''); ?></strong>
                            <div class="table-links row-actions">
                                <span class="edit"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/notification/edit/'.$notification_data->id);?>"><?php echo lang('qmcore_edit_action'); ?></a></span>
                                <span class="assign"> | <a href="javascript:void(0)" onclick="addNotificationUserTypeModel('<?php echo $notification_data->id ?>');"><?php echo lang('notifications_list_user_type_assign'); ?></a></span>
                            </div>
                            </td>
                            <td>
                                <?php echo lang(!empty($notification_data->notification_event) ? ucfirst($notification_data->notification_event) : ''); ?>
                            </td>
                            <td>
                               
                                <?php 
                                  if (!empty($assign_user_types)) 
                                  { 
                                    foreach ($assign_user_types as $assign_user_type) {
                              
                                      echo $assign_user_type->user_type_key. ',';
                                    }
                                 
                                  }
                                  else
                                  {
                                    echo 'All';
                                  }
                                ?>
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
        </section>
      </div>
    
<script>
  function addNotificationUserTypeModel(notification_id) {
      $.ajax({
          url: "<?php echo base_url().get_lang(); ?>/notifications/notification/notification_user_type_model/<?= $m_subdomain ?>/"+notification_id,
          success: function(result) {
              $('.show--media-library-model').modal('show');
              $('.show--media-library-model').html('');
              $('.show--media-library-model').html(result);

          }
      });
    }  
</script>
