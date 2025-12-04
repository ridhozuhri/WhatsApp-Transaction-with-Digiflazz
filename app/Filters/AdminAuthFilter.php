<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AdminAuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $uri = $request->getUri()->getPath();

        // Allow login/logout routes without auth check (support both `/admin/login` and `/index.php/admin/login`)
        if (strpos($uri, 'admin/login') !== false || strpos($uri, 'admin/logout') !== false) {
            return null;
        }

        if (! session('admin_id')) {
            return redirect()->to(site_url('admin/login'));
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // no-op
    }
}
