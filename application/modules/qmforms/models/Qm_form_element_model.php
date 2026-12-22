<?php

if (!defined('BASEPATH'))

    exit('No direct script access allowed');

class Qm_form_element_model extends CI_Model

{
    function __construct()
    {
        parent::__construct();

    }


    /**
     * This function get QM Form Element Form record.
     *
     * @param integer $offset offset contain offset of QM Form which will be get QM Form starting form_id.
     * @param array   $search_value  search_value contain search_value of QM Form which will be fillter QM Form.
     * @param integer $offset offset contain offset of QM Form which will be get QM Form starting id.
     * @param integer $limit limit contain limit of QM Form which will be get QM Form one page limit.
     * 
     * @author Pawan Patidar
     * @return data of QM Form record
    */

    function qmFormElementList($form_id,$search_value)
    {
        $table = 'qm_form_elements';
        $this->db->select($table.'.*');
        if (isset($search_value) && !empty($search_value))
        {
            $this->db->group_start();
            $this->db->like($table.'.element_title', $search_value);
            $this->db->group_end(); //close bracket
        }
        $this->db->where('form_id',$form_id);
		$this->db->order_by('element_order', 'asc');
        return $result= $this->db->get_where($table);  
    }


    /**
	* This function will add new Qm form Element.
	*
	* @param array $form_element_data  form_element_data contain record of Qm form Element.
	*
	* @author Pawan Patidar
	* @return Insert ID of Qm form Element record.
	*/

	public function addQmFormElement($form_element_data)
	{
		$this->db->insert('qm_form_elements', $form_element_data);
		return $this->db->insert_id();
	}


	/**
	* This will give Single Qm Form Element for that application.
	*
	* @param varchar $id
	*
	* @author Pawan Patidar
	* @return data Qm Form Element for desired application
	*/

	public function getQmFormElement($id)
	{  
		return $this->db->where(array('id' => $id))
				->get('qm_form_elements')
				->row();
	}



		/**
	* This will give Single Qm Form Custom Element for that application.
	*
	* @param varchar $form_id
	*
	* @author Pawan Patidar
	* @return data Qm Form Custom Element for desired application
	*/

	public function getQmFormCustomElements($form_id)
	{  
		return $this->db->where(array('form_id' => $form_id,'form_source_field !='=>NULL))
				->get('qm_form_elements')
				->result();
	}


	function check_column_exist($where, $id_field, $id, $table) { 

        $this->db->where($where);
        $this->db->where($id_field . '!=', $id);
        $data = $this->db->get($table)->row();
        return $data;
    }


	/**
	* This will give Single Qm Form for that application.
	*
	* @param varchar $id
	*
	* @author Pawan Patidar
	* @return data Qm Form  for desired application
	*/

	public function getQmForm($id)
	{  
		return $this->db->where(array('id' => $id))
				->get('qm_forms')
				->row();
	}

		/**
	* This will give Single Qm Form for that application.
	*
	* @param varchar $id
	*
	* @author Pawan Patidar
	* @return data Qm Form  for desired application
	*/

	public function getQmFormStyle($id)
	{  
		return $this->db->where(array('id' => $id))
				->get('qm_form_styles')
				->row();
	}

    /**
	* This function will update Qm Form Element.
	*
    * @param array $form_element_data  form_element_data contain record of form_element_data.
	* @param int $id  id update record of setting.
	*
	* @author Pawan Patidar
	* @return update ID of QmForm Element record.
	*/

	public function updateQmFormElement($form_element_data,$id)
	{
		return $this->db->update('qm_form_elements', $form_element_data, "id = {$id}");
	}

    /**
	* This function will update Qm Form.
	*
    * @param array $form_data  form_data contain record of form_data.
	*
	* @author Pawan Patidar
	* @return update ID of QmForm record.
	*/

	public function updateQmForm($form_data,$id)
	{
		return $this->db->update('qm_forms', $form_data, "id = {$id}");
	}

	/**
	* This will give all Form Element for that application.
	*
	* @param int $form_id
	*
	* @author Pawan Patidar
	* @return data  Form Element for desired application
	*/

	public function getQmFormElementByFormIDWithdata($form_id,$field_name)
	{  
		return $this->db->where(array('form_id' => $form_id,'form_source_field' => $field_name))
				->get('qm_form_elements')
				->row();
	}


}
