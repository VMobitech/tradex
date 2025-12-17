<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {
    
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
	
	public function validate_email($email)
	{
		$this->db->select('email,user_id');
		$this->db->from('user');
		$this->db->where('email', $email);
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
	//	$this->db->where('status', 1);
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
	
		public function user_email_status($email)
	{
		$this->db->select('status');
		$this->db->from('user');
		$this->db->where('email', $email);
	//	$this->db->where('status', 1);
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
	
	public function user_active_deactive($user_id)
	{
		$this->db->select('status');
		$this->db->from('user');
		$this->db->where('user_id', $user_id);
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
		$sql = 'SELECT `user_id`, `first_name`, `last_name`, `state`, CASE when dob="1970-01-01" THEN "" WHEN dob="1970-01-01" THEN "" ELSE dob
                end as `dob`, IFNULL(email, "") as email, IFNULL(mobile, "") as mobile, `otp`, IFNULL(gender, "") as gender, `address`, IFNULL(image, "") as image, 
                IFNULL(image_url, "") as image_url, created_time as user_created_time, subscription_status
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
    
    public function is_emailExist($email,$user_id)
    {
        $this->db->select('email');
        $this->db->from('user');
        if($email != "")
            $this->db->where('email', $email);
        if($user_id != "")
            $this->db->where('user_id!=', $user_id);
        $this->db->where('status',1);
        $res = $this->db->get();
        if($res->num_rows() > 0)
        {
            $data = $res->row_array();
            $value = 1;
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
            $this->db->where('status',1);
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
        //if($limit!="")
           // $this->db->limit(4);
           $this->db->where('status', 1);
        $res = $this->db->get(); 
		return $res->result_array();
    }
    
    public function sub_category_list($category_id)
    {
        $this->db->select('*');
        $this->db->from('sub_category');
        if($category_id)
            $this->db->where('category_id', $category_id);
            $this->db->where('status', 1);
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
		    $field_options = $this->Common_model->get_data('custom_fields_option', ['field_id' => $row['field_id'], 'status' => 1], ['id as option_id', 'field_option'], 'field_option');
		    $data[$key]['field_options'] = $field_options;
		}
		
		return $data;
    }
    
    public function custom_fields($category_id, $sub_category_id)
    {
        $this->db->select('field_id, name, field_type, field_order, is_dependency, parent_id, is_required');
        $this->db->from('custom_fields');
        $this->db->where('category_id', $category_id);
        $this->db->where('sub_category_id', $sub_category_id);
        $this->db->where('status', 1);
        $this->db->where('parent_id', 0);
        $res = $this->db->get(); 
		$data = $res->result_array();
        
        foreach($data as $key => $row)
		{
		    $field_options = $this->Common_model->get_data('custom_fields_option', ['field_id' => $row['field_id'], 'status' => 1], ['id as option_id', 'field_option'], 'field_option');
		    $data[$key]['field_options'] = $field_options;
		}
		
		return $data;
    }
    
    public function custom_fields_dependency_data($field_id, $option_id)
    {
        $this->db->select('field_id, name, field_type, field_order, is_dependency, is_required');
        $this->db->from('custom_fields');
        $this->db->where('parent_id', $field_id);
        //$this->db->select('field_id, id, field_option');
        //$this->db->from('custom_fields_option');
        //$this->db->where('field_id', $field_id);
        //$this->db->where('id', $option_id);//new
        $this->db->where('status', 1);
        $res = $this->db->get();
		$data = $res->result_array();
        //print_r($this->db->last_query());die;
        foreach($data as $key => $row)
		{
		    $field_options = $this->Common_model->get_data('custom_fields_option', ['parent_id' => $option_id, 'status' => 1], ['id as option_id', 'field_option'], 'field_option');
		    $data[$key]['field_options'] = $field_options;
		}
		
		return $data;
    }
    
    public function search_product($user_id, $search_param, $category_id, $sub_category_id, $pagination, $search)
    {
        $data = [];
        
        $this->db->select('p.product_id, u.mobile,p.country, p.name, p.description, p.price, p.display_image, p.currency, p.location, p.latitude, p.longitude, c.name as category, 
        sc.name as sub_category, IFNULL(s.name, "") as state, IFNULL(ci.name, "") as city, IFNULL(a.name, "") as area, p.certified, p.is_new, p.status, p.created_time, p.is_sold, 10 as views_count');
        
        if($search['latitude'] && $search['longitude'])
        {
            $this->db->select('round( 
                ( 6371 * acos( least(1.0,  
                    cos( radians('.$search['latitude'].') ) 
                    * cos( radians(p.latitude) ) 
                    * cos( radians(p.longitude) - radians('.$search['longitude'].') ) 
                    + sin( radians('.$search['latitude'].') ) 
                    * sin( radians(p.latitude) 
                    ) )) 
                    ),1) as distance');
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
            $this->db->or_like('c.name', $search_param);
            $this->db->or_like('sc.name', $search_param);
        }
        if($category_id)
            $this->db->where('p.category_id', $category_id);
        if($sub_category_id)
            $this->db->where('p.sub_category_id', $sub_category_id);
        $this->db->where('p.user_id!=', $user_id);
        //$this->db->where('p.status!=', 0);
        $this->db->where('p.status', 1);
       // $this->db->or_where('p.status!=', 2);
        $this->db->group_by('p.product_id');
        if($search['latitude'] && $search['longitude'])
        {
            $this->db->having('distance <= ', 150);
        }
        if($pagination['per_page'])
            $this->db->limit($pagination['per_page'], $pagination['offset']);
        $res = $this->db->get();
        $data = $res->result_array(); //echo $this->db->last_query(); die;
        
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
        
        $this->db->select('p.product_id, u.mobile,p.country, p.name, p.description, p.price, p.display_image, p.currency, p.location, p.latitude, p.longitude, c.name as category, 
        sc.name as sub_category, IFNULL(s.name, "") as state, IFNULL(ci.name, "") as city, IFNULL(a.name, "") as area, p.certified, p.is_new, p.status, p.created_time, p.is_sold, 10 as views_count');
        
        if($search['latitude'] && $search['longitude'])
        {
            $this->db->select('round( 
                ( 6371 * acos( least(1.0,  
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
        //$this->db->where('p.status!=', 0);
         $this->db->where('p.status', 1);
      //  $this->db->or_where('p.status!=', 2);
        $this->db->group_by('p.product_id');
        
        if($search['latitude'] && $search['longitude'])
        {
            $this->db->having('distance <= ', 150);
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
        
        $this->db->select('p.product_id, u.mobile,p.country, p.name, p.description, p.price, pi.image as display_image, p.currency, p.location, p.latitude, p.longitude, c.name as category, 
        sc.name as sub_category, IFNULL(s.name, "") as state, IFNULL(ci.name, "") as city, IFNULL(a.name, "") as area, p.certified, p.is_new, p.status, p.created_time, p.is_sold, 10 as views_count');
        
        if($search['latitude'] && $search['longitude'])
        {
            $this->db->select('round( 
                ( 6371 * acos( least(1.0,  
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
        $this->db->join('product_images pi', 'pi.product_id = p.product_id');
        $this->db->join('sub_category sc', 'sc.sub_category_id = p.sub_category_id', 'left');
        $this->db->join('user u', 'u.user_id = p.user_id');
        $this->db->join('state s', 's.state_id = p.state_id', 'left');
        $this->db->join('city ci', 'ci.city_id = p.city_id', 'left');
        $this->db->join('area a', 'a.area_id = p.area_id', 'left');
        if($search['country'])
        {
              $this->db->where('p.country', $search['country']);
        }
        if($sub_category_id)
            $this->db->where('p.sub_category_id', $sub_category_id);
        if($category_id)
            $this->db->where('p.category_id', $category_id);
        $this->db->where('p.status', 1);
        //$this->db->where('p.user_id=', $user_id);
        $this->db->group_by('p.product_id');
        $this->db->order_by('p.product_id','DESC');
        if($search['latitude'] && $search['longitude'])
        {
            $this->db->having('distance <= ', 150);
        }
        if($pagination['per_page'])
            $this->db->limit($pagination['per_page'], $pagination['offset']);
        $res = $this->db->get();
        $data = $res->result_array();
       //print_r($this->db->last_query());die;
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
    
    public function products($user_id, $limit = "", $search,$pagination)
    {
        $data = [];
        
        $this->db->select('p.product_id, u.mobile, u.country,p.name, p.description, p.price, (pi.image) as display_image, p.currency, p.location, p.latitude, p.longitude, c.name as category, 
        sc.name as sub_category, IFNULL(s.name, "") as state, IFNULL(ci.name, "") as city, IFNULL(a.name, "") as area, p.certified, p.is_new, p.status, p.created_time, 
        p.is_sold');
        
        if($search['latitude'] && $search['longitude'])
        {
            $this->db->select('round( 
                ( 6371 * acos( least(1.0,  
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
        $this->db->join('product_images pi', 'pi.product_id = p.product_id');
        $this->db->join('sub_category sc', 'sc.sub_category_id = p.sub_category_id', 'left');
        $this->db->join('user u', 'u.user_id = p.user_id');
        $this->db->join('state s', 's.state_id = p.state_id', 'left');
        $this->db->join('city ci', 'ci.city_id = p.city_id', 'left');
        $this->db->join('area a', 'a.area_id = p.area_id', 'left');
        
        if($search['city_id'])
        {
            $this->db->where('p.city_id', $search['city_id']);
        }
       // $this->db->where('p.user_id', $user_id);old
        //$this->db->or_where('p.user_id!=', $user_id);
        //$this->db->where('p.status!=', 0);
        //$this->db->or_where('p.status!=', 2);
        if($search['country'])
        {
             $this->db->where('p.country', $search['country']);
        }
        $this->db->where('p.status', 1);
        $this->db->where('p.is_sold =', 0);
        $this->db->group_by('p.product_id');
        //$this->db->order_by('p.created_time', 'DESC');old
        $this->db->order_by('p.product_id', 'DESC');//new
        if($search['latitude'] && $search['longitude'])
        {
            $this->db->having('distance <= ', 150);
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
		    $val = $this->db->get_where('product_views', array('user_id'=>$user_id, 'product_id'=>$row['product_id']))->result(); //new by nagender 12/5/23
		    $data[$key]['is_wishlist'] = $is_wishlist!=""?"TRUE":"FALSE";
		    $data[$key]['views_count'] = count($val);//new by nagender 12/5/23
		}
		
		return $data;
    }
    //
    public function recommended_deals_products($user_id, $limit = "", $search,$pagination)
    {
        $data = [];
        $this->db->select('p.product_id, u.mobile,p.country, p.name,COUNT(DISTINCT product_views.user_id) as views_count, p.description, p.price, pi.image as display_image, p.currency, p.location, p.latitude, p.longitude, c.name as category, 
        sc.name as sub_category, IFNULL(s.name, "") as state, IFNULL(ci.name, "") as city, IFNULL(a.name, "") as area, p.certified, p.is_new, p.status, p.created_time, 
        p.is_sold');
        
        if($search['latitude'] && $search['longitude'])
        {
            $this->db->select('round( 
                ( 6371 * acos( least(1.0,  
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
        $this->db->join('product_images pi', 'pi.product_id = p.product_id','left');
        $this->db->join('sub_category sc', 'sc.sub_category_id = p.sub_category_id', 'left');
        $this->db->join('user u', 'u.user_id = p.user_id');
        $this->db->join('state s', 's.state_id = p.state_id', 'left');
        $this->db->join('city ci', 'ci.city_id = p.city_id', 'left');
        $this->db->join('product_views', 'p.product_id = product_views.product_id', 'left');
        $this->db->join('area a', 'a.area_id = p.area_id', 'left');
        if($search['country'])
        {
            $this->db->where('p.country', $search['country']);
        }
        if($search['city_id'])
        {
            $this->db->where('p.city_id', $search['city_id']);
        }
        $this->db->where('p.user_id!=', $user_id);
        //$this->db->where('p.status!=', 0);
        //$this->db->or_where('p.status!=', 2);
        $this->db->where('p.status', 1);
        $this->db->where('p.is_sold =', 0);
        $this->db->group_by('p.product_id');      
        $this->db->order_by('views_count', 'DESC');
        //$this->db->order_by('p.created_time', 'DESC');ild
        //location based needed remove comments for below code
        /*if($search['latitude'] && $search['longitude'])
        {
            $this->db->having('distance <= ', 150);
        }*/
         if($pagination['per_page'])
            $this->db->limit($pagination['per_page'], $pagination['offset']);
        if($limit!="")
            $this->db->limit($limit);
        $res = $this->db->get();
        $data = $res->result_array();
        
        usort($data, function($a, $b) {
            return $b['views_count'] - $a['views_count'];
        });
        
        foreach ($data as $key => $row) {
            $is_wishlist = $this->Common_model->get_value('wishlist', ['product_id' => $row['product_id'], 'user_id' => $user_id, 'status' => 1], 'wishlist_id');
            
            // $this->db->select('product_views.product_id');
            // $this->db->from('product_views');
            // $this->db->where('product_id', $row['product_id']);
            // $this->db->order_by('product_id', 'desc');
            // $val = $this->db->get()->result();
            // $count = count($val);
        
            // $data[$key]['views_count'] = "$count";
            $data[$key]['is_wishlist'] = $is_wishlist != "" ? "TRUE" : "FALSE";
        }

        return $data;
    }
    //
    
    public function latest_deals($user_id, $limit = "", $search_param = "", $pagination = "", $search)
    {
        $data = [];
        
        $this->db->select('p.product_id, u.mobile,p.country,p.name, p.description, p.price, pi.image as display_image, p.currency, p.location, p.latitude, p.longitude, c.name as category, 
        sc.name as sub_category, IFNULL(s.name, "") as state, IFNULL(ci.name, "") as city, IFNULL(a.name, "") as area, p.certified, p.is_new, p.status, p.created_time, p.is_sold');
        
        if($search['latitude'] && $search['longitude'])
        {
            $this->db->select('round( 
                ( 6371 * acos( least(1.0,  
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
        $this->db->join('product_images pi', 'pi.product_id = p.product_id');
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
        if($search['country'])
        {
            $this->db->where('p.country', $search['country']);
        }
        $this->db->where('p.user_id!=', $user_id);
        //$this->db->where('p.status!=', 0);
        //$this->db->or_where('p.status!=', 2);
         $this->db->where('p.status', 1);
        $this->db->where('p.is_sold =', 0);
        $this->db->group_by('p.product_id');
        $this->db->order_by('p.created_time', 'DESC');
        //location based needed remove comments for below code
        /*if($search['latitude'] && $search['longitude'])
        {
            $this->db->having('distance <= ', 150);
        }*/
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
		    $val = $this->db->get_where('product_views', array('user_id'=>$user_id, 'product_id'=>$row['product_id']))->result(); //new by nagender 12/5/23
		    $data[$key]['views_count'] = count($val);//new by nagender 12/5/23
		    $data[$key]['is_wishlist'] = $is_wishlist!=""?"TRUE":"FALSE";
		}
		
		return $data;
    }
    
    public function related_products($user_id, $sub_category_id, $limit = "", $search_param="", $pagination, $search,$product_id)
    {
        $data = [];
       
        $this->db->select('p.product_id, u.mobile,p.country,COUNT(DISTINCT product_views.user_id) as views_count, p.name, p.description, p.price, pi.image as display_image, p.currency, p.location, p.latitude, p.longitude, c.name as category, 
        sc.name as sub_category, IFNULL(s.name, "") as state, IFNULL(ci.name, "") as city, IFNULL(a.name, "") as area, p.certified, p.is_new, p.status, p.created_time, p.is_sold');
        
        if($search['latitude'] && $search['longitude'])
        {
            $this->db->select('round( 
                ( 6371 * acos( least(1.0,  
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
        $this->db->join('product_images pi', 'pi.product_id = p.product_id');
        $this->db->join('product_views', 'p.product_id = product_views.product_id', 'left');
        $this->db->join('sub_category sc', 'sc.sub_category_id = p.sub_category_id', 'left');
        $this->db->join('user u', 'u.user_id = p.user_id');
        $this->db->join('state s', 's.state_id = p.state_id', 'left');
        $this->db->join('city ci', 'ci.city_id = p.city_id', 'left');
        $this->db->join('area a', 'a.area_id = p.area_id', 'left');
        if($search['country'])
        {
             $this->db->where('p.country', $search['country']);
        }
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
        $this->db->where('p.product_id!=', $product_id);
        //$this->db->where('p.status!=', 0);
       // $this->db->or_where('p.status!=', 2);
        $this->db->where_in('p.status', [0, 1]);
        //$this->db->where('p.is_sold =', 0);old
        $this->db->group_by('p.product_id');
        $this->db->order_by('p.created_time', 'DESC');
        if($search['latitude'] && $search['longitude'])
        {
            $this->db->having('distance <= ', 150);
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
        //print_r($this->db->last_query());die;
        foreach($data as $key => $row)
		{
		    $is_wishlist = $this->Common_model->get_value('wishlist', ['product_id' => $row['product_id'], 'user_id' => $user_id, 'status' => 1], 'wishlist_id');
		  //  $val = $this->db->get_where('product_views', array('user_id'=>$user_id, 'product_id'=>$row['product_id']))->result(); //new by nagender 12/5/23
		  //  $data[$key]['views_count'] = count($val);//new by nagender 12/5/23
		    $data[$key]['is_wishlist'] = $is_wishlist!=""?"TRUE":"FALSE";
		}
		 
		return $data;
    }
    
    public function my_posts($user_id, $limit = "", $pagination)
    {
        $data = [];
        
        $this->db->select('p.product_id, u.mobile,p.country, p.name, p.price, (pi.image) as display_image, p.description, p.currency, p.location, p.latitude, p.longitude, c.name as category, 
        sc.name as sub_category, IFNULL(s.name, "") as state, IFNULL(ci.name, "") as city, IFNULL(a.name, "") as area, p.certified, p.is_new, p.status, p.created_time, p.is_sold');
        $this->db->from('product p');
        $this->db->join('category c', 'c.category_id = p.category_id');
        $this->db->join('product_images pi', 'pi.product_id = p.product_id');
        $this->db->join('sub_category sc', 'sc.sub_category_id = p.sub_category_id', 'left');
        $this->db->join('user u', 'u.user_id = p.user_id');
        $this->db->join('state s', 's.state_id = p.state_id', 'left');
        $this->db->join('city ci', 'ci.city_id = p.city_id', 'left');
        $this->db->join('area a', 'a.area_id = p.area_id', 'left');
        $this->db->where('p.user_id', $user_id);
        //$this->db->where('p.status!=', 0);
       // $this->db->or_where('p.status!=', 2);
        $this->db->where('p.status', 1);
        $this->db->group_by('p.product_id');
        $this->db->order_by('p.created_time', 'DESC');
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
		    
		    $data[$key]['wishlist_count'] = count($this->Common_model->get_data('wishlist', ['product_id' => $row['product_id'],'user_id' => $user_id,'status' => 1], 'wishlist_id'));
		   
		    //new 28-07-2023
		    //$val = " SELECT DISTINCT(user_id) FROM `product_views` where product_id= '".$row['product_id']."' and  user_id != '".$user_id."' ";
		    $val = $this->db->get_where('product_views', array('product_id'=>$row['product_id']))->result();
		    
		    //old 28-07-2023
		    //$data[$key]['views_count'] = count($this->Common_model->get_data('product_views', ['product_id' => $row['product_id'],'user_id !=' => $user_id], 'view_id'));
		    $data[$key]['views_count'] = count($val);
		}
		
		return $data;
    }
    
    public function search_suggestions($search_param, $pagination, $search)
    {
        $data = [];
        
        $this->db->distinct();
        $this->db->select('p.product_id as product_id, p.name as product_name, sc.name as sub_category, c.name as category_name');
        if($search['latitude'] && $search['longitude'])
        {
            $this->db->select('round( 
                ( 6371 * acos( least(1.0,  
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
        $this->db->join('category c', 'c.category_id = p.category_id');
        $this->db->like('p.name', $search_param);
        $this->db->or_like('c.name', $search_param);
        //$this->db->where('p.status!=', 0);
        $this->db->where('p.status', 1);
        //$this->db->or_where('c.name', $search_param);
        $this->db->group_by('p.product_id');
        if($search['latitude'] && $search['longitude'])
        {
            $this->db->having('distance <= ', 150);
        }
        if($search['city_id'])
        {
            $this->db->where('p.city_id', $search['city_id']);
        }
        $query1 = $this->db->get_compiled_select();
        
        $this->db->distinct();
        $this->db->select('p.product_id as product_id, p.name as product_name, sc.name as sub_category,c.name as category_name');
        if($search['latitude'] && $search['longitude'])
        {
            $this->db->select('round( 
                ( 6371 * acos( least(1.0,  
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
        $this->db->like('p.name', $search_param);
        $this->db->or_like('c.name', $search_param);
        //$this->db->where('p.status!=', 0);
        //$this->db->or_where('p.status!=', 2);
        $this->db->where('p.status', 1);
        $this->db->or_where('c.name', $search_param);
        $this->db->group_by('p.product_id');
        if($search['latitude'] && $search['longitude'])
        {
            $this->db->having('distance <= ', 150);
        }
        if($search['city_id'])
        {
            $this->db->where('p.city_id', $search['city_id']);
        }
        $query2 = $this->db->get_compiled_select();
        
        $this->db->distinct();
        $this->db->select('p.product_id as product_id,p.name as product_name, sc.name as sub_category,c.name as category_name');
        if($search['latitude'] && $search['longitude'])
        {
            $this->db->select('round( 
                ( 6371 * acos( least(1.0,  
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
        $this->db->like('p.name', $search_param);
        $this->db->like('cfo.field_option', $search_param);
        $this->db->or_like('c.name', $search_param);
        //$this->db->where('p.status!=', 0);
        //$this->db->or_where('p.status!=', 2);
        $this->db->where('p.status', 1);
         $this->db->or_where('c.name', $search_param);
        $this->db->where('cfo.status',1);
        $this->db->group_by('p.product_id');
        if($search['latitude'] && $search['longitude'])
        {
            $this->db->having('distance <= ', 150);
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
         #print_r($this->db->last_query());   die;
        return $res->result_array();
    }
    
    public function wishlist($user_id,$pagination)
    {
        $data = [];
        
        $this->db->select('p.product_id,p.country, u.mobile,p.country, p.name, p.price, IFNULL(pi.image, "") as display_image, p.description, p.currency, p.location, p.latitude, p.longitude, c.name as category, 
        sc.name as sub_category, IFNULL(s.name, "") as state, IFNULL(ci.name, "") as city, IFNULL(a.name, "") as area, p.certified, p.is_new, p.status, p.created_time, p.is_sold');
        $this->db->from('product p');
        $this->db->join('category c', 'c.category_id = p.category_id');
        $this->db->join('product_images pi', 'pi.product_id = p.product_id');
        $this->db->join('sub_category sc', 'sc.sub_category_id = p.sub_category_id', 'left');
        $this->db->join('user u', 'u.user_id = p.user_id');
        $this->db->join('wishlist w', 'w.product_id = p.product_id');
        $this->db->join('state s', 's.state_id = p.state_id', 'left');
        $this->db->join('city ci', 'ci.city_id = p.city_id', 'left');
        $this->db->join('area a', 'a.area_id = p.area_id', 'left');
        $this->db->where('w.user_id', $user_id  );
        $this->db->where('w.status', '1' );
        //$this->db->where('p.status!=', 0);
        //$this->db->or_where('p.status!=', 2);
        $this->db->where('p.status', 1);
        $this->db->group_by('p.product_id');
        $this->db->order_by('w.wishlist_id ','desc');
        if($pagination['per_page'])
            $this->db->limit($pagination['per_page'], $pagination['offset']);
        
        $res = $this->db->get();
        $data = $res->result_array();
       // print_r($this->db->last_query());
        foreach($data as $key => $row)
		{
		    $is_wishlist = $this->Common_model->get_value('wishlist', ['product_id' => $row['product_id'], 'user_id' => $user_id, 'status' => 1], 'wishlist_id');
		    $val = $this->db->get_where('product_views', array('user_id'=>$user_id, 'product_id'=>$row['product_id']))->result(); //new by nagender 12/5/23
		    $data[$key]['views_count'] = count($val);//new by nagender 12/5/23 10 as view_count
		    $data[$key]['is_wishlist'] = $is_wishlist!=""?"TRUE":"FALSE";
		}
		
		return $data;
    }
    
    public function wishlist_remove_all($user_id)
    {
        $this->db->select('wishlist_id');
        $this->db->from('wishlist');
        $this->db->where('user_id', $user_id);
        $this->db->where('status', 1);
        $res = $this->db->get();
    	return	$data = $res->result_array();
        
    }
    
    public function product_details($user_id, $product_id , $country_id)
    {
        $data = [];
        
        $this->db->select('p.product_id,p.country, p.user_id, concat(u.first_name, " ", u.last_name) as username, IFNULL(CONCAT("'.SITE_URL.'uploads/users/", u.image),"") as user_image, 
        u.mobile, u.created_time as user_created_time, p.name, p.category_id, p.sub_category_id, p.price, p.description, pi.image as display_image, p.currency, p.location, p.latitude, 
        p.longitude, c.name as category, IFNULL(s.name, "") as state, IFNULL(ci.name, "") as city, IFNULL(a.name, "") as area, p.certified, p.is_new, p.status, p.created_time, p.is_sold');
        $this->db->from('product p');
        $this->db->join('category c', 'c.category_id = p.category_id');
        $this->db->join('product_images pi', 'pi.product_id = p.product_id');
        $this->db->join('sub_category sc', 'sc.sub_category_id = p.sub_category_id', 'left');
        $this->db->join('user u', 'u.user_id = p.user_id');
        $this->db->join('state s', 's.state_id = p.state_id', 'left');
        $this->db->join('city ci', 'ci.city_id = p.city_id', 'left');
        $this->db->join('area a', 'a.area_id = p.area_id', 'left');
        if($country_id)
        {
            $this->db->where('p.country', $country_id);
        }
        $this->db->where('p.product_id', $product_id);
        $this->db->where_in('p.status', [0, 1]);
        //$this->db->where('p.status!=', 0);
        // $this->db->or_where('p.status!=', 2);
        // $this->db->where('p.status', 1);
        // $this->db->or_where('p.status', 0); //new added added on 2/21/24
        //$this->db->order_by('p.product_id','DESC');//new added on 2/21/24
         $this->db->order_by('p.product_id', 'DESC');
        $this->db->group_by('p.product_id');
        $res = $this->db->get();
		$data = $res->result_array();
		//print_r($this->db->last_query());die;
		foreach($data as $key => $row)
		{
		    $is_wishlist = $this->Common_model->get_value('wishlist', ['product_id' => $row['product_id'], 'user_id' => $user_id, 'status' => 1], 'wishlist_id');
		    $data[$key]['is_wishlist'] = $is_wishlist!=""?"TRUE":"FALSE";
		    
		     $is_report = $this->Common_model->get_value('report_ad', ['product_id' => $row['product_id'], 'user_id' => $user_id, 'status' => 1], 'id');
		    $data[$key]['is_report'] = $is_report!=""?"TRUE":"FALSE";
		    
		    $data[$key]['wishlist_count'] = count($this->Common_model->get_data('wishlist', ['product_id' => $row['product_id'],'status' => 1], 'wishlist_id'));
		    //$data[$key]['views_count'] = count($this->Common_model->get_data('product_views', ['product_id' => $row['product_id']], 'view_id'));old
		    $que = $this->db->get_where('product_views', ['product_id' => $row['product_id']])->result();
		    $data[$key]['views_count'] = count($que);
		    //print_r($this->db->last_query());
		    $data[$key]['unread_count'] = count($this->Common_model->get_data('chat_responses', ['product_id' => $row['product_id'],'sender_id' => $user_id,'is_read' =>'0'], 'response_id'));
		  //  
		    
		    $this->db->select('image_id, image');
		    $this->db->from('product_images');
		    $this->db->where('product_id', $row['product_id']);
		    $this->db->where('status', 1);
		    $this->db->or_where('status', 0); //added on 2/21/24
		    $res1 = $this->db->get();
		    $data[$key]['images'] = $res1->result_array();
		    
		    $this->db->select('cf.field_id, cf.name as field, cd.data');
		    $this->db->from('custom_fields cf');
		    $this->db->join('custom_data cd', 'cd.field_id = cf.field_id');
		    $this->db->where('cd.product_id', $row['product_id']);
		    $res1 = $this->db->get();
		    $data[$key]['custom_data'] = $res1->result_array();
		    
            $this->db->select('p.product_id,p.country,u.mobile, p.name, p.description, p.price, pi.image as display_image, p.currency, p.location, p.latitude, p.longitude, c.name as category, 
            sc.name as sub_category, IFNULL(s.name, "") as state, IFNULL(ci.name, "") as city, IFNULL(a.name, "") as area, p.certified, p.is_new, p.status, p.created_time, p.is_sold');
            $this->db->from('product p');
            $this->db->join('category c', 'c.category_id = p.category_id');
            $this->db->join('product_images pi', 'pi.product_id = p.product_id');
            $this->db->join('sub_category sc', 'sc.sub_category_id = p.sub_category_id', 'left');
            $this->db->join('user u', 'u.user_id = p.user_id');
            $this->db->join('state s', 's.state_id = p.state_id', 'left');
            $this->db->join('city ci', 'ci.city_id = p.city_id', 'left');
            $this->db->join('area a', 'a.area_id = p.area_id', 'left');
            if($country_id)
            {
                $this->db->where('p.country', $country_id);
            }
            //$this->db->where('p.category_id', $row['category_id']);
            $this->db->where('p.sub_category_id', $row['sub_category_id']);
            $this->db->where('p.user_id!=', $user_id);
            $this->db->where('p.product_id!=', $product_id);
            $this->db->where('p.status', 1);
            //$this->db->or_where('p.status', 0); //added on 2/21/24
            $this->db->group_by('p.product_id');
            $this->db->order_by('p.product_id','DESC');
            $this->db->limit(3);
            $res2 = $this->db->get();
            $data2 = $res2->result_array();
            //print_r($this->db->last_query());die;
            foreach($data2 as $key2 => $row2)
    		{
    		    $query = $this->db->get_where('product_views', ['product_id' => $row2['product_id']])->result();
    		    
    		    $is_wishlist = $this->Common_model->get_value('wishlist', ['product_id' => $row2['product_id'], 'user_id' => $user_id, 'status' => 1], 'wishlist_id');
    		    $data2[$key2]['views_count'] = count($query); // this new line was added on 11/28/23
    		    $data2[$key2]['is_wishlist'] = $is_wishlist!=""?"TRUE":"FALSE";
    		    
    		    $is_report = $this->Common_model->get_value('report_ad', ['product_id' => $row['product_id'], 'user_id' => $user_id, 'status' => 1], 'id');
		        $data[$key]['is_report'] = $is_report!=""?"TRUE":"FALSE";
    		}
		    
		    $data[$key]['related_ads'] = $data2;
		}
		
		return $data;
    }
    
    public function get_chat_data($user_id)
    {
        $data = [];
        
        $where = "(c.sender_id = $user_id OR c.receiver_id = $user_id) AND c.status = 1";
       // $where = "(c.sender_id = $receiver_id OR c.receiver_id = $user_id AND c.sender_id = $user_id OR c.receiver_id = $receiver_id) AND product_id = $product_id AND c.status = 1";
        
        $this->db->select('c.sender_id,c.receiver_id,c.chat_id, c.message, c.is_read, c.datetime, c.status, concat(u.first_name, " ", u.last_name) as username, p.name as title,p.country, p.product_id, p.price, p.user_id as recipient_id,
        IFNULL(CONCAT("'.SITE_URL.'uploads/products/", p.display_image),"") as product_image, IFNULL(CONCAT("'.SITE_URL.'uploads/users/", u.image),"") as user_image');
        $this->db->from('chat c');
        $this->db->join('user u', 'u.user_id = c.sender_id');
        $this->db->join('product p', 'p.product_id = c.product_id');
        $this->db->where($where);
        $this->db->order_by('datetime', 'DESC');
        $res = $this->db->get();
	    $data = $res->result_array();
	   // print_r($this->db->last_query()); die;
		foreach($data as $key1 => $row1)
	    { 
	        if($user_id == $row1['recipient_id']) { $recipient_id = $user_id;  } else{ $recipient_id = $row1['recipient_id']; }
            //$recipient_id = $row1['sender_id'];
            $sql = 'SELECT `user`.`user_id` as receiver_id,concat(user.first_name, " ", user.last_name) as receivername, IFNULL(CONCAT("'.SITE_URL.'uploads/users/", user.image),"") as receiver_image, created_time as user_created_time
                FROM `user`
                WHERE `user_id` = '.$recipient_id.' ';
                $res1 = $this->db->query($sql);
                $data[$key1]['receiver_details'] = $res1->result_array();
            $data[$key1]['unread_count'] = count($this->Common_model->get_data('chat_responses', ['chat_id' => $row1['chat_id'],'receiver_id'=>$user_id,'is_read' =>'0'], 'response_id'));
          //print_r($this->db->last_query()); die;
           // if($user_id == $row1['receiver_id'])
	           //$data[$key1]['display_name'] =$row1['username']; //}else { $data[$key1]['display_name'] =$row1['username'];  }
	    } 
	    	//die;	return $res->result_array();
    	return $data;
    }
    
    public function get_chat_responses($user_id, $receiver_id, $product_id)
    {
        $data = [];
        
        //$where = "(c.sender_id = $user_id OR c.receiver_id = $user_id) AND product_id = $product_id AND c.status = 1";
       // $where = "(c.sender_id = $receiver_id OR c.receiver_id = $user_id AND c.sender_id = $user_id OR c.receiver_id = $receiver_id) AND product_id = $product_id AND c.status = 1";
        $where = "(c.sender_id = $user_id AND c.receiver_id = $receiver_id  OR c.sender_id = $receiver_id AND c.receiver_id = $user_id ) AND product_id = $product_id AND c.status = 1";
        
        $this->db->select('c.chat_id');
        $this->db->from('chat c');
        $this->db->where($where);
        $res = $this->db->get();
        $data1 = $res->row_array();
		$chat_id = $data1['chat_id'];
        //print_r($this->db->last_query()); die;
	    $this->db->select('c.chat_id, c.message, c.sender_id, c.receiver_id, c.datetime, concat(u.first_name, " ", u.last_name) as username,
	    IFNULL(CONCAT("'.SITE_URL.'uploads/users/", u.image),"") as user_image, IFNULL(CONCAT("'.SITE_URL.'uploads/chat_images/", c.attachment),"") as attachemnt,c.is_read');
        $this->db->from('chat_responses c');
        $this->db->join('user u', 'u.user_id = c.sender_id');
        $this->db->where('c.chat_id', $chat_id);
        $this->db->order_by('datetime');
        $res1 = $this->db->get();
	    $data = $res1->result_array();
	    //	 print_r($this->db->last_query()); die;
	    foreach($data as $key1 => $row1)
	    {
	        $data[$key1]['type'] = ($row1['sender_id'] == $user_id) ? "Outgoing" : "Incoming";
	    }
		
		return $data;
    }
    ////
      public function pro_name_search_suggestions($search_param, $pagination, $search)
    {
        

         $data = [];
        
        $this->db->distinct();
        $this->db->select('p.product_id as id, p.name as value, sc.name as sub_category');
        if($search['latitude'] && $search['longitude'])
        {
            $this->db->select('round( 
                ( 6371 * acos( least(1.0,  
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
        $this->db->where('p.sub_category_id', $search['sub_category_id']);
        //$this->db->where('p.status!=', 0); 
         $this->db->where('p.status', 1);
       // $this->db->or_where('p.status!=', 2);
        $this->db->group_by('id');
        if($search['latitude'] && $search['longitude'])
        {
            $this->db->having('distance <= ', 300);
        }
        if($search['city_id'])
        {
            $this->db->where('p.city_id', $search['city_id']);
        }
        $query1 = $this->db->get_compiled_select();

        if($pagination['per_page'])
        {
            $limit = ' LIMIT '.$pagination['offset'].', '.$pagination['per_page'].' ';
            
            $res = $this->db->query($query1 .$limit);
        }
        else
        {
            $res = $this->db->query($query1);
        }
      //  print_r($this->db->last_query());   die;
        return $res->result_array();

    }
    public function get_fcm($receiver_id)
    {
        
        $this->db->select('concat(u.first_name, " ", u.last_name) as username, IFNULL(CONCAT("'.SITE_URL.'uploads/users/", u.image),"") as user_image, u.mobile, ud.device_id,ud.device_token,ud.device_type');
        $this->db->from('user u');
        $this->db->join('user_devices ud', 'ud.user_id = u.user_id');
        $this->db->where('u.user_id', $receiver_id);
        $this->db->where('u.status!=', 0);
        $this->db->order_by('ud.user_device_id', 'DESC'); 
        $this->db->limit(1);
        $res = $this->db->get();
    	return	$data = $res->result_array();
    }
     public function app_version_details()
    {
        $this->db->select('*');
        $this->db->from('app_versions');
        $this->db->where('status=', 1);
        $this->db->limit(1);       
        $this->db->order_by('version_id');

        $res = $this->db->get(); 
		return $res->result_array();
    }
    public function get_where_data($chat_id,$sender_id)
    {
        $this->db->select('*');
        $this->db->from('chat_responses');
        $this->db->where('chat_id =', $chat_id);
      //  $this->db->where('sender_id!=', $sender_id);
        $this->db->where('receiver_id =', $sender_id);
        $this->db->where('is_read =', '0');
        $res = $this->db->get();
    //	return	$data = $res->result_array();
    if($res->num_rows() > 0)
        {
           $data = $res->result_array();
        }
        else $data = 0;
        return $data;
    }
    ////
    public function skip_products( $limit = "", $search,$pagination)
    {
        $data = [];
        
        $this->db->select('p.product_id, u.mobile, p.name, p.description, p.price, p.display_image, p.currency, p.location, p.latitude, p.longitude, c.name as category, 
        sc.name as sub_category, IFNULL(s.name, "") as state, IFNULL(ci.name, "") as city, IFNULL(a.name, "") as area, p.certified, p.is_new, p.status, p.created_time, 
        p.is_sold, 10 as views_count');
        
        if($search['latitude'] && $search['longitude'])
        {
            $this->db->select('round( 
                ( 6371 * acos( least(1.0,  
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
        //$this->db->where('p.user_id!=', $user_id);
        //$this->db->where('p.status!=', 0);
         $this->db->where('p.status', 1);
       // $this->db->or_where('p.status!=', 2);
        $this->db->where('p.is_sold =', 0);
        $this->db->group_by('p.product_id');
        $this->db->order_by('p.created_time', 'DESC');
        if($search['latitude'] && $search['longitude'])
        {
            $this->db->having('distance <= ', 150);
        }
        if($pagination['per_page'])
            $this->db->limit($pagination['per_page'], $pagination['offset']);
        if($limit!="")
            $this->db->limit($limit);
        $res = $this->db->get(); //print_r($this->db->last_query());   die;
        $data = $res->result_array();
        
      /*  foreach($data as $key => $row)
		{
		    $is_wishlist = $this->Common_model->get_value('wishlist', ['product_id' => $row['product_id'], 'user_id' => $user_id, 'status' => 1], 'wishlist_id');
		    $data[$key]['is_wishlist'] = $is_wishlist!=""?"TRUE":"FALSE";
		}*/
		
		return $data;
    }
     public function price_range_filter($country,$price_range_from, $price_range_to,$pagination,$category_id,$sub_category_id)
    {
        
        $this->db->distinct();
      //  $this->db->select('p.product_id as id, p.name as value, c.name as category,sc.name as sub_category');
        
        
         $this->db->select('p.product_id as product_id,COUNT(product_views.product_id) as views_count, u.mobile, p.country,p.name, p.description, p.price, p.display_image, p.currency, p.location, p.latitude, p.longitude, c.name as category, 
        sc.name as sub_category, IFNULL(s.name, "") as state, IFNULL(ci.name, "") as city, IFNULL(a.name, "") as area, p.certified, p.is_new, p.status, p.created_time, 
        p.is_sold');
        $this->db->from('product p');
        $this->db->join('product_views', 'p.product_id = product_views.product_id', 'left');
        $this->db->join('category c', 'c.category_id = p.category_id','left');
        $this->db->join('sub_category sc', 'sc.sub_category_id = p.sub_category_id', 'left');
        $this->db->join('user u', 'u.user_id = p.user_id');
        $this->db->join('state s', 's.state_id = p.state_id', 'left');
        $this->db->join('city ci', 'ci.city_id = p.city_id', 'left');
        $this->db->join('area a', 'a.area_id = p.area_id', 'left');
        if($country)
        {
            $this->db->where('p.country',$country);
        }
        $this->db->where('p.category_id', $category_id);
        $this->db->where('p.sub_category_id', $sub_category_id);
        $this->db->where("p.price BETWEEN '$price_range_from' AND '$price_range_to'");
        //$this->db->where('p.status!=', 0); 
         $this->db->where('p.status', 1);
       // $this->db->or_where('p.status!=', 2);
        $this->db->group_by('p.product_id');
        if($pagination['per_page'] && $pagination['offset'])
        {
            $this->db->limit($pagination['per_page'], $pagination['offset']);
        }
        
        $res = $this->db->get(); 
       //print_r($this->db->last_query());   die;
        return $res->result_array();

    }
    
    public function seller_products($seller_id, $user_id, $limit = "", $pagination)
    {
        $data = [];
        
        $this->db->select('p.product_id, u.mobile,p.country,u.state as user_state, p.name, p.price, IFNULL(p.display_image, "") as display_image, p.description, p.currency, p.location, p.latitude, p.longitude, c.name as category, 
        sc.name as sub_category, IFNULL(s.name, "") as state, IFNULL(ci.name, "") as city, IFNULL(a.name, "") as area, p.certified, p.is_new, p.status, p.created_time, p.is_sold, 10 as views_count');
        $this->db->from('product p');
        $this->db->join('category c', 'c.category_id = p.category_id');
        $this->db->join('sub_category sc', 'sc.sub_category_id = p.sub_category_id', 'left');
        $this->db->join('user u', 'u.user_id = p.user_id');
        $this->db->join('state s', 's.state_id = p.state_id', 'left');
        $this->db->join('city ci', 'ci.city_id = p.city_id', 'left');
        $this->db->join('area a', 'a.area_id = p.area_id', 'left');
        $this->db->where('p.user_id', $seller_id);
        //$this->db->where('p.status!=', 0);
       // $this->db->or_where('p.status!=', 2);
        $this->db->where('p.status', 1);
        $this->db->group_by('p.product_id');
        $this->db->order_by('p.created_time', 'DESC');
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
		    
		    $data[$key]['wishlist_count'] = count($this->Common_model->get_data('wishlist', ['product_id' => $row['product_id'],'user_id' => $user_id,'status' => 1], 'wishlist_id'));
		    $data[$key]['views_count'] = count($this->Common_model->get_data('product_views', ['product_id' => $row['product_id']], 'view_id'));
		}
		
		return $data;
    }
    
    public function get_india_donations_list()
    {
        $this->db->select('donate.*,user.country,concat(user.first_name, " ", user.last_name) as name,(category.name) as category_name, (sub_category.name) as sub_category_name');
        $this->db->from('donate');
        $this->db->join('user', 'user.user_id = donate.user_id');
        $this->db->join('category', 'category.category_id = donate.category_id');
        $this->db->join('sub_category ', 'sub_category.sub_category_id = donate.subcategory_id');
        $this->db->where('user.country', 1);
        $this->db->order_by('donate.donate_id ', 'desc');
        return $this->db->get()->result_array();
    }
    
    public function get_uae_donations_list()
    {
        $this->db->select('donate.*,user.country,concat(user.first_name, " ", user.last_name) as name,(category.name) as category_name, (sub_category.name) as sub_category_name');
        $this->db->from('donate');
        $this->db->join('user', 'user.user_id = donate.user_id');
        $this->db->join('category', 'category.category_id = donate.category_id');
        $this->db->join('sub_category ', 'sub_category.sub_category_id = donate.subcategory_id');
        $this->db->where('user.country', 2);
        $this->db->order_by('donate.donate_id ', 'desc');
        return $this->db->get()->result_array();
    }
    
    public function get_most_viewed_products($user_id,$country) 
    {
        // Select the product_id and count the views from the product_views table
        $this->db->select('product.*, COUNT(product_views.product_id) as views_count,pi.image as display_image,user.user_id,user.country');
        $this->db->from('product');
        $this->db->join('product_views', 'product.product_id  = product_views.product_id', 'left');
        $this->db->join('product_images pi', 'pi.product_id = product.product_id');
        $this->db->join('user', 'user.user_id  = product.user_id', 'left');
        $this->db->where('product.country',$country);
        $this->db->where('product.status', 1);
        $this->db->where('product.is_sold =', 0);
        //$this->db->group_by(array('product.product_id', 'product_views.user_id')); removed by anil 01-12-2023
        $this->db->group_by('product.product_id');
        //$this->db->order_by('product.product_id', 'DESC');
        $this->db->order_by('views_count', 'DESC');
       // $this->db->limit($limit);

        $query = $this->db->get()->result_array();
        
        foreach($query as $key => $row)
		{
            //print_r($row['product_id']);die;
		    $is_wishlist = $this->Common_model->get_value('wishlist', ['product_id' => $row['product_id'], 'user_id' => $user_id, 'status' => 1], 'wishlist_id');
		    $query[$key]['is_wishlist'] = $is_wishlist!=""?"TRUE":"FALSE";
		}
		
		return $query;  
    }
    
    public function delete_record_by_user_id($user_id) {
        $this->db->where('user_id', $user_id);
        $this->db->delete('notifications');
        
        // Check if any rows were affected
        return $this->db->affected_rows() > 0;
    }
    
    function send_email($to,$subject = "---", $body,$cc=NULL,$from='support@tradex.market',$from_name='TradeX', $bcc=NULL, $replyto=NULL,  $attachments=[])
    {
        
        $password = 'ygqx yzea ngus crpg'; //tradex password
        
        $ci = & get_instance();
        $ci->load->helper('email');
        $ci->load->library('email');
        
        $config['protocol'] = 'smtp';
        $config['smtp_host'] 	= "ssl://smtp.gmail.com";
        $config['smtp_port'] = '465';
        $config['smtp_timeout'] = '7';
        $config['smtp_user'] 	= $from; 
		$config['smtp_pass'] 	= $password;
        $config['charset'] = 'utf-8';
        $config['newline'] = "\r\n";
        $config['mailtype'] = 'html'; // or html
        $config['validation'] = TRUE; // bool whether to validate email or not
        $config['wordwrap'] = TRUE;
    
        $ci->email->initialize($config);
        $email_object = $ci->email;
    //print_r($email_object);die;
        $email_object->from($from,$from_name);
        $email_object->to($to);
        $email_object->cc($cc);
        $email_object->subject($subject);
        $email_object->message($body);
        $email_object->bcc($bcc);
        $email_object->reply_to($replyto);
        
        if(count($attachments)>0){
            foreach($attachments as $temp_name=>$path){
                $email_object->attach($path, 'attachment',$temp_name);
            }
        }
        $status = $email_object->send();
       
        return $status;
        echo $ci->email->print_debugger();
        $email_object->clear(TRUE);
    }
    
    public function delete_user($user_id) 
    {
       
        //$tables = ['user', 'user_devices', 'product', 'donate'];
        $tables = array('user', 'user_devices', 'product', 'donate');
        $this->db->where('user_id', $user_id);
        $this->db->delete($tables);

    }
}