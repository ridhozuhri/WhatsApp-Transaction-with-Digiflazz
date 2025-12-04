<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ApiUserModel;
use App\Models\WebhookEndpointModel;
use App\Models\WebhookLogModel;

class WebhooksController extends BaseController
{
    public function index()
    {
        $endpoints = new WebhookEndpointModel();
        $users     = new ApiUserModel();

        $rows = $endpoints
            ->orderBy('event', 'ASC')
            ->findAll(100);

        $userMap = [];
        if ($rows) {
            $userIds = array_column($rows, 'api_user_id');
            $userItems = $users->whereIn('id', $userIds)->findAll();
            foreach ($userItems as $u) {
                $userMap[$u['id']] = $u;
            }
        }

        return view('admin/webhooks/index', [
            'endpoints' => $rows,
            'userMap'   => $userMap,
        ]);
    }

    public function show(int $id)
    {
        $endpoints = new WebhookEndpointModel();
        $logs      = new WebhookLogModel();
        $users     = new ApiUserModel();

        $endpoint = $endpoints->find($id);
        if (! $endpoint) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $user = $users->find($endpoint['api_user_id']);

        $recentLogs = $logs
            ->where('webhook_endpoint_id', $id)
            ->orderBy('id', 'DESC')
            ->findAll(20);

        return view('admin/webhooks/show', [
            'endpoint' => $endpoint,
            'user'     => $user,
            'logs'     => $recentLogs,
        ]);
    }
}
