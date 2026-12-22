<div class="main-content" style="padding-left: 30px;">
    <section class="section">
        <div class="section-body">
            <div class="row mt-sm-4">
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="card author-box">
                        <div class="card-body">
                            <div class="author-box-center">
                                <div class="author-box-name mt-3">
                                    <h5><?php echo lang('qmcore_dataupdater_title'); ?><h5>
                                    <p>
                                        <?php echo lang('qmcore_dataupdater_desc'); ?>
                                    </p>
                                </div>
                                <a class="btn btn-primary" href="<?= site_url('qm/site/'.$m_subdomain.'/qmcore/translation-updates') ?>"><?= lang('Translation Updates') ?></a>
                            </div>
                            <br>
                            <br>
                            <form id="dataupdater_with_validation" method="POST">
                                <h3><?php echo lang('qmcore_dataupdater_modules') ?></h3>
                                <fieldset>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <!-- <label class="d-block">Qm Module</label> -->
                                                    <div class="form-check">
                                                        <input class="form-check-input module_key" name="module_key" type="checkbox" onchange="module_select('QMCORE')"  id="QMCORE" value="QMCORE" checked required>
                                                        <label class="form-check-label" for="QMCORE">
                                                            <?= lang('qmcore_module') ?>
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input module_key" name="module_key" type="checkbox" onchange="module_select('CMS')"  id="CMS" value="CMS" checked required>
                                                        <label class="form-check-label" for="CMS">
                                                            <?= lang('cms_module') ?>
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input module_key" name="module_key" type="checkbox" onchange="module_select('QMFORMS')"  id="QMFORMS" value="QMFORMS" checked required>
                                                        <label class="form-check-label" for="QMFORMS">
                                                            <?= lang('qmforms_module') ?>
                                                        </label>
                                                    </div>
                                                    <!-- <div class="form-check">
                                                        <input class="form-check-input module_key" name="module_key" type="checkbox" onchange="module_select('TRANSLATION')"  id="TRANSLATION" value="TRANSLATION" checked required>
                                                        <label class="form-check-label" for="TRANSLATION">
                                                            <?= lang('qmcore_dataupdater_translation') ?>
                                                        </label>
                                                    </div> -->

                                                    <?php /*

                                                <!-- <?php
                                                if (!empty($modules_data)) 
                                                {
                                                    foreach ($modules_data as $module_data) 
                                                    {
                                                    ?>
                                                    <div class="form-check">
                                                        <input class="form-check-input module_key" name="module_key" type="checkbox" onchange="module_select('<?= $module_data->module_key ?>')"  id="<?= $module_data->id ?>" value="<?= $module_data->module_key ?>" required>
                                                        <label class="form-check-label" for="<?= $module_data->id ?>">
                                                        <?= (!empty($module_data->module) ?  lang($module_data->module) : '')?>
                                                        </label>
                                                    </div>
                                                <?php
                                                    }
                                                }
                                                ?> -->
                                            </div>
                                        </div>
                                        <!-- <div class="col-md-6">
                                            <div class="form-group">
                                                <?php
                                                if (!empty($modules_third_party_data)) 
                                                {
                                                ?>
                                                <label class="d-block">Third_Party Application</label>
                                                <?php
                                                    foreach ($modules_third_party_data as $module_third_party_data) 
                                                    {
                                                    ?>
                                                    <div class="form-check">
                                                        <input class="form-check-input module_key" name="module_key" type="checkbox" onchange="module_select('<?= $module_third_party_data->module_key ?>')"  id="<?= $module_third_party_data->id ?>" value="<?= $module_third_party_data->module_key ?>" required>
                                                        <label class="form-check-label" for="<?= $module_third_party_data->id ?>">
                                                        <?= (!empty($module_third_party_data->module) ?  lang($module_third_party_data->module) : '')?>
                                                        </label>
                                                    </div>
                                                <?php
                                                    }
                                                }
                                                ?>
                                            </div>
                                        </div> -->
                                       */ ?>
                                    </div>
                                </fieldset>
                                <h3><?php echo lang('qmcore_dataupdater_data_sync') ?></h3>
                                <fieldset>
                                    <div class="form-group form-float">
                                        <div class="form-line">
                                            <div class="">
                                                <?php /*
                                                <!-- <div class="alert alert-light data_updater_process" id="users_data"><i class="fas fa-angle-double-right mr-2"></i><?php echo lang('users_data'); ?></div> 
                                                 -->
                                                */ ?>

                                                <div class="alert alert-light data_updater_process" id="qmcore_data"><i class="fas fa-angle-double-right mr-2"></i><?php echo lang('qmcore_module'); ?></div>
                                 
                                                <div class="alert alert-light data_updater_process" id="cms_data"><i class="fas fa-angle-double-right mr-2"></i><?php echo lang('cms_module'); ?></div>
  
                                                <div class="alert alert-light data_updater_process" id="qmforms_data"><i class="fas fa-angle-double-right mr-2"></i><?php echo lang('qmforms_data'); ?></div>
                                              
                                                <?php /*
                                               
                                                <!-- <div class="alert alert-light data_updater_process" id="crm_data"><i class="fas fa-angle-double-right mr-2"></i><?php echo lang('crm_data'); ?></div>

                                                <div class="alert alert-light data_updater_process" id="analytics_data"><i class="fas fa-angle-double-right mr-2"></i><?php echo lang('analytics_data'); ?></div>
                                                     
                                                <div class="alert alert-light data_updater_process" id="backup_data"><i class="fas fa-angle-double-right mr-2"></i><?php echo lang('backup_data'); ?></div>
                                               
                                                <div class="alert alert-light data_updater_process" id="caching_data"><i class="fas fa-angle-double-right mr-2"></i><?php echo lang('caching_data'); ?></div>
                                                  -->
                                              
                                                <!-- <div class="alert alert-light data_updater_process" id="components_data"><i class="fas fa-angle-double-right mr-2"></i><?php echo lang('components_data'); ?></div>                                
                                            
                                                <div class="alert alert-light data_updater_process" id="web_data"><i class="fas fa-angle-double-right mr-2"></i><?php echo lang('web_data'); ?></div>
                                        
                                                <div class="alert alert-light data_updater_process" id="notification_data"><i class="fas fa-angle-double-right mr-2"></i><?php echo lang('notification_data'); ?></div> -->

                                               */ ?>

                                                <div class="alert alert-light data_updater_process" id="translation_data"><i class="fas fa-angle-double-right mr-2"></i><?php echo lang('qmcore_dataupdater_translation'); ?></div>
                                 
                                            </div>
                                        </div>
                                    </div>
                                </fieldset>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script type="text/javascript">
    $( document ).ready(function() {
        //Advanced form with validation
        var form = $('#dataupdater_with_validation').show();
        form.steps({
            headerTag: 'h3',
            bodyTag: 'fieldset',
            transitionEffect: 'slideLeft',
            onInit: function (event, currentIndex) {
    
                //Set tab width
                var $tab = $(event.currentTarget).find('ul[role="tablist"] li');
                var tabCount = $tab.length;
                $tab.css('width', (100 / tabCount) + '%');
    
                //set button waves effect
                setButtonWavesEffect(event);
            },
            onStepChanging: function (event, currentIndex, newIndex) {
                if (currentIndex > newIndex) { return true; }
    
                if (currentIndex < newIndex) {
                    form.find('.body:eq(' + newIndex + ') label.error').remove();
                    form.find('.body:eq(' + newIndex + ') .error').removeClass('error');
                }
    
                form.validate().settings.ignore = ':disabled,:hidden';
                return form.valid();
            },
            onStepChanged: function (event, currentIndex, priorIndex) {
                setButtonWavesEffect(event);
            },
            onFinishing: function (event, currentIndex) {
                form.validate().settings.ignore = ':disabled';
                return form.valid();
            },
            onFinished: function (event, currentIndex) {
                alert("Good job!", "Submitted!", "success");
            }
        });
    
        form.validate({
            highlight: function (input) {
                $(input).parents('.form-line').addClass('error');
            },
            unhighlight: function (input) {
                $(input).parents('.form-line').removeClass('error');
            },
            errorPlacement: function (error, element) {
                $(element).parents('.form-group').append(error);
            },
            rules: {
                'confirm': {
                    equalTo: '#password'
                }
            }
        });
        
        $('ul li a:contains(Next)').attr('onclick','');
       $('ul li a:contains(Next)').attr('onclick','module_select()');
    });








    function module_select()
    {
        var modules_key = Array();
        $('input[name="module_key"]:checked').each(function() {
			modules_key.push(this.value);
		});
        if(modules_key != '')
        {
            ready_to_update_dataupdater_data();
            
        }
        else
        {
            $('ul li a:contains(Next)').attr('onclick','');
        }
    }

    function ready_to_update_dataupdater_data()
    {
        $('.data_updater_process').hide();
        var selected_modules_key = Array();
        $('input[name="module_key"]:checked').each(function() {
            var module_key = this.value.toLowerCase();
            $('#'+module_key+'_data').show();
            selected_modules_key.push(this.value);
           
		});

        setTimeout(function() {
            process_dataupdater_data(0);
        }, 3000);
    }



    function process_dataupdater_data(current_sno)
    {
        var selected_modules_key = Array();
        $('input[name="module_key"]:checked').each(function() {
            selected_modules_key.push(this.value);
           
		});
        if(selected_modules_key != '')
        {
            $.ajax({
            url: '<?php echo base_url(get_lang().'/qm/site/'.$m_subdomain.'/qmcore/processing-update-dataupdater');?>',
            type: 'POST',
            dataType: "JSON",
            data: { modules_keys : selected_modules_key, current_sno : current_sno },
            success: function (data)
            {
                if(data.next_s_no != '')
                {
                  /*  setTimeout(
                    function() 
                    { */
                        eval('dataupdater_'+data.current_module_key.toLowerCase()+'_data('+data.next_s_no+')');

                  /*  }, 10000); */
                    
                }
            }
            });
        }
    }


