<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class area extends CI_Controller {

	public  function __construct() 
	{
        parent::__construct();
        $this->load->model('Common_model');
        $this->load->model('Charges_model');
	}
	
	public function area_list()
	{
		$data['parent_page'] = 'area';
		$data['cur_page'] = 'area';
		$data['page_title'] = "TradeX Admin | Area";
		$data['sn'] = 1;
		$data['cities'] = $this->Common_model->get_data('city', ['status' => 1]);
		$data['record'] = $this->Charges_model->get_area_details();
		#print_r($data['record']); die;
		$this->load->view('area',$data);
	}
	
	public function add_area()
	{
		$data = [
			"city_id"=>$this->input->post('city_id'),
			"name"=>$this->input->post('name')
		];
				
		$record = $this->Common_model->insert_data('area',$data);  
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

        redirect(SITE_URL.'area');
	}
	
	public function update_area()
	{
		$area_id = $this->input->post('area_id');
		
		if($area_id == ''){
            redirect(SITE_URL);
            exit;
        }
		
		$data = [
			"city_id"=>$this->input->post('city_id'),
			"name"=>$this->input->post('name')
		];
		$where = array('area_id'=>$area_id);
        $result = $this->Common_model->update_data('area',$data,$where);   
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
		redirect(SITE_URL.'area'); 
	}
	
	public function delete_area()
	{
		$area_id = $this->uri->segment(2);
        $row_delete =$this->Common_model->delete_record('area', ['area_id' => $area_id]);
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
		redirect(SITE_URL.'area');  
	}
	
}