<div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="numberEditSettingsModalLabel"><?php echo lang('qmcore_number_setting_add_new_number_setting_popup_title'); ?></h5>
            <a href="<?php echo site_url('qm/site/'.$m_subdomain.'/setting/sys-number-settings'); ?>">
              <span aria-hidden="true">&times;</span>
            </a>
          </div>
          <div class="modal-body">
            <form id="update_form_number_setting" class="needs-validation" novalidate="">
              <div class="form-group row">
                <label class="col-sm-3 col-form-label"><?php echo lang('number_for') ?> <span class="text-danger">*</span></label>
                <div class="col-sm-9">
                  <input type="text" id="number_for" name="number_for" value="<?= (!empty($get_number_setting->number_for) ? $get_number_setting->number_for : '') ?>" class="form-control" required="">
                </div>
              </div>

              <div class="form-group row">
                <label class="col-sm-3 col-form-label"><?php echo lang('number_length'); ?> <span class="text-danger">*</span></label>
                <div class="col-sm-9">
                  <input type="number" id="number_length" name="number_length" value="<?= (!empty($get_number_setting->number_length) ? $get_number_setting->number_length : '') ?>" class="form-control" required="">
                </div>
              </div>

              <div class="form-group row">
                <label class="col-sm-3 col-form-label"><?php echo lang('prefix'); ?> <span class="text-danger">*</span></label>
                <div class="col-sm-9">
                  <input type="text" id="prefix" name="prefix" value="<?= (!empty($get_number_setting->prefix) ? $get_number_setting->prefix : '') ?>" class="form-control" required="">
                </div>
              </div>

              <div class="form-group row">
                <label class="col-sm-3 col-form-label"><?php echo lang('suffix'); ?> <span class="text-danger">*</span></label>
                <div class="col-sm-9">
                  <input type="text" id="suffix" name="suffix" value="<?= (!empty($get_number_setting->suffix) ? $get_number_setting->suffix : '') ?>"  class="form-control" required="">
                </div>
              </div>

              <div class="form-group row">
                <label class="col-sm-3 col-form-label"><?php echo lang('part_separator'); ?> <span class="text-danger">*</span></label>
                <div class="col-sm-9">
                  <input type="text" id="part_separator" name="part_separator" value="<?= (!empty($get_number_setting->part_separator) ? $get_number_setting->part_separator : '') ?>"  class="form-control" required="">
                </div>
              </div>

              <div class="form-group row">
                <label class="col-sm-3 col-form-label"><?php echo lang('reference'); ?> <span class="text-danger">*</span></label>
                <div class="col-sm-9">
                  <input type="text" id="reference" name="reference" value="<?= (!empty($get_number_setting->reference) ? $get_number_setting->reference : '') ?>" class="form-control" required="">
                </div>
              </div>


              <div class="card-footer text-right">
                    <?php  $url = base_url('qmcore/setting/update_number_setting/'.$m_subdomain.'/'.$get_number_setting->id); ?>
                  <button type="button" onclick="add_update_image_details('update_form_number_setting','<?php echo $url  ?>')" class="btn btn-primary qm_submit_btn"><?php echo lang('edit_btn'); ?></button>
              </div>
            </form>
        </div>  
    </div>
