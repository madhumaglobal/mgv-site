<?php
  $media_base = site_url('qm/site/'.$m_subdomain.'/cms/media');
  $media_query_base = !empty($media_query) ? $media_query : array();
  $media_url = function ($overrides = array()) use ($media_base, $media_query_base) {
    $query = array_merge($media_query_base, $overrides);
    foreach ($query as $key => $value) {
      if ($value === '' || $value === NULL || ($key === 'type' && $value === 'all') || ($key === 'mode' && $value === 'list')) {
        unset($query[$key]);
      }
    }
    return $media_base.(!empty($query) ? '?'.http_build_query($query) : '');
  };
  $author_map = array();
  $author_rows = $this->db->select('id, first_name, last_name, display_name, username')->get('users')->result();
  if (!empty($author_rows)) {
    foreach ($author_rows as $author_row) {
      $author_map[$author_row->id] = $author_row;
    }
  }
  $author_name_for = function ($user_id) use ($author_map) {
    if (empty($user_id) || empty($author_map[$user_id])) {
      return '';
    }
    $author = $author_map[$user_id];
    $name = trim((!empty($author->first_name) ? $author->first_name : '').' '.(!empty($author->last_name) ? $author->last_name : ''));
    if ($name === '' && !empty($author->display_name)) {
      $name = $author->display_name;
    }
    if ($name === '' && !empty($author->username)) {
      $name = $author->username;
    }
    return $name;
  };
  $modal_target = function ($item) {
    if ($item->media_kind === 'image') {
      return '.image_view'.$item->media_id;
    }
    if ($item->media_kind === 'video') {
      return '.video_view'.$item->media_id;
    }
    return '.doc_view'.$item->media_id;
  };
  $images_on_page = array();
  $videos_on_page = array();
  $docs_on_page = array();
  if (!empty($media_items)) {
    foreach ($media_items as $media_item) {
      if (empty($media_item->record)) {
        continue;
      }
      if ($media_item->media_kind === 'image') {
        $images_on_page[] = $media_item->record;
      } elseif ($media_item->media_kind === 'video') {
        $videos_on_page[] = $media_item->record;
      } else {
        $docs_on_page[] = $media_item->record;
      }
    }
  }
