<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;

class DocsController extends BaseController
{
    public function index()
    {
        $spec = [
            'title'       => 'WhatsApp Digital Transaction Center · Open API',
            'version'     => 'v1',
            'baseUrl'     => base_url('api/v1'),
            'endpoints'   => [
                [
                    'group'   => 'Auth & Keys',
                    'items'   => [
                        [
                            'method' => 'POST',
                            'path'   => '/auth/register',
                            'summary'=> 'Register new API user',
                        ],
                        [
                            'method' => 'POST',
                            'path'   => '/auth/login',
                            'summary'=> 'Login with API key & secret to obtain JWT',
                        ],
                        [
                            'method' => 'POST',
                            'path'   => '/auth/refresh',
                            'summary'=> 'Refresh access token using refresh token',
                        ],
                    ],
                ],
                [
                    'group' => 'Products',
                    'items' => [
                        ['method' => 'GET',  'path' => '/products',             'summary' => 'List products'],
                        ['method' => 'GET',  'path' => '/products/categories',  'summary' => 'List product categories'],
                        ['method' => 'GET',  'path' => '/products/search',      'summary' => 'Search products'],
                        ['method' => 'GET',  'path' => '/products/prices',      'summary' => 'Get prices with markup'],
                        ['method' => 'GET',  'path' => '/products/{sku}',       'summary' => 'Product detail by SKU'],
                    ],
                ],
                [
                    'group' => 'Transactions',
                    'items' => [
                        ['method' => 'POST', 'path' => '/transactions/purchase',        'summary' => 'Create new transaction'],
                        ['method' => 'GET',  'path' => '/transactions',                 'summary' => 'List transactions'],
                        ['method' => 'GET',  'path' => '/transactions/{id}',            'summary' => 'Transaction detail'],
                        ['method' => 'POST', 'path' => '/transactions/{id}/cancel',     'summary' => 'Cancel transaction'],
                        ['method' => 'POST', 'path' => '/transactions/{id}/retry',      'summary' => 'Retry failed transaction'],
                        ['method' => 'GET',  'path' => '/transactions/status/{ref_id}', 'summary' => 'Status by reference'],
                    ],
                ],
                [
                    'group' => 'Balance & Deposits',
                    'items' => [
                        ['method' => 'GET',  'path' => '/balance',           'summary' => 'Get current balance'],
                        ['method' => 'GET',  'path' => '/balance/history',   'summary' => 'List balance history'],
                        ['method' => 'POST', 'path' => '/deposit/request',   'summary' => 'Create deposit request'],
                        ['method' => 'GET',  'path' => '/deposit/{code}',    'summary' => 'Deposit detail'],
                        ['method' => 'GET',  'path' => '/deposit/history',   'summary' => 'Deposit history'],
                    ],
                ],
                [
                    'group' => 'System',
                    'items' => [
                        ['method' => 'GET', 'path' => '/status/health', 'summary' => 'Health check'],
                    ],
                ],
            ],
        ];

        return view('api/docs', ['spec' => $spec]);
    }
}

