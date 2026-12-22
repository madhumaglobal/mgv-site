<?php

(defined('BASEPATH')) OR exit('No direct script access allowed');

class Company extends MY_Controller {

    function __construct() {
        parent::__construct();
        redirectStaffNotLogin();
        $this->load->database();
        $this->load->model('user/company_model');
    }

    //    ============== its for Company add============
    function add() {
        $data['page_title'] = lang('add_company');
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
            if(!empty($_POST))
            {   
                $this->form_validation->set_rules('company_name', lang('company_name'), 'required');
                $this->form_validation->set_rules('company_type', lang('company_type'), 'required');
               //$this->form_validation->set_rules('staff_user[]', lang('staff_user'), 'required');
                $this->form_validation->set_rules('phone_1', lang('phone_1'), 'required|max_length[13]');
                $this->form_validation->set_rules('email_1', lang('email'), 'required|max_length[100]');
                $this->form_validation->set_rules('currency', lang('currency'), 'required');
                $this->form_validation->set_rules('address', lang('address'), 'required');
                $this->form_validation->set_rules('city', lang('city'), 'required');
                $this->form_validation->set_rules('state', lang('state'), 'required');
              //  $this->form_validation->set_rules('country', lang('country'), 'required');
                $this->form_validation->set_rules('pin_code',lang('pin_code'), 'required');
                $this->form_validation->set_rules('website', lang('website'), 'required');

                if ($this->form_validation->run() == true) {
                    
                            $company_details['company_name'] = $this->input->post('company_name');
                            $company_details['company_code'] = (!empty($this->input->post('company_code')) ? $this->input->post('company_code') : '');
                            $company_details['company_type'] = $this->input->post('company_type');
                            $company_details['phone_1'] = $this->input->post('phone_1');
                            $company_details['phone_2'] = $this->input->post('phone_2');
                            $company_details['email_1'] = $this->input->post('email_1');
                            $company_details['email_2'] = $this->input->post('email_2');
                            $company_details['currency'] = $this->input->post('currency');
                            $company_details['address'] = $this->input->post('address');
                            $company_details['city'] = $this->input->post('city');
                            $company_details['state'] = $this->input->post('state');
                            // $company_details['country'] = $this->input->post('country');
                            $company_details['country_code'] = (!empty($this->input->post('country_code')) ? $this->input->post('country_code') : '' );
                            $company_details['pin_code'] = $this->input->post('pin_code');
                            $company_details['website'] = $this->input->post('website');
                            $company_details['description'] = $this->input->post('description');
                            $company_details['logo_id'] = (!empty($this->input->post('image_id')) ? $this->input->post('image_id') : '0' );
                            $company_details['created_by'] = $this->session->userdata('id');
                            $company_details['updated_by'] = $this->session->userdata('id');
                        
                            $is_add = $this->company_model->add_data('companies',$company_details);


                            if (!empty($is_add)) {

                                if (!empty($_POST['staff_user'])) {
                                    foreach ($_POST['staff_user'] as $staff_user) {
                                        $staff_user_details['company_id'] = $is_add;
                                        $staff_user_details['user_id'] = $staff_user;
                                        $staff_user_details['user_type'] = 's';
                                        $staff_user_details['created_by'] = $this->session->userdata('id');
                                        $staff_user_details['updated_by'] = $this->session->userdata('id');

                                        $this->company_model->add_data('company_user',$staff_user_details);
                                    }
                                }


                                $url = site_url('qm/companies');
                                echo json_encode(['status' => 201, 'msg' => lang('company_add_successfully'),'msg_type'=>get_alert_message_type(),'url' => $url]);
                                exit();

                            }else{
                                echo json_encode(['status' => 400, 'msg' => lang('added_failed'), 'msg_type'=>get_alert_message_type()]);  
                                exit();
                            }

                    
                }else{
                    $error_arr = $this->form_validation->error_array();
                    foreach ($error_arr as $key => $msg) {
                        echo json_encode(['status' => 400, 'msg' => $msg, 'msg_type'=>get_alert_message_type()]);
                        exit();
                        break;
                    }
                } 

            }

            $data['staff_users'] = $this->company_model->get_data('users','L',array('user_type'=>'s'));
            $data['currencies']  = $this->company_model->get_data('currency','L');
            $data['countries']  = $this->company_model->get_data('country','L');

            $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/users/add_company', $data);
        }


