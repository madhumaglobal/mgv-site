<?php

if (!defined('BASEPATH'))

    exit('No direct script access allowed');

class Qm_form_model extends CI_Model

{
    function __construct()
    {
        parent::__construct();

    }


    /**
     * This function get QM Form record.
     *
     * @param array   $search_value  search_value contain search_value of QM Form which will be fillter QM Form.
     * @param integer $offset offset contain offset of QM Form which will be get QM Form starting id.
     * @param integer $limit limit contain limit of QM Form which will be get QM Form one page limit.
     * 
     * @author Pawan Patidar
     * @return data of QM Form record
    */

    function qmFormList($site_details,$search_value,$offset = null, $limit = null)
    {
        $table = 'qm_forms';
        $this->db->select($table.'.*');
        if (isset($search_value) && !empty($search_value))
        {
            $this->db->group_start();
            $this->db->like($table.'.title', $search_value);
            $this->db->group_end(); //close bracket
        }
	$this->db->group_start();
        $this->db->where('qm_forms.site_id', $site_details['site_id']);
        $this->db->or_where('qm_forms.site_id','0');
        $this->db->group_end(); //close bracket
        $this->db->order_by($table.'.created_at');
        $this->db->limit($offset, $limit);
        return $result= $this->db->get_where($table);  
    }


	/**
	* This will give All Qm form Style for that application.
	*
	* @author Pawan Patidar
	* @return All Qm form Style for desired application
	*/

	public function getQmDefaultFormStyles()
	{  
		return $this->db->get('qm_form_styles')
				->result();
	}

    /**
	* This function will add new Qm form.
	*
	* @param array $form_data  form_data contain record of Qm form.
	*
	* @author Pawan Patidar
	* @return Insert ID of Qm form record.
	*/

	public function addQmForm($form_data)
	{
		$this->db->insert('qm_forms', $form_data);
		return $this->db->insert_id();
	}



	/**
	* This function will add Custom Fields Value Data.
	*
	* @param array $form_data form_data contain record of Qm form  Data.
	*
	* @author Pawan Patidar
	* @return Insert ID of Custom Fields Value form Data record.
	*/

	public function addCustomFieldsValuesData($form_data)
	{
		$this->db->insert('customfieldsvalues', $form_data);
		return $this->db->insert_id();
	}


	/**
	* This will give Single Qm Form for that application.
	*
	* @param varchar $id
	*
	* @author Pawan Patidar
	* @return data Qm Form for desired application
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
	* @return data Qm Form for desired application
	*/

	public function getQmFormStyle($id)
	{  
		return $this->db->where(array('id' => $id))
				->get('qm_form_styles')
				->row();
	}


	/**
	* This will give All Qm Form for that application.
	*
	* @author Pawan Patidar
	* @return data Qm All Form for desired application
	*/

	public function getAllQmForm()
	{  
		return $this->db->get('qm_forms')
				->result();
	}




	/**
	* This will give Single Qm Form for that application.
	*
	* @param varchar $id
	*
	* @author Pawan Patidar
	* @return data Qm Form for desired application
	*/

	public function getQmFormsElement($id,$form_type_key='')
	{  

		$this->db->select('qm_form_elements.*');
        $this->db->where('qm_form_elements.form_id',$id);
		$this->db->order_by('qm_form_elements.element_order','asc');
        return $this->db->get('qm_form_elements')->result();



	}


			/**
	* This will give Single Qm Form for that application.
	*
	* @param varchar $id
	*
	* @author Pawan Patidar
	* @return data Qm Form for desired application
	*/

	public function getQmFormsElementsFormSourceTypeGlobal($id)
	{  

		$this->db->select('qm_form_elements.*');
        $this->db->where('qm_form_elements.form_id',$id);
		$this->db->where('qm_form_elements.status','1');
		$this->db->order_by('qm_form_elements.element_order','asc');
		$this->db->group_by('qm_form_elements.id');
        return $this->db->get('qm_form_elements')->result();

	}

		/**
	* This will give Single Qm Form for that application.
	*
	* @param varchar $id
	*
	* @author Pawan Patidar
	* @return data Qm Form for desired application
	*/

