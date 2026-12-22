<link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/global/bundles/codemirror/theme/eclipse.css">
<!--start - media library modal -->
<div class="modal-dialog modal-lg mgv-component-edit-dialog">
  <div class="modal-content">
    <div class="modal-header">
      <div>
        <h4><?=  (isset($component_data->component_title_key) ? trim(ucfirst(lang($component_data->component_title_key))) : ''); ?></h4>
        <p class="mgv-row-modal-lead"><?php echo lang('cms_content_component_edit_desc'); ?></p>
      </div>
      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
      </button>
    </div>
    <div class="modal-body">
        <?php if (!empty($component_meta_data)) {?>
        <form id="update_content_components_meta_form" class="needs-validation" novalidate="">
            <input type="hidden" class="form-control"  name="component_id" value="<?php echo (!empty($component_data->id) ? $component_data->id : ''); ?>">
            <input type="hidden" class="form-control"  name="selected_language" value="<?php echo (!empty($selected_language) ? $selected_language : ''); ?>">
            <table class="table">
                <?php 
                foreach ($component_meta_data as $key => $component_meta) 
                { 
                        $component_setup_value = 'comp_meta_value_'.$selected_language ;
                        $component_meta_value = json_decode($component_meta->{$component_setup_value},true);
                        if (empty($component_meta_value)) 
                        {
                            $component_meta_value =($component_meta->{$component_setup_value});
                        }

                        if($component_meta->component_setup_type != 'BOOL')
                        {
                    ?>
    
                    <tr>
                        <td colspan="2"><b><?php echo lang($component_meta->component_setup_title_key) ; ?></b></td>
                    </tr>
                    <?php
                        }
                    ?>
                    <tr>
                        <td colspan="2"> 
                            <?php 
                      
                             switch ($component_meta->component_setup_type)
                            {
                                case 'TEXT':  
                                    if(!empty($component_meta->heading_field))
                                    {
                                        $title_heading_type_value = json_decode($component_meta->title_heading_type,true);
                                        
                                ?>

                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <select class="custom-select" id="title_heading_type_<?php echo $component_meta->id; ?>"  name="title_heading_type[<?php echo $component_meta->id; ?>]">
                                                <option value="1" <?= (!empty($title_heading_type_value) && ($title_heading_type_value == '1') ? 'selected' : '' ) ?>>H1</option>
                                                <option value="2" <?= (!empty($title_heading_type_value) && ($title_heading_type_value == '2') ? 'selected' : '' ) ?>>H2</option>
                                                <option value="3" <?= (!empty($title_heading_type_value) && ($title_heading_type_value == '3') ? 'selected' : '' ) ?>>H3</option>
                                                <option value="4" <?= (!empty($title_heading_type_value) && ($title_heading_type_value == '4') ? 'selected' : '' ) ?>>H4</option>
                                                <option value="5" <?= (!empty($title_heading_type_value) && ($title_heading_type_value == '5') ? 'selected' : '' ) ?>>H5</option>
                                                <option value="6" <?= (!empty($title_heading_type_value) && ($title_heading_type_value == '6') ? 'selected' : '' ) ?>>H6</option>
                                            </select>
                                        </div>
                                        <input type="text" onblur="replaceDoubleQuotesToSingleQuotes('component_setup_value_<?php echo $component_meta->id; ?>');" class="form-control"  id="component_setup_value_<?php echo $component_meta->id; ?>"  name="component_setup_value[<?php echo $component_meta->id; ?>]" value="<?php echo (!empty($component_meta_value) ? $component_meta_value : ''); ?>">
                                    </div>

                                <?php 
                                }
                                else
                                {
                                ?>
                                    <input type="text" onblur="replaceDoubleQuotesToSingleQuotes('component_setup_value_<?php echo $component_meta->id; ?>');" class="form-control"  id="component_setup_value_<?php echo $component_meta->id; ?>"  name="component_setup_value[<?php echo $component_meta->id; ?>]" value="<?php echo (!empty($component_meta_value) ? $component_meta_value : ''); ?>">
                                <?php 
                                }
                                ?>
                            <?php        
                                break;
                                case 'NUMBER': ?>
                                    <input type="number" class="form-control"   id="component_setup_value_<?php echo $component_meta->id; ?>" name="component_setup_value[<?php echo $component_meta->id; ?>]" value="<?php echo (!empty($component_meta_value) ? $component_meta_value : ''); ?>">
                            
                            <?php        
                                break;
                                case 'MULTI_IMAGE':    
                            ?>

                                 <input type="hidden" id="component_setup_value_<?php echo $component_meta->id; ?>"  name="component_setup_value[<?php echo $component_meta->id; ?>]" class="form-control" value="<?php echo (!empty($component_meta_value['image_data']['id']) ? $component_meta_value['image_data']['id'] : ''); ?>"  required="">
                                <a href="javascript:void(0)"  class="btn btn-secondary mgv-media-pick" onclick="viewComponentMediaModel('component_setup_value_<?php echo $component_meta->id; ?>','<?php echo $this->encryption->encrypt($site_details->id); ?>');"><i class="fas fa-image"></i> <?php echo lang('cms_content_select_image'); ?></a>

                                <div class="form-group row mb-4">
                                    <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3"></label>
                                    <div class="col-sm-12 col-md-7" id='preview_component_setup_value_<?php echo $component_meta->id; ?>'>
                                    <?php 
                                    if (!empty($component_meta_value['image_data']['upload_path'])) 
                                    {
                                    ?>
                                        <div id="aniimated-thumbnials" class="list-unstyled row clearfix">
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <img src="<?php echo (!empty($component_meta_value['image_data']['upload_path']) ? getImageUrlByImageUrl($component_meta_value['image_data']['upload_path'],get_site_folder()) : base_url().'assets/admin/global/img/no-image.jpg');?>">
                                                <button data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo lang('qmcore_delete_action'); ?>" type="button" onclick="delete_component_image_details('<?php echo $component_meta->id; ?>')" class="btn btn-secondary mgv-media-remove"><i class="fas fa-trash"></i> <?php echo lang('qmcore_delete_action'); ?></button>
                                            </div>
                                        </div>
                                    <?php 
                                    } 
                                    ?>
                                    </div>
                                </div>
                            

                            <?php        
                                break;
                                case 'VIDEO': 
                            ?>
                                    
                                <input type="hidden" id="component_setup_value_<?php echo $component_meta->id; ?>"  name="component_setup_value[<?php echo $component_meta->id; ?>]" class="form-control" value="<?php echo (!empty($component_meta_value['video_data']['id']) ? $component_meta_value['video_data']['id'] : ''); ?>"  required="">
                                <a href="javascript:void(0)"  class="btn btn-secondary mgv-media-pick" onclick="viewComponentVideoModel('component_setup_value_<?php echo $component_meta->id; ?>','<?php echo $this->encryption->encrypt($site_details->id); ?>');"><i class="fas fa-video"></i> <?php echo lang('cms_content_select_video'); ?></a>
                                <div class="form-group row mb-4">
                                    <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3"></label>
                                    <div class="col-sm-12 col-md-7" id='preview_component_setup_value_<?php echo $component_meta->id; ?>'>
                                        <?php 
                                        if (!empty($component_meta_value['video_data']['upload_path'])) 
                                        {
                                        ?>
                                        <div id="aniimated-thumbnials" class="list-unstyled row clearfix">
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <a target="_blank" href="<?php echo (!empty($component_meta_value['video_data']['upload_path']) ? getVideoByVideoId($component_meta_value['video_data']['id'],get_site_folder()) : base_url().'assets/admin/global/img/no-image.jpg');?>">
                                                    <img src="<?php echo (!empty($component_meta_value['video_data']['upload_path']) ? getVideoThumbnailByVideoId($component_meta_value['video_data']['id'],get_site_folder()) : base_url().'assets/admin/global/img/no-image.jpg');?>">
                                                </a>
                                                <?php $url = base_url('cms/content/delete_content_component_meta/'.$m_subdomain.'/'.$selected_language.'/'.$component_meta->id); ?>
                                                <button data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo lang('qmcore_delete_action'); ?>" type="button" onclick="delete_details('<?php echo $url ; ?>')" class="btn btn-secondary mgv-media-remove"><i class="fas fa-trash"></i> <?php echo lang('qmcore_delete_action'); ?></button>
                                            </div>
                                        </div>
                                        <?php 
                                        } 
                                        ?>
                                    </div>
                                </div>

                            <?php        
                                break;
                                case 'DOCUMENT': 
                            ?> 
                                <input type="hidden" id="component_setup_value_<?php echo $component_meta->id; ?>" name="component_setup_value[<?php echo $component_meta->id; ?>]" class="form-control" value="<?php echo (!empty($component_meta_value['document_data']['id']) ? $component_meta_value['document_data']['id'] : ''); ?>"  required="">
                                <a href="javascript:void(0)"  class="btn btn-secondary mgv-media-pick" onclick="viewComponentDocumentModel('component_setup_value_<?php echo $component_meta->id; ?>','<?php echo $this->encryption->encrypt($site_details->id); ?>');"><i class="fas fa-file"></i> <?php echo lang('cms_content_select_document'); ?></a>
                                <div class="form-group row mb-4">
                                    <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3"></label>
                                    <div class="col-sm-12 col-md-7" id='preview_component_setup_value_<?php echo $component_meta->id; ?>'>
                                        <?php 
                                        if (!empty($component_meta_value['document_data']['upload_path'])) 
                                        {
                                        ?>
                                        <div id="aniimated-thumbnials" class="list-unstyled row clearfix">
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <a target="_blank" href="<?php echo (!empty($component_meta_value['document_data']['upload_path']) ? getDocPathByDocId($component_meta_value['document_data']['id'],get_site_folder()) : base_url('assets/admin/global/img/default-docs.webp'));?>">
                                                    <img src="<?= base_url('assets/admin/global/img/default-docs.webp'); ?>">
                                                    <?php $url = base_url('cms/content/delete_content_component_meta/'.$m_subdomain.'/'.$selected_language.'/'.$component_meta->id); ?>
                                                    <button data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo lang('qmcore_delete_action'); ?>" type="button" onclick="delete_details('<?php echo $url ; ?>')" class="btn btn-secondary mgv-media-remove"><i class="fas fa-trash"></i> <?php echo lang('qmcore_delete_action'); ?></button>
                                                </a>
                                            </div>
                                        </div>
                                        <?php 
                                        } 
                                        ?>
                                    </div>
                                </div>


                            <?php        
                                break;
                                case 'IMAGE': ?>
                                <input type="hidden" id="component_setup_value_<?php echo $component_meta->id; ?>"  name="component_setup_value[<?php echo $component_meta->id; ?>]" class="form-control" value="<?php echo (!empty($component_meta_value['image_data']['id']) ? $component_meta_value['image_data']['id'] : ''); ?>"  required="">
                                <a href="javascript:void(0)"  class="btn btn-secondary mgv-media-pick" onclick="viewComponentMediaModel('component_setup_value_<?php echo $component_meta->id; ?>','<?php echo $this->encryption->encrypt($site_details->id); ?>');"><i class="fas fa-image"></i> <?php echo lang('cms_content_select_image'); ?></a>

                                <div class="form-group row mb-4">
                                    <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3"></label>
                                    <div class="col-sm-12 col-md-7" id='preview_component_setup_value_<?php echo $component_meta->id; ?>'>
                                    <?php 
                                    if (!empty($component_meta_value['image_data']['upload_path'])) 
                                    {
                                    ?>
                                        <div id="aniimated-thumbnials" class="list-unstyled row clearfix">
                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                <img src="<?php echo (!empty($component_meta_value['image_data']['upload_path']) ? getImageUrlByImageUrl($component_meta_value['image_data']['upload_path'],get_site_folder()) : base_url().'assets/admin/global/img/no-image.jpg');?>">
                                                <button data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo lang('qmcore_delete_action'); ?>" type="button" onclick="delete_component_image_details('<?php echo $component_meta->id; ?>')" class="btn btn-secondary mgv-media-remove"><i class="fas fa-trash"></i> <?php echo lang('qmcore_delete_action'); ?></button>
                                            </div>
                                        </div>
                                    <?php 
                                    } 
                                    ?>
                                    </div>
                                </div>
                            
                            <?php        
                            break;
                            case 'TABLE': ?>
                                <input type="hidden" id="table_class_component_setup_value_<?php echo $component_meta->id; ?>"  name="table_class_component_setup_value[<?php echo $component_meta->id; ?>]" class="form-control" value='<?php echo (!empty($component_meta_value['table_class']) ? $component_meta_value['table_class'] : ''); ?>'  required="">
                                <input type="hidden" id="component_setup_value_<?php echo $component_meta->id; ?>"  name="component_setup_value[<?php echo $component_meta->id; ?>]" class="form-control" value='<?php echo (!empty($component_meta_value['table_data']) ? $component_meta_value['table_data'] : ''); ?>'  required="">
                                <a href="javascript:void(0)"  class="btn btn-secondary mgv-media-pick" onclick="viewComponentTableModel('component_setup_value_<?= $component_meta->id; ?>','<?= $this->encryption->encrypt($site_details->id); ?>','<?= $component_meta->id; ?>');"><i class="fas fa-table"></i> <?php echo lang('cms_content_edit_table'); ?></a>

                            <?php        
                                break;
                                case 'TEXTAREA': ?>
                                <textarea class="form-control"  name="component_setup_value[<?php echo $component_meta->id; ?>]"><?php echo (!empty($component_meta_value) ? $component_meta_value : ''); ?></textarea>
                                
                            <?php        
                                break;
                                case 'HTML_TEXT': ?>
                                <textarea  name="component_setup_value[<?php echo $component_meta->id; ?>]" class="form-control codeeditor custom_html_code" required=""><?php echo (!empty($component_meta_value) ? $component_meta_value : ''); ?></textarea>
        
                            <?php        
                                break;
                                case 'URL': ?>
                                    <input type="text" class="form-control"  name="component_setup_value[<?php echo $component_meta->id; ?>]" value="<?php echo (!empty($component_meta_value) ? $component_meta_value : ''); ?>">
                            
                            <?php        
                                break;
                                case 'EMAIL': ?>
                                    <input type="email" class="form-control"  name="component_setup_value[<?php echo $component_meta->id; ?>]" value="<?php echo (!empty($component_meta_value) ? $component_meta_value : ''); ?>">
                            
                            <?php        
                                break;
                                case 'TEXTAREA_WITH_EDITOR': ?>



                                <textarea class="tinymce-editor form-control"name="component_setup_value[<?php echo $component_meta->id; ?>]"><?php echo (!empty($component_meta_value) ? $component_meta_value : ''); ?></textarea>
                             
                    
                            <?php        
                                break;
                                case 'DATE_PICKER': ?>
                                
                                <div class="form-group">
                                    <label></label>
                                    <input type="text" class="form-control datepicker"  name="component_setup_value[<?php echo $component_meta->id; ?>]" value="<?php echo (!empty($component_meta_value) ? $component_meta_value : ''); ?>">
                                </div>
                            
                            <?php        
                                break;
                                case 'DATE_TIME_PICKER': ?>
                                <input type="text" class="form-control datetimepicker"  name="component_setup_value[<?php echo $component_meta->id; ?>]" value="<?php echo (!empty($component_meta_value) ? $component_meta_value : ''); ?>">
                            
                            <?php        
                                break;
                                case 'TIME_PICKER': ?>
                                <input type="text" class="form-control timepicker"  name="component_setup_value[<?php echo $component_meta->id; ?>]" value="<?php echo (!empty($component_meta_value) ? $component_meta_value : ''); ?>">
                            
                            <?php        
                                break;
                                case 'COLOR_PICKER': ?>
                                
                                <div class="form-group">
                                    <label></label>
                                    <div class="input-group colorpickerinput">
                                        <input type="text" class="form-control"  name="component_setup_value[<?php echo $component_meta->id; ?>]" value="<?php echo (!empty($component_meta_value) ? $component_meta_value : ''); ?>">
                                        <div class="input-group-append">
                                        <div class="input-group-text">
                                            <i class="fas fa-fill-drip"></i>
                                        </div>
                                        </div>
                                    </div>
                                </div>
                            
                            <?php        
                                break;
                                case 'QM_FORM': ?>
                                    <select class="form-control" name="component_setup_value[<?php echo $component_meta->id; ?>]">
                                        <option value=""> <?php echo lang('qmcore_dropdown_choose_text'); ?></option>
                                        <?php 
                                            if (!empty($qm_forms_data)) {
                                            foreach ($qm_forms_data as $qm_form_data) 
                                            { ?>
                                                <option value="<?php echo $qm_form_data->id; ?>" <?php echo (!empty($component_meta_value) && ($component_meta_value ==  $qm_form_data->id) ? 'selected' : '' ); ?>><?php echo (!empty($qm_form_data->title) ? $qm_form_data->title : '' ); ?></option>
                                        <?php }
                                            } ?>
                                    </select>
                            <?php        
                                break;
                                case 'GALLERY': ?>
                                    <select class="form-control" name="component_setup_value[<?php echo $component_meta->id; ?>]">
                                        <option value=""> <?php echo lang('qmcore_dropdown_choose_text'); ?></option>
                                        <?php 
                                            if (!empty($gallery_data)) {
                                            foreach ($gallery_data as $gallery) 
                                            { ?>
                                                <option value="<?php echo $gallery->id; ?>" <?php echo (!empty($component_meta_value) && ($component_meta_value ==  $gallery->id) ? 'selected' : '' ); ?>><?php echo (!empty($gallery->gallery_title) ? $gallery->gallery_title : '' ); ?></option>
                                        <?php }
                                            } ?>
                                    </select>
                            <?php        
                                break;
                                case 'CONTENT_TYPE': 
                                    if (!empty($component_meta_value)) {
                                        $taxonomy_data = $this->content_model->taxonomyList($component_meta_value);
                                    }
                                 
                                ?>
                                    <select class="form-control" onchange="get_taxonomy_data_content_type('<?php echo 'taxonomy_field_'.($key+1) ?>',this.value);" name="component_setup_value[<?php echo $component_meta->id; ?>]">
                                        <option value=""> <?php echo lang('qmcore_dropdown_choose_text'); ?></option>
                                        <?php 
                                            if (!empty($content_types_data)) {
                                            foreach ($content_types_data as $content_type_data) 
                                            { ?>
                                                <option value="<?php echo $content_type_data->content_type_key; ?>" <?php echo (!empty($component_meta_value) && ($component_meta_value ==  $content_type_data->content_type_key) ? 'selected' : '' ); ?>><?php echo (!empty($content_type_data->content_type) ? lang($content_type_data->content_type) : '' ); ?></option>
                                        <?php }
                                            } ?>
                                    </select>
                            <?php        
                                break;
                                case 'SELL_CONTENT_TYPE': 
                                    if (!empty($component_meta_value)) {
                                        $taxonomy_data = $this->content_model->taxonomyList($component_meta_value);
                                    }
                                 
                                ?>
                                    <select class="form-control" onchange="get_taxonomy_data_content_type('<?php echo 'taxonomy_field_'.($key+1) ?>',this.value);" name="component_setup_value[<?php echo $component_meta->id; ?>]">
                                        <option value=""> <?php echo lang('qmcore_dropdown_choose_text'); ?></option>
                                        <?php 
                                            if (!empty($sell_content_types_data)) {
                                                foreach ($sell_content_types_data as $content_type_data) 
                                                { 
                                                ?>
                                                <option value="<?php echo $content_type_data->content_type_key; ?>" <?php echo (!empty($component_meta_value) && ($component_meta_value ==  $content_type_data->content_type_key) ? 'selected' : '' ); ?>><?php echo (!empty($content_type_data->content_type) ? lang($content_type_data->content_type) : '' ); ?></option>
                                        <?php   }
                                            } 
                                            ?>
                                    </select>
                            
                            <?php        
                                break;
                                case 'TAXONOMY': ?>


                                    <select class="form-control" id="taxonomy_field_<?php echo $key; ?>" name="component_setup_value[<?php echo $component_meta->id; ?>]">
                                        <option value=""> <?php echo lang('qmcore_dropdown_choose_text'); ?></option>

                                        <?php 
                                        if (!empty($taxonomy_data)) 
                                        {
                                            foreach ($taxonomy_data as $taxonomy) 
                                            { 

                                                $taxonomy_list_data = $this->content_model->getTaxonomyList($taxonomy->content_type_key,$taxonomy->taxonomy_key);
                                                if (!empty($taxonomy_list_data))
                                                {
                                
                                        ?>
                                                    <optgroup label="<?php echo (!empty($taxonomy->taxonomy_title_key) ? htmlspecialchars(mgv_display_label($taxonomy->taxonomy_title_key), ENT_QUOTES, 'UTF-8') : '' ); ?>">
                                                       <?php 
                                                        foreach ($taxonomy_list_data as $taxonomy_list) 
                                                        {
                                                       ?>
                                                        <option value="<?php echo (!empty($taxonomy_list->id) ? $taxonomy_list->id : '' ); ?>" <?php echo (!empty($component_meta_value) && ($component_meta_value == $taxonomy_list->id) ? 'selected' : '' ); ?>><?php echo (!empty($taxonomy_list->taxonomy_content) ? $taxonomy_list->taxonomy_content : '' ); ?></option>
                                                        <?php
                                                        }
                                                        ?>
                                                    </optgroup>
                                        <?php 
                                                }
                                            }
                                        } 
                                        ?>
                                    </select>
                            
                            <?php        
                                break;
                                case 'NAVIGATION_MENU': 
                            ?>
                                    <select class="form-control" name="component_setup_value[<?php echo $component_meta->id; ?>]">
                                        <option value=""><?php echo lang('qmcore_dropdown_choose_text'); ?></option>
                                        <?php foreach ($menus as $menu) { ?>
                                        <option value="<?php echo $menu->id; ?>"  <?php echo (!empty($component_meta_value['menu_data']['id']) && (!empty($menu->id )) && ($menu->id == $component_meta_value['menu_data']['id']) ? 'selected': '');?>><?php echo $menu->menu_name; ?></option>
                                        <?php } ?>
                                    </select>
                            
                            <?php        
                                break;
                                case 'BOOL': ?>

                                <div class="pretty p-icon p-smooth">
                                    <input type="checkbox" name="component_setup_value[<?php echo $component_meta->id; ?>]" value="<?php echo (!empty($component_meta_value) ? $component_meta_value : '1'); ?>" <?php  echo (!empty($component_meta_value) ? 'checked' : '' ); ?>/>
                                    <div class="state p-primary">
                                        <i class="icon fa fa-check"></i>
                                        <label> <b> <?= lang($component_meta->component_setup_title_key) ?></b></label>
                                    </div>
                                </div>
                            
                            <?php        
                                break;
                                case 'DROPDOWN':
                                   
                                    if (!empty($component_meta->meta_options)) 
                                    {
                                    $options = explode(',', $component_meta->meta_options);
                                   
                                ?>
                                <select class="form-control" name="component_setup_value[<?php echo $component_meta->id; ?>]">
                                    <option value=""><?php echo lang('qmcore_dropdown_choose_text') ?></option>
                                    <?php foreach ($options as $option) { ?>
                                    <option value="<?php echo $option; ?>" <?php echo (($option == $component_meta_value) ? 'selected': '');?>><?php echo $option; ?></option>
                                    <?php } ?>
                                </select>

                            <?php
                                    }  
                                break;       
                                default:
                                break;
                            }
                            ?>

                            
                            <?php if ($component_meta->component_setup_type == 'REPEATER') { 
                               
                                $child_component_data = $this->content_model->getChildContentComponent(array('content_component_id'=>$component_meta->content_component_id,'parent_key'=>$component_meta->component_setup_key,'level'=>'2'));    
                                  
                         
                            ?>
                        
                                <table id="addItem_field_<?php echo $component_meta->id; ?>_<?php echo $component_meta->field_number; ?>" class="table table-hover table-bordered">


                                    <tr >
                                        <?php 
                                        $check_child_component_data_value = array();
                                        foreach ($child_component_data as $child_component) { 
                                            
                                            if (!empty($child_component->{$component_setup_value})) 
                                            {
                                               $check_child_component_data_value = $child_component;
                                            }
                                          
                                           ?>
                                            <th><?php echo (isset($child_component->component_setup_title_key) ? ucfirst(lang($child_component->component_setup_title_key))  : ''); ?></th>
                                        <?php 
                                        } ?>
                                        <th><?php  echo lang('qmcore_action'); ?></th>
                                    </tr>

                                    <?php 
                                  

                                        $component_child_meta_value = json_decode((!empty($check_child_component_data_value->{$component_setup_value}) ? $check_child_component_data_value->{$component_setup_value} : '') ,true);
                                     
                                        if (!empty($component_child_meta_value)) {
                                          
                     
                                            foreach ($component_child_meta_value as $x => $component_value) 
                                            { 
                                               
                                                ?>
                                                <tr class="row_count" data-id="<?php echo $x; ?>">

                                                    
                                                    <?php 
                                                   
                                                    foreach ($child_component_data as $child_component) 
                                                    {

                                                        $component_child_meta_value = json_decode($child_component->{$component_setup_value},true);
                                                       
                                                      
                                                    ?>
                                                        <td  class="pb-2 pt-2">

                                                            <?php 
                                                            
                                                            switch ($child_component->component_setup_type)
                                                            {
                                                                case 'TEXT': 
                                                                    
                                                                if(!empty($child_component->heading_field))
                                                                { 

                                                                    $child_title_heading_type_value = json_decode($child_component->title_heading_type,true);
                                                       
                                                                ?>
                                                                    <div class="input-group mb-3">
                                                                        <div class="input-group-prepend">
                                                                            <select class="custom-select" id="title_heading_type_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_<?php echo $x; ?>"  name="title_heading_type[<?php echo $child_component->id; ?>][<?php echo $x; ?>]">
                                                                                <option value="1" <?= (!empty($child_title_heading_type_value[$x]) && ($child_title_heading_type_value[$x] == '1') ? 'selected' : '' ) ?>>H1</option>
                                                                                <option value="2" <?= (!empty($child_title_heading_type_value[$x]) && ($child_title_heading_type_value[$x] == '2') ? 'selected' : '' ) ?>>H2</option>
                                                                                <option value="3" <?= (!empty($child_title_heading_type_value[$x]) && ($child_title_heading_type_value[$x] == '3') ? 'selected' : '' ) ?>>H3</option>
                                                                                <option value="4" <?= (!empty($child_title_heading_type_value[$x]) && ($child_title_heading_type_value[$x] == '4') ? 'selected' : '' ) ?>>H4</option>
                                                                                <option value="5" <?= (!empty($child_title_heading_type_value[$x]) && ($child_title_heading_type_value[$x] == '5') ? 'selected' : '' ) ?>>H5</option>
                                                                                <option value="6" <?= (!empty($child_title_heading_type_value[$x]) && ($child_title_heading_type_value[$x] == '6') ? 'selected' : '' ) ?>>H6</option>
                                                                            </select>
                                                                        </div>
                                                                        <input type="text" name="component_setup_value[<?php echo $child_component->id; ?>][<?php echo $x; ?>]"id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_<?php echo $x; ?>" onblur="replaceDoubleQuotesToSingleQuotes('component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_<?php echo $x; ?>');" class="form-control" value="<?php echo (!empty($component_child_meta_value[$x]) ? $component_child_meta_value[$x] : '' ); ?>"  required="" >
                                                                    </div>
             
                                                                <?php 
                                                                }
                                                                else
                                                                {
                                                                    
                                                                ?>
                                                                    <input type="text" name="component_setup_value[<?php echo $child_component->id; ?>][<?php echo $x; ?>]"id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_<?php echo $x; ?>" onblur="replaceDoubleQuotesToSingleQuotes('component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_<?php echo $x; ?>');" class="form-control" value="<?php echo (!empty($component_child_meta_value[$x]) ? $component_child_meta_value[$x] : '' ); ?>"  required="" >
                                                                <?php
                                                                }
                                                                ?>
                                                            <?php        
                                                                break;
                                                                case 'NUMBER': ?>
                                                                    <input type="number" class="form-control"  name="component_setup_value[<?php echo $child_component->id; ?>][<?php echo $x; ?>]" value="<?php echo (!empty($component_child_meta_value[$x]) ? $component_child_meta_value[$x] : '' ); ?>" id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_<?php echo $x; ?>">
                                                            
                                                                    
                                                            
                                                            <?php        
                                                                break;
                                                                case 'VIDEO': 
                                                            ?>
                                                            
                                                                <input type="hidden" name="component_setup_value[<?php echo $child_component->id; ?>][<?php echo $x; ?>]"id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_<?php echo $x; ?>" class="form-control" value="<?php echo (!empty($component_child_meta_value[$x]['video_data']['id']) ? $component_child_meta_value[$x]['video_data']['id'] : '' ); ?>"  required="">
                                                                <a href="javascript:void(0)"  class="btn btn-secondary mgv-media-pick" onclick="viewComponentVideoModel('component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_<?php echo $x; ?>','<?php echo $this->encryption->encrypt($site_details->id); ?>');"><i class="fas fa-video"></i> <?php echo lang('cms_content_select_video'); ?></a>

                                                                <div class="form-group row mb-4">
                                                                    <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3"></label>
                                                                    <div class="col-sm-12 col-md-7" id='preview_component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_<?php echo $x; ?>'>
                                                                        <?php 
                                                                        if (!empty($component_child_meta_value[$x]['video_data']['upload_path'])) 
                                                                        {
                                                                        ?>
                                                                        <div id="aniimated-thumbnials" class="list-unstyled row clearfix">
                                                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                                                <a target="_blank" href="<?php echo (!empty($component_child_meta_value[$x]['video_data']['upload_path']) ? getVideoByVideoId($component_child_meta_value[$x]['video_data']['id'],get_site_folder()) : base_url().'assets/admin/global/img/no-image.jpg');?>">
                                                                                    <img src="<?php echo (!empty($component_child_meta_value[$x]['video_data']['upload_path']) ? getVideoThumbnailByVideoId($component_child_meta_value[$x]['video_data']['upload_path'],get_site_folder()) : base_url().'assets/admin/global/img/no-image.jpg');?>">
                                                                                <a>
                                                                                 <?php  $url = base_url('cms/content/update_content_components_meta/'.$m_subdomain.'/'.$page_id); ?>
                                                                                <button data-toggle="tooltip" data-placement="top" title="" onclick="delete_child_component_details('<?php echo $url ; ?>','<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_<?php echo $x; ?>');" data-original-title="<?php echo lang('qmcore_delete_action'); ?>" type="button"   class="btn btn-secondary mgv-media-remove"><i class="fas fa-trash"></i> <?php echo lang('qmcore_delete_action'); ?></button>
                                                                            </div>
                                                                        </div>
                                                                        <?php 
                                                                        }
                                                                        ?>
                                                                    </div>
                                                                </div>

                                                                

                                                            <?php        
                                                                break;
                                                                case 'DOCUMENT': 

                                                            ?>
                                                            
                                                                <input type="hidden" name="component_setup_value[<?php echo $child_component->id; ?>][<?php echo $x; ?>]"id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_<?php echo $x; ?>" class="form-control" value="<?php echo (!empty($component_child_meta_value[$x]['document_data']['id']) ? $component_child_meta_value[$x]['document_data']['id'] : '' ); ?>"  required="">
                                                                <a href="javascript:void(0)"  class="btn btn-secondary mgv-media-pick" onclick="viewComponentDocumentModel('component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_<?php echo $x; ?>','<?php echo $this->encryption->encrypt($site_details->id); ?>');"><i class="fas fa-file"></i> <?php echo lang('cms_content_select_document'); ?></a>

                                                                <div class="form-group row mb-4">
                                                                    <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3"></label>
                                                                    <div class="col-sm-12 col-md-7" id='preview_component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_<?php echo $x; ?>'>
                                                                        <?php 
                                                                        if (!empty($component_child_meta_value[$x]['document_data']['upload_path'])) 
                                                                        {
                                                                        ?>
                                                                        <div id="aniimated-thumbnials" class="list-unstyled row clearfix">
                                                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                                                <a target="_blank" href="<?php echo (!empty($component_child_meta_value[$x]['document_data']['upload_path']) ? getDocPathByDocId($component_child_meta_value[$x]['document_data']['id'],get_site_folder()) : base_url().'assets/admin/global/img/no-image.jpg');?>">
                                                                                    <img src="<?= base_url('assets/admin/global/img/default-docs.webp'); ?>">
                                                                                <a>
                                                                                <?php  $url = base_url('cms/content/update_content_components_meta/'.$m_subdomain.'/'.$page_id); ?>
                                                                                <button data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo lang('qmcore_delete_action'); ?>" type="button" onclick="delete_child_component_details('<?php echo $url ; ?>','<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_<?php echo $x; ?>')" class="btn btn-secondary mgv-media-remove"><i class="fas fa-trash"></i> <?php echo lang('qmcore_delete_action'); ?></button>
                                                                            </div>
                                                                        </div>
                                                                        <?php
                                                                        }
                                                                        ?>
                                                                    </div>
                                                                </div>

                                                            <?php        
                                                                break;
                                                                case 'IMAGE': 


                                                                ?>
                                                                <input type="hidden" name="component_setup_value[<?php echo $child_component->id; ?>][<?php echo $x; ?>]"id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_<?php echo $x; ?>" class="form-control" value="<?php echo (!empty($component_child_meta_value[$x]['image_data']['id']) ? $component_child_meta_value[$x]['image_data']['id'] : '' ); ?>"  required="">

                                                                <a href="javascript:void(0)"  class="btn btn-secondary mgv-media-pick" onclick="viewComponentMediaModel('component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_<?php echo $x; ?>','<?php echo $this->encryption->encrypt($site_details->id); ?>');"><i class="fas fa-image"></i> <?php echo lang('cms_content_select_image'); ?></a>
                                                               
                                                                <div class="form-group row mb-4">
                                                                    <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3"></label>
                                                                    <div class="col-sm-12 col-md-7" id='preview_component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_<?php echo $x; ?>'>
                                                                        <?php 
                                                                        if (!empty($component_child_meta_value[$x]['image_data']['upload_path'])) 
                                                                        {
                                                                        ?>
                                                                        <div id="aniimated-thumbnials" class="list-unstyled row clearfix">
                                                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                                                <img src="<?php echo (!empty($component_child_meta_value[$x]['image_data']['upload_path']) ? getImageUrlByImageUrl($component_child_meta_value[$x]['image_data']['upload_path'],get_site_folder()) : base_url().'assets/admin/global/img/no-image.jpg');?>">
                                                                                <button data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo lang('qmcore_delete_action'); ?>" type="button" onclick="delete_component_image_details('<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_<?php echo $x; ?>')" class="btn btn-secondary mgv-media-remove"><i class="fas fa-trash"></i> <?php echo lang('qmcore_delete_action'); ?></button>
                                                                            </div>
                                                                        </div>
                                                                        <?php
                                                                        }
                                                                        ?>
                                                                    </div>
                                                                </div>
                                                            <?php        
                                                                break;
                                                                case 'TABLE': 
                                                          
                                                                ?>
                                                                    <input type="hidden" id="table_class_component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_<?php echo $x; ?>"  name="table_class_component_setup_value[<?php echo $child_component->id; ?>][<?php echo $x; ?>]" class="form-control" value='<?php echo (!empty($component_child_meta_value[$x]['table_class'][1]) ? $component_child_meta_value[$x]['table_class'][1] : '' ); ?>'  required="">
                                                                    <input type="hidden" name="component_setup_value[<?php echo $child_component->id; ?>][<?php echo $x; ?>]"id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_<?php echo $x; ?>" class="form-control" value='<?php echo (!empty($component_child_meta_value[$x]['table_data'][1]) ? $component_child_meta_value[$x]['table_data'][1] : '' ); ?>' required="">
                                                                    <a href="javascript:void(0)"  class="btn btn-secondary mgv-media-pick" onclick="viewComponentTableModel('component_setup_value_<?= $component_meta->id; ?>_<?= $child_component->id; ?>_<?= $x; ?>','<?= $this->encryption->encrypt($site_details->id); ?>','<?= $child_component->id; ?>','<?= $x; ?>');"><i class="fas fa-table"></i> <?php echo lang('cms_content_edit_table'); ?></a>
                                                            <?php        
                                                                break;
                                                                case 'TEXTAREA': ?>
                                                                <textarea  class="form-control" name="component_setup_value[<?php echo $child_component->id; ?>][<?php echo $x; ?>]"id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_<?php echo $x; ?>" ><?php echo (!empty($component_child_meta_value[$x]) ? $component_child_meta_value[$x] : '' ); ?></textarea>
                                                                
                                                            <?php        
                                                                break;
                                                                case 'HTML_TEXT': ?>
                                                                <textarea  name="component_setup_value[<?php echo $child_component->id; ?>][<?php echo $x; ?>]" class="form-control codeeditor custom_html_code" required=""><?php echo (!empty($component_child_meta_value[$x]) ? $component_child_meta_value[$x] : '' ); ?></textarea>
                                        
                                                            <?php        
                                                                break;
                                                                case 'URL': ?>
                                                                    <input type="text" class="form-control"  name="component_setup_value[<?php echo $child_component->id; ?>][<?php echo $x; ?>]"id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_<?php echo $x; ?>" value="<?php echo (!empty($component_child_meta_value[$x]) ? $component_child_meta_value[$x] : '' ); ?>">
                                                            
                                                            <?php        
                                                                break;
                                                                case 'EMAIL': ?>
                                                                    <input type="email" class="form-control"  name="component_setup_value[<?php echo $child_component->id; ?>][<?php echo $x; ?>]"id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_<?php echo $x; ?>" value="<?php echo (!empty($component_child_meta_value[$x]) ? $component_child_meta_value[$x] : '' ); ?>">
                                                            
                                                            <?php        
                                                                break;
                                                                case 'TEXTAREA_WITH_EDITOR': ?>
                                                                <textarea  class="tinymce-editor" name="component_setup_value[<?php echo $child_component->id; ?>][<?php echo $x; ?>]"id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_<?php echo $x; ?>"><?php echo (!empty($component_child_meta_value[$x]) ? $component_child_meta_value[$x] : '' ); ?></textarea>
                                                            
                                                    
                                                            <?php        
                                                                break;
                                                                case 'DATE_PICKER': ?>
                                                                <input type="text" class="form-control datepicker" name="component_setup_value[<?php echo $child_component->id; ?>][<?php echo $x; ?>]"id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_<?php echo $x; ?>" value="<?php echo (!empty($component_child_meta_value[$x]) ? $component_child_meta_value[$x] : '' ); ?>">
                                                            
                                                            <?php        
                                                                break;
                                                                case 'DATE_TIME_PICKER': ?>
                                                                <input type="text" class="form-control datetimepicker" name="component_setup_value[<?php echo $child_component->id; ?>][<?php echo $x; ?>]"id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_<?php echo $x; ?>" value="<?php echo (!empty($component_child_meta_value[$x]) ? $component_child_meta_value[$x] : '' ); ?>">
                                                            
                                                            <?php        
                                                                break;
                                                                case 'TIME_PICKER': ?>
                                                                <input type="text" class="form-control timepicker" name="component_setup_value[<?php echo $child_component->id; ?>][<?php echo $x; ?>]"id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_<?php echo $x; ?>" value="<?php echo (!empty($component_child_meta_value[$x]) ? $component_child_meta_value[$x] : '' ); ?>">
                                                            
                                                            <?php        
                                                                break;
                                                                case 'COLOR_PICKER': ?>
                                                                
                                                                <div class="form-group">
                                                                    <label></label>
                                                                    <div class="input-group colorpickerinput">
                                                                        <input type="text" class="form-control" name="component_setup_value[<?php echo $child_component->id; ?>][<?php echo $x; ?>]"id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_<?php echo $x; ?>" value="<?php echo (!empty($component_child_meta_value[$x]) ? $component_child_meta_value[$x] : '' ); ?>">
                                                                        <div class="input-group-append">
                                                                        <div class="input-group-text">
                                                                            <i class="fas fa-fill-drip"></i>
                                                                        </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            
                                                            <?php        
                                                                break;
                                                                case 'QM_FORM': ?>
                                                                    <select class="form-control" name="component_setup_value[<?php echo $child_component->id; ?>][<?php echo $x; ?>]"id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_<?php echo $x; ?>">
                                                                        <option value=""> <?php echo lang('qmcore_dropdown_choose_text'); ?></option>
                                                                        <?php 
                                                                            if (!empty($qm_forms_data)) {
                                                                            foreach ($qm_forms_data as $qm_form_data) 
                                                                            { ?>
                                                                                <option value="<?php echo $qm_form_data->id; ?>" <?php echo (!empty($component_child_meta_value[$x]) && ($component_child_meta_value[$x] ==  $qm_form_data->id) ? 'selected' : '' ); ?>><?php echo (!empty($qm_form_data->title) ? $qm_form_data->title : '' ); ?></option>
                                                                        <?php }
                                                                            } ?>
                                                                    </select>
                                                            
                                                            <?php        
                                                                break;
                                                                case 'NAVIGATION_MENU': ?>
                                                                    <select class="form-control" name="component_setup_value[<?php echo $child_component->id; ?>][<?php echo $x; ?>]"id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_<?php echo $x; ?>" >
                                                                        <option value=""><?php echo lang('qmcore_dropdown_choose_text'); ?></option>
                                                                        <?php foreach ($menus as $menu) { ?>
                                                                        <option value="<?php echo $menu->id; ?>"  <?php echo (!empty($component_child_meta_value[$x]['menu_data']['id']) && ($menu->id == $component_child_meta_value[$x]['menu_data']['id']) ? 'selected': '');?>><?php echo $menu->menu_name; ?></option>
                                                                        <?php } ?>
                                                                    </select>
                                                            
                                                            <?php        
                                                                break;
                                                                case 'BOOL': ?>
                                                                
                                                                <div class="pretty p-icon p-smooth">
                                                                    <input type="checkbox" name="component_setup_value[<?php echo $child_component->id; ?>][<?php echo $x; ?>]"id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_<?php echo $x; ?>" value="<?php echo (!empty($component_child_meta_value[$x]) ? $component_child_meta_value[$x] : '1'); ?>" <?php echo (!empty($component_child_meta_value[$x]) ? 'cheched' : ''); ?>/>
                                                                    <div class="state p-primary">
                                                                        <i class="icon fa fa-check"></i>
                                                                        <label></label>
                                                                    </div>
                                                                </div>
                                                            
                                                            <?php        
                                                                break;
                                                                case 'DROPDOWN':
                                                                
                                                                    if (!empty($child_component->meta_options)) 
                                                                    {
                                                                    $options = explode(',', $child_component->meta_options);
                                                                
                                                                ?>
                                                                        <select class="form-control" name="component_setup_value[<?php echo $child_component->id; ?>][<?php echo $x; ?>]">
                                                                            <option value=""><?php echo lang('qmcore_dropdown_choose_text') ?></option>
                                                                            <?php foreach ($options as $option) { ?>
                                                                            <option value="<?php echo $option; ?>" <?php echo (($option == $component_child_meta_value[$x]) ? 'selected': '');?>><?php echo $option; ?></option>
                                                                            <?php } ?>
                                                                        </select>

                                                                    <?php 
                                                                    } 
                                                                    ?>
                                                            <?php        
                                                                break;
                                                                case 'VIDEO': ?>
                                                                    <input type="text" class="form-control"  name="component_setup_value[<?php echo $child_component->id; ?>][<?php echo $x; ?>]" value="<?php echo (!empty($component_child_meta_value[$x]) ? $component_child_meta_value[$x] : '' ); ?>" id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_<?php echo $x; ?>">
                                                                 
                                                                        

                                                            <?php  
                                                                break;       
                                                                default:
                                                                break;
                                                            }
                                                            ?>
                                                            
                                                        </td>

                                                       
                                                       
                                                    <?php 
                                                     }
                                                    ?>
                                                    <td width="4%" class="pb-2 pt-2">
                                                        <?php 
                                                        $url = base_url('cms/content/update_content_components_meta/'.$m_subdomain.'/'.$page_id); 
                                                        ?>
                                                   
                                                        <a href="javascript:void(0)" onclick="$(this).closest('tr').remove();" class="text-danger cls_delete_row has-icon qm_submit_btn" value="Delete"><i class="fas fa-times"></i></a>
                                                    </td>
                                                </tr>

                                    <?php  }

                                        }else{
                                     ?>          
                                        <tr class="row_count" data-id="1">
                                            <?php 
                                            foreach ($child_component_data as $child_component) 
                                            {
                                            
                                            
                                            ?>
                                            <td  class="pb-2 pt-2">








                                                <?php 
                                                            
                                                            switch ($child_component->component_setup_type)
                                                            { 
                                                                case 'TEXT':  
                                                                if (!empty($child_component->heading_field)) 
                                                                {
                                                                
                                                                ?>
                                                                    <div class="input-group mb-3">
                                                                        <div class="input-group-prepend">
                                                                            <select class="custom-select" name="title_heading_type[<?php echo $child_component->id; ?>][1]"id="title_heading_type_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_1">
                                                                                <option value="1" <?= (!empty($child_component->title_heading_type) && ($child_component->title_heading_type == '1') ? 'selected' : '' ) ?>>H1</option>
                                                                                <option value="2" <?= (!empty($child_component->title_heading_type) && ($child_component->title_heading_type == '2') ? 'selected' : '' ) ?>>H2</option>
                                                                                <option value="3" <?= (!empty($child_component->title_heading_type) && ($child_component->title_heading_type == '3') ? 'selected' : '' ) ?>>H3</option>
                                                                                <option value="4" <?= (!empty($child_component->title_heading_type) && ($child_component->title_heading_type == '4') ? 'selected' : '' ) ?>>H4</option>
                                                                                <option value="5" <?= (!empty($child_component->title_heading_type) && ($child_component->title_heading_type == '5') ? 'selected' : '' ) ?>>H5</option>
                                                                                <option value="6" <?= (!empty($child_component->title_heading_type) && ($child_component->title_heading_type == '6') ? 'selected' : '' ) ?>>H6</option>
                                                                            </select>
                                                                        </div>
                                                                        <input type="text" name="component_setup_value[<?php echo $child_component->id; ?>][1]"id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_1" class="form-control" required="" >
                                                                    </div>
                                                                <?php
                                                                }
                                                                else
                                                                {
                                                                ?>
                                                                    <input type="text" name="component_setup_value[<?php echo $child_component->id; ?>][1]"id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_1" class="form-control" required="" >
                                                                <?php 
                                                                }
                                                                ?>
                                                            <?php        
                                                                break;
                                                                case 'NUMBER': ?>
                                                                    <input type="number" class="form-control"  name="component_setup_value[<?php echo $child_component->id; ?>][1]" id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_1">
                                                            
                                                            <?php        
                                                                break;
                                                                case 'VIDEO': 
                                                            ?>
                                                            

                                                                <input type="hidden" name="component_setup_value[<?php echo $child_component->id; ?>][1]"id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_1" class="form-control"  required="">
                                                                <a href="javascript:void(0)"  class="btn btn-secondary mgv-media-pick" onclick="viewComponentVideoModel('component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_1','<?php echo $this->encryption->encrypt($site_details->id); ?>');"><i class="fas fa-video"></i> <?php echo lang('cms_content_select_video'); ?></a>
                                                                <div class="form-group row mb-4">
                                                                    <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3"></label>
                                                                    <div class="col-sm-12 col-md-7" id='preview_component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_1'>
                                                                    <div id="aniimated-thumbnials" class="list-unstyled row clearfix">
                                                                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                                            <img src="<?php echo base_url('assets/admin/global/img/no-image.jpg');?>">
                                                                        </div>
                                                                    </div>
                                                                    </div>
                                                                </div>


                                                            <?php        
                                                                break;
                                                                case 'DOCUMENT': 
                                                            ?>
                                                            
                                                                <input type="hidden" name="component_setup_value[<?php echo $child_component->id; ?>][1]"id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_1" class="form-control"  required="">
                                                                <a href="javascript:void(0)"  class="btn btn-secondary mgv-media-pick" onclick="viewComponentDocumentModel('component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_1','<?php echo $this->encryption->encrypt($site_details->id); ?>');"><i class="fas fa-file"></i> <?php echo lang('cms_content_select_document'); ?></a>
                                                                <div class="form-group row mb-4">
                                                                    <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3"></label>
                                                                    <div class="col-sm-12 col-md-7" id='preview_component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_1'>
                                                                    <div id="aniimated-thumbnials" class="list-unstyled row clearfix">
                                                                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                                            <img src="<?= base_url('assets/admin/global/img/default-docs.webp'); ?>">
                                                                        </div>
                                                                    </div>
                                                                    </div>
                                                                </div>

                                                            
                                                            <?php        
                                                                break;
                                                                case 'IMAGE': ?>
                                                                <input type="hidden" name="component_setup_value[<?php echo $child_component->id; ?>][1]"id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_1" class="form-control"  required="">

                                                                <a href="javascript:void(0)"  class="btn btn-secondary mgv-media-pick" onclick="viewComponentMediaModel('component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_1','<?php echo $this->encryption->encrypt($site_details->id); ?>');"><i class="fas fa-image"></i> <?php echo lang('cms_content_select_image'); ?></a>
                                                                <?php  $image_data=array();  ?>

                                                                <div class="form-group row mb-4">
                                                                    <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3"></label>
                                                                    <div class="col-sm-12 col-md-7" id='preview_component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_1'>
                                                                    <div id="aniimated-thumbnials" class="list-unstyled row clearfix">
                                                                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                                        <img src="<?php echo (!empty($image_data->upload_path) ? getImageUrlByImageUrl($image_data->upload_path,get_site_folder()) : base_url().'assets/admin/global/img/no-image.jpg');?>">
                                                                        </div>
                                                                    </div>
                                                                    </div>
                                                                </div>
                                                            
                                                            <?php        
                                                            break;
                                                            case 'TABLE': ?>
                                                                <input type="hidden" id="table_class_component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_1"  name="table_class_component_setup_value[<?php echo $child_component->id; ?>][1]" class="form-control"  required="">
                                                                <input type="hidden" id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_1"  name="component_setup_value[<?php echo $child_component->id; ?>][1]" class="form-control"  required="">
                                                                <a href="javascript:void(0)"  class="btn btn-secondary mgv-media-pick" onclick="viewComponentTableModel('component_setup_value_<?= $component_meta->id; ?>_<?= $child_component->id; ?>_1','<?= $this->encryption->encrypt($site_details->id); ?>','<?= $child_component->id; ?>','1');"><i class="fas fa-table"></i> <?php echo lang('cms_content_edit_table'); ?></a>
                                                            <?php        
                                                                break;
                                                                case 'TEXTAREA': ?>
                                                                <textarea  class="form-control" name="component_setup_value[<?php echo $child_component->id; ?>][1]"id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_1" ></textarea>
                                                                
                                                            <?php        
                                                                break;
                                                                case 'HTML_TEXT': ?>
                                                                <textarea  name="component_setup_value[<?php echo $child_component->id; ?>][1]" class="form-control codeeditor custom_html_code" required=""></textarea>
                                                            
                                                            <?php        
                                                                break;
                                                                case 'EMAIL': ?>
                                                                    <input type="email" class="form-control"  name="component_setup_value[<?php echo $child_component->id; ?>][1]"id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_1" >
                                                            
                                                            <?php        
                                                                break;
                                                                case 'URL': ?>
                                                                    <input type="text" class="form-control"  name="component_setup_value[<?php echo $child_component->id; ?>][1]"id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_1" >
                                                            
                                                            <?php        
                                                                break;
                                                                case 'TEXTAREA_WITH_EDITOR': ?>
                                                                <textarea  class="tinymce-editor" name="component_setup_value[<?php echo $child_component->id; ?>][1]"id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_1"></textarea>
                                                            
                                                    
                                                            <?php        
                                                                break;
                                                                case 'DATE_PICKER': ?>
                                                                <input type="text" class="form-control datepicker" name="component_setup_value[<?php echo $child_component->id; ?>][1]"id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_1">
                                                            
                                                            <?php        
                                                                break;
                                                                case 'DATE_TIME_PICKER': ?>
                                                                <input type="text" class="form-control datetimepicker" name="component_setup_value[<?php echo $child_component->id; ?>][1]"id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_1" >
                                                            
                                                            <?php        
                                                                break;
                                                                case 'TIME_PICKER': ?>
                                                                <input type="text" class="form-control timepicker" name="component_setup_value[<?php echo $child_component->id; ?>][1]"id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_1">
                                                            
                                                            <?php        
                                                                break;
                                                                case 'COLOR_PICKER': ?>
                                                                
                                                                <div class="form-group">
                                                                    <label></label>
                                                                    <div class="input-group colorpickerinput">
                                                                        <input type="text" class="form-control" name="component_setup_value[<?php echo $child_component->id; ?>][1]"id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_1">
                                                                        <div class="input-group-append">
                                                                        <div class="input-group-text">
                                                                            <i class="fas fa-fill-drip"></i>
                                                                        </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            
                                                            <?php        
                                                                break;
                                                                case 'QM_FORM': ?>
                                                                    <select class="form-control" name="component_setup_value[<?php echo $child_component->id; ?>][1]"id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_1">
                                                                        <option value=""> <?php echo lang('qmcore_dropdown_choose_text'); ?></option>
                                                                        <?php 
                                                                            if (!empty($qm_forms_data)) {
                                                                            foreach ($qm_forms_data as $qm_form_data) 
                                                                            { ?>
                                                                                <option value="<?php echo $qm_form_data->id; ?>"><?php echo (!empty($qm_form_data->title) ? $qm_form_data->title : '' ); ?></option>
                                                                        <?php }
                                                                            } ?>
                                                                    </select>
                                                            
                                                            <?php        
                                                                break;
                                                                case 'NAVIGATION_MENU': ?>
                                                                    <select class="form-control" name="component_setup_value[<?php echo $child_component->id; ?>][1]"id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_1" >
                                                                        <option value=""><?php echo lang('qmcore_dropdown_choose_text'); ?></option>
                                                                        <?php foreach ($menus as $menu) { ?>
                                                                        <option value="<?php echo $menu->id; ?>"><?php echo $menu->menu_name; ?></option>
                                                                        <?php } ?>
                                                                    </select>
                                                            
                                                            <?php        
                                                                break;
                                                                case 'BOOL': ?>
                                                                
                                                                <div class="pretty p-icon p-smooth">
                                                                    <input type="checkbox" name="component_setup_value[<?php echo $child_component->id; ?>][1]"  id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_1" value="1"/>
                                                                    <div class="state p-primary">
                                                                        <i class="icon fa fa-check"></i>
                                                                        <label></label>
                                                                    </div>
                                                                </div>
                                                            
                                                            <?php        
                                                                break;
                                                                case 'VIDEO': ?>
                                                                    <input type="text" class="form-control"  name="component_setup_value[<?php echo $child_component->id; ?>][1]" >
                                                                 
                                                                        
                                                            <?php        
                                                                break;
                                                                case 'DROPDOWN': 
                                                                    if (!empty($child_component->meta_options)) 
                                                                    {
                                                                    $options = explode(',', $child_component->meta_options);
                                                                
                                                                ?>
                                                                        <select class="form-control" name="component_setup_value[<?php echo $child_component->id; ?>][1]">
                                                                            <option value=""></option>
                                                                            <?php foreach ($options as $option) { ?>
                                                                            <option value="<?php echo $option; ?>"><?php echo $option; ?></option>
                                                                            <?php } ?>
                                                                        </select>

                                                                    <?php 
                                                                    } 
                                                             
                                                                break;       
                                                                default:
                                                                break;
                                                            }
                                                            ?>



                                            </td>
                                            <?php 
                                            } 
                                            ?>

                                            <td width="4%"  class="pb-2 pt-2">
                                                <a href="javascript:void(0)" onclick="field_deleteRow(this)" class="text-danger cls_delete_row has-icon qm_submit_btn" value="Delete"><i class="fas fa-times"></i></a>
                                            </td> 
                                          
                                            
                                        </tr>  
                                        <?php 
                                        } 
                                        ?>     
                                 
                                </table>

                              
                                    <button id="add-item" class="btn btn-secondary btn-sm mgv-repeater-add" name="add-new-item" onclick="addMoreField('addItem_field_<?php echo $component_meta->id; ?>_<?php echo $component_meta->field_number; ?>','<?php echo $component_meta->id; ?>-<?php echo $child_component->id; ?>-<?php echo $component_meta->content_component_id; ?>-<?php echo $component_meta->component_setup_key; ?>','<?php echo (!empty($x) ? $x : 2 ); ?>');" type="button" ><span class="fa fa-plus"></span> <?php echo lang('cms_comp_set_add_more_btn'); ?></button>
                                    <br><br>
                            
                                
                            <?php } ?>





                            <?php if ($component_meta->component_setup_type == 'GROUP') { 
                                
                                    $child_component_data = $this->content_model->getChildContentComponent(array('content_component_id'=>$component_meta->content_component_id,'parent_key'=>$component_meta->component_setup_key,'level'=>'2'));    
                                   
                                    ?>

                                    <table id="addItem_field_<?php echo $component_meta->id; ?>_<?php echo $component_meta->field_number; ?>" class="table table-hover table-bordered">


                                        <tr >
                                            <?php 
                                            $check_child_component_data_value = array();
                                            foreach ($child_component_data as $child_component) {
                                            if (!empty($child_component->{$component_setup_value})) 
                                            {
                                               $check_child_component_data_value = $child_component;
                                            } ?>
                                                <th><?php echo (isset($child_component->component_setup_title_key) ? ucfirst(lang($child_component->component_setup_title_key))  : ''); ?></th>
                                            <?php 
                                            } ?>
                                        </tr>

                                        <?php 
                                            $component_child_meta_value = json_decode((!empty($check_child_component_data_value->{$component_setup_value}) ? $check_child_component_data_value->{$component_setup_value} : ''),true);
                                          
                                            if (!empty($component_child_meta_value)) {
                                               
                                                 ?>
                                                    <tr class="row_count" data-id="1">

                                                        
                                                        <?php 
                                                    
                                                        foreach ($child_component_data as $child_component) 
                                                        {
                                                            $component_child_meta_value = json_decode($child_component->{$component_setup_value},true);
                                                          
                                                        ?>
                                                            <td  class="pb-2 pt-2">

                                                                <?php 
                                                                if ($child_component->component_setup_type == 'TEXT') 
                                                                {   ?>
                                                                    <input type="text"  onblur="replaceDoubleQuotesToSingleQuotes('component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>');" id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>" name="component_setup_value[<?php echo $child_component->id; ?>]" class="form-control" value="<?php echo (!empty($component_child_meta_value) ? $component_child_meta_value : '' ); ?>"  required="" >
                                                                <?php 
                                                                }
                                                                else if ($child_component->component_setup_type == 'NUMBER') 
                                                                {?>
                                                                    <input type="number" id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>" name="component_setup_value[<?php echo $child_component->id; ?>]" class="form-control" value="<?php echo (!empty($component_child_meta_value) ? $component_child_meta_value : '' ); ?>"  required="" >
                                                               
                                                                <?php 
                                                                }
                                                                else if ($child_component->component_setup_type == 'BOOL') 
                                                                {?>

                                                                    <div class="pretty p-icon p-smooth">
                                                                        <input type="checkbox" id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>" name="component_setup_value[<?php echo $child_component->id; ?>]" <?php echo (!empty($component_child_meta_value) ? 'checked' : '' ); ?> value="1"/>
                                                                        <div class="state p-primary">
                                                                            <i class="icon fa fa-check"></i>
                                                                            <label></label>
                                                                        </div>
                                                                    </div>

                                                                <?php 
                                                                }
                                                                else if ($child_component->component_setup_type == 'EMAIL') 
                                                                {?>
                                                                    <input type="email" id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>" name="component_setup_value[<?php echo $child_component->id; ?>]" class="form-control" value="<?php echo (!empty($component_child_meta_value) ? $component_child_meta_value : '' ); ?>"  required="" >
                                                               
                                                                <?php 
                                                                }
                                                                else if ($child_component->component_setup_type == 'URL') 
                                                                {?>
                                                                    <input type="text" id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>" name="component_setup_value[<?php echo $child_component->id; ?>]" class="form-control" value="<?php echo (!empty($component_child_meta_value) ? $component_child_meta_value : '' ); ?>"  required="" >
                                                               
                                                                <?php 
                                                                }
                                                                else if ($child_component->component_setup_type == 'DATE_PICKER') 
                                                                {?>
                                                                    <input type="text" id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>" name="component_setup_value[<?php echo $child_component->id; ?>]" class="form-control datepicker" value="<?php echo (!empty($component_child_meta_value) ? $component_child_meta_value : '' ); ?>"  required="" >
                                                               
                                                                <?php 
                                                                }
                                                                else if ($child_component->component_setup_type == 'VIDEO') 
                                                                {?>
                                                                    <input type="text" id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>" name="component_setup_value[<?php echo $child_component->id; ?>]" class="form-control " value="<?php echo (!empty($component_child_meta_value) ? $component_child_meta_value : '' ); ?>"  required="" >
                                                               
                                                                <?php 
                                                                }
                                                                else if ($child_component->component_setup_type == 'DATE_TIME_PICKER') 
                                                                {?>
                                                                    <input type="text" id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>" name="component_setup_value[<?php echo $child_component->id; ?>]" class="form-control datetimepicker" value="<?php echo (!empty($component_child_meta_value) ? $component_child_meta_value : '' ); ?>"  required="" >
                                                               
                                                                <?php 
                                                                }
                                                                else if ($child_component->component_setup_type == 'TIME_PICKER') 
                                                                {?>
                                                                    <input type="text" id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>" name="component_setup_value[<?php echo $child_component->id; ?>]" class="form-control timepicker" value="<?php echo (!empty($component_child_meta_value) ? $component_child_meta_value : '' ); ?>"  required="" >
                                                               
                                                                <?php 
                                                                }
                                                                else if ($child_component->component_setup_type == 'DROPDOWN') 
                                                                {

                                                                    if (!empty($child_component->meta_options)) 
                                                                    {
                                                                    $options = explode(',', $child_component->meta_options);
                                                                
                                                                ?>
                                                                        <select class="form-control" id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>" name="component_setup_value[<?php echo $child_component->id; ?>]">
                                                                            <option value=""><?php echo lang('qmcore_dropdown_choose_text') ?></option>
                                                                            <?php foreach ($options as $option) { ?>
                                                                            <option value="<?php echo $option; ?>"><?php echo $option; ?></option>
                                                                            <?php } ?>
                                                                        </select>

                                                                    <?php 
                                                                    } 

                                                                }
                                                                else if ($child_component->component_setup_type == 'COLOR_PICKER') 
                                                                {?>

                                                                <div class="form-group">
                                                                    <label></label>
                                                                    <div class="input-group colorpickerinput">
                                                                        <input type="text" class="form-control" id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>" name="component_setup_value[<?php echo $child_component->id; ?>]" value="<?php echo (!empty($component_child_meta_value) ? $component_child_meta_value : '' ); ?>" >
                                                                        <div class="input-group-append">
                                                                        <div class="input-group-text">
                                                                            <i class="fas fa-fill-drip"></i>
                                                                        </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            
                                                               <?php 
                                                                }
                                                                else if ($child_component->component_setup_type == 'TEXTAREA_WITH_EDITOR') 
                                                                {?>
                                                                    <textarea  class="tinymce-editor" name="component_setup_value[<?php echo $child_component->id; ?>]"id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>"><?php echo (!empty($component_child_meta_value) ? $component_child_meta_value : '' ); ?></textarea>
                                                                  
                                                                <?php
                                                                }
                                                                else if($child_component->component_setup_type == 'VIDEO')
                                                                {
                                                                ?>
                                                                 <input type="hidden" id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>" name="component_setup_value[<?php echo $component_meta->id; ?>]" class="form-control" value="<?php echo (!empty($component_child_meta_value['video_data']['id']) ? $component_child_meta_value[$x]['video_data']['id'] : '' ); ?>"  required="">
                                                                <a href="javascript:void(0)"  class="btn btn-secondary mgv-media-pick" onclick="viewComponentVideoModel('component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>','<?php echo $this->encryption->encrypt($site_details->id); ?>');"><i class="fas fa-video"></i> <?php echo lang('cms_content_select_video'); ?></a>
                                                                <div class="form-group row mb-4">
                                                                    <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3"></label>
                                                                    <div class="col-sm-12 col-md-7" id='preview_component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>'>
                                                                    <?php 
                                                                    if (!empty($component_child_meta_value['video_data']['upload_path'])) 
                                                                    {
                                                                     ?>
                                                                        <div id="aniimated-thumbnials" class="list-unstyled row clearfix">
                                                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                                                <a target="_blank" href="<?php echo (!empty($component_child_meta_value['video_data']['upload_path']) ? getVideoByVideoId($component_child_meta_value['video_data']['id'],get_site_folder()) : base_url().'assets/admin/global/img/no-image.jpg');?>">
                                                                                    <img src="<?php echo (!empty($component_child_meta_value['video_data']['upload_path']) ? getVideoThumbnailByVideoId($component_child_meta_value['video_data']['upload_path'],get_site_folder()) : base_url().'assets/admin/global/img/no-image.jpg');?>">
                                                                                <a>
                                                                            </div>
                                                                        </div>
                                                                        <?php 
                                                                        }
                                                                        ?>
                                                                    </div>
                                                                </div>


                                                                <?php
                                                                }
                                                                else if($child_component->component_setup_type == 'DOCUMENT')
                                                                {
                                                                ?>
                                                                <input type="hidden" id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>" name="component_setup_value[<?php echo $component_meta->id; ?>]" class="form-control" value="<?php echo (!empty($component_child_meta_value['document_data']['id']) ? $component_child_meta_value[$x]['document_data']['id'] : '' ); ?>"  required="">
                                                                <a href="javascript:void(0)"  class="btn btn-secondary mgv-media-pick" onclick="viewComponentDocumentModel('component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>','<?php echo $this->encryption->encrypt($site_details->id); ?>');"><i class="fas fa-file"></i> <?php echo lang('cms_content_select_document'); ?></a>
                                                                <div class="form-group row mb-4">
                                                                    <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3"></label>
                                                                    <div class="col-sm-12 col-md-7" id='preview_component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>'>
                                                                    <div id="aniimated-thumbnials" class="list-unstyled row clearfix">
                                                                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                                            <a target="_blank" href="<?php echo (!empty($component_child_meta_value['document_data']['upload_path']) ? getDocPathByDocId($component_child_meta_value['document_data']['id'],get_site_folder()) : base_url().'assets/admin/global/img/no-image.jpg');?>">
                                                                                <img src="<?= base_url('assets/admin/global/img/default-docs.webp'); ?>">
                                                                            <a>
                                                                        </div>
                                                                    </div>
                                                                    </div>
                                                                </div>

                                                                <?php
                                                                }
                                                                else if($child_component->component_setup_type == 'IMAGE')
                                                                {
                                                                ?>
                                                                    <input type="hidden" id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>" name="component_setup_value[<?php echo $child_component->id; ?>]" class="form-control"  value="<?php echo (!empty($component_child_meta_value['image_data']['id']) ? $component_child_meta_value['image_data']['id'] : '' ); ?>"  required="">
                                                                    <a href="javascript:void(0)"  class="btn btn-secondary mgv-media-pick" onclick="viewComponentMediaModel('component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>','<?php echo $this->encryption->encrypt($site_details->id); ?>');"><i class="fas fa-image"></i> <?php echo lang('cms_content_select_image'); ?></a>
                                                                    <div class="form-group row mb-4">
                                                                        <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3"></label>
                                                                        <div class="col-sm-12 col-md-7" id='preview_component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>'>
                                                                        <div id="aniimated-thumbnials" class="list-unstyled row clearfix">
                                                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                                                <img src="<?php echo (!empty($component_child_meta_value['image_data']['upload_path']) ? getImageUrlByImageUrl($component_child_meta_value['image_data']['upload_path'],get_site_folder()) : base_url().'assets/admin/global/img/no-image.jpg' );?>">
                                                                                <button data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo lang('qmcore_delete_action'); ?>" type="button" onclick="delete_component_image_details('<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>')" class="btn btn-secondary mgv-media-remove"><i class="fas fa-trash"></i> <?php echo lang('qmcore_delete_action'); ?></button>
                                                                            </div>
                                                                        </div>
                                                                        </div>
                                                                    </div>
                                                                
                                                                <?php
                                                                }
                                                                else if($child_component->component_setup_type == 'TABLE')
                                                                {
                                                                ?>
                                                                    <input type="hidden" id="table_class_component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>" name="table_class_component_setup_value[<?php echo $child_component->id; ?>]" class="form-control"  value='<?php echo (!empty($component_child_meta_value['table_class']) ? $component_child_meta_value['table_class'] : '' ); ?>'  required="">
                                                                    <input type="hidden" id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>" name="component_setup_value[<?php echo $child_component->id; ?>]" class="form-control"  value='<?php echo (!empty($component_child_meta_value['table_data']) ? $component_child_meta_value['table_data'] : '' ); ?>'  required="">
                                                                    <a href="javascript:void(0)"  class="btn btn-secondary mgv-media-pick" onclick="viewComponentTableModel('component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>','<?php echo $this->encryption->encrypt($site_details->id); ?>','<?= $child_component->id; ?>');"><i class="fas fa-table"></i> <?php echo lang('cms_content_edit_table'); ?></a>
                                                                <?php 
                                                                }
                                                                else if($child_component->component_setup_type == 'NAVIGATION_MENU')
                                                                {
                                                                  
                                                                ?>

                                                                    <select class="form-control" name="component_setup_value[<?php echo $child_component->id; ?>]"id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>" >
                                                                        <option value=""><?php echo lang('qmcore_dropdown_choose_text'); ?></option>
                                                                        <?php foreach ($menus as $menu) { ?>
                                                                        <option value="<?php echo $menu->id; ?>" <?php echo  (!empty($component_child_meta_value['menu_data']['id']) && ($component_child_meta_value['menu_data']['id'] == $menu->id)  ?  'selected' : '' ); ?>  ><?php echo $menu->menu_name; ?></option>
                                                                        <?php } ?>
                                                                    </select>



                                                                <?php 
                                                                }
                                                                else if ($child_component->component_setup_type == 'TEXTAREA') 
                                                                {?>
                                                                    <textarea  class="form-control" name="component_setup_value[<?php echo $child_component->id; ?>]"id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>"><?php echo (!empty($component_child_meta_value) ? $component_child_meta_value : '' ); ?></textarea>
                                                                
                                                                <?php 
                                                                }
                                                                else if ($child_component->component_setup_type == 'HTML_TEXT') 
                                                                {?>
                                                                    <textarea  name="component_setup_value[<?php echo $child_component->id; ?>][1]" class="form-control codeeditor custom_html_code" required=""><?php echo (!empty($component_child_meta_value) ? $component_child_meta_value : '' ); ?></textarea>
                                                            
                                                                <?php 
                                                                } ?>
                                                                
                                                            </td>
                                                        <?php 
                                                        }
                                                        ?>

                                                    </tr>

                                        <?php 

                                            }else{
                                        ?>          
                                            <tr class="row_count" data-id="1">
                                                <?php 
                                                foreach ($child_component_data as $child_component) 
                                                {
                                                
                                                
                                                ?>
                                                <td  class="pb-2 pt-2">
                                                    <?php 
                                                    if ($child_component->component_setup_type == 'TEXT') 
                                                    {   ?>
                                                        <input type="text" id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>" onblur="replaceDoubleQuotesToSingleQuotes('component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>');" name="component_setup_value[<?php echo $child_component->id; ?>]" class="form-control" value="<?php echo (!empty($component_child_meta_value) ? $component_child_meta_value : '' ); ?>"  required="" >
                                                   
                                                        <?php 
                                                    }
                                                    else if ($child_component->component_setup_type == 'NUMBER') 
                                                    {
                                                    ?>
                                                        <input type="number" id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>" name="component_setup_value[<?php echo $child_component->id; ?>]" class="form-control" value="<?php echo (!empty($component_child_meta_value) ? $component_child_meta_value : '' ); ?>"  required="" >
                                                   
                                                    <?php 
                                                    }
                                                    else if ($child_component->component_setup_type == 'BOOL') 
                                                    {?>

                                                        <div class="pretty p-icon p-smooth">
                                                            <input type="checkbox" id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>" name="component_setup_value[<?php echo $child_component->id; ?>]" <?php echo (!empty($component_child_meta_value) ? 'checked' : '' ); ?> value="1"/>
                                                            <div class="state p-primary">
                                                                <i class="icon fa fa-check"></i>
                                                                <label></label>
                                                            </div>
                                                        </div>
                                                        
                                                    <?php 
                                                    }
                                                    else if ($child_component->component_setup_type == 'EMAIL') 
                                                    {
                                                    ?>
                                                    <input type="email" id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>" name="component_setup_value[<?php echo $child_component->id; ?>]" class="form-control" value="<?php echo (!empty($component_child_meta_value) ? $component_child_meta_value : '' ); ?>"  required="" >
                                                   
                                                    <?php 
                                                    }
                                                    else if ($child_component->component_setup_type == 'URL') 
                                                    {
                                                    ?>
                                                    <input type="text" id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>" name="component_setup_value[<?php echo $child_component->id; ?>]" class="form-control" value="<?php echo (!empty($component_child_meta_value) ? $component_child_meta_value : '' ); ?>"  required="" >
                                                   

                                                    <?php 
                                                    }
                                                    else if ($child_component->component_setup_type == 'DATE_PICKER') 
                                                    {?>
                                                        <input type="text" id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>" name="component_setup_value[<?php echo $child_component->id; ?>]" class="form-control datepicker" value="<?php echo (!empty($component_child_meta_value) ? $component_child_meta_value : '' ); ?>"  required="" >
                                                    
                                                    <?php 
                                                    }
                                                    else if ($child_component->component_setup_type == 'VIDEO') 
                                                    {?>
                                                        <input type="text" id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>" name="component_setup_value[<?php echo $child_component->id; ?>]" class="form-control " value="<?php echo (!empty($component_child_meta_value) ? $component_child_meta_value : '' ); ?>"  required="" >
                                                    
                                                    <?php 
                                                    }
                                                    else if ($child_component->component_setup_type == 'DATE_TIME_PICKER') 
                                                    {?>
                                                        <input type="text" id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>" name="component_setup_value[<?php echo $child_component->id; ?>]" class="form-control datetimepicker" value="<?php echo (!empty($component_child_meta_value) ? $component_child_meta_value : '' ); ?>"  required="" >
                                                    
                                                    <?php 
                                                    }
                                                    else if ($child_component->component_setup_type == 'TIME_PICKER') 
                                                    {?>
                                                        <input type="text" id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>" name="component_setup_value[<?php echo $child_component->id; ?>]" class="form-control timepicker" value="<?php echo (!empty($component_child_meta_value) ? $component_child_meta_value : '' ); ?>"  required="" >


                                                    <?php 
                                                    }
                                                    else if ($child_component->component_setup_type == 'DROPDOWN') 
                                                    {

                                                        if (!empty($child_component->meta_options)) 
                                                        {
                                                        $options = explode(',', $child_component->meta_options);
                                                    
                                                    ?>
                                                            <select class="form-control" id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>" name="component_setup_value[<?php echo $child_component->id; ?>]">
                                                                <option value=""><?php echo lang('qmcore_dropdown_choose_text') ?></option>
                                                                <?php foreach ($options as $option) { ?>
                                                                <option value="<?php echo $option; ?>"><?php echo $option; ?></option>
                                                                <?php } ?>
                                                            </select>

                                                        <?php 
                                                        } 

                                                    }
                                                    else if ($child_component->component_setup_type == 'COLOR_PICKER') 
                                                    {?>

                                                    <div class="form-group">
                                                        <label></label>
                                                        <div class="input-group colorpickerinput">
                                                            <input type="text" class="form-control" id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>" name="component_setup_value[<?php echo $child_component->id; ?>]" value="<?php echo (!empty($component_child_meta_value) ? $component_child_meta_value : '' ); ?>" >
                                                            <div class="input-group-append">
                                                            <div class="input-group-text">
                                                                <i class="fas fa-fill-drip"></i>
                                                            </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                            



                                                   <?php 
                                                    }
                                                    else if ($child_component->component_setup_type == 'TEXTAREA_WITH_EDITOR') 
                                                    {?>
                                                        <textarea  class="tinymce-editor" name="component_setup_value[<?php echo $child_component->id; ?>]"id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>"><?php echo (!empty($component_child_meta_value) ? $component_child_meta_value : '' ); ?></textarea>
                                                    
                                                    
                                                    <?php
                                                    }
                                                    else if($child_component->component_setup_type == 'VIDEO')
                                                    {
                                                    ?>
                                                    <input type="hidden" id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>" name="component_setup_value[<?php echo $child_component->id; ?>]" class="form-control" value="<?php echo (!empty($component_child_meta_value) ? $component_child_meta_value : '' ); ?>"  required="">
                                                    <a href="javascript:void(0)"  class="btn btn-secondary mgv-media-pick" onclick="viewComponentVideoModel('component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>','<?php echo $this->encryption->encrypt($site_details->id); ?>');"><i class="fas fa-video"></i> <?php echo lang('cms_content_select_video'); ?></a>
                                                    <div class="form-group row mb-4">
                                                        <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3"></label>
                                                        <div class="col-sm-12 col-md-7" id='preview_component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_1'>
                                                        <div id="aniimated-thumbnials" class="list-unstyled row clearfix">
                                                            <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                               
                                                                    <img src="<?php echo base_url().'assets/admin/global/img/no-image.jpg';?>">
                                                              
                                                            </div>
                                                        </div>
                                                        </div>
                                                    </div>
                                        

                                                    <?php
                                                    }
                                                    else if($child_component->component_setup_type == 'DOCUMENT')
                                                    {
                                                    ?>
                                                    <input type="hidden" id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>" name="component_setup_value[<?php echo $child_component->id; ?>]" class="form-control" value="<?php echo (!empty($component_child_meta_value) ? $component_child_meta_value : '' ); ?>"  required="">
                                                    <a href="javascript:void(0)"  class="btn btn-secondary mgv-media-pick" onclick="viewComponentDocumentModel('component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>','<?php echo $this->encryption->encrypt($site_details->id); ?>');"><i class="fas fa-file"></i> <?php echo lang('cms_content_select_document'); ?></a>
                                                    <div class="form-group row mb-4">
                                                        <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3"></label>
                                                        <div class="col-sm-12 col-md-7" id='preview_component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_1'>
                                                            <div id="aniimated-thumbnials" class="list-unstyled row clearfix">
                                                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                                
                                                                    <img src="<?= base_url('assets/admin/global/img/default-docs.webp'); ?>">
                                                                
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <?php
                                                    }
                                                    else if($child_component->component_setup_type == 'IMAGE')
                                                    {
                                                    
                                                    ?>
                                                
                                                        <input type="hidden" id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>" name="component_setup_value[<?php echo $child_component->id; ?>]" class="form-control"  value="<?php echo (!empty($component_child_meta_value) ? $component_child_meta_value : '' ); ?>"  required="">
                                                        <a href="javascript:void(0)"  class="btn btn-secondary mgv-media-pick" onclick="viewComponentMediaModel('component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>','<?php echo $this->encryption->encrypt($site_details->id); ?>');"><i class="fas fa-image"></i> <?php echo lang('cms_content_select_image'); ?></a>
                                                        <div class="form-group row mb-4">
                                                            <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3"></label>
                                                            <div class="col-sm-12 col-md-7" id='preview_component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>_1'>
                                                            <div id="aniimated-thumbnials" class="list-unstyled row clearfix">
                                                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                                                <img src="<?php echo (!empty($image_data->upload_path) ? getImageUrlByImageUrl($image_data->upload_path,$site_folder) : base_url().'assets/admin/global/img/no-image.jpg' );?>">
                                                                <button data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo lang('qmcore_delete_action'); ?>" type="button" onclick="delete_component_image_details('<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>')" class="btn btn-secondary mgv-media-remove"><i class="fas fa-trash"></i> <?php echo lang('qmcore_delete_action'); ?></button>
                                                                </div>
                                                            </div>
                                                            </div>
                                                        </div>

                                                    <?php
                                                    }
                                                    else if($child_component->component_setup_type == 'TABLE')
                                                    {
                                                    
                                                    ?>
                                                        <input type="hidden" id="table_class_component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>" name="table_class_component_setup_value[<?php echo $child_component->id; ?>]" class="form-control"  value="<?php echo (!empty($component_child_meta_value) ? $component_child_meta_value : '' ); ?>"  required="">
                                                        <input type="hidden" id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>" name="component_setup_value[<?php echo $child_component->id; ?>]" class="form-control"  value="<?php echo (!empty($component_child_meta_value) ? $component_child_meta_value : '' ); ?>"  required="">
                                                        <a href="javascript:void(0)"  class="btn btn-secondary mgv-media-pick" onclick="viewComponentTableModel('component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>','<?php echo $this->encryption->encrypt($site_details->id); ?>','<?= $child_component->id; ?>');"><i class="fas fa-table"></i> <?php echo lang('cms_content_edit_table'); ?></a>

                                                    <?php 
                                                    }
                                                    else if($child_component->component_setup_type == 'NAVIGATION_MENU')
                                                    {
                                                    ?>

                                                        <select class="form-control" name="component_setup_value[<?php echo $child_component->id; ?>]"id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>" >
                                                            <option value=""><?php echo lang('qmcore_dropdown_choose_text'); ?></option>
                                                            <?php foreach ($menus as $menu) { ?>
                                                            <option value="<?php echo $menu->id; ?>"><?php echo $menu->menu_name; ?></option>
                                                            <?php } ?>
                                                        </select>


                                                    <?php 
                                                    }
                                                    else if ($child_component->component_setup_type == 'TEXTAREA') 
                                                    {?>
                                                        <textarea  class="form-control" name="component_setup_value[<?php echo $child_component->id; ?>]"id="component_setup_value_<?php echo $component_meta->id; ?>_<?php echo $child_component->id; ?>"><?php echo (!empty($component_child_meta_value) ? $component_child_meta_value : ''); ?></textarea>
                                                    <?php 
                                                    } ?>
                                                </td>
                                                <?php 
                                                } 
                                                ?>

                                            
                                                
                                            </tr>  
                                            <?php 
                                            } 
                                            ?>     
                                    
                                    </table>

                                 

                                    <?php } ?>
                        </td>                              
                    </tr>
  
                <?php 
                } 
                ?>
            </table>
            <div class="mgv-row-modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal"><?php echo lang('qmcore_cancel_action'); ?></button>
                <?php  $url = base_url('cms/content/update_content_components_meta/'.$m_subdomain.'/'.$page_id); ?>
                <button type="button" onclick="add_update_image_details('update_content_components_meta_form','<?php echo $url  ?>')" class="btn btn-primary qm_submit_btn"><?php echo lang('qmcore_update'); ?></button>
            </div>
        </form>  
        <?php } ?>                    
        </div>
      </div>
    </div>
  </div>
