@extends('layouts.app')

@section('title', 'ORDER CONFIRMED — VOID DEPT.')

@section('content')
    <div class="max-w-4xl mx-auto px-5 md:px-10 py-16 md:py-24">
        <div class="bg-[#E5D9C5] border border-[#302621]/25 p-8 sm:p-12 space-y-8">
            <div class="border-b border-[#302621]/20 pb-8 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div>
                    <p class="text-[10px] tracking-[0.26em] uppercase text-[#55232D] font-semibold">Order Recorded // {{ strtoupper($order->status) }}</p>
                    <h1 class="font-display text-4xl sm:text-5xl uppercase mt-2">Thank You, {{ $order->customer_name }}</h1>
                </div>
                <div class="text-left sm:text-right">
                    <p class="text-[10px] tracking-[0.2em] uppercase text-[#743B45]">Reference Number</p>
                    <p class="text-base font-semibold tracking-[0.14em] uppercase mt-1">{{ $order->order_number }}</p>
                </div>
            </div>

            {{-- Honest Payment Status Notice (No fake payment simulation) --}}
            <div class="bg-[#D2C1A7]/70 border-l-4 border-[#55232D] p-5 space-y-2">
                @if ($order->payment_method === 'bank_transfer')
                    <p class="text-[11px] tracking-[0.2em] uppercase font-semibold text-[#55232D]">
                        Payment Status: Awaiting Bank Transfer Verification
                    </p>
                    <p class="text-xs leading-relaxed text-[#302621]">
                        Your archive garments have been reserved. Please complete a transfer of <strong>${{ number_format((float) $order->grand_total, 2) }}</strong> to <strong>VOID DEPT. ATELIER (BCA 8801-4429-10 / SWIFT CENAIDJA)</strong> and include <strong>{{ $order->order_number }}</strong> as your transfer memo. Once verified by our team, your order moves to Processing.
                    </p>
                @else
                    <p class="text-[11px] tracking-[0.2em] uppercase font-semibold text-[#55232D]">
                        Payment Status: Cash on Delivery (Unpaid Until Handover)
                    </p>
                    <p class="text-xs leading-relaxed text-[#302621]">
                        Your order is confirmed for Cash on Delivery. Please prepare <strong>${{ number_format((float) $order->grand_total, 2) }}</strong> upon courier arrival.
                    </p>
                @endif
            </div>

            {{-- Order Details --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 text-xs">
                <div class="space-y-2">
                    <p class="text-[10px] tracking-[0.2em] uppercase text-[#743B45]">Shipping Destination</p>
                    <p class="font-semibold">{{ $order->customer_name }}</p>
                    <p>{{ $order->shipping_address }}</p>
                    <p>{{ $order->shipping_city }}, {{ $order->shipping_state }} {{ $order->shipping_postal_code }}</p>
                    <p>{{ $order->shipping_country }}</p>
                    <p class="text-[#743B45]">{{ $order->customer_phone }} &bull; {{ $order->customer_email }}</p>
                </div>
                <div class="space-y-2">
                    <p class="text-[10px] tracking-[0.2em] uppercase text-[#743B45]">Dispatch &amp; Totals</p>
                    <div class="flex justify-between"><span>Shipping Method</span><span class="uppercase">{{ $order->shipping_method }}</span></div>
                    <div class="flex justify-between"><span>Subtotal</span><span>${{ number_format((float) $order->subtotal, 2) }}</span></div>
                    @if ($order->discount_amount > 0)
                        <div class="flex justify-between text-[#55232D]"><span>Discount</span><span>−${{ number_format((float) $order->discount_amount, 2) }}</span></div>
                    @endif
                    <div class="flex justify-between"><span>Shipping Cost</span><span>${{ number_format((float) $order->shipping_cost, 2) }}</span></div>
                    <div class="flex justify-between pt-2 border-t border-[#302621]/20 font-semibold text-sm">
                        <span>Grand Total</span>
                        <span>${{ number_format((float) $order->grand_total, 2) }}</span>
                    </div>
                </div>
            </div>

            {{-- Ordered Items --}}
            <div class="border-t border-[#302621]/20 pt-6">
                <p class="text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-4">Reserved Silhouettes</p>
                <div class="divide-y divide-[#302621]/15">
                    @foreach ($order->items as $item)
                        <div class="py-3 flex items-center justify-between text-xs">
                            <div>
                                <p class="font-display text-lg uppercase">{{ $item->product_name }}</p>
                                <p class="text-[11px] text-[#743B45]">{{ $item->color_name }} / {{ $item->size }} &times; {{ $item->quantity }} ({{ $item->sku }})</p>
                            </div>
                            <span class="font-semibold">${{ number_format((float) $item->line_total, 2) }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="pt-4 flex flex-wrap gap-4">
                <a href="{{ route('shop.index') }}" class="bg-[#55232D] hover:bg-[#302621] text-[#E5D9C5] text-[11px] tracking-[0.2em] uppercase px-8 py-3.5 transition">
                    Continue Exploring
                </a>
                @auth
                    <a href="{{ route('account.index') }}" class="border border-[#302621] hover:bg-[#302621] hover:text-[#E5D9C5] text-[11px] tracking-[0.2em] uppercase px-8 py-3.5 transition">
                        View Order History
                    </a>
                @endauth
            </div>
        </div>
    </div>
@endsection
