<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_products'    => Product::count(),
            'total_categories'  => Category::count(),
            'out_of_stock'      => Product::where('stock', '<=', 0)->count(),
            'total_value'       => Product::sum(\DB::raw('price * stock')),
        ];

        $recent_products = Product::with('categories')->latest()->take(5)->get();

        return view('dashboard', compact('stats', 'recent_products'));
    }
}