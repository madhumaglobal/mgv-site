<!--start - media library modal -->
<div class="modal-dialog modal-xl" >
      <div class="modal-content">
        <div class="modal-header">
        <h5><?php echo $edit_data->title; ?></h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>

        <div class="modal-body col-lg-12 col-md-12 col-sm-12 col-xs-12 col-12">
          <!-- <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-12"> -->
         <!--    <div class="card-body"> -->
            
                <form id="update_content_details" class="needs-validation" novalidate="">
                    <input type="hidden" name="redirect_url"  value="<?php echo (!empty($redirect_url) ? $redirect_url : '' ); ?>" class="form-control">
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label"><?php echo lang('cms_content_field_title'); ?></label>
                        <div class="col-sm-9">
                        <input type="text" id="title" name="title" class="form-control" value="<?php echo (isset($edit_data->title) ? $edit_data->title  : ''); ?>"  required="">
                        </div>
                    </div>
                    <?php
                    if (!empty($content_type_data->allow_slug)) 
                    {
                    ?>
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label"><?php echo lang('cms_content_field_slug'); ?></label>
                        <div class="col-sm-9">
                        <div class="form-group">
                            <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <?php $mgv_detail_editor = mgv_content_permalink_editor($edit_data); ?>
                                <span class="input-group-text"><?php echo htmlspecialchars($mgv_detail_editor['prefix']); ?></span>
                            </div>
                            <input type="text" name="slug" id="slug"  onblur="checkUniquePageSlug();" value="<?php echo (isset($edit_data->slug) ? $edit_data->slug : ''); ?>" class="form-control" >
                            <div class="input-group-append">
                                <span class="input-group-text"><?php echo $url_suffix; ?></span>
                            </div>
                            </div>
                        </div>
                        </div>
                    </div>
                    <?php 
                    }
                    ?> 
 
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label"><?php echo lang('cms_content_field_display_description_on_single'); ?></label>
                        <div class="col-sm-9">
                        <div class="pretty p-icon p-smooth">
                            <input type="checkbox" name="display_description_on_single_content" <?= (!empty($edit_data->display_description_on_single_content) ? 'checked' : ''); ?> value="1"/>
                            <div class="state p-primary">
                                <i class="icon fa fa-check"></i>
                                <label></label>
                            </div>
                        </div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label"><?php echo lang('cms_content_field_status'); ?></label>
                        <div class="col-sm-9">
                        <select class="form-control" name="status">
                            <option value=""><?php echo lang('qmcore_dropdown_choose_text') ?></option>
                            <option value="1"<?php echo (($edit_data->status == '1') ? 'selected' : ''); ?>><?php echo lang('cms_content_status_published'); ?></option>
                            <option value="0" <?php echo (($edit_data->status == '0') ? 'selected' : ''); ?>><?php echo lang('cms_content_status_draft'); ?></option>
                        </select>
                        </div>
                    </div>
                    <?php 
                    if (!empty($content_type_data->allow_header_footer)) 
                    {
                
                    ?>

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label"><?php echo lang('cms_content_field_header'); ?></label>
                        <div class="col-sm-9">
                        <select class="form-control" name="header_id">
                            <option value=""><?php echo lang('qmcore_dropdown_choose_text'); ?></option>
                        <?php 
                            if (!empty($header_content_data)) 
                            { 
                            foreach ($header_content_data as $header_content) 
                            {
                            ?>
                            <option value="<?php echo (!empty($header_content->id) ? $header_content->id : '' ); ?>" <?php echo (!empty($header_content->id) && ($edit_data->header_id == $header_content->id) ? 'selected' : '' ); ?> ><?php echo (!empty($header_content->title) ? $header_content->title : '' ); ?></option>
                            <?php 
                            }
                            }
                            ?>
                        
                        </select>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label"><?php echo lang('cms_content_field_footer'); ?></label>
                        <div class="col-sm-9">
                        <select class="form-control" name="footer_id">
                            <option value=""><?php echo lang('qmcore_dropdown_choose_text'); ?></option>
                            <?php 
                            if (!empty($footer_content_data)) 
                            { 
                            foreach ($footer_content_data as $footer_content) 
                            {
                            ?>
                            <option value="<?php echo (!empty($footer_content->id) ? $footer_content->id : '' ); ?>" <?php echo (!empty($footer_content->id) && ($edit_data->footer_id == $footer_content->id) ? 'selected' : '' ); ?>><?php echo (!empty($footer_content->title) ? $footer_content->title : '' ); ?></option>
                            <?php 
                            }
                            }
                            ?>
                        </select>
                        </div>
                    </div>
                    <?php 
                    }
                    if (!empty($content_type_data->allow_homepage)) 
                    {
                    ?>

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label"><?php echo lang('cms_content_field_is_homepage'); ?></label>
                        <div class="col-sm-9">
                            <div class="pretty p-icon p-smooth">
                                <input type="checkbox" name="homepage" value="1" <?php echo (!empty($edit_data->homepage) ? 'checked' : ''); ?> />
                                <div class="state p-primary">
                                    <i class="icon fa fa-check"></i>
                                    <label></label>
                                </div>
                            </div>
                        </div>
                    </div>


                    <?php 
                    }
                    if (!empty($content_type_data->left_sidebar)) 
                    {
                    ?>


                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label"><?php echo lang('cms_content_field_left_sidebar'); ?></label>
                        <div class="col-sm-9">
                            <select class="form-control" name="left_sidebar_id">
                                <option value=""><?php echo lang('qmcore_dropdown_choose_text'); ?></option>
                                <?php 
                                if (!empty($left_content_data)) 
                                { 
                                foreach ($left_content_data as $left_content) 
                                {
                                ?>
                                    <option value="<?php echo (!empty($left_content->id) ? $left_content->id : '' ); ?>"  <?php echo (!empty($edit_data->left_sidebar_id) && ($edit_data->left_sidebar_id == $left_content->id) ? 'selected' : ''); ?>><?php echo (!empty($left_content->title) ? $left_content->title : '' ); ?></option>
                                <?php 
                                }
                                }
                                ?>
                            
                            </select>
                        </div>
                    </div>

                    <?php 
                    }
                    if (!empty($content_type_data->right_sidebar)) 
                    {
                    ?>
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label"><?php echo lang('cms_content_field_right_sidebar'); ?></label>
                            <div class="col-sm-9">
                                <select class="form-control" name="right_sidebar_id">
                                    <option value=""><?php echo lang('qmcore_dropdown_choose_text'); ?></option>
                                    <?php 
                                    if (!empty($right_content_data)) 
                                    { 
                                    foreach ($right_content_data as $right_content) 
                                    {
                                    ?>
                                        <option value="<?php echo (!empty($right_content->id) ? $right_content->id : '' ); ?>" <?php echo (!empty($edit_data->right_sidebar_id) && ($edit_data->right_sidebar_id == $right_content->id) ? 'selected' : ''); ?>><?php echo (!empty($right_content->title) ? $right_content->title : '' ); ?></option>
                                    <?php 
                                    }
                                    }
                                    ?>
                                
                                </select>
                            </div>
                        </div>

                    <?php
                    }
                    if (!empty($content_type_data->allow_featured_img)) 
                    {
                    ?>

                            <div class="form-group row">
                              <label class="col-sm-3 col-form-label"><?php echo lang('cms_content_field_featured_img'); ?></label>
                              <div class="col-sm-9">
                                  <input type="hidden" name="image_id" id="image_id" class="form-control">
                                  <a href="javascript:void(0)"  class="btn btn-icon icon-left btn-primary" onclick="viewSecondMediaModel('single');"><i class="fas fa-file-alt"></i><?php echo lang('qmcore_choose_img'); ?></a>
                              </div>
                            </div>
                           
                            <div class="form-group row mb-4">
                              <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3"></label>
                              <div class="col-sm-12 col-md-7" id='preview_image'>
                                <div id="aniimated-thumbnials" class="list-unstyled row clearfix">
                                  <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <img src="<?= getImageUrlByImageId($edit_data->featured_img,get_site_folder($edit_data->site_id)); ?>"   width="200" height="100">
                                  </div>
                                </div>
                              </div>
                            </div>

                            <div class="form-group row">
                              <label class="col-sm-3 col-form-label"><?php echo lang('cms_content_field_display_featured_img'); ?></label>
                              <div class="col-sm-9">
                                <div class="pretty p-icon p-smooth">
                                    <input type="checkbox" name="display_featured_img" <?php echo (!empty($edit_data->display_featured_img) ? 'checked' : '' ); ?>  value="1"/>
                                    <div class="state p-primary">
                                        <i class="icon fa fa-check"></i>
                                        <label></label>
                                    </div>
                                </div>
                              </div>
                            </div>

                    <?php
                    }
                    if (!empty($content_type_data->allow_meta_fields)) 
                    {
                    ?>

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label"><?php echo lang('cms_content_field_meta_title'); ?></label>
                        <div class="col-sm-9">
                        <input type="text" id="meta_title" name="meta_title" class="form-control" value="<?php echo (!empty($edit_data->meta_title) ? $edit_data->meta_title : '' ); ?>" required="">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label"><?php echo lang('cms_content_field_meta_description'); ?></label>
                        <div class="col-sm-9">
                        <textarea type="meta_description" id="meta_description" name="meta_description" class="form-control" required=""><?php echo (!empty($edit_data->meta_description) ? $edit_data->meta_description : '' ); ?> </textarea>
                        </div>
                    </div>

                    <?php
                    }
                    ?>

                    <?php if (!empty($edit_data->content_type_key) && strtoupper($edit_data->content_type_key) === 'PAGES') { ?>
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label"><?php echo function_exists('mgv_page_label') ? mgv_page_label('cms_content_field_parent_page', 'Parent') : 'Parent'; ?></label>
                        <div class="col-sm-9">
                        <select class="form-control" name="parent_id" id="parent_id" <?php echo !empty($edit_data->homepage) ? 'disabled' : ''; ?>>
                            <option value="0"><?php echo function_exists('mgv_page_label') ? mgv_page_label('cms_content_field_no_parent', '(no parent)') : '(no parent)'; ?></option>
                            <?php
                            $current_parent_id = !empty($edit_data->parent_id) ? (int) $edit_data->parent_id : 0;
                            if (!empty($parent_pages)) {
                              foreach ($parent_pages as $parent_page) {
                                $parent_title = !empty($parent_page->title) ? $parent_page->title : (!empty($parent_page->title_inter) ? $parent_page->title_inter : '');
                                $parent_depth = !empty($parent_page->page_depth) ? (int) $parent_page->page_depth : 0;
                            ?>
                            <option value="<?php echo (int) $parent_page->id; ?>" <?php echo ($current_parent_id === (int) $parent_page->id ? 'selected' : ''); ?>><?php echo str_repeat('&mdash; ', $parent_depth).htmlspecialchars($parent_title); ?></option>
                            <?php
                              }
                            }
                            ?>
                        </select>
                        <?php if (!empty($edit_data->homepage)) { ?><input type="hidden" name="parent_id" value="0"><?php } ?>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label"><?php echo function_exists('mgv_page_label') ? mgv_page_label('cms_content_field_page_order', 'Order') : 'Order'; ?></label>
                        <div class="col-sm-9">
                        <input type="number" class="form-control" name="content_order" value="<?php echo isset($edit_data->content_order) ? (int) $edit_data->content_order : 0; ?>">
                        </div>
                    </div>
                    <?php } ?>

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label"><?php echo lang('cms_content_field_created_at'); ?></label>
                        <div class="col-sm-9">
                        <input type="text" id="created_at" name="created_at" class="form-control datetimepicker" value="<?php echo (!empty($edit_data->created_at) ? $edit_data->created_at : '' ); ?>"  required="">
                        </div>
                    </div>


                    <?php 
                    if (!empty($taxonomy_data)) 
                    {

                        foreach ($taxonomy_data as $taxonomy) 
                        {
                        $taxonomy_list_data = $this->db->where('content_type_key',$taxonomy->content_type_key)->where('taxonomy_status','1')->where('taxonomy_key',$taxonomy->taxonomy_key)->get('taxonomy_list')->result();

                            if (!empty($taxonomy_list_data)) 
                            {
                    ?>
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label"><?php echo (!empty($taxonomy->taxonomy_title_key) ? htmlspecialchars(mgv_display_label($taxonomy->taxonomy_title_key), ENT_QUOTES, 'UTF-8') : '' ); ?></label>
                                    <div class="col-sm-9">
                                    <?php 
                                    if (!empty($taxonomy_list_data)) 
                                    {
                                        foreach ($taxonomy_list_data as $taxonomy_data) 
                                        {
                                            $content_taxonomy_data = $this->db->where('content_id',$edit_data->id)->where('content_type_key',$taxonomy_data->content_type_key)->where('taxonomy_list_id',$taxonomy_data->id)->where('taxonomy_key',$taxonomy_data->taxonomy_key)->get('content_taxonomy')->row();                       

                                    ?>
                                                <div class="form-check form-check-inline">
                                                    <div class="pretty p-icon p-smooth">
                                                        <input type="checkbox" <?php echo (!empty($content_taxonomy_data) ? 'checked' : '' ); ?> name="taxonomy_data[<?php  echo $taxonomy_data->content_type_key; ?>][<?php echo $taxonomy_data->taxonomy_key; ?>][<?php echo $taxonomy_data->id; ?>]" id="taxonomy_data<?php echo (!empty($taxonomy_data->taxonomy_content) ? $taxonomy_data->taxonomy_content : '' ); ?>"  value="1"/>
                                                        <div class="state p-primary">
                                                            <i class="icon fa fa-check"></i>
                                                            <label for="taxonomy_data<?php echo (!empty($taxonomy_data->taxonomy_content) ? $taxonomy_data->taxonomy_content : '' ); ?>"><?php echo (!empty($taxonomy_data->taxonomy_content) ? $taxonomy_data->taxonomy_content : '' ); ?></label>
                                                        </div>
                                                    </div>
                                                </div>

                                    <?php 
                                        }
                                    } 
                                    ?>
                                    </div>
                                </div>
                    <?php
                            }
                        }
                    }
                    ?>

                    <div class="text-center">
                        <?php  $url = base_url(get_lang().'/cms/content/update_content_details/'.$m_subdomain.'/'.$edit_data->id); ?>
                        <button type="button" onclick="add_update_image_details('update_content_details','<?php echo $url  ?>')" class="btn btn-primary qm_submit_btn"><?php echo lang('qmcore_update'); ?></button>
                    </div>
                </form>
            <!-- </div> -->
          <!-- </div> -->
        </div>
      </div>
    </div>
<!--end - media library Modal -->



<script type="text/javascript">

function viewSecondMediaModel(image_type,site_id='') {
    /* image_type single and multiple*/
     $.ajax({
         url: "<?php echo base_url(); ?>cms/image/media_library_model/"+image_type+"/"+site_id,
         success: function(result) {
            $('#viewImageSecondModel').html(result);
            $('#viewImageSecondModel').modal('show');

         }
     });
  }

  function checkUniquePageSlug() {
    var slug =  $('#slug').val();
    if (/^[a-zA-Z0-9-_ ]*$/.test(slug) == false) {
        $(".qm_submit_btn").hide();
        $("#slug").css("border", "1px solid red");
        error_message('Your search string contains illegal characters.','izitoast', "");
    }
    else
    {

        $.ajax({
            url:'<?=base_url()?>cms/content/check_unique_content_slug<?php echo '/'.$edit_data->id; ?>',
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
                
            }
        
            }

        });
    }
}

$('#slug').on('input', function() {
    $(this).val($(this).val().replace(/[^a-z0-9-]/g, ''));
});
  
</script>