        //    ============== its for Company List ============

        function list() {
        $data['page_title'] =  lang('companies');
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
            $data['search_value'] = !empty($_POST['search_value']) ? $_POST['search_value'] : '';
            $search_value = !empty($_POST['search_value']) ? $_POST['search_value'] : '';
            $total_count = $this->company_model->search_company_list($search_value)->num_rows();
            $config["base_url"] = site_url('qm/companies');
            $config["total_rows"] = $total_count;
            $config["per_page"] = 10;
            $config["uri_segment"] = 4;
            $config['use_page_numbers'] = TRUE;
            $config["last_link"] = "Last";
            $config["first_link"] = "First";
            $config['next_link'] = 'Next';
            $config['prev_link'] = 'Prev';
            $config['full_tag_open'] = '<div class="pagging text-center"><nav><ul class="pagination">';
            $config['full_tag_close'] = '</ul></nav></div>';
            $config['num_tag_open'] = '<li class="page-item"><span class="page-link">';
            $config['num_tag_close'] = '</span></li>';
            $config['cur_tag_open'] = '<li class="page-item active"><span class="page-link">';
            $config['cur_tag_close'] = '<span class="sr-only">(current)</span></span></li>';
            $config['next_tag_open'] = '<li class="page-item"><span class="page-link">';
            $config['next_tagl_close'] = '<span aria-hidden="true">&raquo;</span></span></li>';
            $config['prev_tag_open'] = '<li class="page-item"><span class="page-link">';
            $config['prev_tagl_close'] = '</span></li>';
            $config['first_tag_open'] = '<li class="page-item"><span class="page-link">';
            $config['first_tagl_close'] = '</span></li>';
            $config['last_tag_open'] = '<li class="page-item"><span class="page-link">';
            $config['last_tagl_close'] = '</span></li>';
            /* ends of bootstrap */
            $this->pagination->initialize($config);

            $page = ((int) $this->uri->segment(4) > 0) ? ((((int) $this->uri->segment(4)) - 1) * 10) : 0;
            $data["companies_data"]  = $this->company_model->search_company_list($search_value,$config["per_page"], $page)->result();

            $data["links"] = $this->pagination->create_links();
            $data['pagenum'] = $page;
            $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/users/list_company', $data);
    }


