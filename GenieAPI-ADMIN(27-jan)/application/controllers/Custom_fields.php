<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Custom_fields extends CI_Controller {

	public  function __construct() 
	{
        parent::__construct();
        $this->load->model('Common_model');
        $this->load->model('Charges_model');
	}
	
	public function add_custom_fields()
	{
		$data['parent_page'] = 'custom_fields';
		$data['cur_page'] = 'custom_fields';
		
		
		$this->load->view('add_custom_field',$data);
	}
	
	public function insert_custom_fields()
	{
	    $order = $this->input->post('field_order1',TRUE);
	    $sub_category = $this->input->post('selSubCategory1',TRUE);
	    
	    $check_order = $this->Common_model->get_value('custom_fields', ['sub_category_id' => $sub_category, 'field_order' => $order], 'field_id');
	    
	    if($check_order!="")
	    {
	        $this->session->set_flashdata('response','<div class="alert alert-danger alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true"></button>
            <strong>Error!</strong> Sort order is already exists for this sub category </div>');
			redirect(SITE_URL.'custom_fields');
	    }
	    
		$request = $this->input->post('cheRequest',TRUE);
		if($request == '')
		{
			$request = 'No';
		}
		
		$data = [
			"field_type"=>$this->input->post('selType',TRUE),
			"is_required"=>$request,
			"field_order"=>$this->input->post('field_order1',TRUE),
			"name"=>$this->input->post('texFieldName1',TRUE),
			"parent_id"=>$this->input->post('parent_id',TRUE),
			"category_id"=>$this->input->post('selCategory1'),
			"sub_category_id"=>$this->input->post('selSubCategory1')
		];
				
		$last_id = $this->Common_model->insert_data('custom_fields',$data); 
		if($this->input->post('selType') == "checkbox" || $this->input->post('selType') == "dropdown" || $this->input->post('selType') == "radio")
		{
    		if($last_id)
    		{
    			redirect(SITE_URL . 'custom-field-options/' . $last_id);
    		}
    		else
    		{
    			redirect(SITE_URL);
    		}
		}
		else
		{
		    $this->session->set_flashdata('response','<div class="alert alert-success alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true"></button>
            <strong>Success!</strong> Record added successfully! </div>');
            redirect(SITE_URL.'view_custom_fields');
		}
	}
	
	public function insert_custom_fields_option()
	{
		$field_id = $this->input->post('hidId1');
		
		if($this->input->post('option', TRUE))
		{
    		$option = implode(",",$this->input->post('option'));
    		$field_options = explode(",",$option);
    		
    		for($i = 0; $i < count($field_options); $i++)
    		{
    			$data = [
    	            "parent_id"=>$this->input->post('parent_id',TRUE),
    				"field_id"=>$field_id,
    				"field_option"=>$field_options[$i]
    			];
    			$this->Common_model->insert_data('custom_fields_option',$data); 
    		}
		}
		
		if($this->db->trans_status()===FALSE)
        {
            $this->session->set_flashdata('response','<div class="alert alert-danger alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true"></button>
                <strong>Error!</strong> Something went wrong. Please check. </div>');
				redirect(SITE_URL);
        }
        else
        {
            $this->db->trans_commit();
            $this->session->set_flashdata('response','<div class="alert alert-success alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true"></button>
                <strong>Success!</strong> Record added successfully! </div>');	
        }
        redirect(SITE_URL.'view_custom_fields');
		
	}
	public function custom_field_options($id)
	{
		$data['field'] = $this->Charges_model->get_field($id);
		if (empty($data['field'])) {
            redirect(SITE_URL . 'custom_fields');
        }
		
		$data['options'] = $this->Charges_model->get_field_all_options($id);
		$data['field_categories'] = $this->Charges_model->get_field_categories($id);
		$data['field_options'] = $this->Common_model->get_data('custom_fields_option', ['field_id' => $data['field']->parent_id], ['id', 'field_option']);
		
		$this->load->view('custom-field-options', $data);
	}
	public function view_custom_fields()
	{
		$sql = "select custom_fields.*,category.name as category_name,sub_category.name as sub_category_name from custom_fields 
				LEFT JOIN category ON custom_fields.category_id = category.category_id 
				LEFT JOIN sub_category ON custom_fields.sub_category_id = sub_category.sub_category_id 
				ORDER BY custom_fields.field_id DESC";
		$res = $this->db->query($sql);
        $data['custom_fiels'] = $res->result_array();
		
		$this->load->view('view_custom_fields',$data);
	}
	
	public function delete_custom_field()
	{
	    $field_id = $this->uri->segment(2);
	    
	    if (!$field_id) {
            redirect(SITE_URL . 'view_custom_fields');
        }
        
        $this->Common_model->delete_record('custom_fields', ['field_id' => $field_id]);
        $this->Common_model->delete_record('custom_fields_option', ['field_id' => $field_id]);
        
        if($this->db->trans_status()===FALSE)
        {
            $this->session->set_flashdata('response','<div class="alert alert-danger alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true"></button>
                <strong>Error!</strong> Something went wrong. Please check. </div>');
				redirect(SITE_URL);
        }
        else
        {
            $this->db->trans_commit();
            $this->session->set_flashdata('response','<div class="alert alert-success alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true"></button>
                <strong>Success!</strong> Record deleted successfully! </div>');	
        }
        redirect(SITE_URL.'view_custom_fields');
	}
}