	public function getQmFormsElementFormSourceTypeGlobal($id,$form_type_key='')
	{  

		$this->db->select('qm_form_elements.*');
        $this->db->where('qm_form_elements.form_id',$id);
		$this->db->where('qm_form_elements.form_source_field !=','');
		$this->db->order_by('qm_form_elements.element_order','asc');
        return $this->db->get('qm_form_elements')->result();

	}
	
	/**
	* This will give Single Qm Form for that application.
	*
	* @param varchar $id
	*
	* @author Pawan Patidar
	* @return data Qm Form for desired application
	*/

	public function getQmFormsElementsFormSourceTypeCustom($id)
	{  

		$this->db->select('qm_form_elements.*,customfields.custom_field_key,customfields.name,customfields.type');
		$this->db->join('customfields', 'customfields.custom_field_key = qm_form_elements.form_source_field','left');
		$this->db->where('qm_form_elements.status','1');
        $this->db->where('qm_form_elements.form_id',$id);
		$this->db->order_by('qm_form_elements.element_order','asc');
        return $this->db->get('qm_form_elements')->result();

	}

			/**
	* This will give Single Qm Form for that application.
	*
	* @param varchar $id
	*
	* @author Pawan Patidar
	* @return data Qm Form for desired application
	*/

	public function getQmFormsElementFormSourceTypeCustom($id,$form_type_key='')
	{  

		$this->db->select('qm_form_elements.*');
        $this->db->where('qm_form_elements.form_id',$id);
		$this->db->where('qm_form_elements.form_source_field !=','');
		$this->db->order_by('qm_form_elements.element_order','asc');
        return $this->db->get('qm_form_elements')->result();

	}


	/**
	* This will give Single Qm Form for that application.
	*
	* @param varchar $id
	*
	* @author Pawan Patidar
	* @return data Qm Form for desired application
	*/

	public function getElement($id)
	{  
		return $this->db->where(array('id' => $id))
				->get('qm_form_elements')
				->row();
	}


	/**
	* This function will check Qm Form Element Required exists or not.
	*
	* @param array $id  id contain record of id.
	*
	* @author Pawan Patidar
	* @return boot 0 =  Required not, 1 = Required
	*/

	public function checkQmFormElementRequired($id)
	{  
		$records_count = $this->db->where(array('id' => $id))
				->get('qm_form_elements')
				->row();

			if(!empty($records_count->is_required))
				return 1;
			else
				return 0;
	}

	
	/**
	* This function will check Qm Form Element Unique exists or not.
	*
	* @param array $form_data form_data contain record of Qm form  Data.
	*
	* @author Pawan Patidar
	* @return boot 0 =  Required not, 1 = Required
	*/

	public function checkQmFormElementUnique($form_data)
	{  
		$records_count = $this->db->where(array($form_data['field_name'] => $form_data['value']))
				->get($form_data['table'])
				->row();

			if(!empty($records_count))
				return 1;
			else
				return 0;
	}




    /**
	* This function will update Qm Form.
	*
    * @param array $form_data  form_data contain record of form_data.
	* @param int $id  id update record of setting.
	*
	* @author Pawan Patidar
	* @return update ID of QmForm record.
	*/

	public function updateQmForm($form_data,$id)
	{
		return $this->db->update('qm_forms', $form_data, "id = {$id}");
	}



	/**
	* This will create  Qm Form for that application.
	*
	* @param varchar $id
	*
	* @author Pawan Patidar
	* @return data Qm Form create application
	*/

