<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// Admin dashboard
$routes->get('admin', 'Admin\DashboardController::index');
$routes->get('admin/login', 'Admin\AuthController::login');
$routes->post('admin/login', 'Admin\AuthController::doLogin');
$routes->get('admin/logout', 'Admin\AuthController::logout');
$routes->group('admin', ['namespace' => 'App\Controllers\Admin'], static function (RouteCollection $routes) {
    $routes->get('api-users', 'ApiUsersController::index');
    $routes->get('api-users/(:num)', 'ApiUsersController::show/$1');
    $routes->post('api-users/(:num)/toggle-status', 'ApiUsersController::toggleStatus/$1');
    $routes->post('api-users/(:num)/generate-key', 'ApiUsersController::generateKey/$1');

    $routes->get('deposits', 'DepositsController::index');
    $routes->post('deposits/(:num)/approve', 'DepositsController::approve/$1');
    $routes->post('deposits/(:num)/reject', 'DepositsController::reject/$1');

    $routes->get('transactions', 'TransactionsController::index');
    $routes->get('transactions/(:num)', 'TransactionsController::show/$1');

    $routes->get('products', 'ProductsController::index');
    $routes->get('products/(:num)/edit', 'ProductsController::edit/$1');
    $routes->post('products/(:num)/update', 'ProductsController::update/$1');

    $routes->get('whatsapp', 'WhatsappController::index');
    $routes->get('whatsapp/create', 'WhatsappController::create');
    $routes->post('whatsapp/store', 'WhatsappController::store');
    $routes->get('whatsapp/(:num)', 'WhatsappController::show/$1');
    $routes->post('whatsapp/(:num)/pair', 'WhatsappController::pair/$1');
    $routes->post('whatsapp/(:num)/disconnect', 'WhatsappController::disconnect/$1');

    $routes->get('webhooks', 'WebhooksController::index');
    $routes->get('webhooks/(:num)', 'WebhooksController::show/$1');
});

// API docs portal
$routes->get('api/docs', 'Api\DocsController::index');

// API v1 - Authentication & Key Management
$routes->group('api/v1', ['namespace' => 'App\Controllers\Api\V1'], static function (RouteCollection $routes) {
    $routes->post('auth/register', 'AuthController::register');
    $routes->post('auth/login', 'AuthController::login');
    $routes->post('auth/refresh', 'AuthController::refresh');
    $routes->get('auth/profile', 'AuthController::profile');

    // Status & health
    $routes->get('status/health', 'StatusController::health');

    // Products
    $routes->get('products', 'ProductController::index');
    $routes->get('products/categories', 'ProductController::categories');
    $routes->get('products/search', 'ProductController::search');
    $routes->get('products/prices', 'ProductController::prices');
    $routes->get('products/(:segment)', 'ProductController::show/$1');

    // Transactions
    $routes->post('transactions/purchase', 'TransactionController::purchase');
    $routes->get('transactions', 'TransactionController::list');
    $routes->get('transactions/(:num)', 'TransactionController::show/$1');
    $routes->post('transactions/(:num)/cancel', 'TransactionController::cancel/$1');
    $routes->post('transactions/(:num)/retry', 'TransactionController::retry/$1');
    $routes->get('transactions/status/(:segment)', 'TransactionController::statusByRef/$1');

    // Balance & Deposits
    $routes->get('balance', 'BalanceController::balance');
    $routes->get('balance/history', 'BalanceController::history');
    $routes->post('deposit/request', 'BalanceController::requestDeposit');
    $routes->get('deposit/(:segment)', 'BalanceController::depositShow/$1');
    $routes->get('deposit/history', 'BalanceController::depositHistory');

    // WhatsApp integration (stubbed transport)
    $routes->post('whatsapp/send', 'WhatsappController::send');
    $routes->get('whatsapp/templates', 'WhatsappController::templates');
    $routes->post('whatsapp/broadcast/preview', 'WhatsappController::broadcastPreview');
});
