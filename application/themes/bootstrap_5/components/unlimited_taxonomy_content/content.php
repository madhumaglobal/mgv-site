<?php 

  $color_scheme_number = !empty($component_colors->color_scheme_no) ? $component_colors->color_scheme_no : '';
  if (!empty($content_component_setup['UNLIMITED_TAXO_CONTENT_TITLE']->component_setup_value)) 
  {
  $component_setup_featured_taxonomy_content_title_value = json_decode($content_component_setup['UNLIMITED_TAXO_CONTENT_TITLE']->component_setup_value,true);
  }
  if (!empty($content_component_setup['UNLIMITED_TAXO_CONTENT_DESC']->component_setup_value)) 
  {
  $component_setup_featured_taxonomy_content_description_value = json_decode($content_component_setup['UNLIMITED_TAXO_CONTENT_DESC']->component_setup_value,true);
  }
  $component_setup_featured_taxonomy_content_total_no_of_content_items_value= json_decode($content_component_setup['UNLIMITED_TAXO_CONTENT_NO_OF_ITEMS_PER_PAGE']->component_setup_value,true);
  $component_setup_featured_taxonomy_content_total_no_of_items_in_one_row_value = json_decode($content_component_setup['UNLIMITED_TAXO_CONTENT_NO_OF_ITEMS_IN_A_ROW']->component_setup_value,true);
  $compoment_setup_featured_taxonomy_content_content_type_value = json_decode($content_component_setup['UNLIMITED_TAXO_CONTENT_TYPE']->component_setup_value,true);
  $compoment_setup_featured_taxonomy_content_taxonomy_value = json_decode($content_component_setup['UNLIMITED_TAXO_CONTENT_TAXONOMY']->component_setup_value,true);
  $compoment_setup_featured_taxonomy_content_img_position_value = json_decode($content_component_setup['UNLIMITED_TAXO_CONTENT_IMG_POSITION']->component_setup_value,true);
  $compoment_setup_unlimited_taxonomy_content_item_heading_value = (!empty($content_component_setup['UNLIMITED_TAXO_CONTENT_ITEM_HEADING']->component_setup_value) ? json_decode($content_component_setup['UNLIMITED_TAXO_CONTENT_ITEM_HEADING']->component_setup_value,true) : '' );
  echo (!empty($content_component->main_row_start) ? '<'.$content_component->main_row_start : '' );
	echo (!empty($content_component->main_col_start) ? '<'.$content_component->main_col_start : '' );
  echo (!empty($content_component->row_start) ? '<'.$content_component->row_start : '' );
	echo (!empty($content_component->col_class) ? '<div class="'.$content_component->col_class.'">' : '' );
