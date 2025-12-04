<?php

namespace App\Controllers\Api\V1;

use App\Controllers\Api\BaseApiController;
use App\Models\ProductCategoryModel;
use App\Models\ProductModel;
use App\Models\ProductPriceModel;
use CodeIgniter\HTTP\ResponseInterface;

class ProductController extends BaseApiController
{
    protected ProductModel $products;
    protected ProductCategoryModel $categories;
    protected ProductPriceModel $prices;

    public function initController($request, $response, $logger)
    {
        parent::initController($request, $response, $logger);

        $this->products   = new ProductModel();
        $this->categories = new ProductCategoryModel();
        $this->prices     = new ProductPriceModel();
    }

    public function index(): ResponseInterface
    {
        $page    = (int) ($this->request->getGet('page') ?? 1);
        $perPage = (int) ($this->request->getGet('per_page') ?? 25);

        $builder = $this->products
            ->where('status', 'active')
            ->orderBy('name', 'ASC');

        $pager = $builder->paginate($perPage, 'default', $page);

        return $this->respondPaginated(
            $pager,
            $this->products->pager->getCurrentPage(),
            $this->products->pager->getPerPage(),
            $this->products->pager->getTotal()
        );
    }

    public function show(string $sku): ResponseInterface
    {
        $product = $this->products->where('sku', $sku)->first();

        if (! $product) {
            return $this->failNotFound('Product not found.');
        }

        return $this->respondSuccess($product);
    }

    public function categories(): ResponseInterface
    {
        $rows = $this->categories
            ->orderBy('position', 'ASC')
            ->findAll();

        return $this->respondSuccess($rows);
    }

    public function search(): ResponseInterface
    {
        $q       = trim((string) $this->request->getGet('q'));
        $category = $this->request->getGet('category');

        $builder = $this->products->where('status', 'active');

        if ($q !== '') {
            $builder->groupStart()
                ->like('name', $q)
                ->orLike('sku', $q)
                ->groupEnd();
        }

        if ($category !== null) {
            $builder->where('category_id', (int) $category);
        }

        $rows = $builder
            ->orderBy('name', 'ASC')
            ->findAll(50);

        return $this->respondSuccess($rows, [
            'query' => $q,
        ]);
    }

    public function prices(): ResponseInterface
    {
        $authError = $this->requireAuth();
        if ($authError) {
            return $authError;
        }

        $payload   = $this->getAuthPayload();
        $apiUserId = (int) ($payload['api_user']['id'] ?? 0);

        $products = $this->products
            ->where('status', 'active')
            ->orderBy('name', 'ASC')
            ->findAll();

        $overrides = $this->prices
            ->where('api_user_id', $apiUserId)
            ->findAll();

        $overrideMap = [];
        foreach ($overrides as $row) {
            $overrideMap[$row['product_id']] = $row['custom_price'];
        }

        $result = [];

        foreach ($products as $p) {
            $price = $p['base_price'];

            if (isset($overrideMap[$p['id']])) {
                $price = $overrideMap[$p['id']];
            } else {
                if ($p['markup_type'] === 'flat') {
                    $price = $p['base_price'] + $p['markup_value'];
                } else {
                    $price = $p['base_price'] + ($p['base_price'] * $p['markup_value'] / 100);
                }
            }

            $price = max($p['min_price'], min($price, $p['max_price'] ?: $price));

            $result[] = [
                'sku'       => $p['sku'],
                'name'      => $p['name'],
                'price'     => (float) $price,
                'currency'  => 'IDR',
                'category'  => (int) $p['category_id'],
            ];
        }

        return $this->respondSuccess($result);
    }
}
