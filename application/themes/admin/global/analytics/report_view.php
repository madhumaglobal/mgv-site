<!-- Main Content -->
<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-xs-12 col-sm-12 col-md-9 col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h4> 
                                <?= lang('report_view_title'); ?>
                            </h4>
                        </div>

                        <div class="card-body p-2">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="#"><?= lang('qmcore_home_title');  ?></a></li>
                                    <li class="breadcrumb-item active"><?= lang('qmcore_report_title'); ?></li>
                                </ol>
                            </nav>
                            <div class="col-12 col-md-12 col-lg-12">
                                <form method="get" action="<?php echo site_url('qm/site/'.$m_subdomain.'/analytics'); ?>">
                                    <div class="row">  
                                        <div class="col-4 col-md-4 col-lg-4"> 
                                            <div class="form-group">
                                                <label><?php echo lang('report_filter_modules'); ?></label>
                                                <select class="form-control" name="module"> 
                                                    <option value=""><?php echo lang('qmcore_dropdown_choose_text') ?></option> 
                                                    <?php 
                                                    if (!empty($module_list)) 
                                                    {      
                                                    foreach ($module_list as $module) 
                                                    {
                                                    ?>
                                                    <option value="<?php echo (!empty($module->module_key) ? $module->module_key : '' ); ?>" <?=  (!empty($find_module) && ($module->module_key == $find_module) ? 'selected' : '') ?>><?php echo lang((!empty($module->module) ? $module->module : '' )) ?></option> 
                                                    <?php 
                                                    }
                                                    }
                                                ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-4 col-md-4 col-lg-4"> 
                                            <div class="form-group">
                                                <label><?php echo lang('report_filter_report_type'); ?></label>
                                                <select class="form-control" name="report_type" id="report_type"> 
                                                    <option value="ALL"><?php echo lang('all') ?></option> 
                                                    <option value="ADMIN" <?=  (!empty($find_module) && ('ADMIN' == $find_report_type) ? 'selected' : '') ?>><?php echo lang('admin') ?></option> 
                                                    <option value="MEMBERS" <?=  (!empty($find_report_type) && ('MEMBERS' == $find_report_type) ? 'selected' : '') ?>><?php echo lang('members') ?></option> 
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-12 col-lg-12 "> 
                                        <label class="d-block">Table Fields</label>
                                            <div class="form-group row">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" id="defaultCheck1">
                                                    <label class="form-check-label" for="defaultCheck1">
                                                    Checkbox 1
                                                    </label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" id="defaultCheck3">
                                                    <label class="form-check-label" for="defaultCheck3">
                                                    Checkbox 2
                                                    </label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-4 col-md-4 col-lg-4"> 
                                            <div class="form-group">
                                                <label><?php echo lang('report_filter_graph_type'); ?></label>
                                                <select class="form-control" name="graph_type"> 
                                                    <option value=""><?php echo lang('qmcore_dropdown_choose_text') ?></option> 
                                                    <option value="LINE_CHART" <?=  (!empty($find_graph_type) && ('LINE_CHART' == $find_graph_type) ? 'selected' : '') ?>><?php echo lang('line_chart') ?></option> 
                                                    <option value="BAR_CHART" <?=  (!empty($find_graph_type) && ('BAR_CHART' == $find_graph_type) ? 'selected' : '') ?>><?php echo lang('bar_chart') ?></option> 
                                                    <option value="NO_GRAPH" <?=  (!empty($find_graph_type) && ('NO_GRAPH' == $find_graph_type) ? 'selected' : '') ?>><?php echo lang('no_graph') ?></option> 
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-4 col-md-4 col-lg-4"> 
                                            <div class="form-group">
                                                <label><?php echo lang('report_filter_time_frame'); ?></label>
                                                <select class="form-control" name="time_frame"  id="time_frame"> 
                                                    <option value=""><?php echo lang('qmcore_dropdown_choose_text') ?></option> 
                                                    <option value="HOURLY"  <?=  (!empty($find_time_frame) && ('HOURLY' == $find_time_frame) ? 'selected' : '') ?>><?php echo lang('hourly') ?></option> 
                                                    <option value="DAILY"   <?=  (!empty($find_time_frame) && ('DAILY' == $find_time_frame) ? 'selected' : '') ?>><?php echo lang('daily') ?></option> 
                                                    <option value="WEEKLY"  <?=  (!empty($find_time_frame) && ('WEEKLY' == $find_time_frame) ? 'selected' : '') ?>><?php echo lang('weekly') ?></option> 
                                                    <option value="MONTHLY" <?=  (!empty($find_time_frame) && ('MONTHLY' == $find_time_frame) ? 'selected' : '') ?>><?php echo lang('monthly') ?></option> 
                                                    <option value="YEARLY"  <?=  (!empty($find_time_frame) && ('YEARLY' == $find_time_frame) ? 'selected' : '') ?>><?php echo lang('yearly') ?></option> 
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-4 col-md-4 col-lg-4" id="report_other_filter_1"></div>      
                                        <div class="col-4 col-md-4 col-lg-4" id="report_other_filter_2"></div>      
                                     

                                        <div class="col-12 col-md-12 col-lg-12 text-right"> 
                                            <div class="form-group">
                                            <button class="btn btn-primary"><?php echo lang('users_filter_submit_btn') ?></button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                <?php
                                if(!empty($module_reports))
                                {   
                                    echo $this->load->view(ADMIN_THEME_PREFIX.$active_theme.'/analytics/'.strtolower($find_graph_type).'_view',$module_reports);
                                ?>   
                                <?php 
                                } 
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
    
