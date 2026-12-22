<?php

if (!defined('BASEPATH'))

    exit('No direct script access allowed');

class Content_model extends CI_Model

{
    function __construct()
    {
        parent::__construct();

    }


    function add_data($table,$data)
    {
         $this->db->insert($table, $data);
         return $this->db->insert_id();
    }

    function update_data($table,$id,$data)
    {
       return $this->db->update($table, $data, "id = {$id}");
    }


    /**
     * This function get Page List record.
     *
     * @param integer $default_site  default_site contain default_site of Page List which will be get.
     * @param array   $search_value  search_value contain search_value of Page which will be fillter Page.
     * @param integer $offset offset contain offset of Page which will be get Page starting id.
     * @param integer $limit limit contain limit of Page which will be get Page one page limit.
     * 
     * @author Pawan Patidar
     * @return data of Page List record
    */

    function getContentList($default_site,$search_value,$offset = null, $limit = null)
    {
        $this->db->select('qm_content_v.*,content_types.content_type_slug');
        $this->db->join('content_types','qm_content_v.content_type_key = content_types.content_type_key','left');
        if (!empty($default_site['taxonomy_key']) && !empty($default_site['taxonomy_list_id'])) {
            $this->db->join('content_taxonomy','qm_content_v.id = content_taxonomy.content_id','inner');
            $this->db->where('content_taxonomy.taxonomy_key', $default_site['taxonomy_key']);
            $this->db->where('content_taxonomy.taxonomy_list_id', $default_site['taxonomy_list_id']);
        }

        if (isset($search_value) && !empty($search_value))
        {
            $this->db->group_start();
            $this->db->like('qm_content_v.title', $search_value);
            $this->db->group_end(); //close bracket
        }
        $this->db->where('qm_content_v.site_id', $default_site['site_id']);
        if (!empty($default_site['content_type_key'])) {
            $this->db->where('qm_content_v.content_type_key', $default_site['content_type_key']);
        }
        if (!empty($default_site['m_sub_domain'])) 
        {
        $this->db->where('qm_content_v.m_sub_domain', $default_site['m_sub_domain']);
        }
        if (isset($default_site['status']) && $default_site['status'] !== '' && $default_site['status'] !== NULL)
        {
            $this->db->where('qm_content_v.status', $default_site['status']);
        }
        $this->db->group_by('qm_content_v.id');
        $this->db->order_by('qm_content_v.created_at','desc');
        if ($offset !== null || $limit !== null)
        {
            $this->db->limit($offset, $limit);
        }
        return $this->db->get('qm_content_v');
    }


        /**
     * This function get Page List record.
     *
     * @param integer $default_site  default_site contain default_site of Page List which will be get.
     * @param array   $search_value  search_value contain search_value of Page which will be fillter Page.
     * @param integer $offset offset contain offset of Page which will be get Page starting id.
     * @param integer $limit limit contain limit of Page which will be get Page one page limit.
     * 
     * @author Pawan Patidar
     * @return data of Page List record
    */

    function getMenuContentList($default_site,$search_value,$offset = null, $limit = null)
    {
        $this->db->select('qm_content_v.*,content_types.content_type_slug');
        $this->db->join('content_types','qm_content_v.content_type_key = content_types.content_type_key','left');
        if (!empty($default_site['taxonomy_key']) && !empty($default_site['taxonomy_list_id'])) {
            $this->db->join('content_taxonomy','content.id = content_taxonomy.content_id','inner');
            $this->db->where('content_taxonomy.taxonomy_key', $default_site['taxonomy_key']);
            $this->db->where('content_taxonomy.taxonomy_list_id', $default_site['taxonomy_list_id']);
        }

        if (isset($search_value) && !empty($search_value))
        {
            $this->db->group_start();
            $this->db->like('qm_content_v.title', $search_value);
            $this->db->group_end(); //close bracket
        }
        $this->db->where('qm_content_v.site_id', $default_site['site_id']);
        if (!empty($default_site['content_type_key'])) {
            $this->db->where('qm_content_v.content_type_key', $default_site['content_type_key']);
        }
        if (!empty($default_site['m_sub_domain']))
        {
            $this->db->where('qm_content_v.m_sub_domain', $default_site['m_sub_domain']);
        }
        $this->db->where('qm_content_v.status',1);
        $this->db->group_by('qm_content_v.id');
        if ( ! empty($default_site['content_type_key']) && strtoupper((string) $default_site['content_type_key']) === 'PAGES')
        {
            $this->db->order_by('qm_content_v.content_order','asc');
            $this->db->order_by('qm_content_v.title','asc');
        }
        else
        {
            $this->db->order_by('qm_content_v.created_at','desc');
        }
        if ($limit !== null)
        {
            $this->db->limit($limit, $offset);
        }
        return $this->db->get('qm_content_v');
    }


    /**
     * This function get data List and single record.
     *
     * @param string $table  table contain table of List which will be get.
     * @param string $Type  Type contain Type 
     * @param array   $option  option contain option of option which will be fillter Page.
     * 
     * @author Pawan Patidar
     * @return data of List record
    */

    function get_data($table,$Type='L',$option = array())
    {
        $result= $this->db->get_where($table,$option)->result();  

        if($Type == 'L')
       {
           return $result;
       }
       else
       {
           if(!empty($result))
           return $result[0];
           else
           return $result;
       }     
    }



    /**
     * This function get QM Form record
     * 
     * @author Pawan Patidar
     * @return data of QM Form record
    */

    function getQMForms()
    {
        $table = 'qm_forms';
        $this->db->select($table.'.*');
        $this->db->order_by($table.'.created_at');
        return $result= $this->db->get_where($table)->result();  
    }


