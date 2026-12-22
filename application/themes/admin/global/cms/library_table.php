<!-- Main Content -->
<div class="main-content">
  <section class="section">
    <div class="section-body">
      <div class="row">
        <div class="col-12 col-md-12 col-lg-12">
          <div class="card">
            <div class="card-header">
              <h4><?php echo lang('cms_images_list_title'); ?>
              <?php $is_allow = is_action_allow('p_add_update_images','CMS');
              if(!empty($is_allow) && $is_allow == 1){ ?>
                <a href="javascript:void(0)" data-toggle="modal" data-target=".image_library_add" class="page-title-action"><?php echo lang('qmcore_add_new'); ?></a>
              <?php } ?>
              <a href="<?php echo site_url('qm/site/'.$m_subdomain.'/cms/gallery'); ?>" class="page-title-action"><?php echo lang('cms_gallery_list_title') ?></a>
              </h4>
            </div>
            <div class="card-body p-2">
              <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="<?= site_url('qm/site/'.$m_subdomain.'/dashboard'); ?>"><?php echo lang('qmcore_home_title'); ?></a></li>
                  <li class="breadcrumb-item"><a href="<?= site_url('qm/site/'.$m_subdomain.'/dashboard'); ?>"><?=  lang(get_module_title('cms')); ?></a></li>
                  <li class="breadcrumb-item active" aria-current="page"><?= lang('nav_site_content_images'); ?></li>
                </ol>
              </nav>

              <?php
                $author_map = array();
                $author_rows = $this->db->select('id, first_name, last_name, display_name, username')->get('users')->result();
                if (!empty($author_rows)) {
                  foreach ($author_rows as $author_row) {
                    $author_map[$author_row->id] = $author_row;
                  }
                }
              ?>

              <div class="tablenav top">
                <div class="alignleft actions">
                  <a data-toggle="tooltip" data-placement="top" title="" data-original-title="<?= lang('cms_img_add_to_gallery') ?>" href="javascript:void(0)" onclick="addToGalleryModel()" class="button add_to_gallery_btn hide"><?php echo lang('cms_img_add_to_gallery') ?></a>
                </div>
                <form method="post" action="<?php echo site_url('qm/site/'.$m_subdomain.'/cms/images'); ?>" class="search-box">
                  <input type="search" name="search_value" value="<?php echo htmlspecialchars($search_value); ?>" placeholder="<?php echo lang('qmcore_search') ?>">
                  <button class="button" type="submit"><?php echo lang('qmcore_search'); ?></button>
                </form>
              </div>

              <table class="table table-bordered wp-list-table widefat striped media-table">
                <thead>
                  <tr>
                    <th class="check-column"><input type="checkbox" id="cb-select-all-images" onclick="toggleImageChecks(this)"></th>
                    <th class="column-title"><?php echo lang('cms_images_field_title') ?></th>
                    <th class="column-author"><?php echo lang('cms_list_author'); ?></th>
                    <th class="column-date"><?php echo lang('cms_list_date'); ?></th>
                  </tr>
                </thead>
                <tbody>
                <?php if (!empty($images_data)) {
                    foreach ($images_data as $image) {
                      $image_url = getImageUrlByImageId($image->id,$site_folder);
                      $author_name = '';
                      if (!empty($image->created_by) && !empty($author_map[$image->created_by])) {
                        $author = $author_map[$image->created_by];
                        $author_name = trim((!empty($author->first_name) ? $author->first_name : '').' '.(!empty($author->last_name) ? $author->last_name : ''));
                        if ($author_name === '' && !empty($author->display_name)) {
                          $author_name = $author->display_name;
                        }
                        if ($author_name === '' && !empty($author->username)) {
                          $author_name = $author->username;
                        }
                      }
                      $date_stamp = !empty($image->created_at) ? strtotime($image->created_at) : FALSE;
                    ?>
                      <tr>
                        <td class="check-column">
                          <input class="images_id" type="checkbox" onclick="AddToGallery();" name="images_id[]" id="checkbox-<?= $image->id  ?>" value="<?= $image->id  ?>">
                        </td>
                        <td class="column-title">
                          <div class="media-file">
                            <a href="javascript:void(0)" data-toggle="modal" data-target=".image_view<?php echo $image->id ; ?>">
                              <img src="<?= $image_url; ?>" alt="" class="media-icon" width="60" height="60" loading="lazy" decoding="async">
                            </a>
                            <div class="media-file-body">
                              <strong>
                                <a class="row-title" href="javascript:void(0)" data-toggle="modal" data-target=".image_view<?php echo $image->id ; ?>"><?php echo (!empty($image->title) ? htmlspecialchars($image->title) : '');?></a>
                              </strong>
                              <?php if (!empty($image->caption)) { ?>
                                <p class="description"><?php echo htmlspecialchars($image->caption); ?></p>
                              <?php } ?>
                              <div class="table-links row-actions">
                                <?php
                                $is_allow = is_action_allow('p_add_update_images','CMS');
                                if(!empty($is_allow) && $is_allow == 1) { ?>
                                  <span class="edit"><a href="javascript:void(0)" data-toggle="modal" data-target=".image_view<?php echo $image->id ; ?>"><?php echo lang('qmcore_edit_action'); ?></a></span>
                                  <span> | </span>
                                <?php } ?>
                                <span class="copy"><a href="javascript:void(0)" onclick="ImageURLcopyToClipboard('<?= $image_url ?>')"><?php echo lang('qmcore_copy_action'); ?></a></span>
                                <span class="view"> | <a href="<?= $image_url; ?>" target="_blank"><?php echo lang('qmcore_view_action'); ?></a></span>
                                <?php
                                 $is_allow = is_action_allow('p_delete_images','CMS');
                                 if(!empty($is_allow) && $is_allow == 1) {
                                 $url_delete = site_url('qm/site/'.$m_subdomain.'/cms/image/delete/'.$image->id); ?>
                                <span class="trash"> | <a href="javascript:void(0)" onclick="delete_details('<?php echo $url_delete ; ?>')" class="text-danger"><?php echo lang('qmcore_delete_action'); ?></a></span>
                                <?php } ?>
                              </div>
                            </div>
                          </div>
                        </td>
                        <td class="column-author"><?php echo htmlspecialchars($author_name); ?></td>
                        <td class="column-date">
                          <?php if (!empty($date_stamp)) { ?>
                            <?php echo date('Y/m/d', $date_stamp); ?><br>at <?php echo date('g:i a', $date_stamp); ?>
                          <?php } ?>
                        </td>
                      </tr>
                    <?php }
                  } else { ?>
                    <tr class="no-items">
                      <td class="colspanchange" colspan="4"><?php echo lang('cms_list_no_items'); ?></td>
                    </tr>
                  <?php } ?>
                </tbody>
              </table>
              <div class="tablenav bottom">
                <div class="tablenav-pages">
                  <?php echo $links; ?>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

      <?php if (!empty($images_data)) { 
        foreach ($images_data as $key => $image) {?>
        <!--start - Images modal -->
          <div class="modal fade image_view<?php echo $image->id ; ?>" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel<?php echo $image->id ; ?>"
            aria-hidden="true" >
            <div class="modal-dialog modal-lg"style="width: 1500px;" >
              <div class="modal-content">
                <div class="modal-header">
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body" >
                  <div class="row">
                    <div class="col-12 col-md-6 col-lg-6">
                     
                          <a href="<?= getImageUrlByImageId($image->id,$site_folder); ?>" data-sub-html="Demo Description">
                            <img class="img-responsive thumbnail" src="<?= getImageUrlByImageId($image->id,$site_folder); ?>" style="width: 300px; vertical-align: middle; align-items: center; text-align: center; margin: auto;"  alt="<?= (!empty($image->title) ? $image->title : '' ); ?>">
                          </a>
                    
                    </div>
                    <div class="col-12 col-md-6 col-lg-6">
                      <form id="edit_form_image<?php echo $image->id ; ?>" class="needs-validation" type="post">
                        <div class="form-group">
                          <label><?php echo lang('cms_images_field_title'); ?></label>
                          <input type="text" name="title" value="<?php echo (isset($image->title) ? $image->title : '');?>" class="form-control">
                        </div>
                        <div class="form-group">
                          <label><?php echo lang('cms_images_field_desc'); ?></label>
                          <textarea class="form-control" name="description"><?php echo (isset($image->description) ? $image->description : '');?></textarea>
                        </div>
                        <div class="form-group">
                          <label><?php echo lang('cms_images_field_caption'); ?></label>
                          <textarea class="form-control" name="caption" ><?php echo (isset($image->caption) ? $image->caption : '');?></textarea>
                        </div>
                        <div class="text-right">

                          <?php  
                           $is_allow = is_action_allow('p_add_update_images','CMS');
                           if(!empty($is_allow) && $is_allow == 1)
                           {
                            $url = site_url('qm/site/'.$m_subdomain.'/cms/image/edit/'.$image->id); 
                          ?>
                            <button type="button" onclick="add_update_image_details('edit_form_image<?php echo $image->id ; ?>','<?php echo $url  ?>')"  class="btn btn-primary mr-1 qm_submit_btn" ><?php echo lang('qmcore_update'); ?></button>
                          <?php 
                          }
                          $is_allow = is_action_allow('p_delete_images','CMS');
                          if(!empty($is_allow) && $is_allow == 1)
                          {
                          $url_delete = site_url('qm/site/'.$m_subdomain.'/cms/image/delete/'.$image->id); ?>
                          <button class="btn btn-secondary qm_submit_btn" onclick="delete_details('<?php echo $url_delete ; ?>')" type="button"><?php echo lang('qmcore_delete_action'); ?></button>
                          <?php 
                          }
                          ?>
                        </div>
                      </form>
                    </div>
                    
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!--end - Images Modal -->
        <?php }
      } ?>
    
      

      <!--start - Add Images modal -->
      <div class="modal fade image_library_add" tabindex="-1" role="dialog" aria-labelledby=""
        aria-hidden="true" >
        <div class="modal-dialog modal-lg" style="width: 1500px;">
          <div class="modal-content">
            <div class="modal-header">
              <h6><?php echo lang('cms_images_add_title'); ?></h6>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
                
                <div class="add_external_image_1">
                  <div style="text-align: center;">
                    <a  href="<?php echo site_url('qm/site/'.$m_subdomain.'/cms/image/add-new'); ?>" class="btn btn-icon icon-left btn-primary"><i class="fas fa-cloud-upload-alt"></i> <?php echo lang('cms_image_upload_new'); ?></a>
                    <a href="javascript:void(0)" onclick="add_external_image();" class="btn btn-icon icon-nameon-left btn-secondary ml-2"><i class="fas fa-link"></i> <?php echo lang('cms_image_link_external'); ?></a>
                  </div>
                  
                  <div id="external_image_field" class="col-12 col-md-12 col-lg-12 mt-3">
                    <div class="form-group">
                      <label><?php echo lang('cms_image_field_external_url'); ?></label>
                      <input type="text" name="cms_external_image_url" id="cms_external_image_url" class="form-control">
                    </div>
                    <div class="text-right">
                      <button type="button" onclick="external_image_next();" class="btn btn-primary mr-1"><?php echo lang('qmcore_sites_field_next_btn'); ?></button>
                    </div>
                  </div>
                  
                </div>

                <div class="row add_external_image_2">
                  <div class="col-12 col-md-6 col-lg-6">
                    <img class="img-responsive thumbnail" id="cms_external_image" src="" style="width: 300px; vertical-align: middle; align-items: center; text-align: center; margin: auto;"  alt="">
                  </div>
                  <div class="col-12 col-md-6 col-lg-6">
                    <form id="add_form_external_image" class="needs-validation" type="post">
                      <div class="form-group">
                        <label><?php echo lang('cms_images_field_title'); ?></label>
                        <input type="hidden" id="external_image_url" name="upload_path" class="form-control">
                        <input type="text" id="external_image_title" name="title" class="form-control">
                      </div>
                      <div class="form-group">
                        <label><?php echo lang('cms_images_field_desc'); ?></label>
                        <textarea class="form-control" id="external_image_description" name="description"></textarea>
                      </div>
                      <div class="form-group">
                        <label><?php echo lang('cms_images_field_caption'); ?></label>
                        <textarea class="form-control" id="external_image_caption" name="caption" ></textarea>
                      </div>
                      <div class="text-right">
                        <?php  $url = site_url('qm/site/'.$m_subdomain.'/cms/image/add_external_image'); ?>
                        <button type="button" onclick="add_update_image_details('add_form_external_image','<?php echo $url  ?>')"  class="btn btn-primary mr-1 qm_submit_btn" ><?php echo lang('qmcore_update'); ?></button>
                      </div>
                    </form>
                  </div>

                </div>
            </div>
          </div>
        </div>
      </div>

