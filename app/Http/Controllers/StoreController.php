<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;

class StoreController extends Controller
{
    public function index(Request $request) 
    {
        $categories = Category::withCount(['products' => function ($query) {
            $query->where('is_active', true);
        }])->get();

        $query = Product::with(['category', 'variants'])
            ->where('is_active', true)
            ->latest();

        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }
        $products = $query->get();

        return view('welcome', compact('categories', 'products'));
    }

    public function show(string $slug)
    {
        $products = Product::with(['category', 'variants'])
            ->where('slug', $slug)
            ->where('in_active', true)
            ->firstOrFail();

        return view('storefront.show', compact('product'));      
    }
}
