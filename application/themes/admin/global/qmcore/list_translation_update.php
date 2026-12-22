     <!-- Main Content -->
     <div class="main-content">
        <section class="section">
          <div class="section-body">
            <div class="row">
              <div class="col-12 col-md-12 col-lg-12">
                <div class="card">
                  <div class="card-header">
                    <h4><?= lang('l_tlist'); ?></h4>
                  </div>

                  <div class="card-body p-2">

                    <nav aria-label="breadcrumb">
                      <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/dashboard'); ?>"><?php  echo lang('qmcore_home_title');  ?></a></li>
                        <li class="breadcrumb-item"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/qmcore/data-updater'); ?>"><?php echo lang('qmcore_dataupdater_title'); ?></a></li>
                        <li class="breadcrumb-item active"><?php echo lang('l_tlist'); ?></li>
                      </ol>
                    </nav>

                    <div class="tablenav top">
                      <form method="post" action="<?php echo site_url('qm/site/'.$m_subdomain.'/qmcore/translation-updates'); ?>" class="search-box">
                        <input type="search" name="search_value" value="<?= htmlspecialchars($search_value); ?>" placeholder="<?php echo lang('qmcore_search') ?>">
                        <button class="button" type="submit"><?php echo lang('qmcore_search'); ?></button>
                      </form>
                    </div>
                    <table class="table table-bordered wp-list-table widefat striped">
                      <thead>
                        <tr>
                          <th class="column-title"><?php echo lang('l_tlist'); ?></th>
                        </tr>
                      </thead>
                      <tbody>
                      <?php

                      if (!empty($translations_data)) {

                        $x=1 + $pagenum;  
                        foreach ($translations_data as $translation_data) {
                    
                        ?>
                        <tr>
                            <td class="column-title">
                              <strong><?php echo (!empty($translation_data->title) ? ucfirst($translation_data->title) : ''); ?></strong>
                              <?php if (!empty($translation_data->description)) { ?>
                                <p class="description"><?php echo strip_tags($translation_data->description); ?></p>
                              <?php } ?>
                              <div class="table-links row-actions">
                                <?php 
                                if(empty($translation_data->status))
                                {
                                ?>
                                    <span class="update"><a href="<?= site_url('qm/site/'.$m_subdomain.'/qmcore/run-translation-updates/'.$translation_data->id) ?>"><?= lang('Run Update') ?></a></span>
                                <?php  
                                }
                                ?>
                              </div>
                            </td>
                        </tr>
                    <?php $x++; 
                        } 
                    } 
                    ?>
                      </tbody>
                    </table>
                  </div>
                  <div class="card-footer text-right">
                    <nav class="d-inline-block">
                      <ul class="pagination mb-0">
                        <?php echo $links; ?>
                      </ul>
                    </nav>
                  </div>
              </div>
            </div>
          </div>
        </section>
      </div>
