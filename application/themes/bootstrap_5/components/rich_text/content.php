<?php 

	$color_scheme_number = !empty($component_colors->color_scheme_no) ? $component_colors->color_scheme_no : '';	
	$plain_text_content_background_image_value = json_decode($content_component_setup['RICH_TEXT_BG_IMAGE']->component_setup_value,true);

	echo (!empty($content_component->main_row_start) ? '<'.$content_component->main_row_start : '' );
	echo (!empty($content_component->main_col_start) ? '<'.$content_component->main_col_start : '' );
	echo (!empty($content_component->row_start) ? '<'.$content_component->row_start : '' );
	echo (!empty($content_component->col_class) ? '<div class="'.$content_component->col_class.'">' : '' );
?>

<section id="<?= strtolower($content_component->component_key) ?>_<?= $content_component->id ?>" class="px-4 bg-0<?php echo $color_scheme_number ?>-qm bg-gradient-0<?php echo $color_scheme_number ?>-qm text-0<?php echo $color_scheme_number ?>-qm  <?= strtolower($content_component->component_key) ?>" style="background-image: url('<?php echo (!empty($plain_text_content_background_image_value['image_data']['upload_path']) ?   getImageUrlByImageUrl($plain_text_content_background_image_value['image_data']['upload_path'],$site_folder) : ''); ?>');" >
	<div class="container">
	    <div class="py-3">
	    	<?php 
	    	if (!empty($content_component_setup['RICH_TEXT_TITLE']->component_setup_value)) 
			{
				$plain_text_content_title_value = json_decode($content_component_setup['RICH_TEXT_TITLE']->component_setup_value,true);
			?>
	      <?= (!empty($content_component_setup['RICH_TEXT_TITLE']->title_heading_type) ? '<h'.json_decode($content_component_setup['RICH_TEXT_TITLE']->title_heading_type).' class="display-5 fw-bold">' : '<h1 class="display-5 fw-bold">') ?><?php echo $plain_text_content_title_value; ?><?= (!empty($content_component_setup['RICH_TEXT_TITLE']->title_heading_type) ? '</h'.json_decode($content_component_setup['RICH_TEXT_TITLE']->title_heading_type).'>' : '</h1>') ?>
	  <?php } ?>
	      <div class="col-lg-12 mx-auto">
	      	<?php 
			if (!empty($content_component_setup['RICH_TEXT_DESC']->component_setup_value)) 
			{
				$plain_text_content_description_value = json_decode($content_component_setup['RICH_TEXT_DESC']->component_setup_value,true);
				if (empty($plain_text_content_description_value)) 
				{
					$plain_text_content_description_value = $content_component_setup['RICH_TEXT_DESC']->component_setup_value;
				}
				if(!empty($plain_text_content_description_value))
				{ ?>
					<p class="fs-5 mb-4"><?php echo function_exists('mgv_replace_contact_form_shortcodes') ? mgv_replace_contact_form_shortcodes($plain_text_content_description_value) : $plain_text_content_description_value;  ?></p>
				<?php 
				} 
			} ?>
	        <?php 
	
			if (!empty($content_component_setup['RICH_TEXT_CTA_TEXT']->component_setup_value)) 
			{
				$rich_text_cta_texts = json_decode($content_component_setup['RICH_TEXT_CTA_TEXT']->component_setup_value,true);
				$rich_text_cta_links = json_decode($content_component_setup['RICH_TEXT_CTA_LINK']->component_setup_value,true);
			?>
	        <div class="d-grid gap-2 d-sm-flex justify-content-sm-center mt-4">
				<?php 
				if (!empty($rich_text_cta_texts)) 
				{
					foreach ($rich_text_cta_texts as $key => $rich_text_cta_text) 
					{
						if(!empty($rich_text_cta_text)){
				
					?>
						<a  target="" class="btn btn-lg px-4 solid-btn-0<?php echo $color_scheme_number ?>-qm" href="<?php echo(!empty($rich_text_cta_links[$key]) ? mgv_rewrite_menu_href($rich_text_cta_links[$key]) : '' ); ?>"><?php echo(!empty($rich_text_cta_text) ? $rich_text_cta_text : '' ); ?></a>
					<?php
						} 
					} 
				}
				?>
			</div>
	    <?php } ?>
	      </div>
	    </div>
	</div>
  </section>
<?php 
	echo (!empty($content_component->col_class) ? '</div>' : '' );
	echo (!empty($content_component->row_end) ? '<'.$content_component->row_end : '' );  
	echo (!empty($content_component->main_col_end) ? '<'.$content_component->main_col_end : '' );
	echo (!empty($content_component->main_row_end) ? '<'.$content_component->main_row_end : '' );
?>
