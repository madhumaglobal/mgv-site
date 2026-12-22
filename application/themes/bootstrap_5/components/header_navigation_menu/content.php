<?php $CI =& get_instance(); ?>
<?php $color_scheme_number = !empty($component_colors->color_scheme_no) ? $component_colors->color_scheme_no : '';
    echo (!empty($content_component->main_row_start) ? '<'.$content_component->main_row_start : '' );
    echo (!empty($content_component->main_col_start) ? '<'.$content_component->main_col_start : '' );
    echo (!empty($content_component->row_start) ? '<'.$content_component->row_start : '' );
    echo (!empty($content_component->col_class) ? '<div class="'.$content_component->col_class.'">' : '' );
?>
<nav  id="<?= strtolower($content_component->component_key) ?>_<?= $content_component->id ?>" class="navbar <?= strtolower($content_component->component_key) ?> navbar-expand-lg  bg-0<?php echo $color_scheme_number ?>-qm bg-gradient-0<?php echo $color_scheme_number ?>-qm text-0<?php echo $color_scheme_number ?>-qm">
  <div class="container">
    <?php 
    if (!empty($content_component_setup['HEADER_NAV_MENU_COMPANY_LOGO']->component_setup_value)) 
    {
        $basic_header_menu_company_logo = json_decode($content_component_setup['HEADER_NAV_MENU_COMPANY_LOGO']->component_setup_value,true);

    ?>
    <a class="header-nav-logo" href="<?php echo base_url((!empty($language_code['language_code']) ? $language_code['language_code'] : '' )) ?>" style="margin-right:50px;"><img src="<?php echo (!empty($basic_header_menu_company_logo['image_data']['upload_path']) ? getImageUrlByImageUrl($basic_header_menu_company_logo['image_data']['upload_path'],$site_folder) : base_url('assets/defaults/mg-logo.png')); ?>" alt="<?php echo (!empty($basic_header_menu_company_logo['image_data']['image_name']) ? $basic_header_menu_company_logo['image_data']['image_name'] : 'MGV Site' );?>" style="height:48px;width:auto;background:#ffffff;border-radius:6px;padding:3px 5px;"></a>
    <?php 
    } 
    ?>

    <button href="javascript:void(0)" class="navbar-toggler text-0<?php echo $color_scheme_number ?>-qm" type="button" data-bs-toggle="collapse" data-bs-target="#QMHeaderNav" aria-controls="navbarsExample05" aria-expanded="false" aria-label="Toggle navigation">
        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor" class="bi bi-list" viewBox="0 0 16 16">
          <path fill-rule="evenodd" d="M2.5 12a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5zm0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5z"/>
        </svg>
      </button>
    <?php

    $allow_search = (!empty($content_component_setup['HEADER_NAV_MENU_ALLOW_SEARCH']->component_setup_value) ? json_decode($content_component_setup['HEADER_NAV_MENU_ALLOW_SEARCH']->component_setup_value) : '' );
    $allow_user_account = (!empty($content_component_setup['HEADER_NAV_MENU_ALLOW_USER_ACCOUNT']->component_setup_value) ? json_decode($content_component_setup['HEADER_NAV_MENU_ALLOW_USER_ACCOUNT']->component_setup_value) : '' );
    $allow_cart = (!empty($content_component_setup['HEADER_NAV_MENU_ALLOW_CART']->component_setup_value) ? json_decode($content_component_setup['HEADER_NAV_MENU_ALLOW_CART']->component_setup_value) : '' );
    $allow_wishlist = (!empty($content_component_setup['HEADER_NAV_MENU_ALLOW_WISHLIST']->component_setup_value) ? json_decode($content_component_setup['HEADER_NAV_MENU_ALLOW_WISHLIST']->component_setup_value) : '' );
    if (!empty($allow_search) || (!empty($allow_user_account)) && (!empty($allow_cart)) && (!empty($allow_wishlist))) 
    {   
    ?>
    <div class="collapse navbar-collapse text-center" id="QMHeaderNav">
        <?php 
        if (!empty($allow_search)) 
        {
     
        $content_types_data = $this->web_setting_model->getContentTypes($page_details->site_id);
        ?>
        <select class="form-control" name="globalsearch_content_type_key" id="globalsearch_content_type_key">
            <?php 
                if (!empty($content_types_data)) {
                foreach ($content_types_data as $content_type_data) 
                { ?>
                    <option value="<?= $content_type_data->content_type_key; ?>"><?php echo (!empty($content_type_data->content_type) ? lang($content_type_data->content_type) : '' ); ?></option>
            <?php }
                } ?>
        </select>
        <form autocomplete="off" id="globalsearchform" method="post" action="<?=base_url()?>sell/camera">   
            <div class="search">
                <input type="text" class="searchTerm width500 bg-gray paddingleft15" id="globalsearchDevice" name="globalsearchDevice" autocomplete="off" placeholder="Search For Content...">
                <button type="submit" class="searchButton" disabled>
                <i class="mdi mdi-magnify weight500"></i>
                </button>
            </div>
        </form>
        <?php
        }
        ?>
        <?php 
        if (!empty($allow_user_account)) 
        {
        ?>
         <button>user_account</button>
        <?php
        }
        ?>

         <?php 
        if (!empty($allow_cart)) 
        {
        ?>
        <button>cart</button>
        <?php
        }
        ?>
        <?php 
        if (!empty($allow_wishlist)) 
        {
        ?>
        <button>wishlist</button>
        <?php
        }
        ?>
    </div>   
    <br>
    <?php
    }
    ?>


    <div class="collapse navbar-collapse text-center" id="QMHeaderNav">
      <ul class="navbar-nav me-auto my-2 my-lg-0" style="--bs-scroll-height: 100px;">
        <?php 
        if (!empty($content_component_setup['HEADER_NAV_MENU']->component_setup_value)) 
        {
            $navigation_menu_items = json_decode($content_component_setup['HEADER_NAV_MENU']->component_setup_value,true);
            
        ?>

        <?php 

            if(!empty($navigation_menu_items['menu_items_data']))
            {
            
                foreach ($navigation_menu_items['menu_items_data'] as $navigation_menu_item)
                {
                
                    if (!empty($navigation_menu_item['title'])) 
                    {
                        $checkSupportLanguage =  $this->web_setting_model->checkSiteSupportLanguageCode(explode('/',$_SERVER['REQUEST_URI'])[1]);
                
                        if (!empty($navigation_menu_item['child_menu_items_data'])) {
                ?>
            
                            <li class="nav-item dropdown nav-item-0<?php echo $color_scheme_number ?>-qm">
                                <a class="nav-link dropdown-toggle nav-link-0<?php echo $color_scheme_number ?>-qm" href="#" id="navbarScrollingDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <?php echo (!empty($navigation_menu_item['title']) ? $navigation_menu_item['title'] : '' ); ?>
                                </a>
                                <ul class="dropdown-menu" aria-labelledby="navbarScrollingDropdown">
                                <?php                           
                                if (!empty($navigation_menu_item['child_menu_items_data'])) {

                                    foreach ($navigation_menu_item['child_menu_items_data'] as $child_menu_item_data) 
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
                                    <li class="<?php echo  (isset($child_menu_item_data['icon_class']) ? $child_menu_item_data['icon_class'] : '') ; ?>"><a <?= (!empty($child_menu_item_data['open_in_new_tab']) ? "target='_blank'" : '' ) ?> class="dropdown-item nav-link-0<?php echo $color_scheme_number ?>-qm" href="<?php echo $child_menu_item; ?>"><?php echo  (isset($child_menu_item_data['title']) ? $child_menu_item_data['title'] : '') ; ?></a></li>

                                    <?php 
                                    } 
                                } ?> 
                                </ul>
                            </li>
                    <?php 

                        }
                        else
                        {
                
                           
    
                            if (!empty($checkSupportLanguage)) 
                            {
                                $bar_menu = (str_replace('{$base_url}/',base_url(),$navigation_menu_item['link']));
                                $bar_menu = (str_replace('{$lang}',(!empty($lang_code) ? $lang_code : getLang() ),$bar_menu));
                            }
                            else
                            {
                             
                                $bar_menu = (str_replace('{$base_url}/',base_url(),$navigation_menu_item['link']));
                                $bar_menu = (str_replace('/{$lang}','',$bar_menu));
                            }
                                $bar_menu = mgv_rewrite_menu_href($bar_menu);


                          
                        ?>
                            <li class="nav-item  nav-item-0<?php echo $color_scheme_number ?>-qm <?php echo (!empty($navigation_menu_item['icon_class']) ? $navigation_menu_item['icon_class'] : '') ; ?>">
                                <a <?= (!empty($navigation_menu_item['open_in_new_tab']) ? "target='_blank'" : '' ) ?> class="nav-link nav-link-0<?php echo $color_scheme_number ?>-qm" href="<?php echo $bar_menu; ?>"><?php echo (!empty($navigation_menu_item['title']) ? $navigation_menu_item['title'] : '') ; ?></a>
                            </li>
                        
                    <?php 
                        }
                    }
                                                
                }
            }
        ?>
        <?php 
        } 
        ?>


      
        <?php 
        if (!empty($content_component_setup['HEADER_NAV_MENU_LANG_SWITCH']->component_setup_value)) 
        {
            $component_setup_basic_header_menu_show_language_switcher_value = json_decode($content_component_setup['HEADER_NAV_MENU_LANG_SWITCH']->component_setup_value,true);
        
            if (!empty($component_setup_basic_header_menu_show_language_switcher_value)) 
            {
                $get_languages =  $CI->web_setting_model->GetSiteLanguages();
        ?>    
        
        <form id="set_language" class="header-nav-language-switch">
        <input type="hidden" name="url_current" value="<?php echo (!empty($this->uri->segment(2)) ? $this->uri->segment(2) : '').(!empty($this->uri->segment(3)) ? '/'.$this->uri->segment(3) : '').(!empty($this->uri->segment(4)) ? '/'.$this->uri->segment(4) : '').(!empty($this->uri->segment(5)) ? '/'.$this->uri->segment(5) : '').(!empty($this->uri->segment(6)) ? '/'.$this->uri->segment(6) : '').(!empty($this->uri->segment(7)) ? '/'.$this->uri->segment(7) : '').(!empty($this->uri->segment(8)) ? '/'.$this->uri->segment(8) : '').(!empty($this->uri->segment(9)) ? '/'.$this->uri->segment(9) : '').(!empty($this->uri->segment(10)) ? '/'.$this->uri->segment(10) : '') ?>">
        <?php 
            if(count($get_languages) > '1') 
            {
                $site = getSiteData();
                
        ?>              

                <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle nav-link-0<?php echo $color_scheme_number ?>-qm" href="javascript:void(0)" id="navbarScrollingDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    Language
                </a>
                <ul class="dropdown-menu" aria-labelledby="navbarScrollingDropdown">
                <?php 
                    $site = getSiteData();
                    if(!empty($site)){
                        $site_details= $CI->db->where('id',$site)->get('sites')->row();   
                    }
                    foreach ($get_languages as $get_language) { 
                ?>
                    <li><a class="dropdown-item nav-link-0<?php echo $color_scheme_number ?>-qm" href="#" onclick="change_language('set_language','<?php echo site_url('web/home/set_language/'.$get_language->language_code); ?>')" ><?php echo (!empty($get_language->language_name) ? $get_language->language_name : '' ); ?></a></li>
                <?php 
                    } 
                ?>
                </ul>
                </li>
            <?php 
            } 
            ?>
        </form>
        <?php 
            }
        } 
        ?>          
      </ul>
        <?php

        if (!empty($content_component_setup['HEADER_NAV_MENU_CTA']->component_setup_value)) 
        {
            $component_setup_basic_header_menu_right_side_text_value = json_decode($content_component_setup['HEADER_NAV_MENU_CTA_TEXT']->component_setup_value,true);
            $component_setup_basic_header_menu_right_side_link_value = json_decode($content_component_setup['HEADER_NAV_MENU_CTA_LINK']->component_setup_value,true);
            
            if (!empty($component_setup_basic_header_menu_right_side_text_value && $component_setup_basic_header_menu_right_side_link_value)) 
            {      
                foreach ($component_setup_basic_header_menu_right_side_text_value as $key => $component_setup_basic_header_menu_right_side_text) 
                {
                    if(!empty($component_setup_basic_header_menu_right_side_text)) 
                    {
                        $basic_header_action_btn_class = 'solid-btn-0'.$color_scheme_number.'-qm';
                        if($key >= 2)
                        {
                            $basic_header_action_btn_class = 'solid-btn-0'.$color_scheme_number.'-qm-'.$key;
                        }
                            ?>
                        <a href="<?php echo  (!empty($component_setup_basic_header_menu_right_side_link_value[$key]) ? mgv_rewrite_menu_href($component_setup_basic_header_menu_right_side_link_value[$key])  : '' ); ?>" class="btn <?php echo $basic_header_action_btn_class ?> header-nav-cta mx-1"><?php echo  (!empty($component_setup_basic_header_menu_right_side_text) ? $component_setup_basic_header_menu_right_side_text  : '' ); ?></a>
                            <?php 
                    }
                }
            } 
        }
        ?>
    </div>
  </div>
</nav>

<?php  
echo (!empty($content_component->col_class) ? '</div>' : '' );
echo (!empty($content_component->row_end) ? '<'.$content_component->row_end : '' ); 
echo (!empty($content_component->main_col_end) ? '<'.$content_component->main_col_end : '' );
echo (!empty($content_component->main_row_end) ? '<'.$content_component->main_row_end : '' );
?>
