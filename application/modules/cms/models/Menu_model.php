<?php

if (!defined('BASEPATH'))

    exit('No direct script access allowed');

class Menu_model extends CI_Model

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


   function search_menu_list($default_site,$search_value,$offset = null, $limit = null)
    {
        $table = 'menu';
        $this->db->select("*");
        $this->db->from($table);
        if (isset($search_value) && !empty($search_value))
        {
            $this->db->group_start();
            $this->db->like($table.'.menu_name', $search_value);
            $this->db->group_end(); //close bracket
        }
        $this->db->group_by($table.'.id');
        $this->db->where('menu.site_id', $default_site['site_id']);
        if (!empty($default_site['m_sub_domain']))
        {
            $this->db->where('menu.m_sub_domain', $default_site['m_sub_domain']);
        }
        if ($limit !== null)
        {
            $this->db->limit($limit, $offset);
        }
        return $this->db->get();
    }

    function getMenusData($default_site)
    {
        $this->db->select("*");
        $this->db->from('menu');
        $this->db->group_by('menu'.'.id');
        $this->db->where('menu.site_id', $default_site['site_id']);
        if (!empty($default_site['m_sub_domain']))
        {
            $this->db->where('menu.m_sub_domain', $default_site['m_sub_domain']);
        }
        return $this->db->get()->row();
    }

    function search_menu_item_list($menu_id,$search_value,$offset = null, $limit = null)
    {
        $menu_items = 'menu_items';
        $menu = 'menu';

        $this->db->select($menu_items.'.*, '.$menu.'.menu_name');
        $this->db->join($menu, $menu.'.id = '.$menu_items.'.menu_id','left');
        if (isset($search_value) && !empty($search_value))
        {
            $this->db->group_start();
            $this->db->like($menu.'.menu_name', $search_value);
            $this->db->or_like($menu_items.'.title', $search_value);
            $this->db->group_end(); //close bracket
        }
     
        $this->db->where('menu_id', $menu_id);
        $this->db->order_by('menu_order', 'asc');
        $this->db->limit($offset, $limit);
        return $this->db->get($menu_items);
    }
    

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

     function update_data($table,$id,$data)
    {
       return $this->db->update($table, $data, "id = {$id}");
    }


    function get_categories_data()
    {

        $this->db->select('product_categories.*, images.upload_path, slug.slug');
        $this->db->join('images', 'product_categories.image_id = images.id','left');
        $this->db->join('slug', 'product_categories.id = slug.table_id','left');
        $this->db->where('slug.prefix','category');
        if (isset($site_id) && !empty($site_id))
        {
            $this->db->group_start();
            $this->db->where('product_categories.site_id',$site_id);
            $this->db->or_where('product_categories.site_id','0');
            $this->db->group_end(); //close bracket
        }
        $this->db->order_by('product_categories.created_at');
        $this->db->group_by('product_categories.id');
        return $result = $this->db->get('product_categories');
    }


    /**
     * This function get single Menu  record.
     *
     * @param var $menu_id menu_id menu_id  of menu_id  which will be get record.
     * 
     * @author Pawan Patidar
     * @return data of  Menu data
    */

    function getMenudata($menu_id)
    { 
        return $result= $this->db->get_where('menu',array('id'=>$menu_id))->row(); 
    }


        /**
	* This function will check Menu Name exists or not.
	*
	* @param array $menu_data  menu contain record of Menu Name.
	*
	* @author Pawan Patidar
	* @return boot 0 = Menu Name does not exists, 1 = Menu Name 
	*/

	public function checkMenuNameExist($menu_data,$menu_id)
	{   
 
        $records_count =  $this->db->where(array('menu_name' => $menu_data['menu_name'],'id !=' => $menu_id))
            ->get('menu')
            ->num_rows();

        if(!empty($records_count))
			return 1;
		else
			return 0;
		
	}


    /**
     * This function get all Menu Item record.
     *
     * @param var $menu_id menu_id menu_id  of menu_id  which will be get record.
     * 
     * @author Pawan Patidar
     * @return data of Menu Item data
    */

    function getMenuItemsdata($menu_id)
    {
        $this->db->select('menu_items.*, '.'menu.menu_name');
        $this->db->join('menu', 'menu.id = '.'menu_items.menu_id','left');
        $this->db->where('menu_id', $menu_id);
        $this->db->order_by('menu_order', 'asc');
        return $this->db->get('menu_items')->result();
    }

    

    /**
     * This function get Parent all Menu Item record.
     *
     * @param var $menu_id menu_id menu_id  of menu_id  which will be get record.
     * 
     * @author Pawan Patidar
     * @return data of Menu Item data
    */

    function getParentMenuItemsdata($menu_id)
    {
        $this->db->select('menu_items.*, '.'menu.menu_name');
        $this->db->join('menu', 'menu.id = '.'menu_items.menu_id','left');
        $this->db->where('menu_id', $menu_id);
        $this->db->where('parent_id','0');
        $this->db->order_by('menu_order', 'asc');
        return $this->db->get('menu_items')->result();
    }

    
    /**
     * This function get Parent all Menu Item record.
     *
     * @param var $menu_id menu_id menu_id  of menu_id  which will be get record.
     * @param var $parent_menu_id parent_menu_id parent_menu_id  of parent_menu_id  which will be get record.
     * 
     * @author Pawan Patidar
     * @return data of Child Menu Item data
    */

    function getChildMenuItemsdata($menu_id,$parent_menu_id)
    {
        $this->db->select('menu_items.*, '.'menu.menu_name');
        $this->db->join('menu', 'menu.id = '.'menu_items.menu_id','left');
        $this->db->where('menu_id', $menu_id);
        $this->db->where('parent_id',$parent_menu_id);
        $this->db->order_by('menu_order', 'asc');
        return $this->db->get('menu_items')->result();
    }

    function getNextMenuOrder($menu_id, $parent_id = 0)
    {
        $row = $this->db->select('MAX(menu_order) AS max_order', FALSE)
            ->where('menu_id', $menu_id)
            ->where('parent_id', $parent_id)
            ->get('menu_items')
            ->row();
        return (!empty($row) && $row->max_order !== NULL) ? ((int) $row->max_order + 1) : 1;
    }
}
