<?php 
if (!empty($content_component_setup['IMG_SLIDER_ITEM_TITLE']->component_setup_value)) 
{
  $color_scheme_number = !empty($component_colors->color_scheme_no) ? $component_colors->color_scheme_no : '';
  
  $image_slider_item_titles_value = json_decode($content_component_setup['IMG_SLIDER_ITEM_TITLE']->component_setup_value,true);
  $image_slider_item_descs_value = json_decode($content_component_setup['IMG_SLIDER_ITEM_DESC']->component_setup_value,true);
  $image_slider_item_images_value = json_decode($content_component_setup['IMG_SLIDER_ITEM_IMG']->component_setup_value,true);


  $image_slider_item_pcta_titles_value = json_decode($content_component_setup['IMG_SLIDER_ITEM_PCTA_TITLE']->component_setup_value,true);
  $image_slider_item_scta_titles_value = json_decode($content_component_setup['IMG_SLIDER_ITEM_SCTA_TITLE']->component_setup_value,true);

  echo (!empty($content_component->main_row_start) ? '<'.$content_component->main_row_start : '' );
  echo (!empty($content_component->main_col_start) ? '<'.$content_component->main_col_start : '' );
  echo (!empty($content_component->row_start) ? '<'.$content_component->row_start : '' );
  echo (!empty($content_component->col_class) ? '<div class="'.$content_component->col_class.'">' : '' );
?>
<section id="<?= strtolower($content_component->component_key) ?>_<?= $content_component->id ?>" class="<?= strtolower($content_component->component_key) ?>  bg-0<?php echo $color_scheme_number ?>-qm bg-gradient-0<?php echo $color_scheme_number ?>-qm text-0<?php echo $color_scheme_number ?>-qm">
  <div id="carouselExampleCaptions"  class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-indicators">
    <?php 
      foreach ($image_slider_item_titles_value as $key => $image_slider_item_title_value) 
      {
    ?>
      <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="<?php echo ($key - 1); ?>" <?php echo (($key == '1') ? 'class="active" aria-current="true"'  : ''); ?> aria-label="Slide <?php echo $key; ?>"></button>
    <?php 
      }
    ?>

  </div>
  <div class="carousel-inner">
  <?php 
      foreach ($image_slider_item_titles_value as $key => $image_slider_item_title_value) 
      {
    ?>
    <div class="carousel-item <?php echo (($key == '1') ? 'active'  : ''); ?>">
      <img src="<?php echo (!empty($image_slider_item_images_value[$key]['image_data']['upload_path']) ? getImageUrlByImageUrl($image_slider_item_images_value[$key]['image_data']['upload_path'],$site_folder) : ''); ?>" class="d-block w-100" alt="<?php echo (!empty($image_slider_item_title_value) ? $image_slider_item_title_value : '' ); ?>">
      <div class="carousel-caption d-none d-md-block">
          <?php 
            if (!empty($content_component_setup['IMG_SLIDER_ITEM_TITLE']->title_heading_type)) 
            {
              $image_slider_item_title_heading_type = json_decode($content_component_setup['IMG_SLIDER_ITEM_TITLE']->title_heading_type,true);
            }
          ?>
        <?= (!empty($image_slider_item_title_heading_type[$key]) ? '<h'.$image_slider_item_title_heading_type[$key].'>' : '<h1>') ?><?php echo (!empty($image_slider_item_title_value) ? $image_slider_item_title_value : '' ); ?><?= (!empty($image_slider_item_title_heading_type[$key]) ? '</h'.$image_slider_item_title_heading_type[$key].'>' : '</h1>' ) ?>
        <p><?php echo (!empty($image_slider_item_descs_value[$key]) ? $image_slider_item_descs_value[$key] : '' ); ?></p>
        <?php 
        if (!empty($image_slider_item_pcta_titles_value[$key])) 
        {
          $image_slider_item_pcta_link_value = json_decode($content_component_setup['IMG_SLIDER_ITEM_PCTA_LINK']->component_setup_value,true);
        ?>
        <a href="<?= (!empty($image_slider_item_pcta_link_value[$key]) ? mgv_rewrite_menu_href($image_slider_item_pcta_link_value[$key]) : '' ) ?>" class="btn btn-outline-secondary"><?= $image_slider_item_pcta_titles_value[$key] ?></a>
        <?php 
        }
        ?>
        <?php 
        if (!empty($image_slider_item_scta_titles_value[$key])) 
        {
          $image_slider_item_scta_link_value = json_decode($content_component_setup['IMG_SLIDER_ITEM_SCTA_LINK']->component_setup_value,true);
        ?>
        <a href="<?= (!empty($image_slider_item_scta_link_value[$key]) ? mgv_rewrite_menu_href($image_slider_item_scta_link_value[$key]) : '' ) ?>" class="btn btn-outline-secondary"><?= $image_slider_item_scta_titles_value[$key] ?></a>
        <?php 
        }
        ?>
      </div>
    </div>
    <?php 
      }
    ?>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>
</section>
<?php 
echo (!empty($content_component->col_class) ? '</div>' : '' );
echo (!empty($content_component->row_end) ? '<'.$content_component->row_end : '' ); 
echo (!empty($content_component->main_col_end) ? '<'.$content_component->main_col_end : '' );
echo (!empty($content_component->main_row_end) ? '<'.$content_component->main_row_end : '' );
}
?>