	public function createQMForm($id)
	{
		if (function_exists('mgv_render_contact_form'))
		{
			return mgv_render_contact_form($id);
		}

		$this->load->helper('captcha');
        	$captcha = create_captcha(array(
                'img_path'      => 'captcha/',
                'img_url'       => base_url('/captcha/'),
                'font_path'     => 'captcha/fonts/captcha.ttf',
                'img_width'     => 300,
                'img_height'    => 64,
                'expiration'    => 600, //5 min
                'word_length'   => 4,
                'font_size'     => 16,
                'img_id'        => 'captcha_image_id',
                'pool'          => '0123456789abcdefghijklmnopqrstuvwxyz',
                'colors'        => array(
                        'background' => array(255, 255, 255),
                        'border' => array(228, 229, 231),
                        'text' => array(49, 141, 1),
                        'grid' => array(240, 240, 240)
                )
            ));
			
			$captcha_image = $captcha['image'];
			$this->session->set_userdata('captcha', $captcha['word']);

			$qm_form_data = $this->getQmForm($id);
			$qm_forms_element_data = $this->getQmFormsElementsFormSourceTypeGlobal($id);
			$customfields_data = $this->getQmFormsElementsFormSourceTypeCustom($id);
	
		$qm_form_html = '<div id="qm_form_message_div"></div><form class="'.(!empty($qm_form_data->form_class) ? $qm_form_data->form_class  : '' ).' needs-validation novalidate" id="qm_form_data">'.(!empty($qm_form_data->form_html_before_elements) ? $qm_form_data->form_html_before_elements  : '' );
			foreach ($qm_forms_element_data as $qm_form_element_data) {
				if ($qm_form_element_data->element_type == 'TEXT') {
					
					$qm_form_html .= (!empty($qm_form_element_data->element_pre_html) ? $qm_form_element_data->element_pre_html  : '' );
					if (empty($qm_form_element_data->element_title_hide)) {
						$qm_form_html .= (!empty($qm_form_element_data->element_title_pre_html) ? $qm_form_element_data->element_title_pre_html  : '' ).'<label class="'.(!empty($qm_form_element_data->element_title_class) ? $qm_form_element_data->element_title_class  : '' ).'">'.(!empty($qm_form_element_data->element_title) ? $qm_form_element_data->element_title  : '' ).'</label> '.(!empty($qm_form_element_data->is_required) ? '<span class="text-danger">*</span>'  : '' ).(!empty($qm_form_element_data->element_title_post_html) ? $qm_form_element_data->element_title_post_html  : '' );
					}
					$qm_form_html .= '<input type="hidden" name="'.$qm_form_element_data->id.'[]"  value="'.$qm_form_element_data->element_title.'"> <input class="'.(!empty($qm_form_element_data->element_class) ? $qm_form_element_data->element_class  : '' ).' form-control" type="text" '.(!empty($qm_form_element_data->is_unique) ? 'onblur="check_unique_field(`'.$qm_form_element_data->form_type_key.'`,`'.$qm_form_element_data->form_source_field.'`,`'.$qm_form_element_data->id.'`)"' : '' ).' placeholder="'.(!empty($qm_form_element_data->element_title) ? $qm_form_element_data->element_title  : '' ).'" id="element_'.$qm_form_element_data->id.'" name="'.$qm_form_element_data->id.'[]" '.(!empty($qm_form_element_data->is_required) ? 'required'  : '' ).' >';
					$qm_form_html .= '<div  id="element_msg_'.$qm_form_element_data->id.'"></div>';
					$qm_form_html .= (!empty($qm_form_element_data->element_post_html) ? $qm_form_element_data->element_post_html  : '' );	


				}else if ($qm_form_element_data->element_type == 'EMAIL') {
				
					$qm_form_html .= (!empty($qm_form_element_data->element_pre_html) ? $qm_form_element_data->element_pre_html  : '' );
					if (empty($qm_form_element_data->element_title_hide)) {
						$qm_form_html .= (!empty($qm_form_element_data->element_title_pre_html) ? $qm_form_element_data->element_title_pre_html  : '' ).'<label class="'.(!empty($qm_form_element_data->element_title_class) ? $qm_form_element_data->element_title_class  : '' ).'">'.(!empty($qm_form_element_data->element_title) ? $qm_form_element_data->element_title  : '' ).'</label> '.(!empty($qm_form_element_data->is_required) ? '<span class="text-danger">*</span>'  : '' ).(!empty($qm_form_element_data->element_title_post_html) ? $qm_form_element_data->element_title_post_html  : '' );
					}
					$qm_form_html .= '<input type="hidden" name="'.$qm_form_element_data->id.'[]" value="'.$qm_form_element_data->element_title.'"> <input class="'.(!empty($qm_form_element_data->element_class) ? $qm_form_element_data->element_class  : '' ).' form-control" type="email" '.(!empty($qm_form_element_data->is_unique) ? 'onblur="check_unique_field(`'.$qm_form_element_data->form_type_key.'`,`'.$qm_form_element_data->form_source_field.'`,`'.$qm_form_element_data->id.'`)"' : '' ).' placeholder="'.(!empty($qm_form_element_data->element_title) ? $qm_form_element_data->element_title  : '' ).'" id="element_'.$qm_form_element_data->id.'" name="'.$qm_form_element_data->id.'[]" '.(!empty($qm_form_element_data->is_required) ? 'required'  : '' ).' >';
					$qm_form_html .= '<div  id="element_msg_'.$qm_form_element_data->id.'"></div>';
					$qm_form_html .= (!empty($qm_form_element_data->element_post_html) ? $qm_form_element_data->element_post_html  : '' );		

				}else if ($qm_form_element_data->element_type == 'NUMBER') {
				
					$qm_form_html .= (!empty($qm_form_element_data->element_pre_html) ? $qm_form_element_data->element_pre_html  : '' );
					if (empty($qm_form_element_data->element_title_hide)) {
						$qm_form_html .= (!empty($qm_form_element_data->element_title_pre_html) ? $qm_form_element_data->element_title_pre_html  : '' ).'<label class="'.(!empty($qm_form_element_data->element_title_class) ? $qm_form_element_data->element_title_class  : '' ).'">'.(!empty($qm_form_element_data->element_title) ? $qm_form_element_data->element_title  : '' ).'</label> '.(!empty($qm_form_element_data->is_required) ? '<span class="text-danger">*</span>'  : '' ).(!empty($qm_form_element_data->element_title_post_html) ? $qm_form_element_data->element_title_post_html  : '' );
					}
					$qm_form_html .= '<input type="hidden" name="'.$qm_form_element_data->id.'[]" value="'.$qm_form_element_data->element_title.'"> <input class="'.(!empty($qm_form_element_data->element_class) ? $qm_form_element_data->element_class  : '' ).' form-control" type="number" '.(!empty($qm_form_element_data->is_unique) ? 'onblur="check_unique_field(`'.$qm_form_element_data->form_type_key.'`,`'.$qm_form_element_data->form_source_field.'`,`'.$qm_form_element_data->id.'`)"' : '' ).' placeholder="'.(!empty($qm_form_element_data->element_title) ? $qm_form_element_data->element_title  : '' ).'" id="element_'.$qm_form_element_data->id.'" name="'.$qm_form_element_data->id.'[]" '.(!empty($qm_form_element_data->is_required) ? 'required'  : '' ).' >';
					$qm_form_html .= '<div  id="element_msg_'.$qm_form_element_data->id.'"></div>';
					$qm_form_html .= (!empty($qm_form_element_data->element_post_html) ? $qm_form_element_data->element_post_html  : '' );		


				}else if ($qm_form_element_data->element_type == 'IMAGE') {
				
					$qm_form_html .= (!empty($qm_form_element_data->element_pre_html) ? $qm_form_element_data->element_pre_html  : '' );
					if (empty($qm_form_element_data->element_title_hide)) {
						$qm_form_html .= (!empty($qm_form_element_data->element_title_pre_html) ? $qm_form_element_data->element_title_pre_html  : '' ).'<label class="'.(!empty($qm_form_element_data->element_title_class) ? $qm_form_element_data->element_title_class  : '' ).'">'.(!empty($qm_form_element_data->element_title) ? $qm_form_element_data->element_title  : '' ).'</label> '.(!empty($qm_form_element_data->is_required) ? '<span class="text-danger">*</span>'  : '' ).(!empty($qm_form_element_data->element_title_post_html) ? $qm_form_element_data->element_title_post_html  : '' );
					}
					$qm_form_html .= '<input type="hidden" name="'.$qm_form_element_data->id.'[]" value="'.$qm_form_element_data->element_title.'"> <input class="'.(!empty($qm_form_element_data->element_class) ? $qm_form_element_data->element_class  : '' ).' form-control" type="file" '.(!empty($qm_form_element_data->is_unique) ? 'onblur="check_unique_field(`'.$qm_form_element_data->form_type_key.'`,`'.$qm_form_element_data->form_source_field.'`,`'.$qm_form_element_data->id.'`)"' : '' ).' placeholder="'.(!empty($qm_form_element_data->element_title) ? $qm_form_element_data->element_title  : '' ).'" id="element_'.$qm_form_element_data->id.'" name="'.$qm_form_element_data->id.'[]" '.(!empty($qm_form_element_data->is_required) ? 'required'  : '' ).' >';
					$qm_form_html .= '<div  id="element_msg_'.$qm_form_element_data->id.'"></div>';
					$qm_form_html .= (!empty($qm_form_element_data->element_post_html) ? $qm_form_element_data->element_post_html  : '' );		


				}else if ($qm_form_element_data->element_type == 'DATE') {
				
					$qm_form_html .= (!empty($qm_form_element_data->element_pre_html) ? $qm_form_element_data->element_pre_html  : '' );
					if (empty($qm_form_element_data->element_title_hide)) {
						$qm_form_html .= (!empty($qm_form_element_data->element_title_pre_html) ? $qm_form_element_data->element_title_pre_html  : '' ).'<label class="'.(!empty($qm_form_element_data->element_title_class) ? $qm_form_element_data->element_title_class  : '' ).'">'.(!empty($qm_form_element_data->element_title) ? $qm_form_element_data->element_title  : '' ).'</label> '.(!empty($qm_form_element_data->is_required) ? '<span class="text-danger">*</span>'  : '' ).(!empty($qm_form_element_data->element_title_post_html) ? $qm_form_element_data->element_title_post_html  : '' );
					}
					$qm_form_html .= '<input type="hidden" name="'.$qm_form_element_data->id.'[]" value="'.$qm_form_element_data->element_title.'"> <input class="'.(!empty($qm_form_element_data->element_class) ? $qm_form_element_data->element_class  : '' ).' form-control" type="date" '.(!empty($qm_form_element_data->is_unique) ? 'onblur="check_unique_field(`'.$qm_form_element_data->form_type_key.'`,`'.$qm_form_element_data->form_source_field.'`,`'.$qm_form_element_data->id.'`)"' : '' ).' placeholder="'.(!empty($qm_form_element_data->element_title) ? $qm_form_element_data->element_title  : '' ).'" id="element_'.$qm_form_element_data->id.'" name="'.$qm_form_element_data->id.'[]" '.(!empty($qm_form_element_data->is_required) ? 'required'  : '' ).' >';
					$qm_form_html .= '<div  id="element_msg_'.$qm_form_element_data->id.'"></div>';
					$qm_form_html .= (!empty($qm_form_element_data->element_post_html) ? $qm_form_element_data->element_post_html  : '' );			


				}else if($qm_form_element_data->element_type == 'TEXTAREA'){
					
					$qm_form_html .= (!empty($qm_form_element_data->element_pre_html) ? $qm_form_element_data->element_pre_html  : '' );
					if (empty($qm_form_element_data->element_title_hide)) {
						$qm_form_html .= (!empty($qm_form_element_data->element_title_pre_html) ? $qm_form_element_data->element_title_pre_html  : '' ).'<label class="'.(!empty($qm_form_element_data->element_title_class) ? $qm_form_element_data->element_title_class  : '' ).'">'.(!empty($qm_form_element_data->element_title) ? $qm_form_element_data->element_title  : '' ).'</label>'.(!empty($qm_form_element_data->is_required) ? '<span class="text-danger">*</span>'  : '' ).(!empty($qm_form_element_data->element_title_post_html) ? $qm_form_element_data->element_title_post_html  : '' );
					}
					$qm_form_html .= '<input type="hidden" name="'.$qm_form_element_data->id.'[]" value="'.$qm_form_element_data->element_title.'"><textarea class="'.(!empty($qm_form_element_data->element_class) ? $qm_form_element_data->element_class  : '' ).' form-control" '.(!empty($qm_form_element_data->is_unique) ? 'onblur="check_unique_field(`'.$qm_form_element_data->form_type_key.'`,`'.$qm_form_element_data->form_source_field.'`,`'.$qm_form_element_data->id.'`)"' : '' ).' id="element_'.$qm_form_element_data->id.'" placeholder="'.(!empty($qm_form_element_data->element_title) ? $qm_form_element_data->element_title  : '' ).'"  name="'.$qm_form_element_data->id.'[]" '.(!empty($qm_form_element_data->is_required) ? 'required'  : '' ).' ></textarea>';
					$qm_form_html .= '<div  id="element_msg_'.$qm_form_element_data->id.'"></div>';
					$qm_form_html .= (!empty($qm_form_element_data->element_post_html) ? $qm_form_element_data->element_post_html  : '' );	
				}else if($qm_form_element_data->element_type == 'DROPDOWN'){
					
					$qm_form_html .= (!empty($qm_form_element_data->element_pre_html) ? $qm_form_element_data->element_pre_html  : '' );
					if (empty($qm_form_element_data->element_title_hide)) {
						$qm_form_html .= (!empty($qm_form_element_data->element_title_pre_html) ? $qm_form_element_data->element_title_pre_html  : '' ).'<label class="'.(!empty($qm_form_element_data->element_title_class) ? $qm_form_element_data->element_title_class  : '' ).'">'.(!empty($qm_form_element_data->element_title) ? $qm_form_element_data->element_title  : '' ).'</label>'.(!empty($qm_form_element_data->is_required) ? '<span class="text-danger">*</span>'  : '' ).(!empty($qm_form_element_data->element_title_post_html) ? $qm_form_element_data->element_title_post_html  : '' );
					}
					$qm_form_html .= 	'<input type="hidden" name="'.$qm_form_element_data->id.'[]" value="'.$qm_form_element_data->element_title.'"><select class="form-control" '.(!empty($qm_form_element_data->is_unique) ? 'onchange="check_unique_field(`'.$qm_form_element_data->form_type_key.'`,`'.$qm_form_element_data->form_source_field.'`,`'.$qm_form_element_data->id.'`)"' : '' ).' id="element_'.$qm_form_element_data->id.'" name="'.$qm_form_element_data->id.'[]" '.(!empty($qm_form_element_data->is_required) ? 'required'  : '' ).' >';
					
					if (!empty($qm_form_element_data->element_option)) {
						$element_options = explode(',', $qm_form_element_data->element_option);
						foreach ($element_options as $element_option) {
							$qm_form_html .= '<option value="'.$element_option.'">'.$element_option.'</option>';
						}
					}
											
					$qm_form_html .= '</select>';
					$qm_form_html .= '<div  id="element_msg_'.$qm_form_element_data->id.'"></div>';
					$qm_form_html .= (!empty($qm_form_element_data->element_post_html) ? $qm_form_element_data->element_post_html  : '' );	
				}
				
			}


		
			if (!empty($customfields_data)) 
			{
				foreach ($customfields_data as $customfield_data) 
				{
			
					switch ($customfield_data->type) 
					{
						case 'TEXT':
						
							$qm_form_html .= (!empty($qm_form_element_data->element_pre_html) ? $qm_form_element_data->element_pre_html  : '' );

							if (empty($qm_form_element_data->element_title_hide)) {
								$qm_form_html .= (!empty($qm_form_element_data->element_title_pre_html) ? $qm_form_element_data->element_title_pre_html  : '' );
								$qm_form_html .= '<label>'.lang(!empty($customfield_data->name) ? $customfield_data->name : '' ).'</label> '.(!empty($customfield_data->is_required) ? '<span class="text-danger">*</span>' : '' );
								$qm_form_html .= (!empty($qm_form_element_data->element_title_post_html) ? $qm_form_element_data->element_title_post_html  : '' );
							}

							$qm_form_html .= '<input type="hidden" name="'.$customfield_data->id.'[]"  value="'.$customfield_data->custom_field_key.'"><input class="form-control" type="text"  placeholder="'.(!empty($customfield_data->name) ? $customfield_data->name  : '' ).'" id="element_'.$customfield_data->id.'" name="'.$customfield_data->id.'[]" '.(!empty($customfield_data->is_required) ? 'required'  : '' ).' ><input type="hidden" name="'.$customfield_data->id.'[]"  value="2">';
							$qm_form_html .= '<div  id="element_msg_'.$customfield_data->id.'"></div>';
							$qm_form_html .= (!empty($qm_form_element_data->element_post_html) ? $qm_form_element_data->element_post_html  : '' );


						break;
						case 'NUMBER':

							$qm_form_html .= (!empty($qm_form_element_data->element_pre_html) ? $qm_form_element_data->element_pre_html  : '' );

							if (empty($qm_form_element_data->element_title_hide)) {
								$qm_form_html .= (!empty($qm_form_element_data->element_title_pre_html) ? $qm_form_element_data->element_title_pre_html  : '' );
								$qm_form_html .= '<label>'.lang(!empty($customfield_data->name) ? $customfield_data->name : '' ).'</label> '.(!empty($customfield_data->is_required) ? '<span class="text-danger">*</span>' : '' );
								$qm_form_html .= (!empty($qm_form_element_data->element_title_post_html) ? $qm_form_element_data->element_title_post_html  : '' );
							}

							$qm_form_html .= '<input type="hidden" name="'.$customfield_data->id.'[]"  value="'.$customfield_data->custom_field_key.'"><input class="form-control" type="number"  placeholder="'.(!empty($customfield_data->name) ? $customfield_data->name  : '' ).'" id="element_'.$customfield_data->id.'" name="'.$customfield_data->id.'[]" '.(!empty($customfield_data->is_required) ? 'required'  : '' ).' ><input type="hidden" name="'.$customfield_data->id.'[]"  value="2">';
							$qm_form_html .= '<div  id="element_msg_'.$customfield_data->id.'"></div>';
							$qm_form_html .= (!empty($qm_form_element_data->element_post_html) ? $qm_form_element_data->element_post_html  : '' );	

						break;
						case 'DROPDOWN':

							$qm_form_html .= '<label>'.lang(!empty($customfield_data->name) ? $customfield_data->name : '' ).'</label> '.(!empty($customfield_data->is_required) ? '<span class="text-danger">*</span>' : '' );
							
							$qm_form_html .= '<input type="hidden" name="'.$customfield_data->id.'[]"  value="'.$customfield_data->name.'">'; 
							
							$qm_form_html .=  '<input class="form-control" type="number"  placeholder="'.(!empty($customfield_data->name) ? $customfield_data->name  : '' ).'" id="element_'.$customfield_data->id.'" name="'.$customfield_data->id.'[]" '.(!empty($customfield_data->is_required) ? 'required'  : '' ).' >';
							
							
							$qm_form_html .= '<div  id="element_msg_'.$customfield_data->id.'"></div>';	

						break;
					}

				}
			}
		
			$qm_form_html .= '<input type="hidden" name="form_id" value="'.$id.'"><div class="col-sm-12 col-xs-12"><div class="single-input"><div id="captcha_img_div">'.$captcha_image.'</div></div></div>';
			$qm_form_html .= '<div class="col-sm-12 col-xs-12"><div class="single-input"><div class="input-group" style="width: 300px"><input type="text" name="captcha_value" placeholder="Enter Captcha" id="cap_sum" class="'.(!empty($qm_form_element_data->element_class) ? $qm_form_element_data->element_class  : '' ).' form-control" required></div></div></div>';

			$url =  base_url('contact-from-submit');
			$captcha_refresh_url = base_url('qmforms/qm_form/refresh_captcha');
			$qm_form_html .= (!empty($qm_form_data->submit_button_pre_html) ? $qm_form_data->submit_button_pre_html  : '' ).'<button  type="button" id="submit_button" onclick="submitFormDetails(`qm_form_data`,`'.$url.'`,`'.$captcha_refresh_url.'`)" class="'.(!empty($qm_form_data->submit_button_class) ? $qm_form_data->submit_button_class  : '' ).'">'.(!empty($qm_form_data->submit_button_title) ? $qm_form_data->submit_button_title  : '' ).'</button>'.(!empty($qm_form_data->submit_button_post_html) ? $qm_form_data->submit_button_post_html  : '' );
			$qm_form_html .= (!empty($qm_form_data->form_html_after_elements) ? $qm_form_data->form_html_after_elements  : '' ).'</form>';
			return $qm_form_html;
	}

	


