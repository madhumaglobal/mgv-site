     <!-- Main Content -->
      <div class="main-content">
        <section class="section">
          <div class="section-body">
            <h2 class="section-title"><?php echo lang('list_admin_theme'); ?></h2>
            <div class="row">
               <?php
                      if (!empty($admin_themes_data)) {
                        $x=1 + $pagenum;  
                        foreach ($admin_themes_data as $admin_theme) { ?>
              <div class="col-12 col-md-4 col-lg-4">
                <div class="card">
                  <div class="card-header">
                    <h4><?php echo $admin_theme->title ; ?></h4>
                    <?php if ($admin_active_theme != $admin_theme->unique_key) { ?>
                    <div class="card-header-action">
                      <?php $url= site_url('cms/theme/active_admin_theme/'.$admin_theme->id); ?>
                      <a href="javascript:void(0)" onclick="active_admin_theme('<?php echo  $url; ?>');" class="btn btn-primary"><?php echo lang('active'); ?></a>
                    </div>
                    <?php } ?>
                  </div>
                  <div class="card-body">
                    <div class="mb-2 text-muted"><?php echo $admin_theme->description;  ?></div>
                    <div class="chocolat-parent">
                      <a href="<?php echo base_url().$admin_theme->upload_path; ?>" target="_blank" class="chocolat-image" title="Just an example">
                        <div data-crop-image="">
                          <img alt="image" src="<?php echo base_url().$admin_theme->upload_path; ?>" class="img-fluid">
                        </div>
                      </a>
                    </div>
                  </div>
                </div>
              </div>
              <?php $x++; 
                        } 
                    } 
                    ?>
            </div>
                <nav class="d-inline-block">
                  <ul class="pagination mb-0">
                    <?php echo $links; ?>
                  </ul>
                </nav>
          </div>
        </section>
      </div>
     
<script type="text/javascript">
        function active_admin_theme(url)
        {
          swal({
            title: "<?php echo lang('are_you_sure'); ?>",
            text: '<?php echo lang('active_theme'); ?>',
            icon: 'warning',
            buttons: true,
            dangerMode: true,
          })
          .then((willDelete)=>{

            if (willDelete) {
             
                  $.ajax({
                      url: url,
                      type: 'get',
                      dataType: 'JSON',
                      success: function (data)
                      {

                          if (data.status == 400)
                          {
                              error_message(data.msg, data.msg_type, "");
                          }
                          if (data.status == 401)
                          {
                              error_message(data.msg, data.msg_type, data.url);
                          }
                          if (data.status == 200)
                          {
                              success_message(data.msg, data.msg_type);
                          }
                          if (data.status == 201)
                          {
                              var r_url = data.url;

                              success_message(data.msg, data.msg_type, 1, r_url);
                          }
                      }
                  });

            } else {
            }
          })     
        }
      </script>
     