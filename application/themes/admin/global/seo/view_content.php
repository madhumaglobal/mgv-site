<style>
  .match_keyword{
    color: #fff;
    background-color: #08b149;
    border-color: #08b149;
  }
  .not_match_keyword{
    color: #fff;
    background-color: #e91e63;
    border-color: #e91e63;
  }
  .semi_match_keyword{
    color: #fff;
    background-color: #c5c50e;
    border-color: #c5c50e;
  }
</style>
 <!-- Main Content -->
  
    <!-- Slug Update with form -->
    <div class="modal fade" id="slugUpdateModal" tabindex="-1" role="dialog" aria-labelledby="formModal"
      aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="formModal">Slug Update</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <form id="slug_update_details" class="needs-validation" type="post">
              <div class="form-group">
                <div class="input-group">
                <input type="hidden" class="form-control" placeholder="Slug" name="slug_id" value="<?php echo (!empty($slug_data->id) ? $slug_data->id : '' ); ?>">
                  <input type="text" class="form-control" placeholder="Slug" name="slug" value="<?php echo (!empty($slug) ? $slug : '' ); ?>">
                  <input type="hidden" class="form-control" placeholder="Prefix" name="prefix" value="<?php echo (!empty($prefix) ? $prefix : '' ); ?>">
                </div>
              </div>
              <?php  $url = base_url(get_lang().'/seo/content/slug_update'); ?>
              <button type="button" onclick="add_update_image_details('slug_update_details','<?php echo $url  ?>')" class="btn btn-primary m-t-15 waves-effect">Update</button>
            </form>
          </div>
        </div>
      </div>
    </div>


      <!-- Main Content -->
      <div class="main-content">
      <section class="section">
          <div class="row ">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-xs-12">
              <div class="card">
                <div class="card-statistic-4">
                  <div class="align-items-center justify-content-between">
                    <div class="row ">
                      <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 pr-0 pt-3">
                        <div class="card-content">
                          <h5 class="font-15">Page Details</h5>
                            <div class="row">
                              <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pr-0 pt-3">
                                <h2 class="mb-3 font-18">Site Url</h2>
                                <p><a href="<?php echo $content_data->site_url; ?>"><?php echo $content_data->site_url; ?></a></p>

                                <div class="form-group row">
                                  <div class="col-sm-9">
                                    <button href="javascript:void(0)"  class="btn btn-icon icon-left btn-primary" data-toggle="modal" data-target="#slugUpdateModal"><i class="fa fa-edit"></i></button>
                                  </div>
                                </div>
                              
                              </div>
                              <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pr-0 pt-3">
                                <h2 class="mb-3 font-18"><?php echo 'Content Type'; ?></h2>
                                <p><?php echo (!empty($content_data->content_type) ? ucfirst($content_data->content_type) : ''); ?></p>
                              </div>
                            </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
        <section class="section">
          <div class="row ">
            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-xs-12">
              <div class="card">
                <div class="card-statistic-4">
                  <div class="align-items-center justify-content-between">
                    <div class="row ">
                      <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pr-0 pt-3">
                        <div class="card-content">
                          <h5 class="font-15">Page Status</h5>
                          <h2 class="mb-3 font-18"><?php echo $http_code; ?></h2>
                        </div>
                      </div>
                      <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pl-0">
                        <div class="banner-img">
                          <img src="<?php echo base_url(); ?>assets/admin/global/img/banner/1.png" alt="">
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-xs-12">
              <div class="card">
                <div class="card-statistic-4">
                  <div class="align-items-center justify-content-between">
                    <div class="row ">
                      <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pr-0 pt-3">
                        <div class="card-content">
                          <h5 class="font-15">Load Time</h5>
                          <h2 class="mb-3 font-18"><?php echo  sprintf ("%.2f", $http_page_time).' Second'; ?></h2>
                          <!-- <p class="mb-0"><span class="col-orange">09%</span> Decrease</p> -->
                        </div>
                      </div>
                      <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pl-0">
                        <div class="banner-img">
                          <img src="<?php echo base_url(); ?>assets/admin/global/img/banner/3.png" alt="">
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
        <section class="section">
          <div class="section-body">             
            <div class="row">                      
              <div class="col-12 col-sm-12 col-lg-12">
                <div class="card">
                  <div class="card-header">
                    <h4>Meta Title & Description</h4>
                  </div>
                  <div class="card-body">
                    <div class="row">
                      <div class="col-12 col-sm-12 col-md-4">
                        <ul class="nav nav-pills flex-column" id="myTab4" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="common-meta-data-1" data-toggle="tab" href="#common-meta-data" role="tab"
                              aria-controls="home" aria-selected="true">Meta data</a>
                          </li>
                          <li class="nav-item">
                            <a class="nav-link" id="facebook-meta-data-tab" data-toggle="tab" href="#facebook-meta-data" role="tab"
                              aria-controls="home" aria-selected="true">Facebook</a>
                          </li>
                          <li class="nav-item">
                            <a class="nav-link" id="twitter-meta-data-tab" data-toggle="tab" href="#twitter-meta-data" role="tab"
                              aria-controls="profile" aria-selected="false">Twitter</a>
                          </li>
                        </ul>
                      </div>
                      <div class="col-12 col-sm-12 col-md-8">
                        <div class="tab-content no-padding" id="myTab2Content">
                          <div class="tab-pane fade show active" id="common-meta-data" role="tabpanel" aria-labelledby="common-meta-data-1">
                            <form id="edit_form_meta_data" class="needs-validation" novalidate="">
                              <table class="table table-bordered">
                                <tr>
                                  <td style="width: 30%;"><b>Meta Title</b></td>
                                  <td style="width: 40%;"><input type="text" class="form-control" name="meta_title" value="<?php echo (!empty($content_data->meta_title) ? ($content_data->meta_title) : ''); ?>" ></td>
                                </tr>
                                <tr>
                                  <td style="width: 30%;"><b>Meta Description</b></td>
                                  <td style="width: 40%;"><textarea row="5" class="form-control" name="meta_description"><?php echo (!empty($content_data->meta_description) ? ($content_data->meta_description) : ''); ?></textarea></td>
                                </tr>
                                <tr>
                                  <td style="width: 30%;"><b>Meta Image</b></td>
                                  <td style="width: 40%;">
                                    <input type="hidden" name="meta_image_id" id="meta_image_id" value="<?php echo (!empty($content_data->meta_image_id) ? ($content_data->meta_image_id) : ''); ?>" class="form-control">
                                    <a href="javascript:void(0)" class="btn btn-icon icon-left btn-primary" onclick="viewMediaModel('single-meta_image_id');"><i class="fas fa-file-alt"></i><?php echo lang('choose_file_btn');  ?></a></td>
                                </tr>
                                <tr>
                                  <td style="width: 30%;"></td>
                                  <td style="width: 70%;">
                                      <div class="col-sm-12 col-md-7" id='preview_meta_image_id'>
                                        <div id="aniimated-thumbnials" class="list-unstyled row clearfix">
                                          <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                            <?php if(!empty($content_data->meta_image_id)){ 
                                              $meta_image = $this->db->where('id',$content_data->meta_image_id)->get('images')->row();?>
                                            <img src="<?php echo base_url().(!empty($meta_image->upload_path) ? $meta_image->upload_path  : 'assets/admin/global/img/default/product-category.png');?>"   width="200" height="100">
                                            <?php }else{ ?>
                                            <img src="<?php echo base_url().'assets/admin/global/img/default/product-category.png';?>"   width="200" height="100">
                                            <?php } ?>  
                                            <?php if (isset($content_data->meta_image_id)) {?>
                                            <?php  $url_delete = base_url('seo/content/delete_meta_image/'.$content_data->id); ?>
                                            <button type="button" onclick="delete_details('<?php echo $url_delete; ?>') " class="btn btn-icon btn-primary"><i class="fas fa-prescription-bottle" ></i></button>
                                            <?php } ?>
                                          </div>
                                        </div>
                                      </div>
                                  </td> 
                                </tr>  
                              </table>
                              <div class="card-footer text-right">
                                  <?php  $url = base_url('seo/content/update_meta_data/'.$content_data->id); ?>
                                  <button type="button" onclick="add_update_image_details('edit_form_meta_data','<?php echo $url  ?>')" class="btn btn-primary"><?php echo lang('update_btn'); ?></button>
                              </div>
                            </form>
                          </div>
                          <div class="tab-pane fade" id="facebook-meta-data" role="tabpanel" aria-labelledby="facebook-meta-data-tab">
                            <form id="edit_form_facebook_meta_data" class="needs-validation" novalidate="">
                              <table class="table table-bordered">
                                <tr>
                                  <td style="width: 30%;"><b>Facebook Meta Title</b></td>
                                  <td style="width: 40%;"><input type="text" class="form-control"  name="facebook_meta_title" value="<?php echo (!empty($content_data->facebook_meta_title) ? ($content_data->facebook_meta_title) : ''); ?>"></td>
                                </tr>
                                <tr>
                                  <td style="width: 30%;"><b>Facebook Meta Description</b></td>
                                  <td style="width: 40%;"><textarea row="5" class="form-control" name="facebook_meta_description"><?php echo (!empty($content_data->facebook_meta_description) ? ($content_data->facebook_meta_description) : ''); ?></textarea></td>
                                </tr>
                                <tr>
                                  <td style="width: 30%;"><b>Facebook Meta Image</b></td>
                                  <td style="width: 40%;">
                                    <input type="hidden" name="facebook_meta_image_id" value="<?php echo (!empty($content_data->facebook_meta_image_id) ? ($content_data->facebook_meta_image_id) : ''); ?>" id="facebook_meta_image_id" class="form-control">
                                    <a href="javascript:void(0)" class="btn btn-icon icon-left btn-primary" onclick="viewMediaModel('single-facebook_meta_image_id');"><i class="fas fa-file-alt"></i><?php echo lang('choose_file_btn');  ?></a></td>
                                </tr>
                                <tr>
                                  <td style="width: 30%;"></td>
                                  <td style="width: 70%;">
                                      <div class="col-sm-12 col-md-7" id='preview_facebook_meta_image_id'>
                                        <div id="aniimated-thumbnials" class="list-unstyled row clearfix">
                                          <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                          <?php if(!empty($content_data->facebook_meta_image_id)){ 
                                              $meta_image = $this->db->where('id',$content_data->facebook_meta_image_id)->get('images')->row();?>
                                            <img src="<?php echo base_url().(!empty($meta_image->upload_path) ? $meta_image->upload_path  : 'assets/admin/global/img/default/product-category.png');?>"   width="200" height="100">
                                            <?php }else{ ?>
                                            <img src="<?php echo base_url().'assets/admin/global/img/default/product-category.png';?>"   width="200" height="100">
                                            <?php } ?>  
                                            <?php if (isset($content_data->facebook_meta_image_id)) {?>
                                            <?php  $url_delete = base_url('seo/content/delete_facebook_meta_image/'.$content_data->id); ?>
                                            <button type="button" onclick="delete_details('<?php echo $url_delete; ?>') " class="btn btn-icon btn-primary"><i class="fas fa-prescription-bottle" ></i></button>
                                            <?php } ?>
                                          </div>
                                        </div>
                                      </div>
                                  </td> 
                                </tr>  
                              </table>
                              <div class="card-footer text-right">
                                  <?php  $url = base_url('seo/content/facebook_update_meta_data/'.$content_data->id); ?>
                                  <button type="button" onclick="add_update_image_details('edit_form_facebook_meta_data','<?php echo $url  ?>')" class="btn btn-primary"><?php echo lang('update_btn'); ?></button>
                              </div>
                            </form>
                          </div>
                          <div class="tab-pane fade" id="twitter-meta-data" role="tabpanel" aria-labelledby="twitter-meta-data-tab">
                            <form id="edit_form_twitter_meta_data" class="needs-validation" novalidate="">
                              <table class="table table-bordered">
                                <tr>
                                  <td style="width: 30%;"><b>Twitter Meta Title</b></td>
                                  <td style="width: 40%;"><input type="text" class="form-control" name="twitter_meta_title" value="<?php echo (!empty($content_data->twitter_meta_title) ? ($content_data->twitter_meta_title) : ''); ?>"></td>
                                </tr>
                                <tr>
                                  <td style="width: 30%;"><b>Twitter Meta Description</b></td>
                                  <td style="width: 40%;"><textarea row="5" class="form-control" name="twitter_meta_description"><?php echo (!empty($content_data->twitter_meta_description) ? ($content_data->twitter_meta_description) : ''); ?></textarea></td>
                                </tr>
                                <tr>
                                  <td style="width: 30%;"><b>Twitter Meta Image</b></td>
                                  <td style="width: 40%;">
                                    <input type="hidden" name="twitter_meta_image_id" id="twitter_meta_image_id" value="<?php echo (!empty($content_data->twitter_meta_image_id) ? ($content_data->twitter_meta_image_id) : ''); ?>" class="form-control">
                                    <a href="javascript:void(0)" class="btn btn-icon icon-left btn-primary" onclick="viewMediaModel('single-twitter_meta_image_id');"><i class="fas fa-file-alt"></i><?php echo lang('choose_file_btn');  ?></a></td>
                                </tr>
                                <tr>
                                  <td style="width: 30%;"></td>
                                  <td style="width: 70%;">
                                      <div class="col-sm-12 col-md-7" id='preview_twitter_meta_image_id'>
                                        <div id="aniimated-thumbnials" class="list-unstyled row clearfix">
                                          <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                          <?php if(!empty($content_data->twitter_meta_image_id)){ 
                                              $meta_image = $this->db->where('id',$content_data->twitter_meta_image_id)->get('images')->row();?>
                                            <img src="<?php echo base_url().(!empty($meta_image->upload_path) ? $meta_image->upload_path  : 'assets/admin/global/img/default/product-category.png');?>"   width="200" height="100">
                                            <?php }else{ ?>
                                            <img src="<?php echo base_url().'assets/admin/global/img/default/product-category.png';?>"   width="200" height="100">
                                            <?php } ?>  
                                            <?php if (isset($content_data->twitter_meta_image_id)) {?>
                                            <?php  $url_delete = base_url('seo/content/delete_twitter_meta_image/'.$content_data->id); ?>
                                            <button type="button" onclick="delete_details('<?php echo $url_delete; ?>') " class="btn btn-icon btn-primary"><i class="fas fa-prescription-bottle" ></i></button>
                                            <?php } ?>
                                          </div>
                                        </div>
                                      </div>
                                  </td> 
                                </tr>  
                              </table>
                              <div class="card-footer text-right">
                                  <?php  $url = base_url('seo/content/twitter_update_meta_data/'.$content_data->id); ?>
                                  <button type="button" onclick="add_update_image_details('edit_form_twitter_meta_data','<?php echo $url  ?>')" class="btn btn-primary"><?php echo lang('update_btn'); ?></button>
                              </div>
                            </form>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>

    <?php if(!empty($focus_keywords)){  ?>
        <section class="section">     
          <div class="section-body">
            <div class="row">            
              <div class="col-12 col-md-12 col-lg-12">
                <div class="card">
                  <div class="card-header">
                    <h4>Focus Keywords</h4>
                  </div>
                  <div class="card-body">
                    <div id="accordion">
                      <?php
                        $x=1;
                       foreach ($focus_keywords as $focus_keyword) {  ?>
                      <div class="accordion">
                        <div class="accordion-header" role="button" data-toggle="collapse" data-target="#panel-body-<?php echo $focus_keyword->id; ?>"
                          aria-expanded="<?php echo (($x == 1) ? 'true' : 'false'); ?>">
                          <h4><?php echo (!empty($focus_keyword->keyword) ? $focus_keyword->keyword : '' ); ?></h4>
                        </div>
                        <div class="accordion-body collapse <?php echo (($x == 1) ? 'show' : ''); ?>" id="panel-body-<?php echo $focus_keyword->id; ?>" data-parent="#accordion">
                          <?php 
                          $this->load->model('seo/content_model');
                          $match_url = $this->content_model->search_common_keyword($content_data->site_url,$focus_keyword->keyword);
                          
                          $match_url_short = $this->content_model->search_url_short($slug);
                     
                          $match_Keyword_first_title = $this->content_model->match_Keyword_first_title($slug,$content_data->content_type,$focus_keyword->keyword);
                          $match_Keyword_meta_title = $this->content_model->search_common_keyword($content_data->meta_title,$focus_keyword->keyword);
                         
                          $match_Keyword_meta_description = $this->content_model->search_common_keyword($content_data->meta_description,$focus_keyword->keyword);
                          
                          $match_Keyword_first_description = $this->content_model->match_Keyword_first_description($slug,$content_data->content_type,$focus_keyword->keyword);
                          
                          $match_image = $this->content_model->match_image($content_data->site_url);
                          
                          $match_video = $this->content_model->match_video($content_data->site_url);
                         
                          $match_image_attribute = $this->content_model->match_image_with_attribute($content_data->site_url,$focus_keyword->keyword);

                          $match_intarnal_link_attribute = $this->content_model->match_intarnal_extarnal_link_attribute($content_data->site_url);
                        
                          
                          $match_heading_attribute_keyword = $this->content_model->match_heading_attribute_keyword($content_data->site_url);
                       
                      
                      ?>
                          <a href="javascript:void(0)" class="list-group-item list-group-item-action flex-column align-items-start <?php echo (!empty($match_url) ? 'match_keyword' : 'not_match_keyword' ) ?>">
                            <div class="d-flex w-100 justify-content-between">
                              <h5 class="mb-1">Keyword included in your URL</h5>
                            </div>
                          </a>

                          <a href="javascript:void(0)" class="list-group-item list-group-item-action flex-column align-items-start <?php echo (!empty($match_url_short) && ($match_url_short) <= 15 ? 'match_keyword' : 'not_match_keyword' ) ?>">
                            <div class="d-flex w-100 justify-content-between">
                              <h5 class="mb-1">URL Should be short</h5>
                            </div>
                          </a>
                          <a href="javascript:void(0)" class="list-group-item list-group-item-action flex-column align-items-start <?php echo (!empty(strlen($content_data->meta_title)) && strlen($content_data->meta_title) <= 60 ? 'match_keyword' : 'not_match_keyword' ) ?>">
                            <div class="d-flex w-100 justify-content-between">
                              <h5 class="mb-1">Meta title should be less than or equal to 60 Characters</h5>
                            </div>
                          </a>
                          <a href="javascript:void(0)" class="list-group-item list-group-item-action flex-column align-items-start <?php echo ((strlen($content_data->meta_description) >= 50) && strlen($content_data->meta_description) <= 160 ? 'match_keyword' : 'not_match_keyword' ) ?>">
                            <div class="d-flex w-100 justify-content-between">
                              <h5 class="mb-1">Meta Description between 50 to 160 Characters</h5>
                            </div>
                          </a>
                          <a href="javascript:void(0)" class="list-group-item list-group-item-action flex-column align-items-start <?php echo (!empty($match_Keyword_first_title) && !empty($match_Keyword_meta_title) ? 'match_keyword' : (!empty($match_Keyword_first_title) ? 'semi_match_keyword' : (!empty($match_Keyword_meta_title) ? 'semi_match_keyword' : 'not_match_keyword')) ) ?>">
                            <div class="d-flex w-100 justify-content-between">
                              <h5 class="mb-1">Keyword should be in first on Title Tag </h5>
                            </div>
                          </a>
                          <a href="javascript:void(0)" class="list-group-item list-group-item-action flex-column align-items-start <?php echo (!empty($match_Keyword_meta_description) ? 'semi_match_keyword' : (!empty($match_Keyword_meta_description) && strlen($content_data->meta_description) <= 160 ? 'match_keyword' : 'not_match_keyword' )) ?>">
                            <div class="d-flex w-100 justify-content-between">
                              <h5 class="mb-1">Keyword should be in Meta Description (160 Characters Max)</h5>
                            </div>
                          </a>
                          <a href="javascript:void(0)" class="list-group-item list-group-item-action flex-column align-items-start <?php echo (!empty($match_Keyword_first_description) ? 'match_keyword' : 'not_match_keyword' ) ?>">
                            <div class="d-flex w-100 justify-content-between">
                              <h5 class="mb-1">Use Your Keyword Once In The First 150 Words</h5>
                            </div>
                          </a>
                          <a href="javascript:void(0)" class="list-group-item list-group-item-action flex-column align-items-start <?php echo (!empty($match_heading_attribute_keyword) ? 'match_keyword' : 'not_match_keyword' ) ?>">
                            <div class="d-flex w-100 justify-content-between">
                              <h5 class="mb-1">Use Your Keyword in H1, H2 or H3 Tags</h5>
                            </div>
                          </a>
                          <a href="javascript:void(0)" class="list-group-item list-group-item-action flex-column align-items-start <?php echo (!empty($match_image) && !empty($match_video) ? 'match_keyword' : (!empty($match_image) ? 'semi_match_keyword' : (!empty($match_video) ? 'semi_match_keyword' : 'not_match_keyword')) ) ?>">
                            <div class="d-flex w-100 justify-content-between">
                              <h5 class="mb-1">There should be image, video, infographic on website</h5>
                            </div>
                          </a>
                          <!-- <a href="javascript:void(0)" class="list-group-item list-group-item-action flex-column align-items-start">
                            <div class="d-flex w-100 justify-content-between">
                              <h5 class="mb-1">Descriptive alt tag and should contain keyword in alt tag.</h5>
                            </div>
                          </a> -->
                          <a href="javascript:void(0)" class="list-group-item list-group-item-action flex-column align-items-start <?php echo (empty($match_intarnal_link_attribute['external_count']) ? 'not_match_keyword' : (($match_intarnal_link_attribute['external_count'] <= 5) ? 'semi_match_keyword' : 'match_keyword')); ?>">
                            <div class="d-flex w-100 justify-content-between">
                              <h5 class="mb-1">External Links on Page</h5>
                            </div>
                          </a>
                          <a href="javascript:void(0)" class="list-group-item list-group-item-action flex-column align-items-start <?php echo (empty($match_intarnal_link_attribute['internal_count']) ? 'not_match_keyword' : (($match_intarnal_link_attribute['internal_count'] <= 5) ? 'semi_match_keyword' : 'match_keyword')); ?>">
                            <div class="d-flex w-100 justify-content-between">
                              <h5 class="mb-1">Internal Links on Page</h5>
                            </div>
                          </a>
                        </div>
                      </div>
                      <?php $x++;  } ?>  
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
        <?php } ?>
      </div>
      


      
