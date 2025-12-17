<style>
.dot{
    position: absolute;
     top: -10px;
    background-color: #ffffff;
    color: #b63125;
    right: -2px;
    padding: 4px 10px;
    border-radius: 50%;
    border: 2px solid;
    margin-left: 11px;
    font-weight: 800;
}
.imgSize{
    width:32px;
    height:32px;
}
.btnBg{
        background-color: white !important;
     border-color: white !important;
    box-shadow: 0 0px -1px rgba(50, 50, 93, 0.11) !important;
}
</style>
<?php $this->load->view('common/header.php'); ?>
<!-- BEGIN PAGE CONTENT INNER -->
<div class="page-breadcrumb border-bottom">
	<div class="row">
		<div class="col-lg-3 col-md-4 col-xs-12 align-self-center">
			<h5 class="font-medium text-uppercase mb-0">Active Users List</h5>
		</div>
		<div class="col-lg-9 col-md-8 col-xs-12 align-self-center">
			<nav aria-label="breadcrumb" class="mt-2 float-md-right float-left">
				<ol class="breadcrumb mb-0 justify-content-end p-0">
					<li class="breadcrumb-item"><a href="<?php echo SITE_URL;?>">Home</a></li>
					<li class="breadcrumb-item active" aria-current="page">Users</li>
				</ol>
			</nav>
		</div>
	</div>
