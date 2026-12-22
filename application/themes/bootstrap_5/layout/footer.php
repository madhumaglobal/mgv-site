</div>
	<?php
	if (!empty($get_template_system_js_files['get_template_system_js_files'])) {
		foreach ($get_template_system_js_files['get_template_system_js_files'] as $get_template_system_js_file) {
			if (!empty($get_template_system_js_file->asset_path)) {
				if (filter_var($get_template_system_js_file->asset_path, FILTER_VALIDATE_URL) === FALSE) {
					
					
					echo '<script type="text/javascript" src="'.base_url().'assets/vendors/'.$get_template_system_js_file->asset_path.'"></script>';
				} else {

					echo '<script type="text/javascript" src="'.$get_template_system_js_file->asset_path.'"></script>';

				}
				
			}
		}
	}

	?>
	<?php include('global-css.php'); ?>
	<?php include('global-js.php'); ?>
	<?php if (file_exists(FCPATH.'assets/hello_qm/js/mgv-contact-form.js')) { ?>
		<script type="text/javascript" src="<?php echo base_url('assets/hello_qm/js/mgv-contact-form.js'); ?>"></script>
	<?php } ?>

</body>
</html>

<script>

(function () {
  'use strict'
  var forms = document.querySelectorAll('.needs-validation')
  Array.prototype.slice.call(forms)
    .forEach(function (button) {
		button.addEventListener('click', function (event) {
        if (!button.checkValidity()) {
			
          event.preventDefault()
          event.stopPropagation()
        }

        button.classList.add('was-validated')
      }, false)
    })
})()	
</script>
  




  <script type="text/javascript">
    $(document).ready(function () {
      $(function () {
        $('[data-toggle="tooltip"]').tooltip()
      });
    });
  </script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.13.2/jquery-ui.min.js"></script>
<script type="text/javascript">
    $(document).ready(function(){
        $("#globalsearchDevice").autocomplete({
            source: "<?php echo site_url('web/content/global_search?content_type_key=');?>"+localStorage.getItem('globalsearch_content_type_key')+'$',
            select: function(event, ui) { 
                    $("#globalsearchDevice").val(ui.item.name);
                    var result = ui.item.name.split(',');
                    var slug  = ui.item.slug;
					var lang_code  = ui.item.lang_code;
                    var content_type_key  = ui.item.content_type_key;
                if (result[0] != 'No Data Found'){
                    $('#globalsearchform').attr('action', "<?php echo site_url(); ?>"+lang_code+"/"+content_type_key+"/"+slug).submit();
                  
                }else{
                    $('#globalsearchform').attr('action', "<?php echo base_url(); ?>").submit();
                }
            }
        });
    });

	$('#globalsearchDevice').keydown(function (e) {
		if (e.keyCode == 13) {
			e.preventDefault();
		}
    });

	$('#globalsearch_content_type_key').change(function (e) {
		var globalsearch_content_type_key = $('select#globalsearch_content_type_key option:selected').val();
		localStorage.setItem('globalsearch_content_type_key', globalsearch_content_type_key);
	});

</script>
