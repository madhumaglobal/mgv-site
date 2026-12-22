  <link rel="stylesheet" href="<?php echo base_url() ?>assets/admin/global/bundles/codemirror/theme/lucario.css">
<!-- Main Content -->
<div class="main-content">
    <section class="section">
    <div class="section-body">
        <div class="row">
            <div class="col-12">
            <div class="card mgv-settings-card">
                <form id="add_form_custom_css" class="needs-validation" novalidate="">
                    <div class="card-header">
                        <h4>
                        <?php echo lang('cms_themes_custom_css');   ?>   
                        </h4>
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
                                <li class="breadcrumb-item"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/dashboard'); ?>"><?php echo lang('qmcore_home_title'); ?></a></li>
                                <li class="breadcrumb-item"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/dashboard'); ?>"><?=  lang(get_module_title('cms')); ?></a></li>
                                <li class="breadcrumb-item"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/cms/templates'); ?>"><?php echo lang($getActiveTemplatedata->title); ?></a></li>
                                <li class="breadcrumb-item active" aria-current="page"><?php echo lang('cms_themes_custom_css'); ?></li>
                            </ol>
                        </nav>
                        <div class="row">
                            <div class="col-sm-12">
                                <p>
                                    <?php echo lang('cms_themes_custom_css_desc'); ?>
                                </p>
                            </div>
                        </div>
                        <div class="form-group row">
                            <div class="col-sm-12">
                                <?php
                                $custom_css_file = FCPATH.ltrim(str_replace('\\', '/', (string) $file_path), '/');
                                $custom_css_content = is_file($custom_css_file) ? file_get_contents($custom_css_file) : '';
                                ?>
                                <textarea id="custom_css" name="custom_css" class="form-control codeeditor" required=""><?= htmlspecialchars((string) $custom_css_content, ENT_QUOTES, 'UTF-8'); ?></textarea>
                            </div>
                        </div>

                        <div class="card-footer text-right">
                            <?php 
                                $url = site_url('qm/site/'.$m_subdomain.'/cms/template/custom-css');
                            ?>
                            <button type="button" onclick="add_update_image_details('add_form_custom_css','<?php echo $url  ?>')" class="btn btn-primary qm_submit_btn"><?php echo lang('qmcore_update'); ?></button>
                        </div>

                    </div>
                    </div>
                    </div>
                </form>
            </div>
            </div>
        </div>
    </section>
</div>
<script>
$( document ).ready(function() {
    $("#custom_css").each(function () {
      let editor = CodeMirror.fromTextArea(this, {
        lineNumbers: true,
        theme: "lucario",
        mode: "text/css",
        height: 500,
        foldGutter: true,
        gutters: ["CodeMirror-linenumbers", "CodeMirror-foldgutter", "CodeMirror-lint-markers"],
        lint: true,
        cursorBlinkRate: false
      });
      editor.setSize("100%", 500);
      editor.on("blur", function(){editor.save();});
    });    
});
</script>
