<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class State extends CI_Controller {

	public function __construct() 
	{
        parent::__construct();
        $this->load->model('Common_model');
        $this->load->model('Charges_model');
	}
	
	public function states_list()
	{
		$data['parent_page'] = 'states';
		$data['cur_page'] = 'states';
		$data['page_title'] = "TradeX Admin | States";
		$data['sn'] = 1;
		$data['record'] = $this->Charges_model->get_states_details();
		
		$this->load->view('states',$data);
	}
	
	public function add_state()
	{
	    $data = ["name"=>$this->input->post('name')];
	      $check_unique = $this->Common_model->get_value('state', ['name' => $this->input->post('name')], 'state_id');
		if($check_unique != "")
		{
			 $this->session->set_flashdata('response','<div class="alert alert-danger alert-dismissable">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true"></button>
                    <strong>Error!</strong> '.$this->input->post('name').' already exists, Try another. </div>');
		}
		else
		{
    	    $record = $this->Common_model->insert_data('state',$data);  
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
            redirect(SITE_URL.'state');
	}
	
	public function update_state()
	{
		$state_id = $this->input->post('state_id');
		
		if($state_id == ''){
            redirect(SITE_URL);
            exit;
        }
		
		$data = [
					"name"=>$this->input->post('name')
				];
				
		$check_unique = $this->Common_model->get_value('state', ['state_id !=' => $state_id ,'name' => $this->input->post('name')], 'state_id');
		if($check_unique != "")
		{
			 $this->session->set_flashdata('response','<div class="alert alert-danger alert-dismissable">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true"></button>
                    <strong>Error!</strong> '.$this->input->post('name').' already exists, Try another. </div>');
		}
		else
		{  
		    $where = array('state_id'=>$state_id);
            $result = $this->Common_model->update_data('state',$data,$where);   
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
	        redirect(SITE_URL.'state'); 
	}
	
	public function delete_state()
	{
		$state_id = $this->uri->segment(2);
		
		$check_unique = $this->Common_model->get_value('city', ['state_id' => $state_id], 'city_id');
		if($check_unique != "")
		{
			 $this->session->set_flashdata('response','<div class="alert alert-danger alert-dismissable">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true"></button>
                    <strong>Error!</strong> You have city with this state, can not delete Directly. </div>');
		}
		else
		{
            $row_delete =$this->Common_model->delete_record('state', ['state_id' => $state_id]);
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
    		redirect(SITE_URL.'state');  
	}
	
}