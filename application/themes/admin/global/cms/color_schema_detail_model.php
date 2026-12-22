<!--start - color schema library modal -->
<div class="modal-dialog modal-lg mgv-color-dialog">
    <div class="modal-content">
        <div class="modal-header">
            <div>
                <h4><?php echo lang('cms_content_color_scheme_popup_title'); ?></h4>
                <p class="mgv-row-modal-lead"><?php echo htmlspecialchars(lang($content_component_data->component_title_key)); ?> · <?php echo lang('cms_content_color_scheme_popup_desc'); ?></p>
            </div>
            <div class="mgv-color-header-actions">
                <a target="_blank" href="<?= site_url('qm/site/'.$m_subdomain.'/setting/color-scheme'); ?>" class="btn btn-secondary btn-sm"><?php echo lang('cms_content_manage_schemes'); ?></a>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        </div>
        <div class="modal-body">
            <?php if (!empty($color_schema_data)) { ?>
            <div class="mgv-scheme-list">
                <?php foreach ($color_schema_data as $color_schema_item) {
                    $is_selected = (!empty($content_component_data->color_scheme_id) && ($content_component_data->color_scheme_id == $color_schema_item->id));
                    $count_content_components = $this->db->where('color_scheme_id', $color_schema_item->id)->get('content_components')->num_rows();
                    $swatches = array(
                        array($color_schema_item->background_color, lang('qmcore_color_schemes_bg_color')),
                        array($color_schema_item->background_gradient_color, lang('qmcore_color_schemes_bg_gradient_color')),
                        array($color_schema_item->text_color, lang('qmcore_color_schemes_text_color')),
                        array($color_schema_item->solid_button_background_color, lang('qmcore_color_schemes_solid_btn_bg_color')),
                        array($color_schema_item->solid_button_label_color, lang('qmcore_color_schemes_solid_btn_label_color')),
                        array($color_schema_item->outline_button_color, lang('qmcore_color_schemes_outline_btn_color')),
                        array($color_schema_item->shadow_color, lang('qmcore_color_schemes_shadow_color')),
                        array($color_schema_item->active_color, lang('qmcore_color_schemes_active_color')),
                        array($color_schema_item->active_bg_color, lang('qmcore_color_schemes_active_bg_color')),
                    );
                ?>
                <div class="mgv-scheme-card<?= $is_selected ? ' is-selected' : ''; ?>">
                    <label class="mgv-scheme-select" for="color_schema_<?php echo $color_schema_item->id; ?>">
                        <input type="checkbox" id="color_schema_<?php echo $color_schema_item->id; ?>" name="color_schema" onclick="CheckedColorSchema('<?php echo $color_schema_item->id; ?>');" <?php echo ($is_selected ? 'checked' : ''); ?> value="<?php echo $content_component_data->id; ?>"/>
                        <span class="mgv-scheme-check" aria-hidden="true"></span>
                        <span class="mgv-scheme-preview" style="background-color: <?php echo htmlspecialchars($color_schema_item->background_color); ?>; color: <?php echo htmlspecialchars($color_schema_item->text_color); ?>">Aa</span>
                        <span class="mgv-scheme-meta">
                            <strong><?php echo htmlspecialchars(!empty($color_schema_item->scheme_name) ? $color_schema_item->scheme_name : ''); ?></strong>
                            <em><?php echo (int) $count_content_components; ?> <?php echo lang('cms_content_scheme_components'); ?></em>
                        </span>
                        <span class="mgv-scheme-palette">
                            <?php foreach ($swatches as $swatch) { ?>
                            <i class="color-scheme-box-sm" style="background-color: <?php echo htmlspecialchars($swatch[0]); ?>" data-toggle="tooltip" data-placement="top" data-original-title="<?php echo htmlspecialchars($swatch[1]); ?>"></i>
                            <?php } ?>
                        </span>
                    </label>
                    <a target="_blank" href="<?php echo site_url('qm/site/'.$m_subdomain.'/qmcore/color-scheme/edit/'.$color_schema_item->id);?>" class="btn btn-secondary btn-sm"><?php echo lang('qmcore_edit_action'); ?></a>
                </div>
                <?php } ?>
            </div>
            <?php } ?>
        </div>
    </div>
</div>

<script type="text/javascript">
    function CheckedColorSchema(color_schema_id) {
        var content_component_id =  $('#color_schema_'+color_schema_id).val();
        $('input[name="color_schema"]').on('change', function() {
            $('input[name="color_schema"]').not(this).prop('checked', false);
        });

        isChecked = $("#color_schema_"+color_schema_id).is(":checked");
        if (isChecked) 
        {
            color_schema_checked = 1;
        }
        else
        {
            color_schema_checked = 0;
        }
        $('.mgv-scheme-card').removeClass('is-selected');
        if (isChecked) {
            $('#color_schema_'+color_schema_id).closest('.mgv-scheme-card').addClass('is-selected');
        }
        $.ajax({
            url:'<?=base_url()?>cms/content/update_color_schema/'+content_component_id+'/'+color_schema_id,
            method:'post',
            data : {'color_schema_checked' : color_schema_checked},
            dataType:'json',
            success:function(data){
            if (data.status == 400)
            {
                error_message(data.msg, data.msg_type, "");
            }
            if (data.status == 200)
            {
                
                success_message(data.msg, data.msg_type);
                
            }
        
            }

        }); 
    }
</script>
