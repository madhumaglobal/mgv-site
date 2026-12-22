<?php

if (!defined('BASEPATH'))

    exit('No direct script access allowed');

class Web_home_model extends CI_Model

{
    function __construct()
    {
        parent::__construct();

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



    /**
	* This will Single Page Details for that site.
	*
    * @param string $slug slug contain slug of slug record.
    *
	* @author Pawan Patidar
	* @return single Page Details for desired Theme
	*/
    function getPageBySlug($slug,$preview_data)
    {
        $this->db->select('qm_content_v.*,images.upload_path,content_types.allow_comments,content_types.content_type_slug,content_types.content_format,content_types.content_template_key,content_types.allow_related_content,content_types.related_content_title,content_types.number_of_content,content_types.related_article_img_positon,content_types.related_articles_in_one_row,content_types.allow_related_article_excerpt,content_types.allow_helpful_flag_check,content_types.featured_img_bg_color,content_types.show_breadcrumbs,content_types.display_content_meta_values,content_types.allow_social_share,content_types.social_share_title,content_types.display_author_bio');
        $this->db->join('images', 'qm_content_v.featured_img = images.id','left');
        $this->db->join('content_types', 'qm_content_v.content_type_key = content_types.content_type_key','left');
        if (!empty($_SESSION['user_login']) && ($_SESSION['user_login'] == 'ADMIN' || $_SESSION['user_login'] == 'STAFF')){
            if (!empty($preview_data)){}else{$this->db->where('qm_content_v.status','1');}
        }
        else
        {
            $this->db->where('qm_content_v.status','1');
        }
        $this->db->where('qm_content_v.slug',$slug);
        if (!empty($_SESSION['m_sub_domain'])) 
        {
        $this->db->where('qm_content_v.m_sub_domain',$_SESSION['m_sub_domain']);
        }
        $this->db->where('qm_content_v.site_id',$_SESSION['site_id']);
        $this->db->where('content_types.site_id',$_SESSION['site_id']);
        return $this->db->get('qm_content_v')->row();

    }

    function getPageById($id, $preview_data)
    {
        $this->db->select('qm_content_v.*,images.upload_path,content_types.allow_comments,content_types.content_type_slug,content_types.content_format,content_types.content_template_key,content_types.allow_related_content,content_types.related_content_title,content_types.number_of_content,content_types.related_article_img_positon,content_types.related_articles_in_one_row,content_types.allow_related_article_excerpt,content_types.allow_helpful_flag_check,content_types.featured_img_bg_color,content_types.show_breadcrumbs,content_types.display_content_meta_values,content_types.allow_social_share,content_types.social_share_title,content_types.display_author_bio');
        $this->db->join('images', 'qm_content_v.featured_img = images.id','left');
        $this->db->join('content_types', 'qm_content_v.content_type_key = content_types.content_type_key','left');
        if (!empty($_SESSION['user_login']) && ($_SESSION['user_login'] == 'ADMIN' || $_SESSION['user_login'] == 'STAFF')){
            if (!empty($preview_data)){}else{$this->db->where('qm_content_v.status','1');}
        }
        else
        {
            $this->db->where('qm_content_v.status','1');
        }
        $this->db->where('qm_content_v.id', (int) $id);
        if (!empty($_SESSION['m_sub_domain'])) 
        {
        $this->db->where('qm_content_v.m_sub_domain',$_SESSION['m_sub_domain']);
        }
        $this->db->where('qm_content_v.site_id',$_SESSION['site_id']);
        $this->db->where('content_types.site_id',$_SESSION['site_id']);
        return $this->db->get('qm_content_v')->row();
    }


    /**
	* This will Home Page Details for that site.
	*
    *
	* @author Pawan Patidar
	* @return Home Page Details for desired site
	*/

    function getHomePage()
    {
        $this->db->select('qm_content_v.*,images.upload_path,content_types.allow_comments,content_types.content_type_slug,content_types.content_format,content_types.content_template_key,content_types.allow_related_content,content_types.related_content_title,content_types.number_of_content,content_types.related_article_img_positon,content_types.related_articles_in_one_row,content_types.allow_related_article_excerpt,content_types.allow_helpful_flag_check,content_types.featured_img_bg_color,content_types.show_breadcrumbs,content_types.display_content_meta_values,content_types.allow_social_share,content_types.social_share_title,content_types.display_author_bio');
        $this->db->join('images', 'qm_content_v.featured_img = images.id','left');
        $this->db->join('content_types', 'qm_content_v.content_type_key = content_types.content_type_key','left');
        $this->db->where('qm_content_v.homepage','1');
        if (!empty($_SESSION['user_login']) && ($_SESSION['user_login'] == 'ADMIN' || $_SESSION['user_login'] == 'STAFF')){  }else{
            $this->db->where('qm_content_v.status','1');
        }
        if (!empty($_SESSION['m_sub_domain'])) 
        {
        $this->db->where('qm_content_v.m_sub_domain',$_SESSION['m_sub_domain']);
        }
        $this->db->where('qm_content_v.site_id',$_SESSION['site_id']);
        $this->db->where('content_types.site_id',$_SESSION['site_id']);
        return $this->db->get('qm_content_v')->row();

    }

    /**
	* This will get Related Content Details for that site.
	*
    *
	* @author Pawan Patidar
	* @return Home get Related Content Details for desired site
	*/

    function getRelatedContent($content_type_key,$limit=8)
    {
        $selected_lang = get_lang();
        $this->db->select('qm_content_v.*,images.upload_path,content_types.content_type_slug');
        $this->db->join('images', 'qm_content_v.featured_img = images.id','left');
        $this->db->join('content_types', 'qm_content_v.content_type_key = content_types.content_type_key','left');
        if (!empty($_SESSION['user_login']) && ($_SESSION['user_login'] == 'ADMIN' || $_SESSION['user_login'] == 'STAFF')){  }else{
            $this->db->where('qm_content_v.status','1');
        }
        $this->db->group_start();
        $this->db->like('qm_content_v.tagged_lang',$selected_lang);
        $this->db->or_where('qm_content_v.tagged_lang',NULL);
        $this->db->group_end(); //close bracket
        $this->db->where('qm_content_v.m_sub_domain',$_SESSION['m_sub_domain']);
        $this->db->where('qm_content_v.site_id',$_SESSION['site_id']);
        $this->db->where('qm_content_v.status',1);
        $this->db->where('content_types.site_id',$_SESSION['site_id']);
        $this->db->where('content_types.content_type_key',$content_type_key);
        $this->db->limit($limit);
        return $this->db->get('qm_content_v')->result();
    }

    /**
	* This function will add Qm form Comment Data.
	*
	* @param array $form_data form_data contain record of Qm form Comment  Data.
	*
	* @author Pawan Patidar
	* @return Insert ID of Qm form form Data Comment record.
	*/

	public function addCommentFormData($form_data)
	{
		$this->db->insert('comments', $form_data);
		return $this->db->insert_id();
	}

    
    /**
	* This function will get Comment Data.
	*
	* @param array $form_data form_data contain record of Qm form Comment  Data.
	*
	* @author Pawan Patidar
	* @return Insert ID of get Comment Data record.
	*/

	public function getCommentData($content_id)
	{
		
        return $this->db->get_where('comments',array('content_id'=>$content_id,'status'=>'1','site_id'=>$_SESSION['site_id']))->result();
	}


    /**
	* This function will get Sitemap Index Data.
	*
	* @param array $form_data form_data contain record of Qm form Sitemap Index  Data.
	*
	* @author Pawan Patidar
	* @return Insert ID of get Sitemap Index Data record.
	*/

	public function getSiteMapIndexData()
	{
		
        return $this->db->get_where('content_types',array('allow_slug'=>1,'content_type_status'=>1,'site_id'=>$_SESSION['site_id']))->result();
	}



    /**
	* This function will get Sitemap Content Data.
	*
	* @param array $content_type content_type contain record of Qm form Sitemap Content  Data.
	*
	* @author Pawan Patidar
	* @return Insert ID of get Sitemap Content Data record.
	*/

	public function getSiteMapContentUrlData($content_type)
	{
        return $this->db->get_where('qm_content_v',array('status'=>1,'sitemap_index'=>1,'content_type_key'=>$content_type))->result();
	}

    /**
	* This function will check License Key exists or not.
	*
	* @author Pawan Patidar
	* @return boot 0 = License key  does not exists, 1 = License key
	*/

    function checkLicenseKey() 
	{ 

        $check_license = $this->getLicenseData();

        if (!empty($check_license)) 
        {

            if (!empty($check_license->license_key)) 
            {

                if (!empty($check_license->end_date)) 
                {
                
                    if ($check_license->end_date >= date('Y-m-d')) 
                    {

                        return true;

                    }
                    else
                    {
                        return false;
                    }
                }
                else
                {
                    return false;
                }
            }
            else
            {
                return false;
            }      
        }
        else
        {
            return false;
        }
	
    }
	
	/**
	* This will give License for that Comment.
	*
	* @author Pawan Patidar
	* @return for desired Comment
	*/

	function getContentComments($content_id)
    {
	return $this->db->get_where('comments',array('content_id' => $content_id,'status' => '1'))->result();  
    }

    /**
	* This will give License for that application.
	*
	* @author Pawan Patidar
	* @return License for desired application
	*/

	function getLicenseData()
    {
        return $this->db->get_where('licenses')->row();  
    }


    /**
     * This function get all content List record.
     *
     * @param var $content_type_key content_type_key contain id of content id which will be get record.
     * @param var $taxonomy_key taxonomy_key contain id of content id which will be get record.
     * 
     * @author Pawan Patidar
     * @return data of content total content List
    */

    function getContentTaxonomy($content_type_key,$taxonomy_key,$taxonomy_list_id)
    { 

        $this->db->select('qm_content_v.*,content_types.content_type_slug');
        $this->db->join('content_types','qm_content_v.content_type_key = content_types.content_type_key','left');
        $this->db->join('content_taxonomy','qm_content_v.id = content_taxonomy.content_id','inner');
        $this->db->where('content_taxonomy.taxonomy_key', $taxonomy_key);
        $this->db->where('content_taxonomy.taxonomy_list_id', $taxonomy_list_id);
        $this->db->where('qm_content_v.content_type_key', $content_type_key);
        return $this->db->get('qm_content_v')->result();
    }


        /**
     * This function get all Taxonomy List record.
     *
     * @param var $content_type_key content_type_key contain id of content id which will be get record.
     * 
     * @author Pawan Patidar
     * @return data of content total Taxonomy List
    */

    function getTaxonomyDetails($content_type_key)
    { 
        return $this->db->get_where('taxonomy',array('taxonomy.content_type_key' => $content_type_key))->row();
    }


    /**
	* This will give Taxonomy List for that application.
	*
	* @author Pawan Patidar
	* @return Taxonomy for desired Taxonomy List
	*/

	function getTaxonomyListData($taxonomy_key,$taxonomy_list_slug)
    {

        return $this->db->get_where('taxonomy_list',array('taxonomy_key' => $taxonomy_key, 'taxonomy_content_slug' => $taxonomy_list_slug))->row();  
    }

        /**
	* This will give Taxonomy Content List for that application.
	*
	* @author Pawan Patidar
	* @return Taxonomy for desired Taxonomy List Content
	*/

	function getTaxonomyContentList($content_type_key,$taxonomy_key)
    {

        return $this->db->join('taxonomy_list','content_taxonomy.taxonomy_list_id = taxonomy_list.id','left')->group_by('content_taxonomy.taxonomy_list_id')->get_where('content_taxonomy',array('content_taxonomy.taxonomy_key' => $taxonomy_key,'content_taxonomy.content_type_key' => $content_type_key))->result();  
    }

    
    /**
	* This function will get Slide Data.
	*
	* @param array $content_id content_id contain record of ws Slide Data.
	*
	* @author Pawan Patidar
	* @return Insert ID of get Slide Data record.
	*/

	public function getwsSlidesData($content_id)
	{
		
        return $this->db->get_where('web_story_slides',array('content_id'=>$content_id,'status'=>'1'))->result();
	}

    


    /**
	* This will give Content Type All Taxonomy List for that application.
	*
	* @author Pawan Patidar
	* @return Taxonomy for desired  Content Type All Taxonomy List
	*/

	function getContentTypeTaxonomyListData($content_type_key)
    {

        return $this->db->get_where('taxonomy_list',array('content_type_key' => $content_type_key))->result();  
    }

/**
    * This function will Profile Single Record data of Content Type.
    *
    * @param varchar $content_type.
    *
    * @author Amit Kumar
    * @return Rcord of Content Type.
    */
    public function getContentTypeInfo($content_type)
    {
        
        return $this->db->get_where('content_types',array('content_type_key'=>$content_type))->row();
    }

/**
    * This function will Profile Single Record data of Content Type.
    *
    * @param varchar $content_type.
    *
    * @author Amit Kumar
    * @return Rcord of Content Type.
    */
    public function getContentTypeSlugInfo($content_type_slug)
    {
        
        return $this->db->get_where('content_types',array('content_type_slug'=>$content_type_slug))->row();
    }

}

