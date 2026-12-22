<?php

  $color_scheme_number = !empty($component_colors->color_scheme_no) ? $component_colors->color_scheme_no : '';
  if (!empty($content_component_setup['MULTI_COLUMN_TITLE']->component_setup_value)) 
  {
	$multi_colum_title_value = json_decode($content_component_setup['MULTI_COLUMN_TITLE']->component_setup_value,true);
  }
  if (!empty($content_component_setup['MULTI_COLUMN_DESC']->component_setup_value)) 
  {
	$multi_colum_description_value = json_decode($content_component_setup['MULTI_COLUMN_DESC']->component_setup_value,true);
  }
	$multi_colum_style_no_of_colum_in_one_row_value = json_decode($content_component_setup['MULTI_COLUMN_ITEMS_IN_A_ROW']->component_setup_value,true);
	$multi_colum_items_title_value = json_decode($content_component_setup['MULTI_COLUMN_ITEM_TITLE']->component_setup_value,true);
  $multi_colum_img_position = isset($content_component_setup['MULTI_COLUMN_IMG_POSITION']->component_setup_value) ? json_decode($content_component_setup['MULTI_COLUMN_IMG_POSITION']->component_setup_value,true) : '';

  echo (!empty($content_component->main_row_start) ? '<'.$content_component->main_row_start : '' );
  echo (!empty($content_component->main_col_start) ? '<'.$content_component->main_col_start : '' );
  echo (!empty($content_component->row_start) ? '<'.$content_component->row_start : '' );
  echo (!empty($content_component->col_class) ? '<div class="'.$content_component->col_class.'">' : '' );
