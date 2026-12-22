      <!-- Main Content -->
      <div class="main-content">
        <section class="section">
          <div class="section-body">
            <div class="row">
              <div class="col-12">
                <div class="card mgv-settings-card">
                  <div class="card-header">
                    <h4><?php echo  'Translate Menu'; ?></h4>
                  </div>
                  <div class="card-body">
                  <div class="row mgv-settings-layout">
                    <?php
                      if (empty($active_theme)) {
                        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
                      }
                      $this->load->view(ADMIN_THEME_PREFIX.$active_theme.'/qmcore/settings_nav');
                    ?>
                    <div class="col-lg-9 col-md-8 mgv-settings-content">
                    <nav aria-label="breadcrumb">
                      <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo site_url('qm/sites'); ?>"><?php echo lang('home'); ?></a></li>
                        <li class="breadcrumb-item"><a href="<?php echo base_url(get_lang().'/qm/menu-items/'.$menu_id); ?>"><?php echo lang('menu'); ?></a></li>
                        <li class="breadcrumb-item active" aria-current="menu"><?php echo lang('translate'); ?></li>
                      </ol>
                    </nav>
                    <div id="accordion">
                      <?php foreach ($languages_data as $language_data) { ?>
                        <form id="add_form_translate<?php echo (isset($language_data->id) ? $language_data->id : '' )  ?>" class="needs-validation" novalidate="">
                            <div class="accordion">
                                <div class="accordion-header" role="button" data-toggle="collapse" data-target="#panel-body-<?php echo $language_data->id; ?>"
                                    aria-expanded="true">
                                    <h4><?php echo (isset($language_data->language_name) ? ucfirst($language_data->language_name) : ''); ?> ( <?php echo (isset($language_data->language_code) ? ucfirst($language_data->language_code) : ''); ?> )</h4>
                                </div>
                                <input type="hidden" name="language_code" class="form-control" value="<?php echo (isset($language_data->language_code) ? $language_data->language_code : '' ); ?>"  required="">
                                <input type="hidden" name="table_id" class="form-control" value="<?php echo (isset($menu_id) ? $menu_id : '' ); ?>"  required="">

                                <div class="accordion-body collapse <?php echo (isset($language_data->is_primary) && $language_data->is_primary == 1 ? 'show' : ''); ?>" id="panel-body-<?php echo $language_data->id; ?>" data-parent="#accordion">
                                     <?php  foreach ($translate_datas as $translate_data) { 
                                      $menu_value=$this->db->where('field_name','Menu_'.$menu_id.'_'.$translate_data->id.'_'.$language_data->language_code)->where('table_id',$menu_id)->where('lang_code',$language_data->language_code)->get('lang_data')->row();  
                                   ?>   
                                    <div class="form-group row">
                                        <label class="col-sm-3 col-form-label"><?php echo $translate_data->title; ?></label>
                                        <div class="col-sm-9">
                                            <input type="text" name="field_name[<?php echo $translate_data->id; ?>]" class="form-control" value="<?php echo (!empty($menu_value->lang_data) ? $menu_value->lang_data : $translate_data->title ); ?>" required="">
                                        </div>
                                    </div>
                                    <?php } ?>
                                    <div class="card-footer text-right">
                                        <?php  $url = base_url(get_lang().'/qm/menu/translate/'.(isset($menu_id) ? $menu_id : '' ).'/'.(!empty($site_id) ? $site_id : '' )); ?>
                                        <button type="button" onclick="add_update_image_details('add_form_translate<?php echo (isset($language_data->id) ? $language_data->id : '' )  ?>','<?php echo $url  ?>')" class="btn btn-primary qm_submit_btn"><?php echo lang('qmcore_update'); ?></button>
                                    </div>
                                </div>
                            </div>
                        </form>
                      <?php } ?>
                      
                    </div>
                    </div>
                  </div>
                  </div>
                </div>
              </div>
            </div>
        </section>
      </div>

