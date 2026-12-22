      <!-- Main Content -->
      <div class="main-content">
        <section class="section">
          <div class="section-body">
          <p style="padding-top: 4%;"> <?php echo  (!empty($site_details->title) ? $site_details->title : 'All Site' ); ?>
            &nbsp;
            <a class="btn-primary btn-sm" target="_blank" href="<?php echo (isset($_SERVER['HTTPS']) ? "https://" : "http://").getSiteurlBySiteId($site_details->id); ?>" style="color: white;">View Site</a>
          </p>
            <div class="row">
         
              <div class="col-12">
                <div class="card">
                    <form id="add_form_color_scheme" class="needs-validation" novalidate="">
                        <div class="card-header">
                          <h4><?php echo lang('add_color_scheme'); ?></h4>
                        </div>
                        <div class="card-body">
                            <nav aria-label="breadcrumb">
                              <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/dashboard'); ?>"><?php echo lang('qmcore_home_title'); ?></a></li>
                                <li class="breadcrumb-item"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/qmcore/color-scheme'); ?>"><?php echo lang('color_schemes'); ?></a></li>
                                <li class="breadcrumb-item active" aria-current="blog"><?php echo lang('qmcore_add_new'); ?></li>
                              </ol>
                            </nav>

                            <div class="form-group row">
                              <label class="col-sm-3 col-form-label"><?php echo lang('scheme_name'); ?> <span class="text-danger">*</span></label>
                              <div class="col-sm-9">
                                <input type="text" id="scheme_name" name="scheme_name" class="form-control" required="">
                              </div>
                            </div>

                            <div class="form-group row">
                              <label class="col-sm-3 col-form-label"><?php echo lang('background_color'); ?></label>
                              <div class="col-sm-9">
                                <div class="input-group colorpickerinput">
                                    <input type="text" class="form-control" name="background_color">
                                    <div class="input-group-append">
                                    <div class="input-group-text">
                                        <i class="fas fa" style="min-height: 20px; min-width: 20px; border: 1px solid #000;"></i>
                                    </div>
                                    </div>
                                </div>
                              </div>
                            </div>

                            <div class="form-group row">
                              <label class="col-sm-3 col-form-label"><?php echo lang('background_gradient_color'); ?></label>
                              <div class="col-sm-9">
                                <div class="input-group colorpickerinput">
                                    <input type="text" class="form-control" name="background_gradient_color">
                                    <div class="input-group-append">
                                    <div class="input-group-text">
                                        <i class="fas fa" style="min-height: 20px; min-width: 20px; border: 1px solid #000;"></i>
                                    </div>
                                    </div>
                                </div>
                              </div>
                            </div>

                            <div class="form-group row">
                              <label class="col-sm-3 col-form-label"><?php echo lang('text_color'); ?></label>
                              <div class="col-sm-9">
                                <div class="input-group colorpickerinput">
                                    <input type="text" class="form-control" name="text_color">
                                    <div class="input-group-append">
                                    <div class="input-group-text">
                                        <i class="fas fa" style="min-height: 20px; min-width: 20px; border: 1px solid #000;"></i>
                                    </div>
                                    </div>
                                </div>
                              </div>
                            </div>


                            <div class="form-group row">
                              <label class="col-sm-3 col-form-label"><?php echo lang('solid_button_background_color'); ?></label>
                              <div class="col-sm-9">
                                <div class="input-group colorpickerinput">
                                    <input type="text" class="form-control" name="solid_button_background_color">
                                    <div class="input-group-append">
                                    <div class="input-group-text">
                                        <i class="fas fa" style="min-height: 20px; min-width: 20px; border: 1px solid #000;"></i>
                                    </div>
                                    </div>
                                </div>
                              </div>
                            </div>


                            <div class="form-group row">
                              <label class="col-sm-3 col-form-label"><?php echo lang('solid_button_label_color'); ?></label>
                              <div class="col-sm-9">
                                <div class="input-group colorpickerinput">
                                    <input type="text" class="form-control" name="solid_button_label_color">
                                    <div class="input-group-append">
                                    <div class="input-group-text">
                                        <i class="fas fa" style="min-height: 20px; min-width: 20px; border: 1px solid #000;"></i>
                                    </div>
                                    </div>
                                </div>
                              </div>
                            </div>


                            <div class="form-group row">
                              <label class="col-sm-3 col-form-label"><?php echo lang('outline_button_color'); ?></label>
                                <div class="col-sm-9">
                                    <div class="input-group colorpickerinput">
                                        <input type="text" class="form-control" name="outline_button_color">
                                        <div class="input-group-append">
                                        <div class="input-group-text">
                                            <i class="fas fa" style="min-height: 20px; min-width: 20px; border: 1px solid #000;"></i>
                                        </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row">
                              <label class="col-sm-3 col-form-label"><?php echo lang('shadow_color'); ?></label>
                              <div class="col-sm-9">
                                    <div class="input-group colorpickerinput">
                                        <input type="text" class="form-control" name="shadow_color">
                                        <div class="input-group-append">
                                        <div class="input-group-text">
                                            <i class="fas fa" style="min-height: 20px; min-width: 20px; border: 1px solid #000;"></i>
                                        </div>
                                        </div>
                                    </div>
                              </div>
                            </div>


                            <div class="form-group row">
                              <label class="col-sm-3 col-form-label"><?php echo lang('default_color_scheme'); ?></label>
                              <div class="col-sm-9">
                                <div class="pretty p-icon p-smooth">
                                    <input type="checkbox" name="default_color_scheme" value="1"/>
                                    <div class="state p-primary">
                                        <i class="icon fa fa-check"></i>
                                        <label></label>
                                    </div>
                                </div>
                              </div>
                            </div>

                     
                            <div class="card-footer text-right">
                                 <?php  $url = site_url('qm/site/'.$m_subdomain.'/qmcore/color-scheme/add-new'); ?>
                                <button type="button" onclick="add_update_image_details('add_form_color_scheme','<?php echo $url  ?>')" class="btn btn-primary qm_submit_btn"><?php echo lang('qmcore_submit_btn'); ?></button>
                            </div>

                        </div>
                    </form>
                </div>
              </div>
            </div>
        </section>
      </div>

