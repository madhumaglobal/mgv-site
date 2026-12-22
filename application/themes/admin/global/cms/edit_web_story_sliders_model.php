<link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/global/bundles/codemirror/theme/lucario.css">
<!--start - media library modal -->
<div class="modal-dialog modal-xl" >
    <div class="modal-content">
        <div class="modal-header">
            <h4><?php echo lang('cms_ws_edit_slide') ?></h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body col-lg-12 col-md-12 col-sm-12 col-xs-12 col-12">   
            <form id="edit_web_story_slide_form" class="needs-validation" novalidate="">
                <div class="text-center"> 
                    

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label"><?php echo lang('cms_ws_title'); ?> <span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control"  id="title" value="<?= (!empty($web_story_slide_details->title) ? $web_story_slide_details->title : '' ) ?>"  name="title" value="">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label"><?php echo lang('cms_ws_slide_ord'); ?></label>
                        <div class="col-sm-9">
                            <input type="number" class="form-control"  id="slide_order"  value="<?= (!empty($web_story_slide_details->slide_order) ? $web_story_slide_details->slide_order : '' ) ?>"  name="slide_order" value="">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label"><?php echo lang('cms_ws_desc'); ?></label>
                        <div class="col-sm-9">
                            <textarea class="tinymce-editor form-control"name="description"><?= (!empty($web_story_slide_details->description) ? $web_story_slide_details->description : '' ) ?></textarea>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label"><?php echo lang('cms_ws_image'); ?></label>
                        <div class="col-sm-9">
                            <input type="hidden" name="image_id" id="web_story_slide" value="<?= (!empty($web_story_slide_details->ws_image) ? $web_story_slide_details->ws_image : '' ) ?>" class="form-control">
                            <a href="javascript:void(0)"  class="btn btn-icon icon-left btn-primary" onclick="viewSecondMediaModel('web_story_slide','<?= $site_details->id ?>');"><i class="fas fa-file-alt"></i><?php echo lang('qmcore_choose_img'); ?></a>
                        </div>
                    </div>
                           
                    <div class="form-group row mb-4">
                        <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3"></label>
                        <div class="col-sm-12 col-md-7" id='preview_web_story_slide'>
                        <div id="aniimated-thumbnials" class="list-unstyled row clearfix">
                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <img src="<?php echo (!empty($web_story_slide_details->ws_image) ? getImageUrlByImageId($web_story_slide_details->ws_image,get_site_folder()) : base_url().'assets/admin/global/img/no-image.jpg') ; ?>" width="200">
                            </div>
                        </div>
                        </div>
                    </div>

                    <?php /*
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label"><?php echo lang('cms_content_field_is_wb_font_size_title'); ?></label>
                        <div class="col-sm-9">
                            <div class="form-group">
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                <span class="input-group-text">font-size:</span>
                                </div>
                                <input type="number" id="font_size_title" name="font_size_title" class="form-control" value="<?= (!empty($web_story_slide_details->font_size_title) ? $web_story_slide_details->font_size_title : '' ) ?>" required="">
                                <div class="input-group-append">
                                <span class="input-group-text">px;</span>
                                </div>
                            </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label"><?php echo lang('cms_content_field_is_wb_font_size_desc'); ?></label>
                        <div class="col-sm-9">
                            <div class="form-group">
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                <span class="input-group-text">font-size:</span>
                                </div>
                                <input type="number" id="font_size_desc" name="font_size_desc" class="form-control"  value="<?= (!empty($web_story_slide_details->font_size_desc) ? $web_story_slide_details->font_size_desc : '' ) ?>" required="">
                                <div class="input-group-append">
                                <span class="input-group-text">px;</span>
                                </div>
                            </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label"><?php echo lang('cms_content_field_is_wb_bg_title'); ?></label>
                        <div class="col-sm-9">
                        <div class="input-group colorpickerinput">
                            <input type="text" id="bg_title" name="bg_title" class="form-control" value="<?= (!empty($web_story_slide_details->bg_title) ? $web_story_slide_details->bg_title : '' ) ?>" required="">
                            <div class="input-group-append">
                            <div class="input-group-text">
                                <i class="fas fa-fill-drip"></i>
                            </div>
                            </div>
                        </div>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label"><?php echo lang('cms_content_field_is_wb_bg_desc'); ?></label>
                        <div class="col-sm-9">
                        <div class="input-group colorpickerinput">
                            <input type="text" id="bg_desc" name="bg_desc" class="form-control" value="<?= (!empty($web_story_slide_details->bg_desc) ? $web_story_slide_details->bg_desc : '' ) ?>" required="">
                            <div class="input-group-append">
                            <div class="input-group-text">
                                <i class="fas fa-fill-drip"></i>
                            </div>
                            </div>
                        </div>
                        </div>
                    </div>
                      
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label"><?php echo lang('cms_content_field_is_wb_color_title'); ?></label>
                        <div class="col-sm-9">
                        <div class="input-group colorpickerinput">
                            <input type="text" id="color_title" name="color_title" class="form-control" value="<?= (!empty($web_story_slide_details->color_title) ? $web_story_slide_details->color_title : '' ) ?>" required="">
                            <div class="input-group-append">
                            <div class="input-group-text">
                                <i class="fas fa-fill-drip"></i>
                            </div>
                            </div>
                        </div>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label"><?php echo lang('cms_content_field_is_wb_color_desc'); ?></label>
                        <div class="col-sm-9">
                        <div class="input-group colorpickerinput">
                            <input type="text" id="color_desc" name="color_desc" class="form-control" value="<?= (!empty($web_story_slide_details->color_desc) ? $web_story_slide_details->color_desc : '' ) ?>" required="">
                            <div class="input-group-append">
                            <div class="input-group-text">
                                <i class="fas fa-fill-drip"></i>
                            </div>
                            </div>
                        </div>
                        </div>
                    </div>

                   */ ?>
                    
                    <?php  $url = base_url('cms/content/edit_web_story_slide/'.$m_subdomain.'/'.$content_id.'/'.$web_story_slide_id); ?>
                    <button type="button" onclick="add_update_image_details('edit_web_story_slide_form','<?php echo $url  ?>')" class="btn btn-primary qm_submit_btn"><?php echo lang('qmcore_update'); ?></button>
                </div>
            </form>  
        </div>
    </div>
</div>

<script type="text/javascript">
function viewSecondMediaModel(field_id,site_id) {
    /* image_type single and multiple*/
     $.ajax({
         url: "<?php echo base_url(); ?>cms/image/media_page_library_model/single/"+site_id+"/"+field_id,
         success: function(result) {
            $('#viewImageSecondModel').html(result);
            $('#viewImageSecondModel').modal('show');
         }
     });
  }

</script>
