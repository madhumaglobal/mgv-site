<!-- Main Content -->
<div class="main-content">
  <section class="section">
    <div class="section-body">
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <h4><?php echo lang('users_add_user_title'); ?></h4>
            </div>
            <div class="card-body">
              <p>Create a new user and add them to this site.</p>
              <form id="add_form_user" class="mgv-user-form" novalidate="">
                <table class="form-table" role="presentation">
                  <tr>
                    <th scope="row"><label for="username"><?php echo lang('users_field_username'); ?> <span class="required">*</span></label></th>
                    <td><input type="text" id="username" name="username" class="regular-text" required=""></td>
                  </tr>
                  <tr>
                    <th scope="row"><label for="email_id"><?php echo lang('users_field_email'); ?> <span class="required">*</span></label></th>
                    <td><input type="email" id="email_id" name="email_id" class="regular-text" required=""></td>
                  </tr>
                  <tr>
                    <th scope="row"><label for="first_name"><?php echo lang('users_field_firstname'); ?> <span class="required">*</span></label></th>
                    <td><input type="text" id="first_name" name="first_name" class="regular-text" required=""></td>
                  </tr>
                  <tr>
                    <th scope="row"><label for="last_name"><?php echo lang('users_field_lastname'); ?></label></th>
                    <td><input type="text" id="last_name" name="last_name" class="regular-text"></td>
                  </tr>
                  <tr>
                    <th scope="row"><label for="mobile_number"><?php echo lang('users_field_mobile_no'); ?></label></th>
                    <td><input type="text" id="mobile_number" name="mobile_number" class="regular-text"></td>
                  </tr>
                  <tr>
                    <th scope="row"><label for="user_type"><?php echo lang('users_field_user_type'); ?> <span class="required">*</span></label></th>
                    <td>
                      <select name="user_type" id="user_type">
                        <option value=""><?php echo lang('qmcore_dropdown_choose_text'); ?></option>
                        <?php if (!empty($user_types)) { foreach ($user_types as $user_type) { ?>
                          <option value="<?php echo (!empty($user_type->user_type_key) ? $user_type->user_type_key : ''); ?>"><?php echo lang(!empty($user_type->user_type) ? $user_type->user_type : ''); ?></option>
                        <?php } } ?>
                      </select>
                    </td>
                  </tr>
                  <tr>
                    <th scope="row"><label for="password"><?php echo lang('users_field_password'); ?> <span class="required">*</span></label></th>
                    <td><input type="password" id="password" name="password" class="regular-text" required="" autocomplete="new-password"></td>
                  </tr>
                  <tr>
                    <th scope="row"><label for="confirm_password"><?php echo lang('users_field_confirm_password'); ?> <span class="required">*</span></label></th>
                    <td><input type="password" id="confirm_password" name="confirm_password" class="regular-text" required="" autocomplete="new-password"></td>
                  </tr>
                  <tr>
                    <th scope="row"><label for="bio"><?php echo lang('users_field_bio'); ?></label></th>
                    <td><textarea id="bio" name="bio" rows="5"></textarea></td>
                  </tr>
                  <tr>
                    <th scope="row"><?php echo lang('users_field_profile_img'); ?></th>
                    <td>
                      <input type="hidden" name="image_id" id="image_id">
                      <div id="preview_image" class="mgv-user-avatar-preview">
                        <img src="<?php echo base_url().'assets/admin/global/img/no-image.jpg'; ?>" alt="" width="96" height="96">
                      </div>
                      <p>
                        <a href="javascript:void(0)" class="button" onclick="viewMediaModel('single');"><?php echo lang('qmcore_choose_img'); ?></a>
                      </p>
                    </td>
                  </tr>
                </table>
                <p class="submit">
                  <?php $url = site_url('qm/site/'.$m_subdomain.'/user/add-new'); ?>
                  <button type="button" onclick="add_update_image_details('add_form_user','<?php echo $url; ?>')" class="btn btn-primary qm_submit_btn"><?php echo lang('users_add_user_title'); ?></button>
                </p>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>
