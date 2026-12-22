<!-- Main Content -->
<div class="row">
    <div class="col-12 col-md-12 col-lg-12">

    <table class="table table-bordered">
        <thead>
            <tr>
                <th><?php echo lang('users_field_user') ?></th>
                <th><?php  echo lang('users_field_user_type') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php 
            if (!empty($report_table_data)) 
            {
                foreach ($report_table_data as $key => $report_table) 
                {
                    ?>
                    <tr>
                        <td class="pt-2 pb-2">
                            <div class="list-group">
                                <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1"><?php echo (!empty($report_table->first_name) ? $report_table->first_name : '').' '.(!empty($report_table->last_name) ? $report_table->last_name : ''); ?> <?php echo (!empty($report_table->user_number) ? '- '.$report_table->user_number : '')?></h6>
                                
                                </div>
                                <p class="mb-1">
                                <?php echo (!empty($report_table->email_id) ? '<i class="fas fa-at"></i> '.$report_table->email_id.'<br/>' : '') ?>
                                <?php echo (!empty($report_table->mobile_number) ? '<i class="fas fa-phone-volume"></i> '.$report_table->mobile_number.'<br/>' : ''); ?>
                                <strong><?php echo (!empty($report_table->company_name) ? $report_table->company_name : ''); ?></strong>
                                </p>
                            </div>  
                        </td>
                        <td class="pt-2 pb-2">
                            <?php echo lang((!empty($report_table->user_type) ? $report_table->user_type : '' )); ?>
                        </td>
                    </tr>
                    <?php 
                }
            } ?>
        </tbody>
    </table>


    </div>
</div>  