<script type="text/javascript">
  $("#external_image_field").hide();
  $(".add_external_image_2").hide();

  function add_external_image()
  {
    $("#external_image_field").show();
  }

  function external_image_next()
  {
    var cms_external_image_url = $("#cms_external_image_url").val();
    var tarr = cms_external_image_url.split('/');
    var file_name = tarr[tarr.length-1];

    $("#cms_external_image").attr("src",cms_external_image_url);
    $("#external_image_url").val(cms_external_image_url);
    $("#external_image_title").val(file_name);
    $("#external_image_description").val(file_name);
    $("#external_image_caption").val(file_name);
    $(".add_external_image_1").hide();
    $(".add_external_image_2").show();

  }
</script>
<script>
    function ImageURLcopyToClipboard(ContentURL) {
      var $temp = $("<input>");
      $("body").append($temp);
      $temp.val(ContentURL).select();
      document.execCommand("copy");
      $temp.remove();
      success_message('<?= lang('qmcore_link_copied') ?>', '<?= get_alert_message_type(); ?>');
    }

    function toggleImageChecks(source) {
      var boxes = document.querySelectorAll("input[name='images_id[]']");
      for (var i = 0; i < boxes.length; i++) {
        boxes[i].checked = source.checked;
      }
      AddToGallery();
    }
</script>

<script type="text/javascript">
  function AddToGallery(){
      if($("input[name='images_id[]']:checked").length > 0)
      {
          $(".add_to_gallery_btn").removeClass('hide').show();
      }
      else
      {
          $(".add_to_gallery_btn").addClass('hide').hide();
      }
  }

  function addToGalleryModel() 
  {

    var image_id = [];
    $("input[name='images_id[]']:checked").each(function() {
      image_id.push($(this).val());
    });
      $.ajax({
          url: "<?= site_url('qm/site/'.$m_subdomain.'/cms/gallery/add-to-gallery-model'); ?>",
          type: 'POST',
          data: {image_id : image_id},
          success: function(result) {
              $('.show--media-library-model').modal('show');
              $('.show--media-library-model').html('');
              $('.show--media-library-model').html(result);
          }
      });
  }
</script>
