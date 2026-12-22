<!--start - media library modal -->
<div class="modal-dialog modal-lg"style="width: 1500px;" >
      <div class="modal-content">
        <div class="modal-header">
        <h4><?php echo lang('qmcore_todo_edit_task_popup_title') ?> - <?php echo $edit_data->task; ?></h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>

        <div class="modal-body col-lg-12 col-md-12 col-sm-12 col-xs-12 col-12">
       
                <form id="update_to_do_details" class="needs-validation" novalidate="">
                    <div class="form-group">
                        <label><?php echo lang('qmcore_todo_field_title') ?></label>
                        <textarea type="text" class="form-control" name="task"><?php echo (!empty($edit_data->task) ? $edit_data->task : '' ); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label><?php echo lang('qmcore_todo_field_comment') ?></label>
                        <textarea type="text" class="form-control" name="comment"><?php echo  (!empty($edit_data->comment) ? $edit_data->comment : '' ); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label><?php echo lang('qmcore_todo_field_date') ?></label>
                        <input type="date" class="form-control" value="<?php echo (!empty($edit_data->created_at) ? $edit_data->created_at : '' ); ?>" name="date">
                    </div>

                    <div class="text-center">
                        <?php  $url = site_url('analytics/admin/update_to_do_details/'.$m_subdomain.'/'.$edit_data->id); ?>
                        <button type="button" onclick="add_update_image_details('update_to_do_details','<?php echo $url  ?>')" class="btn btn-primary qm_submit_btn"><?php echo lang('qmcore_submit_btn') ?></button>
                    </div>
                </form>
         
        </div>
      </div>
    </div>
<!--end - media library Modal -->

