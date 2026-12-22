            
<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="col-12 col-md-12 col-lg-12">
                <div class="card mgv-settings-card">
                    <div class="card-header">
                        <?php
                          $email_settings_label = lang('qmcore_email_settings');
                          if ($email_settings_label === 'qmcore_email_settings' || $email_settings_label === '') {
                            $email_settings_label = 'Email settings';
                          }
                        ?>
                        <h4><?php echo $email_settings_label; ?></h4>
                    </div>
                    <div class="card-body">
                        <div class="row mgv-settings-layout">
                        <?php $this->load->view(ADMIN_THEME_PREFIX.$active_theme.'/qmcore/settings_nav'); ?>
                            <div class="col-lg-9 col-md-8 mgv-settings-content">

                                <div class="form-group">
                                      <div class="selectgroup selectgroup-pills">
                                <?php 
                                if (empty($mailer_list_data))
                                {
                                ?>
                                <p class="mgv-settings-empty">No email mailer is available yet. Add a mailer to configure outgoing email.</p>
                                <?php
                                }
                                if (!empty($mailer_list_data)) 
                                {
                                    foreach ($mailer_list_data as $key => $mailer_data) 
                                    {

                                ?>

                                <label class="selectgroup-item">
                                  <input type="radio" name="icon-input" value="1" class="selectgroup-input" onclick="mailerOption('<?= $mailer_data->mailer_key ?>')" name="mailer" id="mailer<?= $mailer_data->id ?>" value="<?= $mailer_data->mailer_key ?>" <?= ($key == 0) ? 'checked' : '' ?>>
                                  <span class="selectgroup-button selectgroup-button-icon"> &nbsp; <?= lang($mailer_data->title) ?> &nbsp; </span>
                                </label>


                                        <!-- <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                                            <div class="card card-statistic-1">
                                                <img alt="" width="100%" height="100px!important;" src="<?= $mailer_data->mailer_logo ?>">
                                                <div class="card-wrap">
                                                    <div class="padding-20">
                                                        <div class="text-center">
                                                            <div class="form-check form-check-inline">
                                                                <input class="form-check-input" <?= ($key == 0) ? 'checked' : '' ?> type="radio" onclick="mailerOption('<?= $mailer_data->mailer_key ?>')" name="mailer" id="mailer<?= $mailer_data->id ?>" value="<?= $mailer_data->mailer_key ?>">
                                                                <label class="form-check-label" for="mailer<?= $mailer_data->id ?>"><h3 class="font-light mb-0"> <?= lang($mailer_data->title) ?> </h3></label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div> -->
                                <?php
                                    }
                                }
                                ?>
                                </div>
                                    </div>
                                <div class="row email_configration_form"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script type="text/javascript">

    <?php 
    if (!empty($first_mailer_data)) 
    {
    ?>
        $( document ).ready(function() {
            mailerOption('<?=  $first_mailer_data->mailer_key?>');
        });
    <?php
    }
    ?>


    function mailerOption(mailer_key) 
    {
        $.ajax({
            url: '<?php echo base_url('qmcore/setting/mailerOption/'.$m_subdomain); ?>/'+mailer_key,
            success: function (result)
            {   
                $('.email_configration_form').html('');
                $('.email_configration_form').html(result);
                
            }
        });
    }
</script>
