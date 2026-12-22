<!--start - Row modal -->
<div class="modal-dialog modal-lg mgv-row-dialog">
    <div class="modal-content">
        <div class="modal-header">
            <div>
                <h4><?php echo lang('cms_content_edit_row'); ?></h4>
                <p class="mgv-row-modal-lead"><?php echo lang('cms_content_row_no_of_columns'); ?> · <?php echo lang('cms_content_row_structure'); ?></p>
            </div>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            <form id="add_form_content_row" class="needs-validation" novalidate="">
                <input type="hidden" id="site_id" name="site_id" value="<?= $site_details->id ?>"  class="form-control" required="">
                <input type="hidden" id="m_sub_domain" name="m_sub_domain" value="<?= $m_subdomain ?>"  class="form-control" required="">
                <input type="hidden" id="redirect_url" name="redirect_url" value="<?= $redirect_url ?>"  class="form-control" required="">
                <input type="hidden" id="component_position" name="component_position" value="<?= $component_position ?>"   class="form-control" required="">
                <input type="hidden" id="content_id" name="content_id" value="<?= $content_id ?>"   class="form-control" required="">
                <?php $mgv_edit_columns = !empty($content_row_data->no_of_columns) ? (string) $content_row_data->no_of_columns : '1'; ?>

                <div class="form-group">
                    <label for="no_of_columns"><?php echo lang('cms_content_row_no_of_columns'); ?> <span class="text-danger">*</span></label>
                    <select class="form-control mgv-col-count-select" name="no_of_columns" onchange="no_of_columns_field(this.value)" id="no_of_columns" tabindex="-1" aria-hidden="true">
                        <option value="1" <?= ($mgv_edit_columns === '1' ? 'selected' : ''); ?>><?= lang('1'); ?></option>
                        <option value="2" <?= ($mgv_edit_columns === '2' ? 'selected' : ''); ?>><?= lang('2'); ?></option>
                        <option value="3" <?= ($mgv_edit_columns === '3' ? 'selected' : ''); ?>><?= lang('3'); ?></option>
                        <option value="4" <?= ($mgv_edit_columns === '4' ? 'selected' : ''); ?>><?= lang('4'); ?></option>
                        <option value="6" <?= ($mgv_edit_columns === '6' ? 'selected' : ''); ?>><?= lang('6'); ?></option>
                    </select>
                    <div class="mgv-col-count" role="group" aria-label="<?php echo htmlspecialchars(lang('cms_content_row_no_of_columns')); ?>">
                        <button type="button" class="mgv-col-count-btn<?= ($mgv_edit_columns === '1' ? ' is-active' : ''); ?>" data-cols="1">
                            <span class="mgv-col-count-preview" aria-hidden="true"><i></i></span>
                            <span>1</span>
                        </button>
                        <button type="button" class="mgv-col-count-btn<?= ($mgv_edit_columns === '2' ? ' is-active' : ''); ?>" data-cols="2">
                            <span class="mgv-col-count-preview" aria-hidden="true"><i></i><i></i></span>
                            <span>2</span>
                        </button>
                        <button type="button" class="mgv-col-count-btn<?= ($mgv_edit_columns === '3' ? ' is-active' : ''); ?>" data-cols="3">
                            <span class="mgv-col-count-preview" aria-hidden="true"><i></i><i></i><i></i></span>
                            <span>3</span>
                        </button>
                        <button type="button" class="mgv-col-count-btn<?= ($mgv_edit_columns === '4' ? ' is-active' : ''); ?>" data-cols="4">
                            <span class="mgv-col-count-preview" aria-hidden="true"><i></i><i></i><i></i><i></i></span>
                            <span>4</span>
                        </button>
                        <button type="button" class="mgv-col-count-btn<?= ($mgv_edit_columns === '6' ? ' is-active' : ''); ?>" data-cols="6">
                            <span class="mgv-col-count-preview" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i><i></i></span>
                            <span>6</span>
                        </button>
                    </div>
                </div>
                <div id="col_row_structure"></div>
                <div class="mgv-row-modal-footer">
                <?php  $url = site_url('cms/content/edit_content_row/'.$content_row_id); ?>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal"><?php echo lang('qmcore_cancel_action'); ?></button>
                    <button type="button" onclick="add_update_image_details('add_form_content_row','<?php echo $url  ?>')" class="btn btn-primary qm_submit_btn"><?php echo lang('qmcore_submit_btn'); ?></button>
                </div>
            </form>
        </div>
        
    </div>
</div>
<!--end - Row Modal -->

<script type="text/javascript">   

$( document ).ready(function() {
    var no_of_columns = $('#no_of_columns').val();
    no_of_columns_field(no_of_columns);
}); 

$(document).off('click.mgvColCount').on('click.mgvColCount', '.mgv-row-dialog .mgv-col-count-btn', function() {
    var cols = $(this).data('cols');
    $('#no_of_columns').val(String(cols));
    $('.mgv-row-dialog .mgv-col-count-btn').removeClass('is-active');
    $(this).addClass('is-active');
    no_of_columns_field(cols);
});

$(document).off('change.mgvRowStructure').on('change.mgvRowStructure', '.mgv-row-dialog input[name="row_structure_id"]', function() {
    $('.mgv-row-dialog .mgv-row-structure-card').removeClass('is-selected');
    $(this).closest('.mgv-row-structure-card').addClass('is-selected');
});

 function no_of_columns_field(no_of_columns)
 {
    $.ajax({
        url: "<?php echo base_url(); ?>cms/content/get_row_structure/"+no_of_columns,
        type: 'POST',
        data: {row_structure_id : '<?= (!empty($content_row_data->content_row_structure_id) ? $content_row_data->content_row_structure_id : 0 ); ?>'},
        success: function(result) {
        $('#col_row_structure').html('');
        $('#col_row_structure').html(result);
        }
    });
 }
</script>
