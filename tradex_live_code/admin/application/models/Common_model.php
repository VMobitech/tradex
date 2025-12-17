<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Common_model extends CI_Model {

	function insert_data($table, $data) 
    {
        $result = $this->db->insert($table, $data);

        return $this->db->insert_id();
    }

    function insert_batch_data($table, $data)
    {
        $result = $this->db->insert_batch($table, $data);

        return $result;
    }

    function get_data($table, $where, $select = '', $order_field = "", $order="ASC", $type = 1) 
    {
        $this->db->select($select);
        if($order_field!="")
            $this->db->order_by($order_field, $order);
        $query = $this->db->get_where($table, $where);
        $last_query=$this->db->last_query();
        
        if($query)
        {
            if($type == 1) 
            {
                return $query->result_array();
            } 
            else 
            {
                return $query->result();
            }
        }

        return null;
    }

    function get_value($table, $where = [], $column) 
    {
        $query = $this->db->get_where($table, $where);

        if($query)
        {
            $row = $query->row();

            if(isset($row))
            {
                return $row->$column;
            }
        }

        return null;
    }

    function update_data($table, $data, $where = [])
    {
        $this->db->update($table, $data, $where);
        $res = $this->db->affected_rows();
        if($res != 0)
        {
            return 1;
        }
        else
        {
            return 0;
        }
    }
    
    function delete_record($table, $where = [])
    {
        $this->db->where($where);
        $this->db->delete($table);
        $res = $this->db->affected_rows();
        if($res != 0)
        {
            return 1;
        }
        else
        {
            return 0;
        }
    }
    
    function is_update_exp_date_vendor($data)
	{
	    extract($data);
	    $this->db->where('user_id', $user_id);
        $this->db->update($table_name, array('sub_exp_date' => $sub_exp_date,'sub_plan_id'=>$sub_plan_id,'subscription_status'=>$subscription_status,'sub_date'=>$sub_date));
        return true;
	}

}