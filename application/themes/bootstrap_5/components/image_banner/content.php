<?php
if (!empty($content_component_setup['IMAGE_BANNER_IMG']->component_setup_value)) 
{

	$color_scheme_number = !empty($component_colors->color_scheme_no) ? $component_colors->color_scheme_no : '';

	$content_component_image_banner_title_value = json_decode($content_component_setup['IMAGE_BANNER_TITLE']->component_setup_value,true);
	
	// if (!empty($content_component_image_banner_title_value)) 
	// {

		$content_component_image_banner_description_value = json_decode($content_component_setup['IMAGE_BANNER_DESC']->component_setup_value,true);
	
		$content_component_image_banner_image_value = json_decode($content_component_setup['IMAGE_BANNER_IMG']->component_setup_value,true);
	
		$content_component_image_banner_call_to_action_title_values = json_decode($content_component_setup['IMAGE_BANNER_CTA_TITLE']->component_setup_value,true);

    echo (!empty($content_component->main_row_start) ? '<'.$content_component->main_row_start : '' );
		echo (!empty($content_component->main_col_start) ? '<'.$content_component->main_col_start : '' );
    echo (!empty($content_component->row_start) ? '<'.$content_component->row_start : '' );
		echo (!empty($content_component->col_class) ? '<div class="'.$content_component->col_class.'">' : '' );
?>

<section  id="<?= strtolower($content_component->component_key) ?>_<?= $content_component->id ?>" class="<?= strtolower($content_component->component_key) ?> px-4 py-5 text-center  bg-0<?php echo $color_scheme_number ?>-qm bg-gradient-0<?php echo $color_scheme_number ?>-qm text-0<?php echo $color_scheme_number ?>-qm" style="background-image: url('<?php echo (!empty($content_component_image_banner_image_value['image_data']['upload_path']) ? getImageUrlByImageUrl($content_component_image_banner_image_value['image_data']['upload_path'],$site_folder) : ''); ?>');" >
    <div class="py-5">
      <?= (!empty($content_component_setup['IMAGE_BANNER_TITLE']->title_heading_type) ? '<h'.json_decode($content_component_setup['IMAGE_BANNER_TITLE']->title_heading_type).' class="fw-bold">' : '<h1 class="fw-bold">') ?><?php echo $content_component_image_banner_title_value; ?><?= (!empty($content_component_setup['IMAGE_BANNER_TITLE']->title_heading_type) ? '</h'.json_decode($content_component_setup['IMAGE_BANNER_TITLE']->title_heading_type).'>' : '</h1>') ?>
      <div class="col-lg-6 mx-auto">
        <p class="fs-5 mb-4"><?php echo  (!empty($content_component_image_banner_description_value) ? $content_component_image_banner_description_value : '' );  ?></p>
        <?php 
        if (!empty($content_component_image_banner_call_to_action_title_values)) 
        {
        ?>
            <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
              <?php 
                 foreach ($content_component_image_banner_call_to_action_title_values as $key => $content_component_image_banner_call_to_action_title_value) 
                 {
  
                  $content_component_image_banner_call_to_action_link_value = json_decode($content_component_setup['IMAGE_BANNER_CTA_LINK']->component_setup_value,true);
                
                  $content_component_image_banner_call_to_action_link_target_value = json_decode($content_component_setup['IMAGE_BANNER_CTA_LINK_TARGET']->component_setup_value,true);
                 
              ?>
              <?php if(!empty($content_component_image_banner_call_to_action_title_value)) { ?>
              <a  href="<?= (!empty($content_component_image_banner_call_to_action_link_value[$key]) ? mgv_rewrite_menu_href($content_component_image_banner_call_to_action_link_value[$key]) : '#' ) ?>" target="<?php echo(!empty($content_component_image_banner_call_to_action_link_target_value[$key]) ? $content_component_image_banner_call_to_action_link_target_value[$key] : '' ); ?>" class="btn solid-btn-0<?php echo $color_scheme_number ?>-qm btn-lg px-4"><?php echo(!empty($content_component_image_banner_call_to_action_title_value) ? $content_component_image_banner_call_to_action_title_value : '' ); ?></a>
            <?php } ?>
             <?php 
                 }
             ?>
            </div>
        <?php
        } 
        ?>

      </div>
    </div>
  </section>

<?php 
echo (!empty($content_component->col_class) ? '</div>' : '' );
echo (!empty($content_component->row_end) ? '<'.$content_component->row_end : '' ); 
echo (!empty($content_component->main_col_end) ? '<'.$content_component->main_col_end : '' );
echo (!empty($content_component->main_row_end) ? '<'.$content_component->main_row_end : '' );
	// }
} 
?>
