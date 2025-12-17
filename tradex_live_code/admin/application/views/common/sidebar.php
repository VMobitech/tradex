<div class="scroll-sidebar">
	<!-- Sidebar navigation-->
	<nav class="sidebar-nav">
		<ul id="sidebarnav">
			<li class="sidebar-item">
				<li class="sidebar-item">
					<a href="<?php echo SITE_URL;?>" class="sidebar-link">
						<i class="mdi mdi-home"></i>
						<span class="hide-menu"> Home</span>
					</a>
				</li>
				<li class="sidebar-item">
					<a class="sidebar-link has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
						<i class="fa fa-database"></i>
						<span class="hide-menu">Master Data</span>
					</a>
					<ul aria-expanded="false" class="collapse  first-level">
						<li class="sidebar-item">
							<a href="<?php echo SITE_URL;?>category" class="sidebar-link">
								<i class="fa fa-list-alt"></i>
								<span class="hide-menu">Categories</span>
							</a>
						</li>
						<li class="sidebar-item">
							<a href="<?php echo SITE_URL;?>sub_category" class="sidebar-link">
								<i class="fas fa-list-alt"></i>
								<span class="hide-menu">Sub Categories</span>
							</a>
						</li>
						<li class="sidebar-item">
							<a href="<?php echo SITE_URL;?>banners" class="sidebar-link">
								<i class="fa fa-flag"></i>
								<span class="hide-menu">Ad Section 1</span>
							</a>
						</li>
						<li class="sidebar-item">
							<a href="<?php echo SITE_URL;?>banners?app" class="sidebar-link">
								<i class="fa fa-mobile"></i>
								<span class="hide-menu">Ad Section 2</span>
							</a>
						</li>
						<li class="sidebar-item">
							<a href="<?php echo SITE_URL;?>advertisement" class="sidebar-link">
								<i class="fas fa-bullhorn"></i>
								<span class="hide-menu">Ad Section 3</span>
							</a>
						</li>
					</ul>
				</li>
				
				<!--<li class="sidebar-item">-->
				<!--	<a class="sidebar-link has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">-->
				<!--		<i class="fa fa-globe"></i>-->
				<!--		<span class="hide-menu">Locations</span>-->
				<!--	</a>-->
				<!--	<ul aria-expanded="false" class="collapse  first-level">-->
				<!--		<li class="sidebar-item">-->
				<!--			<a href="<?php echo SITE_URL;?>state" class="sidebar-link">-->
				<!--				<i class="fa fa-globe"></i>-->
				<!--				<span class="hide-menu">State</span>-->
				<!--			</a>-->
				<!--		</li>-->
				<!--		<li class="sidebar-item">-->
				<!--			<a href="<?php echo SITE_URL;?>city" class="sidebar-link">-->
				<!--				<i class="fa fa-globe"></i>-->
				<!--				<span class="hide-menu">City</span>-->
				<!--			</a>-->
				<!--		</li>-->
				<!--		<li class="sidebar-item">-->
				<!--			<a href="<?php echo SITE_URL;?>area" class="sidebar-link">-->
				<!--				<i class="fa fa-globe"></i>-->
				<!--				<span class="hide-menu">Area</span>-->
				<!--			</a>-->
				<!--		</li>-->
				<!--	</ul>-->
				<!--</li>-->
				
				<li class="sidebar-item">
					<a href="<?php echo SITE_URL;?>users" class="sidebar-link">
						<i class="fa fa-users"></i>
						<span class="hide-menu">Active Users</span>
					</a>
				</li>
				
				<li class="sidebar-item">
					<a href="<?php echo SITE_URL;?>inactive_users_list" class="sidebar-link">
						<i class="fa fa-users"></i>
						<span class="hide-menu">Inactive Users</span>
					</a>
				</li>
				
				<li class="sidebar-item">
					<a href="<?php echo SITE_URL;?>uninstall-users" class="sidebar-link">
						<i class="fa fa-users"></i>
						<span class="hide-menu">Uninstall Users</span>
					</a>
				</li>
				
				<li class="sidebar-item">
					<a href="<?php echo SITE_URL;?>subscribed_users" class="sidebar-link">
						<i class="fa fa-bell" style="font-size:20px"></i>
						<span class="hide-menu"> Subscribed Users </span>
					</a>
				</li>
				
				<li class="sidebar-item">
					<a href="<?php echo SITE_URL;?>product" class="sidebar-link">
						<i class="fab fa-product-hunt"></i>
						<span class="hide-menu">Products</span>
					</a>
				</li>
				
				
				<li class="sidebar-item">
					<a href="<?php echo SITE_URL;?>subscription" class="sidebar-link">
                         <i class="fa fa-cog" ></i>
						<span class="hide-menu"> Subscription settings </span>
					</a>
				</li>
				
				
				
				<li class="sidebar-item">
					<a href="<?php echo SITE_URL;?>donations" class="sidebar-link">
					    <i class='fas fa-hand-holding-usd' ></i>
						<!--<i class="fa fa-book"></i>-->
						<span class="hide-menu"> Donations </span>
					</a>
				</li>
				
				<li class="sidebar-item">
					<a class="sidebar-link has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false">
						<i class="fa fa-database"></i>
						<span class="hide-menu">Custom Fields</span>
					</a>
					<ul aria-expanded="false" class="collapse  first-level">
						<li class="sidebar-item">
							<a href="<?php echo SITE_URL;?>custom_fields" class="sidebar-link">
								<i class="fa fa-plus-square"></i>
								<span class="hide-menu">Add Custom Fields</span>
							</a>
						</li>
						<li class="sidebar-item">
							<a href="<?php echo SITE_URL;?>view_custom_fields" class="sidebar-link">
								<i class="fa fa-plus-square"></i>
								<span class="hide-menu">Custom Fields</span>
							</a>
						</li>
					</ul>
				</li>
				
				<li class="sidebar-item">
					<a href="<?php echo SITE_URL;?>reported_product" class="sidebar-link">
						<i class="fa fa-book"></i>
						<span class="hide-menu"> Reported Products </span>
					</a>
				</li>
				
				<!--<li class="sidebar-item">-->
				<!--	<a href="<?php echo SITE_URL;?>add_nontification_image" class="sidebar-link">-->
				<!--	   <i class="fa fa-bell" style="font-size:20px"></i>-->
						<!--<i class="fa fa-book"></i>-->
				<!--		<span class="hide-menu"> Add Notification Images </span>-->
				<!--	</a>-->
				<!--</li>-->
				
				<li class="sidebar-item">
					<a href="<?php echo SITE_URL;?>send_notifications" class="sidebar-link">
					   <i class="fa fa-bell" style="font-size:20px"></i>
						<!--<i class="fa fa-book"></i>-->
						<span class="hide-menu"> Send Push Notifications </span>
					</a>
				</li>
				
				<!--<li class="sidebar-item">-->
				<!--	<a href="<?php echo SITE_URL;?>special_notifications" class="sidebar-link">-->
				<!--	   <i class="fa fa-bell" style="font-size:20px"></i>-->
						<!--<i class="fa fa-book"></i>-->
				<!--		<span class="hide-menu"> Special Notifications </span>-->
				<!--	</a>-->
				<!--</li>-->
				
				
			<!--	<li class="sidebar-item">
					<a href="<?php echo SITE_URL;?>enquiries" class="sidebar-link">
						<i class="fa fa-quora" aria-hidden="true"></i>
						<span class="hide-menu">Website Enquiries</span>
					</a>
				</li>-->
			<div class="devider"></div>
			
			<li class="sidebar-item">
			   <a class="sidebar-link waves-effect waves-dark sidebar-link logout" href="<?php echo SITE_URL;?>login" aria-expanded="false"> 
					<i class="mdi mdi-adjust text-info"></i>
					<span class="hide-menu">Log Out</span>
				</a>
			</li>
			
		</ul>
	</nav>
	<!-- End Sidebar navigation -->
</div>