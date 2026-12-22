 <!-- Main Content -->
 <div class="main-content">
        <section class="section">
          <div class="section-body">
            <div class="row">
              <div class="col-12 col-md-12 col-sm-12">
                <div class="card">
                  <!--
                  <div class="card-header">
                    <h4><?= !empty($page_title) ? $page_title : '' ?></h4>
                  </div>  
                  -->
                  <div class="card-body">
                    <div class="empty-state" data-height="400">
                      <div class="empty-state-icon">
                        <i class="fas fa-question"></i>
                      </div>
                      <h2><?= !empty($page_title) ? $page_title : '' ?></h2>
                      <p class="lead">
                        <?= !empty($page_description) ? $page_description : '' ?>
                      </p>
                      <a href="<?= site_url('qm/site/'.$m_subdomain.'/dashboard'); ?>" class="btn btn-primary"><?= lang('back_to_dashboard') ?></a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
    </div>
