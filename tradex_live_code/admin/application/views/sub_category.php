<?php $this->load->view('common/header.php'); ?>
<!-- BEGIN PAGE CONTENT INNER -->
<div class="page-breadcrumb border-bottom">
	<div class="row">
		<div class="col-lg-3 col-md-4 col-xs-12 align-self-center">
			<h5 class="font-medium text-uppercase mb-0">Sub Categories Details</h5>
		</div>
		<div class="col-lg-9 col-md-8 col-xs-12 align-self-center">
			<nav aria-label="breadcrumb" class="mt-2 float-md-right float-left">
				<ol class="breadcrumb mb-0 justify-content-end p-0">
					<li class="breadcrumb-item"><a href="<?php echo SITE_URL;?>">Home</a></li>
					<li class="breadcrumb-item active" aria-current="page">Sub Categories</li>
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
						<h3 class="card-title" align="center">Sub Categories Details List</h3>
						<button type="button" class="btn btn-info btn-rounded m-t-10 mb-2 float-right"
								data-toggle="modal" data-target="#add-contact">Add New Sub-Category</button>
							<!-- Add Contact Popup Model -->
							<div id="add-contact" class="modal fade in" tabindex="-1" role="dialog"
								aria-labelledby="myModalLabel" aria-hidden="true">
								<div class="modal-dialog">
									<div class="modal-content">
										<div class="modal-header">
											<h4 class="modal-title" id="myModalLabel">Add New Sub-Category</h4>
											<button type="button" class="close" data-dismiss="modal"
												aria-hidden="true">×</button>
										</div>
										<div class="modal-body">
											<form method = "post" class="form-horizontal form-material" action = "<?php echo SITE_URL; ?>add_sub_category" >
												<div class = "form-group">
													<div class="mb-3">
														<select class="form-control" id="selCategory" name="selCategory1" required>
															<option value="">Select Category</option>
															<?php 
																foreach($category as $row1)
																{
																	$category_id = $row1["category_id"];
																	$category_name = $row1["name"];
																	
																	echo "<option value='$category_id'>$category_name</option>";
																}
															?>
														</select>	
													</div>
												</div>
												<div class = "form-group">
													<div class="mb-3">
														<input type="text" class="form-control" id="texSubCategoryName" name = "texSubCategoryName1" placeholder="Sub Category Name" required >
													</div>
												</div>
												<div class="modal-footer">
													
													<input type="submit" class="btn btn-info" value = "Submit"/>
													<button type="button" class="btn btn-default waves-effect"
														data-dismiss="modal">Cancel</button>
												</div>
											</form>
										</div>
										
									</div>
									<!-- /.modal-content -->
								</div>
								<!-- /.modal-dialog -->
							</div>
						<div class="table-responsive">
							<table id="file_export" class="table table-striped border display">
								<thead>
									<tr>
										<th>S.No</th>
										<th>Category Name</th>
										<th>Sub Category Name</th>
										<th>Created On</th>
										<th>Status</th>
										<th>Action</th>
									</tr>
								</thead>
								
								<tbody>
									<?php 
										if (count($sub_category) > 0) 
										{
											foreach($sub_category as $row)
											{   
												$sub_category_id = $row["sub_category_id"];
												$category_id = $row["category_id"];
												$category_name = $row["category_name"];
												$sub_category_name = $row["name"];
												$created_on = date('d M Y', strtotime($row['created_time'])); 
									?>
											
											<tr>
												<td> <?php echo $sn++; ?></td>
												<td> <?php echo $category_name; ?></td>
												<td> <?php echo $sub_category_name; ?></td>
												<td> <?php echo $created_on; ?></td>
											<?php
												if($row["status"] == 0)
												{?>
												
													<td><a onclick="return confirm('Are you sure you want to Activate?')" class="btn btn-sm waves-effect waves-light btn-rounded btn-success" href="<?php echo SITE_URL.'active_sub_category/'.$sub_category_id;?>">Activate</a>
													</td>
											<?php	}
												else
												{ ?>
													<td><a onclick="return confirm('Are you sure you want to De-Activate?')" class="btn btn-sm waves-effect waves-light btn-rounded btn-danger" href="<?php echo SITE_URL.'inactive_sub_category/'.$sub_category_id;?>">Deactivate</a>
											 		</td>
												
											
											<?php	}
												echo "<td><a class = 'open-dialog btn waves-effect waves-light btn-rounded btn-primary' href = '#' data-sub_category_id = '$sub_category_id' data-category_id = '$category_id' data-sub_category_name = '$sub_category_name'  data-toggle = 'modal' data-target = '#modal-default1'>Edit</a>  &nbsp;&nbsp; ";
												?>
															<a onclick="return confirm('Are you sure you want to Delete?')" class= "btn btn-rounded btn-danger" href="<?php echo SITE_URL.'delete_sub_category/'.$sub_category_id;?>"> Delete </a>
													</td> 
												
											</tr>
									<?php
											}
										}
									else
										{ 
										?>
											<tr><td colspan="6" align="center"><label class="label label-default">No Records</label></td></tr>
										<?php 
										}
									?>
								</tbody>
								<!--<tfoot>
									<tr>
										<th>S.No</th>
										<th>Category Image</th>
										<th>Category Name</th>
										<th>Created On</th>
										<th>Status</th>
										<th>Action</th>
									</tr>
								</tfoot>-->
							</table>
						</div>
					</div>
				</div>
			</div>
			
			<!-- Edit Designations Modal Start-->
			
			<div class="modal fade" id="modal-default1">
			  <div class="modal-dialog">
				<div class="modal-content">
				  <div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Edit Sub Category</h4>
						<button type="button" class="close" data-dismiss="modal"
							aria-hidden="true">×</button>
				  </div>
				  <div class="modal-body">
					<p>
						<form method = "post" action = "<?php echo SITE_URL; ?>update_sub_category">
							<input type = "hidden" id = "hidSubCategory" name = "hidSubCategory1"/>
							
							<div class = "form-group">
								<label>Category Name</label>
								
								<select class="form-control" id="selCategory11" name="selCategory111" >
									<option value="">Select Category</option>
									<?php 
										foreach($category as $row2)
										{
											$category_id = $row2["category_id"];
											$category_name = $row2["name"];
											
											echo "<option value='$category_id'>$category_name</option>";
										}
									?>
								</select>
							</div>
							<div class = "form-group">
								<label>Sub Category Name</label>
								<input type="text" class="form-control" id="texSubCategoryName11" name = "texSubCategoryName111" required >
							</div>
							<div class="modal-footer">
								<button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
								<input type="submit" class="btn btn-primary" value = "Update"/>
							</div>
						</form>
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
 <script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script type="text/javascript" src="//cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<script>

$(document).ready(function() {


   $('#file_export').DataTable({

      "pageLength": 25,
      "dom": 'lBfrtip',
        /* "buttons": [
         {
         extend: 'collection',
         text: 'Export',
            buttons: ['copy', 'excel','csv', 'pdf', 'print']
         }
      ]*/
      
       "buttons": [
         {
            extend: 'pdf',
            exportOptions: {  columns: [0, 1, 2, 3, 4] }
         },
          {
            extend: 'print',
            exportOptions: {  columns: [ 0, 1, 2, 3, 4] }
         },
         {
            extend: 'csv',
            exportOptions: {  columns: [ 0, 1, 2, 3, 4] }
         },
      ]
   });   



} );
</script>
<?php $this->load->view('common/footer.php'); ?>
<script>
	$(document).on("click", ".open-dialog", function () {
     var sub_category_id = $(this).data('sub_category_id');
     var category_id = $(this).data('category_id');
     var sub_category_name = $(this).data('sub_category_name');
     
     $(".modal-body #hidSubCategory").val( sub_category_id );
     $(".modal-body #selCategory11").val( category_id );
     $(".modal-body #texSubCategoryName11").val( sub_category_name );
     
    $('#modal-default1').modal('show');
});
</script>