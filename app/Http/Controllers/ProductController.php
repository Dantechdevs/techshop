<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::active()->with('category');

        // Apply filters
        $this->applyFilters($query, $request);

        $products = $query->paginate(20);

        return view('products.index', compact('products'));
    }

    public function show($slug)
    {
        $product = Product::active()
            ->where('slug', $slug)
            ->with('category')
            ->firstOrFail();

        $relatedProducts = Product::active()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->limit(5)
            ->get();

        return view('products.show', compact('product', 'relatedProducts'));
    }

    public function search(Request $request)
    {
        $q = $request->get('q', '');

        $products = Product::active()
            ->where(function ($query) use ($q) {
                $query->where('name', 'LIKE', "%{$q}%")
                      ->orWhere('description', 'LIKE', "%{$q}%")
                      ->orWhere('brand', 'LIKE', "%{$q}%")
                      ->orWhere('sku', 'LIKE', "%{$q}%");
            })
            ->with('category')
            ->paginate(20);

        return view('products.index', [
            'products' => $products,
            'searchQuery' => $q,
        ]);
    }

    private function applyFilters($query, Request $request)
    {
        // Price range
        if ($request->filled('price')) {
            $range = $request->price;
            if ($range === '200000+') {
                $query->where('price', '>=', 200000);
            } elseif (str_contains($range, '-')) {
                [$min, $max] = explode('-', $range);
                $query->whereBetween('price', [(int)$min, (int)$max]);
            }
        }

        // Brands
        if ($request->filled('brands')) {
            $query->whereIn('brand', $request->brands);
        }

        // Sorting
        match($request->get('sort', 'latest')) {
            'price-asc'  => $query->orderBy('price', 'asc'),
            'price-desc' => $query->orderBy('price', 'desc'),
            'popular'    => $query->orderByDesc('sales_count'),
            default      => $query->orderByDesc('created_at'),
        };
    }
}
