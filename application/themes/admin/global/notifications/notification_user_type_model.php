<div class="modal-dialog" role="document">
    <div class="modal-content">
        <div class="modal-header">
        <h5 class="modal-title" id="formModal"><?php echo lang('notifications_user_type_popup_title'); ?></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        </div>
        <div class="modal-body">
        <form  id="add_form_notification_user_type" class="needs-validation">
            <div class="form-group" >

                <label><?php echo lang('qmcore_select_domain_level'); ?></label>
                <select class="form-control form-control-sm"  multiple name="user_type_key[]" id="user_type_key" required>
                    <option value=""> <?php echo lang('qmcore_dropdown_choose_text'); ?></option>
                    <?php 
                        if (!empty($all_user_types)) 
                        {

                            foreach ($all_user_types as $all_user_type)
                            {
                               
                    ?>
                                <option value="<?php echo  $all_user_type->user_type_key; ?>"  <?php if (!empty($get_available_motification_user_types)) {
                                    foreach ($get_available_motification_user_types as $get_available_motification_user_type) {
                                            if ($get_available_motification_user_type->user_type_key == $all_user_type->user_type_key) {
                                               echo "selected";
                                            }
                                    }
                                } ?>> <?php echo  $all_user_type->user_type; ?> </option>
                    <?php 
                            }
                        }
                    ?>
                </select>
            </div>
            <div id="domain_field"></div>
            <?php  $url = site_url('notifications/notification/notification_user_type_add_update/'.$m_subdomain.'/'.$notification_id); ?>
            <div class="text-center">
                <button type="button" onclick="add_update_image_details('add_form_notification_user_type','<?php echo $url  ?>')" class="btn btn-primary m-t-15 waves-effect qm_submit_btn"><?php echo lang('qmcore_site_domain_integration_popup_submit_btn'); ?></button>
            </div>
        </form>
        </div>
    </div>
</div>     


     
