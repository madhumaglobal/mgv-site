 <!-- Main Content -->
      <div class="main-content">
        <section class="section">
          <div class="section-body">
            <div class="row">
              <div class="col-12 col-md-12 col-lg-12">
                <div class="card mgv-settings-card">
                  <div class="card-header">
                    <h4><?php echo lang('qmcore_settings_title'); ?></h4>
                  </div>
                  <div class="card-body">
                  <div class="setting_sync" ></div><br>
                    <div class="row">
                      <div class="col-4">
                        <div class="list-group" id="list-tab" role="tablist">
                          <?php  
                              
                          foreach ($group_settings as $key =>  $group_setting) {
 
                              $settings = $this->setting_model->get_settings_by_setting_group($group_setting->setting_group_key);
                            
                            
                             if (!empty($settings)) {
                            ?>

                          <a class="list-group-item list-group-item-action <?php echo (($key == '0') ? 'active' : ''); ?> " id="list-<?php echo $group_setting->id ; ?>-group-setting"
                            data-toggle="list" href="#list-<?php echo $group_setting->id ; ?>" role="tab"><?php echo lang($group_setting->group_title) ; ?></a>
                          <?php }
                          }
                           ?>
                        </div>
                      </div>


                      <div class="col-lg-9 col-md-8 mgv-settings-content">
                        <div class="tab-content" id="nav-tabContent">
                          <?php foreach ($group_settings as $key => $group_setting) { 
                           

                          ?>
                          <div class="tab-pane fade show  <?php echo (($key == '0') ? 'active' : ''); ?>" id="list-<?php echo $group_setting->id ; ?>" role="tabpanel"
                            aria-labelledby="list-<?php echo $group_setting->id ; ?>-group-setting">
                           <?php 
                             $settings = $this->setting_model->get_settings_by_setting_group($group_setting->setting_group_key);
                           ?>
                            <?php if (!empty($settings)) {?>
                            <form id="edit_form_settings<?php echo $group_setting->id; ?>" >
                            <input type="hidden" class="form-control"  name="setting_group_key" value="<?php echo (!empty($group_setting->setting_group_key) ? $group_setting->setting_group_key : ''); ?>">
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

                                        <a href="javascript:void(0)"  class="btn btn-icon icon-left btn-primary" onclick="viewSettingMediaModel('setting_value_<?php echo $setting->id; ?>','<?php echo $this->encryption->encrypt($site_details->id); ?>');"><i class="fas fa-file-alt"></i><?php echo lang('qmcore_choose_img'); ?></a>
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

                              


                                if (!empty($settings)) {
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

                                            <a href="javascript:void(0)"  class="btn btn-icon icon-left btn-primary" onclick="viewSettingMediaModel('setting_value_<?php echo $setting->id; ?>','<?php echo $this->encryption->encrypt($site_details->id); ?>');"><i class="fas fa-file-alt"></i><?php echo lang('qmcore_choose_img'); ?></a>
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
        </div>
      </section>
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
