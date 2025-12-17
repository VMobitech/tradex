<?php $this->load->view('common/header.php'); ?>
<!-- BEGIN PAGE CONTENT INNER -->
<div class="page-breadcrumb border-bottom">
	<div class="row">
		<div class="col-lg-3 col-md-4 col-xs-12 align-self-center">
			<h5 class="font-medium text-uppercase mb-0">Subscription Settings</h5>
		</div>
		<div class="col-lg-9 col-md-8 col-xs-12 align-self-center">
			<nav aria-label="breadcrumb" class="mt-2 float-md-right float-left">
				<ol class="breadcrumb mb-0 justify-content-end p-0">
					<li class="breadcrumb-item"><a href="<?php echo SITE_URL;?>">Home</a></li>
					<li class="breadcrumb-item active" aria-current="page">Subscription Settings</li>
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
<!--modal start-->

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Update Subscription </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form>
          <div class="form-group">
            <label for="exampleInputEmail1">Title</label>
            <input type="email" class="form-control" id="title" aria-describedby="emailHelp" required placeholder="Enter Title">
            
          </div>
          <div class="form-group">
            <label for="exampleInputPassword1">Amount</label>
            <input type="text" class="form-control" id="amount" required placeholder="Amount">
            <input type="hidden" class="form-control" id="plan_id"  placeholder="Amount">
          </div>
         
        </form> 
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary update_plan" id="">Update</button>
      </div>
    </div>
  </div>
</div>
<!--modal end-->
<!-- File export -->
		<div class="row">
			<div class="col-12">
				<div class="material-card card">
					<div class="card-body">
					<?php echo $this->session->flashdata('response'); ?>
						<h3 class="card-title" align="center">Subscription Settings</h3>

						<div class="table-responsive">
							<!--<table id="example" class="table table-striped border display">-->
							<table id="userTable" class="table table-striped border display">
								<thead>
									<tr>
										<th>S.No</th>
										<th>Title</th>
										<th>Amount</th>
										<th>Status</th>
										<th>Actions</th>

									</tr>
								</thead>
								
								<tbody>
                                        <?php $i=1; foreach($record as $row){ ?>
                                           <tr>
                                               <td><?php echo $i++; ?></td>
                                               <td><?php echo $row->title; ?></td>
                                               <td><?php echo $row->amount; ?></td>
                                               <td><?php if($row->status == 1) {echo "<p class='btn btn-sm waves-effect waves-light btn-rounded btn-success' >Active</p>";}else{echo "<p class='btn btn-sm waves-effect waves-light btn-rounded btn-danger'>Inactive</p>";} ?></td>
                                               <td style="color:white">
                                                   <button type="button" class="open-dialog btn waves-effect waves-light btn-rounded btn-primary"  data-toggle="modal" data-target="#exampleModal" id="edit" data-id="<?php echo $row->id; ?>">Edit</button>
                                                    <?php if($row->status == 1){?>
                                                  	 <a onclick="return confirm('Are you sure you want to De-activate?')" class="btn btn-sm waves-effect waves-light btn-rounded btn-danger" href="<?php echo SITE_URL.'deactive_subscription/'.$row->id;?>">De-activate</a>
													<?php }elseif($row->status == 2){?>
														<a onclick="return confirm('Are you sure you want to Activate?')" class="btn btn-sm waves-effect waves-light btn-rounded btn-success" 
														    href="<?php echo SITE_URL.'activate_subscription/'.$row->id;?>">Activate</a>
													<?php }?>
                                                </td>
                                           </tr>
                                        <?php }?>
								</tbody>
							
							</table>
						</div>
					</div>
				</div>
			</div>
			
			<script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script type="text/javascript" src="//cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <script>
    $(document).ready(function() {
    $('#userTable').dataTable( {
  "pageLength": 10
    } );
} );
    </script>
    
			<!-- Edit Designations Modal Start-->
			
			<div class="modal fade" id="modal-default1">
			  <div class="modal-dialog">
				<div class="modal-content">
				  <div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">User Profile</h4>
						<button type="button" class="close" data-dismiss="modal"
    						aria-hidden="true">×</button>
    				  </div>
    				  <div class="modal-body">
    				 
    					     <!--<table style="width:80%;">
    					         <tr>
    					             <td><b>First Name : </b></td><td><h3 id="first_name"></h3></td>
    					         </tr>
    					         <tr>
    					             <td><b>Last Name : </b></td><td> <h3 id="last_name"></h3></td>
    					         </tr>
    					         <tr>
    					             <td><b>Mobile Number : </b></td><td> <h3 id="phone"></h3></td>
    					         </tr>
    					         <tr>
    					             <td><b>DOB : </b></td><td> <h3 id="dob"></h3></td>
    					         </tr> 
    					         <tr>
    					             <td><b>Email : </b></td><td> <h3 id="email"></h3></td>
    					         </tr>
    					     </table>-->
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
<script>
$(document).ready(function(){
   $(document).on('click', '#edit', function(e){
       e.preventDefaultl
       var id = $(this).attr('data-id');
       if(id != "")
       {
           $.ajax({
              type: "POST",
              url: "<?php echo base_url(); ?>get_plan_by_id",
              data: {id:id},
              dataType:"json",
              success: function(data){
                var html = '';
                for(i=0 ; i<data.length; i++)
                {
                  $('#amount').val(data[i].amount);
                  $('#title').val(data[i].title);
                  $('#plan_id').val(data[i].id);
                }
              }
            });
       }
   })
   
   $(document).on('click', ".update_plan", function(e){
       e.preventDefault();
       var title = $('#title').val();
       var plan_amount = $('#amount').val();
       var id = $('#plan_id').val();
       if(title == "")
       {
           alert('Title feild is required')  
            
       }else if( plan_amount== "")
       {
           alert('Amount feild is required') 
       }else if(title == "" && plan_amount == "")
       {
           alert('The title feild & amount feilds are required')
       }else{
           $.ajax({
              type: "POST",
              url: "<?php echo base_url(); ?>update_plan",
              data: {title:title, plan_amount:plan_amount, id:id},
              dataType:"json",
              success: function(data){
                  if(data.status == 200){
                      
                    alert(data.message)
                    location.reload();
                  }
              }
            });
       }
   })
})
</script>

<?php $this->load->view('common/footer.php'); ?>