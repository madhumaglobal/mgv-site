<form id="add_company_document" class="needs-validation">
  <div class="card-header">
    <h4><?php echo lang('add_document'); ?></h4>
  </div>
  <div class="card-body">
    <div class="row">
      <div class="form-group col-md-6 col-12">
        <label><?php echo lang('document_name'); ?> <span class="text-danger">*</span></label>
        <input type="text" class="form-control" name="title" placeholder ="Title">
      </div>
      <div class="form-group col-md-6 col-12">
        <label><?php echo lang('document'); ?></label>
        <input type="file" name="document" class="form-control">
      </div>
    </div>
  </div>
  <div class="card-footer text-right">
    <?php  $url = base_url(get_lang().'/qm/company/add-document/'.$id); ?>
    <button type="button" onclick="add_update_image_details('add_company_document','<?php echo $url  ?>')"  class="btn btn-primary qm_submit_btn">Save</button>
  </div>
</form>


  <?php  if(!empty($document_details)) {?>
  <div class="card-body">
    <table class="table">
      <thead>
        <tr>
          <th scope="col" width="50%"><?php echo lang('document_name'); ?></th>
          <th scope="col"><?php echo lang('document'); ?></th>
        </tr>
      </thead>
      <tbody>
         <?php foreach ($document_details as $document_detail){  ?>
        <tr>
          <td>
            <?php echo (isset($document_detail->title) ? $document_detail->title : '' ); ?>
          </td>

          <td>
            <a target="_blank" href="<?php echo base_url().(isset($document_detail->document) ? $document_detail->document : 'assets/admin/global/img/no-image.jpg') ; ?>"><?php echo lang('view_document'); ?></a>
          </td>
          
        </tr>
       <?php } ?> 
      </tbody>
    </table>
  </div>
   <?php } ?> 

