<style>

/*.video {*/
/*  height: 50px;*/
/*  width: 50px;*/
/*  line-height: 50px;*/
/*  text-align: center;*/
/*  border-radius: 100%;*/
/*  background: transparent;*/
/*  color: #fff;*/
/*  display: inline-block;*/
/*  background: #000000;*/
/*  z-index: 999;*/
/*}*/
/*.chatImgs{*/
/*    width*/
/*}*/
.bgSet{
 padding: 10px;
 border-radius: 60px;
  box-shadow: 1px 2px 7px rgba(50, 50, 93, 0.11) !important;
        
}
.imgSize{
    width:32px;
    height:32px;
}
.chatMain{
    position:relative;
}
.countGet{
    width:15px;
    height:15px;
}
@keyframes waves {
  0% {
    -webkit-transform: scale(0.2, 0.2);
    transform: scale(0.2, 0.2);
    opacity: 0;
    -ms-filter: "progid:DXImageTransform.Microsoft.Alpha(Opacity=0)";
  }
  50% {
    opacity: 0.9;
    -ms-filter: "progid:DXImageTransform.Microsoft.Alpha(Opacity=90)";
  }
  100% {
    -webkit-transform: scale(0.9, 0.9);
    transform: scale(0.9, 0.9);
    opacity: 0;
    -ms-filter: "progid:DXImageTransform.Microsoft.Alpha(Opacity=0)";
  }
}

.fa-play:before {
  content: "\f04b";
}

.waves {
    position: absolute;
    width: 75px;
    height: 61px;
    background: #598b9b;
    opacity: 0;
    -ms-filter: "progid:DXImageTransform.Microsoft.Alpha(Opacity=0)";
    border-radius: 100%;
    right: 6px;
    top: 2px;
    /* bottom: 103px; */
    z-index: -1;
    -webkit-animation: waves 3s ease-in-out infinite;
    animation: waves 3s ease-in-out infinite;
}
        
.wave-1 {
  -webkit-animation-delay: 0s;
  animation-delay: 0s;
}

.wave-2 {
  -webkit-animation-delay: 1s;
  animation-delay: 1s;
}

.wave-3 {
  -webkit-animation-delay: 2s;
  animation-delay: 2s;
}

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

video {
    margin: 0;
    padding: 0;
    border: 0;
    font-size: 100%;
    font: inherit;
    vertical-align: baseline;
}


/* HTML5 display-role reset for older browsers */

section {
    display: block;
}

body {
    line-height: 1.5;
}

ol,
ul {
    list-style: none;
}

blockquote,
q {
    quotes: none;
}

blockquote:before,
blockquote:after,
q:before,
q:after {
    content: '';
    content: none;
}

table {
    border-collapse: collapse;
    border-spacing: 0;
}


/********************************
 Typography Style
******************************** */

body {
    margin: 0;
    font-family: 'Open Sans', sans-serif;
    line-height: 1.5;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
}

html {
    min-height: 100%;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
}

h1 {
    font-size: 36px;
}

h2 {
    font-size: 30px;
}

h3 {
    font-size: 26px;
}

h4 {
    font-size: 22px;
}

h5 {
    font-size: 18px;
}

h6 {
    font-size: 16px;
}

p {
    font-size: 15px;
}

a {
    text-decoration: none;
    font-size: 15px;
}

* {
  margin-bottom: 0;
}


/* *******************************
message-area
******************************** */

.message-area {
    height: 100vh;
    overflow: hidden;
    padding: 30px 0;
    /*background: #f5f5f5;*/
}

.chat-area {
    position: relative;
    width: 100%;
    background-color: #fff;
    border-radius: 0.3rem;
    height: 90vh;
    overflow: hidden;
    min-height: calc(100% - 1rem);
}

.chatlist {
    outline: 0;
    height: 100%;
    overflow: hidden;
    width: 300px;
    float: left;
    /*padding-left: 15px;*/
}

.chat-area .modal-content {
    border: none;
    border-radius: 0;
    outline: 0;
    height: 100%;
}

.chat-area .modal-dialog-scrollable {
    height: 100% !important;
}

.chatbox {
    width: auto;
    overflow: hidden;
    height: 100%;
   
}

.chatbox .modal-dialog,
.chatlist .modal-dialog {
    max-width: 100%;
    margin: 0;
}

