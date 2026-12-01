@extends('layouts.admin')

@section('page_title', 'Archive Overview')

@section('content')
    {{-- KPI Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-10">
        <div class="bg-[#E5D9C5] border border-[#302621]/20 p-6">
            <p class="text-[10px] tracking-[0.22em] uppercase text-[#743B45]">Total Revenue</p>
            <p class="font-display text-4xl font-semibold mt-2">${{ number_format($totalRevenue, 2) }}</p>
            <p class="text-[11px] text-[#743B45] mt-2">Excludes cancelled orders</p>
        </div>
        <div class="bg-[#E5D9C5] border border-[#302621]/20 p-6">
            <p class="text-[10px] tracking-[0.22em] uppercase text-[#743B45]">Total Orders</p>
            <p class="font-display text-4xl font-semibold mt-2">{{ $totalOrders }}</p>
            <p class="text-[11px] text-[#743B45] mt-2">Across all fulfillment stages</p>
        </div>
        <div class="bg-[#E5D9C5] border border-[#302621]/20 p-6">
            <p class="text-[10px] tracking-[0.22em] uppercase text-[#743B45]">Archive Products</p>
            <p class="font-display text-4xl font-semibold mt-2">{{ $totalProducts }}</p>
            <p class="text-[11px] text-[#743B45] mt-2">Active &amp; archived garments</p>
        </div>
        <div class="bg-[#E5D9C5] border border-[#302621]/20 p-6">
            <p class="text-[10px] tracking-[0.22em] uppercase text-[#743B45]">Registered Customers</p>
            <p class="font-display text-4xl font-semibold mt-2">{{ $totalCustomers }}</p>
            <p class="text-[11px] text-[#743B45] mt-2">Active member profiles</p>
        </div>
    </div>

    {{-- Sales Status Overview --}}
    <div class="bg-[#E5D9C5] border border-[#302621]/20 p-6 mb-10">
        <div class="flex items-center justify-between pb-4 border-b border-[#302621]/15 mb-5">
            <h2 class="font-display text-2xl uppercase">Sales &amp; Fulfillment Breakdown</h2>
            <a href="{{ route('admin.orders.index') }}" class="text-[10px] tracking-[0.2em] uppercase underline text-[#55232D]">Manage Orders</a>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-5 gap-4">
            @foreach (\App\Models\Order::STATUSES as $key => $label)
                @php $stat = $statusBreakdown->get($key); @endphp
                <div class="border border-[#302621]/15 bg-[#D2C1A7]/40 p-4">
                    <p class="text-[10px] tracking-[0.2em] uppercase text-[#743B45]">{{ $label }}</p>
                    <p class="font-display text-3xl mt-1">{{ $stat->count ?? 0 }}</p>
                    <p class="text-[11px] text-[#302621] mt-1">${{ number_format((float) ($stat->total ?? 0), 2) }}</p>
                </div>
            @endforeach
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-8">
        {{-- Recent Orders --}}
        <div class="xl:col-span-8 bg-[#E5D9C5] border border-[#302621]/20 p-6">
            <div class="flex items-center justify-between pb-4 border-b border-[#302621]/15 mb-4">
                <h2 class="font-display text-2xl uppercase">Recent Orders</h2>
                <a href="{{ route('admin.orders.index') }}" class="text-[10px] tracking-[0.2em] uppercase text-[#55232D] underline">View All</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left">
                    <thead>
                        <tr class="border-b border-[#302621]/20 text-[10px] tracking-[0.18em] uppercase text-[#743B45]">
                            <th class="py-3 pr-4">Order</th>
                            <th class="py-3 pr-4">Client</th>
                            <th class="py-3 pr-4">Status</th>
                            <th class="py-3 pr-4">Total</th>
                            <th class="py-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#302621]/10">
                        @forelse ($recentOrders as $order)
                            <tr>
                                <td class="py-3.5 pr-4 font-semibold">{{ $order->order_number }}</td>
                                <td class="py-3.5 pr-4">
                                    <p>{{ $order->customer_name }}</p>
                                    <p class="text-[10px] text-[#743B45]">{{ $order->placed_at->format('M d, Y H:i') }}</p>
                                </td>
                                <td class="py-3.5 pr-4">
                                    <span class="bg-[#55232D] text-[#E5D9C5] text-[9px] tracking-[0.18em] uppercase px-2 py-0.5">{{ $order->status }}</span>
                                </td>
                                <td class="py-3.5 pr-4 font-medium">${{ number_format((float) $order->grand_total, 2) }}</td>
                                <td class="py-3.5 text-right">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="underline text-[10px] tracking-[0.16em] uppercase">Inspect</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="py-8 text-center text-[#743B45]">No orders recorded yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Low Stock & Top Products --}}
        <div class="xl:col-span-4 space-y-6">
            <div class="bg-[#E5D9C5] border border-[#302621]/20 p-6">
                <div class="flex items-center justify-between pb-3 border-b border-[#302621]/15 mb-4">
                    <h2 class="font-display text-2xl uppercase">Low Stock Alerts</h2>
                    <a href="{{ route('admin.inventory.index', ['filter' => 'low']) }}" class="text-[10px] tracking-[0.18em] uppercase underline text-[#55232D]">Inventory</a>
                </div>
                @if ($lowStockVariants->isEmpty())
                    <p class="text-xs text-[#743B45]">All SKUs are well stocked.</p>
                @else
                    <div class="space-y-3 text-xs">
                        @foreach ($lowStockVariants as $variant)
                            <div class="flex items-center justify-between border-b border-[#302621]/10 pb-2">
                                <div>
                                    <p class="font-medium">{{ $variant->product->name }}</p>
                                    <p class="text-[10px] text-[#743B45]">{{ $variant->color_name }} / {{ $variant->size }} ({{ $variant->sku }})</p>
                                </div>
                                <span class="font-semibold text-[#55232D]">{{ $variant->stock }} left</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="bg-[#E5D9C5] border border-[#302621]/20 p-6">
                <h2 class="font-display text-2xl uppercase pb-3 border-b border-[#302621]/15 mb-4">Most Popular Garments</h2>
                <div class="space-y-3 text-xs">
                    @foreach ($topProducts as $prod)
                        <div class="flex items-center justify-between border-b border-[#302621]/10 pb-2">
                            <div>
                                <p class="font-medium">{{ $prod->name }}</p>
                                <p class="text-[10px] text-[#743B45]">{{ $prod->category->name }}</p>
                            </div>
                            <span class="text-[11px] text-[#743B45]">Score {{ $prod->popularity_score }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
