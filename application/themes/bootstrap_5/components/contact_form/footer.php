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

<script>
	function rquired_check()
	{
		$('form#qm_form_data').find('.form-control').each(function(){
			if(!$(this).is(':required'))
			{
				$('#'+this.id).css("border-color", "#a6afaa");
				$('#'+this.id).css("background-image", "none");

				
			} 
		})
	}

	$(".form-control").on('click', function(event){
		$('form#qm_form_data').find('.form-control').each(function(){
			if(!$(this).is(':required'))
			{
				$('#'+this.id).css("border-color", "#a6afaa");
				$('#'+this.id).css("background-image", "none");

				
			} 
		})
	});
</script>
