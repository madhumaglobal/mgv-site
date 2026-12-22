<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Email_setting_model extends CI_Model {

    function __construct() {
        parent::__construct();
       // $this->load->database();
    }


	/**
	* This function will add new Mailer Option.
	*
	* @param array $mailer_option_data mailer_option_data contain record of mailer option.
	*
	* @author Pawan Patidar
	* @return Insert ID of Mailer Option record.
	*/

	public function addMailerOption($mailer_option_data)
	{
		$mailer_option_data['id'] = NULL;
		$this->db->insert('mailer_options', $mailer_option_data);
		return $this->db->insert_id();
	}

	/**
	* This function will update Mailer Option Data.
	*
	* @param int $id  id update record of mailer option Data.
	* @param array $mailer_option_data  mailer option data contain record of mailer option Data.
	*
	* @author Pawan Patidar
	* @return Update of Mailer Option Data record.
	*/

	public function updateMailerOption($mailer_option_data,$id)
	{
		return $this->db->update('mailer_options', $mailer_option_data, "id = {$id}");
	}

    	/**
	* This function will update mailer Data.
	*
	* @param int $id  id update record of Content Type Data.
	* @param array $mailer_data  mailer data Data contain record of mailer data.
	*
	* @author Pawan Patidar
	* @return Update of mailer Data record.
	*/

	public function updateMailer($mailer_data,$id)
	{
		return $this->db->update('mailers', $mailer_data, "id = {$id}");
	}


	/**
	* This function will check Mailer Option exists or not.
	*
	* @param array $mailer_key mailer contain record of mailer.
	*
	* @author Pawan Patidar
	* @return boot 0 = mailer_key does not exists, 1 = mailer_key Exist
	*/

	public function checkMailerOptionExist($mailer_key,$option_key)
	{  
	
		$records_count = $this->db->where(array('mailer_key' => $mailer_key,
							   'm_option_key' => $option_key
				 			   ))
				->get('mailer_options')
				->row();
				
	
		if(!empty($records_count))
			return $records_count;
		else
			return 0;
	}



	/**
	* This will give All Mailer List for that Mailer List.
	*
	* @author Pawan Patidar
	* @return All Sites for desired Mailer List
	*/

	public function getMailerList()
	{  
		return $this->db->where(array('status' => 1))
				->get('mailers')
				->result();
	}


	/**
	* This will give All Mailer Option List for that Mailer Option List.
	*
	* @author Pawan Patidar
	* @return All Sites for desired Mailer Option List
	*/

	public function getMailerOptions($mailer_key)
	{  
		return $this->db->where(array('mailer_key' => $mailer_key))
				->get('mailer_options')
				->result();
	}

    /**
	* This will give All Mailer List for that Mailer List.
	*
	* @author Pawan Patidar
	* @return All Sites for desired Mailer List
	*/

	public function getFirstMailer()
	{  
		return $this->db->get('mailers')
				->row();
	}

	/**
	* This will give All Mailer List for that Mailer List.
	*
	* @author Pawan Patidar
	* @return All Sites for desired Mailer List
	*/

	public function getMailer($mailer_key)
	{  
		return $this->db->where(array('mailer_key' => $mailer_key))
				->get('mailers')
				->row();
	}

}





