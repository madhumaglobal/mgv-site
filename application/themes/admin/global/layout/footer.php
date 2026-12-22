
      <footer class="main-footer">
        <div class="footer-left">
          Thank you for creating with <a href="<?php echo base_url(); ?>"><?php echo SYS_NAME ?></a>.
        </div>
        <div class="footer-right">
          Version <?php echo defined('PRODUCT_VERSION') ? PRODUCT_VERSION : SYS_VERSION; ?>
        </div>
      </footer>
    </div>
  </div>
  <div class="modal fade bd-example-modal-lg show--media-library-model" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"
    aria-hidden="true" >
    <div class="modal-dialog modal-lg"></div>
  </div>
 
  <!-- General JS Scripts -->
  <script src="<?php echo base_url() ?>assets/admin/global/js/app.min.js"></script>
  <!-- JS Libraies -->
  <script src="<?php echo base_url() ?>assets/admin/global/bundles/chocolat/dist/js/jquery.chocolat.min.js"></script>
  <!-- Page Specific JS File -->
  <script src="<?php echo base_url() ?>assets/admin/global/js/page/gallery1.js"></script>
  <!-- JS Libraies -->
  <script src="<?php echo base_url() ?>assets/admin/global/bundles/bootstrap-colorpicker/dist/js/bootstrap-colorpicker.min.js"></script>
  <script src="<?php echo base_url() ?>assets/admin/global/bundles/jquery-validation/dist/jquery.validate.min.js"></script>
  <script src="<?php echo base_url() ?>assets/admin/global/bundles/jquery-steps/jquery.steps.min.js"></script>
  <script src="<?php echo base_url() ?>assets/admin/global/js/page/form-wizard.js"></script>
    <!-- JS Libraies -->
  <script src="<?php echo base_url() ?>assets/admin/global/bundles/codemirror/lib/codemirror.js"></script>
  <script src="<?php echo base_url() ?>assets/admin/global/bundles/codemirror/mode/xml/xml.js"></script>
  <script src="<?php echo base_url() ?>assets/admin/global/bundles/codemirror/mode/css/css.js"></script>
  <script src="<?php echo base_url() ?>assets/admin/global/bundles/jquery-selectric/jquery.selectric.min.js"></script>
  <script src="<?php echo base_url() ?>assets/admin/global/bundles/upload-preview/assets/js/jquery.uploadPreview.min.js"></script>
  <script src="<?php echo base_url() ?>assets/admin/global/bundles/bootstrap-tagsinput/dist/bootstrap-tagsinput.min.js"></script>
  <script src="<?php echo base_url() ?>assets/admin/global/js/page/posts.js"></script>
    <!-- JS Libraies -->
  <script src="<?php echo base_url() ?>assets/admin/global/bundles/datatables/datatables.min.js"></script>
  <script src="<?php echo base_url() ?>assets/admin/global/bundles/datatables/DataTables-1.10.16/js/dataTables.bootstrap4.min.js"></script>
  <script src="<?php echo base_url() ?>assets/admin/global/bundles/jquery-ui/jquery-ui.min.js"></script>
  <script src="<?php echo base_url() ?>assets/admin/global/bundles/editable-table/mindmup-editabletable.js"></script>
  <!-- Page Specific JS File -->
  <script src="<?php echo base_url() ?>assets/admin/global/js/page/editable-table.js"></script>
  <!-- Page Specific JS File -->
  <script src="<?php echo base_url() ?>assets/admin/global/js/page/datatables.js"></script>
    <!-- JS Libraies -->
    <script src="<?php echo base_url() ?>assets/admin/global/bundles/chartjs/chart.min.js"></script>
    <!-- Page Specific JS File -->
    <script src="<?php echo base_url() ?>assets/admin/global/js/page/chart-chartjs.js"></script>
  <!-- Template JS File -->
  <script src="<?php echo base_url() ?>assets/admin/global/js/scripts.js"></script>
  <!-- JS Libraies -->
  <script src="<?php echo base_url() ?>assets/admin/global/bundles/echart/echarts.js"></script>
  <!-- Page Specific JS File -->
  <script src="<?php echo base_url() ?>assets/admin/global/js/page/index.js"></script>
  <!-- Custom JS File -->
  <script src="<?php echo base_url() ?>assets/admin/global/js/custom.js"></script>
   <!-- Common JS Method File -->
  <script src="<?php echo base_url() ?>assets/admin/global/js/common_js_helper.js"></script>
  <script src="<?php echo base_url() ?>assets/admin/global/js/jquery.nestable.js"></script>
  <!-- JS Libraies -->
  <script src="<?php echo base_url() ?>assets/global/sweetalert/sweetalert.min.js"></script>
  <!-- Page Specific JS File -->
  <script src="<?php echo base_url() ?>assets/global/js/page/sweetalert.js"></script>
  <!-- JS Libraies -->
  <script src="<?php echo base_url() ?>assets/global/izitoast/js/iziToast.min.js"></script>
  <!-- Page Specific JS File -->
  <script src="<?php echo base_url() ?>assets/global/js/page/toastr.js"></script>
    <!-- Page icon JS File -->
  <script src="<?php echo base_url() ?>assets/admin/global/js/page/ion-icons.js"></script>
  <script src="<?php echo base_url() ?>assets/admin/global/bundles/select2/dist/js/select2.full.min.js"></script>
  <!-- JS Libraies -->
  <script src="<?php echo base_url() ?>assets/admin/global/bundles/dropzonejs/min/dropzone.min.js"></script>
  <!-- Page Daterangepicker JS File -->
  <script src="<?php echo base_url() ?>assets/admin/global/bundles/bootstrap-daterangepicker/daterangepicker.js"></script>
  <!-- Page Timepicker JS File -->
  <script src="<?php echo base_url() ?>assets/admin/global/bundles/bootstrap-timepicker/js/bootstrap-timepicker.min.js"></script>
  <!-- pdf download JS File -->
  <script src="<?php echo base_url() ?>assets/vendors/jspdf/jspdf.min.js"></script>
  <script src="<?php echo base_url() ?>assets/vendors/jspdf/html2canvas.js"></script>

