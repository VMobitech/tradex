<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class SubscribedUsers_model extends CI_Model {
    
    public function __construct() 
    {
        
        parent::__construct();
        $this->db->query('SET SESSION sql_mode =
                  REPLACE(REPLACE(REPLACE(
                  @@sql_mode,
                  "ONLY_FULL_GROUP_BY,", ""),
                  ",ONLY_FULL_GROUP_BY", ""),
                  "ONLY_FULL_GROUP_BY", "")');
                  
        error_reporting(0);
    }
    
    
    public function get_subscribed_users()
    {
        /*$this->db->select('payment_txn_status.*,user.mobile,user.first_name,user.last_name,subscriptions.*');
        $this->db->from('payment_txn_status');
        $this->db->join('user', 'user.user_id=payment_txn_status.customer_id');
        $this->db->join('subscriptions', 'subscriptions.id=payment_txn_status.plan_id');
        $this->db->order_by("payment_txn_status.id", "desc");
        $this->db->distinct();*/
        $this->db->select('u.*,subscriptions.*,payment_txn_status.transaction_id,payment_txn_status.txn_status,payment_txn_status.id,payment_txn_status.amount_paid');
        $this->db->from('user u');
        $this->db->join('subscriptions', 'subscriptions.id=u.sub_plan_id');
        $this->db->join('payment_txn_status', 'u.user_id=payment_txn_status.customer_id');
        $this->db->where('u.sub_plan_id!=',0);
        $this->db->where('u.status',1);
        $this->db->group_by('payment_txn_status.customer_id');
        $this->db->order_by('payment_txn_status.created_at','desc');
        return $this->db->get()->result_array();
        
        
    }

}
?>