    /**
     * This function get Gallery record
     * 
     * @author Pawan Patidar
     * @return data of Gallery record
    */

    function getGallery($site_id)
    {
        return $result= $this->db->order_by('gallery.created_at')->get_where('gallery',array('site_id' => $site_id))->result();  
    }


    /**
     * This function get Component record
     * 
     * @author Pawan Patidar
     * @return data of Component record
    */
    
    function contentComponentList($id,$default_site,$content_row_id='0')
    {
        $this->db->select('content_components.*, color_schemes.scheme_name,color_schemes.background_color,color_schemes.background_gradient_color,color_schemes.text_color,color_schemes.solid_button_background_color,color_schemes.solid_button_label_color,color_schemes.outline_button_color,color_schemes.shadow_color');
        $this->db->join('color_schemes','content_components.color_scheme_id = color_schemes.id','left');
        $this->db->where('content_components.content_row_id', $content_row_id);
        $this->db->where('content_components.content_id', $id);
        $this->db->where('content_components.site_id', $default_site->id);
        if (!empty($default_site->m_sub_domain)) 
        {
            $this->db->where('content_components.m_sub_domain',$default_site->m_sub_domain);
        }
        else
        {
            $this->db->group_start();
            $this->db->where('content_components.m_sub_domain',NULL);
            $this->db->or_where('content_components.m_sub_domain','');
            $this->db->group_end();
        }
        $this->db->order_by('content_components.component_order','asc');
        return $result= $this->db->get('content_components')->result(); 
    }
    


    /**
     * This function get All Component record
     * 
     * @author Pawan Patidar
     * @return data of All Component record
    */
    
    function contentAllComponentList($content_condition)
    {

        $this->db->select('content_components.component_key,color_schemes.color_scheme_no');
        $this->db->join('color_schemes','content_components.color_scheme_id = color_schemes.id','left');
        $this->db->group_start();
        if (!empty($content_condition['content_id'])) 
        {
            $this->db->where('content_components.content_id',$content_condition['content_id']);
        }
        if (!empty($content_condition['header_id'])) 
        {
            $this->db->or_where('content_components.content_id',$content_condition['header_id']);
        }
        if (!empty($content_condition['footer_id'])) 
        {
            $this->db->or_where('content_components.content_id',$content_condition['footer_id']);
        }
        if (!empty($content_condition['right_sidebar_id'])) 
        {
            $this->db->or_where('content_components.content_id',$content_condition['right_sidebar_id']);
        }
        if (!empty($content_condition['left_sidebar_id'])) 
        {
            $this->db->or_where('content_components.content_id',$content_condition['left_sidebar_id']);
        }
        $this->db->group_end();
        $this->db->order_by('content_components.component_order','asc');
        $this->db->group_by('color_schemes.color_scheme_no');
        return $result= $this->db->get('content_components')->result(); 
    }
    


    /**
     * This function get Component Meta record
     * 
     * @author Pawan Patidar
     * @return data of Component Meta record
    */

    function contentComponentMeta($content_component_id)
    {
        return $result= $this->db->order_by('field_order','asc')->get_where('qm_content_component_meta_v',array('content_component_id'=>$content_component_id,'level'=>'1'))->result();  
    }

    
    /**
     * This function get Component Meta record
     * 
     * @author Pawan Patidar
     * @return data of Component Meta record
    */

    function contentAllComponentMeta($content_component_id)
    {
        return $result= $this->db->get_where('content_component_meta',array('content_component_id'=>$content_component_id))->result();  
    }

    /**
     * This function get Row Component record
     * 
     * @author Pawan Patidar
     * @return data of Row Component record
    */

    function getRowContentComponent($content_row_id)
    {
        return $result= $this->db->select('content_components.id')->get_where('content_components',array('content_row_id'=>$content_row_id))->result();  
    }


    /**
     * This function get Component record
     * 
     * @author Pawan Patidar
     * @return data of Component record
    */

    function getContentComponent($content_component_id)
    {
        return $result= $this->db->get_where('content_components',array('id'=>$content_component_id))->row();  
    }

    /**
     * This function get Child Component Meta record
     * 
     * @author Pawan Patidar
     * @return data of Child Component Meta record
    */

    function getChildContentComponent($content_component=array())
    {
      
        return $result= $this->db->order_by('qm_content_component_meta_v.field_order','asc')->get_where('qm_content_component_meta_v',array('content_component_id'=>$content_component['content_component_id'],'parent_key'=>$content_component['parent_key'],'level'=>$content_component['level']))->result();  
    }

    	
	/**
	* This function will add new form.
	*
	* @param varchar $table_name
	* @param array $form_data  form_data contain record of Qm form.
	*
	* @author Pawan Patidar
	* @return Insert ID of Qm form record.
	*/

	public function addComponentForm($table_name,$form_data)
	{
		$this->db->insert($table_name, $form_data);
		return $this->db->insert_id();
	}

    /**
     * This function get Component Meta record
     * 
     * @author Pawan Patidar
     * @return data of Component Meta record
    */

    function getContentComponentMeta($content_component_meta_id)
    {
        return $result= $this->db->get_where('content_component_meta',array('id'=>$content_component_meta_id))->row();  
    }

    /**
     * This function get Parent Component Meta record
     * 
     * @author Pawan Patidar
     * @return data of Parent Component Meta record
    */

    function getParentContentComponentMeta($parent_key)
    {
        return $result= $this->db->get_where('content_component_meta',array('component_setup_key'=>$parent_key))->row();  
    }


    /**
     * This function get Single Image record
     * 
     * @author Pawan Patidar
     * @return data of Image record
    */

    function getImageByID($image_id)
    {
        return $result= $this->db->get_where('images',array('id'=>$image_id))->row();  
    }

