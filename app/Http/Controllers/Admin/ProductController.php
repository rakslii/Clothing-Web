<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'images', 'variants']);

        if ($request->filled('search')) {
            $term = trim($request->string('search')->toString());
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                    ->orWhere('sku', 'like', "%{$term}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        $products = $query->latest()->paginate(12)->withQueryString();
        $categories = Category::orderBy('sort_order')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::orderBy('sort_order')->get();

        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'sku' => ['required', 'string', 'max:64', 'unique:products,sku'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'details' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:1'],
            'compare_at_price' => ['nullable', 'numeric', 'gt:price'],
            'collection_name' => ['nullable', 'string', 'max:120'],
            'is_new_arrival' => ['nullable', 'boolean'],
            'is_best_seller' => ['nullable', 'boolean'],
            'is_limited_edition' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'images' => ['nullable', 'array', 'max:6'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'initial_sizes' => ['nullable', 'array'],
            'initial_sizes.*' => ['string', 'max:20'],
            'initial_color_name' => ['required', 'string', 'max:50'],
            'initial_color_hex' => ['required', 'string', 'max:20'],
            'initial_stock' => ['required', 'integer', 'min:0'],
        ]);

        $product = DB::transaction(function () use ($request, $validated) {
            $slug = Str::slug($validated['name']);
            if (Product::where('slug', $slug)->exists()) {
                $slug .= '-' . strtolower(Str::random(4));
            }

            $product = Product::create([
                'category_id' => $validated['category_id'],
                'name' => strtoupper($validated['name']),
                'slug' => $slug,
                'sku' => strtoupper($validated['sku']),
                'subtitle' => $validated['subtitle'] ?? null,
                'description' => $validated['description'],
                'details' => $validated['details'] ?? null,
                'price' => $validated['price'],
                'compare_at_price' => $validated['compare_at_price'] ?? null,
                'collection_name' => $validated['collection_name'] ?? 'DROP 04 // UNDEFINED',
                'is_new_arrival' => $request->boolean('is_new_arrival'),
                'is_best_seller' => $request->boolean('is_best_seller'),
                'is_limited_edition' => $request->boolean('is_limited_edition'),
                'is_featured' => $request->boolean('is_featured'),
                'is_active' => $request->boolean('is_active', true),
            ]);

            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $index => $file) {
                    $path = $file->store('products', 'public');
                    $product->images()->create([
                        'image_path' => $path,
                        'alt_text' => $product->name,
                        'is_primary' => $index === 0,
                        'sort_order' => $index,
                    ]);
                }
            }

            $sizes = ! empty($validated['initial_sizes']) ? $validated['initial_sizes'] : ['M', 'L'];
            $colorCode = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $validated['initial_color_name']), 0, 3)) ?: 'CLR';

            foreach ($sizes as $size) {
                $product->variants()->create([
                    'size' => $size,
                    'color_name' => $validated['initial_color_name'],
                    'color_hex' => $validated['initial_color_hex'],
                    'sku' => $product->sku . '-' . $colorCode . '-' . $size,
                    'stock' => (int) $validated['initial_stock'],
                    'price_adjustment' => 0,
                    'is_active' => true,
                ]);
            }

            return $product;
        });

        return redirect()->route('admin.products.edit', $product)->with('success', 'Product created in the VOID DEPT. archive.');
    }

    public function edit(Product $product)
    {
        $product->load(['images', 'variants', 'category']);
        $categories = Category::orderBy('sort_order')->get();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'sku' => ['required', 'string', 'max:64', Rule::unique('products', 'sku')->ignore($product->id)],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'details' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:1'],
            'compare_at_price' => ['nullable', 'numeric', 'gt:price'],
            'collection_name' => ['nullable', 'string', 'max:120'],
            'images' => ['nullable', 'array', 'max:6'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $product->update([
            'category_id' => $validated['category_id'],
            'name' => strtoupper($validated['name']),
            'sku' => strtoupper($validated['sku']),
            'subtitle' => $validated['subtitle'] ?? null,
            'description' => $validated['description'],
            'details' => $validated['details'] ?? null,
            'price' => $validated['price'],
            'compare_at_price' => $validated['compare_at_price'] ?? null,
            'collection_name' => $validated['collection_name'] ?? null,
            'is_new_arrival' => $request->boolean('is_new_arrival'),
            'is_best_seller' => $request->boolean('is_best_seller'),
            'is_limited_edition' => $request->boolean('is_limited_edition'),
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active'),
        ]);

        if ($request->hasFile('images')) {
            $hasPrimary = $product->images()->where('is_primary', true)->exists();
            $maxOrder = (int) $product->images()->max('sort_order');

            foreach ($request->file('images') as $index => $file) {
                $path = $file->store('products', 'public');
                $product->images()->create([
                    'image_path' => $path,
                    'alt_text' => $product->name,
                    'is_primary' => ! $hasPrimary && $index === 0,
                    'sort_order' => $maxOrder + $index + 1,
                ]);
            }
        }

        return back()->with('success', 'Product archive details updated.');
    }

    public function destroy(Product $product)
    {
        foreach ($product->images as $image) {
            if (! Str::startsWith($image->image_path, 'images/')) {
                Storage::disk('public')->delete($image->image_path);
            }
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Product removed from archive.');
    }

    public function setPrimaryImage(Product $product, ProductImage $image)
    {
        if ($image->product_id !== $product->id) {
            abort(404);
        }

        $product->images()->update(['is_primary' => false]);
        $image->update(['is_primary' => true]);

        return back()->with('success', 'Primary editorial image updated.');
    }

    public function deleteImage(Product $product, ProductImage $image)
    {
        if ($image->product_id !== $product->id) {
            abort(404);
        }

        if (! Str::startsWith($image->image_path, 'images/')) {
            Storage::disk('public')->delete($image->image_path);
        }

        $wasPrimary = $image->is_primary;
        $image->delete();

        if ($wasPrimary) {
            $next = $product->images()->first();
            $next?->update(['is_primary' => true]);
        }

        return back()->with('success', 'Product image deleted.');
    }

    public function storeVariant(Request $request, Product $product)
    {
        $validated = $request->validate([
            'size' => ['required', 'string', 'max:20'],
            'color_name' => ['required', 'string', 'max:50'],
            'color_hex' => ['required', 'string', 'max:20'],
            'sku' => ['required', 'string', 'max:80', 'unique:product_variants,sku'],
            'stock' => ['required', 'integer', 'min:0'],
            'price_adjustment' => ['nullable', 'numeric'],
        ]);

        $exists = $product->variants()
            ->where('size', $validated['size'])
            ->where('color_name', $validated['color_name'])
            ->exists();

        if ($exists) {
            return back()->with('error', 'A variant with that size and colorway already exists for this garment.');
        }

        $product->variants()->create([
            'size' => strtoupper($validated['size']),
            'color_name' => $validated['color_name'],
            'color_hex' => $validated['color_hex'],
            'sku' => strtoupper($validated['sku']),
            'stock' => $validated['stock'],
            'price_adjustment' => $validated['price_adjustment'] ?? 0,
            'is_active' => true,
        ]);

        return back()->with('success', 'Variant added.');
    }

    public function updateVariant(Request $request, Product $product, ProductVariant $variant)
    {
        if ($variant->product_id !== $product->id) {
            abort(404);
        }

        $validated = $request->validate([
            'stock' => ['required', 'integer', 'min:0'],
            'price_adjustment' => ['nullable', 'numeric'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $variant->update([
            'stock' => $validated['stock'],
            'price_adjustment' => $validated['price_adjustment'] ?? 0,
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', "Variant {$variant->sku} updated.");
    }

    public function destroyVariant(Product $product, ProductVariant $variant)
    {
        if ($variant->product_id !== $product->id) {
            abort(404);
        }

        $variant->delete();

        return back()->with('success', 'Variant deleted.');
    }
}
