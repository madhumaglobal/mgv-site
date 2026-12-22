      <!-- Main Content -->
      <div class="main-content">
        <section class="section">
          <div class="section-body">
        <?php /*
          <p style="padding-top: 4%;"> <?= (!empty($site_details->title) ? $site_details->title : 'All Site' ); ?>
            &nbsp;
            <a class="btn-primary btn-sm" target="_blank" href="<?php echo (isset($_SERVER['HTTPS']) ? "https://" : "http://").getSiteurlBySiteId($site_details->id); ?>" style="color: white;">View Site</a>
          </p>
         */ ?>
            <div class="row">
              <div class="col-12">
                <div class="card">
                    <form id="edit_form_taxonomy_list" class="needs-validation" novalidate="">
                        <div class="card-header">
                          <h4><?= lang('qmcore_edit'); ?> <?php echo (!empty($edit_data->taxonomy_content) ? '- '.$edit_data->taxonomy_content : '' ); ?> (<?php echo lang($taxonomy_data->taxonomy_title_key); ?>)</h4>
                        </div>
                        <div class="card-body">
                            <nav aria-label="breadcrumb">
                              <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="<?= site_url('qm/site/'.$m_subdomain.'/dashboard'); ?>"><?= lang('nav_title_home'); ?></a></li>
                                <li class="breadcrumb-item"><a href="<?= site_url('qm/site/'.$m_subdomain.'/dashboard'); ?>"><?= lang(get_module_title($module_key)); ?></a></li>
                                <li class="breadcrumb-item"><a href="<?= site_url('qm/site/'.$m_subdomain.'/cms/'.$content_type_key); ?>"><?= lang('cms_content_type_'.strtolower($content_type_key)); ?></a></li>
                                <li class="breadcrumb-item"><a href="<?= site_url('qm/site/'.$m_subdomain.'/cms/taxonomy-list/'.$content_type_key.'/'.$taxonomy_key.'/manage'); ?>"><?= lang($taxonomy_data->taxonomy_title_key); ?></a></li>
                                <li class="breadcrumb-item active" aria-current="edit"><?= lang('qmcore_edit'); ?> <?php echo (!empty($edit_data->taxonomy_content) ? '- '.$edit_data->taxonomy_content : '' ); ?></li>
                              </ol>
                            </nav>
                          
                            <input type="hidden" id="content_type_key" name="content_type_key" class="form-control" value="<?php echo (isset($content_type_key) ? $content_type_key : '' ); ?>"  required="">
                            <input type="hidden" id="taxonomy_key" name="taxonomy_key" class="form-control" value="<?php echo (isset($taxonomy_key) ? $taxonomy_key : '' ); ?>"  required="">
                                
                              
                            <div class="form-group row">
                              <label class="col-sm-3 col-form-label"><?php echo lang('cms_content_field_title'); ?></label>
                              <div class="col-sm-9">
                                <input type="text" id="taxonomy_content"  name="taxonomy_content" value="<?php echo (!empty($edit_data->taxonomy_content) ? $edit_data->taxonomy_content : '' ); ?>" class="form-control" required="">
                              </div>
                            </div>


                         
                            <div class="form-group row">
                                <label class="col-sm-3 col-form-label"><?php echo lang('cms_taxonomy_list_field_status'); ?></label>
                                <div class="col-sm-9">
                                    <select class="form-control" name="taxonomy_status"  >
                                    <option value="1" <?php echo (!empty($edit_data->taxonomy_status) && ($edit_data->taxonomy_status == '1') ?  'selected' : '' ); ?>> <?php echo lang('cms_taxonomy_list_field_status_active'); ?></option>
                                    <option value="0" <?php echo (($edit_data->taxonomy_status == '0')  ? 'selected' : '' ); ?>><?php echo lang('cms_taxonomy_list_field_status_inactive'); ?></option>
    
                                    </select>
                                </div>
                            </div>                            

                            <div class="form-group row">
                                <label class="col-sm-3 col-form-label"><?php echo lang('cms_content_field_content'); ?></label>
                                <div class="col-sm-9">
                                    <select class="form-control"name="content_slug" id="content_slug">
                                    <option value=""><?php echo lang('qmcore_dropdown_choose_text'); ?></option>
                                      <?php 
                                      foreach ($content_data as $contentdata) 
                                      {
                                        $title_lang= 'title_'.$selected_lang_code;
                                      ?>
                                          <option value="<?= $contentdata->slug ?>"  <?php echo (!empty($edit_data->content_slug) && ($contentdata->slug == $edit_data->content_slug) ? 'selected' : ''); ?>><?= (!empty($contentdata->{$title_lang}) ? lang($contentdata->{$title_lang}) : '' ); ?></option>
                                      <?php 
                                      }
                                      ?>
                                    </select>
                                </div>
                            </div>  

                            <div class="card-footer">
                              <div class="text-right"> 
                                <?php  $url = site_url('qm/site/'.$m_subdomain.'/cms/taxonomy-list/'.(isset($content_type_key) ? $content_type_key : '' ).'/'.(isset($taxonomy_key) ? $taxonomy_key : '' ).'/edit/'.$edit_data->id); ?>
                                <button type="button" onclick="add_update_image_details('edit_form_taxonomy_list','<?php echo $url  ?>')" class="btn btn-primary qm_submit_btn"><?php echo lang('qmcore_submit_btn'); ?></button>
                              </div>
                            </div>

                        </div>
                    </form>
                </div>
              </div>
            </div>
        </section>
      </div>
     
