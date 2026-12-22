<?php

(defined('BASEPATH')) OR exit('No direct script access allowed');

class Taxonomy extends MY_Controller {

    function __construct() {
        parent::__construct();
        redirectStaffNotLogin();
        $this->load->database();
    }

    /**
     * Taxonomy types are fixed as Categories and Tags for each content type.
     * Old taxonomy-management URLs redirect to the content list.
     */
    function list_taxonomy($m_subdomain, $module_key, $content_type_key)
    {
        redirect(site_url('qm/site/'.$m_subdomain.'/cms/'.strtolower($content_type_key)));
    }

    function add_taxonomy($m_subdomain, $module_key, $content_type_key)
    {
        redirect(site_url('qm/site/'.$m_subdomain.'/cms/'.strtolower($content_type_key)));
    }

    function edit_taxonomy($m_subdomain, $module_key, $content_type_key, $id)
    {
        redirect(site_url('qm/site/'.$m_subdomain.'/cms/'.strtolower($content_type_key)));
    }

    function delete_taxonomy($m_subdomain, $module_key, $content_type_key, $id)
    {
        redirect(site_url('qm/site/'.$m_subdomain.'/cms/'.strtolower($content_type_key)));
    }

}
