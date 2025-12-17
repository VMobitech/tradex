<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once (APPPATH . 'libraries/REST_Controller.php');

class User_web extends REST_Controller {

	public function __construct() 
	{
        parent::__construct();
        $this->load->model('User_model');
        $this->form_validation->set_error_delimiters("","")
        ->set_message('is_unique', 'The %s already exists. ')
        ->set_message('matches', 'The %s and %s does not match. ');
        
        header('Access-Control-Allow-Origin: *');
        header("Access-Control-Allow-Headers: X-API-KEY, Origin, X-Requested-With, Content-Type, Accept, Access-Control-Request-Method");
        header("Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE");
	}
	
	public function categories_and_sub_categories_get()
    {
        $data = $this->User_model->categories_and_sub_categories_list();
        
        if($data)
        {
            $responseArray['status'] = STATUS_OK;
            $responseArray['data'] = $data;
            $responseArray['image_path'] = SITE_URL.'uploads/categories/';
            $this->response($responseArray);
        }
        else
        {
            $responseArray['status'] = STATUS_BAD_REQUEST;
            $responseArray['message'] = "No data found!";
            $this->response($responseArray);
        }
    }
    
    public function category_list_get()
    {
        $data = $this->User_model->category_list();
        
        if($data)
        {
            $responseArray['status'] = STATUS_OK;
            $responseArray['data'] = $data;
            $responseArray['image_path'] = SITE_URL.'uploads/categories/';
            $this->response($responseArray);
        }
        else
        {
            $responseArray['status'] = STATUS_BAD_REQUEST;
            $responseArray['message'] = "No data found!";
            $this->response($responseArray);
        }
    }
    
    public function sub_category_list_get()
    {
        $data = $this->User_model->sub_category_list($this->post('category_id'));
        
        if($data)
        {
            $responseArray['status'] = STATUS_OK;
            $responseArray['data'] = $data;
            $this->response($responseArray);
        }
        else
        {
            $responseArray['status'] = STATUS_BAD_REQUEST;
            $responseArray['message'] = "No data found!";
            $this->response($responseArray);
        }
    }
    
    public function home_screen_content_get()
    {
        $search = ['city_id' => $this->post('city_id'), 'latitude' => $this->post('latitude'), 'longitude' => $this->post('longitude')];
            
        $banners = $this->Common_model->get_data('banners', ['status'=>1], 'banner');
        $appbanners = $this->Common_model->get_data('appbanners', ['status'=>1], 'banner');
        $data = $this->User_model->products($user_id="", $limit = 10, $search);
        $categories = $this->User_model->category_list($limit = 4);

        $responseArray['status'] = STATUS_OK;
        $responseArray['data']['product_image_path'] = SITE_URL.'uploads/products/';
        $responseArray['data']['banners_path'] = SITE_URL.'uploads/images/';
        $responseArray['data']['banners'] = $banners;
        $responseArray['data']['appbanners'] = $appbanners;
        $responseArray['data']['category_logo_path'] = SITE_URL.'uploads/categories/';
        $responseArray['data']['categories'] = $categories;
        $responseArray['data']['latest_deals'] = $this->User_model->products($user_id="", $limit = 4, $search);
        $responseArray['data']['recommended_deals'] = $data;
        $this->response($responseArray);
    }
    
    public function product_list_post()
    {
        if($this->input->post() == FALSE)
        {
            $_POST = json_decode(file_get_contents("php://input"),true);
        }
        
    	$this->form_validation->set_rules('category_id', 'Category ID', 'required');
    	$this->form_validation->set_rules('sub_category_id', 'Sub Category ID', 'required');
    	
    	if($this->form_validation->run() == FALSE)
    	{
    		$error_code=1;
    		$error_message=validation_errors();
    	}
    	if(@$error_code==1)
    	{
    		$responseArray['status'] = STATUS_BAD_REQUEST;
	    	$responseArray['message'] = strip_tags($error_message);
    	}
        else
        {
            $user_id = $this->post('user_id');
            $offset = ($this->post('page_no') - 1) * $this->post('per_page');
            $pagination = ['per_page' => $this->post('per_page'), 'offset' =>$offset];
            $search = ['city_id' => $this->post('city_id'), 'latitude' => $this->post('latitude'), 'longitude' => $this->post('longitude')];
            $data = $this->User_model->product_list($user_id, $this->post('category_id'), $this->post('sub_product_id'), $pagination, $search);
            
            if($data)
            {
                $responseArray['status'] = STATUS_OK;
                $responseArray['product_image_path'] = SITE_URL.'uploads/products/';
                $responseArray['data'] = $data;
                $this->response($responseArray);
            }
            else
            {
                $responseArray['status'] = STATUS_BAD_REQUEST;
                $responseArray['message'] = "No data found!";
                $this->response($responseArray);
            }
        }
        $this->response($responseArray);
    }
    
