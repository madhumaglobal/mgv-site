   
      <!-- Main Content -->
      <div class="main-content">
        <section class="section">
            <div class="row">
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="card profile-widget">
                        <div class="card-header">
                            <h4><?php echo lang('per_list_title'); ?></h4>
                        </div>
                        <div class="card-body p-0">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item active"><?php echo lang('qmcore_home_title'); ?></li>
                                    <li class="breadcrumb-item"><?php echo lang('per_list_title'); ?></li>
                                </ol>
                            </nav>

                                <div class="profile-widget-description pb-3">
                                    <div class="profile-widget-name"><?php echo (!empty($role_data->role_name) ? $role_data->role_name : '' ); ?>
                                    </div>
                                    <p><?php echo (!empty($role_data->description) ? $role_data->description : '' ); ?></p>
                              </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <form id="add_form_role" class="needs-validation" novalidate="">
                        <div class="row">
                            <?php 
                            foreach ($modules_data as $module_data) {

                                if (!empty($module_data->module_key) && ($module_data->module_key == 'QMCORE')) 
                                {
                                    $permissions = $this->db->where('module_key',$module_data->module_key)->or_where('module_key','')->get('permissions')->result();
                                }
                                else
                                {
                                    $permissions = $this->db->where('module_key',$module_data->module_key)->get('permissions')->result();
                                }

                                if (!empty($permissions)) 
                                {
                                    ?>

                                    <div class="col-12 col-md-12 col-lg-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <div class="pretty p-icon p-smooth">
                                                    <input type="checkbox" onclick="checkall('<?php echo $module_data->id; ?>');" class="checkall<?php echo $module_data->id; ?>" />
                                                    <div class="state p-primary">
                                                        <i class="icon fa fa-check"></i>
                                                        <label></label>
                                                    </div>
                                                </div>
                                                <h4><?php echo (!empty($module_data->module) ? lang($module_data->module) : ''); ?></h4>
                                            </div>
                                            <div class="card-body">
                                                <div class="row">
                                                    <?php 
                                                    foreach ($permissions as $permission) 
                                                    {
                                                    $selected_permission = $this->db->where('permission_id',$permission->id)->where('role_id',$id)->get('role_permissions')->row(); 
                                                        ?>
                                                        <div class="col-md-6">
                                                            <div class="pretty p-icon p-smooth">
                                                                <input type="checkbox" name="permission_id[<?php echo $permission->id; ?>]" <?php echo (!empty($selected_permission->status) ? 'checked' : '' ); ?> onclick="single_check('<?php echo $module_data->id; ?>');" class="checkbox<?php echo $module_data->id; ?>"  value="1" />
                                                                <div class="state p-primary">
                                                                    <i class="icon fa fa-check"></i>
                                                                    <label></label>
                                                                </div>
                                                            </div>
                                                            <label><?php echo (!empty($permission->permission_key) ? lang($permission->permission_key) : '' ); ?> </label>
                                                        </div>
                                                        <?php 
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
                        </div>
                        <div class="text-right">
                                <?php  $url = site_url('qm/site/'.$m_subdomain.'/permissions/update-permission/'.$id); ?>
                            <button type="button" onclick="add_update_image_details('add_form_role','<?php echo $url  ?>')" class="btn btn-primary qm_submit_btn"><?php echo lang('qmcore_submit_btn'); ?></button>
                        </div>
                    </form>
                </div>
            </div>
        </section>
      </div>


<script type='text/javascript'>

   // Check or Uncheck All checkboxes
    function checkall(module_id)
    {
        var checked = $(".checkall"+module_id).is(':checked');
   
        if(checked){
        $(".checkbox"+module_id).each(function(){
            $(this).prop("checked",true);
        });
        }else{
        $(".checkbox"+module_id).each(function(){
            $(this).prop("checked",false);
        });
        }
    }
 
    // Changing state of CheckAll checkbox 
    function single_check(module_id)
    {
        if($(".checkbox"+module_id).length == $(".checkbox:checked").length) {
        $(".checkall"+module_id).prop("checked", true);
        } else {
        $(".checkall"+module_id).prop("checked", false);
        }

    }
</script>
