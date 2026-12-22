<!-- Main Content -->
<div class="main-content">
  <section class="section">
    <div class="section-body">
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <h4><?php echo lang('users_change_password_title'); ?></h4>
            </div>
            <div class="card-body">
              <?php if (!empty($user_details->temp_pass)) { ?>
                <p><?php echo lang('users_force_pass_change'); ?></p>
              <?php } ?>
              <form id="update_change_password" class="mgv-user-form">
                <table class="form-table" role="presentation">
                  <tr>
                    <th scope="row"><label for="old_password"><?php echo lang('users_field_current_password'); ?> <span class="required">*</span></label></th>
                    <td><input type="password" name="old_password" id="old_password" class="regular-text" autocomplete="current-password"></td>
                  </tr>
                  <tr>
                    <th scope="row"><label for="new_password"><?php echo lang('users_field_new_password'); ?> <span class="required">*</span></label></th>
                    <td><input type="password" id="new_password" name="new_password" class="regular-text" autocomplete="new-password"></td>
                  </tr>
                  <tr>
                    <th scope="row"><label for="confirm_password"><?php echo lang('users_field_confirm_password'); ?> <span class="required">*</span></label></th>
                    <td><input type="password" name="confirm_password" id="confirm_password" class="regular-text" autocomplete="new-password"></td>
                  </tr>
                </table>
                <p class="submit">
                  <?php $url = site_url('qm/site/'.$m_subdomain.'/change-password'); ?>
                  <button type="button" onclick="add_update_image_details('update_change_password','<?php echo $url; ?>')" class="btn btn-primary qm_submit_btn"><?php echo lang('qmcore_save_btn'); ?></button>
                </p>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>
