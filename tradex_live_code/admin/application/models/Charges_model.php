<?php
if( !defined('BASEPATH') ) exit('No direct script access allowed');

class Charges_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }
	
	function get_categorys()
	{
		$this->db->select('*');
    	$this->db->from('category');
    	$this->db->order_by('created_time', 'DESC');
    	$res = $this->db->get(); //echo $this->db->last_query(); die;
    	return $res->result_array();
	}
	
	function get_subcategorys()
	{
		$this->db->select('*');
    	$this->db->from('sub_category');	
    	$res = $this->db->get();
    	return $res->result_array();
	}
	
	function get_sub_categorys()
	{
		$this->db->select('sub_category.*,category.name as category_name');
        $this->db->from('sub_category');
        $this->db->join('category', 'sub_category.category_id = category.category_id','inner');
        $res = $this->db->get();
        return $res->result_array();
	}
	
	function get_states_details()
	{
		$this->db->select('*');
		$this->db->from('state');
		$this->db->where('status', 1);
		$this->db->order_by('state_id', 'DESC');
		$res = $this->db->get();
        return $res->result_array();
	}
	
	function get_cities_details()
	{
		$this->db->select('c.*, s.state_id, s.name as state');
		$this->db->from('city c');
		$this->db->join('state s', 's.state_id = c.state_id');
		$this->db->where('c.status', 1);
		$this->db->order_by('c.city_id', 'DESC');
		$res = $this->db->get();
        return $res->result_array();
	}
	
	function get_area_details()
	{
		$this->db->select('a.*, c.city_id, c.name as city_name');
		$this->db->from('area a');
		$this->db->join('city c', 'c.city_id = a.city_id','left');
		$this->db->where('a.status', 1);
		$this->db->order_by('a.area_id', 'DESC');
		$res = $this->db->get(); #echo $this->db->last_query(); die;
        return $res->result_array();
	}
	
	function fetch_subcategory($category_id)
	{
		$this->db->select('*');
        $this->db->from('sub_category');
        $this->db->where('category_id',$category_id);
        $res = $this->db->get();
    	
         $output = '<option value="">Select Sub-category</option>';
          foreach($res->result() as $row)
          {
           $output .= '<option value="'.$row->sub_category_id.'">'.$row->name.'</option>';
          }
          return $output;
	}
	
	function get_models()
	{
		$this->db->select('model.*,brand.name as brand_name');
        $this->db->from('model');
        $this->db->join('brand', 'model.brand_id = brand.brand_id','inner');
        $res = $this->db->get();
        return $res->result_array();
	}
	
	function get_banners()
	{
		$this->db->select('*');
    	$this->db->from('banners');	
    	$res = $this->db->get();
    	return $res->result_array();
	}
	
	function get_appbanners()
	{
		$this->db->select('*');
    	$this->db->from('appbanners');	
    	$res = $this->db->get();
    	return $res->result_array();
	}
	
	function get_advertisement()
	{
		$this->db->select('*');
    	$this->db->from('advertisements');	
    	$res = $this->db->get();
    	return $res->result_array();
	}
	
	function get_variants_details()
	{
		$this->db->select('varients.*,category.name as category_name,sub_category.name as sub_category_name');
		$this->db->from('varients');
		$this->db->join('category', 'varients.category_id = category.category_id','inner');
		$this->db->join('sub_category', 'varients.sub_category_id = sub_category.sub_category_id','inner');
		$res = $this->db->get();
        return $res->result_array();
	}
	
	function get_users_details($from_date,$to_date)
	{
		$this->db->select('user.*,user_devices.device_type');
    	$this->db->from('user');
    	$this->db->join('user_devices', 'user_devices.user_id = user.user_id');
    	$this->db->where('user.status',1);
    	$this->db->where('user_devices.is_uninstalled',"No");
    	if ($from_date && $to_date) 
        {
            $this->db->where('user.created_time >=', $from_date);
            if ($to_date == date('Y-m-d')) {
                $this->db->where('user.created_time <=', date('Y-m-d H:i:s'));
            } else {
                $this->db->where('user.created_time <=', $to_date);
            }
        }
    	$this->db->where('user.country',1);
    	$this->db->group_by('user_devices.user_id');
    	$this->db->order_by('user.user_id', 'DESC');
    	$res = $this->db->get();
    	return $res->result_array();
	}
	
	public function get_uae_users($from_date,$to_date)
	{
	    $this->db->select('user.*,user_devices.device_type');
    	$this->db->from('user');
    	$this->db->join('user_devices', 'user_devices.user_id = user.user_id');
    	$this->db->where('user.status',1);
    	$this->db->where('user_devices.is_uninstalled',"No");
    	if ($from_date && $to_date) 
        {
            $this->db->where('user.created_time >=', $from_date);
           if ($to_date == date('Y-m-d')) {
                $this->db->where('user.created_time <=', date('Y-m-d H:i:s'));
            } else {
                $this->db->where('user.created_time <=', $to_date);
            }
        }
    	
    	$this->db->where('user.country',2);
    	$this->db->group_by('user_devices.user_id');
    	$this->db->order_by('user.user_id', 'DESC');
    	$res = $this->db->get()->result_array();
    	return $res;
	}
	
	function uninstall_users_details($from_date,$to_date)
	{
		$this->db->select('user.*,user_devices.device_type');
    	$this->db->from('user');
    	$this->db->join('user_devices', 'user_devices.user_id = user.user_id');
    	$this->db->where('user_devices.is_uninstalled',"Yes");
    	if ($from_date && $to_date) 
        {
            $this->db->where('user.created_time >=', $from_date);
            if ($to_date == date('Y-m-d')) {
                $this->db->where('user.created_time <=', date('Y-m-d H:i:s'));
            } else {
                $this->db->where('user.created_time <=', $to_date);
            }
        }
        $this->db->where('user.country',1);
        $this->db->group_by('user_devices.user_id');
    	$this->db->order_by('user.user_id', 'DESC');
    	$res = $this->db->get();
    	return $res->result_array();
	}
	
	
	
	public function get_uninstall_uae_users()
	{
	    $this->db->select('user.*,user_devices.device_type');
    	$this->db->from('user');
    	$this->db->join('user_devices', 'user_devices.user_id = user.user_id');
    	$this->db->where('user_devices.is_uninstalled',"Yes");
    	if ($from_date && $to_date) 
        {
            $this->db->where('user.created_time >=', $from_date);
            // $this->db->where('user.created_time <=', $to_date);
            if ($to_date == date('Y-m-d')) {
                $this->db->where('user.created_time <=', date('Y-m-d H:i:s'));
            } else {
                $this->db->where('user.created_time <=', $to_date);
            }
        }
        $this->db->where('user.country',2);
        $this->db->group_by('user_devices.user_id');
    	$this->db->order_by('user.user_id', 'DESC');
    	$res = $this->db->get();
    	return $res->result_array();
	}
	
	function get_inactive_users_details()
	{
		$this->db->select('*');
    	$this->db->from('user');
    	$this->db->where('status',2);
    	$this->db->where('country',1);
    	$this->db->order_by('created_time', 'DESC');
    	$res = $this->db->get();
    	return $res->result_array();
	}
	
	function get_inactive_uae_users()
	{
		$this->db->select('*');
    	$this->db->from('user');
    	$this->db->where('status',2);
    	$this->db->where('country',2);
    	$this->db->order_by('created_time', 'DESC');
    	$res = $this->db->get();
    	return $res->result_array();
	}
	
	
	function get_blocked_users_details()
	{
		$this->db->select('*');
    	$this->db->from('user');
    	$this->db->where('status','2');
    	$this->db->order_by('created_time', 'DESC');
    	$res = $this->db->get();
    	return $res->result_array();
	}
	
	function get_users_details_by_Id($userId)
	{
		$this->db->select('*');
    	$this->db->from('user');
    	$this->db->where('user_id',$userId);
    	$res = $this->db->get();
    	return $res->result_array();
	}
	
	
	function get_product_details($order)
	{
		$this->db->select('product.*, user.first_name, user.last_name,MAX(chat_responses.datetime) as latest_chat_datetime ');
        $this->db->from('product');
        $this->db->join('user', 'product.user_id = user.user_id', 'left');
        $this->db->join('chat_responses', 'product.product_id = chat_responses.product_id', 'left');
        $this->db->where('product.country', 1);
        $this->db->group_by('product.product_id');
        if($order == 'Recent'){
            $this->db->order_by('product.created_time', 'DESC');
        }else if($order == 'Old'){
            $this->db->order_by('product.created_time', 'ASC');
        }
        $this->db->order_by('latest_chat_datetime', 'DESC'); // Order by the latest chat timestamp
        $res = $this->db->get();
        return $res->result_array();
        
        //old
// 	    $this->db->join('category', 'product.category_id = category.category_id','left');
// 		$this->db->join('sub_category', 'product.sub_category_id = sub_category.sub_category_id','left');
// 		$this->db->where('product.country', 1);
// 		$this->db->group_by('product.product_id');
// 		$this->db->order_by('product.created_time', 'DESC');
// 		$res = $this->db->get();
//      return $res->result_array();
	}
	
	function get_uae_product_details()
	{
		$this->db->select('product.*,user.first_name,user.last_name');
		$this->db->from('product');
		$this->db->join('user', 'product.user_id = user.user_id','left');
// 	    $this->db->join('category', 'product.category_id = category.category_id','left');
// 		$this->db->join('sub_category', 'product.sub_category_id = sub_category.sub_category_id','left');
		$this->db->where('product.country', 2);
		$this->db->order_by('product.created_time', 'DESC');
		$res = $this->db->get();
        return $res->result_array();
	}
	
	public function get_product_by_Id($product_id)
	{
	    $this->db->select('product.*,product.category_id,product_images.image_id,product_images.image,user.first_name,user.last_name,category.name as category_name,sub_category.name as sub_category_name');
		$this->db->from('product');
		$this->db->join('user', 'product.user_id = user.user_id','left');
		$this->db->join('category', 'product.category_id = category.category_id','left');
		$this->db->join('sub_category', 'product.sub_category_id = sub_category.sub_category_id','left');
		$this->db->join('product_images', 'product_images.product_id = product.product_id','left');
		$this->db->order_by('product.created_time', 'DESC');
		$this->db->where('product.product_id',$product_id);
		$this->db->limit(1);
		$res = $this->db->get();
        return $res->result();
	}
	function get_product_details_by_id_olddd($product_id)
	{
		$data = [];
        
        $this->db->select('p.product_id, p.user_id, concat(u.first_name, " ", u.last_name) as username, IFNULL(CONCAT("'.SITE_URL.'uploads/users/", u.image),"") as user_image, 
        u.mobile, u.created_time as user_created_time, p.name, p.category_id, p.sub_category_id, p.price, p.description, p.display_image, p.currency, p.location, p.latitude, 
        p.longitude, c.name as category, sc.name as sub_category , IFNULL(s.name, "") as state, IFNULL(ci.name, "") as city, IFNULL(a.name, "") as area, p.certified, p.is_new, p.status, p.created_time, p.is_sold, 10 as views_count');
        $this->db->from('product p');
        $this->db->join('category c', 'c.category_id = p.category_id');
        $this->db->join('sub_category sc', 'sc.sub_category_id = p.sub_category_id', 'left');
        $this->db->join('user u', 'u.user_id = p.user_id');
        $this->db->join('state s', 's.state_id = p.state_id', 'left');
        $this->db->join('city ci', 'ci.city_id = p.city_id', 'left');
        $this->db->join('area a', 'a.area_id = p.area_id', 'left');
        $this->db->where('p.product_id', $product_id);
       // $this->db->where('p.status!=', 0);
        $this->db->group_by('p.product_id');
        $res = $this->db->get();
		$data = $res->result_array();
		//echo $this->db->last_query(); die;
		foreach($data as $key => $row)
		{
		    $data[$key]['wishlist_count'] = count($this->Common_model->get_data('wishlist', ['product_id' => $row['product_id']], 'wishlist_id'));
		    
		    $this->db->select('image_id, image');
		    $this->db->from('product_images');
		    $this->db->where('product_id', $row['product_id']);
		    $this->db->where('status', 1);
		    $res1 = $this->db->get();
		    $data[$key]['images'] = $res1->result_array();
		    
		    $this->db->select('cf.field_id, cf.name as field, cd.data');
		    $this->db->from('custom_fields cf');
		    $this->db->join('custom_data cd', 'cd.field_id = cf.field_id');
		    $this->db->where('cd.product_id', $row['product_id']);
		    $res1 = $this->db->get();
		    $data[$key]['custom_data'] = $res1->result_array();
		}
		
		return $data;
	}
	##--------------------##
	function get_product_details_by_id($product_id)
	{
		$this->db->select('p.product_id, p.user_id, concat(u.first_name, " ", u.last_name) as username, IFNULL(CONCAT("'.SITE_URL.'uploads/users/", u.image),"") as user_image, 
        u.mobile, u.created_time as user_created_time, p.name, p.category_id, p.sub_category_id, p.price, p.description, p.display_image, p.currency, p.location, p.latitude, 
        p.longitude, c.name as category, sc.name as sub_category , IFNULL(s.name, "") as state, IFNULL(ci.name, "") as city, IFNULL(a.name, "") as area, p.certified, p.is_new, p.status, p.created_time, p.is_sold, 10 as views_count');
        $this->db->from('product p');
        $this->db->join('category c', 'c.category_id = p.category_id');
        $this->db->join('sub_category sc', 'sc.sub_category_id = p.sub_category_id', 'left');
        $this->db->join('user u', 'u.user_id = p.user_id');
        $this->db->join('state s', 's.state_id = p.state_id', 'left');
        $this->db->join('city ci', 'ci.city_id = p.city_id', 'left');
        $this->db->join('area a', 'a.area_id = p.area_id', 'left');
        $this->db->where('p.product_id', $product_id);
        //$this->db->where('p.status!=', 0);
        $this->db->group_by('p.product_id');
        $res = $this->db->get();
	    return	$data = $res->result_array(); #echo $this->db->last_query(); die;
		
	}
	public function get_product_images($product_id)
	{
	    $this->db->select('image_id, image');
	    $this->db->from('product_images');
	    $this->db->where('product_id', $product_id);
	    $this->db->where('status', 1);
	    $res1 = $this->db->get();
	   return $data = $res1->result_array();
	}	
	public function get_product_custome_data($product_id)
	{
        $this->db->select('cf.field_id, cf.name as field, cd.data');
    	$this->db->from('custom_fields cf');
        $this->db->join('custom_data cd', 'cd.field_id = cf.field_id');
        $this->db->where('cd.product_id', $product_id);
        $res1 = $this->db->get();
        return $data = $res1->result_array();
	}
	
	##-------##
	
	function get_field($id)
    {
        
        $this->db->where('field_id', $id);
        $query = $this->db->get('custom_fields');
        return $query->row();
    }
	
	function get_field_all_options($field_id)
    {
        $this->db->where('field_id', $field_id);
        $query = $this->db->get('custom_fields');
        return $query->result();
    }
	
	function get_field_categories($field_id)
    {
        $this->db->where('field_id', $field_id);
        $query = $this->db->get('custom_fields');
        return $query->result();
    }
	
	function fetch_dependency_options($dependency_id)
	{
		$this->db->select('*');
        $this->db->from('custom_fields_option');
        $this->db->where('field_id',$dependency_id);
        $this->db->where('status',1);
        $res = $this->db->get();
    	$output = '<option value="">Dependency Option</option>';
        foreach($res->result() as $row)
        {
            $output .= '<option value="'.$row->id.'">'.$row->field_option.'</option>';
        }
        return $output;
	}
	
	function get_brands_by_catId_subcatId($category_id,$sub_category_id)
    {
        //print_r($_POST); die;
        $this->db->select('field_id,name');
         $this->db->from('custom_fields');
        $this->db->where('field_type','dropdown');
        $this->db->where('category_id', $category_id);
        $this->db->where('sub_category_id', $sub_category_id);
        $res = $this->db->get();
    	// print_r($this->db->last_query()); die;
         $output = '<option value="0">None</option>';
          foreach($res->result() as $row)
          {
           $output .= '<option value="'.$row->field_id.'">'.$row->name.'</option>';
          }
          return $output;
        
        
       
        
    }
    
    function get_enquiry_details()
	{
		$this->db->select('*');
    	$this->db->from('contact_form');
    	$this->db->where('status',1);
    	$res = $this->db->get();
    	return $res->result_array();
	}
	
	
	function get_reported_product_details()
	{
		$this->db->select('rd.*,p.*,p.status as p_status,u.*, CONCAT(us.first_name, "  ", us.last_name) as added_user,us.mobile as added_user_mobile,rd.created_time as created_at,rd.status as r_status');
    	$this->db->from('report_ad as rd');
    	$this->db->join('product as p','p.product_id = rd.product_id');
    	$this->db->join('user as u','u.user_id = rd.user_id');
    	$this->db->join('user as us','us.user_id = p.user_id');
    	$this->db->group_by('rd.product_id', 'DESC');
    	$this->db->order_by('rd.id', 'DESC');
    	$res = $this->db->get();
    	return $res->result_array();
	}
	
	public function get_reported_productuser_details($report_id)
	{
	    $this->db->select('rd.*, p.name,CONCAT(us.first_name, "  ", us.last_name) as added_user,CONCAT(u.first_name, "  ", u.last_name) as report_user,u.mobile as report_user_mobile,us.mobile as user_mobile');
    	$this->db->from('report_ad as rd');
    	$this->db->join('product as p','p.product_id = rd.product_id');
    	$this->db->join('user as u','u.user_id = rd.user_id');
    	$this->db->join('user as us','us.user_id = p.user_id');
    	$this->db->where('id', $report_id);
    	$this->db->order_by('rd.id', 'DESC');
    	$res = $this->db->get();
    	return $res->result();
	}
	
	function get_sold_product_details()
	{
		$this->db->select('product.*,user.first_name,user.last_name,category.name as category_name,sub_category.name as sub_category_name');
    	$this->db->from('product');
    	$this->db->join('user', 'product.user_id = user.user_id','left');
		$this->db->join('category', 'product.category_id = category.category_id','left');
		$this->db->join('sub_category', 'product.sub_category_id = sub_category.sub_category_id','left');
    	$this->db->where('is_sold',1);
    	$res = $this->db->get();
    	return $res->result_array();
	}
	
	function get_unsold_product_details()
	{
		$this->db->select('product.*,user.first_name,user.last_name,category.name as category_name,sub_category.name as sub_category_name');
    	$this->db->from('product');
    	$this->db->join('user', 'product.user_id = user.user_id','left');
		$this->db->join('category', 'product.category_id = category.category_id','left');
		$this->db->join('sub_category', 'product.sub_category_id = sub_category.sub_category_id','left');
    	$this->db->where('is_sold',0);
    	$res = $this->db->get();
    	return $res->result_array();
	}
	
	public function get_chat_list($product_id)
	{
	    $this->db->select('c.*, p.user_id');
	    $this->db->from('chat c');
	    $this->db->join('product p', 'p.product_id = c.product_id');
    	$this->db->where('p.product_id', $product_id);
    	return $this->db->get()->result_array();
	}
	
	public function state_count()
	{
	    $this->db->select('state as state_name, COUNT(*) as user_count');
        $this->db->from('user');
        $this->db->where('state != ', "NULL");
        $this->db->where('country = ', 1);
        $this->db->group_by('state');
        $this->db->order_by('state',"ASC");
        $query = $this->db->get();
        $result = $query->result();
        return $result;
	}
	
	public function state_graph_count()
	{
	    $this->db->select('state , COUNT(*) as user_count');
        $this->db->from('user');
        $this->db->where('state != ', "NULL");
        $this->db->group_by('state');
        $this->db->order_by('state',"ASC");
        $query = $this->db->get();
        $result = $query->result_array();
        return $result;
	}
	
	public function category_products_count()
	{
	    $this->db->select('c.name as category_name, COUNT(product.product_id) as product_count');
        $this->db->from('product');
        $this->db->join('category c', 'c.category_id = product.category_id');
        $this->db->where('product.category_id IS NOT NULL');
        $this->db->group_by('product.category_id, c.name');
        $this->db->order_by('c.name',"ASC");
        $query = $this->db->get();
        $result = $query->result();
        return $result;
	}
	
	public function get_latest_products($limit) 
	{
            
            $this->db->select('product.*, category.name AS category_name, sub_category.name AS subcategory_name,CONCAT(user.first_name, "  ", user.last_name) as added_user');
            $this->db->from('product');
            $this->db->join('category', 'category.category_id = product.category_id');
            $this->db->join('user ', 'user.user_id = product.user_id');
            $this->db->join('sub_category', 'sub_category.sub_category_id = product.sub_category_id');
            $this->db->order_by('product.created_time', 'desc');
            $this->db->limit($limit);
            $query = $this->db->get();
            
            return $query->result();
            
    }
    
    public function get_latest_users($count) 
    {
        $this->db->select('*'); 
        $this->db->from('user');
        $this->db->order_by('created_time', 'desc'); 
        $this->db->limit($count); 
        $query = $this->db->get(); 
        return $query->result(); 
    }
    
    public function updateproduct($product_id, $edit_description, $edit_price)
    {
    // Prepare data array
    $data = array();

    // Check if edit_description is not empty, then add it to data array
    if (!empty($edit_description)) {
        $data['description'] = $edit_description;
    }

    // Check if edit_price is not empty, then add it to data array
    if (!empty($edit_price)) {
        $data['price'] = $edit_price;
    }

    

    // Update product details in the database if there is data to update
    if (!empty($data)) {
        $this->db->where('product_id', $product_id);
        $result = $this->db->update('product', $data);
        return $result; // Returns TRUE on success, FALSE on failure
    } else {
        // No data to update, return TRUE indicating success
        return true;
    }
}
}