<?php

(defined('BASEPATH')) OR exit('No direct script access allowed');

class Domain extends MY_Controller {

    function __construct() {
        parent::__construct();
        redirectStaffNotLogin();
        $this->load->database();
        $this->load->model('qmcore/domain_model');
        $this->load->model('qmcore/site_model');
    }


    /**
     *  This function will Add of Domain
     *
     * @author  Pawan Patidar
     * @return This will return Add Domain
    */ 

    function add() {
        redirect(site_url('qm/site/'.get_m_subdomain().'/dashboard'));

        $user_id = $this->session->userdata('id');
        $data['page_title'] = lang('qmcore_add_new_domain_title');
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
            if(!empty($_POST))
            {   
                $this->form_validation->set_rules('domain', lang('domain'), 'required', array('required' => lang('qmcore_sites_msg_invalid_domain')));

            
                    if ($this->form_validation->run() == true) {
                        $valid_url = parse_url($_POST['domain']);
                        $domain = isset($valid_url['host']) ? $valid_url['host'] : $valid_url['path'];
                        if (preg_match('/(?P<domain>[a-z0-9][a-z0-9\-]{1,63}\.[a-z\.]{2,6})$/i', $domain, $regs)) {
                            $_POST['domain'] = $regs['domain'];
                        }else{
                            echo json_encode(['status' => 400, 'msg' => lang('qmcore_sites_msg_invalid_domain') , 'msg_type'=>get_alert_message_type()]);  
                            exit();
                        }

                        $check_domains = $this->site_model->get_data_primarty_database('domains','s',array('domain'=>$this->input->post('domain')));
                       
                        if (!empty($check_domains)) {
                            echo json_encode(['status' => 400, 'msg' => lang('qmcore_domain_msg_domain_already_exist') , 'msg_type'=>get_alert_message_type()]);  
                            exit();
                       }else{
                            $get_primary_user_details = $this->site_model->get_data_primarty_database('users','s',array('id'=>$this->session->userdata('id')));
                          
                           
                            $domain_details['domain'] = $this->input->post('domain');
             
                           
                            $is_add = $this->domain_model->add_data('domains',$domain_details);

                            if (!empty($is_add)) {

                                $user_domain_details['domain'] = $this->input->post('domain');
                                $user_domain_details['user_id'] = (!empty($get_primary_user_details->id) ? $get_primary_user_details->id : $user_id );
                            
                                $this->site_model->add_site_data_primary_database('domains',$user_domain_details);

                                $url = site_url('qm/sites');
                                echo json_encode(['status' => 201, 'msg' => lang('qmcore_domain_msg_domain_added'),'msg_type'=>get_alert_message_type(),'url' => $url]);
                                exit();

                            }else{
                                echo json_encode(['status' => 400, 'msg' => lang('added_failed'), 'msg_type'=>get_alert_message_type()]);  
                                exit();
                            }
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

            $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/dashboard-layout', ADMIN_THEME_PREFIX.$active_theme.'/qmcore/add_domain', $data);
    }


    /**
     *  This function will Edit of domain
     *
     * @author  Pawan Patidar
     * @return This will return Update domain
    */ 

    function edit($id) {
        redirect(site_url('qm/site/'.get_m_subdomain().'/dashboard'));
        $user_id = $this->session->userdata('id');
        $data['page_title'] = lang('qmcore_add_new_domain_title');
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['edit_data'] = $this->domain_model->get_data('domains','s',array('domains'.'.id'=>$id));
        if(!empty($_POST))
        {   

            $this->form_validation->set_rules('domain', lang('domain'), 'required', array('required' => lang('qmcore_sites_msg_invalid_domain')));

            if ($this->form_validation->run() == true) {
                
                $valid_url = parse_url($_POST['domain']);
                $domain = isset($valid_url['host']) ? $valid_url['host'] : $valid_url['path'];
                if (preg_match('/(?P<domain>[a-z0-9][a-z0-9\-]{1,63}\.[a-z\.]{2,6})$/i', $domain, $regs)) {
                    $_POST['domain'] = $regs['domain'];
                }else{
                    echo json_encode(['status' => 400, 'msg' => lang('qmcore_sites_msg_invalid_domain') , 'msg_type'=>get_alert_message_type()]);  
                    exit();
                }
              
                $get_primary_user_details = $this->site_model->get_data_primarty_database('users','s',array('username'=>$this->session->userdata('username')));
                $check_domains = $this->site_model->checkDomainExist(array('domain'=>$this->input->post('domain')));
                if (!empty($check_domains)) {
                    echo json_encode(['status' => 400, 'msg' => lang('qmcore_domain_msg_domain_already_exist'), 'msg_type'=>get_alert_message_type()]);  
                    exit();
               }else{

                  
                    $domain_details['domain'] = $this->input->post('domain');
                    $domain_details['status'] = $this->input->post('status');
                    $is_update = $this->domain_model->update_data('domains',$id,$domain_details);

                    if (!empty($is_update)) {
                        $user_domain_details['domain'] = $this->input->post('domain');
                        $user_domain_details['status'] = $this->input->post('status');
                        $user_domain_details['user_id'] = (!empty($get_primary_user_details->id) ? $get_primary_user_details->id : $user_id );
                        $this->site_model->add_site_data_primary_database('domains',$user_domain_details);

                        $url = site_url('qm/domain/edit/'.$id);
                        echo json_encode(['status' => 201, 'msg' => lang('qmcore_add_new_domain_msg_domain_added'),'msg_type'=>get_alert_message_type(),'url' => $url]);
                        exit();

                    }else{
                        echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
                        exit();
                    }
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
      
        $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/dashboard-layout', ADMIN_THEME_PREFIX.$active_theme.'/qmcore/edit_domain', $data);
    }


    /**
     * This function delete site record.
     *
     * @param integer $id id contain domain of site which will be delete.
     * 
     * @author Pawan Patidar
     * @return true and false of delete domain 
    */
    
    function delete($id) {
        redirect(site_url('qm/site/'.get_m_subdomain().'/dashboard'));
            $domain_details = $this->db->select('*')->from('domains')->where('id', $id)->get()->row();
            if ($domain_details->id == $id) {
                $is_delete = $this->db->where('id', $id)->delete('domains');
               
            }    

            if (!empty($is_delete)) {
                echo json_encode(['status' => 201, 'msg' =>  lang('qmcore_sites_msg_domain_deleted'),'msg_type'=>get_alert_message_type(),'url' => $_SERVER['HTTP_REFERER']]);
                exit();

            }else{
                echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
                exit();
            }

    }

}