?>

  <section id="multi-column-<?= $content_component->id ?>" class="album py-4 bg-0<?php echo $color_scheme_number ?>-qm bg-gradient-0<?php echo $color_scheme_number ?>-qm text-0<?php echo $color_scheme_number ?>-qm multi-column">
    <div class="container">
      <?php if(!empty($multi_colum_title_value) || !empty($multi_colum_description_value)) { ?>
      <div class="px-4 py-4">
        <?php if (!empty($multi_colum_title_value)) 
        {
        ?>
          <?= (!empty($content_component_setup['MULTI_COLUMN_TITLE']->title_heading_type) ? '<h'.json_decode($content_component_setup['MULTI_COLUMN_TITLE']->title_heading_type,true).' class="fw-bold multi-column-title">' : '<h1 class="fw-bold multi-column-title">' ) ?><?php echo (!empty($multi_colum_title_value) ? $multi_colum_title_value : '' ); ?><?= (!empty($content_component_setup['MULTI_COLUMN_TITLE']->title_heading_type) ? '</h'.json_decode($content_component_setup['MULTI_COLUMN_TITLE']->title_heading_type,true).'>' : '</h1>' ) ?>
        <?php 
        } 
        if (!empty($multi_colum_description_value)) 
        {
        ?>
        <div class="col-lg-12 mx-auto multi-column-description">
          <p class="lead mb-2"><?php echo (!empty($multi_colum_description_value) ? $multi_colum_description_value : '' ); ?></p>
        </div>
        <?php 
        }
        ?>
      </div>
    <?php } ?>
      <div class="row row-cols-1 row-cols-sm-2 row-cols-md-<?php echo !empty($multi_colum_style_no_of_colum_in_one_row_value) ? $multi_colum_style_no_of_colum_in_one_row_value : '3' ?> g-3 multi-column-items">
      	<?php 

        if (!empty($multi_colum_items_title_value)) 
        {
          foreach ($multi_colum_items_title_value as $key => $multi_colum_item_title_value) 
          {
        
            $multi_colum_item_image_value = json_decode($content_component_setup['MULTI_COLUMN_ITEM_IMAGE']->component_setup_value,true);
            $multi_colum_item_description_value = json_decode($content_component_setup['MULTI_COLUMN_ITEM_DESC']->component_setup_value,true);
            $multi_colum_item_action_button_title_value = json_decode($content_component_setup['MULTI_COLUMN_ITEM_BTN_TITLE']->component_setup_value,true);
            $multi_colum_item_action_button_link_value = json_decode($content_component_setup['MULTI_COLUMN_ITEM_BTN_LINK']->component_setup_value,true);
            $multi_colum_item_action_button_link_target_value = json_decode($content_component_setup['MULTI_COLUMN_ITEM_BTN_LINK_TARGET']->component_setup_value,true);

            $multi_colum_items_title_value_heading_type = json_decode($content_component_setup['MULTI_COLUMN_ITEM_TITLE']->title_heading_type,true);

            
          ?>
          <div class="col mt-4 mb-4 multi-column-item">
              <div class="card shadow-sm inner-section-0<?php echo $color_scheme_number ?>-qm">
                <?php if($multi_colum_img_position == 'Left') { ?>
                  <div class="row g-0">
                    <?php if (!empty($multi_colum_item_image_value[$key]['image_data']['upload_path'])) { ?>
                    <div class="col-md-4 multi-column-left-img">
                      <img src="<?php echo getImageUrlByImageUrl($multi_colum_item_image_value[$key]['image_data']['upload_path'],$site_folder); ?>" class="bd-placeholder-img card-img-top" alt="<?php echo (!empty($multi_colum_item_title_value) ? $multi_colum_item_title_value : '' ); ?>">
                    </div>
                  <?php } ?>
                    <div class="<?php echo (!empty($multi_colum_item_image_value[$key]['image_data']['upload_path'])) ? 'col-md-8 multi-column-text' : 'col-md-12 multi-column-text' ?>">
                      <div class="card-body">
                        <?= (!empty($multi_colum_items_title_value_heading_type[$key]) ? '<h'.$multi_colum_items_title_value_heading_type[$key].' class="card-title">' : '<h1>') ?><?php echo (!empty($multi_colum_item_title_value) ? $multi_colum_item_title_value : '' ); ?><?= (!empty($multi_colum_items_title_value_heading_type[$key]) ? '</h'.$multi_colum_items_title_value_heading_type[$key].'>' : '</h1>' ) ?>
                        <p class="card-text"><?php echo (!empty($multi_colum_item_description_value[$key]) ? $multi_colum_item_description_value[$key] : '' ); ?></p>
                        <?php if(!empty($multi_colum_item_action_button_link_value[$key])) { ?>
                          <p><a href="<?php echo (!empty($multi_colum_item_action_button_link_value[$key]) ? mgv_rewrite_menu_href($multi_colum_item_action_button_link_value[$key]) : '' ); ?>"  target="<?php echo (!empty($multi_colum_item_action_button_link_target_value[$key]) ? $multi_colum_item_action_button_link_target_value[$key] : '' ); ?>"  class="btn solid-btn-0<?php echo $color_scheme_number ?>-qm-2 px-4"><?php echo (!empty($multi_colum_item_action_button_title_value[$key]) ? $multi_colum_item_action_button_title_value[$key] : '' ); ?></a></p>
                        <?php } ?>
                      </div>
                    </div>
                  </div>
                <?php } else if($multi_colum_img_position == 'Right') { ?>
                  <div class="row g-0">
                    <div class="<?php echo (!empty($multi_colum_item_image_value[$key]['image_data']['upload_path'])) ? 'col-md-8 multi-column-text' : 'col-md-12 multi-column-text' ?>">
                      <div class="card-body">
                      <?= (!empty($multi_colum_items_title_value_heading_type[$key]) ? '<h'.$multi_colum_items_title_value_heading_type[$key].' class="card-title">' : '<h1>') ?><?php echo (!empty($multi_colum_item_title_value) ? $multi_colum_item_title_value : '' ); ?><?= (!empty($multi_colum_items_title_value_heading_type[$key]) ? '</h'.$multi_colum_items_title_value_heading_type[$key].'>' : '</h1>' ) ?>
                        <p class="card-text"><?php echo (!empty($multi_colum_item_description_value[$key]) ? $multi_colum_item_description_value[$key] : '' ); ?></p>
                        <?php if(!empty($multi_colum_item_action_button_link_value[$key])) { ?>
                          <p><a href="<?php echo (!empty($multi_colum_item_action_button_link_value[$key]) ? mgv_rewrite_menu_href($multi_colum_item_action_button_link_value[$key]) : '' ); ?>"  target="<?php echo (!empty($multi_colum_item_action_button_link_target_value[$key]) ? $multi_colum_item_action_button_link_target_value[$key] : '' ); ?>"  class="btn solid-btn-0<?php echo $color_scheme_number ?>-qm-2 px-4"><?php echo (!empty($multi_colum_item_action_button_title_value[$key]) ? $multi_colum_item_action_button_title_value[$key] : '' ); ?></a></p>
                        <?php } ?>
                      </div>
                    </div>
                    <?php if (!empty($multi_colum_item_image_value[$key]['image_data']['upload_path'])) { ?>
                    <div class="col-md-4 multi-column-right-img">
                      <img src="<?php echo getImageUrlByImageUrl($multi_colum_item_image_value[$key]['image_data']['upload_path'],$site_folder); ?>" class="bd-placeholder-img card-img-top" alt="<?php echo (!empty($multi_colum_item_title_value) ? $multi_colum_item_title_value : '' ); ?>">
                    </div>
                  <?php } ?>
                  </div>
                <?php } else { ?>
                <?php if (!empty($multi_colum_item_image_value[$key]['image_data']['upload_path'])) { ?>
                <img src="<?php echo getImageUrlByImageUrl($multi_colum_item_image_value[$key]['image_data']['upload_path'],$site_folder); ?>" class="bd-placeholder-img card-img-top" alt="<?php echo (!empty($multi_colum_item_title_value) ? $multi_colum_item_title_value : '' ); ?>">
              <?php } ?>
                <div class="card-body multi-column-text">
                  <?php if(!empty($multi_colum_item_title_value)) { ?>
                    <?= (!empty($multi_colum_items_title_value_heading_type[$key]) ? '<h'.$multi_colum_items_title_value_heading_type[$key].' class="card-title">' : '<h1>') ?><?php echo $multi_colum_item_title_value; ?><?= (!empty($multi_colum_items_title_value_heading_type[$key]) ? '</h'.$multi_colum_items_title_value_heading_type[$key].'>' : '</h1>' ) ?>
                  <?php } ?>
                  <?php if(!empty($multi_colum_item_description_value[$key])) { ?>
                    <p class="card-text"><?php echo $multi_colum_item_description_value[$key]; ?></p>
                  <?php } ?>
                  <?php if(!empty($multi_colum_item_action_button_link_value[$key])) { ?>
                  <p><a href="<?php echo (!empty($multi_colum_item_action_button_link_value[$key]) ? mgv_rewrite_menu_href($multi_colum_item_action_button_link_value[$key]) : '' ); ?>"  target="<?php echo (!empty($multi_colum_item_action_button_link_target_value[$key]) ? $multi_colum_item_action_button_link_target_value[$key] : '' ); ?>"  class="btn solid-btn-0<?php echo $color_scheme_number ?>-qm-2 px-4"><?php echo (!empty($multi_colum_item_action_button_title_value[$key]) ? $multi_colum_item_action_button_title_value[$key] : '' ); ?></a></p>
                <?php } ?>
                </div>
              <?php } ?>
              </div>
            </div>
          <?php 
          }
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
?>
