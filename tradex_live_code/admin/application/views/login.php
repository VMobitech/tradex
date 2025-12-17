<!DOCTYPE html>
<html dir="ltr">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Tell the browser to be responsive to screen width -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <!-- Favicon icon -->

    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo assets_url(); ?>assets/images/logos/Tradex_Favi-icon.png">
    <title>Admin - TradeX</title>
	<link rel="canonical" href="https://www.wrappixel.com/templates/ampleadmin/" />
    <!-- Custom CSS -->
    <link href="<?php echo assets_url(); ?>dist/css/style.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
<![endif]-->
</head>

<body>
    <div class="main-wrapper">
        <!-- ============================================================== -->
        <!-- Preloader - style you can find in spinners.css -->
        <!-- ============================================================== -->
        <div class="preloader">
            <div class="lds-ripple">
                <div class="lds-pos"></div>
                <div class="lds-pos"></div>
            </div>
        </div>
        <!-- ============================================================== -->
        <!-- Preloader - style you can find in spinners.css -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Login box.scss -->
        <!-- ============================================================== -->
        <div class="auth-wrapper d-flex no-block justify-content-center align-items-center" style="background:url(<?php echo assets_url(); ?>assets/images/big/admin_bg.jpeg) no-repeat center center;">
            <div class="auth-box">
                <div id="loginform">
                    <div class="logo">
                        <span class="db"><img src="<?php echo assets_url(); ?>assets/images/logos/geneni_logo.png" alt="logo" style="width:130px;"/></span>
                        <h5 class="font-medium mb-3" style="padding-top:10px;">Sign In to Admin</h5>
                    </div>
                    <!-- Form -->
                    <div class="row">
                        <div class="col-12">
                                   
                            <form class="form-horizontal mt-3" id="loginform" action="<?php echo SITE_URL; ?>login" method="post">
							<?php echo $this->session->flashdata('response');?>
							
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend" style='height:44px !important'>
                                        <span class="input-group-text" id="basic-addon1"><i class="ti-email"></i></span>
                                    </div>
                                    
                                    <div class="form-group">
                                    <input type="text" class="form-control form-control-lg" placeholder="Email" name="email" id="email" value="<?php if(isset($_COOKIE["email"])) { echo $_COOKIE['email'];}?>" onKeyPress="" onkeyup="ValidateEmail();" >
                                       </div><div class="input-group-prepend" style='height:44px !important'>
                                        <span class="input-group-text" id="basic-addon1"><i class="ti-email"></i></span>
                                    </div> <span id="lblError2" class="text-danger"></span>
            						
                            				 
                                </div>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend" style='height:44px !important'>
                                        <span class="input-group-text" id="basic-addon2"><i class="ti-pencil"></i></span>
                                    </div>
                                     <div class="form-group" >
                                        <div class="input-group" id="show_hide_password" >
                                            <input type="password" class="form-control form-control-lg" placeholder="Password" name="password" id="password" value="<?php if(isset($_COOKIE["password"])) { echo $_COOKIE['password'];}?>" onKeyPress="" onkeyup="ValidatePassword();">
                                             <a href="javascript:;" class=" bg-transparent">
                                                  <div class="input-group-prepend" style='height:44px !important'>
                                        <div class="input-group-text" id=""><i class="fa-solid fa-eye-slash" style='position:inherit ; right:10px; top:15px'></i></a></div>
                                    </div>
                                                 
                                                 
                                        </div>
                                   
                                        </div>	 <span id="lblError3" class="text-danger"></span>
            							    
                                </div>
                                <div class="form-group text-center">
                                    <div class="col-xs-12 pb-3">
                                        <button class="btn btn-block btn-lg btn-info" type="submit">Log In</button>
                                    </div>
                                </div>
                               
				                <div class="container">
                                  <a href="#" data-target="#pwdModal" data-toggle="modal">Forgot my password</a>
                                </div>
                                
                            </form>
                            
                            
                             <div id="pwdModal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
                                  <div class="modal-dialog">
                                  <div class="modal-content">
                                      <div class="modal-header">
                                          
                                          <h1 class="text-center">Admin | Forgot Password</h1>
                                      </div>
                                      
                                       <form class="form-horizontal mt-3" id="loginform" action="<?php echo SITE_URL; ?>forgot_password" method="post">
                                      <div class="modal-body">
                                          <div class="col-md-12">
                                                <div class="panel panel-default">
                                                    <div class="panel-body">
                                                        <div class="text-center">
                                                          
                                                          <p>If you have forgotten your password you can reset it here.</p>
                                                            <div class="panel-body">
                                                                <fieldset>
                                                                    <div class="form-group">
                                                                        <input class="form-control input-lg" placeholder="E-mail Address" name="email" id="femail" type="email" onKeyPress="" onkeyup="ValidateFEmail();" required>
                                                                        	 <span id="lblError1" class="text-danger"></span>
                                                							     
                                                                    </div>
                                                                    <input class="btn btn-lg btn-primary btn-block" value="Send My Password" type="submit">
                                                                </fieldset>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                      </div>
                                        </form>
                                      
                                      <style>.modal-footer {   border-top: 0px; }</style>
                                      <div class="modal-footer">
                                          <div class="col-md-12">
                                          <button class="btn" data-dismiss="modal" aria-hidden="true">Cancel</button>
                                		  </div>	
                                      </div>
                                  </div>
                                  </div>
                                </div>
                            
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- ============================================================== -->
        <!-- Login box.scss -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Page wrapper scss in scafholding.scss -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Page wrapper scss in scafholding.scss -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Right Sidebar -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Right Sidebar -->
        <!-- ============================================================== -->
    </div>
    <!-- ============================================================== -->
    <!-- All Required js -->
    <!-- ============================================================== -->
    
    
    <script src="<?php echo assets_url(); ?>assets/libs/jquery/dist/jquery.min.js"></script>
    <!-- Bootstrap tether Core JavaScript -->
    <script src="<?php echo assets_url(); ?>assets/libs/popper.js/dist/umd/popper.min.js"></script>
    <script src="<?php echo assets_url(); ?>assets/libs/bootstrap/dist/js/bootstrap.min.js"></script>
    <!-- ============================================================== -->
    <!-- This page plugin js -->
    <!-- ============================================================== -->
    <script>
    $('[data-toggle="tooltip"]').tooltip();
    $(".preloader").fadeOut();
    // ============================================================== 
    // Login and Recover Password 
    // ============================================================== 
    $('#to-recover').on("click", function() {
        $("#loginform").slideUp();
        $("#recoverform").fadeIn();
    });
    </script>
    <script>
    $(document).ready(function () {
			$("#show_hide_password a").on('click', function (event) {
				event.preventDefault();
				
				if ($('#show_hide_password input').attr("type") == "text") 
				{
					$('#show_hide_password input').attr('type', 'password');
						$('#show_hide_password i').removeClass("fa-solid fa-eye");
					$('#show_hide_password i').addClass("fa-solid fa-eye-slash"); //<i class="fa-solid fa-eye-slash"></i>
				
				} 
				else if ($('#show_hide_password input').attr("type") == "password") 
				{
					$('#show_hide_password input').attr('type', 'text');
					$('#show_hide_password i').removeClass("fa-solid fa-eye-slash");
					$('#show_hide_password i').addClass("fa-solid fa-eye");
				}
			});
    });
    </script>
    
    	   
</body>

</html>