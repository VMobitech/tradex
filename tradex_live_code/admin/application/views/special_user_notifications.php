
<?php $this->load->view('common/header.php'); ?>

<!-- BEGIN PAGE CONTENT INNER -->
<div class="page-breadcrumb border-bottom">
	<div class="row">
		<div class="col-lg-3 col-md-4 col-xs-12 align-self-center">
			<h5 class="font-medium text-uppercase mb-0">Notifications</h5>
		</div>
		<div class="col-lg-9 col-md-8 col-xs-12 align-self-center">
			<nav aria-label="breadcrumb" class="mt-2 float-md-right float-left">
				<ol class="breadcrumb mb-0 justify-content-end p-0">
					<li class="breadcrumb-item"><a href="<?php echo SITE_URL;?>">Home</a></li>
					<li class="breadcrumb-item active" aria-current="page">Subscribed User Notifications</li>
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
	<div class="col-7">
		<div class="card">
		    <?php echo $this->session->flashdata('response'); ?>
			<div class="card-body">
				<h4 class="card-title">Subscribed User Notifications</h4>
				<div class="row">
					<div class="col-md-12">
						<form class="form-horizontal r-separator" autocomplete="off" method="post" action="<?php echo SITE_URL;?>send_special_notifications_to_users">
							<div class="card-body">
							  
        						<div class="form-group row align-items-center mb-0">
        						    <label for="inputEmail3" class="col-3 text-right control-label col-form-label">Subject</label>
        						    <div class="col-9 border-left pb-2 pt-2">
        						       	<input type="text" class="form-control" id="texFieldName" name="subject" value="" placeholder="Subject" required>
        							</div>
        						</div>
								<div class="form-group row align-items-center mb-0">
									<label for="inputEmail3" class="col-3 text-right control-label col-form-label">Message</label>
									<div class="col-9 border-left pb-2 pt-2">
										<input type="text" class="form-control" id="texFieldName" name="message" value="" placeholder="Message" required>
									</div>
								</div>
								<div class="form-group row align-items-center mb-0">
								    <label for="inputEmail3" class="col-3 text-right control-label col-form-label">Select User</label>
								    <div class="col-9 border-left pb-2 pt-2">
									<select class="form-control" id="selCategory" name="user_id[]" required multiple>
            								<option value="">Select Option</option>
            								<?php 
            									$sql = "SELECT * FROM user where sub_plan_id!='0'";
            									$res = $this->db->query($sql);
            									$data['user'] = $res->result_array();
            									$category = $data['user'];
            									
            									foreach($category as $row1)
            									{
            									    $user_id = $row1['user_id'];
            										$first_name = $row1["first_name"];
            										$last_name = $row1["last_name"];
            										echo "<option value='$user_id'>$first_name $last_name</option>";
            									}
            								?>
            							</select>
            						</div>
								</div>
								
								<!--<div class="form-group row align-items-center mb-0">-->
								<!--	<label for="inputEmail3" class="col-3 text-right control-label col-form-label">Image Url</label>-->
								<!--	<div class="col-9 border-left pb-2 pt-2">-->
								<!--		<input type="text" class="form-control" id="field_order" name="image_url" placeholder="Image Url" required>-->
								<!--	</div>-->
								<!--</div>-->
								
							</div>
							<div class="card-body bg-light">
								<div class="form-group mb-0 text-right">
									<button type="submit" class="btn btn-info waves-effect waves-light">Send </button>
									<button type="reset" class="btn btn-dark waves-effect waves-light">Reset</button>
								</div>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
</div>
<?php $this->load->view('common/footer.php'); ?>
<script src="<?php echo assets_url(); ?>form-validation/category_by_subcategory.js"></script>

    <script>
    $(document).ready(function(){
        $('#selCategory').select2();
        
    });
</script>
<script>
    $(document).ready(function(){
  $('#selSubCategory').change(function(){

	  var category_id = $('#selCategory').val(); 
	   var sub_category_id = $('#selSubCategory').val();
	  	  // alert(category_id);   alert(sub_category_id);
	  if(category_id != '' & sub_category_id != '')
	  {
	   $.ajax({
		url: SITE_URL + 'get_brands_by_cat_sub_catIds',
		method:"POST",
		data:{category_id:category_id,sub_category_id:sub_category_id},
		success:function(data)
		{
	//	alert(data);	
		 //$('#field_id').html(data);
		// $('#name').html(data);
		$('#parent_id').html(data);
		 
		}
	   });
	  }

	 });
    });
</script>