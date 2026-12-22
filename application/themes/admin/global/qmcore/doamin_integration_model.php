<div class="modal-dialog" role="document">
    <div class="modal-content">
        <div class="modal-header">
        <h5 class="modal-title" id="formModal"><?php echo lang('qmcore_site_domain_integration_popup_title'); ?></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
        </div>
        <div class="modal-body">
            <p class="mb-4"><?php echo lang('qmcore_site_domain_integration_popup_desc') ?></p>
        <form  id="add_form_domain_site" class="needs-validation">
            <div class="form-group hide" >
                <label><?php echo lang('qmcore_site_domain_integration_popup_select_domain_level'); ?></label>
                <select class="form-control form-control-sm" onchange="get_domain_field(this.value);"  name="select_type" id="select_type" required>
                    <option value="" ><?php echo lang('qmcore_dropdown_choose_text') ?></option>
                    <option value="domain" selected> Domain </option>
                    <option value="sub_domain">Sub Domain</option>
                </select>
            </div>
            <div id="domain_field"></div>
            <?php  $url = site_url('qmcore/site/domain_site_integration/'.$site_id); ?>
            <div class="text-center">
                <button type="button" onclick="add_update_image_details('add_form_domain_site','<?php echo $url  ?>')" class="btn btn-primary m-t-15 waves-effect qm_submit_btn"><?php echo lang('qmcore_site_domain_integration_popup_submit_btn'); ?></button>
            </div>
        </form>
        </div>
    </div>
</div>     


<script>
    $( document ).ready(function() {
        get_domain_field('domain');
    });
    function get_domain_field(domain_type) {
        if(domain_type != ''){
            if(domain_type == 'domain'){
                domain_field = '';
                domain_field += '<div class="form-group"><label><?php echo lang('qmcore_site_domain_integration_popup_select_domain'); ?></label><select class="form-control form-control-sm"  name="domain" id="domain" required><option value="" ><?php echo lang("qmcore_dropdown_choose_text"); ?></option>';
                <?php foreach ($get_available_domains as $get_available_domain) { ?>
                    domain_field += '<option value="<?php echo (!empty($get_available_domain->domain) ? $get_available_domain->domain : '' ); ?>"><?php echo (!empty($get_available_domain->domain) ? $get_available_domain->domain : '' ); ?></option>';
                <?php } ?>
                domain_field += ' </select></div>';
                $('#domain_field').html(domain_field);
            }else{
                sub_domain_field = '';
                sub_domain_field += '<div class="form-group"><label><?php echo lang('qmcore_site_domain_integration_popup_enter_subdomain');?></label><div class="input-group"><input type="text" class="form-control" name="sub_domain" id="sub_domain" aria-label="Text input with dropdown button"><div class="input-group-append"><select class="custom-select" name="domain" id="domain"required >';
                

                <?php foreach ($all_domains as $all_domain) { ?>
                    sub_domain_field += '<option value="<?php echo (!empty($all_domain->domain) ? $all_domain->domain : '' ); ?>"><?php echo (!empty($all_domain->domain) ? $all_domain->domain : '' ); ?></option>';
                <?php } ?>



                sub_domain_field += '</select></div></div></div>';
                $('#domain_field').html(sub_domain_field);
            }
        }else{
            $('#domain_field').html('');
        }
    }
</script>
     
