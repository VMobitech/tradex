<?php $this->load->view('common/header.php'); ?>

<!-- BEGIN PAGE CONTENT INNER -->
<div class="page-breadcrumb border-bottom">
	<div class="row">
		<div class="col-lg-3 col-md-4 col-xs-12 align-self-center">
			<h5 class="font-medium text-uppercase mb-0">Custom Details</h5>
		</div>
		<div class="col-lg-9 col-md-8 col-xs-12 align-self-center">
			<nav aria-label="breadcrumb" class="mt-2 float-md-right float-left">
				<ol class="breadcrumb mb-0 justify-content-end p-0">
					<li class="breadcrumb-item"><a href="<?php echo SITE_URL;?>">Home</a></li>
					<li class="breadcrumb-item active" aria-current="page">Add Custom Fields</li>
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
				<h4 class="card-title">Add Custom Field</h4>
				<div class="row">
					<div class="col-md-12">
						<form class="form-horizontal r-separator" method="post" action="<?php echo SITE_URL;?>insert_custom_fields">
							<div class="card-body">
							    <div class="form-group row align-items-center mb-0">
        							<label for="inputEmail3" class="col-3 text-right control-label col-form-label">Category</label>
        							<div class="col-9 border-left pb-2 pt-2">
            							<select class="form-control" id="selCategory" name="selCategory1" required>
            								<option value="">Select Option</option>
            								<?php 
            									$sql = "SELECT * FROM category";
            									$res = $this->db->query($sql);
            									$data['category'] = $res->result_array();
            									$category = $data['category'];
            									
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
        						<div class="form-group row align-items-center mb-0">
        						    <label for="inputEmail3" class="col-3 text-right control-label col-form-label">Sub Category</label>
        						    <div class="col-9 border-left pb-2 pt-2">
        						       <select class="form-control" id="selSubCategory" name="selSubCategory1" required>
            								<option value="">Select Sub-category</option>	
            							</select>
        							</div>
        						</div>
								<div class="form-group row align-items-center mb-0">
									<label for="inputEmail3" class="col-3 text-right control-label col-form-label">Field Name</label>
									<div class="col-9 border-left pb-2 pt-2">
										<input type="text" class="form-control" id="texFieldName" name="texFieldName1" value="<?=set_value('texFieldName1');?>" placeholder="Field Name" required>
									</div>
								</div>
								<div class="form-group row align-items-center mb-0">
									<label for="inputEmail3" class="col-3 text-right control-label col-form-label">Required</label>
									<div class="col-9 border-left pb-2 pt-2">
										<label class="btn btn-info">
											<div class="custom-control custom-checkbox mr-sm-2">
												<input type="checkbox" class="custom-control-input" id="checkbox1" value="Yes" name="cheRequest">
												<label class="custom-control-label" for="checkbox1" >Yes/No</label>
											</div>
										</label>
									</div>
								</div>
								<div class="form-group row align-items-center mb-0">
									<label for="inputEmail3" class="col-3 text-right control-label col-form-label">Order</label>
									<div class="col-9 border-left pb-2 pt-2">
										<input type="number" class="form-control" id="field_order" name="field_order1" placeholder="Order" max="99999" value="1" required>
									</div>
								</div>
								<div class="form-group row align-items-center mb-0">
									<label for="inputEmail3" class="col-3 text-right control-label col-form-label">Type</label>
									<div class="col-9 border-left pb-2 pt-2">
										<select class="form-control" id="inputEmail3" name="selType" required>
											<option value="text">Text</option>
											<option value="number">Number</option>
											<option value="checkbox">Checkbox</option>
											<option value="radio">Radio Button</option>
											<option value="dropdown">Drop Down</option>
											<option value="date">Date</option>
										</select>
									</div>
								</div>
								
								
							<!--<div class="form-group row align-items-center mb-0">
    								<label for="inputEmail3" class="col-3 text-right control-label col-form-label">CatSubCatIds</label>
    								<div class="col-9 border-left pb-2 pt-2">
    								  <input type="text" class="custom-control-input" id="Category" value="" name="selCategory1">
            						  <input type="text" class="custom-control-input" id="SubCategory" value="" name="selSubCategory1">
            						 </div>
        						 </div>-->
        						  
        						  
								<div class="form-group row align-items-center mb-0">
									<label for="inputEmail3" class="col-3 text-right control-label col-form-label">Dependency Field</label>
									<div class="col-9 border-left pb-2 pt-2">
										<select class="form-control" id="inputEmail3" name="parent_id">
											<option selected value="0">None</option>
											<?php
											$custom_dropdowns = $this->Common_model->get_data('custom_fields', ['field_type' => 'dropdown', 'status' => 1], ['field_id', 'name']);
											foreach($custom_dropdowns as $row)
											{
											    echo '<option value='.$row['field_id'].'> '.$row['name'].' </option>';
											}?>
										</select>
									</div>
								</div>
								
							<!--	<div class="form-group row align-items-center mb-0">
        						    <label for="inputEmail3" class="col-3 text-right control-label col-form-label">Dependency Field</label>
        						    <div class="col-9 border-left pb-2 pt-2">
            							<select class="form-control" id="parent_id" name="parent_id" >
            								<option selected value="0">None</option>	
            							</select>
        							</div>
        						</div>-->
								
							</div>
							<div class="card-body bg-light">
								<div class="form-group mb-0 text-right">
									<button type="submit" class="btn btn-info waves-effect waves-light">Save And Continue</button>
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