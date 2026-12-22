      <!-- Main Content -->
      <div class="main-content">
        <section class="section">
          <div class="section-body">
            <?php /*
          <p style="padding-top: 4%;"> <?php echo  (!empty($site_details->title) ? $site_details->title : 'All Site' ); ?>
            &nbsp;
            <a class="btn-primary btn-sm" target="_blank" href="<?php echo (isset($_SERVER['HTTPS']) ? "https://" : "http://").getSiteurlBySiteId($site_details->id); ?>" style="color: white;">View Site</a>
          </p>
         */ ?>
            <div class="row">
              <div class="col-12">
                <div class="card">
                    <form id="add_form_taxonomy_list" class="needs-validation" novalidate="">
                        <div class="card-header">
                          <h4><?php echo lang('qmcore_add_new'); ?> (<?php echo lang($taxonomy_data->taxonomy_title_key) ?>)</h4>
                        </div>
                        <div class="card-body">
                            <nav aria-label="breadcrumb">
                              <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/dashboard'); ?>"><?php echo lang('nav_title_home'); ?></a></li>
                                <li class="breadcrumb-item"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/dashboard'); ?>"><?php echo lang(get_module_title($module_key)); ?></a></li>
                                <li class="breadcrumb-item"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/cms/'.$content_type_key); ?>"><?= lang('cms_content_type_'.strtolower($content_type_key)); ?></a></li>
                                <li class="breadcrumb-item"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/cms/taxonomy-list/'.$content_type_key.'/'.$taxonomy_key.'/manage'); ?>"><?= lang($taxonomy_data->taxonomy_title_key); ?></a></li>
                                <li class="breadcrumb-item active" aria-current="taxonomy_list"><?php echo lang('qmcore_add_new'); ?></li>
                              </ol>
                            </nav>

                          
                            <input type="hidden" id="content_type_key" name="content_type_key" class="form-control" value="<?php echo (isset($content_type_key) ? $content_type_key : '' ); ?>"  required="">
                            <input type="hidden" id="taxonomy_key" name="taxonomy_key" class="form-control" value="<?php echo (isset($taxonomy_key) ? $taxonomy_key : '' ); ?>"  required="">
                                
                              
                            <div class="form-group row">
                              <label class="col-sm-3 col-form-label"><?php echo lang('cms_content_field_title'); ?></label>
                              <div class="col-sm-9">
                                <input type="text" id="taxonomy_content"  name="taxonomy_content" class="form-control" required="">
                              </div>
                            </div>


                         
                            <div class="form-group row">
                                <label class="col-sm-3 col-form-label"><?php echo lang('cms_taxonomy_list_field_status'); ?></label>
                                <div class="col-sm-9">
                                    <select class="form-control" name="taxonomy_status"  >
                                    <option value="1"> <?php echo lang('cms_taxonomy_list_field_status_active'); ?></option>
                                    <option value="0"><?php echo lang('cms_taxonomy_list_field_status_inactive'); ?></option>
    
                                    </select>
                                </div>
                            </div>                            

                            <div class="card-footer">
                              <div class="text-right"> 
                                <?php  $url = site_url('/qm/site/'.$m_subdomain.'/cms/taxonomy-list/'.(isset($content_type_key) ? $content_type_key : '' ).'/'.(isset($taxonomy_key) ? $taxonomy_key : '' ).'/add-new'); ?>
                                <button type="button" onclick="add_update_image_details('add_form_taxonomy_list','<?php echo $url  ?>')" class="btn btn-primary qm_submit_btn"><?php echo lang('qmcore_submit_btn'); ?></button>
                              </div>
                            </div>

                        </div>
                    </form>
                </div>
              </div>
            </div>
        </section>
      </div>
  
