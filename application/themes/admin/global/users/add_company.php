      <!-- Main Content -->
      <div class="main-content">
        <section class="section">
          <div class="section-body">
            <div class="row">
              <div class="col-12">
                <div class="card">
                    <form id="add_form_company" class="needs-validation" novalidate="">
                        <div class="card-header">
                          <h4><?php echo lang('add_company'); ?></h4>
                        </div>
                        <div class="card-body">

                            <nav aria-label="breadcrumb">
                              <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="<?php echo site_url('qm/sites'); ?>"><?php echo lang('home'); ?></a></li>
                                <li class="breadcrumb-item"><a href="<?php echo site_url('qm/companies'); ?>"><?php echo lang('companies'); ?></a></li>
                                <li class="breadcrumb-item active" aria-current="certificate"><?php echo lang('add'); ?></li>
                              </ol>
                            </nav>

                            <div class="form-group row">
                              <label class="col-sm-3 col-form-label"><?php echo lang('company_name'); ?> <span class="text-danger">*</span></label>
                              <div class="col-sm-9">
                                <input type="text" id="company_name" name="company_name" class="form-control"  required="">
                              </div>
                            </div>

                            <div class="form-group row">
                              <label class="col-sm-3 col-form-label"><?php echo lang('company_code'); ?></label>
                              <div class="col-sm-9">
                                <input type="text" id="company_code" name="company_code" class="form-control">
                              </div>
                            </div>

                            <div class="form-group row">
                              <label class="col-sm-3 col-form-label"><?php echo lang('company_type'); ?> <span class="text-danger">*</span></label>
                              <div class="col-sm-9">
                                <select class="form-control" id="company_type" name="company_type">
                                  <option value=""><?php echo lang('qmcore_dropdown_choose_text'); ?></option>
                                  <option value="c"><?php echo lang('customer'); ?></option>
                                  <option value="p"><?php echo lang('prospect'); ?></option>
                                  <option value="v"><?php echo lang('vendor'); ?></option>
                                </select>
                              </div>
                            </div>
                            
                            <div class="form-group row">
                              <label class="col-sm-3 col-form-label"><?php echo lang('company_assign_to_staff_user'); ?></label>
                              <div class="col-sm-9">
                                <select class="form-control selectric" id="staff_user" name="staff_user[]" multiple="">
                                  <option value=""><?php echo lang('qmcore_dropdown_choose_text'); ?></option>
                                  <?php foreach ($staff_users as $staff_user) { ?>
                                  <option value="<?php echo (isset($staff_user->id) ? $staff_user->id : '' ); ?>"><?php echo (isset($staff_user->first_name) ? ucfirst($staff_user->first_name) : '' ).' '.(isset($staff_user->last_name) ? $staff_user->last_name : '') ?></option>
                                  <?php } ?>
                                </select>
                              </div>
                            </div>

                            <div class="form-group row">
                              <label class="col-sm-3 col-form-label"><?php echo lang('phone_1'); ?> <span class="text-danger">*</span></label>
                              <div class="col-sm-9">
                                <input type="number" id="phone_1" name="phone_1" class="form-control" required="">
                              </div>
                            </div>

                            <div class="form-group row">
                              <label class="col-sm-3 col-form-label"><?php echo lang('phone_2'); ?></label>
                              <div class="col-sm-9">
                                <input type="number" id="phone_2" name="phone_2" class="form-control" required="">
                              </div>
                            </div>

                            <div class="form-group row">
                              <label class="col-sm-3 col-form-label"><?php echo lang('email'); ?> 1 <span class="text-danger">*</span></label>
                              <div class="col-sm-9">
                                <input type="email" id="email_1" name="email_1" class="form-control"  required="">
                              </div>
                            </div>

                            <div class="form-group row">
                              <label class="col-sm-3 col-form-label"><?php echo lang('email'); ?> 2</label>
                              <div class="col-sm-9">
                                <input type="email" id="email_2" name="email_2" class="form-control" required="">
                              </div>
                            </div>  

                            <div class="form-group row">
                              <label class="col-sm-3 col-form-label"><?php echo lang('currency'); ?> <span class="text-danger">*</span></label>
                              <div class="col-sm-9">
                                <select class="form-control" id="currency" name="currency">
                                  <option value=""><?php echo lang('qmcore_dropdown_choose_text'); ?></option>
                                  <?php foreach ($currencies as $currency) { ?>
                                  <option value="<?php echo (isset($currency->id) ? $currency->id : '' ); ?>"><?php echo (isset($currency->currency_code) ? $currency->currency_code : '' ); ?> ( <?php echo (isset($currency->currency_symbol) ? $currency->currency_symbol : '' ); ?> ) </option>
                                  <?php } ?>
                                </select>
                              </div>
                            </div>

                            <div class="form-group row">
                              <label class="col-sm-3 col-form-label"><?php echo lang('address'); ?> <span class="text-danger">*</span></label>
                              <div class="col-sm-9">
                                <input type="text" id="address" name="address" class="form-control" required="">
                              </div>
                            </div>

                            <div class="form-group row">
                              <label class="col-sm-3 col-form-label"><?php echo lang('city'); ?> <span class="text-danger">*</span></label>
                              <div class="col-sm-9">
                                <input type="text" id="city" name="city" class="form-control" required="">
                              </div>
                            </div>

                            <div class="form-group row">
                              <label class="col-sm-3 col-form-label"><?php echo lang('state'); ?> <span class="text-danger">*</span></label>
                              <div class="col-sm-9">
                                <input type="text" id="state" name="state" class="form-control"  required="">
                              </div>
                            </div>

                            <div class="form-group row">
                              <label class="col-sm-3 col-form-label"><?php echo lang('country'); ?> <span class="text-danger">*</span></label>
                              <div class="col-sm-9">
                                <select class="form-control" id="country" name="country">
                                  <option value=""><?php echo lang('qmcore_dropdown_choose_text'); ?></option>
                                  <?php foreach ($countries as $country) { ?>
                                  <option value="<?php echo (isset($country->id) ? $country->id : '' ); ?>"><?php echo (isset($country->country) ? $country->country : '' ); ?></option>
                                  <?php } ?>
                                </select>
                              </div>
                            </div>


                            <div class="form-group row">
                              <label class="col-sm-3 col-form-label"><?php echo lang('pin_code'); ?> <span class="text-danger">*</span></label>
                              <div class="col-sm-9">
                                <input type="text" id="pin_code" name="pin_code" class="form-control"  required="">
                              </div>
                            </div>

                            <div class="form-group row">
                              <label class="col-sm-3 col-form-label"><?php echo lang('website'); ?> <span class="text-danger">*</span></label>
                              <div class="col-sm-9">
                                <input type="text" id="website" name="website" class="form-control"required="">
                              </div>
                            </div>

                            <div class="form-group row">
                              <label class="col-sm-3 col-form-label"><?php echo lang('logo'); ?></label>
                              <div class="col-sm-9">
                                <input type="hidden" name="image_id" id="image_id" class="form-control">
                                <a href="javascript:void(0)"  class="btn btn-icon icon-left btn-primary" onclick="viewMediaModel('single');"><i class="fas fa-file-alt"></i><?php echo lang('qmcore_choose_img'); ?></a>
                              </div>
                            </div>

                            <div class="form-group row mb-4">
                              <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3"></label>
                              <div class="col-sm-12 col-md-7" id='preview_image'>
                                <div id="aniimated-thumbnials" class="list-unstyled row clearfix">
                                  <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <img src="<?php echo base_url().'assets/admin/global/img/no-image.jpg';?>"   width="200" height="100">
                                  </div>
                                </div>
                              </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-sm-3 col-form-label"><?php echo lang('description'); ?></label>
                                <div class="col-sm-9">
                                    <textarea class="tinymce-editor"  name="description" id="description"></textarea>
                                </div>
                            </div>

                            <div class="card-footer text-right">
                                 <?php  $url = site_url('qm/company/add'); ?>
                                <button type="button" onclick="add_update_image_details('add_form_company','<?php echo $url  ?>')" class="btn btn-primary qm_submit_btn"><?php echo lang('qmcore_submit_btn'); ?></button>
                            </div>

                        </div>
                    </form>
                </div>
              </div>
            </div>
        </section>
      </div>

