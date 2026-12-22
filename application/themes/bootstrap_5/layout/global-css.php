<?php
if (!empty($get_color_scheme_data)) 
{
	$style_file_links = '';
?>
<style type="text/css">
			:root{
<?php
	foreach ($get_color_scheme_data as $get_color_scheme) 
	{

?>
		
		--background-color-0<?php echo (!empty($get_color_scheme->color_scheme_no) ? $get_color_scheme->color_scheme_no : '0' ); ?>-qm: <?php echo (!empty($get_color_scheme->background_color) ? $get_color_scheme->background_color : '#0f1f2e' ); ?>;

		--background-color-0<?php echo (!empty($get_color_scheme->color_scheme_no) ? $get_color_scheme->color_scheme_no : '0' ); ?>-qm-2: <?php echo (!empty($get_color_scheme->background_color_two) ? $get_color_scheme->background_color_two : '#0f1f2e' ); ?>;

		--background-color-0<?php echo (!empty($get_color_scheme->color_scheme_no) ? $get_color_scheme->color_scheme_no : '0' ); ?>-qm-3: <?php echo (!empty($get_color_scheme->background_color_three) ? $get_color_scheme->background_color_three : '#0f1f2e' ); ?>;

		--background-gradient-color-0<?php echo (!empty($get_color_scheme->color_scheme_no) ? $get_color_scheme->color_scheme_no : '0' ); ?>-qm: <?php echo (!empty($get_color_scheme->background_gradient_color) ? $get_color_scheme->background_gradient_color : '#0f1f2e' ); ?>;

		--text-color-0<?php echo (!empty($get_color_scheme->color_scheme_no) ? $get_color_scheme->color_scheme_no : '0' ); ?>-qm: <?php echo (!empty($get_color_scheme->text_color) ? $get_color_scheme->text_color : '#f2d448' ); ?>;

		--text-color-0<?php echo (!empty($get_color_scheme->color_scheme_no) ? $get_color_scheme->color_scheme_no : '0' ); ?>-qm-2: <?php echo (!empty($get_color_scheme->text_color_two) ? $get_color_scheme->text_color_two : '#f2d448' ); ?>;

		--text-color-0<?php echo (!empty($get_color_scheme->color_scheme_no) ? $get_color_scheme->color_scheme_no : '0' ); ?>-qm-3: <?php echo (!empty($get_color_scheme->text_color_three) ? $get_color_scheme->text_color_three : '#f2d448' ); ?>;

		--solid-button-background-color-0<?php echo (!empty($get_color_scheme->color_scheme_no) ? $get_color_scheme->color_scheme_no : '0' ); ?>-qm: <?php echo (!empty($get_color_scheme->solid_button_background_color) ? $get_color_scheme->solid_button_background_color : '#214A82' ); ?>;

		--solid-button-label-color-0<?php echo (!empty($get_color_scheme->color_scheme_no) ? $get_color_scheme->color_scheme_no : '0' ); ?>-qm: <?php echo (!empty($get_color_scheme->solid_button_label_color) ? $get_color_scheme->solid_button_label_color : '#214A82' ); ?>;

		--outline-button-color-0<?php echo (!empty($get_color_scheme->color_scheme_no) ? $get_color_scheme->color_scheme_no : '0' ); ?>-qm: <?php echo (!empty($get_color_scheme->outline_button_color) ? $get_color_scheme->outline_button_color : '#214A82' ); ?>;

		--solid-button-background-color-0<?php echo (!empty($get_color_scheme->color_scheme_no) ? $get_color_scheme->color_scheme_no : '0' ); ?>-qm-2: <?php echo (!empty($get_color_scheme->solid_button_background_color_two) ? $get_color_scheme->solid_button_background_color_two : '#214A82' ); ?>;

		--solid-button-label-color-0<?php echo (!empty($get_color_scheme->color_scheme_no) ? $get_color_scheme->color_scheme_no : '0' ); ?>-qm-2: <?php echo (!empty($get_color_scheme->solid_button_label_color_two) ? $get_color_scheme->solid_button_label_color_two : '#214A82' ); ?>;

		--outline-button-color-0<?php echo (!empty($get_color_scheme->color_scheme_no) ? $get_color_scheme->color_scheme_no : '0' ); ?>-qm-2: <?php echo (!empty($get_color_scheme->outline_button_color_two) ? $get_color_scheme->outline_button_color_two : '#214A82' ); ?>;

		--solid-button-background-color-0<?php echo (!empty($get_color_scheme->color_scheme_no) ? $get_color_scheme->color_scheme_no : '0' ); ?>-qm-3: <?php echo (!empty($get_color_scheme->solid_button_background_color_three) ? $get_color_scheme->solid_button_background_color_three : '#214A82' ); ?>;

		--solid-button-label-color-0<?php echo (!empty($get_color_scheme->color_scheme_no) ? $get_color_scheme->color_scheme_no : '0' ); ?>-qm-3: <?php echo (!empty($get_color_scheme->solid_button_label_color_three) ? $get_color_scheme->solid_button_label_color_three : '#214A82' ); ?>;

		--outline-button-color-0<?php echo (!empty($get_color_scheme->color_scheme_no) ? $get_color_scheme->color_scheme_no : '0' ); ?>-qm-3: <?php echo (!empty($get_color_scheme->outline_button_color_three) ? $get_color_scheme->outline_button_color_three : '#214A82' ); ?>;

		--shadow-color-0<?php echo (!empty($get_color_scheme->color_scheme_no) ? $get_color_scheme->color_scheme_no : '0' ); ?>-qm: <?php echo (!empty($get_color_scheme->shadow_color) ? $get_color_scheme->shadow_color : '#214A82' ); ?>;

		--active-bg-color-0<?php echo (!empty($get_color_scheme->color_scheme_no) ? $get_color_scheme->color_scheme_no : '0' ); ?>-qm: <?php echo (!empty($get_color_scheme->active_bg_color) ? $get_color_scheme->active_bg_color : '#214A82' ); ?>;

		--active-bg-color-0<?php echo (!empty($get_color_scheme->color_scheme_no) ? $get_color_scheme->color_scheme_no : '0' ); ?>-qm-2: <?php echo (!empty($get_color_scheme->active_bg_color_two) ? $get_color_scheme->active_bg_color_two : '#214A82' ); ?>;

		--active-color-0<?php echo (!empty($get_color_scheme->color_scheme_no) ? $get_color_scheme->color_scheme_no : '0' ); ?>-qm: <?php echo (!empty($get_color_scheme->active_color) ? $get_color_scheme->active_color : '#214A82' ); ?>;

		--active-color-0<?php echo (!empty($get_color_scheme->color_scheme_no) ? $get_color_scheme->color_scheme_no : '0' ); ?>-qm-2: <?php echo (!empty($get_color_scheme->active_color_two) ? $get_color_scheme->active_color_two : '#214A82' ); ?>;
<?php
	$style_file_links .= '<link rel="stylesheet" type="text/css" href="'.base_url().'assets/color-schemes/0'.$get_color_scheme->color_scheme_no.'-qm-style.css">';

	}
?>
				}
		</style>
		
<?php
	if(!empty($combine_css_file_url) && !file_exists($combine_css_file_url))
	{ 
		echo $style_file_links;
	}
}
?>
