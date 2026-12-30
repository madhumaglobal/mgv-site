<?php
$media_kind = !empty($media_kind) ? $media_kind : 'image';
$library_heading = !empty($library_heading) ? $library_heading : 'Insert Media';
$select_type = !empty($select_type) ? $select_type : 'single';
$hidden_id = !empty($hidden_id) ? $hidden_id : '';
$site_folder = !empty($site_folder) ? $site_folder : '';
$insert_callback = !empty($insert_callback) ? $insert_callback : 'preview_media_image';
$insert_type = !empty($insert_type) ? $insert_type : $select_type;
$load_url = !empty($load_url) ? $load_url : '';
$upload_url = !empty($upload_url) ? $upload_url : '';
$upload_accept = !empty($upload_accept) ? $upload_accept : 'image/*';
$default_hidden = ($media_kind === 'video') ? 'video_id' : (($media_kind === 'doc') ? 'doc_id' : 'image_id');
$field_id = !empty($hidden_id) ? $hidden_id : $default_hidden;
$library_label = ($media_kind === 'video') ? 'Video Library' : (($media_kind === 'doc') ? 'File Library' : 'Media Library');
$empty_label = ($media_kind === 'video') ? 'No videos found.' : (($media_kind === 'doc') ? 'No files found.' : 'No media files found.');
$search_placeholder = ($media_kind === 'video') ? 'Search videos' : (($media_kind === 'doc') ? 'Search files' : 'Search media');
$drop_label = ($media_kind === 'video') ? 'Drop videos to upload' : (($media_kind === 'doc') ? 'Drop files to upload' : 'Drop files to upload');
?>
<div class="modal-dialog mgv-media-dialog" id="mediaLibraryModel">
  <div class="modal-content mgv-media-modal">
    <div class="mgv-media-frame">
      <div class="mgv-media-frame-title">
        <h1><?php echo htmlspecialchars($library_heading); ?></h1>
        <button type="button" class="mgv-media-close" data-dismiss="modal" aria-label="Close">
          <span class="mgv-media-close-icon"></span>
        </button>
      </div>

      <div class="mgv-media-frame-router">
        <div class="mgv-media-router" role="tablist">
          <?php if (!empty($upload_url)) { ?>
            <button type="button" class="mgv-media-menu-item" data-mgv-tab="upload" role="tab">Upload files</button>
          <?php } ?>
          <button type="button" class="mgv-media-menu-item is-active" data-mgv-tab="library" role="tab" aria-selected="true"><?php echo htmlspecialchars($library_label); ?></button>
        </div>
      </div>

      <div class="mgv-media-frame-content">
        <div class="mgv-media-tab-panel" data-mgv-panel="upload" hidden>
          <div class="mgv-uploader-window">
            <div class="mgv-uploader-inline">
              <div class="mgv-uploader-inline-content">
                <div class="mgv-upload-ui">
                  <h2 class="mgv-upload-instructions"><?php echo htmlspecialchars($drop_label); ?></h2>
                  <p class="mgv-upload-instructions-drop">or</p>
                  <button type="button" class="button mgv-upload-browse">Select Files</button>
                  <input type="file" class="mgv-upload-input" accept="<?php echo htmlspecialchars($upload_accept); ?>" multiple>
                </div>
                <p class="mgv-max-upload-size">Maximum upload file size: 50 MB.</p>
                <p class="mgv-upload-status" hidden></p>
              </div>
            </div>
          </div>
        </div>

        <div class="mgv-media-tab-panel is-active" data-mgv-panel="library">
          <div class="mgv-media-toolbar">
            <div class="mgv-media-toolbar-secondary">
              <span class="mgv-media-library-label"><?php echo htmlspecialchars($library_label); ?></span>
            </div>
            <div class="mgv-media-toolbar-primary search-form">
              <label class="media-search-input-label" for="mgv-media-search-input">Search</label>
              <input type="search" id="mgv-media-search-input" class="mgv-media-search" placeholder="<?php echo htmlspecialchars($search_placeholder); ?>">
            </div>
          </div>
          <div class="mgv-attachments-browser">
            <ul class="mgv-attachments" id="mgv-media-attachments"></ul>
            <div class="mgv-media-empty" hidden><?php echo htmlspecialchars($empty_label); ?></div>
            <div class="mgv-media-load-more" id="mgv-media-load-more">
              <span class="spinner" hidden></span>
              <span class="mgv-media-load-text"></span>
            </div>
            <div class="mgv-media-sentinel" id="mgv-media-sentinel"></div>
          </div>
        </div>

        <div class="mgv-media-sidebar">
          <div class="mgv-attachment-details" hidden>
            <h2>Attachment Details</h2>
            <div class="mgv-attachment-info">
              <div class="mgv-thumbnail mgv-thumbnail-sidebar">
                <img src="" alt="" class="mgv-sidebar-preview">
              </div>
              <div class="mgv-details">
                <div class="mgv-filename"></div>
                <div class="mgv-uploaded"></div>
                <div class="mgv-dimensions"></div>
                <a class="mgv-view-attachment" href="#" target="_blank" rel="noopener">View attachment page</a>
              </div>
            </div>
            <label class="mgv-setting">
              <span class="name">Title</span>
              <input type="text" class="mgv-sidebar-title" readonly>
            </label>
            <label class="mgv-setting">
              <span class="name">Caption</span>
              <textarea class="mgv-sidebar-caption" readonly></textarea>
            </label>
            <label class="mgv-setting">
              <span class="name">Description</span>
              <textarea class="mgv-sidebar-description" readonly></textarea>
            </label>
            <label class="mgv-setting">
              <span class="name">File URL</span>
              <input type="text" class="mgv-sidebar-url" readonly onclick="this.select();">
            </label>
          </div>
          <div class="mgv-attachment-details-empty">
            Select an item to view details.
          </div>
        </div>
      </div>

      <div class="mgv-media-frame-toolbar">
        <div class="mgv-media-toolbar">
          <div class="mgv-media-toolbar-secondary">
            <div class="mgv-media-selection">
              <span class="mgv-selection-count"></span>
            </div>
          </div>
          <div class="mgv-media-toolbar-primary">
            <button type="button" class="button button-primary button-large mgv-media-insert" disabled>Insert</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script type="text/javascript">
