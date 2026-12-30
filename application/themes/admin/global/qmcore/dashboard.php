
<!-- Main Content -->
<div class="main-content" style="<?= (empty($global_navigation) ? 'padding-left: 30px;' : '' ); ?>">
  <section class="section">
    <div class="row">
      <div class="col-md-12 col-lg-12 col-xl-12" >
        <div class="card">
          <div class="card-header">
            <h4><?php echo lang('qmcore_sites_list_title'); ?></h4>
          </div>
          <div class="card-body p-2">
            <div class="table-responsive" style="min-height:440px;">
              <table class="table table-striped scrollbar">
                <thead>
                  <tr>
                    <th><?php echo lang('qmcore_sites_field_site'); ?></th>
                    <th><?php echo lang('qmcore_sites_field_domain'); ?></th>
                    <th><?php echo lang('qmcore_sites_field_address_location'); ?></th>
                    <th><?php echo lang('qmcore_action'); ?></th>
                  </tr>
                </thead>
                <tbody>
                <?php
                if (!empty($sites_data)) 
                {
                  foreach ($sites_data as $site_data) 
                  {
                  ?>
                  <form id="form_copy_site<?php echo $site_data->id ; ?>" class="needs-validation" novalidate="">
                    <tr class="<?php echo !empty($site_data->main_site) ? 'table-info' : '' ?>">
                      <td>
                        <div class="list-group">
                            <div class="d-flex w-100 justify-content-between">
                              
                              <?php echo (!empty($site_data->title) ? $site_data->title : ''); ?>
        
                            </div>
                            <p class="mb-1 mt-1">
                              <?php echo $site_data->description; ?>
                            </p>
                        </div>
                      </td>
                      <td>
                        <a target="_blank" href="<?php echo (isset($_SERVER['HTTPS']) ? "https://" : "http://").getSiteurlBySiteId($site_data->id); ?>"><strong><?php echo  getSiteurlBySiteId($site_data->id); ?></strong></a>
                      </td>
                      <td>
                        <?php echo (!empty($site_data->address_1) ? $site_data->address_1 : '' ).' '.(!empty($site_data->city) ? $site_data->city : '' ).' '.(!empty($site_data->state) ? $site_data->state : '' ).' '.(!empty($site_data->country) ? $site_data->country : '' ).' '.(!empty($site_data->zip_code) ? $site_data->zip_code : '' ); ?>
                      </td>
                      <td>
                        <a href="<?php echo site_url('qm/site/'.get_m_subdomain($site_data->id).'/dashboard');?>" data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo lang('qmcore_sites_action_manage_site'); ?>" class="btn btn-icon btn-primary btn-sm"><i class="fa fa-cog"></i></a>
                        <a href="javascript:void(0)" onclick="addDomainIntegrationModel('<?php echo $this->encryption->encrypt($site_data->id); ?>');" data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo lang('qmcore_sites_list_domain_integration'); ?>" class="btn btn-icon btn-primary btn-sm"><i class="fa fa-list"></i></a>
                      </td>
                    </tr>
                  </form>
                <?php 
                  } 
                } 
                ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>

          <div class="row">
            <div class="col-12 col-md-12 col-lg-12">
              <div class="card">
                <div class="card-header">
                  <h4><?php echo lang('qmcore_sites_global_settings'); ?></h4>
                </div>
                <div class="card-body">
                  <div class="setting_sync" ></div><br>
                  <div class="row">
                    <div class="col-4">
                      <div class="list-group" id="list-tab" role="tablist">
                            <?php   
                          foreach ($group_settings as $key =>  $group_setting) 
                          {
 
                              $settings = $this->setting_model->get_settings_by_setting_group($group_setting->setting_group_key);
                            
                             if (!empty($settings)) 
                             {
                                ?>
                              <a class="list-group-item list-group-item-action <?php echo (($key == '0') ? 'active' : ''); ?> " id="list-<?php echo $group_setting->id ; ?>-group-setting"
                              data-toggle="list" href="#list-<?php echo $group_setting->id ; ?>" role="tab"><?php echo lang($group_setting->group_title) ; ?></a>
                              <?php 
                            }
                          }
                           ?>
                      </div>
                    </div>

                    <div class="col-8">
                      <div class="tab-content" id="nav-tabContent">
                          <?php
                          foreach ($group_settings as $key => $group_setting) 
                          { 
                          
                          ?>
                        <div class="tab-pane fade show  <?php echo (($key == '0') ? 'active' : ''); ?>" id="list-<?php echo $group_setting->id ; ?>" role="tabpanel"
                            aria-labelledby="list-<?php echo $group_setting->id ; ?>-group-setting">
                            <?php 
                              $settings = $this->setting_model->get_settings_by_setting_group($group_setting->setting_group_key);
                            ?>
                              <?php 
                            if (!empty($settings)) 
                            {
                              ?>
                            <form id="edit_form_settings<?php echo $group_setting->id; ?>" >
                              <input type="hidden" class="form-control"  name="setting_group_key" value="<?php echo (!empty($group_setting->setting_group_key) ? $group_setting->setting_group_key : ''); ?>">
                              <table class="table table-bordered">
                                <?php 
                                foreach ($settings as $setting) 
                                { ?>
                                  <tr>
                                    <td style="width: 40%;"><b><?php echo lang($setting->setting_title) ; ?></b></td>
                                    <td> 
                                      <?php if ((isset($setting->field_type)) && ($setting->field_type == 1)) {?>
                                        <input type="text" class="form-control"  name="setting_value[<?php echo $setting->id; ?>]" value="<?php echo (!empty($setting->setting_value) ? $setting->setting_value : ''); ?>"></td>

                                      <?php }else if((isset($setting->field_type)) && ($setting->field_type == 2)) { 
                                       $options = explode(',', $setting->setting_option); ?>
                                        <select class="form-control" name="setting_value[<?php echo $setting->id; ?>]">
                                          <option value=""><?php echo lang('qmcore_dropdown_choose_text') ?></option>
                                          <?php foreach ($options as $option) { ?>
                                          <option value="<?php echo $option; ?>" <?php echo (($option == $setting->setting_value) ? 'selected': '');?>><?php echo $option; ?></option>
                                          <?php } ?>
                                        </select>
                                      <?php }else if((isset($setting->field_type)) && ($setting->field_type == 3)) {  ?>
                                     

                                        <input type="hidden" id="setting_value_<?php echo $setting->id; ?>"  name="setting_value[<?php echo $setting->id; ?>]" class="form-control" value="<?php echo (!empty($setting->setting_value) ? $setting->setting_value : '');?>"  required="">

                                        <a href="javascript:void(0)"  class="btn btn-icon icon-left btn-primary" onclick="viewSettingMediaModel('setting_value_<?php echo $setting->id; ?>');"><i class="fas fa-file-alt"></i><?php echo lang('qmcore_choose_img'); ?></a>
                                            <?php  $image_data=array();  if (!empty($setting->setting_value)) {
                                              $image_data = $this->db->where('id',$setting->setting_value)->get('images')->row(); 
                                    
                                            } ?>

                                        <div class="form-group row mb-4">
                                          <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3"></label>
                                          <div class="col-sm-12 col-md-7" id='preview_setting_value_<?php echo $setting->id; ?>'>
                                            <div id="aniimated-thumbnials" class="list-unstyled row clearfix">
                                              <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <img src="<?php echo (!empty($image_data->upload_path) ? getImageUrlByImageId($image_data->id) : base_url().'assets/admin/global/img/no-image.jpg');?>">
                                              </div>
                                            </div>
                                          </div>
                                        </div>
                                     
                                     
                                   
                                      <?php }else if((isset($setting->field_type)) && ($setting->field_type == 4)) {  ?>

                                        <textarea class="tinymce-editor"  name="setting_value[<?php echo $setting->id; ?>]" style="width:100%; height:30px!important;"><?php echo (!empty($setting->setting_value) ? $setting->setting_value : ''); ?></textarea>

                                      <?php }else if((isset($setting->field_type)) && ($setting->field_type == 5)) {  ?>
                                          <select class="form-control" name="setting_value[<?php echo $setting->id; ?>]">
                                            <option value=""><?php echo lang('qmcore_dropdown_choose_text'); ?></option>
                                            <?php foreach ($menus as $menu) { ?>
                                            <option value="<?php echo $menu->id; ?>"  <?php echo (($menu->id == $setting->setting_value) ? 'selected': '');?>><?php echo $menu->menu_name; ?></option>
                                            <?php } ?>
                                          </select>
                                      <?php }else if((isset($setting->field_type)) && ($setting->field_type == 6)) {  ?>
                                        <div class="input-group colorpickerinput">
                                          <input type="text" class="form-control" name="setting_value[<?php echo $setting->id; ?>]" value="<?php echo (!empty($setting->setting_value) ? $setting->setting_value : ''); ?>">
                                          <div class="input-group-append">
                                            <div class="input-group-text">
                                              <i class="fas fa" style="min-height: 20px; min-width: 20px; border: 1px solid #000;"></i>
                                            </div>
                                          </div>
                                        </div>
                                      <?php }else if((isset($setting->field_type)) && ($setting->field_type == 7)) {  ?>
                                        <select class="form-control" name="setting_value[<?php echo $setting->id; ?>]">
                                            <option value=""><?php echo lang('qmcore_dropdown_choose_text'); ?></option>
                                            <?php foreach ($pages as $page) { ?>
                                            <option value="<?php echo $page->slug; ?>"  <?php echo (($page->slug == $setting->setting_value) ? 'selected': '');?>><?php echo $page->title; ?></option>
                                            <?php } ?>
                                          </select>
                                      <?php }else if((isset($setting->field_type)) && ($setting->field_type == 8)) {  ?>
                                          <div class="pretty p-icon p-smooth">
                                              <input type="checkbox" class="form-control"  name="setting_value[<?php echo $setting->id; ?>]" value="1" <?php echo (!empty($setting->setting_value) ? 'checked' : ''); ?>>
                                              <div class="state p-primary">
                                                  <i class="icon fa fa-check"></i>
                                                  <label></label>
                                              </div>
                                          </div>
                                      <?php } ?>
                                  </tr>
                                  <?php } ?>
                              </table>
                              <div class="card-footer text-right">
                                  <?php  $url = site_url('qm/site/'.$m_subdomain.'/setting/update-settings'); ?>
                                  <button type="button" onclick="add_update_image_details('edit_form_settings<?php echo $group_setting->id; ?>','<?php echo $url  ?>')" class="btn btn-primary qm_submit_btn"><?php echo lang('qmcore_update'); ?></button>
                              </div>
                            </form>
                          <?php } ?>
                          <?php 
                          $sub_group_settings = $this->db->where('display_status',1)->where('active_status',1)->where('parent_group_key',$group_setting->setting_group_key)->where('global_setting','1')->order_by('serial_no','asc')->get('setting_group')->result();
                          if (!empty($sub_group_settings)) 
                          {
         
                          ?>
                          <div id="accordion">
                              <?php  
                              foreach ($sub_group_settings as $key => $sub_group_setting) 
                              { 

                                $settings = $this->setting_model->get_settings_by_setting_group($sub_group_setting->setting_group_key);

                                if (!empty($settings)) 
                                {
                            ?>
                                  <div class="accordion">
                                    <div class="accordion-header" role="button" data-toggle="collapse" data-target="#panel-body-<?php echo $sub_group_setting->id; ?>"
                                      aria-expanded="true">
                                      <h4><?php echo (!empty($sub_group_setting->group_title) ? $sub_group_setting->group_title : '' ); ?></h4>
                                    </div>
                                    <div class="accordion-body collapse " id="panel-body-<?php echo $sub_group_setting->id; ?>" data-parent="#accordion">
                                    <form id="edit_form_settings<?php echo $sub_group_setting->id; ?>" >
                                      <table class="table table-bordered">
                                        <?php foreach ($settings as $setting) { ?>
                                          <tr>
                                            <td style="width: 40%;"><b><?php echo lang($setting->setting_title) ; ?></b></td>
                                            <td> 
                                              <?php if ((isset($setting->field_type)) && ($setting->field_type == 1)) {?>
                                                <input type="text" class="form-control"  name="setting_value[<?php echo $setting->id; ?>]" value="<?php echo (!empty($setting->setting_value) ? $setting->setting_value : ''); ?>"></td>

                                              <?php }else if((isset($setting->field_type)) && ($setting->field_type == 2)) { 
                                              $options = explode(',', $setting->setting_option); ?>
                                                <select class="form-control" name="setting_value[<?php echo $setting->id; ?>]">
                                                  <option value=""><?php echo lang('qmcore_dropdown_choose_text') ?></option>
                                                  <?php foreach ($options as $option) { ?>
                                                  <option value="<?php echo $option; ?>" <?php echo (($option == $setting->setting_value) ? 'selected': '');?>><?php echo $option; ?></option>
                                                  <?php } ?>
                                                </select>
                                              <?php }else if((isset($setting->field_type)) && ($setting->field_type == 3)) {  ?>
                                            

                                                <input type="hidden" id="setting_value_<?php echo $setting->id; ?>"  name="setting_value[<?php echo $setting->id; ?>]" class="form-control" value="<?php echo (!empty($setting->setting_value) ? $setting->setting_value : '');?>"  required="">

                                                <a href="javascript:void(0)"  class="btn btn-icon icon-left btn-primary" onclick="viewSettingMediaModel('setting_value_<?php echo $setting->id; ?>');"><i class="fas fa-file-alt"></i><?php echo lang('qmcore_choose_img'); ?></a>
                                                    <?php  $image_data=array();  if (!empty($setting->setting_value)) {
                                                      $image_data = $this->db->where('id',$setting->setting_value)->get('images')->row(); 
                                            
                                                    } ?>

                                                <div class="form-group row mb-4">
                                                  <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3"></label>
                                                  <div class="col-sm-12 col-md-7" id='preview_setting_value_<?php echo $setting->id; ?>'>
                                                    <div id="aniimated-thumbnials" class="list-unstyled row clearfix">
                                                      <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                        <img src="<?php echo (!empty($image_data->upload_path) ? getImageUrlByImageId($image_data->id,$site_folder) : base_url().'assets/admin/global/img/no-image.jpg');?>">
                                                      </div>
                                                    </div>
                                                  </div>
                                                </div>
                                            
                                            
                                          
                                              <?php }else if((isset($setting->field_type)) && ($setting->field_type == 4)) {  ?>

                                                <textarea class="tinymce-editor"  name="setting_value[<?php echo $setting->id; ?>]" style="width:100%; height:30px!important;"><?php echo (!empty($setting->setting_value) ? $setting->setting_value : ''); ?></textarea>

                                              <?php }else if((isset($setting->field_type)) && ($setting->field_type == 5)) {  ?>
                                                  <select class="form-control" name="setting_value[<?php echo $setting->id; ?>]">
                                                    <option value=""><?php echo lang('qmcore_dropdown_choose_text'); ?></option>
                                                    <?php foreach ($menus as $menu) { ?>
                                                    <option value="<?php echo $menu->id; ?>"  <?php echo (($menu->id == $setting->setting_value) ? 'selected': '');?>><?php echo $menu->menu_name; ?></option>
                                                    <?php } ?>
                                                  </select>
                                              <?php }else if((isset($setting->field_type)) && ($setting->field_type == 6)) {  ?>
                                                <div class="input-group colorpickerinput">
                                                  <input type="text" class="form-control" name="setting_value[<?php echo $setting->id; ?>]" value="<?php echo (!empty($setting->setting_value) ? $setting->setting_value : ''); ?>">
                                                  <div class="input-group-append">
                                                    <div class="input-group-text">
                                                      <i class="fas fa" style="min-height: 20px; min-width: 20px; border: 1px solid #000;"></i>
                                                    </div>
                                                  </div>
                                                </div>
                                              <?php }else if((isset($setting->field_type)) && ($setting->field_type == 7)) {  ?>
                                                <select class="form-control" name="setting_value[<?php echo $setting->id; ?>]">
                                                    <option value=""><?php echo lang('qmcore_dropdown_choose_text'); ?></option>
                                                    <?php foreach ($pages as $page) { ?>
                                                    <option value="<?php echo $page->slug; ?>"  <?php echo (($page->slug == $setting->setting_value) ? 'selected': '');?>><?php echo $page->title; ?></option>
                                                    <?php } ?>
                                                  </select>
                                              <?php }else if((isset($setting->field_type)) && ($setting->field_type == 8)) {  ?>
                                                    <div class="pretty p-icon p-smooth">
                                                        <input type="checkbox" class="form-control"  name="setting_value[<?php echo $setting->id; ?>]" value="1" <?php echo (!empty($setting->setting_value) ? 'checked' : ''); ?>>
                                                        <div class="state p-primary">
                                                            <i class="icon fa fa-check"></i>
                                                            <label></label>
                                                        </div>
                                                    </div>
                                              <?php } ?>
                                          </tr>
                                        <?php } ?>
                                      </table>
                                      <div class="card-footer text-right">
                                        <?php  $url = site_url('qm/site/'.$m_subdomain.'/setting/update-settings'); ?>
                                        <button type="button" onclick="add_update_image_details('edit_form_settings<?php echo $sub_group_setting->id; ?>','<?php echo $url  ?>')" class="btn btn-primary qm_submit_btn"><?php echo lang('qmcore_update'); ?></button>
                                      </div>
                                    </form>
                                    </div>
                                  </div>
                              <?php
                                } 
                              } 
                              ?>
                            </div>
                            <?php 
                            }
                            ?>
                          </div>
                          <?php } ?>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>


