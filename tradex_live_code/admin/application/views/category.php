<?php $this->load->view('common/header.php'); ?>
<!-- BEGIN PAGE CONTENT INNER -->
<div class="page-breadcrumb border-bottom">
	<div class="row">
		<div class="col-lg-3 col-md-4 col-xs-12 align-self-center">
			<h5 class="font-medium text-uppercase mb-0">Categories Details</h5>
		</div>
		<div class="col-lg-9 col-md-8 col-xs-12 align-self-center">
			<nav aria-label="breadcrumb" class="mt-2 float-md-right float-left">
				<ol class="breadcrumb mb-0 justify-content-end p-0">
					<li class="breadcrumb-item"><a href="<?php echo SITE_URL;?>">Home</a></li>
					<li class="breadcrumb-item active" aria-current="page">Categories</li>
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
						<h3 class="card-title" align="center">Categories Details List</h3>
						<button type="button" class="btn btn-info btn-rounded m-t-10 mb-2 float-right"
								data-toggle="modal" data-target="#add-contact">Add New Category</button>
							<!-- Add Contact Popup Model -->
							<div id="add-contact" class="modal fade in" tabindex="-1" role="dialog"
								aria-labelledby="myModalLabel" aria-hidden="true">
								<div class="modal-dialog">
									<div class="modal-content">
										<div class="modal-header">
											<h4 class="modal-title" id="myModalLabel">Add New Category</h4>
											<button type="button" class="close" data-dismiss="modal"
												aria-hidden="true">×</button>
										</div>
										<div class="modal-body">
											<form id="update_profile" method = "post" class="form-horizontal form-material" action = "<?php echo SITE_URL; ?>add_category" enctype="multipart/form-data">
												<div class = "form-group">
												    <label>Category Image</label>
													<div class="mb-3">
														<input type="file" class="form-control" id="filImage" name = "filImage1" accept="image/jpg, image/png" required>
													</div>
												</div>
												<p id="error1" style="display:none; color:#FF0000;">
                                                Invalid Image Format! Image Format Must Be JPG, PNG.
                                                </p>
                                                <p id="error2" style="display:none; color:#FF0000;">
                                                Maximum File Size Limit is 1MB.
                                                </p>
												<div class = "form-group">
													<div class="mb-3">
														<input type="text" class="form-control" id="texCategoryName" name = "texCategoryName1" placeholder="Category Name" required >
													</div>
												</div>
												<div class="modal-footer">
													
													<input class="btn btn-info" name="submit" type="submit" value="Submit" id="submit"/>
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
										<th>Category Image</th>
										<th>Category Name</th>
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
												$category_id = $row["category_id"];
												$image = $row["logo"];
												$category_name = $row["name"];
												$created_on = date('d M Y', strtotime($row['created_time'])); 
												
									?>
											
											<tr>
												<td> <?php echo $sn++; ?></td>
												<td> <img style="width:100px;height:100px;" src="<?php echo './uploads/categories/'.$image;?>" class="img-fluid img-thumbnail"> </td>
												<td> <?php echo $category_name; ?></td>
												<td> <?php echo $created_on; ?></td>
												<?php
												if($row["status"] == 0)
												{?>
												
													<td><a onclick="return confirm('Are you sure you want to Activate?')" class="btn btn-sm waves-effect waves-light btn-rounded btn-success" href="<?php echo SITE_URL.'active_category/'.$category_id;?>">Activate</a>
													</td>
											<?php	}
												else
												{ ?>
													<td><a onclick="return confirm('Are you sure you want to De-Activate?')" class="btn btn-sm waves-effect waves-light btn-rounded btn-danger" href="<?php echo SITE_URL.'inactive_category/'.$category_id;?>">Deactivate</a>
											 		</td>
												
											
											<?php	}
												echo "<td><a class = 'open-dialog btn waves-effect waves-light btn-rounded btn-primary' href = '#' data-category_id = '$category_id' data-image = '$image' data-category_name = '$category_name'  data-toggle = 'modal' data-target = '#modal-default1'>Edit</a>  &nbsp;&nbsp; ";
												?>
															<a onclick="return confirm('Are you sure you want to Delete?')" class= "btn btn-rounded btn-danger" href="<?php echo SITE_URL.'delete_category/'.$category_id;?>"> Delete </a>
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
					<h4 class="modal-title" id="myModalLabel">Edit Category</h4>
						<button type="button" class="close" data-dismiss="modal"
							aria-hidden="true">×</button>
				  </div>
				  <div class="modal-body">
					<p>
						<form  method = "post" action = "<?php echo SITE_URL; ?>update_category" enctype="multipart/form-data">
							<input type = "hidden" id = "hidCategory" name = "hidCategory1"/>
							
							<div class = "form-group">
								<label>Category Image</label>
								<input type="text" class="form-control" id="fileImage" name="fileImage1" readonly>
								<input type="file" class="form-control" id="texImage11" name = "texImage111" accept="image/jpg, image/png" >
							</div>
							<p id="error11" style="display:none; color:#FF0000;">
                            Invalid Image Format! Image Format Must Be JPG, PNG.
                            </p>
                            <p id="error22" style="display:none; color:#FF0000;">
                            Maximum File Size Limit is 1MB.
                            </p>
							<div class = "form-group">
								<label>Category Name</label>
								<input type="text" class="form-control" id="texCategoryName11" name = "texCategoryName111" required >
							</div>
							<div class="modal-footer">
								<button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
								<input class="btn btn-primary" name="submit" type="submit" value="Submit" id="submit"/>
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
         "buttons": [
         {
            extend: 'pdf',
            exportOptions: {  columns: [0, 2, 3, 4] }
         },
          {
            extend: 'print',
            exportOptions: {  columns: [0, 2, 3, 4] }
         },
     
         {
            extend: 'csv',
            exportOptions: {  columns: [0, 2, 3, 4] }
         },
      ],
     // "order": [[ 3, "desc" ]]
   });   



} );
</script>
<?php $this->load->view('common/footer.php'); ?>
<script>

