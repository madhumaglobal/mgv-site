<?php

if (!defined('BASEPATH'))

    exit('No direct script access allowed');

class Notification_model extends CI_Model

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


    /**
     * This function get Page List record.
     *
     * @param integer $default_site  default_site contain default_site of Page List which will be get.
     * @param array   $search_value  search_value contain search_value of Page which will be fillter Page.
     * @param integer $offset offset contain offset of Page which will be get Page starting id.
     * @param integer $limit limit contain limit of Page which will be get Page one page limit.
     * 
     * @author Pawan Patidar
     * @return data of Page List record
    */

    function getNotificationList($default_site,$search_value,$offset = null, $limit = null)
    {
        $this->db->select('notifications.*');
        $this->db->where('notifications.site_id', $default_site['site_id']);
        $this->db->limit($offset, $limit);
        return $this->db->get('notifications');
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


    /**
	* This function will add new notification.
	*
	* @param array $notification_data notification_data contain record of notification Type.
	*
	* @author Pawan Patidar
	* @return Insert ID of Notification record.
	*/

	public function addNotification($notification_data)
	{
		$this->db->insert('notifications', $notification_data);
		return $this->db->insert_id();
	}



    /**
     * This function get Notification user type List record.
     *
     * @param var $notification_id notification_id contain key of notification which will be get record.
     * @param var $site_id site_id contain key of site which will be get record.
     * 
     * @author Pawan Patidar
     * @return data of Notification user type List
    */

    function getNotificationUserType($notification_id,$site_id)
    { 
        return $result= $this->db->get_where('notification_user_type',array('notification_id'=>$notification_id,'site_id'=>$site_id))->result(); 
    }

    /**
     * This function get  user types List record.
     *
     * @param var $site_id site_id contain key of site which will be get record.
     * 
     * @author Pawan Patidar
     * @return data of  user type List
    */

    function getAllUserType($site_id)
    { 
        return $result= $this->db->get_where('user_types',array('site_id'=>$site_id))->result(); 
    }


        
    /**
	* This function will add new UserType list.
	*
	* @param array $user_type_data user_type_data contain record of UserType List.
	*
	* @author Pawan Patidar
	* @return Insert ID of UserType list record.
	*/

	public function addUserTypeKey($user_type_data)
	{
		$this->db->insert('notification_user_type', $user_type_data);
		return $this->db->insert_id();
	}




}
