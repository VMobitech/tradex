<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Home extends CI_Controller {

	public  function __construct() 
	{
        parent::__construct();
        $this->load->model('Login_model');
	}

	public function index()
	{
		$data['parent_page'] = 'home';
		$data['cur_page'] = 'home';
		$data['page_title'] = 'Genie Admin | Home';
		
		$sql = "SELECT(SELECT count(user.user_id) FROM user )AS users_count,
			   (SELECT count(product.product_id) from product) as product_count,
			   (SELECT count(product.deal) from product where product.deal=1) as deal_count,
			   (SELECT count(wishlist.wishlist_id) from wishlist ) as wishlist";
		$res = $this->db->query($sql);
		$data['count'] = $res->result_array();
		
		$this->load->view('home',$data);
	}
	
	
	
}