      <!-- Main Content -->
      <div class="main-content"  style="padding-left: 30px;">
        <section class="section">
          <div class="section-body">
            <div class="row">
              <div class="col-12">
                <div class="card">
                    <form id="add_form_domain" class="needs-validation" novalidate="">
                        <div class="card-header">
                          <h4><?php echo lang('qmcore_add_new_domain_title'); ?></h4>
                        </div>
                        <div class="card-body">

                            <nav aria-label="breadcrumb">
                              <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="<?php echo site_url('qm/sites'); ?>"><?php echo lang('qmcore_home_title'); ?></a></li>
                                <li class="breadcrumb-item"><a href="<?php echo site_url('qm/sites'); ?>"><?php echo lang('qmcore_sites_list_title'); ?></a></li>
                                <li class="breadcrumb-item active" aria-current="sites"><?php echo lang('qmcore_add_new_domain_title'); ?></li>
                              </ol>
                            </nav>

                            <div class="form-group row">
                              <label class="col-sm-3 col-form-label"><?php echo lang('qmcore_sites_field_domain'); ?> <span class="text-danger">*</span></label>
                              <div class="col-sm-9">
                                <input type="text" id="domain" name="domain" class="form-control"  required="">
                              </div>
                            </div>

                          
                            <div class="card-footer text-right">
                                 <?php  $url = site_url('qm/domain/add'); ?>
                                <button type="button" onclick="add_update_image_details('add_form_domain','<?php echo $url  ?>')" class="btn btn-primary qm_submit_btn"><?php echo lang('qmcore_add_btn'); ?></button>
                            </div>

                        </div>
                    </form>
                </div>
              </div>
            </div>
        </section>
      </div>

