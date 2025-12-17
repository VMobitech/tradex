<?php
defined('BASEPATH') OR exit('No direct script access allowed');


$route['default_controller'] = 'Home';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

//Admin Login
$route['login'] = 'Login/index';
$route['logout'] = 'Login/logout';
$route['change_password'] = 'Login/change_password';

// category
$route['category'] = 'Category/category_list';
$route['add_category'] = 'Category/add_category';
$route['update_category'] = 'Category/update_category';
$route['delete_category/(:any)'] = 'Category/delete_category/$1';

//Sub Category
$route['sub_category'] = 'Sub_category/sub_category_list';
$route['add_sub_category'] = 'Sub_category/add_sub_category';
$route['update_sub_category'] = 'Sub_category/update_sub_category';
$route['delete_sub_category/(:any)'] = 'Sub_category/delete_sub_category/$1';
$route['get_subcategorys_by_categoryid'] = 'Sub_category/get_subcategorys_by_categoryid';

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

//Advertisement 
$route['advertisement'] = 'Advertisement/advertisement_list';
$route['add_advertisement'] = 'Advertisement/add_advertisement';
$route['update_advertisement'] = 'Advertisement/update_advertisement';
$route['delete_advertisement/(:any)'] = 'Advertisement/delete_advertisement';

//Users
$route['users'] = 'Users/users_list';
$route['block_user/(:any)'] = 'Users/block_user/$1';
$route['unblock_user/(:any)'] = 'Users/unblock_user/$1';

//Product
$route['product'] = 'Product/product_list';
$route['view_product/(:any)'] = 'Product/view_product/$1';
$route['active_product/(:any)'] = 'Product/active_product';
$route['inactive_product/(:any)'] = 'Product/inactive_product';

//Custom Fields
$route['custom_fields'] = 'Custom_fields/add_custom_fields';
$route['insert_custom_fields'] = 'Custom_fields/insert_custom_fields';
$route['insert_custom_fields_option'] = 'Custom_fields/insert_custom_fields_option';
$route['custom-field-options/(:any)'] = 'Custom_fields/custom_field_options/$1';
$route['view_custom_fields'] = 'Custom_fields/view_custom_fields';
$route['delete_custom_field/(:any)'] = 'Custom_fields/delete_custom_field/$1';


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

$route['app_logout'] = 'api/User/logout';



