<?php
  $media_library_url = site_url('qm/site/'.$m_subdomain.'/cms/media');
  $image_upload_url = site_url('qm/site/'.$m_subdomain.'/cms/image/upload');
  $video_upload_url = site_url('qm/site/'.$m_subdomain.'/cms/video/upload');
  $doc_upload_url = site_url('qm/site/'.$m_subdomain.'/cms/file/upload');
?>
<div class="main-content">
  <section class="section">
    <div class="section-body">
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <h4><?php echo lang('cms_media_add_new_title'); ?>
                <a href="<?php echo $media_library_url; ?>" class="page-title-action"><?php echo lang('cms_media_library_title'); ?></a>
              </h4>
            </div>
            <div class="card-body">
              <div class="mgv-media-uploader">
                <form id="mgv-media-dropzone" class="mgv-dropzone" action="<?php echo $image_upload_url; ?>" enctype="multipart/form-data" method="POST">
                  <div class="dz-message">
                    <h2><?php echo lang('cms_media_drop_files'); ?></h2>
                    <p><?php echo lang('cms_media_drop_help'); ?></p>
                  </div>
                </form>
                <p class="mgv-media-upload-status" id="mgv-media-upload-status" hidden></p>
              </div>

              <?php if (!empty($can_images) || !empty($can_videos)) { ?>
              <div class="mgv-media-add-extra">
                <?php if (!empty($can_images)) { ?>
                  <div class="mgv-media-add-card">
                    <h3><?php echo lang('cms_image_link_external'); ?></h3>
                    <div class="form-group">
                      <label><?php echo lang('cms_image_field_external_url'); ?></label>
                      <input type="text" id="cms_external_image_url" class="form-control">
                    </div>
                    <button type="button" class="btn btn-primary" onclick="external_image_next();"><?php echo lang('qmcore_sites_field_next_btn'); ?></button>
                    <div id="external_image_details" hidden>
                      <img id="cms_external_image" src="" alt="" style="max-width:180px;margin:12px 0;">
                      <form id="add_form_external_image" class="needs-validation">
                        <input type="hidden" id="external_image_url" name="upload_path">
                        <div class="form-group">
                          <label><?php echo lang('cms_images_field_title'); ?></label>
                          <input type="text" id="external_image_title" name="title" class="form-control">
                        </div>
                        <div class="form-group">
                          <label><?php echo lang('cms_images_field_desc'); ?></label>
                          <textarea class="form-control" id="external_image_description" name="description"></textarea>
                        </div>
                        <div class="form-group">
                          <label><?php echo lang('cms_images_field_caption'); ?></label>
                          <textarea class="form-control" id="external_image_caption" name="caption"></textarea>
                        </div>
                        <button type="button" onclick="add_update_image_details('add_form_external_image','<?php echo site_url('qm/site/'.$m_subdomain.'/cms/image/add_external_image'); ?>')" class="btn btn-primary qm_submit_btn"><?php echo lang('qmcore_add_new'); ?></button>
                      </form>
                    </div>
                  </div>
                <?php } ?>

                <?php if (!empty($can_videos)) { ?>
                  <div class="mgv-media-add-card">
                    <h3><?php echo lang('cms_video_embedded_youtube'); ?></h3>
                    <form id="add_form_youtube_link" class="needs-validation">
                      <div class="form-group">
                        <label><?php echo lang('cms_video_field_youtube_url'); ?></label>
                        <input type="text" name="cms_youtube_video_url" id="cms_youtube_video_url" class="form-control">
                      </div>
                      <button type="button" onclick="add_update_image_details('add_form_youtube_link','<?php echo site_url('qm/site/'.$m_subdomain.'/cms/video/add_youtube_video'); ?>');" class="btn btn-primary"><?php echo lang('qmcore_add_new'); ?></button>
                    </form>
                  </div>
                  <div class="mgv-media-add-card">
                    <h3><?php echo lang('cms_video_embedded_vimeo'); ?></h3>
                    <form id="add_form_vimeo_link" class="needs-validation">
                      <div class="form-group">
                        <label><?php echo lang('cms_video_field_vimeo_url'); ?></label>
                        <input type="text" name="cms_vimeo_url" id="cms_vimeo_url" class="form-control">
                      </div>
                      <button type="button" onclick="add_update_image_details('add_form_vimeo_link','<?php echo site_url('qm/site/'.$m_subdomain.'/cms/video/add_vimeo_video'); ?>');" class="btn btn-primary"><?php echo lang('qmcore_add_new'); ?></button>
                    </form>
                  </div>
                <?php } ?>
              </div>
              <?php } ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>
