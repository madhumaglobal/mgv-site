<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="card mgv-settings-card">
                        <div class="card-header">
                            <h4><?php echo lang('qmcore_color_schemes_title'); ?></h4>
                        </div>
                        <div class="card-body">
                            <div class="row mgv-settings-layout">
                                <?php $this->load->view(ADMIN_THEME_PREFIX.$active_theme.'/qmcore/settings_nav'); ?>
                                <div class="col-lg-9 col-md-8 mgv-settings-content">
                                    <table class="table table-bordered">
                                        <tbody>
                                        <?php
                                        if (!empty($color_scheme_data)) {
                                            $x=1;
                                            foreach ($color_scheme_data as $color_scheme) {?>
                                            <tr>
                                                <td class="pt-4 pb-4">
                                                    <div class="form-group row">
                                                        <div class="col-sm-9">
                                                            <div class="pretty p-switch">
                                                            <input type="checkbox" name="color_scheme_status" <?php echo (($color_scheme->status == 1 ) ? 'checked' : ''); ?> onchange="color_schemes_status_change('<?php echo $color_scheme->id;  ?>');" id="color_scheme_status<?php echo $color_scheme->id;  ?>"/>
                                                            <div class="state p-primary">
                                                            <label></label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    </div>
                                                </td>
                                                <td class="pt-4 pb-4">
                                                    
                                                    <strong><?php echo $color_scheme->scheme_name; 
                                                         $count_content_components = $this->db->where('color_scheme_id',$color_scheme->id)->get('content_components')->num_rows();
                                                         
                                                         ?> (<?php echo (!empty($count_content_components) ? $count_content_components : '0' ); ?>)</strong>
                                                    <?php 
                                                    $is_allow = is_action_allow('p_update_color_scheme');
                                                    if(!empty($is_allow) && $is_allow == 1)
                                                    {
                                                    ?>
                                                    <div class="table-links">
                                                        <a href="javascript:void(0)" onclick="editColorSchemesModal('<?php echo $color_scheme->id ; ?>');"><?php echo lang('qmcore_edit_action'); ?></a>
                                                    </div>
                                                    <?php 
                                                    }
                                                    ?>
                                                </td>
                                                <td class="pt-4 pb-4">
                                                    <i class="fas fa color-scheme-box-sm" style="background-color: <?php echo $color_scheme->background_color; ?>" data-toggle="tooltip" data-placement="top" data-original-title="<?php echo lang('qmcore_color_schemes_bg_color'); ?>"></i>

                                                    <i class="fas fa color-scheme-box-sm" style="background-color: <?php echo $color_scheme->background_gradient_color; ?>" data-toggle="tooltip" data-placement="top" data-original-title="<?php echo lang('qmcore_color_schemes_bg_gradient_color'); ?>"></i>

                                                    <i class="fas fa color-scheme-box-sm" style="background-color: <?php echo $color_scheme->text_color; ?>" data-toggle="tooltip" data-placement="top" data-original-title="<?php echo lang('qmcore_color_schemes_text_color'); ?>"></i>

                                                    <i class="fas fa color-scheme-box-sm" style="background-color: <?php echo $color_scheme->solid_button_background_color; ?>" data-toggle="tooltip" data-placement="top" data-original-title="<?php echo lang('qmcore_color_schemes_solid_btn_bg_color'); ?>"></i>

                                                    <i class="fas fa color-scheme-box-sm" style="background-color: <?php echo $color_scheme->solid_button_label_color; ?>" data-toggle="tooltip" data-placement="top" data-original-title="<?php echo lang('qmcore_color_schemes_solid_btn_label_color'); ?>"></i>

                                                    <i class="fas fa color-scheme-box-sm" style="background-color: <?php echo $color_scheme->outline_button_color; ?>" data-toggle="tooltip" data-placement="top" data-original-title="<?php echo lang('qmcore_color_schemes_outline_btn_color'); ?>"></i>

                                                    <i class="fas fa color-scheme-box-sm" style="background-color: <?php echo $color_scheme->shadow_color; ?>" data-toggle="tooltip" data-placement="top" data-original-title="<?php echo lang('qmcore_color_schemes_shadow_color'); ?>"></i>

                                                    <i class="fas fa color-scheme-box-sm" style="background-color: <?php echo $color_scheme->active_color; ?>" data-toggle="tooltip" data-placement="top" data-original-title="<?php echo lang('qmcore_color_schemes_active_color'); ?>"></i>

                                                    <i class="fas fa color-scheme-box-sm" style="background-color: <?php echo $color_scheme->active_bg_color; ?>" data-toggle="tooltip" data-placement="top" data-original-title="<?php echo lang('qmcore_color_schemes_active_bg_color'); ?>"></i>

                                                    <br>

                                                    <i class="fas fa color-scheme-box-sm" style="background-color: <?php echo $color_scheme->background_color_two; ?>" data-toggle="tooltip" data-placement="top" data-original-title="<?php echo lang('qmcore_color_schemes_bg_color'); ?> 2"></i>

                                                    <i class="fas fa color-scheme-box-sm" style="background-color: <?php echo $color_scheme->text_color_two; ?>" data-toggle="tooltip" data-placement="top" data-original-title="<?php echo lang('qmcore_color_schemes_text_color'); ?> 2"></i>

                                                    <i class="fas fa color-scheme-box-sm" style="background-color: <?php echo $color_scheme->solid_button_background_color_two; ?>" data-toggle="tooltip" data-placement="top" data-original-title="<?php echo lang('qmcore_color_schemes_solid_btn_bg_color'); ?> 2"></i>

                                                    <i class="fas fa color-scheme-box-sm" style="background-color: <?php echo $color_scheme->solid_button_label_color_two; ?>" data-toggle="tooltip" data-placement="top" data-original-title="<?php echo lang('qmcore_color_schemes_solid_btn_label_color'); ?> 2"></i>

                                                    <i class="fas fa color-scheme-box-sm" style="background-color: <?php echo $color_scheme->outline_button_color_two; ?>" data-toggle="tooltip" data-placement="top" data-original-title="<?php echo lang('qmcore_color_schemes_outline_btn_color'); ?> 2"></i>

                                                    <i class="fas fa color-scheme-box-sm" style="background-color: <?php echo $color_scheme->active_color_two; ?>" data-toggle="tooltip" data-placement="top" data-original-title="<?php echo lang('qmcore_color_schemes_active_color'); ?> 2"></i>

                                                    <i class="fas fa color-scheme-box-sm" style="background-color: <?php echo $color_scheme->active_bg_color_two; ?>" data-toggle="tooltip" data-placement="top" data-original-title="<?php echo lang('qmcore_color_schemes_active_bg_color'); ?> 2"></i>
                                                    
                                                    <br>

                                                    <i class="fas fa color-scheme-box-sm" style="background-color: <?php echo $color_scheme->background_color_three; ?>" data-toggle="tooltip" data-placement="top" data-original-title="<?php echo lang('qmcore_color_schemes_bg_color'); ?> 3"></i>

                                                    <i class="fas fa color-scheme-box-sm" style="background-color: <?php echo $color_scheme->text_color_three; ?>" data-toggle="tooltip" data-placement="top" data-original-title="<?php echo lang('qmcore_color_schemes_text_color'); ?> 3"></i>

                                                    <i class="fas fa color-scheme-box-sm" style="background-color: <?php echo $color_scheme->solid_button_background_color_three; ?>" data-toggle="tooltip" data-placement="top" data-original-title="<?php echo lang('qmcore_color_schemes_solid_btn_bg_color'); ?> 3"></i>

                                                    <i class="fas fa color-scheme-box-sm" style="background-color: <?php echo $color_scheme->solid_button_label_color_three; ?>" data-toggle="tooltip" data-placement="top" data-original-title="<?php echo lang('qmcore_color_schemes_solid_btn_label_color'); ?> 3"></i>

                                                    <i class="fas fa color-scheme-box-sm" style="background-color: <?php echo $color_scheme->outline_button_color_three; ?>" data-toggle="tooltip" data-placement="top" data-original-title="<?php echo lang('qmcore_color_schemes_outline_btn_color'); ?> 3"></i>


                                                    
                                                </td>
                                                
                                            </tr>
                                            <?php $x++; 
                                            } 
                                        } 
                                        ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>









