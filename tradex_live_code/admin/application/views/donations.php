<style>
.dot{
    position: absolute;
     top: -10px;
    background-color: #ffffff;
    color: #b63125;
    right: -2px;
    padding: 4px 10px;
    border-radius: 50%;
    border: 2px solid;
    margin-left: 11px;
    font-weight: 800;
}

</style>
<?php $this->load->view('common/header.php'); ?>
<!-- BEGIN PAGE CONTENT INNER -->
<div class="page-breadcrumb border-bottom">
	<div class="row">
		<div class="col-lg-3 col-md-4 col-xs-12 align-self-center">
			<h5 class="font-medium text-uppercase mb-0">Donations List</h5>
		</div>
		<div class="col-lg-9 col-md-8 col-xs-12 align-self-center">
			<nav aria-label="breadcrumb" class="mt-2 float-md-right float-left">
				<ol class="breadcrumb mb-0 justify-content-end p-0">
					<li class="breadcrumb-item"><a href="<?php echo SITE_URL;?>">Home</a></li>
					<li class="breadcrumb-item active" aria-current="page">Donations List</li>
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
						<h3 class="card-title" align="center">Donations List</h3>
    						<ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                              <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="pills-home-tab" data-toggle="pill" data-target="#pills-india" style="position:relative;" type="button" role="tab" aria-controls="pills-home" aria-selected="true">INDIA Users<div class="dot"><?php echo count($donations);?></div></button>
                              </li>
                              <li class="nav-item" role="presentation">
                                <button class="nav-link" id="pills-profile-tab" data-toggle="pill" data-target="#pills-uae" style="position:relative;" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">UAE Users<div class="dot"><?php echo count($uae_donations);?></div></button>
                              </li>
                            </ul>
                            <div class="tab-content" id="myTabContent">
                               <div class="tab-pane fade show active" id="pills-india" role="tabpanel" aria-labelledby="home-tab">
                            <div class="table-responsive">
							<!--<table id="example" class="table table-striped border display">-->
							<table id="userTable" class="table table-striped border display">
								<thead>
									<tr>
										<th>S.No</th>
										<th>Date</th>
										<th>User Name</th>
										<th>Mobile Number</th>
										<th>Category Name</th>
										<th>Sub Category Name</th>
										<!--<th>Images</th>-->
										<!--<th>Description</th>-->
									    <th>Shipment Type</th>
									    <!--<th>Delivery Address</th>-->
									    
									    <th>Actions</th>
									   
									</tr>
								</thead>
								
								<tbody>
										<?php 
										if (count($donations) > 0) 
										{
										    $i=1;
											foreach($donations as $row)
											{   
									    ?>
											
											<tr>
												<td> <?php echo $i++; ?></td>
												<td> <?php echo date('d M Y', strtotime($row['created_at'])); ?></td>
										        <td> <?php echo $row['name']; ?></td>
										        <td> <?php echo $row['mobile_number']; ?></td>
											    <td> <?php echo $row['category_name']; ?></td>
											    <td> <?php echo $row['sub_category_name']; ?></td>
											    <!--<td> <?php echo $row['description']; ?></td>-->
											    <td> <?php echo $row['shipment_type']; ?></td>
											    <!--<td> <?php echo $row['delivery_address']; ?></td>-->
											    
											    <td>
											        <a class = 'open-dialog btn waves-effect waves-light btn btn-rounded btn-success' href = '#' data-donate_id='<?php echo $row['donate_id']; ?>'  data-toggle ='modal' data-target=".bd-example-modal-lg">View</a> 
											        <a onclick="return confirm('Are you sure you want to Delete?')" class="btn btn-sm waves-effect waves-light btn-rounded btn-danger" style="padding:0.23rem 0.75rem" href="<?php echo SITE_URL;?>delete_donations/<?php echo $row['donate_id'];?>">Delete</a>
											   </td>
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
							</table>
						</div>
						</div>
                       <div class="tab-pane fade show " id="pills-uae" role="tabpanel" aria-labelledby="home-tab">
                            <div class="table-responsive">
							<!--<table id="example" class="table table-striped border display">-->
							<table id="userTable2" class="table table-striped border display">
								<thead>
									<tr>
										<th>S.No</th>
										<th>Date</th>
										<th>User Name</th>
										<th>Mobile Number</th>
										<th>Category Name</th>
										<th>Sub Category Name</th>
										<!--<th>Images</th>-->
										<!--<th>Description</th>-->
									    <th>Shipment Type</th>
									    <!--<th>Delivery Address</th>-->
									    
									    <th>Actions</th>
									   
									</tr>
								</thead>
								
								<tbody>
										<?php 
										if (count($uae_donations) > 0) 
										{
										    $i=1;
											foreach($uae_donations as $row)
											{   
									    ?>
											
											<tr>
												<td> <?php echo $i++; ?></td>
												<td> <?php echo date('d M Y', strtotime($row['created_at'].' UTC')); ?></td>
										        <td> <?php echo $row['name']; ?></td>
										        <td> <?php echo $row['mobile_number']; ?></td>
											    <td> <?php echo $row['category_name']; ?></td>
											    <td> <?php echo $row['sub_category_name']; ?></td>
											    <!--<td> <?php echo $row['description']; ?></td>-->
											    <td> <?php echo $row['shipment_type']; ?></td>
											    <!--<td> <?php echo $row['delivery_address']; ?></td>-->
											    
											    <td>
											        <a class = 'open-dialog btn waves-effect waves-light btn btn-rounded btn-success' href = '#' data-donate_id='<?php echo $row['donate_id']; ?>'  data-toggle = 'modal' data-target=".bd-example-modal-lg">View</a> 
											     
											     </td>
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
							</table>
						</div>
                       </div>
                            </div>
    						 <p align="left">
    						     <!--<a href="<?php echo SITE_URL.'export_userDetails/'?>"><button title="CSV" class="btn btn-primary" type="button">CSV</button></a>-->
    						     <!--<a href="<?php echo SITE_URL.'print_userDetails/'?>" target="_blank"><button title="Print" class="btn btn-info" type="button">Print</button></a>-->
    						    <!-- <button onClick="window.print()" >Print</button>-->
    						 </p>
						
					</div>
				</div>
			</div>
			
	
			<!-- Edit Designations Modal Start-->
			
			<div class="modal fade" id="modal-default1">
			  <div class="modal-dialog">
				<div class="modal-content">
				  <div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Donation Details</h4>
						<button type="button" class="close" data-dismiss="modal"
    						aria-hidden="true">×</button>
    				  </div>
    				  <div class="modal-body">
    					    <p id = "post">
								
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
    	$('#userTable').DataTable({
    		 
    		 "pageLength": 10,
    		 "dom": 'lBfrtip',
             "buttons": [
             {
                extend: 'pdf',
                exportOptions: {  columns:':visible' }
             },
              {
                extend: 'print',
                exportOptions: {  columns:':visible' }
             },
             {
                extend: 'csv',
                exportOptions: {  columns: ':visible' }
             },
             {
                extend: 'excel',
                exportOptions: { columns: ':visible'  }
             }
          ]
    	});	
	
	$('#userTable2').DataTable({
		 
		 "pageLength": 10,
		 "dom": 'lBfrtip',
          "buttons": [
         {
            extend: 'pdf',
            exportOptions: {  columns:':visible' }
         },
          {
            extend: 'print',
            exportOptions: {  columns:':visible' }
         },
         {
            extend: 'csv',
            exportOptions: {  columns: ':visible' }
         },
         {
            extend: 'excel',
            exportOptions: { columns: ':visible'  }
         }
      ]
	});	
} );
</script>
<script>
	$(document).on("click", ".open-dialog", function () {
     var donate_id = $(this).data('donate_id');
    //alert(donate_id); 
	 $.ajax({
                url:'<?php echo SITE_URL;?>get_donationsById',
                type:'POST',
                data:'donate_id='+donate_id,
                success:function(html){
					
                    $('#post').html(html);
                    
                }
            });
	 
	
    $('#modal-default1').modal('show');
});
</script>

<?php $this->load->view('common/footer.php'); ?>