<?php
  $title_column = !empty($title_column) ? $title_column : 'title_inter';
  $published_post_count = isset($published_content_count) ? (int) $published_content_count : 0;
  $draft_post_count = isset($draft_content_count) ? (int) $draft_content_count : 0;
  $published_page_count = isset($published_page_count) ? (int) $published_page_count : 0;
  $approved_comment_count = isset($approved_comments_count) ? (int) $approved_comments_count : 0;
  $pending_comment_count = isset($comments_awaiting_count) ? (int) $comments_awaiting_count : 0;
  $total_comment_count = isset($total_comments_count) ? (int) $total_comments_count : 0;
  $posts_url = site_url('qm/site/'.$m_subdomain.'/cms/blogs');
  $pages_url = site_url('qm/site/'.$m_subdomain.'/cms/pages');
  $comments_url = site_url('qm/site/'.$m_subdomain.'/cms/comments');
  $settings_url = site_url('qm/site/'.$m_subdomain.'/settings');
  $add_post_url = site_url('qm/site/'.$m_subdomain.'/cms/blogs/add-new');
  $add_page_url = site_url('qm/site/'.$m_subdomain.'/cms/pages/add-new');
  $updates_url = site_url('qm/site/'.$m_subdomain.'/updates');
  $support_url = site_url('qm/site/'.$m_subdomain.'/support');
  $quick_draft_url = site_url('qm/site/'.$m_subdomain.'/dashboard/quick-draft');
  $site_home_url = base_url();
  $version = defined('PRODUCT_VERSION') ? PRODUCT_VERSION : SYS_VERSION;
  $theme_key = !empty($active_site_theme) ? strtolower($active_site_theme) : 'qm_bootstrap_5';
  $theme_label = ($theme_key === 'qm_bootstrap_5') ? 'Bootstrap 5' : ucwords(str_replace('_', ' ', $theme_key));
  $error_hits = isset($error_monitors_url_hits_count) ? (int) $error_monitors_url_hits_count : 0;
  $error_logs = isset($error_monitors_log_count_count) ? (int) $error_monitors_log_count_count : 0;
  $site_health_ok = ($error_hits === 0 && $error_logs === 0);
  $content_title = function ($row) use ($title_column) {
    if (!empty($row->{$title_column})) {
      return $row->{$title_column};
    }
    if (!empty($row->title_inter)) {
      return $row->title_inter;
    }
    return '(no title)';
  };
  $format_date = function ($value) {
    if (empty($value)) {
      return '';
    }
    return date('M j, Y', strtotime($value));
  };