</script>


<script type="text/javascript">



function dataupdater_qmcore_data(next_s_no)
{
    
    $('#qmcore_data').removeClass('alert-light').addClass('alert-warning').html('<img src="<?php echo base_url() ?>assets/admin/global/img/spinner-white.svg" height="30px" class="mr-2"> <?php echo lang('qmcore_du_core'); ?>');
    setTimeout( function() { console.log('Wait Time ...') }, 10000);
    $.ajax({
        url: '<?php echo base_url(get_lang().'/qm/site/'.$m_subdomain.'/qmcore/update-qmcore-modules-data');?>',
        type: 'POST',
        data: {modules_data : `<?= (!empty($dataupdater_details['modules_data']) ? json_encode($dataupdater_details['modules_data']) : '' ); ?>`},
        success:function(data){
            if(data=='1'){
        
             dataupdater_setting_groups_content(next_s_no);
            }else {
                $('#qmcore_data').removeClass('alert-warning').addClass('alert-danger').html('<i class="fas fa-times mr-2"></i> <?php echo lang('qmcore_msg_add_update_technical_error') ?>');
            }
        }
    });
}

function dataupdater_setting_groups_content(next_s_no)
{
    $('#qmcore_data').removeClass('alert-light').addClass('alert-warning').html('<img src="<?php echo base_url() ?>assets/admin/global/img/spinner-white.svg" height="30px" class="mr-2"> <?php echo lang('qmcore_du_sg'); ?>');
    setTimeout( function() { console.log('Wait Time ...') }, 10000);
    $.ajax({
        url: '<?php echo base_url(get_lang().'/qm/site/'.$m_subdomain.'/qmcore/update-qmcore-setting-global-groups-data');?>',
        type: 'POST',
        data: {globalgroups_data : `<?= (!empty($dataupdater_details['globalgroups_data']) ? json_encode($dataupdater_details['globalgroups_data']) : '' ); ?>`},
        success:function(data){
            if(data=='1'){
                dataupdater_site_setting_groups_content(next_s_no);
            }else {
                $('#qmcore_data').removeClass('alert-warning').addClass('alert-danger').html('<i class="fas fa-times mr-2"></i> <?php echo lang('qmcore_msg_add_update_technical_error') ?>');
            }
        }
    });
}

