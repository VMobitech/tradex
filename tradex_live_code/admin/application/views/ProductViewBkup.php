<?php $this->load->view('common/header.php'); ?>
<?php //date_default_timezone_set('Asia/Kolkata'); ?>

<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/lightslider/1.1.6/css/lightslider.css">

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.0/jquery.min.js"></script>



<style>
    .demo {
        width:420px;
    }
    ul {
        list-style: none outside none;
        padding-left: 0;
        margin-bottom:0;
    }
    li {
        display: block;
        float: left;
        margin-right: 6px;
        cursor:pointer;
    }
    img {
        display: block;
        height: auto;
        max-width: 100%;
    }
</style>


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
					<h3 class="card-title" align="center">Product Details</h3> <hr>
					<?php  //print_r($product_data); 
					$images = $product_data[0]['images'];
					?>
					<div class="row">
					   <div class="col-md-6">
					    <div class="demo">
                            <ul id="lightSlider">
                                 <?php foreach($images as $row) {?>
                                <li data-thumb="<?php //echo SITE_URL.'uploads/products/'.$row['image'];?>">
                                    <img src="<?php echo SITE_URL.'uploads/products/'.$row['image'];?>" />
                                </li>
                                <?php } ?>
                            </ul>
                        </div>
                        
                            
                        </div>
                        <div class="col-md-6">
                            <h3><span>Product: </span><?php echo $product_data[0]['name']; ?></h3>
                            
                            <button type="button" class="btn btn-primary btn-xs"><span>Price: </span><i class="fa fa-inr"></i><?php echo $product_data[0]['price']; ?></button><br>
							<p class="petr">Added By: <?php echo $product_data[0]['username']; ?></p>
							<p class="petr">Contact Number: <?php echo $product_data[0]['mobile']; ?></p>
							<!--<p class="fin">Certified: <?php echo $product_data[0]['certified']; ?></p>-->
							<p class="fin">Category: <?php echo $product_data[0]['category']; ?></p>
							<p class="fin">Sub category: <?php echo $product_data[0]['sub_category']; ?></p>
							<p class="fin">Location: <?php echo $product_data[0]['location']; ?></p>
							<hr>
							<p class="fin">Description: <?php echo $product_data[0]['description']; ?></p>
							<p class="fin">Created At: <?php echo  date('dS M Y h:i', strtotime($product_data[0]['created_time'].' UTC')); ?></p>
							<hr>
                            
                            
                        </div>
                    </div>
				</div>
			</div>
		</div>
	</div>	
</div>
<?php $this->load->view('common/footer.php'); ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/lightslider/1.1.6/js/lightslider.js"></script>
<script type="text/javascript">
    $('#lightSlider').lightSlider({
        gallery: true,
        item: 1,
        loop: true,
        slideMargin: 0,
        thumbItem: 9
    });
</script>


