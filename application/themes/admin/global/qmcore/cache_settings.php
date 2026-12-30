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
                                    <form id="clear_site_cache" class="mgv-settings-form mgv-cache-clear">
                                        <div class="mgv-settings-fields">
                                            <div class="mgv-settings-field">
                                                <label class="mgv-settings-field-label">Clear cache</label>
                                                <div class="mgv-settings-field-control">
                                                    <p class="mgv-settings-empty">Remove stored page cache so the public site shows the latest content.</p>
                                                    <?php $clear_cache_url = site_url('qm/site/'.$m_subdomain.'/setting/clear-cache'); ?>
                                                    <button type="button" onclick="add_update_image_details('clear_site_cache','<?php echo $clear_cache_url; ?>')" class="btn btn-primary qm_submit_btn">Clear cache</button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
