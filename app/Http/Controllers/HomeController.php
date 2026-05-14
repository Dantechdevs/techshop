<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        $featuredLaptops = Product::active()
            ->featured()
            ->whereHas('category', fn($q) => $q->where('slug', 'like', '%laptop%'))
            ->with('category')
            ->limit(10)
            ->get();

        $featuredPhones = Product::active()
            ->featured()
            ->whereHas('category', fn($q) => $q->whereIn('slug', ['iphones', 'smartphones']))
            ->with('category')
            ->limit(6)
            ->get();

        $featuredPrinters = Product::active()
            ->whereHas('category', fn($q) => $q->where('slug', 'printers'))
            ->with('category')
            ->limit(5)
            ->get();

        $categories = Category::withCount('products')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('home.index', compact(
            'featuredLaptops',
            'featuredPhones',
            'featuredPrinters',
            'categories'
        ));
    }
}
