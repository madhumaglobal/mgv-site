<!-- Main Content -->
<div class="main-content">
    <section class="section">
        <div class="section-body">

            <div class="row">
                <div class="col-12 col-md-12 col-lg-12">
                    <div class="row clearfix">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h4><?= lang('cms_gallery_edit_title').' - '.(($get_gallery->gallery_title) ? lang($get_gallery->gallery_title) : ''); ?>
                                </h4>
                                </div>
                                <div class="card-body">
                                    <nav aria-label="breadcrumb">
                                        <ol class="breadcrumb">
                                            <li class="breadcrumb-item"><a href="<?= site_url('qm/site/'.$m_subdomain.'/dashboard'); ?>"><?php echo lang('qmcore_home_title'); ?></a></li>
                                            <li class="breadcrumb-item"><a href="<?= site_url('qm/site/'.$m_subdomain.'/dashboard'); ?>"><?=  lang(get_module_title('cms')); ?></a></li>
                                            <li class="breadcrumb-item"><a href="<?= site_url(get_lang().'/qm/site/'.$m_subdomain.'/cms/gallery'); ?>"><?php echo lang('nav_site_content_images'); ?></a></li>
                                            <li class="breadcrumb-item"><a href="<?= site_url(get_lang().'/qm/site/'.$m_subdomain.'/cms/gallery'); ?>"><?php echo lang('cms_gallery_list_title'); ?></a></li>
                                            <li class="breadcrumb-item active" aria-current="page"><?php echo lang('cms_gallery_edit_title').' - '.(($get_gallery->gallery_title) ? lang($get_gallery->gallery_title) : ''); ?></li>
                                        </ol>
                                    </nav>
                                    <div class="card-body">   
                                        <form id="edit_gallery_form" method="POST">
                                            <h3><?= lang('cms_gallery_edit_title').' - '.(($get_gallery->gallery_title) ? lang($get_gallery->gallery_title) : ''); ?></h3>
                                            <fieldset>
                                            <div class="form-group form-float">
                                                <div class="form-line">
                                                <label class="form-label"><?php echo lang('cms_gallery_field_title') ?>*</label>
                                                <input type="text" class="form-control" value="<?= $get_gallery->gallery_title; ?>" name="gallery_title" required>
                                                </div>
                                            </div>
                                            <div class="form-group form-float">
                                                <div class="form-line">
                                                <label class="form-label"><?php echo lang('gallery_description') ?></label>
                                                <textarea type="text" class="form-control" name="gallery_description" id="gallery_description"><?= $get_gallery->gallery_description; ?></textarea>
                                                </div>
                                            </div>

                                            </fieldset>
                                            <h3><?php echo lang('cms_gallery_add_images_title') ?></h3>
                                            <fieldset>
                                                <div id="load_data" ></div>
                                                <div id="load_data_message"></div>
                                            </fieldset>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>


<script>
$( document ).ready(function() {

   //Advanced form with validation
   var form = $('#edit_gallery_form').show();
    form.steps({
        headerTag: 'h3',
        bodyTag: 'fieldset',
        transitionEffect: 'slideLeft',
        onInit: function (event, currentIndex) {

            //Set tab width
            var $tab = $(event.currentTarget).find('ul[role="tablist"] li');
            var tabCount = $tab.length;
            $tab.css('width', (100 / tabCount) + '%');

            //set button waves effect
            setButtonWavesEffect(event);
        },
        onStepChanging: function (event, currentIndex, newIndex) {
            if (currentIndex > newIndex) { return true; }

            if (currentIndex < newIndex) {
                form.find('.body:eq(' + newIndex + ') label.error').remove();
                form.find('.body:eq(' + newIndex + ') .error').removeClass('error');
            }

            form.validate().settings.ignore = ':disabled,:hidden';
            return form.valid();
        },
        onStepChanged: function (event, currentIndex, priorIndex) {
            setButtonWavesEffect(event);
        },
        onFinishing: function (event, currentIndex) {
            form.validate().settings.ignore = ':disabled';
            return form.valid();
        },
        onFinished: function (event, currentIndex) {

          <?php $url = site_url('qm/site/'.$m_subdomain.'/cms/gallery/edit/'.$get_gallery->id); ?>
          add_update_image_details('edit_gallery_form','<?= $url ?>');


        }
    });

});  
</script>



<script>

$(document).ready(function(){
 
 var limit = 8;
 var start = 0;
 var action = 'inactive';
 function load_media_library_data(limit, start)
 {

  $.ajax({
   url:"<?php echo base_url('cms/gallery/media_load_image/'.$m_subdomain.'/'.$get_gallery->id); ?>",
   method:"POST",
   data:{limit:limit, start:start},
   cache:false,
   success:function(data)
   {
    $('#load_data').append(data);
    if(data == '')
    {
     $('#load_data_message').html("");
     action = 'active';
    }
    else
    {
        $('#load_data_message').html("<center><b><?= lang('please_wait').'....'; ?></b></center>");
     action = "inactive";
    }
   }
  });
 }

 if(action == 'inactive')
 {
  action = 'active';
  load_media_library_data(limit, start);
 }
 $(window).scroll(function(){
  if($(window).scrollTop() + $(window).height() > $("#load_data").height() && action == 'inactive')
  {
   action = 'active';
   start = start + limit;
   setTimeout(function(){
    load_media_library_data(limit, start);
   }, 1000);
  }
 });
 
});


$('#load_data').on('scroll', function() { alert(); });
</script>
