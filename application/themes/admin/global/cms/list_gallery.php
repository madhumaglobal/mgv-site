     <!-- Main Content -->
     <div class="main-content">
        <section class="section">
          <div class="section-body">
            <div class="row">
              <div class="col-9 col-md-9 col-lg-12">
                <div class="card">
                  <div class="card-header">
                    <h4><?php echo lang('cms_gallery_list_title') ?>
                    <a href="<?php echo site_url('qm/site/'.$m_subdomain.'/cms/gallery/add-new');?>" class="page-title-action"><?php echo lang('qmcore_add_new'); ?></a>
                    </h4>
                  </div>

                  <div class="card-body p-2">
                    <nav aria-label="breadcrumb">
                      <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/dashboard'); ?>"><?php echo lang('qmcore_home_title'); ?></a></li>
                        <li class="breadcrumb-item"><a href="<?= site_url('qm/site/'.$m_subdomain.'/dashboard'); ?>"><?=  lang(get_module_title('cms')); ?></a></li>
                        <li class="breadcrumb-item"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/cms/media'); ?>"><?php echo lang('cms_media_library_title'); ?></a></li>
                        <li class="breadcrumb-item active" aria-current="page"><?php echo lang('cms_gallery_list_title'); ?></li>
                      </ol>
                    </nav>

                    <div class="tablenav top">
                      <form method="post" action="<?php echo site_url('qm/site/'.$m_subdomain.'/cms/gallery'); ?>" class="search-box">
                        <input type="search" name="search_value" value="<?php echo htmlspecialchars($search_value); ?>" placeholder="<?php echo lang('qmcore_search') ?>">
                        <button class="button" type="submit"><?php echo lang('qmcore_search'); ?></button>
                      </form>
                    </div>

                    <table class="table table-bordered wp-list-table widefat striped">
                      <thead>
                        <tr>
                          <th class="column-title"><?php echo lang('cms_gallery_list_title'); ?></th>
                          <th>Images</th>
                        </tr>
                      </thead>
                      <tbody>
                      <?php
                      if (!empty($gallery_datas)) 
                      {
                        $x=1 + $pagenum;  
                        foreach ($gallery_datas as $gallery_data)
                        {
                          $gallery_images_data = $this->gallery_model->listGalleryImages($gallery_data->id)->result();
                          $gallery_images_count = count($gallery_images_data);
                          ?>
                        <tr>
                          <td class="column-title">
                            <strong><?= (!empty($gallery_data->gallery_title) ? htmlspecialchars($gallery_data->gallery_title) : '') ?></strong>
                            <?php if (!empty($gallery_data->gallery_description)) { ?>
                              <p class="description"><?= htmlspecialchars($gallery_data->gallery_description) ?></p>
                            <?php } ?>
                            <div class="table-links row-actions">
                              <span class="edit"><a href="javascript:void(0)" onclick="editGalleryModel(<?= $gallery_data->id ?>)"><?php echo lang('qmcore_edit_action'); ?></a></span>
                              <?php  $url = site_url('qm/site/'.$m_subdomain.'/cms/gallery/delete/'.$gallery_data->id); ?>
                              <span class="trash"> | <a href="javascript:void(0)" onclick="delete_details('<?php echo $url ; ?>')" class="text-danger"><?php echo lang('qmcore_delete_action'); ?></a></span>
                            </div>
                          </td>
                          <td>
                            <div class="gallery">
                              <?php 
                            $image_count = 1;
                            foreach ($gallery_images_data as $key => $gallery_image_data) 
                            {
                              ?>
                              <div class="gallery-item <?= ($image_count == 10) ? 'gallery-more' : '';  ?> <?= ($image_count > 10) ? 'gallery-hide' : '' ; ?>" data-image="<?php echo (!empty($gallery_image_data->upload_path) ? getImageUrlByImageId($gallery_image_data->id,$site_folder) : base_url().'assets/admin/global/img/no-image.jpg' ); ?>" data-title="Image <?= $image_count ?>"> <?= ($image_count == 10) ? '<div>+'.($gallery_images_count - 8).'</div>' : '' ; ?></div>
                              <?php
                            $image_count++;
                            }
                              ?>
                            </div>
                          </td>
                        </tr>
                            <?php 
                          $x++; 
                        } 
                      } else { ?>
                        <tr class="no-items">
                          <td class="colspanchange" colspan="2"><?php echo lang('cms_list_no_items'); ?></td>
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
        </section>
      </div>
      

  <script type="text/javascript">
  function editGalleryModel(gallery_id) 
  {
      $.ajax({
          url: "<?= site_url('qm/site/'.$m_subdomain.'/cms/gallery/edit-gallery-model'); ?>",
          type: 'POST',
          data: {gallery_id : gallery_id},
          success: function(result) {
              $('.show--media-library-model').modal('show');
              $('.show--media-library-model').html('');
              $('.show--media-library-model').html(result);
          }
      });
  }
  </script>
