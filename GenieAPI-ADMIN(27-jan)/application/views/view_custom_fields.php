<?php $this->load->view('common/header.php'); ?>
<!-- BEGIN PAGE CONTENT INNER -->
<div class="page-breadcrumb border-bottom">
	<div class="row">
		<div class="col-lg-3 col-md-4 col-xs-12 align-self-center">
			<h5 class="font-medium text-uppercase mb-0">Custom Fields</h5>
		</div>
		<div class="col-lg-9 col-md-8 col-xs-12 align-self-center">
			<nav aria-label="breadcrumb" class="mt-2 float-md-right float-left">
				<ol class="breadcrumb mb-0 justify-content-end p-0">
					<li class="breadcrumb-item"><a href="<?php echo SITE_URL;?>">Home</a></li>
					<li class="breadcrumb-item active" aria-current="page">Custom Fields</li>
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
				    <?php echo $this->session->flashdata('response'); ?>
					<div class="card-body">
						<h3 class="card-title" align="center">Custom Fields List </h3>
						<div class="table-responsive">
							<table id="file_export" class="table table-striped border display">
								<thead>
									<tr>
										<th>S.No</th>
										<th>Field Name</th>
										<th>Field Type</th>
										<th>Category Name</th>
										<th>Sub Category Name</th>
										<th>Is Mandatory</th>
										<th>Order</th>
										<th>Action</th>
									</tr>
								</thead>
								
								<tbody>
									<?php $i = 1;
										if (count($custom_fiels) > 0) 
										{
											foreach($custom_fiels as $row)
											{?>
    											<tr>
    												<td> <?php echo $i++; ?></td>
    												<td> <?php echo $row['name']; ?></td>
    												<td> <?php echo $row['field_type']; ?></td>
    												<td> <?php echo $row['category_name']; ?></td>
    												<td> <?php echo $row['sub_category_name']; ?></td>
    												<td> <?php echo $row['is_required']; ?></td>
    												<td> <?php echo $row['field_order']; ?></td>
    												<td> <a class= "btn btn-rounded btn-danger" onclick="return confirm('Are you sure?')" href="<?php echo SITE_URL.'delete_custom_field/'.$row['field_id'];?>"> Delete </a> </td>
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
										<th>Product Name</th>
										<th>Field Type</th>
										<th>Category Name</th>
										<th>Sub Category Name</th>
										<th>Request</th>
										<th>Action</th>
									</tr>
								</tfoot>
							</table>
						</div>
					</div>
				</div>
			</div>
			
		</div>	
</div>

<?php $this->load->view('common/footer.php'); ?>
