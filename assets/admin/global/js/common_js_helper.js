function search_by_datatable(table_id, url, data, column, remove_icon) {

    if (remove_icon) {
        var table = $('#' + table_id).DataTable();
        table.destroy();
        $('#' + table_id).DataTable({
            "processing": true,
            "serverSide": true,
            "lengthChange": true,
            "searching": true,
            'aoColumnDefs': [{
                'bSortable': false,
                'aTargets': remove_icon
            }],
            "ajax": {
                url: url,
                dataType: "json",
                type: "POST",
                data: data
            },
            "columns": column
        });
    } else {
        var table = $('#' + table_id).DataTable();
        table.destroy();

        $('#' + table_id).DataTable({
            "processing": true,
            "serverSide": true,
            "searching": false,
            "lengthChange": false,
            "ajax": {
                url: url,
                dataType: "json",
                type: "POST",
                data: data
            },
            "columns": column
        });
    }



}

function error_message(msg, msg_type="", url = false) {

    if (msg_type=='izitoast') {

        iziToast.error({
            title: 'Error',
            message: msg,
            position: 'topRight', // bottomRight, bottomLeft, topRight, topLeft, topCenter, bottomCenter, center
            onOpening: function () {   $('.form-post-btn').prop('disabled', false); },
            onOpened: function () {
                if (url) {
                    window.location.href = url;
                }

            },
            onClosing: function () { $('.form-post-btn').prop('disabled', false); },
            onClosed: function () { $('.form-post-btn').prop('disabled', false); }
        });

    }else{
            swal('', msg , 'error');
                if (url) {
                    setTimeout(function(){
                        location = url;
                    },2000)
                       // window.location.href = url;
                }
    }

}

function success_message(msg, msg_type="", status = 0, url = "") {
if (msg_type=='izitoast') {
    iziToast.success({
        title: 'Success',
        message: msg,
        position: 'topRight', // bottomRight, bottomLeft, topRight, topLeft, topCenter, bottomCenter, center
        zindex: 99999999999999999999,
        onOpening: function () {
            $('.form-post-btn').prop('disabled', false);
        },
        onOpened: function () {
            if(url !=''){
            if (status == 0)
            {
                window.location.reload();
            } else if(status == 1) {
                window.location.href = url;
            }
        }
            },
        onClosing: function () { $('.form-post-btn').prop('disabled', false); },
        onClosed: function () { $('.form-post-btn').prop('disabled', false); }
    });

}else if(msg_type=='sweet_alert'){

        swal('', msg , 'success');
        if (url) {
            setTimeout(function(){ window.location = url; }, 2000);
        }
}else{
    if (url) {
        setTimeout(function(){ window.location = url; }, 2000);
    }
}

}


function add_update_details(form_id, url)
{
    $('.qm_submit_btn').addClass('btn-progress disabled');
  /*  $('.form-post-btn').prop('disabled', true);*/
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
            $('.qm_submit_btn').removeClass('btn-progress disabled');
        }
    });
}



function user_login(form_id, url, refresh_captcha_url = '')
{
    $('.qm_submit_btn').addClass('btn-progress disabled');
  /*  $('.form-post-btn').prop('disabled', true);*/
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
                refresh_captcha('captcha_img_div', refresh_captcha_url);
            }
            if (data.status == 401)
            {
                error_message(data.msg, data.msg_type, data.url);
                refresh_captcha('captcha_img_div', refresh_captcha_url);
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
            $('.qm_submit_btn').removeClass('btn-progress disabled');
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

function info_message(msg, msg_type="", status = 0, url = "") {
    if (msg_type=='izitoast') {
        iziToast.info({
            title: 'Info',
            message: msg,
            position: 'topRight', // bottomRight, bottomLeft, topRight, topLeft, topCenter, bottomCenter, center
            zindex: 99999999999999999999,
            onOpening: function () {
                $('.form-post-btn').prop('disabled', false);
            },
            onOpened: function () {
                if (status == 0)
                {
                    window.location.reload();
                } else if(status == 1) {
                    window.location.href = url;
                }
                },
            onClosing: function () { $('.form-post-btn').prop('disabled', false); },
            onClosed: function () { $('.form-post-btn').prop('disabled', false); }
        });
    
    }else{
    
            swal('', msg , 'success');
            if (url) {
                setTimeout(function(){ window.location = url; }, 2000);
            }
    }
    
    }
    
function add_update_image_details(form_id, url)
{
    tinyMCE.triggerSave(true,true);
    var data = new FormData(document.getElementById(form_id));
    $('.qm_submit_btn').addClass('btn-progress disabled');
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
                if(form_id == 'add_company_document' ||  form_id == 'add_lead_document' ){
                 
                     $("#documents-tab").trigger("click");
                }
                if(form_id == 'add_lead_note'){
                 
                     $("#notes-tab").trigger("click");
                }
                if(form_id == 'add_lead_event'){
                 
                     $("#events_of_lead-tab").trigger("click");
                }

                $('#customercontactsModal').modal('hide');
                $('#staffContactModal').modal('hide');
                
                var r_url = data.url;

                success_message(data.msg, data.msg_type, 1, r_url);
            }
            $('.qm_submit_btn').removeClass('btn-progress disabled');
        }
    });
}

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

function change_site(form_id, url)
{
    $('.qm_submit_btn').addClass('btn-progress disabled');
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
            $('.qm_submit_btn').removeClass('btn-progress disabled');

        }
    });
}

function delete_details(url)
{
  $('.qm_submit_btn').addClass('btn-progress disabled');
  swal({
    title: "Are you sure?",
    text: 'Once deleted, you will not be able to recover this data.',
    icon: 'warning',
    buttons: true,
    dangerMode: true,
  })
  .then((willDelete)=>{

    if (willDelete) {
     
          $.ajax({
              url: url,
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

    } else {
    }
    $('.qm_submit_btn').removeClass('btn-progress disabled');
  })     
}
