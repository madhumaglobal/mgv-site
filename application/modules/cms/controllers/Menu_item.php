<?php

(defined('BASEPATH')) OR exit('No direct script access allowed');

class Menu_item extends MY_Controller {

    function __construct() {
        parent::__construct();
        redirectStaffNotLogin();
        $this->load->database();
        $this->load->model('cms/menu_model');
    }


     /**
     *  This function will Add of Menu item content type
     *
     * @param integer $site_id  Use Condition for site wise Menu item content type
     *
     * @author  Pawan Patidar
     * @return This will return Add and Update Menu item content type
    */ 

    function add_menu_item_content_type($m_subdomain,$menu_id) 
    {
        if(!empty($_POST))
        {   
            $this->form_validation->set_rules('content_title[]', lang('title'), 'required', array('required' => lang('cms_nav_msg_nav_item_title_required')));
            $this->form_validation->set_rules('content_url[]',lang('link'), 'required', array('required' => lang('cms_nav_msg_nav_item_link_required')));
            if ($this->form_validation->run() == true) 
            {
                foreach ($_POST['content_url'] as $content_id => $content_url) 
                {

                    $menu_item_details = array();
                    $menu_item_details['title'] = (!empty($_POST['content_title'][$content_id]) ? $_POST['content_title'][$content_id] : '' );
                    $menu_item_details['menu_id'] = $menu_id;
                    $menu_item_details['description'] = '';
                    $menu_item_details['link'] = $content_url;
                    $menu_item_details['link_type'] = '';
                    $menu_item_details['parent_id'] = 0;
                    $menu_item_details['menu_order'] = $this->menu_model->getNextMenuOrder($menu_id);
                    $menu_item_details['icon_class'] = '';
                    $menu_item_details['open_in_new_tab'] = 0;
                    $menu_item_details['site_id'] = get_site_details_by_msubdomain($m_subdomain)->id;
                    $menu_item_details['created_by'] = $this->session->userdata('id');
                    $menu_item_details['updated_by'] = $this->session->userdata('id');


                    $is_add = $this->menu_model->add_data('menu_items',$menu_item_details);
                
                }

                if (!empty($is_add)) 
                {
                    echo json_encode(['status' => 200, 'msg' => lang('cms_nav_msg_nav_item_added'),'msg_type'=>get_alert_message_type()]);
                    exit();

                }
                else
                {
                     echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
                    exit();
                }

            }
            else
            {
                $error_arr = $this->form_validation->error_array();
                foreach ($error_arr as $key => $msg) 
                {
                    echo json_encode(['status' => 400, 'msg' => $msg, 'msg_type'=>get_alert_message_type()]);
                    exit();
                    break;
                }
            } 
        }
      
    }


     /**
     *  This function will Add of Menu item taxonomy 
     *
     * @param integer $site_id  Use Condition for site wise Menu item taxonomy 
     *
     * @author  Pawan Patidar
     * @return This will return Add and Update Menu item taxonomy 
    */ 

    function add_menu_item_taxonomy($m_subdomain,$menu_id) 
    {
        if(!empty($_POST))
        {   
        
            $this->form_validation->set_rules('taxonomy_title[]', lang('title'), 'required', array('required' => lang('cms_nav_msg_nav_item_title_required')));
            $this->form_validation->set_rules('taxonomy_url[]',lang('link'), 'required', array('required' => lang('cms_nav_msg_nav_item_link_required')));
            if ($this->form_validation->run() == true) 
            {
                foreach ($_POST['taxonomy_url'] as $taxonomy_id => $taxonomy_url) 
                {

                    $menu_item_details = array();
                    $menu_item_details['title'] = (!empty($_POST['taxonomy_title'][$taxonomy_id]) ? $_POST['taxonomy_title'][$taxonomy_id] : '' );
                    $menu_item_details['menu_id'] = $menu_id;
                    $menu_item_details['description'] = '';
                    $menu_item_details['link'] = $taxonomy_url;
                    $menu_item_details['link_type'] = '';
                    $menu_item_details['parent_id'] = 0;
                    $menu_item_details['menu_order'] = $this->menu_model->getNextMenuOrder($menu_id);
                    $menu_item_details['icon_class'] = '';
                    $menu_item_details['open_in_new_tab'] = 0;
                    $menu_item_details['site_id'] = get_site_details_by_msubdomain($m_subdomain)->id;
                    $menu_item_details['created_by'] = $this->session->userdata('id');
                    $menu_item_details['updated_by'] = $this->session->userdata('id');


                    $is_add = $this->menu_model->add_data('menu_items',$menu_item_details);
                
                }

                if (!empty($is_add)) 
                {
                    echo json_encode(['status' => 200, 'msg' => lang('cms_nav_msg_nav_item_added'),'msg_type'=>get_alert_message_type()]);
                    exit();

                }
                else
                {
                     echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
                    exit();
                }

            }
            else
            {
                $error_arr = $this->form_validation->error_array();
                foreach ($error_arr as $key => $msg) 
                {
                    echo json_encode(['status' => 400, 'msg' => $msg, 'msg_type'=>get_alert_message_type()]);
                    exit();
                    break;
                }
            } 
        }
      
    }
   
