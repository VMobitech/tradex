<?php $this->load->view('common/header.php'); ?>
<!-- BEGIN PAGE CONTENT INNER -->
<div class="page-breadcrumb border-bottom">
	<div class="row">
		<div class="col-lg-3 col-md-4 col-xs-12 align-self-center">
			<h5 class="font-medium text-uppercase mb-0">Users Details</h5>
		</div>
		<div class="col-lg-9 col-md-8 col-xs-12 align-self-center">
			<nav aria-label="breadcrumb" class="mt-2 float-md-right float-left">
				<ol class="breadcrumb mb-0 justify-content-end p-0">
					<li class="breadcrumb-item"><a href="<?php echo SITE_URL;?>">Home</a></li>
					<li class="breadcrumb-item active" aria-current="page">users</li>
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
						<h3 class="card-title" align="center">Users Details List</h3>
						<div class="table-responsive">
							<table id="file_export" class="table table-striped border display">
								<thead>
									<tr>
										<th>S.No</th>
										<th>First Name</th>
										<th>Last Name</th>
										<th>Email</th>
										<th>Mobile</th>
										<th>DOB</th>
										<th>Gender</th>
										<th>Created On</th>
										<th>Status</th>
										<th>Action</th>
									</tr>
								</thead>
								
								<tbody>
									<?php 
										if (count($record) > 0) 
										{
											foreach($record as $row)
											{   
												$user_id = $row["user_id"];
												$first_name = $row["first_name"];
												$last_name = $row["last_name"];
												$email = $row["email"];
												$mobile = $row["mobile"];
												$dob = $row["dob"];
												$gender = $row["gender"];
												$created_on = $row["created_time"];
									?>
											
											<tr>
												<td> <?php echo $sn++; ?></td>
												<td> <?php echo $first_name; ?></td>
												<td> <?php echo $last_name; ?></td>
												<td> <?php echo $email; ?></td>
												<td> <?php echo $mobile; ?></td>
												<td> <?php echo $dob; ?></td>
												<td> <?php echo $gender; ?></td>
												<td> <?php echo $created_on; ?></td>
												<?php
												if($row["status"] == 0)
												{
													echo "<td><span class='btn btn-rounded btn-warning'>Pending</span></td>";
												?>
													<td>
														<a onclick="return confirm('Are you sure you want to Block?')" class="btn waves-effect waves-light btn-rounded btn-secondary" href="<?php echo SITE_URL.'block_user/'.$user_id;?>">Block</a>&nbsp;&nbsp;
														<a onclick="return confirm('Are you sure you want to Unblock?')" class="btn waves-effect waves-light btn-rounded btn-primary" href="<?php echo SITE_URL.'unblock_user/'.$user_id;?>">Unblock</a>
													</td>
												<?php
												}
												elseif($row["status"] == 1)
												{
													echo "<td><span class='btn btn-rounded btn-success'>Unblock</span></td>";
												?>
													<td>
														<a onclick="return confirm('Are you sure you want to Block?')" class="btn waves-effect waves-light btn-rounded btn-primary" href="<?php echo SITE_URL.'block_user/'.$user_id;?>">Block</a>
													</td>
												<?php 
												}
												else
												{
													echo "<td><span class='btn btn-rounded btn-danger'>Blocked</span></td>";
												?>
													<td>
														<a onclick="return confirm('Are you sure you want to Unblock?')" class="btn waves-effect waves-light btn-rounded btn-secondary" href="<?php echo SITE_URL.'unblock_user/'.$user_id;?>">Unblock</a>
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
								<tfoot>
									<tr>
										<th>S.No</th>
										<th>First Name</th>
										<th>Last Name</th>
										<th>Email</th>
										<th>Mobile</th>
										<th>DOD</th>
										<th>Gender</th>
										<th>Created On</th>
										<th>Status</th>
										<th>Action</th>
									</tr>
								</tfoot>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>	
</div>

<?php $this->load->view('common/footer.php'); ?>