<?php
  if (empty($active_theme)) {
    $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
  }
  $menus_url = site_url('qm/site/'.$m_subdomain.'/cms/menus');
  $create_url = $menus_url.'?action=create';
  $title_column = !empty($title_column) ? $title_column : 'title_inter';
  $menus_data = !empty($menus_data) && is_array($menus_data) ? $menus_data : array();
  $nav_sources = !empty($nav_sources) ? $nav_sources : array();
  $menu_items_tree = !empty($menu_items_tree) ? $menu_items_tree : array();
  $create_menu = !empty($create_menu);
  $menu_id = !empty($menu_id) ? (int) $menu_id : 0;

  $mgv_nav_item_meta = function ($item) use ($nav_sources, $title_column) {
    $link = !empty($item->link) ? $item->link : '';
    if (!empty($item->link_type)) {
      return array('type' => 'Custom Link', 'original' => $link);
    }
    foreach ($nav_sources as $source) {
      if (empty($source['items'])) {
        continue;
      }
      foreach ($source['items'] as $source_item) {
        if ($source['kind'] === 'content') {
          $token = mgv_menu_permalink_token($source_item);
          $original = !empty($source_item->{$title_column}) ? $source_item->{$title_column} : (!empty($source_item->title_inter) ? $source_item->title_inter : '');
          if ($token === $link) {
            return array('type' => $source['title'], 'original' => $original);
          }
        } else {
          $token = mgv_menu_taxonomy_permalink_token($source_item, !empty($source['taxonomy_kind']) ? $source['taxonomy_kind'] : 'category');
          $original = !empty($source_item->taxonomy_content) ? $source_item->taxonomy_content : '';
          if ($token === $link) {
            return array('type' => $source['title'], 'original' => $original);
          }
        }
      }
    }
    return array('type' => 'Custom Link', 'original' => $link);
  };

  $mgv_nav_render_item = function ($item, $menu_id, $m_subdomain) use (&$mgv_nav_render_item, $mgv_nav_item_meta) {
    $meta = $mgv_nav_item_meta($item);
    $is_custom = ($meta['type'] === 'Custom Link');
    $children = !empty($item->children) ? $item->children : array();
    ?>
    <li class="dd-item mgv-nav-item" data-id="<?php echo (int) $item->id; ?>">
      <div class="mgv-nav-item-bar">
        <div class="dd-handle mgv-nav-item-handle">
          <span class="mgv-nav-item-title"><?php echo htmlspecialchars($item->title, ENT_QUOTES, 'UTF-8'); ?></span>
          <span class="mgv-nav-item-type"><?php echo htmlspecialchars($meta['type'], ENT_QUOTES, 'UTF-8'); ?></span>
        </div>
        <button type="button" class="mgv-nav-item-toggle dd-nodrag" aria-expanded="false" data-target="#mgv-nav-item-<?php echo (int) $item->id; ?>"></button>
      </div>
      <div class="mgv-nav-item-settings dd-nodrag" id="mgv-nav-item-<?php echo (int) $item->id; ?>" hidden>
        <div class="mgv-nav-field">
          <label for="mgv-nav-title-<?php echo (int) $item->id; ?>">Navigation Label</label>
          <input type="text" class="form-control" id="mgv-nav-title-<?php echo (int) $item->id; ?>" name="menu_item[<?php echo (int) $item->id; ?>][title]" value="<?php echo htmlspecialchars($item->title, ENT_QUOTES, 'UTF-8'); ?>">
        </div>
        <?php if ($is_custom) { ?>
        <div class="mgv-nav-field">
          <label for="mgv-nav-link-<?php echo (int) $item->id; ?>">URL</label>
          <input type="text" class="form-control" id="mgv-nav-link-<?php echo (int) $item->id; ?>" name="menu_item[<?php echo (int) $item->id; ?>][link]" value="<?php echo htmlspecialchars($item->link, ENT_QUOTES, 'UTF-8'); ?>">
        </div>
        <?php } else { ?>
        <p class="mgv-nav-original">Original: <a href="<?php echo htmlspecialchars($item->link, ENT_QUOTES, 'UTF-8'); ?>" target="_blank" rel="noopener"><?php echo htmlspecialchars($meta['original'], ENT_QUOTES, 'UTF-8'); ?></a></p>
        <?php } ?>
        <label class="mgv-nav-check">
          <input type="checkbox" name="menu_item[<?php echo (int) $item->id; ?>][open_in_new_tab]" value="1" <?php echo !empty($item->open_in_new_tab) ? 'checked' : ''; ?>>
          Open link in a new tab
        </label>
        <div class="mgv-nav-item-actions">
          <button type="button" class="mgv-nav-remove" data-url="<?php echo site_url('qm/site/'.$m_subdomain.'/cms/menu-item/delete/'.$menu_id.'/'.$item->id); ?>">Remove</button>
          <span class="mgv-nav-sep">|</span>
          <button type="button" class="mgv-nav-cancel">Cancel</button>
        </div>
      </div>
      <?php if (!empty($children)) { ?>
      <ol class="dd-list">
        <?php foreach ($children as $child_item) { $mgv_nav_render_item($child_item, $menu_id, $m_subdomain); } ?>
      </ol>
      <?php } ?>
    </li>
    <?php
  };
