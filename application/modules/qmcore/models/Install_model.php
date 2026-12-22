<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Install_model extends CI_Model {

    function __construct() {
        parent::__construct();
       // $this->load->database();
    }



	/**
	* This function will check navigation exists or not.
	*
	* @param array $menu_data    menu_data contain record of menu.
	*
	* @author Amit Kumar
	* @return boot 0 = Navigation does not exists, 1 = Navigation Exist
	*/

	public function checkNavigationExist($menu_data)
	{  
		$records_count = $this->db->where(array('nav_module' => $menu_data->nav_module,
				 			   'nav_title_key' => $menu_data->nav_title_key))
				->get('application_nav_menu')
				->num_rows();
		if(!empty($records_count))
			return 1;
		else
			return 0;
	}


	/**
	* This function will add new navigation.
	*
	* @param array $menu_data    menu_data contain record of menu.
	*
	* @author Amit Kumar
	* @return Insert ID of navigation record.
	*/

	public function addNavigation($menu_data)
	{
		$menu_data->id = NULL;
		$this->db->insert('application_nav_menu', $menu_data);
		return $this->db->insert_id();
	}


	/**
	* This function will check languages keys exists or not.
	*
	* @param varchar $lang_key is the key for language content entry.
	*
	* @author Amit Kumar
	* @return boot 0 = Lang data does not exists, 1 = Lang data Exist
	*/

	public function checkLangKeyExist($module_key,$lang_key)
	{  
		$records_count = $this->db->where(array('lang_key' => $lang_key,
		'module_key' => $module_key
		))
				->get('lang_translation')
				->num_rows();
		if(!empty($records_count))
			return 1;
		else
			return 0;
	}


	/**
	* This function will add new navigation.
	*
	* @param array $lang_data    lang_data contain record of language key.
	*
	* @author Amit Kumar
	* @return Insert ID of language record.
	*/

	public function addLangData($lang_data)
	{
		$lang_data->id = NULL;
		$this->db->insert('lang_translation', $lang_data);
		return $this->db->insert_id();
	}


	/**
	* This function will check languages keys exists or not.
	*
	* @param varchar $lang_key is the key for language content entry.
	*
	* @author Amit Kumar
	* @return boot 0 = Lang data does not exists, 1 = Lang data Exist
	*/

	public function checkModuleExist($module_key)
	{  
		$records_count = $this->db->where(array('module_key' => $module_key))
				->get('modules')
				->num_rows();
		if(!empty($records_count))
			return 1;
		else
			return 0;
	}


	/**
	* This function will add new navigation.
	*
	* @param array $lang_data    lang_data contain record of language key.
	*
	* @author Amit Kumar
	* @return Insert ID of language record.
	*/

	public function addModuleData($module_data)
	{
		
		unset($module_data->id);
		unset($module_data->reference);
		$module_data->app_oriented = 1;
		$this->db->insert('modules', $module_data);
		return $this->db->insert_id();
	}


	/**
	* This function will check languages keys exists or not.
	*
	* @param varchar $lang_key is the key for language content entry.
	*
	* @author Amit Kumar
	* @return boot 0 = Lang data does not exists, 1 = Lang data Exist
	*/

	public function checkPermissionExist($module_key, $permission_key)
	{  
		$records_count = $this->db->where(array('module_key' => $module_key, 'permission_key' => $permission_key))
				->get('permissions')
				->num_rows();
		if(!empty($records_count))
			return 1;
		else
			return 0;
	}


	/**
	* This function will check languages keys exists or not.
	*
	* @param varchar $lang_key is the key for language content entry.
	*
	* @author Amit Kumar
	* @return boot 0 = Lang data does not exists, 1 = Lang data Exist
	*/

	public function checkHookExist($hook_event, $hook_function)
	{  
		$records_count = $this->db->where(array('hook_event' => $hook_event, 'hook_function' => $hook_function))
				->get('app_hooks')
				->num_rows();
		if(!empty($records_count))
			return 1;
		else
			return 0;
	}

	/**
	* This function will add new navigation.
	*
	* @param array $lang_data    lang_data contain record of language key.
	*
	* @author Amit Kumar
	* @return Insert ID of language record.
	*/

	public function addPermissionData($permission_data)
	{
		$permission_data->id = NULL;
		unset($permission_data->updated_at);
		$this->db->insert('permissions', $permission_data);
		return $this->db->insert_id();
	}

	/**
	* This function will add new navigation.
	*
	* @param array $lang_data    lang_data contain record of language key.
	*
	* @author Amit Kumar
	* @return Insert ID of language record.
	*/

	public function addHookData($hook_data)
	{
		
		$hook_data->id = NULL;
		$this->db->insert('app_hooks', $hook_data);
		return $this->db->insert_id();
	}
}
