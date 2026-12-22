     <!-- Main Content -->
     <div class="main-content">
        <section class="section">
          <div class="section-body">
            <div class="row">
              <div class="col-xs-12 col-sm-12 col-md-9 col-lg-12">
                <div class="card">
                  <div class="card-header">
                    <h4> 
                      <?php  
                      echo lang('qmcore_dashboard_error_monitor');
                      ?>
                    </h4>
                  </div>

                  <div class="card-body p-2">

                    <nav aria-label="breadcrumb">
                      <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/dashboard'); ?>"><?php  echo lang('qmcore_home_title');  ?></a></li>
                        <li class="breadcrumb-item"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/dashboard'); ?>"><?=  lang(get_module_title('QMCORE')); ?></a></li>
                        <li class="breadcrumb-item active"><?php 
                            echo lang('qmcore_dashboard_error_monitor'); 
                            ?> 
                        </li>
                      </ol>
                    </nav>

                    <div class="col-12 col-md-12 col-lg-12">
                        <form method="post" action="<?php echo site_url('qm/site/'.$m_subdomain.'/error-url-logs'); ?>">
                            <div class="row">  
                                <div class="col-4 col-md-4 col-lg-4"> 
                                    <div class="form-group">
                                        <label><?php echo lang('qmcore_filter_from_date') ?></label>
                                        <input type="text"  name="from_date" value="<?php echo (isset($search_value['from_date']) ? $search_value['from_date'] : '' ); ?>" class="form-control datepicker">
                                    </div>
                                </div>
                                <div class="col-4 col-md-4 col-lg-4"> 
                                    <div class="form-group">
                                        <label><?php echo lang('qmcore_filter_to_date') ?></label>
                                        <input type="text"  name="to_date" value="<?php echo (isset($search_value['to_date']) ? $search_value['to_date'] : '' ); ?>" class="form-control datepicker">
                                    </div>
                                </div>
                                <div class="col-4 col-md-4 col-lg-4"> 
                                    <div class="form-group">
                                    <button class="btn btn-primary" style="margin-top:11%;" name="submit"><?php echo lang('qmcore_submit_btn') ?></button>
                                    </div>
                                </div>
                            </div>
                      </form>
                    </div>

                    <table class="table table-bordered">
                      <thead>
                        <tr>
                          <th><?php echo lang('qmforms_field_error_page_link') ?></th>
                          <th><?php  echo lang('qmforms_field_error_page_time') ?></th>
                        </tr>
                      </thead>
                      <tbody>
                      <?php
                      if (!empty($error_monitors_data)) {
                        $x=1 + $pagenum;  
                        foreach ($error_monitors_data as $error_monitor_data) 
                        {
                        ?>
                        <tr>
                            <td><?= (!empty($error_monitor_data->page_url) ?  '<a target="_blank" href="'.base_url((!empty($error_monitor_data->lang_code) ? $error_monitor_data->lang_code.'/' : '' ).$error_monitor_data->page_url.$url_suffix).'">'.base_url((!empty($error_monitor_data->lang_code) ? $error_monitor_data->lang_code.'/' : '' ).$error_monitor_data->page_url.$url_suffix).'</a>'  : '' ) ?> </td>
                            <td><?= (!empty($error_monitor_data->date_time) ? $error_monitor_data->date_time : '' ) ?> </td>                   
                        </tr>
                    <?php $x++; 
                        } 
                    } 
                    ?>
                      </tbody>
                    </table>
                  </div>
                  <div class="card-footer text-right">
                    <nav class="d-inline-block">
                      <ul class="pagination mb-0">
                        <?php echo $links; ?>
                      </ul>
                    </nav>
                  </div>
              </div>
            </div>
          </div>
        </section>
      </div>
