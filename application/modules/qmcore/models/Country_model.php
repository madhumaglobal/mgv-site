<?php

if (!defined('BASEPATH'))

exit('No direct script access allowed');

class Country_model extends CI_Model

{
    function __construct()
    {
        parent::__construct();

    }


    /**
     * This function add country record.
     *
     * @param array   $data data contain all the data which will be added to record.
     * 
     * @author Pawan Patidar
     * @return id of added country
    */

    function AddCountries($data)
    {   
        $this->db->insert('site_country',$data);
        return $this->db->insert_id();
    }


   /**
     * This function delete country record.
     *
     * @param integer $id id contain id of country which will be delete.
     * @param integer $site_id site_id contain id of country which will be delete.
     * 
     * @author Pawan Patidar
     * @return true and false of delete country
    */

    function DeleteCountry($id,$site_id)
    {   
        return $this->db->where('country_id',$id)->where('site_id',$site_id)->delete('site_country');
    }


    /**
     * This function get country record.
     *
     * @param integer $site_id site_id contain site_id of country which will be get.
     * @param array   $search_value  search_value contain search_value of country which will be fillter country.
     * @param integer $offset offset contain offset of country which will be get country starting id.
     * @param integer $limit limit contain limit of country which will be get country one page limit.
     * 
     * @author Pawan Patidar
     * @return data of country record
    */
   
    function CountryList($site_id)
    {   
        return $this->db->group_by('id')->get_where('site_country',array('site_id' =>$site_id ));  
    }
 

}
