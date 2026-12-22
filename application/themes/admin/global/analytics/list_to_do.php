     <!-- Main Content -->
     <div class="main-content">
        <section class="section">
          <div class="section-body">

            <div class="row">
              <div class="col-12">
                <div class="card">
                  <div class="card-header">
                    <h4><?php echo lang('qmcore_todo_list_title') ?>
                    
                     <a href="javascript:void(0)" data-original-title="<?php echo lang('qmcore_todo_add_task_popup_title'); ?>"  data-toggle="modal" data-target="#ToDoListModal"  class="btn-primary btn-sm btn-icon">
                        <i class="fa fa-plus"></i>
                    </a>

                    </h4>
                    <div class="card-header-form">
                     <form method="post" action="<?php echo site_url('admin/to-do-list'); ?>">
                        <div class="input-group">
                          <input type="date" name="search_value" value="<?php echo (!empty($search_value) ? $search_value : '' ); ?>" class="form-control" placeholder="<?php echo lang('qmcore_search') ?>">
                          <div class="input-group-btn">
                            <button class="btn btn-primary"><i class="fas fa-search"></i></button>
                          </div>
                        </div>
                      </form>
                    </div>
                  </div>
                  <div class="card-body p-2">
                    <nav aria-label="breadcrumb">
                      <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo site_url('qm/sites'); ?>"><?php echo lang('qmcore_home_title'); ?></a></li>
                        <li class="breadcrumb-item active"aria-current="page"><?php echo lang('qmcore_todo_list_title') ?></li>
                      </ol>
                    </nav>
                    <div class="table-responsive">
                    
                        <table class="table table-striped table-bordered">
                            <tbody><tr>
                                <th class="text-center">#</th>
                                <th><?php echo lang('qmcore_todo_field_title') ?></th>
                                <th><?php echo lang('qmcore_todo_field_comment') ?></th>
                                <th><?php echo lang('qmcore_todo_field_date') ?></th>
                                <th><?php echo lang('qmcore_action') ?></th>
                            </tr>
                            <?php if (!empty($todos_data)) { 
                                $x=1; foreach ($todos_data as $todo_data) {

                                ?>

                            <tr>
                                <td class="text-center">
                                  <div class="pretty p-icon p-smooth">
                                    <input type="checkbox" data-checkboxes="mygroup" class="custom-control-input" onclick="change_to_do_status('<?php echo $todo_data->id; ?>');" <?php echo (!empty($todo_data->status) ? 'checked' : ''); ?> id="checkbox-<?php echo $todo_data->id; ?>">
                                    <div class="state p-primary">
                                        <i class="icon fa fa-check"></i>
                                        <label></label>
                                    </div>
                                  </div>
                                </td>
                                <td class="del-class-1-<?php echo $todo_data->id; ?>"><?php echo (!empty($todo_data->status) ? '<s>' : '').(!empty($todo_data->task) ? $todo_data->task : '').(!empty($todo_data->status) ? '</s>' : ''); ?></td>
                                <td class="del-class-2-<?php echo $todo_data->id; ?>"><?php echo (!empty($todo_data->status) ? '<s>' : '').(!empty($todo_data->comment) ? $todo_data->comment : '').(!empty($todo_data->status) ? '</s>' : ''); ?></td>
                                <td class="del-class-3-<?php echo $todo_data->id; ?>"><?php echo (!empty($todo_data->status) ? '<s>' : '').(!empty($todo_data->created_at) ? $todo_data->created_at : '').(!empty($todo_data->status) ? '</s>' : ''); ?></td>
                               
                                <td class="del-class-4-<?php echo $todo_data->id; ?>">
                                  <?php if (empty($todo_data->status)) { ?>
                                    <a href="javascript:void(0)"  data-toggle="tooltip" data-placement="top" onclick="viewListToDoEditdetailsModel('<?php echo (isset($todo_data->id) ? $todo_data->id  : ''); ?>');"  data-original-title="<?php echo lang('qmcore_todo_edit_task_popup_title'); ?>"  class="btn btn-icon btn-primary btn-sm del-class-4-<?php echo $todo_data->id; ?>"><i class="far fa-edit"></i></a>
                                  <?php } ?>
                                </td>
                            </tr>
                            <?php  $x++;  } 
                            }?>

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
            </div>


          </div>
        </section>
      </div>


    <!-- Modal with form -->
    <div class="modal fade" id="ToDoListModal" tabindex="-1" role="dialog" aria-labelledby="formModal"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
            <h5 class="modal-title" id="formModal"><?php echo lang('qmcore_todo_add_task_popup_title'); ?></h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>
            <div class="modal-body">
            <form id="add_form_todo" class="needs-validation" novalidate="">
                <div class="form-group">
                    <input type="hidden" name="current_url" value="<?php echo $_SERVER['REQUEST_URI'];    ; ?>">
                    <label><?php echo lang('qmcore_todo_field_title') ?></label>
                    <textarea type="text" class="form-control" name="task"></textarea>
                </div>

                <div class="form-group">
                    <label><?php echo lang('qmcore_todo_field_comment') ?></label>
                    <textarea type="text" class="form-control" name="<?php echo lang('qmcore_todo_field_comment') ?>"></textarea>
                </div>

                <div class="form-group">
                    <label><?php echo lang('qmcore_todo_field_date') ?></label>
                    <input type="date" class="form-control" name="date">
                </div>
                <?php  $url = site_url('qm/to-do/add'); ?>
                <div class="text-center">
                <button type="button" onclick="add_update_image_details('add_form_todo','<?php echo $url  ?>')"  class="btn btn-primary m-t-15 waves-effect qm_submit_btn"><?php echo lang('qmcore_add_btn') ?></button>
              </div>
            </form>
            </div>
        </div>
        </div>
    </div>

