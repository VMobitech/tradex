<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require './PHPMailer-master/src/Exception.php';
require './PHPMailer-master/src/PHPMailer.php';
require './PHPMailer-master/src/SMTP.php';

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Basic sanitization
    $name = isset($_POST["name"]) ? trim($_POST["name"]) : '';
    $email = isset($_POST["email"]) ? trim($_POST["email"]) : '';
    $mobile_code = isset($_POST["mobile_code"]) ? trim($_POST["mobile_code"]) : '';
    $subject = isset($_POST["subject"]) ? trim($_POST["subject"]) : '';
    $message = isset($_POST["message"]) ? trim($_POST["message"]) : '';

    // Validation
    if ($name == '' || $email == '' || $mobile_code == '' || $subject == '' || $message == '') {
        echo json_encode(['status' => false, 'message' => 'All fields are required.']);
        exit;
    }

    // --- Name Validation ---
    if (
        empty($name) ||
        strlen($name) < 2 ||
        strlen($name) > 50 ||
        !preg_match("/^[A-Za-z\s'.-]+$/u", $name) || // allows normal names like Santosh Y
        preg_match('/\b(test|demo|abc|xyz|admin|fake|spam|null)\b/i', $name)
    ) {
        echo json_encode(['status' => false, 'message' => 'Please enter a valid name.']);
        exit;
    }
    
    // --- Email Validation ---
    if (
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        preg_match('/\b(test|demo|abc|xyz|spam|fake|null)\b/i', $email)
    ) {
        echo json_encode(['status' => false, 'message' => 'Please enter a valid email.']);
        exit;
    }
    
    // --- Phone Validation ---
    // allow Indian (+91xxxxxxxxxx) and other +91 / +917 formats
    if (
        !preg_match("/^(?:\+91|91)?[6-9][0-9]{9}$/", $mobile_code) || preg_match('/^(?:1111111111|2222222222|3333333333|4444444444|5555555555|6666666666|7777777777|8888888888|9999999999|1234567890|0123456789|9876543210)$/', $mobile_code) ||
        preg_match('/(01234|12345|23456|34567|45678|56789|67890|98765|87654|76543|65432|54321|43210)/', $mobile_code)
    ) {
        echo json_encode(['status' => false, 'message' => 'Please enter a valid phone number.']);
        exit;
    }
    
    // --- Subject Validation ---
    if (
        empty($subject) ||
        strlen($subject) < 3 ||
        strlen($subject) > 120 ||
        preg_match('/<[^>]*>/', $subject) ||
        preg_match('/(http|www\.|href|url)/i', $subject) ||
        preg_match('/(test|spam|fake|hack|demo|null|xxx|casino|loan|bet|offer)/i', $subject)
    ) {
        echo json_encode(['status' => false, 'message' => 'Please enter a valid subject.']);
        exit;
    }
    
    // --- Message Validation ---
    if (
        empty($message) ||
        strlen($message) < 5 ||
        strlen($message) > 1000 ||
        preg_match('/<[^>]*>/', $message) ||
        preg_match('/(http|www\.|href|url|script|iframe)/i', $message) ||
        preg_match('/(spam|fake|hack|virus|loan|casino|xxx|porn|sex|bet|win|offer|click|money)/i', $message)
    ) {
        echo json_encode(['status' => false, 'message' => 'Please enter a valid message.']);
        exit;
    }



    // Email configuration
    $mail = new PHPMailer(true);
    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com'; // Your SMTP host
        $mail->SMTPAuth   = true;
        $mail->Username   = 'support@tradex.market'; // SMTP username
        $mail->Password   = 'gvee flzt uoya huls'; // SMTP password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Sender and recipient
        $mail->setFrom('support@tradex.market', 'Tradex Contact Form');
        $mail->addAddress('support@tradex.market', 'Tradex Market');

        // Email content
        $mail->isHTML(true);
        $mail->Subject = "New Contact From : " . htmlspecialchars($name);
        $mail->Body    = '



    <div class="" style="background-color:#ebebeb; font-family:\'Helvetica Neue\', Helvetica, Arial, sans-serif; -webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; height:100% !important; margin:0; padding:0; width:100% !important" leftmargin="0" marginwidth="0" topmargin="0" marginheight="0" offset="0" bgcolor="#ebebeb" height="100%" width="100%">
    <table align="center" bgcolor="#ebebeb" border="0" cellpadding="0" cellspacing="0" height="100%" width="100%" id="backgroundTable" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; border-collapse:collapse !important; background-color:#ebebeb; font-family:\'Helvetica Neue\', Helvetica, Arial, sans-serif; height:100% !important; margin:0; padding:0; width:100% !important;">
            <tbody style="width:100% !important;"><tr>
                <td align="center" valign="top" id="bodyCell" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; height:100% !important; margin:0; padding:0; width:100% !important;" height="100%" width="100%"> 
                  
                    <table border="0" cellpadding="0" cellspacing="0" id="templateTable" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; border-collapse:collapse !important; width:100% !important; background-color:#ffffff; -webkit-font-smoothing:antialiased" bgcolor="#ffffff">
                        <tbody style="width:100% !imortant;"><tr>
                            <td align="center" valign="top" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; width:100% !important">
                             
                                <div class="header-container-wrapper">