<script>

<?php  if(!empty($find_time_frame)){
  
    ?>
    $( document ).ready(function() {

        var time_frame = '<?= $find_time_frame ?>';
        if(time_frame == 'HOURLY'){
            $('#report_other_filter_1').html('<div class="form-group"><label><?php echo lang('report_filter_date'); ?></label><input type="text" id="date" name="date" value="<?= (!empty($find_report_all_data['date']) ? $find_report_all_data['date'] : '' ); ?>" class="form-control datepicker" required=""></div>');
            $('#report_other_filter_2').html('');
            $(".datepicker").daterangepicker({
                locale: { format: "YYYY-MM-DD" },
                singleDatePicker: true
            });
        }else if(time_frame == 'DAILY'){

            $('#report_other_filter_1').html('<div class="form-group"><label><?php echo lang('report_filter_year'); ?></label><select class="form-control" name="year"><option value=""><?php echo lang('qmcore_dropdown_choose_text') ?></option><option value="2024" <?= (!empty($find_report_all_data['year']) && ($find_report_all_data['year'] == '2024') ? 'selected' : '' ); ?>><?php echo lang('2024') ?></option><option value="2023" <?= (!empty($find_report_all_data['year']) && ($find_report_all_data['year'] == '2023') ? 'selected' : '' ); ?>><?php echo lang('2023') ?></option><option value="2022" <?= (!empty($find_report_all_data['year']) && ($find_report_all_data['year'] == '2022') ? 'selected' : '' ); ?>><?php echo lang('2022') ?></option><option value="2021" <?= (!empty($find_report_all_data['year']) && ($find_report_all_data['year'] == '2021') ? 'selected' : '' ); ?>><?php echo lang('2021') ?></option></select></div>');
            $('#report_other_filter_2').html('<div class="form-group"><label><?php echo lang('report_filter_month'); ?></label><select class="form-control" name="month"><option value=""><?php echo lang('qmcore_dropdown_choose_text') ?></option><option value="1"  <?= (!empty($find_report_all_data['month']) && ($find_report_all_data['month'] == '1') ? 'selected' : '' ); ?>><?php echo lang('January') ?></option><option value="2" <?= (!empty($find_report_all_data['month']) && ($find_report_all_data['month'] == '2') ? 'selected' : '' ); ?>><?php echo lang('February') ?></option><option value="3" <?= (!empty($find_report_all_data['month']) && ($find_report_all_data['month'] == '3') ? 'selected' : '' ); ?>><?php echo lang('March') ?></option><option value="4" <?= (!empty($find_report_all_data['month']) && ($find_report_all_data['month'] == '4') ? 'selected' : '' ); ?>><?php echo lang('April') ?></option><option value="5" <?= (!empty($find_report_all_data['month']) && ($find_report_all_data['month'] == '5') ? 'selected' : '' ); ?>><?php echo lang('May') ?></option><option value="6" <?= (!empty($find_report_all_data['month']) && ($find_report_all_data['month'] == '6') ? 'selected' : '' ); ?>><?php echo lang('June') ?></option><option value="7" <?= (!empty($find_report_all_data['month']) && ($find_report_all_data['month'] == '7') ? 'selected' : '' ); ?>><?php echo lang('July') ?></option><option value="8" <?= (!empty($find_report_all_data['month']) && ($find_report_all_data['month'] == '8') ? 'selected' : '' ); ?>><?php echo lang('August') ?></option><option value="9" <?= (!empty($find_report_all_data['month']) && ($find_report_all_data['month'] == '9') ? 'selected' : '' ); ?>><?php echo lang('September') ?></option><option value="10" <?= (!empty($find_report_all_data['month']) && ($find_report_all_data['month'] == '10') ? 'selected' : '' ); ?>><?php echo lang('October') ?></option><option value="11" <?= (!empty($find_report_all_data['month']) && ($find_report_all_data['month'] == '11') ? 'selected' : '' ); ?>><?php echo lang('November') ?></option><option value="12" <?= (!empty($find_report_all_data['month']) && ($find_report_all_data['month'] == '12') ? 'selected' : '' ); ?>><?php echo lang('December') ?></option></select></div>');


        }else if(time_frame == 'WEEKLY'){

            $('#report_other_filter_1').html('<div class="form-group"><label><?php echo lang('report_filter_year'); ?></label><select class="form-control" name="year"><option value=""><?php echo lang('qmcore_dropdown_choose_text') ?></option><option value="2024" <?= (!empty($find_report_all_data['year']) && ($find_report_all_data['year'] == '2024') ? 'selected' : '' ); ?>><?php echo lang('2024') ?></option><option value="2023" <?= (!empty($find_report_all_data['year']) && ($find_report_all_data['year'] == '2023') ? 'selected' : '' ); ?>><?php echo lang('2023') ?></option><option value="2022" <?= (!empty($find_report_all_data['year']) && ($find_report_all_data['year'] == '2022') ? 'selected' : '' ); ?>><?php echo lang('2022') ?></option><option value="2021" <?= (!empty($find_report_all_data['year']) && ($find_report_all_data['year'] == '2021') ? 'selected' : '' ); ?>><?php echo lang('2021') ?></option></select></div>');
            $('#report_other_filter_2').html('');

        }else if(time_frame == 'MONTHLY'){

            $('#report_other_filter_1').html('<div class="form-group"><label><?php echo lang('report_filter_year'); ?></label><select class="form-control" name="year"><option value=""><?php echo lang('qmcore_dropdown_choose_text') ?></option><option value="2024" <?= (!empty($find_report_all_data['year']) && ($find_report_all_data['year'] == '2024') ? 'selected' : '' ); ?>><?php echo lang('2024') ?></option><option value="2023" <?= (!empty($find_report_all_data['year']) && ($find_report_all_data['year'] == '2023') ? 'selected' : '' ); ?>><?php echo lang('2023') ?></option><option value="2022" <?= (!empty($find_report_all_data['year']) && ($find_report_all_data['year'] == '2022') ? 'selected' : '' ); ?>><?php echo lang('2022') ?></option><option value="2021" <?= (!empty($find_report_all_data['year']) && ($find_report_all_data['year'] == '2021') ? 'selected' : '' ); ?>><?php echo lang('2021') ?></option></select></div>');
            $('#report_other_filter_2').html('');

        }else if(time_frame == 'YEARLY'){

            $('#report_other_filter_1').html('<div class="form-group"><label><?php echo lang('report_filter_from_year'); ?></label><select class="form-control" name="from_year"><option value=""><?php echo lang('qmcore_dropdown_choose_text') ?></option><option value="2024" <?= (!empty($find_report_all_data['from_year']) && ($find_report_all_data['from_year'] == '2024') ? 'selected' : '' ); ?>><?php echo lang('2024') ?></option><option value="2023" <?= (!empty($find_report_all_data['from_year']) && ($find_report_all_data['from_year'] == '2023') ? 'selected' : '' ); ?>><?php echo lang('2023') ?></option><option value="2022" <?= (!empty($find_report_all_data['from_year']) && ($find_report_all_data['from_year'] == '2022') ? 'selected' : '' ); ?>><?php echo lang('2022') ?></option><option value="2021" <?= (!empty($find_report_all_data['from_year']) && ($find_report_all_data['from_year'] == '2021') ? 'selected' : '' ); ?>><?php echo lang('2021') ?></option></select></div>');
            $('#report_other_filter_2').html('<div class="form-group"><label><?php echo lang('report_filter_to_year'); ?></label><select class="form-control" name="to_year"><option value=""><?php echo lang('qmcore_dropdown_choose_text') ?></option><option value="2024" <?= (!empty($find_report_all_data['to_year']) && ($find_report_all_data['to_year'] == '2024') ? 'selected' : '' ); ?>><?php echo lang('2024') ?></option><option value="2023" <?= (!empty($find_report_all_data['to_year']) && ($find_report_all_data['to_year'] == '2023') ? 'selected' : '' ); ?>><?php echo lang('2023') ?></option><option value="2022" <?= (!empty($find_report_all_data['to_year']) && ($find_report_all_data['to_year'] == '2022') ? 'selected' : '' ); ?>><?php echo lang('2022') ?></option><option value="2021" <?= (!empty($find_report_all_data['to_year']) && ($find_report_all_data['to_year'] == '2021') ? 'selected' : '' ); ?>><?php echo lang('2021') ?></option></select></div>');
        }

    });
<?php } ?>

  $(document).on('change', '#time_frame', function(){
    var time_frame = $(this).val();
    if(time_frame == 'HOURLY'){
        $('#report_other_filter_1').html('<div class="form-group"><label><?php echo lang('report_filter_date'); ?></label><input type="text" id="date" name="date" value="<?= (!empty($find_report_all_data['date']) ? $find_report_all_data['date'] : '' ); ?>" class="form-control datepicker" required=""></div>');
        $('#report_other_filter_2').html('');
        $(".datepicker").daterangepicker({
            locale: { format: "YYYY-MM-DD" },
            singleDatePicker: true
        });
    }else if(time_frame == 'DAILY'){

        $('#report_other_filter_1').html('<div class="form-group"><label><?php echo lang('report_filter_year'); ?></label><select class="form-control" name="year"><option value=""><?php echo lang('qmcore_dropdown_choose_text') ?></option><option value="2024" <?= (!empty($find_report_all_data['year']) && ($find_report_all_data['year'] == '2024') ? 'selected' : '' ); ?>><?php echo lang('2024') ?></option><option value="2023" <?= (!empty($find_report_all_data['year']) && ($find_report_all_data['year'] == '2023') ? 'selected' : '' ); ?>><?php echo lang('2023') ?></option><option value="2022" <?= (!empty($find_report_all_data['year']) && ($find_report_all_data['year'] == '2022') ? 'selected' : '' ); ?>><?php echo lang('2022') ?></option><option value="2021" <?= (!empty($find_report_all_data['year']) && ($find_report_all_data['year'] == '2021') ? 'selected' : '' ); ?>><?php echo lang('2021') ?></option></select></div>');
        $('#report_other_filter_2').html('<div class="form-group"><label><?php echo lang('report_filter_month'); ?></label><select class="form-control" name="month"><option value=""><?php echo lang('qmcore_dropdown_choose_text') ?></option><option value="1"  <?= (!empty($find_report_all_data['month']) && ($find_report_all_data['month'] == '1') ? 'selected' : '' ); ?>><?php echo lang('January') ?></option><option value="2" <?= (!empty($find_report_all_data['month']) && ($find_report_all_data['month'] == '2') ? 'selected' : '' ); ?>><?php echo lang('February') ?></option><option value="3" <?= (!empty($find_report_all_data['month']) && ($find_report_all_data['month'] == '3') ? 'selected' : '' ); ?>><?php echo lang('March') ?></option><option value="4" <?= (!empty($find_report_all_data['month']) && ($find_report_all_data['month'] == '4') ? 'selected' : '' ); ?>><?php echo lang('April') ?></option><option value="5" <?= (!empty($find_report_all_data['month']) && ($find_report_all_data['month'] == '5') ? 'selected' : '' ); ?>><?php echo lang('May') ?></option><option value="6" <?= (!empty($find_report_all_data['month']) && ($find_report_all_data['month'] == '6') ? 'selected' : '' ); ?>><?php echo lang('June') ?></option><option value="7" <?= (!empty($find_report_all_data['month']) && ($find_report_all_data['month'] == '7') ? 'selected' : '' ); ?>><?php echo lang('July') ?></option><option value="8" <?= (!empty($find_report_all_data['month']) && ($find_report_all_data['month'] == '8') ? 'selected' : '' ); ?>><?php echo lang('August') ?></option><option value="9" <?= (!empty($find_report_all_data['month']) && ($find_report_all_data['month'] == '9') ? 'selected' : '' ); ?>><?php echo lang('September') ?></option><option value="10" <?= (!empty($find_report_all_data['month']) && ($find_report_all_data['month'] == '10') ? 'selected' : '' ); ?>><?php echo lang('October') ?></option><option value="11" <?= (!empty($find_report_all_data['month']) && ($find_report_all_data['month'] == '11') ? 'selected' : '' ); ?>><?php echo lang('November') ?></option><option value="12" <?= (!empty($find_report_all_data['month']) && ($find_report_all_data['month'] == '12') ? 'selected' : '' ); ?>><?php echo lang('December') ?></option></select></div>');


    }else if(time_frame == 'WEEKLY'){

        $('#report_other_filter_1').html('<div class="form-group"><label><?php echo lang('report_filter_year'); ?></label><select class="form-control" name="year"><option value=""><?php echo lang('qmcore_dropdown_choose_text') ?></option><option value="2024" <?= (!empty($find_report_all_data['year']) && ($find_report_all_data['year'] == '2024') ? 'selected' : '' ); ?>><?php echo lang('2024') ?></option><option value="2023" <?= (!empty($find_report_all_data['year']) && ($find_report_all_data['year'] == '2023') ? 'selected' : '' ); ?>><?php echo lang('2023') ?></option><option value="2022" <?= (!empty($find_report_all_data['year']) && ($find_report_all_data['year'] == '2022') ? 'selected' : '' ); ?>><?php echo lang('2022') ?></option><option value="2021" <?= (!empty($find_report_all_data['year']) && ($find_report_all_data['year'] == '2021') ? 'selected' : '' ); ?>><?php echo lang('2021') ?></option></select></div>');
        $('#report_other_filter_2').html('');

    }else if(time_frame == 'MONTHLY'){

        $('#report_other_filter_1').html('<div class="form-group"><label><?php echo lang('report_filter_year'); ?></label><select class="form-control" name="year"><option value=""><?php echo lang('qmcore_dropdown_choose_text') ?></option><option value="2024" <?= (!empty($find_report_all_data['year']) && ($find_report_all_data['year'] == '2024') ? 'selected' : '' ); ?>><?php echo lang('2024') ?></option><option value="2023" <?= (!empty($find_report_all_data['year']) && ($find_report_all_data['year'] == '2023') ? 'selected' : '' ); ?>><?php echo lang('2023') ?></option><option value="2022" <?= (!empty($find_report_all_data['year']) && ($find_report_all_data['year'] == '2022') ? 'selected' : '' ); ?>><?php echo lang('2022') ?></option><option value="2021" <?= (!empty($find_report_all_data['year']) && ($find_report_all_data['year'] == '2021') ? 'selected' : '' ); ?>><?php echo lang('2021') ?></option></select></div>');
        $('#report_other_filter_2').html('');

    }else if(time_frame == 'YEARLY'){

        $('#report_other_filter_1').html('<div class="form-group"><label><?php echo lang('report_filter_from_year'); ?></label><select class="form-control" name="from_year"><option value=""><?php echo lang('qmcore_dropdown_choose_text') ?></option><option value="2024" <?= (!empty($find_report_all_data['from_year']) && ($find_report_all_data['from_year'] == '2024') ? 'selected' : '' ); ?>><?php echo lang('2024') ?></option><option value="2023" <?= (!empty($find_report_all_data['from_year']) && ($find_report_all_data['from_year'] == '2023') ? 'selected' : '' ); ?>><?php echo lang('2023') ?></option><option value="2022" <?= (!empty($find_report_all_data['from_year']) && ($find_report_all_data['from_year'] == '2022') ? 'selected' : '' ); ?>><?php echo lang('2022') ?></option><option value="2021" <?= (!empty($find_report_all_data['from_year']) && ($find_report_all_data['from_year'] == '2021') ? 'selected' : '' ); ?>><?php echo lang('2021') ?></option></select></div>');
        $('#report_other_filter_2').html('<div class="form-group"><label><?php echo lang('report_filter_to_year'); ?></label><select class="form-control" name="to_year"><option value=""><?php echo lang('qmcore_dropdown_choose_text') ?></option><option value="2024" <?= (!empty($find_report_all_data['to_year']) && ($find_report_all_data['to_year'] == '2024') ? 'selected' : '' ); ?>><?php echo lang('2024') ?></option><option value="2023" <?= (!empty($find_report_all_data['to_year']) && ($find_report_all_data['to_year'] == '2023') ? 'selected' : '' ); ?>><?php echo lang('2023') ?></option><option value="2022" <?= (!empty($find_report_all_data['to_year']) && ($find_report_all_data['to_year'] == '2022') ? 'selected' : '' ); ?>><?php echo lang('2022') ?></option><option value="2021" <?= (!empty($find_report_all_data['to_year']) && ($find_report_all_data['to_year'] == '2021') ? 'selected' : '' ); ?>><?php echo lang('2021') ?></option></select></div>');
    }

});    
</script>
