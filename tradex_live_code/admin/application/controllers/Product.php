<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Product extends CI_Controller {

	public  function __construct() 
	{
        parent::__construct();
        $this->load->model('Common_model');
        $this->load->model('Charges_model');
        $this->load->library('notifications');
        $this->load->helper('firebase');
        date_default_timezone_set('Asia/Kolkata');
        $this->db->query("SET sql_mode=(SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''));");
       // error_reporting(E_ALL);
	}
	
	public function product_list()
	{
	    
	   // print_r("product");die;
		$data['parent_page'] = 'product';
		$data['cur_page'] = 'product';
		$data['page_title'] = "TradeX Admin | Products";
		$data['sn'] = 1;
	    $order = $this->input->post('order');
	   // echo $order;die;
		$data['record'] = $this->Charges_model->get_product_details($order);
		//print_r($this->db->last_query());die;
		$data['uae_record'] = $this->Charges_model->get_uae_product_details();
		//print_r($this->db->last_query());die;
		$this->load->view('product',$data);
	}
	
public function productDetailsById()
{
    
    $product_id = $this->input->post('product_id');
    $data = $this->Charges_model->get_product_by_Id($product_id);
    //print_r($data);die;
    // Initialize an array to store the data
    $response_data = array();
    
    foreach ($data as $row) {
        $created_at = date('d M Y, h:i A', strtotime($row->created_time));
        $product_images = $this->db->get_where('product_images', ['product_id' => $row->product_id])->result();
    
        // Build an array with the necessary data
        $product_details = array(
            'user' => $row->first_name . " " . $row->last_name,
            'name'=> $row->name,
            'category' => ($row->category_id == 18 ? "Salary" : "Price"),
            'price' => 'Rs.' . $row->price,
            'category_name' => $row->category_name,
            'sub_category_name' => $row->sub_category_name,
            'image'=>$row->image,
            'images'=>$product_images,
            'mobile' => $row->mobile_number,
            'location' => $row->location,
            'created_at' => $created_at,
            'description' => $row->description,
            'state' => ($row->is_sold == 1 ? "Soldout" : "Unsold"),
        );
    
        // Append product details to the response array
        $response_data[] = $product_details;
    }
    
    // Send the JSON response back to the client
    echo json_encode($response_data);
}
	
	public function view_product()
	{
	    $product_id = $this->uri->segment(2);
		$data['parent_page'] = 'product';
		$data['cur_page'] = 'product';

		$data['product_data'] = $this->Charges_model->get_product_details_by_id($product_id);
		$data['product_images'] = $this->Charges_model->get_product_images($product_id);
		$data['product_custome_data'] = $this->Charges_model->get_product_custome_data($product_id);
		$data['wishlist_count'] = count($this->Common_model->get_data('wishlist', ['product_id' => $product_id], 'wishlist_id'));
		
	//	print_r($data['product_data']);  echo "<prev>";  print_r($data['product_images']); 
		//echo"<prev>";
	//	print_r($data['product_custome_data']); echo"<prev>"; 
		//print_r($data['product_custome_data']);  die;
		$this->load->view('product_view',$data);
		//$this->load->view('ProductViewBkup',$data);
	}
	
	public function active_product()
	{
		$product_id = $this->uri->segment(2);
		
		if($product_id == '')
		{
            redirect(SITE_URL);
            exit;
        }
		
		$data = [
					"status"=>1
				];
				
		$where = array('product_id'=>$product_id);
        $result = $this->Common_model->update_data('product',$data,$where);   
        
        
        $user_id = $this->Common_model->get_data('product', ['product_id' => $product_id], 'user_id');
        $user_token = $this->Common_model->get_data('user_devices', ['user_id' => $user_id[0]['user_id']], 'device_token');
        
        $ids = explode(",", $user_id[0]['user_id']);
        
        $this->db->select("device_token");
        $this->db->from('user_devices');
        $this->db->where_not_in('user_id', $ids);
        $users = $this->db->get()->result_array();
        
        $this->db->select("*");
        $this->db->from('product');
        $this->db->where('user_id', $user_id[0]['user_id']);
        $single_users = $this->db->get()->result();
        
        $data_2 = [
                    "title" => " Hoorayy Your Product Just went Live !!!!!  ",
                    "description" => " Your Product Just went Live",
                    "created_at" => date("Y-m-d"),
                    "user_id" => $user_id[0]['user_id'],
                    'is_read'=>1
                ];
            $dataaa = array(
                    "title" => " Hoorayy Your Product Just went Live !!!!!  ",
                    "description" => " Your Product Just went Live",
                    "direction"=>"notification_screen"
                    );
        
        $result = $this->Common_model->insert_data('notifications',$data_2); 
       
        sendFirebaseNotification($user_token[0]['device_token'],'Hoorayy Your Product Just went Live !!!!! ', " Your Product Just went Live",['location'=>'home_screen']);
        // print_r($res);die;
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
		redirect(SITE_URL.'product');
	}
	
	public function inactive_product()
	{
		$product_id = $this->uri->segment(2);
		
		if($product_id == '')
		{
            redirect(SITE_URL);
            exit;
        }
		
		//old 14-06-2023
		$data = [
					"status"=>0
				];
				
		$where = array('product_id'=>$product_id);
        $result = $this->Common_model->update_data('product',$data,$where);   
        
        // $where = array('product_id'=>$product_id);
        // $result = $this->Common_model->delete_record('product',$where);
        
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
                <strong>Success!</strong> Record Deactivated successfully! </div>');
        }
		redirect(SITE_URL.'product');
	}
	
	public function sold_product_list()
	{
		$data['parent_page'] = 'Sold Products';
		$data['cur_page'] = 'Sold Products';
		
		$data['sn'] = 1;
		$data['record'] = $this->Charges_model->get_sold_product_details();
		
		$this->load->view('sold_product',$data);
	}
	
	public function unsold_product_list()
	{
		$data['parent_page'] = 'UnSold Products';
		$data['cur_page'] = 'UnSold Products';
		
		$data['sn'] = 1;
		$data['record'] = $this->Charges_model->get_unsold_product_details();
		
		$this->load->view('unsold_product',$data);
	}
	
	
	public function update_certified()
	{
		$product_id = $this->uri->segment(2);
		$data = [
					"certified"=>"Yes"
				];
		$where = array('product_id'=>$product_id);
        $result = $this->Common_model->update_data('product',$data,$where); 
        
         $getUser_id = $this->Common_model->get_value('product',array('product_id'=>$product_id),'user_id');
         $getUser_token = $this->Common_model->get_value('user_devices',array('user_id'=>$getUser_id),'device_token');
          
          $this->db->select('user.first_name,product.product_id');
          $this->db->from('user');
          $this->db->join('product','product.user_id=user.user_id');
          $this->db->where('product.product_id',$product_id);
          $name =  $this->db->get()->row();
        
        $pro_name = $this->Common_model->get_value('product',array('product_id'=>$product_id),'name');
        
        $dataa = array(
             "title"=>" Hi ".$name->first_name,
             "description" => "Your ".$pro_name. " is certified by admin".".",
             "direction"=>"home_screen"
             );
            
            $data = array(
             "title"=>" Hi ".$name->first_name,
             "description" => "Your ".$pro_name. " is certified by admin".".",
             "created_at" => date("Y-m-d"),
             "user_id" => $getUser_id,
             'is_read'=>1
            );
            
      
        sendFirebaseNotification($getUser_token," Hi ".$name->first_name, "Your ".$pro_name. " is certified by admin".".",['location'=>'home_screen']);
        $this->Common_model->insert_data('notifications',$data);
		redirect(SITE_URL.'product');
	}
	
	public function update_un_certify()
	{
		$product_id = $this->uri->segment(2);
		$data = [
					"certified"=>"No"
				];
		$where = array('product_id'=>$product_id);
        $result = $this->Common_model->update_data('product',$data,$where); 
		redirect(SITE_URL.'product');
	}
	
	public function delete_product($id)
	{
	      $product_id = $id;
	   // $this->db->where('product_id ', $product_id);
       // $this->db->delete('product');
     
        $tables = array('product', 'product_images');
        $this->db->where('product_id', $product_id);
        $this->db->delete($tables);
        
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
		redirect(SITE_URL.'product');
	}
	
	public function get_chat_conversation()
	{
	  // $product_id = $this->input->post('product_id');
    //     $user_ids = $this->Common_model->get_data('product', ['product_id' => $product_id], 'user_id');
    //     $chat_data =  $this->Charges_model->get_chat_list($product_id);
        
    //     $user_details = array();
        
    //     foreach ($chat_data as $row) {
    //         $this->db->select('CONCAT(us.first_name, "  ", us.last_name) as username, us.mobile, us.image, chat.chat_id, chat.product_id, chat.receiver_id,chat_responses.datetime,chat_responses.response_id');
    //         $this->db->from('user us');
    //         $this->db->join('chat', 'chat.sender_id=us.user_id', 'left');
    //         $this->db->join('chat_responses', 'chat_responses.chat_id=chat.chat_id', 'left');
    //         $this->db->where('us.user_id', $row['sender_id']);
    //         $this->db->where('chat.product_id', $product_id);
    //         $this->db->order_by('chat_responses.response_id', 'desc');
    //         $this->db->group_by('us.user_id');
    //         $result = $this->db->get()->result();
        
    //         if (!empty($result)) {
    //             $user_details[] = $result[0]; // Assuming you want only the first result for each sender_id
    //         }
    //     }
        
    //     $count = count($user_details);
        
    //     if ($count > 0) {
    //         echo json_encode(array('status' => 200, 'data' => $user_details, 'count' => $count));
    //     } else {
    //         echo json_encode(array('status' => 400, 'count' => $count));
    //     }
    
        $product_id = $this->input->post('product_id');
        $user_ids = $this->Common_model->get_data('product', ['product_id' => $product_id], 'user_id');
        
        $chat_data =  $this->Charges_model->get_chat_list($product_id);
        
        $user_details = array();
        
            foreach ($chat_data as $row) 
            {
                $this->db->select('CONCAT(us.first_name, "  ", us.last_name) as username,chat_responses.sender_id, us.mobile, us.image, chat.chat_id, chat.product_id, chat.receiver_id, MAX(chat_responses.datetime) as datetime, product.name');
                // $this->db->select('COUNT(CASE WHEN chat_responses.is_read = "0" THEN 1 ELSE NULL END) as un_read_count', FALSE);
                $this->db->from('user us');
                $this->db->join('chat', 'chat.sender_id=us.user_id', 'left');
                $this->db->join('product', 'product.product_id=chat.product_id', 'left');
                $this->db->join('chat_responses', 'chat_responses.chat_id=chat.chat_id', 'left');
                $this->db->where('us.user_id', $row['sender_id']);
                //$this->db->where('chat_responses.is_read', '0');
                //$this->db->where('chat_responses.sender_id !=', $user_ids[0]['user_id']);
                $this->db->where('chat.product_id', $product_id);
                $this->db->group_by('us.user_id');
            
                $result = $this->db->get()->result();
            //print_r($this->db->last_query());die;
                if (!empty($result)) {
                    $user_details[] = $result[0]; // Assuming you want only the first result for each sender_id
                }
            }
            
            // Sort the $user_details array based on datetime in descending order
            usort($user_details, function($a, $b) {
                return strtotime($b->datetime) - strtotime($a->datetime);
            });
            //print_r($this->db->last_query());die;
            $count = count($user_details);
            
            if ($count > 0) {
                echo json_encode(array('status' => 200, 'data' => $user_details, 'count' => $count));
            } else {
                echo json_encode(array('status' => 400, 'count' => $count));
            }
	}
	
	public function get_chat_responses()
	{
	    $chat_id = $this->input->post('chat_id');
	    if($chat_id != "")
	    {
	        $this->db->select('CONCAT(user.first_name, "  ", user.last_name) as username,chat_responses.attachment, user.mobile,user.image,chat_responses.sender_id,user.image as sender_image,u.image as receiver_image,chat_responses.receiver_id,chat_responses.message as sender, chat_responses.message as receiver,chat_responses.datetime');
	        $this->db->from('chat_responses');
	        $this->db->join('chat', 'chat.chat_id=chat_responses.chat_id','left');
	        $this->db->join('user', 'user.user_id=chat.sender_id','left');
	        $this->db->join('user u', 'u.user_id=chat.receiver_id','left');
	        $this->db->where('chat_responses.chat_id',$chat_id);
	        $user_details = $this->db->get()->result_array();
	        
	        echo json_encode(array('status'=>200,'data'=>$user_details));
	    }else{
	        echo json_encode(array('status'=>400,'message'=>'Something went wrong'));
	    }
	    
	}
	
	public function get_unread_count()
	{
	    $product_id = $this->input->post('product_id');
        $user_ids = $this->Common_model->get_data('product', ['product_id' => $product_id], 'user_id');
        $chat_data =  $this->Charges_model->get_chat_list($product_id);
        
        $un_read = array();
        foreach ($chat_data as $row) {
            $this->db->select('*');
            $this->db->from('chat_responses');
            $this->db->join('product', 'product.product_id=chat_responses.product_id');
            $this->db->where('chat_responses.is_read', "0");
            $this->db->where('chat_responses.product_id', $product_id);
            $this->db->where('chat_responses.sender_id', $user_ids[0]['user_id']);
            //$this->db->or_where('chat_responses.receiver_id', $user_ids[0]['user_id']);
            $this->db->where('chat_responses.receiver_id',$row['sender_id']);
            //$this->db->or_where('chat_responses.sender_id', $row['sender_id']);
            $res =  $this->db->get()->result(); 
            #print_r($this->db->last_query());die;
            $count = count($res);
                if ($count > 0) {
                    $un_read[] = array(
                        'sender_id' => $row['sender_id'],
                        'receiver_id' => $row['receiver_id'],
                        'unread_count' => $count
                    );
                }
            }
        
        echo json_encode(array('status' => 200, 'un_read_count' => $un_read));
	}
	
	public function get_bar_users() {
        
        $result=  $this->Charges_model->state_graph_count();
        // header('Content-Type: application/json');
        echo json_encode($result);
    }
    
    public function update_product() 
    {
        // Retrieve form data
        $product_id = $this->input->post('edit_product_id');
        $edit_description = $this->input->post('edit_description');
        $edit_price = $this->input->post('edit_price');
       
    
        // Update product details in the database
        $result = $this->Charges_model->updateproduct($product_id, $edit_description, $edit_price);
          //print_r($this->db->last_query());die;
        // Check if update was successful
        if ($result) {
            echo "Product details updated successfully.";
        } else {
            echo "Error updating product details.";
        }
        
    }

}