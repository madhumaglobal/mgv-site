<!--start - media library modal -->
    <div class="modal-dialog modal-lg"style="width: 1500px;" >
        <div class="modal-content">
            <div class="modal-header">
                <h4><?php echo lang('qmcore_copy_action').' Component '.(!empty($component_data->title) ? $component_data->title : ''); ?></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body col-lg-12 col-md-12 col-sm-12 col-xs-12 col-12">
                <form id="copy_component_form_details" class="needs-validation" novalidate="">
                    <input type="hidden" name="redirect_url"  value="<?php echo (!empty($redirect_url) ? $redirect_url : '' ); ?>" class="form-control">
                    <div class="form-group">
                        <label><?php echo lang('component_key'); ?></label>
                        <textarea type="text" class="form-control" name="component_key"><?php echo (!empty($component_data->component_key) ? $component_data->component_key : '' ); ?></textarea>
                    </div>

                    <div class="text-center">
                        <?php  $url = base_url('cms/content/copy_component_form_details/'.$component_data->id); ?>
                        <button type="button" onclick="add_update_image_details('copy_component_form_details','<?php echo $url  ?>')" class="btn btn-primary qm_submit_btn"><?php echo lang('qmcore_update'); ?></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<!--end - media library Modal -->
