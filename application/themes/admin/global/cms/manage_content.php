<link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/global/bundles/codemirror/theme/lucario.css">
<?php $selected_lang_code = (!empty($this->uri->segment(1)) ? $this->uri->segment(1)  : 'inter'); ?>
<style type="text/css">
.cf:after { visibility: hidden; display: block; font-size: 0; content: " "; clear: both; height: 0; }
* html .cf { zoom: 1; }
*:first-child+html .cf { zoom: 1; }

.active_focus_keyword {
  background-color: #54ca68!important;
}

/**
 * Nestable
 */

.dd { position: relative; display: block; margin: 0; padding: 0; /*max-width: 600px;*/ list-style: none; font-size: 13px; line-height: 20px; }

.dd-list { display: block; position: relative; margin: 0; padding: 0; list-style: none; }
.dd-list .dd-list { padding-left: 30px; }
.dd-collapsed .dd-list { display: none; }

.dd-item,
.dd-empty,
.dd-placeholder { display: block; position: relative; margin: 0; padding: 0; min-height: 20px; font-size: 13px; line-height: 20px; }

.dd-handle { display: block; height: 100%; margin: 5px 0; padding: 5px 10px; color: #333; text-decoration: none; font-weight: bold; border: 1px solid #ccc;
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
 * Nestable Draggable Handles
 */

.dd3-content { display: block; /*height: 30px;*/ margin: 5px 0; padding: 10px 10px 10px 40px; color: #333; text-decoration: none; font-weight: bold; border: 1px solid #ccc;
    background: #fafafa;
    background: -webkit-linear-gradient(top, #fafafa 0%, #eee 100%);
    background:    -moz-linear-gradient(top, #fafafa 0%, #eee 100%);
    background:         linear-gradient(top, #fafafa 0%, #eee 100%);
    -webkit-border-radius: 3px;
            border-radius: 3px;
    box-sizing: border-box; -moz-box-sizing: border-box;
}
.dd3-content:hover { color: #2ea8e5; background: #fff; }

.dd-dragel > .dd3-item > .dd3-content { margin: 0; }

.dd3-item > button { margin-left: 30px; }

.dd3-handle { position: absolute; margin: 0; left: 0; top: 0; bottom: 0; height: auto; cursor: pointer; width: 30px; text-indent: 100%; white-space: nowrap; overflow: hidden;
   /* border: 1px solid #aaa;*/
    background: #fafafa;
    background: -webkit-linear-gradient(top, #ddd 0%, #bbb 100%);
    background:    -moz-linear-gradient(top, #ddd 0%, #bbb 100%);
    background:         linear-gradient(top, #ddd 0%, #bbb 100%);
   /* border-top-right-radius: 0;
    border-bottom-right-radius: 0;*/
}
.dd3-handle:before { content: '≡'; display: block; position: absolute; left: 0; top: 3px; width: 100%; text-align: center; text-indent: 0; color: #5b6b7c; font-size: 20px; font-weight: normal; }
.dd3-handle:hover { background: #ddd; }
.show { display: block; }

.tox-statusbar__branding {
    display: none !important;
}

.tox-promotion {
    display: none !important;
}
</style>

<div class="cf nestable-lists">
    <div class="dd" id="nestable">
    </div>
</div>



<div class="main-content">
    <section class="section">
        <div class="section-body mgv-post-editor">
            <div class="mgv-post-heading">
                <h1 class="mgv-wrap-title">
                    <?php echo lang('qmcore_edit_action'); ?> <?php echo lang($content_type_data->content_type); ?>
                    <?php $is_allow = is_action_allow('p_add_new_content','CMS');
                    if(!empty($is_allow) && $is_allow == 1) { ?>
                    <a href="<?php echo site_url('qm/site/'.$m_subdomain.'/cms/'.$content_type_key.'/add-new'); ?>" class="page-title-action"><?php echo lang('qmcore_add_new'); ?></a>
                    <?php } ?>
                </h1>
                <div class="mgv-post-toolbar">
                    <a class="btn btn-secondary" href="<?= site_url('qm/site/'.$m_subdomain.'/cms/'.$content_type_key) ?>"><?= lang('qmcore_back_to_list') ?></a>
                    <?php 
                        if (!empty($content_type_key) && strtolower($content_type_key) != 'header' && strtolower($content_type_key) != 'footer' && strtolower($content_type_key) != 'sidebar') 
                        {
                            if (!empty($edit_data->content_format) && ($edit_data->content_format != 'WEB_STORY')) 
                            {
                    ?>
                    <a class="btn btn-secondary" href="javascript:void(0)" onclick="createUpdateCombineCSS('<?= site_url('qm/site/'.$m_subdomain.'/cms/create-combine-css/'.$edit_data->id); ?>')"><?= lang('cms_content_generate_combined_css') ?></a>
                    <?php 
                            }
                    ?>
                    <?php $mgv_preview_url = mgv_content_permalink($edit_data, TRUE); ?>
                    <a class="btn btn-secondary content_url_preview" target="_blank" href="<?= htmlspecialchars($mgv_preview_url); ?>"><?= lang('cms_content_preview') ?></a>
                    <?php 
                        }
                    ?>
                </div>
            </div>
            <div class="row mgv-post-body">
                <div class="col-12 col-lg-8 mgv-post-body-content">
                    <div class="card mgv-post-main">
                        <div class="card-body">
                          


                                
                                    <!-- <div class="row">
                                        <div class="col-12 col-md-8 col-lg-8">
                                            <div class="col-12 col-md-12 col-lg-12"> -->
                                                <form id="update_content_basic_details" class="needs-validation" novalidate="">
                                                    <div class="form-group mgv-titlediv">
                                                        <input type="hidden" name="redirect_url"  value="<?= $_SERVER['REQUEST_URI']; ?>" class="form-control">
                                                        <label class="screen-reader-text" for="title"><?php echo lang('cms_content_field_title'); ?></label>
                                                        <input type="text" id="title" onchange="show_title_edit()"  name="title" class="form-control mgv-post-title" placeholder="<?php echo lang('cms_content_field_title'); ?>" value="<?php echo (isset($edit_data->{$title_column}) ? htmlspecialchars($edit_data->{$title_column})  : ''); ?>"  required="" autocomplete="off">
                                                    </div>
                                                    <?php  $url = base_url(get_lang().'/cms/content/update_content_basic_details/'.$m_subdomain.'/'.$edit_data->id); ?>
                                                    <?php 
                                                    if (!empty($edit_data->content_format) &&  ($edit_data->content_format == 'PAGE' || $edit_data->content_format == 'WEB_STORY')) 
                                                    { ?>
                                                    <div class="form-group title_edit_button hide float-right">
                                                        <div class="d-flex w-100">
                                                        <a href="javascript:void(0)" onclick="add_update_title_slug_details('update_content_basic_details','<?php echo $url  ?>')"  class="btn-primary btn-sm mt-2 mr-2 ml-2"><?php echo lang('qmcore_update'); ?></a> <a href="javascript:void(0)" class="btn-sm btn-danger mt-2 ml-1" onclick="reset_title_edit()"><?php echo lang('qmcore_cancel_action') ?></a>
                                                        </div>
                                                    </div>
                                                    <?php 
                                                    }
                                                    ?>
                                                    <?php 
                                                    if (!empty($content_type_data->allow_slug)) 
                                                    {
                                                    ?>
                                                    <?php
                                                    $mgv_permalink_editor = mgv_content_permalink_editor($edit_data);
                                                    $mgv_can_edit_slug = !empty($mgv_permalink_editor['uses_slug']) && empty($edit_data->homepage);
                                                    $mgv_permalink_label = function_exists('mgv_permalink_editor_label') ? mgv_permalink_editor_label() : 'Permalink';
                                                    $mgv_ok_label = lang('qmcore_ok_action');
                                                    if ($mgv_ok_label === 'qmcore_ok_action' || $mgv_ok_label === '' || $mgv_ok_label === FALSE) {
                                                      $mgv_ok_label = 'OK';
                                                    }
                                                    ?>
                                                    <div class="form-group mgv-edit-slug-box" id="edit-slug-box">
                                                        <strong><?php echo htmlspecialchars($mgv_permalink_label); ?>:</strong>
                                                        <span id="sample-permalink" class="edit_slug_link">
                                                            <a class="content_url_slug" target="_blank" href="<?php echo htmlspecialchars($mgv_permalink_editor['url']); ?>"><?php
                                                              if ($mgv_can_edit_slug) {
                                                                echo htmlspecialchars($mgv_permalink_editor['prefix']);
                                                                echo '<span id="editable-post-name">'.htmlspecialchars($edit_data->slug).'</span>';
                                                                echo htmlspecialchars($mgv_permalink_editor['suffix']);
                                                              } else {
                                                                echo htmlspecialchars($mgv_permalink_editor['url']);
                                                              }
                                                            ?></a>
                                                        </span>
                                                        <?php if ($mgv_can_edit_slug) { ?>
                                                        <span id="edit-slug-buttons" class="edit_slug_link">
                                                            <button type="button" class="button edit-slug" onclick="edit_slug_input_show()" aria-label="<?php echo htmlspecialchars(lang('qmcore_edit_action').' '.$mgv_permalink_label); ?>"><?php echo lang('qmcore_edit_action'); ?></button>
                                                        </span>
                                                        <span id="editable-permalink" class="edit_slug_input hide">
                                                            <span class="mgv-permalink-prefix"><?php echo htmlspecialchars($mgv_permalink_editor['prefix']); ?></span><input type="text" name="slug" id="slug" class="new-post-slug" value="<?php echo htmlspecialchars(isset($edit_data->slug) ? $edit_data->slug : ''); ?>" autocomplete="off"><span class="mgv-permalink-suffix"><?php echo htmlspecialchars($mgv_permalink_editor['suffix']); ?></span>
                                                            <?php $url = base_url(get_lang().'/cms/content/update_content_basic_details/'.$m_subdomain.'/'.$edit_data->id); ?>
                                                            <button type="button" class="button save" onclick="add_update_title_slug_details('update_content_basic_details','<?php echo $url; ?>')"><?php echo htmlspecialchars($mgv_ok_label); ?></button>
                                                            <button type="button" class="button cancel" onclick="reset_slug_edit()"><?php echo lang('qmcore_cancel_action'); ?></button>
                                                        </span>
                                                        <?php } else { ?>
                                                        <input type="hidden" name="slug" id="slug" value="<?php echo htmlspecialchars(isset($edit_data->slug) ? $edit_data->slug : ''); ?>">
                                                        <?php } ?>
                                                    </div>
                                                    <?php 
                                                    }
                                                    ?>
                                                </form>
                                            <!-- </div> 
                                        </div> -->
                                        <?php 
                                        if (!empty($edit_data->content_format) && ($edit_data->content_format == 'BLOG' || $edit_data->content_format == 'DOCUMENTATION')) 
                                        {
                                        ?>
                                        <form id="update_content_content_format" class="needs-validation" novalidate="">
                                                <div class="form-group row">
                                                    <div class="col-sm-12">
                                                        <textarea class="form-control tinymce-editor tinymce-editor-text" id="content_description_<?= $edit_data->id ?>" style="height: 200px;" name="content_description"><?= (!empty($edit_data->{$description_column}) ? $edit_data->{$description_column} : '' ); ?></textarea>
                                                    </div>
                                                </div>
                                            <?php
                                            if (!empty($edit_data->content_format) && $edit_data->content_format == 'BLOG')
                                            {
                                            ?>
                                                <div class="form-group">
                                                    <label class="col-form-label"><?= lang('cms_content_field_short_desc'); ?></label>
                                                    
                                                        <textarea id="short_description" name="short_description" class="form-control" required=""> <?= (!empty($edit_data->{$short_description_column}) ? $edit_data->{$short_description_column} : '' ) ?></textarea>
                        
                                                </div>
                                            <?php  
                                            }
                                            ?>
                                            </form>
                                        <?php
                                        }
                                   
                                        if (!empty($edit_data->content_format) && ($edit_data->content_format == 'PAGE')) 
                                        {
                                                
                                        ?> 
                                            <form id="update_page_meta" class="needs-validation mgv-page-builder" novalidate="">
                                                <?php
                                                $mgv_builder_position = ((strtolower($content_type_key) == 'header' || strtolower($content_type_key) == 'footer' || strtolower($content_type_key) == 'left_sidebar' || strtolower($content_type_key) == 'right_sidebar') ? $content_type_key : 'CONTENT');
                                                $mgv_builder_component_position = ((strtolower($content_type_key) == 'header' || strtolower($content_type_key) == 'footer' || strtolower($content_type_key) == 'left_sidebar' || strtolower($content_type_key) == 'right_sidebar') ? strtoupper($content_type_key) : 'CONTENT');
                                                ?>
                                                <div class="mgv-page-builder-toolbar">
                                                    <div>
                                                        <strong><?php echo lang('cms_content_row_structure'); ?></strong>
                                                        <p><?php echo lang('cms_content_add_row'); ?></p>
                                                    </div>
                                                    <a href="javascript:void(0)" data-toggle="tooltip" data-placement="top" title="" onclick="addContentRowModel('<?php echo (isset($edit_data->id) ? $edit_data->id  : ''); ?>','<?php echo $mgv_builder_position; ?>','<?php echo  $m_subdomain; ?>');" data-original-title="<?php echo lang('cms_content_add_row'); ?>" class="btn btn-primary">
                                                        <?php echo lang('cms_content_add_row'); ?>
                                                    </a>
                                                </div>

                                                        <ol class="dd-list row_position nestableContentRowContent">
                                                        <?php 
                                                        if (!empty($content_row_sections)) 
                                                        {

                                                            $x= 1;
                                                            foreach ($content_row_sections as $content_row_section) 
                                                            { 
                                                                $mgv_row_columns = !empty($content_row_section->no_of_columns) ? (int) $content_row_section->no_of_columns : 1;
                                                            ?>
                                                                <li class="dd-item dd3-item accordion mgv-builder-row" id="<?= $content_row_section->id ?>" data-id="<?= $content_row_section->id ?>" data-columns="<?= $mgv_row_columns ?>">
                                                                    <div class="dd-handl dd3-handle" title="Drag to reorder"></div>
                                                                    <div class="dd3-content mgv-builder-row-head">
                                                                        <div class="mgv-builder-row-meta">
                                                                            <strong>Row <?php echo $x; ?></strong>
                                                                            <span class="mgv-col-badge"><?php echo $mgv_row_columns; ?> <?php echo ($mgv_row_columns === 1 ? 'column' : 'columns'); ?></span>
                                                                            <span class="mgv-col-preview" aria-hidden="true">
                                                                                <?php
                                                                                for ($mgv_col_i = 1; $mgv_col_i <= $mgv_row_columns; $mgv_col_i++) {
                                                                                    $mgv_col_class = !empty($content_row_section->{'col_'.$mgv_col_i}) ? $content_row_section->{'col_'.$mgv_col_i} : '';
                                                                                    $mgv_col_span = 12;
                                                                                    if (!empty($mgv_col_class) && preg_match('/(\d+)\s*$/', $mgv_col_class, $mgv_col_match)) {
                                                                                        $mgv_col_span = max(1, min(12, (int) $mgv_col_match[1]));
                                                                                    } else {
                                                                                        $mgv_col_span = max(1, (int) floor(12 / $mgv_row_columns));
                                                                                    }
                                                                                    echo '<span class="mgv-col-preview-bar" style="flex:'.$mgv_col_span.' 1 0"></span>';
                                                                                }
                                                                                ?>
                                                                            </span>
                                                                            <div class="pretty p-switch">
                                                                                <input type="checkbox" name="status_content_row" <?php echo (($content_row_section->status == 1 ) ? 'checked' : ''); ?> onchange="content_row_status_change('<?php echo $content_row_section->id;  ?>');" id="status_content_row<?php echo $content_row_section->id;  ?>"/>
                                                                                <div class="state p-primary">
                                                                                    <label></label>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="mgv-builder-row-actions">
                                                                            <a href="javascript:void(0)" data-toggle="tooltip" data-placement="top" title="" onclick="addComponentsModel('<?php echo (isset($edit_data->id) ? $edit_data->id  : ''); ?>','<?php echo $mgv_builder_component_position; ?>','<?php echo  $m_subdomain; ?>','<?= $content_row_section->id; ?>');" data-original-title="<?php echo lang('cms_content_add_component'); ?>" class="btn btn-secondary btn-sm"><?php echo lang('cms_content_add_component'); ?></a>
                                                                            <a href="javascript:void(0)" data-toggle="tooltip" data-placement="top" title="" onclick="editContentRowModel('<?= (isset($edit_data->id) ? $edit_data->id  : ''); ?>','<?php echo $mgv_builder_component_position; ?>','<?= $m_subdomain; ?>','<?= $content_row_section->id; ?>');" data-original-title="<?php echo lang('cms_content_edit_row'); ?>" class="btn btn-secondary btn-sm"><?php echo lang('cms_content_edit_row'); ?></a>
                                                                            <a href="javascript:void(0)" data-toggle="tooltip" data-placement="top" title="" onclick="viewRowColorSchemaDetailsModel('<?php echo (isset($content_row_section->id) ? $content_row_section->id  : ''); ?>','<?php echo  $this->encryption->encrypt($site_details->id); ?>');" data-original-title="<?php echo lang('qmcore_edit_action').' '. lang('cms_content_action_color_schemes') ; ?>" class="btn btn-secondary btn-sm"><?php echo lang('qmcore_edit_action').' '. lang('cms_content_action_color_schemes'); ?></a>
                                                                            <?php  $url = base_url('cms/content/delete_content_row/'.$m_subdomain.'/'.$content_row_section->id); ?>
                                                                            <a href="javascript:void(0)" data-toggle="tooltip" data-placement="top" title="" onclick="delete_details('<?= $url ?>')" data-original-title="<?php echo lang('cms_content_delete_row'); ?>" class="btn btn-danger btn-sm"><?php echo lang('cms_content_delete_row'); ?></a>
                                                                        </div>
                                                                    </div>
                                                                    <div class="cf nestable-lists">
                                                                        <div class="dd" id="nestableContentRowContent<?= $content_row_section->id ?>">
                                                                            <ol class="dd-list">

                                                                                <?php
                                                                                $component_sections = $this->content_model->contentComponentList($id,$site_details,$content_row_section->id);
                                                                                if(!empty($component_sections))
                                                                                { 
                                                                                    $mgv_component_index = 0;
                                                                                    foreach ($component_sections as $component_section) 
                                                                                    { 
                                                                                        $mgv_component_index++;
                                                                                        $mgv_component_column = (($mgv_component_index - 1) % max(1, $mgv_row_columns)) + 1; 

                                                                                    
                                                                                        $component_content_title = $this->db->where('content_component_id',$component_section->id)->where('display_field','1')->get('content_component_meta')->row_array();
                                                                                        $component_content_title_data = !empty($component_content_title['comp_meta_value_'.$selected_lang_code]) ? $component_content_title['comp_meta_value_'.$selected_lang_code] : '';

                                                                                        $component_content_title_decode = '';
                                                                                        if (!empty($component_content_title_data)) 
                                                                                        {
                                                                                        $component_content_title_decode = json_decode($component_content_title_data,true);
                                                                                        }

                                                                                    ?>
                                                                                        <li class="dd-item dd3-item mgv-builder-component" data-id="<?= $component_section->id ?>">
                                                                                                <div class="dd-handle dd3-handle" title="Drag to reorder"></div>
                                                                                                <div class="dd3-content mgv-builder-component-body">
                                                                                                    <div class="mgv-builder-component-top">
                                                                                                        <span class="mgv-col-badge">Column <?php echo $mgv_component_column; ?></span>
                                                                                                        <div class="pretty p-switch">
                                                                                                            <input type="checkbox" name="status" <?php echo (($component_section->status == 1 ) ? 'checked' : ''); ?> onchange="content_component_status_change('<?php echo $component_section->id;  ?>');" id="status<?php echo $component_section->id;  ?>"/>
                                                                                                            <div class="state p-primary">
                                                                                                                <label></label>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <div class="mgv-builder-component-title">


                                                                                                    <?php 
                                                                                                    if (!empty($component_content_title_decode['menu_data'])) 
                                                                                                    {
                                                                                                        
                                                                                                        
                                                                                                        echo (!empty($component_content_title_decode['menu_data']['menu_name']) ? $component_content_title_decode['menu_data']['menu_name'] : '').' ( '.(isset($component_section->component_title_key) ? ucfirst(lang($component_section->component_title_key)) : '').' ) '; 
                                                                                                    }
                                                                                                    else
                                                                                                    {
                                                                                                        if (!empty($component_content_title_decode)) 
                                                                                                        {
                                                                                                           
                                                                                                            echo (!empty($component_content_title_decode) ? (is_string($component_content_title_decode) ? $component_content_title_decode : '' ) : '' ).' ( '.(isset($component_section->component_title_key) ? ucfirst(lang($component_section->component_title_key)) : '').' ) ';
                                                                                                           
                                                                                                        }
                                                                                                        else
                                                                                                        {
                                                                                                            echo (isset($component_section->component_title_key) ? ucfirst(lang($component_section->component_title_key)) : '');
                                                                                                        }
                                                                                                    
                                                                                                    }
                                                                                                    ?>
                                                                                                    </div>
                                                                                                    <div class="mgv-builder-component-actions">
                                                                                                    <a href="javascript:void(0)" onclick="viewContentComponentsEditdetailsModel('<?php echo (isset($edit_data->id) ? $edit_data->id  : ''); ?>','<?php echo (isset($component_section->id) ? $component_section->id  : ''); ?>','<?php echo (isset($component_section->component_key) ? trim($component_section->component_key)  : ''); ?>','<?php echo  $m_subdomain; ?>');" ><?php echo lang('qmcore_edit_action'); ?>  <?php echo   ((count($get_languages) > '1') ? '-'.(!empty($get_selected_language->language_name) ? $get_selected_language->language_name : 'International') : '') ; ?></a>
                                                                                                    <a  href="javascript:void(0)" onclick="viewColorSchemaDetailsModel('<?php echo (isset($component_section->id) ? $component_section->id  : ''); ?>','<?php echo  $this->encryption->encrypt($site_details->id); ?>');"><?php echo lang('qmcore_edit_action').' '. lang('cms_content_action_color_schemes') ; ?></a>
                                                                                                    <?php  $url = base_url('cms/content/delete_content_component/'.$m_subdomain.'/'.$component_section->id.'/'.$edit_data->id); ?>
                                                                                                    <a href="javascript:void(0)"  onclick="delete_details('<?php echo $url ; ?>')" class="text-danger"><?php echo lang('qmcore_delete_action'); ?></a>
                                                                                                    </div>
                                                                                                    <div class="mgv-builder-component-colors">



                                                                                                    <?php 
                                                                                                    if (!empty($component_section->background_color)) 
                                                                                                    {
                                                                                                    ?>
                                                                                                    <i class="fas fa mgv-color-swatch" style="background-color: <?php echo $component_section->background_color; ?>"></i>
                                                                                                    <?php
                                                                                                    }
                                                                                                    ?>
                                                                                                    <?php 
                                                                                                    if (!empty($component_section->background_gradient_color)) 
                                                                                                    {
                                                                                                    ?>
                                                                                                    <i class="fas fa mgv-color-swatch" style="background-color: <?php echo $component_section->background_gradient_color; ?>"></i>
                                                                                                    <?php
                                                                                                    }
                                                                                                    ?>
                                                                                                    <?php 
                                                                                                    if (!empty($component_section->text_color)) 
                                                                                                    {
                                                                                                    ?>
                                                                                                    <i class="fas fa mgv-color-swatch" style="background-color: <?php echo $component_section->text_color; ?>"></i>
                                                                                                    <?php
                                                                                                    }
                                                                                                    ?>
                                                                                                    <?php 
                                                                                                    if (!empty($component_section->solid_button_background_color)) 
                                                                                                    {
                                                                                                    ?>
                                                                                                    <i class="fas fa mgv-color-swatch" style="background-color: <?php echo $component_section->solid_button_background_color; ?>"></i>
                                                                                                    <?php
                                                                                                    }
                                                                                                    ?>
                                                                                                    <?php 
                                                                                                    if (!empty($component_section->solid_button_label_color)) 
                                                                                                    {
                                                                                                    ?>
                                                                                                    <i class="fas fa mgv-color-swatch" style="background-color: <?php echo $component_section->solid_button_label_color; ?>"></i>
                                                                                                    <?php
                                                                                                    }
                                                                                                    ?>
                                                                                                    <?php 
                                                                                                    if (!empty($component_section->outline_button_color)) 
                                                                                                    {
                                                                                                    ?>
                                                                                                    <i class="fas fa mgv-color-swatch" style="background-color: <?php echo $component_section->outline_button_color; ?>"></i>
                                                                                                    <?php
                                                                                                    }
                                                                                                    ?>
                                                                                                        <?php 
                                                                                                    if (!empty($component_section->shadow_color)) 
                                                                                                    {
                                                                                                    ?>
                                                                                                    <i class="fas fa mgv-color-swatch" style="background-color: <?php echo $component_section->shadow_color; ?>"></i>
                                                                                                    <?php
                                                                                                    }
                                                                                                    ?>
                                                                                                    </div>
                                                                                                </div>
                                                                                        </li>
                                                                                    <?php 
                                                                                    }
                                                                                }else{
                                                                                    ?>
                                                                                    <li class="dd-item mgv-builder-empty">
                                                                                        <a href="javascript:void(0)" onclick="addComponentsModel('<?php echo (isset($edit_data->id) ? $edit_data->id  : ''); ?>','<?php echo $mgv_builder_component_position; ?>','<?php echo  $m_subdomain; ?>','<?= $content_row_section->id; ?>');" class="btn btn-secondary btn-sm"><?php echo lang('cms_content_add_component'); ?></a>
                                                                                    </li>
                                                                                    <?php
                                                                                } ?>
                                                                            </ol>
                                                                        </div>
                                                                    </div>
                                                                </li>

                                                                <?php
                                                            $x++;  
                                                            }
                                                        }
                                                        ?>
                                                        </ol>
                                                        <?php if (empty($content_row_sections)) { ?>
                                                        <div class="mgv-builder-empty mgv-builder-empty-page">
                                                            <a href="javascript:void(0)" onclick="addContentRowModel('<?php echo (isset($edit_data->id) ? $edit_data->id  : ''); ?>','<?php echo $mgv_builder_position; ?>','<?php echo  $m_subdomain; ?>');" class="btn btn-primary"><?php echo lang('cms_content_add_row'); ?></a>
                                                        </div>
                                                        <?php } ?>
                                                    
                                            </form>
                                            <?php 
                                            } 
                                            ?>
                                        </div>
                                
                                    </div>
                              
                        
                    <?php
                    if (!empty($edit_data->content_format) && ($edit_data->content_format == 'WEB_STORY')) 
                                        {
                                        ?>
                                        <div class="card">
                                            <div class="card-header">
                                                <h4><?php echo lang('cms_ws_slides'); ?>   <a href="javascript:void(0)" onclick="addWebStorySlidesModel('<?= (isset($edit_data->id) ? $edit_data->id  : ''); ?>');" data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo lang('cms_ws_add_slide'); ?>"  class="btn-primary btn-sm btn-icon"><i class="fa fa-plus"></i></a></h4>
                                            </div>  
                                            <div class="card-body p-2">
                                                <table class="table table-bordered table-striped">
                                                    <thead>
                                                        <th><?php echo lang('cms_ws_image') ?></th>
                                                        <th><?php echo lang('cms_ws') ?></th>
                                                    </thead>
                                                  <tbody>
                                                <?php 
                                                $web_story_slides = $this->db->where('content_id',$edit_data->id)->order_by('slide_order','asc')->get('web_story_slides')->result();
                                                if (!empty($web_story_slides)) 
                                                {
                                                    $x=1;
                                                    foreach ($web_story_slides as $web_story_slide) 
                                                    {
                                                                
                                                    ?>

                                                    <tr>
                                                        <td>
                                                            <div class="pretty p-switch">
                                                                <input type="checkbox" name="ws_status" <?= (!empty($web_story_slide->status) ? 'checked' : '') ?> onchange="ws_status_change('<?= $web_story_slide->id ?>');" id="ws_status<?= $web_story_slide->id ?>">
                                                                <div class="state p-primary">
                                                                    <label></label>
                                                                </div>
                                                            </div>
                                                            <a target="_blank" href="<?php echo (isset($web_story_slide->ws_image) ? getImageUrlByImageId($web_story_slide->ws_image,get_site_folder()) : base_url().'assets/admin/global/img/no-image.jpg') ; ?>">
                                                                <img alt="image" src="<?php echo (isset($web_story_slide->ws_image) ? getImageUrlByImageId($web_story_slide->ws_image,get_site_folder()) : base_url().'assets/admin/global/img/no-image.jpg') ; ?>" width="60" data-toggle="tooltip" title="" data-original-title="<?= $web_story_slide->title ?>" class="mt-3 mb-3 ml-2">
                                                            </a>
                                                        </td>
                                                        <td>
                                                            <h6 class="mt-3"><?php echo (!empty($web_story_slide->title) ? ucfirst($web_story_slide->title) : ''); ?></h6>
                                                            <span>
                                                                <?= $web_story_slide->description ?>
                                                            </span>

                                                        <div class="table-links">

                                                            <a href="javascript:void(0)" onclick="editWebStorySlidesModel('<?= (isset($edit_data->id) ? $edit_data->id  : ''); ?>','<?= $web_story_slide->id ?>');"><?php echo lang('qmcore_edit_action'); ?></a>
                                                            <div class="bullet"></div>
                                                            <?php  $url = base_url('cms/content/ws_slide_delete/'.$web_story_slide->id); ?>
                                                            <a href="javascript:void" onclick="delete_details('<?php echo $url ; ?>')"><?php echo lang('qmcore_delete_action'); ?></a>
                                                        </div>
                                                      </td>
                                                  </tr>
                                                <?php 
                                                $x++;
                                                    }
                                                }
                                                ?>
                                                    </tbody>
                                                </table>
                                            </div> 
                                        </div>
                                        <?php    
                                        }
                                        ?>

                <?php
                    if(!empty($content_type_data->allow_meta_fields)){
                        $mgv_seo_favicon = $this->setting_model->getAdminFavicon(!empty($site_details->id) ? $site_details->id : '');
                        $mgv_seo_favicon_url = !empty($mgv_seo_favicon) ? base_url().getImageData(get_site_folder(!empty($site_details->id) ? $site_details->id : ''), $mgv_seo_favicon) : base_url('assets/defaults/mg-favicon.png');
                        $mgv_seo_site_name = !empty($site_details->title) ? lang($site_details->title) : 'MGV Site';
                        $mgv_seo_preview_url = mgv_content_permalink($edit_data);
                        $mgv_seo_preview_title = (!empty($edit_data->{$meta_title_column}) ? lang($edit_data->{$meta_title_column})  : (!empty($edit_data->{$title_column}) ? $edit_data->{$title_column} : ''));
                        $mgv_seo_preview_description = (!empty($edit_data->{$meta_description_column}) ? strip_tags($edit_data->{$meta_description_column}) : (!empty($edit_data->{$description_column}) ? strip_tags(substr($edit_data->{$description_column},0,160)) : ''));
                ?>  
                                        
                    <div class="card mgv-seo-metabox">
                        <div class="card-header">
                            <h4><?php echo lang('cms_content_seo_title') ?></h4>
                        </div>
                        <div class="card-body">
                            <div class="mgv-seo-tabs" role="tablist">
                                <button type="button" class="mgv-seo-tab is-active" data-seo-tab="seo" role="tab" aria-selected="true"><?php echo lang('cms_content_seo_tab'); ?></button>
                                <button type="button" class="mgv-seo-tab" data-seo-tab="readability" role="tab" aria-selected="false"><?php echo lang('cms_content_readability_tab'); ?></button>
                                <button type="button" class="mgv-seo-tab" data-seo-tab="advanced" role="tab" aria-selected="false"><?php echo lang('cms_content_advanced'); ?></button>
                            </div>

                            <div class="mgv-seo-tab-panel is-active" data-seo-panel="seo">
                                <div class="form-group mgv-seo-keyphrase">
                                    <label for="focus_keyword_seo"><?php echo lang('cms_content_focus_keywords') ?></label>
                                    <p class="mgv-seo-help"><?php echo lang('cms_content_focus_keyphrase_help'); ?></p>
                                    <?php
                                        $mgv_focus_keyword = '';
                                        if (!empty($edit_data->focus_keywords)) {
                                            $mgv_focus_keyword_parts = explode(',', $edit_data->focus_keywords);
                                            $mgv_focus_keyword = trim($mgv_focus_keyword_parts[0]);
                                        }
                                    ?>
                                    <input type="text" name="focus_keyword_seo" id="focus_keyword_seo" value="<?= htmlspecialchars($mgv_focus_keyword); ?>" class="form-control" maxlength="191" autocomplete="off">
                                </div>

                                <div class="mgv-seo-preview is-desktop">
                                    <div class="mgv-seo-preview-head">
                                        <strong><?php echo lang('cms_content_google_preview'); ?></strong>
                                        <div class="mgv-seo-devices" role="group" aria-label="<?php echo htmlspecialchars(lang('cms_content_google_preview')); ?>">
                                            <button type="button" class="mgv-seo-device" data-mode="mobile"><?php echo lang('cms_content_mobile_result'); ?></button>
                                            <button type="button" class="mgv-seo-device is-active" data-mode="desktop"><?php echo lang('cms_content_desktop_result'); ?></button>
                                        </div>
                                    </div>
                                    <div class="mgv-seo-snippet">
                                        <div class="mgv-seo-snippet-site">
                                            <img src="<?php echo $mgv_seo_favicon_url; ?>" alt="">
                                            <div>
                                                <span class="mgv-seo-snippet-name"><?php echo htmlspecialchars($mgv_seo_site_name); ?></span>
                                                <span id="seo_meta_url"><?= $mgv_seo_preview_url; ?></span>
                                            </div>
                                        </div>
                                        <div id="seo_meta_title"><?= $mgv_seo_preview_title; ?></div>
                                        <p id="seo_meta_description"><?php echo $mgv_seo_preview_description; ?></p>
                                    </div>
                                    <a href="javascript:void(0)"  data-toggle="tooltip" data-placement="top" title="" onclick="viewContentEditSeoMetadetailsModel('<?php echo (isset($edit_data->id) ? $edit_data->id  : ''); ?>','<?php echo  $m_subdomain; ?>');" class="btn btn-secondary btn-sm mgv-seo-edit-snippet"><?php echo lang('cms_content_edit_snippet_action') ?></a>
                                </div>

                                <div class="mgv-seo-analysis">
                                    <h5><?php echo lang('cms_content_seo_analysis'); ?></h5>
                                    <p class="mgv-seo-help"><?php echo lang('cms_content_seo_analysis_help'); ?></p>
                                    <div id="accordion">
                                        <div class="accordion">
                                            <div class="accordion-header" role="button" data-toggle="collapse" data-target="#basic-seo-1">
                                            <h6 style="margin-bottom: 0;"><?php echo lang('cms_content_basic_seo') ?> <span id="basic_seo_1" class="badge badge-danger badge-shadow">6 Error</span></h6>
                                            </div>
                                            <div class="accordion-body collapse" id="basic-seo-1" data-parent="#accordion">                          
                                                <div class="pricing">
                                                    <div class="pricing-details">
                                                        <div class="pricing-item" id="focus_keyword_seo_meta_title">
                                                            <div class="pricing-item-icon bg-danger text-white">
                                                                <i class="fas fa-times"></i>
                                                            </div>
                                                            <div class="pricing-item-label">
                                                                <?php echo lang('cms_content_focus_keyword_in_seo_title') ?>
                                                            </div>
                                                        </div>
                                                        <div class="pricing-item" id="focus_keyword_seo_meta_description">
                                                            <div class="pricing-item-icon bg-danger text-white">
                                                                <i class="fas fa-times"></i>
                                                            </div>
                                                            <div class="pricing-item-label">
                                                                <?php echo lang('cms_content_focus_keyword_in_meta_description') ?>
                                                            </div>
                                                        </div>
                                                        <div class="pricing-item" id="focus_keyword_seo_url">
                                                            <div class="pricing-item-icon bg-danger text-white">
                                                                <i class="fas fa-times"></i>
                                                            </div>
                                                            <div class="pricing-item-label">
                                                                <?php echo lang('cms_content_focus_keyword_in_url') ?>
                                                            </div>
                                                        </div>
                                                        <div class="pricing-item" id="focus_keyword_seo_content">
                                                            <div class="pricing-item-icon bg-danger text-white">
                                                                <i class="fas fa-times"></i>
                                                            </div>
                                                            <div class="pricing-item-label">
                                                                <?php echo lang('cms_content_focus_keyword_in_content') ?>
                                                            </div>
                                                        </div>
                                                        <div class="pricing-item" id="focus_keyword_seo_ten_percentage_content">
                                                            <div class="pricing-item-icon bg-danger text-white">
                                                                <i class="fas fa-times"></i>
                                                            </div>
                                                            <div class="pricing-item-label">
                                                                <?php echo lang('cms_content_focus_keyword_in_first_ten_percent_content') ?>
                                                            </div>
                                                        </div>
                                                        <div class="pricing-item" id="focus_keyword_seo_words_long">
                                                            <div class="pricing-item-icon bg-danger text-white">
                                                                <i class="fas fa-times"></i>
                                                            </div>
                                                            <div class="pricing-item-label">
                                                                Content is 0 words long. Good Job!.
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>                        
                                            </div>
                                        </div>
                                        <div class="accordion">
                                            <div class="accordion-header" role="button" data-toggle="collapse" data-target="#additional-2">
                                            <h6 style="margin-bottom: 0;"><?php echo lang('cms_content_additional_seo') ?> <span id="additional_2" class="badge badge-danger badge-shadow">8 Error</span></h6>
                                            </div>
                                            <div class="accordion-body collapse" id="additional-2" data-parent="#accordion">
                                                <div class="pricing">
                                                    <div class="pricing-details">
                                                        <div class="pricing-item" id="focus_keyword_seo_subheading">
                                                            <div class="pricing-item-icon bg-danger text-white">
                                                                <i class="fas fa-times"></i>
                                                            </div>
                                                            <div class="pricing-item-label">
                                                                <?php echo lang('cms_content_focus_keyword_found_in_sub_headings') ?>
                                                            </div>
                                                        </div>

                                                        <div class="pricing-item" id="focus_keyword_seo_image_alt_attribute">
                                                            <div class="pricing-item-icon bg-danger text-white">
                                                                <i class="fas fa-times"></i>
                                                            </div>
                                                            <div class="pricing-item-label">
                                                                <?php echo lang('cms_content_focus_keyword_found_in_img_alt_text') ?>
                                                            </div>
                                                        </div>

                                                        <div class="pricing-item" id="focus_keyword_density_and_combination_appears">
                                                            <div class="pricing-item-icon bg-danger text-white">
                                                                <i class="fas fa-times"></i>
                                                            </div>
                                                            <div class="pricing-item-label">
                                                                Keyword Density is 0, the Focus Keyword and combination appears 0 times.
                                                            </div>
                                                        </div>

                                                        <div class="pricing-item" id="focus_keyword_seo_url_characters_long">
                                                            <div class="pricing-item-icon bg-danger text-white">
                                                                <i class="fas fa-times"></i>
                                                            </div>
                                                            <div class="pricing-item-label">
                                                                URL is 0 characters long.Kudos!
                                                            </div>
                                                        </div>

                                                        <div class="pricing-item" id="focus_keyword_seo_linking_external_resources">
                                                            <div class="pricing-item-icon bg-danger text-white">
                                                                <i class="fas fa-times"></i>
                                                            </div>
                                                            <div class="pricing-item-label">
                                                                <?php echo lang('cms_content_external_link_found_in_content') ?>
                                                            </div>
                                                        </div>

                                                        <div class="pricing-item" id="focus_keyword_seo_linking_dofollow_content">
                                                            <div class="pricing-item-icon bg-danger text-white">
                                                                <i class="fas fa-times"></i>
                                                            </div>
                                                            <div class="pricing-item-label">
                                                                <?php echo lang('cms_content_external_link_with_do_follow') ?>
                                                            </div>
                                                        </div>

                                                        <div class="pricing-item" id="focus_keyword_seo_linking_internal_resources">
                                                            <div class="pricing-item-icon bg-danger text-white">
                                                                <i class="fas fa-times"></i>
                                                            </div>
                                                            <div class="pricing-item-label">
                                                                 <?php echo lang('cms_content_internal_link_with_own_website') ?>
                                                            </div>
                                                        </div>

                                                        <div class="pricing-item" id="focus_keyword_seo_before">
                                                            <div class="pricing-item-icon bg-danger text-white">
                                                                <i class="fas fa-times"></i>
                                                            </div>
                                                            <div class="pricing-item-label">
                                                                  <?php echo lang('cms_content_unique_focused_keyword') ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                 </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mgv-seo-tab-panel" data-seo-panel="readability">
                                <div class="mgv-seo-analysis">
                                    <h5><?php echo lang('cms_content_readability_tab'); ?></h5>
                                    <p class="mgv-seo-help"><?php echo lang('cms_content_readability_help'); ?></p>
                                    <div id="accordion-readability">
                                        <div class="accordion">
                                            <div class="accordion-header" role="button" data-toggle="collapse" data-target="#title-readability-3">
                                                <h6 style="margin-bottom: 0;"><?php echo lang('cms_content_title_readabilty') ?> <span id="title_readability_3" class="badge badge-danger badge-shadow">4 Error</span></h6>
                                            </div>
                                            <div class="accordion-body collapse" id="title-readability-3" data-parent="#accordion-readability">
                                                <div class="pricing">
                                                    <div class="pricing-details">
                                                        <div class="pricing-item" id="focus_keyword_seo_beginning_seo_title">
                                                            <div class="pricing-item-icon bg-danger text-white">
                                                                <i class="fas fa-times"></i>
                                                            </div>
                                                            <div class="pricing-item-label">
                                                                <?php echo lang('cms_content_focus_keyword_at_beginning_of_title') ?>
                                                            </div>
                                                        </div>
                                                        <div class="pricing-item" id="focus_keyword_seo_negative_sentiment">
                                                            <div class="pricing-item-icon bg-danger text-white">
                                                                <i class="fas fa-times"></i>
                                                            </div>
                                                            <div class="pricing-item-label">
                                                                <?php echo lang('cms_content_title_with_positive_negative_sentiments') ?>
                                                            </div>
                                                        </div>
                                                        <div class="pricing-item" id="focus_keyword_seo_word_booyah">
                                                            <div class="pricing-item-icon bg-danger text-white">
                                                                <i class="fas fa-times"></i>
                                                            </div>
                                                            <div class="pricing-item-label">
                                                                Your Title Contains 1 power word(s).Booyah.
                                                            </div>
                                                        </div>
                                                        <div class="pricing-item" id="focus_keyword_number_seo_title">
                                                            <div class="pricing-item-icon bg-danger text-white">
                                                                <i class="fas fa-times"></i>
                                                            </div>
                                                            <div class="pricing-item-label">
                                                                <?php echo lang('cms_content_number_in_title') ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="accordion">
                                            <div class="accordion-header" role="button" data-toggle="collapse" data-target="#content-readability-4">
                                                <h6 style="margin-bottom: 0;"><?php echo lang('cms_content_readability') ?> <span id="content_readability_4" class="badge badge-danger badge-shadow">3 Error</span></h6>
                                            </div>
                                            <div class="accordion-body collapse" id="content-readability-4" data-parent="#accordion-readability">
                                                <div class="pricing">
                                                    <div class="pricing-details">
                                                        <div class="pricing-item" id="focus_keyword_seo_contents_plugin_break_down">
                                                            <div class="pricing-item-icon bg-danger text-white">
                                                                <i class="fas fa-times"></i>
                                                            </div>
                                                            <div class="pricing-item-label">
                                                                <?php echo lang('cms_content_toc_in_content') ?>
                                                            </div>
                                                        </div>
                                                        <div class="pricing-item" id="focus_keyword_seo_short_paragraphs">
                                                            <div class="pricing-item-icon bg-danger text-white">
                                                                <i class="fas fa-times"></i>
                                                            </div>
                                                            <div class="pricing-item-label">
                                                                <?php echo lang('cms_content_short_paragraph') ?>
                                                            </div>
                                                        </div>
                                                        <div class="pricing-item" id="focus_keyword_seo_images_video">
                                                            <div class="pricing-item-icon bg-danger text-white">
                                                                <i class="fas fa-times"></i>
                                                            </div>
                                                            <div class="pricing-item-label">
                                                                <?php echo lang('cms_content_images_videos_in_content') ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mgv-seo-tab-panel" data-seo-panel="advanced">
                                <div class="mgv-seo-advanced">
                                    <h5><?php echo lang('cms_content_advanced'); ?></h5>
                                    <label class="mgv-seo-advanced-option" for="sitemap_index">
                                        <span class="pretty p-icon p-smooth">
                                            <input type="checkbox" name="sitemap_index" id="sitemap_index" value="1" <?php echo (!empty($edit_data->sitemap_index) ? 'checked' : ''); ?> />
                                            <span class="state p-primary">
                                                <i class="icon fa fa-check"></i>
                                                <label></label>
                                            </span>
                                        </span>
                                        <span><?php echo lang('cms_content_index_in_sitemap'); ?></span>
                                    </label>
                                    <p class="mgv-seo-help"><?php echo lang('cms_content_index_in_sitemap_help'); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php 
                    }
                    ?>

                    <?php 
                    if (!empty($content_type_data->content_format) && ($content_type_data->content_format == 'PAGE')) 
                    {
                        if (!empty($content_type_key) && strtolower($content_type_key) != 'header' && strtolower($content_type_key) != 'footer' && strtolower($content_type_key) != 'sidebar') 
                        {
                           ?>
                            <div class="card">
                                <div class="card-header">
                                    <h4><?php echo lang('cms_themes_custom_css') ?></h4>
                                </div>
                                <div class="card-body">
                                    <form id="qm_custom_css_data" class="needs-validation" novalidate="">
                                        <div class="form-group">
                                            <div class="col-sm-12">
                                                <textarea class="form-control codeeditor custom_html_code" name="custom_css" id="content_custom_css"><?= (!empty($custom_css) ? $custom_css : '' ) ?></textarea>
                                            </div>
                                        </div>
                                        <div class="text-center">
                                            <?php    $url =  base_url('cms/content/add_custom_css/'.$m_subdomain.'/'.$edit_data->id); ?>
                                            <button type="button" onclick="addCustomCssFormDetails('qm_custom_css_data','<?= $url ?>')" class="btn btn-primary qm_submit_btn"><?php echo lang('qmcore_save_btn'); ?></button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <?php 
                        }
                    
                    }
                    ?>
                                           

                    <?php 
                    if(!empty($content_type_data->allow_comments))
                    {
                    ?>                     
                    <div class="card">
                        <div class="card-header">
                            <h4><?php echo lang('cms_comment_list_title') ?></h4>
                        </div>
                        <div class="card-body">
                            <form id="qm_content_comment_data" class="needs-validation" novalidate="">
                                <input type="hidden" name="redirect_url"  value="<?php echo (!empty($redirect_url) ? $redirect_url : '' ); ?>" class="form-control">
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label"><?php echo lang('cms_comment_fname'); ?></label>
                                    <div class="col-sm-9">
                                    <input class="form-control form-control" type="hidden" value="<?= $edit_data->id ?>" name="content_id">
                                    <input type="text" name="name" class="form-control" required="" value="<?= (!empty($getActiveUserdata->first_name) ? $getActiveUserdata->first_name : '' ).' '.(!empty($getActiveUserdata->last_name) ? $getActiveUserdata->last_name : '' ) ?>"  required="">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label"><?php echo lang('cms_comment_femail'); ?></label>
                                    <div class="col-sm-9">
                                    <input class="form-control" type="email" value="<?= (!empty($getActiveUserdata->email_id) ? $getActiveUserdata->email_id : '' ) ?>" name="email">
                                    </div>
                                </div>
                            
        
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label"><?php echo lang('cms_comment_fcontact'); ?></label>
                                    <div class="col-sm-9">
                                        <input class="form-control" type="number" value="<?= (!empty($getActiveUserdata->mobile_number) ? $getActiveUserdata->mobile_number : '' ) ?>"  name="contact_no">
                                    </div>
                                </div>
                            

                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label"><?php echo lang('cms_comment_fweb'); ?></label>
                                    <div class="col-sm-9">
                                        <input class="form-control" type="text" value="<?= (isset($_SERVER['HTTPS']) ? "https://" : "http://").getSiteurlBySiteId($site_details->id); ?>"  name="website">
                                    </div>
                                </div>
                             
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label"><?php echo lang('cms_comment_ftext'); ?></label>
                                    <div class="col-sm-9">
                                    <textarea class="form-control" name="comment" style="height: 220px!important;" required=""></textarea>
                                    </div>
                                </div>
                                <div class="text-center">
                                    <?php    $url =  base_url('cms/content/add_comments/'.$m_subdomain.'/'.$edit_data->id); ?>
                                    <button type="button" onclick="addCommentFormDetails('qm_content_comment_data','<?= $url ?>')" class="btn btn-primary qm_submit_btn"><?php echo lang('qmcore_update'); ?></button>
                                </div>
                            </form>
                        </div>
                        <?php
                        if (!empty($comments_data)) 
                        {   
                        ?>
                        <hr>
                        <div class="card-body" style="padding: 15px;">
                            <ul class="list-unstyled list-unstyled-border list-unstyled-noborder p-4">
                                <?php
                             
                                $x=1;
                                foreach ($comments_data as $comment) 
                                {
                                    
                                    $gravatar_url = "http://www.gravatar.com/avatar/" . md5(strtolower(trim((!empty($comment->email) ? $comment->email : '')))) . "?d=" . urlencode("") . "&s=200";
                                    ?>
                                    <li class="media">
                                    <img alt="image" class="mr-3 rounded-circle" width="40" src="<?= (!empty($gravatar_url) ? $gravatar_url : '' );  ?>">
                                    <div class="media-body">
                                        <div class="media-right">
                                        <?php 
                                        if (!empty($comment->status)) 
                                        {
                                        ?>
                                            <div class="text-success"><?php echo lang('cms_comment_field_status_approved') ?></div>
                                        <?php
                                        }
                                        else
                                        {
                                        ?>
                                            <div class="text-warning"><?php echo lang('cms_comment_field_status_not_approved') ?></div>
                                        <?php
                                        } ?>
                                        </div>
                                        <div class="mb-1"><h5><?= (!empty($comment->full_name) ? ucfirst($comment->full_name) : ''); ?></h5></div>
                                        <div class="text-time"><?= (!empty($comment->created_at) ? $comment->created_at : ''); ?></div>
                                        <div class="text-time"><?= (!empty($comment->contact_no) ? $comment->contact_no : ''); ?></div>
                                        <div class="media-description text-muted"> <?= (!empty($comment->comment) ? $comment->comment : ''); ?></div>
                                        <div class="media-links">
                                        <?php 
                                        $is_allow = is_action_allow('p_approve_comment','CMS');
                                        
                                        if(!empty($is_allow) && $is_allow == 1)
                                        {
                                            if (!empty($comment->status)) 
                                            {
                                            ?>
                                            <a onclick="comment_status_change('<?= (!empty($comment->id) ? $comment->id : ''); ?>','0')" href="#" class="text-danger"><?php echo lang('cms_comment_action_mark_not_approve_comment') ?></a>
                                            <?php
                                            }
                                            else
                                            {
                                            ?>
                                                <a onclick="comment_status_change('<?= (!empty($comment->id) ? $comment->id : ''); ?>','1')" href="#" class="text-success"><?php echo lang('cms_comment_action_approve_comment') ?></a>
                                            <?php
                                            } 
                                        }
                                        ?>
                                        </div>
                                    </div>
                                    </li>
                                <?php $x++; 
                                } 
                            
                                ?>
                            </ul>                                                            
                        </div>
                        <?php 
                        }
                        ?>
                    </div>  
                    <?php 
                    }
                    ?>

                </div>
                <div class="col-12 col-lg-4 mgv-postbox-container">

    <div class="card mgv-postbox-publish">
        <div class="card-header">
            <h4><?php echo lang('cms_content_field_status'); ?></h4>
        </div>
        <div class="card-body">
            <div class="list-group">
                <a href="javascript:void(0)" class="list-group-item list-group-item-action flex-column align-items-start">
                    <div class="d-flex w-100 justify-content-between">
                    <h6 class="mb-1"><?php echo lang('cms_content_field_status') ?></h6>
                        <small class="text-muted">
                            <div class="pretty p-switch">
                                <input type="checkbox" <?php echo (($edit_data->status == 1 ) ? 'checked' : ''); ?> onchange="content_status_change('<?=  $edit_data->id;  ?>');" id="content_status<?= $edit_data->id;  ?>"/>
                                <div class="state p-primary">
                                    <label></label>
                                </div>
                            </div>
                        </small>
                    </div>
                    <p class="mb-1"><?= (($edit_data->status == '1') ? lang("cms_content_status_published") : lang("cms_content_status_draft")); ?></p>
                </a>
                
                <?php 
                if (!empty($content_type_data->allow_homepage)) 
                {
                ?>
                <a href="javascript:void(0)" class="list-group-item list-group-item-action flex-column align-items-start">
                    
                    
                    <div class=" w-100 justify-content-between">
                        <h6 class="mb-1">
                        <div class="pretty p-icon p-smooth" style="margin-right: 5px;">
                            <input type="checkbox" name="homepage" id="homepage" value="1" <?php echo (!empty($edit_data->homepage) ? 'checked' : ''); ?> />
                            <div class="state p-primary">
                                <i class="icon fa fa-check"></i>
                                <label></label>
                            </div>
                        </div>
                        <?php echo lang('cms_content_field_is_homepage'); ?></h6>
                    </div>
                </a>
                <?php 
                }
                if ($edit_data->content_type_key == 'FOOTER' || $edit_data->content_type_key == 'HEADER' || $edit_data->content_type_key == 'LEFT_SIDEBAR' || $edit_data->content_type_key == 'RIGHT_SIDEBAR') 
                {
                ?>
                <a href="javascript:void(0)" class="list-group-item list-group-item-action flex-column align-items-start">
                    <div class=" w-100 justify-content-between">
                        <h6 class="mb-1">
                        <div class="pretty p-icon p-smooth" style="margin-right: 5px;">
                            <input type="checkbox" name="default_content" id="default_content" value="1" <?php echo (!empty($edit_data->default_content) ? 'checked' : ''); ?> />
                            <div class="state p-primary">
                                <i class="icon fa fa-check"></i>
                                <label></label>
                            </div>
                        </div>
                        <?php echo lang('cms_content_field_default_content'); ?></h6>
                    </div>
                </a>
                <?php 
                }
                ?>
                <a href="javascript:void(0)" class="list-group-item list-group-item-action flex-column align-items-start">
                    <div class="d-flex w-100 justify-content-between">
                    <h6 class="mb-1"><?php echo lang('cms_content_publish_date'); ?></h6>
                        <small onclick="publish_change_immediately('<?=  $edit_data->id ?>');" class="text-muted"><?php echo lang('qmcore_edit_action') ?></small>
                    </div>
                    <p class="mb-1 publish_immediately_value"><?php echo (!empty($edit_data->created_at) ? $edit_data->created_at : '' ); ?></p>
                </a>
                <?php 
                if (!empty($edit_data->content_format) &&  ($edit_data->content_format != 'PAGE') &&  ($edit_data->content_format != 'WEB_STORY')) 
                {                        
                ?>
                <div class="card-footer text-center">
                    <?php  $url = base_url(get_lang().'/cms/content/update_content_content_format_details/'.$m_subdomain.'/'.$edit_data->id); ?>
                    <button type="button" onclick="add_update_content_format_details('update_content_content_format','<?php echo $url  ?>')" class="btn btn-primary qm_submit_btn"><?php echo lang('qmcore_save_btn'); ?></button>
                </div>
                <?php 
                }
                ?>
            </div>
        </div>
    </div>
    <?php if (strtoupper((string) $edit_data->content_type_key) === 'PAGES') { ?>
    <div class="card">
        <div class="card-header">
            <h4><?php echo function_exists('mgv_page_label') ? mgv_page_label('cms_content_page_attributes', 'Page Attributes') : 'Page Attributes'; ?></h4>
        </div>
        <div class="card-body" style="padding: 15px;">
            <form id="update_page_attributes" class="needs-validation" novalidate="">
                <div class="form-group">
                    <label for="parent_id"><?php echo function_exists('mgv_page_label') ? mgv_page_label('cms_content_field_parent_page', 'Parent') : 'Parent'; ?></label>
                    <?php $page_attr_url = base_url(get_lang().'/cms/content/update_content_page_attributes/'.$m_subdomain.'/'.$edit_data->id); ?>
                    <select class="form-control" name="parent_id" id="parent_id" <?php echo !empty($edit_data->homepage) ? 'disabled' : ''; ?> onchange="add_update_image_details('update_page_attributes','<?php echo $page_attr_url; ?>')">
                        <option value="0"><?php echo function_exists('mgv_page_label') ? mgv_page_label('cms_content_field_no_parent', '(no parent)') : '(no parent)'; ?></option>
                        <?php
                        $current_parent_id = !empty($edit_data->parent_id) ? (int) $edit_data->parent_id : 0;
                        if (!empty($parent_pages)) {
                          foreach ($parent_pages as $parent_page) {
                            $parent_title = !empty($parent_page->{$title_column}) ? $parent_page->{$title_column} : (!empty($parent_page->title) ? $parent_page->title : '');
                            $parent_depth = !empty($parent_page->page_depth) ? (int) $parent_page->page_depth : 0;
                        ?>
                        <option value="<?php echo (int) $parent_page->id; ?>" <?php echo ($current_parent_id === (int) $parent_page->id ? 'selected' : ''); ?>><?php echo str_repeat('&mdash; ', $parent_depth).htmlspecialchars($parent_title); ?></option>
                        <?php
                          }
                        }
                        ?>
                    </select>
                    <?php if (!empty($edit_data->homepage)) { ?>
                    <input type="hidden" name="parent_id" value="0">
                    <?php } ?>
                </div>
                <div class="form-group mb-0">
                    <label for="content_order"><?php echo function_exists('mgv_page_label') ? mgv_page_label('cms_content_field_page_order', 'Order') : 'Order'; ?></label>
                    <input type="number" class="form-control" name="content_order" id="content_order" value="<?php echo isset($edit_data->content_order) ? (int) $edit_data->content_order : 0; ?>" onchange="add_update_image_details('update_page_attributes','<?php echo $page_attr_url; ?>')">
                </div>
            </form>
        </div>
    </div>
    <?php } ?>
<?php if (!empty($content_type_data->allow_header_footer) || !empty($content_type_data->allow_left_sidebar) || !empty($content_type_data->allow_right_sidebar)) 
{ ?>
    <div class="card">
        <div class="card-header">
            <h4><?= lang('cms_content_view_page_layout') ?></h4>
        </div>
        <div class="card-body" style="padding: 15px;">
            <form id="update_layout_details" class="needs-validation" novalidate="">
                <input type="hidden" name="redirect_url"  value="<?= $_SERVER['REQUEST_URI']; ?>" class="form-control">
                <?php 
                if (!empty($content_type_data->allow_header_footer)) 
                {
                ?>
                <div class="form-group">
                    <label style="width: 100%"><span><?php echo lang('cms_content_field_header'); ?></span> <a target="_blank" href="<?= (!empty($edit_data->header_id) ? site_url('qm/site/'.$m_subdomain.'/cms/header/manage/'.$edit_data->header_id) : site_url('qm/site/'.$m_subdomain.'/cms/header')) ?>" style="float: right;"><?php echo lang('qmcore_edit_action') ?></a></label>
                    <?php  $url = base_url(get_lang().'/cms/content/update_content_layout_details/'.$m_subdomain.'/'.$edit_data->id); ?>
                    <select class="form-control" onchange="add_update_image_details('update_layout_details','<?php echo $url  ?>')" name="header_id" id="header_id">
                            <option value=""><?php echo lang('qmcore_dropdown_choose_text'); ?></option>
                            <?php 
                            if (!empty($header_content_data)) 
                            { 
                            foreach ($header_content_data as $header_content) 
                            {
                            ?>
                            <option value="<?php echo (!empty($header_content->id) ? $header_content->id : '' ); ?>" <?php echo (!empty($header_content->id) && ($edit_data->header_id == $header_content->id) ? 'selected' : '' ); ?> ><?php echo (!empty($header_content->{$title_column}) ? $header_content->{$title_column} : '' ); ?></option>
                            <?php 
                            }
                            }
                            ?>
                    </select>
                </div>

                <div class="form-group">
                    <label style="width: 100%"><?php echo lang('cms_content_field_footer'); ?> <a target="_blank"  href="<?= site_url((!empty($edit_data->footer_id) ? 'qm/site/'.$m_subdomain.'/cms/footer/manage/'.$edit_data->footer_id : 'qm/site/'.$m_subdomain.'/cms/footer' ))  ?>" style="float: right;"><?php echo lang('qmcore_edit_action') ?></a></label>
                    <select class="form-control" onchange="add_update_image_details('update_layout_details','<?php echo $url  ?>')"  name="footer_id" id="footer_id">
                        <option value=""><?php echo lang('qmcore_dropdown_choose_text'); ?></option>
                        <?php 
                        if (!empty($footer_content_data)) 
                        { 
                        foreach ($footer_content_data as $footer_content) 
                        {
                        ?>
                        <option value="<?php echo (!empty($footer_content->id) ? $footer_content->id : '' ); ?>" <?php echo (!empty($footer_content->id) && ($edit_data->footer_id == $footer_content->id) ? 'selected' : '' ); ?>><?php echo (!empty($footer_content->{$title_column}) ? $footer_content->{$title_column} : '' ); ?></option>
                        <?php 
                        }
                        }
                        ?>
                    </select>
                </div>
                <?php 
                }
                ?>
                <?php 
                if (!empty($content_type_data->allow_left_sidebar)) 
                {
                ?>

                <div class="form-group">
                    <label style="width: 100%"><?php echo lang('cms_content_field_left_sidebar'); ?> <a target="_blank"  href="<?= site_url((!empty($edit_data->left_sidebar_id) ? 'qm/site/'.$m_subdomain.'/cms/left_sidebar/manage/'.$edit_data->left_sidebar_id : 'qm/site/'.$m_subdomain.'/cms/left_sidebar' ))  ?>" style="float: right;"><?php echo lang('qmcore_edit_action') ?></a></label>
                    <select class="form-control" onchange="add_update_image_details('update_layout_details','<?php echo $url  ?>')"  name="left_sidebar_id" id="left_sidebar_id">
                        <option value=""><?php echo lang('qmcore_dropdown_choose_text'); ?></option>
                        <?php 
                        if (!empty($left_content_data)) 
                        { 
                        foreach ($left_content_data as $left_content) 
                        {
                        ?>
                            <option value="<?php echo (!empty($left_content->id) ? $left_content->id : '' ); ?>"  <?php echo (!empty($edit_data->left_sidebar_id) && ($edit_data->left_sidebar_id == $left_content->id) ? 'selected' : ''); ?>><?php echo (!empty($left_content->{$title_column}) ? $left_content->{$title_column} : '' ); ?></option>
                        <?php 
                        }
                        }
                        ?>
                    
                    </select>
                </div>
                <?php 
                }
                ?>
                <?php 
                if (!empty($content_type_data->allow_right_sidebar)) 
                {
                ?>
                <div class="form-group">
                    <label style="width: 100%"><?php echo lang('cms_content_field_right_sidebar'); ?> <a target="_blank"  href="<?= site_url((!empty($edit_data->right_sidebar_id) ? 'qm/site/'.$m_subdomain.'/cms/right_sidebar/manage/'.$edit_data->right_sidebar_id : 'qm/site/'.$m_subdomain.'/cms/right_sidebar' ))  ?>" style="float: right;"><?php echo lang('qmcore_edit_action') ?></a></label>
                    <select class="form-control" onchange="add_update_image_details('update_layout_details','<?php echo $url  ?>')"  name="right_sidebar_id" id="right_sidebar_id">
                        <option value=""><?php echo lang('qmcore_dropdown_choose_text'); ?></option>
                        <?php 
                        if (!empty($right_content_data)) 
                        { 
                        foreach ($right_content_data as $right_content) 
                        {
                        ?>
                            <option value="<?php echo (!empty($right_content->id) ? $right_content->id : '' ); ?>" <?php echo (!empty($edit_data->right_sidebar_id) && ($edit_data->right_sidebar_id == $right_content->id) ? 'selected' : ''); ?>><?php echo (!empty($right_content->{$title_column}) ? $right_content->{$title_column} : '' ); ?></option>
                        <?php 
                        }
                        }
                        ?>
                    </select>
                </div>
                <?php 
                }
                ?>
            </form>
        </div>
    </div>
    <?php
    }
    ?>
    <?php 
    if (!empty($content_type_data->allow_featured_img)) 
    {
    ?>
    <div class="card">
        <div class="card-header">
            <h4><?= lang('cms_content_field_featured_img') ?></h4>
        </div>
        <div class="card-body">
            <form id="update_featured_img_details" class="needs-validation" novalidate="">
                <div class="form-group set_featured_image">
                    <?php
                    if (empty($edit_data->featured_img)) 
                    {
                    ?>
                        <input type="hidden" name="image_id" id="image_id">
                        <a href="javascript:void(0)" class="mgv-set-featured-image" onclick="viewContentMediaModel('single');"><?php echo lang('cms_content_field_set_cover_img'); ?></a>
                    <?php 
                    }
                    ?>
                </div>
            
                <div class="col-sm-12 col-md-12" id='preview_image'>
                    <?php
                    if (!empty($edit_data->featured_img)) 
                    {
                    ?>
                    <div id="aniimated-thumbnials" class="list-unstyled row clearfix">
                        <img src="<?php echo (isset($edit_data->featured_img) ? getImageUrlByImageId($edit_data->featured_img,get_site_folder()) : base_url().'assets/admin/global/img/no-image.jpg') ; ?>"   width="191" height="120">
                        <?php  $url_delete = site_url('cms/content/delete_content_image/'.$edit_data->id); ?>
                        <a href="javascript:void(0)" class="text-danger"  onclick="deleteFeaturedImage('<?php echo $url_delete; ?>')"><?php echo lang('cms_content_field_remove_cover_img') ?></a>
                    </div>
                    <?php 
                    }
                    ?>
                </div>
            </form>  
        </div>
    </div>
    <?php  
    }
    ?>
    <?php 
    if (!empty($taxonomy_data)) 
    {
    ?>
    <form id="update_content_taxonomy_details" class="needs-validation" novalidate="">   
        <?php
        foreach ($taxonomy_data as $taxonomy) 
        {
            $taxonomy_list_data = $this->db->where('content_type_key',$taxonomy->content_type_key)->where('taxonomy_status','1')->where('taxonomy_key',$taxonomy->taxonomy_key)->get('taxonomy_list')->result();
            if (!empty($taxonomy_list_data)) 
            {
                ?>
                <div class="card">
                    <div class="card-header">
                        <h4><?php echo (!empty($taxonomy->taxonomy_title_key) ? lang($taxonomy->taxonomy_title_key) : '' ); ?></h4>
                    </div>
                    <div class="card-body">
                        <div class="form-group row">
                            <div class="col-sm-12">
                            <?php 
                            if (!empty($taxonomy_list_data)) 
                            {
                                foreach ($taxonomy_list_data as $taxonomy_data) 
                                {
                                    $content_taxonomy_data = $this->db->where('content_id',$edit_data->id)->where('content_type_key',$taxonomy_data->content_type_key)->where('taxonomy_list_id',$taxonomy_data->id)->where('taxonomy_key',$taxonomy_data->taxonomy_key)->get('content_taxonomy')->row();                       
                            ?>
                                <div class="form-check form-check-inline">
                                    <?php  $url = base_url(get_lang().'/cms/content/update_content_taxonomy_details/'.$m_subdomain.'/'.$edit_data->id); ?>
                                    <input type="checkbox" <?php echo (!empty($content_taxonomy_data) ? 'checked' : '' ); ?> name="taxonomy_data[<?php  echo $taxonomy_data->content_type_key; ?>][<?php echo $taxonomy_data->taxonomy_key; ?>][<?php echo $taxonomy_data->id; ?>]" id="taxonomy_data<?php echo (!empty($taxonomy_data->taxonomy_content) ? $taxonomy_data->taxonomy_content : '' ); ?>" onclick="add_update_image_details('update_content_taxonomy_details','<?php echo $url  ?>')"  value="1"/>
                                    <label class="form-check-label" for="taxonomy_data<?php echo (!empty($taxonomy_data->taxonomy_content) ? $taxonomy_data->taxonomy_content : '' ); ?>"><?php echo (!empty($taxonomy_data->taxonomy_content) ? $taxonomy_data->taxonomy_content : '' ); ?></label>
                                </div>
                            <?php 
                                }
                            } 
                            ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
            }
        }
                ?>
    </form>
            <?php
            }
            ?>

    <?php 
    if (!empty($edit_data->allow_lang_tagging)) 
    {

        $tagged_lang = (!empty($edit_data->tagged_lang) ? explode(',',$edit_data->tagged_lang) : '' );
    ?>
        <div class="card">
            <div class="card-header">
                <h4><?= lang('cms_content_view_select_tagged_lang') ?></h4>
            </div>
            <div class="card-body" style="padding: 15px;">
                <form id="update_tagged_lang_details" class="needs-validation" novalidate="">
                    <div class="form-group">
                        <label style="width: 100%"><?php echo lang('cms_content_field_tagged_lang'); ?></label>
                        <select class="form-control select2" multiple="" name="tagged_lang[]" id="tagged_lang">
                            <option value=""><?php echo lang('qmcore_dropdown_choose_text'); ?></option>
                            <option value="inter" <?php if (!empty($tagged_lang)){ foreach ($tagged_lang as $tag_lang) { echo (('inter' == $tag_lang) ? 'selected' : ''); }} ?>><?php echo lang('International'); ?></option>
                            <?php 
                            if (!empty($language_data)) 
                            { 
                            foreach ($language_data as $language) 
                            {
                            ?>
                                <option value="<?= (!empty($language->language_code) ? $language->language_code : '' ); ?>" <?php if (!empty($tagged_lang)){ foreach ($tagged_lang as $tag_lang) { echo (($tag_lang == $language->language_code) ? 'selected' : ''); }} ?> ><?= (!empty($language->language_name) ? $language->language_name : '' ); ?></option>
                            <?php 
                            }
                            }
                            ?>
                        </select>
                    </div>
                    <div class="card-footer text-center">
                        <?php  $url = base_url(get_lang().'/cms/content/update_tagged_lang_details/'.$m_subdomain.'/'.$edit_data->id); ?>
                        <button type="button" onclick="add_update_image_details('update_tagged_lang_details','<?= $url  ?>')" class="btn btn-primary qm_submit_btn">Save</button>
                    </div>
                </form>
            </div>
        </div>
    <?php 
    }
    ?>
</div>
            </div>
        </div>
    </section>
</div>

<div class="modal fade bd-example-modal-lg" id="pageSectionDetailsModel" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"
aria-hidden="true"> 
    <div class="modal-dialog modal-lg"></div>
</div>
<div class="modal fade bd-example-modal-lg" id="viewImageSecondModel" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel2"
aria-hidden="true"  data-backdrop="static">
    <div class="modal-dialog modal-lg"></div>
</div>



<?php 
if (!empty($header_content_row_sections)) 
{
    foreach ($header_content_row_sections as $header_content_row_section) 
    { 
        ?>
        <input type="hidden" id="nestableHeaderRowContent<?= $header_content_row_section->id ?>-output">
        <?php 
    }
}
?>

<?php 
if (!empty($content_row_sections)) 
{
    foreach ($content_row_sections as $content_row_section) 
    { 
        ?>
        <input type="hidden" id="nestableContentRowContent<?= $content_row_section->id ?>-output">
        <?php 
    }
}
?>

<?php 
if (!empty($footer_content_row_sections)) 
{
    foreach ($footer_content_row_sections as $footer_content_row_section) 
    { 
        ?>
        <input type="hidden" id="nestableFooterRowContent<?= $footer_content_row_section->id ?>-output">
        <?php 
    }
}
?>
<?php 
if (!empty($left_content_row_sections)) 
{
    foreach ($left_content_row_sections as $left_content_row_section) 
    { 
        ?>
        <input type="hidden" id="nestableLeftSidebarRowContent<?= $left_content_row_section->id ?>-output">
        <?php 
    }
}
?>
<?php 
if (!empty($right_content_row_sections)) 
{
    foreach ($right_content_row_sections as $right_content_row_section) 
    { 
        ?>
        <input type="hidden" id="nestableRightSidebarRowContent<?= $right_content_row_section->id ?>-output">
        <?php 
    }
}
?>

<script>

$(document).ready(function()
{

    if($("#seo_meta_url").text() != '')
    {
        var seo_meta_url_length = $("#seo_meta_url").text().length;
        $('#focus_keyword_seo_url_characters_long').html('<div class="pricing-item-icon"><i class="fas fa-check"></i></div><div class="pricing-item-label">URL is '+seo_meta_url_length+' characters long.Kudos!</div>');
    }

    if ($("#focus_keyword_seo").length)
    {
        var initial_focus_keyword = $.trim($("#focus_keyword_seo").val() || '');
        if (initial_focus_keyword.indexOf(',') !== -1)
        {
            initial_focus_keyword = $.trim(initial_focus_keyword.split(',')[0]);
            $("#focus_keyword_seo").val(initial_focus_keyword);
        }
        if (initial_focus_keyword !== '')
        {
            set(initial_focus_keyword);
        }

        $(document).on('input', '#focus_keyword_seo', function () {
            var keyword = $(this).val() || '';
            if (keyword.indexOf(',') !== -1)
            {
                $(this).val($.trim(keyword.split(',')[0]));
            }
        });

        $(document).on('change', '#focus_keyword_seo', function () {
            save_focus_keyword();
        });
    }

    var updateOutput = (row_id) => function(e)
    {
        var list   = e.length ? e : $(e.target),
            output = list.data('output');
        if (window.JSON) {
    
            output.val(window.JSON.stringify(list.nestable('serialize')));//, null, 2));
            contentComponentOrderUpdate(row_id,'nestableHeaderRowContent');
        } 
        else 
        {
            output.val('JSON browser support required for this demo.');
        }
    };


    var updateContentOutput = (row_id) => function(e)
    {
        var list   = e.length ? e : $(e.target),
            output = list.data('output');
        if (window.JSON) {
    
            output.val(window.JSON.stringify(list.nestable('serialize')));//, null, 2));
            contentComponentOrderUpdate(row_id,'nestableContentRowContent');
        } 
        else 
        {
            output.val('JSON browser support required for this demo.');
        }
    };

    var updateContentFooterOutput = (row_id) => function(e)
    {
        var list   = e.length ? e : $(e.target),
            output = list.data('output');
        if (window.JSON) {
    
            output.val(window.JSON.stringify(list.nestable('serialize')));//, null, 2));
            contentComponentOrderUpdate(row_id,'nestableFooterRowContent');
        } 
        else 
        {
            output.val('JSON browser support required for this demo.');
        }
    };

    var updateContentLeftOutput = (row_id) => function(e)
    {
        var list   = e.length ? e : $(e.target),
            output = list.data('output');
        if (window.JSON) 
        {
            output.val(window.JSON.stringify(list.nestable('serialize')));//, null, 2));
            contentComponentOrderUpdate(row_id,'nestableLeftSidebarRowContent');
        } 
        else 
        {
            output.val('JSON browser support required for this demo.');
        }
    };

    var updateContentRightOutput = (row_id) => function(e)
    {
        var list   = e.length ? e : $(e.target),
            output = list.data('output');
        if (window.JSON) 
        {
            output.val(window.JSON.stringify(list.nestable('serialize')));//, null, 2));
            contentComponentOrderUpdate(row_id,'nestableRightSidebarRowContent');
        } 
        else 
        {
            output.val('JSON browser support required for this demo.');
        }
    };

<?php 
if (!empty($header_content_row_sections)) 
{
    foreach ($header_content_row_sections as $header_content_row_section) 
    { 
        
        ?>

    updateOutput($('#nestableHeaderRowContent<?= $header_content_row_section->id ?>').data('output', $('#nestableHeaderRowContent<?= $header_content_row_section->id ?>-output')));
    
    $('#nestableHeaderRowContent<?= $header_content_row_section->id ?>').nestable({
        maxDepth : 2,
        group: 0
    }).on('change', updateOutput(<?= $header_content_row_section->id ?>)).on('drop', updateOutput(<?= $header_content_row_section->id ?>));

    
    <?php
    }
} 
?>

<?php 
if (!empty($content_row_sections)) 
{
    foreach ($content_row_sections as $content_row_section) 
    { 
        
        ?>

updateContentOutput($('#nestableContentRowContent<?= $content_row_section->id ?>').data('output', $('#nestableContentRowContent<?= $content_row_section->id ?>-output')));
    
    $('#nestableContentRowContent<?= $content_row_section->id ?>').nestable({
        maxDepth : 2,
        group: 0
    }).on('change', updateContentOutput(<?= $content_row_section->id ?>)).on('drop', updateContentOutput(<?= $content_row_section->id ?>));

    
        <?php
    }
} 
?>

<?php 
if (!empty($footer_content_row_sections)) 
{
    foreach ($footer_content_row_sections as $footer_content_row_section) 
    { 
        
        ?>

    updateContentFooterOutput($('#nestableFooterRowContent<?= $footer_content_row_section->id ?>').data('output', $('#nestableFooterRowContent<?= $footer_content_row_section->id ?>-output')));
    
    $('#nestableFooterRowContent<?= $footer_content_row_section->id ?>').nestable({
        maxDepth : 2,
        group: 0
    }).on('change', updateContentFooterOutput(<?= $footer_content_row_section->id ?>)).on('drop', updateContentFooterOutput(<?= $footer_content_row_section->id ?>));

    
    <?php
    }
} 
?>

<?php 
if (!empty($left_content_row_sections)) 
{
    foreach ($left_content_row_sections as $left_content_row_section) 
    { 
        ?>

    updateContentLeftOutput($('#nestableLeftSidebarRowContent<?= $left_content_row_section->id ?>').data('output', $('#nestableLeftSidebarRowContent<?= $left_content_row_section->id ?>-output')));
    
    $('#nestableLeftSidebarRowContent<?= $left_content_row_section->id ?>').nestable({
        maxDepth : 2,
        group: 0
    }).on('change', updateContentLeftOutput(<?= $left_content_row_section->id ?>)).on('drop', updateContentLeftOutput(<?= $left_content_row_section->id ?>));

    <?php
    }
} 
?>

<?php 
if (!empty($right_content_row_sections)) 
{
    foreach ($right_content_row_sections as $right_content_row_section) 
    { 
        ?>

    updateContentRightOutput($('#nestableRightSidebarRowContent<?= $right_content_row_section->id ?>').data('output', $('#nestableRightSidebarRowContent<?= $right_content_row_section->id ?>-output')));
    
    $('#nestableRightSidebarRowContent<?= $right_content_row_section->id ?>').nestable({
        maxDepth : 2,
        group: 0
    }).on('change', updateContentRightOutput(<?= $right_content_row_section->id ?>)).on('drop', updateContentRightOutput(<?= $right_content_row_section->id ?>));

    <?php
    }
} 
?>
});

</script>
<script src="<?php echo base_url() ?>assets/admin/global/bundles/jquery-ui/jquery-ui.min.js"></script>
<script type="text/javascript">
    $(".row_position").sortable({
        delay: 150,
        stop: function() {
            var selectedData = new Array();
            $('.row_position>.accordion').each(function() {
                selectedData.push($(this).attr("id"));
            });

            if(selectedData != '')
            {
                $.ajax({
                    url: "<?php echo base_url(); ?>cms/content/contentRowOrderUpdate",
                    type: 'POST',
                    dataType: 'JSON',
                    data: { row_order:selectedData},
                    success: function (data)
                    {

                        if (data.status == 400)
                        {
                            error_message(data.msg, data.msg_type, "");
                        }
                        if (data.status == 200)
                        {
                            success_message(data.msg, data.msg_type);
                        }
                    }
                });
            }  
        }
    });

    function contentComponentOrderUpdate(row_id,row) 
    {
       
       var content_component_id =  $('#'+row+row_id+'-output').val();
        if (content_component_id != '') 
        {

            var content_component_data= {row_id:row_id,content_component_ids : content_component_id};

            $.ajax({
                url: '<?php echo base_url(); ?>/cms/content/contentComponentOrderUpdate',
                type: 'post',
                data: content_component_data,
                dataType: 'JSON',
                success: function (data)
                {
                    if (data.status == 400)
                    {
                        error_message(data.msg, data.msg_type, "");
                    }
                    if (data.status == 401)
                    {
                        error_message(data.msg, data.msg_type, data.url);
                    }
                    if (data.status == 200)
                    {
                        success_message(data.msg, data.msg_type);
                    }
                    if (data.status == 201)
                    {
                        var r_url = data.url;

                        success_message(data.msg, data.msg_type, 1, r_url);
                    }
                }
            });

        }
    }

    var mgvOriginalSlug = $('#slug').val() || '';

    function mgvResizeSlugInput()
    {
        var $slug = $('#slug');
        if (!$slug.length || $slug.attr('type') === 'hidden') {
            return;
        }
        var length = Math.max(($slug.val() || '').length, 8);
        $slug.css('width', (length + 2) + 'ch');
    }

    function edit_slug_input_show()
    {
        mgvOriginalSlug = $('#slug').val() || '';
        $('.edit_slug_input').removeClass('hide');
        $('.edit_slug_link').addClass('hide');
        mgvResizeSlugInput();
        $('#slug').trigger('focus').trigger('select');
    }

    function reset_slug_edit()
    {
        $('#slug').val(mgvOriginalSlug);
        $('.edit_slug_input').addClass('hide');
        $('.edit_slug_link').removeClass('hide');
        $('#slug').removeAttr('style');
    }

    function reset_title_edit()
    {
        $('.title_edit_button').addClass('hide');
    }
    

    function show_title_edit()
    {
        $('.title_edit_button').removeClass('hide');
    }

    function publish_change_immediately(content_id) 
    {
        $('.publish_immediately_value').html('<input type="text" id="publish_immediately" name="created_at" class="form-control datetimepicker" value="<?= $edit_data->created_at ?>" required=""><div class="d-flex w-100"><a href="javascript:void(0)" onclick="update_publish_immediately('+content_id+')" class="btn-primary btn-sm mt-2 mr-2 ml-2">Update</a> <a href="javascript:void(0)" onclick="reset_publish_change_immediately('+content_id+')" class="btn-sm btn-danger mt-2 ml-1">Cancel</a></div>');
    
        $(".datetimepicker").daterangepicker({
            locale: { format: "YYYY-MM-DD HH:mm:ss" },
            showDropdowns: true,
            singleDatePicker: true,
            timePicker: true,
            timePicker24Hour: true,
            
        });
    }

    function reset_publish_change_immediately(content_id) 
    {
        $('.publish_immediately_value').html('<?= $edit_data->created_at ?>');
    }

    function update_publish_immediately(content_id) 
    {
        var publish_immediately = $('#publish_immediately').val();
        if(publish_immediately != '')
        {
            var publish_immediately_data= {content_id:content_id,created_at : publish_immediately};

            $.ajax({
                url: '<?php echo base_url(); ?>/cms/content/publishImmediatelyUpdate',
                type: 'post',
                data: publish_immediately_data,
                dataType: 'JSON',
                success: function (data)
                {
                    if (data.status == 400)
                    {
                        error_message(data.msg, data.msg_type, "");

                       
                    }
                    if (data.status == 200)
                    {
                        success_message(data.msg, data.msg_type);
                        $('.publish_immediately_value').html(publish_immediately);
                    }
                }
            });
        }
        
    }

    function update_layout_details(content_id) 
    {

    }

    function save_focus_keyword()
    {
        var keyword = $.trim($("#focus_keyword_seo").val() || '');
        if (keyword.indexOf(',') !== -1)
        {
            keyword = $.trim(keyword.split(',')[0]);
            $("#focus_keyword_seo").val(keyword);
        }

        $.ajax({
            url: "<?php echo base_url(); ?>cms/content/add_update_focus_keywords/<?= $m_subdomain ?>/<?= $edit_data->id ?>",
            type:'post',
            dataType: 'JSON',
            data:{focus_keyword:keyword},
            success: function(result) {
                set(result.focus_keywords ? result.focus_keywords : '');
            }
        });
    }

    function set(focus_keyword) 
    {
            content_seo_data(focus_keyword);
    }


    function content_seo_data(focus_keyword)
    {
        var total_basic_seo = 0;
        var total_additional_seo = 4;
        var total_title_readability_seo = 3;
        focus_keyword = focus_keyword.toLowerCase();

       
        if(focus_keyword !='')
        {

            // basic seo -- strat
            if ($("#seo_meta_title").text().toLowerCase().indexOf(focus_keyword) > -1) 
            {
                $('#focus_keyword_seo_meta_title').html('<div class="pricing-item-icon"><i class="fas fa-check"></i></div><div class="pricing-item-label">Hurray! You"re Using Focus Keyword in the SEO Title.</div>');
            } 
            else 
            {
                total_basic_seo = (total_basic_seo + 1);
                $('#focus_keyword_seo_meta_title').html('<div class="pricing-item-icon bg-danger text-white"><i class="fas fa-times"></i></div><div class="pricing-item-label">Hurray! You"re Using Focus Keyword in the SEO Title.</div>');
            }

            if ($("#seo_meta_description").text().toLowerCase().indexOf(focus_keyword) > -1) 
            {
                $('#focus_keyword_seo_meta_description').html('<div class="pricing-item-icon"><i class="fas fa-check"></i></div><div class="pricing-item-label">Focus Keyword used inside SEO Meta Description.</div>');
            } 
            else 
            {
                total_basic_seo = (total_basic_seo + 1);
                $('#focus_keyword_seo_meta_description').html('<div class="pricing-item-icon bg-danger text-white"><i class="fas fa-times"></i></div><div class="pricing-item-label">Focus Keyword used inside SEO Meta Description.</div>');
            }

            if ($("#seo_meta_url").text().toLowerCase().indexOf(focus_keyword) > -1) 
            {
                $('#focus_keyword_seo_url').html('<div class="pricing-item-icon"><i class="fas fa-check"></i></div><div class="pricing-item-label">Focus Keyword used in the URL.</div>');
            } 
            else 
            {
                total_basic_seo = (total_basic_seo + 1);
                $('#focus_keyword_seo_url').html('<div class="pricing-item-icon bg-danger text-white"><i class="fas fa-times"></i></div><div class="pricing-item-label">Focus Keyword used in the URL.</div>');
            }
            // basic seo -- end

            // Additional seo -- strat
                if($("#seo_meta_url").text() != '')
                {
                    var seo_meta_url_length = $("#seo_meta_url").text().length;
                    $('#focus_keyword_seo_url_characters_long').html('<div class="pricing-item-icon"><i class="fas fa-check"></i></div><div class="pricing-item-label">URL is '+seo_meta_url_length+' characters long.Kudos!</div>');
                }
            // Additional seo -- end

            // Title Readability seo -- strat
            var seo_meta_title = '<?= (isset($edit_data->{$meta_title_column}) ? $edit_data->{$meta_title_column} : '') ?>';
            var check_number_regex = /\d/;
            var doesItHaveNumberSeoMetaTitle = check_number_regex.test(seo_meta_title);
            if(doesItHaveNumberSeoMetaTitle == true) 
            {
                $('#focus_keyword_number_seo_title').html('<div class="pricing-item-icon"><i class="fas fa-check"></i></div><div class="pricing-item-label">You are using a number in your SEO title.</div>');
            }
            else
            {
                total_title_readability_seo = (total_title_readability_seo + 1);
                $('#focus_keyword_number_seo_title').html('<div class="pricing-item-icon bg-danger text-white"><i class="fas fa-times"></i></div><div class="pricing-item-label">You are using a number in your SEO title.</div>');

            }

            if(total_title_readability_seo != '0')
            {   
                $('#title_readability_3').text(total_title_readability_seo+' Error');
                $('#title_readability_3').removeClass();
                $('#title_readability_3').addClass('badge badge-danger badge-shadow');
            }
            else
            {
                $('#title_readability_3').text('All Good');
                $('#title_readability_3').removeClass();
                $('#title_readability_3').addClass('badge badge-success badge-shadow');
            }

            // Title Readability seo -- end

            var content=url_content(focus_keyword,"<?= mgv_content_permalink($edit_data); ?>",total_basic_seo,total_additional_seo);

        }
        else
        {

            

            $('#basic_seo_1').text('6 Error');
            $('#basic_seo_1').removeClass();
            $('#basic_seo_1').addClass('badge badge-danger badge-shadow');


            $('#content_readability_4').text('3 Error');
            $('#content_readability_4').removeClass();
            $('#content_readability_4').addClass('badge badge-danger badge-shadow');

            $('#additional_2').text('8 Error');
            $('#additional_2').removeClass();
            $('#additional_2').addClass('badge badge-danger badge-shadow');

            $('#title_readability_3').text('4 Error');
            $('#title_readability_3').removeClass();
            $('#title_readability_3').addClass('badge badge-danger badge-shadow');
        }
   
    } 


    function url_content(focus_keyword,url,total_basic_seo,total_additional_seo)
    {
         $.get(url).then(function(data){   RemoveHTMLTags(data,focus_keyword,total_basic_seo,total_additional_seo); });
    }

    function RemoveHTMLTags(string,focus_keyword,total_basic_seo,total_additional_seo) 
    {
      
            // basic seo -- strat

            var html_text = '';
            var only_html = '';
            <?php
                $component_data_sections = $this->db->where('content_id',$edit_data->id)->where('status','1')->order_by('component_order','asc')->get('content_components')->result();
                if(!empty($component_data_sections))
                {
                foreach ($component_data_sections as $component_data_section) 
                { 
            ?>
                    var component_string = $(string).find("#<?= strtolower($component_data_section->component_key) ?>_<?= $component_data_section->id ?>");
                    only_html += component_string.html();
                    html_text += component_string.text();

                <?php 
                    }
                }
            ?>



            // Additional seo -- strat

         
            // var html_heading_text = $(only_html).find(':header').text();
      
            // var remove_space_html_heading_text =  html_heading_text.replace(/\s/g,'');
            
            // if (remove_space_html_heading_text.toLowerCase().indexOf(focus_keyword) > -1) 
            // {
            //     $('#focus_keyword_seo_subheading').html('<div class="pricing-item-icon"><i class="fas fa-check"></i></div><div class="pricing-item-label">Focus Keyword found in the subheading(s).</div>');
            // } 
            // else 
            // {
            //     total_additional_seo = (total_additional_seo + 1);
            //     $('#focus_keyword_seo_subheading').html('<div class="pricing-item-icon bg-danger text-white"><i class="fas fa-times"></i></div><div class="pricing-item-label">Focus Keyword found in the subheading(s).</div>');
            // }

            var html_image_alt = '';
            var pictures_alt = [],
            m;
            rex =  /<img[^>]+alt="?([^"\s]+)"?\s*/gi;
            while (m = rex.exec( only_html )) {
                pictures_alt.push( m[1] );
            }
           
            var index = 0;
            pictures_alt.forEach(function(picture_alt){
                html_image_alt += picture_alt;
            })


            var total_title_content_seo = 2;            
            if(html_image_alt != '')
            {
                $('#focus_keyword_seo_images_video').html('<div class="pricing-item-icon"><i class="fas fa-check"></i></div><div class="pricing-item-label"> Your content contains images and/or video(s).</div>');
            }
            else
            {
                total_title_content_seo = (total_title_content_seo + 1);
                $('#focus_keyword_seo_images_video').html('<div class="pricing-item-icon bg-danger text-white"><i class="fas fa-times"></i></div><div class="pricing-item-label"> Your content contains images and/or video(s).</div>');
            }

            if(total_title_content_seo != '0')
            {   
                $('#content_readability_4').text(total_title_content_seo+' Error');
                $('#content_readability_4').removeClass();
                $('#content_readability_4').addClass('badge badge-danger badge-shadow');
            }
            else
            {
                $('#content_readability_4').text('All Good');
                $('#content_readability_4').removeClass();
                $('#content_readability_4').addClass('badge badge-success badge-shadow');
            }


            if (html_image_alt.toLowerCase().indexOf(focus_keyword) > -1) 
            {
                $('#focus_keyword_seo_image_alt_attribute').html('<div class="pricing-item-icon"><i class="fas fa-check"></i></div><div class="pricing-item-label"> Focus Keyword found in image alt attribute(s).</div>');
            } 
            else 
            {
                total_additional_seo = (total_additional_seo + 1);
                $('#focus_keyword_seo_image_alt_attribute').html('<div class="pricing-item-icon bg-danger text-white"><i class="fas fa-times"></i></div><div class="pricing-item-label"> Focus Keyword found in image alt attribute(s).</div>');
            }


            var internal_anchor_tag = 0;
            var external_anchor_tag = 0;
            var html_anchor_tag = '';
            var anchor_link = [],
            m;
            rex =  /<a[^>]+href="?([^"\s]+)"?\s*/gi;
            while (m = rex.exec( only_html )) {
                anchor_link.push( m[1] );
            }
            var index = 0;
            anchor_link.forEach(function(anchor_link_href){
                if(anchor_link_href != '#')
                {
                    var sitedomain = '<?=base_url();  ?>';
                    if(anchor_link_href.indexOf(sitedomain) > -1) 
                    {
                        internal_anchor_tag = (internal_anchor_tag + 1);
                    } 
                    else 
                    {
                        external_anchor_tag = (external_anchor_tag + 1);
                    }
                }
            })
           
            if (internal_anchor_tag != 0) 
            {
                $('#focus_keyword_seo_linking_internal_resources').html('<div class="pricing-item-icon"><i class="fas fa-check"></i></div><div class="pricing-item-label">You are linking to other resources on your website which is great.</div>');
            } 
            else 
            {
                total_additional_seo = (total_additional_seo + 1);
                $('#focus_keyword_seo_linking_internal_resources').html('<div class="pricing-item-icon bg-danger text-white"><i class="fas fa-times"></i></div><div class="pricing-item-label"> You are linking to other resources on your website which is great.</div>');
            }

            if (external_anchor_tag != 0) 
            {
                $('#focus_keyword_seo_linking_external_resources').html('<div class="pricing-item-icon"><i class="fas fa-check"></i></div><div class="pricing-item-label"> Great! You are linking to external resources.</div>');
            } 
            else 
            {
                total_additional_seo = (total_additional_seo + 1);
                $('#focus_keyword_seo_linking_external_resources').html('<div class="pricing-item-icon bg-danger text-white"><i class="fas fa-times"></i></div><div class="pricing-item-label"> Great! You are linking to external resources.</div>');
            }
        
            // Additional seo -- end


            var remove_html_space =  html_text.replace(/\s/g,'');
            var count_content_word = html_text.split(' ').length;
            
            if (remove_html_space.toLowerCase().indexOf(focus_keyword) > -1) 
            {
                $('#focus_keyword_seo_content').html('<div class="pricing-item-icon"><i class="fas fa-check"></i></div><div class="pricing-item-label">Focus Keyword Found in the Content.</div>');
            } 
            else 
            {
                total_basic_seo = (total_basic_seo + 1);
                $('#focus_keyword_seo_content').html('<div class="pricing-item-icon bg-danger text-white"><i class="fas fa-times"></i></div><div class="pricing-item-label">Focus Keyword Found in the Content.</div>');
            }

            // Additional seo -- start
            var total_focus_keyword_sirng_count = (remove_html_space.split(focus_keyword).length - 1);
          
            if(total_focus_keyword_sirng_count != 0)
            {
                var focus_keyword_density =  (total_focus_keyword_sirng_count* 100)/count_content_word;
                if(focus_keyword_density < 1)
                {
                    total_additional_seo = (total_additional_seo + 1);
                    $('#focus_keyword_density_and_combination_appears').html('<div class="pricing-item-icon bg-danger text-white"><i class="fas fa-times"></i></div><div class="pricing-item-label">Keyword Density is '+focus_keyword_density+', the Focus Keyword and combination appears '+total_focus_keyword_sirng_count+' times.</div>');
                }
                else if((focus_keyword_density > 1) && (focus_keyword_density < 2))
                {
                    $('#focus_keyword_density_and_combination_appears').html('<div class="pricing-item-icon bg-warning text-white"><i class="fas fa-check"></i></div><div class="pricing-item-label">Keyword Density is '+focus_keyword_density+', the Focus Keyword and combination appears '+total_focus_keyword_sirng_count+' times.</div>');
                }
                else
                {
                    $('#focus_keyword_density_and_combination_appears').html('<div class="pricing-item-icon"><i class="fas fa-check"></i></div><div class="pricing-item-label">Keyword Density is '+focus_keyword_density+', the Focus Keyword and combination appears '+total_focus_keyword_sirng_count+' times.</div>');
                }
            }
            else
            {
                total_additional_seo = (total_additional_seo + 1);
                $('#focus_keyword_density_and_combination_appears').html('<div class="pricing-item-icon bg-danger text-white"><i class="fas fa-times"></i></div><div class="pricing-item-label">Keyword Density is 0, the Focus Keyword and combination appears 0 times.</div>');
            }
            // Additional seo -- end
            if(count_content_word != '0')
            {
                $('#focus_keyword_seo_words_long').html('<div class="pricing-item-icon"><i class="fas fa-check"></i></div><div class="pricing-item-label">Content is '+count_content_word+' words long. Good Job!</div>');
                var ten_percentage_total_string  = parseInt((count_content_word * 10) / 100);
                var ten_percentage_string =   remove_html_space.split(/\s+/).slice(0,ten_percentage_total_string).join(" ");
                if (ten_percentage_string.toLowerCase().indexOf(focus_keyword) > -1) 
                {
                    $('#focus_keyword_seo_ten_percentage_content').html('<div class="pricing-item-icon"><i class="fas fa-check"></i></div><div class="pricing-item-label">Focus Keyword appears in the first 10% of the Content.</div>');
                } 
                else 
                {
                    total_basic_seo = (total_basic_seo + 1);
                    $('#focus_keyword_seo_ten_percentage_content').html('<div class="pricing-item-icon bg-danger text-white"><i class="fas fa-times"></i></div><div class="pricing-item-label">Focus Keyword appears in the first 10% of the Content.</div>');
                }
            
            }

            if(total_basic_seo != '0')
            {   
                $('#basic_seo_1').text(total_basic_seo+' Error');
                $('#basic_seo_1').removeClass();
                $('#basic_seo_1').addClass('badge badge-danger badge-shadow');
            }
            else
            {
                $('#basic_seo_1').text('All Good');
                $('#basic_seo_1').removeClass();
                $('#basic_seo_1').addClass('badge badge-success badge-shadow');
            }
            
            // basic seo -- end


            if(total_additional_seo != '0')
            {   
                $('#additional_2').text(total_additional_seo+' Error');
                $('#additional_2').removeClass();
                $('#additional_2').addClass('badge badge-danger badge-shadow');
            }
            else
            {
                $('#additional_2').text('All Good');
                $('#additional_2').removeClass();
                $('#additional_2').addClass('badge badge-success badge-shadow');
            }


    }

</script>

<script type="text/javascript">
    function addWebStorySlidesModel(content_id) 
    {
        $.ajax({
            url: "<?php echo base_url(); ?>cms/content/add_web_story_sliders_model/<?= $m_subdomain ?>/"+content_id,
            type: 'POST',
            data: {redirect_url : '<?php echo $_SERVER['REQUEST_URI']; ?>'},
            success: function(result) {
                $('#pageSectionDetailsModel').modal('show');
                $('#pageSectionDetailsModel').html('');
                $('#pageSectionDetailsModel').html(result);
                $(".colorpickerinput").colorpicker({
                  format: 'hex',
                  component: '.input-group-append',
                });
            }
        });
    }

    function editWebStorySlidesModel(content_id,web_story_slide_id) 
    {
        $.ajax({
            url: "<?php echo base_url(); ?>cms/content/edit_web_story_sliders_model/<?= $m_subdomain ?>/"+content_id+"/"+web_story_slide_id,
            type: 'POST',
            data: {redirect_url : '<?php echo $_SERVER['REQUEST_URI']; ?>'},
            success: function(result) {
                $('#pageSectionDetailsModel').modal('show');
                $('#pageSectionDetailsModel').html('');
                $('#pageSectionDetailsModel').html(result);
                $(".colorpickerinput").colorpicker({
                  format: 'hex',
                  component: '.input-group-append',
                });
            }
        });
    }

function select_seo_focus_keyword(focus_keyword,focus_key_active) 
{
    content_seo_data(focus_keyword);
    $('.focus_key_active_remove').removeClass('badge badge-success');
    $('.focus_key_active_remove').addClass('badge badge-primary');
    $('.'+focus_key_active).addClass('badge badge-success');
}

function addComponentsModel(content_id,content_type_key,m_subdomain,content_row_id) {

     $.ajax({
         url: "<?php echo base_url(); ?>cms/content/add_components_model/"+content_type_key+"/"+content_id+'/'+m_subdomain+'/'+content_row_id,
          type: 'POST',
          data: {redirect_url : '<?php echo $_SERVER['REQUEST_URI']; ?>'},
         success: function(result) {
             $('.show--media-library-model').modal('show');
             $('.show--media-library-model').html('');
             $('.show--media-library-model').html(result);
            feather.replace();
            load_components_data();
      
         }
     });
  }

function addCommentsModel(content_id,m_subdomain) {

    $.ajax({
        url: "<?php echo base_url(); ?>cms/content/add_comments_model/"+content_id+'/'+m_subdomain,
        type: 'POST',
        data: {redirect_url : '<?php echo $_SERVER['REQUEST_URI']; ?>'},
        success: function(result) {
            $('.show--media-library-model').modal('show');
            $('.show--media-library-model').html('');
            $('.show--media-library-model').html(result);
        }
    });
}   

  function addContentRowModel(content_id,content_type_key,m_subdomain) {

    $.ajax({
        url: "<?php echo base_url(); ?>cms/content/add_content_rows_model/"+content_type_key+"/"+content_id+'/'+m_subdomain,
        type: 'POST',
        data: {redirect_url : '<?php echo $_SERVER['REQUEST_URI']; ?>'},
        success: function(result) {
            $('.show--media-library-model').modal('show');
            $('.show--media-library-model').html('');
            $('.show--media-library-model').html(result);
        }
    });
  }


  function editContentRowModel(content_id,content_type_key,m_subdomain,content_row_id) {

$.ajax({
    url: "<?php echo base_url(); ?>cms/content/edit_content_rows_model/"+content_type_key+"/"+content_id+'/'+m_subdomain+'/'+content_row_id,
    type: 'POST',
    data: {redirect_url : '<?php echo $_SERVER['REQUEST_URI']; ?>'},
    success: function(result) {
        $('.show--media-library-model').modal('show');
        $('.show--media-library-model').html('');
        $('.show--media-library-model').html(result);
    }
});
}


  function viewContentEditSeoMetadetailsModel(page_id,m_subdomain) 
  {
        $.ajax({
            url: "<?php echo base_url(); ?>cms/content/content_seo_meta_details_model/<?= $selected_language ?>/"+page_id+'/'+m_subdomain,
            type: 'POST',
            data: {redirect_url : '<?php echo $_SERVER['REQUEST_URI']; ?>'},
            success: function(result) {
                    $('#pageSectionDetailsModel').modal('show');
                    $('#pageSectionDetailsModel').html('');
                    $('#pageSectionDetailsModel').html(result);
            }
        });
  }



  function viewContentComponentsEditdetailsModel(page_id,content_component_id,component_key,m_subdomain) {
 
        var selected_language = '<?php echo (!empty($this->uri->segment(1)) ? $this->uri->segment(1)  : 'inter') ; ?>';
      
        if (selected_language != '') 
        {

          $.ajax({
            url: "<?php echo base_url(); ?>cms/content/content_component_section_details_model/"+page_id+"/"+content_component_id+"/"+component_key+"/"+m_subdomain+"/"+selected_language,
            success: function(result) {
                $('#pageSectionDetailsModel').modal('show');
                $('#pageSectionDetailsModel').html('');
                $('#pageSectionDetailsModel').html(result);

                window.setTimeout(function () {
                  $('#pageSectionDetailsModel .CodeMirror').each(function () {
                    if (this.CodeMirror) {
                      this.CodeMirror.refresh();
                    }
                  });
                }, 120);
              
                $(".datepicker").daterangepicker({
                  locale: { format: "YYYY-MM-DD" },
                  singleDatePicker: true
                });
                
                tinymce.init({
                    selector: '.tinymce-editor',
                    document_base_url: '<?php echo base_url() ?>',
                    height: 280,
                    plugins: [
                    'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
                    'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
                    'insertdatetime', 'media', 'table', 'help', 'wordcount'
                    ],
                    toolbar: 'undo redo | blocks | ' +
                    'bold italic backcolor | alignleft aligncenter ' +
                    'alignright alignjustify | bullist numlist outdent indent | ' +
                    'removeformat | help',
                    content_style: 'body { font-family:Helvetica,Arial,sans-serif; font-size:16px }'
                });

                $(".datetimepicker").daterangepicker({
                  locale: { format: "YYYY-MM-DD HH:mm:ss" },
                  showDropdowns: true,
                  singleDatePicker: true,
                  timePicker: true,
                  timePicker24Hour: true
                });

                $(".timepicker").timepicker({
                  icons: {
                    up: "fas fa-chevron-up",
                    down: "fas fa-chevron-down"
                  }
                });

                $(".colorpickerinput").colorpicker({
                  format: 'hex',
                  component: '.input-group-append',
                });
            }
        });
      }
      else
      {
        error_message('Select first Language','toster', "");
      }

  }


  function viewColorSchemaDetailsModel(content_id,site_id) {
    $.ajax({
        url: "<?php echo base_url(); ?>cms/content/color_schema_details_model/"+content_id+"/"+site_id,
        success: function(result) {
            $('#pageSectionDetailsModel').modal('show');
            $('#pageSectionDetailsModel').html('');
            $('#pageSectionDetailsModel').html(result);
        }
    });

  }

  function viewRowColorSchemaDetailsModel(row_id,site_id) {
    $.ajax({
        url: "<?php echo base_url(); ?>cms/content/row_color_schema_details_model/"+row_id+"/"+site_id,
        success: function(result) {
            $('#pageSectionDetailsModel').modal('show');
            $('#pageSectionDetailsModel').html('');
            $('#pageSectionDetailsModel').html(result);
        }
    });

  }
</script>

<script type="text/javascript">
    function editColorSchemesModal(color_scheme_id) {
        $.ajax({
            url: "<?php echo base_url(); ?>qmcore/setting/edit_color_schemes_setting_model/<?= $m_subdomain ?>/"+color_scheme_id,
            success: function(result) {
                $('.show--media-library-model').modal('show');
                $('.show--media-library-model').html('');
                $('.show--media-library-model').html(result);
                $(".colorpickerinput").colorpicker({
                format: 'hex',
                component: '.input-group-append',
                });

            }
        });
    }
</script>
<style>
.modal-dialog,
.modal-content {
    /* 80% of window height */
    height: 95%;
}

.modal-body {
    /* 100% = dialog height, 120px = header + footer */
    max-height: calc(100% - 120px);
    overflow-y: scroll;
}
  </style>

<script>
    function copyContentComponentModel(component_id) {
      /*  Component Form Model */

      $.ajax({
          url: "<?php echo base_url(); ?>cms/content/copyContentComponentDetailsModel/"+component_id,
          type: 'POST',
          data: {redirect_url : '<?php echo $_SERVER['REQUEST_URI']; ?>'},
          success: function(result) {
              $('.show--media-library-model').modal('show');
              $('.show--media-library-model').html('');
              $('.show--media-library-model').html(result);
          }
      });
    }
  </script>
<script>


    // function contentRowOrderUpdate(row_id) 
    // {
    //   var content_row_value = $('#content_row_'+row_id).val();
    //     if(content_row_value != '')
    //     {
    //       $.ajax({
    //           url: "<?php echo base_url(); ?>cms/content/contentRowOrderUpdate/"+row_id,
    //           type: 'POST',
    //           dataType: 'JSON',
    //           data: { row_order:content_row_value},
    //           success: function (data)
    //           {

    //               if (data.status == 400)
    //               {
    //                   error_message(data.msg, data.msg_type, "");
    //               }
    //               if (data.status == 200)
    //               {
    //                   success_message(data.msg, data.msg_type);
    //               }
    //           }
    //       });
    //     }  
    // }


    // function contentComponentOrderUpdate(component_id) {
    //     var component_order_value = $('#content_component_'+component_id).val();
    //     if(component_order_value != '')
    //     {
    //       $.ajax({
    //           url: "<?php echo base_url(); ?>cms/content/contentComponentOrderUpdate/"+component_id,
    //           type: 'POST',
    //           dataType: 'JSON',
    //           data: { component_order:component_order_value},
    //           success: function (data)
    //           {

    //               if (data.status == 400)
    //               {
    //                   error_message(data.msg, data.msg_type, "");
    //               }
    //               if (data.status == 200)
    //               {
    //                   success_message(data.msg, data.msg_type);
    //               }
    //           }
    //       });
    //     }
    // }
  </script>
  
  <script type="text/javascript">
        function content_component_status_change(component_id)
        {

             if(!$('input:checkbox#status'+component_id).is(':checked')){
                var status = 0;
             }else{
                var status = 1;
             }
          
              $.ajax({
                  url: '<?php echo base_url(); ?>/cms/content/contentComponentStatusUpdate/'+ component_id +'/'+ status,
                  type: 'get',
                  dataType: 'JSON',
                  success: function (data)
                  {

                      if (data.status == 400)
                      {
                          error_message(data.msg, data.msg_type, "");
                      }
                      if (data.status == 401)
                      {
                          error_message(data.msg, data.msg_type, data.url);
                      }
                      if (data.status == 200)
                      {
                          success_message(data.msg, data.msg_type);
                      }
                      if (data.status == 201)
                      {
                          var r_url = data.url;

                          success_message(data.msg, data.msg_type, 1, r_url);
                      }
                  }
              });
         }
        
      </script>  


<script type="text/javascript">

        function content_status_change(content_id)
        {
            if(!$('input:checkbox#content_status'+content_id).is(':checked'))
            {
                var status = 0;
            }
            else
            {
                var status = 1;
            }
          

                $.ajax({
                    url: '<?php echo base_url(); ?>/cms/content/contentStatusUpdate/'+ content_id +'/'+ status,
                    type: 'get',
                    dataType: 'JSON',
                    success: function (data)
                    {

                        if (data.status == 400)
                        {
                            error_message(data.msg, data.msg_type, "");
                        }
                        if (data.status == 401)
                        {
                            error_message(data.msg, data.msg_type, data.url);
                        }
                        if (data.status == 200)
                        {
                            success_message(data.msg, data.msg_type);
                        }
                        if (data.status == 201)
                        {
                            var r_url = data.url;

                            success_message(data.msg, data.msg_type, 1, r_url);
                        }
                    }
                });


        }
        
        function content_row_status_change(content_row_id)
        {

             if(!$('input:checkbox#status_content_row'+content_row_id).is(':checked')){
                var status = 0;
             }else{
                var status = 1;
             }
          
              $.ajax({
                  url: '<?php echo base_url(); ?>/cms/content/contentRowStatusUpdate/'+ content_row_id +'/'+ status,
                  type: 'get',
                  dataType: 'JSON',
                  success: function (data)
                  {

                      if (data.status == 400)
                      {
                          error_message(data.msg, data.msg_type, "");
                      }
                      if (data.status == 401)
                      {
                          error_message(data.msg, data.msg_type, data.url);
                      }
                      if (data.status == 200)
                      {
                          success_message(data.msg, data.msg_type);
                      }
                      if (data.status == 201)
                      {
                          var r_url = data.url;

                          success_message(data.msg, data.msg_type, 1, r_url);
                      }
                  }
              });
         }
        
      </script>  

<script type="text/javascript">
  function checkUniquePageSlug() {
    var slug =  $('#slug').val();
    if (/^[a-zA-Z0-9-_ ]*$/.test(slug) == false) {
        $(".qm_submit_btn").hide();
        $("#slug").css("border", "1px solid red");
        error_message('Your search string contains illegal characters.','izitoast', "");
        $(".edit_slug_input").removeClass('hide'); 
        $(".edit_slug_link").addClass('hide');
    }
    else
    {

        $.ajax({
            url:'<?=base_url()?>cms/content/check_unique_content_slug<?= '/'.$edit_data->id; ?>',
            method:'post',
            dataType:'json',
            data: {slug:slug},
            success:function(data){
            if (data.status == 400)
            {
                $(".edit_slug_input").removeClass('hide'); 
                $(".edit_slug_link").addClass('hide');

                $(".qm_submit_btn").hide();
                $("#slug").css("border", "1px solid red");
                error_message(data.msg, data.msg_type, "");
            }
            if (data.status == 201)
            {
                $(".qm_submit_btn").show();
                $("#slug").removeAttr("style");
                mgvResizeSlugInput();
            }
        
            }

        });
    }
}

$('#slug').on('input', function() {
    var slug =  $('#slug').val();
    var slug = slug.toLowerCase();
    var slug = slug.replace(/([,.€~!@#$%^&*?()_+=`{}\[\]\|\\:;'<>])+/g, '');
    var slug = slug.trim();
    var slug = slug.replace(/\s+/g, '-').toLowerCase();
    var slug = slug.replace(/[^a-z0-9-]/g, '');
    var slug = slug.replace(/[-]+/g, '-');
    $('#slug').val(slug);
    mgvResizeSlugInput();
    checkUniquePageSlug()
});

$( "#homepage" ).on( "click", function() {
    var homepage = 0;
    if ($(this).prop('checked')==true){ 
        var homepage = 1;
    }

    $.ajax({
        url: '<?php echo base_url(); ?>/cms/content/contentHomepageUpdate/<?= $edit_data->id ?>/'+ homepage,
        type: 'get',
        dataType: 'JSON',
        success: function (data)
        {

            if (data.status == 400)
            {
                error_message(data.msg, data.msg_type, "");
            }
            if (data.status == 401)
            {
                error_message(data.msg, data.msg_type, data.url);
            }
            if (data.status == 200)
            {
                success_message(data.msg, data.msg_type);
            }
            if (data.status == 201)
            {
                var r_url = data.url;

                success_message(data.msg, data.msg_type, 1, r_url);
            }
        }
    });

} );

$( "#default_content" ).on( "click", function() {
    var default_content = 0;
    if ($(this).prop('checked')==true){ 
        var default_content = 1;
    }

    $.ajax({
        url: '<?php echo base_url(); ?>/cms/content/contentDefaultUpdate/<?= $edit_data->id ?>/<?= $edit_data->content_type_key ?>/'+ default_content,
        type: 'get',
        dataType: 'JSON',
        success: function (data)
        {

            if (data.status == 400)
            {
                error_message(data.msg, data.msg_type, "");
            }
            if (data.status == 401)
            {
                error_message(data.msg, data.msg_type, data.url);
            }
            if (data.status == 200)
            {
                success_message(data.msg, data.msg_type);
            }
            if (data.status == 201)
            {
                var r_url = data.url;

                success_message(data.msg, data.msg_type, 1, r_url);
            }
        }
    });

} );


$( "#sitemap_index" ).on( "click", function() {
    var sitemap_index = 0;
    if ($(this).prop('checked')==true){ 
        var sitemap_index = 1;
    }

    $.ajax({
        url: '<?php echo base_url(); ?>/cms/content/contentSitemapIndexUpdate/<?= $edit_data->id ?>/'+ sitemap_index,
        type: 'get',
        dataType: 'JSON',
        success: function (data)
        {

            if (data.status == 400)
            {
                error_message(data.msg, data.msg_type, "");
            }
            if (data.status == 401)
            {
                error_message(data.msg, data.msg_type, data.url);
            }
            if (data.status == 200)
            {
                success_message(data.msg, data.msg_type);
            }
            if (data.status == 201)
            {
                var r_url = data.url;

                success_message(data.msg, data.msg_type, 1, r_url);
            }
        }
    });

} );

function viewContentMediaModel(image_type,site_id='') {
    /* image_type single and multiple*/
    $.ajax({
        url: "<?php echo base_url(); ?>cms/image/content_media_library_model/"+image_type+"/"+site_id,
        success: function(result) {
            $('.show--media-library-model').html(result);
            $('.show--media-library-model').modal('show');
        }
    });
}


function content_preview_media_image(image_type,image_hidden_id='',site_folder='')
{
    if(image_hidden_id != ''){
      var image_id = $('#'+image_hidden_id).val();
    }else{
      var image_id = $("#image_id").val();
    }
    $.ajax({
        url: "<?php echo base_url(); ?>cms/image/content_preview_media_image/"+image_type+"/"+site_folder,
        type:'post',
        data:{image_id:image_id},
        success: function(result) {
            if(image_hidden_id != '')
            {
                $('#preview_'+image_hidden_id).html(result);
            }
            else
            {
                $('#preview_image').html(result);
            }
            $(".set_featured_image").hide();
            <?php  $url = base_url(get_lang().'/cms/content/update_content_featured_img_details/'.$m_subdomain.'/'.$edit_data->id); ?>
            add_update_image_details('update_featured_img_details','<?php echo $url  ?>');

        }
    });
}
</script>
<script type="text/javascript">
function comment_status_change(id,status)
{  
    $.ajax({
        url: '<?php echo base_url(); ?>cms/content/commentStatusChange/'+ id +'/'+ status,
        type: 'get',
        dataType: 'JSON',
        success: function (data)
        {

            if (data.status == 400)
            {
                error_message(data.msg, data.msg_type, "");
            }
            if (data.status == 401)
            {
                error_message(data.msg, data.msg_type, data.url);
            }
            if (data.status == 200)
            {
                success_message(data.msg, data.msg_type);
            }
            if (data.status == 201)
            {
                var r_url = data.url;

                success_message(data.msg, data.msg_type, 1, r_url);
            }
        }
    });

}


function add_update_content_format_details(form_id, url)
{
    tinyMCE.triggerSave(true,true);
    var data = new FormData(document.getElementById(form_id)); 
    data.append('title', $('#title').val());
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
                error_message(data.msg, data.msg_type, "");
            }
            if (data.status == 401)
            {
                error_message(data.msg, data.msg_type, data.url);
            }
            if (data.status == 200)
            {
                success_message(data.msg, data.msg_type);
            }
            if (data.status == 201)
            {
                if(form_id == 'add_company_document' ||  form_id == 'add_lead_document' ){
                 
                     $("#documents-tab").trigger("click");
                }
                if(form_id == 'add_lead_note'){
                 
                     $("#notes-tab").trigger("click");
                }
                if(form_id == 'add_lead_event'){
                 
                     $("#events_of_lead-tab").trigger("click");
                }

                $('#customercontactsModal').modal('hide');
                $('#staffContactModal').modal('hide');
                
                var r_url = data.url;

                success_message(data.msg, data.msg_type, 1, r_url);
            }
            $('.qm_submit_btn').removeClass('btn-progress disabled');
        }
    });
}


    
function add_update_title_slug_details(form_id, url)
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
                error_message(data.msg, data.msg_type, "");
            }
            if (data.status == 200)
            {
                <?php if (empty($mgv_permalink_editor) && !empty($edit_data)) { $mgv_permalink_editor = mgv_content_permalink_editor($edit_data); } ?>
                var mgvPermalinkPrefix = <?= json_encode(!empty($mgv_permalink_editor['prefix']) ? $mgv_permalink_editor['prefix'] : mgv_content_permalink($edit_data)); ?>;
                var mgvPermalinkUsesSlug = <?= !empty($mgv_permalink_editor['uses_slug']) ? 'true' : 'false'; ?>;
                var mgvUpdatedPermalink = mgvPermalinkUsesSlug ? (mgvPermalinkPrefix + data.slug) : mgvPermalinkPrefix;
                if (mgvPermalinkUsesSlug && data.slug) {
                    $('.content_url_slug').html($('<div>').text(mgvPermalinkPrefix).html() + '<span id="editable-post-name">' + $('<div>').text(data.slug).html() + '</span>');
                    mgvOriginalSlug = data.slug;
                    $('#slug').val(data.slug);
                } else {
                    $('.content_url_slug').text(mgvUpdatedPermalink);
                }
                $(".content_url_slug").attr("href", mgvUpdatedPermalink);
                $(".content_url_preview").attr("href", mgvUpdatedPermalink + (mgvUpdatedPermalink.indexOf('?') === -1 ? '?' : '&') + "preview=<?= date('YmdHis'); ?>");
                $('.edit_slug_input').addClass('hide');
                $('.edit_slug_link').removeClass('hide');
                $('.title_edit_button').addClass('hide');
                success_message(data.msg, data.msg_type);
            }
           
            $('.qm_submit_btn').removeClass('btn-progress disabled');
        },
        error: function ()
        {
            $('.qm_submit_btn').removeClass('btn-progress disabled');
            error_message('Unable to save the permalink. Please try again.','izitoast', "");
        }
    });
}


