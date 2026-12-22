      <!-- Main Content -->
      <div class="main-content">
        <section class="section">
          <div class="section-body">
            <div class="row">
              <div class="col-12">
                <div class="card mgv-settings-card">
                  <div class="card-header">
                    <h4><?php echo lang('users_user_types_edit'); ?></h4>
                  </div>

                  <div class="card-body">
                    <div class="row mgv-settings-layout">
                    <?php $this->load->view(ADMIN_THEME_PREFIX.$active_theme.'/qmcore/settings_nav'); ?>
                      <div class="col-lg-9 col-md-8 mgv-settings-content">
                            <form id="edit_form_user_type" class="needs-validation" novalidate="">
                              <div class="card-body">
                                  <div class="form-group row">
                                    <label class="col-sm-3 col-form-label"><?php echo lang('users_field_user_type_key'); ?> <span class="text-danger">*</span></label>
                                    <div class="col-sm-9">
                                      <input type="text" id="user_type_key" name="user_type_key" disabled value="<?= (!empty($edit_data->user_type_key) ? $edit_data->user_type_key : '' ) ?>" class="form-control" required="">
                                    </div>
                                  </div>

                                  <div class="form-group row">
                                      <label class="col-sm-3 col-form-label"> <?php echo lang('users_field_user_type');  ?> <span class="text-danger">*</span></label>
                                      <div class="col-sm-9">
                                          <input type="text" id="user_type" value="<?= (!empty($edit_data->user_type) ? $edit_data->user_type : '' ) ?>" name="user_type" class="form-control" required="">
                                      </div>
                                  </div>

                                  <div class="form-group row">
                                    <label class="col-sm-3 col-form-label"><?php echo lang('users_field_user_number_length'); ?> <span class="text-danger">*</span></label>
                                    <div class="col-sm-9">
                                      <input type="number" id="number_length" value="<?= (!empty($edit_data->number_length) ? $edit_data->number_length : '' ) ?>" name="number_length"  class="form-control" required="">
                                    </div>
                                  </div>

                                  <div class="form-group row">
                                    <label class="col-sm-3 col-form-label"><?php echo lang('users_field_user_number_prefix'); ?> <span class="text-danger">*</span></label>
                                    <div class="col-sm-9">
                                      <input type="text" id="prefix" name="prefix" value="<?= (!empty($edit_data->prefix) ? $edit_data->prefix : '' ) ?>" class="form-control" required="">
                                    </div>
                                  </div>

                                  <div class="form-group row">
                                    <label class="col-sm-3 col-form-label"><?php echo lang('users_field_user_number_suffix'); ?> <span class="text-danger">*</span></label>
                                    <div class="col-sm-9">
                                      <input type="text" id="suffix" name="suffix" value="<?= (!empty($edit_data->suffix) ? $edit_data->suffix : '' ) ?>" class="form-control" required="">
                                    </div>
                                  </div>

                                  <div class="form-group row">
                                    <label class="col-sm-3 col-form-label"><?php echo lang('users_field_user_number_separator'); ?> <span class="text-danger">*</span></label>
                                    <div class="col-sm-9">
                                      <input type="text" id="part_separator" name="part_separator" value="<?= (!empty($edit_data->part_separator) ? $edit_data->part_separator : '' ) ?>"  class="form-control" required="">
                                    </div>
                                  </div>

                                  <div class="form-group row">
                                    <label class="col-sm-3 col-form-label"><?php echo lang('users_field_user_number_reference'); ?> <span class="text-danger">*</span></label>
                                    <div class="col-sm-9">
                                      <input type="text" id="reference" name="reference" value="<?= (!empty($edit_data->reference) ? $edit_data->reference : '' ) ?>"  class="form-control" required="">
                                    </div>
                                  </div>

                                  
          
                                  <div class="card-footer text-right">
                                      <?php  $url = site_url('qm/site/'.$m_subdomain.'/user-type/edit/'.(!empty($edit_data->id) ? $edit_data->id : '' )); ?>
                                      <button type="button" onclick="add_update_image_details('edit_form_user_type','<?php echo $url  ?>')" class="btn btn-primary qm_submit_btn"><?php echo lang('qmcore_update'); ?></button>
                                  </div>

                              </div>
                          </form>
                      </div> 
                    </div>
                  </div>                    
                </div>
              </div>
            </div>
        </section>
      </div>

