<?php

if (!defined('BASEPATH'))

    exit('No direct script access allowed');

class Docs_model extends CI_Model

{
    function __construct()
    {
        parent::__construct();

    }

    
    /**
     * This function get docs data record.
     *
     * @param integer $search_value search_value contain search_value of docs which will be get record.
     * 
     * @author Pawan Patidar
     * @return data of single docs data
    */


    function docsList($search_value,$offset = null, $limit = null)
    {
        $this->db->select('docs.*');
		
        if (isset($search_value) && !empty($search_value))
        {
            $this->db->group_start();
            $this->db->like('docs.document_name', $search_value);
            $this->db->group_end(); //close bracket
        }
        $this->db->limit($offset, $limit);
        $result = $this->db->get('docs');
    
        return $result;
    }

    function count_docs_list($search_value = '')
    {
        if (isset($search_value) && $search_value !== '')
        {
            $this->db->group_start();
            $this->db->like('docs.document_name', $search_value);
            $this->db->group_end();
        }
        return $this->db->count_all_results('docs');
    }

    function docs_library_page($search_value, $limit, $offset)
    {
        $this->db->select('docs.*');
        if (isset($search_value) && $search_value !== '')
        {
            $this->db->group_start();
            $this->db->like('docs.document_name', $search_value);
            $this->db->group_end();
        }
        $this->db->order_by('docs.id', 'desc');
        $this->db->limit((int) $limit, (int) $offset);
        return $this->db->get('docs');
    }


    /**
	* This will give single doc data for that application.
	*
	* @param varchar $doc_id
	*
	* @author Pawan Patidar
	* @return All  data for desired application
	*/

	public function getdocData($doc_id)
	{  
		return $this->db->where(array('id' => $doc_id))
				->get('docs')
				->row();
	}

    function update_data($table,$id,$data)
    {
       return $this->db->update($table, $data, "id = {$id}");
    }

    function add_data($table,$data)
    {
         $this->db->insert($table, $data);
         return $this->db->insert_id();
    }



    /**
     * This function get docs data record.
     *
     * @param integer $default_site default_site contain default_site of docs which will be get record.
     * 
     * @author Pawan Patidar
     * @return data of all docs data
    */

    function docList($default_site,$offset = null, $limit = null)
    {
        $this->db->select("*");
        $this->db->from('docs');
        $this->db->order_by('docs.id','desc');
        $this->db->limit($offset, $limit);
        return $this->db->get();
    }


    function preview_doc($id)
    {
        $this->db->select("*");
        $this->db->from('docs');
        $this->db->where('id',$id);
        return $this->db->get()->row();
    }

}