<!--end - media library Modal -->

<!--start - Video library Modal -->
<script type="text/javascript">
    function viewComponentVideoModel(field_id,site_id) {
        /* Video_type single and multiple*/
        $.ajax({
            url: "<?php echo base_url(); ?>cms/video/video_page_library_model/single/"+site_id+"/"+field_id,
            success: function(result) {
                $('#viewImageSecondModel').html(result);
                $('#viewImageSecondModel').modal('show');
            }
        });            
    }
</script>  
<!--end - Video library Modal -->

<!--start - Document library Modal -->
<script type="text/javascript">
    function viewComponentDocumentModel(field_id,site_id) {
        /* document_type single and multiple*/
        $.ajax({
            url: "<?php echo base_url(); ?>docs/docs/docs_page_library_model/single/"+site_id+"/"+field_id,
            success: function(result) {
                $('#viewImageSecondModel').html(result);
                $('#viewImageSecondModel').modal('show');
            }
        });            
    }
</script>  
<!--end - Document library Modal -->




<script type="text/javascript">
  function viewComponentMediaModel(field_id,site_id,image_type="single") {
    /* image_type single and multiple*/
     $.ajax({
         url: "<?php echo base_url(); ?>cms/image/media_page_library_model/"+image_type+"/"+site_id+"/"+field_id,
         success: function(result) {
            $('#viewImageSecondModel').html(result);
            $('#viewImageSecondModel').modal('show');
         }
     });
  }

  function viewComponentTableModel(field_id,site_id,component_id,check_child=0) {

    /* table single and multiple*/
     $.ajax({
         url: "<?php echo base_url(); ?>cms/content/create_table_model/"+site_id+"/"+field_id+"/<?= $selected_language ?>/"+component_id+"/"+check_child,
         success: function(result) {
            $('#viewImageSecondModel').modal('show');
            $('#viewImageSecondModel').html('');
            $('#viewImageSecondModel').html(result);
            go();
           
         }
     });
  }

  function delete_child_component_details(url,id){

    
    swal({
      title: "Are you sure?",
      text: 'Once deleted, you will not be able to recover this data.',
      icon: 'warning',
      buttons: true,
      dangerMode: true,
    })
    .then((willDelete)=>{

      if (willDelete) {
            $('#component_setup_value_'+id).val('');
            add_update_image_details('update_content_components_meta_form',url);
        } else {
      }
    })     

  }


    function delete_component_image_details(id){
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
                url: "<?php echo base_url(); ?>cms/content/delete_media_image",
                method:'post',
                data: {component_id:id},
                success: function(result) {
                    $("#component_setup_value_"+id).val(0);
                    $("#preview_component_setup_value_"+id).html(result);
                }
            });

            } else {
        }
        })     

    }