.msg-search {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.chat-area .form-control {
    display: block;
    width: 80%;
    padding: 0.375rem 0.75rem;
    font-size: 14px;
    font-weight: 400;
    line-height: 1.5;
    color: #222;
    background-color: #fff;
    background-clip: padding-box;
    border: 1px solid #ccc;
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    border-radius: 0.25rem;
    transition: border-color .15s ease-in-out, box-shadow .15s ease-in-out;
}

.chat-area .form-control:focus {
    outline: 0;
    box-shadow: inherit;
}

a.add img {
    height: 36px;
}

.chat-area .nav-tabs {
    border-bottom: 1px solid #dee2e6;
    align-items: center;
    justify-content: space-between;
    flex-wrap: inherit;
}

.chat-area .nav-tabs .nav-item {
    width: 100%;
}

.chat-area .nav-tabs .nav-link {
    width: 100%;
    color: #180660;
    font-size: 14px;
    font-weight: 500;
    line-height: 1.5;
    text-transform: capitalize;
    margin-top: 5px;
    margin-bottom: -1px;
    background: 0 0;
    border: 1px solid transparent;
    border-top-left-radius: 0.25rem;
    border-top-right-radius: 0.25rem;
}

.chat-area .nav-tabs .nav-item.show .nav-link,
.chat-area .nav-tabs .nav-link.active {
    color: #222;
    background-color: #fff;
    border-color: transparent transparent #000;
}

.chat-area .nav-tabs .nav-link:focus,
.chat-area .nav-tabs .nav-link:hover {
    border-color: transparent transparent #000;
    isolation: isolate;
}

.chat-list h3 {
    color: #222;
    font-size: 13px;
    font-family: system-ui;
    font-weight: 500;
    line-height: 1.5;
    text-transform: capitalize;
    margin-bottom: 0;
}

.chat-list p {
    color: #343434;
    font-size: 12px;
    font-family: system-ui;
    font-weight: 400;
    line-height: 1.5;
    text-transform: capitalize;
    margin-bottom: 0;
}

.chat-list a.d-flex {
    /*margin-bottom: 6px;*/
    position: relative;
    text-decoration: none;
    padding: 5px;
     
}

.chat-list :hover{
    transition: all 1s ease;
     background-color: #eceff1 !important;
    /*box-shadow: 0px 2px 4px gray;*/
   
}

.chat-list .active {
    display: block;
    content: '';
    clear: both;
    position: absolute;
    bottom: 3px;
    left: 34px;
    height: 12px;
    width: 12px;
    background: #00DB75;
    border-radius: 50%;
    border: 2px solid #fff;
}

.msg-head h3 {
    color: #222;
    font-size: 18px;
    font-weight: 600;
    line-height: 1.5;
    margin-bottom: 0;
}

.msg-head p {
    color: #343434;
    font-size: 14px;
    font-weight: 400;
    line-height: 1.5;
    text-transform: capitalize;
    margin-bottom: 0;
}

.msg-head {
    padding: 15px;
    border-bottom: 1px solid #ccc;
    background-color:#eceff1;
}

.moreoption {
    display: flex;
    align-items: center;
    justify-content: end;
}

.moreoption .navbar {
    padding: 0;
}

.moreoption li .nav-link {
    color: #222;
    font-size: 16px;
}

.moreoption .dropdown-toggle::after {
    display: none;
}

.moreoption .dropdown-menu[data-bs-popper] {
    top: 100%;
    left: auto;
    right: 0;
    margin-top: 0.125rem;
}

.msg-body ul {
    overflow: hidden;
}

.msg-body ul li {
    list-style: none;
    margin: 15px 0;
}

.msg-body ul li.sender {
    display: block;
    width: 100%;
    position: relative;
}

.msg-body ul li.sender:before {
    display: none;
    clear: both;
    content: '';
    position: absolute;
    top: -6px;
    left: -7px;
    width: 0;
    height: 0;
    border-style: solid;
    border-width: 0 12px 15px 12px;
    border-color: transparent transparent #f5f5f5 transparent;
    -webkit-transform: rotate(-37deg);
    -ms-transform: rotate(-37deg);
    transform: rotate(-37deg);
}

.msg-body ul li.sender p {
    color: #000;
    font-size: 13px;
    font-family: system-ui;
    line-height: 1.5;
    font-weight: 400;
    padding: 8px;
    background: #f5f5f5;
    display: inline-block;
    border-bottom-left-radius: 10px;
    border-top-right-radius: 10px;
    border-bottom-right-radius: 10px;
    margin-bottom: 0;
     margin-left: 8px;
}

.msg-body ul li.sender p b {
    display: block;
    color: #180660;
    font-size: 14px;
    line-height: 1.5;
    font-weight: 500;
}

.msg-body ul li.repaly {
    display: block;
    width: 100%;
    text-align: right;
    position: relative;
}

.msg-body ul li.attachment {
    display: block;
    width: 100%;
    text-align: right;
    position: relative;
}

.msg-body ul li.repaly:before {
    display: none;
    clear: both;
    content: '';
    position: absolute;
    bottom: 15px;
    right: -7px;
    width: 0;
    height: 0;
    border-style: solid;
    border-width: 0 12px 15px 12px;
    border-color: transparent transparent #4b7bec transparent;
    -webkit-transform: rotate(37deg);
    -ms-transform: rotate(37deg);
    transform: rotate(37deg);
}

.msg-body ul li.repaly p {
    color: #fff;
    font-size: 13px;
    font-family: system-ui;
    line-height: 1.5;
    font-weight: 400;
    padding: 8px;
    background: #4b7bec;
    display: inline-block;
    border-top-left-radius: 10px;
    border-top-right-radius: 10px;
    border-bottom-left-radius: 10px;
    margin-bottom: 0;
    margin-right: 8px;
    text-align: start;
}


.msg-body ul li.attachment p {
    color: #fff;
    font-size: 13px;
    font-family: system-ui;
    line-height: 1.5;
    font-weight: 400;
    padding: 8px;
    display: inline-block;
    border-top-left-radius: 10px;
    border-top-right-radius: 10px;
    border-bottom-left-radius: 10px;
    margin-bottom: 0;
    margin-right: 8px;
    text-align: start;
}
.msg-body ul li.repaly p b {
    display: block;
    color: #061061;
    font-size: 14px;
    line-height: 1.5;
    font-weight: 500;
}

.msg-body ul li.repaly:after {
    display: block;
    content: '';
    clear: both;
}

.time {
    display: block;
    color: #000;
    font-size: 10px;
    font-family: system-ui;
    line-height: 1.5;
    font-weight: 400;
    margin-top: 10px;
}

li.repaly .time {
    margin-right: 20px;
}

.divider {
    position: relative;
    z-index: 1;
    text-align: center;
}

.msg-body h6 {
    text-align: center;
    font-weight: normal;
    font-size: 14px;
    line-height: 1.5;
    color: #222;
    background: #fff;
    display: inline-block;
    padding: 0 5px;
    margin-bottom: 0;
}

.divider:after {
    display: block;
    content: '';
    clear: both;
    position: absolute;
    top: 12px;
    left: 0;
    border-top: 1px solid #EBEBEB;
    width: 100%;
    height: 100%;
    z-index: -1;
}

.send-box {
    padding: 15px;
    border-top: 1px solid #ccc;
}

.send-box form {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 15px;
}

.send-box .form-control {
    display: block;
    width: 85%;
    padding: 0.375rem 0.75rem;
    font-size: 14px;
    font-weight: 400;
    line-height: 1.5;
    color: #222;
    background-color: #fff;
    background-clip: padding-box;
    border: 1px solid #ccc;
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    border-radius: 0.25rem;
    transition: border-color .15s ease-in-out, box-shadow .15s ease-in-out;
}

.send-box button {
    border: none;
    background: #3867d6;
    padding: 0.375rem 5px;
    color: #fff;
    border-radius: 0.25rem;
    font-size: 14px;
    font-weight: 400;
    width: 24%;
    margin-left: 1%;
}

.send-box button i {
    margin-right: 5px;
}

.send-btns .button-wrapper {
    position: relative;
    width: 125px;
    height: auto;
    text-align: left;
    margin: 0 auto;
    display: block;
    background: #F6F7FA;
    border-radius: 3px;
    padding: 5px 15px;
    float: left;
    margin-right: 5px;
    margin-bottom: 5px;
    overflow: hidden;
}

.send-btns .button-wrapper span.label {
    position: relative;
    z-index: 1;
    display: -webkit-box;
    display: -ms-flexbox;
    display: flex;
    -webkit-box-align: center;
    -ms-flex-align: center;
    align-items: center;
    width: 100%;
    cursor: pointer;
    color: #343945;
    font-weight: 400;
    text-transform: capitalize;
    font-size: 13px;
}

#upload {
    display: inline-block;
    position: absolute;
    z-index: 1;
    width: 100%;
    height: 100%;
    top: 0;
    left: 0;
    opacity: 0;
    cursor: pointer;
}

.send-btns .attach .form-control {
    display: inline-block;
    width: 120px;
    height: auto;
    padding: 5px 8px;
    font-size: 13px;
    font-weight: 400;
    line-height: 1.5;
    color: #343945;
    background-color: #F6F7FA;
    background-clip: padding-box;
    border: 1px solid #F6F7FA;
    border-radius: 3px;
    margin-bottom: 5px;
}

.send-btns .button-wrapper span.label img {
    margin-right: 5px;
}

.button-wrapper {
    position: relative;
    width: 100px;
    height: 100px;
    text-align: center;
    margin: 0 auto;
}

button:focus {
    outline: 0;
}

.add-apoint {
    display: inline-block;
    margin-left: 5px;
}

.add-apoint a {
    text-decoration: none;
    background: #F6F7FA;
    border-radius: 8px;
    padding: 8px 8px;
    font-size: 13px;
    font-weight: 400;
    line-height: 1.2;
    color: #343945;
}

.add-apoint a svg {
    margin-right: 5px;
}

.chat-icon {
    display: none;
}

.closess i {
    display: none;
}



