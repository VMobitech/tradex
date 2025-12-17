<?php // $this->load->view('common/header.php'); 
?>
<!-- BEGIN PAGE CONTENT INNER -->

<!-- Container fluid  -->
<!-- ============================================================== -->
<div class="page-content container-fluid">
<!-- ============================================================== -->
<!-- Start Page Content -->
<!-- ============================================================== -->


<style>
#main{
	border:1px solid #000;
	width:80%;
	margin:0 auto;
	font-family: "calibri";
}
table,th,td{
	border:1px solid #000;
	border-collapse:collapse;	
	}
</style>
<script>
function myFunction() {
	  var ButtonControl = document.getElementById("btnprint");
            ButtonControl.style.visibility = "hidden";
    window.print();
}
</script>

<!-- File export -->
		<div class="row">
			<div class="col-12">
				<div class="material-card card">
					<div class="card-body">
					<?php echo $this->session->flashdata('response'); ?>
						<h3 class="card-title" align="center">Users Details List</h3>
						<p align="center"><button title="Print" id="btnprint" class="btn btn-primary" type="button" onclick="myFunction()">Print</button></p>
						<div class="table-responsive">
						<!--<table id="userTable" class="table table-striped border display">-->
						<table id="main" width="80%" align="center">

								<thead>
									<tr>
										<th>S.No</th>
										<th>First Name</th>
										<th>Last Name</th>
										<th>Email</th>
										<th>Mobile</th>
										<th width="10%">DOB</th>
										<th>Gender</th>
										
										<th>Address</th>
										<th>Created On</th>
									</tr>
								</thead>
								
								<tbody>
									<?php 
										if (count($userDetails) > 0) 
										{
											foreach($userDetails as $row)
											{   
												$user_id = $row["user_id"];
												$first_name = $row["first_name"];
												$last_name = $row["last_name"];
											    if(!empty($data['record'][0]['email'])) {  $email = $data['record'][0]['email'];} else { $email = "N/A";}//	$email = $row["email"]; 
												$mobile = $row["mobile"];
											 if($row['dob'] == '0000-00-00') $dob ='NULL'; else $dob = date('Y M d', strtotime($row['dob']));
											if(!empty($data['record'][0]['gender'])) {  $gender = $data['record'][0]['gender'];} else { $gender = "N/A";}//  $gender = $row["gender"]; 
												$location = $row["location"];
												$address = $row["address"];
												
												//$dob =  date('d M Y', strtotime($row["dob"]));
												$created_on =  date('Y M d', strtotime($row["created_time"]));
									?>
											
											<tr>
												<td> <?php echo $sn++; ?></td>
												<td> <?php echo $first_name; ?></td>
												<td> <?php echo $last_name; ?></td>
												<td> <?php echo $email; ?></td>
												<td> <?php echo $mobile; ?></td>
												<td> <?php echo $dob; ?></td>
												<td> <?php echo $gender; ?></td>
												<td> <?php echo $address; ?></td>
												<td> <?php echo $created_on; ?></td>
											
												
											</tr>
									<?php
											}
										}
									else
										{ 
										?>
											<tr><td colspan="9" align="center"><label class="label label-default">No Records</label></td></tr>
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




<?php //$this->load->view('common/footer.php'); ?>