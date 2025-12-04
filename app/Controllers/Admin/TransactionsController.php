<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ApiUserModel;
use App\Models\ProductModel;
use App\Models\TransactionLogModel;
use App\Models\TransactionModel;

class TransactionsController extends BaseController
{
    public function index()
    {
        $transactions = new TransactionModel();
        $users        = new ApiUserModel();
        $products     = new ProductModel();

        $rows = $transactions
            ->orderBy('id', 'DESC')
            ->findAll(50);

        $userMap    = [];
        $productMap = [];

        if ($rows) {
            $userIds    = array_column($rows, 'api_user_id');
            $productIds = array_column($rows, 'product_id');

            $userItems = $users->whereIn('id', $userIds)->findAll();
            foreach ($userItems as $u) {
                $userMap[$u['id']] = $u;
            }

            $productItems = $products->whereIn('id', $productIds)->findAll();
            foreach ($productItems as $p) {
                $productMap[$p['id']] = $p;
            }
        }

        return view('admin/transactions/index', [
            'items'      => $rows,
            'userMap'    => $userMap,
            'productMap' => $productMap,
        ]);
    }

    public function show(int $id)
    {
        $transactions = new TransactionModel();
        $logs         = new TransactionLogModel();
        $users        = new ApiUserModel();
        $products     = new ProductModel();

        $trx = $transactions->find($id);
        if (! $trx) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $user    = $users->find($trx['api_user_id']);
        $product = $products->find($trx['product_id']);
        $timeline = $logs
            ->where('transaction_id', $id)
            ->orderBy('id', 'ASC')
            ->findAll();

        return view('admin/transactions/show', [
            'trx'      => $trx,
            'user'     => $user,
            'product'  => $product,
            'timeline' => $timeline,
        ]);
    }
}
