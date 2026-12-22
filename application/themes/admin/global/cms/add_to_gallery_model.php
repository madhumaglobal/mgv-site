<!--start - Components modal -->
<div class="modal-dialog modal-lg">
    <div class="modal-content">
        <div class="modal-header">
            <h4><?php echo lang('cms_img_select_gallery'); ?>
                <a data-toggle="tooltip" data-placement="top" title="" data-original-title="<?= lang('cms_gallery_add_to_gallery_button') ?>"  href="javascript:void(0)" onclick="addNewGallery()" class="btn-primary btn-sm add_new_gallery_btn"><i class="fa fa-plus"></i> &nbsp;<?php echo lang('cms_gallery_add_title') ?></a>  
            </h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body col-lg-12 col-md-12 col-sm-12 col-xs-12 col-12">
            <form id="add_form_new_gallery" class="needs-validation" novalidate="">
                    <div class="already_gallery">
                        <div class="form-group row">
                            <!-- <label class="col-sm-3 col-form-label"><?php echo lang('cms_field_gallery'); ?></label> -->
                            <div class="col-sm-12">
                                <input type="hidden" name="images_id" value="<?= $images_id ?>" >
                                <select class="form-control" name="gallery_id" id="gallery_id">
                                    <option value="0" selected> <?php echo lang('qmcore_dropdown_choose_text'); ?></option>
                                    <?php 
                                    if (!empty($gallery_list)) 
                                    {
                                        foreach ($gallery_list as $gallery) 
                                        {
                                    ?>
                                        <option value="<?= (!empty($gallery->id) ? $gallery->id : '' ); ?>"><?= (!empty($gallery->gallery_title) ? $gallery->gallery_title : '' ); ?></option>
                                    <?php 
                                        }
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                        <div class="card-footer text-right">
                            <?php  $url = site_url('cms/gallery/add_new_gallery_image/'.$m_subdomain); ?>
                            <button type="button" onclick="add_update_image_details('add_form_new_gallery','<?php echo $url  ?>')" class="btn btn-primary qm_submit_btn"><?php echo lang('qmcore_save_btn'); ?></button>
                        </div>
                    </div>

                    <div class="new_gallery hide">
                        <div class="form-group row ">
                            <label class="col-sm-3 col-form-label"><?php echo lang('cms_gallery_field_title') ?>*</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" name="gallery_title" required>
                            </div>
                        </div>


                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label"><?php echo lang('cms_gallery_field_desc') ?></label>
                            <div class="col-sm-9">
                                <input type="hidden" name="images_id" value="<?= $images_id ?>" >
                                <textarea type="text" class="form-control" name="gallery_description" id="gallery_description"></textarea>
                            </div>
                        </div>

                        <div class="card-footer text-right">
                            <?php  $url = site_url('cms/gallery/add_new_gallery/'.$m_subdomain); ?>
                            <button  type="button"onclick="cancelNewGallery()" class="btn btn-danger"> <?php echo lang('qmcore_cancel_action') ?></button>  
                            <button type="button" onclick="add_update_image_details('add_form_new_gallery','<?php echo $url  ?>')" class="btn btn-primary qm_submit_btn"><?php echo lang('qmcore_submit_btn'); ?></button>
                        </div>
                    </div>

                
            </form>
        </div>
    </div>
</div>

<script type="text/javascript">
    function addNewGallery() 
    {
        $(".already_gallery").hide();
        $(".new_gallery").show();
    } 
    
    function cancelNewGallery() 
    {
        $(".new_gallery").hide();
        $(".already_gallery").show();
    }   
</script>
