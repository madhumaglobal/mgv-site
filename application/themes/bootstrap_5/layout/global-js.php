<script>

	function change_language(form_id, url)
	{
		var data = $('#' + form_id).serialize();
		$.ajax({
			url: url,
			type: 'POST',
			dataType: 'JSON',
			data: data,
			success: function (data)
			{

				if (data.status == 400)
				{
					error_message(data.msg, data.msg_type, "");
				}
				if (data.status == 401 && data.msg_type != "")
				{
					error_message(data.msg, data.msg_type, data.url);
				}
				if (data.status == 401 && data.msg_type == "")
				{
					window.location.href= r_url;
				}
				if (data.status == 200)
				{
					success_message(data.msg, data.msg_type);
				}
				if (data.status == 201 && data.msg_type != "")
				{
					var r_url = data.url;
					success_message(data.msg, data.msg_type, 1, r_url);
				}
				if (data.status == 201 && data.msg_type == "")
				{
					var r_url = data.url;
					window.location.href= r_url;
				}
			}
		});
	}
</script>