</div><table border="0" cellpadding="0" cellspacing="0" width="100%" id="headerTable" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; background-color:#ebebeb; color:#e34131; font-family:\'Helvetica Neue\', Helvetica, Arial, sans-serif; font-size:10px; line-height:120%; text-align:right; border-collapse:separate !important; width:100% !important;padding-right:30px" bgcolor="#ebebeb" align="right">
                                    <tbody style="width:100% !important;"><tr>
<td align="left" valign="top" class="bodyContent" width="100%" colspan="12" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; color:#000000; font-family:\'Helvetica Neue\', Helvetica, Arial, sans-serif; font-size:16px; line-height:150%; text-align:left">
<table cellpadding="0" cellspacing="0" border="0" width="100%" class="templateColumnWrapper" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; width:100% !important; mso-table-lspace:0pt; mso-table-rspace:0pt; border-collapse:collapse !important">
            <tbody><tr>
<td valign="top" colspan="12" width="100.0%" class=" column" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; width:100.0%; text-align:left; font-family:\'Helvetica Neue\', Helvetica, Arial, sans-serif; padding:0px !important; font-size:16px; line-height:1.5em; color:#000000";border: 1px solid; align="left">

</div>
   </td>
           </tr>
    </tbody></table>
   </td>
</tr>

                                </tbody></table>
                               
                            </td>
                        </tr>
                        
                        <tr>
                            <td align="center" valign="top" id="contentCell" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; background-color:#ebebeb" bgcolor="#ebebeb">
                              
                                <table border="0" cellpadding="0" cellspacing="0" width="100%" id="contentTableOuter" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; border-collapse:separate !important; background-color:#ffffff; width:100% !important;" bgcolor="#ffffff">
                                    <tbody><tr>
                                        <td align="center" valign="top" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt">
                                            <div class="body-container-wrapper">
</div><table border="0" cellpadding="0" cellspacing="0" id="contentTableInner" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; border-collapse:collapse !important; width:600px" width="600">
                                                <tbody><tr>
<td align="left" valign="top" class="bodyContent" width="100%" colspan="12" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; color:#000000; font-family:\'Helvetica Neue\', Helvetica, Arial, sans-serif; font-size:16px; line-height:150%; text-align:left">
<table cellpadding="0" cellspacing="0" border="0" width="100%" class="templateColumnWrapper" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; border-collapse:collapse !important; width:100% !important;">
            <tbody><tr>
<td valign="top" colspan="12" width="100.0%" class=" column" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; width:100.0%; text-align:left; padding:0px; font-family:\'Helvetica Neue\', Helvetica, Arial, sans-serif; font-size:16px; line-height:1.5em; color:#000000" align="left">