?>
      <div class="main-content">
        <section class="section">
          <div class="section-body">
            <div class="row">
              <div class="col-12">
                <div class="card mgv-settings-card">
                  <div class="card-header">
                    <h4><?php echo lang('cms_nav_menu_list_title'); ?></h4>
                  </div>
                  <div class="card-body">
                  <div class="row mgv-settings-layout">
                    <?php $this->load->view(ADMIN_THEME_PREFIX.$active_theme.'/qmcore/settings_nav'); ?>
                    <div class="col-lg-9 col-md-8 mgv-settings-content">
                      <div class="mgv-nav-menus">
                        <div class="mgv-nav-manage">
                          <?php if (!empty($menus_data)) { ?>
                          <form method="get" action="<?php echo $menus_url; ?>" class="mgv-nav-select-form">
                            <label for="mgv-nav-menu-select">Select a menu to edit:</label>
                            <select id="mgv-nav-menu-select" name="menu_id">
                              <?php foreach ($menus_data as $menu_row) { ?>
                              <option value="<?php echo (int) $menu_row->id; ?>" <?php echo (!$create_menu && (int) $menu_row->id === $menu_id) ? 'selected' : ''; ?>><?php echo htmlspecialchars($menu_row->menu_name, ENT_QUOTES, 'UTF-8'); ?></option>
                              <?php } ?>
                            </select>
                            <button type="submit" class="btn btn-secondary">Select</button>
                          </form>
                          <span class="mgv-nav-or">or</span>
                          <?php } ?>
                          <?php if ($create_menu) { ?>
                          <a href="<?php echo $menus_url; ?>">edit your current menu</a>
                          <?php } else { ?>
                          <a href="<?php echo $create_url; ?>">create a new menu</a>
                          <?php } ?>
                        </div>

                        <?php if ($create_menu) { ?>
                        <div class="mgv-nav-create">
                          <h2>Create a new menu</h2>
                          <p>Give your menu a name, then click Create Menu.</p>
                          <form id="add_form_menu" class="mgv-nav-create-form">
                            <div class="mgv-nav-field">
                              <label for="menu_name"><?php echo lang('cms_nav_field_menu_name'); ?></label>
                              <input type="text" id="menu_name" name="menu_name" class="form-control" required>
                            </div>
                            <button type="button" class="btn btn-primary qm_submit_btn" onclick="add_update_image_details('add_form_menu','<?php echo site_url('qm/site/'.$m_subdomain.'/cms/menu/add-new'); ?>')">Create Menu</button>
                          </form>
                        </div>
                        <?php } else { ?>
                        <div class="mgv-nav-editor">
                          <div class="mgv-nav-add">
                            <h2>Add menu items</h2>
                            <?php
                              $first_source = TRUE;
                              foreach ($nav_sources as $source) {
                                $panel_id = 'mgv-nav-source-'.$source['id'];
                            ?>
                            <div class="mgv-nav-accordion<?php echo $first_source ? ' is-open' : ''; ?>">
                              <button type="button" class="mgv-nav-accordion-toggle" aria-expanded="<?php echo $first_source ? 'true' : 'false'; ?>"><?php echo htmlspecialchars($source['title'], ENT_QUOTES, 'UTF-8'); ?></button>
                              <div class="mgv-nav-accordion-body" id="<?php echo $panel_id; ?>">
                                <?php if ($source['kind'] === 'content') { ?>
                                <form id="mgv-nav-form-<?php echo htmlspecialchars($source['id'], ENT_QUOTES, 'UTF-8'); ?>">
                                  <div class="mgv-nav-checklist">
                                    <?php if (!empty($source['items'])) { foreach ($source['items'] as $content_item) {
                                      $item_title = !empty($content_item->{$title_column}) ? $content_item->{$title_column} : (!empty($content_item->title_inter) ? $content_item->title_inter : '');
                                      $item_depth = !empty($content_item->page_depth) ? (int) $content_item->page_depth : 0;
                                    ?>
                                    <label class="mgv-nav-check">
                                      <input type="hidden" name="content_title[<?php echo (int) $content_item->id; ?>]" value="<?php echo htmlspecialchars($item_title, ENT_QUOTES, 'UTF-8'); ?>">
                                      <input type="checkbox" class="mgv-nav-source-item" name="content_url[<?php echo (int) $content_item->id; ?>]" value="<?php echo htmlspecialchars(mgv_menu_permalink_token($content_item), ENT_QUOTES, 'UTF-8'); ?>">
                                      <?php echo str_repeat('&mdash; ', $item_depth).htmlspecialchars($item_title, ENT_QUOTES, 'UTF-8'); ?>
                                    </label>
                                    <?php } } else { ?>
                                    <p class="mgv-nav-empty">No items.</p>
                                    <?php } ?>
                                  </div>
                                  <div class="mgv-nav-add-actions">
                                    <?php if (!empty($source['items'])) { ?>
                                    <label class="mgv-nav-check"><input type="checkbox" class="mgv-nav-select-all"> Select All</label>
                                    <?php } ?>
                                    <button type="button" class="btn btn-secondary mgv-nav-add-selected" data-form="mgv-nav-form-<?php echo htmlspecialchars($source['id'], ENT_QUOTES, 'UTF-8'); ?>" data-url="<?php echo site_url('qm/site/'.$m_subdomain.'/cms/menu-item/add-new-menu-item-content-type/'.$menu_id); ?>">Add to Menu</button>
                                  </div>
                                </form>
                                <?php } else { ?>
                                <form id="mgv-nav-form-<?php echo htmlspecialchars($source['id'], ENT_QUOTES, 'UTF-8'); ?>">
                                  <div class="mgv-nav-checklist">
                                    <?php if (!empty($source['items'])) { foreach ($source['items'] as $taxonomy_item) { ?>
                                    <label class="mgv-nav-check">
                                      <input type="hidden" name="taxonomy_title[<?php echo (int) $taxonomy_item->id; ?>]" value="<?php echo htmlspecialchars($taxonomy_item->taxonomy_content, ENT_QUOTES, 'UTF-8'); ?>">
                                      <input type="checkbox" class="mgv-nav-source-item" name="taxonomy_url[<?php echo (int) $taxonomy_item->id; ?>]" value="<?php echo htmlspecialchars(mgv_menu_taxonomy_permalink_token($taxonomy_item, $source['taxonomy_kind']), ENT_QUOTES, 'UTF-8'); ?>">
                                      <?php echo htmlspecialchars($taxonomy_item->taxonomy_content, ENT_QUOTES, 'UTF-8'); ?>
                                    </label>
                                    <?php } } else { ?>
                                    <p class="mgv-nav-empty">No items.</p>
                                    <?php } ?>
                                  </div>
                                  <div class="mgv-nav-add-actions">
                                    <?php if (!empty($source['items'])) { ?>
                                    <label class="mgv-nav-check"><input type="checkbox" class="mgv-nav-select-all"> Select All</label>
                                    <?php } ?>
                                    <button type="button" class="btn btn-secondary mgv-nav-add-selected" data-form="mgv-nav-form-<?php echo htmlspecialchars($source['id'], ENT_QUOTES, 'UTF-8'); ?>" data-url="<?php echo site_url('qm/site/'.$m_subdomain.'/cms/menu-item/add-new-menu-item-taxonomy/'.$menu_id); ?>">Add to Menu</button>
                                  </div>
                                </form>
                                <?php } ?>
                              </div>
                            </div>
                            <?php $first_source = FALSE; } ?>

                            <div class="mgv-nav-accordion">
                              <button type="button" class="mgv-nav-accordion-toggle" aria-expanded="false">Custom Links</button>
                              <div class="mgv-nav-accordion-body">
                                <form id="mgv-nav-custom-link">
                                  <input type="hidden" name="menu_id" value="<?php echo (int) $menu_id; ?>">
                                  <input type="hidden" name="parent_id" value="0">
                                  <input type="hidden" name="icon_class" value="">
                                  <div class="mgv-nav-field">
                                    <label for="mgv-nav-custom-url">URL</label>
                                    <input type="text" id="mgv-nav-custom-url" name="link" class="form-control" value="https://">
                                  </div>
                                  <div class="mgv-nav-field">
                                    <label for="mgv-nav-custom-title">Link Text</label>
                                    <input type="text" id="mgv-nav-custom-title" name="title" class="form-control">
                                  </div>
                                  <div class="mgv-nav-add-actions">
                                    <button type="button" class="btn btn-secondary" id="mgv-nav-add-custom" data-url="<?php echo site_url('qm/site/'.$m_subdomain.'/cms/menu-item/add-new/'.$menu_id); ?>">Add to Menu</button>
                                  </div>
                                </form>
                              </div>
                            </div>
                          </div>

                          <div class="mgv-nav-structure">
                            <h2>Menu structure</h2>
                            <form id="mgv-nav-save-form">
                              <div class="mgv-nav-structure-head">
                                <div class="mgv-nav-field">
                                  <label for="menu_name"><?php echo lang('cms_nav_field_menu_name'); ?></label>
                                  <input type="text" id="menu_name" name="menu_name" class="form-control" value="<?php echo !empty($menu_data->menu_name) ? htmlspecialchars($menu_data->menu_name, ENT_QUOTES, 'UTF-8') : ''; ?>">
                                </div>
                                <button type="button" class="btn btn-primary" id="mgv-nav-save-menu">Save Menu</button>
                              </div>
                              <p class="mgv-nav-structure-help">Drag each item into the order you prefer. Click the arrow on the right of the item to reveal additional configuration options.</p>
                              <div class="dd mgv-nav-nestable" id="mgv-nav-nestable">
                                <?php if (!empty($menu_items_tree)) { ?>
                                <ol class="dd-list">
                                  <?php foreach ($menu_items_tree as $menu_item) { $mgv_nav_render_item($menu_item, $menu_id, $m_subdomain); } ?>
                                </ol>
                                <?php } else { ?>
                                <div class="dd-empty mgv-nav-structure-empty">Add menu items from the column on the left.</div>
                                <?php } ?>
                              </div>
                              <div class="mgv-nav-structure-foot">
                                <button type="button" class="btn btn-primary" id="mgv-nav-save-menu-bottom">Save Menu</button>
                                <button type="button" class="mgv-nav-delete-menu" data-url="<?php echo site_url('qm/site/'.$m_subdomain.'/cms/menu/delete/'.$menu_id); ?>">Delete Menu</button>
                              </div>
                            </form>
                          </div>
                        </div>
                        <?php } ?>
                      </div>
                    </div>
                  </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
      </div>