function addMoreField(t,field_id,row_count=0) {
    let table = document.getElementById(t) ;
    let lastLine = table.rows[table.rows.length-1];
    let last_row_count =  $('table #'+t+' tr:last').attr("data-id");
    var row_count_class = "#"+ t +" > .row_count";
    var table_row_count = $(row_count_class).length;
    var field_count = (1 + parseInt(last_row_count));
    $.ajax({
        url:'<?=base_url()?>cms/content/add_content_component_sub_fields/<?php echo $this->encryption->encrypt($site_details->id); ?>',
        method:'post',
        dataType:'json',
        data: {field_id:field_id,field_count:field_count},
        success:function(html){
           
            var a = "file_upload_" + field_count,
            e = document.createElement("tbody");
            e = document.createElement("tr");
            e.setAttribute('class', 'row_count');
            e.setAttribute('data-id',field_count);
            e.innerHTML = ""+html+"\n\
                                ",
            document.getElementById(t).appendChild(e),
        
            tinymce.init({
                selector: '.tinymce-editor',
                document_base_url: '<?php echo base_url() ?>/',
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
            field_count++;


            $(".datepicker").daterangepicker({
              locale: { format: "YYYY-MM-DD" },
              singleDatePicker: true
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
    })      
}

function field_deleteRow(t) {

    var a = $("#normalItem_field > tbody > tr > .row_count").length;
    if (1 == a) {
        swal("There only one row you can't delete it.");
    } else {
        var e = t.parentNode.parentNode;
        e.parentNode.removeChild(e);
        var current_file_count = 1;
        $("#normalItem_field > tbody > tr td input.current_file_count").each(function() {
            current_file_count++;
    
        });

    }
}


function field_deleteRow_ajax(t,url) {

    var a = $("#normalItem_field > tbody > tr > .row_count").length;
    if (1 == a) {
        swal("There only one row you can't delete it.");
    } else {
        var e = t.parentNode.parentNode;
        e.parentNode.removeChild(e);
        add_update_image_details('update_content_components_meta_form',url);
        var current_file_count = 1;
        $("#normalItem_field > tbody > tr td input.current_file_count").each(function() {
            current_file_count++;

        });

    }
}


function get_taxonomy_data_content_type(taxonomy_id,content_type_key) {
     $.ajax({
         url: "<?php echo base_url(); ?>cms/content/taxonomy_data_content_type_dropdowwn/"+taxonomy_id+"/"+content_type_key,
         success: function(result) {
            $('#'+taxonomy_id).html(result);
         }
     });
  }
</script>

<script>
$( document ).ready(function() {
   
    $(".custom_html_code").each(function () {
      let editor = CodeMirror.fromTextArea(this, {
        lineNumbers: true,
        lineWrapping: true,
        theme: "eclipse",
        mode: 'application/xml',
        cursorBlinkRate: 530,
        foldGutter: true,
        gutters: ["CodeMirror-linenumbers", "CodeMirror-foldgutter", "CodeMirror-lint-markers"],
        lint: true
      });
      editor.setSize("100%", 280);
      var refreshEditor = function () { editor.refresh(); };
      refreshEditor();
      window.requestAnimationFrame(function () {
        window.requestAnimationFrame(refreshEditor);
      });
      window.setTimeout(refreshEditor, 250);
      editor.on("blur", function(){editor.save();});
    });    
});

    //or vice versa, replace double quotes with single quotes
    function replaceDoubleQuotesToSingleQuotes(input_id) 
    {
        var string_value = $('#'+input_id).val();
        text = string_value.replace(/"/g, "'");
        $('#'+input_id).val(text);
    }
</script>
