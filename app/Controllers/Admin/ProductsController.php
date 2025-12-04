<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProductCategoryModel;
use App\Models\ProductModel;

class ProductsController extends BaseController
{
    public function index()
    {
            $products   = new ProductModel();
            $categories = new ProductCategoryModel();

            $categoryId = (int) ($this->request->getGet('category_id') ?? 0);

            $builder = $products
                ->orderBy('name', 'ASC');

            if ($categoryId > 0) {
                $builder->where('category_id', $categoryId);
            }

            $data = [
                'products'   => $builder->findAll(100),
                'categories' => $categories->orderBy('position', 'ASC')->findAll(),
                'activeCategory' => $categoryId,
            ];

            return view('admin/products/index', $data);
    }

    public function edit(int $id)
    {
        $products   = new ProductModel();
        $categories = new ProductCategoryModel();

        $product = $products->find($id);

        if (! $product) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('admin/products/edit', [
            'product'    => $product,
            'categories' => $categories->orderBy('position', 'ASC')->findAll(),
        ]);
    }

    public function update(int $id)
    {
        $products = new ProductModel();

        $product = $products->find($id);
        if (! $product) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'category_id'   => (int) $this->request->getPost('category_id'),
            'markup_type'   => $this->request->getPost('markup_type'),
            'markup_value'  => (float) $this->request->getPost('markup_value'),
            'min_price'     => (float) $this->request->getPost('min_price'),
            'max_price'     => (float) $this->request->getPost('max_price'),
            'status'        => $this->request->getPost('status'),
        ];

        $products->update($id, $data);

        return redirect()->to(site_url('admin/products'));
    }
}