<script type="text/javascript">
  function viewSettingMediaModel(field_id,site_id='') {
    /* image_type single and multiple*/
     $.ajax({
         url: "<?php echo base_url(); ?>cms/image/media_setting_library_model/single/"+field_id+"/"+site_id,
         success: function(result) {
             $('.show--media-library-model').html(result);
             $('.show--media-library-model').modal('show');

         }
     });
  }
</script>
    <!-- <div class="row ">
      <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="card card-statistic-1">
          <div class="card-icon l-bg-cyan">
            <i class="fas fa-globe" style="font-size: 35px;"></i>
          </div>
          <div class="card-wrap">
            <div class="padding-20">
              <div class="text-right">
                <h3 class="font-light mb-0">
                  <i class="ti-arrow-up text-success"></i> <?php echo $sites_count ; ?>
                </h3>
                <span class="text-muted"><?php echo lang('qmcore_home_sites'); ?></span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="card card-statistic-1">
          <div class="card-icon l-bg-green">
            <i class="fas fa-check-circle" style="font-size: 35px;"></i>
          </div>
          <div class="card-wrap">
            <div class="padding-20">
              <div class="text-right">
                <h3 class="font-light mb-0">
                  <i class="ti-arrow-up text-success"></i> <?php echo $verified_domains_count ; ?>
                </h3>
                <span class="text-muted"><?php echo lang('qmcore_home_verified_domains'); ?></span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="card card-statistic-1">
          <div class="card-icon l-bg-cyan-dark">
            <i class="fas fa-users" style="font-size: 35px;"></i>
          </div>
          <div class="card-wrap">
            <div class="padding-20">
              <div class="text-right">
                <h3 class="font-light mb-0">
                  <i class="ti-arrow-up text-success"></i> <?php echo $all_users_count ; ?>
                </h3>
                <span class="text-muted"><?php echo lang('qmcore_home_users'); ?></span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="card card-statistic-1">
          <div class="card-icon l-bg-orange">
            <i class="fas fa-chart-bar" style="font-size: 35px;"></i>
          </div>
          <div class="card-wrap">
            <div class="padding-20">
              <div class="text-right">
                <h3 class="font-light mb-0">
                  <i class="ti-arrow-up text-success"></i> <?php echo $open_lead_count ; ?>
                </h3>
                <span class="text-muted"><?php echo lang('qmcore_home_open_leads'); ?></span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-4 col-md-6 col-sm-6 col-12">
        <div class="card card-statistic-1">
          <div class="card-icon l-bg-yellow">
            <i class="fas fa-info-circle" style="font-size: 35px;"></i>
          </div>
          <div class="card-wrap">
            <div class="padding-20">
              <div class="text-right">
                <h3 class="font-light mb-0">
                  <i class="ti-arrow-up text-success"></i> <?php echo $panding_for_verification_count ; ?>
                </h3>
                <span class="text-muted"><?php echo lang('qmcore_home_domain_pending_for_verification'); ?></span>
              </div>
            </div>
          </div>
        </div>
      </div>


      <div class="col-lg-4 col-md-6 col-sm-6 col-12">
        <div class="card card-statistic-1">
          <div class="card-icon l-bg-red">
            <i class="fas fa-headset" style="font-size: 35px;"></i>
          </div>
          <div class="card-wrap">
            <div class="padding-20">
              <div class="text-right">
                <h3 class="font-light mb-0">
                  <i class="ti-arrow-up text-success"></i><?php echo $open_ticket_count ; ?>
                </h3>
                <span class="text-muted"><?php echo lang('qmcore_home_open_tickets'); ?></span>
              </div>
            </div>
          </div>
        </div>
      </div>


      <div class="col-lg-4 col-md-6 col-sm-6 col-12">
        <div class="card card-statistic-1">
          <div class="card-icon l-bg-red">
            <i class="fas fa-tasks" style="font-size: 35px;"></i>
          </div>
          <div class="card-wrap">
            <div class="padding-20">
              <div class="text-right">
                <h3 class="font-light mb-0">
                  <i class="ti-arrow-up text-success"></i> <?php echo $to_do_lists_count ; ?>
                </h3>
                <span class="text-muted"><?php echo lang('qmcore_home_my_to_do_list'); ?></span>
              </div>
            </div>
          </div>
        </div>
      </div> -->

      <?php /*
      <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="card card-statistic-1">
          <div class="card-icon l-bg-green">
            <i class="fas fa-user"></i>
          </div>
          <div class="card-wrap">
            <div class="padding-20">
              <div class="text-right">
                <h3 class="font-light mb-0">
                  <i class="ti-arrow-up text-success"></i>
                </h3>
                <span class="text-muted"><?php echo lang('qmcore_home_my_profile'); ?></span>
              </div>
            </div>
          </div>
        </div>
      </div>
     */ ?>
    <!-- </div> -->

    <!-- <div class="row">
      <div class="col-md-6 col-lg-6 col-xl-6">
        <div class="card">
          <div class="card-header">
            <h4><?php echo lang('qmcore_home_location_wise_users'); ?></h4>
          </div>
          <div class="card-body">
            <div id="visitorMap"></div>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-6 col-xl-6" >
        <div class="card">
          <div class="card-header">
            <h4><?php echo lang('qmcore_home_to_do_list_title'); ?></h4>
            <a href="javascript:void(0)"  data-original-title="<?php echo lang('qmcore_todo_add_task_popup_title'); ?>"  data-toggle="modal" data-target="#ToDoListModal"  class="btn-primary btn-sm btn-icon">
              <i class="fa fa-plus"></i>
            </a>
          </div>
          <div class="card-body p-2" style="min-height:440px;">
            <div class="table-responsive">
              <table class="table table-striped">
                <tbody><tr>
                  <th class="text-center">
                   #
                  </th>
                  <th><?php echo lang('qmcore_todo_field_date') ?></th>
                  <th><?php echo lang('qmcore_todo_field_title') ?></th>
                </tr>
                <?php if (!empty($today_todos_data)) { 
                    $x=1; foreach ($today_todos_data as $todo_data) {
                ?>
                <tr>
                  <td class="text-center">
                    <div class="custom-checkbox custom-control">
                      <input type="checkbox" onclick="change_to_do_status('<?php echo $todo_data->id; ?>');"  data-checkboxes="mygroup" class="custom-control-input" <?php echo (!empty($todo_data->status) ? 'checked' : ''); ?> id="checkbox-<?php echo $todo_data->id; ?>">
                      <label for="checkbox-<?php echo $todo_data->id; ?>" class="custom-control-label">&nbsp;</label>
                    </div>
                  </td>
                  <td class="del-class-<?php echo $todo_data->id; ?>"><?php echo (!empty($todo_data->status) ? '<s>' : '').(!empty($todo_data->created_at) ? $todo_data->created_at : '').(!empty($todo_data->status) ? '</s>' : ''); ?></td>
                  <td class="del-class-<?php echo $todo_data->id; ?>"><?php echo (!empty($todo_data->status) ? '<s>' : '').(!empty($todo_data->task) ? $todo_data->task : '').(!empty($todo_data->status) ? '</s>' : ''); ?></td>
                </tr>
                <?php  $x++;  } 
                    }?>
              </tbody></table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div> -->

    <!-- Modal with form -->
    <!-- <div class="modal fade" id="ToDoListModal" tabindex="-1" role="dialog" aria-labelledby="formModal"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
            <h5 class="modal-title" id="formModal"><?php echo lang('qmcore_todo_add_task_popup_title') ?></h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>
            <div class="modal-body">
            <form id="add_form_todo" class="needs-validation" novalidate="">
                <div class="form-group">
                    <input type="hidden" name="current_url" value="<?php echo $_SERVER['REQUEST_URI'];    ; ?>">
                    <label><?php echo lang('qmcore_todo_field_title') ?></label>
                    <textarea type="text" class="form-control" name="task"></textarea>
                </div>

                <div class="form-group">
                    <label><?php echo lang('qmcore_todo_field_comment') ?></label>
                    <textarea type="text" class="form-control" name="comment"></textarea>
                </div>

                <div class="form-group">
                    <label><?php echo lang('qmcore_todo_field_date') ?></label>
                    <input type="date" class="form-control" name="date">
                </div>
                <?php  $url = site_url('qm/to-do/add'); ?>
                <div class="text-center">
                <button type="button" onclick="add_update_image_details('add_form_todo','<?php echo $url  ?>')"  class="btn btn-primary m-t-15 waves-effect qm_submit_btn"><?php echo lang('qmcore_add_btn') ?></button>
              </div>
            </form>
            </div>
        </div>
        </div>
    </div> -->

