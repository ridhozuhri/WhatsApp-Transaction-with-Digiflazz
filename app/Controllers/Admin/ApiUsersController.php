<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ApiKeyModel;
use App\Models\ApiUserModel;
use App\Models\ApiWalletModel;

class ApiUsersController extends BaseController
{
    public function index()
    {
        $apiUsers = new ApiUserModel();
        $wallets  = new ApiWalletModel();

        $rows = $apiUsers
            ->orderBy('created_at', 'DESC')
            ->findAll(50);

        $walletMap = [];
        if ($rows) {
            $ids = array_column($rows, 'id');
            $balances = $wallets
                ->whereIn('api_user_id', $ids)
                ->findAll();
            foreach ($balances as $b) {
                $walletMap[$b['api_user_id']] = $b;
            }
        }

        return view('admin/api_users/index', [
            'users'     => $rows,
            'walletMap' => $walletMap,
        ]);
    }

    public function show(int $id)
    {
        $apiUsers = new ApiUserModel();
        $apiKeys  = new ApiKeyModel();
        $wallets  = new ApiWalletModel();

        $user = $apiUsers->find($id);
        if (! $user) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $keys   = $apiKeys->where('api_user_id', $id)->findAll();
        $wallet = $wallets->where('api_user_id', $id)->first();

        return view('admin/api_users/show', [
            'user'   => $user,
            'keys'   => $keys,
            'wallet' => $wallet,
        ]);
    }

    public function toggleStatus(int $id)
    {
        $apiUsers = new ApiUserModel();
        $user     = $apiUsers->find($id);

        if (! $user) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $newStatus = $user['status'] === 'active' ? 'suspended' : 'active';

        $apiUsers->update($id, ['status' => $newStatus]);

        return redirect()->to(site_url('admin/api-users/' . $id));
    }

    public function generateKey(int $id)
    {
        $apiUsers = new ApiUserModel();
        $user     = $apiUsers->find($id);

        if (! $user) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $apiKeys = new ApiKeyModel();

        $apiKey = bin2hex(random_bytes(32));
        $secret = bin2hex(random_bytes(32));

        $apiKeys->insert([
            'api_user_id'    => $id,
            'key'            => $apiKey,
            'secret'         => $secret,
            'type'           => 'transaction',
            'label'          => 'Generated via admin console',
            'rate_limit_tier'=> $user['tier'] ?? 'free',
            'status'         => 'active',
        ]);

        return redirect()->to(site_url('admin/api-users/' . $id))
            ->with('generated_key', $apiKey)
            ->with('generated_secret', $secret);
    }
}