?>
<div class="main-content">
  <section class="section">
    <div class="section-body">
      <div class="row">
        <div class="col-12">
          <div class="card mgv-media-library-page">
            <div class="card-header">
              <h4><?php echo lang('cms_media_library_title'); ?>
                <?php
                  $can_add = is_action_allow('p_add_update_images','CMS') || is_action_allow('p_add_update_doc_files','CMS') || is_action_allow('p_add_update_videos','CMS');
                  if (!empty($can_add)) {
                ?>
                  <a href="<?php echo site_url('qm/site/'.$m_subdomain.'/cms/media/add-new'); ?>" class="page-title-action"><?php echo lang('qmcore_add_new'); ?></a>
                <?php } ?>
                <a href="<?php echo site_url('qm/site/'.$m_subdomain.'/cms/gallery'); ?>" class="page-title-action"><?php echo lang('cms_gallery_list_title'); ?></a>
              </h4>
            </div>
            <div class="card-body p-2">
              <ul class="subsubsub">
                <li class="all"><a href="<?php echo $media_url(array('type' => '')); ?>" class="<?php echo ($media_type === '' ? 'current' : ''); ?>"><?php echo lang('cms_media_filter_all'); ?> <span class="count">(<?php echo (int) $media_counts['all']; ?>)</span></a> |</li>
                <li class="image"><a href="<?php echo $media_url(array('type' => 'image')); ?>" class="<?php echo ($media_type === 'image' ? 'current' : ''); ?>"><?php echo lang('nav_site_content_images'); ?> <span class="count">(<?php echo (int) $media_counts['image']; ?>)</span></a> |</li>
                <li class="video"><a href="<?php echo $media_url(array('type' => 'video')); ?>" class="<?php echo ($media_type === 'video' ? 'current' : ''); ?>"><?php echo lang('cms_media_filter_video'); ?> <span class="count">(<?php echo (int) $media_counts['video']; ?>)</span></a> |</li>
                <li class="document"><a href="<?php echo $media_url(array('type' => 'document')); ?>" class="<?php echo ($media_type === 'document' ? 'current' : ''); ?>"><?php echo lang('nav_site_content_docs'); ?> <span class="count">(<?php echo (int) $media_counts['document']; ?>)</span></a></li>
              </ul>

              <div class="tablenav top">
                <div class="alignleft actions mgv-media-filters">
                  <form method="get" action="<?php echo $media_base; ?>" class="mgv-media-date-filter">
                    <?php if ($media_type !== '') { ?><input type="hidden" name="type" value="<?php echo htmlspecialchars($media_type); ?>"><?php } ?>
                    <?php if ($search_value !== '') { ?><input type="hidden" name="s" value="<?php echo htmlspecialchars($search_value); ?>"><?php } ?>
                    <?php if ($media_mode === 'grid') { ?><input type="hidden" name="mode" value="grid"><?php } ?>
                    <select name="m">
                      <option value=""><?php echo lang('cms_media_all_dates'); ?></option>
                      <?php foreach ($media_months as $month_key => $month_label) { ?>
                        <option value="<?php echo htmlspecialchars($month_key); ?>" <?php echo ($media_month === $month_key ? 'selected' : ''); ?>><?php echo htmlspecialchars($month_label); ?></option>
                      <?php } ?>
                    </select>
                    <button type="submit" class="button"><?php echo lang('cms_media_filter'); ?></button>
                  </form>
                  <a data-toggle="tooltip" data-placement="top" title="<?php echo lang('cms_img_add_to_gallery'); ?>" href="javascript:void(0)" onclick="addToGalleryModel()" class="button add_to_gallery_btn hide"><?php echo lang('cms_img_add_to_gallery'); ?></a>
                </div>
                <div class="mgv-media-view-switch" role="group" aria-label="<?php echo lang('cms_media_view_switch'); ?>">
                  <a class="view-list<?php echo ($media_mode === 'list' ? ' current' : ''); ?>" href="<?php echo $media_url(array('mode' => 'list')); ?>" title="<?php echo lang('cms_media_list_view'); ?>" aria-label="<?php echo lang('cms_media_list_view'); ?>"></a>
                  <a class="view-grid<?php echo ($media_mode === 'grid' ? ' current' : ''); ?>" href="<?php echo $media_url(array('mode' => 'grid')); ?>" title="<?php echo lang('cms_media_grid_view'); ?>" aria-label="<?php echo lang('cms_media_grid_view'); ?>"></a>
                </div>
                <form method="get" action="<?php echo $media_base; ?>" class="search-box">
                  <?php if ($media_type !== '') { ?><input type="hidden" name="type" value="<?php echo htmlspecialchars($media_type); ?>"><?php } ?>
                  <?php if ($media_month !== '') { ?><input type="hidden" name="m" value="<?php echo htmlspecialchars($media_month); ?>"><?php } ?>
                  <?php if ($media_mode === 'grid') { ?><input type="hidden" name="mode" value="grid"><?php } ?>
                  <label class="screen-reader-text" for="media-search-input"><?php echo lang('cms_media_search'); ?></label>
                  <input type="search" id="media-search-input" name="s" value="<?php echo htmlspecialchars($search_value); ?>" placeholder="<?php echo lang('cms_media_search'); ?>">
                  <button class="button" type="submit"><?php echo lang('cms_media_search'); ?></button>
                </form>
              </div>

              <?php if ($media_mode === 'grid') { ?>
                <ul class="mgv-attachments mgv-media-library-grid">
                  <?php if (!empty($media_items)) {
                    foreach ($media_items as $item) {
                      $target = $modal_target($item);
                  ?>
                    <li class="mgv-attachment" tabindex="0">
                      <a href="javascript:void(0)" data-toggle="modal" data-target="<?php echo $target; ?>">
                        <div class="mgv-attachment-preview">
                          <div class="mgv-thumbnail">
                            <div class="mgv-centered">
                              <img src="<?php echo htmlspecialchars($item->thumb); ?>" alt="" loading="lazy" decoding="async">
                            </div>
                          </div>
                        </div>
                      </a>
                      <?php if ($item->media_kind === 'image') { ?>
                        <input class="images_id mgv-media-grid-check" type="checkbox" onclick="AddToGallery();" name="images_id[]" value="<?php echo (int) $item->media_id; ?>">
                      <?php } ?>
                    </li>
                  <?php }
                  } else { ?>
                    <li class="mgv-media-empty"><?php echo lang('cms_list_no_items'); ?></li>
                  <?php } ?>
                </ul>
              <?php } else { ?>
                <table class="table table-bordered wp-list-table widefat striped media-table">
                  <colgroup>
                    <col class="check-column">
                    <col class="column-primary">
                    <col class="column-author">
                    <col class="column-parent">
                    <col class="column-date">
                  </colgroup>
                  <thead>
                    <tr>
                      <th class="check-column"><input type="checkbox" id="cb-select-all-media" onclick="toggleImageChecks(this)"></th>
                      <th class="column-title column-primary"><?php echo lang('cms_media_column_file'); ?></th>
                      <th class="column-author"><?php echo lang('cms_list_author'); ?></th>
                      <th class="column-parent"><?php echo lang('cms_media_uploaded_to'); ?></th>
                      <th class="column-date"><?php echo lang('cms_list_date'); ?></th>
                    </tr>
                  </thead>
                  <tbody>
                  <?php if (!empty($media_items)) {
                    foreach ($media_items as $item) {
                      $target = $modal_target($item);
                      $date_stamp = !empty($item->created_at) ? strtotime($item->created_at) : FALSE;
                  ?>
                    <tr>
                      <td class="check-column">
                        <?php if ($item->media_kind === 'image') { ?>
                          <input class="images_id" type="checkbox" onclick="AddToGallery();" name="images_id[]" id="checkbox-<?php echo (int) $item->media_id; ?>" value="<?php echo (int) $item->media_id; ?>">
                        <?php } ?>
                      </td>
                      <td class="column-title column-primary">
                        <div class="media-file">
                          <a href="javascript:void(0)" data-toggle="modal" data-target="<?php echo $target; ?>">
                            <img src="<?php echo htmlspecialchars($item->thumb); ?>" alt="" class="media-icon" width="60" height="60" loading="lazy" decoding="async">
                          </a>
                          <div class="media-file-body">
                            <strong>
                              <a class="row-title" href="javascript:void(0)" data-toggle="modal" data-target="<?php echo $target; ?>"><?php echo htmlspecialchars($item->title); ?></a>
                            </strong>
                            <?php if (!empty($item->filename)) { ?>
                              <p class="filename"><?php echo htmlspecialchars($item->filename); ?></p>
                            <?php } ?>
                            <div class="table-links row-actions">
                              <?php
                                $can_edit = FALSE;
                                if ($item->media_kind === 'image') {
                                  $can_edit = is_action_allow('p_add_update_images','CMS');
                                } elseif ($item->media_kind === 'video') {
                                  $can_edit = is_action_allow('p_add_update_videos','CMS');
                                } else {
                                  $can_edit = is_action_allow('p_add_update_doc_files','CMS');
                                }
                                if (!empty($can_edit)) {
                              ?>
                                <span class="edit"><a href="javascript:void(0)" data-toggle="modal" data-target="<?php echo $target; ?>"><?php echo lang('qmcore_edit_action'); ?></a></span>
                                <span> | </span>
                              <?php } ?>
                              <?php if (!empty($item->url)) { ?>
                                <span class="copy"><a href="javascript:void(0)" onclick="ImageURLcopyToClipboard('<?php echo htmlspecialchars($item->url, ENT_QUOTES); ?>')"><?php echo lang('qmcore_copy_action'); ?></a></span>
                                <span class="view"> | <a href="<?php echo htmlspecialchars($item->url); ?>" target="_blank"><?php echo lang('qmcore_view_action'); ?></a></span>
                              <?php } else { ?>
                                <span class="view"><a href="javascript:void(0)" data-toggle="modal" data-target="<?php echo $target; ?>"><?php echo lang('qmcore_view_action'); ?></a></span>
                              <?php } ?>
                              <?php
                                $can_delete = FALSE;
                                $delete_url = '';
                                if ($item->media_kind === 'image' && is_action_allow('p_delete_images','CMS')) {
                                  $can_delete = TRUE;
                                  $delete_url = site_url('qm/site/'.$m_subdomain.'/cms/image/delete/'.$item->media_id);
                                } elseif ($item->media_kind === 'video' && is_action_allow('p_delete_videos','CMS')) {
                                  $can_delete = TRUE;
                                  $delete_url = site_url('qm/site/'.$m_subdomain.'/cms/video/delete/'.$item->media_id);
                                } elseif ($item->media_kind === 'document') {
                                  $can_delete = TRUE;
                                  $delete_url = site_url('qm/site/'.$m_subdomain.'/cms/file/delete/'.$item->media_id);
                                }
                                if (!empty($can_delete)) {
                              ?>
                                <span class="trash"> | <a href="javascript:void(0)" onclick="delete_details('<?php echo $delete_url; ?>')" class="text-danger"><?php echo lang('qmcore_delete_action'); ?></a></span>
                              <?php } ?>
                            </div>
                          </div>
                        </div>
                      </td>
                      <td class="column-author"><?php echo htmlspecialchars($author_name_for($item->created_by)); ?></td>
                      <td class="column-parent"><?php echo lang('cms_media_unattached'); ?></td>
                      <td class="column-date">
                        <?php if (!empty($date_stamp)) { ?>
                          <?php echo date('Y/m/d', $date_stamp); ?><br>at <?php echo date('g:i a', $date_stamp); ?>
                        <?php } ?>
                      </td>
                    </tr>
                  <?php }
                  } else { ?>
                    <tr class="no-items">
                      <td class="colspanchange" colspan="5"><?php echo lang('cms_list_no_items'); ?></td>
                    </tr>
                  <?php } ?>
                  </tbody>
                </table>
              <?php } ?>

              <div class="tablenav bottom">
                <div class="tablenav-pages">
                  <span class="displaying-num"><?php echo (int) $total_count; ?> <?php echo ((int) $total_count === 1 ? lang('cms_media_item') : lang('cms_media_items')); ?></span>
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

