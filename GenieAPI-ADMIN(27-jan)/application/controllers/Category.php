<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Category extends CI_Controller {

	public  function __construct() 
	{
        parent::__construct();
        $this->load->model('Common_model');
        $this->load->model('Charges_model');
	}

	public function category_list()
	{
		$data['parent_page'] = 'category';
		$data['cur_page'] = 'category';
		
		$data['sn'] = 1;
		$data['record'] = $this->Charges_model->get_categorys();
		
		$this->load->view('category',$data);
	}
	
	public function add_category()
	{
		if($_FILES['filImage1']['name']!='')
        {
            $config['file_name'] = rand().$_FILES['filImage1']['name'];
            $config['upload_path'] = './uploads/categories/';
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
					"logo"=>$image,
					"name"=>$this->input->post('texCategoryName1'),
					"created_time"=>DATE_TIME
				];
		//print_r($data);die;
		$record = $this->Common_model->insert_data('category',$data);  
		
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

        redirect(SITE_URL.'category');
	}
	public function update_category()
	{
		$category_id = $this->input->post('hidCategory1',TRUE);
		
        if($category_id == ''){
            redirect(SITE_URL);
            exit;
        }
		
		if($_FILES['texImage111']['name']!='')
        {
            $config['file_name'] = rand().$_FILES['texImage111']['name'];
            $config['upload_path'] = './uploads/categories/';
            $config['allowed_types'] = 'gif|jpg|png|jpeg|JPG';
            $this->load->library('upload', $config);
            $this->upload->initialize($config);
            $this->upload->do_upload('texImage111');
            $fileData = $this->upload->data();
            $image = $config['file_name'];
        }
        else
        {
            $image = $this->input->post('fileImage1',TRUE);;
        }
		
		$data = [
					"logo"=>$image,
					"name"=>$this->input->post('texCategoryName111'),
				];
		$where = array('category_id'=>$category_id);
        $result = $this->Common_model->update_data('category',$data,$where);   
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
		redirect(SITE_URL.'category');  
	}
	public function delete_category()
	{
		$category_id = $this->uri->segment(2);
        $row_delete =$this->Common_model->delete_record('category', ['category_id' => $category_id]);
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
		redirect(SITE_URL.'category');  
	}
	
}