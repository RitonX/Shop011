<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $rootCategories = Category::with(['children', 'products'])
            ->withCount('products')
            ->whereNull('parent_id')
            ->get();

        $latestProducts = Product::with('images')
            ->latest()
            ->take(10)
            ->get();

        $totalProducts   = Product::count();
        $totalCategories = Category::count();

        return view('home', compact(
            'rootCategories',
            'latestProducts',
            'totalProducts',
            'totalCategories'
        ));
    }
}
