      <!-- Main Content -->
      <div class="main-content"  style="padding-left: 30px;">
        <section class="section">
          <div class="section-body">
            <div class="row">
              <div class="col-12">
                <div class="card">
                    <form id="edit_form_domain" class="needs-validation" novalidate="">
                        <div class="card-header">
                          <h4>

                            <?php 
                            if (!empty($edit_data->status) && ($edit_data->status == 2)) {
                              echo lang('qmcore_add_new_domain_title');

                            }else{
                              echo lang('qmcore_add_new_domain_title');
                            }
                            
                            ?>

                          </h4>
                        </div>
                        <div class="card-body">

                            <nav aria-label="breadcrumb">
                              <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="<?php echo site_url('qm/sites'); ?>"><?php echo lang('qmcore_home_title'); ?></a></li>
                                <li class="breadcrumb-item"><a href="<?php echo site_url('qm/sites'); ?>"><?php echo lang('qmcore_sites_list_title'); ?></a></li>
                                <li class="breadcrumb-item active" aria-current="<?php echo lang('qmcore_sites_list_title'); ?>"><?php echo lang('qmcore_add_new_domain_title'); ?></li>
                              </ol>
                            </nav>

                            <div class="form-group row">
                              <label class="col-sm-3 col-form-label"><?php echo lang('qmcore_add_new_domain_domain'); ?> <span class="text-danger">*</span></label>
                              <div class="col-sm-9">
                                <input type="text" id="domain" name="domain" class="form-control" value="<?php echo (isset($edit_data->domain) ? $edit_data->domain : '' ); ?>"  required="">
                              </div>
                            </div>  
                            <?php if (!empty($edit_data->status) && ($edit_data->status == 2)) { ?>
                              <input type="hidden" id="status" name="status" class="form-control" value="0"  required="">
                            <?php }else{ ?>
                              <input type="hidden" id="status" name="status" class="form-control" value="<?php echo $edit_data->status; ?>"  required="">
                           <?php } ?>


                            <div class="card-footer text-right">
                                 <?php  $url = site_url('qm/domain/edit/'.(isset($edit_data->id) ? $edit_data->id : '' )); ?>
                                <button type="button" onclick="add_update_image_details('edit_form_domain','<?php echo $url  ?>')" class="btn btn-primary qm_submit_btn"><?php echo lang('update'); ?></button>
                            </div>

                        </div>
                    </form>
                </div>
              </div>
            </div>
        </section>
      </div>
