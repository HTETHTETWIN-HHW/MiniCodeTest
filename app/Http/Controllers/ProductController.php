<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Services\ProductService;
use Illuminate\Http\Request;
use App\Http\Resources\ProductResource;

class ProductController extends Controller
{
    protected $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }
    public function index()
{
    $products = $this->productService->getAllProducts();
    
    $productsData = ProductResource::collection($products);
    
    return view('products.index', [
        'products' => $productsData 
    ]);
}

    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'description' => 'nullable|string',
            'category_ids' => 'required|array',
        ]);

        $this->productService->createProduct($data);
        return redirect()->route('products.index')->with('success', 'Product created!');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'description' => 'nullable|string',
            'category_ids' => 'required|array',
        ]);

        $this->productService->updateProduct($product, $data);
        return redirect()->route('products.index')->with('success', 'Product updated!');
    }
    public function show(Product $product)
    {   
        $product = $this->productService->getProductDetails($product);
    
            return view('products.show', [
            'product' => new ProductResource($product) 
        ]);
    }

    public function destroy(Product $product)
    {
        $this->productService->deleteProduct($product);
        return redirect()->route('products.index')->with('success', 'Product deleted!');
    }
}