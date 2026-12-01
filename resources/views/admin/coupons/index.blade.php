@extends('layouts.admin')

@section('page_title', 'Privilege & Discount Coupons')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <div class="lg:col-span-4 bg-[#E5D9C5] border border-[#302621]/20 p-6 space-y-4">
            <h2 class="font-display text-2xl uppercase pb-3 border-b border-[#302621]/15">Create Coupon</h2>
            <form action="{{ route('admin.coupons.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-1">Code *</label>
                    <input type="text" name="code" required placeholder="ARCHIVE20" class="w-full bg-[#D2C1A7]/40 border border-[#302621]/25 px-3 py-2 text-xs uppercase">
                </div>
                <div>
                    <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-1">Description</label>
                    <input type="text" name="description" placeholder="Seasonal drop discount" class="w-full bg-[#D2C1A7]/40 border border-[#302621]/25 px-3 py-2 text-xs">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-1">Type *</label>
                        <select name="type" class="w-full bg-[#D2C1A7]/40 border border-[#302621]/25 px-3 py-2 text-xs">
                            <option value="percentage">Percentage (%)</option>
                            <option value="fixed">Fixed ($)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-1">Value *</label>
                        <input type="number" step="0.01" name="value" required class="w-full bg-[#D2C1A7]/40 border border-[#302621]/25 px-3 py-2 text-xs">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-1">Min Order ($)</label>
                        <input type="number" step="0.01" name="min_order_amount" value="0" class="w-full bg-[#D2C1A7]/40 border border-[#302621]/25 px-3 py-2 text-xs">
                    </div>
                    <div>
                        <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-1">Usage Limit</label>
                        <input type="number" name="usage_limit" placeholder="Optional" class="w-full bg-[#D2C1A7]/40 border border-[#302621]/25 px-3 py-2 text-xs">
                    </div>
                </div>
                <div>
                    <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-1">Expires At</label>
                    <input type="date" name="expires_at" class="w-full bg-[#D2C1A7]/40 border border-[#302621]/25 px-3 py-2 text-xs">
                </div>
                <label class="inline-flex items-center gap-2 text-xs">
                    <input type="checkbox" name="is_active" value="1" checked class="accent-[#55232D]"> Active
                </label>
                <button type="submit" class="w-full bg-[#55232D] hover:bg-[#302621] text-[#E5D9C5] text-[10px] tracking-[0.22em] uppercase py-3.5 transition cursor-pointer">
                    Issue Coupon
                </button>
            </form>
        </div>

        <div class="lg:col-span-8 bg-[#E5D9C5] border border-[#302621]/20 overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead>
                    <tr class="border-b border-[#302621]/20 text-[10px] tracking-[0.18em] uppercase text-[#743B45]">
                        <th class="p-4">Code</th>
                        <th class="p-4">Value</th>
                        <th class="p-4">Min Spend</th>
                        <th class="p-4">Uses</th>
                        <th class="p-4">Active</th>
                        <th class="p-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#302621]/10">
                    @foreach ($coupons as $coupon)
                        <tr>
                            <td class="p-4">
                                <form action="{{ route('admin.coupons.update', $coupon) }}" method="POST" class="flex items-center gap-2">
                                    @csrf @method('PUT')
                                    <input type="text" name="code" value="{{ $coupon->code }}" class="w-28 bg-[#D2C1A7]/40 border border-[#302621]/25 px-2 py-1 text-xs uppercase font-semibold">
                                    <input type="hidden" name="type" value="{{ $coupon->type }}">
                                    <input type="hidden" name="description" value="{{ $coupon->description }}">
                            </td>
                            <td class="p-4">
                                    <input type="number" step="0.01" name="value" value="{{ $coupon->value }}" class="w-16 bg-[#D2C1A7]/40 border border-[#302621]/25 px-2 py-1 text-xs">
                                    <span>{{ $coupon->type === 'percentage' ? '%' : '$' }}</span>
                            </td>
                            <td class="p-4">
                                    <input type="number" step="0.01" name="min_order_amount" value="{{ $coupon->min_order_amount }}" class="w-20 bg-[#D2C1A7]/40 border border-[#302621]/25 px-2 py-1 text-xs">
                            </td>
                            <td class="p-4">{{ $coupon->used_count }} / {{ $coupon->usage_limit ?? '∞' }}</td>
                            <td class="p-4">
                                    <input type="checkbox" name="is_active" value="1" @checked($coupon->is_active) class="accent-[#55232D]">
                            </td>
                            <td class="p-4 text-right space-x-2 whitespace-nowrap">
                                    <button type="submit" class="underline text-[10px] uppercase tracking-wider text-[#55232D] cursor-pointer">Save</button>
                                </form>
                                <form action="{{ route('admin.coupons.destroy', $coupon) }}" method="POST" class="inline" onsubmit="return confirm('Delete coupon?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="underline text-[10px] uppercase tracking-wider text-[#743B45] cursor-pointer">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
