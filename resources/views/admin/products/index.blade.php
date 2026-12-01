@extends('layouts.admin')

@section('page_title', 'Product Archive')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
        <form action="{{ route('admin.products.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name or SKU..."
                   class="bg-[#E5D9C5] border border-[#302621]/25 px-4 py-2.5 text-xs focus:outline-none">
            <select name="category_id" class="bg-[#E5D9C5] border border-[#302621]/25 px-4 py-2.5 text-xs focus:outline-none">
                <option value="">All Categories</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(request('category_id') == $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="bg-[#302621] text-[#E5D9C5] text-[10px] tracking-[0.2em] uppercase px-5 py-3 cursor-pointer">Filter</button>
        </form>

        <a href="{{ route('admin.products.create') }}" class="bg-[#55232D] hover:bg-[#302621] text-[#E5D9C5] text-[11px] tracking-[0.2em] uppercase px-6 py-3 transition">
            + Add New Garment
        </a>
    </div>

    <div class="bg-[#E5D9C5] border border-[#302621]/20 overflow-x-auto">
        <table class="w-full text-xs text-left">
            <thead>
                <tr class="border-b border-[#302621]/20 text-[10px] tracking-[0.18em] uppercase text-[#743B45]">
                    <th class="p-4">Garment</th>
                    <th class="p-4">SKU</th>
                    <th class="p-4">Category</th>
                    <th class="p-4">Price</th>
                    <th class="p-4">Stock</th>
                    <th class="p-4">Status</th>
                    <th class="p-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#302621]/10">
                @forelse ($products as $product)
                    <tr>
                        <td class="p-4">
                            <div class="flex items-center gap-3">
                                <img src="{{ $product->primary_image_url }}" alt="{{ $product->name }}" class="w-12 h-14 object-cover border border-[#302621]/15">
                                <div>
                                    <p class="font-display text-lg uppercase">{{ $product->name }}</p>
                                    <div class="flex gap-1.5 mt-0.5">
                                        @if ($product->is_limited_edition) <span class="text-[9px] uppercase tracking-wider px-1.5 py-0.5 bg-[#55232D] text-[#E5D9C5]">Limited</span> @endif
                                        @if ($product->is_new_arrival) <span class="text-[9px] uppercase tracking-wider px-1.5 py-0.5 bg-[#302621] text-[#E5D9C5]">New</span> @endif
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="p-4 font-mono text-[11px]">{{ $product->sku }}</td>
                        <td class="p-4">{{ $product->category->name ?? '—' }}</td>
                        <td class="p-4 font-semibold">${{ number_format((float) $product->price, 2) }}</td>
                        <td class="p-4">{{ $product->totalStock() }} units ({{ $product->variants->count() }} variants)</td>
                        <td class="p-4">
                            <span class="text-[10px] tracking-[0.16em] uppercase px-2 py-1 {{ $product->is_active ? 'bg-[#302621] text-[#E5D9C5]' : 'bg-[#A18B78]/40 text-[#302621]' }}">
                                {{ $product->is_active ? 'Active' : 'Hidden' }}
                            </span>
                        </td>
                        <td class="p-4 text-right space-x-3">
                            <a href="{{ route('admin.products.edit', $product) }}" class="underline text-[10px] tracking-[0.16em] uppercase text-[#55232D]">Edit</a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline" onsubmit="return confirm('Delete this garment permanently?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="underline text-[10px] tracking-[0.16em] uppercase text-[#743B45] cursor-pointer">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="p-10 text-center text-[#743B45]">No garments found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $products->links() }}
    </div>
@endsection
