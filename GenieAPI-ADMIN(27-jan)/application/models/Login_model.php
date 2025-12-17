<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');



class Login_model extends CI_Model 

{

	public function loginCheck($username = 0, $password = 0)

	{

		$this->db->select('admin_id');

		$this->db->from('admin');

		$this->db->where('username',$username);

		$this->db->where('password',$password);

		$res = $this->db->get();
		
		if($res->num_rows() > 0)

		{

			$data = $res->row_array();

			$ret = $data['admin_id'];

		}

		else $ret = 0;

		return $ret;

	}



	public function getUserDetails($user_id = 0)

	{

		$this->db->select('*');

		$this->db->from('admin');

		$this->db->where('admin_id',$user_id);

		$res = $this->db->get();

		if($res->num_rows() > 0)

		{

			$ret = $res->row_array();

		}

		else $ret = array('username' => '');

		return $ret;

	}



	public function is_usernameExist($username)

	{		

		$this->db->select();

		$this->db->where('username',$username);

		$query = $this->db->get('admin');

		return ($query->num_rows()>0)?1:0;

	}



	public function checkOldPassword($password, $user_id)
	{

		$this->db->select();

		$this->db->where('admin_id',$user_id);

		$this->db->where('password',($password));

		$query = $this->db->get('admin');

		return ($query->num_rows()>0)?1:0;

	}

}