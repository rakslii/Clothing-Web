@extends('layouts.app')

@section('title', 'SHOPPING BAG — VOID DEPT.')

@section('content')
    <div class="max-w-[1440px] mx-auto px-5 md:px-10 py-14 md:py-20">
        <div class="pb-8 border-b border-[#302621]/20 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <p class="text-[10px] tracking-[0.26em] uppercase text-[#743B45]">Archive Selection</p>
                <h1 class="font-display text-4xl sm:text-6xl uppercase tracking-[0.04em] mt-1">Shopping Bag</h1>
            </div>
            <a href="{{ route('shop.index') }}" class="text-[11px] tracking-[0.2em] uppercase underline underline-offset-4 hover:text-[#55232D]">
                Continue Browsing
            </a>
        </div>

        @if ($cart->items->isEmpty())
            <div class="py-24 text-center space-y-6 bg-[#E5D9C5]/60 border border-[#302621]/15 mt-10 px-6">
                <p class="font-display text-3xl sm:text-4xl uppercase">Your Bag is Empty</p>
                <p class="text-xs text-[#743B45] max-w-md mx-auto leading-relaxed">
                    Explore Drop 04 archival tees, deconstructed outerwear, and wide-leg selvedge silhouettes.
                </p>
                <a href="{{ route('shop.index') }}"
                   class="inline-block bg-[#55232D] hover:bg-[#302621] text-[#E5D9C5] text-[11px] tracking-[0.22em] uppercase px-8 py-4 transition">
                    Explore Catalog
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 mt-10 items-start">
                {{-- Items List --}}
                <div class="lg:col-span-8 divide-y divide-[#302621]/15 border-t border-b border-[#302621]/20">
                    @foreach ($cart->items as $item)
                        <div class="py-7 flex flex-col sm:flex-row gap-6 items-start sm:items-center">
                            <a href="{{ route('shop.show', $item->product->slug) }}"
                               class="w-28 h-36 bg-[#E5D9C5] border border-[#302621]/15 shrink-0 overflow-hidden">
                                <img src="{{ $item->product->primary_image_url }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                            </a>

                            <div class="flex-1 min-w-0 space-y-1.5">
                                <p class="text-[10px] tracking-[0.2em] uppercase text-[#743B45]">{{ $item->variant->sku }}</p>
                                <h2 class="font-display text-2xl uppercase tracking-[0.03em]">
                                    <a href="{{ route('shop.show', $item->product->slug) }}" class="hover:text-[#55232D] transition">
                                        {{ $item->product->name }}
                                    </a>
                                </h2>
                                <p class="text-xs uppercase tracking-[0.15em] text-[#743B45]">
                                    Color: <span class="text-[#302621]">{{ $item->variant->color_name }}</span> &nbsp;|&nbsp;
                                    Size: <span class="text-[#302621]">{{ $item->variant->size }}</span>
                                </p>
                                <p class="text-xs font-medium pt-1">${{ number_format((float) $item->unit_price, 2) }} each</p>
                            </div>

                            <div class="flex items-center gap-4 w-full sm:w-auto justify-between sm:justify-end">
                                <form action="{{ route('cart.update', $item) }}" method="POST" class="flex items-center border border-[#302621]/30 bg-[#E5D9C5]">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->variant->stock }}"
                                           class="w-14 text-center py-2 text-xs bg-transparent focus:outline-none">
                                    <button type="submit" class="px-3 py-2 text-[10px] tracking-[0.16em] uppercase border-l border-[#302621]/20 hover:bg-[#302621] hover:text-[#E5D9C5] transition cursor-pointer">
                                        Update
                                    </button>
                                </form>

                                <p class="text-sm font-semibold min-w-[75px] text-right">${{ number_format($item->lineTotal(), 2) }}</p>

                                <form action="{{ route('cart.remove', $item) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Remove item" class="p-2 text-[#743B45] hover:text-[#55232D] cursor-pointer">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Order Summary & Coupon --}}
                <div class="lg:col-span-4 bg-[#E5D9C5] border border-[#302621]/20 p-7 space-y-6">
                    <h2 class="font-display text-2xl uppercase pb-4 border-b border-[#302621]/15">Order Summary</h2>

                    {{-- Coupon Form --}}
                    <div>
                        <p class="text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-2">Privilege / Discount Code</p>
                        @if ($cart->coupon)
                            <div class="flex items-center justify-between bg-[#D2C1A7] border border-[#55232D]/40 px-4 py-3 text-xs">
                                <span class="tracking-[0.14em] uppercase font-semibold">{{ $cart->coupon->code }}</span>
                                <form action="{{ route('cart.coupon.remove') }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-[10px] tracking-[0.16em] uppercase text-[#743B45] underline cursor-pointer">Remove</button>
                                </form>
                            </div>
                        @else
                            <form action="{{ route('cart.coupon.apply') }}" method="POST" class="flex border border-[#302621]/30">
                                @csrf
                                <input type="text" name="code" placeholder="ENTER CODE (E.G. UNDEFINED15)"
                                       class="flex-1 bg-[#D2C1A7]/40 px-3.5 py-2.5 text-[11px] tracking-[0.12em] uppercase focus:outline-none">
                                <button type="submit" class="bg-[#302621] hover:bg-[#55232D] text-[#E5D9C5] text-[10px] tracking-[0.18em] uppercase px-4 transition cursor-pointer">
                                    Apply
                                </button>
                            </form>
                        @endif
                    </div>

                    <div class="space-y-3 text-xs pt-2 border-t border-[#302621]/15">
                        <div class="flex justify-between">
                            <span class="text-[#743B45] uppercase tracking-[0.14em]">Subtotal</span>
                            <span class="font-medium">${{ number_format($subtotal, 2) }}</span>
                        </div>

                        @if ($discount > 0)
                            <div class="flex justify-between text-[#55232D]">
                                <span class="uppercase tracking-[0.14em]">Privilege Discount</span>
                                <span>−${{ number_format($discount, 2) }}</span>
                            </div>
                        @endif

                        <div class="flex justify-between">
                            <span class="text-[#743B45] uppercase tracking-[0.14em]">Estimated Shipping</span>
                            <span>{{ $shipping > 0 ? '$' . number_format($shipping, 2) : 'Complimentary' }}</span>
                        </div>
                        <p class="text-[10px] text-[#743B45]">Complimentary standard shipping on orders over $250.</p>
                    </div>

                    <div class="pt-4 border-t border-[#302621]/25 flex justify-between items-baseline">
                        <span class="text-xs uppercase tracking-[0.2em] font-semibold">Grand Total</span>
                        <span class="font-display text-3xl font-semibold">${{ number_format($grandTotal, 2) }}</span>
                    </div>

                    <a href="{{ route('checkout.index') }}"
                       class="block w-full text-center bg-[#55232D] hover:bg-[#302621] text-[#E5D9C5] text-[11px] tracking-[0.22em] uppercase py-4 transition">
                        Proceed to Checkout
                    </a>
                </div>
            </div>
        @endif
    </div>
@endsection