    /**
     * This function get Single video record
     * 
     * @author Pawan Patidar
     * @return data of video record
    */

    function getVideoByID($video_id)
    {
        return $result= $this->db->get_where('videos',array('id'=>$video_id))->row();  
    }

    /**
     * This function get Single Doc record
     * 
     * @author Pawan Patidar
     * @return data of Doc record
    */

    function getDocByID($doc_id)
    {
        return $result= $this->db->get_where('docs',array('id'=>$doc_id))->row();  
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
     * This function reset Content Component Setup by Component.
     *
     * @param integer $component_id component id of component which will be get record.
     * 
     * @author Pawan Patidar
     * @return data of Reset Content Component Setup
    */

    function resetContentComponentSetupdata($component_id,$selected_language)
    {
        $component_setup_value = 'comp_meta_value_'.$selected_language;
       return $this->db->update('content_component_meta',array($component_setup_value=>''), "content_component_id = {$component_id}");
    }

    /**
     * This function reset Content Component  by Component.
     *
     * @param integer $component_id component id of component which will be get record.
     * 
     * @author Pawan Patidar
     * @return data of Reset Content Component
    */

    function resetContentComponentdata($component_id,$selected_language)
    {
        $component_setup_value = 'comp_meta_value_'.$selected_language;
       return $this->db->update('content_component_meta',array($component_setup_value=>''), "id = {$component_id}");
    }


    /**
     * This function reset active Home page setting by site.
     *
     * @param integer $site_id site_id id of Home Page Setting which will be get record.
     * 
     * @author Pawan Patidar
     * @return data of reset Home Page Setting
    */

    function resetActiveHomePageSettingdata($site_id)
    {
       return $this->db->update('content',array('homepage'=>'0'), "site_id = {$site_id}");
    }


    /**
	* This function will check page slug exists or not.
	*
	* @param array $slug_data page slug contain record of slug_data.
	*
	* @author Pawan Patidar
	* @return boot 0 = page slug does not exists, 1 = page slug
	*/

	public function checkContentSlugExist($slug_data,$content_id='')
	{   
        if (!empty($content_id)) {
            $records_count =  $this->db->where(array('slug' => $slug_data['slug'],'id !=' => $content_id))
				->get('content')
				->num_rows();

        }
        else
        {  
            $records_count =  $this->db->where(array('slug' => $slug_data['slug']))
            ->get('content')
            ->num_rows();


        }
		
        if(!empty($records_count))
			return 1;
		else
			return 0;
		
	}


        /**
	* This function will check Taxonomy List slug exists or not.
	*
	* @param array $slug_data Taxonomy List slug contain record of slug_data.
	*
	* @author Pawan Patidar
	* @return boot 0 = Taxonomy List slug does not exists, 1 = Taxonomy List slug
	*/

	public function checkTaxonomyListSlugExist($slug_data,$content_id='')
	{   
        if (!empty($content_id)) {
            $records_count =  $this->db->where(array('taxonomy_content_slug' => $slug_data['slug'],'id !=' => $content_id))
				->get('taxonomy_list')
				->num_rows();

        }
        else
        {  
            $records_count =  $this->db->where(array('taxonomy_content_slug' => $slug_data['slug']))
            ->get('taxonomy_list')
            ->num_rows();


        }
		
        if(!empty($records_count))
			return 1;
		else
			return 0;
		
	}


	/**
	* This function will add new Content.
	*
	* @param array $content_data content_data contain record of Content.
	*
	* @author Pawan Patidar
	* @return Insert ID of Content record.
	*/

	public function addContent($content_data)
	{
		$this->db->insert('content', $content_data);
		return $this->db->insert_id();
	}

    /**
     * This function get Single Content record.
     *
     * @param integer $content_id contain id of content which will be get record.
     * 
     * @author Pawan Patidar
     * @return data of Single Content
    */

    function getContentdata($content_id)
    { 
        $this->db->select('qm_content_v.*, content_types.content_type_slug,content_types.content_format,content_types.allow_lang_tagging,images.upload_path,images.img_source');
        $this->db->join('content_types','qm_content_v.content_type_key = content_types.content_type_key','left');
        $this->db->join('images','qm_content_v.featured_img = images.id','left');
        $this->db->where('qm_content_v.id', $content_id);
        return $result= $this->db->get('qm_content_v')->row(); 
    }



    /**
     * This function get Single Content record.
     *
     * @param integer $content_id contain id of content which will be get record.
     * 
     * @author Pawan Patidar
     * @return data of Single Content
    */

    function getContentArraydata($content_id)
    { 
        $this->db->select('qm_content_v.*');
        $this->db->where('qm_content_v.id', $content_id);
        return $result= $this->db->get('qm_content_v')->row_array(); 
    }


    /**
	* This function will update Content Data.
	*
	* @param array $content_data  Content Data contain record of Content.
    * @param int $id  id update record of Content Data.
	*
	* @author Pawan Patidar
	* @return Insert ID of Content Data record.
	*/

	public function updateContentdata($content_data,$id)
	{
		
		return $this->db->update('content', $content_data, "id = {$id}");
	}

        /**
     * This function delete Content Row record.
     *
     * @param integer $row_id row_id contain Row of Content Row which will be delete.
     * 
     * @author Pawan Patidar
     * @return true and false of delete Content Row
    */

    function deleteContentRow($row_id)
    {   
        return $this->db->where('id',$row_id)->delete('content_rows');
    }

    /**
     * This function delete Content Component Row record.
     *
     * @param integer $row_id row_id contain Row of Content Component Row which will be delete.
     * 
     * @author Pawan Patidar
     * @return true and false of delete Content Component Row
    */

    function deleteContentComponentRow($row_id)
    {   
        return $this->db->where('content_row_id',$row_id)->delete('content_components');
    }


     /**
     * This function delete Content Component  record.
     *
     * @param integer $component_id component_id contain Content Component code of Content Component which will be delete.
     * 
     * @author Pawan Patidar
     * @return true and false of delete Content Component
    */

    function deleteContentComponent($component_id)
    {   
        return $this->db->where('id',$component_id)->delete('content_components');
    }


    /**
     * This function delete Content Component Meta record.
     *
     * @param integer $component_id component_id contain Content Component Id code of Content Component Meta which will be delete.
     * 
     * @author Pawan Patidar
     * @return true and false of delete Content Component Meta
    */


	public function deleteContentComponentMeta($component_id)
	{
		
		return $this->db->where('content_component_id',$component_id)->delete('content_component_meta');
	}


    /**
     * This function get Single Content Type record.
     *
     * @param integer $content_type_key content_type_key contain key of content type which will be get record.
     * 
     * @author Pawan Patidar
     * @return data of Content Type
    */

    function getContentTypedata($content_type_key,$site_id)
    { 
        return $result= $this->db->get_where('content_types',array('content_type_key'=>$content_type_key,'site_id'=>$site_id))->row(); 
    }

    /**
     * This function get content types List record.
     *
     * @param integer $default_site  default_site contain default_site of Content types List which will be get.
     * @param array   $search_value  search_value contain search_value of Content types which will be fillter Content Types.
     * @param integer $offset offset contain offset of Content types which will be get Content Types starting id.
     * @param integer $limit limit contain limit of Content types which will be get Content Types one page limit.
     * 
     * @author Pawan Patidar
     * @return data of Content types List record
    */

    function getContentTypeList($default_site,$search_value)
    {

        $this->db->select('content_types.*');
        $this->db->group_start();
        $this->db->where('content_types.content_type_key !=', 'LEFT_SIDEBAR');
        $this->db->where('content_types.content_type_key !=','HEADER');
        $this->db->where('content_types.content_type_key !=','FOOTER');
        $this->db->where('content_types.content_type_key !=','RIGHT_SIDEBAR');
        $this->db->where('content_types.content_type_key !=','PRODUCTS');
        $this->db->group_end(); //close bracket
        if (isset($search_value) && !empty($search_value))
        {
            $this->db->group_start();
            $this->db->like('content_types.content_type', $search_value);
            $this->db->group_end(); //close bracket
        }
        if (isset($default_site['site_id']) && !empty($default_site['site_id']))
        {
            $this->db->group_start();
            $this->db->where('content_types.site_id', $default_site['site_id']);
            $this->db->or_where('content_types.site_id','0');
            $this->db->group_end(); //close bracket
        }
        return $result= $this->db->get_where('content_types');  


    }


    /**
	* This function will add new Content Type.
	*
	* @param array $content_data content_data contain record of Content Type.
	*
	* @author Pawan Patidar
	* @return Insert ID of Content Type record.
	*/

	public function addContentType($content_type_data)
	{
		$this->db->insert('content_types', $content_type_data);
		return $this->db->insert_id();
	}



    /**
	* This function will check Content Type Key exists or not.
	*
	* @param array $content_type_data Content Key contain record of content_type_data.
	*
	* @author Pawan Patidar
	* @return boot 0 = page slug does not exists, 1 = page slug
	*/

	public function checkContentTypeKeyExist($content_type_data,$site_id,$id='')
	{   
        if (!empty($id)) {
            $records_count =  $this->db->where(array('content_type_key' => $content_type_data['content_type_key'],'site_id' => $site_id,'id !=' => $id))
				->get('content_types')
				->num_rows();

        }
        else
        {  
            $records_count =  $this->db->where(array('content_type_key' => $content_type_data['content_type_key'],'site_id' => $site_id))
            ->get('content_types')
            ->num_rows();


        }
		
        if(!empty($records_count))
			return 1;
		else
			return 0;
		
	}



    /**
	* This function will check Content Type slug exists or not.
	*
	* @param array $slug_data Content Type slug contain record of slug_data.
	*
	* @author Pawan Patidar
	* @return boot 0 = Content Type slug does not exists, 1 = Content Type slug
	*/

	public function checkContentTypeSlugExist($slug_data,$site_id,$id='')
	{   
        if (!empty($id)) {
            $records_count =  $this->db->where(array('content_type_slug' => $slug_data['content_type_slug'],'site_id' => $site_id,'id !=' => $id))
				->get('content_types')
				->num_rows();

        }
        else
        {  
            $records_count =  $this->db->where(array('content_type_slug' => $slug_data['content_type_slug'],'site_id' => $site_id))
            ->get('content_types')
            ->num_rows();


        }
		
        if(!empty($records_count))
			return 1;
		else
			return 0;
		
	}


    /**
     * This function get Taxonomy record.
     *
     * @param integer $content_type_key content_type_key contain key of content type which will be get record.
     * 
     * @author Pawan Patidar
     * @return data of Taxonomy
    */

    function taxonomyList($content_type_key)
    { 
        $content_type_key = strtoupper((string) $content_type_key);
        if (function_exists('mgv_ensure_all_content_type_taxonomies'))
        {
            mgv_ensure_all_content_type_taxonomies();
        }
        if (function_exists('mgv_content_type_has_taxonomies') && ! mgv_content_type_has_taxonomies($content_type_key))
        {
            return array();
        }

        $this->db->where('content_type_key', $content_type_key);
        $this->db->where_in('taxonomy_key', array('CATEGORY', 'TAG'));
        $this->db->order_by("FIELD(taxonomy_key, 'CATEGORY', 'TAG')", 'ASC', FALSE);
        return $this->db->get('taxonomy')->result();
    }


    /**
     * This function get Taxonomy List record.
     *
     * @param var $content_type_key content_type_key contain key of content type which will be get record.
     * @param var $taxonomy_key taxonomy_key contain key of taxonomy which will be get record.
     * 
     * @author Pawan Patidar
     * @return data of Taxonomy List
    */

    function getTaxonomyList($content_type_key,$taxonomy_key)
    { 
        return $result= $this->db->get_where('taxonomy_list',array('content_type_key'=>$content_type_key,'taxonomy_key'=>$taxonomy_key,'taxonomy_status'=>'1'))->result(); 
    }


    /**
     * This function get single Taxonomy record.
     *
     * @param var $taxonomy_list_id taxonomy_list_id contain key of content type which will be get record.
     * 
     * @author Pawan Patidar
     * @return data of get single Taxonomy
    */

    function getSingleTaxonomy($taxonomy_list_id)
    { 
        return $result= $this->db->get_where('taxonomy_list',array('id'=>$taxonomy_list_id))->row(); 
    }

     /**
     * This function get Taxonomy List record.
     *
     * @param var $content_type_key  content_type_key contain content_type_key of Content type Key List which will be get.
     * @param var   $taxonomy_key  taxonomy_key contain taxonomy_key of taxonomy key which will be fillter taxonomy key.
     * @param array   $search_value  search_value contain search_value of Content types which will be fillter Content Types.
     * @param integer $offset offset contain offset of Content types which will be get Content Types starting id.
     * @param integer $limit limit contain limit of Content types which will be get Content Types one page limit.
     * 
     * @author Pawan Patidar
     * @return data of Taxonomy List record
    */

    function getTaxonomyContentList($content_type_key,$taxonomy_key,$search_value,$offset = null, $limit = null)
    {
        $this->db->select('taxonomy_list.*,qm_content_v.content_type_key as content_type_key_content');
        $this->db->join('qm_content_v','qm_content_v.slug = taxonomy_list.content_slug','left');
        if (isset($search_value) && !empty($search_value))
        {
            $this->db->group_start();
            $this->db->like('taxonomy_list.taxonomy_content_slug', $search_value);
            $this->db->group_end(); //close bracket
        }
    
        $this->db->where('taxonomy_list.taxonomy_key', $taxonomy_key);
        $this->db->where('taxonomy_list.content_type_key', $content_type_key);
        $this->db->limit($offset, $limit);
        $this->db->order_by('taxonomy_list.id','desc');
        return $this->db->get('taxonomy_list');


    }
    
    /**
	* This function will add new Taxonomy list.
	*
	* @param array $taxonomy_list_data taxonomy_list_data contain record of Taxonomy List.
	*
	* @author Pawan Patidar
	* @return Insert ID of Taxonomy list record.
	*/

	public function addTaxonomyList($taxonomy_list_data)
	{
		$this->db->insert('taxonomy_list', $taxonomy_list_data);
		return $this->db->insert_id();
	}


    /**
	* This function will Update Taxonomy list.
	*
	* @param array $taxonomy_list_data taxonomy_list_data contain record of Update Taxonomy List.
	*
	* @author Pawan Patidar
	* @return Update ID of Update Taxonomy list record.
	*/

	public function updateTaxonomyList($taxonomy_list_data,$taxonomy_list_id)
	{
        return $this->db->where('id',$taxonomy_list_id)->update('taxonomy_list',$taxonomy_list_data);
	}

    /**
	* This function will check Taxonomy Content slug exists or not.
	*
	* @param array $slug_data Taxonomy Content slug contain record of slug_data.
	*
	* @author Pawan Patidar
	* @return boot 0 = Taxonomy content slug does not exists, 1 = Taxonomy content slug
	*/

	public function checkTaxonomyContentSlugExist($slug_data,$content_id='')
	{   

            $records_count =  $this->db->where(array('taxonomy_content_slug' => $slug_data['taxonomy_content_slug'],'id !=' => $content_id))
				->get('taxonomy_list')
				->num_rows();

     
		
        if(!empty($records_count))
			return 1;
		else
			return 0;
		
	}




    /**
	* This function will add new Content Taxonomy list.
	*
	* @param array $content_taxonomy_data content_taxonomy_data contain record of content Taxonomy List.
	*
	* @author Pawan Patidar
	* @return Insert ID of content Taxonomy list record.
	*/

	public function addContentTaxonomyList($content_taxonomy_data)
	{
		$this->db->insert('content_taxonomy', $content_taxonomy_data);
		return $this->db->insert_id();
	}

    /**
     * This function get content taxonomy List record.
     *
     * @param var $content_id content_id contain id of content id which will be get record.
     * 
     * @author Pawan Patidar
     * @return data of content taxonomy List
    */

    function getContentTaxonomyList($content_id)
    { 
        return $result= $this->db->get_where('content_taxonomy',array('content_id'=>$content_id))->result(); 
    }


    /**
     * This function get content taxonomy List record.
     *
     * @param var $content_id content_id contain id of content id which will be get record.
     * 
     * @author Pawan Patidar
     * @return data of content taxonomy List
    */

    function getContentTaxonomySingle($content_id,$taxonomy_list_id)
    { 
        return $result= $this->db->get_where('content_taxonomy',array('content_id'=>$content_id,'taxonomy_list_id'=>$taxonomy_list_id))->row(); 
    }


    /**
     * This function get single taxonomy  record.
     *
     * @param var $taxonomy_key taxonomy_key taxonomy_key  of taxonomy_key  which will be get record.
     * 
     * @author Pawan Patidar
     * @return data of  taxonomy data
    */

    function getTaxonomydata($taxonomy_key, $content_type_key = '')
    { 
        $this->db->where('taxonomy_key', strtoupper((string) $taxonomy_key));
        if ($content_type_key !== '')
        {
            $this->db->where('content_type_key', strtoupper((string) $content_type_key));
        }
        return $this->db->get('taxonomy')->row();
    }




     /**
     * This function delete Content Taxonomy record.
     *
     * @param integer $content_id content_id contain Content id of Content which will be delete.
     * 
     * @author Pawan Patidar
     * @return true and false of delete Content Taxonomy
    */

    function deleteContentTaxonomy($content_id)
    {   
        return $this->db->where('content_id',$content_id)->delete('content_taxonomy');
    }

    /**
     * This function delete Content Taxonomy record.
     *
     * @param integer $content_id content_id contain Content id of Content which will be delete.
     * 
     * @author Pawan Patidar
     * @return true and false of delete Content Taxonomy
    */

    function deleteContentTaxonomyList($taxonomy_list_id)
    {   
        return $this->db->where('taxonomy_list_id',$taxonomy_list_id)->delete('content_taxonomy');
    }


    /**
     * This function reset active Home page setting by site.
     *
     * @param integer $site_id site_id id of Home Page Setting which will be get record.
     * 
     * @author Pawan Patidar
     * @return data of reset Home Page Setting
    */

    function getDefaultColorSchemedata($site_id)
    {
       return $this->db->where('site_id',$site_id)->where('default_color_scheme','1')->get('color_schemes')->row();
    }

    
    /**
     * This function get color schema color schema setting by site.
     *
     * @param integer $site_id site_id id of schema color which will be get record.
     * 
     * @author Pawan Patidar
     * @return data of get schema color Setting
    */

    function getColorSchemaSite($site_id)
    {
       return $this->db->where('status','1')->where('site_id',$site_id)->get('color_schemes')->result();
    }

    /**
     * This function reset Default Color Scheme setting by site.
     *
     * @param integer $site_id site_id id of Default Color Scheme Setting which will be get record.
     * 
     * @author Pawan Patidar
     * @return data of reset Default Color Scheme Setting
    */

    function resetDefaultColorSchemeSettingdata($site_id)
    {
       return $this->db->update('color_schemes',array('default_color_scheme'=>'0'), "site_id = {$site_id}");
    }

    	/**
	* This function will update color scheme Data.
	*
	* @param int $id  id update record of color scheme Data.
	* @param array $color_scheme_data  color scheme Data contain record of color scheme Data.
	*
	* @author Pawan Patidar
	* @return Insert ID of color scheme Data record.
	*/

	public function updateContentComponentColorSchemes($id,$color_scheme_data)
	{
		return $this->db->update('content_components', $color_scheme_data, "id = {$id}");
	}


    /**
     * This function get Single Content Type record.
     *
     * @param integer $content_type_key content_type_key contain key of content type which will be get record.
     * 
     * @author Pawan Patidar
     * @return data of Content Type
    */

    function getContentWidthContentTypedata($site_id,$content_type_key)
    { 
        return $result= $this->db->get_where('content',array('content_type_key'=>$content_type_key,'site_id'=>$site_id,'status'=>1))->result(); 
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
        
    /**
     * This function get Content Types Menu Navigation record
     * 
     * @author Pawan Patidar
     * @return data of Content Types Menu Navigation record
    */

    function getContentTypesMenuNavigation($site_id)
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
        $this->db->where('content_types.allowed_in_navigation', '1');
        $this->db->order_by('content_types.content_type_order','asc');
        return $result= $this->db->get_where('content_types')->result();  
    }


        /**
     * This function get Sell Content Types record
     * 
     * @author Pawan Patidar
     * @return data of Sell Content Types record
    */

    function getSellContentTypes($site_id)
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
        $this->db->where('content_types.content_format','PRODUCT');
        return $result= $this->db->get_where('content_types')->result();  
    }

