<?php $this->load->view('common/header.php'); ?>
<!-- BEGIN PAGE CONTENT INNER -->
<div class="page-breadcrumb border-bottom">
	<div class="row">
		<div class="col-lg-3 col-md-4 col-xs-12 align-self-center">
			<h5 class="font-medium text-uppercase mb-0">Advertisements Details</h5>
		</div>
		<div class="col-lg-9 col-md-8 col-xs-12 align-self-center">
			<nav aria-label="breadcrumb" class="mt-2 float-md-right float-left">
				<ol class="breadcrumb mb-0 justify-content-end p-0">
					<li class="breadcrumb-item"><a href="<?php echo SITE_URL;?>">Home</a></li>
					<li class="breadcrumb-item active" aria-current="page">Advertisements</li>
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
						<h3 class="card-title" align="center">Advertisements Details List</h3>
						<button type="button" class="btn btn-info btn-rounded m-t-10 mb-2 float-right"
								data-toggle="modal" data-target="#add-contact">Add New Advertisement</button>
							<!-- Add Contact Popup Model -->
							<div id="add-contact" class="modal fade in" tabindex="-1" role="dialog"
								aria-labelledby="myModalLabel" aria-hidden="true">
								<div class="modal-dialog">
									<div class="modal-content">
										<div class="modal-header">
											<h4 class="modal-title" id="myModalLabel">Add New Advertisement</h4>
											<button type="button" class="close" data-dismiss="modal"
												aria-hidden="true">×</button>
										</div>
										<div class="modal-body">
											<form method = "post" class="form-horizontal form-material" action = "<?php echo SITE_URL; ?>add_advertisement" enctype="multipart/form-data">
												<div class = "form-group">
												    <label>Advertisement Image</label>
													<div class="mb-3">
														<input type="file" class="form-control" id="filImage" name = "filImage1" accept="image/jpg, image/png, image/gif" required> 
													</div>
												</div>
												<p id="error1" style="display:none; color:#FF0000;">
                                                Invalid Image Format! Image Format Must Be JPG, PNG, GIF.
                                                </p>
                                                <p id="error2" style="display:none; color:#FF0000;">
                                                Maximum File Size Limit is 1500 KB.
                                                </p>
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
										<th>Advertisement Image</th>
										<th>Action</th>
									</tr>
								</thead>
								
								<tbody>
									<?php 
										if (count($record) > 0) 
										{
											foreach($record as $row)
											{   
												$id = $row["id"];
												$banner = $row["banner"];
												$url = $row["url"];
												
												
									?>
											
											<tr>
												<td> <?php echo $sn++; ?></td>
												<td> <img style="width:100px;height:100px;" src="<?php echo SITE_URL.'uploads/ads/'.$banner;?>" class="img-fluid img-thumbnail"> </td>
											
												
											
											<?php
											
											echo "<td><a class = 'open-dialog btn waves-effect waves-light btn-rounded btn-primary' href = '#' data-url = '$url' data-id = '$id' data-banner = '$banner'  data-toggle = 'modal' data-target = '#modal-default1'>Edit</a>  &nbsp;&nbsp; ";
												?>
															<a onclick="return confirm('Are you sure you want to Delete?')" class= "btn btn-rounded btn-danger" href="<?php echo SITE_URL.'delete_advertisement/'.$id;?>"> Delete </a>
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
								<tfoot>
									<tr>
										<th>S.No</th>
										<th>Advertisement Image</th>
										<th>Action</th>
									</tr>
								</tfoot>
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
					<h4 class="modal-title" id="myModalLabel">Edit Advertisement</h4>
						<button type="button" class="close" data-dismiss="modal"
							aria-hidden="true">×</button>
				  </div>
				  <div class="modal-body">
					<p>
						<form method = "post" action = "<?php echo SITE_URL; ?>update_advertisement" enctype="multipart/form-data">
							<input type = "hidden" id = "hidAdsId" name = "hidAdsId1"/>
								<div class = "form-group">
								    <label for="url">Url</label>
								    <input type="text" class="form-control" id="url" name="url" >
							    </div>
							
							<div class = "form-group">
								<label>Advertisement Image</label>
								<input type="text" class="form-control" id="fileImage" name="fileImage1" readonly>
								<input type="file" class="form-control" id="texImage11" name = "texImage111" accept="image/jpg, image/png, image/gif">
							</div>
							<p id="error11" style="display:none; color:#FF0000;">
                            Invalid Image Format! Image Format Must Be JPG, PNG.
                            </p>
                            <p id="error22" style="display:none; color:#FF0000;">
                            Maximum File Size Limit is 1500 KB.
                            </p>
							<div class="modal-footer">
								<button type="button" class="btn btn-default pull-left" data-dismiss="modal">Close</button>
								<input class="btn btn-primary" name="submit" type="submit" value="Submit"/>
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

      "pageLength": 100,
      "dom": 'lBfrtip',
         "buttons": [
         {
            extend: 'pdf',
            exportOptions: {  columns: [0, 1] }
         },
          {
            extend: 'print',
            exportOptions: {  columns: [0, 1] }
         },
     
         {
            extend: 'csv',
            exportOptions: {  columns: [0, 1] }
         },
      ]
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
     var id = $(this).data('id');
     var banner = $(this).data('banner');
     var url = $(this).data('url');
     
     $(".modal-body #hidAdsId").val( id );
     $(".modal-body #url").val( url );
     $(".modal-body #fileImage").val( banner );
     
    $('#modal-default1').modal('show');
});
</script>