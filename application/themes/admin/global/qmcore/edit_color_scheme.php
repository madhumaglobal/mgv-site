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
                    <form id="edit_form_color_scheme" class="needs-validation" novalidate="">
                        <div class="card-header">
                          <h4><?php echo lang('edit_color_scheme'); ?></h4>
                        </div>
                        <div class="card-body">
                            <nav aria-label="breadcrumb">
                              <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/dashboard'); ?>"><?php echo lang('qmcore_home_title'); ?></a></li>
                                <li class="breadcrumb-item"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/qmcore/color-scheme'); ?>"><?php echo lang('color_schemes'); ?></a></li>
                                <li class="breadcrumb-item active" aria-current="color_schemes"><?php echo lang('qmcore_edit_color_schemes'); ?></li>
                              </ol>
                            </nav>
                            <div class="card-body">
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label"><?php echo lang('qmcore_color_schemes_name'); ?> <span class="text-danger">*</span></label>
                                    <div class="col-sm-9">
                                    <input type="text" id="scheme_name" name="scheme_name" value="<?php echo (!empty($edit_data->scheme_name) ? $edit_data->scheme_name  : '' ); ?>" class="form-control" required="">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label"><?php echo lang('qmcore_color_schemes_bg_color'); ?></label>
                                    <div class="col-sm-9">
                                        <div class="input-group colorpickerinput">
                                            <input type="text" class="form-control" name="background_color" value="<?php echo (!empty($edit_data->background_color) ? $edit_data->background_color  : '' ); ?>">
                                            <div class="input-group-append">
                                                <div class="input-group-text">
                                                    <i class="fas fa color-scheme-box-sm"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label"><?php echo lang('qmcore_color_schemes_bg_gradient_color'); ?></label>
                                    <div class="col-sm-9">
                                        <div class="input-group colorpickerinput">
                                            <input type="text" class="form-control" name="background_gradient_color" value="<?php echo (!empty($edit_data->background_gradient_color) ? $edit_data->background_gradient_color  : '' ); ?>">
                                            <div class="input-group-append">
                                                <div class="input-group-text">
                                                    <i class="fas fa color-scheme-box-sm"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label"><?php echo lang('qmcore_color_schemes_text_color'); ?></label>
                                    <div class="col-sm-9">
                                        <div class="input-group colorpickerinput">
                                            <input type="text" class="form-control" name="text_color" value="<?php echo (!empty($edit_data->text_color) ? $edit_data->text_color  : '' ); ?>">
                                            <div class="input-group-append">
                                                <div class="input-group-text">
                                                    <i class="fas fa color-scheme-box-sm"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label"><?php echo lang('qmcore_color_schemes_solid_btn_bg_color'); ?></label>
                                    <div class="col-sm-9">
                                        <div class="input-group colorpickerinput">
                                            <input type="text" class="form-control" name="solid_button_background_color" value="<?php echo (!empty($edit_data->solid_button_background_color) ? $edit_data->solid_button_background_color  : '' ); ?>">
                                            <div class="input-group-append">
                                                <div class="input-group-text">
                                                    <i class="fas fa color-scheme-box-sm"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label"><?php echo lang('qmcore_color_schemes_solid_btn_label_color'); ?></label>
                                    <div class="col-sm-9">
                                        <div class="input-group colorpickerinput">
                                            <input type="text" class="form-control" name="solid_button_label_color" value="<?php echo (!empty($edit_data->solid_button_label_color) ? $edit_data->solid_button_label_color  : '' ); ?>">
                                            <div class="input-group-append">
                                                <div class="input-group-text">
                                                    <i class="fas fa color-scheme-box-sm"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label"><?php echo lang('qmcore_color_schemes_outline_btn_color'); ?></label>
                                    <div class="col-sm-9">
                                        <div class="input-group colorpickerinput">
                                            <input type="text" class="form-control" name="outline_button_color" value="<?php echo (!empty($edit_data->outline_button_color) ? $edit_data->outline_button_color  : '' ); ?>">
                                            <div class="input-group-append">
                                                <div class="input-group-text">
                                                    <i class="fas fa color-scheme-box-sm"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label"><?php echo lang('qmcore_color_schemes_shadow_color'); ?></label>
                                    <div class="col-sm-9">
                                        <div class="input-group colorpickerinput">
                                            <input type="text" class="form-control" name="shadow_color" value="<?php echo (!empty($edit_data->shadow_color) ? $edit_data->shadow_color  : '' ); ?>">
                                            <div class="input-group-append">
                                                <div class="input-group-text">
                                                    <i class="fas fa color-scheme-box-sm"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label"><?php echo lang('qmcore_color_schemes_active_color'); ?></label>
                                    <div class="col-sm-9">
                                        <div class="input-group colorpickerinput">
                                            <input type="text" class="form-control" name="active_color" value="<?php echo (!empty($edit_data->active_color) ? $edit_data->active_color  : '' ); ?>">
                                            <div class="input-group-append">
                                                <div class="input-group-text">
                                                    <i class="fas fa color-scheme-box-sm"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label"><?php echo lang('qmcore_color_schemes_active_bg_color'); ?></label>
                                    <div class="col-sm-9">
                                        <div class="input-group colorpickerinput">
                                            <input type="text" class="form-control" name="active_bg_color" value="<?php echo (!empty($edit_data->active_bg_color) ? $edit_data->active_bg_color  : '' ); ?>">
                                            <div class="input-group-append">
                                                <div class="input-group-text">
                                                    <i class="fas fa color-scheme-box-sm"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label"><?php echo lang('qmcore_color_schemes_bg_color'); ?> 2</label>
                                    <div class="col-sm-9">
                                        <div class="input-group colorpickerinput">
                                            <input type="text" class="form-control" name="background_color_two" value="<?php echo (!empty($edit_data->background_color_two) ? $edit_data->background_color_two  : '' ); ?>">
                                            <div class="input-group-append">
                                                <div class="input-group-text">
                                                    <i class="fas fa color-scheme-box-sm"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label"><?php echo lang('qmcore_color_schemes_text_color'); ?> 2</label>
                                    <div class="col-sm-9">
                                        <div class="input-group colorpickerinput">
                                            <input type="text" class="form-control" name="text_color_two" value="<?php echo (!empty($edit_data->text_color_two) ? $edit_data->text_color_two  : '' ); ?>">
                                            <div class="input-group-append">
                                                <div class="input-group-text">
                                                    <i class="fas fa color-scheme-box-sm"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label"><?php echo lang('qmcore_color_schemes_solid_btn_bg_color'); ?> 2</label>
                                    <div class="col-sm-9">
                                        <div class="input-group colorpickerinput">
                                            <input type="text" class="form-control" name="solid_button_background_color_two" value="<?php echo (!empty($edit_data->solid_button_background_color_two) ? $edit_data->solid_button_background_color_two  : '' ); ?>">
                                            <div class="input-group-append">
                                                <div class="input-group-text">
                                                    <i class="fas fa color-scheme-box-sm"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label"><?php echo lang('qmcore_color_schemes_solid_btn_label_color'); ?> 2</label>
                                    <div class="col-sm-9">
                                        <div class="input-group colorpickerinput">
                                            <input type="text" class="form-control" name="solid_button_label_color_two" value="<?php echo (!empty($edit_data->solid_button_label_color_two) ? $edit_data->solid_button_label_color_two  : '' ); ?>">
                                            <div class="input-group-append">
                                                <div class="input-group-text">
                                                    <i class="fas fa color-scheme-box-sm"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label"><?php echo lang('qmcore_color_schemes_outline_btn_color'); ?> 2</label>
                                    <div class="col-sm-9">
                                        <div class="input-group colorpickerinput">
                                            <input type="text" class="form-control" name="outline_button_color_two" value="<?php echo (!empty($edit_data->outline_button_color_two) ? $edit_data->outline_button_color_two  : '' ); ?>">
                                            <div class="input-group-append">
                                                <div class="input-group-text">
                                                    <i class="fas fa color-scheme-box-sm"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label"><?php echo lang('qmcore_color_schemes_active_color'); ?> 2</label>
                                    <div class="col-sm-9">
                                        <div class="input-group colorpickerinput">
                                            <input type="text" class="form-control" name="active_color_two" value="<?php echo (!empty($edit_data->active_color_two) ? $edit_data->active_color_two  : '' ); ?>">
                                            <div class="input-group-append">
                                                <div class="input-group-text">
                                                    <i class="fas fa color-scheme-box-sm"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label"><?php echo lang('qmcore_color_schemes_active_bg_color'); ?> 2</label>
                                    <div class="col-sm-9">
                                        <div class="input-group colorpickerinput">
                                            <input type="text" class="form-control" name="active_bg_color_two" value="<?php echo (!empty($edit_data->active_bg_color_two) ? $edit_data->active_bg_color_two  : '' ); ?>">
                                            <div class="input-group-append">
                                                <div class="input-group-text">
                                                    <i class="fas fa color-scheme-box-sm"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label"><?php echo lang('qmcore_color_schemes_bg_color'); ?> 3</label>
                                    <div class="col-sm-9">
                                        <div class="input-group colorpickerinput">
                                            <input type="text" class="form-control" name="background_color_three" value="<?php echo (!empty($edit_data->background_color_three) ? $edit_data->background_color_three  : '' ); ?>">
                                            <div class="input-group-append">
                                                <div class="input-group-text">
                                                    <i class="fas fa color-scheme-box-sm"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            <div class="form-group row">
                                <label class="col-sm-3 col-form-label"><?php echo lang('qmcore_color_schemes_text_color'); ?> 3</label>
                                <div class="col-sm-9">
                                    <div class="input-group colorpickerinput">
                                        <input type="text" class="form-control" name="text_color_three" value="<?php echo (!empty($edit_data->text_color_three) ? $edit_data->text_color_three  : '' ); ?>">
                                        <div class="input-group-append">
                                            <div class="input-group-text">
                                                <i class="fas fa color-scheme-box-sm"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="form-group row">
                                <label class="col-sm-3 col-form-label"><?php echo lang('qmcore_color_schemes_solid_btn_bg_color'); ?> 3</label>
                                <div class="col-sm-9">
                                    <div class="input-group colorpickerinput">
                                        <input type="text" class="form-control" name="solid_button_background_color_three" value="<?php echo (!empty($edit_data->solid_button_background_color_three) ? $edit_data->solid_button_background_color_three  : '' ); ?>">
                                        <div class="input-group-append">
                                            <div class="input-group-text">
                                                <i class="fas fa color-scheme-box-sm"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="form-group row">
                                <label class="col-sm-3 col-form-label"><?php echo lang('qmcore_color_schemes_solid_btn_label_color'); ?> 3</label>
                                <div class="col-sm-9">
                                    <div class="input-group colorpickerinput">
                                        <input type="text" class="form-control" name="solid_button_label_color_three" value="<?php echo (!empty($edit_data->solid_button_label_color_three) ? $edit_data->solid_button_label_color_three  : '' ); ?>">
                                        <div class="input-group-append">
                                            <div class="input-group-text">
                                                <i class="fas fa color-scheme-box-sm"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="form-group row">
                                <label class="col-sm-3 col-form-label"><?php echo lang('qmcore_color_schemes_outline_btn_color'); ?> 3</label>
                                <div class="col-sm-9">
                                    <div class="input-group colorpickerinput">
                                        <input type="text" class="form-control" name="outline_button_color_three" value="<?php echo (!empty($edit_data->outline_button_color_three) ? $edit_data->outline_button_color_three  : '' ); ?>">
                                        <div class="input-group-append">
                                            <div class="input-group-text">
                                                <i class="fas fa color-scheme-box-sm"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            

                            <div class="form-group row">
                                <label class="col-sm-3 col-form-label"><?php echo lang('qmcore_color_schemes_deafult'); ?></label>
                                <div class="col-sm-9">
                                    <div class="pretty p-icon p-smooth">
                                        <input type="checkbox" name="default_color_scheme"  <?php echo (!empty($edit_data->default_color_scheme) ? 'checked' : '' ); ?> value="1"/>
                                        <div class="state p-primary">
                                            <i class="icon fa fa-check"></i>
                                            <label></label>
                                        </div>
                                    </div>
                                </div>
                            </div>                            
                        
                            <div class="card-footer text-right">
                                    <?php  $url = site_url('qm/site/'.$m_subdomain.'/qmcore/color-scheme/edit/'.(!empty($edit_data->id) ? $edit_data->id  : '' )); ?>
                                <button type="button" onclick="add_update_image_details('edit_form_color_scheme','<?php echo $url  ?>')" class="btn btn-primary qm_submit_btn"><?php echo lang('qmcore_update'); ?></button>
                            </div>
                        </div>

                        </div>
                    </form>
                </div>
              </div>
            </div>
        </section>
      </div>

