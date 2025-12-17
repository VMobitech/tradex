<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Home extends CI_Controller {

	public  function __construct() 
	{
        parent::__construct();
        $this->load->model('Login_model');
        $this->load->model('Charges_model');
	}

	public function index()
	{
		$data['parent_page'] = 'home';
		$data['cur_page'] = 'home';
		$data['page_title'] = 'TradeX Admin | Home';
		
		$sql = "SELECT
			   (SELECT count(product.product_id) from product WHERE country != 0) as product_count,
			   (SELECT count(product.deal) from product where product.deal=1) as deal_count,
			   (SELECT count(category.category_id) from category ) as category,
			   (SELECT count(sub_category.sub_category_id) from sub_category ) as sub_category,
			   (SELECT count(*) FROM product where product.is_sold=1 )AS sold_items,
			   (SELECT count(*) FROM product where product.is_sold=0 )AS unsold_items,
			   (SELECT COUNT(DISTINCT user_id) FROM user WHERE user.sub_plan_id != 0) AS subscribed_users";
		$res = $this->db->query($sql);
		$data['count'] = $res->result_array();

	   $data['state_count'] = $this->Charges_model->state_count();
	   $data['category_count'] = $this->Charges_model->category_products_count();
       // Get count of distinct users who have uninstalled the app
       $data['uninstall_users_count'] = $this->db
            ->select('DISTINCT(user_devices.user_id)')  // Fixed DISTINCT syntax with parentheses
            ->from('user_devices')
            ->join('user', 'user.user_id = user_devices.user_id', 'inner')
            ->where('user_devices.is_uninstalled', 'Yes')
            ->get()
            ->num_rows();

                                                 
        // Get count of active users with non-uninstalled devices
        $data['active_users_count'] = $this->db->select('DISTINCT(user_devices.user_id)')  // Fixed DISTINCT syntax
                                                ->from('user_devices')
                                                ->join('user', 'user.user_id = user_devices.user_id', 'inner')
                                                ->where([
                                                    'user_devices.is_uninstalled' => 'No',
                                                    'user.status' => 1
                                                ])
                                                ->get()
                                                ->num_rows();


                    
                                        
        //total users                              
        $this->db->select('DISTINCT(user.user_id)')
                 ->from('user')
                 ->join('user_devices', 'user.user_id = user_devices.user_id','inner');
        $query = $this->db->get();
        $data['users_count'] = $query->num_rows();  
        
        $this->db->select('user.user_id')
                 ->from('user')
                 ->join('user_devices', 'user.user_id = user_devices.user_id')
                 ->where('user_devices.is_uninstalled', 'Yes')
                 ->where('user.status', 2);
        $query = $this->db->get();
        $data['block_count'] = $query->num_rows();  
        

	   $this->load->view('home',$data);
	}
	
	public function get_latest_users()
	{
	      $data = $this->Charges_model->get_latest_users(5);
	      echo json_encode($data);
	}
	
	public function get_latest_products()
	{
	      $data = $this->Charges_model->get_latest_products(5);
	      echo json_encode($data);
	}
	
// 	public function get_category_counts() 
// 	{
//         $start_dateproduct = $this->input->get('start_dateproduct');
//         $end_dateproduct = $this->input->get('end_dateproduct');
    
//         // Check if start_dateproduct and end_dateproduct are empty, if so, remove the time filter
//         $time_filter = '';
//         if (!empty($start_dateproduct) && !empty($end_dateproduct)) {
//             $time_filter = "AND product.created_time >= '$start_dateproduct 00:00:00' AND product.created_time <= '$end_dateproduct 23:59:59'";
//         }
    
//         $query = $this->db->query("
//             SELECT 
//                 category.category_id, 
//                 category.name AS category_name, 
//                 COALESCE(COUNT(product.product_id), 0) AS product_count 
//             FROM 
//                 category 
//             LEFT JOIN 
//                 product ON category.category_id = product.category_id 
//             WHERE 
//                 1=1 $time_filter
//             GROUP BY 
//                 category.category_id, 
//                 category.name;
//         ");
    
//         $result = $query->result_array(); 
    
//         header('Content-Type: application/json');
//         echo json_encode($result);
//     }
    
    public function get_category_counts()
    {
        $start_dateproduct = $this->input->get('start_dateproduct');
        $end_dateproduct = $this->input->get('end_dateproduct');
    
        $current_date = date('Y-m-d'); // Get the current date in YYYY-MM-DD format
        $current_time = date('H:i:s'); // Get the current time in HH:MM:SS format
    
        $time_filter = '';
        if (!empty($start_dateproduct) && !empty($end_dateproduct)) {
            if ($end_dateproduct == $current_date) {
                // If end date is today, include data up to the current time
                $time_filter = "AND product.created_time >= '$start_dateproduct 00:00:00' AND product.created_time <= '$current_date $current_time'";
            } else {
                // Otherwise, include data up to 23:59:59 of the end date
                $time_filter = "AND product.created_time >= '$start_dateproduct 00:00:00' AND product.created_time <= '$end_dateproduct 23:59:59'";
            }
        }
    
        $query = $this->db->query("
            SELECT 
                category.category_id, 
                category.name AS category_name, 
                COALESCE(SUM(CASE WHEN product.country = 2 THEN 1 ELSE 0 END), 0) AS product_count_UAE,
                COALESCE(SUM(CASE WHEN product.country != 2 THEN 1 ELSE 0 END), 0) AS product_count_India
            FROM 
                category 
            LEFT JOIN 
                product ON category.category_id = product.category_id 
            WHERE 
                1=1 $time_filter
            GROUP BY 
                category.category_id,
                category.name;
        ");
        
    
        $result = $query->result_array(); 
    
        header('Content-Type: application/json');
        echo json_encode($result);
    }

 
// 	public function get_bar_users()
// 	{
//         $start_date = $this->input->get('start_date');
//         $end_date = $this->input->get('end_date');
    
//         $current_date = date('Y-m-d'); // Get the current date in YYYY-MM-DD format
//         $current_time = date('H:i:s'); // Get the current time in HH:MM:SS format
    
//         $time_filter = '';
//         if (!empty($start_date) && !empty($end_date)) {
//             if ($end_date == $current_date) {
//                 // If end date is today, include data up to the current time
//                 $time_filter = "AND created_time >= '$start_date 00:00:00' AND created_time <= '$current_date $current_time'";
//             } else {
//                 // Otherwise, include data up to 23:59:59 of the end date
//                 $time_filter = "AND created_time >= '$start_date 00:00:00' AND created_time <= '$end_date 23:59:59'";
//             }
//         }
    
//         $query = $this->db->query("
//             SELECT 
//                 state, 
//                 SUM(CASE WHEN country = 2 THEN 1 ELSE 0 END) AS UAE_users_count,
//                 SUM(CASE WHEN country = 1 THEN 1 ELSE 0 END) AS India_users_count
//             FROM 
//                 user 
//             WHERE 
//                 1=1 $time_filter
//             GROUP BY 
//                 state
//         ");
//         $result = $query->result_array(); 
    
//         header('Content-Type: application/json');
//         echo json_encode($result);
//     }

        public function get_bar_users() 
        {
                $start_date = $this->input->get('start_date');
                $end_date = $this->input->get('end_date');
            
                $time_filter = '';
                if (!empty($start_date) && !empty($end_date)) 
                {
                    // If end date is provided, include data within the date range
                    $time_filter = "AND created_time BETWEEN '$start_date 00:00:00' AND '$end_date 23:59:59'";
                }
            
                // Query to get the total count of users from India
                $queryIndia = $this->db->query("
                    SELECT 
                        COUNT(*) AS India_users_count
                    FROM 
                        user 
                    WHERE 
                        country = 1 AND status=1 $time_filter
                ");
                $resultIndia = $queryIndia->row_array();
                $totalIndiaCount = $resultIndia['India_users_count'];
            
                // Query to get the total count of users from UAE
                $queryUAE = $this->db->query("
                    SELECT 
                        COUNT(*) AS UAE_users_count
                    FROM 
                        user 
                    WHERE 
                        country = 2 AND status=1 $time_filter
                ");
                $resultUAE = $queryUAE->row_array();
                $totalUAECount = $resultUAE['UAE_users_count'];
            
                $query = $this->db->query("SELECT 
                    state, 
                    SUM(CASE WHEN country = 2 THEN 1 ELSE 0 END) AS UAE_users_count,
                    SUM(CASE WHEN country != 2 THEN 1 ELSE 0 END) AS India_users_count
                FROM 
                    user 
                WHERE 
                    1=1 $time_filter
                GROUP BY 
                    state
                ");
            
                // Get the query result as an array
                $result = $query->result_array(); 
            
                // Send the query result along with total counts of users from India and UAE as JSON response
                $response = array(
                    'totalIndiaCount' => $totalIndiaCount,
                    'totalUAECount' => $totalUAECount,
                    'stateData' => $result
                );
            
                header('Content-Type: application/json');
                echo json_encode($response);
    }
            
    public function age_gender_distribution() {
    $start_dateage = $this->input->get('start_dateage');
    $end_dateage = $this->input->get('end_dateage');

    // Define current date and time
    $current_date = date('Y-m-d'); // Get the current date in YYYY-MM-DD format
    $current_time = date('H:i:s'); // Get the current time in HH:MM:SS format

    // Initialize time filter
    $time_filter = '';
    if (!empty($start_dateage) && !empty($end_dateage)) {
        if ($end_dateage == $current_date) {
            // If end date is today, include data up to the current time
            $time_filter = "AND user.created_time >= '$start_dateage 00:00:00' AND user.created_time <= '$current_date $current_time'";
        } else {
            // Otherwise, include data up to 23:59:59 of the end date
            $time_filter = "AND user.created_time >= '$start_dateage 00:00:00' AND user.created_time <= '$end_dateage 23:59:59'";
        }
    }

    // Fetch user data from the database including date of birth and gender
    $query = $this->db->query("
        SELECT dob, gender
        FROM user
        WHERE 1=1 $time_filter
    ");
    $userData = $query->result();

    // Define age group categories
    $ageGroups = array(
        '0-18',
        '19-25',
        '26-35',
        '36-45',
        '46-60',
        '60 and above',
        'Invalid DOB'
    );

    // Initialize user count for each age group and gender
    $userCounts = array_fill(0, count($ageGroups), array('Male' => 0, 'Female' => 0, 'Other' => 0));

    // Calculate ages and group users into age categories and gender
    $currentDate = new DateTime();
    foreach ($userData as $user) {
        // Check if DOB is all zeroes or invalid
        if ($user->dob == '0000-00-00') {
            $userCounts[6][$user->gender]++; // Increment count for invalid DOB and specific gender
            continue; // Skip to the next user
        }

        $dob = new DateTime($user->dob);
        $age = $dob->diff($currentDate)->y;

        // Determine age group and increment count for the corresponding gender
        if ($age <= 18) {
            $userCounts[0][$user->gender]++;
        } elseif ($age <= 25) {
            $userCounts[1][$user->gender]++;
        } elseif ($age <= 35) {
            $userCounts[2][$user->gender]++;
        } elseif ($age <= 45) {
            $userCounts[3][$user->gender]++;
        } elseif ($age <= 60) {
            $userCounts[4][$user->gender]++;
        } else {
            $userCounts[5][$user->gender]++;
        }
    }

    // Prepare data to return
    $data['ageCategories'] = $ageGroups;
    $data['userCounts'] = $userCounts;

    // Return data as JSON
    header('Content-Type: application/json');
    echo json_encode($data);
}
}