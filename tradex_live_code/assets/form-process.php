<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") 
{
    $to = "versatilemobitech@gmail.com";
    $subject = "Request From Tradex market"; 
    
    $name = str_replace(array("\r","\n"),array(" "," ") , strip_tags(trim($_POST["name"])));
    $phone = filter_var(trim($_POST["phone"]), FILTER_SANITIZE_EMAIL);
    $email = trim($_POST["email"]);
    $message = trim($_POST["message"]);
    $main_sub = trim($_POST["subject"]);
    $msg = "<html>
    <head>
    <title>Email</title>
    </head>
    <body>
    <h4>You have a request from a User</h4>
    
    <p><b>Name</b> : $name</p>
    <p><b>Phone</b> : $phone </p>
    <p><b>Email</b> : $email </p>
    <p><b>Message</b> : $message</p>
    <p><b>Subject</b> : $subject</p>
    
    </body>
    </html>";
    
    // Always set content-type when sending HTML email
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    
    // More headers
    $headers .= 'From:support@tradex.market' . "\r\n";
    // $headers .= 'From:periketichandu97@gmail.com' . "\r\n";
    //$headers .= 'Cc: myboss@example.com' . "\r\n";
    
    $result = mail($to,$subject,$msg,$headers);
   if( $result == true ){  
      header("Location:https://tradex.market/test_website");//echo "Message Sent!";
   }else{  
      echo "Sorry, unable to send mail...";  
   }  
}

?>