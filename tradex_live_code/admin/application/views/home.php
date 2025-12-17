<?php $this->load->view('common/header.php'); ?>

		<div class="page-breadcrumb border-bottom">
			<div class="row">
				<div class="col-lg-3 col-md-4 col-xs-12 align-self-center">
					<h5 class="font-medium text-uppercase mb-0">Dashboard</h5>
				</div>
				<div class="col-lg-9 col-md-8 col-xs-12 align-self-center">
					<nav aria-label="breadcrumb" class="mt-2 float-md-right float-left">
						<ol class="breadcrumb mb-0 justify-content-end p-0">
							<li class="breadcrumb-item"><a href="<?php echo SITE_URL;?>">Home</a></li>
							<li class="breadcrumb-item active" aria-current="page">Dashboard</li>
						</ol>
					</nav>
				</div>
			</div>
		</div>
		<!-- Container fluid  -->
		<!-- ============================================================== -->
		<div class="page-content container-fluid">
			<!-- ============================================================== -->
			<!-- Card Group  -->
			<!-- ============================================================== -->
			<div class="row">
					<div class="col-lg-3 col-md-6">
					    <a href="<?php echo SITE_URL;?>users" >
                        <div class="card" style="background-color:#456282" >
                            <div class="card-body">
                                <div class="d-flex no-block align-items-center">
                                    <div class="text-white">
                                        <h2><?php echo $users_count;?></h2>
                                        <h6>Total Users</h6>
                                    </div>
                                    <div class="ml-auto">
                                        <span class="text-white display-6"><i class="ti-user"></i></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-md-6">
					    <a href="<?php echo SITE_URL;?>users" >
                        <div class="card" style="background-color:#456282" >
                            <div class="card-body">
                                <div class="d-flex no-block align-items-center">
                                    <div class="text-white">
                                        <h2><?php echo $active_users_count;?></h2>
                                        <h6>Active Users</h6>
                                    </div>
                                    <div class="ml-auto">
                                        <span class="text-white display-6"><i class="ti-user"></i></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-md-6">
					    <a href="<?php echo SITE_URL;?>inactive_users_list" >
                        <div class="card" style="background-color:#d71743" >
                            <div class="card-body">
                                <div class="d-flex no-block align-items-center">
                                    <div class="text-white">
                                        <h2><?php echo $block_count;?></h2>
                                        <h6>De-Active Users</h6>
                                    </div>
                                    <div class="ml-auto">
                                        <span class="text-white display-6"><i class="ti-trash"></i></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        </a>
                    </div>
                    
                    <div class="col-lg-3 col-md-6">
					    <a href="<?php echo SITE_URL;?>uninstall-users" >
                        <div class="card" style="background-color:#d71743" >
                            <div class="card-body">
                                <div class="d-flex no-block align-items-center">
                                    <div class="text-white">
                                        <h2><?php echo $uninstall_users_count;?></h2>
                                        <h6>Uninstall Users</h6>
                                    </div>
                                    <div class="ml-auto">
                                        <span class="text-white display-6"><i class="ti-trash"></i></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <a href="<?php echo SITE_URL;?>product" >
                            <div class="card bg-cyan">
                                <div class="card-body">
                                    <div class="d-flex no-block align-items-center">
                                        <div class="text-white">
                                            <h2><?php echo $count[0]['product_count']?></h2>
                                            <h6>Products</h6>
                                        </div>
                                        <div class="ml-auto">
                                            <!--<i class="ti-gift"></i>-->
                                            <div class='rounded'>
                                            <span class="text-white">
                                            <?php $ci = &get_instance();
                                                $this->db->select('COUNT(DISTINCT chat.product_id) as product_count');
                                                $this->db->from('chat');
                                                $this->db->join('product', 'product.product_id = chat.product_id');
                                                $this->db->join('user', 'user.user_id = product.user_id');
                                                $this->db->join('user us', 'us.user_id = chat.sender_id');
                                                $query = $this->db->get();
                                                $result = $query->row();
                                                
                                                echo $result->product_count;
                                             ?></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                         </a>
                    </div>
                    
                    <div class="col-lg-3 col-md-6">
                         <a href="<?php echo SITE_URL;?>category" >
                        <div class="card bg-success">
                            <div class="card-body">
                                <div class="d-flex no-block align-items-center">
                                    <div class="text-white">
                                        <h2><?php echo $count[0]['category']?></h2>
                                        <h6>Categories</h6>
                                    </div>
                                    <div class="ml-auto">
                                        <span class="text-white display-6"><i class="ti-view-list"></i></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-md-6">
                         <a href="<?php echo SITE_URL;?>sub_category" >
                        <div class="card bg-orange">
                            <div class="card-body">
                                <div class="d-flex no-block align-items-center">
                                    <div class="text-white">
                                        <h2><?php echo $count[0]['sub_category']?></h2>
                                        <h6>Sub Categories</h6>
                                    </div>
                                    <div class="ml-auto">
                                        <span class="text-white display-6"><i class="ti-view-list-alt"></i></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        </a>
                    </div>
                   
         <!--            <div class="col-lg-3 col-md-6">-->
					    <!--<a href="<?php echo SITE_URL;?>subscribed_users" >-->
         <!--               <div class="card" style="background-color:#d71743" >-->
         <!--                   <div class="card-body">-->
         <!--                       <div class="d-flex no-block align-items-center">-->
         <!--                           <div class="text-white">-->
         <!--                               <h2><?php echo $count[0]['subscribed_users'];?></h2>-->
         <!--                               <h6>Subscribed Users</h6>-->
         <!--                           </div>-->
         <!--                           <div class="ml-auto">-->
         <!--                               <span class="text-white display-6"><i class="ti-trash"></i></span>-->
         <!--                           </div>-->
         <!--                       </div>-->
         <!--                   </div>-->
         <!--               </div>-->
         <!--               </a>-->
         <!--           </div>-->
                    
                    
                    
                    <div class="col-lg-3 col-md-6">
					    <a href="<?php echo SITE_URL;?>sold_product" >
                        <div class="card" style="background-color:#456282" >
                            <div class="card-body">
                                <div class="d-flex no-block align-items-center">
                                    <div class="text-white">
                                        <h2><?php echo $count[0]['sold_items']?></h2>
                                        <h6> Products Sold </h6>
                                    </div>
                                    <div class="ml-auto">
                                        <span class="text-white display-6"><i class="ti-gift"></i></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        </a>
                    </div>
                    <div class="col-lg-3 col-md-6">
					    <a href="<?php echo SITE_URL;?>unsold_product" >
                        <div class="card" style="background-color:#d71743" >
                            <div class="card-body">
                                <div class="d-flex no-block align-items-center">
                                    <div class="text-white">
                                        <h2><?php echo $count[0]['unsold_items'];?></h2>
                                        <h6> Products Unsold </h6>
                                    </div>
                                    <div class="ml-auto">
                                        <span class="text-white display-6"><i class="ti-gift"></i></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        </a>
                    </div>
				</div>
	            
	           <!--<div class="card">-->
            <!--        <div class="card-header "  style="background-color:#456282">-->
            <!--            <button id="downloadButton" style="color:white;float:right;background-color: #ffffff;color: black;">Download Chart</button>-->
            <!--           <b style="color:white"> Bar Graph Representing State-wise User Counts: </b>-->
            <!--        </div>-->
                    
            <!--        <div class="card-body">-->
            <!--            <canvas id="userChart" width="400" height="200"></canvas>-->
            <!--        </div>-->
            <!--    </div>-->
                
                <div class="card">
                    <div class="card-header" style="background-color:#456282;">
                        <button title="download" id="downloadButton" style="color:white;float:right;background-color: #ffffff;color: black;border:none"><i class="fa fa-download"></i></button>
                        <b style="color:white"> Bar Graph Representing State-wise User Counts: </b>
                    </div>
                    
                    <div class="card-body">
                        <label for="start_date" style="font-weight: bold;">Start Date:</label>
                        <input type="date" id="start_date" name="start_date" max="<?php echo date('Y-m-d') ;?>" style="padding: 8px; border-radius: 5px; border: 1px solid #ccc; margin-right: 10px; color: #333;">
                        
                        <label for="end_date" style="font-weight: bold;">End Date:</label>
                        <input type="date" id="end_date" name="end_date" max="<?php echo date('Y-m-d') ;?>" style="padding: 8px; border-radius: 5px; border: 1px solid #ccc; margin-right: 10px; color: #333;">
                        
                        <button onclick="fetchData()" class="btn btn-success" >Apply Filter</button>
                        <button title="Refresh" onclick="resetUsers()" class="btn btn-danger" id="regis_user"><i class="fa">Refresh</i></button>
                           <span id="totalUsersIndia"  style="margin-left:20px; font-weight:bold;"></span>
                           <span id="totalUsersUAE"  style="margin-left:20px; font-weight:bold;"></span>
                        <canvas id="userChart" width="400" height="200"></canvas>
                    </div>
                </div>
	            
	            <div class="card">
                    <div class="card-header" style="background-color:#20c997">
                        <button title="download" id="downloadButtoncat" style="color:white;float:right;background-color: #ffffff;color: black;border:none"><i class="fa fa-download"></i></button>
                        <b style="color:white"> Bar Graph Representing Category-wise Product Counts: </b>
                    </div>
                    
                    <div class="card-body">
                        <label for="start_date_product" style="font-weight: bold;">Start Date:</label>
                        <input type="date" id="start_date_product" max="<?php echo date('Y-m-d') ;?>" name="start_date_product" style="padding: 8px; border-radius: 5px; border: 1px solid #ccc; margin-right: 10px; color: #333;">
                        
                        <label for="end_date_product" style="font-weight: bold;">End Date:</label>
                        <input type="date" id="end_date_product" name="end_date_product" max="<?php echo date('Y-m-d') ;?>" placeholder="YYYY-MM-DD" style="padding: 8px; border-radius: 5px; border: 1px solid #ccc; margin-right: 10px; color: #333;" >
                        
                        <button onclick="fetchDataproduct()" class="btn btn-success">Apply Filter</button>
                        <button title="Refresh" onclick="resetFilter()" class="btn btn-danger" id="regis_user"><i class="fa">Refresh</i></button>
                        <span id="productCountIndia"style="margin-left: 10px; font-weight: bold;"></span>
                        <span id="productCountUae"style="margin-left: 10px; font-weight: bold;"></span>
                        
                        <canvas id="categoryChart" width="400" height="200"></canvas>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header" style="background-color:#ff5050;">
                    <button title="download" id="downloadButtonage" style="color:white;float:right;background-color: #ffffff;color: black;border: none;"><i class="fa fa-download"></i></button><b style="color:white"> Bar Graph Representing Age-Wise Users: </b>
                    </div>
                    
                    <div class="card-body">
                    <label for="start_date_age" style="font-weight: bold;">Start Date:</label>
                        <input type="date" id="start_date_age" name="start_date_age" style="padding: 8px; border-radius: 5px; border: 1px solid #ccc; margin-right: 10px; color: #333;" max="<?php echo date('Y-m-d'); ?>">
                        
                        <label for="end_date_age" style="font-weight: bold;">End Date:</label>
                        <input type="date" id="end_date_age" name="end_date_age" placeholder="YYYY-MM-DD" style="padding: 8px; border-radius: 5px; border: 1px solid #ccc; margin-right: 10px; color: #333;" max="<?php echo date('Y-m-d'); ?>">
                        
                        <button onclick="fetchAge()" class="btn btn-success">Apply Filter</button>
                        <button onclick="resetFilterage()" class="btn btn-danger">Refresh</button>
                        <div class="row float-right" style="margin-right: 14px;top: 26px;  margin-top: 10px;">
                            <!--<div class="col-md-3">-->
                             <span id="totalMaleUsers" style="margin-left: 10px;font-weight: bold;"><b>Male Users: </b></span><br>
                            <!--</div>-->
                            <!--<div class="col-md-3">-->
                             <span id="totalFemaleUsers" style="margin-left: 10px;font-weight: bold;"><b>Female Users: </b></span><br>
                            <!--</div>-->
                            <!--<div class="col-md-3">-->
                              <span id="totalOtherUsers" style="margin-left: 10px;font-weight: bold;"><b>Other Users: </b></span>
                            <!--</div>-->
                        </div>
                        
                        <canvas id="userAgeChart" width="400" height="200"></canvas>
                    </div>
                </div>
                
	            <div class="row">
	                <div class="col-md-6">
	                    <div class="card shadow">
	                         <div class="card-header bg-danger">
	                                <span style="color:white"><b>State Wise Users</b></span>
	                            </div>
	                        <div class="card-body">
	                           
	                            <div class="table">
	                                <table class="table table-hover" id="userTable">
                                      <thead >
                                       <th>S.No</th>
                                       <th>State Name</th>
                                       <th>Users Count</th>
                                      </thead>
                                      <tbody>
                                       <?php $i = 1; foreach($state_count as $row){?>
                                           <tr>
                                               <td><?php echo $i++;?></td>
                                               <td><?php echo $row->state_name;?></td>
                                               <td ><?php echo $row->user_count;?></td>
                                           </tr>
                                       <?php }?>
                                      </tbody>
                                    </table>
	                            </div>
	                        </div>
	                    </div>
	                </div>
	                <div class="col-md-6">
	                    <div class="card shadow">
	                         <div class="card-header bg-primary">
	                                <span style="color:white"><b>Category Wise Products</b></span>
	                            </div>
	                        <div class="card-body">
	                           
	                            <div class="table">
	                                <table class="table table-hover" id="userTablee">
                                      <thead >
                                       <th>S.NO</th>
                                       <th>Category Name</th>
                                       <th>Products Count</th>
                                      </thead>
                                      <tbody>
                                       <?php $i = 1; foreach($category_count as $row){?>
                                           <tr>
                                               <td><?php echo $i++;?></td>
                                               <td><?php echo $row->category_name;?></td>
                                               <td><?php echo $row->product_count;?></td>
                                           </tr>
                                       <?php }?>
                                      </tbody>
                                    </table>
	                            </div>
	                        </div>
	                    </div>
	                </div>
	            </div>
	            
	            <div class="row">
	                <div class="col-md-6">
	                    <div class="card shadow">
                             <div class="card-header bg-success">
                              <span style="color:white"><b>Recently Added Products</b><button  onclick="getRecentProducts()" style="float: right;background: none;color:white; border: none;text-decoration: none;" id="regis_user"><i class="fa"></i></button></span>
                            </div>
	                        <div class="card-body">
	                           <div class="table">
	                                <table class="table table-hover" id="userTable3">
                                      <thead >
                                        <th>S.No</th>
                                        <th>Category </th>
                                        <th>Added By</th>
                                        <th>Product Name</th>
                                        <!--<th>Subcategory Name</th>-->
                                      </thead>
                                      <tbody id="recent_pro">
                                            <tr>
                                                <td colspan="4" class="text-center">
                                                   <div class="spinner-border" role="status">
                                                      <span class="sr-only">Loading...</span>
                                                    </div>
                                                </td>
                                            </tr>
                                      </tbody>
                                    </table>
	                            </div>
	                        </div>
	                    </div>
	                </div>
	                <div class="col-md-6">
	                    <div class="card shadow">
	                         <div class="card-header bg-info" style="position:relative;">
	                                <span style="color:white"  ><b>Recently Registered Users </b><button title="Refresh" onclick="getLatestUsers()" style="float: right;background: none;color:white; border: none;text-decoration: none;" id="regis_user"><i  class="fa"></i></button></span>
	                            </div>
	                        <div class="card-body">
	                           
	                            <div class="table">
	                                <table class="table table-hover" id="userTable4">
                                      <thead >
                                       <th>S.NO</th>
                                        <th>State</th>
                                        <th>Mobile</th>
                                        <th>Name</th>
                                        <!--<th>Created On</th>-->
                                      </thead>
                                      <tbody id='reg_users'>
                                           <tr>
                                                <td colspan="4" class="text-center">
                                                    <div class="spinner-border" role="status">
                                                      <span class="sr-only">Loading...</span>
                                                    </div>
                                                </td>
                                            </tr>
                                      </tbody>
                                    </table>
	                            </div>
	                        </div>
	                    </div>
	                </div>
	            </div>
		</div>
		<!-- ============================================================== -->
		<!-- End Container fluid  -->
