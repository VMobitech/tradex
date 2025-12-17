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
						<h3 class="card-title" align="center">Enquiries</h3>
						<div class="table-responsive">
							<!--<table id="example" class="table table-striped border display"> userTable-->
							<table id="userTable" class="table table-striped border display">
								<thead>
									<tr>
										<th>S.No</th>
										<th>Created On</th>
										<th>Name</th>
										<th>Email</th>
										<th>Mobile</th>
									    <th>Subject</th>
									<!--	<th></th>-->
									
										
										<th width="10%">Action</th>
									</tr>
								</thead>
								
								<tbody>
									<?php 
										if (count($record) > 0) 
										{
											foreach($record as $row)
											{   
												$contact_id = $row["contact_id"];
												$name = $row["name"];
												$email = $row["email"];
												$mobile = $row["mobile"];
												$subject = $row["subject"];
												$message = $row["message"];
												
												$created_on =  date('d M Y', strtotime($row["created_time"]));
									?>
											
											<tr>
												<td> <?php echo $sn++; ?></td>
												<td> <?php echo $created_on; ?></td>
												<td> <?php echo $name; ?></td>
												<td> <?php echo $email; ?></td>
												<td> <?php echo $mobile; ?></td>
											    <td> <?php echo $subject; ?></td>
											   <!-- <td><center><a data-toggle="collapse" data-parent="#accordion" href="#storagedetails<?php echo $contact_id; ?> ">
                                                     <button type="button" class="btn btn-primary btn-circle btn-sm"><i class="fas fa-angle-down"></i></button>
                                                     </a></center></td>-->
												
												<td> <a onclick="return confirm('Are you sure you want to Delete?')" class= "btn btn-rounded btn-danger" 
												        href="<?php echo SITE_URL.'delete_enquiry/'.$contact_id;?>"> Delete </a>
												</td>
											</tr>
											
											<tr>
                                                <td colspan="8" class="hiddenRow" style="padding:0px !important">
                                                   <div id="storagedetails<?php echo $contact_id; ?>" class="panel-collapse collapse">
                                                        <div class="panel-body">
                                                            <div class="col-xs-2">
                                                                    <strong>Message:</strong>&nbsp;<?=$message;?>
                                                            </div>
                                                            
                                                        </div>
                                                    </div> 
                                                </td>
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
    $('#userTable').dataTable( {
  "pageLength": 100
} );
    </script>

<?php $this->load->view('common/footer.php'); ?>