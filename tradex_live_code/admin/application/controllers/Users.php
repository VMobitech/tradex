<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Users extends CI_Controller {

	public  function __construct() 
	{
        parent::__construct();
        $this->load->model('Common_model');
        $this->load->model('Charges_model');
        $this->load->model('Images_model');
        $this->load->library('notifications');
        $this->load->helper('firebase');
        $this->db->query("SET sql_mode=(SELECT REPLACE(@@sql_mode, 'ONLY_FULL_GROUP_BY', ''));");
	}
	
	public function active_users_list()
	{
		$data['parent_page'] = 'users';
		$data['cur_page'] = 'users';
	    $data['page_title'] = "TradeX Admin | Active Users";
		$data['sn'] = 1;
		$from_date = $this->input->post('from_date');
		$to_date = $this->input->post('to_date');
		$data['record'] = $this->Charges_model->get_users_details($from_date,$to_date);
    	$data['uae_users'] = $this->Charges_model->get_uae_users($from_date,$to_date);
		
		$this->load->view('users',$data);
	}
	
	public function inactive_users_list()
	{
	    $data['parent_page'] = 'Inactive Users';
		$data['cur_page'] = 'Inactive Users';
	    $data['page_title'] = "TradeX Admin | Inactive Users";
		$data['sn'] = 1;
		$data['record'] = $this->Charges_model->get_inactive_users_details();
		$data['inactive_uae_users'] = $this->Charges_model->get_inactive_uae_users();
		$this->load->view('inactive_users',$data);
	}
	public function blocked_users()
	{
		$data['parent_page'] = 'users';
		$data['cur_page'] = 'blocked_users';
		
		$data['sn'] = 1;
		$data['record'] = $this->Charges_model->get_blocked_users_details();
		
		$this->load->view('blocked_users',$data);
	}
	
	public function uninstall_users()
	{
	    $data['page_title'] = "TradeX Admin | Uninstall Users";
	    $from_date = $this->input->post('from_date');
		$to_date = $this->input->post('to_date');
	    $data['record'] = $this->Charges_model->uninstall_users_details($from_date,$to_date);
	    $data['uninstall_uae_users'] = $this->Charges_model->get_uninstall_uae_users();
	    $this->load->view('uninstall_users',$data);
	}
	
	public function export_userlist()
	{
		$data['parent_page'] = 'users';
		$data['cur_page'] = 'users';
		
		$data['sn'] = 1;
		$userDetails = $this->Charges_model->get_users_details();
		require_once APPPATH.'third_party/PHPExcel.php';
			$this->excel = new PHPExcel(); 
			$objReader   = PHPExcel_IOFactory::createReader('Excel5');
			//print_r('<pre>'); //print_r($userDetails); 
			$objPHPExcel = new PHPExcel();
			$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(0, 1, "UserId");
			$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(1, 1, "Firstname");
			$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(2, 1, "Last_name");
			$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(3, 1, "Email");
			$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(4, 1, "Mobile");
			$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(5, 1, "DOB");
			$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(6, 1, "Gender");
			$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(7, 1, "Location");
			$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(8, 1, "Address");
			$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(9, 1, "Created on");
			
			$row = 2;
		
			foreach ($userDetails as $value)
			{
			   if($value['dob'] == '0000-00-00') $dob ='NULL'; else $dob = date('Y M d', strtotime($value['dob']));
			    
				 //print_r($value); 
				$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(0, $row, $value['user_id']);
				$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(1, $row, $value['first_name']);
				$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(2, $row, $value['last_name']);
				$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(3, $row, $value['email']);
				$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(4, $row, $value['mobile']);
				$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(5, $row, $dob);
				$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(6, $row, $value['gender']);
				$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(7, $row, $value['location']);
				$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(8, $row, $value['address']);
				$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(9, $row, date('Y M d', strtotime($value['created_time'])));
				
				
				$row++;
				$scname = 'TradeX_User_Details';
				$filename = $scname.".csv"; 
			}

			     header('Content-Type: application/vnd.ms-excel'); 
			     header('Content-Disposition: attachment;filename="'.$filename.'"');
			     header('Cache-Control: max-age=0'); 
			     $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'CSV');  
			     $objWriter->save('php://output');

			
	}
	
	public function print_userDetails()
	{
	    $page_data['sn'] = 1;
	   $page_data['userDetails'] = $this->Charges_model->get_users_details();
	   	$this->load->view('print_userDetails',$page_data);
	}
	
	
	
	public function export_De_active_userlist()
	{
		$data['parent_page'] = 'users';
		$data['cur_page'] = 'users';
		
		$data['sn'] = 1;
		$userDetails = $this->Charges_model->get_blocked_users_details();
		require_once APPPATH.'third_party/PHPExcel.php';
			$this->excel = new PHPExcel(); 
			$objReader   = PHPExcel_IOFactory::createReader('Excel5');
			//print_r('<pre>'); //print_r($userDetails); 
			$objPHPExcel = new PHPExcel();
			$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(0, 1, "UserId");
			$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(1, 1, "Firstname");
			$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(2, 1, "Last_name");
			$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(3, 1, "Email");
			$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(4, 1, "Mobile");
			$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(5, 1, "DOB");
			$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(6, 1, "Gender");
			$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(7, 1, "Location");
			$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(8, 1, "Address");
			$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(9, 1, "Created on");
			
			$row = 2;
		
			foreach ($userDetails as $value)
			{
			   if($value['dob'] == '0000-00-00') $dob ='NULL'; else $dob = date('Y M d', strtotime($value['dob']));
			    
				 //print_r($value); 
				$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(0, $row, $value['user_id']);
				$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(1, $row, $value['first_name']);
				$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(2, $row, $value['last_name']);
				$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(3, $row, $value['email']);
				$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(4, $row, $value['mobile']);
				$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(5, $row, $dob);
				$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(6, $row, $value['gender']);
				$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(7, $row, $value['location']);
				$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(8, $row, $value['address']);
				$objPHPExcel->getActiveSheet()->setCellValueByColumnAndRow(9, $row, date('Y M d', strtotime($value['created_time'])));
				
				
				$row++;
				$scname = 'TradeX_De_Activated_User_Details';
				$filename = $scname.".csv"; 
			}

			     header('Content-Type: application/vnd.ms-excel'); 
			     header('Content-Disposition: attachment;filename="'.$filename.'"');
			     header('Cache-Control: max-age=0'); 
			     $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'CSV');  
			     $objWriter->save('php://output');

			
	}
	
	public function print_De_active_userDetails()
	{
	    $page_data['sn'] = 1;
	   $page_data['userDetails'] = $this->Charges_model->get_blocked_users_details();
	   	$this->load->view('print_userDetails',$page_data);
	}
	///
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
		
		$data2 = [
					"user_token"=>" "
				];
				
		$where = array('user_id'=>$user_id);
        $result = $this->Common_model->update_data('user',$data,$where);   
        $res = $this->Common_model->update_data('user_devices',$data2,$where);  
        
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
                <strong>Success!</strong> Record updated successfully! </div>');
        }
		redirect(SITE_URL.'inactive_users_list'); 
	}
	
	public function userId_details()
	{
	    $userId = $this->input->post('user_id');
	    //print_r($userId); die;
	    $data['record'] = $this->Charges_model->get_users_details_by_Id($userId);
	    //print_r($data['record']);// die;
	    $first_name = $data['record'][0]['first_name'];
	    $last_name = $data['record'][0]['last_name'];
	     if(!empty($data['record'][0]['email'])) {  $email = $data['record'][0]['email'];} else { $email = "N/A";}
	    $mobile = $data['record'][0]['mobile'];
	    if($data['record'][0]['dob'] == '0000-00-00'){ $dob = '0000-00-00';}else { $dob =  date('d M Y', strtotime($data['record'][0]['dob'])); }
	    if(!empty($data['record'][0]['gender'])) {  $gender = $data['record'][0]['gender'];} else { $gender = "N/A";}  //$gender = $data['record'][0]['gender'];
	    $location = $data['record'][0]['location'];
	    $address = $data['record'][0]['address'];
	    $state = $data['record'][0]['state'];
	    $image = $data['record'][0]['image'];
	    $image_url =  SITE_URL.'uploads/users/'.$image; 
	    $NoImageFound =  SITE_URL.'uploads/products/NoImageFound.png';
	    
	   // $state='';
	   // if ($data['record'][0]['state']=="NULL") 
    //     {
    //         echo 'N/A';
    //     } else {
    //         $state = $data['record'][0]['state'];
    //     }
        
    //     if($data['record'][0]['address'] == "" || $data['record'][0]['address'] == "NULL"){
    //         echo $address = 'N/A';
    //     }else{
    //         $address = $data['record'][0]['address'];
    //     }
	   /* echo" <table style=width:80%; border:2;cellpadding:5; cellspacing:5;>
	    
	    <tr>
	        <th>Firstname</th>
	        <th>Lastname</th>
	        <th>Emalid</th>
	        <th>Mobile</th>
	    </tr>";*/
	    
	    /*echo" <tr><td><b>First Name : </b></td> <td>  $first_name</td></tr>
	     <tr><td><b>Last Name : </b></td> <td>  $last_name</td></tr>
	    
	   ";*/
	   if($image != "")
			{
				echo "<img  src = '$image_url'  width = '108px' height = '100px' style = 'display: block;margin-left: auto;margin-right: auto;' class = 'img-circle'/>";
			} else {
			    echo "<img  src = '$NoImageFound'  width = '108px' height = '100px' style = 'display: block;margin-left: auto;margin-right: auto;' class = 'img-circle'/>";
			}
		echo"<br>";	
	   echo " <table class=table table-bordered>
                
                <tbody>
                
                <tr>
                    <th scope=row>First Name</th>   <td>$first_name</td>
                </tr>
                <tr>
                    <th scope=row>Last Name</th>  <td>$last_name</td>
                </tr>
                <tr>
                    <th scope=row>Email Id</th>  <td>$email</td>
                </tr>
                <tr>
                    <th scope=row>Gender</th> <td>$gender</td>
                </tr> 
                <tr>
                    <th scope=row>Mobile</th> <td>$mobile</td>
                </tr> 
                <tr>
                    <th scope=row>DOB</th> <td>$dob</td>
                </tr> 
               <tr>
                    <th scope=row>Address</th> <td colspan=2>" . (isset($address) && $address !== '' ? htmlspecialchars($address) : 'N/A') . "</td>
                </tr>
                <tr>
                    <th scope=row>State</th> <td colspan=2>" . (isset($state) && $state !== '' ? htmlspecialchars($state) : 'N/A') . "</td>
                </tr>
                </tbody>
            </table>
            ";
	}
	
	
	public function user_transactionId()
	{
	    $userId = $this->input->post('user_id');
	    
	    $this->db->select('u.first_name,u.last_name,payment_txn_status.*');
	    $this->db->from('user u');
	    $this->db->join('payment_txn_status', 'u.user_id=payment_txn_status.customer_id');
	    $this->db->where('payment_txn_status.customer_id',$userId);
	    $this->db->group_by('payment_txn_status.customer_id');
	    $this->db->order_by('payment_txn_status.customer_id',DESC);
	    $data['record']  = $this->db->get()->result_array();
	    
	    
	    $first_name = $data['record'][0]['first_name'];
	    $last_name = $data['record'][0]['last_name'];
	    $transactionId = $data['record'][0]['transaction_id'];
	   
	   echo " <table class=table table-bordered>
                <tbody>
                <tr>
                    <th scope=row> User Id </th>   <td> $userId </td>
                </tr>
                <tr>
                    <th scope=row>User Name</th>   <td>$first_name $last_name</td>
                </tr>
                <tr>
                    <th scope=row>Transaction Id</th> <td>$transactionId</td>
                </tr> 
                </tbody>
            </table>
            ";
	}
	
	
	public function privacy_policy()
	{
		$data['parent_page'] = 'privacy_policy';
		$data['cur_page'] = 'privacy_policy';
		$this->load->view('privacy_policy',$data);
	}
	
	//website contactUs Enquiry
	public function enquiries()
	{
	    $data['parent_page'] = 'enquiries';
		$data['cur_page'] = 'enquiries';
		
		$data['sn'] = 1;
		$data['record'] = $this->Charges_model->get_enquiry_details();
		
		$this->load->view('enquiries',$data);
	}
	
	public function delete_enquiry()
	{
	     $id = $this->uri->segment(2);
	     $this->Common_model->update_data('contact_form', ['status'=>'0'], ['contact_id' => $id]);
	     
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
		redirect(SITE_URL.'enquiries'); 
	}
	
	
	public function reported_product()
	{
		$data['parent_page'] = 'Reported Products';
		$data['cur_page'] = 'Reported Products';
		$data['page_title'] = "TradeX Admin | Reported Product";
		$data['sn'] = 1;
		$data['record'] = $this->Charges_model->get_reported_product_details();
		//print_r($this->db->last_query());die;
		$this->load->view('reports',$data);
	}
	
	public function add_nontification_image()
	{
         //   $send_data = $this->notifications->sendFcm(REST_KEY, $data_2,  $user_token[0]['device_token']);
        $data['parent_page'] = 'add_nontification_image';
		$data['cur_page'] = 'add_nontification_image';
	    $data['page_title'] = "TradeX Admin | Send Notifications";
        $this->load->view('add_notification_image', $data);
	}
	
	public function save_images()
	{
	      //$config['file_name'] = date('YmdHis').'.'.get_file_extension($_FILES['image']['name']);
    	  $config['upload_path'] = './uploads/';
          $config['allowed_types'] = 'gif|jpg|png';
          $config['max_size'] = 100;
          $config['max_width'] = 6000; // 6000px you can set the value you want
          $config['max_height'] = 6000;
    
          $this->load->library('upload', $config);
          $this->upload->initialize($config);
          if (!$this->upload->do_upload('image')) 
          {
             $error = array('error' => $this->upload->display_errors());
             echo json_encode($error);
          } else {
             $data = $this->upload->data();
             $image =  $data['file_name'];
             $res = $this->db->insert('notification_images', array('image'=>$image, 'status'=>1));
             if($res>0){
                echo json_encode(array('status'=> 200, 'message'=>'Image Added Successfully')); 
             }
             
          }
	}
	
	public function get_notification_images()
	{
	    $data = $row = array();
        // Fetch manufacturer's records
        $memData = $this->Images_model->getRows($_POST);
        //print_r($this->db->last_query());die;
        $i = $_POST['start'];
        foreach($memData as $member)
        {
            $i++;
            $status = ($member->status == 1)?'<span class="btn waves-effect waves-light btn btn-rounded btn-success">Active</span>':'<span class="btn waves-effect waves-light btn btn-rounded btn-danger">Inactive</span>';
            $data[] = array($i,'<img src="' . SITE_URL . 'uploads/' . $member->image . '" width="70px" height="70px">', '<span>'.SITE_URL.'uploads/'.$member->image.'</span>', $status, 
                        '<button type="button" data-id="'.$member->image_id.'" class="btn waves-effect waves-light btn btn-rounded btn-danger remove" >
                           <a href="" style="color: #fbfcfd;">Delete</a>
                         </button>'
                        );
        }
        
        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->Images_model->countAll(),
            "recordsFiltered" => $this->Images_model->countFiltered($_POST),
            "data" => $data,
        );
        
        // Output to JSON format
        echo json_encode($output);
        
	}
	
	public function delete_images()
    {
        $id = $this->input->post('image_id');
        $this->db->where('image_id', $id );
        $query = $this->db->delete('notification_images');
        if($query){
            $this->response['error'] = false;
            $this->response['status'] = 200;
            $this->response['message'] = "Removed Successfully";
        }else{
            $this->response['error'] = true;
            $this->response['status'] = "Failed Delete ";
        }
 
         echo json_encode($this->response);
    }
	public function send_user_nontifications()
	{
         //   $send_data = $this->notifications->sendFcm(REST_KEY, $data_2,  $user_token[0]['device_token']);
        $data['parent_page'] = 'send_notifications';
		$data['cur_page'] = 'send_notifications';
	    $data['page_title'] = "TradeX Admin | Send Notifications";
        $this->load->view('send_notifications', $data);
	}
	
	public function special_user_notifications()
	{
         //   $send_data = $this->notifications->sendFcm(REST_KEY, $data_2,  $user_token[0]['device_token']);
        $data['parent_page'] = 'subscribed_user_notifications';
		$data['cur_page'] = 'subscribed_user_notifications';
	    $data['page_title'] = "TradeX Admin | Send Notifications";
        $this->load->view('special_user_notifications', $data);
	}
	
	
	