@media (max-width: 767px) {
    .chat-icon {
        display: block;
        margin-right: 5px;
    }
    .chatlist {
        width: 100%;
    }
    .chatbox {
        width: 100%;
        position: absolute;
        left: 1000px;
        right: 0;
        background: #fff;
        transition: all 0.5s ease;
        border-left: none;
    }
    .showbox {
        left: 0 !important;
        transition: all 0.5s ease;
    }
        .showboxs {
        left: 100 !important;
        transition: all 0.5s ease;
    }
    .msg-head h3 {
        font-size: 14px;
    }
    .msg-head p {
        font-size: 12px;
    }
    .msg-head .flex-shrink-0 img {
        height: 30px;
    }
    .send-box button {
        width: 28%;
    }
    .send-box .form-control {
        width: 70%;
    }
    .chat-list h3 {
        font-size: 14px;
    }
    .chat-list p {
        font-size: 12px;
    }
    .msg-body ul li.sender p {
        font-size: 13px;
        padding: 8px;
        border-bottom-left-radius: 6px;
        border-top-right-radius: 6px;
        border-bottom-right-radius: 6px;
    }
    .msg-body ul li.repaly p {
        font-size: 13px;
        padding: 8px;
        border-top-left-radius: 6px;
        border-top-right-radius: 6px;
        border-bottom-left-radius: 6px;
    }
}


