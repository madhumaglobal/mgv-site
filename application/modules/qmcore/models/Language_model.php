<?php

if (!defined('BASEPATH'))

exit('No direct script access allowed');

class Language_model extends CI_Model

{
    function __construct()
    {
        parent::__construct();

    }


    /**
     * This function add Language record.
     *
     * @param array   $data data contain all the data which will be added to record.
     * 
     * @author Pawan Patidar
     * @return id of added Language
    */

    function AddLanguage($data)
    {   
        $this->db->insert('site_languages',$data);
        return $this->db->insert_id();
    }


    /**
     * This function delete Language record.
     *
     * @param integer $language_key language_key contain language code of Language which will be delete.
     * @param integer $site_id site_id contain id of Language which will be delete.
     * 
     * @author Pawan Patidar
     * @return true and false of delete Language
    */

    function DeleteLanguage($language_key,$site_id)
    {   
        return $this->db->where('language_code',$language_key)->where('site_id',$site_id)->delete('site_languages');
    }


    /**
     * This function get Language record.
     *
     * @param integer $site_id  site_id contain site_id of Language which will be get.
     * 
     * @author Pawan Patidar
     * @return data of Language record
    */

     function LanguageList($site_id)
     {   
        return $this->db->get_where('site_languages',array('site_id' => $site_id ));  
     }

    /**
     * This function get Site all Languages record.
     *
     * @author Pawan Patidar
     * @return data global Site all Languages 
    */

    function countSiteAllLanguages($site_id)
    {   
        return $this->db->get_where('site_languages',array('site_id' => $site_id))->num_rows();  
    }

    /**
     * This function get Site Language record.
     *
     * @author Pawan Patidar
     * @return data global Site Language 
    */

    function getLanguage($where=array())
    {   
        return $this->db->get_where('site_languages',$where)->num_rows();  
    }

    /**
	* This function will update language.
	*
	* @param int $id id update record of language Data.
	* @param array $color_scheme_data  color scheme Data contain record of color scheme Data.
	*
	* @author Pawan Patidar
	* @return Insert ID of color scheme Data record.
	*/

    public function UpdateSiteLanguage($id,$language_details)
	{
		return $this->db->update('sites',array('language' => $language_details['language_code']), "id = {$id}");
	}

}
