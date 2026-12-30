<?php
    if (!empty($setting_fields)) {
?>
    <form id="edit_form_settings" class="mgv-settings-form">
        <input type="hidden" name="setting_group_key" value="<?php echo (!empty($active_setting_group) ? strtoupper($active_setting_group) : ''); ?>">
        <div class="mgv-settings-fields">
            <?php
            foreach ($setting_fields as $setting)
            { ?>
            <div class="mgv-settings-field">
                <label class="mgv-settings-field-label"><?php echo lang($setting->setting_title); ?></label>
                <div class="mgv-settings-field-control">
                <?php if ((isset($setting->field_type)) && ($setting->field_type == 1)) { ?>
                    <input type="text" class="form-control" name="setting_value[<?php echo $setting->id; ?>]" value="<?php echo (!empty($setting->setting_value) ? $setting->setting_value : ''); ?>">
                <?php } else if((isset($setting->field_type)) && ($setting->field_type == 2)) {
                    $options = explode(',', $setting->setting_option); ?>
                    <select class="form-control" name="setting_value[<?php echo $setting->id; ?>]">
                        <option value=""><?php echo lang('qmcore_dropdown_choose_text'); ?></option>
                        <?php foreach ($options as $option) { ?>
                        <option value="<?php echo $option; ?>" <?php echo (($option == $setting->setting_value) ? 'selected': ''); ?>><?php echo $option; ?></option>
                        <?php } ?>
                    </select>
                <?php } else if((isset($setting->field_type)) && ($setting->field_type == 3)) { ?>
                    <input type="hidden" id="setting_value_<?php echo $setting->id; ?>" name="setting_value[<?php echo $setting->id; ?>]" class="form-control" value="<?php echo (!empty($setting->setting_value) ? $setting->setting_value : ''); ?>" required="">
                    <a href="javascript:void(0)" class="btn btn-icon icon-left btn-primary" onclick="viewSettingMediaModel('setting_value_<?php echo $setting->id; ?>','<?php echo $this->encryption->encrypt($site_details->id); ?>');"><i class="fas fa-file-alt"></i><?php echo lang('qmcore_choose_img'); ?></a>
                    <?php $image_data = array(); if (!empty($setting->setting_value)) {
                        $image_data = $this->db->where('id', $setting->setting_value)->get('images')->row();
                    } ?>
                    <div class="mgv-settings-image-preview" id="preview_setting_value_<?php echo $setting->id; ?>">
                        <img src="<?php echo (!empty($image_data->upload_path) ? getImageUrlByImageId($image_data->id, $site_folder) : base_url().'assets/admin/global/img/no-image.jpg'); ?>" alt="">
                    </div>
                <?php } else if((isset($setting->field_type)) && ($setting->field_type == 4)) { ?>
                    <textarea class="summernote-simple" name="setting_value[<?php echo $setting->id; ?>]" style="width:100%; height:30px!important;"><?php echo (!empty($setting->setting_value) ? $setting->setting_value : ''); ?></textarea>
                <?php } else if((isset($setting->field_type)) && ($setting->field_type == 5)) { ?>
                    <select class="form-control" name="setting_value[<?php echo $setting->id; ?>]">
                        <option value=""><?php echo lang('qmcore_dropdown_choose_text'); ?></option>
                        <?php foreach ($menus as $menu) { ?>
                        <option value="<?php echo $menu->id; ?>" <?php echo (($menu->id == $setting->setting_value) ? 'selected': ''); ?>><?php echo $menu->menu_name; ?></option>
                        <?php } ?>
                    </select>
                <?php } else if((isset($setting->field_type)) && ($setting->field_type == 6)) { ?>
                    <div class="input-group colorpickerinput">
                        <input type="text" class="form-control" name="setting_value[<?php echo $setting->id; ?>]" value="<?php echo (!empty($setting->setting_value) ? $setting->setting_value : ''); ?>">
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <i class="fas fa" style="min-height: 20px; min-width: 20px; border: 1px solid #000;"></i>
                            </div>
                        </div>
                    </div>
                <?php } else if((isset($setting->field_type)) && ($setting->field_type == 7)) { ?>
                    <select class="form-control" name="setting_value[<?php echo $setting->id; ?>]">
                        <option value=""><?php echo lang('qmcore_dropdown_choose_text'); ?></option>
                        <?php foreach ($pages as $page) { ?>
                        <option value="<?php echo $page->slug; ?>" <?php echo (($page->slug == $setting->setting_value) ? 'selected': ''); ?>><?php echo $page->{$title_column}; ?></option>
                        <?php } ?>
                    </select>
                <?php } else if((isset($setting->field_type)) && ($setting->field_type == 8)) { ?>
                    <label class="mgv-settings-toggle">
                        <input type="checkbox" name="setting_value[<?php echo $setting->id; ?>]" value="1" <?php echo (!empty($setting->setting_value) ? 'checked' : ''); ?>>
                        <span>Enabled</span>
                    </label>
                <?php } else if((isset($setting->field_type)) && ($setting->field_type == 9)) { ?>
                    <select class="form-control" name="setting_value[<?php echo $setting->id; ?>]">
                        <option value=""><?php echo lang('qmcore_dropdown_choose_text'); ?></option>
                        <?php foreach ($header_content_data as $header_content) { ?>
                        <option value="<?= $header_content->id; ?>" <?= (($header_content->id == $setting->setting_value) ? 'selected': ''); ?>><?= $header_content->{$title_column}; ?></option>
                        <?php } ?>
                    </select>
                <?php } else if((isset($setting->field_type)) && ($setting->field_type == 10)) { ?>
                    <select class="form-control" name="setting_value[<?php echo $setting->id; ?>]">
                        <option value=""><?php echo lang('qmcore_dropdown_choose_text'); ?></option>
                        <?php foreach ($footer_content_data as $footer_content) { ?>
                        <option value="<?= $footer_content->id; ?>" <?= (($footer_content->id == $setting->setting_value) ? 'selected': ''); ?>><?= $footer_content->{$title_column}; ?></option>
                        <?php } ?>
                    </select>
                <?php } ?>
                </div>
            </div>
            <?php
            }
            ?>
        </div>
        <div class="mgv-settings-actions">
            <?php $url = site_url('qm/site/'.$m_subdomain.'/setting/update-site-settings'); ?>
            <button type="button" onclick="add_update_image_details('edit_form_settings','<?php echo $url; ?>')" class="btn btn-primary qm_submit_btn"><?php echo lang('qmcore_update'); ?></button>
        </div>
    </form>
<?php
    }
?>
<script type="text/javascript">
  if (typeof viewSettingMediaModel !== 'function') {
    function viewSettingMediaModel(field_id, site_id) {
      $.ajax({
        url: "<?php echo base_url(); ?>cms/image/media_setting_library_model/single/" + field_id + "/" + (site_id || ''),
        success: function(result) {
          $('.show--media-library-model').html(result);
          $('.show--media-library-model').modal('show');
        }
      });
    }
  }
</script>
