<?php $this->load->view('common/header.php'); ?>
<!-- BEGIN PAGE CONTENT INNER -->
<div class="page-breadcrumb border-bottom">
	<div class="row">
		<div class="col-lg-3 col-md-4 col-xs-12 align-self-center">
			<h5 class="font-medium text-uppercase mb-0">Area List</h5>
		</div>
		<div class="col-lg-9 col-md-8 col-xs-12 align-self-center">
			<nav aria-label="breadcrumb" class="mt-2 float-md-right float-left">
				<ol class="breadcrumb mb-0 justify-content-end p-0">
					<li class="breadcrumb-item"><a href="<?php echo SITE_URL;?>">Home</a></li>
					<li class="breadcrumb-item active" aria-current="page">Area</li>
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
						<h3 class="card-title" align="center">Area List</h3>
						<button type="button" class="btn btn-info btn-rounded m-t-10 mb-2 float-right"
								data-toggle="modal" data-target="#add-contact">Add New Area</button>
							<!-- Add Contact Popup Model -->
							<div id="add-contact" class="modal fade in" tabindex="-1" role="dialog"
								aria-labelledby="myModalLabel" aria-hidden="true">
								<div class="modal-dialog">
									<div class="modal-content">
										<div class="modal-header">
											<h4 class="modal-title" id="myModalLabel">Add New Area</h4>
											<button type="button" class="close" data-dismiss="modal"
												aria-hidden="true">×</button>
										</div>
										<div class="modal-body">
											<form method = "post" class="form-horizontal form-material" action = "<?php echo SITE_URL; ?>add_area" >
												<div class = "form-group">
													<div class="mb-3">
														<select class="form-control" id="city_id" name="city_id" required>
															<option value="">Select City</option>
															<?php 
																foreach($cities as $row1)
																{
																	$city_id = $row1["city_id"];
																	$city_name = $row1["name"];
																	
																	echo "<option value='$city_id'>$city_name</option>";
																}
															?>
														</select>	
													</div>
												</div>
												<div class = "form-group">
													<div class="mb-3">
														<input type="text" class="form-control" id="name" name = "name" placeholder="Area Name" required >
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
										<th>City Name</th>
										<th>Area Name</th>
										<th>Action</th>
									</tr>
								</thead>
								
								<tbody>
									<?php 
										if (count($record) > 0) 
										{
											foreach($record as $row)
											{   
												$area_id = $row["area_id"];
												$city_id = $row["city_id"];
												$city_name = $row["city_name"];
												$area_name = $row["name"];
									?>
											
											<tr>
												<td> <?php echo $sn++; ?></td>
												<td> <?php echo $city_name; ?></td>
												<td> <?php echo $area_name; ?></td>
												<?php
												echo "<td><a class = 'open-dialog btn waves-effect waves-light btn-rounded btn-primary' href = '#' data-area_id = '$area_id' data-city_id = '$city_id' data-area_name = '$area_name'  data-toggle = 'modal' data-target = '#modal-default1'>Edit</a>  &nbsp;&nbsp; ";
												?>
															<a onclick="return confirm('Are you sure you want to Delete?')" class= "btn btn-rounded btn-danger" href="<?php echo SITE_URL.'delete_area/'.$area_id;?>"> Delete </a>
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
								<!--<tfoot>
									<tr>
										<th>S.No</th>
										<th>City Name</th>
										<th>Area Name</th>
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
					<h4 class="modal-title" id="myModalLabel">Edit Area</h4>
						<button type="button" class="close" data-dismiss="modal"
							aria-hidden="true">×</button>
				  </div>
				  <div class="modal-body">
					<p>
						<form method = "post" action = "<?php echo SITE_URL; ?>update_area">
							<input type = "hidden" id = "area_id" name = "area_id"/>
							
							<div class = "form-group">
								<label>City Name</label>
								<select class="form-control" id="city_id1" name="city_id" required>
									<option value="">Select City</option>
									<?php 
										foreach($cities as $row1)
										{
											$city_id = $row1["city_id"];
											$city_name = $row1["name"];
											
											echo "<option value='$city_id'>$city_name</option>";
										}
									?>
								</select>
							</div>
							<div class = "form-group">
								<label>Area Name</label>
								<input type="text" class="form-control" id="area_name1" name = "name" placeholder="Area Name" required />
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

      "pageLength": 10,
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
            exportOptions: {  columns: [0, 1, 2] }
         },
          {
            extend: 'print',
            exportOptions: {  columns: [ 0, 1, 2] }
         },
         {
            extend: 'csv',
            exportOptions: {  columns: [ 0, 1, 2] }
         },
      ]
   });   



} );
</script>
<?php $this->load->view('common/footer.php'); ?>
<script>
	$(document).on("click", ".open-dialog", function () {
     var area_id = $(this).data('area_id');
     var city_id = $(this).data('city_id');
     var area_name = $(this).data('area_name');
     
     $(".modal-body #area_id").val( area_id );
     $(".modal-body #city_id1").val( city_id );
     $(".modal-body #area_name1").val( area_name );
     
    $('#modal-default1').modal('show');
});
</script>