	/**
	* This will give All Qm User Types for that application.
	*
	* @author Pawan Patidar
	* @return All Qm User Types for desired application
	*/

	public function getUserTypes($site_details)
	{  
		return $this->db->get_where('user_types',$site_details)
				->result();
	}



	function getNotAssignCustomfields($site_id,$fieldto,$form_type_key,$form_id)
    {
		$qm_forms_Destination_data = $this->getQmFormsElementFormSourceTypeCustom($form_id,$form_type_key);
	
		$this->db->select('customfields.*');
        $this->db->where('customfields.site_id',$site_id);
		$this->db->where('customfields.active','1');
		if (!empty($qm_forms_Destination_data)) 
		{
			foreach ($qm_forms_Destination_data as $qm_forms_Destination) {
				
				$this->db->where('customfields.custom_field_key != ',$qm_forms_Destination->form_source_field);
			
			}
			
		}
        return $this->db->get('customfields')->result();

    }
		/**
	* This function will add new Destination Field.
	*
	* @param array $destination_field destination_field contain record of lang translation.
	*
	* @author Pawan Patidar
	* @return Insert ID of DestinationField record.
	*/

	public function addQmformsElement($qmforms_default_element)
	{
		$this->db->insert('qm_form_elements', $qmforms_default_element);
		return $this->db->insert_id();
	}