</div>
<!-- Container fluid  -->
<!-- ============================================================== -->
<div class="page-content container-fluid">
<!-- ============================================================== -->
<!-- Start Page Content -->
<!-- ============================================================== -->
<!-- File export -->
		<div class="row">
			<div class="col-12">
				<div class="material-card card">
					<div class="card-body">
					  
					<?php echo $this->session->flashdata('response'); ?>
						<h3 class="card-title" align="center">Active Users List</h3>
						
						 <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                          <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="pills-home-tab" data-toggle="pill" data-target="#pills-india" style="position:relative;" type="button" role="tab" aria-controls="pills-home" aria-selected="true">INDIA Users<div class="dot"><?php echo count($record);?></div> </button>
                          </li>
                          <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-profile-tab" data-toggle="pill" data-target="#pills-uae" style="position:relative;" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">UAE Users<div class="dot"><?php echo count($uae_users);?></div></button>
                          </li>
                        </ul>
                       
                        <div class="row" style="display: grid;justify-content: center; margin-top: 46px;">
                             <form action="<?php echo SITE_URL; ?>users" method="POST" id="myForm">
                              <label for="from_date">From Date:</label>
                              <input type="date"  name="from_date" id="from_date" max="<?php echo date('Y-m-d') ;?>" value="<?= set_value('from_date'); ?>">
                              
                              <label for="to_date">To Date:</label>
                              <input type="date"  name="to_date" id="to_date" max="<?php echo date('Y-m-d') ;?>"  value="<?= set_value('to_date'); ?>">
                              
                              <input type="submit" value="search" class="btn btn-primary" style="padding: 1px 9px !important; margin-left: 13px !important;">
                            
                              <!--<button type="button" id="regis_user" onclick="refreshForm()" class="btn btn-danger"><i class="fa">Refresh</i></button>-->
                              <!--<input type="reset" class="btn btn-danger" value="Reset" style="padding: 1px 9px !important; margin-left: 13px !important;">-->
                              <a href="<?php echo SITE_URL; ?>users" class="btn btn-danger" style="padding: 1px 9px !important; margin-left: 13px !important;">Refresh</a>
                            </form>
                            
                        </div>
                        
                        <div class="tab-content" id="myTabContent">
                          <div class="tab-pane fade show active" id="pills-india" role="tabpanel" aria-labelledby="home-tab">
           <!--                  <p align="left">-->
    						 <!--    <a href="<?php echo SITE_URL.'export_userDetails/'?>"><button title="CSV" class="btn btn-primary" type="button">CSV</button></a>-->
    						 <!--    <a href="<?php echo SITE_URL.'print_userDetails/'?>" target="_blank"><button title="Print" class="btn btn-info" type="button">Print</button></a>-->
    						    <!-- <button onClick="window.print()" >Print</button>-->
    						 <!--</p>-->
                            <div class="table-responsive">
							<!--<table id="example" class="table table-striped border display">-->
							<table id="userTable" class="table table-striped border display">
								<thead>
									<tr>
										<th>S.No</th>
										<th>Date</th>
										<th>User Name</th>
										<!--<th>Last Name</th>-->
										<!--<th>Items Added</th>-->
									    <th>Mobile</th>
									    <th>State</th>
									    <th>Device</th>
									    <!--<th>Status</th>-->
										
										<th style="min-width:60px;">Action</th>
									</tr>
								</thead>
								
								<tbody>
									<?php 
									date_default_timezone_set('Asia/Kolkata');
										if (count($record) > 0) 
										{
										    
											foreach($record as $row)
											{   
												$user_id = $row["user_id"];
												$first_name = $row["first_name"];
												$last_name = $row["last_name"];
												$email = $row["email"];
												$mobile = $row["mobile"];
												$state = $row["state"];
												$address = $row["address"];
												$dob = $row["dob"];
												$gender = $row["gender"];
												$device_type = $row['device_type'];
												
												$dob =  date('d M Y', strtotime($row["dob"]));
												$created_on =  date('d M Y, h:i A', strtotime($row["created_time"]));
									?>
											
											<tr>
												<td> <?php echo $sn++; ?></td>
												<td style="min-width:60px;"> <?php echo $created_on; ?></td>
												<td> <?php echo $first_name; ?></td>
												<!--<td> <?php echo $last_name; ?></td>-->
												<!--<td> -->
												    <?php 
												    //   $query = $this->db->where('user_id',$user_id)->get('product');
                                                    //    $num_rows = $query->num_rows(); 
                                                    //   echo $num_rows;
                                                    ?> 
                                                <!--</td>-->
												<td> <?php echo $mobile; ?></td>
												<td>
												   <?php  
                                                      if ($state=="" && $state==NULL) 
                                                        {
                                                            echo 'N/A';
                                                        } else {
                                                            echo $state;
                                                        }
                                                    ?>
                                                </td>
												<td> <?php echo $device_type; ?></td>
												
												<!--<td> <?php echo ($row['status']==1)?'Active':'De-active';?></td> -->
												<?php
												
											if($row["status"] == 1)
												{
													//echo "<td><span class=''>Unblock</span></td>";
												?>
													<td class="text-center" style='display: flex;'>
		<a class = 'open-dialog btn waves-effect waves-light btn btn-rounded btn-success btnBg' href = '#' data-user_id = '<?php echo $user_id; ?>' data-first_name = '<?php echo $first_name; ?>' data-last_name = '<?php echo $last_name; ?>' data-phone = '<?php echo $mobile; ?>' data-dob = '<?php echo $dob; ?>'
		data-email = '<?php echo $email; ?>' data-toggle = 'modal' data-target = '#modal-default1'>
		    <img class='imgSize' src ='assets/assets/images/png/view.png'/>
		</a>  &nbsp;&nbsp;
													    <!--<a  class="btn btn-rounded btn-success" href="<?php ?>">View</a>-->
														<a onclick="return confirm('Are you sure you want to De-Activate?')" class="btn waves-effect waves-light btn-rounded btn-primary btnBg" href="<?php echo SITE_URL.'block_user/'.$user_id;?>">
														    <img style='width: 25px;height: 25px;margin-top: 4px;' src ='assets/assets/images/png/disable.png'/>
														</a>
													
													</td>
													
												<?php 
												}
												else
												{
													//echo "<td><span class=''>Blocked</span></td>";
												?>
													<td class="text-center">
		<a class = 'open-dialog btn waves-effect waves-light btn btn-rounded btn-success' href = '#' data-user_id = '<?php echo $user_id; ?>' data-first_name = '<?php echo $first_name; ?>' data-last_name = '<?php echo $last_name; ?>' data-phone = '<?php echo $mobile; ?>' data-dob = '<?php echo $dob; ?>' 
		data-email = '<?php echo $email; ?>'  data-toggle = 'modal' data-target = '#modal-default1'>View</a>  &nbsp;&nbsp;
													    	<!--<a  class="btn btn-rounded btn-success" href="<?php ?>">View</a>-->
														<a onclick="return confirm('Are you sure you want to Activate?')" class="btn waves-effect waves-light btn-rounded btn-secondary" href="<?php echo SITE_URL.'unblock_user/'.$user_id;?>">Activate</a>
													
													</td>
												<?php 
												} 
												?>
												
											</tr>
									<?php
											}
										}
									else
										{ 
										?>
											<tr><td colspan="7" align="center"><label class="label label-default">No Records</label></td></tr>
										<?php 
										}
									?>
								</tbody>
							
							    
							</table>
						</div>
                          
                          </div>
                          <div class="tab-pane fade" id="pills-uae" role="tabpanel" aria-labelledby="profile-tab">
           <!--                  <p align="left">-->
    						 <!--    <a href="<?php echo SITE_URL.'export_userDetails/'?>"><button title="CSV" class="btn btn-primary" type="button">CSV</button></a>-->
    						 <!--    <a href="<?php echo SITE_URL.'print_userDetails/'?>" target="_blank"><button title="Print" class="btn btn-info" type="button">Print</button></a>-->
    						    <!-- <button onClick="window.print()" >Print</button>-->
    						 <!--</p>-->
                              <div class="table-responsive">
							<!--<table id="example" class="table table-striped border display">-->
							<table id="userTable2" class="table table-striped border display">
								<thead>
									<tr>
										<th>S.No</th>
										<th>Created On</th>
										<th>First Name</th>
										<!--<th>Last Name</th>-->
									    <th>Mobile</th>
									    <th>Device</th>
									    <th>Status</th>
										
										<th style="min-width:60px;">Action</th>
									</tr>
								</thead>
								
								<tbody>
									<?php 
									date_default_timezone_set('Asia/Kolkata');
										if (count($uae_users) > 0) 
										{
										    $i=1;
											foreach($uae_users as $row)
											{   
												$user_id = $row["user_id"];
												$first_name = $row["first_name"];
												$last_name = $row["last_name"];
												$email = $row["email"];
												$mobile = $row["mobile"];
												$dob = $row["dob"];
												$gender = $row["gender"];
												$device_type = $row['device_type'];
												
												$dob =  date('d M Y', strtotime($row["dob"]));
												$created_on =  date('d M Y, H:i A', strtotime($row["created_time"]));
									?>
											
											<tr>
												<td> <?php echo $i++; ?></td>
												<td style="min-width:60px;"> <?php echo $created_on; ?></td>
												<td> <?php echo $first_name; ?></td>
												<!--<td> <?php echo $last_name; ?></td>-->
												<td> <?php echo $mobile; ?></td>
												<td> <?php echo $device_type; ?></td>
												<td> <?php echo ($row['status']==1)?'Active':'De-active';?></td> 
												<?php
												
											if($row["status"] == 1)
												{
													//echo "<td><span class=''>Unblock</span></td>";
												?>
													<td class="text-center">
		<a class = 'open-dialog btn waves-effect waves-light btn btn-rounded btn-success' href = '#' data-user_id = '<?php echo $user_id; ?>' data-first_name = '<?php echo $first_name; ?>' data-last_name = '<?php echo $last_name; ?>' data-phone = '<?php echo $mobile; ?>' data-dob = '<?php echo $dob; ?>'
		data-email = '<?php echo $email; ?>' data-toggle = 'modal' data-target = '#modal-default1'>View</a>  &nbsp;&nbsp;
													    <!--<a  class="btn btn-rounded btn-success" href="<?php ?>">View</a>-->
														<a onclick="return confirm('Are you sure you want to De-Activate?')" class="btn waves-effect waves-light btn-rounded btn-primary" href="<?php echo SITE_URL.'block_user/'.$user_id;?>">De-Active</a>
													
													</td>
													
												<?php 
												}
												else
												{
													//echo "<td><span class=''>Blocked</span></td>";
												?>
													<td class="text-center">
		<a class = 'open-dialog btn waves-effect waves-light btn btn-rounded btn-success' href = '#' data-user_id = '<?php echo $user_id; ?>' data-first_name = '<?php echo $first_name; ?>' data-last_name = '<?php echo $last_name; ?>' data-phone = '<?php echo $mobile; ?>' data-dob = '<?php echo $dob; ?>' 
		data-email = '<?php echo $email; ?>'  data-toggle = 'modal' data-target = '#modal-default1'>View</a>  &nbsp;&nbsp;
													    	<!--<a  class="btn btn-rounded btn-success" href="<?php ?>">View</a>-->
														<a onclick="return confirm('Are you sure you want to Activate?')" class="btn waves-effect waves-light btn-rounded btn-secondary" href="<?php echo SITE_URL.'unblock_user/'.$user_id;?>">Active</a>
													
													</td>
												<?php 
												} 
												?>
												
											</tr>
									<?php
											}
										}
									else
										{ 
										?>
											<tr><td colspan="7" align="center"><label class="label label-default">No Records</label></td></tr>
										<?php 
										}
									?>
								</tbody>
							
							    
							</table>
						</div>
                          </div>
                        </div>
						
					</div>
				</div>
			</div>
			
	<script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script type="text/javascript" src="//cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <script>
    $(document).ready(function() {
    	$('#userTable').DataTable({
    		 "pageLength": 25,
    		 "dom": 'lBfrtip',
             "buttons": [
             {
                extend: 'pdf',
                exportOptions: {  columns: ':visible'  }
             },
              {
                extend: 'print',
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
    	$('#userTable2').DataTable({
    		 
    		 "pageLength": 25,
    		 "dom": 'lBfrtip',
             "buttons": [
             {
                extend: 'pdf',
                exportOptions: {  columns: ':visible'  }
             },
              {
                extend: 'print',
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
});
</script>
<script>
function refreshForm() {
  $('#from_date').val('');
 $('#to_date').val('');
}
</script>
    </script>
    
			<!-- Edit Designations Modal Start-->
			
			<div class="modal fade" id="modal-default1">
			  <div class="modal-dialog">
				<div class="modal-content">
				  <div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">User Profile</h4>
						<button type="button" class="close" data-dismiss="modal"
    						aria-hidden="true"><button type="button" class=" btn btn-danger" data-dismiss="modal" aria-label="Close">Close</button></button>
    				  </div>
    				  <div class="modal-body">
    				 
    					     <!--<table style="width:80%;">
    					         <tr>
    					             <td><b>First Name : </b></td><td><h3 id="first_name"></h3></td>
    					         </tr>
    					         <tr>
    					             <td><b>Last Name : </b></td><td> <h3 id="last_name"></h3></td>
    					         </tr>
    					         <tr>
    					             <td><b>Mobile Number : </b></td><td> <h3 id="phone"></h3></td>
    					         </tr>
    					         <tr>
    					             <td><b>DOB : </b></td><td> <h3 id="dob"></h3></td>
    					         </tr> 
    					         <tr>
    					             <td><b>Email : </b></td><td> <h3 id="email"></h3></td>
    					         </tr>
    					     </table>-->
    					     <p id = "post">
								
							</p>
    					   
    					    
    				
				  </div>
				  
				</div>
				<!-- /.modal-content -->
			  </div>
			  <!-- /.modal-dialog -->
			</div>
			<!-- /.modal -->
			<!-- Edit Designations Modal End-->
			
		</div>	
</div>

<!--
<script>
    $('#example').dataTable( {
  "pageLength": 100
} );
</script>-->

<!--<script>
	$(document).on("click", ".open-dialog", function () {
     var user_id = $(this).data('user_id');
     var first_name = $(this).data('first_name');
     var last_name = $(this).data('last_name');
     var dob = $(this).data('dob');
     var email = $(this).data('email');
     
     
     $(".modal-body #user_id").html( user_id );
     $(".modal-body #first_name").html( first_name );
     $(".modal-body #last_name").html( last_name );
     $(".modal-body #phone").html( phone );
     $(".modal-body #email").html( email );
     
    $('#modal-default1').modal('show');
});
</script>-->
<script>

	$(document).on("click", ".open-dialog", function () {
     var user_id = $(this).data('user_id');
    // alert(user_id); 
	 $.ajax({
                url:'<?php echo SITE_URL;?>userDetailsById',
                type:'POST',
                data:'user_id='+user_id,
                success:function(html){
					
                    $('#post').html(html);
                    
                }
            });
	 
	 
     
    
    $('#modal-default1').modal('show');
});
</script>

<?php $this->load->view('common/footer.php'); ?>