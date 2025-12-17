<?php
defined('BASEPATH') OR exit('No direct script access allowed');

error_reporting(0);

$route['default_controller'] = 'Home';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

//Admin Login
$route['login'] = 'Login/index';
$route['logout'] = 'Login/logout';
$route['change_password'] = 'Login/change_password';
$route['forgot_password'] = 'Login/forgot_password';


// category
$route['category'] = 'Category/category_list';
$route['add_category'] = 'Category/add_category';
$route['update_category'] = 'Category/update_category';
$route['delete_category/(:any)'] = 'Category/delete_category/$1';
$route['active_category/(:any)'] = 'Category/active_category';
$route['inactive_category/(:any)'] = 'Category/inactive_category';

//Sub Category
$route['sub_category'] = 'Sub_category/sub_category_list';
$route['add_sub_category'] = 'Sub_category/add_sub_category';
$route['update_sub_category'] = 'Sub_category/update_sub_category';
$route['delete_sub_category/(:any)'] = 'Sub_category/delete_sub_category/$1';
$route['get_subcategorys_by_categoryid'] = 'Sub_category/get_subcategorys_by_categoryid';
$route['active_sub_category/(:any)'] = 'Sub_category/active_sub_category';
$route['inactive_sub_category/(:any)'] = 'Sub_category/inactive_sub_category';

//State
$route['state'] = 'State/states_list';
$route['add_state'] = 'State/add_state';
$route['update_state'] = 'State/update_state';
$route['delete_state/(:any)'] = 'State/delete_state/$1';

//City
$route['city'] = 'City/cities_list';
$route['add_city'] = 'City/add_city';
$route['update_city'] = 'City/update_city';
$route['delete_city/(:any)'] = 'City/delete_city/$1';

//Area
$route['area'] = 'Area/area_list';
$route['add_area'] = 'Area/add_area';
$route['update_area'] = 'Area/update_area';
$route['delete_area/(:any)'] = 'Area/delete_area/$1';

//Banners
$route['banners'] = 'Banners/banners_list';
$route['add_banner'] = 'Banners/add_banner';
$route['update_banner'] = 'Banners/update_banner';
$route['delete_banner/(:any)'] = 'Banners/delete_banner/$1';
$route['inactive_banner/(:any)'] = 'Banners/inactive_banner';
$route['active_banner/(:any)'] = 'Banners/active_banner';

//Advertisement 
$route['advertisement'] = 'Advertisement/advertisement_list';
$route['add_advertisement'] = 'Advertisement/add_advertisement';
$route['update_advertisement'] = 'Advertisement/update_advertisement';
$route['delete_advertisement/(:any)'] = 'Advertisement/delete_advertisement';
$route['active_advertisement/(:any)'] = 'Advertisement/active_advertisement';
$route['inactive_advertisement/(:any)'] = 'Advertisement/inactive_advertisement';

//Users
$route['users'] = 'Users/active_users_list';
$route['inactive_users_list'] = 'Users/inactive_users_list';
$route['blocked_users'] = 'Users/blocked_users';
$route['userDetailsById'] = 'Users/userId_details';
$route['transactionId'] = 'Users/user_transactionId';
$route['block_user/(:any)'] = 'Users/block_user/$1';
$route['unblock_user/(:any)'] = 'Users/unblock_user/$1';
$route['export_userDetails'] = 'Users/export_userlist';
$route['print_userDetails'] = 'Users/print_userDetails';
$route['delete_user/(:any)'] = 'Users/delete_users/$1';
$route['uninstall-users'] = 'Users/uninstall_users';
//$route['send_notify'] = 'Users/send_user_nontifications';

$route['export_De_active_userDetails'] = 'Users/export_De_active_userlist';
$route['print_De_active_userDetails'] = 'Users/print_De_active_userDetails';