	function userNumberCreated($user_type_data)
    {
        $number = sprintf('%0'.$user_type_data->number_length.'d',($user_type_data->last_insert_number));
        if (!empty($user_type_data->prefix)) 
        {
            
			$number_prefix1 = str_replace('{YYYY}',date('Y'),$user_type_data->prefix);
			$number_prefix2 = str_replace('{MM}',date('m'),$number_prefix1);
			$number_prefix3 = str_replace('{YY}',date('y'),$number_prefix2);
			$number_prefix4 = str_replace('{YY-YY}',date('y').'-'.date('y', strtotime('+1 year')),$number_prefix3);
			$number_prefix5 = str_replace('{MM-YY}',date('m').'-'.date('y'),$number_prefix4);
			$number_prefix6 = str_replace('{MMYY}',date('m').date('y'),$number_prefix5);
			$number_prefix = $number_prefix6;
            $number_prefix_with_separator = $number_prefix.(!empty($user_type_data->part_separator) ? $user_type_data->part_separator : '' );
        }

        if (!empty($user_type_data->suffix)) 
        {
			$number_suffix1 = str_replace('{YYYY}',date('Y'),$user_type_data->suffix);
            $number_suffix2 = str_replace('{MM}',date('m'),$number_suffix1);
            $number_suffix3 = str_replace('{YY}',date('y'),$number_suffix2);
            $number_suffix4 = str_replace('{YY-YY}',date('y').'-'.date('y', strtotime('+1 year')),$number_suffix3);
            $number_suffix5 = str_replace('{MM-YY}',date('m').'-'.date('y'),$number_suffix4);
            $number_suffix6 = str_replace('{MMYY}',date('m').date('y'),$number_suffix5);
			$number_suffix = $number_suffix6;

            $number_suffix_with_separator = (!empty($user_type_data->part_separator) ? $user_type_data->part_separator : '' ).$number_suffix;
        }
    

        $user_number = $number_prefix_with_separator.(!empty($number) ? $number : '' ).(!empty($number_suffix_with_separator) ? $number_suffix_with_separator : '' );

        return $user_number;
    }

