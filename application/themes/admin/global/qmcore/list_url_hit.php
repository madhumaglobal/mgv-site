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
                       $is_allow_coloum = is_action_allow_array(array('p_delete_404_error_url','p_add_redirect_url'));
                      echo lang('qmcore_dashboard_error_monitor_url_hits');
                      ?>
                    </h4>
                  </div>

                  <div class="card-body p-2">

                    <nav aria-label="breadcrumb">
                      <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/dashboard'); ?>"><?php  echo lang('qmcore_home_title');  ?></a></li>
                        <li class="breadcrumb-item"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/dashboard'); ?>"><?=  lang(get_module_title('QMCORE')); ?></a></li>
                        <li class="breadcrumb-item active"><?php 
                            echo lang('qmcore_dashboard_error_monitor_url_hits'); 
                            ?> 
                        </li>
                      </ol>
                    </nav>

                    <div class="col-12 col-md-12 col-lg-12">
                        <form method="post" action="<?php echo site_url('qm/site/'.$m_subdomain.'/error-url-hits'); ?>">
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
                          <th><?php echo lang('cms_rm_field_source_url') ?></th>
                          <?php 
                          if (!empty($is_allow_coloum)) 
                          {
                          ?>
                          <th><?php echo lang('qmcore_action') ?></th>
                          <?php 
                          } 
                          ?>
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
                            <td><a target="_blank" href="<?= (!empty($error_monitor_data->page_url) ? base_url().(!empty($error_monitor_data->lang_code) ? $error_monitor_data->lang_code.'/' : '' ).$error_monitor_data->page_url.$url_suffix  : '' ) ?>"><?= (!empty($error_monitor_data->page_url) ? base_url().(!empty($error_monitor_data->lang_code) ? $error_monitor_data->lang_code.'/' : '' ).$error_monitor_data->page_url.$url_suffix  : '' ) ?> </td>
                            <?php 
                            if (!empty($is_allow_coloum)) 
                            {
                            ?>
                            
                            <td>

                            <?php 
                              $is_allow = is_action_allow('p_add_redirect_url');
                              if(!empty($is_allow) && $is_allow == 1)
                              {
                            ?>
                              <a href="javascript:void(0)"  data-toggle="tooltip" data-placement="top" title="" onclick="redirectURLdetailsModel('<?php echo (isset($error_monitor_data->id) ? $error_monitor_data->id  : ''); ?>','<?php echo (isset($error_monitor_data->page_url) ? $error_monitor_data->page_url  : ''); ?>','<?php echo  $m_subdomain; ?>');" class="btn-primary btn-sm"><?php echo lang('cms_rm_add_new_url') ?></a> 
                            <?php 
                              }
                              $is_allow = is_action_allow('p_delete_404_error_url');
                              if(!empty($is_allow) && $is_allow == 1)
                              {
                                $url = site_url('qm/site/'.$m_subdomain.'/error-url-delete/'.$error_monitor_data->id);
                              ?>
                              <button type="button" data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo lang('qmcore_delete_action'); ?>" onclick="delete_details('<?php echo $url ; ?>')" class="btn btn-danger btn-sm qm_submit_btn btn-icon"><i class="fas fa-trash-alt"></i></button>
                              <?php 
                              }
                              ?>
                            </td>  
                            <?php 
                              }
                            ?>                  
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
  <div class="modal fade bd-example-modal-lg" id="redirectURLDetailsModel" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"
aria-hidden="true"> 
    <div class="modal-dialog modal-lg"></div>
</div>
<script>
  function redirectURLdetailsModel(id,page_url,m_subdomain) 
  {
        $.ajax({
            url: "<?php echo base_url(); ?>qmcore/error_monitor/redirect_url_details_model/"+id+'/'+m_subdomain,
            type: 'POST',
            data: {page_url : page_url,lang_code : '<?= (!empty($error_monitor_data->lang_code) ? $error_monitor_data->lang_code : '' ) ?>'},
            success: function(result) {
                    $('#redirectURLDetailsModel').modal('show');
                    $('#redirectURLDetailsModel').html('');
                    $('#redirectURLDetailsModel').html(result);
            }
        });
  }

  
</script>