function dataupdater_site_setting_groups_content(next_s_no)
{
    $('#qmcore_data').removeClass('alert-light').addClass('alert-warning').html('<img src="<?php echo base_url() ?>assets/admin/global/img/spinner-white.svg" height="30px" class="mr-2"> <?php echo lang('qmcore_du_sg'); ?>');
    setTimeout( function() { console.log('Wait Time ...') }, 10000);
    $.ajax({
        url: '<?php echo base_url(get_lang().'/qm/site/'.$m_subdomain.'/qmcore/update-qmcore-setting-site-groups-data');?>',
        type: 'POST',
        data: {sitesettinggroups_data : `<?= (!empty($dataupdater_details['sitesettinggroups_data']) ? json_encode($dataupdater_details['sitesettinggroups_data']) : '' ); ?>`},
        success:function(data){
            if(data=='1'){
                process_setting_data(next_s_no);
            }else {
                $('#qmcore_data').removeClass('alert-warning').addClass('alert-danger').html('<i class="fas fa-times mr-2"></i> <?php echo lang('qmcore_msg_add_update_technical_error') ?>');
            }
        }
    });
}

function process_setting_data(next_s_no)
{  
    $('#qmcore_data').removeClass('alert-light').addClass('alert-warning').html('<img src="<?php echo base_url() ?>assets/admin/global/img/spinner-white.svg" height="30px" class="mr-2"> <?php echo lang('qmcore_du_sg'); ?>');
    setTimeout( function() { console.log('Wait Time ...') }, 10000);
    $.ajax({
        url: '<?php echo base_url(get_lang().'/qm/site/'.$m_subdomain.'/qmcore/update-qmcore-setting-data');?>',
        type: 'POST',
        data: {sitesettinggroups_data : `<?= (!empty($dataupdater_details['sitesettinggroups_data']) ? json_encode($dataupdater_details['sitesettinggroups_data']) : '' ); ?>`},
        success:function(data){
            if(data=='1'){
                dataupdater_users_data(next_s_no);
            }else {
                $('#qmcore_data').removeClass('alert-warning').addClass('alert-danger').html('<i class="fas fa-times mr-2"></i> <?php echo lang('qmcore_msg_add_update_technical_error') ?>');
            }
        }
    });
}


function dataupdater_users_data(next_s_no)
    {
        $('#qmcore_data').removeClass('alert-light').addClass('alert-warning').html('<img src="<?php echo base_url() ?>assets/admin/global/img/spinner-white.svg" height="30px" class="mr-2"> <?php echo lang('qmcore_du_ut'); ?>');
        setTimeout( function() { console.log('Wait Time ...') }, 10000);
        $.ajax({
            url: '<?php echo base_url(get_lang().'/qm/site/'.$m_subdomain.'/qmcore/update-users-global-user-type-data');?>',
            type: 'POST',
            data: {usertypes_data : `<?= (!empty($dataupdater_details['usertypes_data']) ? json_encode($dataupdater_details['usertypes_data']) : '' ); ?>`},
            success:function(data){
                if(data=='1'){
                    dataupdater_cms_color_schemes(next_s_no);
                }else {
                    $('#qmcore_data').removeClass('alert-warning').addClass('alert-danger').html('<i class="fas fa-times mr-2"></i> <?php echo lang('qmcore_msg_add_update_technical_error') ?>');
                }
            }
        });
    }

    function dataupdater_cms_color_schemes(next_s_no)
    {
        $('#qmcore_data').removeClass('alert-light').addClass('alert-warning').html('<img src="<?php echo base_url() ?>assets/admin/global/img/spinner-white.svg" height="30px" class="mr-2"> <?php echo lang('qmcore_du_cms_cs'); ?>');
        setTimeout( function() { console.log('Wait Time ...') }, 10000);
        $.ajax({
            url: '<?php echo base_url(get_lang().'/qm/site/'.$m_subdomain.'/qmcore/update-cms-color-schemes');?>',
            type: 'POST',
            data: {globalcolorschemesdetails : `<?= (!empty($dataupdater_details['globalcolorschemesdetails']) ? json_encode($dataupdater_details['globalcolorschemesdetails']) : '' ); ?>`},
            success:function(data){
                if(data=='1'){

                    dataupdater_qmcore_mailers(next_s_no);
                }else {
                    $('#qmcore_data').removeClass('alert-warning').addClass('alert-danger').html('<i class="fas fa-times mr-2"></i> <?php echo lang('qmcore_msg_add_update_technical_error') ?>');
                }
            }
        });
    }

    function dataupdater_qmcore_mailers(next_s_no)
    {
        $('#qmcore_data').removeClass('alert-light').addClass('alert-warning').html('<img src="<?php echo base_url() ?>assets/admin/global/img/spinner-white.svg" height="30px" class="mr-2"> <?php echo lang('qmcore_du_qmcore_mailer'); ?>');
        setTimeout( function() { console.log('Wait Time ...') }, 10000);
        $.ajax({
            url: '<?php echo base_url(get_lang().'/qm/site/'.$m_subdomain.'/qmcore/update-qmcore-mailers');?>',
            type: 'POST',
            data: {mailerdetails : `<?= (!empty($dataupdater_details['mailer_details']) ? json_encode($dataupdater_details['mailer_details']) : '' ); ?>`},
            success:function(data){
                if(data=='1'){

                    dataupdater_qmcore_translation_update(next_s_no);
                }else {
                    $('#qmcore_data').removeClass('alert-warning').addClass('alert-danger').html('<i class="fas fa-times mr-2"></i> <?php echo lang('qmcore_msg_add_update_technical_error') ?>');
                }
            }
        });
    }

    function dataupdater_qmcore_translation_update(next_s_no)
    {
        $('#qmcore_data').removeClass('alert-light').addClass('alert-warning').html('<img src="<?php echo base_url() ?>assets/admin/global/img/spinner-white.svg" height="30px" class="mr-2"> <?php echo lang('qmcore_du_translation_update'); ?>');
        setTimeout( function() { console.log('Wait Time ...') }, 10000);
        $.ajax({
            url: '<?php echo base_url(get_lang().'/qm/site/'.$m_subdomain.'/qmcore/update-translations');?>',
            type: 'POST',
            data: {translationdetails : `<?= (!empty($dataupdater_details['translation_details']) ? json_encode($dataupdater_details['translation_details']) : '' ); ?>`},
            success:function(data){
                if(data=='1'){

                    dataupdater_system_permissions(next_s_no);
                }else {
                    $('#qmcore_data').removeClass('alert-warning').addClass('alert-danger').html('<i class="fas fa-times mr-2"></i> <?php echo lang('qmcore_msg_add_update_technical_error') ?>');
                }
            }
        });
    }

    function dataupdater_system_permissions(next_s_no)
    {
        $('#qmcore_data').removeClass('alert-light').addClass('alert-warning').html('<img src="<?php echo base_url() ?>assets/admin/global/img/spinner-white.svg" height="30px" class="mr-2"> <?php echo lang('qmcore_du_permissions'); ?>');
        setTimeout( function() { console.log('Wait Time ...') }, 10000);
        $.ajax({
            url: '<?php echo base_url(get_lang().'/qm/site/'.$m_subdomain.'/qmcore/update-system-permissions-data');?>',
            type: 'POST',
            data: {permissions_data : `<?= (!empty($dataupdater_details['permissions_data']) ? json_encode($dataupdater_details['permissions_data']) : '' ); ?>`},
            success:function(data){
                if(data=='1'){
                    $('#qmcore_data').removeClass('alert-warning').addClass('alert-success').html('<i class="fas fa-check mr-2"></i> <?php echo lang('qmcore_du_core_d'); ?>');
                    process_dataupdater_data(next_s_no);
                }else {
                    $('#qmcore_data').removeClass('alert-warning').addClass('alert-danger').html('<i class="fas fa-times mr-2"></i> <?php echo lang('qmcore_msg_add_update_technical_error') ?>');
                }
            }
        });
    }
