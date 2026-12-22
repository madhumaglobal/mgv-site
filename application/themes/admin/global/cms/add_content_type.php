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
              <div class="col-12 col-md-12 col-lg-12">
                <div class="card mgv-settings-card">
                  <div class="card-header">
                      <h4><?php echo lang('cms_add_new_content_type'); ?></h4>
                  </div>


                  <div class="card-body">
                      <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                          <li class="breadcrumb-item"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/dashboard'); ?>"><?php echo lang('qmcore_home_title'); ?></a></li>
                          <li class="breadcrumb-item"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/dashboard'); ?>"><?=  lang(get_module_title($module_key)); ?></a></li>
                          <li class="breadcrumb-item"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/cms/content-types'); ?>"><?php echo lang('cms_content_type_list_title'); ?></a></li>
                          <li class="breadcrumb-item active" aria-current="content_type"><?php echo lang('qmcore_add_new'); ?></li>
                        </ol>
                      </nav>

                    <div class="row mgv-settings-layout">
                      <?php $this->load->view(ADMIN_THEME_PREFIX.$active_theme.'/qmcore/settings_nav'); ?>
                      <div class="col-lg-9 col-md-8 mgv-settings-content">
                        <div class="col-12">
                              <form id="add_form_content_type" class="needs-validation" novalidate="">
                                 
                                  <div class="card-body">
                                      
                                      <div class="form-group row">
                                        <label class="col-sm-3 col-form-label"><?php echo lang('cms_content_type_field_ct_key'); ?></label>
                                        <div class="col-sm-9">
                                          <input type="text" id="content_type_key" name="content_type_key" class="form-control" required="">
                                        </div>
                                      </div>

                                      <div class="form-group row">
                                        <label class="col-sm-3 col-form-label"><?php echo lang('cms_content_type_field_ct_slug'); ?></label>
                                        <div class="col-sm-9">
                                          <input type="text" id="content_type_slug" name="content_type_slug" class="form-control" required="">
                                        </div>
                                      </div>


                                      <div class="form-group row">
                                        <label class="col-sm-3 col-form-label"><?php echo lang('cms_content_type_field_content_type'); ?></label>
                                        <div class="col-sm-9">
                                          <input type="text" id="content_type" name="content_type" class="form-control" required="">
                                        </div>
                                      </div>

                                        
                                      <div class="form-group row">
                                          <label class="col-sm-3 col-form-label"><?php echo lang('cms_content_type_field_status'); ?> <span class="text-danger">*</span></label>
                                          <div class="col-sm-9">
                                              <select class="form-control" name="content_type_status"  >
                                                <option value="1"> <?php echo lang('cms_content_type_status_active'); ?></option>
                                                <option value="0"><?php echo lang('cms_content_type_status_inactive'); ?></option>
                                              </select>
                                          </div>
                                      </div>

                                      <div class="form-group row">
                                          <label class="col-sm-3 col-form-label"><?php echo lang('cms_content_type_field_c_format'); ?> <span class="text-danger">*</span></label>
                                          <div class="col-sm-9">
                                              <select class="form-control" id="content_format" name="content_format"  >
                                                <option value="PAGE"> <?php echo lang('cms_content_format_page'); ?></option>
                                                <option value="BLOG"><?php echo lang('cms_content_format_blog'); ?></option>
                                                <option value="WEB_STORY"><?php echo lang('cms_content_format_web_story'); ?></option>
                                                <option value="DOCUMENTATION"><?php echo lang('cms_content_format_documentation'); ?></option>
                                              </select>
                                          </div>
                                      </div>

                                      <div class="form-group row">
                                        <label class="col-sm-3 col-form-label"><?php echo lang('cms_content_type_field_featured_img_bg_color'); ?></label>
                                        <div class="col-sm-9">
                                          <div class="input-group colorpickerinput">
                                            <input type="text" id="featured_img_bg_color" name="featured_img_bg_color" class="form-control">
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
                                              <option value=""> <?php echo lang('cms_ct_field_content_template_default'); ?></option>
                                              <?php 
                                                if (!empty($content_templates)) 
                                                { 
                                                  foreach ($content_templates as $content_template) 
                                                  {
                                              ?>
                                                    <option value="<?= $content_template->content_template_key ?>"> <?php echo lang($content_template->template_title); ?></option>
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
                                              <input type="checkbox" name="allowed_in_navigation" id="allowed_in_navigation" class="custom-control-input" checked value="1"/>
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
                                            <input type="checkbox" name="allow_header_footer" id="allow_header_footer" class="custom-control-input" value="1"/>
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
                                            <input type="checkbox" name="allow_left_sidebar"  value="1"/>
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
                                            <input type="checkbox" name="allow_right_sidebar"  value="1"/>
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
                                            <input type="checkbox" name="allow_slug" id="allow_slug" class="custom-control-input"  value="1" />
                                            <div class="state p-primary">
                                              <i class="icon fa fa-check"></i>
                                              <label></label>
                                            </div>
                                          </div>
                                        </div>
                                        <label class="col-sm-9 col-form-label"><?php echo lang('cms_content_type_field_allow_slug'); ?></label>
                                      </div>


                                      <div class="form-group row allow_featured_img" style="display:none;">
                                        <div class="col-sm-3">
                                          <div class="pretty p-icon p-smooth">
                                            <input type="checkbox" name="allow_featured_img" id="allow_featured_img" class="custom-control-input" value="1" />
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
                                            <input type="checkbox" name="allow_meta_fields" id="allow_meta_fields" class="custom-control-input" value="1" />
                                            <div class="state p-primary">
                                              <i class="icon fa fa-check"></i>
                                              <label></label>
                                            </div>
                                          </div>
                                        </div>
                                        <label class="col-sm-9 col-form-label"><?php echo lang('cms_content_type_field_allow_meta_field'); ?></label>
                                      </div>


                                      <div class="form-group row allow_homepage">
                                        <div class="col-sm-3">
                                          <div class="pretty p-icon p-smooth">
                                            <input type="checkbox" name="allow_homepage" id="allow_homepage" class="custom-control-input"  value="1"/>
                                            <div class="state p-primary">
                                                <i class="icon fa fa-check"></i>
                                                <label></label>
                                            </div>
                                          </div>
                                        </div>
                                        <label class="col-sm-9 col-form-label"><?php echo lang('cms_content_type_field_allow_homepage_checkbox'); ?></label>
                                      </div>

                                      <div class="form-group row allow_comments">
                                        <div class="col-sm-3">
                                          <div class="pretty p-icon p-smooth">
                                            <input type="checkbox" name="allow_comments" id="allow_comments" class="custom-control-input" value="1"/>
                                            <div class="state p-primary">
                                              <i class="icon fa fa-check"></i>
                                              <label></label>
                                            </div>
                                          </div>
                                        </div>
                                        <label class="col-sm-9 col-form-label"><?php echo lang('cms_content_type_field_allow_comments'); ?></label>
                                      </div>


                                      <div class="form-group row allow_helpful_flag_check">
                                        <div class="col-sm-3">
                                          <div class="pretty p-icon p-smooth">
                                            <input type="checkbox" name="allow_helpful_flag_check" id="allow_helpful_flag_check"  value="1"/>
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
                                            <input type="checkbox" name="show_breadcrumbs"  value="1"/>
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
                                            <input type="checkbox" name="display_content_meta_values"  value="1"/>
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
                                            <input type="checkbox"  name="allow_social_share"  value="1"/>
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
                                          <input type="text" id="social_share_title" name="social_share_title" class="form-control"  required="">
                                        </div>
                                      </div>


                                      <div class="form-group row display_author_bio">
                                        <div class="col-sm-3">
                                          <div class="pretty p-icon p-smooth">
                                            <input type="checkbox" name="display_author_bio"  value="1"/>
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
                                            <input type="checkbox" name="allow_lang_tagging"  value="1"/>
                                            <div class="state p-primary">
                                                <i class="icon fa fa-check"></i>
                                                <label></label>
                                            </div>
                                          </div>
                                        </div>
                                        <label class="col-sm-9 col-form-label"><?php echo lang('cms_content_type_field_allow_lang_tagging'); ?></label>
                                      </div>

                                      <div class="form-group row allow_related_content">
                                        <div class="col-sm-3">
                                         <div class="pretty p-icon p-smooth">
                                            <input type="checkbox" name="allow_related_content" id="allow_related_content" value="1"/>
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
                                            <input type="text" name="related_content_title" id="related_content_title" class="form-control"/>
                                          </div>
                                        </div>

                                        <div class="form-group row number_of_content">
                                          <label class="col-sm-3 col-form-label"><?php echo lang('cms_content_type_field_number_of_content'); ?></label>
                                          <div class="col-sm-9">
                                              <input type="number" name="number_of_content" id="number_of_content" class="form-control"/>
                                          </div>
                                        </div>
                                       

                                        <div class="form-group row">
                                            <label class="col-sm-3 col-form-label"><?php echo lang('cms_content_type_field_article_img_positon'); ?></label>
                                             <div class="col-sm-9">
                                              <select class="form-control" id="related_article_img_positon" name="related_article_img_positon">
                                                  <option value="Top"> <?= lang('Top'); ?></option>
                                                  <option value="Left"> <?= lang('Left'); ?></option>
                                                  <option value="Right"> <?= lang('Right'); ?></option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                          <div class="col-sm-3">
                                            <div class="pretty p-icon p-smooth">
                                              <input type="checkbox" id="allow_related_article_excerpt" name="allow_related_article_excerpt"  value="1"/>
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
                                                <option value="1">1</option>
                                                <option value="2">2</option>
                                                <option value="3">3</option>
                                                <option value="4">4</option>
                                            </select>
                                          </div>
                                        </div>
                                      </div>

                                      <div class="card-footer text-right">
                                          <?php  $url = site_url('qm/site/'.$m_subdomain.'/cms/content-type/add-new'); ?>
                                          <button type="button" onclick="add_update_image_details('add_form_content_type','<?php echo $url  ?>')" class="btn btn-primary qm_submit_btn"><?php echo lang('qmcore_submit_btn'); ?></button>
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
            </div>
        </section>
      </div>

<script>
$(document).ready(function() {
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

    $("#related_content_details").css("display", "none");
    $('#related_content_title').val('');
    $('#number_of_content').val('');
    $('#related_article_img_positon').val('Top');
    $('#related_articles_in_one_row').val('4');
    $('#allow_related_article_excerpt').prop('checked',false);
});  
</script>