<?php if (!empty($images_on_page)) {
  foreach ($images_on_page as $image) { ?>
    <div class="modal fade image_view<?php echo $image->id; ?>" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h4><?php echo lang('cms_images_field_title'); ?></h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          </div>
          <div class="modal-body">
            <div class="row">
              <div class="col-12 col-md-6">
                <a href="<?php echo getImageUrlByImageId($image->id, $site_folder); ?>" target="_blank">
                  <img class="img-responsive thumbnail" src="<?php echo getImageUrlByImageId($image->id, $site_folder); ?>" style="max-width:100%;" alt="<?php echo htmlspecialchars(!empty($image->title) ? $image->title : ''); ?>">
                </a>
              </div>
              <div class="col-12 col-md-6">
                <form id="edit_form_image<?php echo $image->id; ?>" class="needs-validation" type="post">
                  <div class="form-group">
                    <label><?php echo lang('cms_images_field_title'); ?></label>
                    <input type="text" name="title" value="<?php echo htmlspecialchars(isset($image->title) ? $image->title : ''); ?>" class="form-control">
                  </div>
                  <div class="form-group">
                    <label><?php echo lang('cms_images_field_desc'); ?></label>
                    <textarea class="form-control" name="description"><?php echo htmlspecialchars(isset($image->description) ? $image->description : ''); ?></textarea>
                  </div>
                  <div class="form-group">
                    <label><?php echo lang('cms_images_field_caption'); ?></label>
                    <textarea class="form-control" name="caption"><?php echo htmlspecialchars(isset($image->caption) ? $image->caption : ''); ?></textarea>
                  </div>
                  <div class="text-right">
                    <?php if (is_action_allow('p_add_update_images','CMS')) { ?>
                      <button type="button" onclick="add_update_image_details('edit_form_image<?php echo $image->id; ?>','<?php echo site_url('qm/site/'.$m_subdomain.'/cms/image/edit/'.$image->id); ?>')" class="btn btn-primary mr-1 qm_submit_btn"><?php echo lang('qmcore_update'); ?></button>
                    <?php } ?>
                    <?php if (is_action_allow('p_delete_images','CMS')) { ?>
                      <button class="btn btn-secondary qm_submit_btn" onclick="delete_details('<?php echo site_url('qm/site/'.$m_subdomain.'/cms/image/delete/'.$image->id); ?>')" type="button"><?php echo lang('qmcore_delete_action'); ?></button>
                    <?php } ?>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
<?php }
}

