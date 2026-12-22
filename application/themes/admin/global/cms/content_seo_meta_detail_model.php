<?php
    $mgv_seo_favicon = $this->setting_model->getAdminFavicon(!empty($site_details->id) ? $site_details->id : '');
    $mgv_seo_favicon_url = !empty($mgv_seo_favicon) ? base_url().getImageData(get_site_folder(!empty($site_details->id) ? $site_details->id : ''), $mgv_seo_favicon) : base_url('assets/defaults/mg-favicon.png');
    $mgv_seo_site_name = !empty($site_details->title) ? lang($site_details->title) : 'MGV Site';
    $mgv_seo_preview_url = mgv_content_permalink($edit_data);
    $mgv_seo_preview_title = (!empty($edit_data->{$meta_title_column}) ? $edit_data->{$meta_title_column} : (!empty($edit_data->{$title_column}) ? $edit_data->{$title_column} : ''));
    $mgv_seo_preview_description = (!empty($edit_data->{$meta_description_column}) ? strip_tags($edit_data->{$meta_description_column}) : (!empty($edit_data->{$description_column}) ? strip_tags(substr($edit_data->{$description_column},0,160)) : ''));
?>
<!--start - content seo meta library modal -->
<div class="modal-dialog modal-lg mgv-seo-snippet-dialog" >
    <div class="modal-content">
        <div class="modal-header">
            <div>
                <h4><?php echo lang('cms_content_edit_snippet_action'); ?></h4>
                <p class="mgv-seo-snippet-lead"><?php echo lang('cms_content_google_preview'); ?></p>
            </div>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            <form id="update_content_details" class="needs-validation" novalidate="">
                <input type="hidden" name="redirect_url"  value="<?php echo (!empty($redirect_url) ? $redirect_url : '' ); ?>" class="form-control">
                    <?php
                if (!empty($content_type_data->allow_meta_fields))
                {
                    ?>
                    <div class="mgv-seo-snippet-preview">
                        <div class="mgv-seo-snippet">
                            <div class="mgv-seo-snippet-site">
                                <img src="<?php echo $mgv_seo_favicon_url; ?>" alt="">
                                <div>
                                    <span class="mgv-seo-snippet-name"><?php echo htmlspecialchars($mgv_seo_site_name); ?></span>
                                    <span class="mgv-seo-snippet-url"><?php echo htmlspecialchars($mgv_seo_preview_url); ?></span>
                                </div>
                            </div>
                            <div class="mgv-seo-snippet-title" id="mgv_snippet_preview_title"><?php echo htmlspecialchars($mgv_seo_preview_title); ?></div>
                            <p class="mgv-seo-snippet-desc" id="mgv_snippet_preview_description"><?php echo htmlspecialchars($mgv_seo_preview_description); ?></p>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="meta_title"><?php echo lang('cms_content_field_meta_title'); ?></label>
                        <input type="text" id="meta_title" name="meta_title" class="form-control" value="<?php echo htmlspecialchars($mgv_seo_preview_title); ?>" required="">
                        <div class="mgv-seo-meter" data-meter-for="meta_title" data-max="60">
                            <span class="mgv-seo-meter-bar"><span></span></span>
                            <span class="mgv-seo-meter-count">0 / 60</span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="meta_description"><?php echo lang('cms_content_field_meta_description'); ?></label>
                        <textarea id="meta_description" name="meta_description" class="form-control" rows="4" required=""><?php echo htmlspecialchars($mgv_seo_preview_description); ?></textarea>
                        <div class="mgv-seo-meter" data-meter-for="meta_description" data-max="160">
                            <span class="mgv-seo-meter-bar"><span></span></span>
                            <span class="mgv-seo-meter-count">0 / 160</span>
                        </div>
                    </div>

                    <?php
                }
                    ?>
                    <div class="mgv-seo-snippet-actions">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal"><?php echo lang('qmcore_cancel_action'); ?></button>
                        <?php  $url = base_url(get_lang().'/cms/content/update_content_meta_details/'.$selected_language.'/'.$m_subdomain.'/'.$edit_data->id); ?>
                        <button type="button" onclick="add_update_image_details('update_content_details','<?php echo $url  ?>')" class="btn btn-primary qm_submit_btn"><?php echo lang('qmcore_update'); ?></button>
                    </div>
            </form>
        </div>
    </div>
</div>
<!--end - content seo meta library modal -->
<script>
    $(document).ready(function() {
        function updateSnippetMeter(input, maxChar) {
            var value = $(input).val() || '';
            var len = value.length;
            var meter = $('.mgv-seo-meter[data-meter-for="' + $(input).attr('id') + '"]');
            var width = Math.min(100, Math.round((len / maxChar) * 100));
            var state = 'is-good';
            if (len === 0 || len < Math.round(maxChar * 0.5)) {
                state = 'is-ok';
            }
            if (len > maxChar) {
                state = 'is-bad';
            }
            meter.removeClass('is-good is-ok is-bad').addClass(state);
            meter.find('.mgv-seo-meter-bar span').css('width', width + '%');
            meter.find('.mgv-seo-meter-count').text(len + ' / ' + maxChar);
        }

        function charLimit(input, maxChar) {
            var len = $(input).val().length;
            if (len > maxChar) {
                $(input).val($(input).val().substring(0, maxChar));
            }
        }

        $('#meta_title').on('input propertychange', function() {
            charLimit(this, 60);
            $('#mgv_snippet_preview_title').text($(this).val());
            updateSnippetMeter(this, 60);
        });
        $('#meta_description').on('input propertychange', function() {
            charLimit(this, 160);
            $('#mgv_snippet_preview_description').text($(this).val());
            updateSnippetMeter(this, 160);
        });

        updateSnippetMeter('#meta_title', 60);
        updateSnippetMeter('#meta_description', 160);
    });
</script>