<div class="widget-span widget-type-custom_widget " style="" data-widget-type="custom_widget">
<div class="layout-widget-wrapper">
<div id="hs_cos_wrapper_module_150964864725218" class="hs_cos_wrapper hs_cos_wrapper_widget hs_cos_wrapper_type_custom_widget" style="color: inherit; font-size: inherit; line-height: inherit;" data-hs-cos-general-type="widget" data-hs-cos-type="custom_widget"><table style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; border-collapse:collapse !important; background-color:#b42625; width:100%" bgcolor="#b42625">
    <tbody style="width: 100% !important;"><tr class="cpi-template-header" style="min-height: 70px;">
         <td class="cpi-template-logo" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; width:70px; height:70px; min-height:70px; padding:10px 0 10px 15px; " width="70" height="70"><div id="hs_cos_wrapper_module_150964864725218_logo_image" class="hs_cos_wrapper hs_cos_wrapper_widget hs_cos_wrapper_type_logo" style="color: inherit; font-size: inherit; line-height: inherit;" data-hs-cos-general-type="widget" data-hs-cos-type="logo"><a href="http://www.cpisecurity.com/?utm_source=hs_email&amp;utm_medium=email&amp;_hsenc=p2ANqtz---jjhvdVMBSeVN_OE_6qybBesNHDJQiWlJY41EAmVv_68P3eiiRAHI6dCngdsBGXfUwD3ZRNTPr051x3BfEnzYk0BI1w" id="hs-link-module_150964864725218_logo_image" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; border-width:0px; border:0px" data-hs-link-id="0" target="_blank"><img src="https://tradex.market/assets/img/NewLogo.png" class="hs-image-widget " style="vertical-align:bottom; -ms-interpolation-mode:bicubic; max-height:70px; border-width:0px; border:0px; width:100px; max-width:100px" width="70" alt="Tradex" title="Tradex"></a></div></td>
        <td class="cpi-template-title" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; padding:10px 20px 10px 0; color:#fff; text-align:right" align="right">
            <div id="hs_cos_wrapper_module_150964864725218_simple_text_field" class="hs_cos_wrapper hs_cos_wrapper_widget hs_cos_wrapper_type_text" style="color: inherit; font-size: inherit; line-height: inherit;font-weight: 600;" data-hs-cos-general-type="widget" data-hs-cos-type="text">'.$date.'</div></td>
    </tr>
</tbody></table></div>
</div>
</div>
   </td>
           </tr>
    </tbody></table>
   </td>
</tr>
<tr>
    
<td align="left" valign="top" class="bodyContent" width="100%" colspan="12" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; color:#000000; font-family:\'Helvetica Neue\', Helvetica, Arial, sans-serif; font-size:16px; line-height:150%; text-align:left">
<table cellpadding="0" cellspacing="0" border="0" width="100%" class="templateColumnWrapper" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; border-collapse:collapse !important">
            <tbody><tr>
<td valign="top" colspan="12" width="100.0%" class=" column" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; width:100.0%; text-align:left; padding:0px; font-family:\'Helvetica Neue\', Helvetica, Arial, sans-serif; font-size:16px; line-height:1.5em; color:#000000" align="left">

<table cellpadding="0" cellspacing="0" border="0" width="100%" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; border-collapse:collapse !important">
    <tbody><tr>
<td align="left" valign="top" class="bodyContent" width="100%" colspan="12" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; color:#000000; font-family:\'Helvetica Neue\', Helvetica, Arial, sans-serif; font-size:16px; line-height:150%; text-align:left">
<table cellpadding="0" cellspacing="0" border="0" width="100%" class="templateColumnWrapper" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; border-collapse:collapse !important">
                <tbody><tr>
<td valign="top" colspan="12" width="100.0%" class=" column" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; width:100.0%; text-align:left; padding:20px; font-family:\'Helvetica Neue\', Helvetica, Arial, sans-serif; font-size:16px; line-height:1.5em; color:#000000" align="left">

<div class="widget-span widget-type-raw_jinja " style="" data-widget-type="raw_jinja">
<div id="hs_cos_wrapper_right_column" class="hs_cos_wrapper hs_cos_wrapper_widget hs_cos_wrapper_type_rich_text" style="color: inherit; font-size: inherit; line-height: inherit;" data-hs-cos-general-type="widget" data-hs-cos-type="rich_text"><div class="cpi-content-inner">
    <h3 style="display:block; font-weight:bold; margin-top:10; margin-right:0; margin-bottom:10px; margin-left:0; font-size:16px;text-align: center;">A Customer has just reached out! Check out the enquiry details here</h3>
