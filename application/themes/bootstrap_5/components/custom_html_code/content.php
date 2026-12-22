<?php 
if (!empty($content_component_setup['CONTENT_CUSTOM_HTML_CODE']->component_setup_value)) 
{
?>
<section id="<?= strtolower($content_component->component_key) ?>_<?= $content_component->id ?>">
<?php
	$basic_header_html_code = json_decode($content_component_setup['CONTENT_CUSTOM_HTML_CODE']->component_setup_value,true);
	echo (!empty($content_component->main_row_start) ? '<'.$content_component->main_row_start : '' );
	echo (!empty($content_component->main_col_start) ? '<'.$content_component->main_col_start : '' );
	echo (!empty($content_component->row_start) ? '<'.$content_component->row_start : '' );
	echo (!empty($content_component->col_class) ? '<div class="'.$content_component->col_class.'">' : '' );
	echo (!empty($basic_header_html_code) ? (function_exists('mgv_replace_contact_form_shortcodes') ? mgv_replace_contact_form_shortcodes($basic_header_html_code) : $basic_header_html_code) : '' );
	echo (!empty($content_component->col_class) ? '</div>' : '' );
	echo (!empty($content_component->row_end) ? '<'.$content_component->row_end : '' );
	echo (!empty($content_component->main_col_end) ? '<'.$content_component->main_col_end : '' );
	echo (!empty($content_component->main_row_end) ? '<'.$content_component->main_row_end : '' );
?>
</section>
<?php 
}
?>