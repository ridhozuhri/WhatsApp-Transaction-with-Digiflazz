<?php

namespace App\Commands;

use App\Libraries\DigiflazzClient;
use App\Models\ProductCategoryModel;
use App\Models\ProductModel;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class DigiflazzSync extends BaseCommand
{
    protected $group       = 'Digiflazz';
    protected $name        = 'digiflazz:sync';
    protected $description = 'Sinkronisasi katalog produk dari Digiflazz ke tabel products & product_categories.';

    public function run(array $params)
    {
        $client     = new DigiflazzClient();
        $categories = new ProductCategoryModel();
        $products   = new ProductModel();

        CLI::write('Memanggil Digiflazz price list...', 'yellow');

        $result = $client->priceList();

        if (($result['status'] ?? '') !== 'ok') {
            CLI::error('Gagal mengambil price list Digiflazz: ' . ($result['message'] ?? 'unknown'));
            return;
        }

        $rows = $result['raw']['data'] ?? $result['raw'] ?? [];

        if (! is_array($rows) || $rows === []) {
            CLI::error('Response Digiflazz tidak berisi data produk.');
            return;
        }

        $categoryMap = [];

        foreach ($rows as $item) {
            $categoryName = (string) ($item['category'] ?? 'UNCATEGORIZED');
            $categorySlug = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $categoryName));

            if (! isset($categoryMap[$categorySlug])) {
                $existing = $categories->where('slug', $categorySlug)->first();
                if ($existing) {
                    $categoryMap[$categorySlug] = $existing['id'];
                } else {
                    $categoryMap[$categorySlug] = $categories->insert([
                        'slug'        => $categorySlug,
                        'name'        => $categoryName,
                        'description' => null,
                    ], true);
                }
            }

            $categoryId = $categoryMap[$categorySlug];

            $sku   = (string) ($item['buyer_sku_code'] ?? '');
            $name  = (string) ($item['product_name'] ?? '');
            $price = (float) ($item['price'] ?? 0);

            if ($sku === '' || $name === '') {
                continue;
            }

            $existingProduct = $products->where('sku', $sku)->first();

            $payload = [
                'category_id'   => $categoryId,
                'provider_code' => (string) ($item['seller_product_code'] ?? ''),
                'name'          => $name,
                'description'   => (string) ($item['desc'] ?? ''),
                'base_price'    => $price,
                'status'        => ($item['status'] ?? '') === 'active' ? 'active' : 'inactive',
                'raw_payload'   => $item,
            ];

            if ($existingProduct) {
                $products->update($existingProduct['id'], $payload);
            } else {
                $payload['sku']        = $sku;
                $payload['min_price']  = $price;
                $payload['max_price']  = $price;
                $payload['markup_type']  = 'flat';
                $payload['markup_value'] = 0;
                $products->insert($payload);
            }
        }

        CLI::write('Sinkronisasi Digiflazz selesai.', 'green');
    }
}