if (!empty($videos_on_page)) {
  foreach ($videos_on_page as $video) { ?>
    <div class="modal fade video_view<?php echo $video->id; ?>" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h4><?php echo lang('cms_videos_field_title'); ?></h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          </div>
          <div class="modal-body">
            <div class="row">
              <div class="col-12 col-md-4">
                <?php if (!empty($video) && ($video->video_source == 'UPLOAD')) { ?>
                  <a href="<?php echo base_url(!empty($video->upload_path) ? str_replace('{$video_upload_dir}', $site_folder, $video->upload_path) : ''); ?>" target="_blank">
                    <img width="200" src="<?php echo base_url(!empty($video->upload_thumb_path) ? str_replace('{$video_upload_dir}', $site_folder, $video->upload_thumb_path) : 'assets/admin/global/img/default-video-thumbs.png'); ?>" alt="">
                  </a>
                <?php } else { ?>
                  <iframe width="250" height="250" src="<?php echo htmlspecialchars(!empty($video->upload_path) ? $video->upload_path : ''); ?>" frameborder="0" allowfullscreen></iframe>
                <?php } ?>
              </div>
              <div class="col-12 col-md-8">
                <form id="edit_form_video<?php echo $video->id; ?>" class="needs-validation" type="post">
                  <div class="form-group">
                    <label><?php echo lang('cms_videos_field_title'); ?></label>
                    <input type="text" name="title" value="<?php echo htmlspecialchars(isset($video->title) ? $video->title : ''); ?>" class="form-control">
                  </div>
                  <div class="form-group">
                    <label><?php echo lang('cms_videos_field_desc'); ?></label>
                    <textarea class="form-control" name="description"><?php echo htmlspecialchars(isset($video->description) ? $video->description : ''); ?></textarea>
                  </div>
                  <?php if (!empty($video) && ($video->video_source == 'UPLOAD')) { ?>
                    <div class="form-group">
                      <label><?php echo lang('cms_video_field_thumb'); ?></label>
                      <input type="file" name="upload_thumb" class="form-control">
                    </div>
                  <?php } ?>
                  <div class="text-right">
                    <?php if (is_action_allow('p_add_update_videos','CMS')) { ?>
                      <button type="button" onclick="add_update_image_details('edit_form_video<?php echo $video->id; ?>','<?php echo site_url('qm/site/'.$m_subdomain.'/cms/video/edit/'.$video->id); ?>')" class="btn btn-primary mr-1 qm_submit_btn"><?php echo lang('qmcore_update'); ?></button>
                    <?php } ?>
                    <?php if (is_action_allow('p_delete_videos','CMS')) { ?>
                      <button class="btn btn-secondary qm_submit_btn" onclick="delete_details('<?php echo site_url('qm/site/'.$m_subdomain.'/cms/video/delete/'.$video->id); ?>')" type="button"><?php echo lang('qmcore_delete_action'); ?></button>
                    <?php } ?>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
<?php }
}

