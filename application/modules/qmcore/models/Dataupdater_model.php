<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dataupdater_model extends CI_Model {

    function __construct() {
        parent::__construct();
       // $this->load->database();
    }


	/**
	* This function will check Global Content Type exists or not.
	*
	* @param array $content_type_data Global content_type_data contain record of content_type.
	*
	* @author Pawan Patidar
	* @return boot 0 = Content type does not exists, 1 = Content type
	*/

	public function checkGlobalContentTypeExist($content_type_data)
	{  
		
		return $this->db->where(array('content_type_key' => $content_type_data['content_type_key'],
		'site_id' => $content_type_data['site_id']
				 			   ))
				->get('content_types')
				->row();
		
	}


	/**
	* This function will check Global ColorSchemes  exists or not.
	*
	* @param array $ColorSchemes Global ColorSchemes contain record of content_type.
	*
	* @author Pawan Patidar
	* @return boot 0 = ColorSchemes  does not exists, 1 = ColorSchemes
	*/

	public function checkGlobalColorSchemesExist($color_schemes_data)
	{  
	
		return $this->db->where(array('color_scheme_no' => $color_schemes_data['color_scheme_no'],
		'site_id' => $color_schemes_data['site_id'],
		'm_sub_domain' => $color_schemes_data['m_sub_domain']
				 			   ))
				->get('color_schemes')
				->row();
		
	}

	/**
	* This function will check Global User Type exists or not.
	*
	* @param array $user_type_data Global user_type_data contain record of user_type.
	*
	* @author Pawan Patidar
	* @return boot 0 = User type does not exists, 1 = Content type
	*/

	public function checkGlobalUserTypeExist($user_type_data)
	{  
		return $this->db->where(array('user_type_key' => $user_type_data['user_type_key'],
				 			   'user_type' => $user_type_data['user_type'],
							   'site_id' => $user_type_data['site_id']
				 			   ))
				->get('user_types')
				->row();
		
	}



	


	/**
	* This function will add new Global Content Type.
	*
	* @param array $content_type_data menu_data contain record of Global Content Type.
	*
	* @author Pawan Patidar
	* @return Insert ID of Global Content Type record.
	*/

	public function addGlobalContentType($content_type_data)
	{
		$content_type_data['id'] = NULL;
		$content_type_data['content_type_status'] = '1';
		$this->db->insert('content_types', $content_type_data);
		return $this->db->insert_id();
	}

	/**
	* This function will add new Global Content Type.
	*
	* @param array $content_type_data menu_data contain record of Global Content Type.
	*
	* @author Pawan Patidar
	* @return Insert ID of Global Content Type record.
	*/

	public function addGlobalColorSchemes($color_scheme_data)
	{
		$color_scheme_data['id'] = NULL;
		unset($color_scheme_data['updated_at']);
		$this->db->insert('color_schemes', $color_scheme_data);
		return $this->db->insert_id();
	}


	/**
	* This function will add new Global User Type.
	*
	* @param array $user_type_data contain record of Global User Type.
	*
	* @author Pawan Patidar
	* @return Insert ID of Global User Type record.
	*/

	public function addGlobalUserType($user_type_data)
	{
		$user_type_data['id'] = NULL;
		$user_type_data['user_type_status'] = '1';
		$this->db->insert('user_types', $user_type_data);
		return $this->db->insert_id();
	}


	/**
	* This function will update Content Type Data.
	*
	* @param int $id  id update record of Content Type Data.
	* @param array $content_data  Content Type Data contain record of Content Type Data.
	*
	* @author Pawan Patidar
	* @return Insert ID of Content Data record.
	*/

	public function updateContentType($content_data,$id)
	{
		
		return $this->db->update('content_types', $content_data, "id = {$id}");
	}


	/**
	* This function will update User Type Data.
	*
	* @param int $id  id update record of User Type Data.
	* @param array $user_data  User Type Data contain record of User Type Data.
	*
	* @author Pawan Patidar
	* @return Insert ID of User Data record.
	*/

	public function updateUserType($user_data,$id)
	{
		
		return $this->db->update('user_types', $user_data, "id = {$id}");
	}






	/**
	* This function will check Country exists or not.
	*
	* @param array $country country contain record of country.
	*
	* @author Pawan Patidar
	* @return boot 0 = Country does not exists, 1 = Country Exist
	*/

	public function checkCountriesExist($country)
	{  
	
		$records_count = $this->db->where(array('country_code' => $country['country_code'],
				 			   'country' => $country['country'],
							   'phone_code' => $country['phone_code']
				 			   ))
				->get('country')
				->num_rows();
				
	
		if(!empty($records_count))
			return 1;
		else
			return 0;
	}


	/**
	* This function will add new Country.
	*
	* @param array $country  country contain record of country.
	*
	* @author Pawan Patidar
	* @return Insert ID of country record.
	*/

	public function addCountries($country)
	{
		$country['id'] = NULL;
		$this->db->insert('country', $country);
		return $this->db->insert_id();
	}




	/**
	* This function will check Currencies exists or not.
	*
	* @param array $currency currency contain record of currency.
	*
	* @author Pawan Patidar
	* @return boot 0 = currency does not exists, 1 = currency Exist
	*/

	public function checkCurrenciesExist($currency)
	{  
	
		$records_count = $this->db->where(array('currency_name' => $currency['currency_name'],
				 			   'currency_code' => $currency['currency_code'],
							   'currency_symbol' => $currency['currency_symbol']
				 			   ))
				->get('currency')
				->num_rows();
		if(!empty($records_count))
			return 1;
		else
			return 0;
	}


	/**
	* This function will add new currency.
	*
	* @param array $currency currency contain record of currency.
	*
	* @author Pawan Patidar
	* @return Insert ID of currency record.
	*/

	public function addCurrencies($currency)
	{
		$currency['id'] = NULL;
		$this->db->insert('currency', $currency);
		return $this->db->insert_id();
	}




	/**
	* This function will check Language exists or not.
	*
	* @param array $language  language contain record of language.
	*
	* @author Pawan Patidar
	* @return boot 0 = Language does not exists, 1 = Language Exist
	*/

	public function checkLanguagesExist($language)
	{  
		$records_count = $this->db->where(array('language_code' => $language['language_code']))
				->get('site_languages')
				->num_rows();
		if(!empty($records_count))
			return 1;
		else
			return 0;
	}


	/**
	* This function will add new Language.
	*
	* @param array $language  language contain record of menu.
	*
	* @author Pawan Patidar
	* @return Insert ID of language record.
	*/

	public function addLanguages($language)
	{
		$language['id'] = NULL;
		$this->db->insert('site_languages', $language);
		return $this->db->insert_id();
	}



	/**
	* This function will check admin theme exists or not.
	*
	* @param array $admin_theme  admin_theme contain record of admin theme .
	*
	* @author Pawan Patidar
	* @return boot 0 = Admin theme  does not exists, 1 = Admin theme  Exist
	*/

	public function checkAdminThemesExist($admin_theme)
	{  

		$records_count = $this->db->where(array('unique_key' => $admin_theme['unique_key']
				 			   ))
				->get('admin_theme')
				->num_rows();
		if(!empty($records_count))
			return 1;
		else
			return 0;
	}


	/**
	* This function will add new AdminTheme.
	*
	* @param array $admin_theme admin_theme contain record of admin theme.
	*
	* @author Pawan Patidar
	* @return Insert ID of AdminTheme record.
	*/

	public function addAdminThemes($admin_theme)
	{
		$admin_theme['id'] = NULL;
		$this->db->insert('admin_theme', $admin_theme);
		return $this->db->insert_id();
	}


	/**
	* This function will add new AdminTheme.
	*
	* @param array $admin_theme admin_theme contain record of admin theme.
	*
	* @author Pawan Patidar
	* @return Insert ID of AdminTheme record.
	*/

	public function addContentTemplates($content_template)
	{
		$content_template['id'] = NULL;
		unset($content_template['updated_at']);
		$this->db->insert('content_templates', $content_template);
		return $this->db->insert_id();
	}

	/**
	* This function will check content Template exists or not.
	*
	* @param array $content_template content Template contain record of content Template.
	*
	* @author Pawan Patidar
	* @return boot 0 = content Template does not exists, 1 = content Template Exist
	*/

	public function checkContentTemplateExist($content_template)
	{  
		$records_count = $this->db->where(array('content_template_key' => $content_template['content_template_key']))
				->get('content_templates')
				->num_rows();
		if(!empty($records_count))
			return 1;
		else
			return 0;
	}


		
	
	/**
	* This function will check Admin Site notification exists or not.
	*
	* @param array $admin_theme admin_theme contain record of admin_theme.
	*
	* @author Pawan Patidar
	* @return boot 0 = Admin notification does not exists, 1 = Admin notification Exist
	*/

	public function checkSiteNotificationExist($site_notification)
	{  

		$records_count = $this->db->where(array('notification_event' => $site_notification['notification_event'],'site_id'=>$site_notification['site_id']))
				->get('notifications')
				->num_rows();
				// echo "<pre>";
			
		if(!empty($records_count))
			return 1;
		else
			return 0;
	}
	


	/**
	* This function will add new Admin Notification.
	*
	* @param array $notification notification contain record of Admin Site notification.
	*
	* @author Pawan Patidar
	* @return Insert ID of Admin Site notification record.
	*/

	public function addSiteNotification($notification)
	{
	
	
		$notification['id'] = NULL;
		$this->db->insert('notifications', $notification);
		return $this->db->insert_id();
	}



		
	/**
	* This function will get Module exists or not.
	*
	* @param array $Module get Module contain record of Module.
	*
	* @author Pawan Patidar
	* @return Module All Data
	*/

	public function getModulesData()
	{  
		$records_all = $this->db
				->where('status',1)
				->group_start()
				->where('app_oriented',0)
				->or_where('app_oriented',NULL)
				->group_end()
				->get('modules')
				->result();
		if(!empty($records_all))
			return $records_all;
	}
	
	/**
	* This function will get Third Party Module exists or not.
	*
	* @param array $Module get Third Party Module contain record of Module.
	*
	* @author Pawan Patidar
	* @return Module All Third Party Modules Data
	*/

	public function getThirdPartyModulesData()
	{  
		$records_all = $this->db
				->where('status',1)
				->where('app_oriented',1)
				->get('modules')
				->result();
		if(!empty($records_all))
			return $records_all;
	}
	
	/**
	* This function will check Module exists or not.
	*
	* @param array $Module Module contain record of Module.
	*
	* @author Pawan Patidar
	* @return boot 0 = Module does not exists, 1 = Module Exist
	*/

	public function checkModulesExist($module)
	{  
		$records_count = $this->db->where(array('module_key' => $module['module_key']
				 			   ))
				->get('modules')
				->num_rows();
		if(!empty($records_count))
			return 1;
		else
			return 0;
	}


	
	/**
	* This function will add new module.
	*
	* @param array $module  module contain record of module.
	*
	* @author Pawan Patidar
	* @return Insert ID of module record.
	*/

	public function addModule($module)
	{
		$module['id'] = NULL;
		unset($module['reference']);
		$this->db->insert('modules', $module);
		return $this->db->insert_id();
	}




	/**
	* This function will check System Permissions exists or not.
	*
	* @param array $permission  permission contain record of permission.
	*
	* @author Pawan Patidar
	* @return boot 0 = System Permissions does not exists, 1 = System Permissions Exist
	*/

	public function checkSystemPermissionExist($permission)
	{  
		$records_count = $this->db->where(array('module_key' => $permission['module_key'],
				 			   'permission_key' => $permission['permission_key']
				 			   ))
				->get('permissions')
				->num_rows();
		if(!empty($records_count))
			return 1;
		else
			return 0;
	}
	
	
	/**
	* This function will check Notification Event exists or not.
	*
	* @param array $notification_event Notification Event contain record of notification_event.
	*
	* @author Pawan Patidar
	* @return boot 0 = Notification Event does not exists, 1 = Notification Event Exist
	*/

	public function checkNotificationEventExist($notification_event)
	{  

		$records_count = $this->db->where(array('module' => $notification_event['module'],
				 			   'notification_event_key' => $notification_event['notification_event_key']
				 			   ))
				->get('notification_events')
				->num_rows();
		if(!empty($records_count))
			return 1;
		else
			return 0;
	}
	

	/**
	* This function will add new System Permission.
	*
	* @param array $permission permission contain record of permission.
	*
	* @author Pawan Patidar
	* @return Insert ID of permission record.
	*/

	public function addSystemPermission($permission)
	{
		$permission['id'] = NULL;
		unset($permission['updated_at']);
		$this->db->insert('permissions', $permission);
		return $this->db->insert_id();
	}

		
	/**
	* This function will add new System Notification Event.
	*
	* @param array $notificationevent Notification Event contain record of Notification Event.
	*
	* @author Pawan Patidar
	* @return Insert ID of permission record.
	*/
	public function addNotificationEvent($notificationevent)
	{
		$notificationevent['id'] = NULL;
		unset($notificationevent['manager_notifications']);
		$this->db->insert('notification_events', $notificationevent);
		return $this->db->insert_id();
	}






	/**
	* This will give All Sites for that application.
	*
	* @author Pawan Patidar
	* @return All Sites for desired application
	*/

	public function getGlobalActiveSites()
	{  
		return $this->db->where(array('status' => 1))
				->get('sites')
				->result();
	}


	
	
	/**
	* This function will check lang translation exists or not.
	*
	* @param array $lang_translation lang_translation contain record of lang translation.
	*
	* @author Pawan Patidar
	* @return boot 0 = Lang translation does not exists, 1 = Lang translation Exist
	*/

	public function checkLangTranslationExist($lang_translation)
	{  
		return $records_count = $this->db->where(array('lang_key' => $lang_translation['lang_key']
				 			   ))
				->get('lang_translation')
				->row();
	
	}



	/**
	* This function will check Form Styles Table exists or not.
	*
	* @param array $destination_field destination_field contain record of Forms Form Styles Table.
	*
	* @author Pawan Patidar
	* @return boot 0 = Forms Form Styles Table does not exists, 1 = Forms Form Styles Table Exist
	*/

	public function checkQmformsFormStylesExist($form_style)
	{  
		return $records_count = $this->db->where(array('title' => $form_style['title']
				 			   ))
				->get('qm_form_styles')
				->row();
	
	}
	
	/**
	* This function will check Taxonomy exists or not.
	*
	* @param array $Taxonomy Taxonomy contain record of Taxonomy.
	*
	* @author Pawan Patidar
	* @return boot 0 =  Taxonomy does not exists, 1 = Taxonomy  Exist
	*/

	public function checkTaxonomyExist($taxonomy)
	{  
		return $records_count = $this->db->where(array('taxonomy_slug' => $taxonomy['taxonomy_slug'],
		'taxonomy_key' => $taxonomy['taxonomy_key']
				 			   ))
				->get('taxonomy')
				->row();
	
	}

	/**
	* This function will update Language Data.
	*
	* @param int $id  id update record of Language Data.
	* @param array $language_data  Language Data contain record of Language Data.
	*
	* @author Pawan Patidar
	* @return Insert ID of Language Data record.
	*/

	public function updateLangTranslation($language_data,$id)
	{
		unset($language_data['id']);
		unset($language_data['is_used']);
		return $this->db->update('lang_translation', $language_data, "id = {$id}");
	}




	/**
	* This function will update Form Style Field Data.
	*
	* @param int $id  id update record of Form Style Field Data.
	* @param array $form_style  Form Style field Data contain record of Form Style field Data.
	*
	* @author Pawan Patidar
	* @return Insert ID of Form Style Field Data record.
	*/

	public function updateQmformsFormStyleField($form_style,$id)
	{
		unset($form_style['id']);
		return $this->db->update('qm_form_styles', $form_style, "id = {$id}");
	}


	/**
	* This function will update Language Data.
	*
	* @param int $id  id update record of Language Data.
	* @param array $language_data  Language Data contain record of Language Data.
	*
	* @author Pawan Patidar
	* @return Insert ID of Language Data record.
	*/

	public function updateTaxonomy($taxonomy_data,$id)
	{
		unset($taxonomy_data['id']);
		$taxonomy_data['updated_by'] = '0';
		return $this->db->update('taxonomy', $taxonomy_data, "id = {$id}");
	}


	
	/**
	* This function will add new Lang Translation.
	*
	* @param array $lang_translation lang_translation contain record of lang translation.
	*
	* @author Pawan Patidar
	* @return Insert ID of Lang Translatio record.
	*/

	public function addLangTranslation($lang_translation)
	{
		$lang_translation['id'] = NULL;
		unset($lang_translation['is_used']);
		$this->db->insert('lang_translation', $lang_translation);
		return $this->db->insert_id();
	}



	/**
	* This function will add new FormS tyle Field.
	*
	* @param array $form_style form_style contain record of form style.
	*
	* @author Pawan Patidar
	* @return Insert ID of Form Style record.
	*/

	public function addQmformsFormStyleField($form_style)
	{
		$form_style['id'] = NULL;
		$this->db->insert('qm_form_styles', $form_style);
		return $this->db->insert_id();
	}


	/**
	* This function will add new Lang Translation.
	*
	* @param array $Taxonomy Taxonomy contain record of lang translation.
	*
	* @author Pawan Patidar
	* @return Insert ID of Lang Translatio record.
	*/

	public function addTaxonomy($taxonomy)
	{
		$taxonomy['id'] = NULL;
		$taxonomy['updated_by'] = '0';
		$this->db->insert('taxonomy', $taxonomy);
		return $this->db->insert_id();
	}


	



	
	/**
	* This function will check Global Setting Group exists or not.
	*
	* @param array $setting_group  setting_group contain record of setting group.
	*
	* @author Pawan Patidar
	* @return boot 0 = Setting Group does not exists, 1 =  Setting Group Exist
	*/

	public function checkGlobalSettingGroupExist($setting_group)
	{  

		return $records_count = $this->db->where(array('setting_group_key' => $setting_group['setting_group_key'],
								'global_setting' => '1'

				 			   ))
				->get('setting_group')
				->row();
	}
	

	/**
	* This function will add new Global Setting Group.
	*
	* @param array $setting_group setting_group contain record of setting group.
	*
	* @author Pawan Patidar
	* @return Insert ID of  Setting Group record.
	*/

	public function addGlobalSettingGroup($setting_group)
	{
		$setting_group['id'] = NULL;
		$setting_group['active_status'] ='1';
		$this->db->insert('setting_group', $setting_group);
		return $this->db->insert_id();
	}


	/**
	* This function will add new Global Setting Group.
	*
	* @param array $setting_group setting_group contain record of setting group.
	*
	* @author Pawan Patidar
	* @return Insert ID of Setting Group record.
	*/

	public function updateGlobalSettingGroup($setting_group,$site_setting_group_key)
	{
		unset($setting_group['id']);
		$setting_group['active_status'] ='1';
		return $this->db->where('setting_group_key',$site_setting_group_key)->update('setting_group', $setting_group);
	}



		
	/**
	* This function will check Global Settings exists or not.
	*
	* @param array $settings settings contain record of settings.
	*
	* @author Pawan Patidar
	* @return boot 0 = Settings does not exists, 1 = Settings Exist
	*/

	public function checkGlobalSettingExist($setting)
	{  

		return $records_count = $this->db->where(array('setting_group_key' => $setting['setting_group_key'],
												'setting_key' => $setting['setting_key'],
												'global_setting' => '1'
												
				 			   ))
				->get('settings')
				->row();
		
	}
	
	
	/**
	* This function will add new Global Setting.
	*
	* @param array $setting setting contain record of setting.
	*
	* @author Pawan Patidar
	* @return Insert ID of setting record.
	*/

	public function addGlobalSetting($setting)
	{
		$setting['id'] = NULL;
		$setting['display_status'] = '1';
		$setting['created_by'] = '1';
		$setting['updated_by'] = '1';
		$this->db->insert('settings', $setting);
		return $this->db->insert_id();
	}


	/**
	* This function will update Global setting.
	*
	* @param int $id  id update record of setting.
	* @param array $setting  setting contain record of setting.
	*
	* @author Pawan Patidar
	* @return Insert ID of navigation record.
	*/

	public function updateGlobalSetting($setting,$id)
	{
		unset($setting['id']);
		$setting['display_status'] = '1';
		return $this->db->update('settings', $setting, "id = {$id}");
	}






	
	/**
	* This function will check Site Setting Group exists or not.
	*
	* @param array $setting_group  setting_group contain record of setting group.
	*
	* @author Pawan Patidar
	* @return boot 0 = Setting Group does not exists, 1 =  Setting Group Exist
	*/

	public function checkSiteSettingGroupExist($setting_group)
	{  
		

		$records_count = $this->db->where(array('setting_group_key' => $setting_group['setting_group_key'],
								'global_setting' => '0'

				 			   ))
				->get('setting_group')
				->num_rows();
		if(!empty($records_count))
			return 1;
		else
			return 0;
	}
	

	/**
	* This function will update All Site Setting Group Status setting.
	*
	* @author Pawan Patidar
	* @return  Update of update of Site Setting Group Status.
	*/

	public function updateSiteSettingGroupStatus()
	{
		return $this->db->where('global_setting','0')->update('setting_group', array('active_status'=>'0','display_status'=>'0'));
	}

	/**
	* This function will update All Site Setting Status setting.
	*
	* @author Pawan Patidar
	* @return  Update of Site Site Setting Status.
	*/

	public function updateSiteSettingStatus()
	{
		return $this->db->where('global_setting','0')->update('settings', array('display_status'=>'0'));
	}


	/**
	* This function will update All Global Setting Group Status setting.
	*
	* @author Pawan Patidar
	* @return  Update of update of Global Setting Group Status.
	*/

	public function updateGlobalSettingGroupStatus()
	{
	
		return $this->db->where('global_setting','1')->update('setting_group', array('active_status'=>'0','display_status'=>'0'));
	}

	/**
	* This function will update All Global Setting Status setting.
	*
	* @author Pawan Patidar
	* @return  Update of Global Setting Status.
	*/

	public function updateGlobalSettingStatus()
	{
		return $this->db->where('global_setting','1')->update('settings', array('display_status'=>'0'));
	}

		
	/**
	* This function will check Site Settings exists or not.
	*
	* @param array $settings settings contain record of settings.
	*
	* @author Pawan Patidar
	* @return boot 0 = Settings does not exists, 1 = Settings Exist
	*/

	public function checkSiteSettingExist($setting)
	{  
	

		$record = $this->db->where(array('setting_group_key' => $setting['setting_group_key'],
												'setting_key' => $setting['setting_key'],
												'site_id' => $setting['site_id'],
												'global_setting' => '0'
												
				 			   ))
				->get('settings')
				->row();
			

			return $record;
	
	}
	

	/**
	* This function will update Site setting.
	*
	* @param int $id  id update record of setting.
	* @param array $setting  setting contain record of setting.
	*
	* @author Pawan Patidar
	* @return Insert ID of navigation record.
	*/

	public function updateUserDataContentUpdaterRunTime()
	{
		$user_id = $this->session->user_data('id');
		return $this->db->update('users',array('last_data_content_updater_run_time'=>date('Y-m-d H:i:s')), "id = {$user_id}");
	}


	/**
	* This function will check Components exists or not.
	*
	* @param array $componentsdetail  contain record of componentsdetail.
	*
	* @author Pawan Patidar
	* @return boot 0 =  components does not exists, 1 = components Exist
	*/

	public function checkComponentsExist($componentsdetail)
	{  
		$records_count = $this->db->where(array('component_key' => $componentsdetail['component_key']
				 			   ))
				->get('components')
				->num_rows();
		if(!empty($records_count))
			return 1;
		else
			return 0;
	}
	
	
	/**
	* This function will add new Components.
	*
	* @param array $components components contain record of components.
	*
	* @author Pawan Patidar
	* @return Insert ID of components record.
	*/

	public function updateComponents($components,$component_key)
	{
		unset($components['id']);
		unset($components['reference']);
		return $this->db->where('component_key',$component_key)->update('components', $components);
	}


	/**
	* This function will add new Global Setting Group.
	*
	* @param array $setting_group setting_group contain record of setting group.
	*
	* @author Pawan Patidar
	* @return Insert ID of  Setting Group record.
	*/

	public function addComponents($components)
	{
		$components['id'] = NULL;
		unset($components['reference']);
		$this->db->insert('components', $components);
		return $this->db->insert_id();
	}

	/**
	* This function will check Components exists or not.
	*
	* @param array $componentsdetail  contain record of componentsdetail.
	*
	* @author Pawan Patidar
	* @return boot 0 =  components does not exists, 1 = components Exist
	*/

	public function checkComponentSetupExist($componentsetupsdetail)
	{  
		$records_count = $this->db->where(array('component_key' => $componentsetupsdetail['component_key'],'component_setup_key' => $componentsetupsdetail['component_setup_key']
				 			   ))
				->get('component_setup')
				->row();
		if(!empty($records_count))
			return $records_count;
		else
			return 0;
	}
	
	
	/**
	* This function will add new Components.
	*
	* @param array $components components contain record of components.
	*
	* @author Pawan Patidar
	* @return Insert ID of components record.
	*/

	public function updateComponentSetup($componentsetupsdetail,$component_setup_id)
	{
		unset($componentsetupsdetail['id']);
		return $this->db->where('id',$component_setup_id)->update('component_setup', $componentsetupsdetail);
	}

	/**
	* This function will get Data Updater Logs exists or not.
	*
	* @author Pawan Patidar
	* @return Module All Data Updater Logs Data
	*/

	public function getDataUpdaterLogsData()
	{  
		$records_all = $this->db
				->order_by('last_update_date','desc')
				->get('data_updater_logs')
				->row();
		if(!empty($records_all))
			return $records_all;
	}


	/**
	* This function will add new Logs.
	*
	* @author Pawan Patidar
	* @return Insert ID of  Logs record.
	*/

	public function addDataUpdaterLogs()
	{

		$this->db->insert('data_updater_logs',array( 'last_update_date' => date('y-m-d H:i:s')));
		return $this->db->insert_id();
	}

	/**
	* This function will add new Global Setting Group.
	*
	* @param array $setting_group setting_group contain record of setting group.
	*
	* @author Pawan Patidar
	* @return Insert ID of  Setting Group record.
	*/

	public function addComponentSetup($componentsetupsdetail)
	{
		$componentsetupsdetail['id'] = NULL;
		$this->db->insert('component_setup', $componentsetupsdetail);
		return $this->db->insert_id();
	}


	/**
	* This function will check Template Sys exists or not.
	*
	* @param array $template_sys  template_sys contain record of Template Sys .
	*
	* @author Pawan Patidar
	* @return boot 0 = Template Sys does not exists, 1 = Template Sys  Exist
	*/

	public function checkTemplateSysExist($template_sys)
	{  

		$records_count = $this->db->where(array('ts_key' => $template_sys['ts_key']
				 			   ))
				->get('template_sys')
				->row_array();
		if(!empty($records_count))
			return $records_count;
		else
			return 0;
	}




	/**
	* This function will add new Template Sys.
	*
	* @param array $template_sys template_sys contain record of admin theme.
	*
	* @author Pawan Patidar
	* @return Insert ID of TemplateSys record.
	*/

	public function addTemplateSys($template_sys)
	{
		$template_sys['id'] = NULL;
		$this->db->insert('template_sys', $template_sys);
		return $this->db->insert_id();
	}

	/**
	* This function will delete Template Sys File exists or not.
	*
	* @param array $templatesysfiledata  contain record of Template Sys File.
	*
	* @author Pawan Patidar
	* @return boot 0 =  Template Sys File delete
	*/

	public function deleteTemplateSysFile($templatesysfiledata)
	{  
		$records_count = $this->db->where(array('ts_key' => $templatesysfiledata['ts_key']))->delete('template_sys_files');
		
	}

	/**
	* This function will add new Template Sys File.
	*
	* @param array $TemplateSysFiledetail TemplateSysFiledetail contain record of Template Sys File.
	*
	* @author Pawan Patidar
	* @return Insert ID of  Template Sys File record.
	*/

	public function addTemplateSysFile($TemplateSysFiledetail)
	{
		$TemplateSysFiledetail['id'] = NULL;
		$this->db->insert('template_sys_files', $TemplateSysFiledetail);
		return $this->db->insert_id();
	}


	/**
	* This function will check Mailer Details exists or not.
	*
	* @param array $mailer_detail  mailer_detail contain record of mailer detail.
	*
	* @author Pawan Patidar
	* @return boot 0 = Mailer Detail does not exists, 1 =  Mailer Detail Exist
	*/

	public function checkMailerDetailsExist($mailer_detail)
	{  
		$records_count = $this->db->where(array('mailer_key' => $mailer_detail['mailer_key']))
				->get('mailers')
				->num_rows();
		if(!empty($records_count))
			return 1;
		else
			return 0;
	}
	
	/**
	* This function will add new Mailer.
	*
	* @param array $mailer_detail mailer_detail contain record of Mailer.
	*
	* @author Pawan Patidar
	* @return Insert ID of  Mailer record.
	*/

	public function addMailerDetails($mailer_detail)
	{
		$mailer_detail['id'] = NULL;
		$this->db->insert('mailers', $mailer_detail);
		return $this->db->insert_id();
	}


	/**
	* This function will update mailer.
	*
	* @param array $mailer_detail mailer_detail contain record of mailer.
	*
	* @author Pawan Patidar
	* @return update of mailer record.
	*/

	public function updateMailerDetails($mailer_detail,$mailer_key)
	{
		unset($mailer_detail['id']);
		return $this->db->where('mailer_key',$mailer_key)->update('mailers', $mailer_detail);
	}

	/**
	* This function will check Translation Details exists or not.
	*
	* @param array $translation_detail  translation_detail contain record of Translation detail.
	*
	* @author Pawan Patidar
	* @return boot 0 = Translation Detail does not exists, 1 =  Translation Detail Exist
	*/

	public function checkTranslationDetailsExist($translation_detail)
	{  
		$records_count = $this->db->where(array('id' => $translation_detail['id']))
				->get('translation_update')
				->num_rows();
		if(!empty($records_count))
			return 1;
		else
			return 0;
	}
	
	/**
	* This function will add new Translation.
	*
	* @param array $translation_detail translation_detail contain record of Translation.
	*
	* @author Pawan Patidar
	* @return Insert ID of  Translation record.
	*/

	public function addTranslationDetails($translation_detail)
	{
		$translation_detail['id'] = NULL;
		$this->db->insert('translation_update', $translation_detail);
		return $this->db->insert_id();
	}


	/**
	* This function will update Translation.
	*
	* @param array $translation_detail translation_detail contain record of Translation.
	*
	* @author Pawan Patidar
	* @return update of Translation record.
	*/

	public function updateTranslationDetails($translation_detail,$translation_id)
	{
		unset($translation_detail['id']);
		return $this->db->where('id',$translation_id)->update('translation_update', $translation_detail);
	}





	/**
	* This function will check Mailer Option exists or not.
	*
	* @param array $mailer_option  mailer option contain record of mailer option .
	*
	* @author Pawan Patidar
	* @return boot 0 = Mailer Option does not exists, 1 = Mailer Option  Exist
	*/

	public function checkMailerOptionExist($mailer_option)
	{  
		$records_count = $this->db->where(array('mailer_key' => $mailer_option['mailer_key'],'m_option_key' => $mailer_option['m_option_key']
				 			   ))
				->get('mailer_options')
				->row_array();
		if(!empty($records_count))
			return $records_count;
		else
			return 0;
	}



		/**
	* This function will add new Mailer Option.
	*
	* @param array $mailer_detail mailer_detail contain record of Mailer.
	*
	* @author Pawan Patidar
	* @return Insert ID of  Mailer Option record.
	*/

	public function addMailerOption($mailer_option_detail)
	{
		$mailer_option_detail['id'] = NULL;
		$this->db->insert('mailer_options', $mailer_option_detail);
		return $this->db->insert_id();
	}


	/**
	* This function will update mailer.
	*
	* @param array $mailer_detail mailer_detail contain record of mailer.
	*
	* @author Pawan Patidar
	* @return update of mailer record.
	*/

	public function updateMailerOption($mailer_option_detail,$option_key)
	{
		unset($mailer_option_detail['id']);
		return $this->db->where('m_option_key',$option_key)->update('mailer_options', $mailer_option_detail);
	}


			
	/**
	* This function will get Translation.
	*
	* @param array $Translation get Translation contain record of Translation.
	*
	* @author Pawan Patidar
	* @return Translation All Data
	*/

	function getTranslationsData($search_value,$offset = null, $limit = null)
    {
        $this->db->select('*');
        if (isset($search_value) && !empty($search_value))
        {   
            $this->db->group_start();
            $this->db->like('translation_update.title', $search_value);
            $this->db->group_end(); //close bracket
        }
        $this->db->order_by('id','desc');
        $this->db->limit($offset, $limit);
        return $result= $this->db->get_where('translation_update');  
    }

	function getTranslation($translation_id)
    {
		return $result= $this->db->get_where('translation_update',array('id' => $translation_id))->row();  
	}
}




