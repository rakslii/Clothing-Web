@extends('layouts.app')

@section('title', $order->order_number . ' — VOID DEPT.')

@section('content')
    <div class="max-w-4xl mx-auto px-5 md:px-10 py-14 md:py-20">
        <a href="{{ route('account.index') }}" class="text-[10px] tracking-[0.22em] uppercase text-[#743B45] hover:text-[#302621] inline-flex items-center gap-2 mb-8">
            <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Back to Account
        </a>

        <div class="bg-[#E5D9C5] border border-[#302621]/20 p-8 space-y-8">
            <div class="flex flex-wrap items-end justify-between gap-4 pb-6 border-b border-[#302621]/15">
                <div>
                    <p class="text-[10px] tracking-[0.24em] uppercase text-[#743B45]">Order Dossier</p>
                    <h1 class="font-display text-4xl uppercase mt-1">{{ $order->order_number }}</h1>
                    <p class="text-xs text-[#743B45] mt-1">Placed {{ $order->placed_at->format('F d, Y \a\t H:i') }}</p>
                </div>
                <div class="text-right space-y-1">
                    <span class="inline-block bg-[#55232D] text-[#E5D9C5] text-[10px] tracking-[0.2em] uppercase px-3 py-1">{{ $order->status }}</span>
                    <p class="text-[10px] tracking-[0.18em] uppercase text-[#743B45]">Payment: {{ str_replace('_', ' ', $order->payment_status) }}</p>
                </div>
            </div>

            <div class="divide-y divide-[#302621]/15">
                @foreach ($order->items as $item)
                    <div class="py-4 flex items-center justify-between gap-4 text-xs">
                        <div>
                            <p class="font-display text-xl uppercase">{{ $item->product_name }}</p>
                            <p class="text-[#743B45]">{{ $item->color_name }} / {{ $item->size }} &bull; Qty: {{ $item->quantity }} &bull; {{ $item->sku }}</p>
                        </div>
                        <span class="font-semibold">${{ number_format((float) $item->line_total, 2) }}</span>
                    </div>
                @endforeach
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 pt-6 border-t border-[#302621]/20 text-xs">
                <div>
                    <p class="text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-2">Delivery Address</p>
                    <p class="font-semibold">{{ $order->customer_name }}</p>
                    <p>{{ $order->shipping_address }}</p>
                    <p>{{ $order->shipping_city }}, {{ $order->shipping_postal_code }}</p>
                    <p>{{ $order->shipping_country }}</p>
                </div>
                <div class="space-y-2">
                    <div class="flex justify-between"><span>Subtotal</span><span>${{ number_format((float) $order->subtotal, 2) }}</span></div>
                    @if ($order->discount_amount > 0)
                        <div class="flex justify-between text-[#55232D]"><span>Discount</span><span>−${{ number_format((float) $order->discount_amount, 2) }}</span></div>
                    @endif
                    <div class="flex justify-between"><span>Shipping ({{ ucfirst($order->shipping_method) }})</span><span>${{ number_format((float) $order->shipping_cost, 2) }}</span></div>
                    <div class="flex justify-between pt-2 border-t border-[#302621]/20 font-semibold text-base">
                        <span>Grand Total</span>
                        <span>${{ number_format((float) $order->grand_total, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
