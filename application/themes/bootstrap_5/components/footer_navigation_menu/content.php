<?php $CI =& get_instance();
	echo (!empty($content_component->footer_start_class) ? '<'.$content_component->footer_start_class : '' );
	echo (!empty($content_component->main_row_start) ? '<'.$content_component->main_row_start : '' );
	echo (!empty($content_component->main_col_start) ? '<'.$content_component->main_col_start : '' );
    echo (!empty($content_component->row_start) ? '<'.$content_component->row_start : '' );
    echo (!empty($content_component->col_class) ? '<div class="'.$content_component->col_class.'">' : '' );
?>


		
				<?php 
				if (!empty($content_component_setup['FOOTER_NAV_MENU_TITLE']->component_setup_value)) 
				{
					$footer_nav_menu_title = json_decode($content_component_setup['FOOTER_NAV_MENU_TITLE']->component_setup_value,true);
				?>
				<?= (!empty($content_component_setup['FOOTER_NAV_MENU_TITLE']->title_heading_type) ? '<h'.json_decode($content_component_setup['FOOTER_NAV_MENU_TITLE']->title_heading_type).' class="fw-bold">' : '<h1 class="fw-bold">') ?><?php echo (!empty($footer_nav_menu_title) ? $footer_nav_menu_title : '');  ?><?= (!empty($content_component_setup['FOOTER_NAV_MENU_TITLE']->title_heading_type) ? '</h'.json_decode($content_component_setup['FOOTER_NAV_MENU_TITLE']->title_heading_type).'>' : '</h1>') ?>
				<?php 
				} 
				?>
				<ul class="nav flex-column">
					<?php
						if (!empty($content_component_setup['FOOTER_NAV_MENU']->component_setup_value)) 
						{
							$footer_navigation_menu_items = json_decode($content_component_setup['FOOTER_NAV_MENU']->component_setup_value,true);
		

							if(!empty($footer_navigation_menu_items['menu_items_data']))
							{

								foreach ($footer_navigation_menu_items['menu_items_data'] as $footer_navigation_menu_item){
								
									if (!empty($footer_navigation_menu_item['title'])) 
									{
										$checkSupportLanguage =  $this->web_setting_model->checkSiteSupportLanguageCode(explode('/',$_SERVER['REQUEST_URI'])[1]);
										if (!empty($footer_navigation_menu_item['child_menu_items_data'])) {
									                        
											if (!empty($footer_navigation_menu_item['child_menu_items_data'])) {

												foreach ($footer_navigation_menu_item['child_menu_items_data'] as $child_menu_item_data) 
												{
													if (!empty($checkSupportLanguage)) 
													{
														$child_menu_item = (str_replace('{$base_url}/',base_url(),$child_menu_item_data['link']));
														$child_menu_item = (str_replace('{$lang}',(!empty($lang_code) ? $lang_code : getLang()),$child_menu_item));
													}
													else
													{
														$child_menu_item = (str_replace('{$base_url}/',base_url(),$child_menu_item_data['link']));
														$child_menu_item = (str_replace('/{$lang}','',$child_menu_item));
													}
														$child_menu_item = mgv_rewrite_menu_href($child_menu_item);
												
												?>

													<li class="nav-item mb-2"><a <?= (!empty($child_menu_item_data['open_in_new_tab']) ? "target='_blank'" : '' ) ?> href="<?php echo $child_menu_item; ?>" class="nav-link p-0"><?php echo  (isset($child_menu_item_data['title']) ? $child_menu_item_data['title'] : '') ; ?></a></li>

										<?php 
										
												}
											}

										}
										else
										{
											if (!empty($checkSupportLanguage)) 
											{
												$bar_menu = (str_replace('{$base_url}/',base_url(),$footer_navigation_menu_item['link']));
												$bar_menu = (str_replace('{$lang}',(!empty($lang_code) ? $lang_code : getLang()),$bar_menu));
											}
											else
											{
												$bar_menu = (str_replace('{$base_url}/',base_url(),$footer_navigation_menu_item['link']));
												$bar_menu = (str_replace('/{$lang}','',$bar_menu));
											}
												$bar_menu = mgv_rewrite_menu_href($bar_menu);


										?>

											<li class="nav-item mb-2"><a   <?= (!empty($footer_navigation_menu_item['open_in_new_tab']) ? "target='_blank'" : '' ) ?> href="<?php echo $bar_menu; ?>" class="nav-link p-0"><?php echo (!empty($footer_navigation_menu_item['title']) ? $footer_navigation_menu_item['title'] : '') ; ?></a></li>

										<?php 
										}
									}
																
								}
							}
			
						}
					?>
				</ul>
		
<?php  
	echo (!empty($content_component->col_class) ? '</div>' : '' );
	echo (!empty($content_component->row_end) ? '<'.$content_component->row_end : '' ); 
	echo (!empty($content_component->main_col_end) ? '<'.$content_component->main_col_end : '' );
	echo (!empty($content_component->main_row_end) ? '<'.$content_component->main_row_end : '' );
	echo (!empty($content_component->footer_end_class) ? '<'.$content_component->footer_end_class : '' );
?>
