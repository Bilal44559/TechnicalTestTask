<?php
namespace App\Services;

use App\Models\Product;
use App\Helpers\ProductHelper;

class ProductService
{
    public function create(array $data, $userId)
    {
        $data['user_id'] = $userId;
        $data['product_code'] = ProductHelper::generateProductCode();

        return Product::create($data);
    }

    public function update(Product $product, array $data)
    {
        return $product->update($data);
    }

    public function delete(Product $product)
    {
        return $product->delete();
    }

    public function vendorProducts($userId)
    {
        return Product::where('user_id', $userId)->get();
    }

    public function allPending()
    {
        return Product::where('status', 'pending')->get();
    }
}