<script>
  function external_image_next() {
    var cms_external_image_url = $("#cms_external_image_url").val();
    var tarr = cms_external_image_url.split('/');
    var file_name = tarr[tarr.length-1];
    $("#cms_external_image").attr("src", cms_external_image_url);
    $("#external_image_url").val(cms_external_image_url);
    $("#external_image_title").val(file_name);
    $("#external_image_description").val(file_name);
    $("#external_image_caption").val(file_name);
    $("#external_image_details").prop("hidden", false);
  }

  $(function () {
    if (typeof Dropzone === "undefined") {
      return;
    }
    Dropzone.autoDiscover = false;
    var imageExt = ["gif", "jpg", "jpeg", "png", "webp"];
    var videoExt = ["mp4", "wmv", "mov", "flv", "avi", "mkv", "webm"];
    var canImages = <?php echo !empty($can_images) ? 'true' : 'false'; ?>;
    var canVideos = <?php echo !empty($can_videos) ? 'true' : 'false'; ?>;
    var canDocs = <?php echo !empty($can_docs) ? 'true' : 'false'; ?>;
    var uploaded = 0;

    function fileExt(name) {
      var parts = String(name || "").toLowerCase().split(".");
      return parts.length > 1 ? parts.pop() : "";
    }

    function uploadUrlFor(file) {
      var ext = fileExt(file.name);
      if (imageExt.indexOf(ext) !== -1 && canImages) {
        return "<?php echo $image_upload_url; ?>";
      }
      if (videoExt.indexOf(ext) !== -1 && canVideos) {
        return "<?php echo $video_upload_url; ?>";
      }
      if (canDocs) {
        return "<?php echo $doc_upload_url; ?>";
      }
      return "";
    }

    var dropzone = new Dropzone("#mgv-media-dropzone", {
      url: "<?php echo $image_upload_url; ?>",
      paramName: "file",
      maxFilesize: 50,
      parallelUploads: 1,
      uploadMultiple: false,
      addRemoveLinks: false,
      dictDefaultMessage: ""
    });

    dropzone.on("addedfile", function (file) {
      if (!uploadUrlFor(file)) {
        dropzone.removeFile(file);
      }
    });

    dropzone.on("processing", function (file) {
      var url = uploadUrlFor(file);
      if (url) {
        dropzone.options.url = url;
      }
    });

    function uploadErrorMessage(message) {
      if (!message) {
        return "Upload failed.";
      }
      if (typeof message === "object") {
        if (message.error) {
          return message.error;
        }
        if (message.message) {
          return message.message;
        }
      }
      var text = String(message).replace(/<[^>]+>/g, " ").replace(/\s+/g, " ").trim();
      return text || "Upload failed.";
    }

    dropzone.on("success", function (file, response) {
      var payload = response;
      if (typeof response === "string" && response !== "") {
        try {
          payload = JSON.parse(response);
        } catch (e) {
          payload = null;
        }
      }
      if (payload && payload.error) {
        dropzone.emit("error", file, payload.error);
        return;
      }
      uploaded += 1;
      var status = document.getElementById("mgv-media-upload-status");
      status.hidden = false;
      status.innerHTML = uploaded + " <?php echo lang('cms_media_uploaded_files'); ?> <a href=\"<?php echo $media_library_url; ?>\"><?php echo lang('cms_media_library_title'); ?></a>";
    });

    dropzone.on("error", function (file, message) {
      var status = document.getElementById("mgv-media-upload-status");
      status.hidden = false;
      status.innerHTML = uploadErrorMessage(message);
    });
  });
</script>
