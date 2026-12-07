<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class StoreController extends Controller
{
    public function index()
    {
        $banners = DB::table('banners')
            ->where('is_active', 1)
            ->where(function ($query) {
                $query->whereNull('start_date')
                    ->orWhereDate('start_date', '<=', now());
            })
            ->where(function ($query) {
                $query->whereNull('end_date')
                    ->orWhereDate('end_date', '>=', now());
            })
            ->orderBy('sort_order')
            ->get();

        $categories = DB::table('categories')
            ->where('is_active', 1)
            ->orderBy('name')
            ->get();

        $featuredProducts = DB::table('products')
            ->leftJoin('brands', 'products.brand_id', '=', 'brands.id')
            ->select(
                'products.*',
                'brands.name as brand_name'
            )
            ->where('products.is_active', 1)
            ->where('products.is_featured', 1)
            ->orderByDesc('products.created_at')
            ->limit(8)
            ->get();

        $newProducts = DB::table('products')
            ->leftJoin('brands', 'products.brand_id', '=', 'brands.id')
            ->select(
                'products.*',
                'brands.name as brand_name'
            )
            ->where('products.is_active', 1)
            ->orderByDesc('products.created_at')
            ->limit(8)
            ->get();

        return view('store.home', compact(
            'banners',
            'categories',
            'featuredProducts',
            'newProducts'
        ));
    }

    /**
     * Menampilkan detail satu produk pada storefront.
     */
    public function show($id)
    {
        $product = DB::table('products')
            ->leftJoin('brands', 'products.brand_id', '=', 'brands.id')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
            ->select(
                'products.*',
                'brands.name as brand_name',
                'categories.name as category_name'
            )
            ->where('products.id', $id)
            ->where('products.is_active', 1)
            ->first();

        abort_if(!$product, 404);

        $variants = DB::table('product_variants')
            ->where('product_id', $product->id)
            ->where('is_active', 1)
            ->orderBy('price')
            ->get();

        $relatedProducts = DB::table('products')
            ->leftJoin('brands', 'products.brand_id', '=', 'brands.id')
            ->select(
                'products.*',
                'brands.name as brand_name'
            )
            ->where('products.is_active', 1)
            ->where('products.id', '!=', $product->id)
            ->when($product->category_id, function ($query) use ($product) {
                $query->where('products.category_id', $product->category_id);
            })
            ->orderByDesc('products.is_featured')
            ->orderByDesc('products.created_at')
            ->limit(5)
            ->get();

        return view('store.products.show', compact(
            'product',
            'relatedProducts',
            'variants'
        ));
    }
}