</script>
     
<script>
    function addCustomCssFormDetails(form_id, url)
	{
        var data = new FormData(document.getElementById(form_id));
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
                    error_message(data.msg, data.msg_type, ""); 
			
				}
				if (data.status == 201)
				{
					var r_url = data.url;
                    success_message(data.msg, data.msg_type,1,r_url);
				
				}

            }
        });
    }

	function addCommentFormDetails(form_id, url)
	{
		rquired_check();
		var data = new FormData(document.getElementById(form_id));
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
                    error_message(data.msg, data.msg_type, ""); 
					$("#qm_form_message_div").html('');
					$("#qm_form_message_div").html(data.msg);
					
				}
				if (data.status == 401)
				{
                   
					$("#cap_sum").css('border-color','#dc3545');
					$("#cap_sum").css('background-image','#dc3545');
				


				}
				if (data.status == 201)
				{
					var r_url = data.url;
                    success_message(data.msg, data.msg_type,1,r_url);
				
				}

			}
		});
	}

    function rquired_check()
	{
		$('form#qm_contegnt_comment_data').find('.form-control').each(function(){
			if(!$(this).is(':required'))
			{
				$('#'+this.id).css("border-color", "#a6afaa");
				$('#'+this.id).css("background-image", "none");

				
			} 
		})
	}





    function deleteFeaturedImage(url)
    {
        $('.qm_submit_btn').addClass('btn-progress disabled');
        swal({
            title: "Are you sure?",
            text: 'Once deleted, you will not be able to recover this data.',
            icon: 'warning',
            buttons: true,
            dangerMode: true,
        })
        .then((willDelete)=>{

            if (willDelete) {
            
                $.ajax({
                    url: url,
                    type: 'get',
                    dataType: 'JSON',
                    success: function (data)
                    {
                        if (data.status == 400)
                        {
                            error_message(data.msg, data.msg_type, "");
                        }
                    
                        if (data.status == 200)
                        {
                            $(".set_featured_image").show();
                            $("#preview_image").html('');
                            $(".set_featured_image").html('<input type="hidden" name="image_id" id="image_id"><a href="javascript:void(0)"  onclick="viewContentMediaModel(`single`);"><?= lang('cms_content_field_set_cover_img'); ?></a>');
                            success_message(data.msg, data.msg_type);
                        }
                    }
                });

            } else {
            }
            $('.qm_submit_btn').removeClass('btn-progress disabled');
        })     
    } 


    
