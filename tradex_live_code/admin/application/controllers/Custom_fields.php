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
		$data['page_title'] = "TradeX Admin | Add Custom Fields";
		
		$this->load->view('add_custom_field',$data);
	}
	
	public function insert_custom_fields()
	{
	    
        $order = $this->input->post('field_order1',TRUE);
	    $sub_category = $this->input->post('selSubCategory1',TRUE);
	    $category = $this->input->post('selCategory1',TRUE);
        $fiel_name = $this->input->post('texFieldName1',TRUE);
        $checkorder = $this->Common_model->get_value('custom_fields', ['category_id' => $category, 'sub_category_id' => $sub_category, 'field_order' => $order], 'field_id');
        if($checkorder != "")
        {
            $this->session->set_flashdata('response','<div class="alert alert-danger alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true"></button><strong>Error!</strong> Sort order is already exists for other field </div>');
            redirect(SITE_URL.'custom_fields');
        }
	    $check_field = $this->Common_model->get_value('custom_fields', ['category_id' => $category, 'sub_category_id' => $sub_category, 'name' => $fiel_name], 'field_id');
        if($check_field != "")
        {
            $check_order = $this->Common_model->get_value('custom_fields', ['category_id' => $category, 'sub_category_id' => $sub_category, 'name' => $fiel_name, 'field_order' => $order], 'field_id');
            if($check_order != "")
            {
                $this->session->set_flashdata('response','<div class="alert alert-danger alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true"></button><strong>Error!</strong> Sort order is already exists for field </div>');
                redirect(SITE_URL.'custom_fields');
            }
            $this->session->set_flashdata('response','<div class="alert alert-danger alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true"></button><strong>Error!</strong> field name is already exists for this field </div>');
            redirect(SITE_URL.'custom_fields');
        }
	    
		$request = $this->input->post('cheRequest',TRUE);
		if($request == '')
		{
			$request = 'No';
		}
		
		$parent_id = $this->input->post('parent_id',TRUE);
		if($parent_id == '0'){	$is_dependency = 'No'; }else { $is_dependency = 'Yes';  }
		
		$data = [
			"field_type"=>$this->input->post('selType',TRUE),
			"is_required"=>$request,
			"field_order"=>$this->input->post('field_order1',TRUE),
			"name"=>$this->input->post('texFieldName1',TRUE),
			"parent_id"=>$this->input->post('parent_id',TRUE),
			"category_id"=>$this->input->post('selCategory1'),
			"sub_category_id"=>$this->input->post('selSubCategory1'),
			"is_dependency" =>$is_dependency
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
    		$this->Common_model->update_data('custom_fields_option',array('status' => 0),array('field_id' => $field_id)); 
    		for($i = 0; $i < count($field_options); $i++)
    		{
    			$data = [
    	            "parent_id"=>$this->input->post('parent_id',TRUE),
    				"field_id"=>$field_id,
    				"field_option"=>$field_options[$i]
    			];
                if(isset($_POST['optionid'][$i]) && !empty($_POST['optionid'][$i]))
                {
                    $data['status'] = 1;
                    $this->Common_model->update_data('custom_fields_option',$data,array('id' => $_POST['optionid'][$i], 'field_id' => $field_id));  
                }
                else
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
    
    /******************** Pranay Rudra **********************/
	
	public function update_custom_fields_option()
	{
        if(isset($_POST['hidId1']) && $_POST['hidId1'] != '')
        {
            $field_id = $this->input->post('hidId1');
            $order = $this->input->post('field_order1',TRUE);
            $sub_category = $this->input->post('selSubCategory1',TRUE);
            $category = $this->input->post('selCategory1',TRUE);
            $fiel_name = $this->input->post('texFieldName1',TRUE);
            $check_field = $this->Common_model->get_value('custom_fields', ['category_id' => $category, 'sub_category_id' => $sub_category, 'name' => $fiel_name, 'field_id !=' => $field_id], 'field_id');
            if($check_field != "")
            {
                $check_order = $this->Common_model->get_value('custom_fields', ['category_id' => $category, 'sub_category_id' => $sub_category, 'name' => $fiel_name, 'field_order' => $order, 'field_id !=' => $field_id], 'field_id');
                if($check_order != "")
                {
                    echo '<div class="alert alert-danger alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true"></button><strong>Error!</strong> Sort order is already exists for field </div>';
                    exit;
                }
                echo '<div class="alert alert-danger alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true"></button><strong>Error!</strong> field name is already exists for this field </div>';
                exit;
            }
            $request = $this->input->post('cheRequest',TRUE);
            if($request == '')
            {
                $request = 'No';
            }
            $parent_id = $this->input->post('parent_id',TRUE);
		if($parent_id == '0'){	$is_dependency = 'No'; }else {  $is_dependency = 'Yes';  }
            $data = [
                "field_type"=>$this->input->post('selType',TRUE),
                "is_required"=>$request,
                "field_order"=>$this->input->post('field_order1',TRUE),
                "name"=>$this->input->post('texFieldName1',TRUE),
                "parent_id"=>$this->input->post('parent_id',TRUE),
                "category_id"=>$this->input->post('selCategory1'),
                "sub_category_id"=>$this->input->post('selSubCategory1'),
                "is_dependency"=>$is_dependency
            ];
            $where = array('field_id' => $field_id);
            $last_id = $this->Common_model->update_data('custom_fields',$data,$where);
            if($this->input->post('selType') == "checkbox" || $this->input->post('selType') == "dropdown" || $this->input->post('selType') == "radio")
            {
                if($this->input->post('option', TRUE))
                {
                    $option = implode(",",$this->input->post('option'));
                    $field_options = explode(",",$option);
                    $this->Common_model->update_data('custom_fields_option',array('status' => 0),array('field_id' => $field_id)); 
                    for($i = 0; $i < count($field_options); $i++)
                    {
                        $data = [
                            "parent_id"=> isset($_POST['dependency_parent_id'])?$_POST['dependency_parent_id']:0,
                            "field_id"=>$field_id,
                            "field_option"=>$field_options[$i]
                        ];
                        if(isset($_POST['optionid'][$i]) && !empty($_POST['optionid'][$i]))
                        {
                            $data['status'] = 1;
                            $this->Common_model->update_data('custom_fields_option',$data,array('id' => $_POST['optionid'][$i], 'field_id' => $field_id));  
                        }
                        else
                            $this->Common_model->insert_data('custom_fields_option',$data); 
                    }
                }
                if($this->db->trans_status()===FALSE)
                {
                    echo '<div class="alert alert-danger alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true"></button><strong>Error!</strong> Something went wrong. Please check. </div>';
                    exit;
                }
                else
                {
                    $this->db->trans_commit();
                    $this->session->set_flashdata('response','<div class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true"></button><strong>Success!</strong> Record updated successfully! </div>');	
                    echo 'success';	
                    exit;
                }
            }
            else
            {
                $this->session->set_flashdata('response','<div class="alert alert-success alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true"></button><strong>Success!</strong> Record updated successfully! </div>');	
                 echo 'success';	
                exit;
            }
        }
        else
        {
            echo '<div class="alert alert-danger alert-dismissable"><button type="button" class="close" data-dismiss="alert" aria-hidden="true"></button><strong>Error!</strong> Something went wrong. Please check. </div>';
            exit;
        }
		
	}
    /********************** End ***************************/
    
	public function custom_field_options($id)
	{
		$data['field'] = $this->Charges_model->get_field($id);
		if (empty($data['field'])) {
            redirect(SITE_URL . 'custom_fields');
        }
		$data['options'] = $this->Charges_model->get_field_all_options($id);
		$data['field_categories'] = $this->Charges_model->get_field_categories($id);
		$data['field_options'] = $this->Common_model->get_data('custom_fields_option', ['field_id' => $data['field']->parent_id, 'status' => 1], ['id', 'field_option']);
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
		$data['page_title'] = "TradeX Admin | Custom Fields List";
		$this->load->view('view_custom_fields',$data);
	}
	public function edit_custom_filed($id = NULL)
    {
        $data['field'] = $this->Charges_model->get_field($id);
		if (empty($data['field'])) {
            redirect(SITE_URL . 'view_custom_fields');
        }
        $data['options'] = $this->Charges_model->get_field_all_options($id);
		$data['field_categories'] = $this->Charges_model->get_field_categories($id);
		$data['field_options'] = $this->Common_model->get_data('custom_fields_option', ['field_id' => $data['field']->parent_id, 'status' => 1], ['id', 'field_option']);
        $data['custom_fields_option'] = $this->Common_model->get_data('custom_fields_option', ['field_id' => $id, 'status' => 1], ['id', 'field_option', 'parent_id']);
		echo $this->load->view('edit-custom-field-option', $data, true);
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
	public function get_dependencyoptions_by_dependency_id()
	{
		if($this->input->post('dependency_id'))
        {
            echo $this->Charges_model->fetch_dependency_options($this->input->post('dependency_id'));
        }
	}
	
	public function get_brands_by_cat_sub_catIds()
	{
		if($this->input->post('category_id') & $this->input->post('sub_category_id'))
        {
            echo $this->Charges_model->get_brands_by_catId_subcatId($this->input->post('category_id'),$this->input->post('sub_category_id'));
        }
	}
	
}