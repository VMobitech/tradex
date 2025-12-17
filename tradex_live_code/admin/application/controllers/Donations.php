<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Donations extends CI_Controller {

	public  function __construct() 
	{
        parent::__construct();
        $this->load->model('User_model');
	}
	
	public function get_donations_details()
	{
	    $data['parent_page'] = 'Donations';
		$data['cur_page'] = 'Donations';
		$data['page_title'] = "TradeX Admin | Donations";
	    $data['donations'] = $this->User_model->get_india_donations_list();
	    $data['uae_donations'] = $this->User_model->get_uae_donations_list();
	   // print_r($data['uae_donations']);die;
	    $this->load->view('donations',$data);
	}
	
	public function get_donationsById()
   {
        $donate_id = $this->input->post('donate_id');
        $NoImageFound = SITE_URL.'uploads/products/NoImageFound.png'; // Define the default image path
    
        $donation_data = $this->db->get_where('donate', array('donate_id' => $donate_id))->result();
        // print_r($donation_data);die;
        // $this->db->select('donate.*,user.country,concat(user.first_name, " ", user.last_name) as name,(category.name) as category_name, (sub_category.name) as sub_category_name');
        // $this->db->from('donate');
        // $this->db->join('user', 'user.user_id = donate.user_id');
        // $this->db->where('donate.donate_id', $donate_id);
        // $this->db->order_by('donate.donate_id ', 'desc');
        // $donation_data = $this->db->get()->result();
         
    
        foreach ($donation_data as $row) 
        {
            
            $pics = json_decode($row->images, true);
            echo "<div style='display:flex; flex-wrap: wrap;'>";
            if ($pics != "") {
                foreach ($pics as $photo) 
                {
                    echo '<div style="display:flex; align-items: center;"> <div style="margin: 10px;"><img src="' . SITE_URL . 'uploads/donates/' . $photo . '" width="108px" height="100px" style="display:flex;margin-left: auto;margin-right: auto;" class="img-circle"></div></div>';
                }
            } else {
                echo "<img  src='$NoImageFound'  width='108px' height='100px' style='display: block;margin-left: auto;margin-right: auto;' class='img-circle'/>";
            }
            echo "</div>";
            echo "<br>";
            echo "<table class='table table-bordered'>
                    <tbody>
                        <tr>
                            <tr>
            				   <td style='width: 100px;'><b>Description </b></td><td style='word-break: break-all;'>$row->description</td>
            				</tr>
        			        <tr>
        			           <td><b>Address</b></td><td style='word-break: break-all;'>$row->delivery_address</td>
        			        </tr>
                        </tr>
                    </tbody>
                </table>";
        }
   }
   
   public function delete_donation($id)
   {
       $donate_id = $id;
       
       $this->db->where('donate_id', $donate_id);
       $this->db->delete('donate');
       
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
                <strong>Success!</strong> Record Deleted successfully! </div>');
        }
		redirect(SITE_URL.'donations');
   }
	
}
?>