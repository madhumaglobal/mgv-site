<?php

if (!defined('BASEPATH'))

    exit('No direct script access allowed');

class Web_setting_model extends CI_Model

{
    /*	
	 *	Developed by: Pawan Patel
	 */   

    function __construct()
    {

        parent::__construct();

    }

    /**
	* This will give Global Settings for that application.
	*
	* @param string $setting_key  setting_key get record of Settings Data.
	* @param array $arg arg Data contain record of arg Data.
	*
	* @author Pawan Patidar
	* @return setting Setting value for desired application
	*/

    function getSetting($setting_key,$arg=array())
    {
        $this->db->from('settings');
        $this->db->where('setting_key', $setting_key);
        $query = $this->db->get();
        $records = $query->row();
        if ($setting_key == 'ADMIN_ACTIVE_THEME') {
            return (!empty($records->setting_value) ? $records->setting_value : 'global');
        }else{
            if ($setting_key == 'CMS_ACTIVE_THEME') {
                return (!empty($records->setting_value) ? strtolower($records->setting_value) : '');
            }else{
                return (!empty($records->setting_value) ? $records->setting_value : ''); 
            }
        }
    }

    /**
	* This will give Site Settings for that application.
	*
	* @param string $setting_key  setting_key get record of Site Settings Data.
	* @param array $arg arg Data contain record of arg Data.
	*
	* @author Pawan Patidar
	* @return setting Site Setting value for desired application
	*/

    function getSiteWiseSetting($setting_key,$arg=array())
    {
      
        $this->db->from('settings');
        $this->db->where('setting_key', $setting_key);
        if (!empty($_SESSION['m_sub_domain'])) {
            $this->db->where('settings.m_sub_domain',(!empty($_SESSION['m_sub_domain']) ? $_SESSION['m_sub_domain'] : NULL));
        }
        $this->db->where('settings.site_id',$_SESSION['site_id']);
        $this->db->where('settings.setting_value !=','');
        $query = $this->db->get();
        $records = $query->row();
    
        if ($setting_key == 'ADMIN_ACTIVE_THEME') {
            return (!empty($records->setting_value) ? $records->setting_value : 'global');
        }else{
            if ($setting_key == 'CMS_ACTIVE_THEME') {
                return (!empty($records->setting_value) ? strtolower($records->setting_value) : '');
            }else{
                return (!empty($records->setting_value) ? $records->setting_value : ''); 
            }
        }
    }




    /**
     * This function get Child Menu Items list record.
     *
     * @param integer $parent_id parent_id contain id of Menu Items which will be get record.
     * @param integer $menu_id menu_id contain id of Menu Items which will be get record.
     * 
     * @author Pawan Patidar
     * @return data of Child Menu Items
    */

    function getMenuChildMenuItems($parent_id,$menu_id)
    { 
        return $result= $this->db->get_where('menu_items',array('parent_id'=>$parent_id,'menu_id'=>$menu_id))->result(); 
    }


    /**
     * This function get languages language list record.
     *
     * @param integer $site_id site_id contain id of language which will be get record.
     * 
     * @author Pawan Patidar
     * @return data of site languages
    */

    function GetSiteLanguages()
    { 
        return $result= $this->db->group_by('id')->get_where('site_languages',array('site_id' => $_SESSION['site_id']))->result();;  
    }



    function getSiteFolder($site_id='')
    {	
        $CI =& get_instance();
        $CI->load->database();
        if (!empty($site_id)) {
            $site_details = $CI->db->where('id',$site_id)->get('sites')->row(); 
        }else{
            $site_details = $CI->db->where('main_site','1')->get('sites')->row(); 
        }
        return (!empty($site_details->m_sub_domain) ? $site_details->m_sub_domain : DEFAULT_QM_SUBDOMAIN );
    }



    /**
     * This function get Menu list record.
     *
     * @param integer $menu_id menu_id contain id of Menu which will be get record.
     * 
     * @author Pawan Patidar
     * @return data of Menu
    */

    function getMenudata($menu_id)
    { 
        return $result= $this->db->get_where('menu',array('id'=>$menu_id))->row(); 
    }


    /**
     * This function get Menu Items list record.
     *
     * @param integer $menu_id menu_id contain id of Menu Items which will be get record.
     * 
     * @author Pawan Patidar
     * @return data of Menu Items
    */

