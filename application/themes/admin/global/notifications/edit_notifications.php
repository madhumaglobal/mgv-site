      <!-- Main Content -->
      <div class="main-content">
        <section class="section">
            <div class="row">
         
              <div class="col-12">
                <div class="card">
                    <form id="edit_form_notification" class="needs-validation" novalidate="">
                        <div class="card-header">
                          <h4><?php echo lang('notification_edit_notification').' - '.lang((!empty($edit_data->email_subject) ? $edit_data->email_subject : '' )); ?></h4>
                        </div>
                        <div class="card-body">
                            <nav aria-label="breadcrumb">
                              <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="<?= site_url('qm/site/'.$m_subdomain.'/dashboard'); ?>"><?= lang('qmcore_home_title'); ?></a></li>
                                <li class="breadcrumb-item"><a href="<?= site_url('qm/site/'.$m_subdomain.'/dashboard'); ?>"><?=  lang(get_module_title($module_key)); ?></a></li>
                                <li class="breadcrumb-item"><a href="<?= site_url('qm/site/'.$m_subdomain.'/notifications'); ?>"><?= lang('notification_list_title'); ?></a></li>
                                <li class="breadcrumb-item active" aria-current="notification"><?= lang('cms_edit_notification'); ?></li>
                              </ol>
                            </nav>

                            <div class="form-group row">
                              <label class="col-sm-3 col-form-label"><?php echo lang('notification_field_notification_event'); ?></label>
                              <div class="col-sm-9">
                                <select class="form-control" id="notification_event" onchange="notificationEventField(this.value)" name="notification_event">
                                  <option value=""> <?php echo lang('qmcore_dropdown_choose_text'); ?></option>
                                   <?php  
                                    if (!empty($site_notification_events)) 
                                    {
                                        foreach ($site_notification_events as $site_notification_event) 
                                        {
        
                                    ?>
                                        <option value="<?= $site_notification_event->notification_event_key ?>" <?= (!empty($edit_data->notification_event) && ($edit_data->notification_event == $site_notification_event->notification_event_key)  ? 'selected' : '') ?>><?php echo lang($site_notification_event->notification_event_key) ?></option>
                                    <?php  
                                        }
                                    }   
                                    ?>
                                </select>
                              </div>
                            </div>

                            <div class="form-group row">
                              <label class="col-sm-3 col-form-label"><?php echo lang('notification_field_email_subject'); ?></label>
                              <div class="col-sm-9">
                                <input type="text" id="email_subject" name="email_subject"  value="<?php echo $edit_data->email_subject; ?>"  class="form-control" required="">
                              </div>
                            </div>

       
                            <div class="form-group row email_field">
                              <label class="col-sm-3 col-form-label"><?php echo lang('email_body'); ?></label>
                              <div class="col-sm-9">
                              <textarea id="email_body" name="email_body"  class="form-control" required=""><?php echo (!empty($edit_data->email_body) ? $edit_data->email_body : '' ); ?></textarea>
                              </div>
                            </div>
                            
                            <div class="form-group row sms_field">
                              <label class="col-sm-3 col-form-label"><?php echo lang('sms'); ?></label>
                              <div class="col-sm-9">
                              <textarea id="sms" name="sms" class="form-control"  required=""><?php echo (!empty($edit_data->sms) ? $edit_data->sms : '' ); ?></textarea>
                              </div>
                            </div>

                            <div class="form-group row in_app_field">
                              <label class="col-sm-3 col-form-label"><?php echo lang('in_app_notification_title'); ?></label>
                              <div class="col-sm-9">
                              <textarea id="in_app_notification_title" name="in_app_notification_title"  class="form-control" required=""><?php echo (!empty($edit_data->in_app_notification_title) ? $edit_data->in_app_notification_title : '' ); ?></textarea>
                              </div>
                            </div>

                            <div class="form-group row in_app_field">
                              <label class="col-sm-3 col-form-label"><?php echo lang('in_app_notification_description'); ?></label>
                              <div class="col-sm-9">
                              <textarea id="in_app_notification_description" name="in_app_notification_description" class="form-control" required=""><?php echo (!empty($edit_data->in_app_notification_description) ? $edit_data->in_app_notification_description : '' ); ?></textarea>
                              </div>
                            </div>

                            <div class="form-group row in_app_field">
                              <label class="col-sm-3 col-form-label"><?php echo lang('in_app_notification_destination_link'); ?></label>
                              <div class="col-sm-9">
                              <textarea  id="in_app_notification_destination_link" name="in_app_notification_destination_link"  class="form-control" required=""><?php echo (!empty($edit_data->in_app_notification_destination_link) ? $edit_data->in_app_notification_destination_link : '' ); ?></textarea>
                              </div>
                            </div>

                            <div class="form-group row whatsapp_field">
                              <label class="col-sm-3 col-form-label"><?php echo lang('whatsapp_text'); ?></label>
                              <div class="col-sm-9">
                              <textarea type="whatsapp_text" id="whatsapp_text" name="whatsapp_text"  class="form-control" required=""><?php echo (!empty($edit_data->whatsapp_text) ? $edit_data->whatsapp_text : '' ); ?></textarea>
                              </div>
                            </div>

                            <div class="card-footer text-right">
                                 <?php  $url = site_url('qm/site/'.$m_subdomain.'/notification/edit/'.$edit_data->id); ?>
                                <button type="button" onclick="add_update_image_details('edit_form_notification','<?php echo $url  ?>')" class="btn btn-primary qm_submit_btn"><?php echo lang('qmcore_submit_btn'); ?></button>
                            </div>

                        </div>
                    </form>
                </div>
              </div>
            </div>
        </section>
      </div>


<script>
  $('.email_field').hide();
  $('.sms_field').hide();
  $('.whatsaap_field').hide();
  $('.in_app_field').hide();

  <?php
   if(!empty($edit_data->notification_event))
   { ?>
      notificationEventField('<?= $edit_data->notification_event ?>');
  <?php  
  }
  ?>

  function notificationEventField(notification_event_key)
  {
      url_path = '<?= site_url('qm/site/'.$m_subdomain.'/notification/event-field'); ?>';
      
      $.ajax({
          url:url_path,
          method:'post',
          dataType:'json',
          data: {notification_event_key:notification_event_key},
          success:function(data){

            $('.email_field').hide();
            $('.sms_field').hide();
            $('.whatsaap_field').hide();
            $('.in_app_field').hide();


              if(data.email == '1'){
                $('.email_field').show();
              }
              
              if(data.sms == '1'){
                $('.sms_field').show();
              }

              if(data.whatsaap == '1'){
                $('.whatsaap_field').show();
              }

              if(data.in_app == '1'){
                $('.in_app_field').hide();     
              }
          }
      }) 
  
  }

</script>