//Product
$route['product'] = 'Product/product_list';
$route['userProductById'] = 'Product/productDetailsById';
$route['view_product/(:any)'] = 'Product/view_product/$1';
$route['active_product/(:any)'] = 'Product/active_product';
$route['inactive_product/(:any)'] = 'Product/inactive_product';
$route['update_certified/(:any)'] = 'Product/update_certified';
$route['update_un_certify/(:any)'] = 'Product/update_un_certify';
$route['delete_product/(:any)'] = 'Product/delete_product/$1';
$route['get_chat_conversation'] = 'Product/get_chat_conversation';
$route['get_chat_responses'] = 'Product/get_chat_responses';
$route['get_unread_count'] = 'Product/get_unread_count';

//Custom Fields
$route['custom_fields'] = 'Custom_fields/add_custom_fields';
$route['insert_custom_fields'] = 'Custom_fields/insert_custom_fields';
$route['insert_custom_fields_option'] = 'Custom_fields/insert_custom_fields_option';
$route['custom-field-options/(:any)'] = 'Custom_fields/custom_field_options/$1';
$route['view_custom_fields'] = 'Custom_fields/view_custom_fields';
$route['delete_custom_field/(:any)'] = 'Custom_fields/delete_custom_field/$1';
$route['edit-custom-filed/(:any)'] = 'Custom_fields/edit_custom_filed/$1';
$route['update-custom-fields-option'] = 'Custom_fields/update_custom_fields_option';
$route['get_dependencyoptions_by_dependency_id'] = 'Custom_fields/get_dependencyoptions_by_dependency_id';
$route['get_brands_by_cat_sub_catIds'] = 'Custom_fields/get_brands_by_cat_sub_catIds';

//website contactUs enquirys
$route['enquiries'] = 'Users/enquiries';
$route['delete_enquiry/(:any)'] = 'Users/delete_enquiry/$1';


// 
$route['subscribed_users'] = 'SubscribedUsers/get_subscribed_users_details';

// Donations
$route['donations'] = 'Donations/get_donations_details';
$route['delete_donations/(:any)'] = 'Donations/delete_donation/$1';

$route['add_nontification_image'] = 'Users/add_nontification_image';
$route['save_image'] = 'Users/save_images';
$route['get_images'] = 'Users/get_notification_images';
$route['send_notifications'] = 'Users/send_user_nontifications';
$route['send_notifications_to_users'] = 'Users/push_nontifications_to_users';
$route['delete_images'] = 'Users/delete_images';
$route['special_notifications'] = 'Users/special_user_notifications';  //newly added
$route['send_special_notifications_to_users'] = 'Users/push_special_notifications_to_users';


//API
$route['api'] = 'Homectrl/api';

$route['send_otp'] = 'api/User/send_otp';
$route['verify_otp'] = 'api/User/verify_otp';
$route['user_register'] = 'api/User/register';
$route['social_login'] = 'api/User/social_login';
$route['user_profile'] = 'api/User/profile';
$route['user_edit_profile'] = 'api/User/edit_profile';
$route['category_list'] = 'api/User/category_list';
$route['sub_category_list'] = 'api/User/sub_category_list';
$route['home_screen_content'] = 'api/User/home_screen_content';
$route['latest_deals'] = 'api/User/latest_deals';
$route['recommended_deals'] = 'api/User/recommended_deals';
$route['search_suggestions'] = 'api/User/search_suggestions';
$route['pro_name_search_suggestions'] = 'api/User/pro_name_search_suggestions';

$route['states_list'] = 'api/User/states_list';
$route['cities_list'] = 'api/User/cities_list';
$route['area_list'] = 'api/User/area_list';

$route['filters'] = 'api/User/filters';
$route['custom_fields_list'] = 'api/User/custom_fields_list';
$route['dependency_data'] = 'api/User/dependency_data';
$route['brands'] = 'api/User/brands';
$route['models_by_brand_id'] = 'api/User/models_by_brand_id';
$route['create_post'] = 'api/User/create_post';
$route['ad_banners'] = 'api/User/ad_banners';