//$('input[type="submit"]').prop("disabled", true);
var a=0;
//binds to onchange event of your input field
$('#filImage').bind('change', function() {
if ($('input:submit').attr('disabled',false)){
 $('input:submit').attr('disabled',true);
 }
var ext = $('#filImage').val().split('.').pop().toLowerCase();
if ($.inArray(ext, ['gif','png','jpg','jpeg']) == -1){
 $('#error1').slideDown("slow");
 $('#error2').slideUp("slow");
 a=0;
 }else{
 var picsize = (this.files[0].size);
 if (picsize > 1000000){
 $('#error2').slideDown("slow");
 a=0;
 }else{
 a=1;
 $('#error2').slideUp("slow");
 }
 $('#error1').slideUp("slow");
 if (a==1){
 $('input:submit').attr('disabled',false);
 }
}
});
</script>

<script>

//$('input[type="submit"]').prop("disabled", true);
var a=0;
//binds to onchange event of your input field
$('#texImage11').bind('change', function() {
if ($('input:submit').attr('disabled',false)){
 $('input:submit').attr('disabled',true);
 }
var ext = $('#texImage11').val().split('.').pop().toLowerCase();
if ($.inArray(ext, ['gif','png','jpg','jpeg']) == -1){
 $('#error11').slideDown("slow");
 $('#error22').slideUp("slow");
 a=0;
 }else{
 var picsize = (this.files[0].size);
 if (picsize > 1000000){
 $('#error22').slideDown("slow");
 a=0;
 }else{
 a=1;
 $('#error22').slideUp("slow");
 }
 $('#error11').slideUp("slow");
 if (a==1){
 $('input:submit').attr('disabled',false);
 }
}
});
</script>

<script>
	$(document).on("click", ".open-dialog", function () {
     var category_id = $(this).data('category_id');
     var image = $(this).data('image');
     var category_name = $(this).data('category_name');
     
     $(".modal-body #hidCategory").val( category_id );
     $(".modal-body #fileImage").val( image );
     $(".modal-body #texCategoryName11").val( category_name );
     
    $('#modal-default1').modal('show');
});



 /*$(function() {
        $('#texCategoryName').on('keypress', function(e) {
            if (e.which == 32){
                console.log('Space Detected');
                return false;
            }
        });
});*/

</script>