    function getMenuItemsdata($menu_id)
    { 
        return $result= $this->db->order_by('menu_order','asc')->get_where('menu_items',array('menu_id'=>$menu_id,'parent_id'=>'0'))->result(); 
    }

    /**
     * This function get Menu Items list record.
     *
     * @param integer $menu_id menu_id contain id of Menu Items which will be get record.
     * @param integer $parent_id parent_id contain id of Menu Items which will be get record.
     * 
     * @author Pawan Patidar
     * @return data of Menu Items
    */

    function getChildMenuItemsdata($menu_id,$parent_id)
    { 
        return $result= $this->db->order_by('menu_order','asc')->get_where('menu_items',array('menu_id'=>$menu_id,'parent_id'=>$parent_id))->result(); 
    }
    

    /**
     * This function get content components record
     * 
     * @author Pawan Patidar
     * @return data of  content components record
    */

    function getContentComponentByContentComponentType($content_type_key,$taxonomy_list='',$offset = null, $limit = null)
    {
        $selected_lang = get_lang();
        if (!empty($taxonomy_list)) 
        {
    
            $this->db->select('qm_content_v.*,images.upload_path,content_types.content_type_slug');
            $this->db->join('qm_content_v', 'content_taxonomy.content_id = qm_content_v.id','left');
            $this->db->join('content_types', 'qm_content_v.content_type_key = content_types.content_type_key','left');
            $this->db->join('images','qm_content_v.featured_img = images.id','left');
            $this->db->where('content_taxonomy.taxonomy_list_id',$taxonomy_list);
            $this->db->where('content_taxonomy.content_type_key',$content_type_key);
            $this->db->where('content_types.site_id',$_SESSION['site_id']);
            $this->db->where('qm_content_v.created_at <=',date('Y-m-d H:i:s'));
            $this->db->where('qm_content_v.status','1');
            $this->db->group_start();
            $this->db->like('qm_content_v.tagged_lang',$selected_lang);
            $this->db->or_where('qm_content_v.tagged_lang',NULL);
            $this->db->group_end(); //close bracket
            $this->db->group_start();
            $this->db->where('qm_content_v.site_id',$_SESSION['site_id']);
            $this->db->or_where('qm_content_v.site_id','0');
            $this->db->group_end(); //close bracket
            $this->db->group_by('content_taxonomy.content_id');
            $this->db->order_by('qm_content_v.created_at','desc');
            if (isset($offset) && isset($limit)) 
            {
                $this->db->limit($offset, $limit);
            }
            if (empty($offset) && isset($limit)) 
            {
                $this->db->limit($limit);
            }
            return $result= $this->db->get_where('content_taxonomy')->result();  
            
        }
        else
        {

            $this->db->select('qm_content_v.*,images.upload_path,content_types.content_type_slug');
            $this->db->join('content_types', 'qm_content_v.content_type_key = content_types.content_type_key','left');
            $this->db->where('qm_content_v.content_type_key',$content_type_key);
            $this->db->join('images','qm_content_v.featured_img = images.id','left');
            $this->db->where('content_types.site_id',$_SESSION['site_id']);
            $this->db->where('qm_content_v.created_at <=',date('Y-m-d H:i:s'));
            $this->db->where('qm_content_v.status','1');
            $this->db->group_start();
            $this->db->like('qm_content_v.tagged_lang',$selected_lang);
            $this->db->or_where('qm_content_v.tagged_lang',NULL);
            $this->db->group_end(); //close bracket
            $this->db->group_start();
            $this->db->where('qm_content_v.site_id',$_SESSION['site_id']);
            $this->db->or_where('qm_content_v.site_id','0');
            $this->db->group_end(); //close bracket
            $this->db->order_by('qm_content_v.created_at','desc');
            if (isset($offset) && isset($limit)) 
            {
                $this->db->limit($offset, $limit);
            }
            if (empty($offset) && isset($limit)) 
            {
                $this->db->limit($limit);
            }
            return $result= $this->db->get_where('qm_content_v')->result();  
        }
        
    }


    /**
     * This function get Column Check Support Language Value record.
     *
     * 
     * @author Pawan Patidar
     * @return data of Column Check Support Language
    */

