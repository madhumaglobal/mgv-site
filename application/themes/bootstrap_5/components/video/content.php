<?php 

if(!empty($content_component_setup['VIDEO_TITLE']->component_setup_value)) 
{
	
echo (!empty($content_component->main_row_start) ? '<'.$content_component->main_row_start : '' );
echo (!empty($content_component->main_col_start) ? '<'.$content_component->main_col_start : '' );
echo (!empty($content_component->row_start) ? '<'.$content_component->row_start : '' );
echo (!empty($content_component->col_class) ? '<div class="'.$content_component->col_class.'">' : '' );

$color_scheme_number = !empty($component_colors->color_scheme_no) ? $component_colors->color_scheme_no : ''; ?>
<section class="px-4 py-5 text-center bg-0<?php echo $color_scheme_number ?>-qm bg-gradient-0<?php echo $color_scheme_number ?>-qm text-0<?php echo $color_scheme_number ?>-qm <?= strtolower($content_component->component_key) ?>" id="<?= strtolower($content_component->component_key) ?>_<?= $content_component->id ?>">
	<div class="container">
	    <div class="py-5">
	      <?php 
		  	if(!empty($content_component_setup['VIDEO_TITLE'])) 
		  	{ ?>
	      	<?= (!empty($content_component_setup['VIDEO_TITLE']->title_heading_type) ? '<h'.json_decode($content_component_setup['VIDEO_TITLE']->title_heading_type).' class="display-5 fw-bold">' : '<h1 class="display-5 fw-bold">') ?><?php echo json_decode($content_component_setup['VIDEO_TITLE']->component_setup_value); ?><?= (!empty($content_component_setup['VIDEO_TITLE']->title_heading_type) ? '</h'.json_decode($content_component_setup['VIDEO_TITLE']->title_heading_type).'>' : '</h1>') ?>
	  	  <?php 
			} ?>
	      <div class="col-lg-12 mx-auto">
	      	<?php 
			if(!empty($content_component_setup['VIDEO_DESC'])) 
			{ ?>
	      	<p class="fs-5 mb-4">
	      		<?php echo json_decode($content_component_setup['VIDEO_DESC']->component_setup_value); ?>
	      	</p>
	      	<?php 
			}
			if (!empty($content_component_setup['VIDEO_CONTENT']->component_setup_value)) 
			{
				
				$video_component_setup = json_decode($content_component_setup['VIDEO_CONTENT']->component_setup_value,true);
				
		  	?>
			<a href="<?= (!empty($video_component_setup['video_data']['upload_path']) ? base_url().str_replace('{$video_upload_dir}',$site_folder,$video_component_setup['video_data']['upload_path']) : '#' ) ?>">
	      		<video src="<?= (!empty($video_component_setup['video_data']['upload_path']) ? base_url().str_replace('{$video_upload_dir}',$site_folder,$video_component_setup['video_data']['upload_path']) : '' ) ?>" class="object-fit-none"  controls="controls"></video>
			</a>
			<?php 
			} 
			if (!empty($content_component_setup['VIDEO_CTA_TITLE']->component_setup_value)) 
			{
				$video_cta_titles = json_decode($content_component_setup['VIDEO_CTA_TITLE']->component_setup_value,true);
				if (!empty($video_cta_titles)) 
				{
					foreach ($video_cta_titles as $key => $video_cta_title) 
					{

						$video_cta_links = json_decode($content_component_setup['VIDEO_CTA_LINK']->component_setup_value,true);
	
			?>

					<div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
						<a  target="<?php echo (!empty($video_cta_links[$key]) ? $video_cta_links[$key] : '' ); ?>" class="btn btn-lg px-4 solid-btn-0<?php echo $color_scheme_number ?>-qm" href="#"><?php echo $video_cta_title; ?></a>
					</div>
			<?php 
					}
				}
			}
			?>
		
	      </div>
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
