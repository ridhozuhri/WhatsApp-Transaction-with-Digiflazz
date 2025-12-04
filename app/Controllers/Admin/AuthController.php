<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login()
    {
        if (session('admin_id')) {
            return redirect()->to(site_url('admin'));
        }

        return view('admin/auth/login');
    }

    public function doLogin()
    {
        $email    = trim((string) $this->request->getPost('email'));
        $password = (string) $this->request->getPost('password');

        $users = new UserModel();

        $user = $users
            ->where('email', $email)
            ->where('status', 'active')
            ->first();

        if (! $user || ! password_verify($password, $user['password_hash'])) {
            return redirect()->back()->withInput()->with('error', 'Email atau password salah.');
        }

        session()->set([
            'admin_id'   => $user['id'],
            'admin_role' => $user['role'],
        ]);

        return redirect()->to(site_url('admin'));
    }

    public function logout()
    {
        session()->remove(['admin_id', 'admin_role']);
        return redirect()->to(site_url('admin/login'));
    }
}
