<!-- Main Content -->
<div class="main-content">
  <section class="section">
    <div class="section-body">
      <?php
        $is_own_profile = !empty($is_own_profile);
        $page_heading = $is_own_profile ? lang('users_user_profile_title') : lang('users_edit_user_title');
        $username = !empty($edit_data->username) ? $edit_data->username : '';
        $display_name = !empty($edit_data->display_name) ? $edit_data->display_name : trim((!empty($edit_data->first_name) ? $edit_data->first_name : '').' '.(!empty($edit_data->last_name) ? $edit_data->last_name : ''));
        $current_role = !empty($site_users->user_type) ? $site_users->user_type : '';
        $avatar = !empty($edit_data->upload_path) ? getImageUrlByImageId($edit_data->image_id, get_site_folder()) : 'https://www.gravatar.com/avatar/'.md5(strtolower(trim(!empty($edit_data->email_id) ? $edit_data->email_id : $username))).'?s=192&d=mm';
        $display_options = array();
        if ($username !== '') {
          $display_options[] = $username;
        }
        if (!empty($edit_data->first_name)) {
          $display_options[] = $edit_data->first_name;
        }
        if (!empty($edit_data->last_name)) {
          $display_options[] = $edit_data->last_name;
        }
        $full_name = trim((!empty($edit_data->first_name) ? $edit_data->first_name : '').' '.(!empty($edit_data->last_name) ? $edit_data->last_name : ''));
        if ($full_name !== '') {
          $display_options[] = $full_name;
        }
        $display_options = array_values(array_unique($display_options));
        if ($display_name !== '' && !in_array($display_name, $display_options, TRUE)) {
          array_unshift($display_options, $display_name);
        }
      ?>
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <h4><?php echo $page_heading; ?></h4>
            </div>
            <div class="card-body">
              <?php
                $is_allow_coloum = is_action_allow_array(array('p_update_user_contact_info','p_update_user_profile'));
                if (!empty($is_allow_coloum) && $is_allow_coloum == 1) {
              ?>
              <form id="edit_form_user" class="mgv-user-form" novalidate="">
                <h2 class="mgv-user-section-title">Name</h2>
                <table class="form-table" role="presentation">
                  <tr>
                    <th scope="row"><label for="username"><?php echo lang('users_field_username'); ?></label></th>
                    <td>
                      <input type="text" id="username" class="regular-text" value="<?php echo htmlspecialchars($username); ?>" disabled>
                      <p class="description">Usernames cannot be changed.</p>
                    </td>
                  </tr>
                  <tr>
                    <th scope="row"><label for="user_type"><?php echo lang('users_field_user_type'); ?></label></th>
                    <td>
                      <select name="user_type" id="user_type">
                        <?php if (!empty($user_types)) { foreach ($user_types as $user_type) { ?>
                          <option value="<?php echo (!empty($user_type->user_type_key) ? $user_type->user_type_key : ''); ?>" <?php echo ($current_role == $user_type->user_type_key ? 'selected' : ''); ?>><?php echo lang(!empty($user_type->user_type) ? $user_type->user_type : ''); ?></option>
                        <?php } } ?>
                      </select>
                    </td>
                  </tr>
                  <tr>
                    <th scope="row"><label for="first_name"><?php echo lang('users_field_firstname'); ?> <span class="required">*</span></label></th>
                    <td><input type="text" id="first_name" name="first_name" class="regular-text" value="<?php echo htmlspecialchars(isset($edit_data->first_name) ? $edit_data->first_name : ''); ?>" required=""></td>
                  </tr>
                  <tr>
                    <th scope="row"><label for="last_name"><?php echo lang('users_field_lastname'); ?></label></th>
                    <td><input type="text" id="last_name" name="last_name" class="regular-text" value="<?php echo htmlspecialchars(isset($edit_data->last_name) ? $edit_data->last_name : ''); ?>"></td>
                  </tr>
                  <tr>
                    <th scope="row"><label for="display_name"><?php echo lang('users_display_name'); ?></label></th>
                    <td>
                      <select name="display_name" id="display_name">
                        <?php foreach ($display_options as $option) { ?>
                          <option value="<?php echo htmlspecialchars($option); ?>" <?php echo ($display_name === $option ? 'selected' : ''); ?>><?php echo htmlspecialchars($option); ?></option>
                        <?php } ?>
                      </select>
                    </td>
                  </tr>
                </table>

                <h2 class="mgv-user-section-title">Contact Info</h2>
                <table class="form-table" role="presentation">
                  <tr>
                    <th scope="row"><label for="email_id"><?php echo lang('users_field_email'); ?> <span class="required">*</span></label></th>
                    <td><input type="email" id="email_id" name="email_id" class="regular-text" value="<?php echo htmlspecialchars(isset($edit_data->email_id) ? $edit_data->email_id : ''); ?>" required=""></td>
                  </tr>
                  <tr>
                    <th scope="row"><label for="mobile_number"><?php echo lang('users_field_mobile_no'); ?></label></th>
                    <td><input type="text" id="mobile_number" name="mobile_number" class="regular-text" value="<?php echo htmlspecialchars(isset($edit_data->mobile_number) ? $edit_data->mobile_number : ''); ?>"></td>
                  </tr>
                  <tr>
                    <th scope="row"><label for="company_name"><?php echo lang('users_field_company'); ?></label></th>
                    <td><input type="text" id="company_name" name="company_name" class="regular-text" value="<?php echo htmlspecialchars(isset($edit_data->company_name) ? $edit_data->company_name : ''); ?>"></td>
                  </tr>
                  <tr>
                    <th scope="row"><label for="designation"><?php echo lang('users_field_designation'); ?></label></th>
                    <td><input type="text" id="designation" name="designation" class="regular-text" value="<?php echo htmlspecialchars(isset($edit_data->designation) ? $edit_data->designation : ''); ?>"></td>
                  </tr>
                  <tr>
                    <th scope="row"><label for="date_of_birth"><?php echo lang('users_field_date_of_birth'); ?></label></th>
                    <td><input type="date" id="date_of_birth" name="date_of_birth" class="regular-text" value="<?php echo htmlspecialchars(!empty($edit_data->date_of_birth) && $edit_data->date_of_birth !== '0000-00-00' ? $edit_data->date_of_birth : ''); ?>"></td>
                  </tr>
                </table>

                <h2 class="mgv-user-section-title">About Yourself</h2>
                <table class="form-table" role="presentation">
                  <tr>
                    <th scope="row"><label for="bio"><?php echo lang('users_field_bio'); ?></label></th>
                    <td>
                      <textarea id="bio" name="bio" rows="5"><?php echo htmlspecialchars(isset($edit_data->bio) ? $edit_data->bio : ''); ?></textarea>
                      <p class="description">Share a little biographical information to fill out your profile.</p>
                    </td>
                  </tr>
                  <tr>
                    <th scope="row"><?php echo lang('users_field_profile_img'); ?></th>
                    <td>
                      <input type="hidden" name="image_id" id="image_id">
                      <div id="preview_image" class="mgv-user-avatar-preview">
                        <img src="<?php echo htmlspecialchars($avatar); ?>" alt="" width="96" height="96">
                      </div>
                      <p>
                        <a href="javascript:void(0)" class="button" onclick="viewMediaModel('single');"><?php echo lang('qmcore_choose_img'); ?></a>
                        <?php if (!empty($edit_data->upload_path)) {
                          $url_delete = $is_own_profile ? site_url('qm/site/'.$m_subdomain.'/user/delete-profile-image') : site_url('user/user/delete_user_image/'.$edit_data->id);
                        ?>
                          <a href="javascript:void(0)" class="button" onclick="delete_details('<?php echo $url_delete; ?>')">Remove</a>
                        <?php } ?>
                      </p>
                    </td>
                  </tr>
                </table>

                <?php if ($is_own_profile) { ?>
                <h2 class="mgv-user-section-title">Account Management</h2>
                <table class="form-table" role="presentation">
                  <tr>
                    <th scope="row">Password</th>
                    <td>
                      <a href="<?php echo site_url('qm/site/'.$m_subdomain.'/change-password'); ?>" class="button">Set New Password</a>
                    </td>
                  </tr>
                </table>
                <?php } ?>

                <p class="submit">
                  <?php $url = site_url('qm/site/'.$m_subdomain.'/user/edit/'.$edit_data->id); ?>
                  <button type="button" onclick="add_update_image_details('edit_form_user','<?php echo $url; ?>')" class="btn btn-primary qm_submit_btn"><?php echo $is_own_profile ? 'Update Profile' : 'Update User'; ?></button>
                </p>
              </form>
              <?php } else { ?>
                <p>You do not have permission to edit this user.</p>
              <?php } ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>
