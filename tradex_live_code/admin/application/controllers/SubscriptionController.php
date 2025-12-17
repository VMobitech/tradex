<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class SubscriptionController extends CI_Controller {

	public  function __construct() 
	{
        parent::__construct();
	}
	
	public function get_subscription_details()
	{
	    $data['parent_page'] = 'Subscription Settings';
		$data['cur_page'] = 'subscription';
		$data['page_title'] = "TradeX Admin | Subscription Settings";
	    $data['record'] = $this->db->get('subscriptions')->result();
	    $this->load->view('subscriptions',$data);
	}
	
	public function get_plan_by_id()
	{
	    $plan_id = $this->input->post('id');
	    $plan_data = $this->db->get_where('subscriptions', array('id'=>$plan_id))->result();
	    echo json_encode($plan_data);
	}
	
	public function update_plan()
	{
	   $plan_amount = $this->input->post('plan_amount');
	   $title = $this->input->post('title');
	   $id = $this->input->post('id');
	   
	   $data = array(
        'amount' => $plan_amount,
        'title' => $title
       );
       
        $this->db->where('id',  $id);
        $res = $this->db->update('subscriptions', $data);
        
        echo json_encode(array('status'=>200, 'message'=>'Plan updated successfully'));
	}
	
	public function activate_subscription($id)
	{
	    $data = array(
        'status' =>1,
       );
       $this->db->where('id',$id);
       $this->db->update('subscriptions', $data);
       // print_r($this->db->last_query());die;
       if($this->db->trans_status()===FALSE)
        {
            $this->session->set_flashdata('response','<div class="alert alert-danger alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true"></button>
                <strong>Error!</strong> Something went wrong. Please check. </div>');
        }
        else
        {
            $this->db->trans_commit();
            $this->session->set_flashdata('response','<div class="alert alert-success alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true"></button>
                <strong>Success!</strong> Subscription updated successfully! </div>');
        }
		redirect(SITE_URL.'subscription');
	}
	
	public function deactive_subscription($id)
	{
	     $data = array(
        'status' =>2,
       );
       $this->db->where('id',$id);
       $this->db->update('subscriptions', $data);
        //print_r($this->db->last_query());die;
       if($this->db->trans_status()===FALSE)
        {
            $this->session->set_flashdata('response','<div class="alert alert-danger alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true"></button>
                <strong>Error!</strong> Something went wrong. Please check. </div>');
        }
        else
        {
            $this->db->trans_commit();
            $this->session->set_flashdata('response','<div class="alert alert-success alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true"></button>
                <strong>Success!</strong> Subscription updated successfully! </div>');
        }
		redirect(SITE_URL.'subscription');
	}
	
}
?>