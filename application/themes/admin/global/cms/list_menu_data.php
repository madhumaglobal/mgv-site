<!-- Main Content -->
    <div class="main-content">
        <section class="section">
          <div class="section-body">
            <div class="row">
              <div class="col-9 col-md-9 col-lg-12">
                <div class="card">
                  <div class="card-header">
                    <h4><?php echo lang('cms_nav_menu_list_title'); ?> &nbsp; &nbsp; </h4>
                    <div class="card-header-action">
                      <form method="post" action="<?php echo site_url('qm/site/'.$m_subdomain.'/menus'); ?>">
                        <div class="input-group">
                          <input type="text" name="search_value" class="form-control" value="<?php echo $search_value ; ?>" placeholder="<?php echo lang('qmcore_search') ?>">
                          <div class="input-group-btn">
                            <button class="btn btn-primary"><i class="fas fa-search"></i></button>
                          </div>
                        </div>
                      </form>
                    </div>
                  </div>
                  
                  <div class="card-body p-2">
                    <nav aria-label="breadcrumb">
                      <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/dashboard'); ?>"><?php echo lang('qmcore_home_title'); ?></a></li>
                        <li class="breadcrumb-item"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/dashboard'); ?>"><?=  lang(get_module_title('cms')); ?></a></li>
                        <li class="breadcrumb-item active"  aria-current="page"><?php echo lang('cms_nav_menu_list_title'); ?></li>
                      </ol>
                    </nav>

                      <div class="col-lg-12 row select_menu_list">
                        <div class="col-lg-6">
                        <div class="form-group row">
                          <label for="inputEmail3" class="col-sm-5 col-form-label">Select a Menu to edit :</label>
                          <div class="col-sm-7">
                              <select class="form-control form-control-sm selectMenuToAddEdit" id="selectMenuToAddEdit" name="selectmenutoaddedit" onchange="selectMenuToAddEditGetMethod(this.value)">
                                  
                                  <?php 
                                  if (!empty($menus_data)) 
                                  { 
                                      foreach ($menus_data as $menu) 
                                      {
                                  ?>
                                    <option value="<?= (!empty($menu->id) ? $menu->id : '') ?>" <?= (!empty($_GET['menu_id']) && ($_GET['menu_id'] == $menu->id) ? 'selected' : ''); ?> ><?= (!empty($menu->menu_name) ? $menu->menu_name : '') ?></option>
                                  <?php  
                                      }
                                  }
                                  else
                                  {
                                  ?>
                                  <option value="0"><?php  echo lang('qmcore_dropdown_choose_text') ?></option>
                                  <?php 
                                  }
                                  ?>
                              </select>
                          </div> 
                        </div>
                      </div>
                        <div class="col-lg-6">
                          <a href="javascript:void(0)" onclick="selectMenuToAddEdit()"> Create a new menu</a>
                        </div>
                      </div> 
                  </div>
              </div>
              <div id="menuDetails"></div>           
                  
            </div>
          </div>
        </section>
      </div>
      
<script>

function sync_menu_item_components_details(url)
{
    $('.qm_submit_btn').addClass('btn-progress disabled');
    swal({
    title: "Are you sure?",
    text: 'Once sync, all components.',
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
            
                if (data.status == 200)
                {
                    success_message(data.msg, data.msg_type);
                    var selectMenuToAddEditvalue = $(".selectMenuToAddEdit").val();
                    selectMenuToAddEdit(selectMenuToAddEditvalue);
                }
                
                }
            });

    }
    $('.qm_submit_btn').removeClass('btn-progress disabled');
    })     
}

function add_update_menu_item_details(form_id, url)
    {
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
                if (data.status == 200)
                {
                 
                    success_message(data.msg, data.msg_type);

                    var selectMenuToAddEditvalue = $(".selectMenuToAddEdit").val();
                    selectMenuToAddEdit(selectMenuToAddEditvalue);

                }
                $('.qm_submit_btn').removeClass('btn-progress disabled');
            }
        });
    }


    function delete_menu_item_details(url)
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
              
                    if (data.status == 200)
                    {
                        success_message(data.msg, data.msg_type);
                        var selectMenuToAddEditvalue = $(".selectMenuToAddEdit").val();
                        selectMenuToAddEdit(selectMenuToAddEditvalue);
                    }
                   
                  }
              });

        }
        $('.qm_submit_btn').removeClass('btn-progress disabled');
      })     
    }


    function selectMenuToAddEdit(menu_id='0') 
    {
       
        /* View Menu Details */
        $.ajax({
            url: "<?php echo base_url().get_lang(); ?>/qm/site/<?= $m_subdomain ?>/cms/view-edit-menu/"+menu_id,
            success: function(result) 
            {
                $('#menuDetails').html(result);
            }
        });
       
    }   


    function selectMenuToAddEditGetMethod(menu_id='0')
    {
      /* View Menu Details */
      $.ajax({
          url: "<?php echo base_url().get_lang(); ?>/qm/site/<?= $m_subdomain ?>/cms/view-edit-menu-get-method/"+menu_id,
          success: function(result) 
          {
            location.href = result;
          }
      });
    }
    
$(function(){
  <?php if (!empty($_GET['menu_id'])) 
  {
  ?>
    selectMenuToAddEdit(<?= $_GET['menu_id'] ?>);
  <?php 
  }else
  {
  ?>
  var menu_id = $('#selectMenuToAddEdit').val();
  selectMenuToAddEdit(menu_id);
  <?php
  } 
  ?>
});
</script>
