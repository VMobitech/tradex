<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Login extends CI_Controller {

	public  function __construct() 
	{
        parent::__construct();
        $this->load->model('Login_model');
	}

	public function index()
	{
		if($this->input->post('email') != '')
        {
        	$email = $this->input->post('email', TRUE);
        	$password = $this->input->post('password', TRUE);  //print_r($_POST); 
        	if($email != '' && $password != '')
        	{
        		$user_id = $this->Login_model->loginCheck($email, $password);
			//	print_r($user_id);die;
        		if($user_id != 0)
        		{   setcookie("email", $email);
                    setcookie("password", $password);
        			$userDetails = $this->Login_model->getUserDetails($user_id);
        			$sessionData = array('user_id' => $user_id,
						'username' 		=> $userDetails['username'],
						'email' 	=> $userDetails['email']
					);
					//print_r($sessionData);die;
        			$this->session->set_userdata($sessionData);
					$this->session->set_flashdata('response', '<div class="alert alert-success">
						<button class="close" data-close="alert"></button>
						<span> HI Admin, You was signed in Successfully. </span>
					</div>');
					redirect(SITE_URL);
        		}
        		else
        		{
					$this->session->set_flashdata('response', '<div class="alert alert-danger">
						<button class="close" data-close="alert"></button>
						<span> Email and Password did not match. </span>
					</div>');
					redirect(SITE_URL.'login');
        		}
        	}
        	else
        	{
					$this->session->set_flashdata('response', '<div class="alert alert-danger">
						<button class="close" data-close="alert"></button>
						<span> Email or Password cannot be empty. </span>
					</div>');
					redirect(SITE_URL.'login');
        	}
        }
		else
		{
			$this->load->view('login');
		}	
	}
	
	public function logout()
    {
        $this->session->sess_destroy();
        redirect(SITE_URL.'login');
    }
	
	public function change_password()
	{
		$data['heading'] ="Change Password";
        $data['cur_page'] = 'home';
        $data['parent_page'] = 'home';
        $data['pageTitle'] = 'Change password';
        
        if($this->input->post('oldPassword') != '')
        {
            $oldpassword = @$this->input->post('oldPassword');
            $newpassword = @$this->input->post('newPassword');
            $cnewpassword = @$this->input->post('cnewPassword');
            
            if($newpassword != $cnewpassword)
            {
                $this->session->set_flashdata('response', '<div class="alert alert-danger">
                <button class="close" data-close="alert"></button> New Password and Confirm New Password donot match. Please try again 
                </div>');
                redirect(SITE_URL.'change_password');	
            }
            else
            {
                $this->load->model('Login_model');
                $check = $this->Login_model->checkOldPassword($oldpassword, $this->session->userdata('user_id'));
                if($check)
                {
                    $where = array('admin_id' => $this->session->userdata('user_id'));
                    $data = array('password' => ($newpassword));
                    $this->Common_model->update_data('admin', $data, $where);
                    $this->session->set_flashdata('response', '<div class="alert alert-success">
                    <button class="close" data-close="alert"></button> Password Successfully changed
                    </div>');
                    redirect(SITE_URL.'change_password');	
                }
                else
                {
                    $this->session->set_flashdata('response', '<div class="alert alert-danger">
                    <button class="close" data-close="alert"></button> Old Password donot match with existing entry. Please try again
                    </div>');
                    redirect(SITE_URL.'change_password');	
                }
            }
        }
        else
        {
            $this->load->view('change_password', $data);
        }
	}
	
	  public function forgot_password()
    {
        $to = $this->input->post('email');
        $is_admin = $this->Common_model->get_value('admin', ['email' => $to], 'admin_id');
        if($is_admin != "")
        {
            		$admin_data = $this->Common_model->get_data('admin', ['email' => $to]); 
            	
        				$db_password = $admin_data[0]["password"];
        		
            $new_password = $db_password; //rand(10000,9999999);
            //$subject='Genie | Admin Forgot Password';
    	//	$message = $new_password. ' is the password to login to your Genie Admin panel, Please change your password after login.';
    	
    	//	$content = htmlspecialchars($message);
    	//	$content = wordwrap($message);
    	//	$content = wordwrap($message,70);
           // $mail_status = send_email($to,$subject,$message);
                
                $to = $to;
                $subject='TradeX | Admin Forgot Password';
            	$message = $new_password. ' is the password to login to your TradeX Admin panel, Please change your password after login.';
                $headers = "From: " . strip_tags('akhil.lingala@versatilemobitech.com') . "\r\n";
                $headers .= "MIME-Version: 1.0\r\n";
                $headers .= "Content-Type: text/html; charset=ISO-8859-1\r\n";
                
                //mail($to, $subject, $message, $headers);

            if(mail($to, $subject, $message, $headers))
    			$this->session->set_flashdata('response', '<div class="alert alert-success icons-alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <i class="icofont icofont-close-line-circled"></i>
                    </button>
                    <p><strong>Success!</strong> Email sent successfully. </code></p>
                </div>');
    		else
    			$this->session->set_flashdata('response', '<div class="alert alert-danger icons-alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <i class="icofont icofont-close-line-circled"></i>
                    </button>
    				<p> <strong>Success!</strong> Problem in sending Email. </p>
    			</div>');
    			redirect(SITE_URL.'login');
        }
        else
        {
            $this->session->set_flashdata('response', '<div class="alert alert-danger icons-alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <i class="icofont icofont-close-line-circled"></i>
                    </button>
    				<p> <strong>Error!</strong> Email doesn`t exists. </p>
    			</div>');
    			redirect(SITE_URL.'login');
        }
    }
	
}
?>