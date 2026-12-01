@extends('layouts.admin')

@section('page_title', 'Add New Garment')

@section('content')
    <div class="max-w-4xl">
        <a href="{{ route('admin.products.index') }}" class="text-[10px] tracking-[0.2em] uppercase text-[#743B45] underline mb-6 inline-block">
            &larr; Back to Product Archive
        </a>

        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="bg-[#E5D9C5] border border-[#302621]/20 p-8 space-y-8">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="md:col-span-2">
                    <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-1.5">Product Name *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="E.G. ARCHIVE HEAVYWEIGHT BOMBER"
                           class="w-full bg-[#D2C1A7]/40 border border-[#302621]/25 px-4 py-3 text-xs focus:outline-none">
                </div>

                <div>
                    <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-1.5">Category *</label>
                    <select name="category_id" required class="w-full bg-[#D2C1A7]/40 border border-[#302621]/25 px-4 py-3 text-xs focus:outline-none">
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" @selected(old('category_id') == $cat->id)>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-1.5">Base SKU *</label>
                    <input type="text" name="sku" value="{{ old('sku') }}" required placeholder="VD-OW-011"
                           class="w-full bg-[#D2C1A7]/40 border border-[#302621]/25 px-4 py-3 text-xs uppercase focus:outline-none">
                </div>

                <div>
                    <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-1.5">Subtitle / Fabric Weight</label>
                    <input type="text" name="subtitle" value="{{ old('subtitle') }}" placeholder="e.g. 420GSM Waxed Canvas"
                           class="w-full bg-[#D2C1A7]/40 border border-[#302621]/25 px-4 py-3 text-xs focus:outline-none">
                </div>

                <div>
                    <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-1.5">Collection Label</label>
                    <input type="text" name="collection_name" value="{{ old('collection_name', 'DROP 04 // UNDEFINED') }}"
                           class="w-full bg-[#D2C1A7]/40 border border-[#302621]/25 px-4 py-3 text-xs uppercase focus:outline-none">
                </div>

                <div>
                    <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-1.5">Price (USD) *</label>
                    <input type="number" step="0.01" name="price" value="{{ old('price') }}" required
                           class="w-full bg-[#D2C1A7]/40 border border-[#302621]/25 px-4 py-3 text-xs focus:outline-none">
                </div>

                <div>
                    <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-1.5">Compare At Price (Optional)</label>
                    <input type="number" step="0.01" name="compare_at_price" value="{{ old('compare_at_price') }}"
                           class="w-full bg-[#D2C1A7]/40 border border-[#302621]/25 px-4 py-3 text-xs focus:outline-none">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-1.5">Editorial Description *</label>
                    <textarea name="description" rows="4" required class="w-full bg-[#D2C1A7]/40 border border-[#302621]/25 px-4 py-3 text-xs focus:outline-none">{{ old('description') }}</textarea>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-1.5">Construction &amp; Care Details</label>
                    <textarea name="details" rows="3" placeholder="One detail per line..." class="w-full bg-[#D2C1A7]/40 border border-[#302621]/25 px-4 py-3 text-xs focus:outline-none">{{ old('details') }}</textarea>
                </div>
            </div>

            <div class="flex flex-wrap gap-6 pt-4 border-t border-[#302621]/15 text-xs">
                <label class="inline-flex items-center gap-2"><input type="checkbox" name="is_new_arrival" value="1" checked class="accent-[#55232D]"> New Arrival</label>
                <label class="inline-flex items-center gap-2"><input type="checkbox" name="is_best_seller" value="1" class="accent-[#55232D]"> Best Seller</label>
                <label class="inline-flex items-center gap-2"><input type="checkbox" name="is_limited_edition" value="1" class="accent-[#55232D]"> Limited Edition</label>
                <label class="inline-flex items-center gap-2"><input type="checkbox" name="is_featured" value="1" checked class="accent-[#55232D]"> Featured</label>
                <label class="inline-flex items-center gap-2"><input type="checkbox" name="is_active" value="1" checked class="accent-[#55232D]"> Active in Storefront</label>
            </div>

            {{-- Initial Variant Seed --}}
            <div class="pt-6 border-t border-[#302621]/15 space-y-4">
                <h2 class="font-display text-2xl uppercase">Initial Variant &amp; Stock</h2>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-1">Color Name *</label>
                        <input type="text" name="initial_color_name" value="{{ old('initial_color_name', 'Oxblood') }}" required class="w-full bg-[#D2C1A7]/40 border border-[#302621]/25 px-3 py-2.5 text-xs">
                    </div>
                    <div>
                        <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-1">Color Hex *</label>
                        <input type="text" name="initial_color_hex" value="{{ old('initial_color_hex', '#55232D') }}" required class="w-full bg-[#D2C1A7]/40 border border-[#302621]/25 px-3 py-2.5 text-xs">
                    </div>
                    <div>
                        <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-1">Stock per Size *</label>
                        <input type="number" name="initial_stock" value="{{ old('initial_stock', 12) }}" min="0" required class="w-full bg-[#D2C1A7]/40 border border-[#302621]/25 px-3 py-2.5 text-xs">
                    </div>
                </div>
                <div class="flex flex-wrap gap-4 text-xs">
                    <span class="text-[10px] tracking-[0.2em] uppercase text-[#743B45]">Sizes:</span>
                    @foreach (['S', 'M', 'L', 'XL', 'OS'] as $sz)
                        <label class="inline-flex items-center gap-1.5">
                            <input type="checkbox" name="initial_sizes[]" value="{{ $sz }}" @checked(in_array($sz, ['S', 'M', 'L', 'XL'])) class="accent-[#55232D]">
                            <span>{{ $sz }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            {{-- Product Images Upload --}}
            <div class="pt-6 border-t border-[#302621]/15 space-y-3">
                <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45]">Upload Garment Images (JPG, PNG, WEBP — max 4MB each)</label>
                <input type="file" name="images[]" multiple accept="image/*" class="block w-full text-xs border border-[#302621]/25 bg-[#D2C1A7]/30 p-3">
            </div>

            <button type="submit" class="bg-[#55232D] hover:bg-[#302621] text-[#E5D9C5] text-[11px] tracking-[0.22em] uppercase px-8 py-4 transition cursor-pointer">
                Publish to Archive
            </button>
        </form>
    </div>
@endsection
