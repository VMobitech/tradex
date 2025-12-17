<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once (APPPATH . 'libraries/REST_Controller.php');

class User extends REST_Controller {

	public function __construct() 
	{
        parent::__construct();
        $this->load->model('User_model');
        $this->load->model('Common_model');
        $this->load->library('notifications');
        date_default_timezone_set("Asia/Kolkata");//Asia/Kolkata//UTC
        $this->load->helper('firebase');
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
        
        if($this->post('mobile')!='')
        {
    	    $this->form_validation->set_rules('mobile', 'Mobile Number', 'required');
        	if($this->form_validation->run() == FALSE)
        	{
        		$error_code=1;
        		$error_message=validation_errors();
        	}
        }
        else
        {
            $this->form_validation->set_rules('email', 'Email', 'required');
        	if($this->form_validation->run() == FALSE)
        	{
        		$error_code=1;
        		$error_message=validation_errors();
        	}
        }
    	
         if (@$error_code == 1) {
            // Handle validation errors
            $responseArray['status'] = STATUS_BAD_REQUEST;
            $responseArray['message'] = strip_tags($error_message);
        } else {
            // Validations passed, proceed with OTP generation and sending
        
            // Check if mobile number is provided
            if ($this->post('mobile') != '') {
                $user_id = $this->User_model->validate_user($this->post('mobile'));
                $user_status = $this->User_model->user_status($this->post('mobile'));
            } else {
                //old code
                $user_id = $this->User_model->validate_email($this->post('email'));
                $user_status = $this->User_model->user_email_status($this->post('email'));
                
                
            }
        
            if ($user_status == 2) {
                // User account deactivated
                $responseArray['status'] = STATUS_INVALID_USER;
                $responseArray['message'] = ($this->post('mobile') != '') ? "Oops..! 
                        Account with this mobile number is deactivated. Press 'Ok' to be directed to the administrator's email and resolve the issue." : "Account with this email id deactivated. Please contact administrator"; 
                $this->response($responseArray);
            } elseif ($user_status == 1) {
                // Existing user, generate OTP and send it
        
                // Check if mobile number is for testing (replace with actual condition)
                if ($this->post('mobile') == '9701937744') 
                {
                    $otp = '9875';
                } else {
                    $otp = generate_otp();
                }
        
                $this->Common_model->update_data('user', ['otp' => $otp], ['user_id' => $user_id]);
                $user_id =  $this->Common_model->get_value('user', array('mobile'=>$this->post('mobile')),'user_id');
                
                $this->Common_model->update_data('user_devices', ['is_uninstalled' => "No"], ['user_id' => $user_id]);
        
                if ($this->post('mobile') != '') {
                    // $message = $otp.' is the OTP to verify your mobile number with Tradex';
                    $message = 'Welcome to Tradex! Your One-Time Password (OTP) for account verification is '.$otp.'. Please enter this code to complete your registration process. Thank you for choosing TRDEEX!';
                    send_sms($this->post('mobile'), $message);
                     
                } else {
                    
                    $email = $this->post('email');
                    $to = $email;
                    $user_name = $this->Common_model->get_value('user', array('email'=>$this->post('email')),'first_name');
                    $date = date('d M, Y');
                    $subject = "Tradex";
                    $html = '<!DOCTYPE html>
                    <html lang="en">
                      <head>
                        <meta charset="UTF-8" />
                        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                        <meta http-equiv="X-UA-Compatible" content="ie=edge" />
                        <title>Tradex Email</title>
                    
                        <link
                          href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap"
                          rel="stylesheet"
                        />
                      </head>
                      <body
                        style="
                          margin: 0;
                          font-family: \'Poppins\', sans-serif;
                          background: #ffffff;
                          font-size: 14px;
                        "
                      >
                        <div
                          style="
                            max-width: 680px;
                            margin: 0 auto;
                            padding: 45px 30px 60px;
                            background: #f4f7ff;
                            background-image: url(https://tradex.market/assets/img/social/tradex-bg.png);
                            background-repeat: no-repeat;
                            background-size: 800px 452px;
                            background-position: top center;
                            font-size: 14px;
                            color: #434343;
                          "
                        >
                          <header>
                            <table style="width: 100%;">
                              <tbody>
                                <tr style="height: 0;">
                                  <td>
                                    <img
                                      alt=""
                                      src="https://tradex.market/assets/img/NewLogo.png"
                                      height="30px"
                                    />
                                  </td>
                                  <td style="text-align: right;">
                                    <span
                                      style="font-size: 16px; line-height: 30px; color: #ffffff;"
                                      >'.$date.'</span
                                    >
                                  </td>
                                </tr>
                              </tbody>
                            </table>
                          </header>
                    
                          <main>
                            
                            <div
                              style="
                                margin: 0;
                                margin-top: 70px;
                                padding: 92px 30px 92px;
                                background: #ffffff;
                                border-radius: 30px;
                                text-align: center;
                              "
                            >
                            
                              <div style="width: 100%; max-width: 489px; margin: 0 auto;">
                                <h4
                                  style="
                                    margin: 0;
                                    font-size: 19px;
                                    font-weight: 500;
                                    color: #a90e00;"
                                >
                                One-Time Password (OTP) for Tradex Application
                                </h4>
                                <p
                                  style="
                                    margin: 0;
                                    margin-top: 17px;
                                    font-size: 20px;
                                    font-weight: 600;
                                  "
                                >
                                  Dear '.$user_name.',
                                </p>
                                <p
                                  style="
                                    margin: 0;
                                    margin-top: 17px;
                                    font-weight: 500;
                                    letter-spacing: 0.56px;
                                  "
                                >
                                Thank you for choosing Tradex! To ensure the security of your account, we have generated a <span style="font-weight: 600; color: #1f1f1f;">One-Time Password (OTP)</span> for your recent login attempt. Please use the following OTP to verify your identity and complete the login process:
                    
                                </p>
                                <p
                                  style="
                                    margin: 0;
                                    margin-top: 60px;
                                    font-size: 32px;
                                    font-weight: 600;
                                    letter-spacing: 25px;
                                    color: #ba3d4f;
                                  ">
                                  '.$otp.'
                                </p>
                              </div>
                            </div>
                    
                            <p
                              style="
                                max-width: 400px;
                                margin: 0 auto;
                                margin-top: 90px;
                                text-align: center;
                                font-weight: 500;
                                color: #8c8c8c;
                              "
                            >
                            If you did not initiate this login or have any concerns regarding your account security, please contact our support team immediately at  <a
                            href="mailto:support@tradex.market"
                            style="color: #ba3d4f; text-decoration: none;"
                            >support@tradex.market</a
                          >
                            </p>
                          </main>
                    
                          <footer
                            style="
                              width: 100%;
                              max-width: 490px;
                              margin: 20px auto 0;
                              text-align: center;
                              border-top: 1px solid #e6ebf1;
                            "
                          >
                            <p
                              style="
                                margin: 0;
                                margin-top: 40px;
                                font-size: 16px;
                                font-weight: 600;
                                color: #434343;
                              "
                            >
                             
                            </p>
                            <p style="margin: 0; margin-top: 8px; color: #434343;">
                                Thank you for choosing Tradex. We appreciate your commitment to keeping your account safe.
                            </p>
                            <div style="margin: 0; margin-top: 16px;">
                              <a href="https://www.facebook.com/tradexmarket/" target="_blank" style="display: inline-block;">
                                <img
                                  width="36px"
                                  alt="Facebook"
                                  src="https://tradex.market/assets/img/social/fb.png"
                                />
                              </a>
                              <a
                                href="https://www.instagram.com/tradexmarket/"
                                target="_blank"
                                style="display: inline-block; margin-left: 8px;"
                              >
                                <img
                                  width="36px"
                                  alt="Instagram"
                                  src="https://tradex.market/assets/img/social/insta.png"
                              /></a>
                              <a
                                href="https://twitter.com/TradexMarket"
                                target="_blank"
                                style="display: inline-block; margin-left: 8px;"
                              >
                                <img
                                  width="36px"
                                  alt="Twitter"
                                  src="https://tradex.market/assets/img/social/twitter.png"
                                />
                              </a>
                              <a
                                href="https://in.pinterest.com/TradexMarket/"
                                target="_blank"
                                style="display: inline-block; margin-left: 8px;"
                              >
                                <img
                                  width="36px"
                                  alt="Youtube"
                                  src="https://tradex.market/assets/img/social/youtube.png"
                              /></a>
                              <a
                              href="https://www.linkedin.com/company/tradex-market/"
                              target="_blank"
                              style="display: inline-block; margin-left: 8px;"
                            >
                              <img
                                width="36px"
                                alt="Youtube"
                                src="https://tradex.market/assets/img/social/pin.png"
                            /></a>
                            </div>
                            <p style="margin: 0; margin-top: 16px; color: #434343;">
                              Copyright @2021 - 2023 TradeX.
                            </p>
                          </footer>
                        </div>
                      </body>
                    </html>';
                    //$txt = $otp." is the otp to verify your email with tradex market";
                    $headers = "From: support@tradex.market" . "\r\n";
                    $headers .= "MIME-Version: 1.0" . "\r\n";
                    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
                    $res = $this->User_model->send_email($email, $subject, $html);
                    if ($res) 
                    {
                        $responseArray['mail_status'] = "Email sent successfully!";
                    } else {
                        $responseArray['mail_status'] = "Email sending failed. Check your mail function.";
                    }
                   
                }
        
                $responseArray['status'] = STATUS_OK;
                $responseArray['message'] = ($this->post('mobile') != '') ? "OTP has been sent to your registered mobile number" : "OTP has been sent to your registered email";
                $user_id_with_email =  $this->Common_model->get_value('user', array('email'=>$this->post('email')),'user_id');
                $responseArray['user_id'] = ($this->post('mobile') != '') ? $user_id : $user_id_with_email;
                $responseArray['action'] = 'verify_otp';
        
                $this->response($responseArray);
            } else {
                // New user, generate OTP and send it
        
                // Check if mobile number is for testing (replace with actual condition)
                if ($this->post('mobile') == '9701937744')  //9908576738 8106
                {
                    $otp = '9875';
                } else {
                    $otp = generate_otp();
                }
        
                if ($this->post('email') != "") {
                    
                $email_exists = $this->User_model->validate_email($this->post('email'));

                if ($email_exists) {
                    // Email already exists, return error response
                    $responseArray['status'] = STATUS_BAD_REQUEST;
                    $responseArray['message'] = "Email already exists. Please use a different email address.";
                    $this->response($responseArray);
                    return;
                }
                    
                    $email = $this->post('email');
                    $user_name = $this->Common_model->get_value('user', array('email'=>$this->post('email')),'first_name');
                    $to = $email;
                    $subject = "Tradex";
                    $date = date('d M, Y');
                    $txt = $otp." is the otp to verify your email with tradex market";
                    $html = '<!DOCTYPE html>
                    <html lang="en">
                      <head>
                        <meta charset="UTF-8" />
                        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                        <meta http-equiv="X-UA-Compatible" content="ie=edge" />
                        <title>Tradex Email</title>
                    
                        <link
                          href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap"
                          rel="stylesheet"
                        />
                      </head>
                      <body
                        style="
                          margin: 0;
                          font-family: \'Poppins\', sans-serif;
                          background: #ffffff;
                          font-size: 14px;
                        "
                      >
                        <div
                          style="
                            max-width: 680px;
                            margin: 0 auto;
                            padding: 45px 30px 60px;
                            background: #f4f7ff;
                            background-image: url(https://tradex.market/assets/img/social/tradex-bg.png);
                            background-repeat: no-repeat;
                            background-size: 800px 452px;
                            background-position: top center;
                            font-size: 14px;
                            color: #434343;
                          "
                        >
                          <header>
                            <table style="width: 100%;">
                              <tbody>
                                <tr style="height: 0;">
                                  <td>
                                    <img
                                      alt=""
                                      src="https://tradex.market/assets/img/NewLogo.png"
                                      height="30px"
                                    />
                                  </td>
                                  <td style="text-align: right;">
                                    <span
                                      style="font-size: 16px; line-height: 30px; color: #ffffff;"
                                      >'. $date.'</span
                                    >
                                  </td>
                                </tr>
                              </tbody>
                            </table>
                          </header>
                    
                          <main>
                            
                            <div
                              style="
                                margin: 0;
                                margin-top: 70px;
                                padding: 92px 30px 92px;
                                background: #ffffff;
                                border-radius: 30px;
                                text-align: center;
                              "
                            >
                            
                              <div style="width: 100%; max-width: 489px; margin: 0 auto;">
                                <h4
                                  style="
                                    margin: 0;
                                    font-size: 19px;
                                    font-weight: 500;
                                    color: #a90e00;"
                                >
                                One-Time Password (OTP) for Tradex Application
                                </h4>
                                <p
                                  style="
                                    margin: 0;
                                    margin-top: 17px;
                                    font-size: 20px;
                                    font-weight: 600;
                                  "
                                >
                                  Dear '.$email.',
                                </p>
                                <p
                                  style="
                                    margin: 0;
                                    margin-top: 17px;
                                    font-weight: 500;
                                    letter-spacing: 0.56px;
                                  "
                                >
                                Thank you for choosing Tradex! To ensure the security of your account, we have generated a <span style="font-weight: 600; color: #1f1f1f;">One-Time Password (OTP)</span> for your recent login attempt. Please use the following OTP to verify your identity and complete the login process:
                    
                                </p>
                                <p
                                  style="
                                    margin: 0;
                                    margin-top: 60px;
                                    font-size: 32px;
                                    font-weight: 600;
                                    letter-spacing: 25px;
                                    color: #ba3d4f;
                                  ">
                                  '.$otp.'
                                </p>
                              </div>
                            </div>
                    
                            <p
                              style="
                                max-width: 400px;
                                margin: 0 auto;
                                margin-top: 90px;
                                text-align: center;
                                font-weight: 500;
                                color: #8c8c8c;
                              "
                            >
                            If you did not initiate this login or have any concerns regarding your account security, please contact our support team immediately at  <a
                            href="mailto:support@tradex.market"
                            style="color: #ba3d4f; text-decoration: none;"
                            >support@tradex.market</a
                          >
                            </p>
                          </main>
                    
                          <footer
                            style="
                              width: 100%;
                              max-width: 490px;
                              margin: 20px auto 0;
                              text-align: center;
                              border-top: 1px solid #e6ebf1;
                            "
                          >
                            <p
                              style="
                                margin: 0;
                                margin-top: 40px;
                                font-size: 16px;
                                font-weight: 600;
                                color: #434343;
                              "
                            >
                             
                            </p>
                            <p style="margin: 0; margin-top: 8px; color: #434343;">
                                Thank you for choosing Tradex. We appreciate your commitment to keeping your account safe.
                            </p>
                            <div style="margin: 0; margin-top: 16px;">
                              <a href="https://www.facebook.com/tradexmarket/" target="_blank" style="display: inline-block;">
                                <img
                                  width="36px"
                                  alt="Facebook"
                                  src="https://tradex.market/assets/img/social/fb.png"
                                />
                              </a>
                              <a
                                href="https://www.instagram.com/tradexmarket/"
                                target="_blank"
                                style="display: inline-block; margin-left: 8px;"
                              >
                                <img
                                  width="36px"
                                  alt="Instagram"
                                  src="https://tradex.market/assets/img/social/insta.png"
                              /></a>
                              <a
                                href="https://twitter.com/TradexMarket"
                                target="_blank"
                                style="display: inline-block; margin-left: 8px;"
                              >
                                <img
                                  width="36px"
                                  alt="Twitter"
                                  src="https://tradex.market/assets/img/social/twitter.png"
                                />
                              </a>
                              <a
                                href="https://in.pinterest.com/TradexMarket/"
                                target="_blank"
                                style="display: inline-block; margin-left: 8px;"
                              >
                                <img
                                  width="36px"
                                  alt="Youtube"
                                  src="https://tradex.market/assets/img/social/youtube.png"
                              /></a>
                              <a
                              href="https://www.linkedin.com/company/tradex-market/"
                              target="_blank"
                              style="display: inline-block; margin-left: 8px;"
                            >
                              <img
                                width="36px"
                                alt="Youtube"
                                src="https://tradex.market/assets/img/social/pin.png"
                            /></a>
                            </div>
                            <p style="margin: 0; margin-top: 16px; color: #434343;">
                              Copyright @2021 - 2023 TradeX.
                            </p>
                          </footer>
                        </div>
                      </body>
                    </html>';
                    
                    $headers = "From: support@tradex.market" . "\r\n";
                    $headers .= "MIME-Version: 1.0" . "\r\n";
                    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
                    $res = $this->User_model->send_email($email, $subject, $html);
                    if ($res) {
                        $responseArray['mail_status'] = "Email sent successfully!";
                    } else {
                        $responseArray['mail_status'] = "Email sending failed. Check your mail function.";
                    }
                   
                } else {
                    // $message = $otp.' is the OTP to verify your mobile number with Tradex';
                     $message = 'Welcome to Tradex! Your One-Time Password (OTP) for account verification is '.$otp.'. Please enter this code to complete your registration process. Thank you for choosing TRDEEX!';
                    send_sms($this->post('mobile'), $message);
                }
        
                if ($this->post('email') != "") 
                {
                    $responseArray['status'] = STATUS_OK;
                    $responseArray['message'] = "OTP has been sent to your registered email";
                    $responseArray['otp'] = $otp;
                    $responseArray['email'] = $this->post('email');
                    $this->Common_model->update_data('user',array('otp'=>$otp),array('email'=>$this->post('email')));   
                    $user_id = $this->Common_model->get_value('user', array('email' => $this->post('email')), 'user_id');
                    if(isset($user_id))
                    {
                         $responseArray['user_id'] = $user_id;
                    }else{
                        $responseArray['user_id'] = "";
                    }
                   
                } else {
                    $responseArray['status'] = STATUS_OK;
                    $responseArray['message'] = "OTP has been sent to your registered mobile number";
                    $responseArray['otp'] = $otp;
                    $responseArray['mobile'] = $this->post('mobile');
                }
                $responseArray['action'] = 'register';
                $this->response($responseArray);
            }
        }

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
    	//$this->form_validation->set_rules('device_token', 'Device Token', 'required');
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
    	$this->form_validation->set_rules('gender', 'Gender', 'required');
    	$this->form_validation->set_rules('dob', 'Date of birth', 'required');
    	$this->form_validation->set_rules('email', 'Email', 'required');
    	$this->form_validation->set_rules('address', 'Address', 'required');
    	$this->form_validation->set_rules('state', 'State', 'required');
    	//$this->form_validation->set_rules('device_token', 'Device Token', 'required');
    	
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
            $is_email_exists = $this->User_model->is_user_email_exists($this->post('email'));
            
            if($is_mobile_exists == 1 )
            {
                $responseArray['status'] = STATUS_BAD_REQUEST;
                $responseArray['message'] = "This mobile number is already exists.";
                $this->response($responseArray);
            }
            else if($is_email_exists == 1 )
            {
                $responseArray['status'] = STATUS_BAD_REQUEST;
                $responseArray['message'] = "This email already exists.";
                $this->response($responseArray);
            }
            else
            {
                $data = [
                    'mobile' => $this->post('mobile'),
                    'gender'=>$this->post('gender'),
                    'dob'=>$this->post('dob'),
                    'email'=>$this->post('email'),
                    'state'=>$this->post('state'),
                    'country'=>$this->post('country'),
                    'first_name' => $this->post('first_name'),
                    'last_name' => $this->post('last_name'),
                    'address' => $this->post('address'),
                    'created_time' => date('Y-m-d H:i:s')
                ];
                
                $user_id = $this->Common_model->insert_data('user', $data);
                
                $data = [
                    'user_id' => $user_id,
                    'device_id' => $this->post('device_id'),
                    'device_token' => $this->post('device_token'),
                    'user_token' => $user_token,
                    'device_type' =>$this->post('device_type'),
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
    	//$this->form_validation->set_rules('device_token', 'Device Token', 'required');
    	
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
                    $this->Common_model->update_data('user_devices', ['is_active' => 'Yes', 'device_token' => $this->post('device_token'), 'user_token' => $user_token,'device_type' =>$device_type], ['user_id' => $user_id, 'device_id' => $device_id]);
                }
                else
                {
                    $data = [
                        'user_id' => $user_id,
                        'device_id' => $this->post('device_id'),
                        'device_token' => $this->post('device_token'),
                        'user_token' => $user_token,
                        'device_type'=>$this->post('device_type'),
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
                    'device_type' =>$this->post('device_type'),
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
    	    $responseArray['message'] = "User already signed in another device";
    	    $this->response($responseArray);
        }
        else
        {
            $user_status = $this->User_model->user_active_deactive($headers['Userid']);
            
            if($user_status == 2)
            {
                $responseArray['status'] = STATUS_INVALID_USER;
                $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
                $this->response($responseArray);
            }else{  
                    
                $data = $this->User_model->user_details($headers['Userid']);
                
                $this->db->select('*');
                $this->db->from('chat_responses');
                $this->db->where(array('is_read'=> '0','receiver_id'=>$headers['Userid']));
                $list =  $this->db->get()->result();
                
                if($data)
                {
                    $responseArray['chat_count'] = (count($list)>0) ? 'Yes' : 'No';
                    $responseArray['status'] = STATUS_OK;
                    $responseArray['data'] = $data[0];
                    $responseArray['image_path'] = SITE_URL.'uploads/users/';
                    $this->response($responseArray);
                }
                else
                {
                    $responseArray['chat_count'] = (count($list)>0) ? 'Yes' : 'No';
                    $responseArray['status'] = STATUS_BAD_REQUEST;
                    $responseArray['message'] = "No data found!";
                    $this->response($responseArray);
                }
                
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
    	    $responseArray['message'] = "User already signed in another device";
    	    $this->response($responseArray);
        }
        else
        {
            $is_email_exists = $this->User_model->is_emailExist($this->post('email'),$headers['Userid']);
         
            if($is_email_exists == 1)
            {
                $responseArray['status'] = STATUS_BAD_REQUEST;
                $responseArray['message'] = "Entered email is already exists.";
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
                    'dob' => $this->post('dob'),
                    'address' => $this->post('address'),
                    'image' => $image,
                    'created_time' => date('Y-m-d H:i:s')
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
    }
    
    public function category_list_post()
    {
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "User already signed in another device";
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
    	    $responseArray['message'] = "User already signed in another device";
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
    	    $responseArray['message'] = "User already signed in another device";
    	    $this->response($responseArray);
        }
        else
        {
            $user_status = $this->User_model->user_active_deactive($headers['Userid']);
            
            if($user_status == 2)
            {
                $responseArray['status'] = STATUS_INVALID_USER;
                $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
                $this->response($responseArray);
            }else{  
                 $search = ['city_id' => $this->post('city_id'), 'latitude' => $this->post('latitude'), 'longitude' => $this->post('longitude'),'country'=>$this->post('country')];
            
                $offset = ($this->post('page_no') - 1) * $this->post('per_page');
                $pagination = ['per_page' => $this->post('per_page'), 'offset' =>$offset];
                
                //$banners = $this->Common_model->get_data('banners', ['status'=>1], 'banner');old
                //$appbanners = $this->Common_model->get_data('appbanners', ['status'=>1], 'banner');old
                
                //Banners
                $this->db->select('*');
                $this->db->from('banners');
                $this->db->where('status', 1);
                $banners = $this->db->get()->result();
                
                //appBanners
                $this->db->select('*');
                $this->db->from('appbanners');
                $this->db->where('status', 1);
                $appbanners = $this->db->get()->result();
                
                //advertisements
                $this->db->select('id,status,banner,IFNULL(url, "") AS url');
                $this->db->from('advertisements');
                $this->db->where('status', 1);
                $advertisements = $this->db->get()->result();
               
                //$data = $this->User_model->products($headers['Userid'], $limit = "", $search,$pagination);//old
                $data = $this->User_model->get_most_viewed_products($headers['Userid'],$this->post('country')); // new by nagender
                $categories = $this->User_model->category_list($limit = "");
               
                   $this->db->select('*');
                   $this->db->from('notifications');
                   $this->db->where('user_id', $headers['Userid']);
                   $this->db->where('is_read', '1');
                   $query = $this->db->get()->result();
                   $notification_count = count($query);
                   
                //   chatCount
                
                $this->db->select('*');
                $this->db->from('chat_responses');
                $this->db->where(array('is_read'=> '0','receiver_id'=>$headers['Userid']));
                $list =  $this->db->get()->result();
                //print_r($list);die;
                
                $get_country = $this->Common_model->get_value('user', array('user_id'=>$headers['Userid']),'country');
                $responseArray['status'] = STATUS_OK;
                $responseArray['data']['product_image_path'] = SITE_URL.'uploads/products/';
                $responseArray['data']['banners_path'] = SITE_URL.'uploads/images/';
                $responseArray['data']['ads_path'] = SITE_URL.'uploads/ads/';
                $responseArray['data']['notification_count'] = "$notification_count";
                $responseArray['data']['chat_count'] = (count($list)>0) ? 'Yes' : 'No';
                $responseArray['data']['user_country'] = "$get_country";
                $responseArray['data']['banners'] = $banners;
                $responseArray['data']['appbanners'] = $appbanners;
                //$responseArray['data']['ads'] =  $this->Common_model->get_data('advertisements', ['status' => 1], ['id', 'banner']);
                $responseArray['data']['ads'] = $advertisements;
                $responseArray['data']['category_logo_path'] = SITE_URL.'uploads/categories/';
                $responseArray['data']['categories'] = $categories;
                $responseArray['data']['latest_deals'] = $this->User_model->products($headers['Userid'], $limit = "", $search,$pagination);
               // print_r($this->db->last_query());die;
                $responseArray['data']['recommended_deals'] = $data;
                $this->response($responseArray);
                
            }
            
        }
    }
    
    public function recommended_deals_post()
    {
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "User already signed in another device";
    	    $this->response($responseArray);
        }
        else
        {  
            $search = ['city_id' => $this->post('city_id'), 'latitude' => $this->post('latitude'), 'longitude' => $this->post('longitude'), 'country'=>$this->post('country')];
            $offset = ($this->post('page_no') - 1) * $this->post('per_page');
            $pagination = ['per_page' => $this->post('per_page'), 'offset' =>$offset];
      
            $data = $this->User_model->recommended_deals_products($headers['Userid'], $limit = "", $search,$pagination);
            // print_r($this->db->last_query());die;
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
    	    $responseArray['message'] = "User already signed in another device";
    	    $this->response($responseArray);
        }
        else
        {  
            $search = ['city_id' => $this->post('city_id'), 'latitude' => $this->post('latitude'), 'longitude' => $this->post('longitude'),'country'=>$this->post('country')];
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
    	    $responseArray['message'] = "User already signed in another device";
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
    	    $responseArray['message'] = "User already signed in another device";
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
            //print_r($data); die;
            //$responseArray['status'] = STATUS_OK;
           // $responseArray['data'] = $data[0];
           
           if($data)
            {
                $responseArray['status'] = STATUS_OK;
                $responseArray['data'] = $data[0];
            }
            else
            {
                $responseArray['status'] = 400;
    	        $responseArray['message'] = "No Data";
            }
           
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
    
    public function cities_list_post()
    {
        //print_r($this->post('state_id'));die;
        $data = $this->Common_model->get_data('city', ['state_id'=>$this->post('state_id')], ['city_id', 'name'], 'name');
        //print_r($this->db->last_query());die;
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
    
    /*public function area_list_get()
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
    }*/ //old nov 16 2023
    
    public function area_list_post()
    {
        $data = $this->Common_model->get_data('area', ['city_id'=>$this->post('city_id')], ['area_id', 'name'], 'name');
        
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
    	    $responseArray['message'] = "User already signed in another device";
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
    	    $responseArray['message'] = "User already signed in another device";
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
    	    $responseArray['message'] = "User already signed in another device";
    	    $this->response($responseArray);
        }
        
        if($this->input->post() == FALSE)
        {
            $_POST = json_decode(file_get_contents("php://input"),true);
        }
        
    	$this->form_validation->set_rules('category_id', 'Category ID', 'required');
    	$this->form_validation->set_rules('sub_category_id', 'Sub Category ID', 'required');
    //	$this->form_validation->set_rules('field_id', 'field ID', 'required');
    	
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
           /* if(empty($this->post('field_id')))
            {
                
             $responseArray['status'] = STATUS_BAD_REQUEST;
             $responseArray['message'] = "This Category dont have customize fieds";
            $this->response($responseArray);
            }else { */
               
         //   }
            $user_status = $this->User_model->user_active_deactive($headers['Userid']);
            
            if($user_status == 2)
            {
                $responseArray['status'] = STATUS_INVALID_USER;
                $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
                $this->response($responseArray);
            }else{ 
                
                 $data = [
                'user_id' => $headers['Userid'],
                'name' => $this->post('title'),
                'category_id' => $this->post('category_id'),
                'sub_category_id' => $this->post('sub_category_id'),
                'description' => $this->post('description'),
                'country'=>$this->post('country'),
                'price' => $this->post('price'),
                'location' => $this->post('location'),
                'state_id' => $this->post('state_id'),
                'city_id' => $this->post('city_id'),
                'certified'=>"No",
                'area_id' => $this->post('area_id'),
                'latitude' => $this->post('latitude'),
                'longitude' => $this->post('longitude'),
                'mobile_number' => $this->post('mobile_number'),
                'created_time' => date('Y-m-d H:i:s')
            ];
        //$pro_data =  $this->db->get_where('product', array('user_id'=>$headers['Userid'], 'MONTH(created_time)'=>date('m'), 'YEAR(created_time)'=>date('Y')))->result();
        //if(count($pro_data)==3){
               //prevent to add products
           //}else{
            //   add products
           //}
            
            
            $product_id = $this->Common_model->insert_data('product', $data);
            //print_r($this->db->last_query());die;
            
            if(!empty($this->post('field_id')))
            { 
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
            }    
            
            $this->load->library('upload');
            $image = array();
            $ImageCount = count($_FILES['image']['name']);
          // print_r($ImageCount);die;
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
    
                if($this->upload->do_upload('file'))
                {
                    
                    $imageData = $this->upload->data();
                    $image = $imageData['file_name'];
                    
                    $images = ['product_id' => $product_id, 'image' => $image];
                    $this->Common_model->insert_data('product_images', $images);
                    //print_r($image);die;
                    /* updating first image as display image*/
                    $this->Common_model->update_data('product', ['display_image' => $image], ['product_id' => $product_id]);
                }
            }
            
            $user_name = $this->Common_model->get_value('user', ['user_id' => $headers['Userid']], 'first_name');
            
            $push_data = array(
                "title" => " New Product Added. ",
                "description" => "Added by ".$user_name,
                );
            //     $admin_id = 1228; or 104
            //  $d_token = $this->Common_model->get_value('user_devices', ['user_id' => $admin_id], 'device_token');
            $this->notifications->sendFcm(REST_KEY, $push_data,'eUkMBuBl2kvDqp0KddfW4z:APA91bGYVnrh3cG2qkFsHC6X1exhA0J0CnKlLSI4KvmNkkOnNjTdtJuU4Z5lOY1GL91UOQIU_tLxH_dLyjlQD_HAqHtcReMJt8YVckHJe06EMOPBh2KRYERA2wi82Abt8RSvgZ1L5ehX');
        
            $responseArray['status'] = STATUS_OK;
            $responseArray['message'] = 'Your post had been uploaded and will be approved within 24 hrs';
            $this->response($responseArray);
               
            }
            
        // }//else
        }
        $this->response($responseArray);
    }
    
    public function ad_banners_post()
    {
       /* $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "User already signed in another device";
    	    $this->response($responseArray);
        }
        else
        {*/
            $data = $this->Common_model->get_data('advertisements', ['status' => 1], ['id', 'banner','url']);
            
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
       // }
    }
    
    public function my_posts_post()
    {
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "User already signed in another device";
    	    $this->response($responseArray);
        }
        else
        {
             $user_status = $this->User_model->user_active_deactive($headers['Userid']);
            
            if($user_status == 2)
            {
                $responseArray['status'] = STATUS_INVALID_USER;
                $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
                $this->response($responseArray);
            }else{
                $offset = ($this->post('page_no') - 1) * $this->post('per_page');
                $pagination = ['per_page' => $this->post('per_page'), 'offset' =>$offset];
                $data = $this->User_model->my_posts($headers['Userid'], $limit="", $pagination);
                // print_r($this->db->last_query());die;
                
                $this->db->select('*');
                $this->db->from('chat_responses');
                $this->db->where(array('is_read'=> '0','receiver_id'=>$headers['Userid']));
                $list =  $this->db->get()->result();
                
                if($data)
                {
                    $responseArray['chat_count'] = (count($list)>0) ? 'Yes' : 'No';
                    $responseArray['status'] = STATUS_OK;
                    $responseArray['product_image_path'] = SITE_URL.'uploads/products/';
                    $responseArray['data'] = $data;
                    $this->response($responseArray);
                }
                else
                {
                    $responseArray['chat_count'] = (count($list)>0) ? 'Yes' : 'No';
                    $responseArray['status'] = STATUS_BAD_REQUEST;
                    $responseArray['message'] = "No data found!";
                    $this->response($responseArray);
                }
                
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
    	    $responseArray['message'] = "User already signed in another device";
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
            //print_r($this->post('sub_category_id'));die;
            $offset = ($this->post('page_no') - 1) * $this->post('per_page');
            $pagination = ['per_page' => $this->post('per_page'), 'offset' =>$offset];
            $search = ['city_id' => $this->post('city_id'), 'latitude' => $this->post('latitude'), 'longitude' => $this->post('longitude'),'country'=>$this->post('country')];
            $data = $this->User_model->product_list($headers['Userid'], $this->post('category_id'), $this->post('sub_category_id'), $pagination, $search);
            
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
    	    $responseArray['message'] = "User already signed in another device";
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
    	    $responseArray['message'] = "User already signed in another device";
    	    $this->response($responseArray);
        }
        
        if($this->input->post() == FALSE)
        {
            $_POST = json_decode(file_get_contents("php://input"),true);
        }
        
    	$this->form_validation->set_rules('product_id', 'Product ID', 'required');
    //	$this->form_validation->set_rules('country', 'Country ID', 'required');
    	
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
            $fetch = $this->db->get_where('product_views', array('user_id'=>$headers['Userid'],'product_id' => $this->post('product_id')))->result();// new added
           
            if(count($fetch) != 1)
            {
                
                $prod_views = ['product_id' => $this->post('product_id'), 'user_id' => $headers['Userid']];
                $this->Common_model->insert_data('product_views', $prod_views);
            
            }
            
            // $prod_views = ['product_id' => $this->post('product_id'), 'user_id' => $headers['Userid']];old
            // $this->Common_model->insert_data('product_views', $prod_views);
                
            $sub_category_id = $this->Common_model->get_value('product', ['product_id' => $this->post('product_id')], 'sub_category_id');
            
            $data = $this->User_model->product_details($headers['Userid'], $this->post('product_id'), $this->post('country'));
            //print_r($this->db->last_query());die;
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
    	    $responseArray['message'] = "User already signed in another device";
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
            $search = ['city_id' => $this->post('city_id'), 'latitude' => $this->post('latitude'), 'longitude' => $this->post('longitude'),'country'=>$this->post('country')];
            $data = $this->User_model->related_products($headers['Userid'], $sub_category_id, $limit="", $this->post('search_param'), $pagination, $search,$this->post('product_id'));
           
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
    	    $responseArray['message'] = "User already signed in another device";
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
        // echo "string"; die;
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "User already signed in another device";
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
               // 'category_id' => $this->post('category_id'),
               // 'sub_category_id' => $this->post('sub_category_id'),
                'description' => $this->post('description'),
                'country'=>$this->post('country'),
                'price' => $this->post('price'),
                'location' => $this->post('location'),
               // 'state_id' => $this->post('state_id'),
               // 'city_id' => $this->post('city_id'),
               // 'area_id' => $this->post('area_id'),
                'mobile_number' => $this->post('mobile_number'),
                'created_time' => date('Y-m-d H:i:s')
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
                    $images = $this->Common_model->get_value('product_images', ['image_id' => $deleted_images[$i]], 'image');
                    
                    //unlink(SITE_URL.'/uploads/products/'.$images);
                    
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
    	    $responseArray['message'] = "User already signed in another device";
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
                    $responseArray['message'] = 'Added to wishlist';
                    $this->response($responseArray);
                }
            }
            else
            {
                $this->Common_model->update_data('wishlist', ['status' => 2], ['product_id' => $this->post('product_id'), 'user_id' => $headers['Userid']]);
                
                $responseArray['status'] = STATUS_OK;
                $responseArray['wishlist_status'] = 0;
                $responseArray['message'] = 'Removed from wishlist';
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
    	    $responseArray['message'] = "User already signed in another device";
    	    $this->response($responseArray);
        }
        else
        {
            $offset = ($this->post('page_no') - 1) * $this->post('per_page');
            $pagination = ['per_page' => $this->post('per_page'), 'offset' =>$offset];
            
            
            
            $res = $this->User_model->wishlist($headers['Userid'],$pagination);
            
            if($res)
            {
                $responseArray['status'] = STATUS_OK;
                $responseArray['product_image_path'] = SITE_URL.'uploads/products/';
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
        date_default_timezone_set("Asia/Kolkata");
         
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "User already signed in another device";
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
           // $is_chat_id = $this->post('is_chat_id');
           // $chat_id = $this->post('chat_id');
            
           // $where = "(c.sender_id = $user_id OR c.receiver_id = $user_id) AND product_id = $product_id AND c.status = 1";
           //$where = "(c.sender_id = $user_id OR c.receiver_id = $receiver_id) AND product_id = $product_id AND c.status = 1";
         
           // if($is_chat_id == "empty"){ 
           //  $where = "(c.sender_id = $user_id AND c.receiver_id = $recipient_id) AND product_id = $product_id AND c.status = 1";
              
           //  }else{
           // $where = "(c.sender_id = $receiver_id OR c.receiver_id = $user_id AND c.sender_id = $user_id OR c.receiver_id = $receiver_id ) AND product_id = $product_id AND c.status = 1";
                $where = "(c.sender_id = $user_id AND c.receiver_id = $receiver_id  OR c.sender_id = $receiver_id AND c.receiver_id = $user_id ) AND product_id = $product_id AND c.status = 1";
           //  }
         
            $this->db->select('c.chat_id');
            $this->db->from('chat c');
            $this->db->where($where);
            $res = $this->db->get();
            $data1 = $res->row_array();
    		$existing_chat_id = $data1['chat_id'];
    		$currentDatetime = date('Y-m-d H:i:s');
		   
            if($existing_chat_id!="")
            {
                $chat_id = $existing_chat_id;
                
                //updating latest message in main table
                $this->Common_model->update_data('chat', ['message' => $this->post('message')?$this->post('message'):"Image",'datetime' => $currentDatetime], ['chat_id' => $chat_id]);
            }
            else
            {
                $data = [
                    'sender_id' => $headers['Userid'],
                    'receiver_id' => $this->post('recipient_id'),
                    'product_id' => $this->post('product_id'),
                    'datetime'=>date('Y-m-d H:i:s') 
                ];
                
                $chat_id = $this->Common_model->insert_data('chat', $data);
            }
            
            $data = [
                'chat_id' => $chat_id,
                'product_id' => $this->post('product_id'),
                'sender_id' => $headers['Userid'],
                'receiver_id' => $this->post('recipient_id'),
                'message' => $this->post('message')?$this->post('message'):"",
                'datetime'=>date('Y-m-d H:i:s') 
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
                    $chat_image_path = SITE_URL.'uploads/chat_images/';
                    $get_fcm = $this->User_model->get_fcm($receiver_id);
                    // print_r($this->db->last_query());die;
                    // $registrationIds = array();
		            $user_data = $this->User_model->user_details($headers['Userid']);
        	   	    $sender_name = $user_data[0]["first_name"].' '.$user_data[0]["last_name"]; 
        	   	    $notification_data['title'] = $user_data[0]["first_name"].' '.$user_data[0]["last_name"]; 
        	        $notification_data['body'] = 'has Messaged you';
    	            $notification_data['user_image_path'] = SITE_URL.'uploads/users/';
    	            $notification_data['user_image'] = $user_data[0]["image"];
        	   	    $notification_data['chat_image_path'] = SITE_URL.'uploads/chat_images/';
        	   	    $notification_data['attachment'] = $data['attachment'];
        	   	    $notification_data['chat_id'] = $data['chat_id'];
        	   	    $notification_data['product_id'] = $data['product_id'];
        	   	    $notification_data['sender_id'] = $headers['Userid'];
        	   	    $notification_data['receiver_id'] = $data['receiver_id'];
        	   	    $notification_data['message'] = $data['message'];
        	   	    
        	   	   // if($this->input->post('chat_window') == 'Yes'){ $notification_data['type'] = "yes_chat_window";  }else{ $notification_data['type'] = "No_chat_window"; }
        	   	    
        	   	    
        	   	   // $device_type = $get_fcm[0]["device_type"];
        	   	   // if($get_fcm[0]["device_token"] != NULL && !empty($get_fcm[0]["device_token"]))
        	   	   // {
        	   	   //     array_push($registrationIds, $get_fcm[0]["device_token"]);
        	   	   // }
            		
               
                  $product_name = $this->Common_model->get_value('product', ['product_id' => $this->post('product_id')], 'name');
                  
                   $message_res = [
                        "title" =>  $product_name,
                        "description" => $sender_name." ". "is trying to contact you.",
                        "location"=>"chat_screen"
                    ];
                    
                    
                // $token = implode('',$registrationIds);
                 $token = $get_fcm[0]["device_token"];
               
            
                $send_data = sendFirebaseNotification(
                    $token, 
                    $product_name, 
                    $sender_name." ". "is trying to contact you.", 
                    array('location' => "chat_screen")
                );
                    
                 
            $chat_id = $this->Common_model->insert_data('chat_responses', $data);
            
            $responseArray['Notif_Responce'] = $result;
            $responseArray['chat_image_path'] = SITE_URL.'uploads/chat_images/';
            $responseArray['Notif_data'] = $data;
            $responseArray['status'] = STATUS_OK;
            $responseArray['message'] = 'Message sent successfully';
            $this->response($responseArray);
        }
        $this->response($responseArray);
    }
    
    public function get_chat_count_post()
    {
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "User already signed in another device";
    	    $this->response($responseArray);
        }
        else
        {  
            $user_status = $this->User_model->user_active_deactive($headers['Userid']);
            
            if($user_status == 2)
            {
                $responseArray['status'] = STATUS_INVALID_USER;
                $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
                $this->response($responseArray);
            }else{ 
                // old
                // $this->db->select('sender_id,receiver_id,message,is_read');
                // $this->db->from('chat');
                // $this->db->where(array('is_read'=> '0','receiver_id'=>$headers['Userid']));
                // $this->db->group_by('sender_id');
                // $list =  $this->db->get()->result();
                
                $this->db->select('sender_id,receiver_id,message,is_read');
                $this->db->from('chat_responses');
                $this->db->where(array('is_read'=> '0','receiver_id'=>$headers['Userid']));
                //$this->db->group_by('sender_id');
                $list =  $this->db->get()->result();
                
                $count = count($list);
                $responseArray['status'] = STATUS_OK;
                $responseArray['message'] = "Success";
                $responseArray['count'] = "$count";
                $this->response($responseArray);
                
            }
        }
    }
    
    public function read_chat_count_post()
    {
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "User already signed in another device";
    	    $this->response($responseArray);
        }
        else
        {  
            $user_status = $this->User_model->user_active_deactive($headers['Userid']);
            
            if($user_status == 2)
            {
                $responseArray['status'] = STATUS_INVALID_USER;
                $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
                $this->response($responseArray);
            }else{ 
                
                $data = array('is_read' => '1'); 
                $this->db->where('receiver_id', $headers['Userid']);
                $this->db->where('is_read', '0');
                $this->db->update('chat', $data);
                // print_r($this->db->last_query());die;
               
                $responseArray['status'] = STATUS_OK;
                $responseArray['message'] = "Success";
                $this->response($responseArray);
                
            }
        }
    }
    
    public function chat_list_post()
    {
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "User already signed in another device";
    	    $this->response($responseArray);
        }
        else
        {  
            $user_status = $this->User_model->user_active_deactive($headers['Userid']);
            
            if($user_status == 2)
            {
                $responseArray['status'] = STATUS_INVALID_USER;
                $responseArray['message'] = "Account with this mobile number deactivated. Please contact administrator";
                $this->response($responseArray);
            }else{  
                
                    $res = $this->User_model->get_chat_data($headers['Userid']);
                    
                    $this->db->select('*');
                    $this->db->from('chat_responses');
                    $this->db->where(array('is_read'=> '0','receiver_id'=>$headers['Userid']));
                    $list =  $this->db->get()->result();
                    if($res)
                    {
                        $responseArray['chat_count'] = (count($list)>0) ? "Yes": "No";
                        $responseArray['status'] = STATUS_OK;
                        $responseArray['data'] = $res;
                        $this->response($responseArray);
                    }
                    else
                    {
                        $responseArray['chat_count'] = (count($list)>0) ? "Yes": "No";
                        $responseArray['status'] = STATUS_BAD_REQUEST;
                        $responseArray['message'] = 'No data';
                        $this->response($responseArray);
                    }
                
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
    	    $responseArray['message'] = "User already signed in another device";
    	    $this->response($responseArray);
        }
        
        if($this->input->post() == FALSE)
        {
            $_POST = json_decode(file_get_contents("php://input"),true);
        }
        
    	$this->form_validation->set_rules('product_id', 'Product ID', 'required');
    	$this->form_validation->set_rules('receiver_id', 'Receiver ID', 'required');
    //	$this->form_validation->set_rules('chat_id', 'Chat ID', 'required');
    	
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
    	    $responseArray['message'] = "User already signed in another device";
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
            //echo $headers['Userid']; 
            //print_r($_POST); die;
          // $res = $this->Common_model->update_data('chat', ['is_read' => '1'], ['chat_id' => $this->post('chat_id')]);
            //$re = $this->Common_model->get_data('chat_responses', ['chat_id' => $this->post('chat_id'),'sender_id' =>$headers['Userid'],'is_read'=>'0']);
            
          $res = $this->User_model->get_where_data($this->post('chat_id'),$headers['Userid']);
          
          // $res = $this->User_model->get_where_data($this->post('chat_id'),$this->post('receiver_id'));
            //print_r($res); die; //print_r($this->db->last_query()); die;
           
         if($res != 0)
            {
                $get_fcm = $this->User_model->get_fcm($this->post('receiver_id'));
                $registrationIds = array();
                
                $notification_data['chat_id'] = $this->post('chat_id');
    	   	    $notification_data['product_id'] = $this->post('product_id');
    	   	    $notification_data['sender_id'] = $headers['Userid'];
    	   	    $notification_data['receiver_id'] = $this->post('receiver_id');
                $notification_data['type'] = "yes_chat_window";
                 
                //array_push($registrationIds, $get_fcm[0]["device_token"]);
               // $fields = array( 'registration_ids' => $registrationIds,'data' => array ('sound' => 'default','content_available' => true,'priority' => 'high' ),
                                // 'data' => $notification_data
                           // );
                 $device_type = $get_fcm[0]["device_type"];
            		array_push($registrationIds, $get_fcm[0]["device_token"]);
            		
            		if($device_type == "IOS")
            		{
            		     $fields = array( 'registration_ids' => $registrationIds,
                                        'notification' => 
                                            array ('sound' => 'default','content_available' => true,'priority' => 'high' ),
                                     'data' => $notification_data
                                  
                                );
            		}
            		
            		//old
            // 	if($device_type == "ANDROID"){
            //         $fields = array( 'registration_ids' => $registrationIds,
            //                             'data' => array ('sound' => 'default','content_available' => true,'priority' => 'high' ),
            //                          'data' => $notification_data
                                     
            //                     );
            //   }elseif($device_type == "IOS"){
                  
            //         $fields = array( 'registration_ids' => $registrationIds,
            //                             'notification' => 
            //                                 array ('sound' => 'default','content_available' => true,'priority' => 'high' ),
            //                          'data' => $notification_data
                                  
            //                     );
                  
            //   }
                           
                $headerss = array
        		(
        			'Authorization: key= AAAARxAVN0Y:APA91bGRbvVT5B0V0qNNdZTyKqkpwImDgTWPlpgHfle4gXi3LzU_BNWMMSzByPpXVhFZcNJwyhsWEfeg6mvr-y1ZM0Fx4qWJ8dCpHnnyhJsX6v_CU1isSQmJrSGO6DkrBZMwTvTVZLhj ',
        			'Content-Type: application/json'
        		); 
            
            		//print_r($fields); die;
                	#Send Reponse To FireBase Server    
            	 	$ch = curl_init();
            		curl_setopt($ch,CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
            		curl_setopt($ch,CURLOPT_POST, true);
            		curl_setopt($ch,CURLOPT_HTTPHEADER, $headerss);
            		curl_setopt($ch,CURLOPT_RETURNTRANSFER, true);
            		curl_setopt($ch,CURLOPT_SSL_VERIFYPEER, false);
            		curl_setopt($ch,CURLOPT_POSTFIELDS, json_encode($fields));
            		$result = curl_exec($ch);
            		curl_close($ch);  
            		#Echo Result Of FireBase Server 
    	            //  echo $result; die; 
    	            foreach($res as $key => $row)
                		{
                		   $response_id = $row['response_id'];
                		   $this->Common_model->update_data('chat_responses', ['is_read' =>'1'], ['response_id' => $response_id]);
                	  	} 
            }
           
            
            $responseArray['status'] = STATUS_OK;
            $responseArray['message'] = 'success';
           // $responseArray['result'] = $result;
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
    	    $responseArray['message'] = "User already signed in another device";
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
    	    $responseArray['message'] = "User already signed in another device";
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
            $seller_id = $this->post('seller_id');
            $user_id = $headers['Userid'];
            $offset = ($this->post('page_no') - 1) * $this->post('per_page');
            $pagination = ['per_page' => $this->post('per_page'), 'offset' =>$offset];
            $data = $this->User_model->user_details($this->post('seller_id'));
           // $products = $this->User_model->my_posts($this->post('seller_id'), $limit = 5, $pagination);
             $products = $this->User_model->seller_products($seller_id, $user_id, $limit = 5, $pagination);
            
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
    	    $responseArray['message'] = "User already signed in another device";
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
            $seller_id = $this->post('seller_id');
            $user_id = $headers['Userid'];
            $offset = ($this->post('page_no') - 1) * $this->post('per_page');
            $pagination = ['per_page' => $this->post('per_page'), 'offset' =>$offset];
            //$data = $this->User_model->my_posts($this->post('seller_id'), $limit="", $pagination);
            $data = $this->User_model->seller_products($seller_id, $user_id, $limit="", $pagination);
            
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
    	    $responseArray['message'] = "User already signed in another device";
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
    	    $responseArray['message'] = "User already signed in another device";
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
            $data = ['product_id' => $this->post('product_id'), 'user_id' => $headers['Userid'], 'keyword' => $this->post('keyword'),'created_time'=>date("Y-m-d h:i")];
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
    	    $responseArray['message'] = "User already signed in another device";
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
    	    $responseArray['message'] = "User already signed in another device";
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
    	    $responseArray['message'] = "User already signed in another device";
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
    	    $responseArray['message'] = "User already signed in another device";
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
           // print_r($this->post('search_param'));die;
            $offset = ($this->post('page_no') - 1) * $this->post('per_page');
            $pagination = ['per_page' => $this->post('per_page'), 'offset' =>$offset];
            $search = ['city_id' => $this->post('city_id'), 'latitude' => $this->post('latitude'), 'longitude' => $this->post('longitude')];
            $data = $this->User_model->search_product($headers['Userid'], $this->post('search_param'), $this->post('category_id'), $this->post('sub_category_id'), $pagination, $search);
            //print_r($this->db->last_query());die;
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
    
    public function search_suggestions_post()
    {
        //print_r($this->post('search_param'));die;
        $offset = ($this->post('page_no') - 1) * $this->post('per_page');
        $pagination = ['per_page' => $this->post('per_page'), 'offset' =>$offset];
        $search = ['city_id' => $this->post('city_id'), 'latitude' => $this->post('latitude'), 'longitude' => $this->post('longitude')];
        $data = $this->User_model->search_suggestions($this->post('search_param'), $pagination, $search);
        //print_r($this->db->last_query());die;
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
    	    $responseArray['message'] = "User already signed in another device";
    	    $this->response($responseArray);
        }
        else
        {
           $result = $this->User_model->wishlist_remove_all($headers['Userid']);
            foreach($result as $key => $row)
    		{
    		  $wishlist_id = $row['wishlist_id'];
    		  $this->Common_model->update_data('wishlist', ['status' => 2], ['wishlist_id' => $wishlist_id]);
    		} 
         
            
            $responseArray['status'] = STATUS_OK;
            $responseArray['message'] = 'Deleted successfully';
            $this->response($responseArray);
        }
        $this->response($responseArray);
    }
    public function unfavourite_post()
    {
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "User already signed in another device";
    	    $this->response($responseArray);
        }
        else
        {
            $wishlist_id = $this->post('wishlist_id');
          
    		$this->Common_model->update_data('wishlist', ['status' => 2], ['wishlist_id' => $wishlist_id]);
    	
          
            $responseArray['status'] = STATUS_OK;
            $responseArray['message'] = 'UnWish successfully';
            $this->response($responseArray);
        }
        $this->response($responseArray);
    }
    //////
    
    public function pro_name_search_suggestions_get()
    {
        //print_r($_GET); die;
        $offset = ($this->get('page_no') - 1) * $this->get('per_page');
        $pagination = ['per_page' => $this->get('per_page'), 'offset' =>$offset];
        $search = ['sub_category_id' => $this->get('sub_category_id') ,'city_id' => $this->get('city_id'), 'latitude' => $this->get('latitude'), 'longitude' => $this->get('longitude')];
        $data = $this->User_model->pro_name_search_suggestions($this->get('search_param'), $pagination, $search);
        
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
    ////
     public function users_notifications_post()
    {
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "User already signed in another device";
    	    $this->response($responseArray);
        }
        else
        {
            $this->db->select('*');
            $this->db->from('notifications');
            $this->db->where('user_id',$headers['Userid']);
            $this->db->order_by('notifications.id', 'DESC');
            $user_subscription_list = $this->db->get()->result();
            
            $responseArray['status'] = STATUS_OK;
            $responseArray['data'] = $user_subscription_list;
        }
        $this->response($responseArray);
    }
    
     public function app_version_details_get()
    {
        
           
            $app_versions = $this->User_model->app_version_details();
            $responseArray['status'] = STATUS_OK;
            $responseArray['App_Versions'] = $app_versions;

       
        $this->response($responseArray);
    }
    
    public function logout_post()
    {
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "User already signed in another device";
    	    $this->response($responseArray);
        }
        else
        { 
            // $this->db->where('user_id', $headers['Userid']);  // Specify the condition (e.g., user_id = some value)
            // $this->db->delete('user_devices');  // Delete from the 'user' table

            $res = $this->Common_model->update_data('user_devices', ['device_token' => NULL,'user_token'=>NULL,'is_active'=>'No'], ['user_id' => $headers['Userid']]);
                
            $responseArray['status'] = STATUS_OK;
            $responseArray['message'] = 'You are Successfully Logged Out';
            $this->response($responseArray);
        }
        $this->response($responseArray);
    }
     public function update_fcm_post()
    {
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "User already signed in another device";
    	    $this->response($responseArray);
        }
        else
        { 
            
            $res = $this->Common_model->update_data('user_devices', ['device_token' => $this->post('device_token')], ['user_id' => $headers['Userid']]);
                
                $responseArray['status'] = STATUS_OK;
                $responseArray['message'] = 'FCM Updated Successfully';
                $this->response($responseArray);
        }
        $this->response($responseArray);
    }
    
    public function skip_homescreencontent_post()
    {
        
        $search = ['city_id' => $this->post('city_id'), 'latitude' => $this->post('latitude'), 'longitude' => $this->post('longitude')];
    
        $offset = ($this->post('page_no') - 1) * $this->post('per_page');
        $pagination = ['per_page' => $this->post('per_page'), 'offset' =>$offset];
        
        $banners = $this->Common_model->get_data('banners', ['status'=>1], '*');
        $appbanners = $this->Common_model->get_data('appbanners', ['status'=>1], '*');
        $data = $this->User_model->skip_products( $limit = "", $search,$pagination);
        $categories = $this->User_model->category_list($limit = "");

        $responseArray['status'] = STATUS_OK;
        $responseArray['data']['product_image_path'] = SITE_URL.'uploads/products/';
        $responseArray['data']['banners_path'] = SITE_URL.'uploads/images/';
        $responseArray['data']['banners'] = $banners;
        $responseArray['data']['appbanners'] = $appbanners;
        $responseArray['data']['category_logo_path'] = SITE_URL.'uploads/categories/';
        $responseArray['data']['categories'] = $categories;
        $responseArray['data']['latest_deals'] = $this->User_model->skip_products($limit = "", $search,$pagination);
        $responseArray['data']['recommended_deals'] = $data;
        $this->response($responseArray);
                
         
    }
    public function notify_post()
    {
        $receiver_id = $this->post('recipient_id');
         $get_fcm = $this->User_model->get_fcm($receiver_id);
         $device_type = $get_fcm[0]["device_type"];
         	    $registrationIds = array();
            		array_push($registrationIds, $get_fcm[0]["device_token"]);
            		 $notification_data['body'] = 'has Messaged you';
            	if($device_type == "ANDROID"){
                    $fields = array( 'registration_ids' => $registrationIds,
                                        'data' => 
                                            array ('sound' => 'default',
                                                    'body' => "has Messaged you.",
                                                    'title' => "Akhil kumar lingala",
                                                    'content_available' => true,
                                                    'priority' => 'high' ),
                                     'data' => $notification_data,
                                    
                                );
              }elseif($device_type == "IOS"){
                  
                    $fields = array( 'registration_ids' => $registrationIds,
                                        'notification' => 
                                            array ('sound' => 'default',
                                                    'body' => "has Messaged you.",
                                                    'title' => "Akhil kumar lingala",
                                                    'content_available' => true,
                                                    'priority' => 'high' ),
                                     'data' => $notification_data,
                                    
                                );
                  
              }
              
              $headers = array
            		(
            			'Authorization: key= AAAARxAVN0Y:APA91bGRbvVT5B0V0qNNdZTyKqkpwImDgTWPlpgHfle4gXi3LzU_BNWMMSzByPpXVhFZcNJwyhsWEfeg6mvr-y1ZM0Fx4qWJ8dCpHnnyhJsX6v_CU1isSQmJrSGO6DkrBZMwTvTVZLhj ',
            			'Content-Type: application/json'
            		); 
            
            	//	print_r($fields); die;
                	#Send Reponse To FireBase Server    
            	 	$ch = curl_init();
            		curl_setopt($ch,CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
            		curl_setopt($ch,CURLOPT_POST, true);
            		curl_setopt($ch,CURLOPT_HTTPHEADER, $headers);
            		curl_setopt($ch,CURLOPT_RETURNTRANSFER, true);
            		curl_setopt($ch,CURLOPT_SSL_VERIFYPEER, false);
            		curl_setopt($ch,CURLOPT_POSTFIELDS, json_encode($fields));
            		$result = curl_exec($ch);
            		curl_close($ch); 
            		#Echo Result Of FireBase Server
    	              echo $result; //die;  
              
              
    }
    public function price_range_filter_post()
    {
        $offset = ($this->post('page_no') - 1) * $this->post('per_page');
        //$pagination = ['per_page' => $this->post('per_page'), 'offset' =>$offset];old
        $pagination = ['per_page' => $this->post('per_page'), 'offset' =>1];
     
        $data = $this->User_model->price_range_filter($this->post('country'),$this->post('price_range_from'),$this->post('price_range_to'), $pagination, $this->post('category_id'),$this->post('sub_category_id'));
        //print_r($this->db->last_query());die;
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
    
    //unread_chat_responses
    public function unread_chat_responses_post()
    {
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "User already signed in another device";
    	    $this->response($responseArray);
        }
        else
        { 
            $data['unread_count'] = count($this->Common_model->get_data('chat_responses', ['receiver_id'=>$headers['Userid'],'is_read' =>'0'], 'response_id'));
                
            $responseArray['status'] = STATUS_OK;
            $responseArray['data'] = $data;
            $this->response($responseArray);
        }
        $this->response($responseArray); 
    }
    
    public function subscription_list_post()
    {
         
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "User already signed in another device";
    	    $this->response($responseArray);
        }else{
           $user_id = $headers['Userid'];
           $subscriptions = $this->db->get_where('subscriptions', array('status'=>1))->result();
           
            $responseArray['status'] = STATUS_OK;
            $responseArray['message'] = 'Subscriptions list fetched successfully';
            $responseArray['data'] = $subscriptions;
            $this->response($responseArray);
        }
    }
    
    public function payment_txn_status_post()
    {
        $error_array = array(); 
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        $plan_id = $this->post('plan_id');
        
        if($plan_id == FALSE){
            $msg = "Plan id is required";
            $error_array['plan_id'] = $msg;
        }
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "User already signed in another device";
    	    $this->response($responseArray);
        }
        
        
        if(count($error_array) == 0)
        {  
            $data['plan_id'] = $this->post('plan_id');
            $data['customer_id'] = $this->post('user_id');
            $data['amount_paid'] = $this->post('amount_paid');
            $data['payment_method'] = "Razorpay";
            $data['created_at'] = strtotime(date('D, d-M-Y'));
            $data['txn_status'] = $this->post('transaction_status');
            $data['transaction_id'] = $this->post('transaction_id');
            
           if($data['txn_status']==1)
           {
                if($plan_id==4) 
                {
                    $current_date = date('Y-m-d', strtotime("+1 years"));
                    $data_1 = array(
                                    'table_name' => 'user', // pass the real table name
                                    'sub_exp_date' => $current_date,
                                    'user_id' => $this->post('user_id'),
                                    'sub_plan_id' =>$this->post('plan_id'),
                                    'sub_date'=> date('Y-m-d'),
                                    'subscription_status' => 1,
                                    //'auto_debit' => $auto_debit,
                                    //'cancel_subscription' => 0,
                                    //'cancel_subscription_date' => ''
                                );
                    $this->Common_model->is_update_exp_date_vendor($data_1);
                } 
                if($plan_id==3) 
                {
                     $current_date = date('Y-m-d', strtotime("+6 months"));
                     $data_1 = array(
                                    'table_name' => 'user', // pass the real table name
                                    'sub_exp_date' => $current_date,
                                    'user_id' => $this->post('user_id'),
                                    'sub_plan_id' =>$this->post('plan_id'),
                                    'sub_date'=> date('Y-m-d'),
                                    'subscription_status' => 1,
                                    //'auto_debit' => $auto_debit,
                                    //'cancel_subscription' => 0,
                                    //'cancel_subscription_date' => ''
                                );
                    $this->Common_model->is_update_exp_date_vendor($data_1);
                }  
                if($plan_id==2) 
                {
                    $current_date = date('Y-m-d', strtotime("+3 months"));
                    $data_1 = array(
                                    'table_name' => 'user', // pass the real table name
                                    'sub_exp_date' => $current_date,
                                    'user_id' => $this->post('user_id'),
                                    'sub_plan_id' =>$this->post('plan_id'),
                                    'sub_date'=> date('Y-m-d'),
                                    'subscription_status' => 1,
                                    //'auto_debit' => $auto_debit,
                                    //'cancel_subscription' => 0,
                                    //'cancel_subscription_date' => ''
                                );
                    $this->Common_model->is_update_exp_date_vendor($data_1);
                } 
                if($plan_id==1) 
                {
                    
                    $current_date = date('Y-m-d', strtotime("+1 month"));
                    $data_1 = array(
                                    'table_name' => 'user', // pas the real table name
                                    'sub_exp_date' => $current_date,
                                    'user_id' => $this->post('user_id'),
                                    'sub_plan_id' =>$this->post('plan_id'),
                                    'sub_date'=> date('Y-m-d'),
                                    'subscription_status' => 1,
                                    //'auto_debit' => $auto_debit,
                                    //'cancel_subscription' => 0,
                                    //'cancel_subscription_date' => ''
                                );
                    $this->Common_model->is_update_exp_date_vendor($data_1);
                   
                } 
           }
                $this->db->insert('payment_txn_status', $data);
                $responseArray['status'] = STATUS_OK;
                $responseArray['message'] = "Subscription Activated! ";
                $this->response($responseArray);
                
        }
        
        $responseArray['status'] = STATUS_BAD_REQUEST;
        $responseArray['message'] = $error_array;
        $this->response($responseArray);
    }
    
    
    public function user_subscription_list_post()
    {
         
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "User already signed in another device";
    	    $this->response($responseArray);
        }else{
            
            $user_id = $headers['Userid'];
            $user_subscription_list = $this->Common_model->get_data('user', ['user_id'=>$user_id], 'user_id,sub_exp_date,sub_plan_id,sub_date,subscription_status');
            
            $user_plan_id = $this->Common_model->get_value('user', array('user_id'=>$user_id), 'sub_plan_id');
            if($user_plan_id == 1){
                $user_exp_date = $this->Common_model->get_value('user', array('user_id'=>$user_id), 'sub_exp_date');
                
                $dateObject = new DateTime($user_exp_date);

                // Subtract one day
                $dateObject->sub(new DateInterval('P1D'));
                
                // Format the date back to 'Y-m-d'
                $newDate = $dateObject->format('Y-m-d');
                $current_date = date('Y-m-d');
               if($current_date == $newDate)
                {
                  $device_token = $this->Common_model->get_value('user_devices', array('user_id'=>$user_id), 'device_token');
                  
                   $data_3 = [
                            "title" => "Plan expiry Reminder !",
                            "description" => "Your plan is going to expire tomorrow "
                    ];
                    $send_data = $this->notifications->sendFcm(REST_KEY, $data_3,  $device_token);
                }
                
                if($user_plan_id == 1){
                     $device_token = $this->Common_model->get_value('user_devices', array('user_id'=>$user_id), 'device_token');
                     $user_products = $this->Common_model->get_data('product', ['user_id'=>$user_id]);
                     if(count($user_products) == 9)
                     {
                         $data_3 = [
                            "title" => "You have only one product left in your plan !",
                            "description" => "You have only one product left in your plan "
                       ];
                       $send_data = $this->notifications->sendFcm(REST_KEY, $data_3,  $device_token);
                     }
                    
                }elseif($user_plan_id == 2){
                    $device_token = $this->Common_model->get_value('user_devices', array('user_id'=>$user_id), 'device_token');
                    $user_products = $this->Common_model->get_data('product', ['user_id'=>$user_id]);
                   
                     if(count($user_products) == 29)
                     {
                         $data_3 = [
                            "title" => "You have only one product left in your plan !",
                            "description" => "You have only one product left in your plan  "
                        ];
                         $send_data = $this->notifications->sendFcm(REST_KEY, $data_3,  $device_token);
                     }
                }elseif($user_plan_id == 3){
                    $device_token = $this->Common_model->get_value('user_devices', array('user_id'=>$user_id), 'device_token');
                    $user_products = $this->Common_model->get_data('product', ['user_id'=>$user_id]);
                    if(count($user_products) == 44)
                     {
                         $data_3 = [
                            "title" => "You have only one product left in your plan !",
                            "description" => "You have only one product left in your plan  "
                        ];
                         $send_data = $this->notifications->sendFcm(REST_KEY, $data_3,  $device_token);
                     }
                }elseif($user_plan_id == 4){
                    $device_token = $this->Common_model->get_value('user_devices', array('user_id'=>$user_id), 'device_token');
                    $user_products = $this->Common_model->get_data('product', ['user_id'=>$user_id]);
                    
                     if(count($user_products) == 64)
                     {
                         $data_3 = [
                            "title" => "You have only one product left in your plan !",
                            "description" => "You have only one product left in your plan  "
                        ];
                         $send_data = $this->notifications->sendFcm(REST_KEY, $data_3,  $device_token);
                     }
                }
                
            }elseif($user_plan_id == 2){
                $user_exp_date = $this->Common_model->get_value('user', array('user_id'=>$user_id), 'sub_exp_date');
                
                $dateObject = new DateTime($user_exp_date);
                // Subtract one day
                $dateObject->sub(new DateInterval('P1D'));
                // Format the date back to 'Y-m-d'
                $newDate = $dateObject->format('Y-m-d');
                $current_date = date('Y-m-d');
                
                if($current_date == $newDate)
                {
                  $device_token = $this->Common_model->get_value('user_devices', array('user_id'=>$user_id), 'device_token');
                  
                   $data_3 = [
                            "title" => "Plan expiry Reminder !",
                            "description" => "Your plan is going to expire tomorrow "
                    ];
                    $send_data = $this->notifications->sendFcm(REST_KEY, $data_3,  $device_token);
                }
                
                if($user_plan_id == 1){
                     $device_token = $this->Common_model->get_value('user_devices', array('user_id'=>$user_id), 'device_token');
                     $user_products = $this->Common_model->get_data('product', ['user_id'=>$user_id]);
                     if(count($user_products) == 9)
                     {
                         $data_3 = [
                            "title" => "You have only one product left in your plan !",
                            "description" => "You have only one product left in your plan   "
                       ];
                       $send_data = $this->notifications->sendFcm(REST_KEY, $data_3,  $device_token);
                     }
                    
                }elseif($user_plan_id == 2){
                    $device_token = $this->Common_model->get_value('user_devices', array('user_id'=>$user_id), 'device_token');
                    $user_products = $this->Common_model->get_data('product', ['user_id'=>$user_id]);
                     //print_r($this->db->last_query());die;
                     if(count($user_products) == 29)
                     {
                         $data_3 = [
                            "title" => "You have only one product left in your plan !",
                            "description" => "You have only one product left in your plan  "
                        ];
                         $send_data = $this->notifications->sendFcm(REST_KEY, $data_3,  $device_token);
                     }
                }elseif($user_plan_id == 3){
                    $device_token = $this->Common_model->get_value('user_devices', array('user_id'=>$user_id), 'device_token');
                    $user_products = $this->Common_model->get_data('product', ['user_id'=>$user_id]);
                    if(count($user_products) == 44)
                     {
                         $data_3 = [
                            "title" => "You have only one product left in your plan !",
                            "description" => "You have only one product left in your plan  "
                        ];
                         $send_data = $this->notifications->sendFcm(REST_KEY, $data_3,  $device_token);
                     }
                }elseif($user_plan_id == 4){
                    $device_token = $this->Common_model->get_value('user_devices', array('user_id'=>$user_id), 'device_token');
                    $user_products = $this->Common_model->get_data('product', ['user_id'=>$user_id]);
                     if(count($user_products) == 64)
                     {
                         $data_3 = [
                            "title" => "You have only one product left in your plan !",
                            "description" => "You have only one product left in your plan  "
                        ];
                         $send_data = $this->notifications->sendFcm(REST_KEY, $data_3,  $device_token);
                     }
                }
            }elseif($user_plan_id == 3){
                 $user_exp_date = $this->Common_model->get_value('user', array('user_id'=>$user_id), 'sub_exp_date');
                
                $dateObject = new DateTime($user_exp_date);

                // Subtract one day
                $dateObject->sub(new DateInterval('P1D'));
                
                // Format the date back to 'Y-m-d'
                $newDate = $dateObject->format('Y-m-d');
                $current_date = date('Y-m-d');
               if($current_date == $newDate)
                {
                  $device_token = $this->Common_model->get_value('user_devices', array('user_id'=>$user_id), 'device_token');
                  
                   $data_3 = [
                            "title" => "Plan expiry Reminder !",
                            "description" => "Your plan is going to expire tomorrow "
                    ];
                    $send_data = $this->notifications->sendFcm(REST_KEY, $data_3,  $device_token);
                }
                
                if($user_plan_id == 1){
                     $device_token = $this->Common_model->get_value('user_devices', array('user_id'=>$user_id), 'device_token');
                     $user_products = $this->Common_model->get_data('product', ['user_id'=>$user_id]);
                     if(count($user_products) == 9)
                     {
                         $data_3 = [
                            "title" => "You have only one product left in your plan !",
                            "description" => "You have only one product left in your plan   "
                       ];
                       $send_data = $this->notifications->sendFcm(REST_KEY, $data_3,  $device_token);
                     }
                    
                }elseif($user_plan_id == 2){
                    $device_token = $this->Common_model->get_value('user_devices', array('user_id'=>$user_id), 'device_token');
                    $user_products = $this->Common_model->get_data('product', ['user_id'=>$user_id]);
                     if(count($user_products) == 29)
                     {
                         $data_3 = [
                            "title" => "You have only one product left in your plan !",
                            "description" => "You have only one product left in your plan  "
                        ];
                         $send_data = $this->notifications->sendFcm(REST_KEY, $data_3,  $device_token);
                     }
                }elseif($user_plan_id == 3){
                    $device_token = $this->Common_model->get_value('user_devices', array('user_id'=>$user_id), 'device_token');
                    $user_products = $this->Common_model->get_data('product', ['user_id'=>$user_id]);
                    if(count($user_products) == 44)
                     {
                         $data_3 = [
                            "title" => "You have only one product left in your plan !",
                            "description" => "You have only one product left in your plan  "
                        ];
                         $send_data = $this->notifications->sendFcm(REST_KEY, $data_3,  $device_token);
                     }
                }elseif($user_plan_id == 4){
                    $device_token = $this->Common_model->get_value('user_devices', array('user_id'=>$user_id), 'device_token');
                    $user_products = $this->Common_model->get_data('product', ['user_id'=>$user_id]);
                     if(count($user_products) == 64)
                     {
                         $data_3 = [
                            "title" => "You have only one product left in your plan !",
                            "description" => "You have only one product left in your plan  "
                        ];
                         $send_data = $this->notifications->sendFcm(REST_KEY, $data_3,  $device_token);
                     }
                }
                
            }elseif($user_plan_id == 4){
                 $user_exp_date = $this->Common_model->get_value('user', array('user_id'=>$user_id), 'sub_exp_date');
                
                $dateObject = new DateTime($user_exp_date);

                // Subtract one day
                $dateObject->sub(new DateInterval('P1D'));
                
                // Format the date back to 'Y-m-d'
                $newDate = $dateObject->format('Y-m-d');
                $current_date = date('Y-m-d');
               if($current_date == $newDate)
                {
                  $device_token = $this->Common_model->get_value('user_devices', array('user_id'=>$user_id), 'device_token');
                  
                   $data_3 = [
                            "title" => "Plan expiry Reminder !",
                            "description" => "Your plan is going to expire tomorrow "
                    ];
                    $send_data = $this->notifications->sendFcm(REST_KEY, $data_3,  $device_token);
                }
                
                if($user_plan_id == 1){
                     $device_token = $this->Common_model->get_value('user_devices', array('user_id'=>$user_id), 'device_token');
                     $user_products = $this->Common_model->get_data('product', ['user_id'=>$user_id]);
                     if(count($user_products) == 9)
                     {
                         $data_3 = [
                            "title" => "You have only one product left in your plan !",
                            "description" => "You have only one product left in your plan   "
                       ];
                       $send_data = $this->notifications->sendFcm(REST_KEY, $data_3,  $device_token);
                     }
                    
                }elseif($user_plan_id == 2){
                    $device_token = $this->Common_model->get_value('user_devices', array('user_id'=>$user_id), 'device_token');
                    $user_products = $this->Common_model->get_data('product', ['user_id'=>$user_id]);
                     if(count($user_products) == 29)
                     {
                         $data_3 = [
                            "title" => "You have only one product left in your plan !",
                            "description" => "You have only one product left in your plan  "
                        ];
                         $send_data = $this->notifications->sendFcm(REST_KEY, $data_3,  $device_token);
                     }
                }elseif($user_plan_id == 3){
                    $device_token = $this->Common_model->get_value('user_devices', array('user_id'=>$user_id), 'device_token');
                    $user_products = $this->Common_model->get_data('product', ['user_id'=>$user_id]);
                    if(count($user_products) == 44)
                     {
                         $data_3 = [
                            "title" => "You have only one product left in your plan !",
                            "description" => "You have only one product left in your plan  "
                        ];
                         $send_data = $this->notifications->sendFcm(REST_KEY, $data_3,  $device_token);
                     }
                }elseif($user_plan_id == 4){
                    $device_token = $this->Common_model->get_value('user_devices', array('user_id'=>$user_id), 'device_token');
                    $user_products = $this->Common_model->get_data('product', ['user_id'=>$user_id]);
                     if(count($user_products) == 64)
                     {
                         $data_3 = [
                            "title" => "You have only one product left in your plan !",
                            "description" => "You have only one product left in your plan  "
                        ];
                         $send_data = $this->notifications->sendFcm(REST_KEY, $data_3,  $device_token);
                     }
                }
                
            }
            
            if(!empty($user_subscription_list[0]['sub_date']))
            {
                $plan_details = $this->Common_model->get_data('subscriptions', ['id'=>$user_subscription_list[0]['sub_plan_id']]);
                
                $this->db->select('*');
                $this->db->from('product');
                $this->db->where('created_time >=',$user_subscription_list[0]['sub_date']);
                $this->db->where('created_time <=',$user_subscription_list[0]['sub_exp_date']);
                $this->db->where('user_id',$user_subscription_list[0]['user_id']);
                $que = $this->db->get()->result_array();
                 //print_r($this->db->last_query());die;
                if($user_subscription_list[0]['sub_plan_id']==1)
                {
                    $val= (10-count($que));
                }
                elseif($user_subscription_list[0]['sub_plan_id']==2)
                {
                    $val= (30-count($que));
                }
                elseif($user_subscription_list[0]['sub_plan_id']==3)
                {
                    $val= (45-count($que));
                }
                elseif($user_subscription_list[0]['sub_plan_id']==4)
                {
                    $val= (65-count($que));
                }
            }
            elseif(empty($user_subscription_list[0]['sub_date']))
            {
                $first = date("Y-m-d", strtotime("first day of this month"));
                $last = date("Y-m-d", strtotime("last day of this month"));

                $this->db->select(count('*'));
                $this->db->from('product');
                $this->db->where('created_time >=',$first);
                $this->db->where('created_time <=',$last);
                $this->db->where('user_id',$user_subscription_list[0]['user_id']);
                $que = $this->db->get()->result_array();
                
                if($user_subscription_list[0]['sub_plan_id']==0)
                {
                    $val= (3-count($que));
                    $user_subscription_list[0]['subscription_status']="-1";
                }
                
            }
            if($val=="" || $val==NULL)
            {
                $val ="0";
            }
            $responseArray['status'] = STATUS_OK;
            $responseArray['message'] = 'User Subscription list fetched successfully';
            $responseArray['user_data'] = $user_subscription_list;
            $responseArray['plan_details'] = $plan_details;
            $responseArray['plan_details'][0]['available_count'] = "$val";
            $this->response($responseArray);
        }
    }
    
    public function read_notification_post()
    {
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "User already signed in another device";
    	    $this->response($responseArray);
        }
        else
        {
            //$this->form_validation->set_rules('notification_id', 'Notification ID', 'required');
            
        //     if($this->form_validation->run() == FALSE)
        // 	{

        // 		$responseArray['status'] = STATUS_BAD_REQUEST;
        //         $responseArray['message'] = validation_errors();
        //         $this->response($responseArray);
        // 	}else{
                // $notification_id = $this->post('notification_id');
                // $this->db->where('id',  $notification_id);
                $this->db->where('user_id',  $headers['Userid']);
                $res = $this->db->update('notifications',array('is_read'=>'0'));
               
                $responseArray['status'] = 200;
        	    $responseArray['message'] = "Success";
        	    $this->response($responseArray);
                
        // }
        }
    }
    
     public function send_donate_request_post()
    {
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "User already signed in another device";
    	    $this->response($responseArray);
        }
        else
        {
            
         $this->form_validation->set_rules('category_id', 'Category ID', 'required');
         $this->form_validation->set_rules('subcategory_id', 'Subcategory ID', 'required');
        // $this->form_validation->set_rules('name', 'Name', 'required');
         $this->form_validation->set_rules('description', 'Description', 'required');
         $this->form_validation->set_rules('shipment_type', 'Shipment Type', 'required');
         $this->form_validation->set_rules('delivery_address', 'Delivery Address', 'required');
         //$this->form_validation->set_rules('mobile_number', 'Mobile Number', 'required');
         
         if($this->form_validation->run() == FALSE)
        	{

        		$responseArray['status'] = STATUS_BAD_REQUEST;
                $responseArray['message'] = validation_errors();
                $this->response($responseArray);
        	}else{
        	     $user_id = $headers['Userid'];
        	    
        	      $data = []; 
                  $count = count($_FILES['images']['name']);  
                  
                  for($i=0;$i<$count;$i++)
                  {  
                  
                    if(!empty($_FILES['images']['name'][$i]))
                    {  
                          $_FILES['file']['name'] = $_FILES['images']['name'][$i];  
                          $_FILES['file']['type'] = $_FILES['images']['type'][$i];  
                          $_FILES['file']['tmp_name'] = $_FILES['images']['tmp_name'][$i];  
                          $_FILES['file']['error'] = $_FILES['images']['error'][$i];  
                          $_FILES['file']['size'] = $_FILES['images']['size'][$i];  
                    
                          $uploadPath = './uploads/donates/';
                          $config['upload_path'] = $uploadPath;
                          $config['allowed_types'] = 'jpg|jpeg|png|gif';
                          $config['max_size'] = '0';
                          $config['file_name'] = $_FILES['images']['name'][$i];  
                     
                          $this->load->library('upload',$config);   
                          $this->upload->initialize($config);
                          $this->upload->do_upload('file');
                          $uploadData = $this->upload->data();  
                          $uploadData[$i]['file_name'] =  $uploadData['file_name'];
                          $file_data[] = $uploadData['file_name'];  
                    }else{
                        $file_data = "";
                    }  
                  } 
                  
                 $images = json_encode($file_data,TRUE);
                 
                 if($this->post('mobile_number') != "")
                 {
                     $mobile = $this->post('mobile_number');
                 }else{
                     $email = $this->post('email');
                 }
        	  
        	    $data = array(
        	        'user_id'=> $user_id,
        	        'category_id'=>$this->post('category_id'),
        	        'subcategory_id'=>$this->post('subcategory_id'),
        	        'images'=>$images,
        	        'description'=>$this->post('description'),
        	        'shipment_type'=>$this->post('shipment_type'),
        	        'delivery_address'=>$this->post('delivery_address'),
        	        'location'=>$this->post('location'),
        	        'mobile_number'=>$mobile,
        	        'email'=>$email,
        	        'created_at'=>date('y-m-d H:i:s')
        	        );
        	       // print_r( $data);die;
        	        $res = $this->Common_model->insert_data('donate', $data);
        	        if($res>0)
        	        {
    	            	$responseArray['status'] = STATUS_OK;
                        $responseArray['message'] = "Donated Successfully";
                        $this->response($responseArray);
        	        }else{
        	            $responseArray['status'] = STATUS_BAD_REQUEST;
                        $responseArray['message'] = "Something went wrong try again !";
                        $this->response($responseArray);
        	        }
        	}
        }
    }
    
    public function remove_user_notifications_post()
    {
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        
        if($validate_token == FALSE)
        {
            $responseArray['status'] = 401;
    	    $responseArray['message'] = "User already signed in another device";
    	    $this->response($responseArray);
        }
        else
        {
          $user_id = $headers['Userid'];
        // Call the delete function
        $is_deleted = $this->User_model->delete_record_by_user_id($user_id);

        // Handle the response
        if ($is_deleted) {
            	$responseArray['status'] = STATUS_OK;
                $responseArray['message'] = "Successfully";
                $this->response($responseArray);
           
        } else {
            $responseArray['status'] = STATUS_BAD_REQUEST;
            $responseArray['message'] = "Something went wrong try again !";
            $this->response($responseArray);
          }
        }
    }
    
    public function delete_user_account_get()
    {
        $headers = $this->input->request_headers();
        $validate_token = validate_token($headers['Userid'], $headers['Token']);
        // print_r($this->db->last_query());die;
        // if($validate_token == FALSE)
        // {
        //     $responseArray['status'] = 401;
    	// $responseArray['message'] = "User already signed in another device";
    	// $this->response($responseArray);
        // }
        // else
        // {
          $user_id = $headers['Userid'];
        // Call the delete function
        $is_deleted = $this->Common_model->update_data('user', array('status'=>2), array('user_id'=>$user_id));

     	$responseArray['status'] = TRUE;
        $responseArray['message'] = "Account deleted successfully";
        $this->response($responseArray);
           
        
        // }
    }
    
    public function view_user_profile_post()
    {
        $sender_id = $this->post('sender_id');
        if($sender_id != "")
        {
            $this->db->select('concat(first_name, " ", last_name) as name,email,mobile,gender,dob,address,image');
            $this->db->from('user');
            $this->db->where('user_id',$sender_id);
            $query = $this->db->get()->row();
            
        	$responseArray['status'] = STATUS_OK;
            $responseArray['message'] = "Data fetched suucessfully";
            $responseArray['base_url'] = SITE_URL.'uploads/users/';
            $responseArray['data'] = $query;
            $this->response($responseArray);
        }else{
            $responseArray['status'] = STATUS_BAD_REQUEST;
            $responseArray['message'] = "SenderId is Required !";
            $this->response($responseArray);
        }
        
    }
    
    public function check_all_tokens_get()
    {
      
        // Get all stored tokens from the database
        $this->db->select('user_device_id,user_id, device_token'); // Include 'id' for updating the specific row
        $this->db->from('user_devices');
        $this->db->where('device_token !=', ''); // Exclude empty strings
        $this->db->where('device_token IS NOT NULL'); // Exclude NULL values
        $tokens = $this->db->get()->result();
    
        // Loop through each token and check its validity
        foreach ($tokens as $token) {
            // Check token validity
            $isValid = checkTokenValidity($token->device_token);
    
            if (!$isValid) {
                // Token is invalid (app uninstalled), mark it as deleted in the database
                $this->db->set(array('is_uninstalled'=>"Yes","device_token"=>NULL,"device_id"=>NULL,"user_token"=>NULL));
                $this->db->where('user_id', $token->user_id); // Update only the specific row
                $this->db->update('user_devices');
            }
        }
    }
    
    public function sample_get()
	{
	    echo json_encode(array('key'=>'value'));
	}
	

}