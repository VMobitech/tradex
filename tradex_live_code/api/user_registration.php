<?php 
	header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE");
    header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
	
	require_once("class/dbConnection.php");
	require_once("class/functions.php");
	
	$postdata = file_get_contents("php://input");
	$request = json_decode($postdata);
	
	
	$firstName = $request->first_name;
	$lastName = $request->last_name;
	$mobile = $request->mobile;
	$email = $request->email;
	$password = md5($request->password);
	
	
	
	
	$upload_path = '../uploads/users';
    if($user_image && !empty($user_image))
    {  
        $image_parts = explode(";base64,", $user_image);
        $image_type_aux = explode("image/", $image_parts[0]);
        $image_type = $image_type_aux[1];
        $image_base64 = base64_decode($image_parts[1]);
        $fileName_image = uniqid() . '.png';
        $file = $upload_path . $fileName_image;
        $success = file_put_contents($file, $image_base64);
    }
    else
    {
        $fileName_image = "";
    }
	
	
	
	$dbObject = new dbConnection();
	
	$con = $dbObject->getConnection();
	
	if($con)
	{
		$funcObject = new functions();
		
		$emailExistence = $funcObject->checkUser($email,$con);
		if($emailExistence)
		{
			$result = array("status"=>'400',"message"=>"Email Already Exists");
        	echo  json_encode($result);
		}
		else
		{
			if($email == "")
			{
				$result = array("status"=>'400',"message"=>"Email Cannot be Empty");
				echo  json_encode($result);
			}
			else if($firstName == "")
			{
				$result = array("status"=>'400',"message"=>"First Name Cannot be Empty");
				echo  json_encode($result);
			}
			else if($lastName == "")
			{
				$result = array("status"=>'400',"message"=>"Last Name Cannot be Empty");
				echo  json_encode($result);
			}
			else if($mobile == "")
			{
				$result = array("status"=>'400',"message"=>"Mobile Cannot be Empty");
				echo  json_encode($result);
			}
			else if($password == "")
			{
				$result = array("status"=>'400',"message"=>"Last Name Cannot be Empty");
				echo  json_encode($result);
			}
			else if($email == "" && $password == "" && $firstName == "" && $lastName = "" && $mobile == "")
			{
				$result = array("status"=>'400',"message"=>"All Fields  are Empty");
				echo  json_encode($result);
			}
			else
			{
				$insertResult = $funcObject->insertUser($firstName,$lastName,$mobile,$email,$password,$fileName_image,$con);
				if($insertResult)
				{
					$userId = mysqli_insert_id($con);
				
					$to = $email; 
					$from = 'no-reply@tradex.market'; 
					$fromName = 'TradeX'; 
					$hash = base64_encode($userId);
					$subject = "TradeX User Registration Activation Email"; 
					 
					$htmlContent = ' 
						<html lang="en">

						<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8">
						  
						  <title>TradeEx</title>
						
						
						  <meta name="viewport" content="width=device-width, initial-scale=1">
						  <link rel="shortcut icon" type="image/ico" href="https://tradex.market/favicon.ico" />
						  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
						
						</head>
						
						<body>
						
						<div class="container">
							<div class="row">
								<div class="col-md-12 text-center">
										<img src="https://tradex.market/assets/images/Logo.png" height = "30px" class="img-fluid">
								</div>
								<div class="col-md-12">
								<h1>Hi '.$firstName.',</h1>
								
								<p>Welcome to TradeEx, please click on the link below to complete your registration.</p>
								<p><a href = "https://tradex.market/api/activate.php?hash='.$hash.'">Activate Now</a></p>
								
								</div>
							</div>
						</div>
						
						
						
						
						</body>
						<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
						<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
						<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
						<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
						<!-- <script src="https://tradex.market/assets/js/bootstrap.js"></script> -->
						
						</html>'; 
					 
					// Set content-type header for sending HTML email 
					$headers = "MIME-Version: 1.0" . "\r\n"; 
					$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n"; 
					 
					// Additional headers 
					$headers .= 'From: '.$fromName.'<'.$from.'>' . "\r\n"; 
					
					
		
					if(mail($to, $subject, $htmlContent, $headers))
					{
						$result = array("status"=>'200',"message"=>"Account Created Successfully! Activation mail is sent to your email. Click the activation link to activate you account.");
						echo  json_encode($result);
					}
					else
					{
						$result = array("status"=>'400',"message"=>"Registration Successfull,Activation Mail Failed!");
						echo  json_encode($result);
					} 
					
					
				}
				else
				{
					$result = array("status"=>'400',"message"=>"Something Went Wrong!");
					echo  json_encode($result);
				}
			}
			
			
			
			
		}
		
	}
	else
	{
		echo mysqli_errno()."<br/>".mysqli_error();
	}
	

?>