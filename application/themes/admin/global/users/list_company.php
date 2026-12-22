     <!-- Main Content -->
      <div class="main-content">
        <section class="section">
          <div class="section-body">
            <div class="row">
              <div class="col-12 col-md-12 col-lg-12">
                <div class="card">
                  <div class="card-header">
                    <h4><?php echo lang('companies'); ?> 
                 
                  <a href="<?php echo site_url('qm/company/add'); ?>" data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo lang('add'); ?>" class="btn-primary btn-sm btn-icon"><i class="fa fa-plus"></i></a>
                 
                </h4>
                    <div class="card-header-action">
                      <form method="post" action="<?php echo site_url('qm/companies'); ?>">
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
                        <li class="breadcrumb-item"><a href="<?php echo site_url('qm/sites'); ?>"><?php echo lang('home'); ?></a></li>
                        <li class="breadcrumb-item active"><?php echo lang('companies'); ?></li>
                      </ol>
                    </nav>

                    <table class="table table-bordered">
                      <thead>
                        <tr>
                          <th width="10%" ><?php echo lang('logo');  ?></th>
                          <th width="20%"><?php  echo lang('company_name');  ?></th>
                          <th width="15%" ><?php echo lang('phone'); ?></th>
                          <th width="15%" ><?php echo lang('email'); ?></th>
                          <th width="20%"><?php  echo lang('address');  ?></th>
                       
                          <th ><?php echo lang('qmcore_action'); ?></th>
                        
                        </tr>
                      </thead>
                      <tbody>
                      <?php
                      if (!empty($companies_data)) {

                        $x=1 + $pagenum;  
                        foreach ($companies_data as $company) {?>
                        <tr>
                            <td>
                              <a target="_blank" href="<?php echo (isset($company->upload_path) ? getImageUrlByImageId($company->logo_id,get_site_folder()) : base_url().'assets/admin/global/img/no-image.jpg') ; ?>">
                               <img src="<?php echo (isset($company->upload_path) ? getImageUrlByImageId($company->logo_id,get_site_folder()) : base_url().'assets/admin/global/img/no-image.jpg') ; ?>" width="40" height="40">
                              </a>
                            </td>
                            <td>
                                <div class="list-group">
                                  <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1"><?php echo (!empty($company->company_name ) ? ucfirst($company->company_name)   : ''); ?></h6>
                                    
                                  </div>
                                  <p class="mb-1"><?php echo (!empty($company->company_code) ? $company->company_code.', ' : ''); ?>
                                  <?php if ($company->company_type == 'c') {
                                      echo lang('customer').'<br>';
                                    }else if($company->company_type == 'p'){
                                      echo lang('prospect').'<br>';
                                    }else if($company->company_type == 'v'){
                                      echo  lang('vendor').'<br>';
                                    } 
                                  ?>
                                  <?php
                                  echo (!empty($user->website) ? $user->website : '');
                                  ?>
                                  </p>
                                </div>  
                            </td>
                            <td>
                              <?php echo (!empty($company->phone_1) ? $company->phone_1 : ''); ?>
                            </td>
                             <td>
                              <?php echo (!empty($company->email_1) ? $company->email_1 : ''); ?>
                            </td>
                            <td>
                              <?php echo (!empty($company->address) ? $company->address : '').' '.(!empty($company->city) ? $company->city : '').' '.(!empty($company->state) ? ' / '.$company->state : ''); ?>
                            </td>


                            <?php if(!empty($is_allow_colum) && $is_allow_colum == 1){ ?>
                            <td>
                            
      
                 
                              <a href="<?php echo site_url('qm/company/edit/'.$company->id);?>"  data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo lang('edit_btn'); ?>"  class="btn btn-primary btn-sm btn-icon"><i class="far fa-edit"></i></a>
                             
                              <?php  $url = site_url('qm/company/delete/'.$company->id); ?>
                               <button type="button"  data-toggle="tooltip" data-placement="top" title="" data-original-title="<?php echo lang('delete_btn'); ?>"  onclick="delete_details('<?php echo $url ; ?>')" class="btn btn-danger btn-sm qm_submit_btn btn-icon"><i class="fas fa-trash-alt"></i></button>
                     
                            </td>
                            <?php } ?>
                        </tr>
                    <?php $x++; 
                        } 
                    } 
                    ?>
                      </tbody>
                    </table>
                  </div>
                  <div class="card-footer text-right">
                    <nav class="d-inline-block">
                      <ul class="pagination mb-0">
                        <?php echo $links; ?>
                      </ul>
                    </nav>
                  </div>
              </div>
            </div>
          </div>
        </section>
      </div>
     
     
