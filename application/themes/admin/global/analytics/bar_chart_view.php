<!-- Main Content -->
<div class="row">
    <div class="col-12 col-md-12 col-lg-12">
        <div class="card">
            <div class="card-header">
            <h4>Bar Chart</h4>
            </div>
            <div class="card-body">
                <canvas id="myChart2"></canvas>
            </div>
           
        </div>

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
</div>  

<script type="text/javascript">
$( document ).ready(function() {
    var ctx = document.getElementById("myChart2").getContext('2d');
    var myChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: [ <?php
                foreach ($report_graph_data[0] as $index_data => $report_graph) {

                    echo ',"'.$index_data.'"';
                }
            ?>],
            datasets: [{
                label: '<?= (!empty($report_type) ? $report_type : '') ?>',
                data: [<?php
                foreach ($report_graph_data[0] as $index_data => $report_graph) {

                    echo ','.$report_graph;
                }
            ?>],
                borderWidth: 2,
                backgroundColor: '#6777ef',
                borderColor: '#6777ef',
                borderWidth: 2.5,
                pointBackgroundColor: '#ffffff',
                pointRadius: 4
            }]
        },
        options: {
            legend: {
                display: false
            },
            scales: {
                yAxes: [{
                    gridLines: {
                        drawBorder: true,
                        color: '#f2f2f2',
                    },
                    ticks: {
                        beginAtZero: true,
                        display: true,
                        stepSize: 2,
                        fontColor: "#9aa0ac", // Font Color
                    }
                }],
                xAxes: [{
                    ticks: {
                        display: true,
                    },
                    gridLines: {
                        display: false
                    }
                }]
            },
        }
    });
});
</script>