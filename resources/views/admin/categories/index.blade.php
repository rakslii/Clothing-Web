@extends('layouts.admin')

@section('page_title', 'Category Management')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <div class="lg:col-span-4 bg-[#E5D9C5] border border-[#302621]/20 p-6 space-y-5">
            <h2 class="font-display text-2xl uppercase pb-3 border-b border-[#302621]/15">Create Category</h2>
            <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-1">Name *</label>
                    <input type="text" name="name" required class="w-full bg-[#D2C1A7]/40 border border-[#302621]/25 px-3.5 py-2.5 text-xs">
                </div>
                <div>
                    <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-1">Description</label>
                    <textarea name="description" rows="2" class="w-full bg-[#D2C1A7]/40 border border-[#302621]/25 px-3.5 py-2.5 text-xs"></textarea>
                </div>
                <div>
                    <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-1">Sort Order</label>
                    <input type="number" name="sort_order" value="0" class="w-full bg-[#D2C1A7]/40 border border-[#302621]/25 px-3.5 py-2.5 text-xs">
                </div>
                <label class="inline-flex items-center gap-2 text-xs">
                    <input type="checkbox" name="is_active" value="1" checked class="accent-[#55232D]"> Active
                </label>
                <button type="submit" class="w-full bg-[#55232D] hover:bg-[#302621] text-[#E5D9C5] text-[10px] tracking-[0.22em] uppercase py-3.5 transition cursor-pointer">
                    Create Category
                </button>
            </form>
        </div>

        <div class="lg:col-span-8 bg-[#E5D9C5] border border-[#302621]/20 overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead>
                    <tr class="border-b border-[#302621]/20 text-[10px] tracking-[0.18em] uppercase text-[#743B45]">
                        <th class="p-4">Name</th>
                        <th class="p-4">Products</th>
                        <th class="p-4">Order</th>
                        <th class="p-4">Active</th>
                        <th class="p-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#302621]/10">
                    @foreach ($categories as $category)
                        <tr>
                            <td class="p-4">
                                <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="flex flex-col gap-2">
                                    @csrf @method('PUT')
                                    <input type="text" name="name" value="{{ $category->name }}" required class="bg-[#D2C1A7]/40 border border-[#302621]/25 px-2.5 py-1.5 text-xs font-medium">
                                    <input type="text" name="description" value="{{ $category->description }}" placeholder="Description..." class="bg-[#D2C1A7]/40 border border-[#302621]/25 px-2.5 py-1 text-[11px] text-[#743B45]">
                            </td>
                            <td class="p-4">{{ $category->products_count }}</td>
                            <td class="p-4">
                                    <input type="number" name="sort_order" value="{{ $category->sort_order }}" class="w-16 bg-[#D2C1A7]/40 border border-[#302621]/25 px-2 py-1 text-xs">
                            </td>
                            <td class="p-4">
                                    <input type="checkbox" name="is_active" value="1" @checked($category->is_active) class="accent-[#55232D]">
                            </td>
                            <td class="p-4 text-right space-x-2 whitespace-nowrap">
                                    <button type="submit" class="underline text-[10px] tracking-wider uppercase text-[#55232D] cursor-pointer">Save</button>
                                </form>
                                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="inline" onsubmit="return confirm('Delete category?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="underline text-[10px] tracking-wider uppercase text-[#743B45] cursor-pointer">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
