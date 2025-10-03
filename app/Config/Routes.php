<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// $routes->get('/', 'HomeController::index');
$routes->get('/', 'admin\AdminMainController::loginPage');


// Default 404 override
$routes->set404Override('HomeController::page404');

// USERS
$routes->get('users/auth/delete_account', 'HomeController::deleteMyAccountRequest');
$routes->post('users/auth/ajax/delete_account', 'HomeController::deleteAccountRequestByAjax');

// ADMIN
// $routes->get('admin', 'Admin\AdminMainController::index');
// $routes->get('admin/home', 'Admin\AdminMainController::homePage');
// $routes->get('admin/login', 'Admin\AdminMainController::loginPage');
// $routes->get('admin/logout', 'Admin\AdminMainController::adminLogout');

$routes->get('admin', 'admin\AdminMainController::index');
$routes->get('admin/home', 'admin\AdminMainController::homePage');
$routes->get('admin/login', 'admin\AdminMainController::loginPage');
$routes->post('admin/login', 'admin\AdminMainController::adminLogin');
$routes->get('admin/logout', 'admin\AdminMainController::adminLogout');
$routes->get('admin/blank', 'admin\AdminMainController::blankPage');

// CUSTOMERS
$routes->get('admin/customers', 'admin\Customers::customers_list');
$routes->post('admin/customers/add_new_customer', 'admin\Customers::addNewCustomer');
$routes->post('admin/getCustomer', 'admin\Customers::getCustomer');
$routes->post('admin/Customers/deleteCustomer', 'admin\Customers::deleteCustomer');
$routes->post('admin/Customers/enableCustomer', 'admin\Customers::enableCustomer');

$routes->get('admin/update_profile', 'admin\Settings::profileSettings');
$routes->get('admin/change_password', 'admin\Settings::adminChangePassword');
$routes->post('admin/settings/update_data/', 'admin\Settings::updateData');
$routes->post('admin/settings/update_admin_password/', 'admin\Settings::update_admin_password');


// CLAIMS
$routes->get('admin/claims/details/(:any)', 'admin\Claims::customerClaimDetails/$1');
$routes->post('admin/claims/claimStatusUpdate/', 'admin\Claims::claimStatusUpdate');
$routes->get('admin/claims', 'admin\Claims::claims_list');
$routes->get('admin/claims/(:any)', 'admin\Claims::customerClaims/$1');
$routes->post('admin/claims/deleteClaim', 'admin\Claims::deleteClaim');

$routes->post('admin/claims/get_chat_history_data', 'admin\Claims::getChatHistoryData');
$routes->post('admin/claims/check_new_message', 'admin\Claims::checkNewMessage');
$routes->post('admin/claims/send_message_to_claim_client', 'admin\Claims::sendMessageToClaimClient');

$routes->get('storage/images/(:any)', 'ImageController::serveImage/$1');

// APIs
$routes->group('api/v1', function ($routes) {
    $routes->post('register', 'api\Users::register');
    $routes->post('verify_otp', 'api\Users::verifyOtp');
    $routes->post('resend_otp', 'api\Users::resendOtp');
    $routes->post('login', 'api\Users::user_login');
    $routes->post('refresh_token', 'api\Users::refresh_token');

    $routes->post('add_token', 'api\Users::add_user_device_token');

    $routes->post('forgot_password', 'api\Users::forgotPassword');
    $routes->post('verify_password_otp', 'api\Users::verifyPasswordOtp');
    $routes->post('reset_password', 'api\Users::resetPassword');
    $routes->post('password_resend_otp', 'api\Users::passwordResendOtp');

    $routes->post('webhook', 'WebhookController::topdesk');
    // Users
    // JWT protected routes (users)
    $routes->group('', ['filter' => 'jwt'], function ($routes) {

        $routes->post('update_profile', 'api\Users::update_my_profile');
        $routes->post('change_password', 'api\Users::update_my_password');
        $routes->post('delete_account', 'api\Users::delete_my_account');
         $routes->post('profile', 'api\Users::get_one_user');

        //Users
        $routes->post('users/add', 'api\Users::add_new_user');
        $routes->post('users/all', 'api\Users::get_all_users');
        $routes->post('users/profile', 'api\Users::get_one_user');
        $routes->post('users/update', 'api\Users::update_user_data');
        $routes->post('users/delete', 'api\Users::delete_user_data');
         $routes->post('users/toggle-mail', 'api\Users::toggle_mail');

        // Claims
        $routes->post('my_claims', 'api\Claims::get_my_claims');
        $routes->post('claim_details', 'api\Claims::claim_details');
        $routes->post('add_claim', 'api\Claims::add_new_claim');
        $routes->post('upload_photo', 'api\Claims::upload_claim_photo');
        $routes->post('add_claim_photo', 'api\Claims::add_photo_after_adding_claim');
        $routes->post('update_claim_status', 'api\Claims::update_incident_status');
        $routes->post('mark_as_read', 'api\Claims::mark_as_read');


        // Chat
        $routes->post('send_message', 'api\Claims::send_message_to_claim');
        $routes->post('get_messages', 'api\Claims::get_messages_for_claim');

        // testing topdesk APis
        $routes->post('update_incident_status', 'api\Claims::update_incident_status');
        $routes->post('all_incidents', 'api\Claims::all_incidents');
        $routes->post('testing_incidents_attachment', 'api\Claims::testingIncidentAttachements');

        $routes->post('logout', 'api\Users::user_logout');



    });

   
});
