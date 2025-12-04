<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\WaAccountModel;
use App\Models\WaMessageModel;

class WhatsappController extends BaseController
{
    public function index()
    {
        $accounts = new WaAccountModel();

        $data = [
            'accounts' => $accounts->orderBy('label', 'ASC')->findAll(),
        ];

        return view('admin/whatsapp/index', $data);
    }

    public function create()
    {
        return view('admin/whatsapp/create');
    }

    public function store()
    {
        $accounts = new WaAccountModel();

        $meta = [
            'note' => 'Created from admin console',
        ];

        $cloudPhoneId = $this->request->getPost('cloud_phone_id');
        if ($cloudPhoneId) {
            $meta['cloud_phone_id'] = $cloudPhoneId;
        }

        $accounts->insert([
            'label'        => $this->request->getPost('label'),
            'phone_number' => $this->request->getPost('phone_number'),
            'provider'     => $this->request->getPost('provider') ?: 'stub',
            'status'       => 'disconnected',
            'meta'         => $meta,
        ]);

        return redirect()->to(site_url('admin/whatsapp'));
    }

    public function show(int $id)
    {
        $accounts = new WaAccountModel();
        $messages = new WaMessageModel();

        $account = $accounts->find($id);
        if (! $account) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $recentMessages = $messages
            ->where('wa_account_id', $id)
            ->orderBy('id', 'DESC')
            ->findAll(20);

        return view('admin/whatsapp/show', [
            'account' => $account,
            'messages'=> $recentMessages,
        ]);
    }

    public function pair(int $id)
    {
        $accounts = new WaAccountModel();
        $account  = $accounts->find($id);
        if (! $account) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $accounts->update($id, [
            'status'            => 'connected',
            'last_connected_at' => date('Y-m-d H:i:s'),
            'meta'              => array_merge($account['meta'] ?? [], [
                'last_pairing_note' => 'Stub pairing from admin console. Integrate real WA gateway here.',
            ]),
        ]);

        return redirect()->to(site_url('admin/whatsapp/' . $id));
    }

    public function disconnect(int $id)
    {
        $accounts = new WaAccountModel();
        $account  = $accounts->find($id);
        if (! $account) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $accounts->update($id, [
            'status' => 'disconnected',
        ]);

        return redirect()->to(site_url('admin/whatsapp/' . $id));
    }
}
