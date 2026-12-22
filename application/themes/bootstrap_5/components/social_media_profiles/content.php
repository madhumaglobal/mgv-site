<?php 
 $color_scheme_number = !empty($component_colors->color_scheme_no) ? $component_colors->color_scheme_no : '';
 $social_media_icons = json_decode($content_component_setup['SOCIAL_MEDIA_ICON']->component_setup_value,true);
 if (!empty($social_media_icons)) 
 {
 ?>
<section class="p-4 text-center w-100 bg-0<?php echo $color_scheme_number ?>-qm bg-gradient-0<?php echo $color_scheme_number ?>-qm text-0<?php echo $color_scheme_number ?>-qm social-share">
      <?php
        foreach ($social_media_icons as $key => $social_media_icon) 
        {
          $social_media_link_value = json_decode($content_component_setup['SOCIAL_MEDIA_LINK']->component_setup_value,true);
      ?>
          <a href="<?= (!empty($social_media_link_value[$key]) ? $social_media_link_value[$key] : '#' ) ?>">
          <?php if (!empty($social_media_icon['image_data'])) 
          { ?>
            <img src="<?php echo getImageUrlByImageUrl($social_media_icon['image_data']['upload_path'],$site_folder); ?>" height="25px" class="me-3" style="color: #3b5998;">
          <?php 
          }
          ?>
          </a>
      <?php 
      }
      ?>
</section>
<?php
} 
?>
