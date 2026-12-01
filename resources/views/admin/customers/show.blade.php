@extends('layouts.admin')

@section('page_title', 'Customer — ' . $customer->name)

@section('content')
    <div class="max-w-5xl space-y-8">
        <a href="{{ route('admin.customers.index') }}" class="text-[10px] tracking-[0.2em] uppercase text-[#743B45] underline inline-block">&larr; Back to Customers</a>

        <div class="grid grid-cols-1 md:grid-cols-12 gap-8">
            <div class="md:col-span-4 bg-[#E5D9C5] border border-[#302621]/20 p-6 space-y-4 text-xs">
                <h2 class="font-display text-2xl uppercase pb-2 border-b border-[#302621]/15">Profile</h2>
                <p><span class="text-[#743B45] uppercase">Name:</span> {{ $customer->name }}</p>
                <p><span class="text-[#743B45] uppercase">Email:</span> {{ $customer->email }}</p>
                <p><span class="text-[#743B45] uppercase">Phone:</span> {{ $customer->phone ?? '—' }}</p>
                <p><span class="text-[#743B45] uppercase">Joined:</span> {{ $customer->created_at->format('M d, Y') }}</p>

                <h3 class="font-display text-xl uppercase pt-4 pb-2 border-b border-[#302621]/15">Saved Addresses</h3>
                @forelse ($customer->addresses as $addr)
                    <div class="p-3 border border-[#302621]/15 bg-[#D2C1A7]/40">
                        <p class="font-semibold uppercase text-[10px] text-[#55232D]">{{ $addr->label }}</p>
                        <p>{{ $addr->street_address }}, {{ $addr->city }} {{ $addr->postal_code }}</p>
                    </div>
                @empty
                    <p class="text-[#743B45]">No saved addresses.</p>
                @endforelse
            </div>

            <div class="md:col-span-8 bg-[#E5D9C5] border border-[#302621]/20 p-6">
                <h2 class="font-display text-2xl uppercase pb-3 border-b border-[#302621]/15 mb-4">Order History</h2>
                <div class="divide-y divide-[#302621]/15 text-xs">
                    @forelse ($customer->orders as $order)
                        <div class="py-4 flex items-center justify-between">
                            <div>
                                <p class="font-semibold">{{ $order->order_number }}</p>
                                <p class="text-[#743B45]">{{ $order->placed_at->format('M d, Y') }} &bull; {{ strtoupper($order->status) }}</p>
                            </div>
                            <div class="flex items-center gap-4">
                                <span class="font-semibold">${{ number_format((float) $order->grand_total, 2) }}</span>
                                <a href="{{ route('admin.orders.show', $order) }}" class="underline text-[10px] uppercase tracking-wider text-[#55232D]">View</a>
                            </div>
                        </div>
                    @empty
                        <p class="py-6 text-[#743B45]">No orders placed by this member.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
