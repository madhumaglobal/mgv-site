<?php

if (!defined('BASEPATH'))

    exit('No direct script access allowed');

class License_model extends CI_Model

{

    function __construct()
    {
        parent::__construct();

    }

    /**
	* This function will update License Data.
	*
	* @param int $id  id update record of License  License Data.
	* @param array $license_data  license Data contain record of license Data.
	*
	* @author Pawan Patidar
	* @return Update  license Data record.
	*/

	public function updateLicenseData($id,$license_data)
	{
		return $this->db->update('licenses', array('email_id'=>$license_data['email_id'],'license_key'=>$license_data['license_key'],'start_date'=>$license_data['start_date'],'end_date'=>$license_data['end_date'],'license_type'=>$license_data['license_type'],'ip_address'=>$license_data['ip_address'] ), "id = {$id}");
	}

	/**
	* This function will Add License Data.
	*
	* @param array $license_data license Data contain record of license Data.
	*
	* @author Pawan Patidar
	* @return Add license Data record.
	*/
	public function addLicenseData($license_data)
	{
		$this->db->insert('licenses', array('email_id'=>$license_data['email_id'],'license_key'=>$license_data['license_key'],'start_date'=>$license_data['start_date'],'end_date'=>$license_data['end_date'],'license_type'=>$license_data['license_type'],'ip_address'=>$license_data['ip_address']));
		return $this->db->insert_id();
	}

	/**
	* This function will check License Key exists or not.
	*
	* @author Pawan Patidar
	* @return boot 0 = License key  does not exists, 1 = License key
	*/

    function checkLicenseKey() 
	{ 
		if (!empty($_SESSION['id'])) 
        {
            $check_license = $this->getLicenseData();

			if (!empty($check_license)) 
            {
    
				if (!empty($check_license->license_key)) 
				{

					if (!empty($check_license->end_date)) 
					{
					
						if ($check_license->end_date > date('Y-m-d')) 
						{

							return true;

						}
						else
						{
							return false;
						}
					}
					else
					{
						return false;
					}
				}
				else
				{
					return false;
				}      
            }
            else
            {
                return false;
            }
		}

    }

	/**
	* This will give License for that application.
	*
	* @author Pawan Patidar
	* @return License for desired application
	*/

	function getLicenseData()
    {
        return $this->db->get_where('licenses')->row();  
    }

}
