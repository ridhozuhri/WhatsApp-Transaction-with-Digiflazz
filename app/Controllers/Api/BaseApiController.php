<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Libraries\JwtService;
use CodeIgniter\HTTP\ResponseInterface;
use Exception;

abstract class BaseApiController extends BaseController
{
    protected ?array $authPayload = null;
    protected ?JwtService $jwt     = null;

    public function initController($request, $response, $logger)
    {
        parent::initController($request, $response, $logger);
        $this->jwt = new JwtService();
    }

    protected function getJsonBody(): array
    {
        return $this->request->getJSON(true) ?? [];
    }

    protected function getAuthPayload(): ?array
    {
        if ($this->authPayload !== null) {
            return $this->authPayload;
        }

        $header = $this->request->getHeaderLine('Authorization');
        if (! preg_match('/Bearer\s+(.+)/i', $header, $matches)) {
            return null;
        }

        $token = trim($matches[1]);

        try {
            $this->authPayload = $this->jwt->decode($token);
        } catch (Exception) {
            $this->authPayload = null;
        }

        return $this->authPayload;
    }

    protected function requireAuth(): ?ResponseInterface
    {
        $payload = $this->getAuthPayload();

        if (! $payload) {
            return $this->failUnauthorized('Missing or invalid token.');
        }

        return null;
    }

    protected function respondSuccess(array $data = [], array $meta = [], int $statusCode = 200): ResponseInterface
    {
        return $this->response
            ->setStatusCode($statusCode)
            ->setJSON([
                'data' => $data,
                'meta' => $meta,
            ]);
    }

    protected function respondPaginated(array $items, int $page, int $perPage, int $total): ResponseInterface
    {
        return $this->respondSuccess($items, [
            'pagination' => [
                'page'     => $page,
                'per_page' => $perPage,
                'total'    => $total,
                'pages'    => (int) ceil($total / max(1, $perPage)),
            ],
        ]);
    }

    protected function failValidation(string $message, array $errors = []): ResponseInterface
    {
        return $this->response
            ->setStatusCode(422)
            ->setJSON([
                'error' => [
                    'type'    => 'validation_error',
                    'message' => $message,
                    'details' => $errors,
                ],
            ]);
    }

    protected function failUnauthorized(string $message): ResponseInterface
    {
        return $this->response
            ->setStatusCode(401)
            ->setJSON([
                'error' => [
                    'type'    => 'unauthorized',
                    'message' => $message,
                ],
            ]);
    }

    protected function failNotFound(string $message = 'Resource not found'): ResponseInterface
    {
        return $this->response
            ->setStatusCode(404)
            ->setJSON([
                'error' => [
                    'type'    => 'not_found',
                    'message' => $message,
                ],
            ]);
    }

    protected function failServerError(string $message): ResponseInterface
    {
        return $this->response
            ->setStatusCode(500)
            ->setJSON([
                'error' => [
                    'type'    => 'server_error',
                    'message' => $message,
                ],
            ]);
    }
}

