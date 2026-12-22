<!-- Main Content -->
      <div class="main-content" style="padding-left: 30px;">
        <section class="section">

            <div class="row clearfix">
              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="card">
                  <div class="card-header">
                      <h4><?php echo lang('qmcore_sites_add_new_site_title'); ?></h4>
                  </div>
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item"><a href="<?php echo base_url('dashboard'); ?>"><?php echo lang('qmcore_home_title'); ?></a></li>
                      <li class="breadcrumb-item"><a href="<?php echo site_url('qm/sites'); ?>"><?php echo lang('qmcore_sites_list_title'); ?></a></li>
                      <li class="breadcrumb-item active" aria-current="page"><?php echo lang('qmcore_sites_add_new_site_title'); ?></li>
                    </ol>
                  </nav>
                  <div class="card-body">
                    
                    <form id="wizard_with_validation" method="POST">
                      <h3><?php echo lang('qmcore_sites_process_tab_information'); ?></h3>
                      <fieldset>
                        <p class="mb-4"><?php echo lang('qmcore_sites_process_tab_information_desc'); ?></p>
                        <div class="form-group form-float">
                          <div class="form-line">
                            <label class="form-label"><?php echo lang('qmcore_sites_field_org_name'); ?>*</label>
                            <input type="text" id="title" name="title" class="form-control" required="">
                          </div>
                        </div>
                        <div class="form-group form-float">
                          <div class="form-line">
                            <label class="form-label"><?php echo lang('qmcore_sites_field_sub_domain'); ?>*</label>
                              <div class="input-group mb-2">
                                  <input type="text" name="sub_domain" onblur="check_valid_domain()" id="sub_domain"  class="form-control" required>
                                  <div class="input-group-append">
                                    <div class="input-group-text"><?php echo TOP_LEVEL_WILDCARD_DOMAIN; ?></div>
                                  </div>
                              </div>
                              <span class="msg_domain"></span>
                          </div>
                        </div>
                      </fieldset>
                      <h3><?php echo lang('qmcore_sites_process_tab_theme'); ?></h3>
                      <fieldset>
                        <p class="mb-4"><?php echo lang('qmcore_sites_process_tab_theme_desc'); ?></p>
                      <div class="row">
                        <div class="form-group">
                          <div class="row gutters-sm" id="selected_theme_html">
                          <?php /* if (!empty($themes_data)) {  
                            foreach ($themes_data as $key => $theme_data) 
                            { ?>

                            <div class="col-6 col-sm-4">
                              <label class="imagecheck mb-4">
                                <?php echo (!empty($theme_data->title) ? lang($theme_data->title) : '' ); ?>
                                <input name="theme_unique_key"  onclick="theme_select();" id="<?php echo $theme_data->unique_key; ?>" value="<?php echo $theme_data->unique_key; ?>"  type="checkbox" class="imagecheck-input theme_unique_key" required/>
                                <span class="imagecheck-figure">
                                  <img  src="<?php echo base_url().(!empty($theme_data->featured_image) ? $theme_data->featured_image : 'assets/admin/global/img/no-image.jpg' ); ?>" alt="}" class="imagecheck-image">
                                </span>
                              </label>
                            </div>
                            <?php } 
                            }*/
                            ?>
                          </div>
                        </div>
                      </div>

                      </fieldset>
                      <h3><?php echo lang('qmcore_sites_process_tab_install'); ?></h3>
                      <fieldset>
                        <div class="row">
                          <div class="col-12">
                            <p class="mb-2"><?php echo lang('qmcore_sites_process_tab_install_desc'); ?></p>
                          </div>
                          <div class="text-center mb-4 col-12">
                            <a href="javascript:void(0)" onclick="register()" class="btn btn-primary" id="installation_process_btn"><?php echo lang('qmcore_sites_process_run_installation_btn') ?></a>
                          </div>
                        </div>
                        <div class="alert alert-light" id="new_site"><i class="fas fa-angle-double-right mr-2"></i> <?php echo lang('qmcore_sites_install_process_create_site'); ?></div>
                        <div class="alert alert-light" id="theme_data"><i class="fas fa-angle-double-right mr-2"></i> <?php echo lang('qmcore_sites_install_process_copy_selected_templates'); ?></div>
                        <div class="alert alert-light" id="site_data"><i class="fas fa-angle-double-right mr-2"></i> <?php echo lang('qmcore_sites_install_process_updating_user_data'); ?></div>
                      </fieldset>
                    </form> 
                  </div>
                    <section class="qmcore_sites_finish_msg">
                      <div class="text-center mb-4 col-12">
                        <h6><?php echo lang('qmcore_sites_process_finish_msg_title'); ?></h6>
                      </div>
                      <div class="text-center mb-4 col-12">
                        <p><?php echo lang('qmcore_sites_process_finish_msg_desc'); ?></p>
                      </div>
                      <div class="text-center mb-4 col-12">
                        <a href="<?php echo site_url('qm/sites');?>" class="btn btn-primary"><?php echo lang('qmcore_sites_process_finish_btn') ?></a>
                      </div>
                    </section>  
                </div>
              </div>
            </div>
        </section>
      </div>


  <script>
      $('.card-body').show();
      $('.qmcore_sites_finish_msg').hide(); 

  
      function theme_select(){
         theme_unique_key = $('.theme_unique_key:checked').val(); 
       /* if (theme_unique_key) {
            $('ul li a').attr('onclick','register()');
        }else{
            $('ul li a').attr('onclick','');
        } */

      }

      function check_valid_domain(){
            var sub_domain = $('#sub_domain').val();
            $.ajax({
                url: '<?php echo base_url(); ?>qmcore/site/check_valid_domain',
                type: 'POST',
                dataType: 'JSON',
                data: {'sub_domain':sub_domain},
                success: function (data)
                {   
                    if(data.valid_domain == '1'){
                        $('#sub_domain').css('border-color', '#880e4f');
                        $('.msg_domain').text("<?php echo lang('qmcore_sites_msg_domain_already_exist'); ?>");
                        $('.msg_domain').css('color', '#880e4f');
                        $('.msg_domain').css('font-weight', '600');
                        $('.msg_domain').css('font-size', '12px');
                        $('.letter-spacing').css('font-size', '0.5px');
                        $('ul li').addClass('disabled');  
    
                    }else{
                        $('#sub_domain').css('border-color', 'green');
                        $('.msg_domain').text('<?php echo lang('qmcore_sites_msg_domain_available'); ?>');
                        $('.msg_domain').css('text-color', '');
                        $('ul li').removeClass('disabled');
                       
                    }
                }
            }); 
        }


        function register(){
          $('.first done').addClass('disabled');
          $('#installation_process_btn').addClass('disabled');
          $('.done').addClass('disabled');
          $('.actions').hide();
          register_add();
        }

        function register_add(){
            $('#new_site').removeClass('alert-light').addClass('alert-warning').html('<img src="<?php echo base_url() ?>assets/admin/global/img/spinner-white.svg" height="30px" class="mr-2"> <?php echo lang('qmcore_processing_text'); ?>');
            var data = $('#wizard_with_validation').serialize();
            $.ajax({
                url: '<?php echo base_url(); ?>qmcore/site/add',
                type: 'POST',
                dataType: 'JSON',
                data: data,
                success: function (data)
                {
                  if(data.status != ''){
                    $('#new_site').removeClass('alert-warning').addClass('alert-success').html('<i class="fas fa-check mr-2"></i> <?php echo lang('qmcore_sites_install_process_create_site_done'); ?>');
                    adding_dummy_data_process_run(data.status);
                  }else{
                    $('#new_site').removeClass('alert-warning').addClass('alert-danger').html('<i class="fas fa-times mr-2"></i> <?php echo lang('qmcore_msg_add_update_technical_error'); ?>');
                  }
                  $('ul li a').removeAttr('onclick');
                }
            });  
        }



        function adding_dummy_data_process_run(site_id){
          $('#theme_data').removeClass('alert-light').addClass('alert-warning').html('<img src="<?php echo base_url() ?>assets/admin/global/img/spinner-white.svg" height="30px" class="mr-2"> <?php echo lang('qmcore_processing_text'); ?>');
          var theme_unique_key = $('.theme_unique_key:checked').val(); 
          $.ajax({
              url: '<?php echo base_url(); ?>qmcore/site/adding_dummy_data_process/'+site_id,
              type: 'POST',
              dataType: 'JSON',
              data: {'theme_unique_key' : theme_unique_key},
              success: function (data)
              {
                if(data.status != ''){
                
                
                  updating_site_data_run(site_id);
                }else{
                  $('#theme_data').removeClass('alert-warning').addClass('alert-danger').html('<i class="fas fa-times mr-2"></i> <?php echo lang('qmcore_msg_add_update_technical_error'); ?>');
                }
                $('ul li a').removeAttr('onclick');

              }
          });  
        }

        function updating_site_data_run(site_id){
          $('#site_data').removeClass('alert-light').addClass('alert-warning').html('<img src="<?php echo base_url() ?>assets/admin/global/img/spinner-white.svg" height="30px" class="mr-2"> <?php echo lang('qmcore_processing_text'); ?>');
          var theme_unique_key = $('.theme_unique_key:checked').val(); 
          $.ajax({
              url: '<?php echo base_url(); ?>qmcore/site/updating_site_data/'+site_id,
              type: 'POST',
              dataType: 'JSON',
              data: {'theme_unique_key' : theme_unique_key},
              success: function (data)
              {
                if(data.status != ''){
                  $('#site_data').removeClass('alert-warning').addClass('alert-success').html('<i class="fas fa-check mr-2"></i><?php echo lang('qmcore_sites_install_process_updating_user_data_done'); ?>');
                      $('.card-body').hide();
                      $('.qmcore_sites_finish_msg').show(); 
                }else{
                  $('#site_data').removeClass('alert-warning').addClass('alert-danger').html('<i class="fas fa-times mr-2"></i>  <?php echo lang('qmcore_msg_add_update_technical_error'); ?>');
                }
                $('ul li a').removeAttr('onclick');
              }
          });  
        }


        

      var last;
      document.addEventListener('input',(e)=>{
      if(e.target.getAttribute('name')=="theme_unique_key"){
      if(last)
      last.checked=false;
      }
      e.target.checked=true;
      last=e.target;
      })
  </script>