/* 8 feb 2024*/
.btnBg{
        background-color: white !important;
     border-color: white !important;
    box-shadow: 0 0px -1px rgba(50, 50, 93, 0.11) !important;
}
</style>
<?php $this->load->view('common/header.php'); ?>
<!-- BEGIN PAGE CONTENT INNER -->
<div class="page-breadcrumb border-bottom">
	<div class="row">
		<div class="col-lg-3 col-md-4 col-xs-12 align-self-center">
			<h5 class="font-medium text-uppercase mb-0">Product List</h5>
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
				<div class="material-card card" style="overflow-y: auto;">
					<div class="card-body">
					    
					    
					<?php echo $this->session->flashdata('response'); ?>
						<h3 class="card-title" align="center">Product List <a href="" class="btn btn-danger float-right" style="display:none"><i style="font-size:20px" class="fa"></i></a></h3>
    						<ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                              <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="pills-home-tab" data-toggle="pill" data-target="#pills-india" style="position:relative;" type="button" role="tab" aria-controls="pills-home" aria-selected="true">INDIA Products <div class="dot"><?php echo count($record);?></div></button>
                              </li>
                              <li class="nav-item" role="presentation">
                                <button class="nav-link" id="pills-profile-tab" data-toggle="pill" data-target="#pills-uae" style="position:relative;" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">UAE Products<div class="dot"><?php echo count($uae_record);?></div></button>
                              </li>
                            </ul>
                            <div class="tab-content" id="myTabContent">
                                <div class="tab-pane fade show active" id="pills-india" role="tabpanel" aria-labelledby="home-tab">
                                    <div class="center" style="text-align: center">
            					        <form method="POST" action="<?php echo SITE_URL;?>product ">
            					            <label for="order">Sort By</label>
            					            <select name='order'>
            					                <option value="Recent" <?php if($this->input->post('order')=="Recent"){echo "selected";}else{echo "";}?>>Recent</option>
            					                <option value="Old" <?php if($this->input->post('order')=="Old"){echo "selected";}else{echo "";}?>>Old</option>
            					            </select>
            					          
            					            <input type="submit" class="btn btn-primary" style="padding: 1px 9px !important; margin-left: 13px !important;">
            					            <a href="https://tradex.market/admin/product" class="btn btn-danger" style="padding: 1px 9px !important; margin-left: 13px !important;">Refresh</a>
            					        </form>
            					    </div>
                                    
                                 	<table id="userTable" class="table table-striped border display">
        								<thead>
        									<tr>
        										<th>S.No</th>
        										<th>Date</th>
        										<th>Product</th>
        										<th>Image</th>
        										<th>Name</th>
        										<th>Mobile</th>
        										
        										<!--<th>Categories Name</th>-->
        										<!--<th>Sub Categories</th>-->
        										<!--<th>Description</th>-->
        										<!--<th>Status</th>-->
        										<!--<th>State</th>-->
        										<th>Certify</th>
        										<th>Chat</th>
        										<th>Action</th>
        										<!--<th>View</th>-->
        									</tr>
        								</thead>
        								
        								<tbody>
        									<?php 
        									date_default_timezone_set('Asia/Kolkata');
        										if (count($record) > 0) 
        										{
        											foreach($record as $row)
        											{   
        												$product_id = $row["product_id"];
        												$first_name = $row["first_name"];
        												$last_name = $row["last_name"];
        												$product_name = $row["name"];
        												$mobile = $row["mobile_number"];
        												$category_name = $row["category_name"];
        												$sub_category_name = $row["sub_category_name"];
        												$description = $row["description"];
        									?>
        											
        											<tr>
        												<td> <?php echo $sn++; ?></td>
        												<td><?php echo date('d M Y, h:i A', strtotime($row['created_time'])); ?></td>
        												<td> <?php echo $product_name; ?></td>
        												<td>
        												    <?php if(!empty($row['display_image']) ){?>
        												      <img src="<?php echo SITE_URL.'uploads/products/'.$row['display_image'];?>" width="100px" height="100px">
        												    <?php }else{?>
        												      <img src="<?php echo SITE_URL.'uploads/products/NoImageFound.png';?>" width="100px" height="100px">
        												    <?php }?>
        												</td>
        												<td> <?php echo $first_name." ".$last_name; ?></td>
        											
        												<td> <?php echo $mobile; ?></td>
        												<!--<td> <?php echo $category_name; ?></td>-->
        												<!--<td> <?php echo $sub_category_name; ?></td>-->
        												<!--<td> <?php echo $description; ?></td>-->
        												<!--<td> <?php echo substr($description, 0, 20); ?>'... <a href="<?php echo SITE_URL.'view_product/'.$product_id;?>"><b style="color:blue;">Read More</b></a>'</td>-->
        												<!--<td> <?php echo ($row['status']==1)?'Active':'De-active';?></td> -->
        												 <!--<td> <?php echo ($row['is_sold']==1)?"<p class='btnBg bgSet' style='color:red'>".'Soldout' ."<p>":"<p class='btnBg bgSet' style='color:#047E07'>".'Unsold'."<p>"; ?></td>-->
        												<td> 
        												   <?php if($row['certified']=="No") { ?>
        												    <a title="Certify" onclick="return confirm('Are you sure you want to Certify ?')" class="btn btn-sm waves-effect waves-light btn-rounded btn-warning btnBg" href="<?php echo SITE_URL.'update_certified/'.$product_id;?>" style="color:white;font-size:12px;">
        												        <span>
        												             <img class='imgSize' src ='assets/assets/images/png/badge.png'/>
        										       </span>
        												    </a>		 
        												   <?php } else { ?>
        												        <p> <a title="Un-Certify" onclick="return confirm('Are you sure you want to Un-Certify ?')" class="btn btn-sm waves-effect waves-light btn-rounded btn-warning btnBg" href="<?php echo SITE_URL.'update_un_certify/'.$product_id;?>" style="color:white;font-size:12px;">
        												        <span>
        												            <img class='imgSize' src ='assets/assets/images/png/certified.png'/>
        												        </span>
        												    </a> </p>
        												   <?php } ?>
        												</td> 
        												
        											   <td class='chatMain'>
        											       <?php 
            											        $ci = &get_instance();
                                                                $ci->load->model('Common_model');
                                                                
                                                                $product_addedUserId = $this->Common_model->get_value('product',array('product_id'=>$row['product_id']),'user_id');
                                                                //$users_count = 'SELECT COUNT(chat.product_id) FROM `chat` WHERE product_id="977"';
                                                                $this->db->select('COUNT(product_id) as count');
                                                                $this->db->from('chat');
                                                                $this->db->join('user', 'user.user_id=chat.sender_id');
                                                                $this->db->where('product_id', $row['product_id']);
                                                                $users_count_result = $this->db->get()->row();
                                                                $users_count = $users_count_result->count;


                                                                $this->db->select('user.*,chat_responses.*,product.*');
                                                                $this->db->from('chat_responses');
                                                                $this->db->join('product', 'product.product_id=chat_responses.product_id');
                                                                $this->db->join('user', 'user.user_id=chat_responses.sender_id');
                                                                $this->db->where('chat_responses.product_id',$row['product_id']);
                                                                $this->db->where('chat_responses.receiver_id!=',$product_addedUserId);
                                                                $this->db->where('chat_responses.is_read','0');
                                                                $unraed_count = $this->db->get()->result();
                                                                #echo $this->db->last_query();
                                                                $count = count($unraed_count);
                                                                // echo  "<div class='waves wave-1'>"."</div>".
                                                                //      "<div class='waves wave-2'>"."</div>".
                                                                //      "<div class='waves wave-3'>"."</div>".
                                                                //      "<span style='color: white;
                                                                //       position: absolute;
                                                                //       right: 18px;
                                                                //       top: 8px;
                                                                //       background-color: #ff2308 !important;
                                                                //       width: 25px;
                                                                //       height: 15px;
                                                                //       font-size: 12px;
                                                                //       text-align: center;
                                                                //       z-index: 9;
                                                                //       border-radius: 50%;  '>".$count.'/'.$users_count."</span>";
                                                                // if($count != 0){ echo " <div class='waves wave-1'>"."</div>".
                                                                //      "<div class='waves wave-2'>"."</div>".
                                                                //      "<div class='waves wave-3'>"."</div>".
                                                                
                                                                // "<span style='color: white;
                                                                //       position: absolute;
                                                                //       right: 18px;
                                                                //       top: 11px;
                                                                //       background-color: #ff2308 !important;
                                                                //       width: 13px;
                                                                //       height: 13px;
                                                                //       font-size: 12px;
                                                                //       text-align: center;
                                                                //       z-index: 9;
                                                                //       border-radius: 50%;  '>".$count.'/'.$users_count."</span>"; }else{echo "";}
                                                       
        											       ?>
        											   
                              <div class='waves wave-1'></div>
                                                                <div class='waves wave-2'></div>
                                                                <div class='waves wave-3'></div>
            											      <a title="Chat" class = 'chat btn waves-effect waves-light btn btn-rounded btn-success btnBg' href = '#' data-product_id = '<?php echo $row['product_id']; ?>'  data-toggle = 'modal' data-target=".bd-chat-modal-lg">
            											         <!--<img src ='assets/assets/images/png/chat.png'/>-->
            											         
                    									             <div class='chatImgs' style='color:red'><?php echo $count.'/'.$users_count; ?></div>
            											      </a>
            											       <!--</div>-->
        											   </td>
        											<td style="display: flex;gap:6px;">	<a title="View" onclick="getProDetails(<?php echo $row['product_id']; ?>)" class = ' btn waves-effect waves-light btn btn-rounded btn-success btnBg ' href = '#' data-product_id = '<?php echo $row['product_id']; ?>'  data-toggle = 'modal' data-target=".bd-example-modal-lg">
        											<img class='imgSize' src ='assets/assets/images/png/view.png'/>
        											</a>  &nbsp;&nbsp;
        											   
        											   
        												
        											<?php
        											if($row["status"] == 1)
        												{
        												?>
        													
        														<!--<a onclick="return confirm('Are you sure you want to De-Activate?')" class="btn btn-sm waves-effect waves-light btn-rounded btn-danger" href="<?php echo SITE_URL.'inactive_product/'.$product_id;?>">
        														Deactivate</a>--> <!-- old 14-06-2023-->
        														
        														<a title="De-Activate" onclick="return confirm('Are you sure you want to De-activate?')" class="btn btn-sm waves-effect waves-light btn-rounded btn-primary btnBg" 
        														    href="<?php echo SITE_URL.'inactive_product/'.$product_id;?>">
        														    <img class='imgSize' src ='assets/assets/images/png/inactive.png'/>
        														</a>
        													
        												<?php 
        												}
        												else
        												{
        												?>
        												
        														<a title="Activate" onclick="return confirm('Are you sure you want to Activate?')" class="btn btn-sm waves-effect waves-light btn-rounded btn-success btnBg" href="<?php echo SITE_URL.'active_product/'.$product_id;?>">
        														    <img class='imgSize' src ='assets/assets/images/png/active-user.png'/>
        														</a>
        													
        												<?php 
        												} 
        												?>
        												
        												 <?php if($row["status"] == 0) {?>
        										          <a title="Delete" onclick="return confirm('Are you sure you want to Delete?')" class="btn btn-sm waves-effect waves-light btn-rounded btn-danger btnBg" href="<?php echo SITE_URL.'delete_product/'.$product_id;?>">
        										              <img class='imgSize' src ='assets/assets/images/png/bin.png'/>
        										          </a>
        												<?php }else{?>
        												
        												<?php }?>
        												</td>
        												
        												<!--<td>-->
        												    
        	                                           
        													<!--<a class="btn btn-sm waves-effect waves-light btn-rounded btn-primary" href="<?php echo SITE_URL.'view_product/'.$product_id;?>" target="_blank">View</a>-->
        												<!--</td>-->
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
                                <div class="tab-pane fade show" id="pills-uae" role="tabpanel" aria-labelledby="home-tab">
                                   <table id="userTable2" class="table table-striped border display">
        								<thead>
        									<tr>
        										<th>S.No</th>
        										<th>Added At</th>
        										<th>Product</th>
        										<th>Image</th>
        										<th>Name</th>
        										<th>Mobile</th>
        										
        										<!--<th>Categories Name</th>-->
        										<!--<th>Sub Categories</th>-->
        										<!--<th>Description</th>-->
        										<th>Status</th>
        										<th>State</th>
        										<th>Certify</th>
        										<th>Chat</th>
        										<th>Action</th>
        										<!--<th>View</th>-->
        									</tr>
        								</thead>
        								
        								<tbody>
        									<?php 
        										if (count($uae_record) > 0) 
        										{
        										    $i=1;
        											foreach($uae_record as $row)
        											{   
        												$product_id = $row["product_id"];
        												$first_name = $row["first_name"];
        												$last_name = $row["last_name"];
        												$product_name = $row["name"];
        												$mobile = $row["mobile_number"];
        												$category_name = $row["category_name"];
        												$sub_category_name = $row["sub_category_name"];
        												$description = $row["description"];
        									?>
        											
        											<tr>
        												<td> <?php echo $i++; ?></td>
        												<td><?php echo date('Y-m-d H:i:s', strtotime($row['created_time'])); ?></td>
        												<td> <?php echo $product_name; ?></td>
        												<td>
        												    <?php if(!empty($row['display_image']) ){?>
        												      <img src="<?php echo SITE_URL.'uploads/products/'.$row['display_image'];?>" width="100px" height="100px">
        												    <?php }else{?>
        												      <img src="<?php echo SITE_URL.'uploads/products/NoImageFound.png';?>" width="100px" height="100px">
        												    <?php }?>
        												</td>
        												<td> <?php echo $first_name." ".$last_name; ?></td>
        											
        												<td> <?php echo $mobile; ?></td>
        												<!--<td> <?php echo $category_name; ?></td>-->
        												<!--<td> <?php echo $sub_category_name; ?></td>-->
        												<!--<td> <?php echo $description; ?></td>-->
        												<!--<td> <?php echo substr($description, 0, 20); ?>'... <a href="<?php echo SITE_URL.'view_product/'.$product_id;?>"><b style="color:blue;">Read More</b></a>'</td>-->
        												<td> <?php echo ($row['status']==1)?'Active':'De-active';?></td> 
        												 <td> <?php echo ($row['is_sold']==1)?'Sold Out':'Un-Slod'; ?></td>
        												<td> 
        												   <?php if($row['certified']=="No") { ?>
        												    <a onclick="return confirm('Are you sure you want to Certify ?')" class="btn btn-sm waves-effect waves-light btn-rounded btn-warning" href="<?php echo SITE_URL.'update_certified/'.$product_id;?>" style="color:white;font-size:12px;">
        												        <span>Certify</span>
        												    </a>
        												   <?php } else { ?>
        												        <p> <a onclick="return confirm('Are you sure you want to Un-Certify ?')" class="btn btn-sm waves-effect waves-light btn-rounded btn-warning" href="<?php echo SITE_URL.'update_un_certify/'.$product_id;?>" style="color:white;font-size:12px;">
        												        <span>Un-Ceritify</span>
        												    </a> </p>
        												   <?php } ?>
        												</td> 
        												
        											    <td><a class = 'btn waves-effect waves-light btn btn-rounded btn-success' href = '#' data-product_id = '<?php echo $row['product_id']; ?>'  data-toggle = 'modal' data-target=".bd-chat-modal-lg">Chat</a></td>
        											<td style="display: flex;gap:6px;">	<a class = 'open-dialog btn waves-effect waves-light btn btn-rounded btn-success' href = '#' data-product_id = '<?php echo $row['product_id']; ?>'  data-toggle = 'modal' data-target=".bd-example-modal-lg">View</a>  &nbsp;&nbsp;
        											   
        											    <?php if($row["status"] == 0) {?>
        										          <a onclick="return confirm('Are you sure you want to Delete?')" class="btn btn-sm waves-effect waves-light btn-rounded btn-danger" href="<?php echo SITE_URL.'delete_product/'.$product_id;?>">Delete</a>
        												<?php }else{?>
        												
        												<?php }?>
        												
        											<?php
        											if($row["status"] == 1)
        												{
        												?>
        													
        														<!--<a onclick="return confirm('Are you sure you want to De-Activate?')" class="btn btn-sm waves-effect waves-light btn-rounded btn-danger" href="<?php echo SITE_URL.'inactive_product/'.$product_id;?>">
        														Deactivate</a>--> <!-- old 14-06-2023-->
        														
        														<a onclick="return confirm('Are you sure you want to De-activate?')" class="btn btn-sm waves-effect waves-light btn-rounded btn-primary" 
        														    href="<?php echo SITE_URL.'inactive_product/'.$product_id;?>">De-activate</a>
        													
        												<?php 
        												}
        												else
        												{
        												?>
        												
        														<a onclick="return confirm('Are you sure you want to Activate?')" class="btn btn-sm waves-effect waves-light btn-rounded btn-success" href="<?php echo SITE_URL.'active_product/'.$product_id;?>">Activate</a>
        													
        												<?php 
        												} 
        												?>
        												</td>
        												
        												<!--<td>-->
        												    
        	                                           
        													<!--<a class="btn btn-sm waves-effect waves-light btn-rounded btn-primary" href="<?php echo SITE_URL.'view_product/'.$product_id;?>" target="_blank">View</a>-->
        												<!--</td>-->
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
        								<!--<tfoot>
        									<tr>
        										<th>S.No</th>
        										<th>User Name</th>
        										<th>Product Name</th>
        										<th>Mobile</th>
        										<th>Categories Name</th>
        										<th>Sub Categories</th>
        										<th>Description</th>
        										<th>View</th>
        										<th>Action</th>
        									</tr>
        								</tfoot>-->
        							</table>
                                </div>
                            </div>
					   
					</div>
				</div>
			</div>
		</div>	
</div>

<!-- Edit Designations Modal Start-->
			
			<!--<div class="modal fade" id="modal-default1">-->
			<!--  <div class="modal-dialog">-->
			<!--	<div class="modal-content">-->
			<!--	  <div class="modal-header">-->
			<!--		<h4 class="modal-title" id="myModalLabel">Product Details</h4>-->
			<!--			<button type="button" class="close" data-dismiss="modal"-->
   <!-- 						aria-hidden="true">×</button>-->
   <!-- 				  </div>-->
   <!-- 				  <div class="modal-body">-->
   <!--     			        <p id = "post">-->
   <!-- 						</p>-->
   <!-- 				  </div>-->
			<!--	  </div>-->
			<!--	</div>-->
			<!-- </div>-->
			 
			 <!--<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-default1">Large modal</button>-->

            <div class="modal fade bd-example-modal-lg" tabindex="-1" id="modal-default1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
              <div class="modal-dialog modal-xl">
                <div class="modal-content" style="box-shadow: none;">
                    <div class="modal-header">
                        <h4 class="modal-title" id="prd_name"></h4>
                        <div class="row">
                            <div class="col-md-4">
                                <button type="button"  class="btn btn-primary ref-detPro" data-prodid=""><i style="font-size:20px" class="fa"></i></button>
                            </div>
                            <div class="col-md-8">
                                <button type="button" class=" btn btn-danger" data-dismiss="modal" aria-label="Close">Close</button>
                                <!--<button type="button" class="close" data-dismiss="modal" aria-label="Close">-->
                                <!--  <span aria-hidden="true">×</span>-->
                                <!--</button>-->
                            </div>
                        </div>
                    </div>
                      <div class="modal-body" >
                        <p id = "post">
                           
                                <div class="card shadow">
                                    <div class="card-header bg-success"><span style="color:white">Edit Details</span></div>
                                    <div class="card-body">
                                       <form id="editProductForm">
                                            <input type="hidden" id="edit_product_id" name="edit_product_id" value="">
                                            <div class="form-group">
                                                <label for="edit_description">Description:</label>
                                                <textarea cols="6" rows="5" class="form-control"  id="edit_description" name="edit_description"></textarea>
                                                <!--<input type="text" class="form-control" id="edit_description" name="edit_description" placeholder="Enter Description">-->
                                            </div>
                                            <div class="form-group">
                                                <label for="edit_price">Price:</label>
                                                <input type="number" class="form-control" id="edit_price" name="edit_price" placeholder="Enter Price">
                                            </div>
                                            
                                            <button type="submit" class="form-control btn btn-primary">Update</button>
                                        </form>
                                    </div>
                                </div>
                           
  						</p>
                      </div>
                </div>
              </div>
            </div>
            
              <div class="modal fade bd-chat-modal-lg" tabindex="-1" id="modal-default1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
              <div class="modal-dialog modal-xl">
                <div class="modal-content" style="box-shadow: none;">
                     <div class="modal-header">
                        <h4 class="modal-title" ><b id="product_name"></b></h4>
                        <!--<button type="button" class="close" data-dismiss="modal" aria-label="Close">-->
                        <!--  <span aria-hidden="true">×</span>-->
                        <!--</button>-->
                        <div class="row">
                            <div class="col-md-4">
                             <button type="button" class="btn btn-primary refresh-btn" data-prodId=""><i style="font-size:20px" class="fa">&#xf021;</i></button>
                            </div>
                            <div class="col-md-8">
                               <button type="button" class=" btn btn-danger" data-dismiss="modal" aria-label="Close">Close</button>
                            </div>
                        </div>
                      </div>
                      <div class="modal-body"  style="padding: 0px !important;">
                        <div id = "chat">
                            <section class="message-area">
                              <div class="container">
                                <div class="row">
                                  <div class="col-12">
                                    <div class="chat-area">
                                      <!-- chatlist -->
                                      <div class="chatlist">
                                        <div class="modal-dialog-scrollable">
                                          <div class="modal-content" style='box-shadow: none !important'>
                                           <div class="modal-body" style='padding:0px !important'>
                                              <!-- chat-list -->
                                              <div class="chat-lists">
                                                <div class="tab-content" id="myTabContent">
                                                  <div class="tab-pane fade show active" id="Open" role="tabpanel" aria-labelledby="Open-tab">
                                                    <!-- chat-list -->
                                                    <!--<div class="chat-list">-->
                                                    <!--    <a href="#" class="d-flex align-items-center chattt" id="chat_id">-->
                                                    <!--        <div class="flex-shrink-0" id="user_image">-->
                                                              <!--<img class="img-fluid"  width="50px" heigth="50px" src="" >-->
                                                              <!--<span class="active"></span>-->
                                                    <!--        </div>-->
                                                    <!--        <div class="flex-grow-1 ms-3">-->
                                                    <!--          <h3 id="user_name"></h3>-->
                                                    <!--          <p id="user_mobile"></p>-->
                                                    <!--          <input type="hidden" id="receiver_id">-->
                                                    <!--        </div>-->
                                                    <!--      </a>-->
                                                    <!--</div>-->
                                                    <!-- chat-list -->
                                                  </div>
                                                </div>
                                              </div>
                                              <!-- chat-list -->
                                            </div>
                                          </div>
                                        </div>
                                      </div>
                                      <!-- chatlist -->
                            
                                      <!-- chatbox -->
                                      <!-- showbox -->
                                      <div class="chatbox  none">
                                        <div class="modal-dialog-scrollable">
                                          <div class="modal-content" style="box-shadow: none;">
                                            <div class="msg-head">
                                              <div class="row">
                                                <div class="col-8">
                                                  <div class="d-flex align-items-center">
                                                    <span class="chat-icon"><img class="img-fluid" src="https://mehedihtml.com/chatbox/assets/img/arroleftt.svg" alt="image title"></span>
                                                    <div class="flex-shrink-0" id="user_imagep">
                                                      <!--<img class="img-fluid" src="https://mehedihtml.com/chatbox/assets/img/user.png" alt="user img">-->
                                                    </div>
                                                    <div class="flex-grow-1 ms-3 ml-1">
                                                      <h3 id="user_namep" style='font-family: system-ui;'></h3>
                                                      <p id="user_mobip" style='font-family: system-ui;'></p>
                                                    </div>
                                                  </div>
                                                </div>
                                              </div>
                                            </div>
                            
                                            <div class="modal-body" style='border-left: 1px solid #eceff1;'>
                                              <div class="msg-body">
                                                <ul id="demo">
                                                   <li>
                                                       <!--<p><img class="img-fluid" src="" id="im" alt="" width="400px" height="400px" style="margin-top: 100px;text-align: center;"  ></p>-->
                                                   </li>
                                                </ul>
                                              </div>
                                            </div>
                                          </div>
                                        </div>
                                      </div>
                                    </div>
                                    <!-- chatbox -->
                            
                                  </div>
                                </div>
                              </div>
                              </div>
                            </section>
  						</div>
  					</div>
                </div>
              </div>
            </div> 
	<script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script type="text/javascript" src="//cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<script>
    
    $(document).ready(function() {
    	$('#userTable').DataTable({
    		 "pageLength": 25,
    		 "dom": 'lBfrtip',
             "buttons": [
             {
                extend: 'pdf',
                exportOptions: {  columns: ':visible'  }
             },
              {
                extend: 'print',
                exportOptions: {  columns: ':visible'  }
             },
             {
                extend: 'csv',
                exportOptions: {  columns: ':visible'  }
             },
             {
                extend: 'excel',
                exportOptions: {  columns: ':visible'  }
             }
          ]
    	});
    	$('#userTable2').DataTable({
    		 
    		 "pageLength": 25,
    		 "dom": 'lBfrtip',
             "buttons": [
             {
                extend: 'pdf',
                exportOptions: {  columns: ':visible'  }
             },
              {
                extend: 'print',
                exportOptions: {  columns: ':visible'  }
             },
             {
                extend: 'csv',
                exportOptions: {  columns: ':visible'  }
             },
             {
                extend: 'excel',
                exportOptions: {  columns: ':visible'  }
             }
          ]
    	});	
});
</script>
<script>

 function getProDetails(pro_id)
 {
   var product_id = pro_id;
    $.ajax({
        url: '<?php echo SITE_URL;?>userProductById',
        type: 'POST',
        data: 'product_id=' + product_id,
        dataType: 'json', // Specify that you expect JSON in the response
        success: function (response) {
            // Assuming the response is an array of product details
            if (Array.isArray(response) && response.length > 0) {
                var productDetails = response[0]; // Assuming you are dealing with one product
                //console.log(productDetails)
                // Build the HTML using template literals
                $('#prd_name').text(productDetails.name)
                var htmlContent = `
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="mb-10">
                                <div class="store-body">
                                    <div class="row">
                                        <div class="preview col-md-7">
                                            ${renderProductImages(productDetails.images)}
                                        </div>
                                        <div class="details col-md-5">
                                            <table class="table table-bordered" style="width:100%;">
                                                <tr>
                                                    <td><b>User : </b></td>
                                                    <td>${productDetails.user} </td>
                                                </tr>
                                                <tr>
                                                    <td><b>${(productDetails.category_id == 18 ? "Salary" : "Price")} : </b></td>
                                                    <td> ${productDetails.price}</td>
                                                </tr>
                                                <tr>
                                                    <td><b>Category : </b></td>
                                                    <td>${productDetails.category_name}</td>
                                                </tr>
                                                <tr>
                                                    <td><b>Subcategory: </b></td>
                                                    <td>${productDetails.sub_category_name}</td>
                                                </tr>
                                                <tr>
                                                    <td><b>Mobile :</b></td>
                                                    <td>${productDetails.mobile}</td>
                                                </tr>
                                                <tr >
                                                    <td><b>Added By : </b></td>
                                                    <td>${productDetails.user}</td>
                                                </tr> 
                                                <tr style="word-break: break-word;">
                                                    <td><b>Location : </b></td>
                                                    <td>${productDetails.location}</td>
                                                </tr>
                                                <tr>
                                                    <td><b>Posted Date : </b></td>
                                                    <td>${productDetails.created_at}</td>
                                                </tr>
                                                <tr>
                                                    <td><b>Description : </b></td>
                                                    <td>${productDetails.description}</td>
                                                </tr>
                                                <tr>
                                                    <td><b>State : </b></td>
                                                    <td>${productDetails.state}</td>
                                                </tr>
                                                <!-- Add more rows as needed -->
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>`;

                // Update the UI with the product details
                $('#post').html(htmlContent);
                $('#edit_product_id').val(product_id);
                $('.ref-detPro').attr('data-prodid', product_id);
            } else {
                console.error('Invalid or empty response');
            }
        },
        error: function (xhr, status, error) {
            console.error(error);
        }
    });

    $('#modal-default1').modal('show');
}

function renderProductImages(productImages) {
    if (Array.isArray(productImages) && productImages.length > 0) {
        // Build the HTML for product images using template literals for an array of objects
        var imagesHtml = `
            <div class="preview-pic tab-content">
                ${productImages.map((imgObj, index) => `
                    <div class="tab-pane ${index === 0 ? 'active' : ''}" id="pic-${index + 1}">
                        <img style="width: 100%; height: 400px !important;" src="${SITE_URL}uploads/products/${imgObj.image}">
                    </div>
                `).join('')}
            </div>
            <ul class="preview-thumbnail nav nav-tabs" style="gap: 20px; margin-top: 20px;">
                ${productImages.map((imgObj, index) => `
                    <li class="${index === 0 ? 'active' : ''}">
                        <a data-target="#pic-${index + 1}" data-toggle="tab">
                            <img style="width: 100px; height: 100px !important;" src="${SITE_URL}uploads/products/${imgObj.image}">
                        </a>
                    </li>
                `).join('')}
            </ul>`;

        return imagesHtml;
    } else {
        // If no images found or productImages is not an array, display a default image
        return `<img src="${SITE_URL}uploads/products/NoImageFound.png" alt="" width="350" height="350">`;
    }
}

$(document).on('click', '.ref-detPro', function()
{
    var id = $('.ref-detPro').attr('data-prodid');
    
    getProDetails(id)
})
 function clearUserData() {
        $('#user_imagep').html('')
        $('#user_namep').text('')
        $('#user_mobip').text('')
        $('#user_name').text('');
        $('#product_name').text('Chat');
        $('#user_mobile').text('');
        $('.chattt').attr("id", "chat_id");
        $('#reply_message').text('');
        $('#receiver_id').val('');
        $('.refresh-btn').attr('data-prodId', '');
        $('#demo').html('');
        var image_ur = 'https://tradex.market/admin/uploads/images/Nodata.png';
        var no_img = 'https://tradex.market/admin/uploads/images/Nodata.png';
        var noDataHtml = "<li><p style='background:#fff !important'><img  src='" + image_ur + "' alt='' width='297px' height='297px' style='margin-top:50px; margin-left: 170px'></p></li>";
        $('#user_namep').text('')
        $('#user_mobip').text('')
        $('#demo').html(noDataHtml);
        $('#Open').html('<img src="'+no_img+'" width="100px" height="100px" style="width: 151px;height: 151px;margin-left: 43px;">')
        $('#im').attr('src', image_ur);
    }
    

function getImageUrl(image) {
    return image ? 'https://tradex.market/admin/uploads/users/' + image : 'https://tradex.market/admin/uploads/Favi.png';
}
function formatRelativeTime(timestamp, isSender) {
    const now = new Date();
    const messageTime = new Date(timestamp);

    // Calculate time difference in seconds
    const timeDifference = Math.abs(now - messageTime) / 1000;
    const secondsDifference = Math.floor(timeDifference);

    // Calculate day difference
    const dayDifference = Math.floor(secondsDifference / (3600 * 24));

    // Define variable to hold formatted time
    let formattedTime = '';

    if (dayDifference === 0) {
        if (secondsDifference < 60) {
            // Less than a minute
            formattedTime = secondsDifference + ' seconds ago';
        } else if (secondsDifference < 3600) {
            // Less than an hour
            const minutes = Math.floor(secondsDifference / 60);
            formattedTime = minutes + ' minutes ago';}
            else if (secondsDifference < 86400) {
    // Less than a day (24 hours)
            const hours = Math.floor(secondsDifference / 3600);
            formattedTime = hours + ' hours ago';
        } else {
            // Display "Today at HH:MM AM/PM" if the message is from the sender
            if (isSender) {
                formattedTime = 'Today at ' + new Date(timestamp).toLocaleTimeString('en-US', {
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: true
                });
            } else {
                // If the message is from the receiver, simply display the date
                formattedTime = messageTime.toLocaleDateString('en-US');
            }
        }
    } else if (dayDifference === 1) {
        formattedTime = 'Yesterday';
    } else {
        formattedTime = dayDifference + ' days ago';
    }

    return formattedTime;
}

function fetchChatConversation(productId) {
    $.ajax({
        url: '<?php echo SITE_URL;?>get_chat_conversation',
        type: 'POST',
        data: { product_id: productId }, 
        dataType: "json",
        success: function (response) {
            if (response.status === 200) {
                var user_details = response.data;
                $('#product_name').text(user_details[0].product_name);

                $('#Open').empty();

                if (user_details.length > 0) {
                    user_details.forEach(function (value) {
                        var unreadCountMessage = value.unread_count > 0 ? "(" + value.unread_count + " unread)" : "";
                        // console.log(value.sender_id +''+unreadCountMessage)
                        // Get the relative time message
                        // alert(value.product_id)
                        var relativeTimeMessage = formatRelativeTime(value.datetime);
                          //$('.refresh-btn').data('prodId', value.product_id);
                          $('.refresh-btn').attr('data-prodId', value.product_id);
                        var userHtml = "<div class='chat-list' style='border-bottom: 1px solid #ded7d7;'>" +
                            "<a href='#' class='d-flex align-items-center chattt' id='" + value.chat_id + "'>" +
                            "<div class='flex-shrink-0' id='user_image'>" +
                            "<img src='" + getImageUrl(value.image) + "' width='50px' height='50px' style='border-radius:50px'>" +
                            "</div>" +
                            "<div class='flex-grow-1 ms-3 ml-1'>" +
                            "<h3>" + value.username +  "</h3>" + 
                            "<div class='d-flex justify-content-between'>" +
                            "<p>" + value.mobile +  "</p>" +
                            "<p>" + relativeTimeMessage +  "</p>" +
                            "<span id='un_readCount_"+value.sender_id+"'></span>" +
                            // "<p>" + value.mobile + " " + " " +" " + relativeTimeMessage + "</p>" +
                            "</div>" +

                             // Display relative time message
                            "<input type='hidden' id='receiver_id' value='" + value.receiver_id + "'>" +
                            "<input type='hidden' id='sender_id' value='" + value.sender_id + "'>" +
                            "<input type='hidden' id='chat_id' value='" + value.chat_id + "'>" +
                            "</div>" +
                            "</a>" +
                            "</div>";
                          
                            $('#product_name').text(value.name);
                        var image_ur = 'https://tradex.market/admin/uploads/images/Nodata.png';
                        var noDataHtml = "<li><p style='background:#fff !important'><img  src='" + image_ur + "' alt='' width='297px' height='297px' style='margin-top:50px; margin-left: 170px'></p></li>";
                        $('#demo').html(noDataHtml);
                        $('#user_imagep').html('')
                        $('#user_namep').text('')
                        $('#user_mobip').text('')
                        
                        $('#Open').append(userHtml);
                    });
                } else {
                    var image_url = 'https://tradex.market/admin/uploads/images/tradexlogo.png';
                    var noDataHtml = "<div class='user-details'><img src='" + image_url + "' alt='' width='50px' height='50px' style='border-radius:50px'></div>";
                    $('#Open').html(noDataHtml);
                }
            } else {
                clearUserData();
            }
        },
        error: function (xhr, status, error) {
            alert(xhr.responseText);
        }
    });
}

function getUnReadCount(pro_id)
{
    var product_id = pro_id;
      if(product_id != ""){
          $.ajax({
              url:'<?php echo SITE_URL;?>get_unread_count',
              type: 'POST',
              data: { product_id: product_id },
              dataType: "json",
              success: function (response) {
                  let unReadCounts = response.un_read_count;
                    // Alternatively, you can use a for loop
                    for (let i = 0; i < unReadCounts.length; i++) {
                      let item = unReadCounts[i];
                      let senderId = item.sender_id;
                      let receiverId = item.receiver_id;
                      let unreadCount = item.unread_count;
                    $('#un_readCount_' + senderId).data('senderId', senderId);
                        
                      $('#un_readCount_'+senderId).html("<span class='badge badge-light' style='color: white;position: absolute;right: 18px;top: 11px;background-color: #ff2308 !important;text-align: center;z-index: 9;border-radius: 50%;'>"+unreadCount+"</span>")
                      // Do something with the values
                      console.log(`Sender ID: ${senderId}, Receiver ID: ${receiverId}, Unread Count: ${unreadCount}`);
                    }
              }
          }) 
      }
}

//event listener for chat 
$(document).on("click", ".chat", function () {
    var product_id = $(this).data('product_id');
    fetchChatConversation(product_id);
    getUnReadCount(product_id)
    
})

$(document).on("click", ".refresh-btn", function () {
    
    var productId = $('.refresh-btn').attr('data-prodId');
    //alert(productId)
    fetchChatConversation(productId);
    getUnReadCount(productId)
});

jQuery(document).ready(function(){
$(document).on("click", ".chat-list a", function () {
    var chat_id = $(this).attr("id");

    if (chat_id != "") {
        $.ajax({
            url: '<?php echo SITE_URL;?>get_chat_responses',
            type: 'POST',
            data: { chat_id: chat_id },
            dataType: "json",
            success: function (response) {
                console.log(response)
                var data = response.data;
                var receiver_id = $('#receiver_id').val();
                var html = '';

                if (response.status == 200) {

                    for (var i = 0; i < data.length; i++) {
                        var currentObject = data[i];
                        $('#user_namep').text(currentObject.username)
                        $('#user_mobip').text(currentObject.mobile)
                        const d = new Date(currentObject.datetime); 
                        const options = { 
                            year: 'numeric', 
                            month: 'numeric', 
                            day: 'numeric', 
                            hour: '2-digit', 
                            minute: '2-digit', 
                            hour12: true 
                        };
                        
                        var formattedTime = d.toLocaleTimeString([], options);

                        if (currentObject.image != null) {

                            $('#user_imagep').html('<img src="' + getImageUrl(currentObject.image) + '" width="50px" height="50px" style="border-radius:50px">')
                        } else {
                            $('#user_imagep').html('<img src="' + getImageUrl(currentObject.image) + '" width="50px" height="50px" style="border-radius:50px">')
                        }

                        if (currentObject.sender_id != "") {
                            if (receiver_id == currentObject.sender_id) {
                                if(currentObject.sender){
                                  html += "<li class='repaly'>" + "<p>" + currentObject.sender + "</p> <img src='"+getImageUrl(currentObject.receiver_image)+"' width='50px' height='50px' style='border-radius:50px'>" + "<span class='time'>" + formattedTime + "</span>" + "</li>";
                                }else{
                                     html += "<li class='attachment'>" + "<p><img src='https://tradex.market/admin/uploads/chat_images/"+currentObject.attachment+"' width='50px' height='50px' ></p> <img src='"+getImageUrl(currentObject.receiver_image)+"' width='50px' height='50px' style='border-radius:50px'>" + "<span class='time'>" + formattedTime + "</span>" + "</li>";
                                }
                            } else {
                                html += "<li class='sender'>" + "<p>" + currentObject.receiver + "</p> <img src='"+getImageUrl(currentObject.sender_image)+"' width='50px' height='50px' style='border-radius:50px;float:left'>" + "<span class='time'>" + formattedTime + "</span>" + "</li>";
                            }
                        } else {
                            $('#reply_message').text('');
                        }
                    }
                    $('#demo').html(html);
                } else {
                    var image_ur = 'https://tradex.market/admin/uploads/images/tradexlogo.png';
                    $('#demo').html("<li>" + "<p style='background:#fff !important'>" + '<img  src="' + image_ur + '" alt="" width="276px" height="158px" style="margin-top:100px;margin-left: 25px" >' + "</p>" + "</li>");
                }
            },
            error: function (xhr, status, error) {
                alert('error');

            }
        });
    }
});

$(".chat-lists").click(function() {
 $(".chatbox").addClass('showbox');
});

$(".chat-icon").click(function() {
    $(".chatbox").removeClass('showbox');
    // $(".chatbox").removeClass('showbox');
});

});
</script>
<script>
    $(document).ready(function() {
        $('#editProductForm').submit(function(e) {
            e.preventDefault(); // Prevent form submission

            // Get form data
            var edit_product_id = $('#edit_product_id').val();
            var edit_description = $('#edit_description').val().trim(); // Trim whitespace
            var edit_price = $('#edit_price').val().trim(); // Trim whitespace
           


            // Check if either edit_description or edit_price is not empty
            if (edit_description !== '' || edit_price !== '') {
                // AJAX request
                $.ajax({
                    url: '<?php echo base_url("product/update_product"); ?>', // Change to your controller method
                    type: 'POST',
                    data: {
                        edit_product_id: edit_product_id,
                        edit_description: edit_description,
                        edit_price: edit_price,
                        
                    },
                    success: function(response) {
                        // Clear form fields
                        $('#edit_description').val('');
                        $('#edit_price').val('');
                       

                        alert(response);
                        // Optionally, close the modal or update the product details in the modal
                    },
                    error: function(xhr, status, error) {
                        alert('An error occurred while updating product details.');
                    }
                });
            } else {
                // Show an error message if both fields are empty
                alert('Please enter any input .');
            }
        });
    });
    
  
    
</script>

<?php $this->load->view('common/footer.php'); ?>