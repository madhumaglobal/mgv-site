<?php 

if (!empty($content_component_setup['PHOTOSWIPE_GALLERY_DATA']->component_setup_value)) 
{

$color_scheme_number = !empty($component_colors->color_scheme_no) ? $component_colors->color_scheme_no : '';	

	$component_setup_photoswipe_gallery_title = json_decode($content_component_setup['PHOTOSWIPE_GALLERY_TITLE']->component_setup_value,true);

 /*	if (!empty($component_setup_photoswipe_gallery_title)) 
	{ */

		$component_setup_photoswipe_gallery_description = json_decode($content_component_setup['PHOTOSWIPE_GALLERY_DESC']->component_setup_value,true);
		$component_setup_photoswipe_gallery_content = json_decode($content_component_setup['PHOTOSWIPE_GALLERY_DATA']->component_setup_value,true);

		echo (!empty($content_component->main_row_start) ? '<'.$content_component->main_row_start : '' );
		echo (!empty($content_component->main_col_start) ? '<'.$content_component->main_col_start : '' );
		echo (!empty($content_component->row_start) ? '<'.$content_component->row_start : '' );
		echo (!empty($content_component->col_class) ? '<div class="'.$content_component->col_class.'">' : '' );
?>
		<section id="<?= strtolower($content_component->component_key) ?>_<?= $content_component->id ?>" class="<?= strtolower($content_component->component_key) ?> album py-4 bg-0<?php echo $color_scheme_number ?>-qm bg-gradient-0<?php echo $color_scheme_number ?>-qm text-0<?php echo $color_scheme_number ?>-qm">
		    <div class="container">
		    	<div class="px-4 py-4 text-center">
				<?= (!empty($content_component_setup['PHOTOSWIPE_GALLERY_TITLE']->title_heading_type) ? '<h'.json_decode($content_component_setup['PHOTOSWIPE_GALLERY_TITLE']->title_heading_type).' class="display-5 fw-bold">' : '<h1 class="display-5 fw-bold">') ?><?php echo (!empty($component_setup_photoswipe_gallery_title) ? $component_setup_photoswipe_gallery_title : '' ); ?><?= (!empty($content_component_setup['PHOTOSWIPE_GALLERY_TITLE']->title_heading_type) ? '</h'.json_decode($content_component_setup['PHOTOSWIPE_GALLERY_TITLE']->title_heading_type).'>' : '</h1>') ?>
			        <div class="col-lg-12 mx-auto">
			          <p class="lead mb-2"><?php echo (!empty($component_setup_photoswipe_gallery_description) ? $component_setup_photoswipe_gallery_description : '' ); ?></p>
			        
					
					  <?php 
						if (!empty($component_setup_photoswipe_gallery_content)) 
						{
							$gallery_images = $this->web_setting_model->getSiteGalleryImages($component_setup_photoswipe_gallery_content);       
                	?>

                    <div class="pswp-gallery pswp-gallery--single-column" id="gallery--responsive-images">
                    <?php 
                    if (!empty($gallery_images)) 
                    {
                        foreach ($gallery_images as $gallery_image) 
                        {
                    
							getImageUrlByImageUrl($gallery_image->upload_path,$site_folder);
                        	$webp_img = imagecreatefromwebp(getImageUrlByImageUrl($gallery_image->upload_path,$site_folder));
                        	$webp_img_width = imagesx($webp_img);
                        	$webp_img_height = imagesy($webp_img);

                    ?>
                    <a href="<?php echo (!empty($gallery_image->upload_path) ? getImageUrlByImageUrl($gallery_image->upload_path,$site_folder) : ''); ?>" 
					data-pswp-width="<?php echo !empty($webp_img_width) ? $webp_img_width : '2500' ?>" 
                        data-pswp-height="<?php echo !empty($webp_img_height) ? $webp_img_height : '3125' ?>"
                        target="_blank" data-cropped="true">
                        <img src="<?php echo (!empty($gallery_image->upload_path) ? getImageUrlByImageUrl($gallery_image->upload_path,$site_folder) : ''); ?>" alt=""/>
                    </a>
                    <?php
                        }
                    } 
                    ?>
                
                    </div>

                    
                <?php   
					}
				?>
					
					</div>
		      </div>

		        
		    </div>
		 </section>
		<?php 
	// }

	echo (!empty($content_component->col_class) ? '</div>' : '' );
	echo (!empty($content_component->row_end) ? '<'.$content_component->row_end : '' ); 
	echo (!empty($content_component->main_col_end) ? '<'.$content_component->main_col_end : '' );
	echo (!empty($content_component->main_row_end) ? '<'.$content_component->main_row_end : '' );
}
?>


