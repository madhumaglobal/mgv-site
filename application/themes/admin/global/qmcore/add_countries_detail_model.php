<div class="modal-dialog modal-dialog-scrollable" role="document">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="countryModalLabel"><?php echo lang('qmcore_countries_add_new_country_popup_title'); ?></h5>
                <a href="<?php echo site_url('qm/site/'.$m_subdomain.'/setting/countries'); ?>">
                <span aria-hidden="true">&times;</span>
                </a>
            </div>
            <div class="modal-body">


                <table class="table table-bordered scrolldown">
                      <thead>
                        <tr>
                          <th >#</th>
                          <th><?php echo lang('qmcore_countries_field_code'); ?></th>
                          <th><?php echo lang('qmcore_countries_field_phone_code'); ?></th>
                          <th><?php echo lang('qmcore_countries_field_country'); ?></th>
                        </tr>
                      </thead>
                      <tbody>
                      <?php
                      if (!empty($countries_all_data)) {
                        $x=1;  
                        foreach ($countries_all_data as $country_data) {
                            $check_unit = $this->db->where('site_id',$site_details->id)->where('country_code',$country_data['country_code'])->get('site_country')->row();
                      ?>
                        <tr>
                            <td>
                                <div class="pretty p-switch">
                                    <input type="checkbox" name="status" <?php echo (!empty($check_unit) ? 'checked' : ''); ?> data-country_code="<?= $country_data['country_code'];  ?>" data-country="<?= $country_data['country'];  ?>" data-phone_code="<?= $country_data['phone_code'];  ?>" onchange="add_remove_country('<?php echo $country_data['country_code'];  ?>');" id="status_country<?php echo $country_data['country_code'];  ?>"/>
                                    <div class="state p-primary">
                                    <label></label>
                                    </div>
                                </div>
                            </td>
                            <td>
                              <?php echo $country_data['country_code']; ?>
                            </td>
                            <td>
                            +<?php echo $country_data['phone_code']; ?>
                            </td>
                            <td>
                              <?php echo $country_data['country']; ?>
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


  <script type="text/javascript">
     function add_remove_country(country_code)
        {

             if(!$('input:checkbox#status_country'+country_code).is(':checked')){
                var status = 0;
             }else{
                var status = 1;
             }
          
            
            var country = $('input:checkbox#status_country'+country_code).data('country');
            var phone_code = $('input:checkbox#status_country'+country_code).data('phone_code');


              $.ajax({
                  url: '<?php echo base_url(); ?>qmcore/country/add_country/'+ country_code +'/<?php echo $site_details->id; ?>/'+ status,
                  type: 'post',
                  dataType: 'JSON',
                  data: { country:country,phone_code:phone_code},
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
         }
    </script>