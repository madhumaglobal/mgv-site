<?php

(defined('BASEPATH')) OR exit('No direct script access allowed');

class Data_updater extends MY_Controller {

    function __construct() {
        parent::__construct();
        redirectStaffNotLogin();
        date_default_timezone_set('Asia/Kolkata');
        $this->load->database();
        $this->load->model('qmcore/dataupdater_model');
    }


    function index($m_subdomain) 
    {
        $data['dataupdater_details'] = $this->getDataupdaterAlldetails();
        $data['page_title'] = lang('qmcore_dataupdater_title');
        $data['m_subdomain'] = $m_subdomain;
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['modules_data'] = $this->dataupdater_model->getModulesData();
        $data['modules_third_party_data'] = $this->dataupdater_model->getThirdPartyModulesData();
        $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/dashboard-layout', ADMIN_THEME_PREFIX.$active_theme.'/qmcore/dataupdater', $data);
    }

    /**
     * Process Update DataUpdater for the Super App.
     *
     * @author Pawan Patidar
     * @return This method will always return 1.
     *
     **/ 

    function processing_update_dataupdater($m_subdomain)
    {
        $current_module_key = '';
        $next_s_no = '';
        if (!empty($_POST['modules_keys'])) 
        {
             $modules_keys = $_POST['modules_keys'];
 
             /* Modules keys for Super Apps */
            if (!empty($modules_keys)) 
            {
     
                foreach ($modules_keys as $key => $modules_key) 
                {   
                    if ($_POST['current_sno'] == $key) 
                    {

                        $current_module_key = $modules_key;
                        $next_s_no = ($key + 1);
                      
                    
                    }
                }
            }
        }
 
        echo json_encode(['next_s_no' => $next_s_no, 'current_module_key' => $current_module_key]);
        exit();
    }
  

    /**
     * Adding/Updating New Sites Content Types for the Super App.
     *
     * @author Pawan Patidar
     * @return This method will always return 1.
     *
     **/ 

    function getDataupdaterAlldetails($get_data=null)
    {
     $licenses_details = $this->db->get('licenses')->row();
     $data_updater_log = $this->dataupdater_model->getDataUpdaterLogsData();
  
     //API URL
     $url = QM_MANAGER_API_END_POINT.'/api/Dataupdater/getdataupdateralldetails';
     //API key
     $LicenseKey = $licenses_details->license_key; 
        

     //Auth credentials
     $username = QM_MANAGER_USERNAME;
     $password = QM_MANAGER_PASSWORD;

     //create a new cURL resource
     $ch = curl_init($url);
     curl_setopt($ch, CURLOPT_POST, 1);
     curl_setopt($ch, CURLOPT_TIMEOUT, 30);
     curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);
     curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
     curl_setopt($ch, CURLOPT_HTTPHEADER, array("qm-api-key: " . $LicenseKey,"last_update_date: ".(!empty($data_updater_log->last_update_date) ? $data_updater_log->last_update_date : '' )));
     curl_setopt($ch, CURLOPT_USERPWD, "$username:$password");
     
     $result = curl_exec($ch);
     

     //close cURL resource
     curl_close($ch);

     $decode_result = json_decode($result,true);

