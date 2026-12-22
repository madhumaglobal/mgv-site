<!--start - Components modal -->
<div class="modal-dialog modal-lg mgv-components-dialog" id="ComponentsModel">
    <div class="modal-content">
        <div class="modal-header">
            <div>
                <h4><?php echo lang('cms_content_add_component'); ?></h4>
                <p class="mgv-row-modal-lead"><?php echo lang('cms_content_component_popup_desc'); ?></p>
            </div>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            <div class="mgv-component-toolbar">
                <input type="search" id="mgv_component_search" class="form-control" placeholder="<?php echo htmlspecialchars(lang('cms_content_component_search')); ?>" autocomplete="off">
            </div>
            <div id="library_pan">
            <?php 
                if (!empty($global_component_list)) {
            ?>
                <div class="icon-container" id="load_data"></div>
                <div class="mgv-component-empty hide" id="mgv_component_empty"><?php echo lang('cms_content_component_search_empty'); ?></div>
            <?php 
                } 
            ?>
            </div>
        </div>
    </div>
</div>
<!--end - Components Modal -->

<script>
    function load_components_data()
    {
        $.ajax({
            url:"<?php echo base_url('cms/content/components_load_model/'.$component_position.'/'.$content_id.'/'.$m_subdomain.'/'.$content_row_id); ?>",
            method:"POST",
            data:{redirect_url:'<?= $redirect_url ?>'},
            cache:false,
            success:function(data)
            {
                $('#load_data').append(data);
                mgvFilterComponents();
            }
        });
    }

    function mgvFilterComponents()
    {
        var query = ($('#mgv_component_search').val() || '').toLowerCase();
        var visible = 0;
        $('#load_data .mgv-component-card').each(function() {
            var haystack = ($(this).attr('data-search') || $(this).text() || '').toLowerCase();
            var match = query === '' || haystack.indexOf(query) !== -1;
            $(this).toggleClass('hide', !match);
            if (match) {
                visible++;
            }
        });
        $('#mgv_component_empty').toggleClass('hide', visible > 0);
    }

    $(document).off('input.mgvComponentSearch').on('input.mgvComponentSearch', '#mgv_component_search', mgvFilterComponents);
</script>
