<!--start - redirect_url_details modal -->
<div class="modal-dialog modal-lg" >
    <div class="modal-content">
        <div class="modal-header">
            <h5><?php echo lang('cms_rm_add_new_url'); ?></h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body col-lg-12 col-md-12 col-sm-12 col-xs-12 col-12">
            <form id="add_redirect_url_form_details" class="needs-validation" novalidate="">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label"><?= lang('cms_rm_field_source_url'); ?></label>
                    <div class="col-sm-9">
                        <div class="form-group" >
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><?php echo base_url().(!empty($lang_code) ? $lang_code.'/' :  ''); ?></span>
                                </div>
                                <input type="text" name="source_url" id="source_url"  value="<?= $url; ?>" readonly class="form-control" >
                                <div class="input-group-append">
                                    <span class="input-group-text"><?php echo $url_suffix; ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-sm-3 col-form-label"><?php echo lang('cms_rm_field_destination_url'); ?></label>
                    <div class="col-sm-9">
                        <input type="text" id="destination_url" name="destination_url"  class="form-control" required="">
                    </div>
                </div>
                
                <div class="text-center">
                    <?php  $url = base_url(get_lang().'/qmcore/error_monitor/add_redirect_url_details/'.$id.'/'.$m_subdomain); ?>
                    <button type="button" onclick="add_update_image_details('add_redirect_url_form_details','<?php echo $url  ?>')" class="btn btn-primary qm_submit_btn"><?php echo lang('qmcore_update'); ?></button>
                </div>
            </form>
        </div>
    </div>
</div>
<!--end -redirect_url_details modal -->

