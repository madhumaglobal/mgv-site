      <!-- Main Content -->
      <div class="main-content">
        <section class="section">
          <div class="section-body">
            <div class="row">
              <div class="col-12">
                <div class="card mgv-settings-card">
                  <div class="card-header">
                    <h4><?php echo lang('users_add_new_user_type'); ?></h4>
                  </div>

                  <div class="card-body">
                    <div class="row mgv-settings-layout">
                    <?php $this->load->view(ADMIN_THEME_PREFIX.$active_theme.'/qmcore/settings_nav'); ?>
                      <div class="col-lg-9 col-md-8 mgv-settings-content">
                        <form id="add_form_user_type" class="needs-validation" novalidate="">
                          
                          <div class="card-body">
                              <div class="form-group row">
                                <label class="col-sm-3 col-form-label"><?php echo lang('users_field_user_type_key'); ?> <span class="text-danger">*</span></label>
                                <div class="col-sm-9">
                                  <input type="text" id="user_type_key" name="user_type_key" class="form-control" required="">
                                </div>
                              </div>

                              <div class="form-group row">
                                  <label class="col-sm-3 col-form-label"> <?php echo lang('users_field_user_type');  ?> <span class="text-danger">*</span></label>
                                  <div class="col-sm-9">
                                      <input type="text" id="user_type" name="user_type" class="form-control" required="">
                                  </div>
                              </div>


                              <div class="form-group row">
                                <label class="col-sm-3 col-form-label"><?php echo lang('users_field_user_number_length'); ?> <span class="text-danger">*</span></label>
                                <div class="col-sm-9">
                                  <input type="number" id="number_length" name="number_length"  class="form-control" required="">
                                </div>
                              </div>

                              <div class="form-group row">
                                <label class="col-sm-3 col-form-label"><?php echo lang('users_field_user_number_prefix'); ?> <span class="text-danger">*</span></label>
                                <div class="col-sm-9">
                                  <input type="text" id="prefix" name="prefix"  class="form-control" required="">
                                </div>
                              </div>

                              <div class="form-group row">
                                <label class="col-sm-3 col-form-label"><?php echo lang('users_field_user_number_suffix'); ?> <span class="text-danger">*</span></label>
                                <div class="col-sm-9">
                                  <input type="text" id="suffix" name="suffix"  class="form-control" required="">
                                </div>
                              </div>

                              <div class="form-group row">
                                <label class="col-sm-3 col-form-label"><?php echo lang('users_field_user_number_separator'); ?> <span class="text-danger">*</span></label>
                                <div class="col-sm-9">
                                  <input type="text" id="part_separator" name="part_separator"  class="form-control" required="">
                                </div>
                              </div>

                              <div class="form-group row">
                                <label class="col-sm-3 col-form-label"><?php echo lang('users_field_user_number_reference'); ?> <span class="text-danger">*</span></label>
                                <div class="col-sm-9">
                                  <input type="text" id="reference" name="reference"  class="form-control" required="">
                                </div>
                              </div>

                              
      
                              <div class="card-footer text-right">
                                  <?php  $url = site_url('qm/site/'.$m_subdomain.'/user-type/add-new'); ?>
                                  <button type="button" onclick="add_update_image_details('add_form_user_type','<?php echo $url  ?>')" class="btn btn-primary qm_submit_btn"><?php echo lang('qmcore_add_btn'); ?></button>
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