    //    ============== its for Company edit ============
    function edit($id) {

        $data['page_title'] = lang('edit_company');
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['edit_data'] = $this->company_model->get_company_data('companies',$id);
        $data['company_users'] = $this->company_model->get_data('company_user','L',array('company_id'=> $id));
        $data['staff_users'] = $this->company_model->get_data('users','L',array('user_type'=>'s'));
        $data['currencies']  = $this->company_model->get_data('currency','L');
        $data['countries']  = $this->company_model->get_data('country','L');
   
        if(!empty($_POST))
        {   
            $this->form_validation->set_rules('company_type', lang('company_type'), 'required');
            $this->form_validation->set_rules('phone_1', lang('phone_1'), 'required|max_length[13]');
            $this->form_validation->set_rules('email_1', lang('email_1'), 'required|max_length[100]');
            $this->form_validation->set_rules('currency',lang('currency'), 'required');
            $this->form_validation->set_rules('address', lang('address'), 'required');
            $this->form_validation->set_rules('city', lang('city'), 'required');
            $this->form_validation->set_rules('state', lang('state'), 'required');
            //$this->form_validation->set_rules('country', lang('country'), 'required');
            $this->form_validation->set_rules('pin_code', lang('pin_code'), 'required');
            $this->form_validation->set_rules('website', lang('website'), 'required');

            if ($this->form_validation->run() == true) {

                $company_details['company_name'] = $this->input->post('company_name');
                $company_details['company_code'] = (!empty($this->input->post('company_code')) ? $this->input->post('company_code') : '');
                $company_details['company_type'] = $this->input->post('company_type');
                $company_details['phone_1'] = $this->input->post('phone_1');
                $company_details['phone_2'] = $this->input->post('phone_2');
                $company_details['email_1'] = $this->input->post('email_1');
                $company_details['email_2'] = $this->input->post('email_2');
                $company_details['currency'] = $this->input->post('currency');
                $company_details['address'] = $this->input->post('address');
                $company_details['city'] = $this->input->post('city');
                $company_details['state'] = $this->input->post('state');
               // $company_details['country'] = $this->input->post('country');
                $company_details['pin_code'] = $this->input->post('pin_code');
                $company_details['website'] = $this->input->post('website');
                $company_details['description'] = $this->input->post('description');
                $company_details['logo_id'] = $this->input->post('image_id');
                $company_details['created_by'] = $this->session->userdata('id');
                $company_details['updated_by'] = $this->session->userdata('id');
            

                $is_update = $this->company_model->update_data('companies',$id,$company_details);

                if (!empty($is_update)) {

                    if (!empty($_POST['staff_user'])) {
                        $this->db->where('company_id', $id)->delete('company_user');
                        foreach ($_POST['staff_user'] as $staff_user) {
                            $staff_user_details['company_id'] = $id;
                            $staff_user_details['user_id'] = $staff_user;
                            $staff_user_details['user_type'] = 's';
                            $staff_user_details['created_by'] = $this->session->userdata('id');
                            $staff_user_details['updated_by'] = $this->session->userdata('id');

                            $this->company_model->add_data('company_user',$staff_user_details);
                        }
                    }

                    $url = site_url('qm/company/edit/'.$id);
                    echo json_encode(['status' => 201, 'msg' => lang('company_update_successfully'),'msg_type'=>get_alert_message_type(),'url' => $url]);
                    exit();

                }else{
                     echo json_encode(['status' => 400, 'msg' => lang('updated_failed'), 'msg_type'=>get_alert_message_type()]);  
                    exit();
                }

            }else{
                $error_arr = $this->form_validation->error_array();
                foreach ($error_arr as $key => $msg) {
                    echo json_encode(['status' => 400, 'msg' => $msg, 'msg_type'=>get_alert_message_type()]);
                    exit();
                    break;
                }
            } 

        }
      
        $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/users/edit_company', $data);
    }




    //    ============== its for Company delete ============
    function delete($id) {

            $company_details = $this->db->select('*')->from('companies')->where('id', $id)->get()->row();

            if ($company_details->id == $id) {
            $is_delete = $this->db->where('id', $id)->delete('companies');
                            $this->db->where('company_id', $id)->delete('company_user');
            }    

            if (!empty($is_delete)) {
                $url = site_url('qm/companies');
                echo json_encode(['status' => 201, 'msg' =>  lang('company_delete_successfully'),'msg_type'=>get_alert_message_type(),'url' => $url]);
                exit();

            }else{
                echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
                exit();
            }

    }


    //    ============== its for delete Logo============

    function delete_logo($id) {

        $company_details = $this->db->select('*')->from('companies')->where('id', $id)->get()->row();
        if ($company_details->id == $id) {
           $is_update = $this->company_model->update_data('companies',$id,array('logo_id' => 0));
        }    

        if (!empty($is_update)) {
            $url = site_url('qm/company/edit/'.$id);
            echo json_encode(['status' => 201, 'msg' =>  lang('company_delete_successfully'),'msg_type'=>get_alert_message_type(),'url' => $url]);
            exit();

        }else{
             echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
            exit();
        }

    }


     //============== its for Company View ============

