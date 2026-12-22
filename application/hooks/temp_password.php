<?php
class Temp_Password_Check{
    public function check_temp_password(){
        $ci =& get_instance();
        check_site_id();
        if (!empty($_SESSION['id']) && !empty($_SERVER['REDIRECT_URL'])) 
        { 
            if (base_url($_SERVER['REDIRECT_URL']) == site_url('qm/site/'.get_m_subdomain($_SESSION['site_id']).'/dashboard')) 
            {
               
                $getUserDetails = $ci->db->where('id',$_SESSION['id'])->get('users')->row();
             
                if (!empty($getUserDetails->temp_pass)) 
                {
               
                    redirect(site_url('qm/site/'.get_m_subdomain($_SESSION['site_id']).'/change-password'));
                }

            }
    
        }
    }
}

?>
