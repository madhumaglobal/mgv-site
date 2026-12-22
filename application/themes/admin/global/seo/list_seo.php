<!-- Main Content -->
<div class="main-content">
  <section class="section">
    <div class="section-body">
      <div class="row">
        <div class="col-12 col-md-12 col-lg-12">
          <div class="card">
            <div class="card-header">
              <h4><?php echo lang('seos_list_title'); ?></h4>
            </div>
                  
            <div class="card-body p-2">
              <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/dashboard'); ?>"><?=  lang('qmcore_home_title'); ?></a></li>
                  <li class="breadcrumb-item"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/dashboard'); ?>"><?=  lang('seo'); ?></a></li>
                  <li class="breadcrumb-item active"><?php echo lang('seos_list_title'); ?></li>
                </ol>
              </nav>
              <div class="tablenav top">
                <form method="post" action="<?php echo site_url('qm/site/'.$m_subdomain.'/seos'); ?>" class="search-box">
                  <select name="search_value">
                      <option value=""> <?php echo lang('qmcore_dropdown_choose_text'); ?></option>
                      <option value="blog" <?php echo (!empty($search_value) && ($search_value == 'blog') ? 'selected' : '') ?> ><?php echo lang('blog'); ?></option>
                      <option value="category" <?php echo (!empty($search_value) && ($search_value == 'category') ? 'selected' : '') ?>><?php echo lang('category'); ?></option>
                      <option value="certificate" <?php echo (!empty($search_value) && ($search_value == 'certificate') ? 'selected' : '') ?>><?php echo lang('certificate'); ?></option>
                      <option value="page" <?php echo (!empty($search_value) && ($search_value == 'page') ? 'selected' : '') ?>><?php echo lang('page'); ?></option>
                  </select>
                  <button class="button" type="submit"><?php echo lang('qmcore_search'); ?></button>
                </form>
              </div>
              <table class="table table-bordered wp-list-table widefat striped">
                <thead>
                  <tr>
                    <th class="column-title"><?php echo lang('url'); ?></th>
                    <th><?php echo lang('content_type'); ?></th>
                  </tr>
                </thead>
                <tbody>
                      <?php
                  if (!empty($seos_data)) {
                  foreach ($seos_data as $content) 
                  {   

                        ?>
                    <tr>
                        <td class="column-title">
                          <strong>
                            <a class="row-title" href="<?php echo $content->site_url; ?>">
                              <?php echo $content->site_url; ?>
                            </a>
                          </strong>
                          <div class="table-links row-actions">
                            <span class="view"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/seo/view/'.$content->id);?>"><?php echo lang('qmcore_view_action'); ?></a></span>
                          </div>
                        </td>
                        <td>
                          <?php echo (!empty($content->content_type) ? ucfirst($content->content_type) : ''); ?>
                        </td>
                       
                    </tr>
                      <?php 
                  }
                  } else { ?>
                    <tr class="no-items">
                      <td class="colspanchange" colspan="2"><?php echo lang('cms_list_no_items'); ?></td>
                    </tr>
                  <?php } ?>
                </tbody>
              </table>   
            </div>
            <div class="tablenav bottom">
              <div class="tablenav-pages">
                <?php echo $links; ?>
              </div>
            </div>
          </div>
      </div>
    </div>
  </section>
</div>
      