</script>


<script type="text/javascript">

function dataupdater_translation_data(next_s_no)
{
    $('#translation_data').removeClass('alert-light').addClass('alert-warning').html('<img src="<?php echo base_url() ?>assets/admin/global/img/spinner-white.svg" height="30px" class="mr-2"> <?php echo lang('qmcore_du_lang'); ?>');
    setTimeout( function() { console.log('Wait Time ...') }, 10000);
    $.ajax({
        url: '<?php echo base_url(get_lang().'/qm/site/'.$m_subdomain.'/qmcore/update-lang-translations-data');?>',
        type: 'POST',
        data: {langtranslations_data : `<?= (!empty($dataupdater_details['langtranslations_data']) ? json_encode($dataupdater_details['langtranslations_data']) : '' ); ?>`},
        success:function(data){
            if(data=='1'){
                $('#translation_data').removeClass('alert-warning').addClass('alert-success').html('<i class="fas fa-check mr-2"></i> <?php echo lang('qmcore_du_lang_d'); ?>');
                process_dataupdater_data(next_s_no);
            }else {
                $('#translation_data').removeClass('alert-warning').addClass('alert-danger').html('<i class="fas fa-times mr-2"></i> <?php echo lang('qmcore_msg_add_update_technical_error') ?>');
            }
        }
    });
}

</script>



<script type="text/javascript">

function dataupdater_cms_data(next_s_no)
{
    $('#cms_data').removeClass('alert-light').addClass('alert-warning').html('<img src="<?php echo base_url() ?>assets/admin/global/img/spinner-white.svg" height="30px" class="mr-2"> <?php echo lang('qmcore_du_cms'); ?>');
    setTimeout( function() { console.log('Wait Time ...') }, 10000);
    $.ajax({
        url: '<?php echo base_url(get_lang().'/qm/site/'.$m_subdomain.'/qmcore/update-cms-global-content-types');?>',
        type: 'POST',
        data: {contenttypes_data : `<?= (!empty($dataupdater_details['contenttypes_data']) ? json_encode($dataupdater_details['contenttypes_data']) : '' ); ?>`},
        success:function(data){
            if(data=='1'){
                dataupdater_cms_admin_themes(next_s_no);
            }else {
                $('#cms_data').removeClass('alert-warning').addClass('alert-danger').html('<i class="fas fa-times mr-2"></i> <?php echo lang('qmcore_msg_add_update_technical_error') ?>');
            }
        }
    });
}

function dataupdater_cms_admin_themes(next_s_no)
{
    $('#cms_data').removeClass('alert-light').addClass('alert-warning').html('<img src="<?php echo base_url() ?>assets/admin/global/img/spinner-white.svg" height="30px" class="mr-2"> <?php echo lang('qmcore_du_at'); ?>');
    setTimeout( function() { console.log('Wait Time ...') }, 10000);
    $.ajax({
        url: '<?php echo base_url(get_lang().'/qm/site/'.$m_subdomain.'/qmcore/update-cms-admin-themes');?>',
        type: 'POST',
        data: {adminthemes_data : `<?= (!empty($dataupdater_details['adminthemes_data']) ? json_encode($dataupdater_details['adminthemes_data']) : '' ); ?>`},
        success:function(data){
            if(data=='1'){
                dataupdater_template_sys_data(next_s_no);
            }else {
                $('#cms_data').removeClass('alert-warning').addClass('alert-danger').html('<i class="fas fa-times mr-2"></i> <?php echo lang('qmcore_msg_add_update_technical_error') ?>');
            }
        }
    });
}


function dataupdater_template_sys_data(next_s_no)
{
    $('#cms_data').removeClass('alert-light').addClass('alert-warning').html('<img src="<?php echo base_url() ?>assets/admin/global/img/spinner-white.svg" height="30px" class="mr-2"> <?php echo lang('qmcore_du_cms_ts'); ?>');
    setTimeout( function() { console.log('Wait Time ...') }, 10000);
    $.ajax({
        url: '<?php echo base_url(get_lang().'/qm/site/'.$m_subdomain.'/qmcore/update-cms-template-sys');?>',
        type: 'POST',
        data: {template_sys_data : `<?= (!empty($dataupdater_details['template_sys_details']) ? json_encode($dataupdater_details['template_sys_details']) : '' ); ?>`},
        success:function(data){
            if(data=='1'){
                dataupdater_cms_content_templates(next_s_no);
            }else {
                $('#cms_data').removeClass('alert-warning').addClass('alert-danger').html('<i class="fas fa-times mr-2"></i> <?php echo lang('qmcore_msg_add_update_technical_error') ?>');
            }
        }
    });
}


