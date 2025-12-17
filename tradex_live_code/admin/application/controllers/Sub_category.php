<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Sub_category extends CI_Controller {

	public  function __construct() 
	{
        parent::__construct();
        $this->load->model('Common_model');
        $this->load->model('Charges_model');
	}

	public function sub_category_list()
	{
		$data['parent_page'] = 'sub_category';
		$data['cur_page'] = 'sub_category';
		$data['page_title'] = "TradeX Admin | Sub Categories ";
		$data['sn'] = 1;
		$data['category'] = $this->Charges_model->get_categorys();
		$data['sub_category'] = $this->Charges_model->get_sub_categorys();
		
		$this->load->view('sub_category',$data);
	}
	
	public function add_sub_category()
	{
    	 $category_id = $this->input->post('selCategory1');
    	 $sub_category = $this->input->post('texSubCategoryName1');
	    $check_unique = $this->Common_model->get_value('sub_category', ['category_id'=>$category_id,'name' => $sub_category], 'sub_category_id');
		if($check_unique != "")
		{
			 $this->session->set_flashdata('response','<div class="alert alert-danger alert-dismissable">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true"></button>
                    <strong>Error!</strong> '.$sub_category.' already exists, Try another. </div>');
		}
		else
		{  
		    $data = [
    					"category_id"=>$this->input->post('selCategory1',TRUE),
    					"name"=>$this->input->post('texSubCategoryName1',TRUE),
    					"created_time"=>DATE_TIME
    				];
    		$record = $this->Common_model->insert_data('sub_category',$data);  
    		if($this->db->trans_status()===FALSE)
            {
                $this->session->set_flashdata('response','<div class="alert alert-danger alert-dismissable">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true"></button>
                    <strong>Error!</strong> Something went wrong. Please check. </div>');
            }
            else
            {
                $this->db->trans_commit();
                $this->session->set_flashdata('response','<div class="alert alert-success alert-dismissable">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true"></button>
                    <strong>Success!</strong> Record added successfully! </div>');
            }
		}	
    	
    
            redirect(SITE_URL.'sub_category');
	}
	public function update_sub_category()
	{
		$sub_category_id = $this->input->post('hidSubCategory1',TRUE);
		$category_id = $this->input->post('selCategory111',TRUE);
		$sub_category = $this->input->post('texSubCategoryName111',TRUE);
		
        if($sub_category_id == ''){
            redirect(SITE_URL);
            exit;
        }
		  $check_unique = $this->Common_model->get_value('sub_category', ['sub_category_id !=' => $sub_category_id,'category_id'=>$category_id,'name' => $sub_category], 'sub_category_id');
		if($check_unique != "")
		{
			 $this->session->set_flashdata('response','<div class="alert alert-danger alert-dismissable">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true"></button>
                    <strong>Error!</strong> '.$sub_category.' already exists, Try another. </div>');
		}
		else
		{ 
		   $data = [
					"category_id"=>$this->input->post('selCategory111',TRUE),
					"name"=>$this->input->post('texSubCategoryName111',TRUE)
				];
    		$where = array('sub_category_id'=>$sub_category_id);
            $result = $this->Common_model->update_data('sub_category',$data,$where);   
            if($this->db->trans_status()===FALSE)
            {
                $this->session->set_flashdata('response','<div class="alert alert-danger alert-dismissable">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true"></button>
                    <strong>Error!</strong> Something went wrong. Please check. </div>');
            }
            else
            {
                $this->db->trans_commit();
                $this->session->set_flashdata('response','<div class="alert alert-success alert-dismissable">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true"></button>
                    <strong>Success!</strong> Record updated successfully! </div>');
            } 
		    
		}
		
		redirect(SITE_URL.'sub_category');  
	}
	public function delete_sub_category()
	{
		$sub_category_id = $this->uri->segment(2);
        $row_delete =$this->Common_model->delete_record('sub_category', ['sub_category_id' => $sub_category_id]);
        if($this->db->trans_status()===FALSE)
        {
            $this->session->set_flashdata('response','<div class="alert alert-danger alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true"></button>
                <strong>Error!</strong> Something went wrong. Please check. </div>');
        }
        else
        {
            $this->db->trans_commit();
            $this->session->set_flashdata('response','<div class="alert alert-success alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true"></button>
                <strong>Success!</strong> Record deleted successfully! </div>');
        }
		redirect(SITE_URL.'sub_category');  
	}
	
	public function get_subcategorys_by_categoryid()
	{
		if($this->input->post('category_id'))
        {
            echo $this->Charges_model->fetch_subcategory($this->input->post('category_id'));
        }
	}
	
	public function active_sub_category()
	{
		$sub_category_id = $this->uri->segment(2);
		
		if($sub_category_id == ''){
            redirect(SITE_URL);
            exit;
        }
		
		$data = [
					"status"=>1
				];
				
		$where = array('sub_category_id'=>$sub_category_id);
        $result = $this->Common_model->update_data('sub_category',$data,$where);   
        if($this->db->trans_status()===FALSE)
        {
            $this->session->set_flashdata('response','<div class="alert alert-danger alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true"></button>
                <strong>Error!</strong> Something went wrong. Please check. </div>');
        }
        else
        {
            $this->db->trans_commit();
            $this->session->set_flashdata('response','<div class="alert alert-success alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true"></button>
                <strong>Success!</strong> Record updated successfully! </div>');
        }
		redirect(SITE_URL.'sub_category');
	}
	
	public function inactive_sub_category()
	{
		$sub_category_id = $this->uri->segment(2);
		
		if($sub_category_id == ''){
            redirect(SITE_URL);
            exit;
        }
		
		$data = [
					"status"=>0
				];
				
		$where = array('sub_category_id'=>$sub_category_id);
        $result = $this->Common_model->update_data('sub_category',$data,$where);   
        if($this->db->trans_status()===FALSE)
        {
            $this->session->set_flashdata('response','<div class="alert alert-danger alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true"></button>
                <strong>Error!</strong> Something went wrong. Please check. </div>');
        }
        else
        {
            $this->db->trans_commit();
            $this->session->set_flashdata('response','<div class="alert alert-success alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true"></button>
                <strong>Success!</strong> Record updated successfully! </div>');
        }
		redirect(SITE_URL.'sub_category');
	}
	
	
}