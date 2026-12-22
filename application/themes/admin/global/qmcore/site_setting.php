<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12">
                    <div class="card mgv-settings-card">
                        <div class="card-header">
                            <div>
                                <h4><?php echo lang('set_group_site_settings'); ?></h4>
                                <p class="mgv-settings-card-lead">Organization details, language, and the default currency used across the site.</p>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row mgv-settings-layout">
                                <?php $this->load->view(ADMIN_THEME_PREFIX.$active_theme.'/qmcore/settings_nav'); ?>
                                <div class="col-lg-9 col-md-8 mgv-settings-content">
                                <form id="edit_form_site" class="needs-validation mgv-settings-form" novalidate="">
                                    <div class="mgv-settings-fields">
                                        <div class="mgv-settings-field">
                                            <label class="mgv-settings-field-label" for="title"><?php echo lang('qmcore_sites_field_org_name'); ?> <span class="text-danger">*</span></label>
                                            <div class="mgv-settings-field-control">
                                                <input type="text" id="title" name="title" value="<?= $site_setting_data->title ?>" class="form-control" required="">
                                            </div>
                                        </div>
                                        <div class="mgv-settings-field">
                                            <label class="mgv-settings-field-label" for="description"><?php echo lang('qmcore_sites_field_description'); ?></label>
                                            <div class="mgv-settings-field-control">
                                                <?php
                                                  $site_description = '';
                                                  if (!empty($site_setting_data->description)) {
                                                    $site_description = trim(html_entity_decode(strip_tags($site_setting_data->description), ENT_QUOTES, 'UTF-8'));
                                                  }
                                                ?>
                                                <textarea class="form-control" name="description" id="description" rows="4"><?php echo htmlspecialchars($site_description, ENT_QUOTES, 'UTF-8'); ?></textarea>
                                            </div>
                                        </div>
                                        <div class="mgv-settings-field">
                                            <label class="mgv-settings-field-label" for="currency"><?php echo lang('qmcore_sites_field_currency'); ?></label>
                                            <div class="mgv-settings-field-control">
                                                <select class="form-control" id="currency" name="currency">
                                                <option value=""><?php echo lang('qmcore_dropdown_choose_text'); ?></option>
                                                <?php
                                                if (!empty($currency_data))
                                                {
                                                    foreach ($currency_data as $currency)
                                                    {
                                                ?>
                                                    <option value="<?= $currency->currency_code ?>" <?= (!empty($site_setting_data->currency) && ($currency->currency_code == $site_setting_data->currency) ? 'selected' : ''); ?>><?= $currency->currency_name; ?> (<?= $currency->currency_code; ?>)</option>
                                                <?php
                                                    }
                                                }
                                                ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="mgv-settings-field">
                                            <label class="mgv-settings-field-label" for="language"><?php echo lang('qmcore_sites_field_language'); ?></label>
                                            <div class="mgv-settings-field-control">
                                                <select class="form-control" id="language" name="language">
                                                <option value=""><?php echo lang('qmcore_dropdown_choose_text'); ?></option>
                                                <?php
                                                if (!empty($language_data))
                                                {
                                                    foreach ($language_data as $language)
                                                    {
                                                ?>
                                                    <option value="<?= $language->language_code ?>" <?= (!empty($site_setting_data->language) && ($language->language_code == $site_setting_data->language) ? 'selected' : ''); ?>><?= $language->language_name; ?></option>
                                                <?php
                                                    }
                                                }
                                                ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mgv-settings-actions">
                                        <?php $url = site_url('qm/site/'.$m_subdomain.'/qmcore/site-edit/'.$site_setting_data->id); ?>
                                        <button type="button" onclick="add_update_image_details('edit_form_site','<?php echo $url; ?>')" class="btn btn-primary qm_submit_btn"><?php echo lang('qmcore_update'); ?></button>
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