    /**
	* This function will update color scheme Data.
	*
	* @param int $id  id update record of color scheme Data.
	* @param array $color_scheme_data  color scheme Data contain record of color scheme Data.
	*
	* @author Pawan Patidar
	* @return Insert ID of color scheme Data record.
	*/

	public function updateContentComponentOrder($id,$component_order)
	{
		return $this->db->update('content_components', $component_order, "id = {$id}");
	}


    /**
	* This function will update color scheme Data.
	*
	* @param int $id  id update record of color scheme Data.
	* @param array $color_scheme_data  color scheme Data contain record of color scheme Data.
	*
	* @author Pawan Patidar
	* @return Insert ID of color scheme Data record.
	*/

	public function updateContentRowOrder($id,$row_order)
	{
		return $this->db->update('content_rows', $row_order, "id = {$id}");
	}

    
    /**
     * This function get Language record.
     *
     * @param integer $site_id  site_id contain site_id of Language which will be get.
     * @param array   $search_value  search_value contain search_value of Language which will be fillter Language.
     * @param integer $offset offset contain offset of Language which will be get Language starting id.
     * @param integer $limit limit contain limit of Language which will be get Language one page limit.
     * 
     * @author Pawan Patidar
     * @return data of Language record
    */

    function getLanguageListForContent($site_id)
    {   

       $this->db->select('*');
       $this->db->where('site_languages.site_id',$site_id);
       $this->db->group_by('site_languages.id');
       $result= $this->db->get_where('site_languages');  
       if (!empty($result->num_rows())) 
       {
            return $result;
       }
       else
       {
           $result= $this->db->get_where('site_languages');  
           return $result;
       }
    }

    
    /**
	* This function will add new Component Meta.
	*
	* @param array $content_data content_data contain record of Content Type.
	*
	* @author Pawan Patidar
	* @return Insert ID of Content Type record.
	*/

