<?php

if (!defined('BASEPATH'))

    exit('No direct script access allowed');

class Content_model extends CI_Model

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

    function search_seo_data_list($search_value,$offset = null, $limit = null)
    {

        $this->db->select('seo_data.*');
         if (isset($search_value) && !empty($search_value))
        {
            $this->db->group_start();
            $this->db->like('seo_data.content_type', $search_value);
            $this->db->group_end(); //close bracket
        }
        $this->db->where('seo_data.site_url!=',' ');
        $this->db->order_by('seo_data.created_by','desc');
        $this->db->limit($offset, $limit);
        return $result= $this->db->get_where('seo_data');  
    }

    function single_seo_data($search_value,$offset = null, $limit = null)
    {

        $this->db->select('seo_data.*');
         if (isset($search_value) && !empty($search_value))
        {
            $this->db->group_start();
            $this->db->like('seo_data.content_type', $search_value);
            $this->db->group_end(); //close bracket
        }
        $this->db->where('seo_data.site_url!=',' ');
        $this->db->order_by('seo_data.created_by','desc');
        $this->db->limit($offset, $limit);
        return $result= $this->db->get_where('seo_data');  
    }

    function scan_content_site($search_value)
    {
        $result = array();
        $last_scan = $this->last_site_scan();
      
        if(!empty($last_scan)){
            $this->db->select('slug.*');
            if (isset($search_value) && !empty($search_value))
            {
                $this->db->group_start();
                $this->db->like('slug.prefix', $search_value);
                $this->db->group_end(); //close bracket
            }
            $this->db->where('slug.slug!=',' ');
            $this->db->where('slug.created_at >',$last_scan->created_at);
            return $result = $this->db->get_where('slug');
             
        }
        return $result;
    
    }


    function last_site_scan()
    {
       return $this->db->order_by('created_at','desc')->get('scan_site')->row();
    }

    function add_seo_data($contents_data=array(),$scan_id)
    {

        if(!empty($contents_data)){
            $languages = $this->get_data('site_languages','L');
            foreach ($languages as $language) { 
                foreach ($contents_data as $content_data) {
                    $seo_data['scan_id'] = $scan_id;
                    $seo_data['content_type'] = $content_data->prefix;
                    $seo_data['site_url'] = base_url().(!empty($language->language_code) ? $language->language_code : 'en').'/'.$content_data->prefix.'/'.$content_data->slug;
                    $this->db->insert('seo_data',$seo_data);
                }
            }
        }
    }

    function get_http_code($url) {
        $handle = curl_init($url);
        curl_setopt($handle,  CURLOPT_RETURNTRANSFER, TRUE);
        $response = curl_exec($handle);
        $httpCode = curl_getinfo($handle, CURLINFO_HTTP_CODE);
        curl_close($handle);
        return $httpCode;         
    }  

    // function get_http_page_time($url) {
    //     $ch = curl_init($url); 
    //     $info = curl_getinfo($ch); 
    //     curl_close($ch);
    //     return $info['total_time'];
    // }

    function get_http_page_time($url) {
        $total = 0;
        $http_code = $this->get_http_code($url);
        if($http_code <= 400){
        $start = microtime(true);

        $homepage = file_get_contents($url);
    
        $total += microtime(true)-$start;
     
        preg_match_all('/src=(["\']?)([^\1]+?)\1/m', $homepage, $result, PREG_PATTERN_ORDER);

        $result = $result[2];
    
        foreach($result as $src)
        {
            $start = microtime(true);
            @file_get_contents($src);
            $total += microtime(true)-$start;
        }
        }
        return $total;
    }

    function search_keyword_webpage($target_url,$key) {
        $contents = file_get_contents($target_url);
        return substr_count($contents,$key);
    }
    
    function get_file_contents($target_url) {
        $contents = file_get_contents($target_url);
        return $contents;
    }
    
    function search_common_keyword($file_contents,$keyword){
        $keyword = strtolower(preg_replace('/[^A-Za-z0-9-]+/', '-', $keyword));
        $contents = strtolower(preg_replace('/[^A-Za-z0-9-]+/', '-', $file_contents));
        return substr_count($contents,$keyword);
    }

    function search_url_short($slug){
        return strlen($slug);
 
    }

    function match_Keyword_first_title($slug,$prefix,$keyword){
      
        $keyword = strtolower(preg_replace('/[^A-Za-z0-9-]+/', '', $keyword));
        $slug_details = $this->db->where('slug',$slug)->where('prefix',$prefix)->get('slug')->row();
        if($prefix == 'blog'){
            $blog_details = $this->db->where('id',$slug_details->table_id)->get('blogs')->row();
            if(!empty($blog_details->blog_title)){
                $blog_title = strtolower(preg_replace('/[^A-Za-z0-9-]+/', '',strip_tags($blog_details->blog_title)));
                return substr_count(substr($blog_title, 0, 160),$keyword);
            }else{
                return 0; 
            }
        }else if($prefix == 'certificate'){
            $certificate_details = $this->db->where('id',$slug_details->table_id)->get('certificates')->row();
            if(!empty($certificate_details->certificate_name)){
                $certificate_title = strtolower(preg_replace('/[^A-Za-z0-9-]+/', '',strip_tags($certificate_details->certificate_name)));
                return substr_count(substr($certificate_title, 0, 160),$keyword);
            }else{
                return 0; 
            }
        }else if($prefix == 'category'){
            $category_details = $this->db->where('id',$slug_details->table_id)->get('product_categories')->row();
            if(!empty($category_details->category_name)){
                $category_title = strtolower(preg_replace('/[^A-Za-z0-9-]+/', '',strip_tags($category_details->category_name)));
         
                return substr_count(substr($category_title, 0, 160),$keyword);
            }else{
                return 0; 
            }
        }else if($prefix == 'page'){
            $page_details = $this->db->where('id',$slug_details->table_id)->get('page')->row();
            if(!empty($page_details->title)){
                $page_title = strtolower(preg_replace('/[^A-Za-z0-9-]+/', '',strip_tags($page_details->title)));
                return substr_count(substr($page_title, 0, 160),$keyword);
            }else{
                return 0; 
            }
        }else if($prefix == 'testimonial'){
            $testimonial_details = $this->db->where('id',$slug_details->table_id)->get('testimonials')->row();
            if(!empty($testimonial_details->testimonial)){
                $testimonial_title = strtolower(preg_replace('/[^A-Za-z0-9-]+/', '',strip_tags($testimonial_details->testimonial)));
                return substr_count(substr($testimonial_title, 0, 160),$keyword);
            }else{
                return 0; 
            }
        }else{
         return 0;   
        }
    }

    function match_Keyword_first_description($slug,$prefix,$keyword){
        $keyword = strtolower(preg_replace('/[^A-Za-z0-9-]+/', '', $keyword));
        $slug_details = $this->db->where('slug',$slug)->where('prefix',$prefix)->get('slug')->row();
        if($prefix == 'blog'){
            $blog_details = $this->db->where('id',$slug_details->table_id)->get('blogs')->row();
            if(!empty($blog_details->description)){
                $blog_description = strtolower(preg_replace('/[^A-Za-z0-9-]+/', '',strip_tags($blog_details->description)));
         
                return substr_count(substr($blog_description, 0, 160),$keyword);
            }else{
                return 0; 
            }
        }else if($prefix == 'certificate'){
                return 0; 
        }else if($prefix == 'category'){
            $category_details = $this->db->where('id',$slug_details->table_id)->get('product_categories')->row();
            if(!empty($category_details->category_description)){
                $category_description = strtolower(preg_replace('/[^A-Za-z0-9-]+/', '',strip_tags($category_details->category_description)));
         
                return substr_count(substr($category_description, 0, 160),$keyword);
            }else{
                return 0; 
            }
        }else if($prefix == 'page'){
            $page_details = $this->db->where('id',$slug_details->table_id)->get('page')->row();
            if(!empty($page_details->description)){
                $page_description = strtolower(preg_replace('/[^A-Za-z0-9-]+/', '',strip_tags($page_details->description)));
                return substr_count(substr($page_description, 0, 160),$keyword);
            }else{
                return 0; 
            }
        }else if($prefix == 'testimonial'){
                return 0; 
        }else{
         return 0;   
        }
    }

    function match_image($file_contents){
        $contents = file_get_contents($file_contents);
        preg_match_all('/<img[^>]+>/i',$contents, $result); 
        if(!empty($result[0])){
            return count($result);
        }else{
            return 0;
        }
       
    }

    function match_video($file_contents){
        $contents = file_get_contents($file_contents);
        preg_match_all('/<iframe[^>]+>/i',$contents, $result); 
        if(!empty($result[0])){
            return count($result);
        }else{
            return 0;
        }
    }

    function match_image_with_attribute($file_contents,$keyword){
        $contents = file_get_contents($file_contents);
        preg_match_all('/<img[^>]+>/i',$contents, $result); 
        if(!empty($result[0])){
            $img = array();
            foreach( $result[0] as $img_tag)
            {
                preg_match_all('/(alt|title|src)=("[^"]*")/i',$img_tag, $img[$img_tag]); 
            }
        }else{
            return 0;
        }
       
    }

    function match_intarnal_extarnal_link_attribute($file_contents){
        $contents = file_get_contents($file_contents);
        preg_match_all('/<a[^>]+>/i',$contents, $result); 
        if(!empty($result[0])){
            $links =array();
            foreach( $result[0] as $key => $link_tag)
            {
                preg_match_all('/(href)=("[^"]*")/i',$link_tag, $links[$key]); 
                 
            }
            if(!empty($links)){
                $internal_count = 0;
                $external_count = 0;
                $failure_count = 0;
                foreach ($links as $link) {
                    if(!empty($link[0][0])){
                        $f_link_count = substr_count($link[0][0],'http');
                        if(!empty($f_link_count)){
                        $link_count = substr_count($link[0][0],base_url());
                        $internal_count += (!empty($link_count) ? 1 : 0);
                        $external_count += (empty($link_count) ? 1 : 0);
                        }
                    }
                }
                $link_data['internal_count'] = $internal_count;
                $link_data['external_count'] = $external_count;

                return $link_data;
            }else{
                return 0;
            }
    
        }else{
            return 0;
        }
     
    }

    function match_heading_attribute_keyword($file_contents){
        $pattern = "/<h3>(.*?)<\/h3>/";
        preg_match_all($pattern, $file_contents, $matches);
        return  count($matches[1]);
    }

}