?>

  <section class="album py-4  bg-0<?php echo $color_scheme_number ?>-qm bg-gradient-0<?php echo $color_scheme_number ?>-qm text-0<?php echo $color_scheme_number ?>-qm <?= strtolower($content_component->component_key) ?>" id="<?= strtolower($content_component->component_key) ?>_<?= $content_component->id ?>">
    <div class="container">
      <?php if (!empty($component_setup_featured_taxonomy_content_title_value) || !empty($component_setup_featured_taxonomy_content_description_value)) 
      {
      ?>
      <div class="px-4 py-4 text-center">
        <?php if (!empty($component_setup_featured_taxonomy_content_title_value)) 
        {
        ?>
        <?= (!empty($content_component_setup['UNLIMITED_TAXO_CONTENT_TITLE']->title_heading_type) ? '<h'.json_decode($content_component_setup['UNLIMITED_TAXO_CONTENT_TITLE']->title_heading_type).' class="fw-bold">' : '<h1 class="fw-bold">') ?><?php echo (!empty($component_setup_featured_taxonomy_content_title_value) ? $component_setup_featured_taxonomy_content_title_value : '' ); ?><?= (!empty($content_component_setup['UNLIMITED_TAXO_CONTENT_TITLE']->title_heading_type) ? '</h'.json_decode($content_component_setup['UNLIMITED_TAXO_CONTENT_TITLE']->title_heading_type).'>' : '</h1>') ?>
        <?php
        } 
        if (!empty($component_setup_featured_taxonomy_content_description_value)) 
        {
        ?>
        <div class="col-lg-12 mx-auto">
          <p class="lead mb-2"><?php echo (!empty($component_setup_featured_taxonomy_content_description_value) ? $component_setup_featured_taxonomy_content_description_value : '' ); ?></p>
        </div>
        <?php 
        }
        ?>
      </div>
      <?php 
      }
      ?>
      <div class="row row-cols-1 row-cols-sm-2 row-cols-md-<?php echo !empty($component_setup_featured_taxonomy_content_total_no_of_items_in_one_row_value) ? $component_setup_featured_taxonomy_content_total_no_of_items_in_one_row_value : '3' ?> g-3">

        <?php 
        $this->load->model('web/web_setting_model');


        $total_count = $this->web_setting_model->getContentComponentByContentComponentType((!empty($compoment_setup_featured_taxonomy_content_content_type_value) ? $compoment_setup_featured_taxonomy_content_content_type_value : '' ),(!empty($compoment_setup_featured_taxonomy_content_taxonomy_value) ? $compoment_setup_featured_taxonomy_content_taxonomy_value : '' ));


        $uriSegments = explode("/", parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
        $url_suffix=$this->config->item('url_suffix');
        if(!is_numeric($this->uri->segment(count($uriSegments)-1)))
        { 
          $uri_segment = count($uriSegments);
          $pagination_url= base_url($_SERVER['REQUEST_URI']); 
        
        }
        else
        {  
         
          $uri_segment = (count($uriSegments)-1);
          $url = explode('/', base_url($_SERVER['REQUEST_URI']));
          array_pop($url);
          $pagination_url = implode('/', $url); 
         
        }

        $pagination_url = str_replace($url_suffix,"",$pagination_url);
        $pagination_link = $this->web_setting_model->web_pagination_link($pagination_url,count($total_count),(!empty($component_setup_featured_taxonomy_content_total_no_of_content_items_value) ? $component_setup_featured_taxonomy_content_total_no_of_content_items_value : '10' ),$uri_segment);
        $page = $pagination_link['page'];
        if (empty($page)) {
         $page = 0;
        }
        $per_page = $pagination_link['per_page'];
        $links = $pagination_link['links'];

        $content_content_types_data = $this->web_setting_model->getContentComponentByContentComponentType((!empty($compoment_setup_featured_taxonomy_content_content_type_value) ? $compoment_setup_featured_taxonomy_content_content_type_value : '' ),(!empty($compoment_setup_featured_taxonomy_content_taxonomy_value) ? $compoment_setup_featured_taxonomy_content_taxonomy_value : '' ),$per_page,$page);
      
        if (!empty($content_content_types_data)) 
        {
          $x=1 + $page;  
          foreach ($content_content_types_data as $content_content_type_data) 
          { 
         
            if(!empty($compoment_setup_featured_taxonomy_content_img_position_value) && ($compoment_setup_featured_taxonomy_content_img_position_value == 'Left'))
            {
            ?>
                <div class="col mt-4 mb-4 multi-column-item">
                  <div class="card shadow-sm inner-section-0<?php echo $color_scheme_number ?>-qm">
                    <div class="row g-0">
                      <div class="col-md-4 multi-column-left-img">
                        <?php 
                        if (!empty($content_content_type_data->upload_path)) 
                        { 
                        ?>
                        <img src="<?php echo getImageUrlByImageUrl($content_content_type_data->upload_path,$site_folder); ?>" class="bd-placeholder-img card-img-top" height="100%" alt="Title 1">
                        <?php 
                        } 
                        else 
                        { 
                        ?>
                        <svg class="bd-placeholder-img card-img-top" width="100%" height="100%" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="MGV Site" preserveAspectRatio="xMidYMid slice" focusable="false"><title>MGV Site</title><rect width="100%" height="100%" fill="#55595c"/><text x="50%" y="50%" fill="#eceeef" dy=".3em">Thumbnail</text></svg>
                        <?php 
                        }
                        ?>
                      </div>
                      <div class="col-md-8 multi-column-text">
                        <div class="card-body">
                          <<?php echo !empty($compoment_setup_unlimited_taxonomy_content_item_heading_value) ? $compoment_setup_unlimited_taxonomy_content_item_heading_value : 'h5'; ?> class="card-title"><a href="<?php echo mgv_content_permalink($content_content_type_data); ?>"><?php echo (!empty($content_content_type_data->{$page_details->title_column}) ?  $content_content_type_data->{$page_details->title_column} : ''); ?></a></<?php echo !empty($compoment_setup_unlimited_taxonomy_content_item_heading_value) ? $compoment_setup_unlimited_taxonomy_content_item_heading_value : 'h5'; ?>> 
                          <?php 
                          if(!empty($content_content_type_data->{$page_details->short_description_column}))
                          {
                          ?>                    
                          <p class="card-text"><?php echo (!empty($content_content_type_data->{$page_details->short_description_column}) ?  $content_content_type_data->{$page_details->short_description_column} : ''); ?></p>
                          <?php 
                          }
                          ?>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
            <?php
            }
            else if(!empty($compoment_setup_featured_taxonomy_content_img_position_value) && ($compoment_setup_featured_taxonomy_content_img_position_value == 'Right'))
            {
            ?>
                <div class="col mt-4 mb-4 multi-column-item">
                  <div class="card shadow-sm inner-section-0<?php echo $color_scheme_number ?>-qm">
                    <div class="row g-0">
                      <div class="col-md-8 multi-column-text">
                        <div class="card-body">
                          <<?php echo !empty($compoment_setup_unlimited_taxonomy_content_item_heading_value) ? $compoment_setup_unlimited_taxonomy_content_item_heading_value : 'h5'; ?> class="card-title"><a href="<?php echo mgv_content_permalink($content_content_type_data); ?>"><?php echo (!empty($content_content_type_data->{$page_details->title_column}) ?  $content_content_type_data->{$page_details->title_column} : ''); ?></a></<?php echo !empty($compoment_setup_unlimited_taxonomy_content_item_heading_value) ? $compoment_setup_unlimited_taxonomy_content_item_heading_value : 'h5'; ?>>
                          <?php 
                          if(!empty($content_content_type_data->{$page_details->short_description_column}))
                          {
                          ?>                    
                          <p class="card-text"><?php echo (!empty($content_content_type_data->{$page_details->short_description_column}) ?  $content_content_type_data->{$page_details->short_description_column} : ''); ?></p>
                          <?php 
                          }
                          ?>
                        </div>
                      </div>
                      <div class="col-md-4 multi-column-left-img">
                        <?php 
                        if (!empty($content_content_type_data->upload_path)) 
                        { 
                        ?>
                        <img src="<?php echo getImageUrlByImageUrl($content_content_type_data->upload_path,$site_folder); ?>" class="bd-placeholder-img card-img-top" height="100%" alt="Title 1">
                        <?php 
                        } 
                        else 
                        { 
                        ?>
                        <svg class="bd-placeholder-img card-img-top" width="100%" height="100%" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="MGV Site" preserveAspectRatio="xMidYMid slice" focusable="false"><title>MGV Site</title><rect width="100%" height="100%" fill="#55595c"/><text x="50%" y="50%" fill="#eceeef" dy=".3em">Thumbnail</text></svg>
                        <?php 
                        }
                        ?>
                      </div>
                    </div>
                  </div>
                </div>
            <?php
            }
            else
            {

            
        ?>
              <div class="col mt-4 mb-4">
                <div class="card shadow-sm inner-section-0<?php echo $color_scheme_number ?>-qm">
                


                  <?php 
                  if (!empty($content_content_type_data->upload_path)) 
                  { ?>
                    <img src="<?php echo getImageUrlByImageUrl($content_content_type_data->upload_path,$site_folder); ?>" class="bd-placeholder-img card-img-top" alt="<?php echo (!empty($content_content_type_data->{$page_details->title_column}) ?  $content_content_type_data->{$page_details->title_column} : ''); ?>" style="max-height: 500px">
                    <?php 
                  } 
                  else 
                  { ?>
                    <svg class="bd-placeholder-img card-img-top" width="100%" height="225" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="MGV Site" preserveAspectRatio="xMidYMid slice" focusable="false"><title>MGV Site</title><rect width="100%" height="100%" fill="#55595c"/><text x="50%" y="50%" fill="#eceeef" dy=".3em">Thumbnail</text></svg>
                    <?php 
                  } ?>

                    <div class="card-body">
                      <a href="<?php echo mgv_content_permalink($content_content_type_data); ?>">
                        <<?php echo !empty($compoment_setup_unlimited_taxonomy_content_item_heading_value) ? $compoment_setup_unlimited_taxonomy_content_item_heading_value : 'h5'; ?> class="mb-0"><?php echo (!empty($content_content_type_data->{$page_details->title_column}) ?  $content_content_type_data->{$page_details->title_column} : ''); ?></<?php echo !empty($compoment_setup_unlimited_taxonomy_content_item_heading_value) ? $compoment_setup_unlimited_taxonomy_content_item_heading_value : 'h5'; ?>>
                      </a>
                      
                      <?php 
                    if(!empty($content_content_type_data->{$page_details->short_description_column}))
                    {
                    ?>
                     <p class="card-text"><?php echo (!empty($content_content_type_data->{$page_details->short_description_column}) ?  $content_content_type_data->{$page_details->short_description_column} : ''); ?></p>
                    <?php 
                    }
                    ?>
                    </div>
                </div>  
              </div>

            <?php
            }
            $x++;  
          } 
        }
        ?>
      </div>
      <?php 
      if (!empty($links)) 
      {
        if (empty($_GET['preview'])) 
        {
      ?>
      <div class="text-center">
        <nav class="d-inline-block mt-4">
          <ul class="pagination mb-4 mt-4">
            <?php echo $links; ?>
          </ul>
        </nav>
      </div>
      <?php
        }
      } 
      ?>
    </div>
  </section>
  <?php
  	echo (!empty($content_component->col_class) ? '</div>' : '' );
    echo (!empty($content_component->row_end) ? '<'.$content_component->row_end : '' ); 
    echo (!empty($content_component->main_col_end) ? '<'.$content_component->main_col_end : '' );
    echo (!empty($content_component->main_row_end) ? '<'.$content_component->main_row_end : '' );
 ?>
