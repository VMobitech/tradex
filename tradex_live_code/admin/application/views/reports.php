
<?php $this->load->view('common/header.php'); ?>
<!-- BEGIN PAGE CONTENT INNER -->
<div class="page-breadcrumb border-bottom">
	<div class="row">
		<div class="col-lg-3 col-md-4 col-xs-12 align-self-center">
			<h5 class="font-medium text-uppercase mb-0">Reported Products List</h5>
		</div>
		<div class="col-lg-9 col-md-8 col-xs-12 align-self-center">
			<nav aria-label="breadcrumb" class="mt-2 float-md-right float-left">
				<ol class="breadcrumb mb-0 justify-content-end p-0">
					<li class="breadcrumb-item"><a href="<?php echo SITE_URL;?>">Home</a></li>
					<li class="breadcrumb-item active" aria-current="page">Reported Products List</li>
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
						<h3 class="card-title" align="center">Reported Products List</h3>
						 <!--<p align="left">-->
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
										<th>Created Time</th>
										<th>Product Id</th>
									    <!--<th>Product Added By</th>-->
										<!--<th>Added User Mobile</th>-->
										<!--<th>Product Name</th>-->
										<th>Product Image</th>
										<!--<th>Reported By</th>-->
									    <!--<th>User Mobile</th>-->
									    <th>Reported Count</th>
									    <th>Report Reason</th>
									    
									    <th>Actions</th>
									</tr>
								</thead>
								
								<tbody>
									<?php 
										if (count($record) > 0) 
										{
											foreach($record as $row)
											{   
											
									        ?>
											<tr>
												<td> <?php echo $sn++; ?></td>
												<td> <?php echo date('d M Y', strtotime($row['created_at'].' UTC')); ?> </td>
												<td> <?php echo $row['product_id']; ?></td>
												<!--<td> <?php echo $row['added_user']; ?></td>-->
												<!--<td> <?php echo $row['added_user_mobile']; ?></td>-->
												<!--<td> <?php echo $row['name']; ?></td>-->
												<td><?php if(isset($row['display_image']) && !empty($row['display_image'])){ echo "<img src=".SITE_URL."uploads/products/".$row['display_image']." width='100px' height='100px'>" ;}else{ echo "<img src=".SITE_URL."uploads/products/No_Image_Available.jpg width='100px' height='100px'>";}?></td>
												<!--<td> <?php echo $row['first_name']." ".$row['last_name']; ?></td>-->
												<!--<td> <?php echo $row['mobile']; ?></td>-->
												<td>
												    <?php 
												        $this->db->select('DISTINCT(user_id)');
												        $this->db->from('report_ad');
												        $this->db->where('product_id',$row['product_id']);
												        
												        $cou =  $this->db->get()->result_array();
												        echo count($cou); 
												    ?>
												</td>
												<td> <?php echo $row['keyword']; ?></td>
											
												<td>
												    <a class = 'open-dialog btn waves-effect waves-light btn btn-rounded btn-success' href = '#' data-report_id='<?php echo $row['id']; ?>'  data-toggle = 'modal' data-target=".bd-example-modal-lg">View</a>
												    <?php if($row['p_status'] == 1){ ?>
												    	<a onclick="return confirm('Are you sure you want to Agree ?')" data-status="<?php echo $row['r_status']; ?>" class="btn btn-sm waves-effect waves-light btn-rounded btn-success" href="<?php echo SITE_URL.'agree_report/'.$row['product_id'];?>">Agree</a>
												    <?php }else{ ?>
												    	<a onclick="return confirm('Are you sure you want to Disagree ?')" data-status="<?php echo $row['r_status']; ?>" class="btn btn-sm waves-effect waves-light btn-rounded btn-danger" href="<?php echo SITE_URL.'disagree_report/'.$row['product_id'];?>">Disagree</a>
												    <?php }?>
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
    
		<!-- Edit Designations Modal Start-->
			
			<div class="modal fade" id="modal-default1">
			  <div class="modal-dialog">
				<div class="modal-content">
				  <div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Reported Product Details</h4>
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
     var report_id = $(this).data('report_id');
    // alert(user_id); 
	 $.ajax({
                url:'<?php echo SITE_URL;?>reported_detailsById',
                type:'POST',
                data:'report_id='+report_id,
                success:function(html){
					
                    $('#post').html(html);
                    
                }
            });
	 
	 
     
    
    $('#modal-default1').modal('show');
});
</script>

<?php $this->load->view('common/footer.php'); ?>