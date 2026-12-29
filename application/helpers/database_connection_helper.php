<?php

/**
 * Host to redirect to when the request does not match the configured site.
 * Returns NULL when the request already targets the stored domain.
 */
function mgv_site_redirect_host($request_host, $parsed_domain, $stored_domain)
{
	$stored = strtolower(trim((string) $stored_domain));
	if ($stored === '')
	{
		return NULL;
	}

	$request = strtolower(trim((string) $request_host));
	$port = '';
	if (preg_match('/^(.+):(\d+)$/', $request, $match))
	{
		$request = $match[1];
		$port = ':'.$match[2];
	}

	$parsed = strtolower(preg_replace('/:\d+$/', '', (string) $parsed_domain));
	if ($stored === $request || $stored === $parsed)
	{
		return NULL;
	}

	return $stored.$port;
}

 function check_site_id(){
    $CI =& get_instance(); 
    $subdomains = $domain = $_SERVER['HTTP_HOST'];
    if(preg_match("/(?P<domain>[a-z0-9][a-z0-9\-]{1,63}\.[a-z\.]{2,6})$/i", $domain, $matches))
    {
        $domain = $matches['domain'];
    }
    $subdomains = rtrim(strstr($subdomains, $domain, true), '.');
  
    if(!empty($subdomains))
    {
        // echo $domain;
        // echo "<br>";
        // echo TOP_LEVEL_WILDCARD_DOMAIN;
        if(".".$domain == TOP_LEVEL_WILDCARD_DOMAIN)
        {
           
            $domain_user_site_data = $CI->db->where('m_sub_domain',$subdomains)->get('sites')->row();
        }
        else
        {
          
            $domain_user_site_data = $CI->db->where(array('sub_domain' => $subdomains, 'domain' => $domain))->get('sites')->row();
        }
    }
    else
    {
        if(".".$domain == TOP_LEVEL_WILDCARD_DOMAIN)
        {
          
            $domain_user_site_data = $CI->db->where('m_sub_domain','')->get('sites')->row();

       }
        else
        {
            
            $domain_user_site_data = $CI->db->where(array('sub_domain' => '', 'domain' => $domain))->get('sites')->row();
        }
    }
    

        if (empty($domain_user_site_data)) {
            $domain_user_site_data = $CI->db->where('main_site', 1)->get('sites')->row();
            if (empty($domain_user_site_data)) {
                $domain_user_site_data = $CI->db->order_by('id', 'asc')->get('sites')->row();
            }
            if (empty($domain_user_site_data)) {
                show_error('No site is configured in the database. Import the installer SQL and set the site domain.');
            }
            // Self-hosted installs should still load on localhost, IP addresses,
            // or a temporary domain before DNS is pointed at the server.
            $request_host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : '';
            $is_local_request = (bool) preg_match('/^(localhost|127\.0\.0\.1|\[::1\])(:[0-9]+)?$/i', $request_host);
            $redirect_host = mgv_site_redirect_host($request_host, $domain, (string) $domain_user_site_data->domain);
            if (!$is_local_request && $redirect_host !== NULL) {
                $is_https = (!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== 'off');
                redirect(($is_https ? "https://" : "http://").$redirect_host);
            }
        }
        $CI->session->set_userdata('site_id',$domain_user_site_data->id);
        $CI->session->set_userdata('m_sub_domain',$domain_user_site_data->m_sub_domain);
    


 }
