<?php

if (!empty($content_component_setup['IMG_WITH_TEXT_TITLE']->component_setup_value)) 
{	
	$color_scheme_number = !empty($component_colors->color_scheme_no) ? $component_colors->color_scheme_no : '';
	$component_setup_image_with_text_title = json_decode($content_component_setup['IMG_WITH_TEXT_TITLE']->component_setup_value,true);
	if (!empty($component_setup_image_with_text_title)) 
	{

		$component_setup_image_with_text_description = json_decode($content_component_setup['IMG_WITH_TEXT_DESC']->component_setup_value,true);
		$component_setup_image_with_text_image = json_decode($content_component_setup['IMG_WITH_TEXT_IMAGE']->component_setup_value,true);
		$component_setup_component_setup_image_with_text_image_position = json_decode($content_component_setup['IMG_WITH_TEXT_IMG_POSITION']->component_setup_value,true);
		$component_setup_image_with_text_call_to_action_titles = json_decode($content_component_setup['IMG_WITH_TEXT_CTA_TITLE']->component_setup_value,true);
	
		echo (!empty($content_component->main_row_start) ? '<'.$content_component->main_row_start : '' );
		echo (!empty($content_component->main_col_start) ? '<'.$content_component->main_col_start : '' );
		echo (!empty($content_component->row_start) ? '<'.$content_component->row_start : '' );
		echo (!empty($content_component->col_class) ? '<div class="'.$content_component->col_class.'">' : '' );
		
if(trim($component_setup_component_setup_image_with_text_image_position) == 'Center'){ ?>
	<section id="<?= strtolower($content_component->component_key) ?>_<?= $content_component->id ?>" class="album py-4 <?= strtolower($content_component->component_key) ?> bg-0<?php echo $color_scheme_number ?>-qm bg-gradient-0<?php echo $color_scheme_number ?>-qm text-0<?php echo $color_scheme_number ?>-qm">
		<div class="container">
			<div class="row featurette">
				<div class="col-lg-10 col-md-10 mx-auto p-4 text-center">
		        <?= (!empty($content_component_setup['IMG_WITH_TEXT_TITLE']->title_heading_type) ? '<h'.json_decode($content_component_setup['IMG_WITH_TEXT_TITLE']->title_heading_type).' class="featurette-heading mb-4">' : '<h1 class="featurette-heading mb-4">') ?><?php echo (!empty($component_setup_image_with_text_title) ? $component_setup_image_with_text_title : '' ); ?><?= (!empty($content_component_setup['IMG_WITH_TEXT_TITLE']->title_heading_type) ? '</h'.json_decode($content_component_setup['IMG_WITH_TEXT_TITLE']->title_heading_type).'>' : '</h1>') ?>
		        <p class="lead"><?php echo (!empty($component_setup_image_with_text_description) ? $component_setup_image_with_text_description : '' ); ?></p>
		        <p class="mb-4 text-center">
		        	<?php if(!empty($component_setup_image_with_text_image['image_data']['upload_path'])) { ?>
		      		<img src="<?php echo  getImageUrlByImageUrl($component_setup_image_with_text_image['image_data']['upload_path'],$site_folder); ?>" class="img-fluid img-thumbnail-bg-border-0<?php echo $color_scheme_number ?>-qm" alt="<?php echo (!empty($component_setup_image_with_text_image['image_data']['upload_path']) ? getImageUrlByImageUrl($component_setup_image_with_text_image['image_data']['image_name'],$site_folder) : ''); ?>">
		      	<?php } ?>
		        </p>
		       
				<?php 
				if (!empty($component_setup_image_with_text_call_to_action_titles)) 
				{
					foreach ($component_setup_image_with_text_call_to_action_titles as $key => $component_setup_image_with_text_call_to_action_title) 
					{

						$component_setup_image_with_text_call_to_action_link = json_decode($content_component_setup['IMG_WITH_TEXT_CTA_LINK']->component_setup_value,true);
						$component_setup_image_with_text_call_to_action_link_target = json_decode($content_component_setup['IMG_WITH_TEXT_CTA_LINK_TARGET']->component_setup_value,true);
						if(!empty($component_setup_image_with_text_call_to_action_link[$key])) {
				?>
					<a target="<?php echo (!empty($component_setup_image_with_text_call_to_action_link_target[$key]) ? $component_setup_image_with_text_call_to_action_link_target[$key]  : '' ); ?>" href="<?php echo (!empty($component_setup_image_with_text_call_to_action_link[$key]) ? mgv_rewrite_menu_href($component_setup_image_with_text_call_to_action_link[$key])  : '' ); ?>" class="btn  solid-btn-0<?php echo $color_scheme_number ?>-qm mt-4"><?php echo (!empty($component_setup_image_with_text_call_to_action_title) ? $component_setup_image_with_text_call_to_action_title  : '' ); ?></a>
				<?php
				}
					}
				}
				?>	
				</div>
			</div>
		</div>
	</section>
<?php } else { ?>
	<section id="<?= strtolower($content_component->component_key) ?>_<?= $content_component->id ?>" class="album py-4 <?= strtolower($content_component->component_key) ?> bg-0<?php echo $color_scheme_number ?>-qm bg-gradient-0<?php echo $color_scheme_number ?>-qm text-0<?php echo $color_scheme_number ?>-qm">
		<div class="container">
			<div class="row featurette">
		      <div class="col-md-6 <?php echo (!empty($component_setup_component_setup_image_with_text_image_position) && ($component_setup_component_setup_image_with_text_image_position == 'Left')) ? 'order-md-2' :''?>  mb-4 mt-4">
			  	<?= (!empty($content_component_setup['IMG_WITH_TEXT_TITLE']->title_heading_type) ? '<h'.json_decode($content_component_setup['IMG_WITH_TEXT_TITLE']->title_heading_type).' class="featurette-heading mb-4">' : '<h1 class="featurette-heading mb-4">') ?><?php echo (!empty($component_setup_image_with_text_title) ? $component_setup_image_with_text_title : '' ); ?><?= (!empty($content_component_setup['IMG_WITH_TEXT_TITLE']->title_heading_type) ? '</h'.json_decode($content_component_setup['IMG_WITH_TEXT_TITLE']->title_heading_type).'>' : '</h1>') ?>
		        <p class="lead"><?php echo (!empty($component_setup_image_with_text_description) ? $component_setup_image_with_text_description : '' ); ?></p>
		       
				<?php 
				if (!empty($component_setup_image_with_text_call_to_action_titles)) 
				{
					foreach ($component_setup_image_with_text_call_to_action_titles as $key => $component_setup_image_with_text_call_to_action_title) 
					{

						$component_setup_image_with_text_call_to_action_link = json_decode($content_component_setup['IMG_WITH_TEXT_CTA_LINK']->component_setup_value,true);
						$component_setup_image_with_text_call_to_action_link_target = json_decode($content_component_setup['IMG_WITH_TEXT_CTA_LINK_TARGET']->component_setup_value,true);
						if(!empty($component_setup_image_with_text_call_to_action_link[$key])) {
				?>
					<a target="<?php echo (!empty($component_setup_image_with_text_call_to_action_link_target[$key]) ? $component_setup_image_with_text_call_to_action_link_target[$key]  : '' ); ?>" href="<?php echo (!empty($component_setup_image_with_text_call_to_action_link[$key]) ? mgv_rewrite_menu_href($component_setup_image_with_text_call_to_action_link[$key])  : '' ); ?>" class="btn  solid-btn-0<?php echo $color_scheme_number ?>-qm"><?php echo (!empty($component_setup_image_with_text_call_to_action_title) ? $component_setup_image_with_text_call_to_action_title  : '' ); ?></a>
				<?php
			}
					}
				}
				?>	
			</div>
		      <div class="col-md-6  <?php echo (!empty($component_setup_component_setup_image_with_text_image_position) && ($component_setup_component_setup_image_with_text_image_position == 'Left')) ? 'order-md-1' :''?>  mb-4 mt-4 text-center">
		      	<?php if(!empty($component_setup_image_with_text_image['image_data']['upload_path'])) { ?>
		      		<img src="<?php echo getImageUrlByImageUrl($component_setup_image_with_text_image['image_data']['upload_path'],$site_folder); ?>" class="img-fluid" alt="<?php echo (!empty($component_setup_image_with_text_image['image_data']['upload_path']) ?  getImageUrlByImageUrl($component_setup_image_with_text_image['image_data']['image_name'],$site_folder)  : ''); ?>">
		      	<?php } else { ?>
		        	<svg class="bd-placeholder-img bd-placeholder-img-lg featurette-image img-fluid mx-auto" width="500" height="500" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Placeholder: 500x500" preserveAspectRatio="xMidYMid slice" focusable="false"><title>Placeholder</title><rect width="100%" height="100%" fill="#eee"></rect><text x="50%" y="50%" fill="#aaa" dy=".3em">500x500</text></svg>
		    	<?php } ?>
		      </div>
		    </div>
		</div>
	</section>
<?php
} 
echo (!empty($content_component->col_class) ? '</div>' : '' );
echo (!empty($content_component->row_end) ? '<'.$content_component->row_end : '' ); 
echo (!empty($content_component->main_col_end) ? '<'.$content_component->main_col_end : '' );
echo (!empty($content_component->main_row_end) ? '<'.$content_component->main_row_end : '' );
	}
}
?>