</body>
</body>

</html>
<script type="text/javascript">
$(".colorpickerinput").colorpicker({
  format: 'hex',
  component: '.input-group-append',
});

  function viewMediaModel(image_type,site_id='') {
    /* image_type single and multiple*/
     $.ajax({
         url: "<?php echo base_url(); ?>cms/image/media_library_model/"+image_type+"/"+site_id,
         cache: false,
         success: function(result) {
             $('.show--media-library-model').html(result);
             $('.show--media-library-model').modal('show');
         }
     });
  }

  function preview_media_image(image_type,image_hidden_id='',site_folder='')
  {
    if(image_hidden_id != ''){
      var image_id = $('#'+image_hidden_id).val();
    }else{
      var image_id = $("#image_id").val();
    }
      $.ajax({
         url: "<?php echo base_url(); ?>cms/image/preview_media_image/"+image_type+"/"+site_folder,
         type:'post',
         data:{image_id:image_id},
           success: function(result) {
             if(image_hidden_id != ''){
              $('#preview_'+image_hidden_id).html(result);
             }else{
              $('#preview_image').html(result);
             }
         }
         
      });
  }

  function preview_video(video_type,video_hidden_id='',site_folder='')
  {
    if(video_hidden_id != ''){
      var video_id = $('#'+video_hidden_id).val();
    }else{
      var video_id = $("#video_id").val();
    }
      $.ajax({
         url: "<?php echo base_url(); ?>cms/video/preview_video_thumbnail/"+video_type+"/"+site_folder,
         type:'post',
         data:{video_id:video_id},
           success: function(result) {
             if(video_hidden_id != ''){
              $('#preview_'+video_hidden_id).html(result);
             }else{
              $('#preview_video').html(result);
             }
         }

      });
  }



  function delete_preview_image(image_type,id,hidden_image_id='',site_folder='')
  {
    swal({
      title: "Are you sure?",
      text: 'Once deleted, you will not be able to recover this data.',
      icon: 'warning',
      buttons: true,
      dangerMode: true,
    })
    .then((willDelete)=>{

      if (willDelete) {

            if(hidden_image_id != ''){
              var image_id = $("#"+hidden_image_id).val();
             
            }else{
              var image_id = $("#image_id").val();
            }
            var ImageIdArray = image_id.split(',');
            var images =[];
            $.each(ImageIdArray, function(index, value) { 
              if (value != '') {
                if (value != id) {
                  images.push(value);
                }
              }
            }); 
            var image_ids = images.join(', ');
            if(hidden_image_id != ''){
              $("#"+hidden_image_id).val(image_ids);
              preview_media_image(image_type,hidden_image_id,site_folder);
            }else{
              $("#image_id").val(image_ids);
              preview_media_image(image_type,'',site_folder);
            }
            
      } 
    })     
  }



  function deletePreviewFeacherdImage(image_type,id,hidden_image_id='',site_folder='')
  {
    swal({
      title: "Are you sure?",
      text: 'Once deleted, you will not be able to recover this data.',
      icon: 'warning',
      buttons: true,
      dangerMode: true,
    })
    .then((willDelete)=>{

      if (willDelete) {

            if(hidden_image_id != ''){
              var image_id = $("#"+hidden_image_id).val();
             
            }else{
              var image_id = $("#image_id").val();
            }
            var ImageIdArray = image_id.split(',');
            var images =[];
            $.each(ImageIdArray, function(index, value) { 
              if (value != '') {
                if (value != id) {
                  images.push(value);
                }
              }
            }); 
            var image_ids = images.join(', ');
            if(hidden_image_id != ''){
              $("#"+hidden_image_id).val(image_ids);
              preview_media_image(image_type,hidden_image_id,site_folder);
            }else{
              $("#image_id").val(image_ids);
              preview_media_image(image_type,'',site_folder);
            }
            $(".set_featured_image").show();
            $(".set_featured_image").html('<input type="hidden" name="image_id" id="image_id"><a href="javascript:void(0)"  onclick="viewContentMediaModel(`single`);"><?= lang('cms_content_field_set_cover_img'); ?></a>');
            
            
      } 
    })     
  }

  function delete_preview_video(video_type,id,hidden_video_id='',site_folder='')
  {
    swal({
      title: "Are you sure?",
      text: 'Once deleted, you will not be able to recover this data.',
      icon: 'warning',
      buttons: true,
      dangerMode: true,
    })
    .then((willDelete)=>{

      if (willDelete) {

            if(hidden_video_id != ''){
              var video_id = $("#"+hidden_video_id).val();
             
            }else{
              var video_id = $("#video_id").val();
            }
            var ImageIdArray = video_id.split(',');
            var images =[];
            $.each(ImageIdArray, function(index, value) { 
              if (value != '') {
                if (value != id) {
                  images.push(value);
                }
              }
            }); 
            var video_ids = images.join(', ');
            if(hidden_video_id != ''){
              $("#"+hidden_video_id).val(video_ids);
              preview_video(video_type,hidden_video_id,site_folder);
            }else{
              $("#video_id").val(video_ids);
              preview_video(video_type,'',site_folder);
            }
            
      } else {
      }
    })     
  }



  function delete_preview_doc(doc_type,id,hidden_doc_id='',site_folder='')
  {
    swal({
      title: "Are you sure?",
      text: 'Once deleted, you will not be able to recover this data.',
      icon: 'warning',
      buttons: true,
      dangerMode: true,
    })
    .then((willDelete)=>{

      if (willDelete) {

            if(hidden_doc_id != ''){
              var doc_id = $("#"+hidden_doc_id).val();
             
            }else{
              var doc_id = $("#doc_id").val();
            }
            var ImageIdArray = doc_id.split(',');
            var images =[];
            $.each(ImageIdArray, function(index, value) { 
              if (value != '') {
                if (value != id) {
                  images.push(value);
                }
              }
            }); 
            var doc_ids = images.join(', ');
            if(hidden_doc_id != ''){
              $("#"+hidden_doc_id).val(doc_ids);
              preview_document(doc_type,hidden_doc_id,site_folder);
            }else{
              $("#doc_id").val(doc_ids);
              preview_document(doc_type,'',site_folder);
            }
            
      } else {
      }
    })     
  }


  function set_min_sidebar(status)
  {
    $.ajax({
        url: "<?php echo base_url(get_lang()); ?>/qmcore/home/set_min_sidebar/"+status,
          success: function(result) {
        }
    });
  }
