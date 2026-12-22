<?php
if (!empty($content_component_setup['COLLAPSIBLE_CONTENT_TITLE']->component_setup_value)) 
{
	$color_scheme_number = !empty($component_colors->color_scheme_no) ? $component_colors->color_scheme_no : '';
	$component_setup_collapsible_content_title = json_decode($content_component_setup['COLLAPSIBLE_CONTENT_TITLE']->component_setup_value,true);
	
	if (!empty($component_setup_collapsible_content_title)) {
	
		$component_setup_collapsible_content_description = json_decode($content_component_setup['COLLAPSIBLE_CONTENT_DESC']->component_setup_value,true);
		$component_setup_collapsible_content_item_titles = json_decode($content_component_setup['COLLAPSIBLE_CONTENT_ITEM_TITLE']->component_setup_value,true);

		echo (!empty($content_component->main_row_start) ? '<'.$content_component->main_row_start : '' );
		echo (!empty($content_component->main_col_start) ? '<'.$content_component->main_col_start : '' );
		echo (!empty($content_component->row_start) ? '<'.$content_component->row_start : '' );
		echo (!empty($content_component->col_class) ? '<div class="'.$content_component->col_class.'">' : '' );
?>

  <section id="<?= strtolower($content_component->component_key) ?>_<?= $content_component->id ?>" class="<?= strtolower($content_component->component_key) ?> album py-4 bg-0<?php echo $color_scheme_number ?>-qm bg-gradient-0<?php echo $color_scheme_number ?>-qm text-0<?php echo $color_scheme_number ?>-qm">
    <div class="container">
    	<div class="px-4 py-4 text-center">
	        <?= (!empty($content_component_setup['COLLAPSIBLE_CONTENT_TITLE']->title_heading_type) ? '<h'.json_decode($content_component_setup['COLLAPSIBLE_CONTENT_TITLE']->title_heading_type).' class="display-5 fw-bold">' : '<h1 class="display-5 fw-bold">') ?><?php echo (!empty($component_setup_collapsible_content_title) ? $component_setup_collapsible_content_title : '' ); ?><?= (!empty($content_component_setup['COLLAPSIBLE_CONTENT_TITLE']->title_heading_type) ? '</h'.json_decode($content_component_setup['COLLAPSIBLE_CONTENT_TITLE']->title_heading_type).'>' : '</h1>') ?>
	        <?php
			if (!empty($component_setup_collapsible_content_description)) 
			{
			?>
			<div class="col-lg-12 mx-auto">
	          <p class="lead mb-2"><?php echo (!empty($component_setup_collapsible_content_description) ? $component_setup_collapsible_content_description : '' ); ?></p>
	        </div>
			<?php 
			}
			?>
      </div>
	  <?php 
	  if (!empty($component_setup_collapsible_content_item_titles)) 
	  { 

		$component_setup_collapsible_content_item_title_heading_type = json_decode($content_component_setup['COLLAPSIBLE_CONTENT_ITEM_TITLE']->title_heading_type,true);
	
	  ?>
		<div class="bd-example">
	        <div class="accordion" id="accordionExample">

	        	<?php 
					foreach ($component_setup_collapsible_content_item_titles as $key => $component_setup_collapsible_content_item_title) {
					$component_setup_collapsible_content_item_content = json_decode($content_component_setup['COLLAPSIBLE_CONTENT_ITEM_CONTENT']->component_setup_value,true);
					
				?>		
		          <div class="accordion-item">
					<?php 
					if (!empty($component_setup_collapsible_content_item_title)) 
					{
					?>
		               <?= (!empty($component_setup_collapsible_content_item_title_heading_type[$key]) ? '<h'.$component_setup_collapsible_content_item_title_heading_type[$key].' class="accordion-header" id="accorion-heading'.$key.'; ?>">' : '<h1>') ?> 
		              <button class="accordion-button accordion-button-0<?php echo $color_scheme_number ?>-qm <?php echo ($key != 1) ? 'collapsed' : '' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-accorion-<?php echo $key; ?>" aria-expanded="true" aria-controls="collapse-accorion-<?php echo $key; ?>">
		                <?php echo (!empty($component_setup_collapsible_content_item_title) ? $component_setup_collapsible_content_item_title : '');  ?>
		              </button>
					  <?= (!empty($component_setup_collapsible_content_item_title_heading_type[$key]) ? '</h'.$component_setup_collapsible_content_item_title_heading_type[$key].'>' : '</h1>' ) ?>
					<?php 
					}
				
					if (!empty($component_setup_collapsible_content_item_content[$key])) 
					{
					?>
		            <div id="collapse-accorion-<?php echo $key; ?>" class="accordion-collapse collapse inner-section-0<?php echo $color_scheme_number ?>-qm <?php echo ($key == 1) ? 'show' : '' ?>" aria-labelledby="accorion-heading<?php echo $key; ?>" data-bs-parent="#accordionExample">
		              <div class="accordion-body">
		                <?php echo (!empty($component_setup_collapsible_content_item_content[$key]) ? $component_setup_collapsible_content_item_content[$key] : '');  ?>
		              </div>
		            </div>
		          </div>
		          <?php 
					}
					}

				?>
	        </div>
        </div>
		<?php 
		}
		?>
	</div>
</section>
<?php
	echo (!empty($content_component->col_class) ? '</div>' : '' );
	echo (!empty($content_component->row_end) ? '<'.$content_component->row_end : '' ); 
	echo (!empty($content_component->main_col_end) ? '<'.$content_component->main_col_end : '' );
	echo (!empty($content_component->main_row_end) ? '<'.$content_component->main_row_end : '' );
	}
}
?>
