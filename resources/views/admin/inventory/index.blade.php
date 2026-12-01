@extends('layouts.admin')

@section('page_title', 'Inventory Control')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
        <form action="{{ route('admin.inventory.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search SKU, garment, or color..."
                   class="bg-[#E5D9C5] border border-[#302621]/25 px-4 py-2.5 text-xs focus:outline-none">
            <select name="filter" class="bg-[#E5D9C5] border border-[#302621]/25 px-4 py-2.5 text-xs focus:outline-none">
                <option value="">All Variants</option>
                <option value="low" @selected(request('filter') === 'low')>Low Stock (&le; 5)</option>
            </select>
            <button type="submit" class="bg-[#302621] text-[#E5D9C5] text-[10px] tracking-[0.2em] uppercase px-5 py-3 cursor-pointer">Filter</button>
        </form>
    </div>

    <div class="bg-[#E5D9C5] border border-[#302621]/20 overflow-x-auto">
        <table class="w-full text-xs text-left">
            <thead>
                <tr class="border-b border-[#302621]/20 text-[10px] tracking-[0.18em] uppercase text-[#743B45]">
                    <th class="p-4">SKU</th>
                    <th class="p-4">Garment</th>
                    <th class="p-4">Colorway</th>
                    <th class="p-4">Size</th>
                    <th class="p-4">Current Stock</th>
                    <th class="p-4 text-right">Adjust Stock</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#302621]/10">
                @foreach ($variants as $variant)
                    <tr>
                        <td class="p-4 font-mono text-[11px]">{{ $variant->sku }}</td>
                        <td class="p-4 font-medium">{{ $variant->product->name }}</td>
                        <td class="p-4">
                            <span class="inline-block w-3 h-3 rounded-full align-middle mr-1.5 border border-[#302621]/30" style="background-color:{{ $variant->color_hex }}"></span>
                            {{ $variant->color_name }}
                        </td>
                        <td class="p-4 font-semibold">{{ $variant->size }}</td>
                        <td class="p-4">
                            <span class="px-2 py-0.5 text-[10px] uppercase tracking-wider {{ $variant->stock <= 5 ? 'bg-[#743B45] text-[#E5D9C5]' : 'bg-[#D2C1A7] text-[#302621]' }}">
                                {{ $variant->stock }} units
                            </span>
                        </td>
                        <td class="p-4 text-right">
                            <form action="{{ route('admin.inventory.update', $variant) }}" method="POST" class="inline-flex items-center gap-2">
                                @csrf @method('PATCH')
                                <input type="number" name="stock" value="{{ $variant->stock }}" min="0"
                                       class="w-20 bg-[#D2C1A7]/40 border border-[#302621]/25 px-2.5 py-1.5 text-xs">
                                <button type="submit" class="bg-[#55232D] hover:bg-[#302621] text-[#E5D9C5] text-[10px] tracking-[0.16em] uppercase px-3 py-1.5 transition cursor-pointer">
                                    Update
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $variants->links() }}
    </div>
@endsection
