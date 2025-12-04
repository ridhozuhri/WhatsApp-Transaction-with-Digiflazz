<?php

namespace App\Filters;

use App\Models\ApiKeyModel;
use App\Models\ApiRateLimitModel;
use Config\Api as ApiConfig;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class ApiRateLimitFilter implements FilterInterface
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
        $config = config(ApiConfig::class);

        $headerKey = $request->getHeaderLine('X-API-Key');
        if ($headerKey === '') {
            // Let JWT-only flows pass; rate limit can be applied per key when present.
            return;
        }

        $apiKeys = new ApiKeyModel();
        $keyRow  = $apiKeys
            ->where('key', $headerKey)
            ->where('status', 'active')
            ->first();

        if (! $keyRow) {
            return service('response')
                ->setStatusCode(401)
                ->setJSON([
                    'error' => [
                        'type'    => 'unauthorized',
                        'message' => 'Invalid API key for rate limit.',
                    ],
                ]);
        }

        $tier      = $keyRow['rate_limit_tier'] ?? 'free';
        $maxPerMin = $config->rateLimitTiers[$tier] ?? $config->rateLimitTiers['free'];

        $windowSize = 60;
        $windowStart = date('Y-m-d H:i:00'); // minute window

        $rateModel = new ApiRateLimitModel();

        $row = $rateModel
            ->where('api_key_id', $keyRow['id'])
            ->where('window_start', $windowStart)
            ->first();

        if (! $row) {
            $rateModel->insert([
                'api_key_id'   => $keyRow['id'],
                'window_start' => $windowStart,
                'window_size'  => $windowSize,
                'max_requests' => $maxPerMin,
                'current_count'=> 1,
            ]);

            return;
        }

        if ((int) $row['current_count'] >= $maxPerMin) {
            return service('response')
                ->setStatusCode(429)
                ->setJSON([
                    'error' => [
                        'type'       => 'rate_limited',
                        'message'    => 'Rate limit exceeded for this API key.',
                        'limit'      => $maxPerMin,
                        'window_sec' => $windowSize,
                    ],
                ]);
        }

        $rateModel->update($row['id'], [
            'current_count' => (int) $row['current_count'] + 1,
        ]);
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
        // no-op
    }
}
