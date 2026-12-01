@extends('layouts.admin')

@section('page_title', 'Edit Garment — ' . $product->name)

@section('content')
    <div class="space-y-10 max-w-5xl">
        <div class="flex items-center justify-between">
            <a href="{{ route('admin.products.index') }}" class="text-[10px] tracking-[0.2em] uppercase text-[#743B45] underline">&larr; Back to Products</a>
            <a href="{{ route('shop.show', $product->slug) }}" target="_blank" class="text-[10px] tracking-[0.2em] uppercase text-[#55232D] underline">View in Storefront &rarr;</a>
        </div>

        {{-- Core Product Form --}}
        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="bg-[#E5D9C5] border border-[#302621]/20 p-8 space-y-6">
            @csrf @method('PUT')

            <h2 class="font-display text-2xl uppercase pb-3 border-b border-[#302621]/15">Garment Metadata</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="md:col-span-2">
                    <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-1">Product Name</label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="w-full bg-[#D2C1A7]/40 border border-[#302621]/25 px-4 py-2.5 text-xs">
                </div>
                <div>
                    <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-1">Category</label>
                    <select name="category_id" required class="w-full bg-[#D2C1A7]/40 border border-[#302621]/25 px-4 py-2.5 text-xs">
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" @selected($product->category_id == $cat->id)>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-1">SKU</label>
                    <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" required class="w-full bg-[#D2C1A7]/40 border border-[#302621]/25 px-4 py-2.5 text-xs">
                </div>
                <div>
                    <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-1">Subtitle</label>
                    <input type="text" name="subtitle" value="{{ old('subtitle', $product->subtitle) }}" class="w-full bg-[#D2C1A7]/40 border border-[#302621]/25 px-4 py-2.5 text-xs">
                </div>
                <div>
                    <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-1">Collection</label>
                    <input type="text" name="collection_name" value="{{ old('collection_name', $product->collection_name) }}" class="w-full bg-[#D2C1A7]/40 border border-[#302621]/25 px-4 py-2.5 text-xs">
                </div>
                <div>
                    <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-1">Price (USD)</label>
                    <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" required class="w-full bg-[#D2C1A7]/40 border border-[#302621]/25 px-4 py-2.5 text-xs">
                </div>
                <div>
                    <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-1">Compare At Price</label>
                    <input type="number" step="0.01" name="compare_at_price" value="{{ old('compare_at_price', $product->compare_at_price) }}" class="w-full bg-[#D2C1A7]/40 border border-[#302621]/25 px-4 py-2.5 text-xs">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-1">Description</label>
                    <textarea name="description" rows="4" required class="w-full bg-[#D2C1A7]/40 border border-[#302621]/25 px-4 py-2.5 text-xs">{{ old('description', $product->description) }}</textarea>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-1">Details</label>
                    <textarea name="details" rows="3" class="w-full bg-[#D2C1A7]/40 border border-[#302621]/25 px-4 py-2.5 text-xs">{{ old('details', $product->details) }}</textarea>
                </div>
            </div>

            <div class="flex flex-wrap gap-6 text-xs">
                <label class="inline-flex items-center gap-2"><input type="checkbox" name="is_new_arrival" value="1" @checked($product->is_new_arrival) class="accent-[#55232D]"> New Arrival</label>
                <label class="inline-flex items-center gap-2"><input type="checkbox" name="is_best_seller" value="1" @checked($product->is_best_seller) class="accent-[#55232D]"> Best Seller</label>
                <label class="inline-flex items-center gap-2"><input type="checkbox" name="is_limited_edition" value="1" @checked($product->is_limited_edition) class="accent-[#55232D]"> Limited Edition</label>
                <label class="inline-flex items-center gap-2"><input type="checkbox" name="is_featured" value="1" @checked($product->is_featured) class="accent-[#55232D]"> Featured</label>
                <label class="inline-flex items-center gap-2"><input type="checkbox" name="is_active" value="1" @checked($product->is_active) class="accent-[#55232D]"> Active</label>
            </div>

            <div>
                <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-1">Upload Additional Images</label>
                <input type="file" name="images[]" multiple accept="image/*" class="block w-full text-xs border border-[#302621]/25 bg-[#D2C1A7]/30 p-3">
            </div>

            <button type="submit" class="bg-[#55232D] hover:bg-[#302621] text-[#E5D9C5] text-[11px] tracking-[0.22em] uppercase px-8 py-3.5 transition cursor-pointer">
                Save Changes
            </button>
        </form>

        {{-- Image Gallery Management --}}
        <div class="bg-[#E5D9C5] border border-[#302621]/20 p-8 space-y-5">
            <h2 class="font-display text-2xl uppercase pb-3 border-b border-[#302621]/15">Editorial Photography</h2>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-5">
                @foreach ($product->images as $img)
                    <div class="border border-[#302621]/20 bg-[#D2C1A7]/30 p-2 space-y-2">
                        <img src="{{ $img->url }}" alt="{{ $img->alt_text }}" class="w-full aspect-[3/4] object-cover">
                        <div class="flex items-center justify-between text-[10px] uppercase tracking-wider">
                            @if ($img->is_primary)
                                <span class="bg-[#55232D] text-[#E5D9C5] px-2 py-0.5">Primary</span>
                            @else
                                <form action="{{ route('admin.products.images.primary', [$product, $img]) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="underline cursor-pointer">Set Primary</button>
                                </form>
                            @endif

                            <form action="{{ route('admin.products.images.destroy', [$product, $img]) }}" method="POST">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-[#743B45] underline cursor-pointer">Delete</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Variants & Stock Management --}}
        <div class="bg-[#E5D9C5] border border-[#302621]/20 p-8 space-y-6">
            <h2 class="font-display text-2xl uppercase pb-3 border-b border-[#302621]/15">Size &amp; Color Variants</h2>

            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left">
                    <thead>
                        <tr class="border-b border-[#302621]/20 text-[10px] tracking-[0.18em] uppercase text-[#743B45]">
                            <th class="py-2.5 pr-4">SKU</th>
                            <th class="py-2.5 pr-4">Color</th>
                            <th class="py-2.5 pr-4">Size</th>
                            <th class="py-2.5 pr-4">Stock</th>
                            <th class="py-2.5 pr-4">Price Adj.</th>
                            <th class="py-2.5 pr-4">Active</th>
                            <th class="py-2.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#302621]/10">
                        @foreach ($product->variants as $variant)
                            <tr>
                                <td class="py-3 pr-4 font-mono text-[11px]">{{ $variant->sku }}</td>
                                <td class="py-3 pr-4">
                                    <span class="inline-block w-3 h-3 rounded-full align-middle mr-1 border border-[#302621]/30" style="background-color:{{ $variant->color_hex }}"></span>
                                    {{ $variant->color_name }}
                                </td>
                                <td class="py-3 pr-4 font-semibold">{{ $variant->size }}</td>
                                <td class="py-3 pr-4">
                                    <form action="{{ route('admin.products.variants.update', [$product, $variant]) }}" method="POST" class="flex items-center gap-2">
                                        @csrf @method('PATCH')
                                        <input type="number" name="stock" value="{{ $variant->stock }}" min="0" class="w-20 bg-[#D2C1A7]/40 border border-[#302621]/25 px-2 py-1 text-xs">
                                </td>
                                <td class="py-3 pr-4">
                                        <input type="number" step="0.01" name="price_adjustment" value="{{ $variant->price_adjustment }}" class="w-20 bg-[#D2C1A7]/40 border border-[#302621]/25 px-2 py-1 text-xs">
                                </td>
                                <td class="py-3 pr-4">
                                        <input type="checkbox" name="is_active" value="1" @checked($variant->is_active) class="accent-[#55232D]">
                                </td>
                                <td class="py-3 text-right space-x-2">
                                        <button type="submit" class="underline text-[10px] uppercase tracking-wider text-[#55232D] cursor-pointer">Save</button>
                                    </form>
                                    <form action="{{ route('admin.products.variants.destroy', [$product, $variant]) }}" method="POST" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="underline text-[10px] uppercase tracking-wider text-[#743B45] cursor-pointer">Remove</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Add New Variant --}}
            <form action="{{ route('admin.products.variants.store', $product) }}" method="POST" class="pt-5 border-t border-[#302621]/15 grid grid-cols-2 sm:grid-cols-6 gap-3 items-end">
                @csrf
                <div>
                    <label class="block text-[10px] uppercase text-[#743B45] mb-1">Size</label>
                    <input type="text" name="size" placeholder="XL" required class="w-full bg-[#D2C1A7]/40 border border-[#302621]/25 px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="block text-[10px] uppercase text-[#743B45] mb-1">Color Name</label>
                    <input type="text" name="color_name" placeholder="Oxblood" required class="w-full bg-[#D2C1A7]/40 border border-[#302621]/25 px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="block text-[10px] uppercase text-[#743B45] mb-1">Hex</label>
                    <input type="text" name="color_hex" value="#55232D" required class="w-full bg-[#D2C1A7]/40 border border-[#302621]/25 px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="block text-[10px] uppercase text-[#743B45] mb-1">Variant SKU</label>
                    <input type="text" name="sku" placeholder="{{ $product->sku }}-NEW" required class="w-full bg-[#D2C1A7]/40 border border-[#302621]/25 px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="block text-[10px] uppercase text-[#743B45] mb-1">Stock</label>
                    <input type="number" name="stock" value="10" min="0" required class="w-full bg-[#D2C1A7]/40 border border-[#302621]/25 px-3 py-2 text-xs">
                </div>
                <button type="submit" class="bg-[#302621] hover:bg-[#55232D] text-[#E5D9C5] text-[10px] tracking-[0.18em] uppercase py-2.5 px-4 transition cursor-pointer">
                    + Add Variant
                </button>
            </form>
        </div>
    </div>
@endsection
