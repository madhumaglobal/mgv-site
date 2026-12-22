<?php
if (!empty($content_component_setup['DATA_COUNTER_ITEM_NUMBER']->component_setup_value)) 
{
  if (!empty($content_component_setup['DATA_COUNTER_ITEM_PREFIX']->component_setup_value)) 
  {
      $data_counter_item_prefix_number = json_decode($content_component_setup['DATA_COUNTER_ITEM_PREFIX']->component_setup_value,true);
  }
  if (!empty($content_component_setup['DATA_COUNTER_ITEM_SUFFIX']->component_setup_value)) 
  {
      $data_counter_item_suffix_number = json_decode($content_component_setup['DATA_COUNTER_ITEM_SUFFIX']->component_setup_value,true);
  }

  $color_scheme_number = !empty($component_colors->color_scheme_no) ? $component_colors->color_scheme_no : '';
  $data_counters_number = json_decode($content_component_setup['DATA_COUNTER_ITEM_NUMBER']->component_setup_value,true);
  $data_counter_item_image = json_decode($content_component_setup['DATA_COUNTER_ITEM_IMAGE']->component_setup_value,true);
  $data_counter_item_icon = !empty($content_component_setup['DATA_COUNTER_ITEM_ICON']) ? json_decode($content_component_setup['DATA_COUNTER_ITEM_ICON']->component_setup_value,true) : '';
  $data_counter_image_position = !empty($content_component_setup['DATA_COUNTER_IMG_POSITION']) ? json_decode($content_component_setup['DATA_COUNTER_IMG_POSITION']->component_setup_value,true) : '';

  if (!empty($data_counters_number)) 
  {
    $data_counters_title = json_decode($content_component_setup['DATA_COUNTER_ITEM_TITLE']->component_setup_value,true);
    $data_counters_title_heading_type = json_decode($content_component_setup['DATA_COUNTER_ITEM_TITLE']->title_heading_type,true);
    echo (!empty($content_component->main_row_start) ? '<'.$content_component->main_row_start : '' );
		echo (!empty($content_component->main_col_start) ? '<'.$content_component->main_col_start : '' );
    echo (!empty($content_component->row_start) ? '<'.$content_component->row_start : '' );
    echo (!empty($content_component->col_class) ? '<div class="'.$content_component->col_class.'">' : '' );
?>

<section id="<?= strtolower($content_component->component_key) ?>_<?= $content_component->id ?>" class="album <?= strtolower($content_component->component_key) ?> py-4 bg-0<?php echo $color_scheme_number ?>-qm bg-gradient-0<?php echo $color_scheme_number ?>-qm text-0<?php echo $color_scheme_number ?>-qm">
  <div class="container" >
      <div class="px-4 py-4 text-center">
          <?= (!empty($content_component_setup['DATA_COUNTER_TITLE']->title_heading_type) ? '<h'.json_decode($content_component_setup['DATA_COUNTER_TITLE']->title_heading_type,true).'>' : '<h1 class="display-5 fw-bold">' ); ?><?php echo json_decode($content_component_setup['DATA_COUNTER_TITLE']->component_setup_value) ?><?= (!empty($content_component_setup['DATA_COUNTER_TITLE']->component_setup_value) ? '</h'.json_decode($content_component_setup['DATA_COUNTER_TITLE']->title_heading_type,true).'>' : '</h1>' ); ?>
          <div class="col-lg-12 mx-auto">
            <p class="lead mb-2"><?php echo json_decode($content_component_setup['DATA_COUNTER_DESC']->component_setup_value) ?></p>
          </div>
      </div>
      <div class="row row-cols-1 row-cols-sm-2 row-cols-md-4">
          <?php 
          foreach ($data_counters_number as $key => $data_counter_number) 
          {   
            
            ?>
            <div class="col">
              <div class="single-box text-center">
                <?php 
                if (!empty($data_counter_image_position) && ($data_counter_image_position == 'Top')) 
                {
                if (!empty($data_counter_item_icon[$key])) 
                {
                ?>
                  <i class="fa <?= $data_counter_item_icon[$key] ?>"></i>
                <?php
                }
                else
                {
                ?>
                  <img  src="<?php echo (!empty($data_counter_item_image[$key]['image_data']['upload_path']) ? getImageUrlByImageUrl($data_counter_item_image[$key]['image_data']['upload_path'],$site_folder) : ''); ?>" alt="<?php echo (!empty($data_counter_item_image[$key]['image_data']['image_name']) ? $data_counter_item_image[$key]['image_data']['image_name'] : '' );?>" height="50"/>
                <?php
                }
                }
                ?> 
                <?= (!empty($data_counters_title_heading_type[$key]) ? '<h'.$data_counters_title_heading_type[$key].'>' : '<h1 class="display-5 fw-bold">' ); ?><?php echo (!empty($data_counters_title[$key]) ? $data_counters_title[$key] : '' ); ?><?= (!empty($data_counters_title_heading_type[$key]) ? '</h'.$data_counters_title_heading_type[$key].'>' : '</h1>' ); ?>
                <h2 class="number"><?= (!empty($data_counter_item_prefix_number) ? $data_counter_item_prefix_number : '' ) ?> <span class="timer" data-from="0" data-to="<?php echo (!empty($data_counter_number) ? $data_counter_number : '' ); ?>" data-speed="1000" data-refresh-interval="5">0</span><?= (!empty($data_counter_item_suffix_number) ? $data_counter_item_suffix_number : '' ) ?></h2>
                <?php 
                if (!empty($data_counter_image_position) && ($data_counter_image_position == 'Bottom')) 
                {
                  if (!empty($data_counter_item_icon[$key])) 
                  {
                ?>
                  <i class="fa <?= $data_counter_item_icon[$key] ?>"></i>
                <?php 
                  }
                  else
                  {
                ?>
                  <img  src="<?php echo (!empty($data_counter_item_image[$key]['image_data']['upload_path']) ? getImageUrlByImageUrl($data_counter_item_image[$key]['image_data']['upload_path'],$site_folder) : ''); ?>" alt="<?php echo (!empty($data_counter_item_image[$key]['image_data']['image_name']) ? $data_counter_item_image[$key]['image_data']['image_name'] : '' );?>" height="50"
                />
                <?php 
                  }
                }
                ?> 
              </div> <!-- /.single-box -->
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

  }
} ?>