function dataupdater_cms_content_templates(next_s_no)
{
    $('#cms_data').removeClass('alert-light').addClass('alert-warning').html('<img src="<?php echo base_url() ?>assets/admin/global/img/spinner-white.svg" height="30px" class="mr-2"> <?php echo lang('qmcore_du_cms_bt'); ?>');
    setTimeout( function() { console.log('Wait Time ...') }, 10000);
    $.ajax({
        url: '<?php echo base_url(get_lang().'/qm/site/'.$m_subdomain.'/qmcore/update-cms-content-templates');?>',
        type: 'POST',
        data: {contenttemplatesdetails : `<?= (!empty($dataupdater_details['contenttemplatesdetails']) ? json_encode($dataupdater_details['contenttemplatesdetails']) : '' ); ?>`},
        success:function(data){
            if(data=='1'){
                dataupdater_cms_taxonomy(next_s_no);
            }else {
                $('#cms_data').removeClass('alert-warning').addClass('alert-danger').html('<i class="fas fa-times mr-2"></i> <?php echo lang('qmcore_msg_add_update_technical_error') ?>');
            }
        }
    });
}


function dataupdater_cms_taxonomy(next_s_no)
{
    $('#cms_data').removeClass('alert-light').addClass('alert-warning').html('<img src="<?php echo base_url() ?>assets/admin/global/img/spinner-white.svg" height="30px" class="mr-2"> <?php echo lang('qmcore_du_cms_tax'); ?>');
    setTimeout( function() { console.log('Wait Time ...') }, 10000);
    $.ajax({
        url: '<?php echo base_url(get_lang().'/qm/site/'.$m_subdomain.'/qmcore/update-cms-taxonomy');?>',
        type: 'POST',
        data: {cmstaxonomydetails : `<?= (!empty($dataupdater_details['cmstaxonomydetails']) ? json_encode($dataupdater_details['cmstaxonomydetails']) : '' ); ?>`},
        success:function(data){
            if(data=='1'){
                dataupdater_cms_components(next_s_no);
            }else {
                $('#cms_data').removeClass('alert-warning').addClass('alert-danger').html('<i class="fas fa-times mr-2"></i> <?php echo lang('qmcore_msg_add_update_technical_error') ?>');
            }
        }
    });
}


function dataupdater_cms_components(next_s_no)
{
    $('#cms_data').removeClass('alert-light').addClass('alert-warning').html('<img src="<?php echo base_url() ?>assets/admin/global/img/spinner-white.svg" height="30px" class="mr-2"> <?php echo lang('qmcore_du_cms_comp'); ?>');
    setTimeout( function() { console.log('Wait Time ...') }, 10000);
    $.ajax({
        url: '<?php echo base_url(get_lang().'/qm/site/'.$m_subdomain.'/qmcore/update-cms-components');?>',
        data: {componentsdetails : `<?= (!empty($dataupdater_details['componentsdetails']) ? json_encode($dataupdater_details['componentsdetails']) : '' ); ?>`},
        type: 'POST',
        success:function(data){
            if(data=='1'){
                process_component_setup_data(next_s_no);
            }else {
                $('#cms_data').removeClass('alert-warning').addClass('alert-danger').html('<i class="fas fa-times mr-2"></i> <?php echo lang('qmcore_msg_add_update_technical_error') ?>');
            }
        }
    });
}


function process_component_setup_data(next_s_no)
{   
    $('#cms_data').removeClass('alert-light').addClass('alert-warning').html('<img src="<?php echo base_url() ?>assets/admin/global/img/spinner-white.svg" height="30px" class="mr-2"> <?php echo lang('qmcore_du_cms_comp'); ?>');
    setTimeout( function() { console.log('Wait Time ...') }, 10000);
    $.ajax({
        url: '<?php echo base_url(get_lang().'/qm/site/'.$m_subdomain.'/qmcore/update-cms-component-setup');?>',
        type: 'POST',
        data: {componentsdetails : `<?= (!empty($dataupdater_details['componentsdetails']) ? json_encode($dataupdater_details['componentsdetails']) : '' ); ?>`},
        success:function(data){
            if(data=='1'){
                process_dataupdater_data(next_s_no);
                $('#cms_data').removeClass('alert-warning').addClass('alert-success').html('<i class="fas fa-check mr-2"></i> <?php echo lang('component_du_cms_d'); ?>');
            }else {
                $('#cms_data').removeClass('alert-warning').addClass('alert-danger').html('<i class="fas fa-times mr-2"></i> <?php echo lang('component_msg_add_update_technical_error') ?>');
            }
        }
    });
}
</script>

<script type="text/javascript">
    function dataupdater_qmforms_data(next_s_no)
    {
        $('#qmforms_data').removeClass('alert-light').addClass('alert-warning').html('<img src="<?php echo base_url() ?>assets/admin/global/img/spinner-white.svg" height="30px" class="mr-2"> <?php echo lang('updating_qmforms_form_styles'); ?>');
        setTimeout( function() { console.log('Wait Time ...') }, 10000);
        $.ajax({
            url: '<?php echo base_url(get_lang().'/qm/site/'.$m_subdomain.'/qmcore/update-qmforms-form-styles');?>',
            type: 'POST',
            data: {QmformsFormStyles : `<?= (!empty($dataupdater_details['QmformsFormStyles']) ? json_encode($dataupdater_details['QmformsFormStyles']) : '' ); ?>`},
            success:function(data){
                if(data=='1')
                {
                    $('#qmforms_data').removeClass('alert-warning').addClass('alert-success').html('<i class="fas fa-check mr-2"></i> <?php echo lang('qmforms_updated'); ?>');
                    process_dataupdater_data(next_s_no);
                }
                else 
                {
                    $('#qmforms_data').removeClass('alert-warning').addClass('alert-danger').html('<i class="fas fa-times mr-2"></i> Error! Qmforms Default elements not transferred to Your Account. Please contact support.');
                }
            }
        });
    }
