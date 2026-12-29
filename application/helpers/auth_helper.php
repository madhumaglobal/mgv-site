<?php defined('BASEPATH') OR exit('No direct script access allowed');

function redirectVendorNotLogin()
{
	$QM =& get_instance();
	if ($QM->session->userdata('vendor_login') != 'yes')
    {
    	redirect(site_url('auth'));
    }
}

function redirectStaffNotLogin()
{
	$QM =& get_instance();
	$user_type_login = $QM->session->userdata('user_login');
	$return_to = !empty($_SERVER['MGV_PUBLIC_URI']) ? $_SERVER['MGV_PUBLIC_URI'] : (isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '');
	if (!empty($user_type_login)) 
	{
		$checkStaffUserType = checkStaffUserType($user_type_login);
		if (($user_type_login != $checkStaffUserType->user_type_key))
		{	
			redirect(site_url('auth?redirect_to='.base_url($return_to)));
		}
	}
	else
	{
		redirect(site_url('auth?redirect_to='.base_url($return_to)));
	}
}

function redirectMainSiteNotLogin($m_subdomain)
{
	$QM =& get_instance();
	if (($m_subdomain != DEFAULT_QM_SUBDOMAIN))
    {
    	redirect(site_url('auth'));
    }
}

function setUserTypeSession($user_type)
{
	$QM =& get_instance();
	$checkStaffUserType = checkStaffUserType($user_type);
	if (!empty($checkStaffUserType) && ($user_type == $checkStaffUserType->user_type_key)) {

		$QM->session->set_userdata('user_login', $user_type);
	}
	else
	{
		$QM->session->unset_userdata('user_login','');
	}
}

function redirectCustomerNotLogin()
{
	$QM =& get_instance();
	if ($QM->session->userdata('customer_login') != 'yes')
    {
    	redirect(site_url('auth'));
    }
}

function checkStaffUserType($user_type)
{
	$QM =& get_instance();
	return $QM->db->where('user_type_key',$user_type)
				->where('staff','1')
				->where('allow_login','1')
				->get('user_types')
				->row();
}

function checkCustomerUserType($user_type)
{
	$QM =& get_instance();
	return $QM->db->where('user_type_key',$user_type)
				->where('customer','1')
				->where('allow_login','1')
				->get('user_types')
				->row();
}


function getCustomerUserType()
{
	$QM =& get_instance();
	$user_type = $QM->db->where('customer','1')
				->get('user_types')
				->row();
	return (!empty($user_type->user_type_key) ? $user_type->user_type_key : '' );
}

function checkLicenseLog()
{
	$currunt_date = date('Y-m-d');
	$QM =& get_instance();
	$license_details = $QM->db->get('licenses')->row();
	if (!empty($license_details)) 
	{
		$check_license_log = $QM->db->where('date',$currunt_date)->get('license_check_log')->row();

		if (empty($check_license_log)) 
		{

			

			//API URL
			$url = QM_MANAGER_API_END_POINT.'/api/License/getlicensedetails';
			//API key
			$LicenseKey =  $license_details->license_key;
		
			//Auth credentials
			$username = QM_MANAGER_USERNAME;
			$password = QM_MANAGER_PASSWORD;
		
			//create a new cURL resource
			$ch = curl_init($url);
			curl_setopt($ch, CURLOPT_POST, 1);
			curl_setopt($ch, CURLOPT_TIMEOUT, 30);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER,1);
			curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
			curl_setopt($ch, CURLOPT_HTTPHEADER, array("qm-api-key: " . $LicenseKey));
			curl_setopt($ch, CURLOPT_USERPWD, "$username:$password");
			
			
			$result = curl_exec($ch);

			
			//close cURL resource
			curl_close($ch);
		
			$decode_result = json_decode($result,true);

			if (!empty($decode_result['data']['end_date'])) 
			{
				$QM->db->insert('license_check_log',array('license_key' => $license_details->license_key,'date' => $currunt_date));
				$QM->db->update('licenses', array('start_date'=>$decode_result['data']['start_date'],'end_date'=>$decode_result['data']['end_date']));
			}
					
		}

	}
	
}

function mgv_hash_password($password)
{
	return password_hash((string) $password, PASSWORD_BCRYPT);
}

/**
 * Checks a password against a bcrypt hash or the legacy salted MD5 format.
 */
function mgv_verify_password($password, $stored)
{
	$password = (string) $password;
	$stored = (string) $stored;
	if ($stored === '')
	{
		return FALSE;
	}

	if (mgv_password_needs_upgrade($stored))
	{
		$parts = explode(':', $stored, 2);
		return hash_equals($stored, md5($parts[1].$password).':'.$parts[1]);
	}

	return password_verify($password, $stored);
}

function mgv_password_needs_upgrade($stored)
{
	return preg_match('/^[a-f0-9]{32}:.+$/', (string) $stored) === 1;
}
?>
