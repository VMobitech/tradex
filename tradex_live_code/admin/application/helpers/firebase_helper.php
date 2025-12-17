<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;

if (!function_exists('sendFirebaseNotification')) {
    function sendFirebaseNotification($deviceToken, $title, $body, $data = [])
    {
        // Define the path to your service account file
        $serviceAccountFile = APPPATH . 'firebase.json';

        try {
            // Initialize the Firebase factory
            $factory = (new Factory)->withServiceAccount($serviceAccountFile);

            // Get the Messaging instance
            $messaging = $factory->createMessaging();

            // Create a message
            $message = CloudMessage::withTarget('token', $deviceToken)
                ->withNotification(Notification::create($title, $body))
                ->withData($data); // Optional data payload

            // Send the message
            $messaging->send($message);

            return "Notification sent successfully!";
        } catch (\Kreait\Firebase\Exception\MessagingException $e) {
            return "Failed to send notification: " . $e->getMessage();
        } catch (\Kreait\Firebase\Exception\FirebaseException $e) {
            return "Firebase exception: " . $e->getMessage();
        } catch (Exception $e) {
            return "General exception: " . $e->getMessage();
        }
    }
}

if (!function_exists('checkTokenValidity')) {
    /**
     * Check if the FCM token is valid by sending a silent notification.
     * This helps in detecting uninstalled apps.
     * 
     * @param string $deviceToken FCM token of the device
     * @return bool True if valid, false if invalid or uninstalled
     */
    function checkTokenValidity($deviceToken)
    {
        // Define the path to your service account file
        $serviceAccountFile = APPPATH . 'firebase.json';

        try {
            // Initialize the Firebase factory
            $factory = (new Factory)->withServiceAccount($serviceAccountFile);

            // Get the Messaging instance
            $messaging = $factory->createMessaging();

            // Create a silent message (no visible notification)
            $message = CloudMessage::withTarget('token', $deviceToken)
                ->withData(['check' => 'validity']); // Sending custom data

            // Send the message
            $messaging->send($message);

            // If message is sent successfully, token is valid
            return true;
        } catch (\Kreait\Firebase\Exception\MessagingException $e) {
            // If the token is invalid (app uninstalled), Firebase will throw 'NotRegistered' error
            if (strpos($e->getMessage(), 'NotRegistered') !== false) {
                return false; // Token is invalid (app uninstalled)
            }
            // Other errors (e.g., network issues) should be handled here
            log_message('error', 'FCM token check failed: ' . $e->getMessage());
            return false;
        } catch (\Kreait\Firebase\Exception\FirebaseException $e) {
            log_message('error', 'Firebase exception during token check: ' . $e->getMessage());
            return false;
        } catch (Exception $e) {
            log_message('error', 'General exception during token check: ' . $e->getMessage());
            return false;
        }
    }
}