<script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script type="text/javascript" src="//cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<script>
    $(document).ready(function() {
    	$('#userTable').DataTable({
    		 "pageLength": 10,
    		 "dom": 'lBfrtip',
             "buttons": [
             {
                extend: 'pdf',
                exportOptions: {  columns: ':visible'  }
             },
             {
                extend: 'csv',
                exportOptions: {  columns: ':visible'  }
             },
             {
                extend: 'excel',
                exportOptions: {  columns: ':visible'  }
             }
          ]
    	});
    	
    		$('#userTablee').DataTable({
    		 "pageLength": 10,
    		 "dom": 'lBfrtip',
             "buttons": [
             {
                extend: 'pdf',
                exportOptions: {  columns: ':visible'  }
             },
             {
                extend: 'csv',
                exportOptions: {  columns: ':visible'  }
             },
             {
                extend: 'excel',
                exportOptions: {  columns: ':visible'  }
             }
          ]
    	});
    
    })
    
    $(document).ready(function(){
       getLatestUsers()
       getRecentProducts()
        
    });
    
    function resetFilter() {
        document.getElementById('start_date_product').value = '';
        document.getElementById('end_date_product').value = '';
        fetchDataproduct();
        
       
    }
    function resetUsers()
    {
        document.getElementById('start_date').value = '';
        document.getElementById('end_date').value = '';
        fetchData();
    }
    function getRecentProducts()
    {
         $('#loader3').show();

            $.ajax({
                url: "<?php echo SITE_URL; ?>Home/get_latest_products",
                type: "POST",
                dataType: "json",
                success: function (response) {
                    // Hide the loader on successful response
                    $('#loader3').hide();
        
                    // Clear the existing content before appending new data
                    $('#recent_pro').empty();
        
                    // Append the new data
                    for (var i = 0; i < response.length; i++) {
                       var category = '<tr>'
                            + '<td>' + (i + 1) + '</td>'
                            + '<td>' + response[i].category_name + '</td>'
                            + '<td>' + response[i].added_user + '</td>'
                            + '<td>' + response[i].name  +'</td>'
                            // + '<td>' + response[i].subcategory_name + '</td>'
                            + '</tr>';
        
                        $('#recent_pro').append(category);
                    }
                },
                error: function () {
                    // Hide the loader on error as well
                    $('#loader3').hide();
                    // Handle error if needed
                    console.error('Error fetching data');
                }
            });
    }
    
   function getLatestUsers() {
    // Show loader before making the AJAX request
    $('#loader').show();

    $.ajax({
        url: "<?php echo SITE_URL; ?>Home/get_latest_users",
        type: "POST",
        dataType: "json",
        success: function (response) {
            // Hide the loader on successful response
            $('#loader').hide();

            // Clear the existing content before appending new data
            $('#reg_users').empty();

            // Append the new data
            for (var i = 0; i < response.length; i++) {
                var category = '<tr>'
                    + '<td>' + (i + 1) + '</td>'
                    + '<td>' + response[i].state + '</td>'
                    + '<td>' + response[i].mobile + '</td>'
                    + '<td>'+ response[i].first_name + ' ' + response[i].last_name +  '</td>'
                    + '</tr>';

                $('#reg_users').append(category);
            }
        },
        error: function () {
            // Hide the loader on error as well
            $('#loader').hide();
            // Handle error if needed
            console.error('Error fetching data');
        }
    });
}
</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  

    <script>
        
        // fetch('<?php echo SITE_URL;?>product/get_bar_users')
        // .then(response => response.json())
        // .then(data => {
        //     const labels = data.map(item => item.state);
        //     const userCount = data.map(item => item.user_count);

        //     const userData = {
        //         labels: labels,
        //         datasets: [{
        //             label: 'Number of Users',
        //             data: userCount,
        //             backgroundColor: 'rgba(54, 162, 235, 0.5)',
        //             borderColor: 'rgba(54, 162, 235, 1)',
        //             borderWidth: 1
        //         }]
        //     };

        //     const ctx = document.getElementById('userChart').getContext('2d');
        //     const userChart = new Chart(ctx, {
        //         type: 'bar',
        //         data: userData,
        //         options: {
        //             scales: {
        //                 y: {
        //                     beginAtZero: true
        //                 }
        //             }
        //         }
        //     });

        //     // Add a download button click event
        //     document.getElementById('downloadButton').addEventListener('click', function () {
        //         // Draw user count values on the chart
        //         const datasets = userChart.data.datasets[0].data;
        //         const meta = userChart.getDatasetMeta(0);

        //         ctx.fillStyle = 'white'; // Set text color to white

        //         meta.data.forEach((bar, index) => {
        //             const data = datasets[index];
        //             const xPos = bar.x;
        //             const yPos = bar.y - 5; // Adjust the vertical position

        //             ctx.fillText(data, xPos, yPos);
        //         });

        //         // Reset text color to default
        //         ctx.fillStyle = userChart.options.defaultColor;

        //         // Get the canvas data URL
        //         const canvasDataURL = document.getElementById('userChart').toDataURL('image/png');

        //         // Create a downloadable link
        //         const downloadLink = document.createElement('a');
        //         downloadLink.href = canvasDataURL;
        //         downloadLink.download = 'userChart.png';
        //         downloadLink.click();
        //     });
        // })
        // .catch(error => console.error('Error fetching data:', error));
        
    //     function fetchDataproduct() {
    //     const startDateproduct = document.getElementById('start_date_product').value;
    //     const endDateproduct = document.getElementById('end_date_product').value;

    //     const url = `<?php echo SITE_URL;?>Home/get_category_counts?start_dateproduct=${startDateproduct}&end_dateproduct=${endDateproduct}`;
    //     fetch(url)
    //         .then(response => response.json())
    //         .then(data => {
    //             // console.log("Fetched data:", data);
    //             const labels = data.map(item => item.category_name);
    //             const counts = data.map(item => item.product_count);
               
    //              const totalCount = data.reduce((total, item) => total + parseInt(item.product_count), 0);
    //              // Display total count of products
    //             document.getElementById('productCount').textContent = `Total Products: ${totalCount}`;
             
    //             const categoryData = {
    //                 labels: labels,
    //                 datasets: [{
    //                     label: 'Products',
    //                     data: counts,
    //                     backgroundColor: 'rgba(54, 162, 235, 0.5)', 
    //                     borderColor: 'rgba(54, 162, 235, 1)',
    //                     borderWidth: 1
    //                 }]
    //             };

    //             const ctx = document.getElementById('categoryChart').getContext('2d');
    //             if (window.categoryChart instanceof Chart) {
    //                 window.categoryChart.destroy();
    //             }
    //             window.categoryChart = new Chart(ctx, {
    //                 type: 'bar',
    //                 data: categoryData,
    //                 options: {
    //                     scales: {
    //                         y: {
    //                             beginAtZero: true
    //                         }
    //                     }
    //                 }
    //             });
    //         })
    //         .catch(error => console.error('Error fetching data:', error));
    // }

    // // Add download button click event
    // document.getElementById('downloadButtoncat').addEventListener('click', function () {
    //     // Draw product count values on the chart
    //     const datasets = categoryChart.data.datasets[0].data;
    //     const meta = categoryChart.getDatasetMeta(0);
    //     const ctx = categoryChart.ctx;

    //     ctx.fillStyle = 'white'; // Set text color to white

    //     meta.data.forEach((bar, index) => {
    //         const data = datasets[index];
    //         const xPos = bar.x;
    //         const yPos = bar.y - 5; // Adjust the vertical position

    //         ctx.fillText(data, xPos, yPos);
    //     });

    //     // Reset text color to default
    //     ctx.fillStyle = categoryChart.options.defaultColor;

    //     // Get the canvas data URL
    //     const canvasDataURL = document.getElementById('categoryChart').toDataURL('image/png');

    //     // Create a downloadable link
    //     const downloadLink = document.createElement('a');
    //     downloadLink.href = canvasDataURL;
    //     downloadLink.download = 'categoryChart.png';
    //     downloadLink.click();
    // });

    // // Call fetchDataproduct initially to load the chart without any filter applied
    // fetchDataproduct();
    
    function fetchDataproduct() {
    const startDateproduct = document.getElementById('start_date_product').value;
    const endDateproduct = document.getElementById('end_date_product').value;

    const url = `<?php echo SITE_URL;?>Home/get_category_counts?start_dateproduct=${startDateproduct}&end_dateproduct=${endDateproduct}`;
    fetch(url)
        .then(response => response.json())
        .then(data => {
            console.log("Fetched data:", data);

            const labels = data.map(item => item.category_name);
            const countsUae = data.map(item => item.product_count_UAE);
            const countsIndia = data.map(item => item.product_count_India);

            // Calculate total counts for each category
            const totalCountsUae = countsUae.reduce((total, count) => total + parseInt(count), 0);
            const totalCountsIndia = countsIndia.reduce((total, count) => total + parseInt(count), 0);

            // Display total counts of products for each category
            document.getElementById('productCountIndia').textContent = `INDIA Products: ${totalCountsIndia}`;
            document.getElementById('productCountUae').textContent = `UAE Products: ${totalCountsUae}`;
           

            const categoryData = {
                labels: labels,
                datasets: [{
                        label: 'Products from UAE',
                        data: countsUae,
                        backgroundColor: 'rgba(255, 99, 132, 0.5)', // Light red
                        borderColor: 'rgba(255, 99, 132, 1)',
                        borderWidth: 1
                    },
                    {
                        label: 'Products from INDIA',
                        data: countsIndia,
                        backgroundColor: 'rgba(54, 162, 235, 0.5)', // Light blue
                        borderColor: 'rgba(54, 162, 235, 1)',
                        borderWidth: 1
                    }
                ]
            };

            const ctx = document.getElementById('categoryChart').getContext('2d');
            if (window.categoryChart instanceof Chart) {
                window.categoryChart.destroy();
            }
            window.categoryChart = new Chart(ctx, {
                type: 'bar',
                data: categoryData,
                options: {
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        })
        .catch(error => console.error('Error fetching data:', error));
}

    function resetFilter() {
        document.getElementById('start_date_product').value = '';
        document.getElementById('end_date_product').value = '';
        fetchDataproduct();
    }

    // Add download button click event
    document.getElementById('downloadButtoncat').addEventListener('click', function () {
        // Draw product count values on the chart
        const datasets = categoryChart.data.datasets[0].data;
        const meta = categoryChart.getDatasetMeta(0);
        const ctx = categoryChart.ctx;

        ctx.fillStyle = 'white'; // Set text color to white

        meta.data.forEach((bar, index) => {
            const data = datasets[index];
            const xPos = bar.x;
            const yPos = bar.y - 5; // Adjust the vertical position

            ctx.fillText(data, xPos, yPos);
        });

        // Reset text color to default
        ctx.fillStyle = categoryChart.options.defaultColor;

        // Get the canvas data URL
        const canvasDataURL = document.getElementById('categoryChart').toDataURL('image/png');

        // Create a downloadable link
        const downloadLink = document.createElement('a');
        downloadLink.href = canvasDataURL;
        downloadLink.download = 'categoryChart.png';
        downloadLink.click();
    });

    // Call fetchDataproduct initially to load the chart without any filter applied
    fetchDataproduct();
    
    
        // Function to fetch data and update chart
    function fetchData() {
    const startDate = document.getElementById('start_date').value;
    const endDate = document.getElementById('end_date').value;

    const url = `<?php echo SITE_URL;?>Home/get_bar_users?start_date=${startDate}&end_date=${endDate}`;
    fetch(url)
        .then(response => response.json())
        .then(data => {
            console.log("Fetched data:", data); // Log the fetched data

            const labels = data.stateData.map(item => item.state);
            const IndiaCount = data.stateData.map(item => item.India_users_count);
            const totalUsersUAE = data.totalUAECount; // Total users from UAE
            const totalUsersIndia = data.totalIndiaCount; // Total users from India

            // Display total counts in spans
            document.getElementById('totalUsersIndia').innerText = `INDIA Users: ${totalUsersIndia}`;
            document.getElementById('totalUsersUAE').innerText = `UAE Users: ${totalUsersUAE}`;

            const userData = {
                labels: [...labels, 'UAE'], // Add UAE as a label
                datasets: [
                    {
                        label: 'Number of Users',
                        data: [...IndiaCount, totalUsersUAE], // Add total users for UAE
                        backgroundColor: [
                            ...Array(labels.length).fill('rgba(54, 162, 235, 0.5)'), // Light blue for India
                            'rgba(255, 99, 132, 0.5)' // Light red for UAE
                        ],
                        borderColor: [
                            ...Array(labels.length).fill('rgba(54, 162, 235, 1)'), // Blue border for India
                            'rgba(255, 99, 132, 1)' // Red border for UAE
                        ],
                        borderWidth: 1
                    }
                ]
            };

            const ctx = document.getElementById('userChart').getContext('2d');

            // Check if a chart instance already exists and destroy it
            if (window.userChart instanceof Chart) {
                window.userChart.destroy();
            }

            window.userChart = new Chart(ctx, {
                type: 'bar',
                data: userData,
                options: {
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        })
        .catch(error => console.error('Error fetching data:', error));
}



    function resetFilterusers() {
        document.getElementById('start_date').value = '';
        document.getElementById('end_date').value = '';
        fetchData();
    }

    // Add a download button click event outside of the fetchData function
    document.getElementById('downloadButton').addEventListener('click', function () {
    // Wait for the chart to fully render
    setTimeout(function () {
        // Draw user count values on the chart
        const datasets = userChart.data.datasets[0].data;

        const meta = userChart.getDatasetMeta(0);
        const ctx = userChart.ctx;

        ctx.fillStyle = 'white'; // Set text color to white

        meta.data.forEach((bar, index) => {
            const data = datasets[index];
            const xPos = bar.x;
            const yPos = bar.y - 5; // Adjust the vertical position

            ctx.fillText(data, xPos, yPos);
        });

        // Reset text color to default
        ctx.fillStyle = userChart.options.defaultColor;

        // Get the canvas data URL
        const canvasDataURL = document.getElementById('userChart').toDataURL('image/png');

        // Create a downloadable link
        const downloadLink = document.createElement('a');
        downloadLink.href = canvasDataURL;
        downloadLink.download = 'userChart.png';
        downloadLink.click();
    }, 1000); // Adjust the timeout as needed
});


    // Call fetchData initially to load the chart without any filter applied
    fetchData();
    
      // Define global variable to hold chart instance
    let userAgeChart;

    function fetchAge() {
        const startDateAge = document.getElementById('start_date_age').value;
        const endDateAge = document.getElementById('end_date_age').value;
        const url = `<?php echo SITE_URL;?>Home/age_gender_distribution?start_dateage=${startDateAge}&end_dateage=${endDateAge}`;

        // Fetch age and gender distribution data from the server
        fetch(url)
            .then(response => response.json())
            .then(data => {
                console.log("Age and gender data:", data);

                // Process data and create Chart.js chart dynamically
                const ageCategories = data.ageCategories;
                const userCounts = data.userCounts;
                document.getElementById('totalMaleUsers').textContent = ` Male Users: ${userCounts.reduce((acc, val) => acc + val.Male, 0)}`;
                document.getElementById('totalFemaleUsers').textContent = ` Female Users: ${userCounts.reduce((acc, val) => acc + val.Female, 0)}`;
                document.getElementById('totalOtherUsers').textContent = ` Other Users: ${userCounts.reduce((acc, val) => acc + val.Other, 0)}`;

                // Define background colors for each age group
                const backgroundColors = [
                    'rgba(255, 99, 132, 0.5)', // Red
                    'rgba(54, 162, 235, 0.5)', // Blue
                    'rgba(255, 206, 86, 0.5)', // Yellow
                    'rgba(75, 192, 192, 0.5)', // Green
                    'rgba(153, 102, 255, 0.5)', // Purple
                    'rgba(255, 159, 64, 0.5)', // Orange
                    'rgba(200, 200, 200, 0.5)' // Gray
                ];

                // Destroy existing chart if it exists
                if (userAgeChart) {
                    userAgeChart.destroy();
                }

                // Create Chart.js chart
                const ctx = document.getElementById('userAgeChart').getContext('2d');
                userAgeChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: ageCategories,
                        datasets: [{
                            label: 'Male',
                            data: userCounts.map(counts => counts.Male),
                            backgroundColor: backgroundColors[1], // Red for Male
                            borderColor: backgroundColors[1].replace('0.5', '1'), // Darker border
                            borderWidth: 1
                        }, {
                            label: 'Female',
                            data: userCounts.map(counts => counts.Female),
                            backgroundColor: backgroundColors[0], // Blue for Female
                            borderColor: backgroundColors[0].replace('0.5', '1'), // Darker border
                            borderWidth: 1
                        }, {
                            label: 'Other',
                            data: userCounts.map(counts => counts.Other),
                            backgroundColor: backgroundColors[2], // Yellow for Other
                            borderColor: backgroundColors[2].replace('0.5', '1'), // Darker border
                            borderWidth: 1
                        }]
                    },
                    options: {
                        scales: {
                            y: {
                                beginAtZero: true,
                                title: {
                                    display: true,
                                    text: 'Number of Users'
                                }
                            },
                            x: {
                                title: {
                                    display: true,
                                    text: 'Age Group'
                                }
                            }
                        }
                    }
                });
            })
            .catch(error => console.error('Error fetching age and gender data:', error));
    }

function resetFilterage() {
        document.getElementById('start_date_age').value = '';
        document.getElementById('end_date_age').value = '';
        fetchAge();
    }

            document.getElementById('downloadButtonage').addEventListener('click', function () {
            // Get the canvas element
            const canvas = document.getElementById('userAgeChart');
        
            if (canvas) {
                const context = canvas.getContext('2d');
        
                // Clear the canvas before adding custom text
                context.clearRect(0, 0, canvas.width, canvas.height);
        
                // Draw the Chart.js chart on the canvas
                userAgeChart.render();
        
                // Get the chart data
                const chartData = userAgeChart.config.data;
                const datasets = chartData.datasets;
        
                // Loop through each dataset (Male, Female, Other)
                datasets.forEach((dataset, index) => {
                    const data = dataset.data;
                    const label = dataset.label;
        
                    // Loop through each bar in the dataset
                    data.forEach((value, barIndex) => {
                        // Get the X and Y coordinates of the bar
                        const x = userAgeChart.scales.x.getPixelForValue(barIndex);
                        const y = userAgeChart.scales.y.getPixelForValue(value);
        
                        // Display the user count on the bar
                        context.font = '12px Arial';
                        context.fillStyle = 'white';
                        context.textAlign = 'right';
                        context.fillText(`${label}: ${value}`, x, y - 5); // Adjust the positioning as needed
                    });
                });
        
                // Convert the canvas to data URL
                const dataURL = canvas.toDataURL('image/png');
        
                // Create a temporary anchor element
                const link = document.createElement('a');
                link.href = dataURL;
                link.download = 'user_age_chart.png';
                document.body.appendChild(link);
        
                // Click the link to trigger download
                link.click();
        
                // Remove the temporary link
                document.body.removeChild(link);
            } else {
                console.error('Canvas with id "userAgeChart" not found.');
            }
        });

    // Call fetchAge function when the DOM content is loaded
    fetchAge();
    
    </script>
<?php $this->load->view('common/footer.php');  ?>

