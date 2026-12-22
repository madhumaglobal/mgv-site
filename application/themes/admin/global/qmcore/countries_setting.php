<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="card mgv-settings-card">
                        <div class="card-header">
                            <h4>
                            <?php echo lang('qmcore_countries_title'); ?> 
                      
                              <a href="javascript:void(0)"  data-toggle="modal" data-target="#countryModal" onclick="addCountryModel('<?= $m_subdomain ?>')" data-toggle="tooltip" data-placement="top" title="" data-original-title=""  class="btn-primary btn-sm btn-icon">
                                <i class="fa fa-plus"></i>
                              </a>
                            </h4>
                        </div>
                        <div class="card-body">
                            <div class="row mgv-settings-layout">
                                <?php $this->load->view(ADMIN_THEME_PREFIX.$active_theme.'/qmcore/settings_nav'); ?>
                                <div class="col-lg-9 col-md-8 mgv-settings-content">
                           

                                               
                          <table class="table table-bordered">
                            <thead>
                              <tr>
                                <th ><?php echo lang('qmcore_countries_field_country'); ?></th>
                                <th ><?php echo lang('qmcore_countries_field_code'); ?></th>
                                <th ><?php echo lang('qmcore_countries_field_phone_code'); ?></th>
                                <th ><?php echo lang('qmcore_action'); ?></th>
                              </tr>
                            </thead>
                            <tbody>
                            <?php
                            if (empty($countries_data)) {
                            ?>
                              <tr>
                                <td colspan="4">No countries have been added yet. Use Add New to add a country.</td>
                              </tr>
                            <?php
                            }
                            if (!empty($countries_data)) {
                              $x=1;  
                              foreach ($countries_data as $country_data) {?>
                              <tr>
                                  <td>
                                    <?php echo $country_data->country;  
                                    if (!empty($site_details->country_code) && ($site_details->country_code == $country_data->country_code)) 
                                    {
                                    ?>
                                      <span class="badge badge-success">Primary</span>
                                    <?php 
                                    }
                                    ?>
                                  </td>
                                  <td>
                                    <?php echo $country_data->country_code; ?>
                                  </td>
                                  <td>
                                  +<?php echo $country_data->phone_code; ?>
                                  </td>
                                  <td>
                                        <?php 
                                          if ($site_details->country_code != $country_data->country_code)
                                          {
                                        $url = site_url('qm/site/'.$m_subdomain.'/qmcore/country/set-primary/'.$country_data->country_code);
                                        ?>
                                        <a href="javascript:void(0)"  onclick="make_it_primary_details('<?php echo $url ; ?>')"  data-toggle="tooltip" data-placement="top" title="" data-original-title="Make it Primary" class="btn-primary btn-sm btn-icon"><i class="fa fa-cog"></i></a>
                                        <?php 
                                          }
                                        ?>
                                    </td>   
                              </tr>
                            <?php $x++; 
                              } 
                            } 
                            ?>
                            </tbody>
                          </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<div class="modal fade" id="countryModal" tabindex="-1" role="dialog" aria-labelledby="countryModalLabel" aria-hidden="true">
        
    </div>

    <script type="text/javascript">

      function addCountryModel(m_subdomain) 
      {
          $.ajax({
              url: "<?= site_url('qmcore/country/add_country_model/'); ?>"+m_subdomain,
              type: 'POST',
              success: function(result) {
                  $('.show--media-library-model').modal('show');
                  $('.show--media-library-model').html('');
                  $('.show--media-library-model').html(result);
              
              }
          });
      }








     



        function make_it_primary_details(url)
        {
          $('.qm_submit_btn').addClass('btn-progress disabled');
          swal({
            title: "Are you sure?",
            text: 'make it primary this data.',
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
            $('.qm_submit_btn').removeClass('btn-progress disabled');
          })     
        }


      </script>

