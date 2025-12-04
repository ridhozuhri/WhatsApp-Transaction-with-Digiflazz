<?php

namespace App\Filters;

use App\Models\ApiRequestLogModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class ApiRequestLogFilter implements FilterInterface
{
    /**
     * Do whatever processing this filter needs to do.
     * By default it should not return anything during
     * normal execution. However, when an abnormal state
     * is found, it should return an instance of
     * CodeIgniter\HTTP\Response. If it does, script
     * execution will end and that Response will be
     * sent back to the client, allowing for error pages,
     * redirects, etc.
     *
     * @param RequestInterface $request
     * @param array|null       $arguments
     *
     * @return RequestInterface|ResponseInterface|string|void
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        $request->logStartTime = microtime(true);
    }

    /**
     * Allows After filters to inspect and modify the response
     * object as needed. This method does not allow any way
     * to stop execution of other after filters, short of
     * throwing an Exception or Error.
     *
     * @param RequestInterface  $request
     * @param ResponseInterface $response
     * @param array|null        $arguments
     *
     * @return ResponseInterface|void
     */
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        $start = $request->logStartTime ?? microtime(true);
        $durationMs = (int) ((microtime(true) - $start) * 1000);

        $path   = $request->getUri()->getPath();
        $method = strtoupper($request->getMethod());

        if (strpos($path, 'api/') !== 0) {
            return;
        }

        $logModel = new ApiRequestLogModel();

        $requestId = bin2hex(random_bytes(8));

        $logModel->insert([
            'api_user_id'   => null,
            'api_key_id'    => null,
            'endpoint'      => $path,
            'http_method'   => $method,
            'request_ip'    => $request->getIPAddress(),
            'request_id'    => $requestId,
            'status_code'   => $response->getStatusCode(),
            'duration_ms'   => $durationMs,
            'error_code'    => null,
            'request_body'  => $request->getMethod() === 'get' ? null : $request->getJSON(true),
            'response_body' => json_decode($response->getBody(), true),
            'created_at'    => date('Y-m-d H:i:s'),
        ]);
    }
}