	public function addComponentMeta($component_meta)
	{
        unset($component_meta->id);
        $component_meta->lang_code = NULL;
		$this->db->insert('content_component_meta', $component_meta);
	}


    /**
	* This function will update Content Component Status Data.
	*
	* @param int $id  id update record of Content Component Status Data.
	* @param array $component_status  component_status Data contain record of component_status Data.
	*
	* @author Pawan Patidar
	* @return Insert ID of component status Data record.
	*/

	public function updateContentComponentStatus($id,$component_status)
	{
		return $this->db->update('content_components', $component_status, "id = {$id}");
	}


    /**
	* This function will update Content Component Status Data.
	*
	* @param int $id  id update record of Content Component Status Data.
	* @param array $component_status  component_status Data contain record of component_status Data.
	*
	* @author Pawan Patidar
	* @return Insert ID of component status Data record.
	*/

	public function updateContentRowStatus($id,$component_status)
	{
		return $this->db->update('content_rows', $component_status, "id = {$id}");
	}

    /**
	* This function will update Content Status Data.
	*
	* @param int $id  id update record of Content Status Data.
	* @param array $content_status  Content Status Data contain record of Data.
	*
	* @author Pawan Patidar
	* @return Insert ID of component status Data record.
	*/

	public function updateContentStatus($id,$content_status)
	{
		return $this->db->update('content', $content_status, "id = {$id}");
	}