?>
<div class="main-content">
  <section class="section mgv-dashboard">
    <div class="mgv-dashboard-heading">
      <h1 class="mgv-wrap-title"><?php echo lang('nav_site_dashboard'); ?></h1>
      <button type="button" class="mgv-screen-options-toggle" id="mgv-screen-options-toggle" aria-expanded="false" aria-controls="mgv-screen-options">Screen Options</button>
    </div>

    <div class="mgv-screen-options" id="mgv-screen-options" hidden>
      <fieldset>
        <legend>Screen Options</legend>
        <div class="mgv-screen-options-list">
          <label><input type="checkbox" data-widget="welcome" checked> Welcome</label>
          <label><input type="checkbox" data-widget="right_now" checked> At a Glance</label>
          <label><input type="checkbox" data-widget="activity" checked> Activity</label>
          <label><input type="checkbox" data-widget="site_health" checked> Site Health Status</label>
          <label><input type="checkbox" data-widget="quick_draft" checked> Quick Draft</label>
          <label><input type="checkbox" data-widget="news" checked> MGV Site News</label>
          <label><input type="checkbox" data-widget="todo" checked> To Do List</label>
        </div>
      </fieldset>
    </div>

    <div id="dashboard-widgets-wrap">
      <div class="welcome-panel postbox" id="welcome" data-widget="welcome">
        <div class="welcome-panel-content">
          <button type="button" class="handlediv welcome-panel-close" aria-expanded="true"><span class="toggle-indicator" aria-hidden="true"></span><span class="screen-reader-text">Toggle panel: Welcome</span></button>
          <h2>Welcome to MGV Site!</h2>
          <p class="about-description">We’ve assembled some links to get you started:</p>
          <div class="welcome-panel-column-container">
            <div class="welcome-panel-column">
              <h3>Get Started</h3>
              <a class="button button-primary button-hero" href="<?php echo $settings_url; ?>">Customize Your Site</a>
              <p>or, <a href="<?php echo $settings_url; ?>">change your site settings</a></p>
            </div>
            <div class="welcome-panel-column">
              <h3>Next Steps</h3>
              <ul>
                <li><a href="<?php echo $add_page_url; ?>">Add a new page</a></li>
                <li><a href="<?php echo $add_post_url; ?>">Write your first blog post</a></li>
                <li><a href="<?php echo $pages_url; ?>">Manage pages</a></li>
              </ul>
            </div>
            <div class="welcome-panel-column welcome-panel-last">
              <h3>More Actions</h3>
              <ul>
                <li><a href="<?php echo $site_home_url; ?>" target="_blank" rel="noopener noreferrer">View your site</a></li>
                <li><a href="<?php echo $updates_url; ?>">Check for updates</a></li>
                <li><a href="<?php echo $support_url; ?>">Get support</a></li>
              </ul>
            </div>
          </div>
        </div>
      </div>

      <div id="dashboard-widgets" class="metabox-holder">
        <div class="postbox-container">
          <div class="meta-box-sortables">
            <div class="postbox" id="dashboard_right_now" data-widget="right_now">
              <div class="postbox-header">
                <h2 class="hndle">At a Glance</h2>
                <button type="button" class="handlediv" aria-expanded="true"><span class="toggle-indicator" aria-hidden="true"></span><span class="screen-reader-text">Toggle panel: At a Glance</span></button>
              </div>
              <div class="inside">
                <div class="main">
                  <ul>
                    <li class="post-count"><a href="<?php echo $posts_url; ?>"><?php echo $published_post_count; ?> <?php echo ($published_post_count === 1) ? 'Post' : 'Posts'; ?></a></li>
                    <li class="page-count"><a href="<?php echo $pages_url; ?>"><?php echo $published_page_count; ?> <?php echo ($published_page_count === 1) ? 'Page' : 'Pages'; ?></a></li>
                    <li class="comment-count"><a href="<?php echo $comments_url; ?>"><?php echo $total_comment_count; ?> <?php echo ($total_comment_count === 1) ? 'Comment' : 'Comments'; ?></a></li>
                    <?php if ($pending_comment_count > 0) { ?>
                    <li class="comment-mod-count"><a href="<?php echo $comments_url; ?>?comment_status=pending"><?php echo $pending_comment_count; ?> in moderation</a></li>
                    <?php } ?>
                    <?php if ($draft_post_count > 0) { ?>
                    <li class="draft-count"><a href="<?php echo $posts_url; ?>"><?php echo $draft_post_count; ?> <?php echo ($draft_post_count === 1) ? 'Draft' : 'Drafts'; ?></a></li>
                    <?php } ?>
                  </ul>
                </div>
                <p id="wp-version-message">
                  MGV Site <?php echo htmlspecialchars($version, ENT_QUOTES, 'UTF-8'); ?> running <?php echo htmlspecialchars($theme_label, ENT_QUOTES, 'UTF-8'); ?> theme.
                </p>
              </div>
            </div>

            <div class="postbox" id="dashboard_activity" data-widget="activity">
              <div class="postbox-header">
                <h2 class="hndle">Activity</h2>
                <button type="button" class="handlediv" aria-expanded="true"><span class="toggle-indicator" aria-hidden="true"></span><span class="screen-reader-text">Toggle panel: Activity</span></button>
              </div>
              <div class="inside">
                <div id="activity-widget">
                  <div id="published-posts" class="activity-block">
                    <h3>Recently Published</h3>
                    <?php if (!empty($recent_published)) { ?>
                      <ul>
                        <?php foreach ($recent_published as $published_item) { ?>
                        <li>
                          <span><?php echo htmlspecialchars($format_date($published_item->created_at), ENT_QUOTES, 'UTF-8'); ?></span>
                          <a href="<?php echo site_url('qm/site/'.$m_subdomain.'/cms/blogs/manage/'.$published_item->id); ?>"><?php echo htmlspecialchars($content_title($published_item), ENT_QUOTES, 'UTF-8'); ?></a>
                        </li>
                        <?php } ?>
                      </ul>
                    <?php } else { ?>
                      <p>No published posts yet.</p>
                    <?php } ?>
                  </div>

                  <div id="latest-comments" class="activity-block">
                    <h3>Recent Comments</h3>
                    <?php if (!empty($recent_comments)) { ?>
                      <ul id="the-comment-list">
                        <?php foreach ($recent_comments as $comment_item) { ?>
                        <li class="comment-item" data-comment-id="<?php echo (int) $comment_item->id; ?>">
                          <div class="dashboard-comment-wrap">
                            <p class="comment-meta">
                              From <strong><?php echo htmlspecialchars(!empty($comment_item->name) ? $comment_item->name : 'Anonymous', ENT_QUOTES, 'UTF-8'); ?></strong>
                              on
                              <a href="<?php echo site_url('qm/site/'.$m_subdomain.'/cms/'.strtolower(!empty($comment_item->content_type_key) ? $comment_item->content_type_key : 'blogs').'/manage/'.(int) $comment_item->content_id); ?>"><?php echo htmlspecialchars(!empty($comment_item->title_inter) ? $comment_item->title_inter : 'content', ENT_QUOTES, 'UTF-8'); ?></a>
                            </p>
                            <blockquote><p><?php echo htmlspecialchars(!empty($comment_item->comment) ? $comment_item->comment : '', ENT_QUOTES, 'UTF-8'); ?></p></blockquote>
                            <p class="row-actions">
                              <?php if ((string) $comment_item->status === '0') { ?>
                                <a href="javascript:void(0)" class="mgv-comment-status" data-id="<?php echo (int) $comment_item->id; ?>" data-status="1">Approve</a>
                              <?php } else { ?>
                                <a href="javascript:void(0)" class="mgv-comment-status" data-id="<?php echo (int) $comment_item->id; ?>" data-status="0">Unapprove</a>
                              <?php } ?>
                              | <a href="<?php echo $comments_url; ?>">View</a>
                            </p>
                          </div>
                        </li>
                        <?php } ?>
                      </ul>
                    <?php } else { ?>
                      <p>No comments yet.</p>
                    <?php } ?>
                  </div>
                </div>
              </div>
            </div>

            <div class="postbox" id="dashboard_site_health" data-widget="site_health">
              <div class="postbox-header">
                <h2 class="hndle">Site Health Status</h2>
                <button type="button" class="handlediv" aria-expanded="true"><span class="toggle-indicator" aria-hidden="true"></span><span class="screen-reader-text">Toggle panel: Site Health Status</span></button>
              </div>
              <div class="inside">
                <div class="site-health-progress-wrapper <?php echo $site_health_ok ? 'health-good' : 'health-warning'; ?>">
                  <div class="site-health-progress-label">
                    <?php echo $site_health_ok ? 'Good' : 'Should be improved'; ?>
                  </div>
                </div>
                <div class="site-health-details">
                  <p>
                    <?php if ($site_health_ok) { ?>
                      Your site is looking healthy. No 404 errors are currently recorded.
                    <?php } else { ?>
                      Your site has recorded <?php echo $error_hits; ?> 404 URL <?php echo ($error_hits === 1) ? 'hit' : 'hits'; ?> and <?php echo $error_logs; ?> log <?php echo ($error_logs === 1) ? 'entry' : 'entries'; ?>.
                    <?php } ?>
                  </p>
                  <?php
                    $is_allow = is_action_allow('p_404_error_monitor');
                    if (!empty($is_allow) && $is_allow == 1) {
                  ?>
                  <p class="site-health-view-more">
                    <a href="<?php echo site_url('qm/site/'.$m_subdomain.'/error-url-hits'); ?>">URL Hits</a>
                    ·
                    <a href="<?php echo site_url('qm/site/'.$m_subdomain.'/error-url-logs'); ?>">Log Count</a>
                  </p>
                  <?php } ?>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="postbox-container">
          <div class="meta-box-sortables">
            <div class="postbox" id="dashboard_quick_press" data-widget="quick_draft">
              <div class="postbox-header">
                <h2 class="hndle">Quick Draft</h2>
                <button type="button" class="handlediv" aria-expanded="true"><span class="toggle-indicator" aria-hidden="true"></span><span class="screen-reader-text">Toggle panel: Quick Draft</span></button>
              </div>
              <div class="inside">
                <form id="mgv-quick-draft" method="post">
                  <div class="input-text-wrap">
                    <label for="quick-draft-title" class="screen-reader-text">Title</label>
                    <input type="text" name="title" id="quick-draft-title" placeholder="Title" autocomplete="off">
                  </div>
                  <div class="textarea-wrap">
                    <label for="quick-draft-content" class="screen-reader-text">Content</label>
                    <textarea name="content" id="quick-draft-content" placeholder="What’s on your mind?" rows="4"></textarea>
                  </div>
                  <p class="submit">
                    <button type="submit" class="button button-primary" id="save-post">Save Draft</button>
                    <span class="spinner" id="mgv-quick-draft-spinner" hidden></span>
                  </p>
                </form>
                <?php if (!empty($recent_drafts)) { ?>
                <div class="drafts">
                  <h3>Your Recent Drafts</h3>
                  <ul>
                    <?php foreach ($recent_drafts as $draft_item) { ?>
                    <li>
                      <div class="draft-title">
                        <a href="<?php echo site_url('qm/site/'.$m_subdomain.'/cms/blogs/manage/'.$draft_item->id); ?>"><?php echo htmlspecialchars($content_title($draft_item), ENT_QUOTES, 'UTF-8'); ?></a>
                        <time><?php echo htmlspecialchars($format_date($draft_item->created_at), ENT_QUOTES, 'UTF-8'); ?></time>
                      </div>
                    </li>
                    <?php } ?>
                  </ul>
                  <p class="view-all"><a href="<?php echo $posts_url; ?>">View all drafts</a></p>
                </div>
                <?php } ?>
              </div>
            </div>

            <div class="postbox" id="dashboard_primary" data-widget="news">
              <div class="postbox-header">
                <h2 class="hndle">MGV Site News</h2>
                <button type="button" class="handlediv" aria-expanded="true"><span class="toggle-indicator" aria-hidden="true"></span><span class="screen-reader-text">Toggle panel: MGV Site News</span></button>
              </div>
              <div class="inside">
                <div class="rss-widget">
                  <ul>
                    <li>
                      <a class="rsswidget" href="<?php echo $updates_url; ?>">Keep MGV Site up to date</a>
                      <span class="rss-date">Updates</span>
                      <div class="rssSummary">Review available releases and install updates from the Updates screen.</div>
                    </li>
                    <li>
                      <a class="rsswidget" href="<?php echo $support_url; ?>">Get help from Support</a>
                      <span class="rss-date">Support</span>
                      <div class="rssSummary">Create a support ticket or review existing conversations with the MGV Site team.</div>
                    </li>
                    <li>
                      <a class="rsswidget" href="<?php echo $site_home_url; ?>" target="_blank" rel="noopener noreferrer">Visit your public site</a>
                      <span class="rss-date">Site</span>
                      <div class="rssSummary">Open the front end to review published pages, posts, and menus.</div>
                    </li>
                  </ul>
                </div>
              </div>
            </div>

            <div class="postbox" id="dashboard_todo" data-widget="todo">
              <div class="postbox-header">
                <h2 class="hndle"><?php echo lang('qmcore_home_to_do_list_title'); ?></h2>
                <div class="postbox-header-actions">
                  <a href="javascript:void(0)" data-toggle="modal" data-target="#ToDoListModal" class="button">Add</a>
                  <button type="button" class="handlediv" aria-expanded="true"><span class="toggle-indicator" aria-hidden="true"></span><span class="screen-reader-text">Toggle panel: To Do List</span></button>
                </div>
              </div>
              <div class="inside">
                <?php if (!empty($today_todos_data)) { ?>
                  <ul class="mgv-todo-list">
                    <?php foreach ($today_todos_data as $todo_data) { ?>
                    <li>
                      <label>
                        <input type="checkbox" onclick="change_to_do_status('<?php echo $todo_data->id; ?>');" <?php echo (!empty($todo_data->status) ? 'checked' : ''); ?> id="checkbox-<?php echo $todo_data->id; ?>">
                        <span class="del-class-title-<?php echo $todo_data->id; ?>"><?php echo htmlspecialchars(!empty($todo_data->task) ? $todo_data->task : '', ENT_QUOTES, 'UTF-8'); ?></span>
                      </label>
                      <span class="todo-date del-class-create-<?php echo $todo_data->id; ?>"><?php echo htmlspecialchars(!empty($todo_data->created_at) ? $todo_data->created_at : '', ENT_QUOTES, 'UTF-8'); ?></span>
                    </li>
                    <?php } ?>
                  </ul>
                <?php } else { ?>
                  <p>No open tasks. Add one to keep track of site work.</p>
                <?php } ?>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<div class="modal fade" id="ToDoListModal" tabindex="-1" role="dialog" aria-labelledby="formModal" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="formModal"><?php echo lang('qmcore_todo_add_task_popup_title') ?></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form id="add_form_todo" class="needs-validation" novalidate="">
          <div class="form-group">
            <input type="hidden" name="current_url" value="<?php echo $_SERVER['REQUEST_URI']; ?>">
            <label><?php echo lang('qmcore_todo_field_title') ?></label>
            <textarea type="text" class="form-control" name="task"></textarea>
          </div>
          <div class="form-group">
            <label><?php echo lang('qmcore_todo_field_comment') ?></label>
            <textarea type="text" class="form-control" name="comment"></textarea>
          </div>
          <div class="form-group">
            <label><?php echo lang('qmcore_todo_field_date') ?></label>
            <input type="date" class="form-control" name="date">
          </div>
          <?php $url = site_url('qm/to-do/add'); ?>
          <div class="text-center">
            <button type="button" onclick="add_update_image_details('add_form_todo','<?php echo $url  ?>')" class="btn btn-primary m-t-15 waves-effect qm_submit_btn"><?php echo lang('qmcore_add_btn') ?></button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
