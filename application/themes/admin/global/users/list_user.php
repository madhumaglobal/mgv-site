<!-- Main Content -->
<div class="main-content">
  <section class="section">
    <div class="section-body">
      <?php
        $users_url = site_url('qm/site/'.$m_subdomain.'/users');
        $current_role = isset($current_role) ? (string) $current_role : '';
        $search_query = isset($search_query) ? (string) $search_query : '';
        $count_all = isset($count_all) ? (int) $count_all : 0;
        $role_counts = isset($role_counts) && is_array($role_counts) ? $role_counts : array();
        $post_counts = isset($post_counts) && is_array($post_counts) ? $post_counts : array();
        $search_action = $users_url;
        $role_query = array();
        if ($search_query !== '') {
          $role_query['s'] = $search_query;
        }
      ?>
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <h4>
                <?php echo lang('users_list_title'); ?>
                <?php
                  $is_allow = is_action_allow('p_add_user','users');
                  if (!empty($is_allow) && $is_allow == 1) {
                ?>
                  <a href="<?php echo site_url('qm/site/'.$m_subdomain.'/user/add-new'); ?>" class="page-title-action"><?php echo lang('qmcore_add_new'); ?></a>
                <?php } ?>
              </h4>
            </div>

            <div class="card-body p-2">
              <p class="mgv-list-secondary">
                <a href="<?php echo site_url('qm/site/'.$m_subdomain.'/staffs/roles'); ?>"><?php echo lang('users_manage_user_roles'); ?></a>
              </p>

              <div class="tablenav top">
                <ul class="subsubsub">
                  <li class="all">
                    <a href="<?php echo $users_url.(!empty($role_query) ? '?'.http_build_query($role_query) : ''); ?>" class="<?php echo ($current_role === '' ? 'current' : ''); ?>">
                      <?php echo lang('cms_list_all'); ?> <span class="count">(<?php echo $count_all; ?>)</span>
                    </a>
                    <?php if (!empty($user_types)) { echo ' |'; } ?>
                  </li>
                  <?php
                    if (!empty($user_types)) {
                      $type_index = 0;
                      $type_total = count($user_types);
                      foreach ($user_types as $user_type) {
                        $type_index++;
                        $type_key = !empty($user_type->user_type_key) ? $user_type->user_type_key : '';
                        $type_count = isset($role_counts[$type_key]) ? (int) $role_counts[$type_key] : 0;
                        $type_url_query = $role_query;
                        $type_url_query['role'] = $type_key;
                  ?>
                    <li class="<?php echo htmlspecialchars(strtolower($type_key)); ?>">
                      <a href="<?php echo $users_url.'?'.http_build_query($type_url_query); ?>" class="<?php echo ($current_role === $type_key ? 'current' : ''); ?>">
                        <?php echo lang(!empty($user_type->user_type) ? $user_type->user_type : $type_key); ?>
                        <span class="count">(<?php echo $type_count; ?>)</span>
                      </a>
                      <?php echo ($type_index < $type_total ? ' |' : ''); ?>
                    </li>
                  <?php
                      }
                    }
                  ?>
                </ul>
                <form method="get" action="<?php echo $search_action; ?>" class="search-box">
                  <?php if ($current_role !== '') { ?>
                    <input type="hidden" name="role" value="<?php echo htmlspecialchars($current_role); ?>">
                  <?php } ?>
                  <label class="screen-reader-text" for="user-search-input"><?php echo lang('users_search'); ?></label>
                  <input type="search" id="user-search-input" name="s" value="<?php echo htmlspecialchars($search_query); ?>">
                  <button class="button" type="submit"><?php echo lang('users_search'); ?></button>
                </form>
              </div>

              <table class="table table-bordered wp-list-table widefat striped users-table">
                <thead>
                  <tr>
                    <th class="column-username"><?php echo lang('users_list_username'); ?></th>
                    <th class="column-name"><?php echo lang('users_list_name'); ?></th>
                    <th class="column-email"><?php echo lang('users_list_email'); ?></th>
                    <th class="column-role"><?php echo lang('users_list_role'); ?></th>
                    <th class="column-posts"><?php echo lang('users_list_posts'); ?></th>
                  </tr>
                </thead>
                <tbody>
                <?php
                if (!empty($users_data)) {
                  foreach ($users_data as $user) {
                    $user_name = trim((!empty($user->first_name) ? $user->first_name : '').' '.(!empty($user->last_name) ? $user->last_name : ''));
                    $username = !empty($user->username) ? $user->username : $user_name;
                    if (!empty($user->upload_path)) {
                      $avatar = getImageUrlByImageId($user->image_id, get_site_folder());
                    } else {
                      $avatar = 'https://www.gravatar.com/avatar/'.md5(strtolower(trim(!empty($user->email_id) ? $user->email_id : $username))).'?s=64&d=mm';
                    }
                    $edit_url = site_url('qm/site/'.$m_subdomain.'/user/edit/'.$user->id);
                    $post_count = isset($post_counts[(int) $user->id]) ? (int) $post_counts[(int) $user->id] : 0;
                ?>
                  <tr>
                    <td class="column-username" data-colname="<?php echo lang('users_list_username'); ?>">
                      <img src="<?php echo htmlspecialchars($avatar); ?>" alt="" class="avatar" width="32" height="32">
                      <strong><a class="row-title" href="<?php echo $edit_url; ?>"><?php echo htmlspecialchars($username); ?></a></strong>
                      <div class="table-links row-actions">
                        <span class="edit"><a href="<?php echo $edit_url; ?>"><?php echo lang('qmcore_edit_action'); ?></a></span>
                        <?php if (!empty($user->user_type_key) && ($user->user_type_key == 'STAFFS')) { ?>
                          <span class="role"> | <a href="javascript:void(0)" onclick="assign_role_model('<?= $m_subdomain ?>','<?= $user->id ?>')"><?php echo lang('users_manage_user_roles'); ?></a></span>
                        <?php } ?>
                        <?php $url = site_url('qm/site/'.$m_subdomain.'/user/delete/'.$user->id); ?>
                        <span class="delete"> | <a href="javascript:void(0)" onclick="delete_details('<?php echo $url ; ?>')" class="text-danger"><?php echo lang('qmcore_delete_action'); ?></a></span>
                      </div>
                    </td>
                    <td class="column-name" data-colname="<?php echo lang('users_list_name'); ?>">
                      <?php echo $user_name !== '' ? htmlspecialchars($user_name) : '—'; ?>
                    </td>
                    <td class="column-email" data-colname="<?php echo lang('users_list_email'); ?>">
                      <?php if (!empty($user->email_id)) { ?>
                        <a href="mailto:<?php echo htmlspecialchars($user->email_id); ?>"><?php echo htmlspecialchars($user->email_id); ?></a>
                      <?php } ?>
                    </td>
                    <td class="column-role" data-colname="<?php echo lang('users_list_role'); ?>">
                      <?php echo lang(!empty($user->user_type) ? $user->user_type : ''); ?>
                    </td>
                    <td class="column-posts" data-colname="<?php echo lang('users_list_posts'); ?>">
                      <?php echo $post_count; ?>
                    </td>
                  </tr>
                <?php
                  }
                } else { ?>
                  <tr class="no-items">
                    <td class="colspanchange" colspan="5"><?php echo lang('cms_list_no_items'); ?></td>
                  </tr>
                <?php } ?>
                </tbody>
              </table>
              <div class="tablenav bottom">
                <div class="tablenav-pages">
                  <?php $list_count = isset($list_count) ? (int) $list_count : 0; ?>
                  <span class="displaying-num"><?php echo $list_count; ?> <?php echo ($list_count === 1 ? 'item' : 'items'); ?></span>
                  <?php echo $links; ?>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<script type="text/javascript">
  function assign_role_model(m_subdomain,id) {
    $.ajax({
        url: "<?php echo base_url(); ?>users/user/assign_staff_role_model/<?= $m_subdomain ?>/"+id,
        success: function(result) {
            $('.show--media-library-model').modal('show');
            $('.show--media-library-model').html('');
            $('.show--media-library-model').html(result);
        }
    });
  }
</script>