    return (!empty($decode_result['data']) ? $decode_result['data'] : '' );
    }

    /**
     * Adding/Updating New Global Content Types for the Super App.
     *
     * @author Pawan Patidar
     * @return This method will always return 1.
     *
     **/ 

     function update_cms_global_content_types($m_subdomain)
     {

        $getGlobalActiveSites = $this->dataupdater_model->getGlobalActiveSites();
     
        foreach ($getGlobalActiveSites as  $getGlobalActiveSite) 
        {


            if (!empty($_POST['contenttypes_data'])) 
            {
            
                $global_content_types = json_decode($_POST['contenttypes_data'],true);

                if (!empty($global_content_types)) 
                {
                    foreach ($global_content_types as $global_content_type) 
                    {
                        $global_content_type['site_id'] = $getGlobalActiveSite->id;
                        $global_content_type['m_sub_domain'] = $getGlobalActiveSite->m_sub_domain;
                        $global_content_type['global_record'] = '1';

                        $check_global_content_type = $this->dataupdater_model->checkGlobalContentTypeExist($global_content_type);
            
                        if (empty($check_global_content_type))
                        {
                            $this->dataupdater_model->addGlobalContentType($global_content_type);
                        }
                        else
                        {
                        
                            $this->dataupdater_model->updateContentType(array('content_type_status'=>'1','global_record'=>'1'),$check_global_content_type->id);
                        }
            
                    }
                
                }
            }
        }
         echo 1;
         exit();
     }
 

    /**
     * Adding/Updating New Global Content Types for the Super App.
     *
     * @author Pawan Patidar
     * @return This method will always return 1.
     *
     **/ 

     function update_cms_color_schemes($m_subdomain)
     {
        
        $getGlobalActiveSites = $this->dataupdater_model->getGlobalActiveSites();
     
        foreach ($getGlobalActiveSites as  $getGlobalActiveSite) 
        {
            if (!empty($_POST['globalcolorschemesdetails'])) 
            {
                $global_color_schemes = json_decode($_POST['globalcolorschemesdetails'],true);
        
                if (!empty($global_color_schemes)) 
                {
            
                    foreach ($global_color_schemes as $global_color_scheme) 
                    {
                        $global_color_scheme['site_id'] = $getGlobalActiveSite->id;
                        $global_color_scheme['m_sub_domain'] = $getGlobalActiveSite->m_sub_domain;
                
                        $check_global_color_scheme = $this->dataupdater_model->checkGlobalColorSchemesExist($global_color_scheme);
                    
                        if (empty($check_global_color_scheme))
                        {
                            $this->dataupdater_model->addGlobalColorSchemes($global_color_scheme);
                        }

                    }
                }
            }

        }
         echo 1;
         exit();
     }


      /**
     * Adding New Cms Components Data for the Super App.
     *
     * @author Pawan Patidar
     * @return This method will always return 1.
     *
    **/ 
    function update_cms_components_data($m_subdomain)
    {
        $data_updater_log = $this->dataupdater_model->getDataUpdaterLogsData();
        if (!empty($_POST['componentsdetails'])) 
        {
            $componentsdetails = preg_replace('/[[:cntrl:]]/', '', $_POST['componentsdetails']);
            $componentsdetails = json_decode($componentsdetails,true);
          
                /* Inserting/Updating Components Details for Super Apps */
                foreach ($componentsdetails as $componentsdetail) 
                {
                    $check_componentsdetail = $this->dataupdater_model->checkComponentsExist($componentsdetail);
                        
                    
                    if (empty($check_componentsdetail))
                    {
                        $this->dataupdater_model->addComponents($componentsdetail);
                
                    }else{
            
                        $this->dataupdater_model->updateComponents($componentsdetail,$componentsdetail['component_key']);
                    }
                }
            
        }

        echo 1;
        exit();
    }


    function update_cms_component_setup_data($m_subdomain)
    {

        $data_updater_log = $this->dataupdater_model->getDataUpdaterLogsData();
        $licenses_details = $this->db->get('licenses')->row();
       
        //API URL
        $url = QM_MANAGER_API_END_POINT.'/api/Dataupdater/getcomponentsdetails';
        //API key
        $LicenseKey = $licenses_details->license_key; 
           
   
        //Auth credentials
        $username = QM_MANAGER_USERNAME;
        $password = QM_MANAGER_PASSWORD;
   
        //create a new cURL resource
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);
        curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array("qm-api-key: " . $LicenseKey,"last_update_date: ".(!empty($data_updater_log->last_update_date) ? $data_updater_log->last_update_date : '' )));
        curl_setopt($ch, CURLOPT_USERPWD, "$username:$password");
        
        $result = curl_exec($ch);
        
   
        //close cURL resource
        curl_close($ch);
   
        $decode_result = json_decode($result,true);
      
        $componentsdetails = (!empty($decode_result['data']) ? $decode_result['data'] : '' );

        if (!empty($componentsdetails)) 
        {
           
            foreach ($componentsdetails as $component_key =>  $componentsetupdetails) 
            {
                
            
                    foreach ($componentsetupdetails as $componentsetup) 
                    {
                        $check_componentsetup = $this->dataupdater_model->checkComponentSetupExist($componentsetup);
                 
                        if (empty($check_componentsetup))
                        {
                            $this->dataupdater_model->addComponentSetup($componentsetup);
                    
                        }
                        else
                        {
            
                            $this->dataupdater_model->updateComponentSetup($componentsetup,$check_componentsetup->id);
                        }

                    }
                

            }

        }

        echo 1;
        exit();
    }



      /**
     * Adding New Template Sys for the Super App.
     *
     * @author Pawan Patidar
     * @return This method will always return 1.
     *
    **/ 

    function update_cms_template_sys($m_subdomain)
    {

        if (!empty($_POST['template_sys_data'])) 
        {
            $templates_sys = json_decode($_POST['template_sys_data'],true);
          
            /* Inserting/Updating Template Sys for Super Apps */
            if (!empty($templates_sys)) 
            {

                foreach ($templates_sys as $template_sys) 
                {
                    $check_template_sys = $this->dataupdater_model->checkTemplateSysExist($template_sys);

                    if (empty($check_template_sys))
                    {
                        $this->dataupdater_model->addTemplateSys($template_sys);
                        $check_template_sys = $this->dataupdater_model->checkTemplateSysExist($template_sys);
                    }

                    $licenses_details = $this->db->get('licenses')->row();
                  
                    //API URL
                    $url = QM_MANAGER_API_END_POINT.'/api/Dataupdater/gettemplatesysfiledetails';
                    
                    //API key
                    $LicenseKey = $licenses_details->license_key; 
                    

                    //Auth credentials
                    $username = QM_MANAGER_USERNAME;
                    $password = QM_MANAGER_PASSWORD;

                    //create a new cURL resource
                    $ch = curl_init($url);
                    curl_setopt($ch, CURLOPT_POST, 1);
                    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);
                    curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
                    curl_setopt($ch, CURLOPT_HTTPHEADER, array("qm-api-key: " . $LicenseKey,"ts_key: ".$check_template_sys['ts_key']));
                    curl_setopt($ch, CURLOPT_USERPWD, "$username:$password");
                    
                    $result = curl_exec($ch);
                 
                    //close cURL resource
                    curl_close($ch);

                    $decode_result = json_decode($result,true);
                   
                    $templatesysfilesdata = (!empty($decode_result['data']) ? $decode_result['data'] : '' );
   

                    if (!empty($templatesysfilesdata)) 
                    {
                        $this->dataupdater_model->deleteTemplateSysFile(array('ts_key' => $check_template_sys['ts_key']));
                        foreach ($templatesysfilesdata as $templatesysfiledata) 
                        {
                            $this->dataupdater_model->addTemplateSysFile($templatesysfiledata);
                        }
                    }
                   
                }
            }
        }
       
        echo 1;
        exit();
    }



    /**
     * Adding New Admin Themes for the Super App.
     *
     * @author Pawan Patidar
     * @return This method will always return 1.
     *
     **/ 

     function update_cms_admin_themes($m_subdomain)
     {

        if (!empty($_POST['adminthemes_data'])) 
        {
            $adminthemes = json_decode($_POST['adminthemes_data'],true);
          
            /* Inserting/Updating Admin Themes for Super Apps */
            if (!empty($adminthemes)) 
            {

                foreach ($adminthemes as $admintheme) 
                {
                    $check_admintheme = $this->dataupdater_model->checkAdminThemesExist($admintheme);

                    if (empty($check_admintheme))
                    {
                        $this->dataupdater_model->addAdminThemes($admintheme);
                    }
                }
            }
        }
        echo 1;
        exit();
     }



    /**
     * Adding New Blog Templates for the Super App.
     *
     * @author Pawan Patidar
     * @return This method will always return 1.
     *
     **/ 

     function update_cms_content_templates($m_subdomain)
     {

        if (!empty($_POST['contenttemplatesdetails'])) 
        {
            $contenttemplatesdetails = json_decode($_POST['contenttemplatesdetails'],true);
          
            /* Inserting/Updating Admin Themes for Super Apps */
            if (!empty($contenttemplatesdetails)) 
            {

                foreach ($contenttemplatesdetails as $contenttemplates) 
                {
                    $check_contenttemplates = $this->dataupdater_model->checkContentTemplateExist($contenttemplates);

                    if (empty($check_contenttemplates))
                    {
                        $this->dataupdater_model->addContentTemplates($contenttemplates);
                    }
                }
            }
        }
        echo 1;
        exit();
     }


    /**
     * Adding New System Permissions for the Super App.
     *
     * @author Pawan Patidar
     * @return This method will always return 1.
     *
    **/ 

    function update_cms_system_permissions($m_subdomain)
    {

        if (!empty($_POST['cmssyspermissionsdetails_data'])) 
        {
            $permissions = json_decode($_POST['cmssyspermissionsdetails_data'],true);
          
            /* Inserting/Updating System Permissions for Super Apps */
            if (!empty($permissions)) 
            {
        
                foreach ($permissions as $permission) 
                {
                    $check_permission = $this->dataupdater_model->checkSystemPermissionExist($permission);
                    if (empty($check_permission))
                    {
                        $this->dataupdater_model->addSystemPermission($permission);
                    }
                }
            }
        }
        echo 1;
        exit();
    }




    /**
     * Adding New cms Lang Translations for the Super App.
     *
     * @author Pawan Patidar
     * @return This method will always return 1.
     *
    **/ 

    function update_cms_lang_translations($m_subdomain)
    {

        if (!empty($_POST['lang_data'])) 
        {
            $lang_translations = json_decode($_POST['lang_data'],true);
        
            /* Inserting/Updating Lang Translations for Super Apps */
            if (!empty($lang_translations)) 
            {
                foreach ($lang_translations as $lang_translation) 
                {
                    $check_lang_translation = $this->dataupdater_model->checkLangTranslationExist($lang_translation);
                
                    if (empty($check_lang_translation))
                    {
                        $this->dataupdater_model->addLangTranslation($lang_translation);
                    }else{
                        $this->dataupdater_model->updateLangTranslation($lang_translation,$check_lang_translation->id);
                    }
                }
            }
        }
        echo 1;
        exit();
    }


        /**
     * Adding New cms Lang Translations for the Super App.
     *
     * @author Pawan Patidar
     * @return This method will always return 1.
     *
    **/ 

    function update_cms_taxonomy($m_subdomain)
    {
        if (!empty($_POST['cmstaxonomydetails'])) 
        {
            $get_cms_taxonomy = json_decode($_POST['cmstaxonomydetails'],true);
          
            /* Inserting/Updating Lang Translations for Super Apps */
            if (!empty($get_cms_taxonomy)) 
            {
                foreach ($get_cms_taxonomy as $get_taxonomy) 
                {
                
                    $check_taxonomy = $this->dataupdater_model->checkTaxonomyExist($get_taxonomy);
            
                    if (empty($check_taxonomy))
                    {
                        $this->dataupdater_model->addTaxonomy($get_taxonomy);
                    }else{
                        $this->dataupdater_model->updateTaxonomy($get_taxonomy,$check_taxonomy->id);
                    }
                }
            }
        }
        echo 1;
        exit();
    }



    /**
     * Adding New Countries for the Super App.
     *
     * @author Pawan Patidar
     * @return This method will always return 1.
     *
     **/ 

    function update_qmcore_countries($m_subdomain)
    {
        if (!empty($_POST['countries_data'])) 
        {
            $countries = json_decode($_POST['countries_data'],true);

            /* Inserting/Updating Countries for Super Apps */
            if (!empty($countries)) 
            {
    
                foreach ($countries as $country) 
                {    

                    $check_country = $this->dataupdater_model->checkCountriesExist($country);
                
                    if (empty($check_country))
                    {
                    
                        $this->dataupdater_model->addCountries($country);
                
                    }
                }
            }
        }

        echo 1;
        exit();
    }
 
 
      /**
     * Adding New Currencies for the Super App.
     *
     * @author  Pawan Patidar
     * @return This method will always return 1.
     *
     **/ 

     function update_qmcore_currencies($m_subdomain)
     {

        if (!empty($_POST['currencies_data'])) 
        {
            $currencies = json_decode($_POST['currencies_data'],true);
          
            /* Inserting/Updating Currencies for Super Apps */
            if (!empty($currencies)) 
            {
                foreach ($currencies as $currency) 
                {
                    $check_currency = $this->dataupdater_model->checkCurrenciesExist($currency);
                    if (empty($check_currency))
                    {
                        $this->dataupdater_model->addCurrencies($currency);
                    }
                }
            }
        }
         echo 1;
         exit();
     }
 
    

    /**
     * Adding New Languages for the Super App.
     *
     * @author Pawan Patidar
     * @return This method will always return 1.
     *
     **/ 

     function update_qmcore_languages($m_subdomain)
     {

        if (!empty($_POST['languages_data'])) 
        {
            $languages = json_decode($_POST['languages_data'],true);
            
            /* Inserting/Updating Languages for Super Apps */
            if (!empty($languages)) 
            {
            
                foreach ($languages as $language) 
                {
                    $check_language = $this->dataupdater_model->checkLanguagesExist($language);
                    if (empty($check_language))
                    {
                        $this->dataupdater_model->addLanguages($language);
                    }
                }
            }
        }
        echo 1;
        exit();
     }
 


  

    /**
     * Adding New Modules for the Super App.
     *
     * @author Pawan Patidar
     * @return This method will always return 1.
     *
    **/ 

    function update_qmcore_modules($m_subdomain)
    {

        if (!empty($_POST['modules_data'])) 
        {
            $modules = json_decode($_POST['modules_data'],true);

            /* Inserting/Updating Modules for Super Apps */
            if (!empty($modules)) 
            {
                foreach ($modules as $module) 
                {
                    $check_module = $this->dataupdater_model->checkModulesExist($module);
                
                    if (empty($check_module))
                    {
                        $this->dataupdater_model->addModule($module);
                    }
                }
            }
        }
        echo 1;
        exit();
    }




    function update_qmcore_setting_data($m_subdomain)
    {
        
            $data_updater_log = $this->dataupdater_model->getDataUpdaterLogsData();
            $licenses_details = $this->db->get('licenses')->row();
    
            //API URL
            $url = QM_MANAGER_API_END_POINT.'/api/Dataupdater/getSettingsdetails';
            
            //API key
            $LicenseKey = $licenses_details->license_key; 
            

            //Auth credentials
            $username = QM_MANAGER_USERNAME;
            $password = QM_MANAGER_PASSWORD;

            //create a new cURL resource
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_TIMEOUT, 30);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);
            curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array("qm-api-key: " . $LicenseKey,"last_update_date: ".(!empty($data_updater_log->last_update_date) ? $data_updater_log->last_update_date : '' )));
            curl_setopt($ch, CURLOPT_USERPWD, "$username:$password");
            
            $result = curl_exec($ch);
            

            //close cURL resource
            curl_close($ch);

            $result = preg_replace('/[[:cntrl:]]/', '', $result);
            $decode_result = json_decode($result,true);

            $global_settings = $decode_result['data']['qmcore_global_setting_data'];
            //$this->dataupdater_model->updateGlobalSettingStatus();
            //$this->dataupdater_model->updateSiteSettingStatus();

            foreach ($global_settings as $global_setting_group_key => $global_settings) {
               
               $check_global_setting_group = $this->dataupdater_model->checkGlobalSettingGroupExist(array('setting_group_key' => $global_setting_group_key));
               if (!empty($check_global_setting_group))
               {
                   if (!empty($global_settings))
                   {
                   
                        foreach ($global_settings as $global_setting) 
                        {
                            $check_global_setting = $this->dataupdater_model->checkGlobalSettingExist($global_setting);

                            if (empty($check_global_setting))
                            {
                                $this->dataupdater_model->addGlobalSetting($global_setting);
                        
                            }else{
    
                                $this->dataupdater_model->updateGlobalSetting($global_setting,$check_global_setting->id);
                            }

                        }
                      
                    }

               }
                
                   
            }


            $site_settings = $decode_result['data']['qmcore_site_setting_data'];

            foreach ($site_settings as $site_setting_group_key =>  $site_settings) 
            {
                $check_site_setting_group = $this->dataupdater_model->checkSiteSettingGroupExist(array('setting_group_key' => $site_setting_group_key));
                if (!empty($check_site_setting_group))
                {
                        if (!empty($site_settings)) 
                        {
                           
                            foreach ($site_settings as  $site_setting) 
                            {
                            
                                $getGlobalActiveSites = $this->dataupdater_model->getGlobalActiveSites();
                                foreach ($getGlobalActiveSites as  $getGlobalActiveSite) 
                                {
                                    $site_setting['site_id'] = $getGlobalActiveSite->id;
                                    $site_setting['m_sub_domain'] = $getGlobalActiveSite->m_sub_domain;
                                
                                    $check_setting = $this->dataupdater_model->checkSiteSettingExist($site_setting);
                        
                            
                                    if (empty($check_setting))
                                    {
                                        $this->dataupdater_model->addGlobalSetting($site_setting);
                                
                                    }else{
                        
                                        $this->dataupdater_model->updateGlobalSetting($site_setting,$check_setting->id);
                                    }
                                }

                            }

                        }
                }

                
            }

            echo 1;
            exit();
    }


     /**
     * Adding New Global Setting Groups for the Super App.
     *
     * @author Pawan Patidar
     * @return This method will always return 1.
     *
    **/ 

    function update_qmcore_setting_global_groups($m_subdomain)
    {

        if (!empty($_POST['globalgroups_data'])) 
        {
            $site_setting_groups = preg_replace('/[[:cntrl:]]/', '', $_POST['globalgroups_data']);
            $site_setting_groups = json_decode($site_setting_groups,true);
          
            
            $this->dataupdater_model->updateGlobalSettingGroupStatus();
           
            
            /* Inserting/Updating Setting Groups for Super Apps */
            if (!empty($site_setting_groups))
            {
        
                foreach ($site_setting_groups as $site_setting_group) 
                {
                
                    $check_setting_group = $this->dataupdater_model->checkGlobalSettingGroupExist($site_setting_group);
                
                
                    if (empty($check_setting_group))
                    {
                        $this->dataupdater_model->addGlobalSettingGroup($site_setting_group);
                
                    }
                    else
                    {
            
                        $this->dataupdater_model->updateGlobalSettingGroup($site_setting_group,$site_setting_group['setting_group_key']);
                    }
    
                }
            }
        }
        echo 1;
        exit();
    }


     /**
     * Adding New site Setting Groups for the Super App.
     *
     * @author Pawan Patidar
     * @return This method will always return 1.
     *
    **/ 

    function update_qmcore_setting_site_groups($m_subdomain)
    {
      
        if (!empty($_POST['sitesettinggroups_data'])) 
        {
            $site_setting_groups = json_decode($_POST['sitesettinggroups_data'],true);
    
            $this->dataupdater_model->updateSiteSettingGroupStatus();
           
            /* Inserting/Updating Setting Groups for Super Apps */
            if (!empty($site_setting_groups)) 
            {
              
                foreach ($site_setting_groups as $site_setting_group) 
                {
                  
                    $check_setting_group = $this->dataupdater_model->checkSiteSettingGroupExist($site_setting_group);
                    
                    if (empty($check_setting_group))
                    {
                        $this->dataupdater_model->addGlobalSettingGroup($site_setting_group);
                    }
                    else
                    {
                        $this->dataupdater_model->updateGlobalSettingGroup($site_setting_group,$site_setting_group['setting_group_key']);
            
                    }
                }
            }
        }
        echo 1;
        exit();
    }




    /**
     * Adding New System Permissions for the Super App.
     *
     * @author Pawan Patidar
     * @return This method will always return 1.
     *
    **/ 

    function update_qmcore_system_permissions($m_subdomain)
    {
        if (!empty($_POST['qmcoresystempermissions_data'])) 
        { 
            $permissions = json_decode($_POST['qmcoresystempermissions_data'],true);
          
            if (!empty($permissions)) 
            {
            /* Inserting/Updating System Permissions for Super Apps */
                foreach ($permissions as $permission) 
                {
                    $check_permission = $this->dataupdater_model->checkSystemPermissionExist($permission);
                    if (empty($check_permission))
                    {
                        $this->dataupdater_model->addSystemPermission($permission);
                    }
                }
            }
        }    
        echo 1;
        exit();
    }



    /**
     * Adding New cms Lang Translations for the Super App.
     *
     * @author Pawan Patidar
     * @return This method will always return 1.
     *
    **/ 

    function update_lang_translations($m_subdomain)
    {
        if (!empty($_POST['langtranslations_data'])) 
        {
            $langtranslations_data = preg_replace('/,\s*([\]}])/m', '$1', utf8_encode($_POST['langtranslations_data']));
            $lang_translations =   json_decode($langtranslations_data,true);
            /* Inserting/Updating Lang Translations for Super Apps */
            if (!empty($lang_translations)) 
            {
                foreach ($lang_translations as $lang_translation) 
                {
                    $check_lang_translation = $this->dataupdater_model->checkLangTranslationExist($lang_translation);
                
                    if (empty($check_lang_translation))
                    {
                        $this->dataupdater_model->addLangTranslation($lang_translation);
                    }
                    else
                    {
                        $this->dataupdater_model->updateLangTranslation($lang_translation,$check_lang_translation->id);
                    }
                }
            }
        }

        $this->dataupdater_model->addDataUpdaterLogs();
        
        echo 1;
        exit();
    }

    /**
     * Adding/Updating New Global User Types for the Super App.
     *
     * @author Pawan Patidar
     * @return This method will always return 1.
     *
     **/ 

     function update_users_global_user_type_data($m_subdomain)
     {
        $getGlobalActiveSites = $this->dataupdater_model->getGlobalActiveSites();
        foreach ($getGlobalActiveSites as  $getGlobalActiveSite) 
        {

            if (!empty($_POST['usertypes_data'])) 
            {
                $global_user_types = json_decode($_POST['usertypes_data'],true);

                if (!empty($global_user_types)) 
                {
            
                    foreach ($global_user_types as $global_user_type) 
                    {
                        $global_user_type['site_id'] = $getGlobalActiveSite->id;
                        $check_global_user_type= $this->dataupdater_model->checkGlobalUserTypeExist($global_user_type);
                    
                        if (empty($check_global_user_type))
                        {
                            $this->dataupdater_model->addGlobalUserType($global_user_type);
                        }
                        else
                        {
                            $this->dataupdater_model->updateUserType(array('user_type_status'=>'1'),$check_global_user_type->id);
                        }
            
                    }
                }
            }  
        }
     
      
         echo 1;
         exit();
     }
 


    /**
     * Adding New Admin Global Site Navigations for the Super App.
     *
     * @author Pawan Patidar
     * @return This method will always return 1.
     *
    **/ 

    function update_notifications($m_subdomain)
    {
   
        $getGlobalActiveSites = $this->dataupdater_model->getGlobalActiveSites();
   
        foreach ($getGlobalActiveSites as  $getGlobalActiveSite) 
        {

           
            if (!empty($_POST['SiteNotifications'])) 
            {
                $site_notifications = json_decode($_POST['SiteNotifications'],true);
          
                if (!empty($site_notifications)) 
                {
            
                    foreach ($site_notifications as $site_notification) 
                    {
                    
                        $site_notification['site_id'] = $getGlobalActiveSite->id;
                        $site_notification['m_sub_domain'] = $getGlobalActiveSite->m_sub_domain;

                
                        $check_site_notification= $this->dataupdater_model->checkSiteNotificationExist($site_notification);
                
                        if (empty($check_site_notification))
                        {
                            
                            $this->dataupdater_model->addSiteNotification($site_notification);
                        }

                    }
                }
            }
        }
      
        echo 1;
        exit();
    }



    /**
     * Adding New System Permissions for the Super App.
     *
     * @author Pawan Patidar
     * @return This method will always return 1.
     *
    **/ 

    function update_system_permissions($m_subdomain)
    {

    if (!empty($_POST['permissions_data'])) 
    {      
        $permissions = json_decode($_POST['permissions_data'],true);
        /* Inserting/Updating System Permissions for Super Apps */
        if (!empty($permissions)) 
        {
      
            foreach ($permissions as $permission) 
            {
                $check_permission = $this->dataupdater_model->checkSystemPermissionExist($permission);
                if (empty($check_permission))
                {
                    $this->dataupdater_model->addSystemPermission($permission);
                }
            }
        }
    }
        echo 1;
        exit();
    }



    /**
     * Adding New cms Lang Translations for the Super App.
     *
     * @author Pawan Patidar
     * @return This method will always return 1.
     *
    **/ 

    function update_users_lang_translations($m_subdomain)
    {
        if (!empty($_POST['userslangtranslations_data'])) 
        {
            $lang_translations = json_decode($_POST['userslangtranslations_data'],true);
          
            /* Inserting/Updating Lang Translations for Super Apps */
            if (!empty($lang_translations)) 
            {
        
                foreach ($lang_translations as $lang_translation) 
                {
                    $check_lang_translation = $this->dataupdater_model->checkLangTranslationExist($lang_translation);
                
                    if (empty($check_lang_translation))
                    {
                        $this->dataupdater_model->addLangTranslation($lang_translation);
                    }else{
                        $this->dataupdater_model->updateLangTranslation($lang_translation,$check_lang_translation->id);
                    }
                }
            }
        }
        echo 1;
        exit();
    }

    /**
     * Adding New System Permissions for the Super App.
     *
     * @author Pawan Patidar
     * @return This method will always return 1.
     *
    **/ 

    function update_crm_system_permissions($m_subdomain)
    {

        if (!empty($_POST['crmsystempermissionsdetails'])) 
        {
            $permissions = json_decode($_POST['crmsystempermissionsdetails'],true);
          
            /* Inserting/Updating System Permissions for Super Apps */
            if (!empty($permissions)) 
            {
                foreach ($permissions as $permission) 
                {
                    $check_permission = $this->dataupdater_model->checkSystemPermissionExist($permission);
                    if (empty($check_permission))
                    {
                        $this->dataupdater_model->addSystemPermission($permission);
                    }
                }
            }
        }
        echo 1;
        exit();
    }

        /**
     * Adding New cms Lang Translations for the Super App.
     *
     * @author Pawan Patidar
     * @return This method will always return 1.
     *
    **/ 

    function update_crm_lang_translations($m_subdomain)
    {


        if (!empty($_POST['crmlangtranslationsdetails'])) 
        {
            $lang_translations = json_decode($_POST['crmlangtranslationsdetails'],true);
          
                /* Inserting/Updating Lang Translations for Super Apps */
                if (!empty($lang_translations)) 
                {
                    foreach ($lang_translations as $lang_translation) 
                    {
                        $check_lang_translation = $this->dataupdater_model->checkLangTranslationExist($lang_translation);
                    
                        if (empty($check_lang_translation))
                        {
                            $this->dataupdater_model->addLangTranslation($lang_translation);
                        }else{
                            $this->dataupdater_model->updateLangTranslation($lang_translation,$check_lang_translation->id);
                        }
                    }
                }
        }
        echo 1;
        exit();
    }




    /**
     * Adding New System Permissions for the Super App.
     *
     * @author Pawan Patidar
     * @return This method will always return 1.
     *
    **/ 

    function update_web_system_permissions($m_subdomain)
    {
        if (!empty($_POST['websystempermissionsdetails'])) 
        {
            $permissions = json_decode($_POST['websystempermissionsdetails'],true);
          
            /* Inserting/Updating System Permissions for Super Apps */
            if (!empty($permissions)) 
            {
                foreach ($permissions as $permission) 
                {
                    $check_permission = $this->dataupdater_model->checkSystemPermissionExist($permission);
                    if (empty($check_permission))
                    {
                        $this->dataupdater_model->addSystemPermission($permission);
                    }
                }
            }
        
        }
            echo 1;
            exit();
    }

        /**
     * Adding New cms Lang Translations for the Super App.
     *
     * @author Pawan Patidar
     * @return This method will always return 1.
     *
    **/ 

    function update_web_lang_translations($m_subdomain)
    {

        if (!empty($_POST['weblangtranslationsdetails'])) 
        {
            $lang_translations = json_decode($_POST['weblangtranslationsdetails'],true);
          
            /* Inserting/Updating Lang Translations for Super Apps */
            if (!empty($lang_translations)) 
            {
                foreach ($lang_translations as $lang_translation) 
                {
                    $check_lang_translation = $this->dataupdater_model->checkLangTranslationExist($lang_translation);
                
                    if (empty($check_lang_translation))
                    {
                        $this->dataupdater_model->addLangTranslation($lang_translation);
                    }else{
                        $this->dataupdater_model->updateLangTranslation($lang_translation,$check_lang_translation->id);
                    }
                }
            }
        }
        echo 1;
        exit();
    }


      /**
     * Adding New System Permissions for the Super App.
     *
     * @author Pawan Patidar
     * @return This method will always return 1.
     *
    **/ 

    function update_qmforms_system_permissions($m_subdomain)
    {
        if (!empty($_POST['qmformssystempermissionsdetails'])) 
        {
            $permissions = json_decode($_POST['qmformssystempermissionsdetails'],true);
          
            /* Inserting/Updating System Permissions for Super Apps */
            if (!empty($permissions)) 
            {
        
                foreach ($permissions as $permission) 
                {
                    $check_permission = $this->dataupdater_model->checkSystemPermissionExist($permission);
                    if (empty($check_permission))
                    {
                        $this->dataupdater_model->addSystemPermission($permission);
                    }

                }
            }
        }
        echo 1;
        exit();
    }

        /**
     * Adding New cms Lang Translations for the Super App.
     *
     * @author Pawan Patidar
     * @return This method will always return 1.
     *
    **/ 

    function update_qmforms_lang_translations($m_subdomain)
    {
        if (!empty($_POST['qmformslangtranslationsdetails'])) 
        {
            $lang_translations = json_decode($_POST['qmformslangtranslationsdetails'],true);
          
            /* Inserting/Updating Lang Translations for Super Apps */
            if (!empty($lang_translations)) 
            {
            
                foreach ($lang_translations as $lang_translation) 
                {
                    $check_lang_translation = $this->dataupdater_model->checkLangTranslationExist($lang_translation);
                
                    if (empty($check_lang_translation))
                    {
                        $this->dataupdater_model->addLangTranslation($lang_translation);
                    }else{
                        $this->dataupdater_model->updateLangTranslation($lang_translation,$check_lang_translation->id);
                    }
            
                }

            }
        }
        echo 1;
        exit();
    }


        
    /**
     * Adding New cms Lang Translations for the Super App.
     *
     * @author Pawan Patidar
     * @return This method will always return 1.
     *
    **/ 

    function update_qmforms_form_styles($m_subdomain)
    {

        if (!empty($_POST['QmformsFormStyles'])) 
        {
            $form_styles = json_decode($_POST['QmformsFormStyles'],true);
          
            /* Inserting/Updating form style for Super Apps */

            if (!empty($form_styles)) 
            {
        
                foreach ($form_styles as $form_style) 
                {

                    $check_form_style = $this->dataupdater_model->checkQmformsFormStylesExist($form_style);
                
                    if (empty($check_form_style))
                    {
                        $this->dataupdater_model->addQmformsFormStyleField($form_style);
                    }else{
                        $this->dataupdater_model->updateQmformsFormStyleField($form_style,$check_form_style->id);
                    }

                }
            }
        }

        echo 1;
        exit();
    }



    /**
     * Adding New System Permissions for the Super App.
     *
     * @author Pawan Patidar
     * @return This method will always return 1.
     *
    **/ 

    function update_analytics_system_permissions($m_subdomain)
    {

        if (!empty($_POST['AnalyticSystemPermissions'])) 
        {
            $permissions = json_decode($_POST['AnalyticSystemPermissions'],true);
          
            /* Inserting/Updating System Permissions for Super Apps */
            if (!empty($permissions)) 
            {
                foreach ($permissions as $permission) 
                {
                    $check_permission = $this->dataupdater_model->checkSystemPermissionExist($permission);
                    if (empty($check_permission))
                    {
                        $this->dataupdater_model->addSystemPermission($permission);
                    }
                }
            }
        }
        echo 1;
        exit();
    }

        /**
     * Adding New cms Lang Translations for the Super App.
     *
     * @author Pawan Patidar
     * @return This method will always return 1.
     *
    **/ 

    function update_analytics_lang_translations($m_subdomain)
    {

        if (!empty($_POST['analyticslangtranslations'])) 
        {
            $lang_translations = json_decode($_POST['analyticslangtranslations'],true);

            /* Inserting/Updating Lang Translations for Super Apps */
            if (!empty($lang_translations)) 
            {
        
                foreach ($lang_translations as $lang_translation) 
                {
                    $check_lang_translation = $this->dataupdater_model->checkLangTranslationExist($lang_translation);
                
                    if (empty($check_lang_translation))
                    {
                        $this->dataupdater_model->addLangTranslation($lang_translation);
                    }else{
                        $this->dataupdater_model->updateLangTranslation($lang_translation,$check_lang_translation->id);
                    }
                }
            }
        }
        echo 1;
        exit();
    }



    /**
     * Adding New System Permissions for the Super App.
     *
     * @author Pawan Patidar
     * @return This method will always return 1.
     *
    **/ 

    function update_caching_system_permissions($m_subdomain)
    {

        if (!empty($_POST['CachingSystemPermissions'])) 
        {
            $permissions = json_decode($_POST['CachingSystemPermissions'],true);
          
            /* Inserting/Updating System Permissions for Super Apps */
            if (!empty($permissions)) 
            {
                foreach ($permissions as $permission) 
                {
                    $check_permission = $this->dataupdater_model->checkSystemPermissionExist($permission);
                    if (empty($check_permission))
                    {
                        $this->dataupdater_model->addSystemPermission($permission);
                    }
                }
            }
        }
            echo 1;
            exit();
    }


    /**
     * Adding New cms Lang Translations for the Super App.
     *
     * @author Pawan Patidar
     * @return This method will always return 1.
     *
    **/ 

    function update_caching_lang_translations($m_subdomain)
    {
        if (!empty($_POST['CachingLangTranslations'])) 
        {
            $lang_translations = json_decode($_POST['CachingLangTranslations'],true);
        
            /* Inserting/Updating Lang Translations for Super Apps */
            if (!empty($lang_translations)) 
            {
                foreach ($lang_translations as $lang_translation) 
                {
                    $check_lang_translation = $this->dataupdater_model->checkLangTranslationExist($lang_translation);
                
                    if (empty($check_lang_translation))
                    {
                        $this->dataupdater_model->addLangTranslation($lang_translation);
                    }else{
                        $this->dataupdater_model->updateLangTranslation($lang_translation,$check_lang_translation->id);
                    }
                }
            }
        }
        echo 1;
        exit();
    }



    /**
     * Adding New System Permissions for the Super App.
     *
     * @author Pawan Patidar
     * @return This method will always return 1.
     *
    **/ 

    function update_notification_system_permissions($m_subdomain)
    {

        if (!empty($_POST['notificationsystempermissions'])) 
        {
            $permissions = json_decode($_POST['notificationsystempermissions'],true);
          
            /* Inserting/Updating System Permissions for Super Apps */
            if (!empty($permissions)) 
            {
        
                foreach ($permissions as $permission) 
                {
                    $check_permission = $this->dataupdater_model->checkSystemPermissionExist($permission);
                    if (empty($check_permission))
                    {
                        $this->dataupdater_model->addSystemPermission($permission);
                    }
                }
            }
        }
        echo 1;
        exit();
    }


    /**
     * Adding New Notification Events for the Super App.
     *
     * @author Pawan Patidar
     * @return This method will always return 1.
     *
    **/ 

    function update_notification_events($m_subdomain)
    {

        if (!empty($_POST['NotificationEvents'])) 
        {
            $notification_events = json_decode($_POST['NotificationEvents'],true);

            /* Inserting/Updating System notification_events for Super Apps */
            if(!empty($notification_events))
            {
                foreach ($notification_events as $notification_event) 
                {
                    $check_notification_event = $this->dataupdater_model->checkNotificationEventExist($notification_event);
                
                    if (empty($check_notification_event))
                    {
                        $this->dataupdater_model->addNotificationEvent($notification_event);
                    }
                }
            }
        }
        echo 1;
        exit();
    }


    /**
     * Adding New cms Lang Translations for the Super App.
     *
     * @author Pawan Patidar
     * @return This method will always return 1.
     *
    **/ 

    function update_notification_lang_translations($m_subdomain)
    {
        if (!empty($_POST['NotificationLangTranslations'])) 
        {
            $lang_translations = json_decode($_POST['NotificationLangTranslations'],true);
          
            /* Inserting/Updating Lang Translations for Super Apps */
            if (!empty($lang_translations)) 
            {
        
                foreach ($lang_translations as $lang_translation) 
                {
                    $check_lang_translation = $this->dataupdater_model->checkLangTranslationExist($lang_translation);
                
                    if (empty($check_lang_translation))
                    {
                        $this->dataupdater_model->addLangTranslation($lang_translation);
                    }else{
                        $this->dataupdater_model->updateLangTranslation($lang_translation,$check_lang_translation->id);
                    }
                }
            }
        }
       // $this->dataupdater_model->updateUserDataContentUpdaterRunTime();


        echo 1;
        exit();
       
    }

    
    /**
     * Updating New Translations.
     *
     * @author Pawan Patidar
     * @return This method will always return 1.
     *
    **/ 

    function update_qmcore_translations($m_subdomain)
    {
    
        if (!empty($_POST['translationdetails'])) 
        {
            $translation_details = json_decode($_POST['translationdetails'],true);
    
            /* Inserting/Updating Setting Groups for Super Apps */
            if (!empty($translation_details)) 
            {
    
                foreach ($translation_details as $translation_detail) 
                {
                
                    $check_translation_detail = $this->dataupdater_model->checkTranslationDetailsExist($translation_detail);
            
                    if (empty($check_translation_detail))
                    {
                        $this->dataupdater_model->addTranslationDetails($translation_detail);
                
                    }else{
            
                        $this->dataupdater_model->updateTranslationDetails($translation_detail,$translation_detail['id']);
            
                    }
                }
            }
        }

        echo 1;
        exit();
    }


    /**
     * Adding New Mailer for the Super App.
     *
     * @author Pawan Patidar
     * @return This method will always return 1.
     *
    **/ 

    function update_qmcore_mailers($m_subdomain)
    {
    
        if (!empty($_POST['mailerdetails'])) 
        {
            $mailer_details = json_decode($_POST['mailerdetails'],true);
    
            /* Inserting/Updating Setting Groups for Super Apps */
            if (!empty($mailer_details)) 
            {
    
                foreach ($mailer_details as $mailer_detail) 
                {
                
                    $check_mailer_detail = $this->dataupdater_model->checkMailerDetailsExist($mailer_detail);
            
                    if (empty($check_mailer_detail))
                    {
                        $this->dataupdater_model->addMailerDetails($mailer_detail);
                
                    }else{
            
                        $this->dataupdater_model->updateMailerDetails($mailer_detail,$mailer_detail['mailer_key']);
            
                    }
            
                    $licenses_details = $this->db->get('licenses')->row();
        
                    //API URL
                    $url = QM_MANAGER_API_END_POINT.'/api/Dataupdater/getMailerOptiondetails';
                    
                    //API key
                    $LicenseKey = $licenses_details->license_key; 
                    

                    //Auth credentials
                    $username = QM_MANAGER_USERNAME;
                    $password = QM_MANAGER_PASSWORD;

                    //create a new cURL resource
                    $ch = curl_init($url);
                    curl_setopt($ch, CURLOPT_POST, 1);
                    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);
                    curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
                    curl_setopt($ch, CURLOPT_HTTPHEADER, array("qm-api-key: " . $LicenseKey,"mailer_key: ".$mailer_detail['mailer_key']));
                    curl_setopt($ch, CURLOPT_USERPWD, "$username:$password");
                    
                    $result = curl_exec($ch);
                    

                    //close cURL resource
                    curl_close($ch);

                    $decode_result = json_decode($result,true);

                    $mailer_options = $decode_result['data'];
                    
                    if (!empty($mailer_options)) 
                    {
            
                        foreach ($mailer_options as $mailer_option) 
                        {
                            
                            $check_mailer_option = $this->dataupdater_model->checkMailerOptionExist($mailer_option);
                    
                            if (empty($check_mailer_option))
                            {
                                $this->dataupdater_model->addMailerOption($mailer_option);
                        
                            }else{
                
                                $this->dataupdater_model->updateMailerOption($mailer_option,$mailer_option['m_option_key']);
                            }
                            
                        }

                    }
                }
            }
        }

        echo 1;
        exit();
    }

    
     /**
     * This function will display list Translation update
     *
     * @param string $m_subdomain Use Condition for get site wise Translation Update
     *
     * @author  Pawan Patidar
     * @return This will return all necessary data for view 'list_translation_update'
    */ 

    function translation_update($m_subdomain)
    {
        $data['page_title'] = lang('qmcore_translation_update_title');
        $active_theme = $this->setting_model->get_setting('ADMIN_ACTIVE_THEME');
        $data['m_subdomain'] = $m_subdomain;
        $data['site_details'] = $site_details = get_site_details_by_msubdomain($m_subdomain);
        $data['search_value'] = !empty($_POST['search_value']) ? $_POST['search_value'] : '';
        $search_value = !empty($_POST['search_value']) ? $_POST['search_value'] : '';
        $total_count = $this->dataupdater_model->getTranslationsData($search_value)->num_rows();
        $pagination_url = base_url(get_lang().'/qm/site/'.$m_subdomain.'/roles');
        $pagination_link = pagination_link($pagination_url,$total_count,10,8);
        $data['pagenum'] = $page = $pagination_link['page'];
        $per_page = $pagination_link['per_page'];
        $data["links"] = $pagination_link['links'];
        $data["translations_data"]  = $this->dataupdater_model->getTranslationsData($search_value,$per_page, $page)->result();
        $this->layout->load(ADMIN_THEME_PREFIX.$active_theme.'/layout/layout', ADMIN_THEME_PREFIX.$active_theme.'/qmcore/list_translation_update', $data);

    }

    /**
     * Run Translations.
     *
     * @author Pawan Patidar
     * @return This method will always return 1.
     *
    **/ 

    function run_translation_update($m_subdomain,$translation_id)
    {
   

        $this->load->library('excel');
        $translation_data = $this->dataupdater_model->getTranslation($translation_id);
        $file_name = (!empty($translation_data->excel_file_path) ? $translation_data->excel_file_path : '' );
        $file_validation = 0;

        if(!empty($file_name))
     	{
     		$file_type_array = explode('.', $file_name);
      
     		if(!empty($file_type_array[0]))
     		{
                if($file_type_array[1] == 'xlsx' || $file_type_array[1] == 'xml' || $file_type_array[1] == 'xls' || $file_type_array[1] == 'xlt' || $file_type_array[1] == 'xlsm')
                {
                    $file_validation = 1; 
                }	
     		}
     	}

        if (!empty($file_validation)) 
        {
            $path = 'translations/'.$file_name;
            $object = PHPExcel_IOFactory::load($path);
            foreach($object->getWorksheetIterator() as $worksheet)
            {
                $highestRow = $worksheet->getHighestRow();
	    		$highestColumn = $worksheet->getHighestColumn();

                for($row=2; $row<=$highestRow; $row++)
	    		{
                    $module_key = $worksheet->getCellByColumnAndRow(0, $row)->getValue();
	     			$lang_key = $worksheet->getCellByColumnAndRow(1, $row)->getValue();
                    $lang_value = $worksheet->getCellByColumnAndRow(2, $row)->getValue();

                    $is_lang_translation_details = $this->db->get_where('lang_translation', array('module_key' => $module_key,'lang_key' => $lang_key,'user_updated' => '1'))->row();
                    
                    if (empty($is_lang_translation_details)) 
                    {

                        $is_lang_translation_exist = $this->db->get_where('lang_translation', array('module_key' => $module_key, 'lang_key' => $lang_key))->row();

                        if (!empty($is_lang_translation_exist)) 
                        {
                            $is_update = $this->db->where('id',$is_lang_translation_exist->id)->update('lang_translation', array($translation_data->update_language_code => $lang_value));
                        }
                        else
                        {
                            $is_update = $this->db->insert('lang_translation', array('module_key' => $module_key, 'lang_key' => $lang_key, $translation_data->update_language_code => $lang_value));
                        }

                    }
                }
            }
        }
        else
        {
            echo "file_not_valid";
            exit();
        }

        if (!empty($is_update)) 
        {
            $this->db->where('id',$translation_data->id)->update('translation_update', array('status' => '1'));
            
            redirect(site_url('qm/site/'.$m_subdomain.'/qmcore/translation-updates'));
            exit();
        }
        else
        {
            echo "Not Done";
            exit();
        }	

    }

}
