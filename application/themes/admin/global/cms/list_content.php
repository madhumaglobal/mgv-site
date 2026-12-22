<!-- Main Content -->
      <div class="main-content">
        <section class="section">
          <div class="section-body">
            <?php
              $list_url = site_url('qm/site/'.$m_subdomain.'/cms/'.$content_type_key);
              $list_query = array();
              if (!empty($_GET['taxonomy_key'])) {
                $list_query['taxonomy_key'] = $_GET['taxonomy_key'];
              }
              if (!empty($_GET['taxonomy_list_id'])) {
                $list_query['taxonomy_list_id'] = $_GET['taxonomy_list_id'];
              }
              $list_query_string = !empty($list_query) ? '?'.http_build_query($list_query) : '';
              $search_action = $list_url.(!empty($_SERVER['QUERY_STRING']) ? '?'.$_SERVER['QUERY_STRING'] : '');
              $show_comments_column = (!empty($content_type_data->allow_comments) || strtoupper($content_type_key) === 'BLOGS');
              $list_status = isset($list_status) ? $list_status : '';
              $count_all = isset($count_all) ? (int) $count_all : 0;
              $count_published = isset($count_published) ? (int) $count_published : 0;
              $count_draft = isset($count_draft) ? (int) $count_draft : 0;
              $author_map = array();
              $author_rows = $this->db->select('id, first_name, last_name, display_name, username')->get('users')->result();
              if (!empty($author_rows)) {
                foreach ($author_rows as $author_row) {
                  $author_map[$author_row->id] = $author_row;
                }
              }
              $column_count = 3 + (!empty($show_comments_column) ? 1 : 0);
              $in_site_settings = !empty($in_site_settings);
              if (empty($active_theme)) {
                $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
              }
            ?>
            <div class="row">
              <div class="col-12 col-md-12 col-lg-12">
                <div class="card<?php echo $in_site_settings ? ' mgv-settings-card' : ''; ?>">
                  <div class="card-header">
                    <h4><?php echo lang($content_type_data->content_type); ?>
                    <?php $is_allow = is_action_allow('p_add_new_content','CMS'); 
                    if(!empty($is_allow) && $is_allow == 1) { ?>
                    <a href="<?php echo site_url('qm/site/'.$m_subdomain.'/cms/'.$content_type_key.'/add-new'); ?>" class="page-title-action"><?php echo lang('qmcore_add_new'); ?></a>
                    <?php } ?>
                  </h4>
                  </div>

                  <div class="card-body<?php echo $in_site_settings ? '' : ' p-2'; ?>">
                    <?php if ($in_site_settings) { ?>
                    <div class="row mgv-settings-layout">
                      <?php $this->load->view(ADMIN_THEME_PREFIX.$active_theme.'/qmcore/settings_nav'); ?>
                      <div class="col-lg-9 col-md-8 mgv-settings-content">
                    <div class="card-body p-2">
                    <?php } ?>
                    <nav aria-label="breadcrumb">
                      <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/dashboard'); ?>"><?= lang('nav_title_home'); ?></a></li>
                        <li class="breadcrumb-item"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/dashboard'); ?>"><?= lang(get_module_title($module_key)); ?></a></li>
                        <li class="breadcrumb-item active" aria-current="content"><?= lang('cms_content_type_'.$content_type_key); ?></li>
                      </ol>
                    </nav>

                    <?php
                      $secondary_links = array();
                      if (!empty($content_type_data->allow_header_footer)) {
                        $secondary_links[] = '<a target="_blank" href="'.site_url('qm/site/'.$m_subdomain.'/cms//header').'">'.lang('cms_content_type_manage_header_action').'</a>';
                        $secondary_links[] = '<a target="_blank" href="'.site_url('qm/site/'.$m_subdomain.'/cms/footer').'">'.lang('cms_content_type_manage_footer_action').'</a>';
                      }
                      if (!empty($content_type_data->allow_left_sidebar)) {
                        $secondary_links[] = '<a target="_blank" href="'.site_url('qm/site/'.$m_subdomain.'/cms//left_sidebar').'">'.lang('cms_content_type_manage_left_sidebar_action').'</a>';
                      }
                      if (!empty($content_type_data->allow_right_sidebar)) {
                        $secondary_links[] = '<a target="_blank" href="'.site_url('qm/site/'.$m_subdomain.'/cms/right_sidebar').'">'.lang('cms_content_type_manage_right_sidebar_action').'</a>';
                      }
                      if (function_exists('mgv_content_type_has_taxonomies') && mgv_content_type_has_taxonomies($content_type_key) && !empty($taxonomy_data)) {
                        foreach ($taxonomy_data as $taxonomy) {
                          $secondary_links[] = '<a href="'.site_url('qm/site/'.$m_subdomain.'/cms/taxonomy-list/'.$taxonomy->content_type_key.'/'.$taxonomy->taxonomy_key.'/manage').'">'.(!empty($taxonomy->taxonomy_title_key) ? lang($taxonomy->taxonomy_title_key) : '').'</a>';
                        }
                      }
                    ?>
                    <?php if (!empty($secondary_links)) { ?>
                      <p class="mgv-list-secondary"><?php echo implode(' <span class="sep">|</span> ', $secondary_links); ?></p>
                    <?php } ?>

                    <div class="tablenav top">
                      <ul class="subsubsub">
                        <li class="all"><a href="<?php echo $list_url.$list_query_string; ?>" class="<?php echo ($list_status === '' ? 'current' : ''); ?>"><?php echo lang('cms_list_all'); ?> <span class="count">(<?php echo $count_all; ?>)</span></a> |</li>
                        <li class="publish"><a href="<?php echo $list_url.'?'.http_build_query(array_merge($list_query, array('post_status' => 'publish'))); ?>" class="<?php echo ($list_status === 'publish' ? 'current' : ''); ?>"><?php echo lang('cms_content_status_published'); ?> <span class="count">(<?php echo $count_published; ?>)</span></a> |</li>
                        <li class="draft"><a href="<?php echo $list_url.'?'.http_build_query(array_merge($list_query, array('post_status' => 'draft'))); ?>" class="<?php echo ($list_status === 'draft' ? 'current' : ''); ?>"><?php echo lang('cms_list_drafts'); ?> <span class="count">(<?php echo $count_draft; ?>)</span></a></li>
                      </ul>
                      <form method="post" action="<?php echo $search_action; ?>" class="search-box">
                        <label class="screen-reader-text" for="content-search-input"><?php echo lang('qmcore_search').' '.lang($content_type_data->content_type); ?></label>
                        <input type="search" id="content-search-input" name="search_value" value="<?php echo htmlspecialchars($search_value); ?>">
                        <button type="submit" class="button"><?php echo lang('qmcore_search').' '.lang($content_type_data->content_type); ?></button>
                      </form>
                    </div>

                    <table class="table table-bordered wp-list-table widefat striped">
                      <thead>
                        <tr>
                          <th class="column-title"><?= lang('cms_content_field_title'); ?></th>
                          <th class="column-author"><?php echo lang('cms_list_author'); ?></th>
                          <?php if (!empty($show_comments_column)) { ?>
                          <th class="column-comments"><?php echo lang('cms_list_comments'); ?></th>
                          <?php } ?>
                          <th class="column-date"><?php echo lang('cms_list_date'); ?></th>
                        </tr>
                      </thead>
                      <tbody>
                      <?php
                      if (!empty($contents_data)) {
                        $x=1 + $pagenum;  
                        foreach ($contents_data as $content) {
                          $totalContentComment = $this->content_model->totalContentComments($content->id);
                          $content_title = (!empty($content->{$title_column}) ? $content->{$title_column} : (!empty($content->title) ? $content->title : ''));
                          $author_name = '';
                          if (!empty($content->created_by) && !empty($author_map[$content->created_by])) {
                            $author = $author_map[$content->created_by];
                            $author_name = trim((!empty($author->first_name) ? $author->first_name : '').' '.(!empty($author->last_name) ? $author->last_name : ''));
                            if ($author_name === '' && !empty($author->display_name)) {
                              $author_name = $author->display_name;
                            }
                            if ($author_name === '' && !empty($author->username)) {
                              $author_name = $author->username;
                            }
                          }
                          $date_stamp = !empty($content->updated_at) ? strtotime($content->updated_at) : (!empty($content->created_at) ? strtotime($content->created_at) : FALSE);
                        ?>
                        <tr>
                              <td class="column-title" data-colname="<?php echo lang('cms_content_field_title'); ?>">
                                <strong>
                                  <a class="row-title" href="<?php echo site_url('qm/site/'.$m_subdomain.'/cms/'.$content_type_key.'/manage/'.$content->id);?>"><?php
                                    $page_depth = (!empty($content->page_depth) ? (int) $content->page_depth : 0);
                                    if ($page_depth > 0) {
                                      echo str_repeat('&mdash; ', $page_depth);
                                    }
                                    echo htmlspecialchars($content_title);
                                  ?></a>
                                  <?php if (!empty($content->homepage)) { ?>
                                    <span class="post-state"> — <?php echo lang('cms_list_front_page'); ?></span>
                                  <?php } ?>
                                  <?php if ($content->status != '1') { ?>
                                    <span class="post-state"> — <?php echo lang('cms_content_status_draft'); ?></span>
                                  <?php } ?>
                                </strong>

                                <div class="table-links row-actions">
                                    <span class="edit"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/cms/'.$content_type_key.'/manage/'.$content->id);?>"><?php echo lang('qmcore_edit_action'); ?></a></span>

                                    <?php
                                      $duplicate_label = lang('qmcore_duplicate_action');
                                      if ($duplicate_label === 'qmcore_duplicate_action' || $duplicate_label === '') {
                                        $duplicate_label = 'Duplicate';
                                      }
                                    ?>
                                    <span class="duplicate"> | <a href="javascript:void(0)" onclick="duplicateContent('<?= $content->id ?>')"><?php echo $duplicate_label; ?></a></span>
                                    <?php 
                                    if(strtolower($content->content_type_key) != 'footer' && strtolower($content->content_type_key) != 'header' && strtolower($content->content_type_key) != 'left_sidebar' && strtolower($content->content_type_key) != 'right_sidebar')
                                    {
                                    $copy_url = mgv_content_permalink($content); ?>
                                    <span class="copy-url"> | <a href="javascript:void(0)"  onclick="ContentURLcopyToClipboard('<?= $copy_url ?>')"><?php echo lang('cms_content_action_copy_url'); ?></a></span>
                                    <span class="view"> | <a target="_blank" href="<?= mgv_content_permalink($content, TRUE); ?>"><?php echo lang('qmcore_view_action'); ?></a></span>
                                  <?php 
                                  }

                                  $is_allow = is_action_allow('p_delete_content','CMS');
                                  if(!empty($is_allow) && $is_allow == 1)
                                  {
                                  ?>
                                    <?php  $url = site_url('qm/site/'.$m_subdomain.'/cms/'.(!empty($content_type_key) ? $content_type_key : '' ).'/delete/'.$content->id); ?>
                                    <span class="trash"> | <a href="javascript:void(0)"  onclick="delete_details('<?php echo $url ; ?>')" class="text-danger"><?php echo lang('qmcore_delete_action'); ?></a></span>
                                  <?php 
                                  } 
                                  ?>
                                </div>
                              </td>
                              <td class="column-author" data-colname="<?php echo lang('cms_list_author'); ?>">
                                <?php echo htmlspecialchars($author_name); ?>
                              </td>
                              <?php if (!empty($show_comments_column)) { ?>
                              <td class="column-comments" data-colname="<?php echo lang('cms_list_comments'); ?>">
                                <a href="<?= site_url('qm/site/'.$m_subdomain.'/cms/comments?content_id='.$content->id) ?>" class="comment-count"><?php echo (int) $totalContentComment; ?></a>
                              </td>
                              <?php } ?>
                              <td class="column-date" data-colname="<?php echo lang('cms_list_date'); ?>">
                                <?php echo ($content->status == '1' ? lang('cms_content_status_published') : lang('cms_content_status_draft')); ?>
                                <?php if (!empty($date_stamp)) { ?>
                                  <br><?php echo date('Y/m/d', $date_stamp); ?> at <?php echo date('g:i a', $date_stamp); ?>
                                <?php } ?>
                              </td>
                          </tr>
                    <?php $x++; 
                        } 
                    } else { ?>
                        <tr class="no-items">
                          <td class="colspanchange" colspan="<?php echo (int) $column_count; ?>"><?php echo lang('cms_list_no_items'); ?></td>
                        </tr>
                    <?php } ?>
                      </tbody>
                    </table>
                    <div class="tablenav bottom">
                      <div class="tablenav-pages">
                        <span class="displaying-num"><?php echo (int) (isset($count_all) ? ($list_status === 'publish' ? $count_published : ($list_status === 'draft' ? $count_draft : $count_all)) : 0); ?> items</span>
                        <?php echo $links; ?>
                      </div>
                    </div>
                    <?php if ($in_site_settings) { ?>
                    </div>
                      </div>
                    </div>
                    <?php } ?>
                  </div>
              </div>
            </div>
          </div>
        </section>
      </div>
<script>
    function ContentURLcopyToClipboard(ContentURL) {
      var $temp = $("<input>");
      $("body").append($temp);
      $temp.val(ContentURL).select();
      document.execCommand("copy");
      $temp.remove();
      success_message('<?= lang('cms_content_msg_url_link_coppied') ?>', '<?= get_alert_message_type(); ?>');
    }
    
    function duplicateContent(content_id) 
    {
      $.ajax({
        url: "<?php echo base_url(); ?>cms/content/duplicate_content_model/<?= $selected_language ?>/<?= $m_subdomain ?>/"+content_id,
        type: 'POST',
        data: {redirect_url : '<?php echo $_SERVER['REQUEST_URI']; ?>'},
        success: function(result) {
            $('.show--media-library-model').modal('show');
            $('.show--media-library-model').html('');
            $('.show--media-library-model').html(result);
            checkUniquePageSlug();
        }
      });
    }
</script>
