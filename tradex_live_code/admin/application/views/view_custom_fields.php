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
										<th width="9%">Field Type</th>
										<th>Category</th>
										<th>Sub Category</th>
										<th width="11%">Is Mandatory</th>
										<th>Order</th>
										<th class="text-center" style="min-width:60px;">Action</th>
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
    												<td style="min-width:60px;">
                                                        <a class = 'open-dialog btn waves-effect waves-light btn-rounded btn-primary' href = '#' data-id = '<?=$row['field_id'];?>' data-toggle = 'modal' data-target = '#modal-custom-field'>Edit</a>  &nbsp;&nbsp;
                                                        <a class= "btn btn-rounded btn-danger" onclick="return confirm('Are you sure you want to Delete?')" href="<?php echo SITE_URL.'delete_custom_field/'.$row['field_id'];?>"> Delete </a> </td>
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
										<th>Field Name</th>
										<th width="9%">Field Type</th>
										<th>Category</th>
										<th>Sub Category</th>
										<th width="11%">Is Mandatory</th>
										<th>Order</th>
										<th class="text-center" style="min-width:60px;">Action</th>
									</tr>
								</tfoot>-->
							</table>
						</div>
					</div>
				</div>
			</div>
			
		</div>	
</div>
<!-- Edit Designations Modal Start-->
<div class="modal fade" id="modal-custom-field">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="myModalLabel">Edit custom field</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            </div>
            <div class="modal-body"></div>
        </div>
    </div>
</div>
<!-- Edit Designations Modal End-->

<script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script type="text/javascript" src="//cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<script>

$(document).ready(function() {


   $('#file_export').DataTable({

      "pageLength": 10,
      "dom": 'lBfrtip',
         "buttons": [
         {
            extend: 'pdf',
            exportOptions: {  columns: [0, 2, 3, 4, 5, 6] }
         },
          {
            extend: 'print',
            exportOptions: {  columns: [0, 2, 3, 4, 5, 6] }
         },
     
         {
            extend: 'csv',
            exportOptions: {  columns: [0, 2, 3, 4, 5, 6] }
         },
      ]
   });   



} );
</script>

<?php $this->load->view('common/footer.php'); ?>
<script>
	$(document).on("click", ".open-dialog", function () {
    var field_id = $(this).data('id');
    $('#modal-custom-field .modal-body').html('');
    $.get('<?=SITE_URL.'edit-custom-filed/';?>'+field_id, { id:field_id }, function (data, textStatus, jqXHR) {
        $('#modal-custom-field .modal-body').html(data);
        $('#modal-custom-field').modal('show');
    });
});
</script>
