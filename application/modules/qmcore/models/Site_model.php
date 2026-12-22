<?php

if (!defined('BASEPATH'))

    exit('No direct script access allowed');

class Site_model extends CI_Model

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
	* This will give All Site for that application.
	*
	* @author Pawan Patidar
	* @return All Site for desired application
	*/

    function getSitelist()
    {
        $this->db->select("*");
        $this->db->from('sites');
        return $this->db->get()->result();
    }

    function check_column_exist($where, $id_field, $id, $table) { 

        $this->db->where($where);
        $this->db->where($id_field . '!=', $id);
        $data = $this->db->get($table)->row();
        return $data;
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
		$records_count = $this->db->where(array('setting_group_key' => $setting_group->setting_group_key,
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
	* This function will add new Site Setting Group.
	*
	* @param array $setting_group setting_group contain record of setting group.
	*
	* @author Pawan Patidar
	* @return Insert ID of  Setting Group record.
	*/

	public function addSiteSettingGroup($setting_group)
	{
		$setting_group->id = NULL;
		$this->db->insert('setting_group', $setting_group);
		return $this->db->insert_id();
	}


	/**
	* This function will add new Site Setting Group.
	*
	* @param array $setting_group setting_group contain record of setting group.
	*
	* @author Pawan Patidar
	* @return Insert ID of Setting Group record.
	*/

	public function updateSiteSettingGroup($setting_group,$id)
	{
		return $this->db->update('setting_group', $setting_group, "id = {$id}");
	}




		
	/**
	* This function will check Site Settings exists or not.
	*
	* @param array $settings settings contain record of settings.
	*
	* @author Pawan Patidar
	* @return boot 0 = Settings does not exists, 1 = Settings Exist
	*/

	public function checkSiteSettingExist($setting,$site)
	{  
	

		$record = $this->db->where(array('setting_group_key' => $setting->setting_group_key,
												'setting_key' => $setting->setting_key,
												'site_id' => $site->id,
												'm_sub_domain' => (!empty($site->m_sub_domain) ? $site->m_sub_domain : NULL ),
												'global_setting' => '0'
												
				 			   ))
				->get('settings')
				->row();
			

			return $record;
	
	}
	
	
	/**
	* This function will add new Site Setting.
	*
	* @param array $setting setting contain record of setting.
	*
	* @author Pawan Patidar
	* @return Insert ID of setting record.
	*/

	public function addSiteSetting($setting)
	{

		$this->db->insert('settings', $setting);
		return $this->db->insert_id();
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

	public function updateSiteSetting($setting,$id)
	{
		return $this->db->update('settings', $setting, "id = {$id}");
	}


    
	/**
	* This will give All Domain for that application.
	*
	* @author Pawan Patidar
	* @return All Domain for desired application
	*/

	public function getAllDomains()
	{  
		return $this->db->where(array(
            'status' => '1'
            ))
            ->get('domains')
			->result();
    }


    /**
	* This will give All Available Domain for that application.
	*
	* @author Pawan Patidar
	* @return All Available Domain for desired application
	*/

	public function getAvailableDomains()
	{  
        $check_site_domain = $this->getSiteDomains();
        if (!empty($check_site_domain)) {
            $this->db->select('*');
            if (!empty($check_site_domain)) {
                $end = count($check_site_domain);
                $end_group = ($end - 1);
                foreach ($check_site_domain as $key => $check_domain) {
                    if ($key == '0') {
                        $this->db->group_start();
                    }
                    $this->db->where('domain!=', $check_domain->domain);
                    if ($key == $end_group) {
                        $this->db->group_end();
                    }
                }
            } 
            return $result= $this->db->get_where('domains',array(
				'status' => '1'
				))->result();
        

        }else{
		return $this->db->where(array(
            'status' => '1'
            ))
            ->get('domains')
			->result();
        }
    }
	


        /**
	* This will give All Available Domain for that application.
	*
	* @author Pawan Patidar
	* @return All Available Domain for desired application
	*/

	public function getSiteDomains()
	{  
     
		return $this->db->where(array(
            'sub_domain' => '',
            'domain!=' => ''
            ))
            ->get('sites')
			->result();
    }


    /**
	* This function will check Sub domains exists or not.
	*
	* @param array $where Sub domains contain record of domains.
	*
	* @author Pawan Patidar
	* @return boot 0 = Sub domains does not exists, 1 = Sub domains Exist
	*/

    function checkSubDomainExist($where) { 
     
        $this->db->where('domain',$where['domain']);
        $this->db->where('sub_domain',$where['sub_domain']);
        $records_count = $this->db->get('sites')->num_rows();
        if(!empty($records_count))
			return 1;
		else
			return 0;
    }







    /**
	* This will give Single Site for that application.
	*
	* @author Pawan Patidar
	* @return Single Site for desired application
	*/

	public function getSite($site_id)
	{  

		return $this->db->where('id',$site_id)
			->get('sites')
			->row();
	}

}
