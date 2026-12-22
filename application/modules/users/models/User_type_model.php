<?php

if (!defined('BASEPATH'))

    exit('No direct script access allowed');

class User_type_model extends CI_Model

{

    function __construct()
    {
        parent::__construct();

    }
   
    function addUserType($data)
    {
         $this->db->insert('user_types', $data);
         return $this->db->insert_id();
    }


    /**
     * This function get User Type record.
     *
     * @param array   $search_value  search_value contain search_value of User Type which will be fillter User Type.
     * @param integer $offset offset contain offset of User Type which will be get User Type starting id.
     * @param integer $limit limit contain limit of User Type which will be get User Type one page limit.
     * 
     * @author Pawan Patidar
     * @return data of User Type record
    */


    function UserTypeList($site_id,$search_value=array())
    {
        $this->db->select('user_types.*');
        $this->db->where('user_types.site_id',$site_id);
        if (isset($search_value['search_value']) && !empty($search_value['search_value']))
        {
            $this->db->group_start();
            $this->db->like('user_types.user_type_key', $search_value['search_value']);
            $this->db->group_end(); //close bracket
        }
        $this->db->order_by('user_types.id');
        return $result = $this->db->get('user_types');
    }



    /**
	* This function will update user type Status Data.
	*
	* @param int $id  id update record of Content  user type Status Data.
	* @param array $user_type_status  user_type_status Data contain record of user_type_status Data.
	*
	* @author Pawan Patidar
	* @return Insert ID of  user type status Data record.
	*/

	public function updateUserTypeStatus($id,$user_type_status)
	{
		return $this->db->update('user_types', $user_type_status, "id = {$id}");
	}

    /**
     * This function get User Type record.
     *
     * @param array   $search_value  search_value contain search_value of User Type which will be fillter User Type.
     * @param integer $offset offset contain offset of User Type which will be get User Type starting id.
     * @param integer $limit limit contain limit of User Type which will be get User Type one page limit.
     * 
     * @author Pawan Patidar
     * @return data of User Type record
    */


    function checkUniquePrefixSufix($user_number_unique_data,$site_id,$id='0')
    {
        $this->db->select('user_types.*');
        $this->db->where('user_types.site_id',$site_id);
        $this->db->where('user_types.prefix',$user_number_unique_data['prefix']);
        $this->db->where('user_types.suffix',$user_number_unique_data['suffix']);
        if (!empty($id)) {
            $this->db->where('user_types.id !=',$id);
        }
        return $result = $this->db->get('user_types')->num_rows();

    }


    /**
     * This function get data List and single record.
     *
     * @param string $table  table contain table of List which will be get.
     * @param string $Type  Type contain Type 
     * @param array   $option  option contain option of option which will be fillter Page.
     * 
     * @author Pawan Patidar
     * @return data of List record
    */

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


    function updateUserType($id,$data)
    {
       return $this->db->update('user_types', $data, "id = {$id}");
    }

}
