<?php $this->load->view('common/header.php'); ?>
<!-- BEGIN PAGE CONTENT INNER -->
<div class="page-breadcrumb border-bottom">
	<div class="row">
		<div class="col-lg-3 col-md-4 col-xs-12 align-self-center">
			<h5 class="font-medium text-uppercase mb-0">UnSold Products</h5>
		</div>
		<div class="col-lg-9 col-md-8 col-xs-12 align-self-center">
			<nav aria-label="breadcrumb" class="mt-2 float-md-right float-left">
				<ol class="breadcrumb mb-0 justify-content-end p-0">
					<li class="breadcrumb-item"><a href="<?php echo SITE_URL;?>">Home</a></li>
					<li class="breadcrumb-item active" aria-current="page">UnSold Products</li>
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
						<h3 class="card-title" align="center">UnSold Product List</h3>
						<div class="table-responsive">
							<!--<table id="product_export" class="table table-striped border display">-->
							<table id="userTable" class="table table-striped border display">
								<thead>
									<tr>
										<th>S.No</th>
										<!--<th>User Name</th>-->
										<th>Product Name</th>
										<th>Mobile</th>
										<th>Categories Name</th>
										<th>Sub Categories</th>
										<th>Description</th>
										<th>Status</th>
										<th>View</th>
										<th>Product State</th>
										<th>Action</th>
									</tr>
								</thead>
								
								<tbody>
									<?php 
										if (count($record) > 0) 
										{
											foreach($record as $row)
											{   
												$product_id = $row["product_id"];
												$first_name = $row["first_name"];
												$last_name = $row["last_name"];
												$product_name = $row["name"];
												$mobile = $row["mobile_number"];
												$category_name = $row["category_name"];
												$sub_category_name = $row["sub_category_name"];
												$description = $row["description"];
									?>
											
											<tr>
												<td> <?php echo $sn++; ?></td>
												<!--<td> <?php echo $first_name." ".$last_name; ?></td>-->
												<td> <?php echo $product_name; ?></td>
												<td> <?php echo $mobile; ?></td>
												<td> <?php echo $category_name; ?></td>
												<td> <?php echo $sub_category_name; ?></td>
												<td> <?php echo substr($description, 0, 20); ?>'... <a href="<?php echo SITE_URL.'view_product/'.$product_id;?>"><b style="color:blue;">Read More</b></a>'</td>
												<td> <?php echo ($row['status']==1)?'Active':'De-active';?></td> 
												<td>
													<a class="btn btn-sm waves-effect waves-light btn-rounded btn-primary" href="<?php echo SITE_URL.'view_product/'.$product_id;?>" target="_blank">View</a>
												</td>
											    <td> <a class="btn btn-sm waves-effect waves-light btn-rounded btn-success" style="color:white;font-size:12px;"><?php echo ($row['is_sold']==1)?'Is Sold':'Un-sold'; ?></a></td>
												<?php
											if($row["status"] == 1)
												{
												?>
													<td>
														<!--<a onclick="return confirm('Are you sure you want to De-Activate?')" class="btn btn-sm waves-effect waves-light btn-rounded btn-danger" href="<?php echo SITE_URL.'inactive_product/'.$product_id;?>">
														Deactivate</a>--> <!-- old 14-06-2023-->
														
														<a onclick="return confirm('Are you sure you want to Delete?')" class="btn btn-sm waves-effect waves-light btn-rounded btn-danger" 
														    href="<?php echo SITE_URL.'inactive_product/'.$product_id;?>">Delete</a>
													</td>
												<?php 
												}
												else
												{
												?>
													<td>
														<a onclick="return confirm('Are you sure you want to Activate?')" class="btn btn-sm waves-effect waves-light btn-rounded btn-success" href="<?php echo SITE_URL.'active_product/'.$product_id;?>">Activate</a>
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
											<tr><td colspan="9" align="center"><label class="label label-default">No Records</label></td></tr>
										<?php 
										}
									?>
								</tbody>
								<!--<tfoot>
									<tr>
										<th>S.No</th>
										<th>User Name</th>
										<th>Product Name</th>
										<th>Mobile</th>
										<th>Categories Name</th>
										<th>Sub Categories</th>
										<th>Description</th>
										<th>View</th>
										<th>Action</th>
									</tr>
								</tfoot>-->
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
   // $('#example').DataTable();
   // "pageLength": 100
   
  /* $('#userTable').dataTable( {
  "pageLength": 100
  
  
} );*/
    
	$('#userTable').DataTable({
		 
		 "pageLength": 10,
		 "dom": 'lBfrtip',
		/* "buttons": [
            {
                extend: 'collection',
                text: 'Export',
                buttons: [ 'copy', 'excel', 'csv', 'pdf', 'print']
            }
        ]*/
        
          "buttons": [
         {
            extend: 'pdf',
            exportOptions: {  columns: [0, 1, 2, 3, 4, 5, 6, 8,] }
         },
          {
            extend: 'print',
            exportOptions: {  columns: [0, 1, 2, 3, 4, 5, 6, 8] }
         },
         {
            extend: 'csv',
            exportOptions: {  columns: [0, 1, 2, 3, 4, 5, 6, 8] }
         },
      ]
	});	
    
    
    
} );
</script>


<?php $this->load->view('common/footer.php'); ?>