(function () {
  var storageKey = 'mgv_dashboard_widgets';
  var collapseKey = 'mgv_dashboard_collapsed';

  function readStore(key) {
    try {
      return JSON.parse(localStorage.getItem(key) || '{}') || {};
    } catch (e) {
      return {};
    }
  }

  function writeStore(key, value) {
    try {
      localStorage.setItem(key, JSON.stringify(value));
    } catch (e) {}
  }

  function applyWidgetState() {
    var hidden = readStore(storageKey);
    var collapsed = readStore(collapseKey);
      document.querySelectorAll('.mgv-dashboard .postbox, .mgv-dashboard .welcome-panel').forEach(function (box) {
      var id = box.getAttribute('data-widget');
      var visible = hidden[id] !== false;
      box.style.display = visible ? '' : 'none';
      box.classList.toggle('closed', !!collapsed[id]);
      var toggle = box.querySelector('.handlediv');
      if (toggle) {
        toggle.setAttribute('aria-expanded', collapsed[id] ? 'false' : 'true');
      }
      var checkbox = document.querySelector('.mgv-screen-options input[data-widget="' + id + '"]');
      if (checkbox) {
        checkbox.checked = visible;
      }
    });
  }

  document.getElementById('mgv-screen-options-toggle').addEventListener('click', function () {
    var panel = document.getElementById('mgv-screen-options');
    var open = panel.hasAttribute('hidden');
    if (open) {
      panel.removeAttribute('hidden');
    } else {
      panel.setAttribute('hidden', 'hidden');
    }
    this.setAttribute('aria-expanded', open ? 'true' : 'false');
    this.classList.toggle('active', open);
  });

  document.querySelectorAll('.mgv-screen-options input[data-widget]').forEach(function (input) {
    input.addEventListener('change', function () {
      var hidden = readStore(storageKey);
      hidden[this.getAttribute('data-widget')] = this.checked;
      writeStore(storageKey, hidden);
      applyWidgetState();
    });
  });

  document.querySelectorAll('.mgv-dashboard .handlediv').forEach(function (button) {
    button.addEventListener('click', function () {
      var box = this.closest('.postbox, .welcome-panel');
      var id = box.getAttribute('data-widget');
      var collapsed = readStore(collapseKey);
      collapsed[id] = !box.classList.contains('closed');
      writeStore(collapseKey, collapsed);
      applyWidgetState();
    });
  });

  document.querySelectorAll('.mgv-dashboard .postbox-header').forEach(function (header) {
    header.addEventListener('click', function (event) {
      if (event.target.closest('a, button, input, label')) {
        return;
      }
      var button = header.querySelector('.handlediv');
      if (button) {
        button.click();
      }
    });
  });

  applyWidgetState();

  var form = document.getElementById('mgv-quick-draft');
  if (form) {
    form.addEventListener('submit', function (event) {
      event.preventDefault();
      var title = document.getElementById('quick-draft-title').value.trim();
      if (!title) {
        document.getElementById('quick-draft-title').focus();
        return;
      }
      var spinner = document.getElementById('mgv-quick-draft-spinner');
      var button = document.getElementById('save-post');
      spinner.hidden = false;
      button.disabled = true;
      $.ajax({
        url: <?php echo json_encode($quick_draft_url); ?>,
        type: 'POST',
        dataType: 'json',
        data: {
          title: title,
          content: document.getElementById('quick-draft-content').value
        },
        success: function (data) {
          if (data && data.status == 201) {
            window.location.href = data.url;
            return;
          }
          alert((data && data.msg) ? data.msg : 'Unable to save the draft.');
        },
        error: function () {
          alert('Unable to save the draft.');
        },
        complete: function () {
          spinner.hidden = true;
          button.disabled = false;
        }
      });
    });
  }

  document.querySelectorAll('.mgv-comment-status').forEach(function (link) {
    link.addEventListener('click', function () {
      var id = this.getAttribute('data-id');
      var status = this.getAttribute('data-status');
      $.ajax({
        url: <?php echo json_encode(base_url()); ?> + 'cms/comment/commentStatusChange/' + id + '/' + status,
        type: 'POST',
        dataType: 'json',
        success: function () {
          window.location.reload();
        }
      });
    });
  });
})();

function change_to_do_status(id)
{
  var status = $('#checkbox-'+id).prop('checked') ? '1' : '0';
  $.ajax({
    url: "<?php echo base_url(); ?>analytics/admin/update_to_do_status/"+id,
    type: 'POST',
    data: {'status':status},
    success: function() {
      window.location.reload();
    }
  });
}
</script>
