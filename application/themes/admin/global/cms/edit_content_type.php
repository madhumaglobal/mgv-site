      <!-- Main Content -->
      <div class="main-content">
        <section class="section">
          <?php /* 
          <div class="section-body">
          <p style="padding-top: 4%;"> <?php echo  (!empty($site_details->title) ? $site_details->title : 'All Site' ); ?>
            &nbsp;
            <a class="btn-primary btn-sm" target="_blank" href="<?php echo (isset($_SERVER['HTTPS']) ? "https://" : "http://").getSiteurlBySiteId($site_details->id); ?>" style="color: white;">View Site</a>
          </p>
         */ ?>
            <div class="row">
         
              <div class="col-12">
                <div class="card mgv-settings-card">
                  <div class="card-header">
                      <h4><?php echo lang('cms_edit_content_type').' ( '.lang((!empty($edit_data->content_type) ? $edit_data->content_type : '' )).' ) '; ?></h4>
                  </div>

                  <div class="card-body">
                    <nav aria-label="breadcrumb">
                      <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= site_url('qm/site/'.$m_subdomain.'/dashboard'); ?>"><?= lang('qmcore_home_title'); ?></a></li>
                        <li class="breadcrumb-item"><a href="<?= site_url('qm/site/'.$m_subdomain.'/dashboard'); ?>"><?=  lang(get_module_title($module_key)); ?></a></li>
                        <li class="breadcrumb-item"><a href="<?= site_url('qm/site/'.$m_subdomain.'/cms/content-types'); ?>"><?= lang('cms_content_type_list_title'); ?></a></li>
                        <li class="breadcrumb-item active" aria-current="content_type"><?= lang('cms_edit_content_type').' ( '.lang((!empty($edit_data->content_type) ? $edit_data->content_type : '' )).' )'; ?></li>
                      </ol>
                    </nav>

                    <div class="row mgv-settings-layout">
                      <?php $this->load->view(ADMIN_THEME_PREFIX.$active_theme.'/qmcore/settings_nav'); ?>
                      <div class="col-lg-9 col-md-8 mgv-settings-content">
                        <div class="col-12">

                        <form id="edit_form_content_type" class="needs-validation" novalidate="">
                        <div class="card-body">
                            
                            <div class="form-group row">
                              <label class="col-sm-3 col-form-label"><?php echo lang('cms_content_type_field_ct_key'); ?></label>
                              <div class="col-sm-9">
                                <input type="text" id="content_type_key" name="content_type_key" class="form-control" value="<?php echo (!empty($edit_data->content_type_key) ? $edit_data->content_type_key : '' ); ?>" required="">
                              </div>
                            </div>

                            <div class="form-group row">
                              <label class="col-sm-3 col-form-label"><?php echo lang('cms_content_type_field_ct_slug'); ?></label>
                              <div class="col-sm-9">
                                <input type="text" id="content_type_slug" name="content_type_slug" class="form-control" value="<?php echo (!empty($edit_data->content_type_slug) ? $edit_data->content_type_slug : '' ); ?>"  required="">
                              </div>
                            </div>


                            <div class="form-group row">
                              <label class="col-sm-3 col-form-label"><?php echo lang('cms_content_type_field_content_type'); ?></label>
                              <div class="col-sm-9">
                                <input type="text" id="content_type" name="content_type" class="form-control" value="<?php echo htmlspecialchars(mgv_display_label(!empty($edit_data->content_type) ? $edit_data->content_type : ''), ENT_QUOTES, 'UTF-8'); ?>"  required="">
                              </div>
                            </div>

                               
                            <div class="form-group row">
                                <label class="col-sm-3 col-form-label"><?php echo lang('cms_content_type_field_status'); ?></label>
                                <div class="col-sm-9">
                                    <select class="form-control" name="content_type_status" >
                                    <option value="1" <?php echo (!empty($edit_data->content_type_status) && ($edit_data->content_type_status == '1') ? 'selected' : '' ) ?>> <?php echo lang('cms_content_type_status_active'); ?></option>
                                    <option value="0" <?php echo (($edit_data->content_type_status == '0') ? 'selected' : '' ) ?>><?php echo lang('cms_content_type_status_inactive'); ?></option>
    
                                    </select>
                                </div>
                            </div>



                            <div class="form-group row">
                                <label class="col-sm-3 col-form-label"><?php echo lang('cms_content_type_field_c_format'); ?> <span class="text-danger">*</span></label>
                                <div class="col-sm-9">
                                    <select class="form-control" id="content_format" name="content_format"  >
                                      <option value="PAGE" <?= (!empty($edit_data->content_format) && ($edit_data->content_format == 'PAGE') ? 'selected' : '' ) ?>> <?php echo lang('cms_content_format_page'); ?></option>
                                      <option value="BLOG" <?= (!empty($edit_data->content_format) && ($edit_data->content_format == 'BLOG') ? 'selected' : '' ) ?>><?php echo lang('cms_content_format_blog'); ?></option>
                                      <option value="WEB_STORY" <?= (!empty($edit_data->content_format) && ($edit_data->content_format == 'WEB_STORY') ? 'selected' : '' ) ?>><?php echo lang('cms_content_format_web_story'); ?></option>
                                      <option value="DOCUMENTATION" <?= (!empty($edit_data->content_format) && ($edit_data->content_format == 'DOCUMENTATION') ? 'selected' : '' ) ?>><?php echo lang('cms_content_format_documentation'); ?></option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group row">
                              <label class="col-sm-3 col-form-label"><?php echo lang('cms_content_type_field_featured_img_bg_color'); ?></label>
                              <div class="col-sm-9">
                                <div class="input-group colorpickerinput">
                                  <input type="text" id="featured_img_bg_color" name="featured_img_bg_color" value="<?php echo (!empty($edit_data->featured_img_bg_color) ? $edit_data->featured_img_bg_color : '' ); ?>" class="form-control">
                                  <div class="input-group-append">
                                    <div class="input-group-text">
                                      <i class="fas fa-fill-drip"></i>
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>

                          
                            <div class="form-group row">
                                <label class="col-sm-3 col-form-label"><?php echo lang('cms_content_type_field_content_template_key'); ?> <span class="text-danger">*</span></label>
                                <div class="col-sm-9">
                                    <select class="form-control" id="content_template_key" name="content_template_key">
                                      <option value="" <?= (empty($edit_data->content_template_key) ? 'selected' : '' ) ?>> <?php echo lang('cms_ct_field_content_template_default'); ?></option>
                                      <?php 
                                        if (!empty($content_templates)) 
                                        { 
                                          foreach ($content_templates as $content_template) 
                                          {
                                      ?>
                                            <option value="<?= $content_template->content_template_key ?>" <?= (!empty($edit_data->content_template_key) && ($edit_data->content_template_key == $content_template->content_template_key) ? 'selected' : '' ) ?>> <?php echo lang($content_template->template_title); ?></option>
                                      <?php 
                                          }
                                        }
                                      ?>
                                    </select>
                                </div>
                            </div>
                
                        
                            <div class="form-group row allowed_in_navigation">
                              <div class="col-sm-3">
                                <div class="pretty p-icon p-smooth">
                                  <input type="checkbox" name="allowed_in_navigation"  <?php echo (!empty($edit_data->allowed_in_navigation) ? 'checked' : '' ); ?> value="1"/>
                                  <div class="state p-primary">
                                      <i class="icon fa fa-check"></i>
                                      <label></label>
                                  </div>
                                </div>
                              </div>
                              <label class="col-sm-9 col-form-label"><?php echo lang('cms_content_type_field_allowed_in_navigation'); ?></label>
                            </div>

                            <div class="form-group row allow_header_footer">
                              <div class="col-sm-3">
                                <div class="pretty p-icon p-smooth">
                                  <input type="checkbox" name="allow_header_footer" value="1" <?php echo (!empty($edit_data->allow_header_footer) ? 'checked' : '' ); ?>/>
                                  <div class="state p-primary">
                                      <i class="icon fa fa-check"></i>
                                      <label></label>
                                  </div>
                                </div>
                              </div>
                              <label class="col-sm-9 col-form-label"><?php echo lang('cms_content_type_field_allow_header_footer'); ?></label>
                            </div>

                            <div class="form-group row allow_left_sidebar">
                              <div class="col-sm-3">
                                <div class="pretty p-icon p-smooth">
                                  <input type="checkbox" name="allow_left_sidebar" <?php echo (!empty($edit_data->allow_left_sidebar) ? 'checked' : '' ); ?> value="1"/>
                                  <div class="state p-primary">
                                    <i class="icon fa fa-check"></i>
                                    <label></label>
                                  </div>
                                </div>
                              </div>
                              <label class="col-sm-9 col-form-label"><?php echo lang('cms_content_type_field_allow_left_sidebar'); ?></label>
                            </div>

                            <div class="form-group row allow_right_sidebar">
                              <div class="col-sm-3">
                                <div class="pretty p-icon p-smooth">
                                  <input type="checkbox" name="allow_right_sidebar" <?php echo (!empty($edit_data->allow_right_sidebar) ? 'checked' : '' ); ?> value="1"/>
                                  <div class="state p-primary">
                                    <i class="icon fa fa-check"></i>
                                    <label></label>
                                  </div>
                                </div>
                              </div>
                              <label class="col-sm-9 col-form-label"><?php echo lang('cms_content_type_field_allow_right_sidebar'); ?></label>
                            </div> 
                        
                            <div class="form-group row">
                              <div class="col-sm-3">
                                <div class="pretty p-icon p-smooth">
                                  <input type="checkbox" name="allow_slug" value="1" <?php echo (!empty($edit_data->allow_slug) ? 'checked' : '' ); ?>/>
                                  <div class="state p-primary">
                                      <i class="icon fa fa-check"></i>
                                      <label></label>
                                  </div>
                                </div>
                              </div>
                              <label class="col-sm-9 col-form-label"><?php echo lang('cms_content_type_field_allow_slug'); ?></label>
                            </div>


                            <div class="form-group row allow_featured_img" style="display:<?php //echo (!empty($edit_data->content_format) && ($edit_data->content_format == 'PAGE') ? 'none' : 'block' ) ?>;">
                              <div class="col-sm-3">
                                <div class="pretty p-icon p-smooth">
                                  <input type="checkbox" name="allow_featured_img" value="1" <?php echo (!empty($edit_data->allow_featured_img) ? 'checked' : '' ); ?> />
                                  <div class="state p-primary">
                                      <i class="icon fa fa-check"></i>
                                      <label></label>
                                  </div>
                                </div>
                              </div>
                              <label class="col-sm-9 col-form-label"><?php echo lang('cms_content_type_field_allow_featured_img'); ?></label>
                            </div>

                            <div class="form-group row">
                              <div class="col-sm-3">
                                <div class="pretty p-icon p-smooth">
                                  <input type="checkbox" name="allow_meta_fields" value="1" <?php echo (!empty($edit_data->allow_meta_fields) ? 'checked' : '' ); ?> />
                                  <div class="state p-primary">
                                      <i class="icon fa fa-check"></i>
                                      <label></label>
                                  </div>
                                </div>
                              </div>
                              <label class="col-sm-9 col-form-label"><?php echo lang('cms_content_type_field_allow_meta_field'); ?></label>
                            </div>


                            <div class="form-group row allow_homepage" style="display:<?php //echo (!empty($edit_data->content_format) && ($edit_data->content_format == 'PAGE') ? 'block' : 'none' ) ?>;">
                              <div class="col-sm-3">
                                <div class="pretty p-icon p-smooth">
                                  <input type="checkbox" name="allow_homepage" <?php echo (!empty($edit_data->allow_homepage) ? 'checked' : '' ); ?> value="1"/>
                                  <div class="state p-primary">
                                      <i class="icon fa fa-check"></i>
                                      <label></label>
                                  </div>
                                </div>
                              </div>
                              <label class="col-sm-9 col-form-label"><?php echo lang('cms_content_type_field_allow_homepage_checkbox'); ?></label>
                            </div>

         


                                      <div class="form-group row allow_comments" style="display:<?php //echo (!empty($edit_data->content_format) && ($edit_data->content_format == 'PAGE') ? 'none' : 'block' ) ?>;">
                                        <div class="col-sm-3">
                                          <div class="pretty p-icon p-smooth">
                                            <input type="checkbox" <?php echo (!empty($edit_data->allow_comments) ? 'checked' : '' ); ?> name="allow_comments"  value="1"/>
                                            <div class="state p-primary">
                                                <i class="icon fa fa-check"></i>
                                                <label></label>
                                            </div>
                                          </div>
                                        </div>
                                        <label class="col-sm-9 col-form-label"><?php echo lang('cms_content_type_field_allow_comments'); ?></label>
                                      </div>


                                      <div class="form-group row allow_helpful_flag_check" style="display:<?php //echo (!empty($edit_data->content_format) && ($edit_data->content_format == 'PAGE') ? 'none' : 'block' ) ?>;">
                                        <div class="col-sm-3">
                                          <div class="pretty p-icon p-smooth">
                                            <input type="checkbox"  <?php echo (!empty($edit_data->allow_helpful_flag_check) ? 'checked' : '' ); ?> name="allow_helpful_flag_check"  value="1"/>
                                            <div class="state p-primary">
                                                <i class="icon fa fa-check"></i>
                                                <label></label>
                                            </div>
                                          </div>
                                        </div>
                                        <label class="col-sm-9 col-form-label"><?php echo lang('cms_content_type_field_allow_helpful_flag_check'); ?></label>
                                      </div>


                                      <div class="form-group row show_breadcrumbs">
                                        <div class="col-sm-3">
                                          <div class="pretty p-icon p-smooth">
                                            <input type="checkbox"  <?php echo (!empty($edit_data->show_breadcrumbs) ? 'checked' : '' ); ?> name="show_breadcrumbs"  value="1"/>
                                            <div class="state p-primary">
                                                <i class="icon fa fa-check"></i>
                                                <label></label>
                                            </div>
                                          </div>
                                        </div>
                                        <label class="col-sm-9 col-form-label"><?php echo lang('cms_content_type_field_show_breadcrumbs'); ?></label>
                                      </div>

                                      <div class="form-group row display_content_meta_values">
                                        <div class="col-sm-3">
                                          <div class="pretty p-icon p-smooth">
                                            <input type="checkbox"  <?php echo (!empty($edit_data->display_content_meta_values) ? 'checked' : '' ); ?> name="display_content_meta_values"  value="1"/>
                                            <div class="state p-primary">
                                                <i class="icon fa fa-check"></i>
                                                <label></label>
                                            </div>
                                          </div>
                                        </div>
                                        <label class="col-sm-9 col-form-label"><?php echo lang('cms_content_type_field_display_content_meta_values'); ?></label>
                                      </div>

                                      <div class="form-group row allow_social_share">
                                        <div class="col-sm-3">
                                          <div class="pretty p-icon p-smooth">
                                            <input type="checkbox"  <?php echo (!empty($edit_data->allow_social_share) ? 'checked' : '' ); ?> name="allow_social_share"  value="1"/>
                                            <div class="state p-primary">
                                                <i class="icon fa fa-check"></i>
                                                <label></label>
                                            </div>
                                          </div>
                                        </div>
                                        <label class="col-sm-9 col-form-label"><?php echo lang('cms_content_type_field_allow_social_share'); ?></label>
                                      </div>

                                    
                                      <div class="form-group row social_share_title">
                                        <label class="col-sm-3 col-form-label"><?php echo lang('cms_content_type_field_social_share_title'); ?></label>
                                        <div class="col-sm-9">
                                          <input type="text" id="social_share_title" name="social_share_title" class="form-control" value="<?php echo (!empty($edit_data->social_share_title) ? $edit_data->social_share_title : '' ); ?>"  required="">
                                        </div>
                                      </div>

                                      <div class="form-group row display_author_bio">
                                        <div class="col-sm-3">
                                          <div class="pretty p-icon p-smooth">
                                            <input type="checkbox"  <?php echo (!empty($edit_data->display_author_bio) ? 'checked' : '' ); ?> name="display_author_bio"  value="1"/>
                                            <div class="state p-primary">
                                                <i class="icon fa fa-check"></i>
                                                <label></label>
                                            </div>
                                          </div>
                                        </div>
                                        <label class="col-sm-9 col-form-label"><?php echo lang('cms_content_type_field_display_author_bio'); ?></label>
                                      </div>

                                      <div class="form-group row allow_lang_tagging">
                                        <div class="col-sm-3">
                                          <div class="pretty p-icon p-smooth">
                                            <input type="checkbox"  <?php echo (!empty($edit_data->allow_lang_tagging) ? 'checked' : '' ); ?> name="allow_lang_tagging"  value="1"/>
                                            <div class="state p-primary">
                                                <i class="icon fa fa-check"></i>
                                                <label></label>
                                            </div>
                                          </div>
                                        </div>
                                        <label class="col-sm-9 col-form-label"><?php echo lang('cms_content_type_field_allow_lang_tagging'); ?></label>
                                      </div>

                                      <div class="form-group row allow_related_content" style="display:<?php //echo (!empty($edit_data->content_format) && ($edit_data->content_format == 'PAGE') ? 'none' : 'block' ) ?>;">
                                        <div class="col-sm-3">
                                          <div class="pretty p-icon p-smooth">
                                            <input type="checkbox" name="allow_related_content"  <?php echo (!empty($edit_data->allow_related_content) ? 'checked' : '' ); ?> id="allow_related_content" value="1"/>
                                            <div class="state p-primary">
                                                <i class="icon fa fa-check"></i>
                                                <label></label>
                                            </div>
                                          </div>
                                        </div>
                                        <label class="col-sm-9 col-form-label"><?php echo lang('cms_content_type_field_allow_related_content'); ?></label>
                                      </div>

                                      <div id="related_content_details" style="display:none;">
                                        <div class="form-group row">
                                          <label class="col-sm-3 col-form-label"><?php echo lang('cms_content_type_field_related_content_title'); ?></label>
                                          <div class="col-sm-9">
                                            <input type="text" name="related_content_title" id="related_content_title"  value="<?= (!empty($edit_data->related_content_title) ?  $edit_data->related_content_title : '' )  ?>" class="form-control"/>
                                          </div>
                                        </div>

                                        <div class="form-group row">
                                          <label class="col-sm-3 col-form-label"><?php echo lang('cms_content_type_field_number_of_content'); ?></label>
                                          <div class="col-sm-9">
                                              <input type="number" name="number_of_content" id="number_of_content"  value="<?= (!empty($edit_data->number_of_content) ?  $edit_data->number_of_content : '' )  ?>" class="form-control"/>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label class="col-sm-3 col-form-label"><?php echo lang('cms_content_type_field_article_img_positon'); ?></label>
                                             <div class="col-sm-9">
                                              <select class="form-control" id="related_article_img_positon" name="related_article_img_positon">
                                                  <option value="Top"<?= (!empty($edit_data->related_article_img_positon) && ($edit_data->related_article_img_positon == 'Top')  ? 'selected' : '' ) ?>> <?= lang('Top'); ?></option>
                                                  <option value="Left"<?= (!empty($edit_data->related_article_img_positon) && ($edit_data->related_article_img_positon == 'Left')  ? 'selected' : '' ) ?>> <?= lang('Left'); ?></option>
                                                  <option value="Right"<?= (!empty($edit_data->related_article_img_positon) && ($edit_data->related_article_img_positon == 'Right')  ? 'selected' : '' ) ?>> <?= lang('Right'); ?></option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                          <div class="col-sm-3">
                                            <div class="pretty p-icon p-smooth">
                                              <input type="checkbox" id="allow_related_article_excerpt"  <?php echo (!empty($edit_data->allow_related_article_excerpt) ? 'checked' : '' ); ?> name="allow_related_article_excerpt"  value="1"/>
                                              <div class="state p-primary">
                                                  <i class="icon fa fa-check"></i>
                                                  <label></label>
                                              </div>
                                            </div>
                                          </div>
                                          <label class="col-sm-9 col-form-label"><?php echo lang('cms_content_type_field_related_article_excerpt'); ?></label>
                                        </div>

                                        <div class="form-group row">
                                          <label class="col-sm-3 col-form-label"><?php echo lang('cms_content_type_field_related_articles_in_one_row'); ?></label>
                                          <div class="col-sm-9">
                                            <select class="form-control" id="related_articles_in_one_row" name="related_articles_in_one_row">
                                                <option value="1"<?= (!empty($edit_data->related_articles_in_one_row) && ($edit_data->related_articles_in_one_row == '1')  ? 'selected' : '' ) ?>>1</option>
                                                <option value="2"<?= (!empty($edit_data->related_articles_in_one_row) && ($edit_data->related_articles_in_one_row == '2')  ? 'selected' : '' ) ?>>2</option>
                                                <option value="3"<?= (!empty($edit_data->related_articles_in_one_row) && ($edit_data->related_articles_in_one_row == '3')  ? 'selected' : '' ) ?>>3</option>
                                                <option value="4"<?= (!empty($edit_data->related_articles_in_one_row) && ($edit_data->related_articles_in_one_row == '4')  ? 'selected' : '' ) ?>>4</option>
                                            </select>
                                          </div>
                                        </div>

                                      </div>


                            <div class="card-footer text-right">
                                 <?php  $url = site_url('qm/site/'.$m_subdomain.'/cms/content-type/edit/'.$edit_data->id); ?>
                                <button type="button" onclick="add_update_image_details('edit_form_content_type','<?php echo $url  ?>')" class="btn btn-primary qm_submit_btn"><?php echo lang('qmcore_update'); ?></button>
                            </div>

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
<script>
  $(document).ready(function() {


    <?php 
      if (!empty($edit_data->content_format) && ($edit_data->content_format == 'WEB_STORY')) 
      {
      ?>
            $(".display_author_bio").css("display", "none");
            $(".allowed_in_navigation").css("display", "none");
            $("#related_content_details").css("display", "none");
            $(".allow_header_footer").css("display", "none");
            $(".allow_left_sidebar").css("display", "none");
            $(".allow_right_sidebar").css("display", "none");
            $(".allow_related_content").css("display", "none");
            $(".allow_helpful_flag_check").css("display", "none");
            $(".allow_comments").css("display", "none");
            $(".allow_homepage").css("display", "none");
            $(".allow_featured_img").css("display", "block");
            $(".allow_social_share").css("display", "none");
            $(".social_share_title").css("display", "none");
      <?php 
      }
      ?>




      <?php 
      if (empty($edit_data->allow_related_content)) 
      {
      ?>
        $("#related_content_details").css("display", "none");
      <?php
      } 
      else
      {
      ?>
        $("#related_content_details").css("display", "block");
      <?php
      }
      ?>
      $('#allow_related_content').change(function() {
          if(this.checked) {
            $("#related_content_details").css("display", "block");
          }
          else
          {
            $("#related_content_details").css("display", "none");
            $('#related_content_title').val('');
            $('#number_of_content').val('');
            $('#related_article_img_positon').val('Top');
            $('#related_articles_in_one_row').val('4');
            $('#allow_related_article_excerpt').prop('checked',false);
          }
      });

     



        $('#content_format').change(function() {
            var content_format = $(this).val();
            if(content_format == 'WEB_STORY')
            {
              $(".display_author_bio").css("display", "none");
              $(".allowed_in_navigation").css("display", "none");
              $("#related_content_details").css("display", "none");
              $(".allow_header_footer").css("display", "none");
              $(".allow_left_sidebar").css("display", "none");
              $(".allow_right_sidebar").css("display", "none");
              $(".allow_related_content").css("display", "none");
              $(".allow_helpful_flag_check").css("display", "none");
              $(".allow_comments").css("display", "none");
              $(".allow_homepage").css("display", "none");
              $(".allow_featured_img").css("display", "block");
              $(".allow_social_share").css("display", "none");
              $(".social_share_title").css("display", "none");
            }
            else
            {
              $(".display_author_bio").css("display", "block");
              $(".allowed_in_navigation").css("display", "block");
              $("#related_content_details").css("display", "block");
              $(".allow_header_footer").css("display", "block");
              $(".allow_left_sidebar").css("display", "block");
              $(".allow_right_sidebar").css("display", "block");
              $(".allow_related_content").css("display", "block");
              $(".allow_helpful_flag_check").css("display", "block");
              $(".allow_comments").css("display", "block");
              $(".allow_homepage").css("display", "block");
              $(".allow_featured_img").css("display", "block");
              $(".allow_social_share").css("display", "block");
              $(".social_share_title").css("display", "block");
          }
        }); 
});  
</script>
