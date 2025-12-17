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
    	$res = $this->db->get();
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
		$this->db->join('city c', 'c.city_id = a.city_id');
		$this->db->where('a.status', 1);
		$this->db->order_by('a.area_id', 'DESC');
		$res = $this->db->get();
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
	
	function get_users_details()
	{
		$this->db->select('*');
    	$this->db->from('user');	
    	$res = $this->db->get();
    	return $res->result_array();
	}
	
	function get_product_details()
	{
		$this->db->select('product.*,user.first_name,user.last_name,category.name as category_name,sub_category.name as sub_category_name');
		$this->db->from('product');
		$this->db->join('user', 'product.user_id = user.user_id','left');
		$this->db->join('category', 'product.category_id = category.category_id','left');
		$this->db->join('sub_category', 'product.sub_category_id = sub_category.sub_category_id','left');
		$res = $this->db->get();
        return $res->result_array();
	}
	
	function get_product_details_by_id($product_id)
	{
		$data = [];
        
        $this->db->select('p.product_id, p.user_id, concat(u.first_name, " ", u.last_name) as username, IFNULL(CONCAT("'.SITE_URL.'uploads/users/", u.image),"") as user_image, 
        u.mobile, u.created_time as user_created_time, p.name, p.category_id, p.sub_category_id, p.price, p.description, p.display_image, p.currency, p.location, p.latitude, 
        p.longitude, c.name as category, IFNULL(s.name, "") as state, IFNULL(ci.name, "") as city, IFNULL(a.name, "") as area, p.certified, p.is_new, p.status, p.created_time, p.is_sold, 10 as views_count');
        $this->db->from('product p');
        $this->db->join('category c', 'c.category_id = p.category_id');
        $this->db->join('sub_category sc', 'sc.sub_category_id = p.sub_category_id', 'left');
        $this->db->join('user u', 'u.user_id = p.user_id');
        $this->db->join('state s', 's.state_id = p.state_id', 'left');
        $this->db->join('city ci', 'ci.city_id = p.city_id', 'left');
        $this->db->join('area a', 'a.area_id = p.area_id', 'left');
        $this->db->where('p.product_id', $product_id);
        $this->db->where('p.status!=', 0);
        $this->db->group_by('p.product_id');
        $res = $this->db->get();
		$data = $res->result_array();
		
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
	
}