     <!-- Main Content -->
     <div class="main-content">
        <section class="section">
          <div class="section-body">
            <?php
              $comments_url = site_url('qm/site/'.$m_subdomain.'/cms/comments');
              $comment_query = array();
              if (!empty($_GET['content_id'])) {
                $comment_query['content_id'] = $_GET['content_id'];
              }
              $comment_status = isset($comment_status) ? $comment_status : '';
              $count_all = isset($count_all) ? (int) $count_all : 0;
              $count_approved = isset($count_approved) ? (int) $count_approved : 0;
              $count_pending = isset($count_pending) ? (int) $count_pending : 0;
              $search_action = $comments_url.(!empty($_SERVER['QUERY_STRING']) ? '?'.$_SERVER['QUERY_STRING'] : '');
            ?>
            <div class="row">
              <div class="col-9 col-md-9 col-lg-12">
                <div class="card">
                  <div class="card-header">
                    <h4><?php echo lang('cms_comment_list_title'); ?></h4>
                  </div>

                  <div class="card-body p-2">
                    <nav aria-label="breadcrumb">
                      <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/dashboard'); ?>"><?php echo lang('qmcore_home_title'); ?></a></li>
                        <li class="breadcrumb-item"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/dashboard'); ?>"><?=  lang(get_module_title('cms')); ?></a></li>
                        <li class="breadcrumb-item active"  aria-current="page"><?php echo lang('cms_comment_list_title'); ?></li>
                      </ol>
                    </nav>

                    <div class="tablenav top">
                      <ul class="subsubsub">
                        <li class="all"><a href="<?php echo $comments_url.(!empty($comment_query) ? '?'.http_build_query($comment_query) : ''); ?>" class="<?php echo ($comment_status === '' ? 'current' : ''); ?>"><?php echo lang('cms_list_all'); ?> <span class="count">(<?php echo $count_all; ?>)</span></a> |</li>
                        <li class="approved"><a href="<?php echo $comments_url.'?'.http_build_query(array_merge($comment_query, array('comment_status' => 'approved'))); ?>" class="<?php echo ($comment_status === 'approved' ? 'current' : ''); ?>"><?php echo lang('cms_comment_field_status_approved'); ?> <span class="count">(<?php echo $count_approved; ?>)</span></a> |</li>
                        <li class="pending"><a href="<?php echo $comments_url.'?'.http_build_query(array_merge($comment_query, array('comment_status' => 'pending'))); ?>" class="<?php echo ($comment_status === 'pending' ? 'current' : ''); ?>"><?php echo lang('cms_list_pending'); ?> <span class="count">(<?php echo $count_pending; ?>)</span></a></li>
                      </ul>
                      <form method="post" action="<?php echo $search_action; ?>" class="search-box">
                        <label class="screen-reader-text" for="comment-search-input"><?php echo lang('qmcore_search'); ?> <?php echo lang('cms_comment_list_title'); ?></label>
                        <input type="search" id="comment-search-input" name="search_value" value="<?php echo htmlspecialchars($search_value); ?>">
                        <button type="submit" class="button"><?php echo lang('qmcore_search'); ?> <?php echo lang('cms_comment_list_title'); ?></button>
                      </form>
                    </div>

                    <table class="table table-bordered wp-list-table widefat striped comments-table">
                      <thead>
                        <tr>
                          <th class="column-author"><?php echo lang('cms_list_author'); ?></th>
                          <th class="column-comment"><?php echo lang('cms_list_comments'); ?></th>
                          <th class="column-response"><?php echo lang('cms_list_in_response_to'); ?></th>
                          <th class="column-date"><?php echo lang('cms_list_submitted_on'); ?></th>
                        </tr>
                      </thead>
                      <tbody>
                    <?php
                    if (!empty($comments_data))
                    {
                      $x=1 + $pagenum;
                      foreach ($comments_data as $comment)
                      {
                        $gravatar_url = "https://www.gravatar.com/avatar/" . md5(strtolower(trim((!empty($comment->email) ? $comment->email : '')))) . "?d=" . urlencode("mm") . "&s=64";
                        $comment_author = !empty($comment->name) ? $comment->name : (!empty($comment->full_name) ? $comment->full_name : '');
                        $comment_title = !empty($comment->{$title_column}) ? $comment->{$title_column} : (!empty($comment->title) ? $comment->title : '');
                        $date_stamp = !empty($comment->created_at) ? strtotime($comment->created_at) : FALSE;
                        $row_class = empty($comment->status) ? 'unapproved' : 'approved';
                        ?>
                        <tr class="<?php echo $row_class; ?>">
                          <td class="column-author" data-colname="<?php echo lang('cms_list_author'); ?>">
                            <img alt="" class="avatar" width="32" height="32" src="<?= $gravatar_url; ?>">
                            <strong><?php echo htmlspecialchars(ucfirst($comment_author)); ?></strong>
                            <?php if (!empty($comment->email)) { ?>
                              <br><a href="mailto:<?php echo htmlspecialchars($comment->email); ?>"><?php echo htmlspecialchars($comment->email); ?></a>
                            <?php } ?>
                            <?php if (!empty($comment->website)) { ?>
                              <br><a href="<?php echo htmlspecialchars($comment->website); ?>" target="_blank" rel="noopener"><?php echo htmlspecialchars($comment->website); ?></a>
                            <?php } ?>
                          </td>
                          <td class="column-comment" data-colname="<?php echo lang('cms_list_comments'); ?>">
                            <div class="comment-text"><?php echo (!empty($comment->comment) ? nl2br(htmlspecialchars($comment->comment)) : ''); ?></div>
                            <div class="table-links row-actions">
                              <?php if (!empty($comment->status)) { ?>
                                <span class="unapprove"><a href="javascript:void(0)" onclick="comment_status_change('<?= (!empty($comment->id) ? $comment->id : ''); ?>','0')"><?php echo lang('cms_comment_action_mark_not_approve_comment'); ?></a></span>
                              <?php } else { ?>
                                <span class="approve"><a href="javascript:void(0)" onclick="comment_status_change('<?= (!empty($comment->id) ? $comment->id : ''); ?>','1')"><?php echo lang('cms_comment_action_approve_comment'); ?></a></span>
                              <?php } ?>
                              <span class="edit"> | <a href="javascript:void(0)" onclick="editCommentModel('<?= $comment->id ?>');"><?php echo lang('qmcore_edit_action'); ?></a></span>
                            </div>
                          </td>
                          <td class="column-response" data-colname="<?php echo lang('cms_list_in_response_to'); ?>">
                            <a target="_blank" href="<?php echo site_url('qm/site/'.$m_subdomain.'/cms/'.strtolower($comment->content_type_key).'/manage/'.$comment->content_id);?>"><?php echo htmlspecialchars($comment_title); ?></a>
                          </td>
                          <td class="column-date" data-colname="<?php echo lang('cms_list_submitted_on'); ?>">
                            <?php if (!empty($date_stamp)) { echo date('Y/m/d', $date_stamp).'<br>at '.date('g:i a', $date_stamp); } ?>
                          </td>
                        </tr>
                      <?php $x++;
                      }
                    } else { ?>
                        <tr class="no-items">
                          <td class="colspanchange" colspan="4"><?php echo lang('cms_list_no_items'); ?></td>
                        </tr>
                    <?php } ?>
                      </tbody>
                    </table>
                    <div class="tablenav bottom">
                      <div class="tablenav-pages">
                        <span class="displaying-num"><?php echo (int) ($comment_status === 'approved' ? $count_approved : ($comment_status === 'pending' ? $count_pending : $count_all)); ?> items</span>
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
        function comment_status_change(id,status)
        {  
            $.ajax({
                url: '<?php echo base_url(); ?>cms/comment/commentStatusChange/'+ id +'/'+ status,
                type: 'get',
                dataType: 'JSON',
                success: function (data)
                {

                    if (data.status == 400)
                    {
                        error_message(data.msg, data.msg_type, "");
                    }
                    if (data.status == 401)
                    {
                        error_message(data.msg, data.msg_type, data.url);
                    }
                    if (data.status == 200)
                    {
                        success_message(data.msg, data.msg_type);
                    }
                    if (data.status == 201)
                    {
                        var r_url = data.url;

                        success_message(data.msg, data.msg_type, 1, r_url);
                    }
                }
            });
    
        }


        function editCommentModel(comment_id) {
          $.ajax({
              url: "<?php echo base_url(); ?>cms/content/edit_content_comment_model/<?= $m_subdomain ?>/"+comment_id,
              success: function(result) {
                  $('.show--media-library-model').modal('show');
                  $('.show--media-library-model').html('');
                  $('.show--media-library-model').html(result);

              }
          });
        }
      </script>
