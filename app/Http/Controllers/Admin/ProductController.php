<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\ProductVariant;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    // Menampilkan daftar produk
    public function index(Request $request)
    {
        $query = Product::with(['brand', 'category']);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status);
        }

        $products = $query->latest()
            ->paginate(10)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('admin.products.index', compact(
            'products',
            'categories'
        ));
    }

    // Menampilkan form tambah produk
    public function create()
    {
        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        $brands = Brand::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.products.create', compact(
            'categories',
            'brands'
        ));
    }

    // Menyimpan produk baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:200'],
            'brand_id' => ['nullable', 'exists:brands,id'],
            'category_id' => ['required', 'exists:categories,id'],
            'sku' => ['nullable', 'string', 'max:100', 'unique:products,sku'],
            'description' => ['nullable', 'string'],
            'ingredients' => ['nullable', 'string'],
            'how_to_use' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'discount_price' => ['nullable', 'numeric', 'min:0', 'lte:price'],
            'weight' => ['nullable', 'integer', 'min:0'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],

            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],

            'variant_name' => ['required', 'string', 'max:150'],
            'variant_sku' => ['required', 'string', 'max:100', 'unique:product_variants,sku'],
            'variant_price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
        ]);

        $imagePath = null;

        try {
            DB::transaction(function () use ($request, $validated, &$imagePath) {

                // Membuat slug otomatis
                $slug = Str::slug($validated['name']);

                if (Product::where('slug', $slug)->exists()) {
                    $slug .= '-' . Str::lower(Str::random(6));
                }

                // Menyimpan data produk
                $product = Product::create([
                    'brand_id' => $validated['brand_id'] ?? null,
                    'category_id' => $validated['category_id'],
                    'name' => $validated['name'],
                    'slug' => $slug,
                    'sku' => $validated['sku'] ?? null,
                    'description' => $validated['description'] ?? null,
                    'ingredients' => $validated['ingredients'] ?? null,
                    'how_to_use' => $validated['how_to_use'] ?? null,
                    'price' => $validated['price'],
                    'discount_price' => $validated['discount_price'] ?? null,
                    'weight' => $validated['weight'] ?? 0,
                    'is_featured' => $request->boolean('is_featured'),
                    'is_active' => $request->boolean('is_active', true),
                ]);

                // Menyimpan varian dan stok awal
                ProductVariant::create([
                    'product_id' => $product->id,
                    'variant_name' => $validated['variant_name'],
                    'sku' => $validated['variant_sku'],
                    'price' => $validated['variant_price'],
                    'stock' => $validated['stock'],
                    'is_active' => true,
                ]);

                // Upload foto produk jika tersedia
                if ($request->hasFile('image')) {
                    $imagePath = $request->file('image')
                        ->store('products', 'public');

                    ProductImage::create([
                        'product_id' => $product->id,
                        'image' => $imagePath,
                        'is_primary' => true,
                        'sort_order' => 1,
                    ]);
                }
            });

            return redirect()
                ->route('admin.products.index')
                ->with('success', 'Produk berhasil ditambahkan.');

        } catch (\Throwable $e) {

            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }

            report($e);

            return back()
                ->withInput()
                ->with('error', 'Produk gagal disimpan. Silakan periksa kembali data dan database.')
                ->withErrors([
                    'system' => 'Terjadi kesalahan saat menyimpan produk.'
                ]);
        }
    }
}
