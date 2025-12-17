<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Banners extends CI_Controller {

	public  function __construct() 
	{
        parent::__construct();
        $this->load->model('Common_model');
        $this->load->model('Charges_model');
	}
	
	public function banners_list()
	{ 
		$data['parent_page'] = 'banners';
		$data['cur_page'] = 'banners';
		$data['page_title'] = "TradeX Admin | Banners";
		$data['sn'] = 1;
        if(isset($_GET['app']))
            $data['record'] = $this->Charges_model->get_appbanners();
        else
            $data['record'] = $this->Charges_model->get_banners(); 
		
		$this->load->view('banners',$data);
	}
	
	public function add_banner()
	{
		if($_FILES['filImage1']['name']!='')
        {
            $config['file_name'] = rand().$_FILES['filImage1']['name'];
            $config['upload_path'] = './uploads/images/';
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
        if(isset($_GET['app']))
            $record = $this->Common_model->insert_data('appbanners',$data);  
        else
            $record = $this->Common_model->insert_data('banners',$data);  
		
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
        if(isset($_GET['app']))
            redirect(SITE_URL.'banners?app'); 
        else
            redirect(SITE_URL.'banners');
		
	}
	
	public function update_banner()
	{
		$banner_id = $this->input->post('hidBannerId1',TRUE);
		
        if($banner_id == ''){
            redirect(SITE_URL);
            exit;
        }
		
		if($_FILES['texImage111']['name']!='')
        {
            $config['file_name'] = rand().$_FILES['texImage111']['name'];
            $config['upload_path'] = './uploads/images/';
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
		$url = $this->input->post('url');
		
		$data = [
					"banner"=>$image,
					"url"=>$url
				];
		$where = array('banner_id'=>$banner_id);
        if(isset($_GET['app']))
            $result = $this->Common_model->update_data('appbanners',$data,$where);  
        else
            $result = $this->Common_model->update_data('banners',$data,$where);   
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
		if(isset($_GET['app']))
            redirect(SITE_URL.'banners?app'); 
        else
            redirect(SITE_URL.'banners');
	}
	
	public function delete_banner()
	{
		$banner_id = $this->uri->segment(2);
        if(isset($_GET['app']))
            $row_delete =$this->Common_model->delete_record('appbanners', ['banner_id' => $banner_id]);
        else
            $row_delete =$this->Common_model->delete_record('banners', ['banner_id' => $banner_id]);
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
		if(isset($_GET['app']))
            redirect(SITE_URL.'banners?app'); 
        else
            redirect(SITE_URL.'banners'); 
	}
	
	public function inactive_banner()
	{
		$banner_id = $this->uri->segment(2);
	
		if($banner_id == ''){
            redirect(SITE_URL);
            exit;
        }
		
		$data = [
					"status"=>0
				];
				
		$where = array('banner_id'=>$banner_id);
		
					if(isset($_GET['app']))
        $result = $this->Common_model->update_data('appbanners',$data,$where);  
        else
        $result = $this->Common_model->update_data('banners',$data,$where);
        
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
	    if(isset($_GET['app']))
            redirect(SITE_URL.'banners?app'); 
        else
            redirect(SITE_URL.'banners'); 
	}
	
	public function active_banner()
	{
		$banner_id = $this->uri->segment(2);
		
		if($banner_id == ''){
            redirect(SITE_URL);
            exit;
        }
		
		$data = [
					"status"=>1
				];
				
		$where = array('banner_id'=>$banner_id);
			if(isset($_GET['app']))
        $result = $this->Common_model->update_data('appbanners',$data,$where);  
        else
        $result = $this->Common_model->update_data('banners',$data,$where);  
         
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
		if(isset($_GET['app']))
            redirect(SITE_URL.'banners?app'); 
        else
            redirect(SITE_URL.'banners'); 
	}
	
	
}