<?php

if (!defined('BASEPATH'))

    exit('No direct script access allowed');

class Taxonomy_model extends CI_Model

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
     * This function get Component record
     * 
     * @author Pawan Patidar
     * @return data of Component record
    */
    
    function contentComponentList($id,$default_site)
    {
     
        return $result= $this->db->get_where('content_components',array('content_id'=>$id,'site_id'=>$default_site->id,'m_sub_domain'=>$default_site->m_sub_domain))->result();  
    }
    

    /**
     * This function get Component Meta record
     * 
     * @author Pawan Patidar
     * @return data of Component Meta record
    */

    function contentComponentMeta($content_component_id)
    {
        return $result= $this->db->get_where('content_component_meta',array('content_component_id'=>$content_component_id,'level'=>'1'))->result();  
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
      
        return $result= $this->db->get_where('content_component_meta',array('content_component_id'=>$content_component['content_component_id'],'parent_key'=>$content_component['parent_key'],'level'=>$content_component['level']))->result();  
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
	* This function will add new Content.
	*
	* @param array $content_data content_data contain record of Content.
	*
	* @author Pawan Patidar
	* @return Insert ID of Content record.
	*/

	public function addTaxonomy($taxonomy_data)
	{
		$this->db->insert('taxonomy', $taxonomy_data);
		return $this->db->insert_id();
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

    function getTaxonomyList($content_type_key,$search_value,$offset = null, $limit = null)
    {

        $this->db->select('taxonomy.*');
        if (isset($search_value) && !empty($search_value))
        {
            $this->db->group_start();
            $this->db->like('taxonomy.taxonomy_title_key', $search_value);
            $this->db->group_end(); //close bracket
        }
        $this->db->where('content_type_key', $content_type_key);
        $this->db->limit($offset, $limit);
        return $this->db->get('taxonomy');


    }

    /**
     * This function get All Taxonomy List record.
     * 
     * @author Pawan Patidar
     * @return data of  All Taxonomy List record
    */

    function getAllTaxonomyList()
    {
        if (function_exists('mgv_ensure_all_content_type_taxonomies'))
        {
            mgv_ensure_all_content_type_taxonomies();
        }

        $this->db->where('status', 1);
        $this->db->where_in('taxonomy_key', array('CATEGORY', 'TAG'));
        $this->db->where_not_in('content_type_key', array('HEADER', 'FOOTER', 'LEFT_SIDEBAR', 'RIGHT_SIDEBAR', 'COMMENTS', 'PRODUCTS'));
        $this->db->order_by('content_type_key', 'ASC');
        $this->db->order_by("FIELD(taxonomy_key, 'CATEGORY', 'TAG')", 'ASC', FALSE);
        return $this->db->get('taxonomy')->result();

    }

    /**
	* This function will check Global component exists or not.
	*
	* @param array $component_data Global component contain record of component_data.
	*
	* @author Pawan Patidar
	* @return boot 0 = component does not exists, 1 = Content type
	*/

	public function checkTaxonomyExist($taxonomy_data,$id='')
	{  
        if (!empty($id)) 
        {

            $records_count =  $this->db->where(array('taxonomy_slug' => $taxonomy_data['taxonomy_slug'],'id !=' => $id))
            ->get('taxonomy')
            ->num_rows();
        }
        else
        {
            $records_count =  $this->db->where(array('taxonomy_slug' => $taxonomy_data['taxonomy_slug']))
				->get('taxonomy')
				->num_rows();
        }
	

        if(!empty($records_count))
			return 1;
		else
			return 0;
		
	}


    /**
	* This function will check Taxonomy Key exists or not.
	*
	* @param array $taxonomy_data Taxonomy contain record of taxonomy_data.
	*
	* @author Pawan Patidar
	* @return boot 0 = Taxonomy slug does not exists, 1 = Taxonomy slug
	*/

	public function checkTaxonomyKeyExist($taxonomy_data,$id='')
	{  
        if (!empty($id)) 
        {
            $records_count =  $this->db->where(array('taxonomy_key' => $taxonomy_data['taxonomy_key'],'id !=' => $id))
            ->get('taxonomy')
            ->num_rows();
        }
        else
        {
            $records_count =  $this->db->where(array('taxonomy_key' => $taxonomy_data['taxonomy_key']))
				->get('taxonomy')
				->num_rows();
        }
	

        if(!empty($records_count))
			return 1;
		else
			return 0;
		
	}

}
