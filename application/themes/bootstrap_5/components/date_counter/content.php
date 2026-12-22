<?php 
if(!empty($content_component_setup['DATE_COUNTER_DATE']->component_setup_value)) 
{ 

	echo (!empty($content_component->main_row_start) ? '<'.$content_component->main_row_start : '' );
	echo (!empty($content_component->main_col_start) ? '<'.$content_component->main_col_start : '' );
    echo (!empty($content_component->row_start) ? '<'.$content_component->row_start : '' );
    echo (!empty($content_component->col_class) ? '<div class="'.$content_component->col_class.'">' : '' );
?>
<?php $color_scheme_number = !empty($component_colors->color_scheme_no) ? $component_colors->color_scheme_no : ''; ?>
<section id="<?= strtolower($content_component->component_key) ?>_<?= $content_component->id ?>" class="row <?= strtolower($content_component->component_key) ?> text-center bg-0<?php echo $color_scheme_number ?>-qm bg-gradient-0<?php echo $color_scheme_number ?>-qm text-0<?php echo $color_scheme_number ?>-qm">
	<div class="row py-lg-5">
		<div class="col-lg-8 col-md-8 mx-auto p-4">
			<?php if(!empty($content_component_setup['DATE_COUNTER_LOGO'])) { ?>
				<?php $date_counter_logo = json_decode($content_component_setup['DATE_COUNTER_LOGO']->component_setup_value,true);
				if(!empty($date_counter_logo)) {
				?>
				<img src="<?php echo (!empty($date_counter_logo['image_data']['upload_path']) ?  getImageUrlByImageUrl($date_counter_logo['image_data']['upload_path'],$site_folder) : ''); ?>" alt="<?php echo (!empty($date_counter_logo['image_data']['image_name']) ? $date_counter_logo['image_data']['image_name'] : '' );?>" class="img-thumbnail-bg-border-0<?php echo $color_scheme_number ?>-qm">
			<?php } } ?>
			<?php if(!empty($content_component_setup['DATE_COUNTER_TITLE'])) { ?>
				<?= (!empty($content_component_setup['DATE_COUNTER_TITLE']->title_heading_type) ? '<h'.json_decode($content_component_setup['DATE_COUNTER_TITLE']->title_heading_type).' class="fw-light mt-4">' : '<h1 class="fw-light mt-4">') ?><?php echo json_decode($content_component_setup['DATE_COUNTER_TITLE']->component_setup_value); ?><?= (!empty($content_component_setup['DATE_COUNTER_TITLE']->title_heading_type) ? '</h'.json_decode($content_component_setup['DATE_COUNTER_TITLE']->title_heading_type).'>' : '</h1>') ?>
			<?php } ?>
			<?php if(!empty($content_component_setup['DATE_COUNTER_DESC'])) { ?>
			<p class="lead">
				<?php echo json_decode($content_component_setup['DATE_COUNTER_DESC']->component_setup_value); ?>
			</p>
			<?php } ?>
			<div class="row row-cols-2 row-cols-sm-4 row-cols-md-4 row-cols-lg-4 g-3" id="date_countdown"></div>
			<?php if(!empty($content_component_setup['DATE_COUNTER_FOOT_NOTE'])) { ?>
			<p class="leadgit  py-4">
				<small><?php echo json_decode($content_component_setup['DATE_COUNTER_FOOT_NOTE']->component_setup_value); ?></small>
			</p>
			<?php } ?>
		</div>
	</div>
</section>
<?php 
    echo (!empty($content_component->col_class) ? '</div>' : '' );
    echo (!empty($content_component->row_end) ? '<'.$content_component->row_end : '' );
	echo (!empty($content_component->main_col_end) ? '<'.$content_component->main_col_end : '' );
	echo (!empty($content_component->main_row_end) ? '<'.$content_component->main_row_end : '' );
} 
?>
