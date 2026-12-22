<?php
if (!defined('BASEPATH'))

    exit('No direct script access allowed');

class Web_model extends CI_Model

{
    function __construct()
    {
        parent::__construct();

    }

    /**
     * This function get slug data record.
     *
     * @author Pawan Patidar
     * @return data slug data
    */

   

    function generateSlugData($site_id,$search_value)
    {
    
        $url_display = array();
        $url = array();
        if (!empty($search_value['path'])) {
            $path = explode('/',$search_value['path']);
            $path = end($path);
        }
        if (!empty($_POST['language'])) {
            $this->db->select('*');
            $this->db->where('slug.site_id',$site_id);
                if (!empty($search_value['content_type']) || !empty($search_value['path']))
                {
                    $this->db->group_start();
                    if (!empty($search_value['content_type'])) {
                    $this->db->like('slug.prefix', $search_value['content_type']);
                    }
                    if (!empty($path)) {
                        $this->db->or_like('slug.slug', $path);
                    }
                    $this->db->group_end();
                }
            $slug_data= $this->db->get_where('slug')->result();  

                
            $url_display[] = (isset($_SERVER['HTTPS']) ? "https://" : "http://").getSiteurlBySiteId($site_id).'/'.(!empty($search_value['language']) ? $search_value['language'] : '' );
            $url[] =  (!empty($search_value['language']) ? $search_value['language'] : '' );


            $url_display[] = (isset($_SERVER['HTTPS']) ? "https://" : "http://").getSiteurlBySiteId($site_id).'/'.(!empty($search_value['language']) ? $search_value['language'] : '' ).'/blogs';
            $url[] =  (!empty($search_value['language']) ? $search_value['language'] : '' ).'/blogs';

            $url_display[] = (isset($_SERVER['HTTPS']) ? "https://" : "http://").getSiteurlBySiteId($site_id).'/'.(!empty($search_value['language']) ? $search_value['language'] : '' ).'/products';
            $url[] =  (!empty($search_value['language']) ? $search_value['language'] : '' ).'/products';

            $url_display[] = (isset($_SERVER['HTTPS']) ? "https://" : "http://").getSiteurlBySiteId($site_id).'/'.(!empty($search_value['language']) ? $search_value['language'] : '' ).'/services';
            $url[] =  (!empty($search_value['language']) ? $search_value['language'] : '' ).'/services';


            foreach ($slug_data as $slug) {
                if ($slug->slug != 'homepage' && $slug->slug != 'blogs' && $slug->slug != 'brands' && $slug->slug != 'products' && $slug->slug != 'home' && $slug->slug != 'blog'  && $slug->slug != 'product' && $slug->slug != 'brand' && $slug->prefix != 'content'  && $slug->prefix != 'brand'&& $slug->prefix != 'category') {
                $url_display[] =  (isset($_SERVER['HTTPS']) ? "https://" : "http://").getSiteurlBySiteId($site_id).'/'.(!empty($search_value['language']) ? $search_value['language'] : '' ).'/'.$slug->prefix.'/'.$slug->slug;
                $url[] =  (!empty($search_value['language']) ? $search_value['language'] : '' ).'/'.$slug->prefix.'/'.$slug->slug;
                }
            } 
        }
        return array($url,$url_display);
       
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
       $this->db->select('*');
       $this->db->where('site_id',$site_id);
       $result= $this->db->get_where('site_languages');  
       
       if (!empty($result->num_rows())) 
       {
            return $result->result();
       }
       else
       {

           $result= $this->db->get_where('site_languages');  
            return $result->result();
       
       }
    }



    /**
     * This function get Language record.
     *
     * @param integer $site_id  site_id contain site_id of Language which will be get.
     * 
     * @author Pawan Patidar
     * @return data of Language record
    */

    function contentTypesList($site_id)
    {   
       $this->db->select('*');
       $this->db->where('content_types.site_id',$site_id);
       return $this->db->get_where('content_types')->result();  
       

    }

}