<?php if (!$create_menu && !empty($menu_id)) { ?>
<script>
(function ($) {
  var saveUrl = '<?php echo site_url('qm/site/'.$m_subdomain.'/cms/menu/save/'.$menu_id); ?>';
  var editorUrl = '<?php echo $menus_url; ?>?menu_id=<?php echo (int) $menu_id; ?>';

  function mgvNavReload() {
    window.location.href = editorUrl;
  }

  function mgvNavPost(url, data, onSuccess) {
    $.ajax({
      url: url,
      type: 'POST',
      processData: false,
      contentType: false,
      dataType: 'JSON',
      data: data,
      success: function (response) {
        if (response.status == 400 || response.status == 401) {
          error_message(response.msg, response.msg_type, response.url || '');
          return;
        }
        if (typeof onSuccess === 'function') {
          onSuccess(response);
          return;
        }
        if (response.status == 200 || response.status == 201) {
          success_message(response.msg, response.msg_type);
          setTimeout(mgvNavReload, 700);
        }
      },
      error: function () {
        error_message('The menu could not be updated. Please try again.', 'izitoast');
      }
    });
  }

  function mgvNavSerializedMenu() {
    var $list = $('#mgv-nav-nestable');
    if (!$list.length || !$list.find('.dd-item').length || typeof $list.nestable !== 'function') {
      return '[]';
    }
    return window.JSON.stringify($list.nestable('serialize'));
  }

  function mgvNavSaveMenu() {
    var form = document.getElementById('mgv-nav-save-form');
    var data = new FormData(form);
    data.append('menu_data', mgvNavSerializedMenu());
    $('.btn-primary').addClass('btn-progress disabled');
    mgvNavPost(saveUrl, data, function (response) {
      $('.btn-primary').removeClass('btn-progress disabled');
      if (response.status == 201) {
        success_message(response.msg, response.msg_type, 1, response.url || editorUrl);
      }
    });
  }

  $(function () {
    $('.mgv-nav-accordion-toggle').on('click', function () {
      var $panel = $(this).closest('.mgv-nav-accordion');
      var open = $panel.hasClass('is-open');
      $panel.toggleClass('is-open', !open);
      $(this).attr('aria-expanded', open ? 'false' : 'true');
    });

    $('.mgv-nav-select-all').on('change', function () {
      $(this).closest('form').find('.mgv-nav-source-item').prop('checked', this.checked);
    });

    $('.mgv-nav-item-toggle').on('click', function (event) {
      event.preventDefault();
      event.stopPropagation();
      var $item = $(this).closest('.mgv-nav-item');
      var $settings = $($(this).data('target'));
      var open = $item.hasClass('is-open');
      $('.mgv-nav-item.is-open').not($item).removeClass('is-open').find('.mgv-nav-item-settings').attr('hidden', true);
      $('.mgv-nav-item-toggle').not(this).attr('aria-expanded', 'false');
      $item.toggleClass('is-open', !open);
      $(this).attr('aria-expanded', open ? 'false' : 'true');
      if (open) {
        $settings.attr('hidden', true);
      } else {
        $settings.removeAttr('hidden');
      }
    });

    $('.mgv-nav-cancel').on('click', function () {
      $(this).closest('.mgv-nav-item').removeClass('is-open').find('.mgv-nav-item-settings').attr('hidden', true);
      $(this).closest('.mgv-nav-item').find('.mgv-nav-item-toggle').attr('aria-expanded', 'false');
    });

    $('.mgv-nav-add-selected').on('click', function () {
      var form = document.getElementById($(this).data('form'));
      var $checked = $(form).find('.mgv-nav-source-item:checked');
      if (!$checked.length) {
        error_message('Select at least one item to add to the menu.', 'izitoast');
        return;
      }
      $(form).find('.mgv-nav-source-item').not(':checked').each(function () {
        $(this).closest('label').find('input[type="hidden"]').prop('disabled', true);
        $(this).prop('disabled', true);
      });
      mgvNavPost($(this).data('url'), new FormData(form));
    });

    $('#mgv-nav-add-custom').on('click', function () {
      var title = $.trim($('#mgv-nav-custom-title').val());
      var link = $.trim($('#mgv-nav-custom-url').val());
      if (!title || !link || link === 'https://') {
        error_message('Enter a URL and link text.', 'izitoast');
        return;
      }
      mgvNavPost($(this).data('url'), new FormData(document.getElementById('mgv-nav-custom-link')));
    });

    $('.mgv-nav-remove').on('click', function () {
      var url = $(this).data('url');
      swal({
        title: 'Remove this menu item?',
        text: 'The item will be removed from this menu.',
        icon: 'warning',
        buttons: true,
        dangerMode: true
      }).then(function (willDelete) {
        if (!willDelete) {
          return;
        }
        $.ajax({
          url: url,
          type: 'GET',
          dataType: 'JSON',
          success: function (response) {
            if (response.status == 200) {
              success_message(response.msg, response.msg_type);
              setTimeout(mgvNavReload, 700);
            } else {
              error_message(response.msg, response.msg_type, '');
            }
          }
        });
      });
    });

    $('.mgv-nav-delete-menu').on('click', function () {
      var url = $(this).data('url');
      swal({
        title: 'Delete this menu?',
        text: 'This menu and its items will be deleted.',
        icon: 'warning',
        buttons: true,
        dangerMode: true
      }).then(function (willDelete) {
        if (!willDelete) {
          return;
        }
        $.ajax({
          url: url,
          type: 'GET',
          dataType: 'JSON',
          success: function (response) {
            if (response.status == 201) {
              success_message(response.msg, response.msg_type, 1, response.url);
            } else {
              error_message(response.msg, response.msg_type, '');
            }
          }
        });
      });
    });

    $('#mgv-nav-save-menu, #mgv-nav-save-menu-bottom').on('click', mgvNavSaveMenu);

    if ($('#mgv-nav-nestable .dd-item').length) {
      $('#mgv-nav-nestable').nestable({
        maxDepth: 2,
        group: 1,
        handleClass: 'dd-handle'
      });
    }
  });
})(jQuery);
</script>
<?php } ?>