    function checkSupportLanguage($parameter_1)
    { 
    
        $language_data= $this->db->like('language_code', $parameter_1, 'after')->get_where('site_languages')->row(); 
        return $language_data;
    }

     /**
     * This function get Column Check Site Support Language Value record.
     *
     * 
     * @author Pawan Patidar
     * @return data of Column Check Site Support Language
    */

    function checkSiteSupportLanguage($parameter_1)
    {
        $language_data= $this->db->like('language_code', $parameter_1, 'after')->where('site_id',$_SESSION['site_id'])->get_where('site_languages')->row(); 
        return $language_data;
    }
    
    /**
     * This function get Column Check Site Support Language Code Value record.
     *
     * 
     * @author Pawan Patidar
     * @return data of Column Check Site Support Language Code
    */

    function checkSiteSupportLanguageCode($parameter_1)
    {
    
        if (!empty($parameter_1)) 
        {
            $language_data= $this->db->like('language_code', $parameter_1, 'after')->where('site_id',$_SESSION['site_id'])->get_where('site_languages')->row(); 
        }
        return (!empty($language_data) ? $language_data : '' );
    }
    

    /**
     * This function get Column Component Value record.
     *
     * 
     * @author Pawan Patidar
     * @return data of Column Component
    */

    function getComponentValueColumn()
    { 
        if (!empty($this->uri->segment(1))) 
        {
            $language_data= $this->db->like('language_code', $this->uri->segment(1), 'after')->get_where('site_languages')->row();
        }
        return 'comp_meta_value_'.(!empty($language_data->language_code) ? $language_data->language_code : 'inter');
    }



    /**
     * This function get Selected lang code Content Value record.
     *
     * 
     * @author Pawan Patidar
     * @return data of Column Content Value
    */

    function getContentValueColumn()
    { 
        if (!empty($this->uri->segment(1))) 
        {
            $language_data= $this->db->like('language_code', $this->uri->segment(1), 'after')->get_where('site_languages')->row();
        }
        return (!empty($language_data->language_code) ? $language_data->language_code : 'inter');
    }



    /**
     * This function get Site Details Value record.
     *
     * 
     * @author Pawan Patidar
     * @return data of Site Details
    */

    function getSiteDetails()
    { 
        $site_data= $this->db->get_where('sites',array('id' => $_SESSION['site_id']))->row(); 
        return $site_data;
    }

    /**
     * This function get Default Column Component Value record.
     *
     * @author Pawan Patidar
     * @return data of Default Column Component
    */

    function getComponentValueDefaultColumn()
    { 

        if (!empty($this->uri->segment(1))) 
        {
            $language_data= $this->db->like('language_code', $this->uri->segment(1), 'after')->get_where('site_languages')->row();
        }
        return 'comp_meta_value_'.(!empty($language_data->language) ? $language_data->language : 'inter' );
    }


    /**
     * This function get Default Column Language Value record.
     *
     * @author Pawan Patidar
     * @return data of Default Column Language
    */

    function getDefaultLanguage()
    { 
        return 'inter';
    }

    function web_pagination_link($base_url,$total_rows,$per_page=10,$uri_segment=5)
    {
        $CI =& get_instance();
        $CI->load->database();
        $config["base_url"] = $base_url;
        $config["total_rows"] = $total_rows;
        $config["per_page"] = $per_page;
        $config["uri_segment"] = $uri_segment;
        $config['use_page_numbers'] = TRUE;
        $config['reuse_query_string'] = TRUE;
        $config['suffix'] = $this->config->item('url_suffix');
        $config["last_link"] = "Last";
        $config["first_link"] = "First";
        $config['next_link'] = 'Next';
        $config['prev_link'] = 'Prev';
        $config['full_tag_open'] = '<div class="pagging text-center"><nav><ul class="pagination">';
        $config['full_tag_close'] = '</ul></nav></div>';
        $config['num_tag_open'] = '<li class="page-item"><span class="page-link">';
        $config['num_tag_close'] = '</span></li>';
        $config['cur_tag_open'] = '<li class="page-item active"><span class="page-link">';
        $config['cur_tag_close'] = '<span class="sr-only"></span></span></li>';
        $config['next_tag_open'] = '<li class="page-item"><span class="page-link">';
        $config['next_tagl_close'] = '<span aria-hidden="true">&raquo;</span></span></li>';
        $config['prev_tag_open'] = '<li class="page-item"><span class="page-link">';
        $config['prev_tagl_close'] = '</span></li>';
        $config['first_tag_open'] = '<li class="page-item"><span class="page-link">';
        $config['first_tagl_close'] = '</span></li>';
        $config['last_tag_open'] = '<li class="page-item"><span class="page-link">';
        $config['last_tagl_close'] = '</span></li>';
        $CI->pagination->initialize($config);
        $page = ((int) $CI->uri->segment($uri_segment) > 0) ? ((((int) $CI->uri->segment($uri_segment)) - 1) * $per_page) : 0;
        $pagination['links'] = $CI->pagination->create_links();
        $pagination['page'] =$page;
        $pagination['per_page'] = $per_page;
        return $pagination;
    }


