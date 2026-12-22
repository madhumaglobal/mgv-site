<div class="modal-dialog modal-md">
    <div class="modal-content">
        <div class="modal-header">
            <h5><?php echo lang('u_rassign') ?></h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
            <p><?php echo lang('u_rassign_desc'); ?></p>
            <form id="assign_staff_role">
                <div class="form-group row">
                    <div class="col-sm-12">
                        <select class="form-control" onchange="assignStaffRoleDetails(this.value)" name="role_id">
                            <option value=""> <?php echo lang('qmcore_dropdown_choose_text'); ?></option>
                            <?php  foreach ($roles as $role) {?>
                            <option value="<?php echo $role->id; ?>" <?php  echo (!empty($staff_role->role_id) && ($role->id == $staff_role->role_id) ? 'selected' : '' ); ?>><?php echo $role->role_name; ?></option>
                        <?php  } ?>     
                        </select>
                    </div>
                </div>
                <div class="list-group assignStaffRolePermissionDetails"> </div><br>
                <div class="text-right">
                    <button type="button" onclick="add_update_image_details('assign_staff_role','<?= site_url('qm/site/'.$m_subdomain.'/user/assign-role/'.$id)  ?>')" class="btn btn-primary qm_submit_btn"><?php echo lang('qmcore_update'); ?></button>
                </div>
            </form>
        </div>
    </div>
</div>
<script type="text/javascript">

<?php 
if(!empty($staff_role->role_id)){
?>
$( document ).ready(function() {
    assignStaffRoleDetails('<?= $staff_role->role_id ?>');
});
<?php 
}
?>
function assignStaffRoleDetails(role_id)
{
    $.ajax({
        url: "<?php echo base_url(); ?>users/role/assign_staff_permission_details/"+role_id,
        type: 'POST',
        success: function(result) {
            $('.assignStaffRolePermissionDetails').html('');
            $('.assignStaffRolePermissionDetails').html(result);
        }
    });

}
</script>
