<div class="col-12 col-md-12 col-lg-12">
    <h4> <?= lang($mailer_data->title) ?> Configuration</h4>
    <form id="add_mailer_configration" class="needs-validation" novalidate="">
        <div class="form-group">
            <label><?= lang('mailer_fmail'); ?></label>
            <input type="text" name="from_email" value="<?= $mailer_data->from_email ?>" class="form-control">
        </div>

        <div class="form-group">
            <label><?= lang('mailer_fname'); ?></label>
            <input type="text" name="from_name" value="<?= $mailer_data->from_name ?>" class="form-control">
        </div>

        <?php 
        if (!empty($mailer_options)) 
        {
            foreach ($mailer_options as $mailer_option) 
            {
            ?>
            <div class="form-group">
                
                
                <?php 
                    switch ($mailer_option->m_option_type) {
                        case 'TEXT':
                ?>
                    <label><?= lang('mo_'.(strtolower($mailer_option->m_option_key))) ?></label>
                    <input type="text" name="option_key[<?= $mailer_option->m_option_key ?>]" value="<?= $mailer_option->option_value ?>" class="form-control">
            

                <?php
                          break;
                        case 'DROPDOWN':
                        $options = explode(",",$mailer_option->m_option_value);
                            
                ?>
                        <label><?= lang('mo_'.(strtolower($mailer_option->m_option_key))) ?></label>
                        <select class="form-control" name="option_key[<?= $mailer_option->m_option_key ?>]"  >
                            <?php 
                            if (!empty($options)) 
                            {
                                foreach ($options as $option) {
                                    ?>
                                    <option value="<?= $option ?>" <?= (!empty($mailer_option->option_value) && ($mailer_option->option_value == $option) ? 'selected' : '')  ?>> <?= lang($option); ?></option>
                                    <?php
                                }
                     
                            }
                            ?>
                        </select>

                <?php
                          break;
                        case 'BOOL':
                ?>
                       


                       <div class="form-group row">
                            <label class="col-sm-2 col-form-label"><?= lang('mo_'.(strtolower($mailer_option->m_option_key))) ?></label>
                            <div class="col-sm-9">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" name="option_key[<?= $mailer_option->m_option_key ?>]" id="<?= $mailer_option->m_option_key ?>" class="custom-control-input" <?= (!empty($mailer_option->option_value) ? 'checked' : '')  ?>  value="1"/>
                                    <label class="custom-control-label" for="<?= $mailer_option->m_option_key ?>"></label>
                                </div>
                            </div>
                        </div>
                 

                <?php
                        break;
                        case 'PASSWORD':
                ?>
                        <label><?= lang('mo_'.(strtolower($mailer_option->m_option_key))) ?></label>
                        <input type="password" name="option_key[<?= $mailer_option->m_option_key ?>]" value="<?= $mailer_option->option_value ?>" class="form-control">
            
                <?php
                          break;
                        default:
              
                    }
                ?>
                
            
            </div>
            <?php
            }
        }
        ?>
            <?php 
                $url = site_url('qm/site/'.$m_subdomain.'/qmcore/email-configration/add-update/'.$mailer_data->mailer_key);
            ?>
            <button type="button" onclick="add_update_image_details('add_mailer_configration','<?php echo $url  ?>')" class="btn btn-primary qm_submit_btn"><?php echo lang('qmcore_update'); ?></button>
    </form>
</div>