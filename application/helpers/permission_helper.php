<?php
defined('BASEPATH') OR exit('No direct script access allowed');

function is_action_allow($permission_key, $module_key = NULL)
{

	$ci = &get_instance();
	$ci->db->reset_query();
	$staff_id = $ci->session->userdata('id');
    	$user_details = $ci->db->where('id',$staff_id)->where('is_admin','1')->get('users')->row();

	if(!empty($user_details)){
		return true;
	}else{
        $ci->db->select('b.*');
        $ci->db->from('staff_role a');
        $ci->db->join('role_permissions b', 'b.role_id = a.role_id','left');
        $ci->db->join('permissions c', 'c.id = b.permission_id','left');
        $ci->db->where('a.staff_id',$staff_id);
		if (!empty($module_key)) 
		{
        	$ci->db->where('c.module_key',$module_key);
		}
        $ci->db->where('c.permission_key',$permission_key);
        $ci->db->where('b.status','1');
        $query =$ci->db->get();      

		if($query->num_rows() > 0){
			return true;
		}else {
			return false;
		}
	}
}




function is_action_allow_array($permission_key = array(), $module_key = NULL)
{
    $ci = &get_instance();
	$ci->db->reset_query();
	$staff_id = $ci->session->userdata('id');
	$user_details = $ci->db->where('id',$staff_id)->where('is_admin','1')->get('users')->row();
	if(!empty($user_details))
	{
		return true;
	}
	else
	{
        $ci->db->select('b.*');
        $ci->db->from('staff_role a');
        $ci->db->join('role_permissions b', 'b.role_id = a.role_id','left');
        $ci->db->join('permissions c', 'c.id = b.permission_id','left');
        $ci->db->where('a.staff_id',$staff_id);
		if (!empty($module_key)) 
		{
        $ci->db->where('c.module_key',$module_key);
		}
        $ci->db->where_in('c.permission_key',$permission_key);
        $ci->db->where('b.status','1');
        $query =$ci->db->get();      

		if($query->num_rows() > 0)
		{
			return true;
		}
		else 
		{
			return false;
		}
	}

}
?>
