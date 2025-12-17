<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once (APPPATH . 'libraries/REST_Controller.php');

class User extends REST_Controller {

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
	
	public function test_sms_get()
	{
	    $template = '1045 is the One Time Password to login into your Genie Account.';
	    send_sms(7013836186, $template);
	}
	
	public function send_otp_post()
    {
        if($this->input->post() == FALSE)
        {
            $_POST = json_decode(file_get_contents("php://input"),true);
        }
        
    	$this->form_validation->set_rules('mobile', 'Mobile Number', 'required');
    	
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
            $user_id = $this->User_model->validate_user($this->post('mobile'));
            $user_status = $this->User_model->user_status($this->post('mobile'));
            
            if($user_status == 2)
            {
                $responseArray['status'] = STATUS_UNAUTHORIZED;
                $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
                $this->response($responseArray);
            }
            else if($user_status == 1)
            {
                //directly to home screen -- existing user
                $otp = generate_otp();
                
                $this->Common_model->update_data('user', ['otp' => $otp], ['user_id' => $user_id]);

                $message = $otp.' is the One Time Password to login into your Genie Account.';
                send_sms($this->post('mobile'), $message);
                
                $responseArray['status'] = STATUS_OK;
                $responseArray['message'] = "OTP sent successfully ".$otp;
                $responseArray['user_id'] = $user_id;
                $responseArray['action'] = 'verify_otp';
                $this->response($responseArray);
            }
            else
            {
                $otp = generate_otp();
                $message = $otp.' is the One Time Password to login into your Genie Account.';
                send_sms($this->post('mobile'), $message);

                $responseArray['status'] = STATUS_OK;
                $responseArray['message'] = "OTP sent successfully ".$otp;
                $responseArray['otp'] = $otp;
                $responseArray['mobile'] = $this->post('mobile');
                $responseArray['action'] = 'register';
                
                $this->response($responseArray);
            }
        }
        $this->response($responseArray);
    }
    
    public function verify_otp_post()
    {
        if($this->input->post() == FALSE)
        {
            $_POST = json_decode(file_get_contents("php://input"),true);
        }
        
    	$this->form_validation->set_rules('user_id', 'User ID', 'required');
    	$this->form_validation->set_rules('otp', 'OTP', 'required');
    	$this->form_validation->set_rules('device_id', 'Device ID', 'required');
    	$this->form_validation->set_rules('device_token', 'Device Token', 'required');
    	$user_token = md5(date('ymdhis'));
    	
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
            $user_data = $this->User_model->user_details($user_id);
            
            if($user_data[0]['otp'] == $this->post('otp'))
            {
                $device_id = $this->Common_model->get_value('user_devices', ['user_id' => $user_id], 'device_id');
                if($device_id != "")
                {
                    $this->Common_model->update_data('user_devices', ['is_active' => 'Yes', 'device_token' => $this->post('device_token'), 'user_token' => $user_token], ['user_id' => $user_id, 'device_id' => $device_id]);
                }
                else
                {
                    $data = [
                        'user_id' => $user_id,
                        'device_id' => $this->post('device_id'),
                        'device_token' => $this->post('device_token'),
                        'user_token' => $user_token,
                        'is_active' => 'Yes'
                    ];
                    
                    $this->Common_model->insert_data('user_devices', $data);
                }
                
                $responseArray['status'] = STATUS_OK;
                $responseArray['message'] = "OTP is Valid";
                $responseArray['otp'] = $user_data[0]['otp'];
                $responseArray['data'] = $user_data[0];
                $responseArray['data']['user_token'] = $user_token;
                $responseArray['image_path'] = SITE_URL.'uploads/users/';
                $this->response($responseArray);
            }
            else
            {
                $responseArray['status'] = STATUS_BAD_REQUEST;
                $responseArray['message'] = "Invalid OTP";
                $this->response($responseArray);
            }
        }
        $this->response($responseArray);
    }
    
    public function register_post()
    {
        if($this->input->post() == FALSE)
        {
            $_POST = json_decode(file_get_contents("php://input"),true);
        }
        
    	$this->form_validation->set_rules('mobile', 'Mobile Number', 'required');
    	$this->form_validation->set_rules('first_name', 'First Name', 'required');
    	$this->form_validation->set_rules('last_name', 'Last Name', 'required');
    	$this->form_validation->set_rules('device_id', 'Device ID', 'required');
    	$this->form_validation->set_rules('device_token', 'Device Token', 'required');
    	
    	$user_token = md5(date('ymdhis'));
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
            $is_mobile_exists = $this->User_model->is_user_mobile_exists($this->post('mobile'));
            
            if($is_mobile_exists == 1)
            {
                $responseArray['status'] = STATUS_BAD_REQUEST;
                $responseArray['message'] = "This mobile number is already exists.";
                $this->response($responseArray);
            }
            else
            {
                $data = [
                    'mobile' => $this->post('mobile'),
                    'first_name' => $this->post('first_name'),
                    'last_name' => $this->post('last_name'),
                    'address' => $this->post('address')
                ];
                
                $user_id = $this->Common_model->insert_data('user', $data);
                
                $data = [
                    'user_id' => $user_id,
                    'device_id' => $this->post('device_id'),
                    'device_token' => $this->post('device_token'),
                    'user_token' => $user_token,
                    'is_active' => 'Yes'
                ];
                
                $this->Common_model->insert_data('user_devices', $data);
                    
                $user_data = $this->User_model->user_details($user_id);
                
                if($user_id)
                {
                    $responseArray['status'] = STATUS_OK;
                    $responseArray['message'] = "Registration successful";
                    $responseArray['data'] = $user_data[0];
                    $responseArray['data']['user_token'] = $user_token;
                    $responseArray['image_path'] =  SITE_URL.'uploads/users/';
                    $this->response($responseArray);
                }
                else
                {
                    $responseArray['status'] = STATUS_BAD_REQUEST;
                    $responseArray['message'] = "Something went wrong!";
                    $this->response($responseArray);
                }
            }
        }

        $this->response($responseArray);
    }
    
    public function social_login_post()
    {
        if($this->input->post() == FALSE)
        {
            $_POST = json_decode(file_get_contents("php://input"),true);
        }
        
    	$this->form_validation->set_rules('email', 'Email ID', 'required');
    	$this->form_validation->set_rules('login_type', 'Login Type', 'required');
    	$this->form_validation->set_rules('device_id', 'Device ID', 'required');
    	$this->form_validation->set_rules('device_token', 'Device Token', 'required');
    	
    	$user_token = md5(date('ymdhis'));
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
            $is_email_exists = $this->User_model->is_user_email_exists($this->post('email'));
            $user_id = $is_email_exists;
            
            if($is_email_exists != 0)
            {
                $user_data = $this->User_model->user_details($user_id);
                
                $device_id = $this->Common_model->get_value('user_devices', ['user_id' => $user_id], 'device_id');
                if($device_id != "")
                {
                    $this->Common_model->update_data('user_devices', ['is_active' => 'Yes', 'device_token' => $this->post('device_token'), 'user_token' => $user_token], ['user_id' => $user_id, 'device_id' => $device_id]);
                }
                else
                {
                    $data = [
                        'user_id' => $user_id,
                        'device_id' => $this->post('device_id'),
                        'device_token' => $this->post('device_token'),
                        'user_token' => $user_token,
                        'is_active' => 'Yes'
                    ];
                    
                    $this->Common_model->insert_data('user_devices', $data);
                }
                
                $responseArray['status'] = STATUS_OK;
                $responseArray['message'] = "Logged in successfully.";
                $responseArray['data'] = $user_data[0];
                $responseArray['data']['user_token'] = $user_token;
                $responseArray['image_path'] = SITE_URL.'uploads/users/';
                $this->response($responseArray);
            }
            else
            {
                $data = [
                    'email' => $this->post('email'),
                    'mobile' => NULL,
                    'first_name' => $this->post('name'),
                    'image_url' => $this->post('image_url'),
                    'login_type' => $this->post('login_type')
                ];
                
                $user_id = $this->Common_model->insert_data('user', $data);
                
                $data = [
                    'user_id' => $user_id,
                    'device_id' => $this->post('device_id'),
                    'device_token' => $this->post('device_token'),
                    'user_token' => $user_token,
                    'is_active' => 'Yes'
                ];
                
                $this->Common_model->insert_data('user_devices', $data);
                    
                $user_data = $this->User_model->user_details($user_id);
                
                if($user_id)
                {
                    $responseArray['status'] = STATUS_OK;
                    $responseArray['message'] = "Registration successful";
                    $responseArray['data'] = $user_data[0];
                    $responseArray['data']['user_token'] = $user_token;
                    $responseArray['image_path'] =  SITE_URL.'uploads/users/';
                    $this->response($responseArray);
                }
                else
                {
                    $responseArray['status'] = STATUS_BAD_REQUEST;
                    $responseArray['message'] = "Something went wrong!";
                    $this->response($responseArray);
                }
            }
        }

        $this->response($responseArray);
    }
    
    public function profile_post()
    {
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    $this->response($responseArray);
        }
        else
        {  
            $data = $this->User_model->user_details($headers['Userid']);
            
            if($data)
            {
                $responseArray['status'] = STATUS_OK;
                $responseArray['data'] = $data[0];
                $responseArray['image_path'] = SITE_URL.'uploads/users/';
                $this->response($responseArray);
            }
            else
            {
                $responseArray['status'] = STATUS_BAD_REQUEST;
                $responseArray['message'] = "No data found!";
                $this->response($responseArray);
            }
        }
    }
    
    public function edit_profile_post()
    {
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    $this->response($responseArray);
        }
        else
        {
            if(@$_FILES['image']['name']!='')
            {
                $config['file_name'] = date('YmdHis').'.'.get_file_extension($_FILES['image']['name']);
                $config['upload_path'] = './uploads/users/';
                $config['allowed_types'] = 'gif|jpg|png';
                $this->load->library('upload', $config);
                $this->upload->initialize($config);
                $this->upload->do_upload('image');
                $fileData = $this->upload->data();
                $image = $config['file_name'];
            }
            else
            {
                $image = $this->Common_model->get_value('user', ['user_id' => $headers['Userid']], 'image');  // old image
            }
            
            $data = [
                'first_name' => $this->post('first_name'),
                'last_name' => $this->post('last_name'),
                'mobile' => $this->post('mobile'),
                'email' => $this->post('email'),
                'gender' => $this->post('gender'),
                'dob' => date('Y-m-d', strtotime($this->post('dob'))),
                'address' => $this->post('address'),
                'image' => $image
            ];
            
            $this->Common_model->update_data('user', $data, ['user_id' => $headers['Userid']]);
            
            $data = $this->User_model->user_details($headers['Userid']);
            
            $responseArray['status'] = STATUS_OK;
            $responseArray['message'] = 'Profile updated successfully.';
            $responseArray['data'] = $data[0];
            $responseArray['image_path'] =  SITE_URL.'uploads/users/';
            $this->response($responseArray);
        }
    }
    
    public function category_list_post()
    {
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    $this->response($responseArray);
        }
        else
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
    }
    
    public function sub_category_list_post()
    {
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    $this->response($responseArray);
        }
        else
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
    }
    
    public function home_screen_content_post()
    {
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    $this->response($responseArray);
        }
        else
        {
            $search = ['city_id' => $this->post('city_id'), 'latitude' => $this->post('latitude'), 'longitude' => $this->post('longitude')];
            
            $banners = $this->Common_model->get_data('banners', ['status'=>1], 'banner');
            $data = $this->User_model->products($headers['Userid'], $limit = 10, $search);
            $categories = $this->User_model->category_list($limit = 4);

            $responseArray['status'] = STATUS_OK;
            $responseArray['data']['product_image_path'] = SITE_URL.'uploads/products/';
            $responseArray['data']['banners_path'] = SITE_URL.'uploads/images/';
            $responseArray['data']['banners'] = $banners;
            $responseArray['data']['category_logo_path'] = SITE_URL.'uploads/categories/';
            $responseArray['data']['categories'] = $categories;
            $responseArray['data']['latest_deals'] = $this->User_model->products($headers['Userid'], $limit = 4, $search);
            $responseArray['data']['recommended_deals'] = $data;
            $this->response($responseArray);
        }
    }
    
    public function recommended_deals_post()
    {
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    $this->response($responseArray);
        }
        else
        {  
            $search = ['city_id' => $this->post('city_id'), 'latitude' => $this->post('latitude'), 'longitude' => $this->post('longitude')];
            $offset = ($this->post('page_no') - 1) * $this->post('per_page');
            $pagination = ['per_page' => $this->post('per_page'), 'offset' =>$offset];
            $data = $this->User_model->products($headers['Userid'], $limit = 10, $search);

            $responseArray['status'] = STATUS_OK;
            $responseArray['product_image_path'] = SITE_URL.'uploads/products/';
            $responseArray['data'] = $data;
            $this->response($responseArray);
        }
    }
    
    public function latest_deals_post()
    {
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    $this->response($responseArray);
        }
        else
        {  
            $search = ['city_id' => $this->post('city_id'), 'latitude' => $this->post('latitude'), 'longitude' => $this->post('longitude')];
            $offset = ($this->post('page_no') - 1) * $this->post('per_page');
            $pagination = ['per_page' => $this->post('per_page'), 'offset' =>$offset];
            $data = $this->User_model->latest_deals($headers['Userid'], $limit = "", $this->post('search_param'), $pagination, $search);

            $responseArray['status'] = STATUS_OK;
            $responseArray['product_image_path'] = SITE_URL.'uploads/products/';
            $responseArray['data'] = $data;
            $this->response($responseArray);
        }
    }
    
    public function filters_post()
    {
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    $this->response($responseArray);
        }
        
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
            $data = $this->User_model->filters($this->post('category_id'), $this->post('sub_category_id'));
            
            $responseArray['status'] = STATUS_OK;
            $responseArray['data'] = $data;
        }
        $this->response($responseArray);
    }
    
    public function custom_fields_list_post()
    {
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    $this->response($responseArray);
        }
        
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
            $data = $this->User_model->custom_fields($this->post('category_id'), $this->post('sub_category_id'));
            
            $responseArray['status'] = STATUS_OK;
            $responseArray['data'] = $data;
        }
        $this->response($responseArray);
    }
    
    public function dependency_data_post()
    {
        if($this->input->post() == FALSE)
        {
            $_POST = json_decode(file_get_contents("php://input"),true);
        }
        
    	$this->form_validation->set_rules('field_id', 'Field ID', 'required');
    	$this->form_validation->set_rules('option_id', 'Option ID', 'required');
    	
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
            $data = $this->User_model->custom_fields_dependency_data($this->post('field_id'), $this->post('option_id'));
            $responseArray['status'] = STATUS_OK;
            $responseArray['data'] = $data[0];
        }
        $this->response($responseArray);
    }
    
    public function states_list_get()
    {
        $data = $this->Common_model->get_data('state', ['status'=>1], ['state_id', 'name'], 'name');
        
        if($data)
        {
            $responseArray['status'] = STATUS_OK;
            $responseArray['data'] = $data;
        }
        else
        {
            $responseArray['status'] = 400;
	        $responseArray['message'] = "No Data";
        }
        $this->response($responseArray);
    }
    
    public function cities_list_get()
    {
        $data = $this->Common_model->get_data('city', ['state_id'=>$this->get('state_id')], ['city_id', 'name'], 'name');
        
        if($data)
        {
            $responseArray['status'] = STATUS_OK;
            $responseArray['data'] = $data;
        }
        else
        {
            $responseArray['status'] = 400;
	        $responseArray['message'] = "No Data";
        }
        $this->response($responseArray);
    }
    
    public function area_list_get()
    {
        $data = $this->Common_model->get_data('area', ['city_id'=>$this->get('city_id')], ['area_id', 'name'], 'name');
        
        if($data)
        {
            $responseArray['status'] = STATUS_OK;
            $responseArray['data'] = $data;
        }
        else
        {
            $responseArray['status'] = 400;
	        $responseArray['message'] = "No Data";
        }
        $this->response($responseArray);
    }
    
    public function brands_post()
    {
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    $this->response($responseArray);
        }
        
        if($this->input->post() == FALSE)
        {
            $_POST = json_decode(file_get_contents("php://input"),true);
        }
        
    	$this->form_validation->set_rules('brand_id', 'Brand ID', 'required');
    	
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
            $brands = $this->Common_model->get_data('brand', $where, ['brand_id as id', 'name']);
            $responseArray['status'] = STATUS_OK;
            $responseArray['data'] = $brands;
        }
        $this->response($responseArray);
    }
    
    //not using
    public function models_by_brand_id_post()
    {
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    $this->response($responseArray);
        }
        
        if($this->input->post() == FALSE)
        {
            $_POST = json_decode(file_get_contents("php://input"),true);
        }
        
    	$this->form_validation->set_rules('brand_id', 'Brand ID', 'required');
    	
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
            if($this->post('brand_id') && $this->post('brand_id')!="")
            {
                $where = ['brand_id' => $this->post('brand_id')];
            }
            else
            {
                $where = ['status' => 1];
            }
            $models = $this->Common_model->get_data('model', $where, ['model_id as id', 'name']);
            
            $responseArray['status'] = STATUS_OK;
            $responseArray['data'] = $models;
        }
        $this->response($responseArray);
    }
    
    public function create_post_post()
    {
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    $this->response($responseArray);
        }
        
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
            $data = [
                'user_id' => $headers['Userid'],
                'name' => $this->post('title'),
                'category_id' => $this->post('category_id'),
                'sub_category_id' => $this->post('sub_category_id'),
                'description' => $this->post('description'),
                'price' => $this->post('price'),
                'location' => $this->post('location'),
                'state_id' => $this->post('state_id'),
                'city_id' => $this->post('city_id'),
                'area_id' => $this->post('area_id'),
                'latitude' => $this->post('latitude'),
                'longitude' => $this->post('longitude'),
                'mobile_number' => $this->post('mobile_number'),
            ];
            
            $product_id = $this->Common_model->insert_data('product', $data);
            
            $field_id = $this->post('field_id');
            
            for($i=0; $i<count($field_id); $i++)
            {
                $data1 = [
                    'product_id' => $product_id,
                    'field_id' => $this->post('field_id')[$i],
                    'data' => $this->post('value')[$i]
                ];
                $this->Common_model->insert_data('custom_data', $data1);
            }
            
            $this->load->library('upload');
            $image = array();
            $ImageCount = count($_FILES['image']['name']);
           
            for($i = 0; $i < $ImageCount; $i++)
            {
                $_FILES['file']['name']       = date('YmdHis').$i.'.'.get_file_extension($_FILES['image']['name'][$i]);
                $_FILES['file']['type']       = $_FILES['image']['type'][$i];
                $_FILES['file']['tmp_name']   = $_FILES['image']['tmp_name'][$i];
                $_FILES['file']['error']      = $_FILES['image']['error'][$i];
                $_FILES['file']['size']       = $_FILES['image']['size'][$i];
    
                $uploadPath = './uploads/products/';
                $config['upload_path'] = $uploadPath;
                $config['allowed_types'] = 'jpg|jpeg|png|gif';
    
                $this->load->library('upload', $config);
                $this->upload->initialize($config);
    
                if($this->upload->do_upload('file')){
                    
                    $imageData = $this->upload->data();
                    $image = $imageData['file_name'];
                    
                    $images = ['product_id' => $product_id, 'image' => $image];
                    $this->Common_model->insert_data('product_images', $images);
                    
                    /* updating first image as display image*/
                    $this->Common_model->update_data('product', ['display_image' => $image], ['product_id' => $product_id]);
                }
            }
        
            $responseArray['status'] = STATUS_OK;
            $responseArray['message'] = 'Post created successfully';
            $this->response($responseArray);
        }
        $this->response($responseArray);
    }
    
    public function ad_banners_post()
    {
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    $this->response($responseArray);
        }
        else
        {
            $data = $this->Common_model->get_data('advertisements', ['status' => 1], ['id', 'banner']);
            
            if($data)
            {
                $responseArray['status'] = STATUS_OK;
                $responseArray['data'] = $data;
                $responseArray['image_path'] =  SITE_URL.'uploads/ads/';
                $this->response($responseArray);
            }
            else
            {
                $responseArray['status'] = STATUS_BAD_REQUEST;
                $responseArray['message'] = "No data found!";
                $this->response($responseArray);
            }
        }
    }
    
    public function my_posts_post()
    {
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    $this->response($responseArray);
        }
        else
        {
            $offset = ($this->post('page_no') - 1) * $this->post('per_page');
            $pagination = ['per_page' => $this->post('per_page'), 'offset' =>$offset];
            $data = $this->User_model->my_posts($headers['Userid'], $limit="", $pagination);
            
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
    }
    
    public function product_list_post()
    {
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    $this->response($responseArray);
        }
        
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
            $offset = ($this->post('page_no') - 1) * $this->post('per_page');
            $pagination = ['per_page' => $this->post('per_page'), 'offset' =>$offset];
            $search = ['city_id' => $this->post('city_id'), 'latitude' => $this->post('latitude'), 'longitude' => $this->post('longitude')];
            $data = $this->User_model->product_list($headers['Userid'], $this->post('category_id'), $this->post('sub_product_id'), $pagination, $search);
            
            if($data)
            {
                $responseArray['status'] = STATUS_OK;
                $responseArray['product_image_path'] = SITE_URL.'uploads/products/';
                $responseArray['total'] = count($data);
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
    
    public function product_list_by_location_post()
    {
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    $this->response($responseArray);
        }
        
        if($this->input->post() == FALSE)
        {
            $_POST = json_decode(file_get_contents("php://input"),true);
        }
        
    	$this->form_validation->set_rules('location', 'Location', 'required');
    	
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
            $offset = ($this->post('page_no') - 1) * $this->post('per_page');
            $pagination = ['per_page' => $this->post('per_page'), 'offset' =>$offset];
            $search = ['city_id' => $this->post('city_id'), 'latitude' => $this->post('latitude'), 'longitude' => $this->post('longitude')];
            $data = $this->User_model->product_list_by_location($headers['Userid'], $this->post('location'), $pagination, $search);
            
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
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    $this->response($responseArray);
        }
        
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
            
            $data = $this->User_model->product_details($headers['Userid'], $this->post('product_id'));
            $report_ad_keywords = $this->Common_model->get_data('report_ad_keywords', ['id>' => 0], ['id', 'name']);
            
            if($data)
            {
                $responseArray['status'] = STATUS_OK;
                $responseArray['product_image_path'] = SITE_URL.'uploads/products/';
                $responseArray['data'] = $data;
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
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    $this->response($responseArray);
        }
        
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
            $offset = ($this->post('page_no') - 1) * $this->post('per_page');
            $pagination = ['per_page' => $this->post('per_page'), 'offset' =>$offset];
            $sub_category_id = $this->Common_model->get_value('product', ['product_id' => $this->post('product_id')], 'sub_category_id');
            if(!$sub_category_id)
            {
                $responseArray['status'] = STATUS_BAD_REQUEST;
                $responseArray['message'] = "Invalid Product!";
                $this->response($responseArray);
            }
            $search = ['city_id' => $this->post('city_id'), 'latitude' => $this->post('latitude'), 'longitude' => $this->post('longitude')];
            $data = $this->User_model->related_products($headers['Userid'], $sub_category_id, $limit="", $this->post('search_param'), $pagination, $search);
            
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
    
    public function delete_post_post()
    {
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    $this->response($responseArray);
        }
        
        if($this->input->post() == FALSE)
        {
            $_POST = json_decode(file_get_contents("php://input"),true);
        }
        
    	$this->form_validation->set_rules('post_id', 'Post ID', 'required');
    	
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
            $res = $this->Common_model->update_data('product', ['status' => 0], ['product_id' => $this->post('post_id')]);

            if($res)
            {
                $responseArray['status'] = STATUS_OK;
                $responseArray['message'] = 'Post deleted successfully.';
                $this->response($responseArray);
            }
            else
            {
                $responseArray['status'] = STATUS_BAD_REQUEST;
                $responseArray['message'] = "Something went wrong!";
                $this->response($responseArray);
            }
        }
        $this->response($responseArray);
    }
    
    public function edit_post_post()
    {
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    $this->response($responseArray);
        }
        
        if($this->input->post() == FALSE)
        {
            $_POST = json_decode(file_get_contents("php://input"),true);
        }
        
    	$this->form_validation->set_rules('post_id', 'Post ID', 'required');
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
            $product_id = $this->post('post_id');
            $data = [
                'user_id' => $headers['Userid'],
                'name' => $this->post('title'),
                'category_id' => $this->post('category_id'),
                'sub_category_id' => $this->post('sub_category_id'),
                'description' => $this->post('description'),
                'price' => $this->post('price'),
                'location' => $this->post('location'),
                'state_id' => $this->post('state_id'),
                'city_id' => $this->post('city_id'),
                'area_id' => $this->post('area_id'),
                'mobile_number' => $this->post('mobile_number'),
            ];
            
            $this->Common_model->update_data('product', $data, ['product_id' => $product_id]);
            
            $field_id = $this->post('field_id');
            for($i=0; $i<count($field_id); $i++)
            {
                $data1 = [
                    'data' => $this->post('value')[$i]
                ];
                
                $this->Common_model->update_data('custom_data', $data1, ['product_id' => $product_id, 'field_id' => $this->post('field_id')[$i]]);
            }
            
            $deleted_images = $this->post('deleted_images');
            if($deleted_images)
            {
                for($i=0; $i < count($deleted_images); $i++)
                {
                    $image_name = $this->Common_model->get_value('product_images', ['image_id' => $deleted_images[$i]], 'image');
                    
                    //unlink(SITE_URL.'/uploads/products/'.$image_name);
                    
                    $this->Common_model->update_data('product_images', ['status' => 2], ['image_id' => $deleted_images[$i]]);
                }
            }
            
            if(@$_FILES['new_images']['name'])
            {
                $this->load->library('upload');
                $image = array();
                $ImageCount = count(@$_FILES['new_images']['name']);
               
                for($i = 0; $i < $ImageCount; $i++)
                {
                    $_FILES['file']['name']       = date('YmdHis').$i.'.'.get_file_extension($_FILES['new_images']['name'][$i]);
                    $_FILES['file']['type']       = $_FILES['new_images']['type'][$i];
                    $_FILES['file']['tmp_name']   = $_FILES['new_images']['tmp_name'][$i];
                    $_FILES['file']['error']      = $_FILES['new_images']['error'][$i];
                    $_FILES['file']['size']       = $_FILES['new_images']['size'][$i];
        
                    $uploadPath = './uploads/products/';
                    $config['upload_path'] = $uploadPath;
                    $config['allowed_types'] = 'jpg|jpeg|png|gif';
        
                    $this->load->library('upload', $config);
                    $this->upload->initialize($config);
        
                    if($this->upload->do_upload('file')){
                        
                        $imageData = $this->upload->data();
                        $image = $imageData['file_name'];
                        
                        $images = ['product_id' => $product_id, 'image' => $image];
                        $this->Common_model->insert_data('product_images', $images);
                        
                        /* updating first image as display image*/
                        $this->Common_model->update_data('product', ['display_image' => $image], ['product_id' => $product_id]);
                    }
                }
            }
        
            $responseArray['status'] = STATUS_OK;
            $responseArray['message'] = 'Post updated successfully';
            $this->response($responseArray);
        }
        $this->response($responseArray);
    }
    
    public function update_wishlist_post()
    {
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    $this->response($responseArray);
        }
        
        if($this->input->post() == FALSE)
        {
            $_POST = json_decode(file_get_contents("php://input"),true);
        }
        
    	$this->form_validation->set_rules('product_id', 'Product ID', 'required');
    	$this->form_validation->set_rules('status', 'Status', 'required');
    	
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
            if($this->post('status') == 1)
            {
                $data = [
                    'user_id' => $headers['Userid'],
                    'product_id' => $this->post('product_id'),
                    'status' => 1
                ];
                
                $check_wishlist = $this->Common_model->get_value('wishlist', $data, 'wishlist_id');
                
                if($check_wishlist)
                {
                    $responseArray['status'] = STATUS_OK;
                    $responseArray['message'] = 'Product already wishlisted';
                    $this->response($responseArray);
                }
                else
                {
                    $this->Common_model->insert_data('wishlist', $data);
                    
                    $responseArray['status'] = STATUS_OK;
                    $responseArray['wishlist_status'] = 1;
                    $responseArray['message'] = 'Added successfully';
                    $this->response($responseArray);
                }
            }
            else
            {
                $this->Common_model->update_data('wishlist', ['status' => 2], ['product_id' => $this->post('product_id'), 'user_id' => $headers['Userid']]);
                
                $responseArray['status'] = STATUS_OK;
                $responseArray['wishlist_status'] = 0;
                $responseArray['message'] = 'Deleted successfully';
                $this->response($responseArray);
            }
        }
        $this->response($responseArray);
    }
    
    public function wishlist_post()
    {
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    $this->response($responseArray);
        }
        else
        {
            $res = $this->User_model->wishlist($headers['Userid']);
            
            if($res)
            {
                $responseArray['status'] = STATUS_OK;
                $responseArray['data'] = $res;
                $this->response($responseArray);
            }
            else
            {
                $responseArray['status'] = STATUS_BAD_REQUEST;
                $responseArray['message'] = 'No data';
                $this->response($responseArray);
            }
        }
        $this->response($responseArray);
    }
    
    public function send_message_post()
    {
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    $this->response($responseArray);
        }
        
        if($this->input->post() == FALSE)
        {
            $_POST = json_decode(file_get_contents("php://input"),true);
        }
        
    	$this->form_validation->set_rules('product_id', 'Product ID', 'required');
    	$this->form_validation->set_rules('recipient_id', 'Recipient ID', 'required');
    	//$this->form_validation->set_rules('message', 'Message', 'required');
    	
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
            $user_id = $headers['Userid'];
            $receiver_id = $this->post('recipient_id');
            $product_id = $this->post('product_id');
            
            $where = "(c.sender_id = $user_id OR c.receiver_id = $receiver_id) AND product_id = $product_id AND c.status = 1";
        
            $this->db->select('c.chat_id');
            $this->db->from('chat c');
            $this->db->where($where);
            $res = $this->db->get();
            $data1 = $res->row_array();
    		$existing_chat_id = $data1['chat_id'];
		
            if($existing_chat_id!="")
            {
                $chat_id = $existing_chat_id;
                
                //updating latest message in main table
                $this->Common_model->update_data('chat', ['message' => $this->post('message')?$this->post('message'):"Image"], ['chat_id' => $chat_id]);
            }
            else
            {
                $data = [
                    'sender_id' => $headers['Userid'],
                    'receiver_id' => $this->post('recipient_id'),
                    'product_id' => $this->post('product_id'),
                ];
                
                $chat_id = $this->Common_model->insert_data('chat', $data);
            }
            
            $data = [
                'chat_id' => $chat_id,
                'product_id' => $this->post('product_id'),
                'sender_id' => $headers['Userid'],
                'receiver_id' => $this->post('recipient_id'),
                'message' => $this->post('message')?$this->post('message'):"",
            ];
            
            if(@$_FILES['attachment']['name']!='')
            {
                $config['file_name'] = date('YmdHis').'.'.get_file_extension($_FILES['attachment']['name']);
                $config['upload_path'] = './uploads/chat_images/';
                $config['allowed_types'] = 'gif|jpg|png';
                $this->load->library('upload', $config);
                $this->upload->initialize($config);
                $this->upload->do_upload('attachment');
                $fileData = $this->upload->data();
                $data['attachment'] = $config['file_name'];
            }
            else
            {
                $data['attachment'] = NULL;
            }
            
            $chat_id = $this->Common_model->insert_data('chat_responses', $data);
            
            $responseArray['status'] = STATUS_OK;
            $responseArray['message'] = 'Message sent successfully';
            $this->response($responseArray);
        }
        $this->response($responseArray);
    }
    
    public function chat_list_post()
    {
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    $this->response($responseArray);
        }
        else
        {
            $res = $this->User_model->get_chat_data($headers['Userid']);
            if($res)
            {
                $responseArray['status'] = STATUS_OK;
                $responseArray['data'] = $res;
                $this->response($responseArray);
            }
            else
            {
                $responseArray['status'] = STATUS_BAD_REQUEST;
                $responseArray['message'] = 'No data';
                $this->response($responseArray);
            }
        }
        $this->response($responseArray);
    }
    
    public function chat_responses_post()
    {
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    $this->response($responseArray);
        }
        
        if($this->input->post() == FALSE)
        {
            $_POST = json_decode(file_get_contents("php://input"),true);
        }
        
    	$this->form_validation->set_rules('product_id', 'Product ID', 'required');
    	$this->form_validation->set_rules('receiver_id', 'Receiver ID', 'required');
    	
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
            $product_status = $this->Common_model->get_value('product', ['product_id' => $this->post('product_id')], 'status');
            $res = $this->User_model->get_chat_responses($headers['Userid'], $this->post('receiver_id'), $this->post('product_id'));
            
            if($res)
            {
                $responseArray['status'] = STATUS_OK;
                $responseArray['product_id'] = $this->post('product_id');
                $responseArray['product_status'] = $product_status;
                $responseArray['data'] = $res;
                $this->response($responseArray);
            }
            else
            {
                $responseArray['status'] = STATUS_BAD_REQUEST;
                $responseArray['message'] = 'No data';
                $this->response($responseArray);
            }
        }
        $this->response($responseArray);
    }
    
    public function read_chat_post()
    {
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    $this->response($responseArray);
        }
        
        if($this->input->post() == FALSE)
        {
            $_POST = json_decode(file_get_contents("php://input"),true);
        }
        
    	$this->form_validation->set_rules('chat_id', 'Chat ID', 'required');
    	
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
            $res = $this->Common_model->update_data('chat', ['is_read' => '1'], ['chat_id' => $this->post('chat_id')]);

            $responseArray['status'] = STATUS_OK;
            $responseArray['message'] = 'success';
            $this->response($responseArray);
        }
        $this->response($responseArray);
    }
    
    public function delete_chat_post()
    {
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    $this->response($responseArray);
        }
        
        if($this->input->post() == FALSE)
        {
            $_POST = json_decode(file_get_contents("php://input"),true);
        }
        
    	$this->form_validation->set_rules('chat_id', 'Chat ID', 'required');
    	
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
            $this->Common_model->update_data('chat', ['status' => 2], ['chat_id' => $this->post('chat_id')]);
            
            $responseArray['status'] = STATUS_OK;
            $responseArray['message'] = 'Deleted successfully';
            $this->response($responseArray);
        }
        $this->response($responseArray);
    }
    
    public function seller_profile_post()
    {
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    $this->response($responseArray);
        }
        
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
            $offset = ($this->post('page_no') - 1) * $this->post('per_page');
            $pagination = ['per_page' => $this->post('per_page'), 'offset' =>$offset];
            $data = $this->User_model->user_details($this->post('seller_id'));
            $products = $this->User_model->my_posts($this->post('seller_id'), $limit = 5, $pagination);
            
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
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    $this->response($responseArray);
        }
        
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
            $offset = ($this->post('page_no') - 1) * $this->post('per_page');
            $pagination = ['per_page' => $this->post('per_page'), 'offset' =>$offset];
            $data = $this->User_model->my_posts($this->post('seller_id'), $limit="", $pagination);
            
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
    
    public function report_ad_keywords_post()
    {
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    $this->response($responseArray);
        }
        else
        {  
            $data = $this->Common_model->get_data('report_ad_keywords', ['id>' => 0], ['id', 'name']);
            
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
        $this->response($responseArray);
    }
    
    public function report_ad_post()
    {
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    $this->response($responseArray);
        }
        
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
            $data = ['product_id' => $this->post('product_id'), 'user_id' => $headers['Userid'], 'keyword' => $this->post('keyword')];
            $this->Common_model->insert_data('report_ad', $data);

            $responseArray['status'] = STATUS_OK;
            $responseArray['message'] = "Succesfully reported";
            $this->response($responseArray);
        }
        $this->response($responseArray);
    }
    
    public function content_get()
    {
        $data = $this->Common_model->get_data('content', ['id' => 1], ['about_us', 'terms', 'disclaimer']);
        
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
    
    public function support_post()
    {
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    $this->response($responseArray);
        }
        else
        {
            $data = $this->Common_model->get_data('support', ['status' => 1]);
            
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
    }
    
    public function mark_as_sold_post()
    {
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    $this->response($responseArray);
        }
        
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
            $validate_product = $this->Common_model->get_value('product', ['user_id' => $headers['Userid'], 'product_id' => $this->post('product_id')], 'product_id');
            
            if($validate_product == "")
            {
                $responseArray['status'] = STATUS_BAD_REQUEST;
                $responseArray['message'] = "Invalid Product!";
                $this->response($responseArray);
            }
            else
            {
                $res = $this->Common_model->update_data('product', ['is_sold' => 1], ['product_id' => $this->post('product_id')]);
                
                $responseArray['status'] = STATUS_OK;
                $responseArray['message'] = 'Success';
                $this->response($responseArray);
            }
        }
        $this->response($responseArray);
    }
    
    public function locations_post()
    {
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    $this->response($responseArray);
        }
        else
        {
            $data = $this->User_model->get_locations();
            $popular_cities = $this->Common_model->get_data('city', ['status' => 1, 'is_popular' => 1], ['city_id', 'name']);
            $responseArray['status'] = STATUS_OK;
            $responseArray['popular_cities'] = $popular_cities;
            $responseArray['data'] = $data;
        }
        $this->response($responseArray);
    }
    
    public function search_product_post()
    {
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    $this->response($responseArray);
        }
        
        if($this->input->post() == FALSE)
        {
            $_POST = json_decode(file_get_contents("php://input"),true);
        }
        
    	$this->form_validation->set_rules('search_param', 'Search Parameter', 'required');
    	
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
            $offset = ($this->post('page_no') - 1) * $this->post('per_page');
            $pagination = ['per_page' => $this->post('per_page'), 'offset' =>$offset];
            $search = ['city_id' => $this->post('city_id'), 'latitude' => $this->post('latitude'), 'longitude' => $this->post('longitude')];
            $data = $this->User_model->search_product($headers['Userid'], $this->post('search_param'), $this->post('category_id'), $this->post('sub_category_id'), $pagination, $search);
            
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
    
    public function search_suggestions_get()
    {
        $offset = ($this->get('page_no') - 1) * $this->get('per_page');
        $pagination = ['per_page' => $this->get('per_page'), 'offset' =>$offset];
        $search = ['city_id' => $this->get('city_id'), 'latitude' => $this->get('latitude'), 'longitude' => $this->get('longitude')];
        $data = $this->User_model->search_suggestions($this->get('search_param'), $pagination, $search);
        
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
        $this->response($responseArray);
    }
    
    public function wishlist_remove_all_post()
    {
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "Invalid Session or Token Mismatched";
    	    $this->response($responseArray);
        }
        else
        {
            $this->Common_model->update_data('wishlist', ['status' => 2], ['user_id' => $headers['Userid']]);
            
            $responseArray['status'] = STATUS_OK;
            $responseArray['message'] = 'Deleted successfully';
            $this->response($responseArray);
        }
        $this->response($responseArray);
    }
}