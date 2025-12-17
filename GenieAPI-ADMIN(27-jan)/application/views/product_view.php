<?php $this->load->view('common/header.php'); ?>
<!-- BEGIN PAGE CONTENT INNER -->
<div class="page-breadcrumb border-bottom">
	<div class="row">
		<div class="col-lg-3 col-md-4 col-xs-12 align-self-center">
			<h5 class="font-medium text-uppercase mb-0">Product Details</h5>
		</div>
		<div class="col-lg-9 col-md-8 col-xs-12 align-self-center">
			<nav aria-label="breadcrumb" class="mt-2 float-md-right float-left">
				<ol class="breadcrumb mb-0 justify-content-end p-0">
					<li class="breadcrumb-item"><a href="<?php echo SITE_URL;?>">Home</a></li>
					<li class="breadcrumb-item active" aria-current="page">Products</li>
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
					<h3 class="card-title" align="center">Product Details</h3>
					<?php
					$images = $product_data[0]['images'];
					?>
                    <div class="col-lg-6" id="slider">
                            <div id="myCarousel" class="carousel slide shadow">
                                <!-- main slider carousel items -->
                                <div class="carousel-inner">
                                    <?php $i=0;
                            	    foreach($images as $row)
                            	    {?>
                                		<div class="<?php if($i == 0) { echo 'active'; } ?> carousel-item" data-slide-number="<?= $i; ?>">
                                            <img src="<?php echo SITE_URL.'uploads/products/'.$row['image'];?>" class="img-fluid">
                                        </div>
                            		<?php $i++;
                            	    }?>
                                    
                                    <a class="carousel-control-prev" href="#myCarousel" role="button" data-slide="prev">
                                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                        <span class="sr-only">Previous</span>
                                    </a>
                                    <a class="carousel-control-next" href="#myCarousel" role="button" data-slide="next">
                                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                        <span class="sr-only">Next</span>
                                    </a>
                
                                </div>
                                <!-- main slider carousel nav controls -->
                                <ul class="carousel-indicators list-inline mx-auto border px-2">
                                    <?php $j=0;
                            	    foreach($images as $row)
                            	    {?>
                                		<li class="list-inline-item active">
                                            <a id="carousel-selector-<?= $i; ?>" class="<?php if($j == 0) { echo 'selected'; } ?>" data-slide-to="<?= $j; ?>" data-target="#myCarousel">
                                                <img src="<?php echo SITE_URL.'uploads/products/'.$row['image'];?>" class="img-fluid">
                                            </a>
                                        </li>
                            		<?php $j++;
                            	    }?>
                                </ul>
                            </div>
                        </div>
				</div>
			</div>
		</div>
	</div>	
</div>
<?php $this->load->view('common/footer.php'); ?>
<style>
#myCarousel .list-inline {
    white-space:nowrap;
    overflow-x:auto;
}

#myCarousel .carousel-indicators {
    position: static;
    left: initial;
    width: initial;
    margin-left: initial;
}

#myCarousel .carousel-indicators > li {
    width: initial;
    height: initial;
    text-indent: initial;
}

#myCarousel .carousel-indicators > li.active img {
    opacity: 0.7;
}
</style>