<script type="text/javascript">
  $( document ).ready(function() {
    $('#visitorMap').vectorMap({
      map: 'world_en',
      backgroundColor: '#ffffff',
      borderColor: '#f2f2f2',
      borderOpacity: .8,
      borderWidth: 1,
      hoverColor: '#000',
      hoverOpacity: .8,
      color: '#ddd',
      normalizeFunction: 'linear',
      selectedRegions: false,
      showTooltip: true,
      pins: {
        <?php if (!empty($country_wise_users)) {
          foreach ($country_wise_users as $country_wise_user) {
        ?>
        '<?php echo strtolower($country_wise_user->country_code); ?>' : '<div class="jqvmap-circle"></div>',
        <?php }
      } ?>
      },
      onRegionClick: function (element, code, region) {
        var opts = {
          title: 'Choosed',
          message: 'You clicked "'
            + region
            + '" which has the code: '
            + code.toUpperCase()
        };

        /* iziToast.info(opts); */
      }
    });
  }); 


  
</script>


<script>
    function change_to_do_status(id)
    {
        if($('#checkbox-'+id).prop('checked')) {
            status = '1';
        }else{
            status ='0';
        }
        $.ajax({
            url: "<?php echo base_url(); ?>analytics/admin/update_to_do_status/"+id,
            type: 'POST',
            data: {'status':status},
            success: function(result) {
              if(result != '1'){
                var content = $('.del-class-'+id).text();
                var del_class = 'del-class-'+id;
                var del_replace = '<td class="'+del_class+'">'+content+'</td>';
                $('.'+del_class).replaceWith(del_replace)
            
              }else{
                $('.del-class-'+id).wrapInner('<s></s>');
              }
            }
        });
    }


    function addDomainIntegrationModel(site_id) {
        $.ajax({
            url: "<?php echo base_url(); ?>qmcore/site/doamin_integration_model/"+site_id,
            success: function(result) {
                $('.show--media-library-model').modal('show');
                $('.show--media-library-model').html('');
                $('.show--media-library-model').html(result);

            }
        });
      }
</script>