<table class="gmail-table"  width="100%">
 
  <tbody>
    <tr>
       <th style="width: 100px;border-bottom: 1px solid #10000036;">Name :</th>
      <td style="border-bottom: 1px solid #10000036;">'.$name.'</td>
      
    </tr>
    <tr>
     <th style="width: 100px;border-bottom: 1px solid #10000036;">Email :</th>
      <td style="border-bottom: 1px solid #10000036;">'.$email.'</td>
      
    </tr>
    <tr>
      <th style="width: 100px;border-bottom: 1px solid #10000036;">Phone :</th>
      <td style="border-bottom: 1px solid #10000036;">'.$mobile_code.'</td>
     
    </tr>
    
    <tr>
      <th style="width: 100px;border-bottom: 1px solid #10000036;">Subject :</th>
      <td style="border-bottom: 1px solid #10000036;">'.$subject.'</td>
     
    </tr>
    
     <tr>
     <th style="width: 100px;border-bottom: 1px solid #10000036;">Message :</th>
      <td style="border-bottom: 1px solid #10000036;">'.$message.'</td>
     
    </tr>
  </tbody>
</table>

<table style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; border-collapse:collapse !important">
<tbody><tr>
<td style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; width:12px; height:25px" width="12" height="25">&nbsp;</td>
<td style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; width:12px; height:25px" width="12" height="25">&nbsp;</td>
</tr>
</tbody></table>
</div></div></div>

       </td>
               </tr>
        </tbody></table>
       </td>
   </tr>
</tbody></table>
</td>
           </tr>
    </tbody></table>
   </td>
</tr>
<tr>
<td align="left" valign="top" class="bodyContent" width="100%" colspan="12" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; color:#000000; font-family:\'Helvetica Neue\', Helvetica, Arial, sans-serif; font-size:16px; line-height:150%; text-align:left">
<table cellpadding="0" cellspacing="0" border="0" width="100%" class="templateColumnWrapper" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; border-collapse:collapse !important">
            <tbody><tr>
<td valign="top" colspan="6" width="50.0%" class=" column" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; width:50.0%; text-align:left; padding:0; font-family:\'Helvetica Neue\', Helvetica, Arial, sans-serif; font-size:16px; line-height:1.5em; color:#000000" align="left">

<div class="widget-span widget-type-raw_jinja " style="" data-widget-type="raw_jinja">
<table style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; border-collapse:collapse !important; width:100% !important; background-color:#b42625" class="setFullWidth" cellpadding="0" cellspacing="0" width="300" bgcolor="#b42625">
    <tbody><tr class="cpi-template-footer" style="background-color: #b42625;width: 100% !important;">
        <td class="cpi-template-footer-callout-right" style="-webkit-text-size-adjust:100%; -ms-text-size-adjust:100%; mso-table-lspace:0pt; mso-table-rspace:0pt; padding:10px 0">
            <div id="hs_cos_wrapper_left_column_phone" class="hs_cos_wrapper hs_cos_wrapper_widget hs_cos_wrapper_type_rich_text" style="color: inherit; font-size: inherit; line-height: inherit;" data-hs-cos-general-type="widget" data-hs-cos-type="rich_text"><div style="text-align: center;"><span style="color: #ffffff;"><strong>Copyright © 2021-2025 <a href="https://tradex.market/" style="color:#fff">TradeX </a></strong></span></div></div>
            </td>
    </tr>
</tbody></table></div>

   </td>

           </tr>
    </tbody></table>
   </td>
</tr>





                                            </tbody></table>
                                        </td>
                                    </tr>
                                </tbody></table>
                                
                            </td>
                        </tr>
                      
                    </tbody></table>
                   
                </td>
            </tr>
        </tbody></table>';

        $mail->AltBody = "Name: $name\nEmail: $email\nPhone: $mobile_code\nSubject: $subject\nMessage:\n$message";

        if ($mail->send()) {
            echo json_encode(['status' => true, 'message' => 'Message sent successfully!']);
        } else {
            echo json_encode(['status' => false, 'message' => 'Failed to send message.']);
        }

    } catch (Exception $e) {
        echo json_encode(['status' => false, 'message' => 'Mailer Error: ' . $mail->ErrorInfo]);
    }

} else {
    echo json_encode(['status' => false, 'message' => 'Invalid request method.']);
}
?>
