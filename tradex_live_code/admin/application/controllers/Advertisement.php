<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Advertisement extends CI_Controller {

	public  function __construct() 
	{
        parent::__construct();
        $this->load->model('Common_model');
        $this->load->model('Charges_model');
	}
	
	public function advertisement_list()
	{
		$data['parent_page'] = 'advertisement';
		$data['cur_page'] = 'advertisement';
		$data['page_title'] = "TradeX Admin | Advertisements";
		$data['sn'] = 1;
		$data['record'] = $this->Charges_model->get_advertisement();
		
		$this->load->view('advertisement',$data);
	}
	
	public function add_advertisement()
	{
		if($_FILES['filImage1']['name']!='')
        {
            $config['file_name'] = rand().$_FILES['filImage1']['name'];
            $config['upload_path'] = './uploads/ads/';
            $config['allowed_types'] = 'gif|jpg|png|jpeg|JPG';
            $this->load->library('upload', $config);
            $this->upload->initialize($config);
            $this->upload->do_upload('filImage1');
            $fileData = $this->upload->data();
            $image = $config['file_name'];
        }
        else
        {
            $image = "";
        }
		
		$data = [
					"banner"=>$image
				];
		//print_r($data);die;
		$record = $this->Common_model->insert_data('advertisements',$data);  
		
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

        redirect(SITE_URL.'advertisement');
		
	}
	
	public function update_advertisement()
	{
		$id = $this->input->post('hidAdsId1',TRUE);
		
        if($id == ''){
            redirect(SITE_URL);
            exit;
        }
		
		if($_FILES['texImage111']['name']!='')
        {
            $config['file_name'] = rand().$_FILES['texImage111']['name'];
            $config['upload_path'] = './uploads/ads/';
            $config['allowed_types'] = 'gif|jpg|png|jpeg|JPG';
            $this->load->library('upload', $config);
            $this->upload->initialize($config);
            $this->upload->do_upload('texImage111');
            $fileData = $this->upload->data();
            $image = $config['file_name'];
        }
        else
        {
            $image = $this->input->post('fileImage1',TRUE);
        }
		$url=$this->input->post('url');
		
		$data = [
					"banner"=>$image,
					'url'=>$url
				];
		$where = array('id'=>$id);
        $result = $this->Common_model->update_data('advertisements',$data,$where);   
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
		redirect(SITE_URL.'advertisement'); 
	}
	
	public function delete_advertisement()
	{
		$id = $this->uri->segment(2);
        $row_delete =$this->Common_model->delete_record('advertisements', ['id' => $id]);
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
		redirect(SITE_URL.'advertisement');  
	}
	
	public function inactive_advertisement()
	{
		$id = $this->uri->segment(2);
	
		if($id == ''){
            redirect(SITE_URL);
            exit;
        }
		
		$data = [
					"status"=>0
				];
				
		$where = array('id'=>$id);
        $result = $this->Common_model->update_data('advertisements',$data,$where);   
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
		redirect(SITE_URL.'advertisement'); 
	}
	
	public function active_advertisement()
	{
		$id = $this->uri->segment(2);
		
		if($id == ''){
            redirect(SITE_URL);
            exit;
        }
		
		$data = [
					"status"=>1
				];
				
		$where = array('id'=>$id);
        $result = $this->Common_model->update_data('advertisements',$data,$where);   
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
		redirect(SITE_URL.'advertisement'); 
	}
}