    function view($id) {
        $data['page_title'] = lang('title_view_company');
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
            $company_data = $this->company_model->get_company_data('companies',$id);
            $data['company_data'] = $company_data;
            $data['id'] = $id;
            $data['company_currency'] = $this->company_model->get_data('currency','S',array('id'=> $company_data->id));
            $data['company_country'] = $this->company_model->get_data('country','S',array('id'=> $company_data->country));
            $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/users/view_company', $data);
    }

    //============== its for Add Documents  ============

    function add_document($id) {
       
        if(!empty($_POST))
        { 
            $site_folder = get_site_folder().'/company';
            if (!is_dir(UPLOAD_DIR.get_site_folder())) {
                @mkdir(UPLOAD_DIR.get_site_folder(), 0777, TRUE);
            }
            if (!is_dir(UPLOAD_DIR.$site_folder)) {
                @mkdir(UPLOAD_DIR.$site_folder, 0777, TRUE);
            }


            $this->form_validation->set_rules('title', 'Title', 'required');


            if ($this->form_validation->run() == true) {
                $document_details['title'] = $this->input->post('title');
                $document_details['company_id'] = $id;
                $document_details['created_by'] = $this->session->userdata('id');
                $document_details['updated_by'] = $this->session->userdata('id');
                if (empty($_FILES['document']['name'])) {
                    echo json_encode(['status' => 400, 'msg' =>  lang('company_document_requierd'),'msg_type'=>get_alert_message_type()]);
                    exit();
                }
                
                if (!empty($_FILES['document']['name'])) {
                    $tempFile = $_FILES['document']['tmp_name']; 
                    $filename = $_FILES['document']['name'];
                    $file_parts = explode(".", $filename);
                    $ext = end($file_parts);
                    $random=rand();
                    $img_name = $file_parts[0].'_'.$id.date('dmYhi').$random;
                    $target_file = UPLOAD_DIR.$site_folder.'/'.$img_name. '.' . $ext;
                    $document_img_path_temp = UPLOAD_DIR.$site_folder.'/'.$img_name. '.' . $ext;
                    $uploadOk = 1;
                    $imageFileType = pathinfo($target_file,PATHINFO_EXTENSION);
                    // Check if image file is a actual image or fake image

                    $check = getimagesize($_FILES["document"]["tmp_name"]);

                    if($check !== false) {
                        $uploadOk = 1;
                    } else {
                        $uploadOk = 0;
                    }

                    // Check if file already exists
                    if (file_exists($target_file)) {
                        unlink($target_file);
                    }

                    // Check if $uploadOk is set to 0 by an error
                    if ($uploadOk == 1) {
                    
                      $movefile = move_uploaded_file($_FILES["document"]["tmp_name"], $target_file);

                        if(!empty($movefile))
                        {
                            $document_details['document'] = $document_img_path_temp;

                        }
                    } 

                }



                $is_add = $this->company_model->add_data('company_document',$document_details);

                if (!empty($is_add)) {
                    
                    echo json_encode(['status' => 201, 'msg' => lang('document_add_successfully'),'msg_type'=>get_alert_message_type()]);
                    exit();

                }else{
                    echo json_encode(['status' => 400, 'msg' => lang('added_failed'), 'msg_type'=>get_alert_message_type()]);  
                    exit();
                }


            }else{
                $error_arr = $this->form_validation->error_array();
                foreach ($error_arr as $key => $msg) {
                    echo json_encode(['status' => 400, 'msg' => $msg, 'msg_type'=>get_alert_message_type()]);
                    exit();
                    break;
                }
            }

        }
    }

    //    ============== its for company_document============

    function document_delete($id) {

        $document_details = $this->db->select('*')->from('company_document')->where('id', $id)->get()->row();

        if ($document_details->id == $id) {
           $is_delete = $this->db->where('id',$id)->delete('company_document');
        }    

        if (!empty($is_delete)) {
            $url = site_url('qm/company/view/'.$document_details->company_id);
            echo json_encode(['status' => 201, 'msg' =>  lang('company_document_delete_successfully'),'msg_type'=>get_alert_message_type(),'url' => '']);
            exit();

        }else{
             echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
            exit();
        }

    }

}
