<style>
  .timeline-with-icons {
    border-left: 1px solid hsl(0, 0%, 90%);
    position: relative;
    list-style: none;
  }

  .timeline-with-icons .timeline-item {
    position: relative;
  }

  .timeline-with-icons .timeline-item:after {
    position: absolute;
    display: block;
    top: 0;
  }

  .timeline-with-icons .timeline-icon {
    position: absolute;
    left: -48px;
    background-color: hsl(217, 88.2%, 90%);
    color: hsl(217, 88.8%, 35.1%);
    border-radius: 50%;
    height: 31px;
    width: 31px;
    display: flex;
    align-items: center;
    justify-content: center;
  }
</style>

<?php 
 $color_scheme_number = !empty($component_colors->color_scheme_no) ? $component_colors->color_scheme_no : '';
 $timeline_items_date = json_decode($content_component_setup['TIMELINE_ITEM_DATE']->component_setup_value,true);
 if (!empty($timeline_items_date)) 
 {
  if (!empty($content_component_setup['TIMELINE_TITLE']->component_setup_value)) 
  {
    $timeline_title_value = json_decode($content_component_setup['TIMELINE_TITLE']->component_setup_value,true);
  }
  if (!empty($content_component_setup['TIMELINE_DESC']->component_setup_value)) 
  {
    $timeline_desc_value = json_decode($content_component_setup['TIMELINE_DESC']->component_setup_value,true);
  }

 ?>
<section class="pb-4 bg-0<?php echo $color_scheme_number ?>-qm bg-gradient-0<?php echo $color_scheme_number ?>-qm text-0<?php echo $color_scheme_number ?>-qm">
  <div class="container border rounded-5"> 
      <?php if (!empty($timeline_title_value) || !empty($timeline_desc_value)) 
      {
      ?>
      <div class="px-4 py-4 text-center">
        <?php if (!empty($timeline_title_value) ) 
        {
        ?>
        <?= (!empty($content_component_setup['TIMELINE_TITLE']->title_heading_type) ? '<h'.json_decode($content_component_setup['TIMELINE_TITLE']->title_heading_type).' class="fw-bold">' : '<h1 class="fw-bold">') ?><?php echo (!empty($timeline_title_value) ? $timeline_title_value : '' ); ?><?= (!empty($content_component_setup['TIMELINE_TITLE']->title_heading_type) ? '</h'.json_decode($content_component_setup['TIMELINE_TITLE']->title_heading_type).'>' : '</h1>') ?>
        <?php
        } 
        if (!empty($timeline_desc_value)) 
        {
        ?>
        <div class="col-lg-12 mx-auto">
          <p class="lead mb-2"><?php echo (!empty($timeline_desc_value) ? $timeline_desc_value : '' ); ?></p>
        </div>
        <?php 
        }
        ?>
      </div>
      <?php 
      }

      if (!empty($timeline_items_date)) 
      {
      ?>
      <hr>
      <section class="w-100 p-5">
        <!-- Section: Timeline -->
          <ul class="timeline-with-icons">
          <?php 
          foreach ($timeline_items_date as $key => $timeline_date) 
          {
            $timeline_item_title_value = json_decode($content_component_setup['TIMELINE_ITEM']->component_setup_value,true);
            $timeline_item_desc_value = json_decode($content_component_setup['TIMELINE_ITEM_DESC']->component_setup_value,true);
            $timeline_item_image_value = json_decode($content_component_setup['TIMELINE_ITEM_IMAGE']->component_setup_value,true);
            $timeline_item_title_value_heading_type = json_decode($content_component_setup['TIMELINE_ITEM']->title_heading_type,true);

          ?>
            <li class="timeline-item mb-5">
              <span class="timeline-icon">
                <!-- <img src="<?php echo getImageUrlByImageUrl($timeline_item_image_value['image_data']['upload_path'],$site_folder); ?>" height="25px" class="me-3" style="color: #3b5998;"></a> -->
                <i class="fas fa-rocket text-primary fa-sm fa-fw"></i>
              </span>

              <?= (!empty($timeline_item_title_value_heading_type[$key]) ? '<h'.$timeline_item_title_value_heading_type[$key].' class="fw-bold">' : '<h1>') ?><?= (!empty($timeline_item_title_value[$key]) ? $timeline_item_title_value[$key] : '' ) ?><?= (!empty($timeline_item_title_value_heading_type[$key]) ? '</h'.$timeline_item_title_value_heading_type[$key].'>' : '</h1>' ) ?>
              <p class="text-muted mb-2 fw-bold"><?= (!empty($timeline_date) ? $timeline_date : '' ) ?></p> 
              <p class="text-muted">
              <?= (!empty($timeline_item_desc_value[$key]) ? $timeline_item_desc_value[$key]  : '' ); ?>
              </p>
            </li>
          <?php 
          }
          ?>
          </ul>
        <!-- Section: Timeline -->
      </section>
      <?php 
      }
      ?>
  </div>
</section>
<?php 
}
?>
