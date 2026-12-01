<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'images', 'variants'])
            ->where('is_active', true);

        if ($request->filled('category')) {
            $slug = $request->string('category')->toString();
            $query->whereHas('category', fn ($q) => $q->where('slug', $slug));
        }

        if ($request->filled('search')) {
            $term = trim($request->string('search')->toString());
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                    ->orWhere('subtitle', 'like', "%{$term}%")
                    ->orWhere('description', 'like', "%{$term}%")
                    ->orWhere('sku', 'like', "%{$term}%");
            });
        }

        if ($request->filled('tag')) {
            match ($request->string('tag')->toString()) {
                'new' => $query->where('is_new_arrival', true),
                'limited' => $query->where('is_limited_edition', true),
                'bestseller' => $query->where('is_best_seller', true),
                default => null,
            };
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', (float) $request->input('min_price'));
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', (float) $request->input('max_price'));
        }

        if ($request->filled('size')) {
            $size = $request->string('size')->toString();
            $query->whereHas('variants', fn ($q) => $q->where('size', $size)->where('is_active', true)->where('stock', '>', 0));
        }

        if ($request->filled('color')) {
            $color = $request->string('color')->toString();
            $query->whereHas('variants', fn ($q) => $q->where('color_name', $color)->where('is_active', true)->where('stock', '>', 0));
        }

        $sort = $request->string('sort', 'newest')->toString();
        match ($sort) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'popularity' => $query->orderByDesc('popularity_score'),
            default => $query->latest(),
        };

        $products = $query->paginate(9)->withQueryString();
        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();
        $availableSizes = ['S', 'M', 'L', 'XL', 'OS'];
        $availableColors = ProductVariant::where('is_active', true)
            ->select('color_name', 'color_hex')
            ->distinct()
            ->orderBy('color_name')
            ->get();

        return view('shop.index', compact('products', 'categories', 'availableSizes', 'availableColors', 'sort'));
    }

    public function show(string $slug)
    {
        $product = Product::with(['category', 'images', 'variants' => fn ($q) => $q->where('is_active', true)])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $relatedProducts = Product::with(['category', 'images', 'variants'])
            ->where('is_active', true)
            ->where('id', '!=', $product->id)
            ->where(function ($q) use ($product) {
                $q->where('category_id', $product->category_id)
                    ->orWhere('is_featured', true);
            })
            ->orderByRaw('CASE WHEN category_id = ? THEN 0 ELSE 1 END', [$product->category_id])
            ->take(4)
            ->get();

        $variantsJson = $product->variants->map(fn ($v) => [
            'id' => $v->id,
            'size' => $v->size,
            'color_name' => $v->color_name,
            'color_hex' => $v->color_hex,
            'sku' => $v->sku,
            'stock' => (int) $v->stock,
            'price' => (float) $v->effective_price,
        ])->values();

        return view('shop.show', compact('product', 'relatedProducts', 'variantsJson'));
    }
}
