<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class City extends CI_Controller {
    
    public function __construct() 
	{
        parent::__construct();
        $this->load->model('Common_model');
		$this->load->model('Charges_model');
        
	}
	
	public function cities_list()
	{
		$data['parent_page'] = 'city';
		$data['cur_page'] = 'city';
		
		$data['sn'] = 1;
		$data['state'] = $this->Common_model->get_data('state', ['status' => 1]);
		$data['record'] = $this->Charges_model->get_cities_details();
		
		$this->load->view('city',$data);
	}
	
	public function add_city()
	{
		$data = [
					"state_id"=>$this->input->post('state_id'),
					"name"=>$this->input->post('name')
				];
		$record = $this->Common_model->insert_data('city',$data);  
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

        redirect(SITE_URL.'city');
	}
	
	public function update_city()
	{
		$state_id = $this->input->post('state_id');
		$city_id = $this->input->post('city_id');
		
		if($city_id == ''){
            redirect(SITE_URL);
            exit;
        }
		
		$data = [
					"state_id"=>$this->input->post('state_id'),
					"name"=>$this->input->post('name')
				];
		$where = array('city_id'=>$city_id);
        $result = $this->Common_model->update_data('city',$data,$where);   
        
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
		redirect(SITE_URL.'city'); 
	}
	
	public function delete_city()
	{
		$city_id = $this->uri->segment(2);
        $row_delete =$this->Common_model->delete_record('city', ['city_id' => $city_id]);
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
                <strong>Success!</strong> Record Deleted successfully! </div>');
        }
		redirect(SITE_URL.'city');  
	}
	
}