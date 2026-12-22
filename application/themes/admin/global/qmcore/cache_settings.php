<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card mgv-settings-card">
                        <div class="card-header">
                            <div>
                                <h4><?= $page_title; ?></h4>
                                <p class="mgv-settings-card-lead">Choose how cached pages and assets are stored.</p>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row mgv-settings-layout">
                                <?php $this->load->view(ADMIN_THEME_PREFIX.$active_theme.'/qmcore/settings_nav'); ?>
                                <div class="col-lg-9 col-md-8 mgv-settings-content">
                                    <?php $this->load->view(ADMIN_THEME_PREFIX.$active_theme.'/qmcore/settings_options'); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