    /**
	* This function will update Content Component Status Data.
	*
	* @param int $id  id update record of Content Component Status Data.
	* @param array $component_status  component_status Data contain record of component_status Data.
	*
	* @author Pawan Patidar
	* @return Insert ID of component status Data record.
	*/

	public function updateContentTypeStatus($id,$component_status)
	{
		return $this->db->update('content_types', $component_status, "id = {$id}");
	}


    /**
	* This function will check Content Type Key exists or not.
	*
	* @param array $content_type_data Content Key contain record of content_type_data.
	*
	* @author Pawan Patidar
	* @return boot 0 = page slug does not exists, 1 = page slug
	*/

	public function contentRowList($content_id,$site_details,$component_position='CONTENT')
	{   
        return $this->db->order_by('row_order','asc')->where(array('content_id' => $content_id,'site_id' => $site_details->id,'component_position' =>$component_position))
				->get('content_rows')
				->result();
	}


    /**
     * This function get Content Rows record.
     *
     * @param integer $content_row_id content row id of content which will be get record.
     * 
     * @author Pawan Patidar
     * @return data of content row
    */

    function getContentRowdata($content_row_id)
    { 
        return $result= $this->db->where('content_rows.id', $content_row_id)->get('content_rows')->row(); 
    }


    /**
	* This function will update color scheme Data.
	*
	* @param int $id  id update record of color scheme Data.
	* @param array $color_scheme_data  color scheme Data contain record of color scheme Data.
	*
	* @author Pawan Patidar
	* @return Insert ID of color scheme Data record.
	*/

