<?php

namespace App\Services;

use App\Models\Product;

class ProductService
{
    public function getAllProducts($limit = 10)
    {
        return Product::with('categories')->latest()->paginate($limit);
    }

    public function createProduct(array $data)
    {
        $product = Product::create($data);
        if (isset($data['category_ids'])) {
            $product->categories()->attach($data['category_ids']);
        }
        return $product;
    }

    public function updateProduct(Product $product, array $data)
    {
        $product->update($data);
        if (isset($data['category_ids'])) {
            $product->categories()->sync($data['category_ids']);
        }
        return $product;
    }

    public function getProductDetails(Product $product)
    {
        return $product->load('categories');
    }

    public function deleteProduct(Product $product)
    {
        return $product->delete();
    }
}