$route['my_posts'] = 'api/User/my_posts';
$route['search_product'] = 'api/User/search_product';
$route['product_list'] = 'api/User/product_list';
$route['product_list_by_location'] = 'api/User/product_list_by_location';
$route['product_details'] = 'api/User/product_details';
$route['update_wishlist'] = 'api/User/update_wishlist';
$route['wishlist'] = 'api/User/wishlist';
$route['wishlist_remove_all'] = 'api/User/wishlist_remove_all';
$route['edit_post'] = 'api/User/edit_post';
$route['delete_post'] = 'api/User/delete_post';
$route['chat_list'] = 'api/User/chat_list';
$route['chat_count'] = 'api/User/get_chat_count';
$route['read_chat_count'] = 'api/User/read_chat_count';
$route['view_user_profile'] = 'api/User/view_user_profile';

$route['chat_responses'] = 'api/User/chat_responses';
$route['read_chat'] = 'api/User/read_chat';
$route['send_message'] = 'api/User/send_message';
$route['delete_chat'] = 'api/User/delete_chat';
$route['notifications'] = 'api/User/notifications';
$route['seller_profile'] = 'api/User/seller_profile';
$route['seller_posts'] = 'api/User/seller_posts';
$route['report_ad'] = 'api/User/report_ad';
$route['related_products'] = 'api/User/related_products';
$route['seller_profile'] = 'api/User/seller_profile';
$route['seller_products'] = 'api/User/seller_products';
$route['report_ad_keywords'] = 'api/User/report_ad_keywords';
$route['report_ad'] = 'api/User/report_ad';
$route['content'] = 'api/User/content';
$route['support'] = 'api/User/support';
$route['mark_as_sold'] = 'api/User/mark_as_sold';
$route['locations'] = 'api/User/locations';

$route['unfavourite'] = 'api/User/unfavourite';
$route['app_logout'] = 'api/User/logout';
$route['app_version_details'] = 'api/User/app_version_details';
$route['update_fcm'] = 'api/User/update_fcm';

$route['privacy_policy'] = 'Users/privacy_policy';
$route['subscription_list'] = 'api/User/subscription_list';
$route['user_txn_status'] = 'api/User/payment_txn_status';
$route['user_subscription_list'] = 'api/User/user_subscription_list';
$route['user_notifications'] = 'api/User/users_notifications';

//Donations
$route['get_donationsById'] = 'Donations/get_donationsById';

//
$route['skip_homescreencontent'] = 'api/User/skip_homescreencontent';

$route['notify'] = 'api/User/notify';
$route['price_range_filter'] = 'api/User/price_range_filter';
$route['unread_chat_responses'] = 'api/User/unread_chat_responses';


$route['reported_product'] = 'Users/reported_product';
$route['reported_detailsById'] = 'Users/get_report_details_byId';
$route['agree_report/(:any)'] = 'Users/agree_report/$1';
$route['disagree_report/(:any)'] = 'Users/disagree_report/$1';
$route['sold_product'] = 'Product/sold_product_list';
$route['unsold_product'] = 'Product/unsold_product_list';

//Subscriptions
$route['subscription'] = 'SubscriptionController/get_subscription_details';
$route['get_plan_by_id'] = 'SubscriptionController/get_plan_by_id';
$route['update_plan'] = 'SubscriptionController/update_plan';
$route['deactive_subscription/(:any)'] = 'SubscriptionController/deactive_subscription/$1';
$route['activate_subscription/(:any)'] = 'SubscriptionController/activate_subscription/$1';

// donation api
$route['send_donate_request'] = 'api/User/send_donate_request';
$route['read_notification'] = 'api/User/read_notification';
$route['clear_notifications'] = 'api/User/remove_user_notifications';

//delete User Account
$route['delete_account'] = 'api/User/delete_user_account';

