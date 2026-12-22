<?php
$copyright_text = '';
if (!empty($content_component_setup['FOOTER_COPYWRITE_NOTICE_TEXT']->component_setup_value)) {
    $decoded = json_decode($content_component_setup['FOOTER_COPYWRITE_NOTICE_TEXT']->component_setup_value, true);
    $copyright_text = is_string($decoded) ? $decoded : $content_component_setup['FOOTER_COPYWRITE_NOTICE_TEXT']->component_setup_value;
}
echo (!empty($content_component->footer_start_class) ? '<'.$content_component->footer_start_class : '');
echo (!empty($content_component->main_row_start) ? '<'.$content_component->main_row_start : '');
echo (!empty($content_component->main_col_start) ? '<'.$content_component->main_col_start : '');
echo (!empty($content_component->row_start) ? '<'.$content_component->row_start : '');
echo (!empty($content_component->col_class) ? '<div class="'.$content_component->col_class.'">' : '');
?>
<div class="container py-3">
    <div class="d-flex flex-column flex-sm-row align-items-center justify-content-between gap-2 small">
        <p class="mb-0"><?php echo !empty($copyright_text) ? $copyright_text : '&copy; '.date('Y').' MGV Site. All rights reserved.'; ?></p>
        <p class="mb-0">Build with <a href="<?php echo base_url(); ?>">MGV Site</a></p>
    </div>
</div>
<?php
echo (!empty($content_component->col_class) ? '</div>' : '');
echo (!empty($content_component->row_end) ? '<'.$content_component->row_end : '');
echo (!empty($content_component->main_col_end) ? '<'.$content_component->main_col_end : '');
echo (!empty($content_component->main_row_end) ? '<'.$content_component->main_row_end : '');
echo (!empty($content_component->footer_end_class) ? '<'.$content_component->footer_end_class : '');
?>