if (!empty($docs_on_page)) {
  foreach ($docs_on_page as $doc) {
    $doc_url = !empty($doc->upload_path) ? base_url($doc->upload_path) : '';
  ?>
    <div class="modal fade doc_view<?php echo $doc->id; ?>" tabindex="-1" role="dialog" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h4><?php echo lang('cms_docs_field_title'); ?></h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
          </div>
          <div class="modal-body">
            <form id="edit_form_doc_details<?php echo $doc->id; ?>" class="needs-validation" type="post">
              <div class="form-group">
                <label><?php echo lang('cms_docs_field_title'); ?></label>
                <input type="text" name="document_name" value="<?php echo htmlspecialchars(!empty($doc->document_name) ? $doc->document_name : ''); ?>" class="form-control">
              </div>
              <?php if ($doc_url !== '') { ?>
                <p><a href="<?php echo htmlspecialchars($doc_url); ?>" target="_blank"><?php echo lang('qmcore_view_action'); ?></a></p>
              <?php } ?>
              <div class="text-right">
                <?php if (is_action_allow('p_add_update_doc_files','CMS')) { ?>
                  <button type="button" onclick="add_update_image_details('edit_form_doc_details<?php echo $doc->id; ?>','<?php echo site_url('qm/site/'.$m_subdomain.'/cms/file/edit/'.$doc->id); ?>')" class="btn btn-primary mr-1 qm_submit_btn"><?php echo lang('qmcore_update'); ?></button>
                <?php } ?>
                <button class="btn btn-secondary qm_submit_btn" onclick="delete_details('<?php echo site_url('qm/site/'.$m_subdomain.'/cms/file/delete/'.$doc->id); ?>')" type="button"><?php echo lang('qmcore_delete_action'); ?></button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
<?php }
} ?>

<script>
  function ImageURLcopyToClipboard(ContentURL) {
    var $temp = $("<input>");
    $("body").append($temp);
    $temp.val(ContentURL).select();
    document.execCommand("copy");
    $temp.remove();
    success_message('<?php echo lang('qmcore_link_copied'); ?>', '<?php echo get_alert_message_type(); ?>');
  }

  function toggleImageChecks(source) {
    var boxes = document.querySelectorAll("input[name='images_id[]']");
    for (var i = 0; i < boxes.length; i++) {
      boxes[i].checked = source.checked;
    }
    AddToGallery();
  }

  function AddToGallery(){
    if($("input[name='images_id[]']:checked").length > 0) {
      $(".add_to_gallery_btn").removeClass('hide').show();
    } else {
      $(".add_to_gallery_btn").addClass('hide').hide();
    }
  }

  function addToGalleryModel() {
    var image_id = [];
    $("input[name='images_id[]']:checked").each(function() {
      image_id.push($(this).val());
    });
    $.ajax({
      url: "<?php echo site_url('qm/site/'.$m_subdomain.'/cms/gallery/add-to-gallery-model'); ?>",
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
