      <!-- Main Content -->
      <div class="main-content">
        <section class="section">
          <div class="section-body">
    
          <div class="row">
          <div class="col-12 col-md-12 col-lg-12">
            <div class="row clearfix">
              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-12">
                <div class="card">
                  <div class="card-header">
                    <h4><?php echo lang('cms_images_list_title'); ?>
                      <?php 
                    $is_allow = is_action_allow('p_add_update_images','CMS');
                    if(!empty($is_allow) && $is_allow == 1)
                    { ?>
                      <a href="javascript:void(0)" data-toggle="modal" data-target=".image_library_add" class="page-title-action"><?php echo lang('qmcore_add_new'); ?></a>
                      <?php 
                    } ?> 
                    <a href="<?php echo site_url('qm/site/'.$m_subdomain.'/cms/gallery'); ?>" class="page-title-action"><?php echo lang('cms_gallery_list_title') ?></a>
                  </h4>
                  </div>
                  <div class="card-body">

                    <nav aria-label="breadcrumb">
                      <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= site_url('qm/site/'.$m_subdomain.'/dashboard'); ?>"><?php echo lang('qmcore_home_title'); ?></a></li>
                        <li class="breadcrumb-item"><a href="<?= site_url('qm/site/'.$m_subdomain.'/dashboard'); ?>"><?=  lang(get_module_title('cms')); ?></a></li>
                        <li class="breadcrumb-item active" aria-current="page"><?= lang('nav_site_content_images'); ?></li>
                      </ol>
                    </nav>

                    <div class="list-unstyled row clearfix" id="aniimated-thumbnials">
                      <?php if (!empty($images_data)) { 
                            foreach ($images_data as $key => $image) { ?>
                              <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                <a href="javascript:void(0)"  data-toggle="modal"  data-target=".image_view<?php echo $image->id ; ?>">
                                  <img src="<?= getImageUrlByImageId($image->id,$site_folder); ?>" class="img-responsive thumbnail" loading="lazy" decoding="async">
                                </a>
                              </div>
                            <?php } ?>
                          <?php } ?>
                    </div>

                    <?php if (!empty($links)) {?>
                      <div class="text-right mt-4">
                        <!-- <div class="col-lg-12 card">
                        <div class="card-body text-right"> -->
                            <nav class="d-inline-block  text-right mt-4">
                              <ul class="pagination mb-0">
                                <?php echo $links; ?>
                              </ul>
                            </nav>
                          <!-- </div>
                        </div> -->
                      </div> 
                      <?php } ?>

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
                          <?php  $url = site_url('qm/site/'.$m_subdomain.'/cms/image/edit/'.$image->id); ?>
                          <button type="button" onclick="add_update_image_details('edit_form_image<?php echo $image->id ; ?>','<?php echo $url  ?>')"  class="btn btn-primary mr-1 qm_submit_btn" ><?php echo lang('qmcore_update'); ?></button>

                          <?php  $url_delete = site_url('qm/site/'.$m_subdomain.'/cms/image/delete/'.$image->id); ?>
                          <button class="btn btn-secondary qm_submit_btn" onclick="delete_details('<?php echo $url_delete ; ?>')" type="button"><?php echo lang('qmcore_delete_action'); ?></button>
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
