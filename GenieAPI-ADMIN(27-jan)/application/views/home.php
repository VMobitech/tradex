<?php $this->load->view('common/header.php'); ?>

		<div class="page-breadcrumb border-bottom">
			<div class="row">
				<div class="col-lg-3 col-md-4 col-xs-12 align-self-center">
					<h5 class="font-medium text-uppercase mb-0">Dashboard</h5>
				</div>
				<div class="col-lg-9 col-md-8 col-xs-12 align-self-center">
					<nav aria-label="breadcrumb" class="mt-2 float-md-right float-left">
						<ol class="breadcrumb mb-0 justify-content-end p-0">
							<li class="breadcrumb-item"><a href="<?php echo SITE_URL;?>">Home</a></li>
							<li class="breadcrumb-item active" aria-current="page">Dashboard</li>
						</ol>
					</nav>
				</div>
			</div>
		</div>
		<!-- Container fluid  -->
		<!-- ============================================================== -->
		<div class="page-content container-fluid">
			<!-- ============================================================== -->
			<!-- Card Group  -->
			<!-- ============================================================== -->
			<div class="row">
					<div class="col-lg-3 col-md-6">
                        <div class="card" style="background-color:#456282">
                            <div class="card-body">
                                <div class="d-flex no-block align-items-center">
                                    <div class="text-white">
                                        <h2><?php echo $count[0]['users_count']?></h2>
                                        <h6>Users</h6>
                                    </div>
                                    <div class="ml-auto">
                                        <span class="text-white display-6"><i class="ti-notepad"></i></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="card bg-cyan">
                            <div class="card-body">
                                <div class="d-flex no-block align-items-center">
                                    <div class="text-white">
                                        <h2><?php echo $count[0]['product_count']?></h2>
                                        <h6>Products</h6>
                                    </div>
                                    <div class="ml-auto">
                                        <span class="text-white display-6"><i class="ti-clipboard"></i></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="card bg-success">
                            <div class="card-body">
                                <div class="d-flex no-block align-items-center">
                                    <div class="text-white">
                                        <h2><?php echo $count[0]['deal_count']?></h2>
                                        <h6>Deals</h6>
                                    </div>
                                    <div class="ml-auto">
                                        <span class="text-white display-6"><i class="ti-wallet"></i></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="card bg-orange">
                            <div class="card-body">
                                <div class="d-flex no-block align-items-center">
                                    <div class="text-white">
                                        <h2><?php echo $count[0]['wishlist']?></h2>
                                        <h6>Wishlist</h6>
                                    </div>
                                    <div class="ml-auto">
                                        <span class="text-white display-6"><i class="ti-stats-down"></i></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
				</div>
	
		</div>
		<!-- ============================================================== -->
		<!-- End Container fluid  -->



<?php $this->load->view('common/footer.php');  ?>