<script type="text/javascript">
    function color_schemes_status_change(color_scheme_id)
    {
        if(!$('input:checkbox#color_scheme_status'+color_scheme_id).is(':checked')){
        var status = 0;
        }else{
        var status = 1;
        }
    
        $.ajax({
            url: '<?php echo base_url(); ?>qmcore/color_scheme/colorSchemesStatusUpdate/'+ color_scheme_id +'/'+ status,
            type: 'get',
            dataType: 'JSON',
            success: function (data)
            {

                if (data.status == 400)
                {
                    error_message(data.msg, data.msg_type, "");
                }
                if (data.status == 401)
                {
                    error_message(data.msg, data.msg_type, data.url);
                }
                if (data.status == 200)
                {
                    success_message(data.msg, data.msg_type);
                }
                if (data.status == 201)
                {
                    var r_url = data.url;

                    success_message(data.msg, data.msg_type, 1, r_url);
                }
            }
        });
    }
        
</script>  

<script type="text/javascript">
    function editColorSchemesModal(color_scheme_id) {
        $.ajax({
            url: "<?php echo base_url(); ?>qmcore/setting/edit_color_schemes_setting_model/<?= $m_subdomain ?>/"+color_scheme_id,
            success: function(result) {
                $('.show--media-library-model').modal('show');
                $('.show--media-library-model').html('');
                $('.show--media-library-model').html(result);
                $(".colorpickerinput").colorpicker({
                format: 'hex',
                component: '.input-group-append',
                });

            }
        });
    }
</script>
