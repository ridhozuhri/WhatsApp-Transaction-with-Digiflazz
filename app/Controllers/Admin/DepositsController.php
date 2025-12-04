<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ApiDepositModel;
use App\Models\ApiUserModel;
use App\Models\ApiWalletLogModel;
use App\Models\ApiWalletModel;
use Config\Database;

class DepositsController extends BaseController
{
    public function index()
    {
        $deposits = new ApiDepositModel();
        $users    = new ApiUserModel();

        $rows = $deposits
            ->orderBy('status', 'ASC')
            ->orderBy('id', 'DESC')
            ->findAll(50);

        $userMap = [];
        if ($rows) {
            $ids   = array_column($rows, 'api_user_id');
            $items = $users->whereIn('id', $ids)->findAll();
            foreach ($items as $u) {
                $userMap[$u['id']] = $u;
            }
        }

        return view('admin/deposits/index', [
            'items'   => $rows,
            'userMap' => $userMap,
        ]);
    }

    public function approve(int $id)
    {
        $deposits = new ApiDepositModel();
        $wallets  = new ApiWalletModel();
        $walletLogs = new ApiWalletLogModel();

        $deposit = $deposits->find($id);
        if (! $deposit || $deposit['status'] !== 'pending') {
            return redirect()->back();
        }

        $db = Database::connect();
        $db->transStart();

        $wallet = $wallets
            ->where('api_user_id', $deposit['api_user_id'])
            ->first();

        $now   = date('Y-m-d H:i:s');
        $amount = (float) $deposit['amount'];

        if (! $wallet) {
            $walletId = $wallets->insert([
                'api_user_id'      => $deposit['api_user_id'],
                'current_balance'  => $amount,
                'currency'         => 'IDR',
                'updated_at'       => $now,
            ], true);
            $balanceBefore = 0;
            $balanceAfter  = $amount;
        } else {
            $balanceBefore = (float) $wallet['current_balance'];
            $balanceAfter  = $balanceBefore + $amount;
            $wallets->update($wallet['id'], [
                'current_balance' => $balanceAfter,
                'updated_at'      => $now,
            ]);
            $walletId = $wallet['id'];
        }

        $walletLogs->insert([
            'api_user_id'    => $deposit['api_user_id'],
            'direction'      => 'credit',
            'amount'         => $amount,
            'balance_before' => $balanceBefore,
            'balance_after'  => $balanceAfter,
            'reference_type' => 'deposit',
            'reference_id'   => (string) $id,
            'meta'           => [
                'deposit_code' => $deposit['deposit_code'],
            ],
        ]);

        $deposits->update($id, [
            'status'       => 'paid',
            'confirmed_at' => $now,
            'meta'         => array_merge($deposit['meta'] ?? [], [
                'confirmed_by' => 'admin-console',
                'wallet_id'    => $walletId,
            ]),
        ]);

        $db->transComplete();

        return redirect()->back();
    }

    public function reject(int $id)
    {
        $deposits = new ApiDepositModel();

        $deposit = $deposits->find($id);
        if (! $deposit || $deposit['status'] !== 'pending') {
            return redirect()->back();
        }

        $deposits->update($id, [
            'status' => 'cancelled',
        ]);

        return redirect()->back();
    }
}