    /**
     *  This function will Add of Menu item
     *
     * @param integer $site_id  Use Condition for site wise Menu item 
     *
     * @author  Pawan Patidar
     * @return This will return Add and Update Menu item
    */ 

    function add($m_subdomain,$menu_id) {

        $data['page_title'] = lang('cms_nav_add_new_menu_item_title');
        $data['m_subdomain'] = $m_subdomain;
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        $data["menu_data"]  = $this->menu_model->getMenudata($menu_id);
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        if (empty($_POST))
        {
            redirect(site_url('qm/site/'.$m_subdomain.'/cms/menus').'?menu_id='.(int) $menu_id);
        }
        if(!empty($_POST))
        {   
            
            $this->form_validation->set_rules('title', lang('title'), 'required', array('required' => lang('cms_nav_msg_nav_item_title_required')));
            $this->form_validation->set_rules('menu_id',lang('menu'), 'required', array('required' => lang('cms_nav_msg_nav_item_title_required')));
            $this->form_validation->set_rules('link',lang('link'), 'required', array('required' => lang('cms_nav_msg_nav_item_link_required')));


            if ($this->form_validation->run() == true) {
               
                        $parent_id = (int) $this->input->post('parent_id');
                        $menu_item_details['title'] = $this->input->post('title');
                        $menu_item_details['menu_id'] = $this->input->post('menu_id');
                        $menu_item_details['description'] = (string) $this->input->post('description');
                        $menu_item_details['link'] = $this->input->post('link');
                        $menu_item_details['link_type'] = 1;
                        $menu_item_details['parent_id'] = $parent_id;
                        $menu_item_details['menu_order'] = (!empty($this->input->post('menu_order')) ? $this->input->post('menu_order') : $this->menu_model->getNextMenuOrder($menu_id, $parent_id));
                        $menu_item_details['open_in_new_tab'] = (!empty($this->input->post('open_in_new_tab')) ? $this->input->post('open_in_new_tab') : '0');
                        $menu_item_details['icon_class'] = (string) $this->input->post('icon_class');
                        $menu_item_details['site_id'] = $site_details->id;
                        $menu_item_details['created_by'] = $this->session->userdata('id');
                        $menu_item_details['updated_by'] = $this->session->userdata('id');

                        $is_add = $this->menu_model->add_data('menu_items',$menu_item_details);
                      
                        if (!empty($is_add)) 
                        {
                            echo json_encode(['status' => 200, 'msg' => lang('cms_nav_msg_nav_item_added'),'msg_type'=>get_alert_message_type()]);
                            exit();

                        }
                        else
                        {
                             echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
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
        $data['menu_items'] = $this->menu_model->get_data('menu_items','L',array('parent_id'=>'0','menu_id'=>$menu_id));
        $data['menu_id'] = $menu_id;
        mgv_attach_site_settings_context($data, 'menus');
        $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/cms/add_menu_item', $data);
    }



    /**
     * This function will display list of Menu-Item 
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'list_menu_item'
    */ 

    function list($m_subdomain,$menu_id) {

        redirect(site_url('qm/site/'.$m_subdomain.'/cms/menus').'?menu_id='.(int) $menu_id);

        $data['page_title'] = lang('cms_nav_menu_item_list_title');
        $data['m_subdomain'] = $m_subdomain;
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['search_value'] = !empty($_POST['search_value']) ? $_POST['search_value'] : '';
        $search_value = !empty($_POST['search_value']) ? $_POST['search_value'] : '';
        $total_count = $this->menu_model->search_menu_item_list($menu_id,$search_value)->num_rows();
        $pagination_url = base_url(get_lang().'/qm/site/'.$m_subdomain.'/cms/menu-items/'.$menu_id);
        $pagination_link = pagination_link($pagination_url,$total_count,10,8);
        $data['pagenum'] = $page = $pagination_link['page'];
        $per_page = $pagination_link['per_page'];
        $data["links"] = $pagination_link['links'];
        $data["menu_items_data"]  = $this->menu_model->search_menu_item_list($menu_id,$search_value,$per_page, $page)->result();
        $data["menu_data"]  = $this->menu_model->getMenudata($menu_id);
        $data['menu_id'] = $menu_id;
        mgv_attach_site_settings_context($data, 'menus');
        $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/cms/list_menu_item', $data);

    }


    
    /**
     * This function update  Menu item details record.
     * 
     * 
     * @param integer $m_subdomain Use Condition for get site wise  Menu item
     * @param integer $id Use Condition for get  Menu item 
     * 
     * @author Pawan Patidar
     * @return id of updated  Menu item details
    */

    function edit($m_subdomain,$menu_id,$id) 
    {

     
        $data['m_subdomain'] = $m_subdomain;
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);     
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        if (empty($_POST))
        {
            redirect(site_url('qm/site/'.$m_subdomain.'/cms/menus').'?menu_id='.(int) $menu_id);
        }
        $menu_item = $this->menu_model->get_data('menu_items','s',array('id'=>$id));
        $data['edit_data'] = $this->menu_model->get_data('menu_items','s',array('id'=>$id));
        $data["menu_data"] = $menu_data  = $this->menu_model->getMenudata($menu_id);
        $data['page_title'] = lang('cms_nav_edit_nav_menu_item_title').' - '.lang($menu_data->menu_name);

                if(!empty($_POST))
                {   
                    $this->form_validation->set_rules('title', lang('title'), 'required', array('required' => lang('cms_nav_msg_nav_item_title_required')));
                    $this->form_validation->set_rules('menu_id', lang('menu'), 'required', array('required' => lang('cms_nav_msg_nav_item_title_required')));
                    if (!empty($menu_item->link_type)) 
                    {
                        $this->form_validation->set_rules('link', lang('link') , 'required', array('required' => lang('cms_nav_msg_nav_item_link_required')));
                    }

                    if ($this->form_validation->run() == true) {
                      
                        $menu_item_details['title'] = $this->input->post('title');
                        $menu_item_details['menu_id'] = $this->input->post('menu_id');
                        $menu_item_details['description'] = $this->input->post('description');
                        if (!empty($menu_item->link_type)) 
                        {
                        $menu_item_details['link'] = $this->input->post('link');
                        }
                        $menu_item_details['parent_id'] = $this->input->post('parent_id');
                        $menu_item_details['icon_class'] = (string) $this->input->post('icon_class');
                        $menu_item_details['open_in_new_tab'] = (!empty($this->input->post('open_in_new_tab')) ? $this->input->post('open_in_new_tab') : '0');
                        $menu_item_details['created_by'] = $this->session->userdata('id');
                        $menu_item_details['updated_by'] = $this->session->userdata('id');
                    
                        $is_update = $this->menu_model->update_data('menu_items',$id,$menu_item_details);

                        if (!empty($is_update)) 
                        {
                            echo json_encode(['status' => 200, 'msg' => lang('cms_nav_msg_nav_item_updated'),'msg_type'=>get_alert_message_type()]);
                            exit();

                        }
                        else
                        {
                            echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
                            exit();
                        }
                    }
                    else
                    {
                        $error_arr = $this->form_validation->error_array();
                        foreach ($error_arr as $key => $msg) {
                            echo json_encode(['status' => 400, 'msg' => $msg, 'msg_type'=>get_alert_message_type()]);
                            exit();
                            break;
                        }
                    } 
                }

                $data['menu_items'] = $this->menu_model->get_data('menu_items','L',array('parent_id'=>'0','menu_id'=>$menu_id));
                $data['menu_id'] = $menu_id;
                mgv_attach_site_settings_context($data, 'menus');
                $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/cms/edit_menu_item', $data);

    }


    /**
     * This function delete Menu item record.
     *
     * @param integer $m_subdomain m_subdomain contain id of Menu item which will be delete.
     * @param integer $id id contain  Menu item  of Menu item which will be delete.
     * 
     * @author Pawan Patidar
     * @return true and false of delete  Menu item 
    */

    function delete($m_subdomain,$menu_id,$id) 
    {
        $menu_items_details= $this->db->select('*')->from('menu_items')->where('id', $id)->get()->row();
        
        if ($menu_items_details->id == $id)
        {
            $is_delete = $this->db->where('id', $id)->delete('menu_items');

            $parent_menu_items_details= $this->db->select('*')->from('menu_items')->where('parent_id', $id)->get()->row();
            if (!empty($parent_menu_items_details)) 
            {
                $this->db->where('parent_id', $id)->delete('menu_items');
            }
        }    

        if (!empty($is_delete)) 
        {

            echo json_encode(['status' => 200, 'msg' =>  lang('qmcore_msg_delete_success'),'msg_type'=>get_alert_message_type()]);
            exit();

        }   
        else
        {
            echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
            exit();
        }

    }

    /**
     * This function will get content_category dropdown
     *
     *
     * @author  Pawan Patidar
     * @return This will return all content_category 
    */ 

    function content_category(){
        $category_data ='';
        $get_categories_data = $this->menu_model->get_categories_data()->result();
        $category_data .='<div class="form-group row">
                            <label class="col-sm-3 col-form-label">Link</label>
                            <div class="col-sm-9">';

        $category_data=" <select class='form-control' name='link' required>";
                            foreach ($get_categories_data as $get_category_data) { 
                            $link = base_url().'{$lang}/products/'.$get_category_data->slug;
        $category_data .=	"<option value=".$link." ".((!empty($_GET['link']) && $_GET['link'] == $link) ? 'selected' : '')."> ".$get_category_data->category_name." </option>"; 	
                                } 
        $category_data .=		"</select>";

        $category_data .= '</div></div>';
        echo json_encode(['html' => $category_data]);
        exit();
    }

        
    /**
     * This function will get page_content dropdown
     *
     *
     * @author  Pawan Patidar
     * @return This will return all page_content 
    */ 

    function page_content(){
        $page_data ='';

        $blog_list_page = $this->setting_model->get_setting('BLOG_LIST_PAGE');
        $blog_single_page = $this->setting_model->get_setting('BLOG_SINGLE_PAGE');
        $product_list_page = $this->setting_model->get_setting('PRODUCT_LIST_PAGE');
        $product_single_page = $this->setting_model->get_setting('PRODUCT_SINGLE_PAGE');
        $home_page = $this->setting_model->get_setting('HOME_PAGE');
        $service_list_page = $this->setting_model->get_setting('SERVICE_LIST_PAGE');
        $service_single_page = $this->setting_model->get_setting('SERVICE_SINGLE_PAGE');
        $get_pages_data = $this->menu_model->get_pages_data()->result();
        $url_suffix=$this->config->item('url_suffix');
   
        $page_data .='<div class="form-group row">
                            <label class="col-sm-3 col-form-label">Link</label>
                            <div class="col-sm-9">';

        $page_data=" <select class='form-control' name='link' required>";
                        foreach ($get_pages_data as $get_page_data) { 

                            if (!empty($home_page) && ($home_page == $get_page_data->slug)) {
                                $link = '{$base_url}/{$lang}';
                                $page_data .=	"<option value=".$link." ".((!empty($_GET['link']) && $_GET['link'] == $link) ? 'selected' : '')."> ".$get_page_data->title." </option>"; 	

                            }else if(!empty($blog_list_page) && ($blog_list_page == $get_page_data->slug)){
                                $link = '{$base_url}/{$lang}/blogs'.$url_suffix;
                                $page_data .=	"<option value=".$link." ".((!empty($_GET['link']) && $_GET['link'] == $link) ? 'selected' : '')."> ".$get_page_data->title." </option>"; 	

                            }else if(!empty($blog_single_page) && ($blog_single_page == $get_page_data->slug)){
                              
                            }else if(!empty($product_list_page) && ($product_list_page == $get_page_data->slug)){
                                $link ='{$base_url}/{$lang}/products'.$url_suffix;
                                $page_data .=	"<option value=".$link." ".((!empty($_GET['link']) && $_GET['link'] == $link) ? 'selected' : '')."> ".$get_page_data->title." </option>"; 	

                            }else if(!empty($product_single_page) && ($product_single_page == $get_page_data->slug)){
                            }else if(!empty($service_list_page) && ($service_list_page == $get_page_data->slug)){
                                $link = '{$base_url}/{$lang}/services'.$url_suffix;
                                $page_data .=	"<option value=".$link." ".((!empty($_GET['link']) && $_GET['link'] == $link) ? 'selected' : '')."> ".$get_page_data->title." </option>"; 	
                            
                            }else if(!empty($service_single_page) && ($service_single_page == $get_page_data->slug)){ 
                            }else{
                                $link = mgv_menu_permalink_token($get_page_data);
                                $page_data .=	"<option value=".$link." ".((!empty($_GET['link']) && $_GET['link'] == $link) ? 'selected' : '')."> ".$get_page_data->title." </option>"; 	

                            } 
                        } 
        $page_data .=		"</select>";

        $page_data .= '</div></div>';
        echo json_encode(['html' => $page_data]);
        exit();
    }
    
  
}