	public function updateContentRow($id,$row_order)
	{
		return $this->db->update('content_rows', $row_order, "id = {$id}");
	}


    /**
     * This function get total content List record.
     *
     * @param var $content_type_key content_type_key contain id of content id which will be get record.
     * @param var $taxonomy_key taxonomy_key contain id of content id which will be get record.
     * 
     * @author Pawan Patidar
     * @return data of content total content List
    */

    function totalContentTaxonomy($content_type_key,$taxonomy_key,$taxonomy_list_id)
    { 
        return $result= $this->db->get_where('content_taxonomy',array('content_type_key'=>$content_type_key,'taxonomy_key'=>$taxonomy_key,'taxonomy_list_id'=>$taxonomy_list_id))->num_rows(); 
    }


    /**
     * This function get total comments List record.
     *
     * @param var $content_id content_id contain id of content id which will be get record.
     * 
     * @author Pawan Patidar
     * @return data of content total content List
    */

    function totalContentComments($content_id)
    { 
        return $result= $this->db->get_where('comments',array('content_id'=>$content_id))->num_rows(); 
    }

    /**
     * This function get content row structure List record.
     *
     * @param var $content_id content_id contain id of content id which will be get record.
     * 
     * @author Pawan Patidar
     * @return data of content total content List
    */

    function getRowStructure($no_of_columns)
    { 
        return $result= $this->db->get_where('content_row_structure',array('no_of_columns'=>$no_of_columns))->result(); 
    }
    

    /**
     * This function get Content Rows Structure record.
     *
     * @param integer $content_row_id content row Structure id of content which will be get record.
     * 
     * @author Pawan Patidar
     * @return data of content row Structure
    */

    function getContentRowStructuredata($content_row_structure_id)
    { 
        return $result= $this->db->where('content_row_structure.id', $content_row_structure_id)->get('content_row_structure')->row(); 
    }

    /**
     * This function get Single login user record.
     *
     * @author Pawan Patidar
     * @return data of User
    */

    function getActiveUserdata()
    { 
        return $result= $this->db->get_where('users',array('id'=>$_SESSION['id']))->row(); 
    }
    
    /**
	* This function will add Qm form Comment Data.
	*
	* @param array $form_data form_data contain record of Qm form Comment  Data.
	*
	* @author Pawan Patidar
	* @return Insert ID of Qm form form Data Comment record.
	*/

	public function addCommentFormData($form_data)
	{
		$this->db->insert('comments', $form_data);
		return $this->db->insert_id();
	}

    /**
	* This function will add web story Data.
	*
	* @param array $web_story_data web_story_data contain record of Qm form web story  Data.
	*
	* @author Pawan Patidar
	* @return Insert ID of Qm form form Data web story record.
	*/

