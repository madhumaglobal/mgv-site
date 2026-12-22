<?php

if (!defined('BASEPATH'))

    exit('No direct script access allowed');

class Web_component_model extends CI_Model

{
    function __construct()
    {
        parent::__construct();

    }
    
    /**
	* This will All component data for that Theme.
	*
    * @param int $content_id  content_id update record of setting.
    * @param var $content_type_key  content_type_key update record of component type.
	* @author Pawan Patidar
	* @return All component data for desired component
	*/

    function get_component_data($content_id,$content_type_key,$content_row_id='0')
    {

        $this->db->select('content_components.*,color_schemes.color_scheme_no');
        $this->db->join('color_schemes', 'content_components.color_scheme_id = color_schemes.id','left');
        $this->db->where('content_id',$content_id);
        $this->db->where('content_type_key',$content_type_key);
        $this->db->where('content_row_id',$content_row_id);
        $this->db->where('content_components.status','1');
        if (!empty($_SESSION['m_sub_domain']))
        {
            $this->db->where('content_components.m_sub_domain',(!empty($_SESSION['m_sub_domain']) ? $_SESSION['m_sub_domain'] : NULL ));
        }
        $this->db->where('content_components.site_id',$_SESSION['site_id']);
        $this->db->order_by('component_order','asc');
        return  $result= $this->db->get_where('content_components')->result(); 
        

    }

    
    /**
	* This will All content data for that Theme.
	*
    * @param int $content_id  content_id update record of setting.
    * @param var $content_type_key  content_type_key update record of content.
	* @author Pawan Patidar
	* @return All content data for desired content
	*/

    function get_content_data($content_id)
    {

        return $get_content_data = $this->db->where(array('id' => $content_id,
                'm_sub_domain' => (!empty($_SESSION['m_sub_domain']) ? $_SESSION['m_sub_domain'] : NULL ),
                'site_id' => $_SESSION['site_id']
                ))
				->get('qm_content_v')
				->row_array();
    }
    
        
    /**
	* This will All content data with img for that Theme.
	*
    * @param int $content_id  content_id update record of setting.
	* @author Pawan Patidar
	* @return All content data with img  for desired content
	*/

    function get_content_with_image_data($content_id)
    {

        $this->db->select('qm_content_v.*,images.upload_path,content_types.content_type_slug');
        $this->db->join('images', 'qm_content_v.featured_img = images.id','left');
        $this->db->join('content_types','qm_content_v.content_type_key = content_types.content_type_key','left');
        $this->db->where('qm_content_v.id',$content_id);
        if (!empty($_SESSION['m_sub_domain'])) 
        {
        $this->db->where('qm_content_v.m_sub_domain',$_SESSION['m_sub_domain']);
        }
        $this->db->where('qm_content_v.site_id',$_SESSION['site_id']);
        return  $result= $this->db->get_where('qm_content_v')->row_array();  
    }
    
    /**
	* This will All component meta data for that Theme.
	*
	* @author Pawan Patidar
	* @return single component meta data for desired Theme
	*/

    function get_component_meta_data($content_component_id,$column_name,$default_column_name)
    {

        if ($column_name != $default_column_name) 
        {
            return $get_component_meta_data = $this->db->select('qm_content_component_meta_v.title_heading_type,qm_content_component_meta_v.component_setup_key, '.$column_name.' as component_setup_value, '.$default_column_name.' as component_setup_default_value')
            ->where(array('content_component_id' => $content_component_id ))
            ->get('qm_content_component_meta_v')
            ->result();
            
        }
        else
        {
            return $get_component_meta_data = $this->db->select('qm_content_component_meta_v.title_heading_type,qm_content_component_meta_v.component_setup_key, '.$column_name.' as component_setup_value')
            ->where(array('content_component_id' => $content_component_id ))
            ->get('qm_content_component_meta_v')
            ->result();
        }
    }


        
    /**
	* This will Header component data for that Theme.
	*
    * @param int $content_id  content_id get record of setting.
	* @author Pawan Patidar
	* @return Header component data for desired component
	*/

    function get_component_header_footer_data($content_id,$content_type_key,$content_row_id='0')
    {

        $this->db->select('content_components.*,color_schemes.color_scheme_no');
        $this->db->join('color_schemes', 'content_components.color_scheme_id = color_schemes.id','left');
        $this->db->where('content_id',$content_id);
        $this->db->where('content_type_key',$content_type_key);
        $this->db->where('content_row_id',$content_row_id);
        $this->db->where('content_components.status','1');
        if (!empty($_SESSION['m_sub_domain']))
        {
            $this->db->where('content_components.m_sub_domain',(!empty($_SESSION['m_sub_domain']) ? $_SESSION['m_sub_domain'] : NULL ));
        }
        $this->db->where('content_components.site_id',$_SESSION['site_id']);
        $this->db->order_by('component_order','asc');
        return  $result= $this->db->get_where('content_components')->result(); 
    }
    

    /**
	* This will Header Content Row data for that Theme.
	*
    * @param int $content_id  content_id get record of setting.
	* @author Pawan Patidar
	* @return Header Content Row data for desired component
	*/

    function get_content_row_header_footer_data($content_id,$component_position)
    {

        return $get_component_header_footer_files = $this->db->where(array('content_id' => $content_id,
                'component_position' => $component_position,
                'site_id' => $_SESSION['site_id'],
                'status' => '1'
                ))
                ->order_by('row_order','asc')
				->get('content_rows')
				->result();
    }
    

	/**
	* This will single color schemes for that Theme.
	*
	* @author Pawan Patidar
	* @return single color schemes for desired component
	*/

    function get_component_color_scheme_data($color_scheme_id)
    {
        return $get_component_color_scheme_data = $this->db->select('color_schemes.color_scheme_no')->where(array('id' => $color_scheme_id ))
				->get('color_schemes')
				->row();
    }

	/**
	* This will component color schemes for that Theme.
	*
	* @author Pawan Patidar
	* @return single color schemes for desired component
	*/

    function getColorSchemeData($content_component = array())
    {
     
        if (!empty($content_component)) 
        {
            $this->db->select('content_components.color_scheme_id,color_schemes.*');

            $this->db->join('color_schemes', 'content_components.color_scheme_id = color_schemes.id');
            if (isset($content_component) && !empty($content_component))
            {

                $this->db->group_start();
                foreach ($content_component as $content) {
                    $this->db->or_where('content_components.component_key', $content);
                }
                $this->db->group_end(); //close bracket
            }
            $this->db->where('content_components.color_scheme_id !=', null);
            $this->db->group_by('content_components.color_scheme_id');
            $this->db->order_by('color_schemes.color_scheme_no','asc');
            return  $result= $this->db->get_where('content_components')->result();  

        }
       
    }

}
