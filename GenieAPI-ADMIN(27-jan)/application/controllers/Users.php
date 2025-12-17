<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Users extends CI_Controller {

	public  function __construct() 
	{
        parent::__construct();
        $this->load->model('Common_model');
        $this->load->model('Charges_model');
	}
	
	public function users_list()
	{
		$data['parent_page'] = 'users';
		$data['cur_page'] = 'users';
		
		$data['sn'] = 1;
		$data['record'] = $this->Charges_model->get_users_details();
		
		$this->load->view('users',$data);
	}
	
	public function block_user()
	{
		$user_id = $this->uri->segment(2);
		
		if($user_id == ''){
            redirect(SITE_URL);
            exit;
        }
		
		$data = [
					"status"=>2
				];
				
		$where = array('user_id'=>$user_id);
        $result = $this->Common_model->update_data('user',$data,$where);   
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
		redirect(SITE_URL.'users'); 
	}
	
	public function unblock_user()
	{
		$user_id = $this->uri->segment(2);
		
		if($user_id == ''){
            redirect(SITE_URL);
            exit;
        }
		
		$data = [
					"status"=>1
				];
				
		$where = array('user_id'=>$user_id);
        $result = $this->Common_model->update_data('user',$data,$where);   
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
		redirect(SITE_URL.'users'); 
	}
	
	
}