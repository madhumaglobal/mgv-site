<?php 
if (!empty($page_details->display_title_on_single_content) && !empty($page_details->display_featured_img) && !empty($page_details->display_description_on_single_content)) 
{ 
?>
<section class="album py-4 image_with_text">
	<div class="container">
		<div class="row featurette">
			<div class="col-lg-12 col-md-12 mx-auto p-4">
				<?php 
				if (!empty($page_details->display_title_on_single_content)) 
				{
				?>
				<h2 class="featurette-heading mb-4"><?php echo $page_details->title;	 ?></h2>
				<?php 
				}
				?>
				<?php 
				if (!empty($page_details->display_featured_img)) 
				{
				?>
				<div class="bg-image text-center shadow-1-strong rounded text-white" style="background-image: url('<?php echo (!empty($upload_path) ? getImageUrlByImageUrl($upload_path,$site_folder) : ''); ?>');">
				</div>
				<?php 
				}
				?>
				<?php 
				if (!empty($page_details->display_description_on_single_content)) 
				{
				?>
					<?= $description ?>
				<?php 
				}
				?>
			</div>	
		</div>
	</div>
</section>
<?php 
}
?>