</script>
<script>
    function spinRewriterContent(content_id) 
    { 
        tinymce.remove();
        var spin_rewriter_content = $('#spin_rewriter_content').text();
        tinymce.init({
                        selector: '.tinymce-editor-text',
                        document_base_url: '<?php echo base_url() ?>/',
                        height: 500,
                        plugins: [
                        'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
                        'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
                        'insertdatetime', 'media', 'table', 'help', 'wordcount'
                        ],
                        toolbar: 'undo redo | blocks | ' +
                        'bold italic backcolor | alignleft aligncenter ' +
                        'alignright alignjustify | bullist numlist outdent indent | ' +
                        'removeformat | help',
                        setup: function (editor) {
                            editor.on('init', function (e) {
                            //this gets executed AFTER TinyMCE is fully initialized
                            editor.setContent(spin_rewriter_content);
                            });
                        },
                        content_style: 'body { font-family:Helvetica,Arial,sans-serif; font-size:16px }'
                    });
    
    }


</script>
<script>
$( document ).ready(function() {
   
    $("#content_custom_css").each(function () {
      let editor = CodeMirror.fromTextArea(this, {
        lineNumbers: true,
        theme: "lucario",
        mode: 'text/css',
        cursorBlinkRate: false,
        height: 500,
        foldGutter: true,
        gutters: ["CodeMirror-linenumbers", "CodeMirror-foldgutter", "CodeMirror-lint-markers"],
        lint: true
      });
      editor.setSize("100%", 300);
      editor.on("blur", function(){editor.save();});
    });    
});


    function createUpdateCombineCSS(url)
    {
        $('.qm_submit_btn').addClass('btn-progress disabled');   
        $.ajax({
            url: url,
            type: 'get',
            dataType: 'JSON',
            success: function (data)
            {
                if (data.status == 400)
                {
                    error_message(data.msg, data.msg_type, "");
                }
                if (data.status == 200)
                {
                    success_message(data.msg, data.msg_type);
                }
            }
        });
        $('.qm_submit_btn').removeClass('btn-progress disabled');
    } 


    function ws_status_change(ws_id)
    {
            if($('input[id="ws_status'+ws_id+'"]').is(':checked'))
            {
                var status = 1;
            }
            else
            {
                var status = 0;
            }
            $.ajax({
                url: '<?php echo base_url(); ?>/cms/content/wsStatusUpdate/'+ ws_id +'/'+ status,
                type: 'get',
                dataType: 'JSON',
                success: function (data)
                {
                    if (data.status == 400)
                    {
                        error_message(data.msg, data.msg_type, "");
                    }
                    if (data.status == 200)
                    {
                        success_message(data.msg, data.msg_type);
                    }
                }
            });
        }

        $(document).on('click', '.mgv-post-editor .card:not(.mgv-post-main) > .card-header', function (e) {
            if ($(e.target).closest('a, button, input, select, textarea, label').length) {
                return;
            }
            $(this).closest('.card').toggleClass('closed');
        });

        $(document).on('click', '.mgv-seo-tab', function () {
            var tab = $(this).data('seo-tab');
            var box = $(this).closest('.mgv-seo-metabox');
            box.find('.mgv-seo-tab').removeClass('is-active').attr('aria-selected', 'false');
            $(this).addClass('is-active').attr('aria-selected', 'true');
            box.find('.mgv-seo-tab-panel').removeClass('is-active');
            box.find('.mgv-seo-tab-panel[data-seo-panel="' + tab + '"]').addClass('is-active');
        });

        $(document).on('click', '.mgv-seo-device', function () {
            var mode = $(this).data('mode');
            var preview = $(this).closest('.mgv-seo-preview');
            preview.find('.mgv-seo-device').removeClass('is-active');
            $(this).addClass('is-active');
            preview.removeClass('is-mobile is-desktop').addClass(mode === 'mobile' ? 'is-mobile' : 'is-desktop');
        });
</script>
