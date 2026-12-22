<!--start - media library modal -->
<div class="modal-dialog modal-lg" >
    <div class="modal-content">
        <div class="modal-header">
            <h4><?php echo lang('cms_duplicate') ?></h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body col-lg-12 col-md-12 col-sm-12 col-xs-12 col-12">   
            <form id="add_duplicate_content_form" class="needs-validation" novalidate="">
                <div class="text-center"> 
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label"><?= lang('cms_content_field_title'); ?> <span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control" id="title" name="title" value="<?= (!empty($content_details->{$title_column}) ? $content_details->{$title_column}.'-Copy'  : ''); ?>" value="">
                        </div>
                    </div>

                    <?php 
                    if(strtolower($content_details->content_type_key) != 'footer' && strtolower($content_details->content_type_key) != 'header' && strtolower($content_details->content_type_key) != 'left_sidebar' && strtolower($content_details->content_type_key) != 'right_sidebar')
                    {
                    ?>
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label"><?= lang('cms_content_field_slug'); ?> <span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <?php $mgv_dup_editor = mgv_content_permalink_editor($content_details); ?>
                                    <span class="input-group-text"><?php echo htmlspecialchars($mgv_dup_editor['prefix']); ?></span>
                                </div>
                                <input type="text" name="slug" id="slug"  value="<?php echo (isset($content_details->slug) ? $content_details->slug.'-'.rand(1000,9999) : ''); ?>" class="form-control" >
                                <div class="input-group-append">
                                    <span class="input-group-text"><?php echo $url_suffix; ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php 
                    }
                    ?>
                    <?php  $url = base_url('cms/content/add_duplicate_content/'.$selected_language.'/'.$m_subdomain.'/'.$content_id); ?>
                    <?php
                      $duplicate_label = lang('qmcore_duplicate_action');
                      if ($duplicate_label === 'qmcore_duplicate_action' || $duplicate_label === '') {
                        $duplicate_label = 'Duplicate';
                      }
                    ?>
                    <button type="button" onclick="add_update_image_details('add_duplicate_content_form','<?php echo $url  ?>')" class="btn btn-primary qm_submit_btn"><?php echo $duplicate_label; ?></button>
                </div>
            </form>  
        </div>
    </div>
</div>
<?php 
if(strtolower($content_details->content_type_key) != 'footer' && strtolower($content_details->content_type_key) != 'header' && strtolower($content_details->content_type_key) != 'left_sidebar' && strtolower($content_details->content_type_key) != 'right_sidebar')
{
?>
<script type="text/javascript">

$('#slug').on('input', function() {
    var slug =  $('#slug').val();
    var slug = slug.toLowerCase();
    var slug = slug.replace(/([,.€~!@#$%^&*?()_+=`{}\[\]\|\\:;'<>])+/g, '');
    var slug = slug.trim();
    var slug = slug.replace(/\s+/g, '-').toLowerCase();
    var slug = slug.replace(/[^a-z0-9-]/g, '');
    var slug = slug.replace(/[-]+/g, '-');
    $('#slug').val(slug);
    checkUniquePageSlug()
});

function checkUniquePageSlug() {
    var slug =  $('#slug').val();
    if (/^[a-zA-Z0-9-_ ]*$/.test(slug) == false) 
    {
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
            }
        
            }

        });
    }
}
</script>
<?php 
}
?>
