<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card mgv-settings-card">
                        <div class="card-header">
                            <div>
                                <h4><?php echo !empty($page_title) ? $page_title : 'Permalinks'; ?></h4>
                                <p class="mgv-settings-card-lead">Choose how public page and post URLs are built. Saved permalinks open on the live site.</p>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row mgv-settings-layout">
                                <?php $this->load->view(ADMIN_THEME_PREFIX.$active_theme.'/qmcore/settings_nav'); ?>
                                <div class="col-lg-9 col-md-8 mgv-settings-content">
                                    <?php
                                      $examples = !empty($permalink_examples) ? $permalink_examples : mgv_permalink_example_urls();
                                      $structure = !empty($permalink_structure) ? $permalink_structure : 'post_name';
                                      $custom = !empty($permalink_custom) ? $permalink_custom : '/%postname%/';
                                      $category_base = !empty($permalink_category_base) ? $permalink_category_base : 'category';
                                      $tag_base = !empty($permalink_tag_base) ? $permalink_tag_base : 'tag';
                                      $origin = rtrim(mgv_absolute_url('/'), '/');
                                    ?>
                                    <form id="edit_form_permalinks" class="mgv-settings-form mgv-permalink-form">
                                        <h5 class="mgv-permalink-heading">Common Settings</h5>
                                        <div class="mgv-permalink-options">
                                            <label class="mgv-permalink-option">
                                                <input type="radio" name="permalink_structure" value="plain" <?php echo $structure === 'plain' ? 'checked' : ''; ?>>
                                                <span>
                                                    <strong>Plain</strong>
                                                    <code><?php echo htmlspecialchars($examples['plain']); ?></code>
                                                </span>
                                            </label>
                                            <label class="mgv-permalink-option">
                                                <input type="radio" name="permalink_structure" value="day_name" <?php echo $structure === 'day_name' ? 'checked' : ''; ?>>
                                                <span>
                                                    <strong>Day and name</strong>
                                                    <code><?php echo htmlspecialchars($examples['day_name']); ?></code>
                                                </span>
                                            </label>
                                            <label class="mgv-permalink-option">
                                                <input type="radio" name="permalink_structure" value="month_name" <?php echo $structure === 'month_name' ? 'checked' : ''; ?>>
                                                <span>
                                                    <strong>Month and name</strong>
                                                    <code><?php echo htmlspecialchars($examples['month_name']); ?></code>
                                                </span>
                                            </label>
                                            <label class="mgv-permalink-option">
                                                <input type="radio" name="permalink_structure" value="numeric" <?php echo $structure === 'numeric' ? 'checked' : ''; ?>>
                                                <span>
                                                    <strong>Numeric</strong>
                                                    <code><?php echo htmlspecialchars($examples['numeric']); ?></code>
                                                </span>
                                            </label>
                                            <label class="mgv-permalink-option">
                                                <input type="radio" name="permalink_structure" value="post_name" <?php echo $structure === 'post_name' ? 'checked' : ''; ?>>
                                                <span>
                                                    <strong>Post name</strong>
                                                    <code><?php echo htmlspecialchars($examples['post_name']); ?></code>
                                                </span>
                                            </label>
                                            <label class="mgv-permalink-option mgv-permalink-option-custom">
                                                <input type="radio" name="permalink_structure" value="custom" <?php echo $structure === 'custom' ? 'checked' : ''; ?>>
                                                <span>
                                                    <strong>Custom Structure</strong>
                                                    <span class="mgv-permalink-custom-row">
                                                        <span class="mgv-permalink-origin"><?php echo htmlspecialchars($origin); ?></span>
                                                        <input type="text" class="form-control" name="permalink_custom" id="permalink_custom" value="<?php echo htmlspecialchars($custom); ?>">
                                                    </span>
                                                    <small>Available tags: <code>%year%</code> <code>%monthnum%</code> <code>%day%</code> <code>%post_id%</code> <code>%postname%</code> <code>%category%</code> <code>%prefix%</code></small>
                                                </span>
                                            </label>
                                        </div>

                                        <h5 class="mgv-permalink-heading">Optional</h5>
                                        <p class="mgv-permalink-help">If you like, you may enter custom structures for your category and tag URLs here. For example, using <code>topics</code> as your category base would make category links like <code><?php echo htmlspecialchars($origin); ?>/topics/news/</code>.</p>
                                        <div class="mgv-settings-field">
                                            <label class="mgv-settings-field-label" for="category_base">Category base</label>
                                            <div class="mgv-settings-field-control">
                                                <input type="text" class="form-control" id="category_base" name="category_base" value="<?php echo htmlspecialchars($category_base); ?>" placeholder="category">
                                            </div>
                                        </div>
                                        <div class="mgv-settings-field">
                                            <label class="mgv-settings-field-label" for="tag_base">Tag base</label>
                                            <div class="mgv-settings-field-control">
                                                <input type="text" class="form-control" id="tag_base" name="tag_base" value="<?php echo htmlspecialchars($tag_base); ?>" placeholder="tag">
                                            </div>
                                        </div>
                                        <div class="mgv-settings-actions">
                                            <button type="button" class="btn btn-primary" id="mgv_save_permalinks">Save Changes</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<script type="text/javascript">
(function () {
  var saveBtn = document.getElementById('mgv_save_permalinks');
  if (!saveBtn) {
    return;
  }
  saveBtn.addEventListener('click', function () {
    var form = document.getElementById('edit_form_permalinks');
    var customInput = document.getElementById('permalink_custom');
    if (customInput) {
      customInput.disabled = false;
    }
    if (typeof add_update_image_details === 'function') {
      add_update_image_details('edit_form_permalinks', '<?php echo site_url('qm/site/'.$m_subdomain.'/setting/update-permalinks'); ?>');
    }
  });
  var customRadio = document.querySelector('input[name="permalink_structure"][value="custom"]');
  var customField = document.getElementById('permalink_custom');
  function syncCustomField() {
    if (!customField) {
      return;
    }
    var selected = document.querySelector('input[name="permalink_structure"]:checked');
    customField.disabled = !(selected && selected.value === 'custom');
  }
  document.querySelectorAll('input[name="permalink_structure"]').forEach(function (input) {
    input.addEventListener('change', syncCustomField);
  });
  if (customField) {
    customField.addEventListener('focus', function () {
      if (customRadio) {
        customRadio.checked = true;
        syncCustomField();
      }
    });
  }
  syncCustomField();
})();
</script>
