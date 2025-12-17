<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Product extends CI_Controller {

	public  function __construct() 
	{
        parent::__construct();
        $this->load->model('Common_model');
        $this->load->model('Charges_model');
	}
	
	public function product_list()
	{
		$data['parent_page'] = 'product';
		$data['cur_page'] = 'product';
		
		$data['sn'] = 1;
		$data['record'] = $this->Charges_model->get_product_details();
		
		$this->load->view('product',$data);
	}
	
	public function view_product()
	{
	    $product_id = $this->uri->segment(2);
		$data['parent_page'] = 'product';
		$data['cur_page'] = 'product';

		$data['product_data'] = $this->Charges_model->get_product_details_by_id($product_id);
		
		$this->load->view('product_view',$data);
	}
	
	public function active_product()
	{
		$product_id = $this->uri->segment(2);
		
		if($product_id == ''){
            redirect(SITE_URL);
            exit;
        }
		
		$data = [
					"status"=>1
				];
				
		$where = array('product_id'=>$product_id);
        $result = $this->Common_model->update_data('product',$data,$where);   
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
                <strong>Success!</strong> Record Updated successfully! </div>');
        }
		redirect(SITE_URL.'product');
	}
	
	public function inactive_product()
	{
		$product_id = $this->uri->segment(2);
		
		if($product_id == ''){
            redirect(SITE_URL);
            exit;
        }
		
		$data = [
					"status"=>2
				];
				
		$where = array('product_id'=>$product_id);
        $result = $this->Common_model->update_data('product',$data,$where);   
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
                <strong>Success!</strong> Record Updated successfully! </div>');
        }
		redirect(SITE_URL.'product');
	}
	
	
}