<!-- Main Content -->
<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="card mgv-settings-card">
                        <div class="card-header">
                            <h4><?php echo lang('cms_rm_add_new_url'); ?></h4>
                        </div>

                        <div class="card-body">
                    <div class="row mgv-settings-layout">
                    <?php
                      if (empty($active_theme)) {
                        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
                      }
                      $this->load->view(ADMIN_THEME_PREFIX.$active_theme.'/qmcore/settings_nav');
                    ?>
                    <div class="col-lg-9 col-md-8 mgv-settings-content">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/dashboard'); ?>"><?php echo lang('qmcore_home_title'); ?></a></li>
                                <li class="breadcrumb-item"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/dashboard'); ?>"><?=  lang(get_module_title('cms')); ?></a></li>
                                <li class="breadcrumb-item"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/cms/redirect-manager'); ?>"><?php echo lang('cms_redirect_manager_list_title'); ?></a></li>
                                <li class="breadcrumb-item active" aria-current="redirect_manager"><?php echo lang('qmcore_add_new'); ?></li>
                                </ol>
                            </nav>
                            <form id="add_form_redirect_manager" class="needs-validation" novalidate="">

                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label"><?php echo lang('cms_rm_field_source_url'); ?></label>
                                    <div class="col-sm-9">
                                        <div class="form-group">
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                <span class="input-group-text"><?php echo htmlspecialchars(rtrim(mgv_absolute_url('/'), '/').'/'); ?></span>
                                                </div>
                                                <input type="text" id="source_url" name="source_url"  class="form-control" required="">
                                                <div class="input-group-append">
                                                <span class="input-group-text"><?php echo $url_suffix; ?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                            
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label"><?php echo lang('cms_rm_field_destination_url'); ?></label>
                                    <div class="col-sm-9">
                                        <input type="text" id="destination_url" name="destination_url"  class="form-control" required="">    
                                    </div>
                                </div>

    
                                <div class="card-footer text-right">
                                    <?php  $url = site_url('/qm/site/'.$m_subdomain.'/cms/redirect-url/add-new'); ?>
                                    <button type="button" onclick="add_update_image_details('add_form_redirect_manager','<?php echo $url  ?>')" class="btn btn-primary qm_submit_btn"><?php echo lang('qmcore_submit_btn'); ?></button>
                                </div>
                            </form>
                    </div>
                    </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
