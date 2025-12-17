<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class SubscribedUsers extends CI_Controller {

	public  function __construct() 
	{
        parent::__construct();
        $this->load->model('SubscribedUsers_model');
	}
	
	public function get_subscribed_users_details()
	{
	    $data['parent_page'] = 'Subscription Settings';
		$data['cur_page'] = 'subscription';
		$data['page_title'] = "TradeX Admin | Subscribed Users"; 
		$data['subscribed_users'] = $this->SubscribedUsers_model->get_subscribed_users();
        //print_r($data['subscribed_users']);die;
	    $this->load->view('subscribed_users',$data);
	}
	
	
	
}
?>