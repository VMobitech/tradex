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
		
		$data['sn'] = 1;
		$data['record'] = $this->Charges_model->get_states_details();
		
		$this->load->view('states',$data);
	}
	
	public function add_state()
	{
		$data = [
					"name"=>$this->input->post('name')
				];
				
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
                <strong>Success!</strong> Record Updated successfully! </div>');
        }
		redirect(SITE_URL.'state'); 
	}
	
	public function delete_state()
	{
		$state_id = $this->uri->segment(2);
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
                <strong>Success!</strong> Record Deleted successfully! </div>');
        }
		redirect(SITE_URL.'state');  
	}
	
}