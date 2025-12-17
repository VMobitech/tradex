<?php $this->load->view('common/header.php'); ?>
<!-- BEGIN PAGE CONTENT INNER -->
<div class="page-breadcrumb border-bottom">
	<div class="row">
		<div class="col-lg-3 col-md-4 col-xs-12 align-self-center">
			<h5 class="font-medium text-uppercase mb-0">Custom Field Options</h5>
		</div>
		<div class="col-lg-9 col-md-8 col-xs-12 align-self-center">
			<nav aria-label="breadcrumb" class="mt-2 float-md-right float-left">
				<ol class="breadcrumb mb-0 justify-content-end p-0">
					<li class="breadcrumb-item"><a href="<?php echo SITE_URL;?>">Home</a></li>
					<li class="breadcrumb-item active" aria-current="page">Custom Field Options</li>
				</ol>
			</nav>
		</div>
	</div>
</div>
<!-- Container fluid  -->
<div class="page-content container-fluid">
<!-- ============================================================== -->
<!-- Start Page Content -->
<!-- ============================================================== -->
<!-- File export -->
<div class="row">
	<div class="col-sm-12 form-header">
		<h3 class="form-title">Custom Field Options</h3>
	</div>
</div>


<div class="col-md-4 single-note-item all-category" style="margin-top: 10px;background-color: #fff; border-color:#00c0ef;max-width: 600px;">
	<div class="card card-body">
		<span class="side-stick"></span>
		<h4 class="note-title text-truncate w-75 mb-0" data-noteHeading="Custom Field Option">Custom Field Options</h4><br/>
		
		<div class="note-content">
			<p>Field Name:&nbsp;<strong><?php echo $field->field_type; ?></strong></p>
			<p>Type:&nbsp;<strong>	<?php echo $field->name; ?></strong></p>       
		</div>
			  
	</div>
</div>

<div class="row">
<?php if ($field->field_type == "checkbox" || $field->field_type == "radio" || $field->field_type == "dropdown"): ?>
	<div class="col-sm-6">
		<div class="card">
			<div class="card-body">
				<h4 class="card-title">Options</h4>
				<form class="mt-3" method="post" action="<?php echo SITE_URL;?>insert_custom_fields_option" enctype="multipart/form-data">
				<input type="hidden" class="form-control" id="hidId"  name="hidId1" value="<?php echo $field->field_id; ?>">
					<div class="">
						<div class="box" style="border-top-color:#00a65a;">
							<div class="table-responsive">
							
							<!-- /.box-header -->
							<div class="box-body">
							<?php
							if($field_options)
							{?>
    						    <div class="form-group">
            						<label>Select Dependency Option</label>
            						<select class="form-control" id="" name="parent_id" >
            							<option value="">Dependency Option</option>
            							<?php
            								foreach($field_options as $row)
            								{
            									$id = $row["id"];
            									$option_name = $row["field_option"];
            									
            									echo "<option value='$id'>$option_name</option>";
            								}
            							?>
            						</select>
            					</div>
            				<?php
							} else{ echo '<input type="hidden" name="parent_id" value="0">'; }?>
							<table class="table table-bordered table-hover example1" style="border:1px solid #85908b;">
								<thead>
									<tr>
										<th><label>Add Options</label></th>
										
									   <th>Remove</th>
									</tr>
								</thead>

								<tbody>
									<tr>
										<td><input class="form-control" name="option[]" type="text" placeholder="Option" required /></td>
										
										<td>
											<button class="btn btn-danger btn-remove2" type="button">
												<i class="ti-close"></i>
											</button>
										</td>
									</tr>
								</tbody>
							</table>

							<button class="btn btn-success btn-add2" type="button">
							   <i class="glyphicon glyphicon-plus gs"></i> 
							   <b> Add Option</b>
							</button>
					 
								</div>
								<!-- /.box-body -->
							</div><br/>
							  <!-- /.box -->
						</div>
						<div class="form-group">
							<button class="btn btn-success waves-effect waves-light" type="submit">Submit
							</button>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
<?php endif; ?>	

</div>


</div>

<?php $this->load->view('common/footer.php'); ?>
<script src="<?php echo assets_url(); ?>form-validation/category_by_subcategory.js"></script>
<script type='text/javascript' src="https://github.com/niklasvh/html2canvas/releases/download/0.4.1/html2canvas.js"></script>
<script>

$(document).ready(function() {
    //Disable the Remove Button
    var rowCount = $('.example1 >tbody:last >tr').length;
    if(rowCount == 1) {
        document.getElementsByClassName('btn-remove2')[0].disabled = true;
    }
    
    $(document).on('click', '.btn-add2', function(e) {
        e.preventDefault();
        
        var controlForm = $('.example1');
        var currentEntry = $('.example1>tbody>tr:last');
        var newEntry = $(currentEntry.clone()).appendTo(controlForm);
        newEntry.find('input').val(''); //Remove the Data - as it is cloned from the above
        
        //Add the button  
        var rowCount = $('.example1 >tbody:last >tr').length;
        if(rowCount > 1) {
            var removeButtons = document.getElementsByClassName('btn-remove2');
            for(var i = 0; i < removeButtons.length; i++) {
                removeButtons.item(i).disabled = false;
            }
        }
         
    }).on('click', '.btn-remove2', function(e) 
	{
        $(this).parents('tr:first').remove();
        
        //Disable the Remove Button
        var rowCount = $('.example1 >tbody:last >tr').length;
        if(rowCount == 1) {
            document.getElementsByClassName('btn-remove2')[0].disabled = true;
        }

        e.preventDefault();
        return false;
    }); 
});



</script>