</script>

<script>
    $(document).ready(function()
    {
        var updateOutput = function(e)
        {
            var list   = e.length ? e : $(e.target),
                output = list.data('output');
            if (window.JSON) {
                output.val(window.JSON.stringify(list.nestable('serialize')));//, null, 2));
            } else {
                output.val('JSON browser support required for this demo.');
            }
        };

        // activate Nestable for list 1
        $('#nestable').nestable({
            group: 1
        })
        .on('change', updateOutput);

        // output initial serialised data
        updateOutput($('#nestable').data('output', $('#nestable-output')));

    });

    
    $(".inputtag").tagsinput('items');



</script>

<script>
  tinymce.init({
    selector: '.tinymce-editor',
    document_base_url: '<?php echo base_url() ?>/',
    height: 500,
    plugins: [
    'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
    'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
    'insertdatetime', 'media', 'table', 'help', 'wordcount'
    ],
    toolbar: 'undo redo | blocks | ' +
    'bold italic backcolor | alignleft aligncenter ' +
    'alignright alignjustify | bullist numlist outdent indent | ' +
    'removeformat | help',
    content_style: 'body { font-family:Helvetica,Arial,sans-serif; font-size:16px }'
  });
</script>
<script>
  (function () {
    function markAddNewButtons(root) {
      (root || document).querySelectorAll('.card-header h4 a').forEach(function (el) {
        if (el.classList.contains('page-title-action') || el.classList.contains('hide')) {
          return;
        }
        if (!el.querySelector('.fa-plus, .fas.fa-plus')) {
          return;
        }
        el.classList.add('page-title-action');
        el.classList.remove('btn-icon', 'btn-primary', 'btn-sm');
        el.removeAttribute('data-toggle');
        el.textContent = 'Add New';
      });
    }
    function markIconButtons(root) {
      (root || document).querySelectorAll('a.btn-sm, a.btn-primary, button.btn-sm, a.btn-icon, button.btn-icon').forEach(function (el) {
        if (el.classList.contains('page-title-action') || el.classList.contains('icon-left') || el.classList.contains('icon-right') || el.classList.contains('icon-nameon-left')) {
          return;
        }
        if (el.closest('.input-group, .input-group-btn, .card-header-action')) {
          el.classList.remove('btn-icon');
          return;
        }
        var text = (el.textContent || '').replace(/\u00a0/g, ' ').trim();
        if (!text && el.querySelector('i, svg, .fa, .fas, .far, .fab')) {
          el.classList.add('btn-icon');
        }
      });
    }
    markAddNewButtons(document);
    markIconButtons(document);
    if (window.jQuery) {
      jQuery(document).ajaxComplete(function () {
        markAddNewButtons(document);
        markIconButtons(document);
      });
    }
  })();
</script>
<script>
  (function () {
    function syncCollapseLabel() {
      var link = document.querySelector('.mgv-collapse-menu a');
      if (!link) {
        return;
      }
      var folded = document.body.classList.contains('sidebar-mini');
      var label = folded ? 'Expand menu' : 'Collapse menu';
      link.setAttribute('data-menu-label', label);
      link.setAttribute('aria-label', label);
      var text = link.querySelector('span:not(.mgv-collapse-icon)');
      if (text) {
        text.textContent = label;
      }
    }
    syncCollapseLabel();
    if (window.MutationObserver) {
      new MutationObserver(syncCollapseLabel).observe(document.body, { attributes: true, attributeFilter: ['class'] });
    }
    document.addEventListener('click', function (event) {
      if (event.target.closest('[data-toggle="sidebar"]')) {
        setTimeout(syncCollapseLabel, 0);
      }
    });
  })();
</script>


