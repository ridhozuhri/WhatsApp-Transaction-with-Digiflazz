<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ApiDepositModel;
use App\Models\ApiUserModel;
use App\Models\TransactionModel;
use App\Models\WaMessageModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $transactions  = new TransactionModel();
        $apiUsers      = new ApiUserModel();
        $deposits      = new ApiDepositModel();
        $waMessages    = class_exists(WaMessageModel::class) ? new WaMessageModel() : null;

        $data = [
            'metrics' => [
                'active_api_users' => $apiUsers->where('status', 'active')->countAllResults(),
                'today_transactions' => $transactions
                    ->where('DATE(created_at)', date('Y-m-d'))
                    ->countAllResults(),
                'pending_deposits' => $deposits->where('status', 'pending')->countAllResults(),
                'wa_outgoing_today' => $waMessages
                    ? $waMessages
                        ->where('direction', 'out')
                        ->where('DATE(created_at)', date('Y-m-d'))
                        ->countAllResults()
                    : 0,
            ],
        ];

        return view('admin/dashboard', $data);
    }
}

