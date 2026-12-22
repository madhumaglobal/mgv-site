<?php 
if (!empty($content_component_setup['CONTACT_FORM_TITLE']->component_setup_value)) 
{
$color_scheme_number = !empty($component_colors->color_scheme_no) ? $component_colors->color_scheme_no : '';	

	$component_setup_contact_form_title = json_decode($content_component_setup['CONTACT_FORM_TITLE']->component_setup_value,true);
	if (!empty($component_setup_contact_form_title)) 
	{

		$component_setup_contact_form_description = json_decode($content_component_setup['CONTACT_FORM_DESC']->component_setup_value,true);
		$component_setup_contact_form_content = json_decode($content_component_setup['CONTACT_FORM_CONTENT']->component_setup_value,true);
		
		echo (!empty($content_component->main_row_start) ? '<'.$content_component->main_row_start : '' );
		echo (!empty($content_component->main_col_start) ? '<'.$content_component->main_col_start : '' );
		echo (!empty($content_component->row_start) ? '<'.$content_component->row_start : '' );
		echo (!empty($content_component->col_class) ? '<div class="'.$content_component->col_class.'">' : '' );
?>
		<section id="<?= strtolower($content_component->component_key) ?>_<?= $content_component->id ?>" class="<?= strtolower($content_component->component_key) ?> album py-4 bg-0<?php echo $color_scheme_number ?>-qm bg-gradient-0<?php echo $color_scheme_number ?>-qm text-0<?php echo $color_scheme_number ?>-qm">
		    <div class="container">
		    	<div class="px-4 py-4 text-center">
				<?= (!empty($content_component_setup['CONTACT_FORM_TITLE']->title_heading_type) ? '<h'.json_decode($content_component_setup['CONTACT_FORM_TITLE']->title_heading_type).' class="display-5 fw-bold">' : '<h1 class="display-5 fw-bold">') ?><?php echo (!empty($component_setup_contact_form_title) ? $component_setup_contact_form_title : '' ); ?><?= (!empty($content_component_setup['COLLAPSIBLE_CONTENT_TITLE']->title_heading_type) ? '</h'.json_decode($content_component_setup['CONTACT_FORM_TITLE']->title_heading_type).'>' : '</h1>') ?>
			        <div class="col-lg-12 mx-auto">
			          <p class="lead mb-2"><?php echo (!empty($component_setup_contact_form_description) ? $component_setup_contact_form_description : '' ); ?></p>
			        </div>
		      </div>
		      <?php 
					if (!empty($component_setup_contact_form_content)) 
					{
						$this->load->model('qmforms/qm_form_model');
						echo $createQMForm = $this->qm_form_model->createQMForm($component_setup_contact_form_content);
					}
				?>
		    </div>
		 </section>
		<?php 

		echo (!empty($content_component->col_class) ? '</div>' : '' );
		echo (!empty($content_component->row_end) ? '<'.$content_component->row_end : '' );
		echo (!empty($content_component->main_col_end) ? '<'.$content_component->main_col_end : '' );
		echo (!empty($content_component->main_row_end) ? '<'.$content_component->main_row_end : '' );
	}
}
?>
<script>
	function check_unique_field(form_type_key,field_name,element_id)
	{
		var value= $('#element_'+element_id).val();
		$.ajax({
			type: "POST",
			url: '<?= base_url(); ?>qmforms/qm_form/check_unique_field/'+form_type_key+'/'+field_name,
			data: { value:value},
			dataType: "json",
			success: function (msg) {
				
				if (msg.status == 201) {
					$('#submit_button').prop("disabled", false);
					$('#element_'+element_id).removeAttr("style");
					$('#element_msg_'+element_id).html('');
				} else {
					$('#submit_button').prop("disabled", true);
					$('#element_'+element_id).css('border-color','#dc3545');
					$("#element_"+element_id).css('background-image','#dc3545');
					$('#element_msg_'+element_id).html('is_unique');
					
				}
			},
		});

	}
</script>