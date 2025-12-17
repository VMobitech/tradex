
<?php $this->load->view('common/header.php'); ?>
<!-- BEGIN PAGE CONTENT INNER -->
<div class="page-breadcrumb border-bottom">
	<div class="row">
		<div class="col-lg-3 col-md-4 col-xs-12 align-self-center">
			<h5 class="font-medium text-uppercase mb-0">Change Password</h5>
		</div>
		<div class="col-lg-9 col-md-8 col-xs-12 align-self-center">
			<nav aria-label="breadcrumb" class="mt-2 float-md-right float-left">
				<ol class="breadcrumb mb-0 justify-content-end p-0">
					<li class="breadcrumb-item"><a href="<?php echo SITE_URL;?>">Home</a></li>
					<li class="breadcrumb-item active" aria-current="page">Change Password</li>
				</ol>
			</nav>
		</div>
	</div>
</div>
<!-- .row -->
<div class="page-content container-fluid">
	<div class="row">
		<div class="col-sm-12">
			<div class="card">
				<div class="card-body">
				<?php echo $this->session->flashdata('response'); ?>
					<h4 class="card-title">Change Password</h4>
					<form class="form" action="<?php echo SITE_URL; ?>change_password" method="post">
						<div class="form-group mt-5 row">
							<label for="example-text-input" class="col-2 col-form-label">Old Password <span class="required"> * </span></label>
							<div class="col-10">
								<input type="password" class="form-control" name="oldPassword" placeholder="Old Password" required /> 
							</div>
						</div>
						<div class="form-group row">
							<label for="example-search-input" class="col-2 col-form-label">New Password <span class="required"> * </span></label>
							<div class="col-10">
								<input type="password" placeholder="New Password" class="form-control" name="newPassword" id="newPassword" required /> 
							</div>
						</div>
						<div class="form-group row">
							<label for="example-password-input" class="col-2 col-form-label">Confirm Password <span class="required"> * </span></label>
							<div class="col-10">
								<input type="password" placeholder="Confirm New Password" class="form-control" name="cnewPassword" required /> 
							</div>
						</div>
						<div class="form-actions">
							<div class="card-body">
								<button type="submit" class="btn btn-success"> <i class="fa fa-check"></i> Save</button>
								<button type="reset" name = "cancel" class="btn btn-dark">Reset</button>
							</div>
						</div>
					</div>
					</form>
				</div>
			</div>
		</div>
	</div>
</div>
<!-- /.row -->
<!-- END PAGE CONTENT INNER -->
<?php $this->load->view('common/footer.php'); ?>