<?php

(defined('BASEPATH')) OR exit('No direct script access allowed');

class Menu extends MY_Controller {

    function __construct() {
        parent::__construct();
        redirectStaffNotLogin();
        $this->load->database();
        $this->load->model('cms/menu_model');
        $this->load->model('cms/content_model');
        if (function_exists('mgv_ensure_page_parent_schema'))
        {
            mgv_ensure_page_parent_schema();
        }
        if (function_exists('mgv_ensure_all_content_type_taxonomies'))
        {
            mgv_ensure_all_content_type_taxonomies();
        }
    }


    /**
     *  This function will Add of Menu
     *
     * @param integer $m_subdomain  Use Condition for site wise Menu 
     *
     * @author  Pawan Patidar
     * @return This will return Add and Update Menu
    */ 


    function add($m_subdomain) {
       
        $data['page_title'] = lang('cms_nav_add_new_menu_title');
        $data['m_subdomain']=$m_subdomain;
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        if (empty($_POST))
        {
            redirect(site_url('qm/site/'.$m_subdomain.'/cms/menus').'?action=create');
        }
        if(!empty($_POST))
        {     


            $this->form_validation->set_rules('menu_name', lang('menu_name'), 'required|is_unique[menu.menu_name]', array('required' => lang('cms_nav_msg_menu_name_required'), 'is_unique' => lang('cms_nav_msg_duplicate_menu_name')));

                    
            if ($this->form_validation->run() == true) 
            {   
                $menu_details['menu_name'] = $this->input->post('menu_name');
                $menu_details['site_id'] = $site_details->id;
                $menu_details['m_sub_domain'] = $site_details->m_sub_domain;
                $menu_details['created_by'] = $this->session->userdata('id');
                $menu_details['updated_by'] = $this->session->userdata('id');
        
                $is_add = $this->menu_model->add_data('menu',$menu_details);
            
                if (!empty($is_add)) 
                {   
                    $url = site_url('qm/site/'.$m_subdomain.'/cms/menus').'?menu_name='.$this->input->post('menu_name').'&menu_id='.$is_add;
                    echo json_encode(['status' => 201, 'msg' => lang('cms_nav_msg_menu_added'),'menu_id'=>$is_add,'url'=>$url,'msg_type'=>get_alert_message_type()]);
                    exit();

                }
                else
                {
                    $url=site_url('qm/site/'.$m_subdomain.'/cms/menus');
                    echo json_encode(['status' => 401, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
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
        else
        {
            mgv_attach_site_settings_context($data, 'menus');
            $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/cms/add_menu', $data);
        }
    }



    /**
     * This function will display view and edit of Menu details
     *
     * @param integer $m_subdomain Use Condition for get site wise Menu 
     * @param integer $menu_id = 0 New menu ,$menu_id != 0 edit menu
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'view_edit_menu_details'
    */ 

    function viewEditMenuDetails($m_subdomain,$menu_id=0) 
    {
        $this->load->model('cms/content_model');
        $this->load->model('cms/taxonomy_model');
        $data['getMenudata'] = $this->menu_model->getMenudata($menu_id);
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['page_title'] = lang('app_super_qmform_types_destination_tbl_fields');
        $data['m_subdomain'] = $m_subdomain;
        $data['menu_id'] = $menu_id;
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        $data['menu_items'] = $this->menu_model->get_data('menu_items','L',array('parent_id'=>'0','menu_id'=>$menu_id));
        $data['content_types_data'] = $this->content_model->getContentTypesMenuNavigation($site_details->id);
        $data['selected_language'] = $selected_language = (!empty($this->uri->segment(1)) ? $this->uri->segment(1)  : 'inter');
        $data['title_column'] = 'title_'.$selected_language;
        $search_value = array();
        $data['getPageContentList'] = $this->content_model->getMenuContentList(array('site_id'=>$site_details->id,'m_sub_domain'=>$site_details->m_sub_domain,'content_type_key'=>'PAGES'),$search_value)->result();
        $data['getAllTaxonomyList'] = $this->taxonomy_model->getAllTaxonomyList();
        if (!empty($menu_id)) 
        {
            $data['getMenuItemsdata'] = $this->menu_model->getParentMenuItemsdata($menu_id);
        }
        $data["menus_data"]  = $this->menu_model->getMenusData(array('site_id'=>$site_details->id,'m_sub_domain'=>$site_details->m_sub_domain));
        echo $this->load->view(ADMIN_THEME_PREFIX.$active_theme.'/cms/view_add_edit_menu', $data);
   
    }

    function viewEditMenuGetMethodDetails($m_subdomain,$menu_id=0) 
    {
        $getMenudata = $this->menu_model->getMenudata($menu_id);
        echo site_url('qm/site/'.$m_subdomain.'/cms/menus').'?menu_id='.$getMenudata->id;
        die();
    }


    /**
     * This function will Update All component of Menu details
     *
     * @param integer $m_subdomain Use Condition for get site wise Menu 
     * @param integer $menu_id = 0 New menu ,$menu_id != 0 edit menu
     *
    */ 

    function sync_menu_component($m_subdomain,$menu_id) 
    {
        $this->load->model('cms/content_model');
        $selected_lang_code = (!empty($this->uri->segment(1)) ? $this->uri->segment(1)  : 'inter');
        $content_components_meta = $this->db->where('component_setup_type','NAVIGATION_MENU')->get('content_component_meta')->result_array();
        if (!empty($content_components_meta)) 
        {
            foreach ($content_components_meta as $content_component_meta)
            {
               
                $component_content_title_data = !empty($content_component_meta['comp_meta_value_'.$selected_lang_code]) ? $content_component_meta['comp_meta_value_'.$selected_lang_code] : '';
                $comp_meta_value = 'comp_meta_value_'.$selected_lang_code;
                if (!empty($component_content_title_data)) 
                {
                    $component_content_title_decode = json_decode($component_content_title_data,true);
                    if (!empty($component_content_title_decode['menu_data'])) 
                    {
                      $component_menu_id = (!empty($component_content_title_decode['menu_data']['id']) ? $component_content_title_decode['menu_data']['id'] : '');
                    
                        if (!empty($component_menu_id)) 
                        {
                            if ($component_menu_id == $menu_id) 
                            {

                                if ($content_component_meta['level'] == '1') 
                                {
                                    $menu_data = $this->content_model->getMenudata($menu_id);

                                    $menu_item_data = $this->content_model->getMenuItemsdata($menu_id);
                                    $menu_items_data_in_array = array();

                                    foreach ($menu_item_data as $key => $menu_item) {

                                        $child_menu_items_data = $this->content_model->getChildMenuItemsdata($menu_id,$menu_item->id);
                                    
                
                                        if (!empty($child_menu_items_data)) {
                                            $menu_item->child_menu_items_data =$child_menu_items_data; 
                                    
                                        }

                                        $menu_items_data_in_array[] = $menu_item;
                        
                                    }


                                    $navigation_menu_data = array();
                                    $navigation_menu_data['menu_data'] = $menu_data;
                                    $navigation_menu_data['menu_items_data'] = (!empty($menu_items_data_in_array) ? $menu_items_data_in_array : '' );

                                }
                                else
                                {
                                    $parent_content_component_meta = $this->content_model->getParentContentComponentMeta($content_component_meta['parent_key']);


                                    if ($parent_content_component_meta['component_setup_type'] == 'GROUP') 
                                    {

                                        $menu_data = $this->content_model->getMenudata($menu_id);

                                        $menu_item_data = $this->content_model->getMenuItemsdata($menu_id);
                                        $menu_items_data_in_array = array();

                                        foreach ($menu_item_data as $key => $menu_item) 
                                        {

                                            $child_menu_items_data = $this->content_model->getChildMenuItemsdata($menu_id,$menu_item->id);
                                        
                    
                                            if (!empty($child_menu_items_data)) 
                                            {
                                                $menu_item->child_menu_items_data =$child_menu_items_data; 
                                            }

                                            $menu_items_data_in_array[] = $menu_item;
                            
                                        }


                                        $navigation_menu_data = array();
                                        $navigation_menu_data['menu_data'] = $menu_data;
                                        $navigation_menu_data['menu_items_data'] = (!empty($menu_items_data_in_array) ? $menu_items_data_in_array : '' );

                                    }
                                                
                                }
                
                                $components_setup[$comp_meta_value] = json_encode($navigation_menu_data);

                                $is_update = $this->content_model->update_data('content_component_meta',$content_component_meta['id'],$components_setup);
                               
                            }

                        }

                    }
                }

               
            }
             
            if (!empty($is_update)) 
            {
                echo json_encode(['status' => 200, 'msg' => lang('cms_nav_msg_sync_menu'),'msg_type'=>get_alert_message_type()]);
                exit();
            }
            
        }
           
    }
      
    

    
    /**
     * This function will display list of Menu
     *
     * @param integer $m_subdomain Use Condition for get site wise Menu 
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'list_menu'
    */ 

    function list($m_subdomain) 
    {
        $this->load->model('cms/content_model');
        $data['page_title'] = lang('cms_nav_menu_list_title');
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['m_subdomain'] = $m_subdomain;
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        $data['menus_data'] = $this->menu_model->search_menu_list(array('site_id'=>$site_details->id,'m_sub_domain'=>$site_details->m_sub_domain), '')->result();
        $data['create_menu'] = (!empty($_GET['action']) && $_GET['action'] === 'create') || empty($data['menus_data']);
        $requested_menu_id = !empty($_GET['menu_id']) ? (int) $_GET['menu_id'] : 0;
        $menu_id = 0;
        if (empty($data['create_menu']) && !empty($data['menus_data']))
        {
            $menu_id = $requested_menu_id;
            $menu_ids = array();
            foreach ($data['menus_data'] as $menu_row)
            {
                $menu_ids[] = (int) $menu_row->id;
            }
            if (empty($menu_id) || !in_array($menu_id, $menu_ids, TRUE))
            {
                $menu_id = (int) $data['menus_data'][0]->id;
            }
        }
        $data['menu_id'] = $menu_id;
        $data['menu_data'] = !empty($menu_id) ? $this->menu_model->getMenudata($menu_id) : NULL;
        $data['menu_items_tree'] = array();
        if (!empty($menu_id))
        {
            $parents = $this->menu_model->getParentMenuItemsdata($menu_id);
            if (!empty($parents))
            {
                foreach ($parents as $parent_item)
                {
                    $parent_item->children = $this->menu_model->getChildMenuItemsdata($menu_id, $parent_item->id);
                    $data['menu_items_tree'][] = $parent_item;
                }
            }
        }
        $selected_language = (!empty($this->uri->segment(1)) ? $this->uri->segment(1) : 'inter');
        $data['title_column'] = 'title_'.$selected_language;
        $skip_types = array('COMMENTS', 'HEADER', 'FOOTER', 'PRODUCTS', 'REVIEWS');
        $nav_sources = array();
        $content_types = $this->content_model->getContentTypesMenuNavigation($site_details->id);
        if (!empty($content_types))
        {
            foreach ($content_types as $content_type)
            {
                $type_key = strtoupper((string) $content_type->content_type_key);
                if (in_array($type_key, $skip_types, TRUE))
                {
                    continue;
                }
                if (function_exists('mgv_ecommerce_content_type') && mgv_ecommerce_content_type($type_key))
                {
                    continue;
                }
                $items = $this->content_model->getMenuContentList(array(
                    'site_id'=>$site_details->id,
                    'm_sub_domain'=>$site_details->m_sub_domain,
                    'content_type_key'=>$content_type->content_type_key
                ), array())->result();
                if ($type_key === 'PAGES' && function_exists('mgv_flatten_page_tree') && !empty($items))
                {
                    $items = mgv_flatten_page_tree($items);
                }
                $always_show = in_array($type_key, array('PAGES', 'BLOGS'), TRUE);
                if ($always_show || !empty($items))
                {
                    $nav_sources[] = array(
                        'id' => 'content-'.$content_type->id,
                        'title' => lang($content_type->content_type),
                        'kind' => 'content',
                        'items' => $items,
                    );
                }
                if (function_exists('mgv_content_type_has_taxonomies') && mgv_content_type_has_taxonomies($type_key) && ($always_show || !empty($items)))
                {
                    foreach (array('CATEGORY' => 'category', 'TAG' => 'tag') as $taxonomy_key => $taxonomy_kind)
                    {
                        $taxonomy_items = $this->content_model->getTaxonomyList($content_type->content_type_key, $taxonomy_key);
                        $taxonomy_title = ($taxonomy_key === 'TAG') ? 'Tags' : 'Categories';
                        $nav_sources[] = array(
                            'id' => strtolower($type_key).'-'.$taxonomy_kind,
                            'title' => lang($content_type->content_type).' '.$taxonomy_title,
                            'kind' => 'taxonomy',
                            'taxonomy_kind' => $taxonomy_kind,
                            'items' => $taxonomy_items,
                        );
                    }
                }
            }
        }
        $data['nav_sources'] = $nav_sources;
        mgv_attach_site_settings_context($data, 'menus');
        $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/cms/list_menu', $data);
    }


    /**
     * This function update menu Level details record.
     * 
     * 
     * @param integer $id Use Condition for get menu
     * 
     * @author Pawan Patidar
     * @return id of updated menu Level details
    */

    function changeMenuLevel($id) {
       
        if (!empty($_POST['menu_data'])) 
        {
          
            $menus_data =  json_decode($_POST['menu_data']);
            $parent_order = 1;
            foreach ($menus_data as $menu_data) 
            {
               
                $is_update = $this->menu_model->update_data('menu_items',$menu_data->id,array('parent_id'=>0,'menu_order'=>$parent_order));

                if (!empty($menu_data->children)) 
                {
                    $children_order = 1;
                    
                    foreach ($menu_data->children as $menu_children_data) 
                    {

                        $is_update = $this->menu_model->update_data('menu_items',$menu_children_data->id,array('parent_id'=>$menu_data->id,'menu_order'=>$children_order));
            
                        $children_order++;
                    }
                }
             
                $parent_order++;
            }
          
            if (empty($is_update)) 
            {
                echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
                exit();

            }

            echo json_encode(['status' => 200, 'msg' => lang('cms_nav_msg_menu_updated'), 'msg_type'=>get_alert_message_type()]);
            exit();
          
        }

        echo json_encode(['status' => 200, 'msg' => lang('cms_nav_msg_menu_updated'), 'msg_type'=>get_alert_message_type()]);
        exit();
      
    }

  

    /**
     * This function update menu details record.
     * 
     * 
     * @param integer $m_subdomain Use Condition for get site wise menu
     * @param integer $id Use Condition for get menu
     * 
     * @author Pawan Patidar
     * @return id of updated menu details
    */

    function edit($m_subdomain,$id) {

        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
            if (empty($_POST))
            {
                redirect(site_url('qm/site/'.$m_subdomain.'/cms/menus').'?menu_id='.(int) $id);
            }
            if(!empty($_POST))
            {    
        
                $this->form_validation->set_rules('menu_name', lang('menu_name'), 'required', array('required' => lang('cms_nav_msg_menu_name_required')));
           


                if ($this->form_validation->run() == true) 
                {

                    $check = $this->menu_model->checkMenuNameExist(array('menu_name' => $_POST['menu_name']),$id);
                   
                    if(!empty($check))
                    {
                        echo json_encode(['status' => 400, 'msg' => lang('cms_nav_msg_duplicate_menu_name'), 'msg_type'=>get_alert_message_type()]);  
                        exit();
                    }


                    $menu_details['menu_name'] = $this->input->post('menu_name');
                    $menu_details['site_id'] = $site_details->id;
                    $menu_details['m_sub_domain'] = $site_details->m_sub_domain;
                    $menu_details['created_by'] = $this->session->userdata('id');
                    $menu_details['updated_by'] = $this->session->userdata('id');
                 
                    $is_update = $this->menu_model->update_data('menu',$id,$menu_details);
    
                    if (!empty($is_update)) {
                        $url = site_url('qm/site/'.$m_subdomain.'/cms/menus').'?menu_name='.$this->input->post('menu_name').'&menu_id='.$id;
                        echo json_encode(['status' => 201, 'msg' => lang('cms_nav_msg_menu_updated'),'menu_id'=>$id,'msg_type'=>get_alert_message_type(),'url' => $url]);
                        exit();
    
                    }else{
                        $url = site_url('qm/site/'.$m_subdomain.'/cms/menus').'?menu_name='.$this->input->post('menu_name').'&menu_id='.$id;
                         echo json_encode(['status' => 401, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type(),'url' => $url]);  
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

  
        
    function save($m_subdomain, $id)
    {
        $site_details = get_site_details_by_msubdomain($m_subdomain);
        $menu_data = $this->menu_model->getMenudata($id);
        if (empty($menu_data))
        {
            echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);
            exit();
        }

        $this->form_validation->set_rules('menu_name', lang('menu_name'), 'required', array('required' => lang('cms_nav_msg_menu_name_required')));
        if ($this->form_validation->run() == false)
        {
            $error_arr = $this->form_validation->error_array();
            foreach ($error_arr as $key => $msg)
            {
                echo json_encode(['status' => 400, 'msg' => $msg, 'msg_type'=>get_alert_message_type()]);
                exit();
            }
        }

        $check = $this->menu_model->checkMenuNameExist(array('menu_name' => $_POST['menu_name']), $id);
        if (!empty($check))
        {
            echo json_encode(['status' => 400, 'msg' => lang('cms_nav_msg_duplicate_menu_name'), 'msg_type'=>get_alert_message_type()]);
            exit();
        }

        $this->menu_model->update_data('menu', $id, array(
            'menu_name' => $this->input->post('menu_name'),
            'site_id' => $site_details->id,
            'm_sub_domain' => $site_details->m_sub_domain,
            'updated_by' => $this->session->userdata('id'),
        ));

        $posted_items = $this->input->post('menu_item');
        if (!empty($posted_items) && is_array($posted_items))
        {
            foreach ($posted_items as $item_id => $item_fields)
            {
                $item_id = (int) $item_id;
                $existing = $this->menu_model->get_data('menu_items', 's', array('id' => $item_id, 'menu_id' => $id));
                if (empty($existing) || empty($item_fields['title']))
                {
                    continue;
                }
                $update = array(
                    'title' => $item_fields['title'],
                    'open_in_new_tab' => !empty($item_fields['open_in_new_tab']) ? 1 : 0,
                    'updated_by' => $this->session->userdata('id'),
                );
                if (!empty($existing->link_type) && isset($item_fields['link']))
                {
                    $update['link'] = $item_fields['link'];
                }
                $this->menu_model->update_data('menu_items', $item_id, $update);
            }
        }

        if (!empty($_POST['menu_data']))
        {
            $menus_data = json_decode($_POST['menu_data']);
            if (!empty($menus_data) && is_array($menus_data))
            {
                $parent_order = 1;
                foreach ($menus_data as $menu_item)
                {
                    $this->menu_model->update_data('menu_items', $menu_item->id, array('parent_id' => 0, 'menu_order' => $parent_order));
                    if (!empty($menu_item->children))
                    {
                        $children_order = 1;
                        foreach ($menu_item->children as $menu_children_data)
                        {
                            $this->menu_model->update_data('menu_items', $menu_children_data->id, array('parent_id' => $menu_item->id, 'menu_order' => $children_order));
                            $children_order++;
                        }
                    }
                    $parent_order++;
                }
            }
        }

        $url = site_url('qm/site/'.$m_subdomain.'/cms/menus').'?menu_id='.(int) $id;
        echo json_encode(['status' => 201, 'msg' => lang('cms_nav_msg_menu_updated'), 'menu_id'=>$id, 'msg_type'=>get_alert_message_type(), 'url' => $url]);
        exit();
    }

    /**
     * This function delete content record.
     *
     * @param integer $id id contain content  of content which will be delete.
     * @param integer $site_id site_id contain id of content which will be delete.
     * 
     * @author Pawan Patidar
     * @return true and false of delete content 
    */

    function delete($m_subdomain,$id) 
    {
        $table_menu = 'menu';
        $table_menu_items = 'menu_items';
        $menu_details= $this->db->select('*')->from($table_menu)->where('id', $id)->get()->row();
        if ($menu_details->id == $id) {
           $is_delete = $this->db->where('id', $id)->delete($table_menu);
           $is_delete = $this->db->where('menu_id', $id)->delete($table_menu_items);
        }    

        if (!empty($is_delete)) {
           
            echo json_encode(['status' => 201, 'msg' =>  lang('menu_delete_successfully'),'msg_type'=>get_alert_message_type(),'url' => site_url('qm/site/'.$m_subdomain.'/cms/menus')]);
            exit();

        }else{
             echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
            exit();
        }
    }



   

    //    ============== its for Menu Translate ============
    function translate($menu_id,$site_id) {
        $site_id = $this->encryption->decrypt($site_id);
        $data['page_title'] =  lang('title_menu_translate');
        $data['menu_id'] =  $menu_id;
        $data['site_id'] =  $site_id;
        $data['site_details'] = $site_details = get_site_data_by_site_id($site_id);
        $data['m_subdomain'] = !empty($site_details->m_sub_domain) ? $site_details->m_sub_domain : (defined('DEFAULT_QM_SUBDOMAIN') ? DEFAULT_QM_SUBDOMAIN : '');
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $cms_active_theme = $this->setting_model->get_site_setting('CMS_ACTIVE_THEME',array('site_id'=>$site_id));
        $data['translate_datas'] = $this->menu_model->get_data('menu_items','L',array('menu_items.menu_id'=>$menu_id));
        $data['languages_data'] = $this->menu_model->get_data('site_languages','L');
        if(!empty($_POST))
        {   
            if (!empty($_POST['field_name'])) {
            
                foreach ($_POST['field_name'] as $menu_item_id => $field_value) {
                  
                    if (!empty($field_value)) {
                        $field_name = 'Menu_'.$this->input->post('table_id').'_'.$menu_item_id.'_'.$this->input->post('language_code');
                        $translate_details['field_name'] = $field_name;
                        $translate_details['lang_data'] = $field_value;
                        $translate_details['theme_unique_key'] = $cms_active_theme;
                        $translate_details['table_name'] = 'menu_items';    
                        $translate_details['table_id'] = $this->input->post('table_id');
                        $translate_details['lang_code'] = $this->input->post('language_code');
                        $translate_details['lang_type'] = 2;
                        $translate_details['created_by'] = $this->session->userdata('id');
                        $translate_details['updated_by'] = $this->session->userdata('id');
                     
                        $check_menu_lang_data = $this->menu_model->get_data('lang_data','s',array('field_name'=>$field_name,'table_id'=>$this->input->post('table_id'),'lang_code'=>$this->input->post('language_code')));
                   
                        if (!empty($check_menu_lang_data)) {
                            $add = $this->menu_model->update_data('lang_data',$check_menu_lang_data->id,$translate_details);
                        }else{
                            $add = $this->menu_model->add_data('lang_data',$translate_details);
                        }   
                    }
                }
             }
            if (!empty($add)) {
                $site_id = $this->encryption->encrypt($site_id);
                $url = site_url('qm/menu/translate/'. $menu_id.'/'.$site_id);
                echo json_encode(['status' => 201, 'msg' => lang('translate_update_successfully'),'msg_type'=>get_alert_message_type(),'url' => $url]);
                exit();

            }else{
                  echo json_encode(['status' => 400, 'msg' => lang('added_failed'), 'msg_type'=>get_alert_message_type()]);  
                 exit();
            }
        }

        mgv_attach_site_settings_context($data, 'menus');
        $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/cms/translate_menu', $data);
    }

     /**
     * This function will update Menu Item status detail
     *
     * @param integer $menu_item_id Use Condition for get menu item wise  menu item
     * @param integer $status Use Condition for get site wise Menu Item 
     *
     * @author  Pawan Patidar
    */ 

    function menuItemStatusUpdate($menu_item_id,$status)
    {

        $menu_item_data = $this->menu_model->get_data('menu_items','s',array('id'=>$menu_item_id));

        if (!empty($menu_item_data)) 
        {
            $is_update = $this->menu_model->update_data('menu_items',$menu_item_id,array('status'=>$status));
        
            if (!empty($is_update)) 
            {
                echo json_encode(['status' => 200, 'msg' => lang('menu_item_msg_status_updated'),'msg_type'=>get_alert_message_type()]);
                exit();
            }
            else
            {
                echo json_encode(['status' => 400, 'msg' => lang('menu_item_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
                exit();
            }

        }
        else
        {
            echo json_encode(['status' => 400, 'msg' => lang('qmcore_msg_add_update_technical_error'), 'msg_type'=>get_alert_message_type()]);  
            exit();
        }
      
    }

}
