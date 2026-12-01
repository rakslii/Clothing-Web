@extends('layouts.app')

@section('title', 'CHECKOUT — VOID DEPT.')

@section('content')
    <div class="max-w-[1440px] mx-auto px-5 md:px-10 py-14 md:py-20">
        <div class="pb-8 border-b border-[#302621]/20 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <p class="text-[10px] tracking-[0.26em] uppercase text-[#743B45]">Archive Dispatch</p>
                <h1 class="font-display text-4xl sm:text-6xl uppercase tracking-[0.04em] mt-1">Checkout</h1>
            </div>
            <a href="{{ route('cart.index') }}" class="text-[11px] tracking-[0.2em] uppercase underline underline-offset-4">
                Return to Bag
            </a>
        </div>

        <form action="{{ route('checkout.store') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-12 mt-10 items-start">
            @csrf

            {{-- Left Column: Customer & Shipping Form --}}
            <div class="lg:col-span-7 space-y-10">
                @if ($addresses->isNotEmpty())
                    <div class="bg-[#E5D9C5] border border-[#302621]/20 p-6 space-y-3">
                        <p class="text-[10px] tracking-[0.22em] uppercase text-[#743B45]">Saved Addresses (Click to Autofill)</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach ($addresses as $addr)
                                <button type="button"
                                        onclick="autofillAddress(@js($addr))"
                                        class="text-left p-4 border border-[#302621]/25 hover:border-[#55232D] bg-[#D2C1A7]/40 transition cursor-pointer">
                                    <p class="text-[10px] tracking-[0.18em] uppercase font-semibold text-[#55232D]">{{ $addr->label }}</p>
                                    <p class="text-xs font-medium mt-1">{{ $addr->recipient_name }}</p>
                                    <p class="text-[11px] text-[#743B45] mt-0.5">{{ $addr->street_address }}, {{ $addr->city }} {{ $addr->postal_code }}</p>
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- 01. Customer Contact --}}
                <div class="space-y-5">
                    <h2 class="font-display text-2xl uppercase pb-3 border-b border-[#302621]/15">01 // Client Information</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-1.5">Full Name *</label>
                            <input type="text" id="chk-name" name="customer_name" required
                                   value="{{ old('customer_name', auth()->user()?->name) }}"
                                   class="w-full bg-[#E5D9C5] border border-[#302621]/25 px-4 py-3 text-xs focus:outline-none focus:border-[#55232D]">
                        </div>
                        <div>
                            <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-1.5">Email Address *</label>
                            <input type="email" name="customer_email" required
                                   value="{{ old('customer_email', auth()->user()?->email) }}"
                                   class="w-full bg-[#E5D9C5] border border-[#302621]/25 px-4 py-3 text-xs focus:outline-none focus:border-[#55232D]">
                        </div>
                        <div>
                            <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-1.5">Phone Number *</label>
                            <input type="text" id="chk-phone" name="customer_phone" required
                                   value="{{ old('customer_phone', auth()->user()?->phone) }}"
                                   class="w-full bg-[#E5D9C5] border border-[#302621]/25 px-4 py-3 text-xs focus:outline-none focus:border-[#55232D]">
                        </div>
                    </div>
                </div>

                {{-- 02. Shipping Address --}}
                <div class="space-y-5">
                    <h2 class="font-display text-2xl uppercase pb-3 border-b border-[#302621]/15">02 // Shipping Destination</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-1.5">Street Address *</label>
                            <input type="text" id="chk-address" name="shipping_address" required
                                   value="{{ old('shipping_address') }}"
                                   class="w-full bg-[#E5D9C5] border border-[#302621]/25 px-4 py-3 text-xs focus:outline-none focus:border-[#55232D]">
                        </div>
                        <div>
                            <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-1.5">City *</label>
                            <input type="text" id="chk-city" name="shipping_city" required
                                   value="{{ old('shipping_city') }}"
                                   class="w-full bg-[#E5D9C5] border border-[#302621]/25 px-4 py-3 text-xs focus:outline-none focus:border-[#55232D]">
                        </div>
                        <div>
                            <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-1.5">State / Province</label>
                            <input type="text" id="chk-state" name="shipping_state"
                                   value="{{ old('shipping_state') }}"
                                   class="w-full bg-[#E5D9C5] border border-[#302621]/25 px-4 py-3 text-xs focus:outline-none focus:border-[#55232D]">
                        </div>
                        <div>
                            <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-1.5">Postal Code *</label>
                            <input type="text" id="chk-postal" name="shipping_postal_code" required
                                   value="{{ old('shipping_postal_code') }}"
                                   class="w-full bg-[#E5D9C5] border border-[#302621]/25 px-4 py-3 text-xs focus:outline-none focus:border-[#55232D]">
                        </div>
                        <div>
                            <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-1.5">Country *</label>
                            <input type="text" id="chk-country" name="shipping_country" required
                                   value="{{ old('shipping_country', 'Indonesia') }}"
                                   class="w-full bg-[#E5D9C5] border border-[#302621]/25 px-4 py-3 text-xs focus:outline-none focus:border-[#55232D]">
                        </div>
                    </div>

                    @auth
                        <label class="inline-flex items-center gap-2.5 text-xs text-[#743B45] cursor-pointer">
                            <input type="checkbox" name="save_address" value="1" class="accent-[#55232D]">
                            <span>Save this destination to my address archive</span>
                        </label>
                    @endauth
                </div>

                {{-- 03. Shipping Method --}}
                <div class="space-y-4">
                    <h2 class="font-display text-2xl uppercase pb-3 border-b border-[#302621]/15">03 // Dispatch Method</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <label class="border border-[#302621]/25 bg-[#E5D9C5] p-4 cursor-pointer flex items-start justify-between gap-3">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="shipping_method" value="standard" class="mt-1 accent-[#55232D]"
                                       @checked(old('shipping_method', 'standard') === 'standard') onchange="recalcCheckout()">
                                <div>
                                    <p class="text-xs uppercase tracking-[0.14em] font-semibold">Standard Courier</p>
                                    <p class="text-[11px] text-[#743B45] mt-1">3–6 business days with tracking</p>
                                </div>
                            </div>
                            <span class="text-xs font-semibold">{{ $subtotal >= 250 ? 'FREE' : '$12.00' }}</span>
                        </label>

                        <label class="border border-[#302621]/25 bg-[#E5D9C5] p-4 cursor-pointer flex items-start justify-between gap-3">
                            <div class="flex items-start gap-3">
                                <input type="radio" name="shipping_method" value="express" class="mt-1 accent-[#55232D]"
                                       @checked(old('shipping_method') === 'express') onchange="recalcCheckout()">
                                <div>
                                    <p class="text-xs uppercase tracking-[0.14em] font-semibold">Express Priority</p>
                                    <p class="text-[11px] text-[#743B45] mt-1">1–3 business days signature courier</p>
                                </div>
                            </div>
                            <span class="text-xs font-semibold">$25.00</span>
                        </label>
                    </div>
                </div>

                {{-- 04. Payment Method --}}
                <div class="space-y-4">
                    <h2 class="font-display text-2xl uppercase pb-3 border-b border-[#302621]/15">04 // Settlement Method</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <label class="border border-[#302621]/25 bg-[#E5D9C5] p-4 cursor-pointer flex items-start gap-3">
                            <input type="radio" name="payment_method" value="bank_transfer" class="mt-1 accent-[#55232D]"
                                   @checked(old('payment_method', 'bank_transfer') === 'bank_transfer')>
                            <div>
                                <p class="text-xs uppercase tracking-[0.14em] font-semibold">Direct Bank Transfer</p>
                                <p class="text-[11px] text-[#743B45] mt-1">Order reserved immediately. Bank wire instructions &amp; invoice code displayed upon placement.</p>
                            </div>
                        </label>

                        <label class="border border-[#302621]/25 bg-[#E5D9C5] p-4 cursor-pointer flex items-start gap-3">
                            <input type="radio" name="payment_method" value="cod" class="mt-1 accent-[#55232D]"
                                   @checked(old('payment_method') === 'cod')>
                            <div>
                                <p class="text-xs uppercase tracking-[0.14em] font-semibold">Cash on Delivery</p>
                                <p class="text-[11px] text-[#743B45] mt-1">Settle directly with our courier upon garment inspection and handover.</p>
                            </div>
                        </label>
                    </div>

                    <div>
                        <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-1.5">Order Notes (Optional)</label>
                        <textarea name="notes" rows="2" placeholder="Delivery instructions or atelier notes..."
                                  class="w-full bg-[#E5D9C5] border border-[#302621]/25 px-4 py-3 text-xs focus:outline-none focus:border-[#55232D]">{{ old('notes') }}</textarea>
                    </div>
                </div>
            </div>

            {{-- Right Column: Order Summary --}}
            <aside class="lg:col-span-5 bg-[#E5D9C5] border border-[#302621]/20 p-7 lg:sticky lg:top-28 space-y-6">
                <h2 class="font-display text-2xl uppercase pb-4 border-b border-[#302621]/15">Archive Summary</h2>

                <div class="divide-y divide-[#302621]/15 max-h-80 overflow-y-auto pr-1">
                    @foreach ($cart->items as $item)
                        <div class="py-4 flex items-center gap-4">
                            <img src="{{ $item->product->primary_image_url }}" alt="{{ $item->product->name }}" class="w-16 h-20 object-cover border border-[#302621]/15">
                            <div class="flex-1 min-w-0">
                                <p class="font-display text-base uppercase truncate">{{ $item->product->name }}</p>
                                <p class="text-[10px] tracking-[0.14em] uppercase text-[#743B45]">
                                    {{ $item->variant->color_name }} / {{ $item->variant->size }} &times; {{ $item->quantity }}
                                </p>
                            </div>
                            <span class="text-xs font-semibold">${{ number_format($item->lineTotal(), 2) }}</span>
                        </div>
                    @endforeach
                </div>

                <div>
                    <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-1.5">Discount Code</label>
                    <input type="text" name="coupon_code" value="{{ old('coupon_code', $cart->coupon?->code) }}"
                           placeholder="OPTIONAL CODE (E.G. UNDEFINED15)"
                           class="w-full bg-[#D2C1A7]/40 border border-[#302621]/25 px-4 py-2.5 text-xs uppercase tracking-[0.14em] focus:outline-none focus:border-[#55232D]">
                </div>

                <div class="space-y-3 text-xs pt-4 border-t border-[#302621]/15">
                    <div class="flex justify-between">
                        <span class="text-[#743B45] uppercase tracking-[0.14em]">Subtotal</span>
                        <span>${{ number_format($subtotal, 2) }}</span>
                    </div>
                    @if ($discount > 0)
                        <div class="flex justify-between text-[#55232D]">
                            <span class="uppercase tracking-[0.14em]">Active Bag Discount</span>
                            <span>−${{ number_format($discount, 2) }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between">
                        <span class="text-[#743B45] uppercase tracking-[0.14em]">Shipping</span>
                        <span id="chk-shipping-display">{{ $defaultShipping > 0 ? '$' . number_format($defaultShipping, 2) : 'Complimentary' }}</span>
                    </div>
                </div>

                <div class="pt-4 border-t border-[#302621]/25 flex justify-between items-baseline">
                    <span class="text-xs uppercase tracking-[0.2em] font-semibold">Total Due</span>
                    <span id="chk-total-display" class="font-display text-3xl font-semibold">
                        ${{ number_format(max(0, $subtotal - $discount + $defaultShipping), 2) }}
                    </span>
                </div>

                <button type="submit"
                        class="w-full bg-[#55232D] hover:bg-[#302621] text-[#E5D9C5] text-[11px] tracking-[0.24em] uppercase py-4 transition cursor-pointer">
                    Place Archive Order
                </button>
            </aside>
        </form>
    </div>
@endsection

@push('scripts')
<script>
function autofillAddress(addr) {
    document.getElementById('chk-name').value = addr.recipient_name || '';
    document.getElementById('chk-phone').value = addr.phone || '';
    document.getElementById('chk-address').value = addr.street_address || '';
    document.getElementById('chk-city').value = addr.city || '';
    document.getElementById('chk-state').value = addr.state_province || '';
    document.getElementById('chk-postal').value = addr.postal_code || '';
    document.getElementById('chk-country').value = addr.country || 'Indonesia';
}

function recalcCheckout() {
    const subtotal = {{ $subtotal }};
    const discount = {{ $discount }};
    const selected = document.querySelector('input[name="shipping_method"]:checked')?.value || 'standard';
    const shipping = selected === 'express' ? 25 : (subtotal >= 250 ? 0 : 12);
    const total = Math.max(0, subtotal - discount + shipping);

    document.getElementById('chk-shipping-display').textContent = shipping > 0 ? '$' + shipping.toFixed(2) : 'Complimentary';
    document.getElementById('chk-total-display').textContent = '$' + total.toFixed(2);
}
</script>
@endpush
