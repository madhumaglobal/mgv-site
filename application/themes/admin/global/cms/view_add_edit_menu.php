<style type="text/css">
.cf:after { visibility: hidden; display: block; font-size: 0; content: " "; clear: both; height: 0; }
* html .cf { zoom: 1; }
*:first-child+html .cf { zoom: 1; }

/**
 * Nestable
 */

.dd { position: relative; display: block; margin: 0; padding: 0;/* max-width: 100%;*/ list-style: none; font-size: 13px; line-height: 20px; }

.dd-list { display: block; position: relative; margin: 0; padding: 0; list-style: none; }
.dd-list .dd-list { padding-left: 30px; }
.dd-collapsed .dd-list { display: none; }

.dd-item,
.dd-empty,
.dd-placeholder { display: block; position: relative; margin: 0; padding: 0; min-height: 20px; font-size: 13px; line-height: 20px; }

.dd-handle { display: block; height: 30px; margin: 5px 0; padding: 5px 10px; color: #333; text-decoration: none; font-weight: bold; border: 1px solid #ccc;
    background: #fafafa;
    background: -webkit-linear-gradient(top, #fafafa 0%, #eee 100%);
    background:    -moz-linear-gradient(top, #fafafa 0%, #eee 100%);
    background:         linear-gradient(top, #fafafa 0%, #eee 100%);
    -webkit-border-radius: 3px;
            border-radius: 3px;
    box-sizing: border-box; -moz-box-sizing: border-box;
}
.dd-handle:hover { color: #2ea8e5; background: #fff; }


.dd-item > button { display: block; position: relative; cursor: pointer; float: left; width: 25px; height: 20px; margin: 5px 0; padding: 0; text-indent: 100%; white-space: nowrap; overflow: hidden; border: 0; background: transparent; font-size: 12px; line-height: 1; text-align: center; font-weight: bold; }
.dd-item > button:before { content: '+'; display: block; position: absolute; width: 100%; text-align: center; text-indent: 0; }
.dd-item > button[data-action="collapse"]:before { content: '-'; }

.dd-placeholder,
.dd-empty { margin: 5px 0; padding: 0; min-height: 30px; background: #f2fbff; border: 1px dashed #b6bcbf; box-sizing: border-box; -moz-box-sizing: border-box; }
.dd-empty { border: 1px dashed #bbb; min-height: 100px; background-color: #e5e5e5;
    background-image: -webkit-linear-gradient(45deg, #fff 25%, transparent 25%, transparent 75%, #fff 75%, #fff),
                      -webkit-linear-gradient(45deg, #fff 25%, transparent 25%, transparent 75%, #fff 75%, #fff);
    background-image:    -moz-linear-gradient(45deg, #fff 25%, transparent 25%, transparent 75%, #fff 75%, #fff),
                         -moz-linear-gradient(45deg, #fff 25%, transparent 25%, transparent 75%, #fff 75%, #fff);
    background-image:         linear-gradient(45deg, #fff 25%, transparent 25%, transparent 75%, #fff 75%, #fff),
                              linear-gradient(45deg, #fff 25%, transparent 25%, transparent 75%, #fff 75%, #fff);
    background-size: 60px 60px;
    background-position: 0 0, 30px 30px;
}

.dd-dragel { position: absolute; pointer-events: none; z-index: 9999; }
.dd-dragel > .dd-item .dd-handle { margin-top: 0; }
.dd-dragel .dd-handle {
    -webkit-box-shadow: 2px 4px 6px 0 rgba(0,0,0,.1);
            box-shadow: 2px 4px 6px 0 rgba(0,0,0,.1);
}


/**
 * Nestable Extras
 */

 .nestable-lists { display: block; clear: both; /*padding: 30px 0;*/ width: 100%; border: 0; }

#nestable-menu { padding: 0; margin: 20px 0; }

#nestable-output,
#nestable2-output { width: 100%; height: 7em; font-size: 0.75em; line-height: 1.333333em; font-family: Consolas, monospace; padding: 5px; box-sizing: border-box; -moz-box-sizing: border-box; }

#nestable2 .dd-handle {
    color: #fff;
    border: 1px solid #999;
    background: #bbb;
    background: -webkit-linear-gradient(top, #bbb 0%, #999 100%);
    background:    -moz-linear-gradient(top, #bbb 0%, #999 100%);
    background:         linear-gradient(top, #bbb 0%, #999 100%);
}
#nestable2 .dd-handle:hover { background: #bbb; }
#nestable2 .dd-item > button:before { color: #fff; }

@media only screen and (min-width: 700px) {

    .dd { float: left; width: 100%; }
    .dd + .dd { margin-left: 2%; }

}

.dd-hover > .dd-handle { background: #2ea8e5 !important; }

/**

/**
 * Nestable Draggable Handles
 */

.dd3-content { display: block; /*height: 30px;*/ margin: 5px 0; padding: 15px 10px 15px 60px; color: #333; text-decoration: none; font-weight: bold;
    background: var(--secondary-bg-color);
    background: -webkit-linear-gradient(top,  var(--secondary-bg-color) 0%, #eee 100%);
    background:    -moz-linear-gradient(top,  var(--secondary-bg-color) 0%, #eee 100%);
    background:         linear-gradient(top,  var(--secondary-bg-color) 0%, #eee 100%);
    -webkit-border-radius: 3px;
            border-radius: 3px;
    box-sizing: border-box; -moz-box-sizing: border-box;
}
.dd3-content:hover { color: #2ea8e5; background: var(--primary-bg-color); }

.dd-dragel > .dd3-item > .dd3-content { margin: 0; }

.accordion .accordion-header:hover .dd3-content{
    background-color: var(--primary-bg-color) !important;
    color: var(--primary-color);
}

.theme-white .accordion .accordion-header[aria-expanded="true"] .dd3-content {
    background-color: var(--primary-bg-color);
    color: var(--primary-color);
}


.dd3-item > button { margin-left: 30px; }

.dd3-handle { position: absolute; margin: 0; left: 0; top: 0; cursor: pointer; width: 30px; text-indent: 100%; white-space: nowrap; overflow: hidden;
  /*  border: 1px solid #aaa;*/
    background: #fafafa;
    background: -webkit-linear-gradient(top, #ddd 0%, #bbb 100%);
    background:    -moz-linear-gradient(top, #ddd 0%, #bbb 100%);
    background:         linear-gradient(top, #ddd 0%, #bbb 100%);
   /* border-top-right-radius: 0;
    border-bottom-right-radius: 0;*/
}
.dd3-handle:before { content: '≡'; display: block; position: absolute; left: 0; top: 3px; width: 100%; text-align: center; text-indent: 0; color: #fff; font-size: 20px; font-weight: normal; }
.dd3-handle:hover { background:var(--primary-bg-color) }
.show { display: block; }
.accordion .accordion-header, .accordion .accordion-body {
    padding: 0px;
}
.accordion .accordion-header {
    background: #f5f8fb;
    color: #002970;
}
</style>

<div class="row" id="accordion">            
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <?php
        if (!empty($content_types_data)) 
        {

                $x=1;  
                foreach ($content_types_data as $content_type_data) 
                {

                    $getContentList = $this->content_model->getMenuContentList(array('site_id'=>$site_details->id,'m_sub_domain'=>$site_details->m_sub_domain,'content_type_key'=>$content_type_data->content_type_key),array())->result();

                    if (!empty($getContentList)) 
                    {  
            ?>
                    <form id="add_form_content_type_menu_item<?= $content_type_data->id ?>" class="needs-validation" novalidate="">
                        <div class="accordion">
                            <div class="accordion-header" role="button" data-toggle="collapse" data-target="#content_types-<?= $content_type_data->id ?>" style="padding: 15px;">
                                <h4><?= (!empty($content_type_data->content_type) ? lang(ucfirst($content_type_data->content_type)) : '' ) ?></h4>
                            </div>
                            <div class="accordion-body collapse m-2" id="content_types-<?= $content_type_data->id ?>" data-parent="#accordion">
                                <?php
                                foreach ($getContentList as $getContent) 
                                {
                                ?>
                                        <input type="hidden" name="content_title[<?= $getContent->id ?>]" value="<?= (!empty($getContent->{$title_column}) ? $getContent->{$title_column} : '' ); ?>"/>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="checkbox" id="content_url_<?= $getContent->id ?>" name="content_url[<?= $getContent->id ?>]" value="<?= htmlspecialchars(mgv_menu_permalink_token($getContent)); ?>"/>
                                            <label class="form-check-label" for="content_url_<?= $getContent->id ?>"><?php echo (!empty($getContent->{$title_column}) ? lang($getContent->{$title_column}) : '' ); ?></label>
                                        </div>

                                <?php
                                } 
                                if (!empty($menu_id)) 
                                {
                                ?>   
                                <div class="card-footer text-right">
                                    <?php  $url = site_url('qm/site/'.$m_subdomain.'/cms/menu-item/add-new-menu-item-content-type/'.$menu_id); ?>
                                    <button type="button" onclick="add_update_menu_item_details('add_form_content_type_menu_item<?= $content_type_data->id ?>','<?php echo $url  ?>')" class="btn btn-primary qm_submit_btn"><?php echo lang('qmcore_add_btn'); ?></button>
                                </div> 
                                <?php 
                                }
                                ?>
                            </div>
                        </div>
                    </form>
            <?php 
                    }
                }

                $x++; 
            ?>
          
        <?php
        } 
        ?>

        <div class="accordion">
            <div class="accordion-header" role="button" data-toggle="collapse" data-target="#panel-body-2" style="padding: 15px;">
                <h4>Custom Link</h4>
            </div>
            <div class="accordion-body m-2 collapse" id="panel-body-2" data-parent="#accordion">
               
                <form id="add_form_menu_item" class="needs-validation" novalidate="">
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label"><?php echo lang('cms_nav_item_field_title'); ?></label>
                        <div class="col-sm-9">
                            <input type="hidden" name="menu_id" value="<?= $menu_id ; ?>">
                            <input type="text" id="title" name="title" class="form-control"  required="">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label"><?php echo lang('cms_nav_item_field_desc'); ?></label>
                        <div class="col-sm-9">
                            <textarea class="form-control"  name="description" id="description"></textarea>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label"><?php echo lang('cms_nav_item_field_parent_menu_item'); ?></label>
                        <div class="col-sm-9">
                            <select class="form-control" name="parent_id" id="parent_id">
                                <option value="0"><?php echo lang('qmcore_dropdown_choose_text'); ?></option>
                                <?php 
                                if (!empty($menu_items)) 
                                {
                                foreach ($menu_items as $menu_item) 
                                { ?>
                                    <option value="<?php echo (!empty($menu_item->id) ? $menu_item->id : ''); ?>"><?php echo (!empty($menu_item->title) ? $menu_item->title : ''); ?></option>
                                <?php 
                                }
                                } ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label"><?php echo lang('cms_nav_item_field_link'); ?></label>
                        <div class="col-sm-9 link_selected">
                        <input type="text" id="link" name="link" class="form-control" required="">
                        </div>
                    </div>  

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label"><?php echo lang('cms_nav_item_field_icon_class'); ?></label>
                        <div class="col-sm-9">
                        <input type="text" id="icon_class" name="icon_class" class="form-control" required="">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label"><?php echo lang('cms_nav_item_field_open_in_new_tab'); ?></label>
                        <div class="col-sm-1">
                            <div class="pretty p-icon p-smooth">
                                <input type="checkbox" name="open_in_new_tab" id="open_in_new_tab" value="1" class="custom-control-input"/>
                                <div class="state p-primary">
                                    <i class="icon fa fa-check"></i>
                                    <label></label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer text-right">
                        <?php  $url = site_url('qm/site/'.$m_subdomain.'/cms/menu-item/add-new/'.$menu_id); ?>
                        <button type="button" onclick="add_update_menu_item_details('add_form_menu_item','<?php echo $url  ?>')" class="btn btn-primary qm_submit_btn"><?php echo lang('qmcore_add_btn'); ?></button>
                    </div>
                </form>
            </div>
        </div>
        <?php 
        if (!empty($getAllTaxonomyList)) 
        {
            foreach ($getAllTaxonomyList as $getAllTaxonomy) 
            {
                $taxonomy_list_data = $this->content_model->getTaxonomyList($getAllTaxonomy->content_type_key,$getAllTaxonomy->taxonomy_key);
                $content_type_data = $this->content_model->getContentTypedata($getAllTaxonomy->content_type_key,$site_details->id);
                if (!empty($taxonomy_list_data)) 
                {

        ?>         
            <form id="add_form_taxonomy_menu_item<?= $getAllTaxonomy->id ?>" class="needs-validation" novalidate="">               
                <div class="accordion">
                    <div class="accordion-header" role="button" data-toggle="collapse" data-target="#panel-Taxonomy-<?= $getAllTaxonomy->id ?>" style="padding: 15px;">
                        <h4><?= (!empty($getAllTaxonomy->taxonomy_title_key) ? lang($getAllTaxonomy->taxonomy_title_key) : '' ) ?> <?= (!empty($getAllTaxonomy->content_type_key) ? '( '.lang($content_type_data->content_type).' )' : '' ) ?></h4>
                    </div>
                    <div class="accordion-body m-2 collapse" id="panel-Taxonomy-<?= $getAllTaxonomy->id ?>" data-parent="#accordion">
                        <?php 
                            foreach ($taxonomy_list_data as $key => $taxonomy_list) 
                            {
                        ?>
                            <input type="hidden" name="taxonomy_title[<?= $taxonomy_list->id ?>]" value="<?= (!empty($taxonomy_list->taxonomy_content) ? $taxonomy_list->taxonomy_content : '' ); ?>"/>
                            <div class="form-check form-check-inline">
                                <input type="checkbox" id="taxonomy_url<?= $taxonomy_list->id ?>" name="taxonomy_url[<?= $taxonomy_list->id ?>]" value="<?= (isset($_SERVER['HTTPS']) ? "https://" : "http://").getSiteurlBySiteId($site_details->id).'/{$lang}/'.(isset($taxonomy_list->taxonomy_content_slug) ? $taxonomy_list->taxonomy_content_slug : '') ?>"/>
                                <label class="form-check-label" for="taxonomy_url<?= $taxonomy_list->id ?>"><?php echo (!empty($taxonomy_list->taxonomy_content) ? lang($taxonomy_list->taxonomy_content) : '' ); ?></label>
                            </div>
                        <?php 
                            }
                            if (!empty($menu_id)) 
                            {
                    
                        ?>
                            <div class="card-footer text-right">
                                <?php  $url = site_url('qm/site/'.$m_subdomain.'/cms/menu-item/add-new-menu-item-taxonomy/'.$menu_id); ?>
                                <button type="button" onclick="add_update_menu_item_details('add_form_taxonomy_menu_item<?= $getAllTaxonomy->id ?>','<?php echo $url  ?>')" class="btn btn-primary qm_submit_btn"><?php echo lang('qmcore_add_btn'); ?></button>
                            </div> 
                        <?php
                            }
                        ?>
                    </div>
                </div>
            </form>
        <?php 
                }
            }
        }
        ?>
            </div>
        </div>
        
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <div class="col-sm-12 mb-4 text-right">
                    <?php
                    if (empty($menu_id)) 
                    {
                        if (!empty($menus_data)) 
                        {
                    ?>
                            <a href="<?= site_url('qm/site/'.$m_subdomain.'/cms/menus'); ?>"  data-original-title="<?php echo lang('qmcore_cancel_action'); ?>"  class="btn btn-danger qm_submit_btn"><?php echo lang('qmcore_cancel_action'); ?></a>
                    <?php 
                        }
                    }
                    ?>
                    <?php  $url = site_url('qm/site/'.$m_subdomain.'/cms/menu-item/sync/'.$menu_id); ?>
                    <button type="button"  data-original-title="<?php echo lang('qmcore_sync_menu_to_whole_site'); ?>"   onclick="sync_menu_item_components_details('<?php echo $url ; ?>')" class="btn btn-secondary qm_submit_btn"><?php echo lang('qmcore_sync_menu_to_whole_site'); ?></button>
                </div>

                <form id="add_edit_form_menu" class="needs-validation" novalidate="">
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label"><?php echo lang('cms_nav_field_menu_name'); ?></label>
                        <div class="col-sm-8">
                        <?php 
                                if (!empty($menu_id)) 
                                {
                                   $url = site_url('qm/site/'.$m_subdomain.'/cms/menu/edit/'.$menu_id); 
                                }
                                else
                                {
                                    $url = site_url('qm/site/'.$m_subdomain.'/cms/menu/add-new'); 
                                }
                            ?>
                            <input type="text" id="menu_name" name="menu_name"  onblur="add_new_menu_details('add_edit_form_menu','<?= $url ?>')" value="<?= (!empty($getMenudata->menu_name) ? $getMenudata->menu_name : '' ) ?>" class="form-control" required="">
                        </div>
                    </div>
                </form>
   
            <?php 
                if (!empty($getMenuItemsdata)) 
                {
            ?>
                <div class="cf nestable-lists">
                    <div class="dd" id="nestable">
                    </div>
                </div>
                <div class="cf nestable-lists">
                    <div class="dd" id="nestable3" style="width: 100%;">
                        <ol class="dd-list">
                    <?php 
                            foreach ($getMenuItemsdata as $getMenuItemdata) 
                            {

                                $getChildMenuItemsdata = $this->menu_model->getChildMenuItemsdata($menu_id,$getMenuItemdata->id);
                                
                    ?>
                        <li class="dd-item dd3-item accordion-header" data-id="<?= $getMenuItemdata->id ?>">
                        
                                <div class="dd-handle dd3-handle" style="margin-top:15px;margin-left:15px;"></div>
                                <div class="dd3-content"><div class="accordion" id="<?= $getMenuItemdata->id ?>"><div class="" role="button" data-toggle="collapse"  data-target="#menu-item-<?= $getMenuItemdata->id ?>"><?= $getMenuItemdata->title ?> </div></div> </div>
                                <!-- Parent accordion Code Start-->
                                <div class="accordion-body m-2 collapse" id="menu-item-<?= $getMenuItemdata->id ?>" data-parent="#accordion">
                                    <form id="edit_form_menu_item<?= $getMenuItemdata->id ?>" class="needs-validation" novalidate="">
                                        <div class="card-footer text-right">
                                            <div class="form-group row">
                                                <label class="col-sm-3 col-form-label"><?php echo lang('cms_nav_item_field_title'); ?></label>
                                                <div class="col-sm-9">
                                                    <input type="text" id="title" name="title" class="form-control" value="<?= (!empty($getMenuItemdata->title) ? $getMenuItemdata->title : '' );?>"  required="">
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <input type="hidden" name="menu_id" value="<?php echo $menu_id ; ?>">
                                            </div>


                                            <div class="form-group row">
                                                <label class="col-sm-3 col-form-label"><?php echo lang('cms_nav_item_field_desc'); ?></label>
                                                <div class="col-sm-9">
                                                    <textarea class="form-control" name="description" id="description"><?= (!empty($getMenuItemdata->description) ? $getMenuItemdata->description : '' );?> </textarea>
                                                </div>
                                            </div>


                                            <div class="form-group row">
                                                <label class="col-sm-3 col-form-label"><?php echo lang('cms_nav_item_field_parent_menu_item'); ?></label>
                                                <div class="col-sm-9">
                                                    <select class="form-control" name="parent_id" id="parent_id">
                                                    <option value="0"><?php echo lang('qmcore_dropdown_choose_text'); ?></option>
                                                    <?php 
                                                    if (!empty($menu_items)) 
                                                    {
                                                        foreach ($menu_items as $menu_item) 
                                                        { ?>
                                                        <option value="<?php echo (!empty($menu_item->id) ? $menu_item->id : ''); ?>" <?php echo (!empty($getMenuItemdata->parent_id) && ($menu_item->id == $getMenuItemdata->parent_id) ? 'selected' : ''); ?>><?php echo (!empty($menu_item->title) ? $menu_item->title : ''); ?></option>
                                                    <?php 
                                                        }
                                                    } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <?php 
                                            if (!empty($getMenuItemdata->link_type)) 
                                            {
                                            ?>
                                            <div class="form-group row">
                                                <label class="col-sm-3 col-form-label"><?php echo lang('cms_nav_item_field_link'); ?></label>
                                                <div class="col-sm-9 link_selected">
                                                    <input type="text" id="link" name="link" class="form-control" value="<?= (!empty($getMenuItemdata->link) ? $getMenuItemdata->link : '' );?>"  required="">
                                                </div>
                                            </div>
                                            <?php 
                                            }
                                            ?>
                                            <div class="form-group row">
                                                <label class="col-sm-3 col-form-label"><?php echo lang('cms_nav_item_field_icon_class'); ?></label>
                                                <div class="col-sm-9">
                                                    <input type="text" id="icon_class" name="icon_class" value="<?= (!empty($getMenuItemdata->icon_class) ? $getMenuItemdata->icon_class : '' );?>"  class="form-control"  required="">
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label class="col-sm-3 col-form-label"><?php echo lang('cms_nav_item_field_open_in_new_tab'); ?></label>
                                                <div class="col-sm-1">
                                                    <div class="pretty p-icon p-smooth">
                                                        <input type="checkbox" name="open_in_new_tab" id="open_in_new_tab" value="1" <?= (!empty($getMenuItemdata->open_in_new_tab) ? 'checked' : '' );?> class="custom-control-input"/>
                                                        <div class="state p-primary">
                                                            <i class="icon fa fa-check"></i>
                                                            <label></label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <?php 
                                            $is_allow = is_action_allow('p_update_navigation');
                                            if(!empty($is_allow) && $is_allow == 1)
                                            {   
                                            $url = site_url('qm/site/'.$m_subdomain.'/cms/menu-item/delete/'.$menu_id.'/'.$getMenuItemdata->id); ?>
                                            <button type="button" data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo lang('qmcore_delete_action'); ?>"   onclick="delete_menu_item_details('<?php echo $url ; ?>')" class="btn btn-danger qm_submit_btn"><?php echo lang('qmcore_delete_action'); ?></button>
                                           
                                            <?php
                                            $url = site_url('qm/site/'.$m_subdomain.'/cms/menu-item/edit/'.$menu_id.'/'.$getMenuItemdata->id); ?>
                                            <button type="button" onclick="add_update_menu_item_details('edit_form_menu_item<?= $getMenuItemdata->id ?>','<?php echo $url  ?>')" class="btn btn-primary qm_submit_btn"><?php echo lang('qmcore_update'); ?></button>
                                            <?php 
                                            }
                                            ?>
                                        </div>
                                    </form>
                                </div> 
                                <!-- Parent accordion Code End-->
                                <?php 
                             
                                if (!empty($getChildMenuItemsdata)) 
                                {
                                ?>
                                <ol class="dd-list">
                                    <?php
                                    foreach ($getChildMenuItemsdata as $getChildMenuItemdata) 
                                    {
                                    ?>
                                        <li class="dd-item dd3-item" data-id="<?= $getChildMenuItemdata->id; ?>">
                                            <div class="accordion" id="<?= $getChildMenuItemdata->id ?>">
                                                <div class="accordion-header" role="button" data-toggle="collapse"  data-target="#menu-item-<?= $getChildMenuItemdata->id ?>">
                                                    <div class="dd-handle dd3-handle" style="margin-top:3%;margin-left:3%;"></div>
                                                    <div class="dd3-content"><?= $getChildMenuItemdata->title ?> </div>
                                                  
                                                </div>
                                                
                                                   <!-- Child accordion Code Start-->
                                                   <div class="accordion-body m-2 collapse" id="menu-item-<?= $getChildMenuItemdata->id ?>" data-parent="#accordion">
                                                    <form id="edit_form_menu_item<?= $getChildMenuItemdata->id ?>" class="needs-validation" novalidate="">
                                                        <div class="card-footer text-right">
                                                            <div class="form-group row">
                                                                <label class="col-sm-3 col-form-label"><?php echo lang('cms_nav_item_field_title'); ?></label>
                                                                <div class="col-sm-9">
                                                                    <input type="text" id="title" name="title" class="form-control" value="<?= (!empty($getChildMenuItemdata->title) ? $getChildMenuItemdata->title : '' );?>"  required="">
                                                                </div>
                                                            </div>

                                                            <div class="form-group row">
                                                                <input type="hidden" name="menu_id" value="<?php echo $menu_id ; ?>">
                                                            </div>


                                                            <div class="form-group row">
                                                                <label class="col-sm-3 col-form-label"><?php echo lang('cms_nav_item_field_desc'); ?></label>
                                                                <div class="col-sm-9">
                                                                    <textarea class="form-control" name="description" id="description"><?= (!empty($getChildMenuItemdata->description) ? $getChildMenuItemdata->description : '' );?> </textarea>
                                                                </div>
                                                            </div>


                                                            <div class="form-group row">
                                                                <label class="col-sm-3 col-form-label"><?php echo lang('cms_nav_item_field_parent_menu_item'); ?></label>
                                                                <div class="col-sm-9">
                                                                    <select class="form-control" name="parent_id" id="parent_id">
                                                                    <option value="0"><?php echo lang('qmcore_dropdown_choose_text'); ?></option>
                                                                    <?php 
                                                                    if (!empty($menu_items)) 
                                                                    {
                                                                        foreach ($menu_items as $menu_item) 
                                                                        { ?>
                                                                        <option value="<?php echo (!empty($menu_item->id) ? $menu_item->id : ''); ?>" <?php echo (!empty($getChildMenuItemdata->parent_id) && ($menu_item->id == $getChildMenuItemdata->parent_id) ? 'selected' : ''); ?>><?php echo (!empty($menu_item->title) ? $menu_item->title : ''); ?></option>
                                                                    <?php 
                                                                        }
                                                                    } ?>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <?php 
                                                            if (!empty($getChildMenuItemdata->link_type)) 
                                                            {
                                                            ?>
                                                            <div class="form-group row">
                                                                <label class="col-sm-3 col-form-label"><?php echo lang('cms_nav_item_field_link'); ?></label>
                                                                <div class="col-sm-9 link_selected">
                                                                    <input type="text" id="link" name="link" class="form-control" value="<?= (!empty($getChildMenuItemdata->link) ? $getChildMenuItemdata->link : '' );?>"  required="">
                                                                </div>
                                                            </div>
                                                            <?php 
                                                            }
                                                            ?>
                                                            <div class="form-group row">
                                                                <label class="col-sm-3 col-form-label"><?php echo lang('cms_nav_item_field_icon_class'); ?></label>
                                                                <div class="col-sm-9">
                                                                    <input type="text" id="icon_class" name="icon_class" value="<?= (!empty($getChildMenuItemdata->icon_class) ? $getChildMenuItemdata->icon_class : '' );?>"  class="form-control"  required="">
                                                                </div>
                                                            </div>
                                                            <div class="form-group row">
                                                                <label class="col-sm-3 col-form-label"><?php echo lang('cms_nav_item_field_open_in_new_tab'); ?></label>
                                                                <div class="col-sm-1">
                                                                    <div class="pretty p-icon p-smooth">
                                                                        <input type="checkbox" name="open_in_new_tab" id="open_in_new_tab" value="1" <?= (!empty($getChildMenuItemdata->open_in_new_tab) ? 'checked' : '' );?> class="custom-control-input"/>
                                                                        <div class="state p-primary">
                                                                            <i class="icon fa fa-check"></i>
                                                                            <label></label>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <?php  $url = site_url('qm/site/'.$m_subdomain.'/cms/menu-item/delete/'.$menu_id.'/'.$getChildMenuItemdata->id); ?>
                                                            <button type="button" data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo lang('qmcore_delete_action'); ?>"   onclick="delete_menu_item_details('<?php echo $url ; ?>')" class="btn btn-danger qm_submit_btn"><?php echo lang('qmcore_delete_action'); ?></button>
                                                            <?php  $url = site_url('qm/site/'.$m_subdomain.'/cms/menu-item/edit/'.$menu_id.'/'.$getChildMenuItemdata->id); ?>
                                                            <button type="button" onclick="add_update_menu_item_details('edit_form_menu_item<?= $getChildMenuItemdata->id ?>','<?php echo $url  ?>')" class="btn btn-primary qm_submit_btn"><?php echo lang('qmcore_update'); ?></button>
                                                        </div>
                                                    </form>
                                                </div>
                                                <!-- Child accordion Code End-->
                                            </div>
                                        </li>
                                    <?php 
                                    }
                                    ?>
                                </ol>
                                <?php 
                                }
                                ?>
                        </li>
                    <?php
                            }
                        }
                    ?>

                    </ol>
               
            </div>
        </div>
            </div>
        </div>
        
    </div>
</div>
<script>
function submitMenudetailsDetailsForm() 
{
    var menu_name = $('#menu_name').val();
    if(menu_name != '')
    {
        $("#add_edit_form_menu").submit();
    }
}

function add_new_menu_details(form_id, url)
{
    var data = new FormData(document.getElementById(form_id));
    $('.qm_submit_btn').addClass('btn-progress disabled');
    $.ajax({
        url: url,
        type: 'POST',
        processData: false,
        contentType: false,
        dataType: 'JSON',
        data: data,
        success: function (data)
        {
            if (data.status == 400)
            {
                error_message(data.msg, data.msg_type);
            }

            if (data.status == 401)
            {
                error_message(data.msg, data.msg_type, data.url);
            }
        

            if (data.status == 200)
            {
                // $(".select_menu_list").load(location.href + " .select_menu_list");
                // setTimeout( function(){ 
                // $('#selectMenuToAddEdit option[value="'+data.menu_id+'"]').attr("selected", "selected");
                // }  , 500 );
                success_message(data.msg, data.msg_type);

                
            }
            if (data.status == 201)
            {
                var r_url = data.url;

                success_message(data.msg, data.msg_type, 1, r_url);
            }

            $('.qm_submit_btn').removeClass('btn-progress disabled');
        }
    });
}


$(document).ready(function()
{
    var updateOutput = () => function(e)
    {
        var list   = e.length ? e : $(e.target),
            output = list.data('output');
        if (window.JSON) {

            var menu_data= { menu_data : window.JSON.stringify(list.nestable('serialize'))};

            $.ajax({
                url: '<?php echo base_url(); ?>/cms/menu/changeMenuLevel/<?= $menu_id ?>',
                type: 'post',
                data: menu_data,
                dataType: 'JSON',
                success: function (data)
                {
                   
                    if (data.status == 400)
                    {
                        success_message(data.msg, data.msg_type);
                    }
                }
            });

        } 
        else 
        {
            output.val('JSON browser support required for this demo.');
        }
    };
 
    updateOutput($('#nestable3').data('output', $('#nestable3-output')));

    // activate Nestable for list 2
    $('#nestable3').nestable({
        maxDepth : 2,
        group: 1
    })
    .on('change', updateOutput()).on('drop', updateOutput());


});
</script>
