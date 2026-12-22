      <!-- Main Content -->
      <div class="main-content">
        <section class="section">
          <div class="section-body">
            <div class="row">
              <div class="col-12">
                <div class="card">
                    <form id="add_form_role" class="needs-validation" novalidate="">
                        <div class="card-header">
                          <h4><?php echo lang('u_redit'); ?></h4>
                        </div>
                        <div class="card-body">

                            <nav aria-label="breadcrumb">
                              <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/dashboard'); ?>"><?php echo lang('qmcore_home_title'); ?></a></li>
                                <li class="breadcrumb-item"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/user-types'); ?>"><?php echo lang('users_manage_user_types'); ?></a></li>
                                <li class="breadcrumb-item"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/roles/'.$user_type_key); ?>"><?php echo lang('u_rlist'); ?></a></li>
                                <li class="breadcrumb-item active" aria-current="role"><?php echo (isset($edit_data->role_name) ? $edit_data->role_name : '' ); ?></li>
                              </ol>
                            </nav>

                            <div class="form-group row">
                              <label class="col-sm-3 col-form-label"><?php echo lang('u_f_rname'); ?> <span class="text-danger">*</span></label>
                              <div class="col-sm-9">
                                <input type="text" id="role_name" name="role_name" class="form-control" value="<?php echo (isset($edit_data->role_name) ? $edit_data->role_name : '' ); ?>"  required="">
                              </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-sm-3 col-form-label"> <?php echo lang('u_f_rdesc');  ?> <span class="text-danger">*</span></label>
                                <div class="col-sm-9">
                                    <textarea  class="form-control" name="description" id="description"><?php echo (isset($edit_data->description) ? $edit_data->description : '' ); ?></textarea>
                                </div>
                            </div>


                            <div class="card-footer text-right">
                                 <?php  $url = site_url('qm/site/'.$m_subdomain.'/role/edit/'.$user_type_key.'/'.(isset($edit_data->id) ? $edit_data->id : '' )); ?>
                                <button type="button" onclick="add_update_image_details('add_form_role','<?php echo $url  ?>')" class="btn btn-primary qm_submit_btn"><?php echo lang('qmcore_update'); ?></button>
                            </div>

                        </div>
                    </form>
                </div>
              </div>
            </div>
        </section>
      </div>

