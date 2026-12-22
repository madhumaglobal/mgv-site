<?php

(defined('BASEPATH')) OR exit('No direct script access allowed');

class Install extends MY_Controller {

    function __construct() {
        parent::__construct();

        date_default_timezone_set('Asia/Kolkata');
       // $this->load->database();
        $this->load->model('qmcore/install_model');
        redirectStaffNotLogin();
    }

    function removed($m_subdomain)
    {
        redirect(site_url('qm/site/'.$m_subdomain.'/dashboard'));
    }


    function index() {
        return;
    }


    /**
     * Adding New Navigations for the Super App.
     *
     * @author Amit Kumar
     * @return This method will always return 1.
     *
     **/ 

    function update_navigations($m_subdomain,$app_key)
    {
        $this->removed($m_subdomain);
        if (!empty($_POST['app_navigations'])) 
        {
   
            $menus = json_decode($_POST['app_navigations']);
            if (!empty($menus))
            {
                /* Inserting/Updating Navigations for Super Apps */
                foreach ($menus as $menu) 
                {
                    $check_menu = $this->install_model->checkNavigationExist($menu);
                
                    if (empty($check_menu))
                    {
                        $this->install_model->addNavigation($menu);
                    }
                }
            }
        }
        echo 1;
        exit();
    }


    /**
     * Adding Languages keys for Super App.
     *
     * @author Amit Kumar
     * @return This method will always return 1.
     *
     **/

    function update_lang_data($m_subdomain,$app_key)
    {
        $this->removed($m_subdomain);
        if (!empty($_POST['app_lang_data'])) 
        {
            $lang_data =  json_decode($_POST['app_lang_data']);
            if (!empty($lang_data))
            {
                /* Inserting/Updating Lanaguage data for Super Apps */
                foreach ($lang_data as $single_lang_record) 
                {
                
                    $check_lang_key = $this->install_model->checkLangKeyExist($app_key,$single_lang_record->lang_key);

                    if (empty($check_lang_key))
                    {
                    // unset($single_lang_record->application_key);
                        $this->install_model->addLangData($single_lang_record);
                    }
                }
            }
        }
        echo 1;
        exit();
    }

    /**
     * Adding Super App Module.
     *
     * @author Amit Kumar
     * @return This method will always return 1.
     *
     **/

    function update_modules_data($m_subdomain,$app_key)
    {
        $this->removed($m_subdomain);
        if (!empty($_POST['app_modules'])) 
        {
            $modules = json_decode($_POST['app_modules']);
            if (!empty($modules))
            {
            /* Inserting/Updating Module data for Super Apps */
                foreach ($modules as $module) 
                {
                    $check_module = $this->install_model->checkModuleExist($module->module_key);
            
                    if (empty($check_module))
                    {
                        $this->install_model->addModuleData($module);
                    }
                }
            }
        }
        echo 1;
        exit();
    }

    /**
     * Adding Permissions to specific Module.
     *
     * @author Amit Kumar
     * @return This method will always return 1.
     *
     **/

    function update_permission_data($m_subdomain,$app_key)
    {
        $this->removed($m_subdomain);
        if (!empty($_POST['app_permissions'])) 
        {
            $permissions = json_decode($_POST['app_permissions']);
            if (!empty($permissions))
            {

                /* Inserting/Updating Permissions for Super Apps */
                foreach ($permissions as $permission) 
                {
                
                    $check_permission_key = $this->install_model->checkPermissionExist($permission->module_key, $permission->permission_key);
                
                    if (empty($check_permission_key))
                    {
                        $this->install_model->addPermissionData($permission);
                    }
                }
            }
        }
        echo 1;
        exit();
    }



    /**
     * Adding hooks to specific Module.
     *
     * @author Amit Kumar
     * @return This method will always return 1.
     *
     **/

     function update_hook_data($m_subdomain,$app_key)
     {
         $this->removed($m_subdomain);
         if (!empty($_POST['app_hooks'])) 
         {
             $app_hooks = json_decode($_POST['app_hooks']);
             if (!empty($app_hooks))
             {
 
                 /* Inserting/Updating Permissions for Super Apps */
                 foreach ($app_hooks as $app_hook) 
                 {  
                    
                     $check_hook_key = $this->install_model->checkHookExist($app_hook->hook_event, $app_hook->hook_function);
                     
                    
                     if (empty($check_hook_key))
                     {
                         $this->install_model->addHookData($app_hook);
                     }
                 }
             }
         }
         echo 1;
         exit();
     }


    /**
     * Adding sql to specific Module.
     *
     * @author Pawan Patidar
     * @return This method will always return 1.
     *
    **/

    function update_sql_data($m_subdomain,$application_key)
    {
        $this->removed($m_subdomain);
        error_reporting(0);
        ini_set('display_errors', 0);
        $this->load->helper('directory');
        $sql_dir = APPPATH."modules/".strtolower(str_replace('_','-', $application_key))."/database";
        $sql_files = directory_map($sql_dir);
        if (!empty($sql_files)) 
        {
            if (!empty($application_key) && ($application_key == 'APP_WP_CONNECT')) 
            {
                if ($this->db->table_exists('app_wp_connect_campaigns'))
                {
                    echo 1;
                    exit();
                }
            }
            
            foreach ($sql_files as $sql_file) 
            {
                $sqlScript   = file(APPPATH."modules/".strtolower(str_replace('_','-', $application_key))."/database/".$sql_file);
                $query = '';
                if(!empty($sqlScript))
                {
                    foreach ($sqlScript as $line)	{
	     
                        $startWith = substr(trim($line), 0 ,2);
                        $endWith = substr(trim($line), -1 ,1);
                        
                        if (empty($line) || $startWith == '--' || $startWith == '/*' || $startWith == '//') {
                            continue;
                        }
                            
                        $query = $query . $line;
                        if ($endWith == ';') {
                            $this->db->query($query);
                           
                            $query= '';		
                        }
                    }
                }
                
            }
        }

        echo 1;
        exit();

    }
}
