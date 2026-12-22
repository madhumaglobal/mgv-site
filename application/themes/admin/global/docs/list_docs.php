     <!-- Main Content -->
     <div class="main-content">
        <section class="section">
          <div class="section-body">
            <div class="row">
              <div class="col-9 col-md-9 col-lg-12">
                <div class="card">
                  <div class="card-header">
                    <h4><?php echo lang('cms_docs_list_title'); ?> 
                    <?php $is_allow = is_action_allow('p_add_update_doc_files','CMS'); 
                    if(!empty($is_allow) && $is_allow == 1){?>
                    <a href="<?php echo site_url('qm/site/'.$m_subdomain.'/cms/file/add-new'); ?>" class="page-title-action"><?php echo lang('qmcore_add_new'); ?></a>
                    <?php } ?>
                  </h4>
                  </div>

                  <div class="card-body p-2">
                    <nav aria-label="breadcrumb">
                      <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/dashboard'); ?>"><?php echo lang('qmcore_home_title'); ?></a></li>
                        <li class="breadcrumb-item"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/cms/files'); ?>"><?=  lang(get_module_title('cms')); ?></a></li>
                        <li class="breadcrumb-item active" aria-current="page"><?php echo lang('nav_site_content_docs'); ?></li>
                      </ol>

                    </nav>

                    <div class="tablenav top">
                      <form method="post" action="<?php echo site_url('qm/site/'.$m_subdomain.'/cms/files'); ?>" class="search-box">
                        <input type="search" name="search_value" value="<?php echo htmlspecialchars($search_value); ?>" placeholder="<?php echo lang('qmcore_search') ?>">
                        <button class="button" type="submit"><?php echo lang('qmcore_search'); ?></button>
                      </form>
                    </div>

                    <table class="table table-bordered wp-list-table widefat striped">
                      <thead>
                        <tr>
                          <th class="column-title"><?php echo lang('cms_docs_field_title'); ?></th>
                          <th><?php echo lang('cms_docs_field_source'); ?></th>
                        </tr>
                      </thead>
                      <tbody>
                      <?php
                      if (!empty($docs_data)) {

                        $x=1 + $pagenum;  
                        foreach ($docs_data as $doc_data) { ?>
                        <tr>
                            <td class="column-title">
                              <form id="edit_form_doc_details<?= $doc_data->id ; ?>" class="needs-validation" type="post">
                              <strong><?php echo (!empty($doc_data->document_name) ? htmlspecialchars($doc_data->document_name) : ''); ?></strong>
                              <input type="hidden" name="document_name" value="<?php echo (!empty($doc_data->document_name) ? htmlspecialchars($doc_data->document_name) : ''); ?>">
                              <div class="table-links row-actions">
                            <?php 
                                $is_allow = is_action_allow('p_add_update_doc_files','CMS'); 
                                if(!empty($is_allow) && $is_allow == 1)
                                {  
                                  $url = site_url('qm/site/'.$m_subdomain.'/cms/doc/edit/'.$doc_data->id);?>            
                                  <span class="save"><a href="javascript:void(0)" onclick="add_update_image_details('edit_form_doc_details<?php echo $doc_data->id ; ?>','<?php echo $url  ?>')"><?php echo lang('qmcore_save_btn'); ?></a></span>
                                  <span> | </span>
                            <?php 
                                }
                                ?>
                                <span class="view"><a target="_blank" href="<?php echo base_url(isset($doc_data->upload_path) ? $doc_data->upload_path : '');?>"><?php echo lang('qmcore_view_action'); ?></a></span>
                                <span class="copy"> | <a href="javascript:void(0)" onclick="copyPath('<?php echo base_url(isset($doc_data->upload_path) ? $doc_data->upload_path : '');?>')"><?php echo lang('qmcore_copy_link'); ?></a></span>
                                <?php  $url = site_url('qm/site/'.$m_subdomain.'/cms/file/delete/'.$doc_data->id); ?>
                                <span class="trash"> | <a href="javascript:void(0)" onclick="delete_details('<?php echo $url ; ?>')" class="text-danger"><?php echo lang('qmcore_delete_action'); ?></a></span>
                              </div>
                              </form>
                            </td>
                            <td>
                              <?php echo (!empty($doc_data->doc_source) ? $doc_data->doc_source : ''); ?>
                            </td>
                        </tr>
                    <?php $x++; 
                        } 
                    } else { ?>
                        <tr class="no-items">
                          <td class="colspanchange" colspan="2"><?php echo lang('cms_list_no_items'); ?></td>
                        </tr>
                    <?php } ?>
                      </tbody>
                    </table>
                    <div class="tablenav bottom">
                      <div class="tablenav-pages">
                        <?php echo $links; ?>
                      </div>
                    </div>
                  </div>
              </div>
            </div>
          </div>
        </section>
      </div>
<script>

function copyPath(TextToCopy) {
  var TempText = document.createElement("input");
  TempText.value = TextToCopy;
  document.body.appendChild(TempText);
  TempText.select();
  
  document.execCommand("copy");
  document.body.removeChild(TempText);
  
  alert("Copied Doc url: " + TempText.value);
}
</script>
