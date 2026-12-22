<form method="post" class="needs-validation">
  <div class="card-header">
    <h4><?php echo lang('users'); ?></h4>
  </div>
  <div class="card-body">
    <table class="table">
      <thead>
        <tr>
          <th scope="col"><?php echo lang('image'); ?></th>
          <th scope="col"><?php echo lang('name'); ?></th>
          <th scope="col"><?php echo lang('email'); ?></th>
          <th scope="col"><?php echo lang('user_type'); ?></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($user_details as $user_detail){  ?>
        <tr>
          <td><a target="_blank" href="<?php echo base_url().(isset($user_detail->upload_path) ? $user_detail->upload_path : 'assets/admin/global/img/no-image.jpg') ; ?>"><img src="<?php echo base_url().(isset($user_detail->upload_path) ? $user_detail->upload_path : 'assets/admin/global/img/no-image.jpg') ; ?>" width="40" height="40"></a></td>
          <td><?php echo (isset($user_detail->first_name) ? $user_detail->first_name : '' ).(isset($user_detail->last_name) ? $user_detail->last_name : ''); ?>
          </td>
          <td><?php echo (isset($user_detail->email_id) ? $user_detail->email_id : '' ); ?>
          </td>
          <td>
          <?php if ($user_detail->user_type == 'a'){ echo 'Admin'; }elseif($user_detail->user_type == 'c'){echo 'Customer';}elseif($user_detail->user_type == 's'){echo 'Staff';}elseif($user_detail->user_type == 'v'){echo 'Vendor';} 
          ?></td>
        </tr>
       <?php } ?>
      </tbody>
    </table>
  </div>
</form>