// 	public function push_nontifications_to_users()
// 	{
// 	     $data_2 = [
//                     "title" => $this->input->post('subject'),
//                     "description" => $this->input->post('message'),
//                     ];
//         $this->db->select('user_devices.device_token,user_devices.user_id');
//         $this->db->from('user');
//         $this->db->join('user_devices', 'user_devices.user_id=user.user_id');
//         $this->db->group_by('user_devices.device_token');
//         $data = $this->db->get()->result();
//         //print_r($data);die;
//         //$send_data = $this->notifications->sendFcm(REST_KEY, $data_2,  "e8W8_rF_R8elRbm5L5_E1p:APA91bFPfESVQqy0R043FvNYr5tVJ8LLePklp2-_BfLNst79y9RIzC7Gpr_j3GotD1Ba6xztNCt2UuN2qVDxwiqmPRy8LULHKxNeV9taI9PFSscW_qrb4vsfJ273VMYEVjr3l3DzktlJ");
        
//         foreach($data as $row)
//         {
//             // $send_data = $this->notifications->sendFcm(REST_KEY, $data_2,  $row->device_token);
//             $send_data = sendFirebaseNotification($row->device_token,$this->input->post('subject'),$this->input->post('message'), array('nav'=>"home_screen"));
//             if(!$send_data)
//             {
//                 $this->session->set_flashdata('response','<div class="alert alert-danger alert-dismissable">
//                     <button type="button" class="close" data-dismiss="alert" aria-hidden="true"></button>
//                     <strong>Error!</strong> Something went wrong. Please check. </div>');
//             }
//             else
//             {
//                 $this->db->trans_commit();
//                 $this->session->set_flashdata('response','<div class="alert alert-success alert-dismissable">
//                     <button type="button" class="close" data-dismiss="alert" aria-hidden="true"></button>
//                     <strong>Success!</strong> Notifications sent successfully! </div>');
//             }
    		 