	function countdata($table,$option = array())
    {
        return $this->db->get_where($table,$option)->num_rows();  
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
     * This function get Emai Send record.
     *
     * @param var $notification_event_key  default_site contain default_site of Page List which will be get.
     * @param var   $email_id  search_value contain search_value of Page which will be fillter Page.
     * @param int $offset offset contain offset of Page which will be get Page starting id.
     * 
     * @author Pawan Patidar
     * @return data of Email Send record
    */

    function sendEmailQmForm($email_data=array())
    {
        $config = Array(
            'protocol' =>  'smtp', //'smtp',
            'smtp_host' => "", //smtp.gmail.com',
            'smtp_port' => 587,//587,
            'smtp_user' => "", //'support@shipinspectors.com', // change it to yours
            'smtp_pass' => "", // 'support@$2022@', // change it to yours
            'mailtype' => "html", //'html',
            'charset' => "utf-8",
            'wordwrap' => TRUE,
            // 'send_multipart' => TRUE,
            'smtp_crypto' => 'tls',
            'newline' => "\r\n"
        );
        $this->load->library('email');
        $this->email->initialize($config);
        $this->email->from($config['smtp_user']);
        $this->email->to($email_data['email_id']);
		if (!empty($email_data['cc_email'])) 
		{
			$this->email->cc($email_data['cc_email']);
		}
		if (!empty($email_data['bcc_email'])) 
		{
			$this->email->bcc($email_data['bcc_email']);
		}
        $this->email->subject($email_data['email_subject']);
        $this->email->message($email_data['email_body']);
        if ($this->email->send()) {
            return 1 ;
        }else{
            return 0 ; 
        }

    }


}
