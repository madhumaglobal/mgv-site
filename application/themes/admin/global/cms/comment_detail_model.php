
<?php 
$this->load->helper('captcha');
$captcha = create_captcha(array(
    'img_path'      => 'captcha/',
    'img_url'       => base_url('/captcha/'),
    'font_path'     => 'captcha/fonts/captcha.ttf',
    'img_width'     => 300,
    'img_height'    => 64,
    'expiration'    => 600, //5 min
    'word_length'   => 4,
    'font_size'     => 16,
    'img_id'        => 'captcha_image_id',
    'pool'          => '0123456789abcdefghijklmnopqrstuvwxyz',
    'colors'        => array(
            'background' => array(255, 255, 255),
            'border' => array(228, 229, 231),
            'text' => array(49, 141, 1),
            'grid' => array(240, 240, 240)
    )
));

$captcha_image = $captcha['image'];
$this->session->set_userdata('captcha', $captcha['word']);
?>
<!--start - media library modal -->
<div class="modal-dialog modal-xl" >
      <div class="modal-content">
        <div class="modal-header">
        <h5><?php echo lang('cms_comment_add_title') ?> </h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>

        <div class="modal-body col-lg-12 col-md-12 col-sm-12 col-xs-12 col-12">
          <!-- <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-12"> -->
         <!--    <div class="card-body"> -->
            
                <form id="qm_content_comment_data" class="needs-validation" novalidate="">
                    <input type="hidden" name="redirect_url"  value="<?php echo (!empty($redirect_url) ? $redirect_url : '' ); ?>" class="form-control">
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label"><?php echo lang('cms_comment_fname'); ?></label>
                        <div class="col-sm-9">
                        <input class="form-control form-control" type="hidden" value="<?= $content_id ?>" name="content_id">
                        <input type="text" name="name" class="form-control" required="" value="<?= (!empty($getActiveUserdata->display_name) ? $getActiveUserdata->display_name : '' ) ?>"  required="">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label"><?php echo lang('cms_comment_femail'); ?></label>
                        <div class="col-sm-9">
                        <input class="form-control" type="email" value="<?= (!empty($getActiveUserdata->email_id) ? $getActiveUserdata->email_id : '' ) ?>" name="email">
                        </div>
                    </div>
                   
    
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label"><?php echo lang('cms_comment_fcontact'); ?></label>
                        <div class="col-sm-9">
                            <input class="form-control" type="number" value="<?= (!empty($getActiveUserdata->mobile_number) ? $getActiveUserdata->mobile_number : '' ) ?>"  name="contact_no">
                        </div>
                    </div>
                 

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label"><?php echo lang('cms_comment_fweb'); ?></label>
                        <div class="col-sm-9">
                            <input class="form-control" type="text" value="<?= (isset($_SERVER['HTTPS']) ? "https://" : "http://").getSiteurlBySiteId($site_details->id); ?>"  name="website">
                        </div>
                    </div>
                    <input type="hidden" class="form-control form-control" type="text" value="<?php echo $captcha['word']; ?>" placeholder="captcha" name="captcha" required="">

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label"><?php echo lang('cms_comment_ftext'); ?></label>
                        <div class="col-sm-9">
                        <textarea class="form-control form-control" name="comment" required=""></textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label"></label>
                        <div class="col-sm-9">
                            <?= $captcha_image ?>
                        </div>
                    </div>



                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label"><?php echo lang('cms_comment_fcaptcha'); ?></label>
                        <div class="col-sm-9">
                        <input type="text" name="captcha_value" placeholder="Enter Captcha" id="cap_sum" class="form-control form-control" required="">
                        </div>
                    </div>



                    <div class="text-center">
                        <?php    $url =  base_url('cms/content/add_comments/'.$m_subdomain.'/'.$content_id);
                          $captcha_refresh_url = base_url('qmforms/qm_form/refresh_captcha');  ?>
                        <button type="button" onclick="submitFormDetails('qm_content_comment_data','<?= $url ?>','<?= $captcha_refresh_url ?>')" class="btn btn-primary qm_submit_btn"><?php echo lang('qmcore_update'); ?></button>
                    </div>
                </form>
            <!-- </div> -->
          <!-- </div> -->
        </div>
      </div>
    </div>
<!--end - media library Modal -->

<script>
	function submitFormDetails(form_id, url,refresh_captcha_url='')
	{
		rquired_check();
		var data = new FormData(document.getElementById(form_id));
		$.ajax({
			url: url,
			type: 'POST',
			processData: false,
			contentType: false,
			dataType: 'JSON',
			data: data,
			success: function (data)
			{
				if (data.status == 400)
				{
					$("#qm_form_message_div").html('');
					$("#qm_form_message_div").html(data.msg);

					if(refresh_captcha_url != '')
					{
						refresh_captcha('captcha_img_div', refresh_captcha_url);
					}
					
				}

				if (data.status == 402)
				{
					$("#cap_sum").css('border-color','#dc3545');
					$("#cap_sum").css('background-image','#dc3545');
					refresh_captcha('captcha_img_div', refresh_captcha_url);


				}

				if (data.status == 401)
				{
					var r_url = data.url;
					refresh_captcha('captcha_img_div', refresh_captcha_url);
					window.location.href = r_url;
				}
				if (data.status == 200)
				{
					$("#qm_form_message_div").html('');
					$("#qm_form_message_div").html(data.msg);
					refresh_captcha('captcha_img_div', refresh_captcha_url);
				}
				if (data.status == 201)
				{
					var r_url = data.url;
					window.location.href = r_url;
					if(refresh_captcha_url != '')
					{
						refresh_captcha('captcha_img_div', refresh_captcha_url);
					}
				}

			}
		});
	}

    function rquired_check()
	{
		$('form#qm_contegnt_comment_data').find('.form-control').each(function(){
			if(!$(this).is(':required'))
			{
				$('#'+this.id).css("border-color", "#a6afaa");
				$('#'+this.id).css("background-image", "none");

				
			} 
		})
	}
    
	function refresh_captcha(img_div_id, url)
	{
	/*  $('.form-post-btn').prop('disabled', true);*/
		$.ajax({
			url: url,
			type: 'POST',
			success: function (data)
			{
				$('#'+img_div_id).html(data);
				$('#cap_sum').val('');
			}
		});    
	}
</script>
