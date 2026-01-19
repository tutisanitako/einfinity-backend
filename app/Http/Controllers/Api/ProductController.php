<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        if ($request->has('product_type')) {
            $query->where('product_type', $request->product_type);
        }

        if ($request->has('brand')) {
            $query->where('brand', $request->brand);
        }

        if ($request->has('category')) {
            $query->where('category', $request->category);
        }

        if ($request->has('mount')) {
            $query->where('mount', $request->mount);
        }

        if ($request->has('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->has('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        if ($request->has('is_featured')) {
            $query->where('is_featured', true);
        }

        if ($request->has('is_new_arrival')) {
            $query->where('is_new_arrival', true);
        }

        $products = $query->paginate(12);

        return response()->json($products);
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);
        return response()->json($product);
    }

    public function featured()
    {
        $products = Product::where('is_featured', true)->take(8)->get();
        return response()->json($products);
    }

    public function newArrivals()
    {
        $products = Product::where('is_new_arrival', true)->take(8)->get();
        return response()->json($products);
    }
}