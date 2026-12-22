 <!-- Main Content -->
      <div class="main-content">
        <section class="section">
          <div class="section-body">
          <div class="row">
          <div class="col-12 col-md-12 col-lg-12">
                <div class="card">
                  <div class="card-header">
                    <h4><?php echo lang('cms_videos_list_title'); ?>
                    <?php 
                    $is_allow = is_action_allow('p_add_update_videos','CMS');
                    if(!empty($is_allow) && $is_allow == 1){ 
                    ?>
                        <a href="javascript:void(0)"  data-toggle="modal"  data-target=".video_add" class="page-title-action"><?php echo lang('qmcore_add_new'); ?></a>
                    <?php 
                    } 
                    ?>
                  </h4>
                  </div>
                  <div class="card-body p-2">

                    <nav aria-label="breadcrumb">
                      <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= site_url('qm/site/'.$m_subdomain.'/dashboard'); ?>"><?php echo lang('qmcore_home_title'); ?></a></li>
                        <li class="breadcrumb-item"><a href="<?= site_url('qm/site/'.$m_subdomain.'/dashboard'); ?>"><?=  lang(get_module_title('cms')); ?></a></li>
                        <li class="breadcrumb-item active" aria-current="page"><?= lang('nav_site_content_videos'); ?></li>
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
                      <form method="post" action="<?php echo site_url('qm/site/'.$m_subdomain.'/cms/videos'); ?>" class="search-box">
                        <input type="search" name="search_value" value="<?php echo htmlspecialchars(isset($search_value) ? $search_value : ''); ?>" placeholder="<?php echo lang('qmcore_search') ?>">
                        <button class="button" type="submit"><?php echo lang('qmcore_search'); ?></button>
                      </form>
                    </div>

                    <table class="table table-bordered wp-list-table widefat striped media-table">
                      <thead>
                        <tr>
                          <th class="column-title"><?php echo lang('cms_videos_field_title') ?></th>
                          <th><?php echo lang('cms_videos_field_source') ?></th>
                          <th class="column-author"><?php echo lang('cms_list_author'); ?></th>
                          <th class="column-date"><?php echo lang('cms_list_date'); ?></th>
                        </tr>
                      </thead>
                      <tbody>
                      <?php 
                      if (!empty($videos_data)) { 
                          foreach ($videos_data as $video) {
                            $author_name = '';
                            if (!empty($video->created_by) && !empty($author_map[$video->created_by])) {
                              $author = $author_map[$video->created_by];
                              $author_name = trim((!empty($author->first_name) ? $author->first_name : '').' '.(!empty($author->last_name) ? $author->last_name : ''));
                              if ($author_name === '' && !empty($author->display_name)) {
                                $author_name = $author->display_name;
                              }
                              if ($author_name === '' && !empty($author->username)) {
                                $author_name = $author->username;
                              }
                            }
                            $date_stamp = !empty($video->created_at) ? strtotime($video->created_at) : FALSE;
                            ?>
                          <tr>
                            <td class="column-title">
                              <div class="media-file">
                                <a href="javascript:void(0)" data-toggle="modal" data-target=".video_view<?php echo $video->id ; ?>">
                                  <?php if (!empty($video->upload_thumb_path)) { ?>
                                    <img src="<?php echo base_url(str_replace('{$video_upload_dir}',$site_folder,$video->upload_thumb_path)); ?>" alt="" class="media-icon" width="60" height="60" loading="lazy" decoding="async">
                                  <?php } else { ?>
                                    <img src="<?php echo base_url('assets/admin/global/img/default-video-thumbs.png'); ?>" alt="" class="media-icon" width="60" height="60" loading="lazy" decoding="async">
                                  <?php } ?>
                                </a>
                                <div class="media-file-body">
                                  <strong>
                                    <a class="row-title" href="javascript:void(0)" data-toggle="modal" data-target=".video_view<?php echo $video->id ; ?>"><?php echo (!empty($video->title) ? htmlspecialchars($video->title) : '');?></a>
                                  </strong>
                                  <?php if (!empty($video->description)) { ?>
                                    <p class="description"><?php echo htmlspecialchars($video->description); ?></p>
                                  <?php } ?>
                                  <div class="table-links row-actions">
                                    <?php
                                    $is_allow = is_action_allow('p_add_update_videos','CMS');
                                    if(!empty($is_allow) && $is_allow == 1) { ?>
                                      <span class="edit"><a href="javascript:void(0)" data-toggle="modal" data-target=".video_view<?php echo $video->id ; ?>"><?php echo lang('qmcore_edit_action'); ?></a></span>
                                      <span> | </span>
                                    <?php } ?>
                                    <span class="view"><a href="javascript:void(0)" data-toggle="modal" data-target=".video_view<?php echo $video->id ; ?>"><?php echo lang('qmcore_view_action'); ?></a></span>
                                    <?php 
                                     $is_allow = is_action_allow('p_delete_videos','CMS');
                                     if(!empty($is_allow) && $is_allow == 1) {
                                    $url_delete = site_url('qm/site/'.$m_subdomain.'/cms/video/delete/'.$video->id); ?>
                                    <span class="trash"> | <a href="javascript:void(0)" onclick="delete_details('<?php echo $url_delete ; ?>')" class="text-danger"><?php echo lang('qmcore_delete_action'); ?></a></span>
                                    <?php } ?>
                                  </div>
                                </div>
                              </div>
                            </td>
                            <td><?php echo (!empty($video->video_source) ? htmlspecialchars($video->video_source) : ''); ?></td>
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


      <?php if (!empty($videos_data)) { 
        foreach ($videos_data as $key => $video) {?>
        <!--start - Images modal -->
          <div class="modal fade video_view<?php echo $video->id ; ?>" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel<?php echo $video->id ; ?>"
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
                    <div class="col-12 col-md-4 col-lg-4">
                        <?php 
                          if (!empty($video) && ($video->video_source == 'UPLOAD')) 
                          {
                        ?>
                        <a href="<?php echo base_url().(!empty($video->upload_path) ? str_replace('{$video_upload_dir}',$site_folder,$video->upload_path)  : '' ); ?>">
                          <img width="200" height="250" src="<?php echo base_url().(!empty($video->upload_thumb_path) ? str_replace('{$video_upload_dir}',$site_folder,$video->upload_thumb_path)  : 'assets/admin/global/img/default-video-thumbs.png' ); ?>">
                        </a>
                        <?php 
                        }
                        else
                        {
                        ?>
                        <iframe width="250" height="250" src="<?= (!empty($video->upload_path) ? $video->upload_path : '' ); ?>" frameborder="0" allowfullscreen></iframe>
                        <?php
                        }
                        ?>
                      </div>
                    <div class="col-12 col-md-8 col-lg-8">
                      <form id="edit_form_video<?php echo $video->id ; ?>" class="needs-validation" type="post">
                          <div class="form-group">
                          <label><?php echo lang('cms_videos_field_title'); ?></label>
                          <input type="text" name="title" value="<?php echo (isset($video->title) ? $video->title : '');?>" class="form-control">
                        </div>
                        <div class="form-group">
                          <label><?php echo lang('cms_videos_field_desc'); ?></label>
                          <textarea class="form-control" name="description"><?php echo (isset($video->description) ? $video->description : '');?></textarea>
                        </div>
                        <?php 
                          if (!empty($video) && ($video->video_source == 'UPLOAD')) 
                          {
                        ?>
                        <div class="form-group">
                          <label><?php echo lang('cms_video_field_thumb'); ?></label>
                          <input type="file" name="upload_thumb" class="form-control">
                        </div>
                        <?php
                        }
                        ?>
                        <div class="text-right">
                          <?php  
                          $is_allow = is_action_allow('p_add_update_videos','CMS');
                          if(!empty($is_allow) && $is_allow == 1)
                          { 
                          $url = site_url('qm/site/'.$m_subdomain.'/cms/video/edit/'.$video->id); ?>
                          <button type="button" onclick="add_update_image_details('edit_form_video<?php echo $video->id ; ?>','<?php echo $url  ?>')"  class="btn btn-primary mr-1 qm_submit_btn" ><?php echo lang('qmcore_update'); ?></button>
                          <?php 
                          }
                          ?>
                          <?php  
                          $is_allow = is_action_allow('p_delete_videos','CMS');
                          if(!empty($is_allow) && $is_allow == 1)
                          { 
                          $url_delete = site_url('qm/site/'.$m_subdomain.'/cms/video/delete/'.$video->id); ?>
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
    

      <!--start - Images modal -->
          <div class="modal fade video_add" tabindex="-1" role="dialog" aria-labelledby=""
            aria-hidden="true" >
            <div class="modal-dialog modal-lg" >
              <div class="modal-content">
                <div class="modal-header">
                <h4><?php echo lang('cms_videos_add_new'); ?></h4>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">
                  <div style="text-align: center;">
                    <a  href="<?php echo site_url('qm/site/'.$m_subdomain.'/cms/video/add-new'); ?>" class="btn btn-icon icon-left btn-primary"><i class="fas fa-cloud-upload-alt"></i> <?php echo lang('cms_video_upload_new'); ?></a>
                    <a href="javascript:void(0)"  onclick="add_youtube_link();" class="btn btn-icon icon-nameon-left btn-secondary ml-2"><i class="fab fa-youtube"></i> <?php echo lang('cms_video_embedded_youtube'); ?></a>
                    <a href="javascript:void(0)" onclick="add_vimeo_link();" class="btn btn-icon icon-nameon-left btn-secondary ml-2"><i class="fab fa-vimeo"></i> <?php echo lang('cms_video_embedded_vimeo'); ?></a> 
                  </div>
                   
                    <div id="youtube_link_field" class="col-12 col-md-12 col-lg-12 mt-3">
                      <form id="add_form_youtube_link" class="needs-validation" novalidate="">
                        <div class="form-group">
                          <label><?php echo lang('cms_video_field_youtube_url'); ?></label>
                          <input type="text" name="cms_youtube_video_url" id="cms_youtube_video_url" class="form-control">
                        </div>
                        <div class="text-right">
                          <?php $url = site_url('qm/site/'.$m_subdomain.'/cms/video/add_youtube_video'); ?>
                          <button type="button" onclick="add_update_image_details('add_form_youtube_link','<?php echo $url  ?>');" class="btn btn-primary mr-1"><?php echo lang('qmcore_sites_field_next_btn'); ?></button>
                        </div>
                      </form>
                    </div>
                    <div id="vimeo_link_field" class="col-12 col-md-12 col-lg-12 mt-3">
                      <form id="add_form_vimeo_link" class="needs-validation" novalidate="">
                        <div class="form-group">
                          <label><?php echo lang('cms_video_field_vimeo_url'); ?></label>
                          <input type="text" name="cms_vimeo_url" id="cms_vimeo_url" class="form-control">
                        </div>
                        <div class="text-right">
                        <?php  $url = site_url('qm/site/'.$m_subdomain.'/cms/video/add_vimeo_video'); ?>
                          <button type="button" onclick="add_update_image_details('add_form_vimeo_link','<?php echo $url  ?>');" class="btn btn-primary mr-1"><?php echo lang('qmcore_sites_field_next_btn'); ?></button>
                        </div>
                      </form>
                    </div>
                </div>
              </div>
            </div>
          </div>


<script type="text/javascript">
  $("#youtube_link_field").hide();
  $("#vimeo_link_field").hide();
  function add_youtube_link()
  {
    $("#youtube_link_field").show();
    $("#vimeo_link_field").hide();
  }
  function add_vimeo_link()
  {
    $("#youtube_link_field").hide();
    $("#vimeo_link_field").show();
  }
</script>
