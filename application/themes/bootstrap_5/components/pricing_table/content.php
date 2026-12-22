
<?php 
$color_scheme_number = !empty($component_colors->color_scheme_no) ? $component_colors->color_scheme_no : '';

if (!empty($content_component_setup['PRICING_TITLE']->component_setup_value)) 
{
  $pricing_title_value = json_decode($content_component_setup['PRICING_TITLE']->component_setup_value,true);
}
if (!empty($content_component_setup['PRICING_DESC']->component_setup_value)) 
{
  $pricing_desc_value = json_decode($content_component_setup['PRICING_DESC']->component_setup_value,true);
}

?>
<section class="pb-4 bg-0<?php echo $color_scheme_number ?>-qm bg-gradient-0<?php echo $color_scheme_number ?>-qm text-0<?php echo $color_scheme_number ?>-qm">
  <?php 
if (!empty($pricing_title_value) || !empty($pricing_desc_value)) 
{
  ?>
  <div class="pricing-header px-3 py-3 pt-md-5 pb-md-4 mx-auto text-center">
    <?php 
    if (!empty($pricing_title_value) ) 
    {
    ?>
    <?= (!empty($content_component_setup['PRICING_TITLE']->title_heading_type) ? '<h'.json_decode($content_component_setup['PRICING_TITLE']->title_heading_type).' class="fw-bold">' : '<h1 class="fw-bold">') ?><?php echo (!empty($pricing_title_value) ? $pricing_title_value : '' ); ?><?= (!empty($content_component_setup['PRICING_TITLE']->title_heading_type) ? '</h'.json_decode($content_component_setup['PRICING_TITLE']->title_heading_type).'>' : '</h1>') ?>
    <?php
    } 
    if (!empty($pricing_desc_value)) 
    {
    ?>
    <p class="lead"><?php echo (!empty($pricing_desc_value) ? $pricing_desc_value : '' ); ?></p>
    <?php
    }
    ?>
  </div>
  <?php 
}
  ?>
<div class="container">
  <div class="card-deck mb-3 text-center">
    <div class="col-md-12">
      <div class="row">
        
      <?php 
        $plan_items_title = json_decode($content_component_setup['PLAN_ITEM_TITLE']->component_setup_value,true);
        if (!empty($plan_items_title)) 
        {
          foreach ($plan_items_title as $key => $plan_item_title) 
          {

            $plan_item_desc_value = json_decode($content_component_setup['PLAN_ITEM_DESC']->component_setup_value,true);
            $plan_item_action_text_value = json_decode($content_component_setup['PLAN_ITEM_ACTION_TEXT']->component_setup_value,true);
            $plan_item_action_link_value = json_decode($content_component_setup['PLAN_ITEM_ACTION_LINK']->component_setup_value,true);
            $plan_item_title_value_heading_type = json_decode($content_component_setup['PLAN_ITEM_TITLE']->title_heading_type,true);
          ?>
            <div class="col-md-4">
              <div class="card mb-4 box-shadow">
                <div class="card-header">
                <?= (!empty($plan_item_title_value_heading_type[$key]) ? '<h'.$plan_item_title_value_heading_type[$key].' class="my-0 font-weight-normal">' : '<h1>') ?><?= (!empty($plan_item_title) ? $plan_item_title : '' ) ?><?= (!empty($plan_item_title_value_heading_type[$key]) ? '</h'.$plan_item_title_value_heading_type[$key].'">' : '</h1>') ?>
                </div>
                <div class="card-body">
                  <?= (!empty($plan_item_desc_value[$key]) ? $plan_item_desc_value[$key] : '' ) ?>
                  <?php 
                  if(!empty($plan_item_action_text_value[$key]))
                  {
                  ?>
                  <a href="<?= (!empty($plan_item_action_link_value[$key]) ? $plan_item_action_link_value[$key]  : '' ) ?>" class="btn btn-lg btn-block btn-outline-primary"><?= (!empty($plan_item_action_text_value[$key]) ? $plan_item_action_text_value[$key]  : '' ) ?></a>
                  <?php 
                  }
                  ?>
                </div>
              </div>
            </div>
          
          <?php
          }
        
        }
      ?>
      </div>
    </div>
  </div>
</div>
</section>