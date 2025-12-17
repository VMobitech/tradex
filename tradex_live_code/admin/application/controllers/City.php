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
		$data['page_title'] = "TradeX Admin | Cities";
		$data['sn'] = 1;
		$data['state'] = $this->Common_model->get_data('state', ['status' => 1]);
		$data['record'] = $this->Charges_model->get_cities_details();
		
		$this->load->view('city',$data);
	}
	
	public function add_city()
	{
	        	$check_unique = $this->Common_model->get_value('city', ['name' => $this->input->post('name')], 'city_id');
		if($check_unique != "")
		{
			  $this->session->set_flashdata('response','<div class="alert alert-danger alert-dismissable">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true"></button>
                    <strong>Error!</strong> '.$this->input->post('name').' already exists, Try another. </div>');
		}
		else
		{ 
		    $data = [
					"state_id"=>$this->input->post('state_id'),
					"name"=>$this->input->post('name'),
					"is_popular" =>$this->input->post('is_popular')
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
		    
		}
	    
		 redirect(SITE_URL.'city');
	}
	
	public function update_city()
	{
		$state_id = $this->input->post('state_id');
		$city_id = $this->input->post('city_id');
	    $is_popular = $this->input->post('is_popular');
		
		#print_r($_POST); die;
		if($city_id == ''){
            redirect(SITE_URL);
            exit;
        }
        $check_unique = $this->Common_model->get_value('city', ['city_id !=' => $city_id,'name' => $this->input->post('name')], 'city_id');
   	   if($check_unique != "")
		{
			  $this->session->set_flashdata('response','<div class="alert alert-danger alert-dismissable">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true"></button>
                    <strong>Error!</strong> '.$this->input->post('name').' already exists, Try another. </div>');
		}
		else
		{  
		    $data = [
					"state_id"=>$this->input->post('state_id'),
					"name"=>$this->input->post('name'),
					"is_popular" =>$this->input->post('is_popular')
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
                    <strong>Success!</strong> Record updated successfully! </div>');
            }
		    
		}
		
		
		
		redirect(SITE_URL.'city'); 
	}
	
	public function delete_city()
	{
	     $city_id = $this->uri->segment(2);
	    	$check_unique = $this->Common_model->get_value('area', ['city_id' => $city_id], 'city_id');
		if($check_unique != "")
		{
			 $this->session->set_flashdata('response','<div class="alert alert-danger alert-dismissable">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true"></button>
                    <strong>Error!</strong> You have areas with this city, can not delete Directly. </div>');
		}
		else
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
                    <strong>Success!</strong> Record deleted successfully! </div>');
            }
		}
		
		redirect(SITE_URL.'city');  
	}
	
}