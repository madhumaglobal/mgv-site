<!-- Main Content -->
      <div class="main-content">
        <section class="section">
          <div class="section-body">
            <div class="row mt-sm-4">
              <div class="col-12 col-md-12 col-lg-4">
                <div class="card author-box">
                  <div class="card-body">
                    <div class="author-box-center">
                      <img alt="image" src="<?php echo base_url().(isset($company_data->upload_path) ? $company_data->upload_path : 'assets/admin/global/img/no-image.jpg'); ?>" class="rounded-circle author-box-picture">
                      <div class="clearfix"></div>
                      <div class="author-box-name">
                        <a href="javascript:void(0)"><?php echo (isset($company_data->company_name) ? $company_data->company_name : '' ); ?></a>
                      </div>
                      <div class="author-box-job"><?php echo (isset($company_data->email_1) ? $company_data->email_1 : '' ); ?></div>
                    </div>
                    <div class="text-center">
                      <div class="author-box-description">
                        <p>
                          <?php echo (isset($company_data->description) ? $company_data->description : '' ); ?>
                        </p>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="card">
                  <div class="card-header">
                    <h4><?php echo lang('personal_details'); ?></h4>
                  </div>
                  <div class="card-body">
                    <div class="py-4">
                      <p class="clearfix">
                        <span class="float-left">
                          <?php echo lang('currency'); ?> 
                        </span>
                        <span class="float-right text-muted">
                          <?php echo (isset($company_currency->currency_code) ? $company_currency->currency_code : '' ).' ('.(isset($company_currency->currency_symbol) ? $company_currency->currency_symbol : '' ).') '; ?>
                        </span><br>
                      </p>
                       
                      <p class="clearfix">
                        <span class="float-left">
                          <?php echo lang('address'); ?> 
                        </span>
                        <span class="float-right text-muted">
                          <?php echo (isset($company_data->address) ? $company_data->address : '' ).'<br> '.(isset($company_data->city) ? $company_data->city : '' ).' '.(isset($company_data->state) ? $company_data->state : '' ).' '.(isset($company_data->pin_code) ? $company_data->pin_code : '' ).'<br> '.(isset($company_country->country) ? $company_country->country : '' ); ?>
                        </span>
                      </p>
                      <p class="clearfix">
                        <span class="float-left">
                           <?php echo lang('contact'); ?> 
                        </span>
                        <span class="float-right text-muted">
                         <?php echo (isset($company_data->phone_1) ? $company_data->phone_1 : '' ).'<br>'.(isset($company_data->phone_2) ? $company_data->phone_2 : '' ); ?>
                        </span>
                      </p>
                      <p class="clearfix">
                        <span class="float-left">
                           <?php echo lang('email'); ?>
                        </span>
                        <span class="float-right text-muted">
                          <?php echo (isset($company_data->email_1) ? $company_data->email_1 : '' ); ?>
                        </span><br>
                        <span class="float-right text-muted">
                          <?php echo (isset($company_data->email_2) ? $company_data->email_2 : '' ); ?>
                        </span>
                      </p>

                      <p class="clearfix">
                        <span class="float-left">
                          <?php echo lang('website'); ?>
                        </span>
                        <span class="float-right text-muted">
                          <a href="javascript:void(0)"><?php echo (isset($company_data->website) ? $company_data->website : '' ); ?></a>
                        </span>
                      </p>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-12 col-md-12 col-lg-8">
                <div class="card">
                  <div class="padding-20">
                    <ul class="nav nav-tabs" id="myTab2" role="tablist">

                      <li class="nav-item">
                        <a class="nav-link active" id="about-tab" data-toggle="tab" href="#about" onclick="get_tab_data('about','<?php echo $id; ?>')" role="tab"
                          aria-selected="true"><?php echo lang('about'); ?></a>
                      </li>

                      <li class="nav-item">
                        <a class="nav-link" id="users-tab" data-toggle="tab" href="#users" onclick="get_tab_data('users','<?php echo $id; ?>')" role="tab"
                          aria-selected="false"><?php echo lang('users'); ?></a>
                      </li>
                      <li class="nav-item">
                        <a class="nav-link" id="documents-tab" data-toggle="tab" href="#documents" onclick="get_tab_data('documents','<?php echo $id; ?>')" role="tab"
                          aria-selected="false"><?php echo lang('documents'); ?></a>
                      </li>
                    </ul>
                    <div class="tab-content tab-bordered" id="myTab3Content">
                      <div class="tab-pane fade show active" id="about" role="tabpanel" aria-labelledby="about-tab">
                        <div class="row">
                          <div class="col-md-3 col-6 b-r">
                            <strong>Full Name</strong>
                            <br>
                            <p class="text-muted">Emily Smith</p>
                          </div>
                          <div class="col-md-3 col-6 b-r">
                            <strong>Mobile</strong>
                            <br>
                            <p class="text-muted">(123) 456 7890</p>
                          </div>
                          <div class="col-md-3 col-6 b-r">
                            <strong>Email</strong>
                            <br>
                            <p class="text-muted">johndeo@example.com</p>
                          </div>
                          <div class="col-md-3 col-6">
                            <strong>Location</strong>
                            <br>
                            <p class="text-muted">India</p>
                          </div>
                        </div>
                        <p class="m-t-30">Completed my graduation in Arts from the well known and
                          renowned institution
                          of India – SARDAR PATEL ARTS COLLEGE, BARODA in 2000-01, which was
                          affiliated
                          to M.S. University. I ranker in University exams from the same
                          university
                          from 1996-01.</p>
                        <p>Worked as Professor and Head of the department at Sarda Collage, Rajkot,
                          Gujarat
                          from 2003-2015 </p>
                        <p>Lorem Ipsum is simply dummy text of the printing and typesetting
                          industry. Lorem
                          Ipsum has been the industry's standard dummy text ever since the 1500s,
                          when
                          an unknown printer took a galley of type and scrambled it to make a
                          type
                          specimen book. It has survived not only five centuries, but also the
                          leap
                          into electronic typesetting, remaining essentially unchanged.</p>
                        <div class="section-title">Education</div>
                        <ul>
                          <li>B.A.,Gujarat University, Ahmedabad,India.</li>
                          <li>M.A.,Gujarat University, Ahmedabad, India.</li>
                          <li>P.H.D., Shaurashtra University, Rajkot</li>
                        </ul>
                        <div class="section-title">Experience</div>
                        <ul>
                          <li>One year experience as Jr. Professor from April-2009 to march-2010
                            at B.
                            J. Arts College, Ahmedabad.</li>
                          <li>Three year experience as Jr. Professor at V.S. Arts &amp; Commerse
                            Collage
                            from April - 2008 to April - 2011.</li>
                          <li>Lorem Ipsum is simply dummy text of the printing and typesetting
                            industry.
                          </li>
                          <li>Lorem Ipsum is simply dummy text of the printing and typesetting
                            industry.
                          </li>
                          <li>Lorem Ipsum is simply dummy text of the printing and typesetting
                            industry.
                          </li>
                          <li>Lorem Ipsum is simply dummy text of the printing and typesetting
                            industry.
                          </li>
                        </ul>
                      </div>

                      <div class="tab-pane fade" id="users" role="tabpanel" aria-labelledby="users-tab"></div>
                      <div class="tab-pane fade" id="documents" role="tabpanel" aria-labelledby="documents-tab"></div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
        <div class="settingSidebar">
          <a href="javascript:void(0)" class="settingPanelToggle"> <i class="fa fa-spin fa-cog"></i>
          </a>
          <div class="settingSidebar-body ps-container ps-theme-default">
            <div class=" fade show active">
              <div class="setting-panel-header">Setting Panel
              </div>
              <div class="p-15 border-bottom">
                <h6 class="font-medium m-b-10">Select Layout</h6>
                <div class="selectgroup layout-color w-50">
                  <label class="selectgroup-item">
                    <input type="radio" name="value" value="1" class="selectgroup-input-radio select-layout" checked>
                    <span class="selectgroup-button">Light</span>
                  </label>
                  <label class="selectgroup-item">
                    <input type="radio" name="value" value="2" class="selectgroup-input-radio select-layout">
                    <span class="selectgroup-button">Dark</span>
                  </label>
                </div>
              </div>
              <div class="p-15 border-bottom">
                <h6 class="font-medium m-b-10">Sidebar Color</h6>
                <div class="selectgroup selectgroup-pills sidebar-color">
                  <label class="selectgroup-item">
                    <input type="radio" name="icon-input" value="1" class="selectgroup-input select-sidebar">
                    <span class="selectgroup-button selectgroup-button-icon" data-toggle="tooltip"
                      data-original-title="Light Sidebar"><i class="fas fa-sun"></i></span>
                  </label>
                  <label class="selectgroup-item">
                    <input type="radio" name="icon-input" value="2" class="selectgroup-input select-sidebar" checked>
                    <span class="selectgroup-button selectgroup-button-icon" data-toggle="tooltip"
                      data-original-title="Dark Sidebar"><i class="fas fa-moon"></i></span>
                  </label>
                </div>
              </div>
              <div class="p-15 border-bottom">
                <h6 class="font-medium m-b-10">Color Theme</h6>
                <div class="theme-setting-options">
                  <ul class="choose-theme list-unstyled mb-0">
                    <li title="white" class="active">
                      <div class="white"></div>
                    </li>
                    <li title="cyan">
                      <div class="cyan"></div>
                    </li>
                    <li title="black">
                      <div class="black"></div>
                    </li>
                    <li title="purple">
                      <div class="purple"></div>
                    </li>
                    <li title="orange">
                      <div class="orange"></div>
                    </li>
                    <li title="green">
                      <div class="green"></div>
                    </li>
                    <li title="red">
                      <div class="red"></div>
                    </li>
                  </ul>
                </div>
              </div>
              <div class="p-15 border-bottom">
                <div class="theme-setting-options">
                  <label class="m-b-0">
                    <input type="checkbox" name="custom-switch-checkbox" class="custom-switch-input"
                      id="mini_sidebar_setting">
                    <span class="custom-switch-indicator"></span>
                    <span class="control-label p-l-10">Mini Sidebar</span>
                  </label>
                </div>
              </div>
              <div class="p-15 border-bottom">
                <div class="theme-setting-options">
                  <label class="m-b-0">
                    <input type="checkbox" name="custom-switch-checkbox" class="custom-switch-input"
                      id="sticky_header_setting">
                    <span class="custom-switch-indicator"></span>
                    <span class="control-label p-l-10">Sticky Header</span>
                  </label>
                </div>
              </div>
              <div class="mt-4 mb-4 p-3 align-center rt-sidebar-last-ele">
                <a href="javascript:void(0)" class="btn btn-icon icon-left btn-primary btn-restore-theme">
                  <i class="fas fa-undo"></i> Restore Default
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>

      <script type="text/javascript">
        function get_tab_data(tab_name,id)
        {
          
         var url = '<?=base_url()?>company/company/get_'+tab_name+'_tab_data/'+id;
           $.ajax({
             url:url,
             method:'post',
              success:function(data){
                $('#'+tab_name).html('');
                $('#'+tab_name).html(data);
                   
              }
           })      
        }
      </script>
