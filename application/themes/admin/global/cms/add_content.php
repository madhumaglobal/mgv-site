      <!-- Main Content -->
      <div class="main-content">
        <section class="section">
          <div class="section-body mgv-post-editor mgv-post-editor-add">
            <div class="mgv-post-heading">
              <h1 class="mgv-wrap-title"><?php echo lang('qmcore_add_new').' '.lang($content_type_data->content_type); ?></h1>
            </div>
            <form id="add_form_content" class="needs-validation" novalidate="">
              <div class="row mgv-post-body">
                <div class="col-12 col-lg-8 mgv-post-body-content">
                  <div class="card mgv-post-main">
                    <div class="card-body">
                      <div class="form-group mgv-titlediv">
                        <label class="screen-reader-text" for="title"><?php echo lang('cms_content_field_title'); ?></label>
                        <input type="text" id="title" name="title" <?= (!empty($content_type_data->allow_slug) ? 'onblur="generateUniqueSlug();"' : '' ); ?> class="form-control mgv-post-title" placeholder="<?php echo lang('cms_content_field_title'); ?>" required="" autocomplete="off">
                      </div>
                      <?php
                      if (!empty($content_type_data->allow_slug))
                      {
                      ?>
                      <?php
                        $mgv_add_content = (object) array(
                          'id' => 0,
                          'slug' => 'sample-post',
                          'homepage' => 0,
                          'parent_id' => 0,
                          'created_at' => date('Y-m-d H:i:s'),
                          'content_type_key' => !empty($content_type_data->content_type_key) ? $content_type_data->content_type_key : '',
                          'content_type_slug' => !empty($content_type_data->content_type_slug) ? $content_type_data->content_type_slug : '',
                          'content_format' => !empty($content_type_data->content_format) ? $content_type_data->content_format : '',
                        );
                        $mgv_add_editor = mgv_content_permalink_editor($mgv_add_content);
                        $mgv_add_can_edit_slug = !empty($mgv_add_editor['uses_slug']);
                        $mgv_permalink_label = function_exists('mgv_permalink_editor_label') ? mgv_permalink_editor_label() : 'Permalink';
                        $mgv_ok_label = lang('qmcore_ok_action');
                        if ($mgv_ok_label === 'qmcore_ok_action' || $mgv_ok_label === '' || $mgv_ok_label === FALSE) {
                          $mgv_ok_label = 'OK';
                        }
                      ?>
                      <div class="form-group mgv-edit-slug-box hide" id="edit-slug-box">
                        <strong><?php echo htmlspecialchars($mgv_permalink_label); ?>:</strong>
                        <span id="sample-permalink" class="edit_slug_link">
                          <a class="content_url_slug" href="javascript:void(0)"><?php
                            if ($mgv_add_can_edit_slug) {
                              echo '<span class="mgv-add-permalink-prefix">'.htmlspecialchars($mgv_add_editor['prefix']).'</span><span id="editable-post-name"></span>'.htmlspecialchars($mgv_add_editor['suffix']);
                            } else {
                              echo htmlspecialchars($mgv_add_editor['url']);
                            }
                          ?></a>
                        </span>
                        <?php if ($mgv_add_can_edit_slug) { ?>
                        <span id="edit-slug-buttons" class="edit_slug_link">
                          <button type="button" class="button edit-slug" onclick="edit_slug_input_show()"><?php echo lang('qmcore_edit_action'); ?></button>
                        </span>
                        <span id="editable-permalink" class="edit_slug_input hide">
                          <span class="mgv-permalink-prefix mgv-add-permalink-prefix"><?php echo htmlspecialchars($mgv_add_editor['prefix']); ?></span><input type="text" name="slug" id="slug" class="new-post-slug" value="" autocomplete="off"><span class="mgv-permalink-suffix"><?php echo htmlspecialchars($mgv_add_editor['suffix']); ?></span>
                          <button type="button" class="button save" onclick="save_add_slug_edit()"><?php echo htmlspecialchars($mgv_ok_label); ?></button>
                          <button type="button" class="button cancel" onclick="reset_slug_edit()"><?php echo lang('qmcore_cancel_action'); ?></button>
                        </span>
                        <?php } else { ?>
                        <input type="hidden" name="slug" id="slug" value="">
                        <?php } ?>
                      </div>
                      <?php
                      }
                      ?>

                      <?php
                      if (!empty($content_type_data->content_format) && ($content_type_data->content_format == 'DOCUMENTATION'))
                      {
                      ?>
                      <div class="form-group">
                        <label class="col-form-label"><?php echo lang('cms_content_field_is_content_order'); ?></label>
                        <input type="number" id="content_order" name="content_order" class="form-control" required="">
                      </div>
                      <?php
                      }
                      ?>
                    </div>
                  </div>
                </div>
                <div class="col-12 col-lg-4 mgv-postbox-container">
                  <?php if (strtoupper((string) $content_type_key) === 'PAGES') { ?>
                  <div class="card">
                    <div class="card-header">
                      <h4><?php echo function_exists('mgv_page_label') ? mgv_page_label('cms_content_page_attributes', 'Page Attributes') : 'Page Attributes'; ?></h4>
                    </div>
                    <div class="card-body" style="padding: 15px;">
                      <div class="form-group">
                        <label for="parent_id"><?php echo function_exists('mgv_page_label') ? mgv_page_label('cms_content_field_parent_page', 'Parent') : 'Parent'; ?></label>
                        <select class="form-control" name="parent_id" id="parent_id">
                          <option value="0"><?php echo function_exists('mgv_page_label') ? mgv_page_label('cms_content_field_no_parent', '(no parent)') : '(no parent)'; ?></option>
                          <?php
                          if (!empty($parent_pages)) {
                            foreach ($parent_pages as $parent_page) {
                              $parent_title = !empty($parent_page->title) ? $parent_page->title : (!empty($parent_page->title_inter) ? $parent_page->title_inter : '');
                              $parent_depth = !empty($parent_page->page_depth) ? (int) $parent_page->page_depth : 0;
                          ?>
                          <option value="<?php echo (int) $parent_page->id; ?>" data-path="<?php echo htmlspecialchars(function_exists('mgv_page_slug_path') ? mgv_page_slug_path($parent_page) : $parent_page->slug); ?>"><?php echo str_repeat('&mdash; ', $parent_depth).htmlspecialchars($parent_title); ?></option>
                          <?php
                            }
                          }
                          ?>
                        </select>
                      </div>
                      <div class="form-group mb-0">
                        <label for="content_order"><?php echo function_exists('mgv_page_label') ? mgv_page_label('cms_content_field_page_order', 'Order') : 'Order'; ?></label>
                        <input type="number" class="form-control" name="content_order" id="content_order" value="0">
                      </div>
                    </div>
                  </div>
                  <?php } ?>
                  <div class="card mgv-postbox-publish">
                    <div class="card-header">
                      <h4><?php echo lang('cms_content_field_status'); ?></h4>
                    </div>
                    <div class="card-body">
                      <div class="form-group">
                        <label for="created_at"><?php echo lang('cms_content_field_created_at'); ?></label>
                        <input type="text" id="created_at" name="created_at" class="form-control datetimepicker" value="<?= date('Y-m-d H:i:s'); ?>" required="">
                      </div>
                      <div class="mgv-publish-actions">
                        <?php  $url = site_url('/qm/site/'.$m_subdomain.'/cms/'.$content_type_key.'/add-new'); ?>
                        <a class="btn btn-secondary" href="<?php echo site_url('qm/site/'.$m_subdomain.'/cms/'.$content_type_key); ?>"><?php echo lang('qmcore_back_to_list'); ?></a>
                        <button type="button" onclick="add_update_image_details('add_form_content','<?php echo $url  ?>')" class="btn btn-primary qm_submit_btn"><?php echo lang('qmcore_submit_btn'); ?></button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </form>
          </div>
        </section>
      </div>


