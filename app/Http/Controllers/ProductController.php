<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Events\ProductCreated;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    protected $service;

    public function __construct(ProductService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        $products = $this->service->vendorProducts(Auth::id());
        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $product = $this->service->create($request->all(), Auth::id());
        event(new ProductCreated($product));

        return redirect()->route('products.index')->with('success', 'Product created and pending approval.');
    }

    public function edit(Product $product)
    {
        if ($product->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        if ($product->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $this->service->update($product, $request->all());

        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        if ($product->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $this->service->delete($product);

        return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
    }
}
