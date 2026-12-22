<!--start - Components modal -->
<div class="modal-dialog modal-lg">
    <div class="modal-content">
        <div class="modal-header">
            <h4><?php echo lang('cms_gallery_field_title'); ?></h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body col-lg-12 col-md-12 col-sm-12 col-xs-12 col-12">
            <form id="edit_form_gallery" class="needs-validation" novalidate="">      
                <div class="form-group row ">
                    <label class="col-sm-3 col-form-label"><?php echo lang('cms_gallery_field_title') ?>*</label>
                    <div class="col-sm-9">
                        <input type="text" class="form-control" value="<?= (!empty($get_gallery->gallery_title) ? $get_gallery->gallery_title : '' ) ?>" name="gallery_title" required>
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-sm-3 col-form-label"><?php echo lang('cms_gallery_field_desc') ?></label>
                    <div class="col-sm-9">
                        <textarea type="text" class="form-control" name="gallery_description" id="gallery_description"><?= (!empty($get_gallery->gallery_description) ? $get_gallery->gallery_description : '' ) ?></textarea>
                    </div>
                </div>


                <div class="row p-2">

                <table class="table table-bordered table-responsive">
                    <thead>
                        <tr>
                            <th></th>
                            <th></th>
                            <th ><?php echo lang('cms_images_field_title') ?></th>
                            <th ><?php echo lang('cms_images_field_desc') ?></th>
                            <th ><?php  echo lang('cms_images_field_caption') ?></th> 
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    if (!empty($gallery_images_data)) 
                    { 
                        foreach ($gallery_images_data as $gallery_image_data) 
                        { 
                        ?>
                        <tr>
                            <td>
                                <div class="pretty p-icon p-smooth">
                                    <input type="checkbox" name="image_id[<?=$gallery_image_data->id ?>]" id="image_id<?=(!empty($gallery_image_data->id) ? $gallery_image_data->id : '' ) ?>" checked value="1">
                                    <div class="state p-primary">
                                        <i class="icon fa fa-check"></i>
                                        <label></label>
                                    </div>
                                </div>
                            </td>
                            <td>       
                                <img src="<?= (!empty($gallery_image_data->upload_path) ? getImageUrlByImageId($gallery_image_data->id,$site_folder)  : base_url().'assets/admin/global/img/no-image.jpg' ) ?>"  height="50">
                            </td>
                            <td>
                                <?=(!empty($gallery_image_data->title) ? $gallery_image_data->title : '' ) ?>
                            </td>
                            <td>
                                <?=(!empty($gallery_image_data->description) ? $gallery_image_data->description : '' ) ?>
                            </td>
                            <td>
                                <?=(!empty($gallery_image_data->caption) ? $gallery_image_data->caption : '' ) ?>
                            </td> 
                        </tr>
                        <?php

                        }
                    }
                        ?>
                    </tbody>
                </table>
                   
                           
                   
                </div>

                <div class="card-footer text-right">
                    <?php  $url = site_url('cms/gallery/edit_gallery/'.$m_subdomain.'/'.$get_gallery->id); ?>
                    <button type="button" onclick="add_update_image_details('edit_form_gallery','<?php echo $url  ?>')" class="btn btn-primary qm_submit_btn"><?php echo lang('qmcore_update'); ?></button>
                </div>
            </form>
        </div>
    </div>
</div>