    public function product_details_post()
    {
        if($this->input->post() == FALSE)
        {
            $_POST = json_decode(file_get_contents("php://input"),true);
        }
        
    	$this->form_validation->set_rules('product_id', 'Product ID', 'required');
    	
    	if($this->form_validation->run() == FALSE)
    	{
    		$error_code=1;
    		$error_message=validation_errors();
    	}
    	if(@$error_code==1)
    	{
    		$responseArray['status'] = STATUS_BAD_REQUEST;
	    	$responseArray['message'] = strip_tags($error_message);
    	}
        else
        {
            $sub_category_id = $this->Common_model->get_value('product', ['product_id' => $this->post('product_id')], 'sub_category_id');
            
            $data = $this->User_model->product_details($user_id = "", $this->post('product_id'));
            $report_ad_keywords = $this->Common_model->get_data('report_ad_keywords', ['id>' => 0], ['id', 'name']);
            $related_ads = $this->User_model->related_products($user_id = "", $sub_category_id, $limit = 4);
            
            if($data)
            {
                $responseArray['status'] = STATUS_OK;
                $responseArray['product_image_path'] = SITE_URL.'uploads/products/';
                $responseArray['data'] = $data;
                $responseArray['related_ads'] = $related_ads;
                $responseArray['report_ad_keywords'] = $report_ad_keywords;
                $this->response($responseArray);
            }
            else
            {
                $responseArray['status'] = STATUS_BAD_REQUEST;
                $responseArray['message'] = "No data found!";
                $this->response($responseArray);
            }
        }
        $this->response($responseArray);
    }
    
    public function related_products_post()
    {
        if($this->input->post() == FALSE)
        {
            $_POST = json_decode(file_get_contents("php://input"),true);
        }
        
    	$this->form_validation->set_rules('product_id', 'Product ID', 'required');
    	
    	if($this->form_validation->run() == FALSE)
    	{
    		$error_code=1;
    		$error_message=validation_errors();
    	}
    	if(@$error_code==1)
    	{
    		$responseArray['status'] = STATUS_BAD_REQUEST;
	    	$responseArray['message'] = strip_tags($error_message);
    	}
        else
        {
            $user_id = $this->post('user_id');
            $offset = ($this->post('page_no') - 1) * $this->post('per_page');
            $pagination = ['per_page' => $this->post('per_page'), 'offset' =>$offset];
            $sub_category_id = $this->Common_model->get_value('product', ['product_id' => $this->post('product_id')], 'sub_category_id');
            $search = ['city_id' => $this->post('city_id'), 'latitude' => $this->post('latitude'), 'longitude' => $this->post('longitude')];
            $data = $this->User_model->related_products($user_id, $sub_category_id, $limit="", $this->post('search_param'), $pagination, $search);
            
            if($data)
            {
                $responseArray['status'] = STATUS_OK;
                $responseArray['product_image_path'] = SITE_URL.'uploads/products/';
                $responseArray['data'] = $data;
                $this->response($responseArray);
            }
            else
            {
                $responseArray['status'] = STATUS_BAD_REQUEST;
                $responseArray['message'] = "No data found!";
                $this->response($responseArray);
            }
        }
        $this->response($responseArray);
    }
    
    public function seller_profile_post()
    {
        if($this->input->post() == FALSE)
        {
            $_POST = json_decode(file_get_contents("php://input"),true);
        }
        
    	$this->form_validation->set_rules('seller_id', 'Seller ID', 'required');
    	
    	if($this->form_validation->run() == FALSE)
    	{
    		$error_code=1;
    		$error_message=validation_errors();
    	}
    	if(@$error_code==1)
    	{
    		$responseArray['status'] = STATUS_BAD_REQUEST;
	    	$responseArray['message'] = strip_tags($error_message);
    	}
        else
        {  
            $data = $this->User_model->user_details($this->post('seller_id'));
            $products = $this->User_model->my_posts($this->post('seller_id'), $limit = 5);
            
            if($data)
            {
                $responseArray['status'] = STATUS_OK;
                $responseArray['image_path'] = SITE_URL.'uploads/users/';
                $responseArray['product_image_path'] = SITE_URL.'uploads/products/';
                $responseArray['data'] = $data[0];
                $responseArray['seller_products'] = $products;
                $this->response($responseArray);
            }
            else
            {
                $responseArray['status'] = STATUS_BAD_REQUEST;
                $responseArray['message'] = "No data found!";
                $this->response($responseArray);
            }
        }
        $this->response($responseArray);
    }
    
    public function seller_products_post()
    {
        if($this->input->post() == FALSE)
        {
            $_POST = json_decode(file_get_contents("php://input"),true);
        }
        
    	$this->form_validation->set_rules('seller_id', 'Seller ID', 'required');
    	
    	if($this->form_validation->run() == FALSE)
    	{
    		$error_code=1;
    		$error_message=validation_errors();
    	}
    	if(@$error_code==1)
    	{
    		$responseArray['status'] = STATUS_BAD_REQUEST;
	    	$responseArray['message'] = strip_tags($error_message);
    	}
        else
        {  
            $data = $this->User_model->my_posts($this->post('seller_id'));
            
            if($data)
            {
                $responseArray['status'] = STATUS_OK;
                $responseArray['product_image_path'] = SITE_URL.'uploads/products/';
                $responseArray['data'] = $data;
                $this->response($responseArray);
            }
            else
            {
                $responseArray['status'] = STATUS_BAD_REQUEST;
                $responseArray['message'] = "No data found!";
                $this->response($responseArray);
            }
        }
        $this->response($responseArray);
    }
}