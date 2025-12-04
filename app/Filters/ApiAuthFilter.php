<?php

namespace App\Filters;

use App\Libraries\JwtService;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Exception;

class ApiAuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $header = $request->getHeaderLine('Authorization');

        if (! preg_match('/Bearer\s+(.+)/i', $header, $matches)) {
            return service('response')
                ->setStatusCode(401)
                ->setJSON([
                    'error' => [
                        'type'    => 'unauthorized',
                        'message' => 'Missing Authorization header.',
                    ],
                ]);
        }

        $token = trim($matches[1]);

        try {
            $jwt     = new JwtService();
            $payload = $jwt->decode($token);
        } catch (Exception) {
            return service('response')
                ->setStatusCode(401)
                ->setJSON([
                    'error' => [
                        'type'    => 'unauthorized',
                        'message' => 'Invalid or expired token.',
                    ],
                ]);
        }

        // Attach payload to request for controllers (using attribute bag)
        $request->apiAuthPayload = $payload;

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Nothing for now.
    }
}