<script type="text/javascript">
   $(".qm_submit_btn").hide();
  <?php if (!empty($content_type_data->allow_slug)) { ?>

  function generateUniqueSlug() 
  {
    var title =  $('#title').val();
    var title = title.toLowerCase();
    var title = title.replace(/([-,.€~!@#$%^&*?()_+=`{}\[\]\|\\:;'<>])+/g, '');
    var title = title.trim();
    var title = title.replace(/\s+/g, '-').toLowerCase();
    var title = title.replace(/[^a-z0-9-]/g, '');
    var title = title.replace(/[-]+/g, '-');
    $('#slug').val(title);
    mgvRefreshAddPermalink();
    checkUniqueContentSlug();

  }

  var mgvOriginalSlug = '';
  var mgvAddPermalinkOrigin = <?php echo json_encode(!empty($mgv_add_editor['prefix']) ? rtrim($mgv_add_editor['prefix'], '/') : ''); ?>;
  var mgvAddPermalinkPrefix = <?php echo json_encode(!empty($mgv_add_editor['prefix']) ? $mgv_add_editor['prefix'] : ''); ?>;
  var mgvAddPermalinkSuffix = <?php echo json_encode(!empty($mgv_add_editor['suffix']) ? $mgv_add_editor['suffix'] : ''); ?>;
  var mgvAddUsesSlug = <?php echo !empty($mgv_add_editor['uses_slug']) ? 'true' : 'false'; ?>;

  function mgvResizeSlugInput()
  {
    var $slug = $('#slug');
    if (!$slug.length || $slug.attr('type') === 'hidden') {
      return;
    }
    var length = Math.max(($slug.val() || '').length, 8);
    $slug.css('width', (length + 2) + 'ch');
  }

  function mgvUpdateAddPermalinkPrefix()
  {
    if (!$('#parent_id').length || !mgvAddUsesSlug) {
      return;
    }
    var path = $('#parent_id option:selected').data('path') || '';
    mgvAddPermalinkPrefix = mgvAddPermalinkOrigin + '/' + (path ? path + '/' : '');
    $('.mgv-add-permalink-prefix').text(mgvAddPermalinkPrefix);
    mgvRefreshAddPermalink();
  }

  function mgvRefreshAddPermalink()
  {
    var slug = $('#slug').val() || '';
    if (slug === '') {
      $('#edit-slug-box').addClass('hide');
      return;
    }
    $('#edit-slug-box').removeClass('hide');
    if (mgvAddUsesSlug) {
      $('#editable-post-name').text(slug);
      $('.content_url_slug').attr('href', mgvAddPermalinkPrefix + slug + mgvAddPermalinkSuffix);
    } else {
      $('.content_url_slug').text(mgvAddPermalinkPrefix);
      $('.content_url_slug').attr('href', mgvAddPermalinkPrefix);
    }
    mgvResizeSlugInput();
  }

  function edit_slug_input_show()
  {
    mgvOriginalSlug = $('#slug').val() || '';
    $('.edit_slug_input').removeClass('hide');
    $('.edit_slug_link').addClass('hide');
    mgvResizeSlugInput();
    $('#slug').trigger('focus').trigger('select');
  }

  function save_add_slug_edit()
  {
    mgvRefreshAddPermalink();
    $('.edit_slug_input').addClass('hide');
    $('.edit_slug_link').removeClass('hide');
  }

  function reset_slug_edit()
  {
    $('#slug').val(mgvOriginalSlug);
    mgvRefreshAddPermalink();
    $('.edit_slug_input').addClass('hide');
    $('.edit_slug_link').removeClass('hide');
  }

  function checkUniqueContentSlug() {
    var slug =  $('#slug').val();
    if (/^[a-zA-Z0-9-_ ]*$/.test(slug) == false) {
        $(".qm_submit_btn").hide();
        $("#slug").css("border", "1px solid red");
        error_message('Your search string contains illegal characters.','izitoast', "");
    }
    else
    {
      $.ajax({
          url:'<?=base_url()?>cms/content/check_unique_content_slug',
          method:'post',
          dataType:'json',
          data: {slug:slug},
          success:function(data){
            if (data.status == 400)
            {
                $(".qm_submit_btn").hide();
                $("#slug").css("border", "1px solid red");
                error_message(data.msg, data.msg_type, "");
            }
            if (data.status == 201)
            {
              
              $(".qm_submit_btn").show();
              $("#slug").removeAttr("style");
              mgvResizeSlugInput();
              
            }
      
          }

      });
    }
  }

  $('#slug').on('input', function() {
    var slug =  $('#slug').val();
    var slug = slug.toLowerCase();
    var slug = slug.replace(/([,.€~!@#$%^&*?()_+=`{}\[\]\|\\:;'<>])+/g, '');
    var slug = slug.trim();
    var slug = slug.replace(/\s+/g, '-').toLowerCase();
    var slug = slug.replace(/[^a-z0-9-]/g, '');
    var slug = slug.replace(/[-]+/g, '-');
    $('#slug').val(slug);
    mgvResizeSlugInput();
    checkUniqueContentSlug();
  });

  $('#parent_id').on('change', mgvUpdateAddPermalinkPrefix);
  <?php } else { ?>
  $(".qm_submit_btn").show();
  <?php } ?>
  </script>
