@extends('layouts.admin')

@section('page_title', 'Order Management')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
        <form action="{{ route('admin.orders.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Order #, client name, or email..."
                   class="bg-[#E5D9C5] border border-[#302621]/25 px-4 py-2.5 text-xs focus:outline-none">
            <select name="status" class="bg-[#E5D9C5] border border-[#302621]/25 px-4 py-2.5 text-xs focus:outline-none">
                <option value="">All Statuses</option>
                @foreach (\App\Models\Order::STATUSES as $key => $label)
                    <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="bg-[#302621] text-[#E5D9C5] text-[10px] tracking-[0.2em] uppercase px-5 py-3 cursor-pointer">Filter</button>
        </form>
    </div>

    <div class="bg-[#E5D9C5] border border-[#302621]/20 overflow-x-auto">
        <table class="w-full text-xs text-left">
            <thead>
                <tr class="border-b border-[#302621]/20 text-[10px] tracking-[0.18em] uppercase text-[#743B45]">
                    <th class="p-4">Order #</th>
                    <th class="p-4">Customer</th>
                    <th class="p-4">Placed</th>
                    <th class="p-4">Payment</th>
                    <th class="p-4">Status</th>
                    <th class="p-4">Grand Total</th>
                    <th class="p-4 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#302621]/10">
                @forelse ($orders as $order)
                    <tr>
                        <td class="p-4 font-semibold">{{ $order->order_number }}</td>
                        <td class="p-4">
                            <p>{{ $order->customer_name }}</p>
                            <p class="text-[10px] text-[#743B45]">{{ $order->customer_email }}</p>
                        </td>
                        <td class="p-4 text-[#743B45]">{{ $order->placed_at->format('M d, Y H:i') }}</td>
                        <td class="p-4 uppercase text-[10px] tracking-wider">{{ str_replace('_', ' ', $order->payment_status) }}</td>
                        <td class="p-4">
                            <span class="bg-[#55232D] text-[#E5D9C5] text-[9px] tracking-[0.18em] uppercase px-2.5 py-1">{{ $order->status }}</span>
                        </td>
                        <td class="p-4 font-semibold">${{ number_format((float) $order->grand_total, 2) }}</td>
                        <td class="p-4 text-right">
                            <a href="{{ route('admin.orders.show', $order) }}" class="underline text-[10px] tracking-[0.16em] uppercase text-[#55232D]">Manage</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="p-10 text-center text-[#743B45]">No orders match your filter.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $orders->links() }}
    </div>
@endsection
