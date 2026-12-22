<!-- Main Content -->
<div class="main-content">
  <section class="section">
    <div class="row">
      <div class="col-xl-12 col-lg-12 hide license_activated_msg">
          <div class="card">
              <div class="card-body card-type-3">
                <!-- <div class="card-footer"> -->
                    <div class="mb-2 col-12">
                        <h2><?php echo lang('users_license_activation_title'); ?></h2>
                        <p><?php echo lang('users_license_activated'); ?></p>
                    </div>
                    <div class="mb-4 col-12">
                        <p><strong><?php echo lang('users_license_activation_footnote'); ?></strong></p>
                    </div>
                    <div class="text-center mb-4 col-12">
                        <a href="<?= site_url('qm/site/'.$m_subdomain.'/dashboard') ?>" class="btn btn-primary"><?php echo lang('qmcore_back_to_dash_btn') ?></a>
                    </div>
               <!--  </div> -->
              </div>
          </div>
      </div>
      <?php 
        if (!empty($license_data)) 
        {
      ?>

      
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <h2><?php echo lang('users_lic_renew_page_title') ?></h2>
            </div>
              <div class="card-body">
                  <p><?php echo lang('users_lic_renew_page_desc') ?></p>
                  <!-- <p><?php echo lang('users_license_key_activation_page_desc_2') ?></p> -->
                  <a href="<?= site_url('qm/site/'.$m_subdomain.'/user/check-license-key-activation') ?>" class="btn btn-primary text-center"><?= lang('users_license_action_renew') ?></a>
              </div>
          </div>  
        </div>
      <?php
      }
      else
      {
      ?>
      <div class="col-12 add_license_form">
        <div class="card">
          <div class="card-header">
            <?php  $url = site_url('qm/site/'.$m_subdomain.'/user/add-license-key'); ?> 
            <h2><?php echo lang('users_license_key_activation_page_title') ?>   
           <!--  <a href="javascript:void(0)" class="btn btn-primary"><?= lang('users_license_action_renew') ?></a> -->
          </h2>
          </div>
          <form id="add_form_licenses" class="needs-validation" novalidate="">
              <div class="card-body pb-0">
                  <p><?php echo lang('users_license_key_activation_page_desc') ?></p>
                  <div class="form-group">
                    <input type="text" id="email_id" name="email_id" class="form-control" value="<?= (!empty($license_data->email_id) ? $license_data->email_id : '' ) ?>" placeholder="Email ID" required>
                  </div>
                  <div class="form-group">
                    <input type="text" id="licenses_key" name="licenses_key" class="form-control" placeholder="License Key" required>
                    <input type="hidden" id="licenses_id" name="licenses_id" value="<?= (!empty($license_data->id) ? $license_data->id : '' ) ?>" class="form-control" required>
                  </div>
                  <p><?php echo lang('users_license_key_activation_page_desc_2') ?></p>
              </div>
              <div class="card-footer pt-0">
                  <?php  $url = site_url('qm/site/'.$m_subdomain.'/user/add-license-key'); ?>    
                  <button type="button" onclick="addLicensesDetails('add_form_licenses','<?php echo $url  ?>')" class="btn btn-primary"><?= (!empty($license_data->id) ? lang('users_license_action_renew') : lang('users_license_action_activate') ) ?></button>
              </div>
          </form>
        </div>
      </div>     

      <?php
      }
      ?>
    </div>
  </section>
</div>
<script>
function addLicensesDetails(form_id, url)
{
    $('.qm_submit_btn').addClass('btn-progress disabled');
    var data = new FormData(document.getElementById(form_id));

    $.ajax({
        url: url,
        type: 'POST',
        processData: false,
        contentType: false,
        dataType: 'JSON',
        data: data,
        success: function (data)
        {

          if (data.status == 400)
          {
              error_message(data.msg, data.msg_type, "");
              $('.add_license_form').show();
              $('.license_activated_msg').hide();

          }
          if (data.status == 201)
          {
              $('.add_license_form').hide();
              $('.license_activated_msg').show();
          
          }
          $('.qm_submit_btn').removeClass('btn-progress disabled');
        }
    });
}
</script>