    /**
     * This function get gallery images list record.
     *
     * @param integer $site_id site_id contain id of language which will be get record.
     * 
     * @author Pawan Patidar
     * @return data of site gallery images
    */

    function getSiteGalleryImages($gallery_id)
    { 
        $this->db->select('*');
        $this->db->join('images', 'gallery_images.image_id = images.id','left');
        $this->db->where('gallery_images.gallery_id',$gallery_id);
        $this->db->group_by('images.id');
        return $result= $this->db->get_where('gallery_images')->result();;  
    }


    /**
	* This function will add error monitor data.
	*
	*
	* @author Pawan Patidar
	* @return Insert ID of Error Monitor pe record.
	*/

	public function addErrorMonitorData($error_monitor_data)
	{
		$this->db->insert('error_monitor', $error_monitor_data);
		return $this->db->insert_id();
	}

     /**
     * This function get Language record.
     *
     * @param integer $site_id  site_id contain site_id of Language which will be get
     * 
     * @author Pawan Patidar
     * @return data of Language record
    */

    function getActiveLanguage($site_id)
    {   
       return $this->db->get_where('site_languages',array('site_id' => $site_id))->result();  
    }


            /**
     * This function get admin favicon record.
     *
     * @param integer $site_id site_id  id of site wise setting which will be get record.
     * 
     * @author Pawan Patidar
     * @return data of Admin Favicon Settng
    */

    function getAdminLogo($site_id='')
    {   
        $site_details = $this->getSiteAdminSetting($site_id);
        
                            $this->db->select('*');
                            $this->db->where('site_id',$site_details->id);
                            if (!empty($site_details->m_sub_domain)) 
                            {
                            $this->db->where('m_sub_domain',(!empty($site_details->m_sub_domain) ? $site_details->m_sub_domain : NULL));
                            }
                            $this->db->where('setting_key','COMPANY_LOGO');
                            $this->db->where('setting_value !=','');
        $setting_logo = $this->db->get('settings')->row();

        if (empty($setting_logo->setting_value)) 
        {
            $site_details = $this->getSiteAdminSetting();

                            $this->db->select('*');
                            $this->db->where('site_id',$site_details->id);
                            if (!empty($site_details->m_sub_domain)) 
                            {
                            $this->db->where('m_sub_domain',(!empty($site_details->m_sub_domain) ? $site_details->m_sub_domain : NULL));
                            }
                            $this->db->where('setting_value !=','');
                            $this->db->where('setting_key','COMPANY_LOGO');
            $setting_logo = $this->db->get('settings')->row();

        }
        if(!empty($setting_logo->setting_value))
            return $setting_logo->setting_value;
        else
            return '';
    }


     /**
     * This function get Content Types record
     * 
     * @author Pawan Patidar
     * @return data of Content Types record
    */

    function getContentTypes($site_id)
    {
        $this->db->select('content_types.*');
        if (isset($site_id) && !empty($site_id))
        {
            $this->db->group_start();
            $this->db->where('content_types.site_id', $site_id);
            $this->db->or_where('content_types.site_id','0');
            $this->db->group_end(); //close bracket
        }
        $this->db->where('content_types.content_type_status','1');
        $this->db->where('content_types.content_type_key !=', 'HEADER');
        $this->db->where('content_types.content_type_key !=', 'FOOTER');
        $this->db->order_by('content_types.content_type_order','asc');
        return $result= $this->db->get_where('content_types')->result();  
    }


}
