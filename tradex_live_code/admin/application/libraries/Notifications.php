<?php
if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Notifications{

	function __constructor()
	{

	}

	function sendFCM($API_ACCESS_KEY, $message, $id) {
             //print_r($message);die;
            $url = 'https://fcm.googleapis.com/fcm/send';
            $notification = array('title' => $message['title'], 'body' => $message['description'], 'sound' => 'default', 'badge' => '1');
            $loc = array('location'=>$message['direction']);
            $arrayToSend = array('to' => $id, 'notification' => $notification,'data'=>$loc,'priority'=>'high');
            $fields = json_encode($arrayToSend);
            //print_r($fields);die;
//            $fields = array (
//                    'registration_ids' => array (
//                            $id
//                    ),
//                    'data' => array (
//                            "message" => $message,
//                            'message_info' => $message_info,
//                    ),                
//                    'priority' => 'high',
//                    'notification' => array(
//                                'title' => $message['title'],
//                                'body' => $message['body'],                            
//                    ),
//            );
//            $fields = json_encode ( $fields );
            
            $headers = array (
                    'Authorization: key=' . $API_ACCESS_KEY,
                    'Content-Type: application/json'
            );
            
            $ch = curl_init ();
            curl_setopt ( $ch, CURLOPT_URL, $url );
            curl_setopt ( $ch, CURLOPT_POST, true );
            curl_setopt ( $ch, CURLOPT_HTTPHEADER, $headers );
            curl_setopt ( $ch, CURLOPT_RETURNTRANSFER, true );
            curl_setopt ( $ch, CURLOPT_POSTFIELDS, $fields );
            $result = curl_exec ( $ch );
            //print_r($result);die;
            curl_close ( $ch );
            return $result;
        }
        
        function sendAndroidNotification($tokens, $message) 
        {
            $url = 'https://fcm.googleapis.com/fcm/send';
            $fields = array(
                'registration_ids' => array($tokens),
                'data' => $message
            ); 
            $FIELDS=json_encode($fields);
            //echo "<pre>";print_r($fields);exit;
            //  flRduXT8QxG3vFIeHhXjWP:APA91bGLEm9S9rtsnMvOi4m5H6ilv2sLgaszH_QD9iIxij4wK97falVzlbFC422qeTKQ0zTGtKPdikQK5fxoVGHXSg7SJw2IESaVu0yLb_uLHeAmuVOnwXZar7GkTfvnfEy3SZ9r2XHk
            $headers = array(
                'Authorization:key =AAAA9u3zgE0:APA91bFIJiUxLkx0pQvRgaBwDx8JqeoTVvudeBN2kbiAfqicESdXGjrEyUrHDv6g5kEuM5T7HYuXjnuXY5kexHsr1-BBZmuEHsNbPJHj6CtPaBUCrIuiJcZO2KBoHe6VjlwEPsNavvXn',
                'Content-Type: application/json'
            );
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $FIELDS);
            $result = curl_exec($ch);
            if ($result === FALSE) {
                die('Curl failed: ' . curl_error($ch));
            }
            curl_close($ch);
            //print_r($result);exit;
            return $result;
        }

}
?>