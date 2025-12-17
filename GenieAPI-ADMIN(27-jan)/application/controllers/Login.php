<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Login extends CI_Controller {

	public  function __construct() 
	{
        parent::__construct();
        $this->load->model('Login_model');
	}

	public function index()
	{
		if($this->input->post('username') != '')
        {
        	$username = $this->input->post('username', TRUE);
        	$password = $this->input->post('password', TRUE);
        	if($username != '' && $password != '')
        	{
        		$user_id = $this->Login_model->loginCheck($username, $password);
				//print_r($user_id);die;
        		if($user_id != 0)
        		{   setcookie("username", $username);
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
						<span> Username and Password did not match. </span>
					</div>');
					redirect(SITE_URL.'login');
        		}
        	}
        	else
        	{
					$this->session->set_flashdata('response', '<div class="alert alert-danger">
						<button class="close" data-close="alert"></button>
						<span> Username or Password cannot be empty. </span>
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
	
}
?>