</script>
<?php /*
<script type="text/javascript">
    function dataupdater_crm_data(next_s_no)
    {
        $('#crm_data').removeClass('alert-light').addClass('alert-warning').html('<img src="<?php echo base_url() ?>assets/admin/global/img/spinner-white.svg" height="30px" class="mr-2"> <?php echo lang('updating_crm_system_permissions'); ?>');
        setTimeout( function() { console.log('Wait Time ...') }, 10000);
        $.ajax({
            url: '<?php echo base_url(get_lang().'/qm/site/'.$m_subdomain.'/qmcore/update-crm-system-permissions');?>',
            type: 'POST',
            data: {crmsystempermissionsdetails : `<?= (!empty($dataupdater_details['crmsystempermissionsdetails']) ? json_encode($dataupdater_details['crmsystempermissionsdetails']) : '' ); ?>`},
            success:function(data){
                if(data=='1'){
                    dataupdater_crm_lang_translations(next_s_no);
                }else {
                    $('#crm_data').removeClass('alert-warning').addClass('alert-danger').html('<i class="fas fa-times mr-2"></i> Error! crm not transferred to Your Account. Please contact support.');
                }
            }
        });
    }
    
    function dataupdater_crm_lang_translations(next_s_no)
    {
        $('#crm_data').removeClass('alert-light').addClass('alert-warning').html('<img src="<?php echo base_url() ?>assets/admin/global/img/spinner-white.svg" height="30px" class="mr-2"> <?php echo lang('updating_crm_multilingual_content'); ?>');
        setTimeout( function() { console.log('Wait Time ...') }, 10000);
        $.ajax({
            url: '<?php echo base_url(get_lang().'/qm/site/'.$m_subdomain.'/qmcore/update-crm-lang-translations');?>',
            type: 'POST',
            data: {crmlangtranslationsdetails : `<?= (!empty($dataupdater_details['crmlangtranslationsdetails']) ? json_encode($dataupdater_details['crmlangtranslationsdetails']) : '' ); ?>`},
            success:function(data){
                if(data=='1'){
                    $('#crm_data').removeClass('alert-warning').addClass('alert-success').html('<i class="fas fa-check mr-2"></i> <?php echo lang('crm_updated'); ?>');
                    //dataupdater_web_system_permissions();
                    process_dataupdater_data(next_s_no);
                }else {
                    $('#crm_data').removeClass('alert-warning').addClass('alert-danger').html('<i class="fas fa-times mr-2"></i> Error! Crm Lang Translations not transferred to Your Account. Please contact support.');
                }
            }
        });
    } 

 
    function dataupdater_web_data(next_s_no)
    {
        $('#web_data').removeClass('alert-light').addClass('alert-warning').html('<img src="<?php echo base_url() ?>assets/admin/global/img/spinner-white.svg" height="30px" class="mr-2"> <?php echo lang('updating_web_system_permissions'); ?>');
        setTimeout( function() { console.log('Wait Time ...') }, 10000);
        $.ajax({
            url: '<?php echo base_url(get_lang().'/qm/site/'.$m_subdomain.'/qmcore/update-web-system-permissions');?>',
            type: 'POST',
            data: {websystempermissionsdetails : `<?= (!empty($dataupdater_details['websystempermissionsdetails']) ? json_encode($dataupdater_details['websystempermissionsdetails']) : '' ); ?>`},
            success:function(data){
                if(data=='1'){
                    dataupdater_web_lang_translations(next_s_no);
                }else {
                    $('#web_data').removeClass('alert-warning').addClass('alert-danger').html('<i class="fas fa-times mr-2"></i> Error! web not transferred to Your Account. Please contact support.');
                }
            }
        });
    }
    
    function dataupdater_web_lang_translations(next_s_no)
    {
        $('#web_data').removeClass('alert-light').addClass('alert-warning').html('<img src="<?php echo base_url() ?>assets/admin/global/img/spinner-white.svg" height="30px" class="mr-2"> <?php echo lang('updating_web_multilingual_content'); ?>');
        setTimeout( function() { console.log('Wait Time ...') }, 10000);
        $.ajax({
            url: '<?php echo base_url(get_lang().'/qm/site/'.$m_subdomain.'/qmcore/update-web-lang-translations');?>',
            type: 'POST',
            data: {weblangtranslationsdetails : `<?= (!empty($dataupdater_details['weblangtranslationsdetails']) ? json_encode($dataupdater_details['weblangtranslationsdetails']) : '' ); ?>`},
            success:function(data){
                if(data=='1'){
                    $('#web_data').removeClass('alert-warning').addClass('alert-success').html('<i class="fas fa-check mr-2"></i> <?php echo lang('web_updated'); ?>');
                    process_dataupdater_data(next_s_no);
                    //dataupdater_qmforms_system_permissions(next_s_no);
                }else {
                    $('#web_data').removeClass('alert-warning').addClass('alert-danger').html('<i class="fas fa-times mr-2"></i> Error! Web Lang Translations not transferred to Your Account. Please contact support.');
                }
            }
        });
    }
    

 
    function dataupdater_qmforms_data(next_s_no)
    {
        $('#qmforms_data').removeClass('alert-light').addClass('alert-warning').html('<img src="<?php echo base_url() ?>assets/admin/global/img/spinner-white.svg" height="30px" class="mr-2"> <?php echo lang('updating_qmforms_system_permissions'); ?>');
        setTimeout( function() { console.log('Wait Time ...') }, 10000);
        $.ajax({
            url: '<?php echo base_url(get_lang().'/qm/site/'.$m_subdomain.'/qmcore/update-qmforms-system-permissions');?>',
            type: 'POST',
            data: {qmformssystempermissionsdetails : `<?= (!empty($dataupdater_details['qmformssystempermissionsdetails']) ? json_encode($dataupdater_details['qmformssystempermissionsdetails']) : '' ); ?>`},
            success:function(data){
                if(data=='1'){
                    dataupdater_qmforms_lang_translations(next_s_no);
                }else {
                    $('#qmforms_data').removeClass('alert-warning').addClass('alert-danger').html('<i class="fas fa-times mr-2"></i> Error! qmforms not transferred to Your Account. Please contact support.');
                }
            }
        });
    }

    function dataupdater_qmforms_lang_translations(next_s_no)
    {
        $('#qmforms_data').removeClass('alert-light').addClass('alert-warning').html('<img src="<?php echo base_url() ?>assets/admin/global/img/spinner-white.svg" height="30px" class="mr-2"> <?php echo lang('updating_qmforms_multilingual_content'); ?>');
        setTimeout( function() { console.log('Wait Time ...') }, 10000);
        $.ajax({
            url: '<?php echo base_url(get_lang().'/qm/site/'.$m_subdomain.'/qmcore/update-qmforms-lang-translations');?>',
            type: 'POST',
            data: {qmformslangtranslationsdetails : `<?= (!empty($dataupdater_details['qmformslangtranslationsdetails']) ? json_encode($dataupdater_details['qmformslangtranslationsdetails']) : '' ); ?>`},
            success:function(data){
                if(data=='1'){
                
                    dataupdater_qmforms_form_styles(next_s_no);
                }else {
                    $('#qmforms_data').removeClass('alert-warning').addClass('alert-danger').html('<i class="fas fa-times mr-2"></i> Error! Qmforms Lang Translations not transferred to Your Account. Please contact support.');
                }
            }
        });
    }


    function dataupdater_qmforms_form_styles(next_s_no)
    {
        $('#qmforms_data').removeClass('alert-light').addClass('alert-warning').html('<img src="<?php echo base_url() ?>assets/admin/global/img/spinner-white.svg" height="30px" class="mr-2"> <?php echo lang('updating_qmforms_form_styles'); ?>');
        setTimeout( function() { console.log('Wait Time ...') }, 10000);
        $.ajax({
            url: '<?php echo base_url(get_lang().'/qm/site/'.$m_subdomain.'/qmcore/update-qmforms-form-styles');?>',
            type: 'POST',
            data: {QmformsFormStyles : `<?= (!empty($dataupdater_details['QmformsFormStyles']) ? json_encode($dataupdater_details['QmformsFormStyles']) : '' ); ?>`},
            success:function(data){
                if(data=='1'){
                    $('#qmforms_data').removeClass('alert-warning').addClass('alert-success').html('<i class="fas fa-check mr-2"></i> <?php echo lang('qmforms_updated'); ?>');
                    process_dataupdater_data(next_s_no);
                    //dataupdater_analytics_system_permissions();
                }else {
                    $('#qmforms_data').removeClass('alert-warning').addClass('alert-danger').html('<i class="fas fa-times mr-2"></i> Error! Qmforms Default elements not transferred to Your Account. Please contact support.');
                }
            }
        });
    }
     


    function dataupdater_analytics_data(next_s_no)
    {
        $('#analytics_data').removeClass('alert-light').addClass('alert-warning').html('<img src="<?php echo base_url() ?>assets/admin/global/img/spinner-white.svg" height="30px" class="mr-2"> <?php echo lang('updating_analytics_system_permissions'); ?>');
        setTimeout( function() { console.log('Wait Time ...') }, 10000);
        $.ajax({
            url: '<?php echo base_url(get_lang().'/qm/site/'.$m_subdomain.'/qmcore/update-analytics-system-permissions');?>',
            type: 'POST',
            data: {AnalyticSystemPermissions : `<?= (!empty($dataupdater_details['AnalyticSystemPermissions']) ? json_encode($dataupdater_details['AnalyticSystemPermissions']) : '' ); ?>`},
            success:function(data){
                if(data=='1'){
                    dataupdater_analytics_lang_translations(next_s_no);
                }else {
                    $('#analytics_data').removeClass('alert-warning').addClass('alert-danger').html('<i class="fas fa-times mr-2"></i> Error! analytics not transferred to Your Account. Please contact support.');
                }
            }
        });
    }

    function dataupdater_analytics_lang_translations(next_s_no)
    {
        $('#analytics_data').removeClass('alert-light').addClass('alert-warning').html('<img src="<?php echo base_url() ?>assets/admin/global/img/spinner-white.svg" height="30px" class="mr-2"> <?php echo lang('updating_analytics_multilingual_content'); ?>');
        setTimeout( function() { console.log('Wait Time ...') }, 10000);
        $.ajax({
            url: '<?php echo base_url(get_lang().'/qm/site/'.$m_subdomain.'/qmcore/update-analytics-lang-translations');?>',
            type: 'POST',
            data: {analyticslangtranslations : `<?= (!empty($dataupdater_details['analyticslangtranslations']) ? json_encode($dataupdater_details['analyticslangtranslations']) : '' ); ?>`},
            success:function(data){
                if(data=='1'){
                    $('#analytics_data').removeClass('alert-warning').addClass('alert-success').html('<i class="fas fa-check mr-2"></i> <?php echo lang('analytics_updated'); ?>');
                    
                    process_dataupdater_data(next_s_no);
                }else {
                    $('#analytics_data').removeClass('alert-warning').addClass('alert-danger').html('<i class="fas fa-times mr-2"></i> Error! analytics Lang Translations not transferred to Your Account. Please contact support.');
                }
            }
        });
    }



function dataupdater_caching_data(next_s_no)
    {
        $('#caching_data').removeClass('alert-light').addClass('alert-warning').html('<img src="<?php echo base_url() ?>assets/admin/global/img/spinner-white.svg" height="30px" class="mr-2"> <?php echo lang('updating_caching_system_permissions'); ?>');
        setTimeout( function() { console.log('Wait Time ...') }, 10000);
        $.ajax({
            url: '<?php echo base_url(get_lang().'/qm/site/'.$m_subdomain.'/qmcore/update-caching-system-permissions');?>',
            type: 'POST',
            data: {CachingSystemPermissions : `<?= (!empty($dataupdater_details['CachingSystemPermissions']) ? json_encode($dataupdater_details['CachingSystemPermissions']) : '' ); ?>`},
            success:function(data){
                if(data=='1'){
                    dataupdater_caching_lang_translations(next_s_no);
                }else {
                    $('#caching_data').removeClass('alert-warning').addClass('alert-danger').html('<i class="fas fa-times mr-2"></i> Error! caching not transferred to Your Account. Please contact support.');
                }
            }
        });
    }


    function dataupdater_caching_lang_translations(next_s_no)
    {
        $('#caching_data').removeClass('alert-light').addClass('alert-warning').html('<img src="<?php echo base_url() ?>assets/admin/global/img/spinner-white.svg" height="30px" class="mr-2"> <?php echo lang('updating_caching_multilingual_content'); ?>');
        setTimeout( function() { console.log('Wait Time ...') }, 10000);
        $.ajax({
            url: '<?php echo base_url(get_lang().'/qm/site/'.$m_subdomain.'/qmcore/update_caching_lang_translations');?>',
            type: 'POST',
            data: {CachingLangTranslations : `<?= (!empty($dataupdater_details['CachingLangTranslations']) ? json_encode($dataupdater_details['CachingLangTranslations']) : '' ); ?>`},
            success:function(data){
                if(data=='1'){
                    $('#caching_data').removeClass('alert-warning').addClass('alert-success').html('<i class="fas fa-check mr-2"></i> <?php echo lang('caching_updated'); ?>');
                    process_dataupdater_data(next_s_no);
                    //dataupdater_notification_system_permissions(next_s_no);
                }else {
                    $('#caching_data').removeClass('alert-warning').addClass('alert-danger').html('<i class="fas fa-times mr-2"></i> Error! caching Lang Translations not transferred to Your Account. Please contact support.');
                }
            }
        });
    }
    


function dataupdater_notification_data(next_s_no)
    {
        $('#notification_data').removeClass('alert-light').addClass('alert-warning').html('<img src="<?php echo base_url() ?>assets/admin/global/img/spinner-white.svg" height="30px" class="mr-2"> <?php echo lang('updating_notification_system_permissions'); ?>');
        setTimeout( function() { console.log('Wait Time ...') }, 10000);
        $.ajax({
            url: '<?php echo base_url(get_lang().'/qm/site/'.$m_subdomain.'/qmcore/update_notification_system_permissions');?>',
            type: 'POST',
            data: {notificationsystempermissions : `<?= (!empty($dataupdater_details['notificationsystempermissions']) ? json_encode($dataupdater_details['notificationsystempermissions']) : '' ); ?>`},
            success:function(data){
                if(data=='1'){
                    dataupdater_notification_notification_events(next_s_no);
                }else {
                    $('#notification_data').removeClass('alert-warning').addClass('alert-danger').html('<i class="fas fa-times mr-2"></i> Error! notification not transferred to Your Account. Please contact support.');
                }
            }
        });
    }



    function dataupdater_notification_notification_events(next_s_no)
    {
        $('#notification_data').removeClass('alert-light').addClass('alert-warning').html('<img src="<?php echo base_url() ?>assets/admin/global/img/spinner-white.svg" height="30px" class="mr-2"> <?php echo lang('updating_notification_notification_events'); ?>');
        setTimeout( function() { console.log('Wait Time ...') }, 10000);
        $.ajax({
            url: '<?php echo base_url(get_lang().'/qm/site/'.$m_subdomain.'/qmcore/update_notification_notification_events');?>',
            type: 'POST',
            data: {NotificationEvents : `<?= (!empty($dataupdater_details['NotificationEvents']) ? json_encode($dataupdater_details['NotificationEvents']) : '' ); ?>`},
            success:function(data){
                if(data=='1'){
                    dataupdater_notification_notifications(next_s_no);
                }else {
                    $('#notification_data').removeClass('alert-warning').addClass('alert-danger').html('<i class="fas fa-times mr-2"></i> Error! notification not transferred to Your Account. Please contact support.');
                }
            }
        });
    }

    function dataupdater_notification_notifications(next_s_no)
    {
        $('#notification_data').removeClass('alert-light').addClass('alert-warning').html('<img src="<?php echo base_url() ?>assets/admin/global/img/spinner-white.svg" height="30px" class="mr-2"> <?php echo lang('updating_notification_notifications'); ?>');
        setTimeout( function() { console.log('Wait Time ...') }, 10000);
        $.ajax({
            url: '<?php echo base_url(get_lang().'/qm/site/'.$m_subdomain.'/qmcore/update_notification_notifications');?>',
            type: 'POST',
            data: {SiteNotifications : `<?= (!empty($dataupdater_details['SiteNotifications']) ? json_encode($dataupdater_details['SiteNotifications']) : '' ); ?>`},
            success:function(data){
                if(data=='1'){
                    dataupdater_notification_lang_translations(next_s_no);
                }else {
                    $('#notification_data').removeClass('alert-warning').addClass('alert-danger').html('<i class="fas fa-times mr-2"></i> Error! notification not transferred to Your Account. Please contact support.');
                }
            }
        });
    }


    function dataupdater_notification_lang_translations(next_s_no)
    {
        $('#notification_data').removeClass('alert-light').addClass('alert-warning').html('<img src="<?php echo base_url() ?>assets/admin/global/img/spinner-white.svg" height="30px" class="mr-2"> <?php echo lang('updating_notification_multilingual_content'); ?>');
        setTimeout( function() { console.log('Wait Time ...') }, 10000);
        $.ajax({
            url: '<?php echo base_url(get_lang().'/qm/site/'.$m_subdomain.'/qmcore/update_notification_lang_translations');?>',
            type: 'POST',
            data: {NotificationLangTranslations : `<?= (!empty($dataupdater_details['NotificationLangTranslations']) ? json_encode($dataupdater_details['NotificationLangTranslations']) : '' ); ?>`},
            success:function(data){
                if(data=='1'){
                    process_dataupdater_data(next_s_no);
                    $('#notification_data').removeClass('alert-warning').addClass('alert-success').html('<i class="fas fa-check mr-2"></i> <?php echo lang('notification_updated'); ?>');
                }else {
                    $('#notification_data').removeClass('alert-warning').addClass('alert-danger').html('<i class="fas fa-times mr-2"></i> Error! notification Lang Translations not transferred to Your Account. Please contact support.');
                }
            }
        });
    }
    
</script>
 */ ?>
