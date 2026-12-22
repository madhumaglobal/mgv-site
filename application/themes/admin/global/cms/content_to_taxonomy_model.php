<div class="modal-dialog model-lg" role="document">
    <div class="modal-content">
        <div class="modal-header">
        <h5 class="modal-title" id="formModal"><?php echo lang($taxonomy_list_data->taxonomy_content) ?></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        </div>
        <div class="modal-body">
            <form  id="add_form_content_taxonomy" class="needs-validation">
                <input type="hidden" name="taxonomy_key" value="<?= $taxonomy_key; ?>">
                <input type="hidden" name="content_type_key" value="<?= $content_type_key; ?>">
                <input type="hidden" name="taxonomy_list_id" value="<?= $taxonomy_list_id; ?>">
                <?php 
                if (!empty($contents_data)) 
                {
                    foreach ($contents_data as $content_data) 
                    {

                    $content_taxonomy = $this->content_model->getContentTaxonomySingle($content_data->id,$taxonomy_list_id);

                    ?>
                    <div class="form-group row">
                        <div class="col-sm-1">
                            <div class="pretty p-icon p-smooth">
                                <input type="checkbox" name="content_id[<?= $content_data->id ?>]"  <?= (!empty($content_taxonomy) ? 'checked' : '' ) ?> value="1"/>
                                <div class="state p-primary">
                                    <i class="icon fa fa-check"></i>
                                    <label></label>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-11"><p><?php echo lang($content_data->{$title_column}); ?></p></div>
                    </div>
                    <?php 
                    }
                }
                ?>

                <div class="text-center">
                    <?php  $url = site_url('cms/content/submit_content_taxonomy'); ?>
                    <button type="button" onclick="add_update_image_details('add_form_content_taxonomy','<?php echo $url  ?>')" class="btn btn-primary m-t-15 waves-effect qm_submit_btn"><?php echo lang('qmcore_update'); ?></button>
                </div>
            </form>
        </div>
    </div>
</div>     
