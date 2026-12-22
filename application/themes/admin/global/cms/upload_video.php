<!-- Main Content -->
<div class="main-content">
  <section class="section">
    <div class="section-body">
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <h4><?php echo lang('cms_video_upload_new'); ?></h4>
            </div>
            <div class="card-body">
              <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="<?php echo base_url(get_lang().'/qm/site/'.$m_subdomain.'/dashboard'); ?>"><?php echo lang('qmcore_home_title'); ?></a></li>
                  <li class="breadcrumb-item"><a href="<?= site_url('qm/site/'.$m_subdomain.'/dashboard'); ?>"><?=  lang(get_module_title('cms')); ?></a></li>
                  <li class="breadcrumb-item"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/cms/media'); ?>"><?php echo lang('cms_media_library_title'); ?></a></li>
                  <li class="breadcrumb-item active" aria-current="page"><?php echo lang('qmcore_add_new'); ?></li>
                </ol>
              </nav>
              <form id="mydropzone" class="dropzone" action="<?php echo base_url().get_lang() ; ?>/qm/site/<?php echo $m_subdomain; ?>/cms/video/upload"  enctype="multipart/form-data"  method="POST">
                <div class="fallback">
                  <input name="media_upload" type="media_upload" multiple />
                </div>
              </form>
            </div>
          </div>
          <a href="<?php echo site_url('qm/site/'.$m_subdomain.'/cms/media'); ?>" class="btn btn-icon icon-left btn-primary "><i class="fas fa-arrow-alt-circle-left"></i> <?php echo lang('cms_media_library_title'); ?></a>
        </div>
      </div>
    </div>
  </section>
</div>
<script type="text/javascript">
    $(document).ready(function(){
        Dropzone.options.myAwesomeDropzone = {

            autoProcessQueue: true,
            uploadMultiple: true,
            parallelUploads: 100,

            /* Dropzone settings*/
            init: function() {
                var myDropzone = this;

                this.on("sendingmultiple", function() {
                });
                this.on("successmultiple", function(files, response) {
                    console.log(response);
                });
                this.on("errormultiple", function(files, response) {
                });
            }

        }
   });
</script>
