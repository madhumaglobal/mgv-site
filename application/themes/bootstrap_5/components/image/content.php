<?php
if (!empty($content_component_setup['IMAGE_CONTENT']->component_setup_value)) 
{	
		$color_scheme_number = !empty($component_colors->color_scheme_no) ? $component_colors->color_scheme_no : '';
		echo (!empty($content_component->main_row_start) ? '<'.$content_component->main_row_start : '' );
		echo (!empty($content_component->main_col_start) ? '<'.$content_component->main_col_start : '' );
		echo (!empty($content_component->row_start) ? '<'.$content_component->row_start : '' );
		echo (!empty($content_component->col_class) ? '<div class="'.$content_component->col_class.'">' : '' );

		$image_component_setup = json_decode($content_component_setup['IMAGE_CONTENT']->component_setup_value,true);

 	?>
		<section id="<?= strtolower($content_component->component_key) ?>_<?= $content_component->id ?>" class="album py-4 <?= strtolower($content_component->component_key) ?> bg-0<?php echo $color_scheme_number ?>-qm bg-gradient-0<?php echo $color_scheme_number ?>-qm text-0<?php echo $color_scheme_number ?>-qm">
			<div class="container">
				<?php if(!empty($image_component_setup['image_data']['upload_path'])) { ?>
					<a href="<?php echo  getImageUrlByImageUrl($image_component_setup['image_data']['upload_path'],$site_folder); ?>">
						<img src="<?php echo  getImageUrlByImageUrl($image_component_setup['image_data']['upload_path'],$site_folder); ?>" class="img-fluid img-thumbnail-bg-border-0<?php echo $color_scheme_number ?>-qm" alt="<?php echo (!empty($component_setup_image_with_text_image['image_data']['upload_path']) ? getImageUrlByImageUrl($image_component_setup['image_data']['image_name'],$site_folder) : ''); ?>">
					</a>
				<?php } ?>
			</div>
		</section>
	<?php
		echo (!empty($content_component->col_class) ? '</div>' : '' );
		echo (!empty($content_component->row_end) ? '<'.$content_component->row_end : '' ); 
		echo (!empty($content_component->main_col_end) ? '<'.$content_component->main_col_end : '' );
		echo (!empty($content_component->main_row_end) ? '<'.$content_component->main_row_end : '' );
}
?>
