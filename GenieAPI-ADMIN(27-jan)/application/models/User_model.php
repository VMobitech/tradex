<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    public function validate_user($mobile)
	{
		$this->db->select('user_id');
		$this->db->from('user');
		$this->db->where('mobile', $mobile);
		$this->db->where('status',1);
		$res = $this->db->get();
	    if($res->num_rows() > 0)
	    {
	        $data = $res->row_array();
	        $ret = $data['user_id'];
	    }
	    else $ret = 0;
	    return $ret;
	}

	public function user_status($mobile)
	{
		$this->db->select('status');
		$this->db->from('user');
		$this->db->where('mobile', $mobile);
		$this->db->where('status', 1);
		$this->db->order_by('user_id', 'DESC');
		$this->db->limit(1);
		$res = $this->db->get();
	    if($res->num_rows() > 0)
	    {
	        $data = $res->row_array();
	        $ret = $data['status'];
	    }
	    else $ret = 0;
	    return $ret;
	}
	
	public function user_details($user_id)
	{
		$sql = 'SELECT `user_id`, `first_name`, `last_name`, CASE when dob="1970-01-01" THEN "" WHEN dob="0000-00-00" THEN "" ELSE dob
                end as `dob`, IFNULL(email, "") as email, IFNULL(mobile, "") as mobile, `otp`, IFNULL(gender, "") as gender, `address`, IFNULL(image, "") as image, IFNULL(image_url, "") as image_url, created_time as user_created_time
                FROM `user`
                WHERE `user_id` = '.$user_id.' ';
        $res = $this->db->query($sql);
        return $res->result_array();
	}
    
    public function is_user_mobile_exists($mobile)
    {
        $this->db->select('user_id');
        $this->db->from('user');
        if($mobile != "")
            $this->db->where('mobile', $mobile);
        $this->db->where('status', 1);
        $res = $this->db->get();
        if($res->num_rows() > 0)
        {
            $data = $res->row_array();
            $value = 1;
        }
        else $value = 0;
        return $value;
    }
    
    public function is_user_email_exists($email)
    {
        $this->db->select('user_id');
        $this->db->from('user');
        if($email != "")
            $this->db->where('email', $email);
        $this->db->where('status', 1);
        $res = $this->db->get();
        if($res->num_rows() > 0)
        {
            $data = $res->row_array();
            $value = $data['user_id'];
        }
        else $value = 0;
        return $value;
    }
    
    public function get_locations()
    {
        $this->db->select('a.area_id, IFNULL(s.name, "") as state, IFNULL(ci.name, "") as city, IFNULL(a.name, "") as area');
        $this->db->from('area a');
        $this->db->join('city ci', 'ci.city_id = a.city_id', 'left');
        $this->db->join('state s', 's.state_id = ci.state_id', 'left');
        $this->db->where('a.status', 1);
        $res = $this->db->get();
        return $res->result_array();
    }
    
    public function categories_and_sub_categories_list($limit = "")
    {
        $this->db->select('*');
        $this->db->from('category');
        if($limit!="")
            $this->db->limit(4);
        $res = $this->db->get(); 
		$data = $res->result_array();
        
        foreach($data as $key => $row)
		{
		    $data[$key]['sub_categories'] = $this->Common_model->get_data('sub_category', ['category_id' => $row['category_id']], ['sub_category_id', 'name']);
		}
		
		return $data;
    }
    
    public function category_list($limit = "")
    {
        $this->db->select('*');
        $this->db->from('category');
        if($limit!="")
            $this->db->limit(4);
        $res = $this->db->get(); 
		return $res->result_array();
    }
    
    public function sub_category_list($category_id)
    {
        $this->db->select('*');
        $this->db->from('sub_category');
        if($category_id)
            $this->db->where('category_id', $category_id);
        $res = $this->db->get(); 
		return $res->result_array();
    }
    
    public function filters($category_id, $sub_category_id)
    {
        $this->db->select('field_id, name, field_type, field_order, is_dependency, is_required');
        $this->db->from('custom_fields');
        $this->db->where('category_id', $category_id);
        $this->db->where('sub_category_id', $sub_category_id);
        $this->db->where('status', 1);
        $this->db->where('parent_id', 0);
        $this->db->where('is_filter', 'Yes');
        $res = $this->db->get(); 
		$data = $res->result_array();
        
        foreach($data as $key => $row)
		{
		    $field_options = $this->Common_model->get_data('custom_fields_option', ['field_id' => $row['field_id']], ['id as option_id', 'field_option'], 'field_option');
		    $data[$key]['field_options'] = $field_options;
		}
		
		return $data;
    }
    
    public function custom_fields($category_id, $sub_category_id)
    {
        $this->db->select('field_id, name, field_type, field_order, is_dependency, is_required');
        $this->db->from('custom_fields');
        $this->db->where('category_id', $category_id);
        $this->db->where('sub_category_id', $sub_category_id);
        $this->db->where('status', 1);
        $this->db->where('parent_id', 0);
        $res = $this->db->get(); 
		$data = $res->result_array();
        
        foreach($data as $key => $row)
		{
		    $field_options = $this->Common_model->get_data('custom_fields_option', ['field_id' => $row['field_id']], ['id as option_id', 'field_option'], 'field_option');
		    $data[$key]['field_options'] = $field_options;
		}
		
		return $data;
    }
    
    public function custom_fields_dependency_data($field_id, $option_id)
    {
        $this->db->select('field_id, name, field_type, field_order, is_dependency, is_required');
        $this->db->from('custom_fields');
        $this->db->where('parent_id', $field_id);
        $this->db->where('status', 1);
        $res = $this->db->get();
		$data = $res->result_array();
        
        foreach($data as $key => $row)
		{
		    $field_options = $this->Common_model->get_data('custom_fields_option', ['parent_id' => $option_id], ['id as option_id', 'field_option'], 'field_option');
		    $data[$key]['field_options'] = $field_options;
		}
		
		return $data;
    }
    
    public function search_product($user_id, $search_param, $category_id, $sub_category_id, $pagination, $search)
    {
        $data = [];
        
        $this->db->select('p.product_id, u.mobile, p.name, p.description, p.price, p.display_image, p.currency, p.location, p.latitude, p.longitude, c.name as category, 
        sc.name as sub_category, IFNULL(s.name, "") as state, IFNULL(ci.name, "") as city, IFNULL(a.name, "") as area, p.certified, p.is_new, p.status, p.created_time, p.is_sold, 10 as views_count');
        
        if($search['latitude'] && $search['longitude'])
        {
            $this->db->select('round( 
                ( 3959 * acos( least(1.0,  
                    cos( radians('.$search['latitude'].') ) 
                    * cos( radians(p.latitude) ) 
                    * cos( radians(p.longitude) - radians('.$search['longitude'].') ) 
                    + sin( radians('.$search['latitude'].') ) 
                    * sin( radians(p.latitude) 
                    ) ) ) 
                    ), 1) as distance');
        }
        
        $this->db->from('product p');
        $this->db->join('category c', 'c.category_id = p.category_id');
        $this->db->join('sub_category sc', 'sc.sub_category_id = p.sub_category_id', 'left');
        $this->db->join('user u', 'u.user_id = p.user_id');
        $this->db->join('state s', 's.state_id = p.state_id', 'left');
        $this->db->join('city ci', 'ci.city_id = p.city_id', 'left');
        $this->db->join('area a', 'a.area_id = p.area_id', 'left');
        if($category_id)
            $this->db->where('p.category_id', $category_id);
        if($sub_category_id)
            $this->db->where('p.sub_category_id', $sub_category_id);
        if($search_param)
        {
            $this->db->like('p.name', $search_param);
            $this->db->or_like('p.location', $search_param);
            $this->db->or_like('s.name', $search_param);
            $this->db->or_like('ci.name', $search_param);
            $this->db->or_like('a.name', $search_param);
        }
        $this->db->where('p.user_id!=', $user_id);
        $this->db->where('p.status!=', 0);
        $this->db->group_by('p.product_id');
        if($search['latitude'] && $search['longitude'])
        {
            $this->db->having('distance <= ', 30);
        }
        if($pagination['per_page'])
            $this->db->limit($pagination['per_page'], $pagination['offset']);
        $res = $this->db->get();
        $data = $res->result_array();
        
        foreach($data as $key => $row)
		{
		    $is_wishlist = $this->Common_model->get_value('wishlist', ['product_id' => $row['product_id'], 'user_id' => $user_id, 'status' => 1], 'wishlist_id');
		    $data[$key]['is_wishlist'] = $is_wishlist!=""?"TRUE":"FALSE";
		    
		    $this->db->select('cf.field_id, cf.name as field, cd.data');
		    $this->db->from('custom_fields cf');
		    $this->db->join('custom_data cd', 'cd.field_id = cf.field_id');
		    $this->db->where('cd.product_id', $row['product_id']);
		    $res1 = $this->db->get();
		    $data[$key]['custom_data'] = $res1->result_array();
		}
		
		return $data;
    }
    
    public function product_list_by_location($user_id, $location, $pagination, $search)
    {
        $data = [];
        
        $this->db->select('p.product_id, u.mobile, p.name, p.description, p.price, p.display_image, p.currency, p.location, p.latitude, p.longitude, c.name as category, 
        sc.name as sub_category, IFNULL(s.name, "") as state, IFNULL(ci.name, "") as city, IFNULL(a.name, "") as area, p.certified, p.is_new, p.status, p.created_time, p.is_sold, 10 as views_count');
        
        if($search['latitude'] && $search['longitude'])
        {
            $this->db->select('round( 
                ( 3959 * acos( least(1.0,  
                    cos( radians('.$search['latitude'].') ) 
                    * cos( radians(p.latitude) ) 
                    * cos( radians(p.longitude) - radians('.$search['longitude'].') ) 
                    + sin( radians('.$search['latitude'].') ) 
                    * sin( radians(p.latitude) 
                    ) ) ) 
                    ), 1) as distance');
        }
        
        $this->db->from('product p');
        $this->db->join('category c', 'c.category_id = p.category_id');
        $this->db->join('sub_category sc', 'sc.sub_category_id = p.sub_category_id', 'left');
        $this->db->join('user u', 'u.user_id = p.user_id');
        $this->db->join('state s', 's.state_id = p.state_id', 'left');
        $this->db->join('city ci', 'ci.city_id = p.city_id', 'left');
        $this->db->join('area a', 'a.area_id = p.area_id', 'left');
        if($location)
        {
            $this->db->like('p.location', $location);
            $this->db->or_like('s.name', $location);
            $this->db->or_like('ci.name', $location);
            $this->db->or_like('a.name', $location);
        }
        $this->db->where('p.user_id!=', $user_id);
        $this->db->where('p.status!=', 0);
        $this->db->group_by('p.product_id');
        
        if($search['latitude'] && $search['longitude'])
        {
            $this->db->having('distance <= ', 30);
        }
        
        if($pagination['per_page'])
            $this->db->limit($pagination['per_page'], $pagination['offset']);
        $res = $this->db->get();
        $data = $res->result_array();
        
        foreach($data as $key => $row)
		{
		    $is_wishlist = $this->Common_model->get_value('wishlist', ['product_id' => $row['product_id'], 'user_id' => $user_id, 'status' => 1], 'wishlist_id');
		    $data[$key]['is_wishlist'] = $is_wishlist!=""?"TRUE":"FALSE";
		    
		    $this->db->select('cf.field_id, cf.name as field, cd.data');
		    $this->db->from('custom_fields cf');
		    $this->db->join('custom_data cd', 'cd.field_id = cf.field_id');
		    $this->db->where('cd.product_id', $row['product_id']);
		    $res1 = $this->db->get();
		    $data[$key]['custom_data'] = $res1->result_array();
		}
		
		return $data;
    }
    
    public function product_list($user_id, $category_id, $sub_category_id, $pagination, $search)
    {
        $data = [];
        
        $this->db->select('p.product_id, u.mobile, p.name, p.description, p.price, p.display_image, p.currency, p.location, p.latitude, p.longitude, c.name as category, 
        sc.name as sub_category, IFNULL(s.name, "") as state, IFNULL(ci.name, "") as city, IFNULL(a.name, "") as area, p.certified, p.is_new, p.status, p.created_time, p.is_sold, 10 as views_count');
        
        if($search['latitude'] && $search['longitude'])
        {
            $this->db->select('round( 
                ( 3959 * acos( least(1.0,  
                    cos( radians('.$search['latitude'].') ) 
                    * cos( radians(p.latitude) ) 
                    * cos( radians(p.longitude) - radians('.$search['longitude'].') ) 
                    + sin( radians('.$search['latitude'].') ) 
                    * sin( radians(p.latitude) 
                    ) ) ) 
                    ), 1) as distance');
        }
        
        $this->db->from('product p');
        $this->db->join('category c', 'c.category_id = p.category_id');
        $this->db->join('sub_category sc', 'sc.sub_category_id = p.sub_category_id', 'left');
        $this->db->join('user u', 'u.user_id = p.user_id');
        $this->db->join('state s', 's.state_id = p.state_id', 'left');
        $this->db->join('city ci', 'ci.city_id = p.city_id', 'left');
        $this->db->join('area a', 'a.area_id = p.area_id', 'left');
        if($category_id)
            $this->db->where('p.category_id', $category_id);
        if($sub_category_id)
            $this->db->where('p.sub_category_id', $sub_category_id);
        $this->db->where('p.user_id!=', $user_id);
        $this->db->where('p.status!=', 0);
        $this->db->group_by('p.product_id');
        
        if($search['latitude'] && $search['longitude'])
        {
            $this->db->having('distance <= ', 30);
        }
        if($pagination['per_page'])
            $this->db->limit($pagination['per_page'], $pagination['offset']);
        $res = $this->db->get();
        $data = $res->result_array();
        
        foreach($data as $key => $row)
		{
		    $is_wishlist = $this->Common_model->get_value('wishlist', ['product_id' => $row['product_id'], 'user_id' => $user_id, 'status' => 1], 'wishlist_id');
		    $data[$key]['is_wishlist'] = $is_wishlist!=""?"TRUE":"FALSE";
		    
		    $this->db->select('cf.field_id, cf.name as field, cd.data');
		    $this->db->from('custom_fields cf');
		    $this->db->join('custom_data cd', 'cd.field_id = cf.field_id');
		    $this->db->where('cd.product_id', $row['product_id']);
		    $res1 = $this->db->get();
		    $data[$key]['custom_data'] = $res1->result_array();
		}
		
		return $data;
    }
    
    public function products($user_id, $limit = "", $search)
    {
        $data = [];
        
        $this->db->select('p.product_id, u.mobile, p.name, p.description, p.price, p.display_image, p.currency, p.location, p.latitude, p.longitude, c.name as category, 
        sc.name as sub_category, IFNULL(s.name, "") as state, IFNULL(ci.name, "") as city, IFNULL(a.name, "") as area, p.certified, p.is_new, p.status, p.created_time, 
        p.is_sold, 10 as views_count');
        
        if($search['latitude'] && $search['longitude'])
        {
            $this->db->select('round( 
                ( 3959 * acos( least(1.0,  
                    cos( radians('.$search['latitude'].') ) 
                    * cos( radians(p.latitude) ) 
                    * cos( radians(p.longitude) - radians('.$search['longitude'].') ) 
                    + sin( radians('.$search['latitude'].') ) 
                    * sin( radians(p.latitude) 
                    ) ) ) 
                    ), 1) as distance');
        }
        
        $this->db->from('product p');
        $this->db->join('category c', 'c.category_id = p.category_id');
        $this->db->join('sub_category sc', 'sc.sub_category_id = p.sub_category_id', 'left');
        $this->db->join('user u', 'u.user_id = p.user_id');
        $this->db->join('state s', 's.state_id = p.state_id', 'left');
        $this->db->join('city ci', 'ci.city_id = p.city_id', 'left');
        $this->db->join('area a', 'a.area_id = p.area_id', 'left');
        
        if($search['city_id'])
        {
            $this->db->where('p.city_id', $search['city_id']);
        }
        $this->db->where('p.user_id!=', $user_id);
        $this->db->where('p.status!=', 0);
        $this->db->group_by('p.product_id');
        if($search['latitude'] && $search['longitude'])
        {
            $this->db->having('distance <= ', 30);
        }
        if($limit!="")
            $this->db->limit($limit);
        $res = $this->db->get();
        $data = $res->result_array();
        
        foreach($data as $key => $row)
		{
		    $is_wishlist = $this->Common_model->get_value('wishlist', ['product_id' => $row['product_id'], 'user_id' => $user_id, 'status' => 1], 'wishlist_id');
		    $data[$key]['is_wishlist'] = $is_wishlist!=""?"TRUE":"FALSE";
		}
		
		return $data;
    }
    
    public function latest_deals($user_id, $limit = "", $search_param = "", $pagination = "", $search)
    {
        $data = [];
        
        $this->db->select('p.product_id, u.mobile, p.name, p.description, p.price, p.display_image, p.currency, p.location, p.latitude, p.longitude, c.name as category, 
        sc.name as sub_category, IFNULL(s.name, "") as state, IFNULL(ci.name, "") as city, IFNULL(a.name, "") as area, p.certified, p.is_new, p.status, p.created_time, p.is_sold, 10 as views_count');
        
        if($search['latitude'] && $search['longitude'])
        {
            $this->db->select('round( 
                ( 3959 * acos( least(1.0,  
                    cos( radians('.$search['latitude'].') ) 
                    * cos( radians(p.latitude) ) 
                    * cos( radians(p.longitude) - radians('.$search['longitude'].') ) 
                    + sin( radians('.$search['latitude'].') ) 
                    * sin( radians(p.latitude) 
                    ) ) ) 
                    ), 1) as distance');
        }
        
        $this->db->from('product p');
        $this->db->join('category c', 'c.category_id = p.category_id');
        $this->db->join('sub_category sc', 'sc.sub_category_id = p.sub_category_id', 'left');
        $this->db->join('user u', 'u.user_id = p.user_id');
        $this->db->join('state s', 's.state_id = p.state_id', 'left');
        $this->db->join('city ci', 'ci.city_id = p.city_id', 'left');
        $this->db->join('area a', 'a.area_id = p.area_id', 'left');
        if($search_param)
        {
            $this->db->like('p.name', $search_param);
            $this->db->or_like('p.location', $search_param);
            $this->db->or_like('s.name', $search_param);
            $this->db->or_like('ci.name', $search_param);
            $this->db->or_like('a.name', $search_param);
        }
        $this->db->where('p.user_id!=', $user_id);
        $this->db->where('p.status!=', 0);
        $this->db->group_by('p.product_id');
        if($search['latitude'] && $search['longitude'])
        {
            $this->db->having('distance <= ', 30);
        }
        if($search['city_id'])
        {
            $this->db->where('p.city_id', $search['city_id']);
        }
        if($pagination['per_page'])
            $this->db->limit($pagination['per_page'], $pagination['offset']);
        if($limit!="")
            $this->db->limit($limit);
        $res = $this->db->get();
        $data = $res->result_array();
        
        foreach($data as $key => $row)
		{
		    $is_wishlist = $this->Common_model->get_value('wishlist', ['product_id' => $row['product_id'], 'user_id' => $user_id, 'status' => 1], 'wishlist_id');
		    $data[$key]['is_wishlist'] = $is_wishlist!=""?"TRUE":"FALSE";
		}
		
		return $data;
    }
    
    public function related_products($user_id, $sub_category_id, $limit = "", $search_param="", $pagination, $search)
    {
        $data = [];
        
        $this->db->select('p.product_id, u.mobile, p.name, p.description, p.price, p.display_image, p.currency, p.location, p.latitude, p.longitude, c.name as category, 
        sc.name as sub_category, IFNULL(s.name, "") as state, IFNULL(ci.name, "") as city, IFNULL(a.name, "") as area, p.certified, p.is_new, p.status, p.created_time, p.is_sold, 10 as views_count');
        
        if($search['latitude'] && $search['longitude'])
        {
            $this->db->select('round( 
                ( 3959 * acos( least(1.0,  
                    cos( radians('.$search['latitude'].') ) 
                    * cos( radians(p.latitude) ) 
                    * cos( radians(p.longitude) - radians('.$search['longitude'].') ) 
                    + sin( radians('.$search['latitude'].') ) 
                    * sin( radians(p.latitude) 
                    ) ) ) 
                    ), 1) as distance');
        }
        
        $this->db->from('product p');
        $this->db->join('category c', 'c.category_id = p.category_id');
        $this->db->join('sub_category sc', 'sc.sub_category_id = p.sub_category_id', 'left');
        $this->db->join('user u', 'u.user_id = p.user_id');
        $this->db->join('state s', 's.state_id = p.state_id', 'left');
        $this->db->join('city ci', 'ci.city_id = p.city_id', 'left');
        $this->db->join('area a', 'a.area_id = p.area_id', 'left');
        $this->db->where('p.sub_category_id', $sub_category_id);
        if($search_param)
        {
            $this->db->like('p.name', $search_param);
            $this->db->or_like('p.location', $search_param);
            $this->db->or_like('s.name', $search_param);
            $this->db->or_like('ci.name', $search_param);
            $this->db->or_like('a.name', $search_param);
        }
        $this->db->where('p.user_id!=', $user_id);
        $this->db->where('p.status!=', 0);
        $this->db->group_by('p.product_id');
        if($search['latitude'] && $search['longitude'])
        {
            $this->db->having('distance <= ', 30);
        }
        if($search['city_id'])
        {
            $this->db->where('p.city_id', $search['city_id']);
        }
        if($pagination['per_page'])
            $this->db->limit($pagination['per_page'], $pagination['offset']);
        if($limit!="")
            $this->db->limit($limit);
        $res = $this->db->get();
        $data = $res->result_array();
        
        foreach($data as $key => $row)
		{
		    $is_wishlist = $this->Common_model->get_value('wishlist', ['product_id' => $row['product_id'], 'user_id' => $user_id, 'status' => 1], 'wishlist_id');
		    $data[$key]['is_wishlist'] = $is_wishlist!=""?"TRUE":"FALSE";
		}
		
		return $data;
    }
    
    public function my_posts($user_id, $limit = "", $pagination)
    {
        $data = [];
        
        $this->db->select('p.product_id, u.mobile, p.name, p.price, IFNULL(p.display_image, "") as display_image, p.description, p.currency, p.location, p.latitude, p.longitude, c.name as category, 
        sc.name as sub_category, IFNULL(s.name, "") as state, IFNULL(ci.name, "") as city, IFNULL(a.name, "") as area, p.certified, p.is_new, p.status, p.created_time, p.is_sold, 10 as views_count');
        $this->db->from('product p');
        $this->db->join('category c', 'c.category_id = p.category_id');
        $this->db->join('sub_category sc', 'sc.sub_category_id = p.sub_category_id', 'left');
        $this->db->join('user u', 'u.user_id = p.user_id');
        $this->db->join('state s', 's.state_id = p.state_id', 'left');
        $this->db->join('city ci', 'ci.city_id = p.city_id', 'left');
        $this->db->join('area a', 'a.area_id = p.area_id', 'left');
        $this->db->where('p.user_id', $user_id);
        $this->db->where('p.status!=', 0);
        $this->db->group_by('p.product_id');
        if($pagination['per_page'])
            $this->db->limit($pagination['per_page'], $pagination['offset']);
        if($limit!="")
            $this->db->limit($limit);
        $res = $this->db->get();
        $data = $res->result_array();
        
        foreach($data as $key => $row)
		{
		    $is_wishlist = $this->Common_model->get_value('wishlist', ['product_id' => $row['product_id'], 'user_id' => $user_id, 'status' => 1], 'wishlist_id');
		    $data[$key]['is_wishlist'] = $is_wishlist!=""?"TRUE":"FALSE";
		}
		
		return $data;
    }
    
    public function search_suggestions($search_param, $pagination, $search)
    {
        $data = [];
        
        $this->db->distinct();
        $this->db->select('p.product_id as id, p.name as value, sc.name as sub_category');
        if($search['latitude'] && $search['longitude'])
        {
            $this->db->select('round( 
                ( 3959 * acos( least(1.0,  
                    cos( radians('.$search['latitude'].') ) 
                    * cos( radians(p.latitude) ) 
                    * cos( radians(p.longitude) - radians('.$search['longitude'].') ) 
                    + sin( radians('.$search['latitude'].') ) 
                    * sin( radians(p.latitude) 
                    ) ) ) 
                    ), 1) as distance');
        }
        $this->db->from('product p');
        $this->db->join('sub_category sc', 'sc.sub_category_id = p.sub_category_id', 'left');
        $this->db->like('p.name', $search_param);
        $this->db->where('p.status!=', 0);
        $this->db->group_by('id');
        if($search['latitude'] && $search['longitude'])
        {
            $this->db->having('distance <= ', 30);
        }
        if($search['city_id'])
        {
            $this->db->where('p.city_id', $search['city_id']);
        }
        $query1 = $this->db->get_compiled_select();
        
        $this->db->distinct();
        $this->db->select('c.category_id as id, c.name as value, sc.name as sub_category');
        if($search['latitude'] && $search['longitude'])
        {
            $this->db->select('round( 
                ( 3959 * acos( least(1.0,  
                    cos( radians('.$search['latitude'].') ) 
                    * cos( radians(p.latitude) ) 
                    * cos( radians(p.longitude) - radians('.$search['longitude'].') ) 
                    + sin( radians('.$search['latitude'].') ) 
                    * sin( radians(p.latitude) 
                    ) ) ) 
                    ), 1) as distance');
        }
        $this->db->from('product p');
        $this->db->join('category c', 'c.category_id = p.category_id');
        $this->db->join('sub_category sc', 'sc.sub_category_id = p.sub_category_id', 'left');
        $this->db->like('c.name', $search_param);
        $this->db->where('p.status!=', 0);
        $this->db->group_by('id');
        if($search['latitude'] && $search['longitude'])
        {
            $this->db->having('distance <= ', 30);
        }
        if($search['city_id'])
        {
            $this->db->where('p.city_id', $search['city_id']);
        }
        $query2 = $this->db->get_compiled_select();
        
        $this->db->distinct();
        $this->db->select('cfo.id, cfo.field_option as value, sc.name as sub_category');
        if($search['latitude'] && $search['longitude'])
        {
            $this->db->select('round( 
                ( 3959 * acos( least(1.0,  
                    cos( radians('.$search['latitude'].') ) 
                    * cos( radians(p.latitude) ) 
                    * cos( radians(p.longitude) - radians('.$search['longitude'].') ) 
                    + sin( radians('.$search['latitude'].') ) 
                    * sin( radians(p.latitude) 
                    ) ) ) 
                    ), 1) as distance');
        }
        $this->db->from('product p');
        $this->db->join('category c', 'c.category_id = p.category_id');
        $this->db->join('sub_category sc', 'sc.sub_category_id = p.sub_category_id', 'left');
        $this->db->join('custom_fields cf', 'cf.sub_category_id = sc.sub_category_id', 'left');
        $this->db->join('custom_fields_option cfo', 'cfo.field_id = cf.field_id', 'left');
        $this->db->like('cfo.field_option', $search_param);
        $this->db->where('p.status!=', 0);
        $this->db->group_by('id');
        if($search['latitude'] && $search['longitude'])
        {
            $this->db->having('distance <= ', 30);
        }
        if($search['city_id'])
        {
            $this->db->where('p.city_id', $search['city_id']);
        }
        $query3 = $this->db->get_compiled_select();
        
        if($pagination['per_page'])
        {
            $limit = ' LIMIT '.$pagination['offset'].', '.$pagination['per_page'].' ';
            
            $res = $this->db->query($query1 . ' UNION ' . $query2 . ' UNION ' . $query3.$limit);
        }
        else
        {
            $res = $this->db->query($query1 . ' UNION ' . $query2 . ' UNION ' . $query3);
        }
        
        return $res->result_array();
    }
    
    public function wishlist($user_id)
    {
        $data = [];
        
        $this->db->select('p.product_id, u.mobile, p.name, p.price, IFNULL(p.display_image, "") as display_image, p.description, p.currency, p.location, p.latitude, p.longitude, c.name as category, 
        sc.name as sub_category, IFNULL(s.name, "") as state, IFNULL(ci.name, "") as city, IFNULL(a.name, "") as area, p.certified, p.is_new, p.status, p.created_time, p.is_sold, 10 as views_count');
        $this->db->from('product p');
        $this->db->join('category c', 'c.category_id = p.category_id');
        $this->db->join('sub_category sc', 'sc.sub_category_id = p.sub_category_id', 'left');
        $this->db->join('user u', 'u.user_id = p.user_id');
        $this->db->join('wishlist w', 'w.product_id = p.product_id');
        $this->db->join('state s', 's.state_id = p.state_id', 'left');
        $this->db->join('city ci', 'ci.city_id = p.city_id', 'left');
        $this->db->join('area a', 'a.area_id = p.area_id', 'left');
        $this->db->where('w.user_id', $user_id);
        $this->db->where('p.status!=', 0);
        $this->db->group_by('p.product_id');
        $res = $this->db->get();
        $data = $res->result_array();
        
        foreach($data as $key => $row)
		{
		    $is_wishlist = $this->Common_model->get_value('wishlist', ['product_id' => $row['product_id'], 'user_id' => $user_id, 'status' => 1], 'wishlist_id');
		    $data[$key]['is_wishlist'] = $is_wishlist!=""?"TRUE":"FALSE";
		}
		
		return $data;
    }
    
    public function product_details($user_id, $product_id)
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
		    $is_wishlist = $this->Common_model->get_value('wishlist', ['product_id' => $row['product_id'], 'user_id' => $user_id, 'status' => 1], 'wishlist_id');
		    $data[$key]['is_wishlist'] = $is_wishlist!=""?"TRUE":"FALSE";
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
		    
            $this->db->select('p.product_id, u.mobile, p.name, p.description, p.price, p.display_image, p.currency, p.location, p.latitude, p.longitude, c.name as category, 
            sc.name as sub_category, IFNULL(s.name, "") as state, IFNULL(ci.name, "") as city, IFNULL(a.name, "") as area, p.certified, p.is_new, p.status, p.created_time, p.is_sold, 10 as views_count');
            $this->db->from('product p');
            $this->db->join('category c', 'c.category_id = p.category_id');
            $this->db->join('sub_category sc', 'sc.sub_category_id = p.sub_category_id', 'left');
            $this->db->join('user u', 'u.user_id = p.user_id');
            $this->db->join('state s', 's.state_id = p.state_id', 'left');
            $this->db->join('city ci', 'ci.city_id = p.city_id', 'left');
            $this->db->join('area a', 'a.area_id = p.area_id', 'left');
            $this->db->where('p.sub_category_id', $row['sub_category_id']);
            $this->db->where('p.user_id!=', $user_id);
            $this->db->where('p.status!=', 0);
            $this->db->group_by('p.product_id');
            $this->db->limit(3);
            $res2 = $this->db->get();
            $data2 = $res2->result_array();
            
            foreach($data2 as $key2 => $row2)
    		{
    		    $is_wishlist = $this->Common_model->get_value('wishlist', ['product_id' => $row2['product_id'], 'user_id' => $user_id, 'status' => 1], 'wishlist_id');
    		    $data2[$key2]['is_wishlist'] = $is_wishlist!=""?"TRUE":"FALSE";
    		}
		    
		    $data[$key]['related_ads'] = $data2;
		}
		
		return $data;
    }
    
    public function get_chat_data($user_id)
    {
        $where = "(c.sender_id = $user_id OR c.receiver_id = $user_id) AND c.status = 1";
        
        $this->db->select('c.chat_id, c.message, c.is_read, c.datetime, c.status, concat(u.first_name, " ", u.last_name) as username, p.name as title, p.product_id, p.price, p.user_id as recipient_id,
        IFNULL(CONCAT("'.SITE_URL.'uploads/products/", p.display_image),"") as product_image, IFNULL(CONCAT("'.SITE_URL.'uploads/users/", u.image),"") as user_image');
        $this->db->from('chat c');
        $this->db->join('user u', 'u.user_id = c.sender_id');
        $this->db->join('product p', 'p.product_id = c.product_id');
        $this->db->where($where);
        $this->db->order_by('datetime', 'DESC');
        $res = $this->db->get();
		return $res->result_array();
    }
    
    public function get_chat_responses($user_id, $receiver_id, $product_id)
    {
        $data = [];
        
        $where = "(c.sender_id = $user_id OR c.sender_id = $receiver_id) AND product_id = $product_id AND c.status = 1";
        
        $this->db->select('c.chat_id');
        $this->db->from('chat c');
        $this->db->where($where);
        $res = $this->db->get();
        $data1 = $res->row_array();
		$chat_id = $data1['chat_id'];
        
	    $this->db->select('c.chat_id, c.message, c.sender_id, c.receiver_id, c.datetime, concat(u.first_name, " ", u.last_name) as username,
	    IFNULL(CONCAT("'.SITE_URL.'uploads/users/", u.image),"") as user_image, IFNULL(CONCAT("'.SITE_URL.'uploads/chat_images/", c.attachment),"") as attachemnt');
        $this->db->from('chat_responses c');
        $this->db->join('user u', 'u.user_id = c.sender_id');
        $this->db->where('c.chat_id', $chat_id);
        $this->db->order_by('datetime');
        $res1 = $this->db->get();
	    $data = $res1->result_array();
	    
	    foreach($data as $key1 => $row1)
	    {
	        $data[$key1]['type'] = ($row1['sender_id'] == $user_id) ? "Outgoing" : "Incoming";
	    }
		
		return $data;
    }
    
}