	public function addWebStoryData($web_story_data)
	{
		$this->db->insert('web_story_slides', $web_story_data);
		return $this->db->insert_id();
	}

    /**
     * This function get Default Content record.
     *
     * @param integer $content_type_key content_type_key contain key of content type which will be get record.
     * 
     * @author Pawan Patidar
     * @return data of  Default Content
    */

    function getDefaultContentdata($site_id,$content_type_key)
    { 
        return $result= $this->db->get_where('content',array('content_type_key'=>$content_type_key,'site_id'=>$site_id,'default_content'=>1))->row(); 
    }

    /**
     * This function get Component record
     * 
     * @author Pawan Patidar
     * @return data of Component record
    */
    
    function getComponentContentList($component_position,$offset = null, $limit = null)
    {
        $this->db->select('components.*');
        $this->db->where('components.status', '1');
        $this->db->group_start();
        $this->db->like('components.component_position', 'CONTENT');
        $this->db->or_where('components.component_position', 'ALL');
        $this->db->group_end(); //close bracket
        return $result= $this->db->get_where('components')->result_array();
    }
    
    /**
     * This function get Component record
     * 
     * @author Pawan Patidar
     * @return data of Component record
    */
    
    function getComponentLeftSidebarList($component_position,$offset = null, $limit = null)
    {
        $this->db->select('components.*');
        $this->db->where('components.status', '1');
        $this->db->group_start();
        $this->db->like('components.component_position', 'SIDEBAR');
        $this->db->or_where('components.component_position', 'ALL');
        $this->db->group_end(); //close bracket
        return $result= $this->db->get_where('components')->result_array(); 
    }
    
    /**
     * This function get Component record
     * 
     * @author Pawan Patidar
     * @return data of Component record
    */
    
    function getComponentRightSidebarList($component_position,$offset = null, $limit = null)
    {
        $this->db->select('components.*');
        $this->db->where('components.status', '1');
        $this->db->group_start();
        $this->db->like('components.component_position', 'SIDEBAR');
        $this->db->or_where('components.component_position', 'ALL');
        $this->db->group_end(); //close bracket
        return $result= $this->db->get_where('components')->result_array();
    }

    /**
     * This function get Component record
     * 
     * @author Pawan Patidar
     * @return data of Component record
    */
    
    function getComponentHeaderList($component_position,$offset = null, $limit = null)
    {
        $this->db->select('components.*');
        $this->db->where('components.status', '1');
        $this->db->group_start();
        $this->db->like('components.component_position', 'HEADER');
        $this->db->or_where('components.component_position', 'ALL');
        $this->db->group_end(); //close bracket
        return $result= $this->db->get_where('components')->result_array();
    }


    /**
     * This function get Component record
     * 
     * @author Pawan Patidar
     * @return data of Component record
    */
    
    function getComponentFooterList($component_position,$offset = null, $limit = null)
    {
        $this->db->select('components.*');
        $this->db->where('components.status', '1');
        $this->db->group_start();
        $this->db->like('components.component_position', 'FOOTER');
        $this->db->or_where('components.component_position', 'ALL');
        $this->db->group_end(); //close bracket
        return $result= $this->db->get_where('components')->result_array();
    }
    
    /**
     * This function get Component Setup record
     * 
     * @author Pawan Patidar
     * @return data of Component Setup record
    */
    
    function globalComponentSetupList($component_key)
    {
        return $result= $this->db->get_where('component_setup',array('component_key'=>$component_key))->result_array();  
    }

    /**
     * This function get Active Template Sys record.
     *
     * @author Pawan Patidar
     * @return data of Active Template Sys
    */

    function getActiveTemplatedata()
    { 
        return $result= $this->db->get_where('template_sys',array('status'=>1))->row(); 
    }

    
    /**
	* This function will check Content Component Meta exists or not.
	*
	* @param array $slug_data Taxonomy Content slug contain record of slug_data.
	*
	* @author Pawan Patidar
	* @return boot 0 = Taxonomy content slug does not exists, 1 = Taxonomy content slug
	*/

	public function checkContentComponentMetaExist($component_setup_key,$content_component_id)
	{   

            $records_count =  $this->db->where('component_setup_key',$component_setup_key)->where('content_component_id',$content_component_id)
				->get('content_component_meta')
				->row();

        if(!empty($records_count))
			return $records_count;
		else
			return 0;
		
	}

    /**
	* This function will update Ws Status Data.
	*
	* @param int $id  id update record of Ws Status Data.
	* @param array $ws_status  ws_status Data contain record of ws_status Data.
	*
	* @author Pawan Patidar
	* @return Insert ID of Ws status Data record.
	*/

	public function updateWsStatus($ws_id,$ws_status)
	{
		return $this->db->update('web_story_slides', $ws_status, "id = {$ws_id}");
	}


    /**
     * This function get single comment record.
     *
     * @param var $comment_id comment_id  of comment which will be get record.
     * 
     * @author Pawan Patidar
     * @return data of single comment
    */

    function getComment($comment_id)
    { 
        return $result= $this->db->get_where('comments',array('id'=>$comment_id))->row(); 
    }

    /**
	* This function will update Comment Data.
	*
	* @param int $comment_id  comment_id update record of Comment Data.
	* @param array $comment_data  comment Data contain record of comment Data.
	*
	* @author Pawan Patidar
	* @return Insert ID of Comment Data record.
	*/

	public function updateComment($comment_id,$comment_data)
	{
		return $this->db->update('comments', $comment_data, "id = {$comment_id}");
	}

    function addContentRow($content_row_details)
    {
         $this->db->insert('content_rows', $content_row_details);
         return $this->db->insert_id();
    }
}
