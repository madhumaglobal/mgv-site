<?php

if (!defined('BASEPATH'))

    exit('No direct script access allowed');

class Color_scheme_model extends CI_Model

{
    function __construct()
    {
        parent::__construct();

    }


    /**
     * This function get color scheme record.
     *
     * @param integer $site_id  site_id contain site_id of color scheme which will be get.
     * @param array   $search_value  search_value contain search_value of color scheme which will be fillter color scheme.
     * @param integer $offset offset contain offset of color scheme which will be get color scheme starting id.
     * @param integer $limit limit contain limit of color scheme which will be get color scheme one page limit.
     * 
     * @author Pawan Patidar
     * @return data of color scheme record
    */

    function colorSchemeList($site_id)
    {   
           $result= $this->db->get_where('color_schemes');  
           return $result;
    }



    /**
     *  This function will Add of Language
     *
	 * @param array $scheme_details scheme contain record of Scheme Details.
     *
     * @author  Pawan Patidar
     * @return This will return Added Scheme Details.
    */ 

    function addColorScheme($scheme_details) {

		$this->db->insert('color_schemes', $scheme_details);
		return $this->db->insert_id();

    }


    /**
	* This will give single Color Scheme for that application.
	*
    * @param int $id scheme contain record of id.
    *
	* @author Pawan Patidar
	* @return All Color Scheme for desired application
	*/

    function getColorScheme($id)
    {
      
        return $result= $this->db->get_where('color_schemes',array('id'=>$id))->row();  
    }


	/**
	* This function will update color scheme Data.
	*
	* @param int $id  id update record of color scheme Data.
	* @param array $color_scheme_data  color scheme Data contain record of color scheme Data.
	*
	* @author Pawan Patidar
	* @return Insert ID of color scheme Data record.
	*/

	public function updateColorSchemes($id,$color_scheme_data)
	{
		return $this->db->update('color_schemes', $color_scheme_data, "id = {$id}");
	}


    /**
     * This function reset Default Color Scheme setting by site.
     *
     * @param integer $site_id site_id id of Default Color Scheme Setting which will be get record.
     * 
     * @author Pawan Patidar
     * @return data of reset Default Color Scheme Setting
    */

    function resetDefaultColorSchemeSettingdata($site_id)
    {
       return $this->db->update('color_schemes',array('default_color_scheme'=>'0'), "site_id = {$site_id}");
    }



    /**
	* This function will update color scheme Status Data.
	*
	* @param int $id  id update record of color scheme Status Data.
	* @param array $component_status  component_status Data contain record of component_status Data.
	*
	* @author Pawan Patidar
	* @return Insert ID of component status Data record.
	*/

	public function updateColorSchemesStatus($id,$component_status)
	{
		return $this->db->update('color_schemes', $component_status, "id = {$id}");
	}

}