<?php

if (!defined('BASEPATH'))

    exit('No direct script access allowed');

class Report_model extends CI_Model

{
    function __construct()
    {
        parent::__construct();

    }

    function custom_query($query,$status=0)/*status 1 = delete*/
    {
      $data = $this->db->query($query);

      if(empty($status)) 
      {
        return $data->result_array();
      }
    }


    function getAllDates($startingDate, $endingDate)
    {
        $datesArray = [];

        $startingDate = strtotime($startingDate);
        $endingDate = strtotime($endingDate);
             
        for ($currentDate = $startingDate; $currentDate <= $endingDate; $currentDate += (86400)) {
            $date = date('Y-m-d', $currentDate);
            $datesArray[] = $date;
        }
  
        return $datesArray;
    }

	
	/**
	* This will give All Module List.
	*
	* @author Pawan Patidar
	* @return All Module List for desired application
	*/

	public function getModuleList()
	{  
        return $this->db->get('modules')
				->result();
    }

}
