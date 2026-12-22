     <!-- Main Content -->
     <div class="main-content">
        <section class="section">
          <div class="section-body">
            <?php /*
            <p style="padding-top: 4%;"> 
            <?php

            echo  (!empty($site_details->title) ? $site_details->title : 'All Site' ); ?>
              &nbsp;
              <a class="btn-primary btn-sm" target="_blank" href="<?php echo (isset($_SERVER['HTTPS']) ? "https://" : "http://").getSiteurlBySiteId($site_details->id); ?>" style="color: white;">View Site</a>
            </p>
           */ ?>
            <?php
              $in_site_settings = !empty($in_site_settings);
              if (empty($active_theme)) {
                $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
              }
            ?>
            <div class="row">
              <div class="col-12 col-md-12 col-lg-12">
                <div class="card<?php echo $in_site_settings ? ' mgv-settings-card' : ''; ?>">
                  <div class="card-header">
                    <h4><?php echo lang($taxonomy_data->taxonomy_title_key).' ( '.lang($content_type_data->content_type).' ) '; ?>


                    
 
                        <a href="<?php echo site_url('qm/site/'.$m_subdomain.'/cms/taxonomy-list/'.$content_type_key.'/'.$taxonomy_key.'/add-new'); ?>" class="page-title-action"><?php echo lang('qmcore_add_new'); ?></a>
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
                        <li class="breadcrumb-item"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/dashboard'); ?>"><?php echo lang('nav_title_home'); ?></a></li>
                        <li class="breadcrumb-item"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/dashboard'); ?>"><?php echo lang(get_module_title($module_key)); ?></a></li>
                        <li class="breadcrumb-item"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/cms/'.$content_type_key); ?>"><?= lang('cms_content_type_'.strtolower($content_type_key)); ?></a></li>
                        <li class="breadcrumb-item active" aria-current="taxonomy_content"><?= lang($taxonomy_data->taxonomy_title_key); ?></a></li>
                      </ol>
                    </nav>

                    <div class="tablenav top">
                      <form method="post" action="<?php echo site_url('qm/site/'.$m_subdomain.'/cms/taxonomy-list/'.$content_type_key.'/'.$taxonomy_key.'/manage'); ?>" class="search-box">
                        <input type="search" name="search_value" value="<?php echo htmlspecialchars($search_value); ?>" placeholder="<?php echo lang('qmcore_search') ?>">
                        <button class="button" type="submit"><?php echo lang('qmcore_search'); ?></button>
                      </form>
                    </div>
                    <table class="table table-bordered wp-list-table widefat striped">
                      <thead>
                        <tr>
                          <th class="column-title"><?php echo lang($taxonomy_data->taxonomy_title_key); ?></th>
                          <th><?php echo lang('qmcore_no_of_records'); ?></th>
                          <th><?php echo lang('cms_taxonomy_list_field_status'); ?></th>
                        </tr>
                      </thead>
                      <tbody>
                      <?php
                      if (!empty($taxonomy_list_data)) 
                      {
                        $x=1 + $pagenum;  
                        foreach ($taxonomy_list_data as $taxonomy_list) 
                        { 
                   
                          $total_content_taxonomy  = $this->content_model->totalContentTaxonomy($content_type_key,$taxonomy_key,$taxonomy_list->id);
                        ?>
                        <tr>
                            <td class="column-title">
                                <strong><?php echo (!empty($taxonomy_list->taxonomy_content) ? ucfirst($taxonomy_list->taxonomy_content) : ''); ?></strong>

                                <div class="table-links row-actions">
                                    <?php  
                                    if (!empty($taxonomy_list->content_slug)) 
                                    {
                                    ?>
                                    <?php $mgv_tax_content = mgv_find_public_content_by_slug($taxonomy_list->content_slug, TRUE); ?>
                                    <a target="_blank" href="<?= !empty($mgv_tax_content) ? mgv_content_permalink($mgv_tax_content, TRUE) : mgv_absolute_url('/'.$taxonomy_list->content_slug); ?>"><?php echo lang('qmcore_view_action'); ?></a>
                                    <div class="bullet"></div>
                                    <?php 
                                    }
                                    ?>
                                    <a href="<?php echo site_url('qm/site/'.$m_subdomain.'/cms/taxonomy-list/'.$content_type_key.'/'.$taxonomy_key.'/edit/'.$taxonomy_list->id);?>"><?php echo lang('qmcore_edit_action'); ?></a>
                                    <div class="bullet"></div>
                                  
                                    <a href="javascript:void(0)" onclick="addContentToTaxonomyModel('<?= $content_type_key; ?>','<?= $taxonomy_key; ?>','<?= $taxonomy_list->id; ?>');"><?php echo lang('cms_tax_add_content'); ?></a>
                                    <div class="bullet"></div>
                      
                                    <?php  $url = site_url('qm/site/'.$m_subdomain.'/cms/taxonomy-list/'.$content_type_key.'/'.$taxonomy_key.'/delete/'.$taxonomy_list->id); ?>
                                    <a href="javascript:void(0)"  onclick="delete_details('<?php echo $url ; ?>')" class="text-danger"><?php echo lang('qmcore_delete_action'); ?></a>
                              
                                </div>
                            </td>
                            <td>
                              <a href="<?= site_url('qm/site/'.$m_subdomain.'/cms/'.strtolower($content_type_key).'?taxonomy_key='.$taxonomy_key.'&&taxonomy_list_id='.$taxonomy_list->id) ?>"><span class="badge badge-primary badge-pill"><?= $total_content_taxonomy ?></span></a>
                            </td>
                            <td>
                            <?php  
                                if ($taxonomy_list->taxonomy_status == '1') 
                                {
                                    echo '<div class="badge badge-pill badge-success">'.lang('cms_content_status_published').'</div>';
                                }
                                else
                                {
                                    echo '<div class="badge badge-pill badge-warning">'.lang('cms_content_status_draft').'</div>';
                                } 
                                ?>
                            </td>
                        </tr>
                    <?php $x++; 
                        } 
                    } else { ?>
                        <tr class="no-items">
                          <td class="colspanchange" colspan="3"><?php echo lang('cms_list_no_items'); ?></td>
                        </tr>
                    <?php } ?>
                      </tbody>
                    </table>
                    <div class="tablenav bottom">
                      <div class="tablenav-pages">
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
      function addContentToTaxonomyModel(content_type_key,taxonomy_key,taxonomy_list_id) {
        $.ajax({
            url: "<?php echo base_url(); ?>cms/content/add_content_to_taxonomy_model/<?= $selected_language ?>/<?= $m_subdomain; ?>/"+content_type_key+"/"+taxonomy_key+"/"+taxonomy_list_id,
            success: function(result) {
                $('.show--media-library-model').modal('show');
                $('.show--media-library-model').html('');
                $('.show--media-library-model').html(result);

            }
        });
      }
    </script>
     