<script>
    function change_to_do_status(id)
    {
 
        if($('#checkbox-'+id).prop('checked')) {
            status = '1';
        }else{
            status ='0';
        }
        $.ajax({
            url: "<?php echo base_url(); ?>analytics/admin/update_to_do_status/"+id,
            type: 'POST',
            data: {'status':status},
            success: function(result) {
              if(result != '1'){
                var content_1 = $('.del-class-1-'+id).text();
                var del_class_1 = 'del-class-1-'+id;
                var del_replace_1 = '<td class="'+del_class_1+'">'+content_1+'</td>';
                $('.'+del_class_1).replaceWith(del_replace_1)

                var content_2 = $('.del-class-2-'+id).text();
                var del_class_2 = 'del-class-2-'+id;
                var del_replace_2 = '<td class="'+del_class_2+'">'+content_2+'</td>';
                $('.'+del_class_2).replaceWith(del_replace_2)

                var content_3 = $('.del-class-3-'+id).text();
                var del_class_3 = 'del-class-3-'+id;
                var del_replace_3 = '<td class="'+del_class_3+'">'+content_3+'</td>';
                $('.'+del_class_3).replaceWith(del_replace_3)
                $('.del-class-4-'+id).show();
              
              }else{
                $('.del-class-1-'+id).wrapInner('<s></s>');
                $('.del-class-2-'+id).wrapInner('<s></s>');
                $('.del-class-3-'+id).wrapInner('<s></s>');
                $('.del-class-4-'+id).hide();
              }
                    
            }
        });
    }



    function viewListToDoEditdetailsModel(to_do_id) {
      /* List To Do Model */
      $.ajax({
          url: "<?php echo base_url(); ?>analytics/admin/to_do_list_details_model/<?= $m_subdomain ?>/"+to_do_id,
          success: function(result) {
              $('.show--media-library-model').modal('show');
              $('.show--media-library-model').html('');
              $('.show--media-library-model').html(result);
              
              $(".summernote-simple").summernote({
                dialogsInBody: true,
                minHeight: 250,
                toolbar: [
                  ["style", ["bold", "italic", "underline", "clear"]],
                  ["font", ["strikethrough"]],
                  ["para", ["paragraph"]]
                ]
              });
          }
      });
    }
    
</script>
