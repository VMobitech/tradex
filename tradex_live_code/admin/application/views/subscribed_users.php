<?php $this->load->view('common/header.php'); ?>
<!-- BEGIN PAGE CONTENT INNER -->
<div class="page-breadcrumb border-bottom">
	<div class="row">
		<div class="col-lg-3 col-md-4 col-xs-12 align-self-center">
			<h5 class="font-medium text-uppercase mb-0">Subscribed Users List</h5>
		</div>
		<div class="col-lg-9 col-md-8 col-xs-12 align-self-center">
			<nav aria-label="breadcrumb" class="mt-2 float-md-right float-left">
				<ol class="breadcrumb mb-0 justify-content-end p-0">
					<li class="breadcrumb-item"><a href="<?php echo SITE_URL;?>">Home</a></li>
					<li class="breadcrumb-item active" aria-current="page">Subscribed Users</li>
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
						<h3 class="card-title" align="center">Subscribed Users</h3>
						 <p align="left">
						     <!--<a href="<?php echo SITE_URL.'export_userDetails/'?>"><button title="CSV" class="btn btn-primary" type="button">CSV</button></a>-->
						     <!--<a href="<?php echo SITE_URL.'print_userDetails/'?>" target="_blank"><button title="Print" class="btn btn-info" type="button">Print</button></a>-->
						    <!-- <button onClick="window.print()" >Print</button>-->
						 </p>
						<div class="table-responsive">
							<!--<table id="example" class="table table-striped border display">-->
							<table id="userTable" class="table table-striped border display">
								<thead>
									<tr>
										<th>S.No</th>
										<th>User Name</th>
										<th>Mobile Number</th>
										<th>Amount</th>
										<th>Plan</th>
									    <!--<th>Transaction Status</th>-->
									    <th>Actons</th>
									</tr>
								</thead>
								
								<tbody>
								       <span style="margin-left: 988px;">Total Revenue:&nbsp<b>Rs:<?php  $query = $this->db->select('u.*,subscriptions.*,payment_txn_status.transaction_id,payment_txn_status.txn_status,payment_txn_status.id,payment_txn_status.amount_paid');
                                                                                                                $this->db->from('user u');
                                                                                                                $this->db->join('subscriptions', 'subscriptions.id=u.sub_plan_id');
                                                                                                                $this->db->join('payment_txn_status', 'u.user_id=payment_txn_status.customer_id');
                                                                                                                $this->db->where('u.sub_plan_id!=',0);
                                                                                                                $this->db->where('u.status',1);
                                                                                                                $this->db->group_by('payment_txn_status.customer_id');
                                                                                                                $this->db->order_by('payment_txn_status.created_at','DESC');
                                                                                                                $data = $this->db->get()->result();
                                                                                                                $totalAmount = 0;
                                                                                                            foreach ($data as $order) {
                                                                                                                $totalAmount += $order->amount_paid;
                                                                                                            }
                                                                                                    
                                                                                                            echo  $totalAmount;
                                                                                                            ?></b>
                                                                                                                
                                        </span>
										<?php 
										if (count($subscribed_users) > 0) 
										{
										    $i=1;
											foreach($subscribed_users as $row)
											{   
									    ?>
											
											<tr>
												<td> <?php echo $i++; ?></td>
										        <td> <?php echo $row['first_name']." ".$row['last_name']; ?></td>
										        <td> <?php echo $row['mobile']; ?></td>
											    <td> <?php echo $row['amount_paid']; ?></td>
											    <td> <?php echo $row['title']; ?></td>
											    <!--<td><?php if($row['txn_status'] == 1){echo 'Success';}else{echo 'Failed';}?></td>-->
										        <td>
										            <a class = 'open-dialog btn waves-effect waves-light btn btn-rounded btn-success' href = '#' 
										        data-user_id='<?php echo $row['user_id']; ?>'  data-toggle = 'modal' data-target=".bd-example-modal-lg">View</a>  
										        &nbsp;&nbsp;
										        </td>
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
			
			<script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script type="text/javascript" src="//cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <script>
    $(document).ready(function() {
    $('#userTable').dataTable( {
  "pageLength": 10
    } );
} );
    </script>
    
			<!-- Edit Designations Modal Start-->
			
			<div class="modal fade" id="modal-default1">
			  <div class="modal-dialog">
				<div class="modal-content">
				  <div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">User Profile</h4>
						<button type="button" class="close" data-dismiss="modal"
    						aria-hidden="true">×</button>
    				  </div>
    				  <div class="modal-body">
    			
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
     //alert(user_id); 
	 $.ajax({
                url:'<?php echo SITE_URL;?>transactionId',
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