(function($) {
  var cfg = {
    kind: <?php echo json_encode($media_kind); ?>,
    selectType: <?php echo json_encode($select_type); ?>,
    hiddenId: <?php echo json_encode($field_id); ?>,
    siteFolder: <?php echo json_encode($site_folder); ?>,
    insertCallback: <?php echo json_encode($insert_callback); ?>,
    insertType: <?php echo json_encode($insert_type); ?>,
    loadUrl: <?php echo json_encode($load_url); ?>,
    uploadUrl: <?php echo json_encode($upload_url); ?>,
    pageSize: 24
  };

  var $root = $('#mediaLibraryModel');
  var $pane = $root.find('.mgv-attachments-browser');
  var $grid = $root.find('#mgv-media-attachments');
  var $empty = $root.find('.mgv-media-empty');
  var $loadMore = $root.find('#mgv-media-load-more');
  var $spinner = $loadMore.find('.spinner');
  var $loadText = $loadMore.find('.mgv-media-load-text');
  var $insert = $root.find('.mgv-media-insert');
  var $count = $root.find('.mgv-selection-count');
  var start = 0;
  var loading = false;
  var hasMore = true;
  var libraryLoaded = false;
  var searchTerm = '';
  var searchTimer = null;
  var selected = {};
  var thumbObserver = null;
  var pageObserver = null;
  var initialLoadDone = false;

  function currentHidden() {
    var $field = $('#' + cfg.hiddenId);
    if (!$field.length && cfg.kind === 'image') {
      $field = $('#image_id');
    }
    if (!$field.length && cfg.kind === 'video') {
      $field = $('#video_id, .video_id').first();
    }
    if (!$field.length && cfg.kind === 'doc') {
      $field = $('#doc_id, .doc_id').first();
    }
    return $field;
  }

  function selectedIds() {
    return Object.keys(selected);
  }

  function syncHiddenField() {
    var ids = selectedIds();
    var $field = currentHidden();
    if (!$field.length) {
      return;
    }
    if (cfg.selectType === 'single') {
      $field.val(ids.length ? ids[0] : '');
    } else {
      $field.val(ids.join(','));
      if (cfg.kind === 'image') {
        $('.image_id').val(ids.join(','));
      }
      if (cfg.kind === 'video') {
        $('.video_id').val(ids.join(','));
      }
      if (cfg.kind === 'doc') {
        $('.doc_id').val(ids.join(','));
      }
    }
  }

  function updateSelectionUi() {
    var ids = selectedIds();
    $grid.find('.mgv-attachment').each(function() {
      var id = String($(this).data('id'));
      var isSelected = !!selected[id];
      $(this).toggleClass('is-selected', isSelected).attr('aria-checked', isSelected ? 'true' : 'false');
    });
    $insert.prop('disabled', ids.length === 0);
    $count.text(ids.length ? (ids.length + (ids.length === 1 ? ' item selected' : ' items selected')) : '');
    if (ids.length) {
      fillSidebar(selected[ids[ids.length - 1]]);
    } else {
      $root.find('.mgv-attachment-details').attr('hidden', true);
      $root.find('.mgv-attachment-details-empty').show();
    }
  }

  function fillSidebar(item) {
    if (!item) {
      return;
    }
    var $details = $root.find('.mgv-attachment-details');
    $root.find('.mgv-attachment-details-empty').hide();
    $details.removeAttr('hidden');
    $details.find('.mgv-sidebar-preview').attr('src', item.thumb || item.url).attr('alt', item.title || '');
    $details.find('.mgv-filename').text(item.filename || item.title || '');
    $details.find('.mgv-uploaded').text(item.date ? ('Uploaded on: ' + item.date) : '');
    $details.find('.mgv-dimensions').text((item.width && item.height) ? (item.width + ' by ' + item.height + ' pixels') : '');
    $details.find('.mgv-view-attachment').attr('href', item.url || item.thumb || '#');
    $details.find('.mgv-sidebar-title').val(item.title || '');
    $details.find('.mgv-sidebar-caption').val(item.caption || '');
    $details.find('.mgv-sidebar-description').val(item.description || '');
    $details.find('.mgv-sidebar-url').val(item.url || item.thumb || '');
  }

  function itemFromEl($el) {
    return {
      id: String($el.data('id')),
      url: $el.attr('data-url') || '',
      thumb: $el.attr('data-thumb') || '',
      title: $el.attr('data-title') || '',
      filename: $el.attr('data-filename') || '',
      date: $el.attr('data-date') || '',
      width: $el.attr('data-width') || '',
      height: $el.attr('data-height') || '',
      caption: $el.attr('data-caption') || '',
      description: $el.attr('data-description') || ''
    };
  }

  function toggleSelect($el) {
    var item = itemFromEl($el);
    if (cfg.selectType === 'single') {
      selected = {};
      selected[item.id] = item;
    } else if (selected[item.id]) {
      delete selected[item.id];
    } else {
      selected[item.id] = item;
    }
    syncHiddenField();
    updateSelectionUi();
  }

  function observeThumbs() {
    if (!('IntersectionObserver' in window)) {
      $grid.find('img.mgv-lazy-thumb[data-src]').each(function() {
        this.src = this.getAttribute('data-src');
        this.removeAttribute('data-src');
      });
      return;
    }
    if (!thumbObserver) {
      thumbObserver = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
          if (!entry.isIntersecting) {
            return;
          }
          var img = entry.target;
          var src = img.getAttribute('data-src');
          if (src) {
            img.src = src;
            img.removeAttribute('data-src');
          }
          thumbObserver.unobserve(img);
        });
      }, { root: $pane.get(0), rootMargin: '120px 0px', threshold: 0.01 });
    }
    $grid.find('img.mgv-lazy-thumb[data-src]').each(function() {
      thumbObserver.observe(this);
    });
  }

  function setLoadingState(isLoading, message) {
    loading = isLoading;
    $spinner.prop('hidden', !isLoading);
    $loadText.text(message || '');
  }

  function loadPage(reset) {
    if (loading || (!hasMore && !reset)) {
      return;
    }
    if (reset) {
      start = 0;
      hasMore = true;
      initialLoadDone = false;
      $grid.empty();
      $empty.attr('hidden', true);
    }
    setLoadingState(true, 'Loading media…');
    $.ajax({
      url: cfg.loadUrl,
      method: 'POST',
      dataType: 'json',
      cache: false,
      data: {
        limit: cfg.pageSize,
        start: start,
        search: searchTerm
      }
    }).done(function(response) {
      var html = response && response.html ? response.html : '';
      var count = response && typeof response.count !== 'undefined' ? parseInt(response.count, 10) : 0;
      if (html) {
        $grid.append(html);
      }
      start += count;
      hasMore = !!(response && response.has_more);
      libraryLoaded = true;
      initialLoadDone = true;
      if (!$grid.children().length) {
        $empty.removeAttr('hidden');
      }
      observeThumbs();
      updateSelectionUi();
      setLoadingState(false, '');
      bindInfiniteScroll();
      maybeFillViewport();
    }).fail(function() {
      setLoadingState(false, 'Could not load media.');
    });
  }

  function maybeFillViewport() {
    window.requestAnimationFrame(function() {
      var pane = $pane.get(0);
      if (!pane || pane.clientHeight < 100) {
        return;
      }
      if (hasMore && !loading && pane.scrollHeight <= pane.clientHeight + 8) {
        loadPage(false);
      }
    });
  }

  function bindInfiniteScroll() {
    if (!initialLoadDone) {
      return;
    }
    var sentinel = $root.find('#mgv-media-sentinel').get(0);
    $pane.off('scroll.mgvMedia').on('scroll.mgvMedia', function() {
      if ($pane.scrollTop() + $pane.innerHeight() >= $pane.get(0).scrollHeight - 80) {
        loadPage(false);
      }
    });
    if (!sentinel || !('IntersectionObserver' in window)) {
      return;
    }
    if (pageObserver) {
      pageObserver.disconnect();
    }
    pageObserver = new IntersectionObserver(function(entries) {
      entries.forEach(function(entry) {
        if (entry.isIntersecting && $pane.scrollTop() > 0) {
          loadPage(false);
        }
      });
    }, { root: $pane.get(0), rootMargin: '80px 0px', threshold: 0 });
    pageObserver.observe(sentinel);
  }

  function showTab(tab) {
    $root.find('.mgv-media-menu-item').removeClass('is-active').attr('aria-selected', 'false');
    $root.find('.mgv-media-menu-item[data-mgv-tab="' + tab + '"]').addClass('is-active').attr('aria-selected', 'true');
    $root.find('.mgv-media-tab-panel').removeClass('is-active').attr('hidden', true);
    $root.find('.mgv-media-tab-panel[data-mgv-panel="' + tab + '"]').addClass('is-active').removeAttr('hidden');
    if (tab === 'library' && !libraryLoaded) {
      loadPage(true);
    }
  }

  function uploadFiles(fileList) {
    if (!cfg.uploadUrl || !fileList || !fileList.length) {
      return;
    }
    var files = Array.prototype.slice.call(fileList);
    var index = 0;
    var failed = 0;
    var $status = $root.find('.mgv-upload-status').removeAttr('hidden');
    function next() {
      if (index >= files.length) {
        $status.text(failed ? (failed + ' file' + (failed === 1 ? '' : 's') + ' failed to upload.') : 'Upload complete.');
        libraryLoaded = false;
        showTab('library');
        loadPage(true);
        return;
      }
      var file = files[index++];
      $status.text('Uploading ' + file.name + '…');
      var data = new FormData();
      data.append('file', file);
      $.ajax({
        url: cfg.uploadUrl,
        method: 'POST',
        data: data,
        processData: false,
        contentType: false
      }).done(function(response) {
        var payload = response;
        if (typeof response === 'string' && response !== '') {
          try {
            payload = JSON.parse(response);
          } catch (e) {
            payload = null;
          }
        }
        if (payload && payload.error) {
          failed += 1;
        }
      }).fail(function() {
        failed += 1;
      }).always(next);
    }
    next();
  }

  $root.on('click', '.mgv-media-menu-item', function() {
    showTab($(this).data('mgv-tab'));
  });

  $root.on('click', '.mgv-attachment', function(event) {
    event.preventDefault();
    toggleSelect($(this));
  });

  $root.on('keydown', '.mgv-attachment', function(event) {
    if (event.key === 'Enter' || event.key === ' ') {
      event.preventDefault();
      toggleSelect($(this));
    }
  });

  $root.find('.mgv-media-search').on('input', function() {
    var value = $.trim($(this).val());
    clearTimeout(searchTimer);
    searchTimer = setTimeout(function() {
      searchTerm = value;
      loadPage(true);
    }, 280);
  });

  $root.find('.mgv-upload-browse').on('click', function() {
    $root.find('.mgv-upload-input').trigger('click');
  });

  $root.find('.mgv-upload-input').on('change', function() {
    uploadFiles(this.files);
    this.value = '';
  });

  $root.find('.mgv-uploader-inline').on('dragover dragenter', function(event) {
    event.preventDefault();
    $(this).addClass('is-dragover');
  }).on('dragleave drop', function(event) {
    event.preventDefault();
    $(this).removeClass('is-dragover');
    if (event.type === 'drop' && event.originalEvent.dataTransfer) {
      uploadFiles(event.originalEvent.dataTransfer.files);
    }
  });

  $insert.on('click', function() {
    if (!selectedIds().length) {
      return;
    }
    syncHiddenField();
    var callback = window[cfg.insertCallback];
    if (typeof callback === 'function') {
      callback(cfg.insertType, cfg.hiddenId === 'image_id' || cfg.hiddenId === 'video_id' || cfg.hiddenId === 'doc_id' ? '' : cfg.hiddenId, cfg.siteFolder);
    }
    $root.closest('.modal').modal('hide');
  });

  window.selected_media_image = function(image_id, image_type, image_url) {
    var $el = $grid.find('.mgv-attachment[data-id="' + image_id + '"]');
    if ($el.length) {
      toggleSelect($el);
    }
  };
  window.selected_video = window.selected_media_image;
  window.selected_doc = window.selected_media_image;

  if (typeof window.preview_setting_media_image !== 'function') {
    window.preview_setting_media_image = function(image_type, image_hidden_id, site_folder) {
      var image_id = image_hidden_id ? $('#' + image_hidden_id).val() : $('#image_id').val();
      $.ajax({
        url: "<?php echo base_url(); ?>cms/image/preview_media_image/" + image_type + "/" + (site_folder || ''),
        type: 'post',
        data: { image_id: image_id },
        success: function(result) {
          if (image_hidden_id) {
            $('#preview_' + image_hidden_id).html(result);
          } else {
            $('#preview_image').html(result);
          }
        }
      });
    };
  }

  if (typeof window.preview_setting_video !== 'function') {
    window.preview_setting_video = function(video_type, video_hidden_id, site_folder) {
      var video_id = video_hidden_id ? $('#' + video_hidden_id).val() : $('#video_id').val();
      $.ajax({
        url: "<?php echo base_url(); ?>cms/video/preview_video_thumbnail/" + video_type + "/" + (site_folder || ''),
        type: 'post',
        data: { video_id: video_id },
        success: function(result) {
          if (video_hidden_id) {
            $('#preview_' + video_hidden_id).html(result);
          } else {
            $('#preview_video').html(result);
          }
        }
      });
    };
  }

  if (typeof window.preview_document !== 'function') {
    window.preview_document = function(doc_type, doc_hidden_id, site_folder) {
      var doc_id = doc_hidden_id ? $('#' + doc_hidden_id).val() : $('#doc_id').val();
      $.ajax({
        url: "<?php echo base_url(); ?>docs/docs/preview_doc_file/" + doc_type + "/" + (site_folder || ''),
        type: 'post',
        data: { doc_id: doc_id },
        success: function(result) {
          if (doc_hidden_id) {
            $('#preview_' + doc_hidden_id).html(result);
          } else {
            $('#preview_doc').html(result);
          }
        }
      });
    };
  }

  var $modal = $root.closest('.modal');
  $modal.off('shown.bs.modal.mgvMedia').on('shown.bs.modal.mgvMedia', function() {
    if (!libraryLoaded) {
      showTab('library');
    } else {
      observeThumbs();
      maybeFillViewport();
    }
  });
  if ($modal.hasClass('show') || $modal.is(':visible')) {
    showTab('library');
  }
})(jQuery);
</script>