//         }
//         redirect(SITE_URL.'send_notifications');
// 	}

    public function push_nontifications_to_users()
    {
        // Prepare notification data
        $data_2 = [
            "title" => $this->input->post('subject'),
            "description" => $this->input->post('message'),
        ];
    
        // Start transaction
        $this->db->trans_start();
    
        // Fetch user devices
        $this->db->select('user_devices.device_token, user_devices.user_id');
        $this->db->from('user');
        $this->db->join('user_devices', 'user_devices.user_id=user.user_id');
        $data = $this->db->get()->result();
    
        $notification_sent = true;
        
        // 2127
        // cok30_HFRMmrlxtNOyClXW:APA91bG41Gb_elF4u6QMHU_9wZa0tD675EMa_PQS1yy6nlw7r330Np221cbJTAN3Pan8bmOtyDPnORfl1ZMrZwhjG6uRmhBRX5yYc-UKUfTqcB6iC34mUjk
    
    //   sendFirebaseNotification(
    //             'c4NjjaL0T4C0f1KGoXkeD7:APA91bEjmY68Kopk5JZPayIDvEStAP347K0MeHNdjaI6F3sFc5uuXStl-3i56ccWLmABrthWJRHtuO9GONmBLXzUhMhgUXLcqi4t4V79XWk8y0zUjLbZIME', 
    //             $this->input->post('subject'), 
    //             $this->input->post('message'), 
    //             array('location' => "home_screen")
    //         );
    
        // Send notifications to each user device
        foreach ($data as $row) {
            $send_data = sendFirebaseNotification(
                $row->device_token, 
                $this->input->post('subject'), 
                $this->input->post('message'), 
                array('location' => "home_screen")
            );
    
            if (!$send_data) {
                $notification_sent = false;
                // Log failure or handle error (e.g., log into database for failed attempts)
                break; // Optionally break the loop if one failure should stop further sending
            }
        }
    
        // Complete the transaction
        if ($notification_sent) {
            $this->db->trans_complete(); // Commit transaction if all notifications were sent successfully
            $this->session->set_flashdata('response', '<div class="alert alert-success alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true"></button>
                <strong>Success!</strong> Notifications sent successfully!</div>');
        } else {
            $this->db->trans_rollback(); // Rollback transaction if any notification failed
            $this->session->set_flashdata('response', '<div class="alert alert-danger alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true"></button>
                <strong>Error!</strong> Something went wrong. Please check.</div>');
        }
    
        // Redirect to the notification sending page
        redirect(SITE_URL . 'send_notifications');
    }

	
	public function push_special_notifications_to_users()
	{
	     $data_2 = [
                    "title" => $this->input->post('subject'),
                    "description" => $this->input->post('message')
        
                ];
                
         $imp = $this->input->post('user_id');
         foreach($imp as $id)
         {
            $this->db->select('user_devices.device_token,user.user_id');
            $this->db->from('user');
            $this->db->join('user_devices', 'user_devices.user_id=user.user_id');
            $this->db->where('user.user_id =',$id);
            $data = $this->db->get()->result();
            $send_data = $this->notifications->sendFcm(REST_KEY, $data_2,  $data[0]->device_token);
            
            if(!$send_data)
            {
                $this->session->set_flashdata('response','<div class="alert alert-danger alert-dismissable">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true"></button>
                    <strong>Error!</strong> Something went wrong. Please check. </div>');
            }
            else
            {
                $this->db->trans_commit();
                $res = $this->db->insert('notifications', array('user_id'=>$id,'title'=>$this->input->post('subject'),'description'=>$this->input->post('message'),'is_read'=>1,'user_type'=>0,'created_at'=>date('Y-m-d H:i')));
                $this->session->set_flashdata('response','<div class="alert alert-success alert-dismissable">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true"></button>
                    <strong>Success!</strong> Notifications sent successfully! </div>');
            }
         }
        redirect(SITE_URL.'special_notifications');
   
	}
	
	public function get_report_details_byId()
	{
	   $report_id = $this->input->post('report_id');
	   $data = $this->Charges_model->get_reported_productuser_details($report_id);
	   //print_r($this->db->last_query());die;
	   foreach($data as $row)
	   {
	        echo " <table class=table table-bordered>
                
                <tbody>
                
                <tr>
                    <th scope=row style='width: 230px;'>Product Added By :</th> <td>$row->added_user  </td>
                </tr>
                <tr>
                    <th scope=row style='width: 230px;'>Product Added User Mobile No :</th>  <td>$row->user_mobile</td>
                </tr>
                 <tr>
                    <th scope=row style='width: 230px;'>Product Name :</th> <td>$row->name</td>
                </tr> 
                <tr>
                    <th scope=row style='width: 230px;'>Reported User Name :</th>  <td>$row->report_user</td>
                </tr>
                <tr>
                    <th scope=row style='width: 230px;'>Reported User Mobile No :</th> <td>$row->report_user_mobile</td>
                </tr> 
                
               
                </tbody>
            </table>
            ";
	   }
	}
	
	public function agree_report($id)
	{
	     $product_id = $id;
	    
	    $data = array('status'=>0);
	    
	    $this->db->where('product_id', $product_id);
	    $this->db->update('product', $data);
	    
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
		redirect(SITE_URL.'reported_product');
	}
	
	public function disagree_report($id)
	{
	    $product_id = $id;
	    
	    $data = array('status'=>1);
	    
	    $this->db->where('product_id', $product_id);
	    $this->db->update('product', $data);
	    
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
		redirect(SITE_URL.'reported_product');
	}
	
	public function delete_users($id)
	{
	    $user_id = $id;
	   // $this->db->where('user_id', $user_id);
	    $tables = array('user', 'user_devices', 'product', 'donate');
        $this->db->where('user_id', $user_id);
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
                <strong>Success!</strong> User Deleted successfully! </div>');
        }
		redirect(SITE_URL.'inactive_users_list');
	}
	

	 
	
}