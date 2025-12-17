<?php $this->load->view('common/header.php'); ?>
    <link href="../../assets/css/product.css" rel="stylesheet">
<?php //date_default_timezone_set('Asia/Kolkata'); ?>

<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/lightslider/1.1.6/css/lightslider.css">

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.0/jquery.min.js"></script>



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
<?php  // print_r($product_data);  //echo"</pre>"; die;
  // print_r($product_images); // die;
		
?>
	<div class="row">
	
		<!-- -->
		<div class="col-lg-12">
        <div class=" mb-10">
            
         <!--<div class="card-header">
            <nav class="header-navigation">
             <a class="btn btn-link" href="<?php echo SITE_URL;?>">Product</a> Back to the list</a>
             </nav>
          </div>-->
          
          <?php echo $this->session->flashdata('response'); ?>
			<!--		<h3 class="card-title" align="center">Product Details</h3> <hr> -->
          
          <div class="card-body store-body">
              <div class="row">
                 
              <div class="preview col-md-6">
						 <?php if(!empty($product_images)) { ?>
						<div class="preview-pic tab-content"><!--<div class="preview-pic tab-content"> -->
						     <?php $j=1; foreach($product_images as $row1) {?>
						  <div class="tab-pane <?=($j==1)?'active':'';?>" id="pic-<?=$j?>"><img src="<?php echo SITE_URL.'uploads/products/'.$row1['image'];?>"></div>
						  <?php $j++; } ?>
						</div>
						<ul class="preview-thumbnail nav nav-tabs">
						<?php $i=1; foreach($product_images as $row) { ?>
						  <li class="<?=($i==1)?'active':'';?>"><a data-target="#pic-<?=$i?>" data-toggle="tab"><img src="<?php echo SITE_URL.'uploads/products/'.$row['image'];?>"></a></li>
						<?php $i++;} ?>
						</ul>
					
					<?php } else{?><img src="<?php echo SITE_URL.'uploads/products/NoImageFound.png'?>" alt="" width="350" height="350">';<?php } ?>	
					</div>
			  <div class="details col-md-6">
					<table  class="table table bordered" style="width:80%;">
					            
					             <?php
					                $user_name = $this->Charges_model->get_users_details_by_Id($product_data[0]['user_id']);
					                $user_na = $user_name[0]['first_name']." ".$user_name[0]['last_name'];
					             ?>
					             <tr>
    					             <td><b>User : </b></td><td><?php echo $user_na; ?></td>
    					         </tr>
    					         <tr>
    					             <td><b>Price : </b></td><td> Rs. <?php echo $product_data[0]['price']; ?></td>
    					         </tr>
    					         <tr>
    					             <td><b>Category : </b></td><td><?php echo $product_data[0]['category']; ?></td>
    					         </tr>
    					         <tr>
    					             <td><b>Subcategory: </b></td><td> <?php echo $product_data[0]['sub_category']; ?></td>
    					         </tr>
    					         <tr>
    					             <td><b>Mobile :</b></td><td><?php echo $product_data[0]['mobile']; ?></td>
    					         </tr>
    					         <tr>
    					             <td><b>Added By : </b></td><td><?php echo $product_data[0]['username']; ?></td>
    					         </tr> 
    					         <tr>
    					             <td><b>Location : </b></td><td><?php echo $product_data[0]['location']; ?></td>
    					         </tr>
    					         <tr>
    					             <td><b>Posted Date : </b></td><td><?php echo  date('d M Y', strtotime($product_data[0]['created_time'].' UTC')); ?></td>
    					         </tr>
    					         <tr>
    					             <td><b>Description : </b></td><td> <?php echo $product_data[0]['description']; ?></td>
    					         </tr>
    					     </table>
						
						
					</div>
			</div>
          <!--  <div class="product-info">
              <div class="product-gallery">
             <?php if(!empty($product_images)) { ?>

                <div class="product-gallery-thumbnails">
                  <ol class="thumbnails-list list-unstyled">
                   
                   <?php foreach($product_images as $row) {?>
                     <li><img src="<?php echo SITE_URL.'uploads/products/'.$row['image'];?>" alt="" width="350" height="350"></li>
                     <?php  }  ?>
                  </ol>
                </div>
                <div class="product-gallery-featured">
                  <img src="<?php echo SITE_URL.'uploads/products/'.$product_data[0]['display_image'];?>" alt="">
                </div>
                <?php } else { ?>
                <div class="product-gallery-thumbnails">
                 <ol class="thumbnails-list list-unstyled">
                    <li><img src="<?php echo SITE_URL.'uploads/products/NoImageFound.png'?>" alt="" width="350" height="350"></li>
                    <li><img src="<?php echo SITE_URL.'uploads/products/NoImageFound.png'?>" alt="" width="350" height="350"></li>
                  </ol>
                  </div>
                 <div class="product-gallery-featured">
                  <img src="<?php echo SITE_URL.'uploads/products/NoImageFound.png'?>" alt="">
                </div>
                <?php } ?>
              </div>

            </div>
            <div class="product-payment-details">
             
              <h4 class="product-title mb-2">Category: <?php echo $product_data[0]['category']; ?> & Sub Category: <?php echo $product_data[0]['sub_category']; ?></h4>
              <h2 class="product-price display-4"> &#x20b9; <?php echo $product_data[0]['price']; ?> </h2>
             
              <p class="mb-0">Contact:  <?php echo $product_data[0]['mobile']; ?></p>
              <p class="mb-0">Added By: <?php echo $product_data[0]['username']; ?></p>
              <div class="mb-0">Location: <?php echo $product_data[0]['location']; ?></div>
              <div class="text-muted mb-2">Description: <?php echo $product_data[0]['description']; ?></div>
              <div class="mb-0">Created At: <?php echo  date('dS M Y h:i', strtotime($product_data[0]['created_time'].' UTC')); ?></div>
              
              
            </div> -->
            
            
					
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

<script>

// select all thumbnails
const galleryThumbnail = document.querySelectorAll(".thumbnails-list li");
// select featured
const galleryFeatured = document.querySelector(".product-gallery-featured img");

// loop all items
galleryThumbnail.forEach((item) => {
  item.addEventListener("mouseover", function () {
    let image = item.children[0].src;
    galleryFeatured.src = image;
  });
});

// show popover
$(".main-questions").popover('show');


</script>


