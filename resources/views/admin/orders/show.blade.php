@extends('layouts.admin')

@section('page_title', 'Order ' . $order->order_number)

@section('content')
    <div class="max-w-5xl space-y-8">
        <a href="{{ route('admin.orders.index') }}" class="text-[10px] tracking-[0.2em] uppercase text-[#743B45] underline inline-block">&larr; Back to Orders</a>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-8 bg-[#E5D9C5] border border-[#302621]/20 p-8 space-y-6">
                <div class="flex flex-wrap justify-between gap-4 pb-5 border-b border-[#302621]/15">
                    <div>
                        <p class="text-[10px] tracking-[0.22em] uppercase text-[#743B45]">Placed {{ $order->placed_at->format('F d, Y H:i') }}</p>
                        <h2 class="font-display text-3xl uppercase mt-1">{{ $order->order_number }}</h2>
                    </div>
                    <div class="text-right">
                        <span class="bg-[#55232D] text-[#E5D9C5] text-[10px] tracking-[0.2em] uppercase px-3 py-1">{{ $order->status }}</span>
                    </div>
                </div>

                <div class="divide-y divide-[#302621]/15">
                    @foreach ($order->items as $item)
                        <div class="py-4 flex items-center justify-between gap-4 text-xs">
                            <div>
                                <p class="font-display text-lg uppercase">{{ $item->product_name }}</p>
                                <p class="text-[#743B45]">{{ $item->color_name }} / {{ $item->size }} &bull; Qty: {{ $item->quantity }} &bull; SKU: {{ $item->sku }}</p>
                            </div>
                            <span class="font-semibold">${{ number_format((float) $item->line_total, 2) }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="pt-5 border-t border-[#302621]/20 space-y-2 text-xs">
                    <div class="flex justify-between"><span>Subtotal</span><span>${{ number_format((float) $order->subtotal, 2) }}</span></div>
                    @if ($order->discount_amount > 0)
                        <div class="flex justify-between text-[#55232D]"><span>Discount ({{ $order->coupon?->code }})</span><span>−${{ number_format((float) $order->discount_amount, 2) }}</span></div>
                    @endif
                    <div class="flex justify-between"><span>Shipping ({{ ucfirst($order->shipping_method) }})</span><span>${{ number_format((float) $order->shipping_cost, 2) }}</span></div>
                    <div class="flex justify-between pt-2 border-t border-[#302621]/20 font-semibold text-base">
                        <span>Grand Total</span>
                        <span>${{ number_format((float) $order->grand_total, 2) }}</span>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-4 space-y-6">
                <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="bg-[#E5D9C5] border border-[#302621]/20 p-6 space-y-4">
                    @csrf @method('PATCH')
                    <h3 class="font-display text-2xl uppercase pb-2 border-b border-[#302621]/15">Fulfillment Status</h3>

                    <div>
                        <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-1">Order Status</label>
                        <select name="status" class="w-full bg-[#D2C1A7]/40 border border-[#302621]/25 px-3 py-2.5 text-xs uppercase">
                            @foreach (\App\Models\Order::STATUSES as $key => $label)
                                <option value="{{ $key }}" @selected($order->status === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-1">Payment Status</label>
                        <select name="payment_status" class="w-full bg-[#D2C1A7]/40 border border-[#302621]/25 px-3 py-2.5 text-xs uppercase">
                            @foreach (['unpaid', 'awaiting_verification', 'paid', 'refunded'] as $pStatus)
                                <option value="{{ $pStatus }}" @selected($order->payment_status === $pStatus)>{{ str_replace('_', ' ', $pStatus) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="w-full bg-[#55232D] hover:bg-[#302621] text-[#E5D9C5] text-[10px] tracking-[0.22em] uppercase py-3.5 transition cursor-pointer">
                        Update Order
                    </button>
                </form>

                <div class="bg-[#E5D9C5] border border-[#302621]/20 p-6 space-y-2 text-xs">
                    <h3 class="font-display text-xl uppercase pb-2 border-b border-[#302621]/15">Client &amp; Shipping</h3>
                    <p class="font-semibold pt-2">{{ $order->customer_name }}</p>
                    <p>{{ $order->customer_email }}</p>
                    <p>{{ $order->customer_phone }}</p>
                    <p class="pt-2">{{ $order->shipping_address }}</p>
                    <p>{{ $order->shipping_city }}, {{ $order->shipping_state }} {{ $order->shipping_postal_code }}</p>
                    <p>{{ $order->shipping_country }}</p>
                    @if ($order->notes)
                        <p class="pt-3 text-[#743B45] italic">Note: {{ $order->notes }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
