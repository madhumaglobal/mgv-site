    <!-- Main Content -->
    <div class="main-content">
        <section class="section">
            <div class="section-body">
                <!-- <p style="padding-top: 4%;"> <?php echo  (!empty($site_details->title) ? $site_details->title : 'All Site' ); ?>
                &nbsp;
                <a class="btn-primary btn-sm" target="_blank" href="<?php echo (isset($_SERVER['HTTPS']) ? "https://" : "http://").getSiteurlBySiteId($site_details->id); ?>" style="color: white;">View Site</a>
                </p> -->
            <div class="row">
                <div class="col-12 col-md-6 col-lg-6">
                    <div class="card" style="height: 100%">
                      <div class="card-header">
                        <h4><?php echo lang('caching_full_purge') ?></h4>
                      </div>
                      <div class="card-body text-center">
                        <form method="post" id="purge_full_cache">
                        <!-- <div class="jumbotron text-center"> -->
                          <!-- <h2>Learn More</h2> -->
                            <p class="lead text-muted mt-3"><?php echo lang('caching_full_purge_desc'); ?></p>  
                            <?php  $full_purge_url = site_url('qm/site/'.$m_subdomain.'/caching/webpage/full-purge'); ?>
                            <input type="hidden" name="m_subdomain" value="<?php echo htmlspecialchars($m_subdomain, ENT_QUOTES, 'UTF-8'); ?>">
                            <button type="button" onclick="add_update_image_details('purge_full_cache','<?php echo $full_purge_url  ?>')" class="btn btn-warning mt-3 qm_submit_btn"><?php echo lang('caching_purge_cache_btn'); ?></button>
                        <!-- </div> -->
                        </form>
                      </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-6">
                    <div class="card" style="height: 100%">
                      <div class="card-header">
                        <h4><?php echo lang('caching_custom_purge') ?></h4>
                      </div>
                      <div class="card-body">
                        <form method="post" id="purge_custom_cache">
                            <div class="form-group">
                              <label for="inputPassword5"><?php echo lang('caching_custom_purge_urls'); ?></label>
                              <input type="text" id="inputPassword5" class="form-control" name="cache_path">
                            </div>
                            <?php  $custom_purge_url = site_url('qm/site/'.$m_subdomain.'/caching/webpage/custom-purge'); ?>
                            <button type="button" onclick="add_update_image_details('purge_custom_cache','<?php echo $custom_purge_url  ?>')" class="btn  btn-info mt-3"><?php echo lang('caching_purge_cache_btn'); ?></button>
                        </form>
                      </div>
                    </div>
                </div>
                <?php /*
              <div class="col-xs-12 col-sm-12 col-md-9 col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h4><?php echo lang('manage_caching'); ?></h4>
                    </div>
                    <div class="card-body p-2">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="<?php echo site_url('qm/site/'.$m_subdomain.'/dashboard'); ?>"><?php echo lang('home'); ?></a></li>
                                <li class="breadcrumb-item active"><?php echo lang('manage_caching'); ?></li>
                            </ol>
                        </nav>

                        <div class="col-12 col-md-12 col-lg-12">
                            <form method="post" action="<?php echo site_url('qm/site/'.$m_subdomain.'/caching/manage'); ?>">
                                <div class="row"> 
                                    <div class="col-4 col-md-4 col-lg-4"> 
                                        <div class="form-group">
                                        <label><?php echo lang('language') ?></label>
                                            <select class="form-control" name="language"> 
                                                <option value=""><?php echo lang('qmcore_dropdown_choose_text') ?></option> 
                                                <?php 
                                                if(!empty($language_list)){ 
                                                    foreach ($language_list as $language) {?>
                                                    <option value="<?php echo (!empty($language->language_code) ? $language->language_code :  ''); ?>" <?php echo (isset($search_value['language']) && $search_value['language'] == $language->language_code ? 'selected' : '' ); ?>><?php echo (($language->language_name) ? $language->language_name : '') ?></option> 
                                            <?php   } 
                                                }?>
                                            </select>
                                        </div>
                                    </div>
                                
                                    <div class="col-4 col-md-4 col-lg-4"> 
                                        <div class="form-group">
                                        <label><?php echo lang('content_type') ?></label>
                                            <select class="form-control" name="content_type"> 
                                                <option value=""><?php echo lang('qmcore_dropdown_choose_text') ?></option> 
                                                <?php 
                                                if(!empty($content_types)){ 
                                                    foreach ($content_types as $content_type) {?>
                                                        <option value="<?php echo (!empty($content_type->content_type_key) ? $content_type->content_type_key : '' ); ?>" <?php echo (isset($search_value['content_type']) && ($search_value['content_type'] == $content_type->content_type_key) ? 'selected' : '' ); ?>><?php echo (!empty($content_type->content_type) ? htmlspecialchars(mgv_display_label($content_type->content_type), ENT_QUOTES, 'UTF-8') : '' );  ?></option> 
                                                <?php  
                                                    } 
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-4 col-md-4 col-lg-4"> 
                                        <div class="form-group">
                                            <label><?php echo lang('path') ?></label>
                                            <input type="text"  name="path" value="<?php echo (isset($search_value['path']) ? $search_value['path'] : '' ); ?>" class="form-control">
                                        </div>
                                    </div>

                                    <div class="col-4 col-md-4 col-lg-4"> 
                                        <div class="form-group">
                                        <button class="btn btn-primary"  name="submit" style="margin-top: 11%;"><?php echo lang('search') ?></button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <?php if (!empty($getSlugData[1])) { ?>           
                            <form id="clear_cache" >
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th thwid="10%"><?php echo lang('#'); ?></th>
                                            <th ><?php echo lang('url'); ?></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if (!empty($getSlugData[1])) {
                                            foreach ($getSlugData[1] as $key => $SlugData) {?>

                                            <tr>
                                                <td>
                                                    <div class="pretty p-icon p-smooth">
                                                        <input type="checkbox" name="cache_path[]" value="<?php echo (!empty($getSlugData[0][$key]) ? $getSlugData[0][$key] : '' ); ?>">
                                                        <div class="state p-primary">
                                                            <i class="icon material-icons">done</i>
                                                            <label></label>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <h6><?php  echo (!empty($SlugData) ? $SlugData : ''); ?></h6>
                                                </td>
                                            </tr>
                                        <?php  
                                            } 
                                        
                                        } 
                                        ?>
                                    </tbody>
                                </table>
                                <input type="hidden"  name="m_subdomain" value="<?php echo (!empty($m_subdomain) ? $m_subdomain : '' ); ?>"  class="form-control">
                                <div class="card-footer text-right">
                                    <?php  $url = base_url('qm/site/'.$m_subdomain.'/caching/webpage/purge'); ?>
                                    <button type="button" onclick="add_update_image_details('clear_cache','<?php echo $url  ?>')" class="btn btn-primary qm_submit_btn"><?php echo lang('qmcore_update'); ?></button>
                                </div>
                            </form>
                        <?php } ?>
                    </div>  
                </div>
            </div>
           */ ?>
        </div>
        </section>
    </div>
    
