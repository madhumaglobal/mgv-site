<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="card mgv-settings-card">
                        <div class="card-header">
                            <h4><?php echo lang('qmcore_languages_title'); ?> 
                                        <?php 
                                            if ((empty($multilingual_site) && empty($countrywise_multilingual_site)) && !empty($language_data))
                                            { }else{
                                        ?>
                                            <a href="javascript:void(0)"  data-toggle="modal" data-target="#languageModal" onclick="addLanguageModel('<?= $m_subdomain ?>')" data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo lang('qmcore_languages_add_new_title'); ?>"  class="btn-primary btn-sm btn-icon">
                                            <i class="fa fa-plus"></i>
                                            </a>
                                        <?php 
                                            } 
                                        ?></h4>
                        </div>
                        <div class="card-body">
                            <div class="row mgv-settings-layout">
                                <?php $this->load->view(ADMIN_THEME_PREFIX.$active_theme.'/qmcore/settings_nav'); ?>
                                <div class="col-lg-9 col-md-8 mgv-settings-content">
                                    <table class="table table-bordered table-hover">
                                        <thead>
                                            <tr>
                                                <th style="width: 50%;" ><?php echo lang('qmcore_languages_field_lang'); ?></th>
                                                <th style="width: 25%;" ><?php echo strtoupper(lang('qmcore_languages_field_lang_code')); ?></th>
                                                <!-- <th style="width: 25%;" ><?php echo lang('qmcore_action'); ?></th> -->
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            if (!empty($language_data)) {
                                                $x=1;
                                                foreach ($language_data as $language) {?>
                                                <tr>
                                                  <td class="p-3">
                                                    <?php echo $language->language_name; if (!empty($site_details->language) && ($site_details->language == $language->language_code)) { ?>
                                                          <span class="badge badge-success">Primary</span>
                                                      <?php } ?>
                                                    </td>

                                                    <td class="p-3">
                                                    <?php echo $language->language_code; ?>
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
        </div>
    </section>
</div>



<script type="text/javascript">
    function addLanguageModel(m_subdomain) 
    {
        $.ajax({
            url: "<?= site_url('qmcore/language/add_language_model/'); ?>"+m_subdomain,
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
