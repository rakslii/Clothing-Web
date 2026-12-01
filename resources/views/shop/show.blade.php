@extends('layouts.app')

@section('title', $product->name . ' — VOID DEPT.')

@section('content')
    <div class="max-w-[1440px] mx-auto px-5 md:px-10 py-10 md:py-14">
        {{-- Breadcrumb --}}
        <nav class="text-[10px] tracking-[0.22em] uppercase text-[#743B45] mb-8 flex items-center gap-2">
            <a href="{{ route('home') }}" class="hover:text-[#302621]">Home</a>
            <span>/</span>
            <a href="{{ route('shop.index', ['category' => $product->category->slug]) }}" class="hover:text-[#302621]">{{ $product->category->name }}</a>
            <span>/</span>
            <span class="text-[#302621]">{{ $product->name }}</span>
        </nav>

        {{-- Two-Column Editorial Layout --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-start">

            {{-- Left Column: Multi-Image Gallery --}}
            <div class="lg:col-span-7 space-y-4">
                <div class="aspect-[4/5] bg-[#E5D9C5] border border-[#302621]/15 overflow-hidden relative">
                    <img id="pdp-main-image" src="{{ $product->primary_image_url }}" alt="{{ $product->name }}"
                         class="w-full h-full object-cover object-center transition duration-500">

                    <div class="absolute top-4 left-4 flex gap-2">
                        @if ($product->is_limited_edition)
                            <span class="bg-[#55232D] text-[#E5D9C5] text-[10px] tracking-[0.2em] uppercase px-3 py-1.5">Limited Edition</span>
                        @elseif ($product->is_new_arrival)
                            <span class="bg-[#302621] text-[#E5D9C5] text-[10px] tracking-[0.2em] uppercase px-3 py-1.5">New Arrival</span>
                        @endif
                    </div>
                </div>

                @if ($product->images->count() > 1)
                    <div class="grid grid-cols-4 sm:grid-cols-5 gap-3">
                        @foreach ($product->images as $idx => $img)
                            <button type="button"
                                    onclick="document.getElementById('pdp-main-image').src='{{ $img->url }}'"
                                    class="aspect-square bg-[#E5D9C5] border border-[#302621]/20 hover:border-[#55232D] overflow-hidden cursor-pointer transition">
                                <img src="{{ $img->url }}" alt="{{ $img->alt_text ?? $product->name }}" class="w-full h-full object-cover">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Right Column: Details & Interactive Selection --}}
            <div class="lg:col-span-5 lg:sticky lg:top-28 space-y-7">
                <div class="pb-6 border-b border-[#302621]/15">
                    <p class="text-[10px] tracking-[0.24em] uppercase text-[#743B45]">
                        {{ $product->collection_name ?? 'ARCHIVE' }} // {{ $product->sku }}
                    </p>
                    <h1 class="font-display text-4xl sm:text-5xl uppercase tracking-[0.03em] leading-[1.02] mt-2">
                        {{ $product->name }}
                    </h1>
                    @if ($product->subtitle)
                        <p class="font-display italic text-lg text-[#743B45] mt-1">{{ $product->subtitle }}</p>
                    @endif

                    <div class="mt-5 flex items-baseline gap-4">
                        <span id="pdp-price" class="text-2xl font-medium tracking-wide">${{ number_format((float) $product->price, 2) }}</span>
                        @if ($product->compare_at_price)
                            <span class="text-sm text-[#743B45] line-through">${{ number_format((float) $product->compare_at_price, 2) }}</span>
                        @endif
                    </div>
                </div>

                <p class="text-sm leading-relaxed text-[#302621]/90">
                    {{ $product->description }}
                </p>

                <form id="pdp-add-form" action="{{ route('cart.add') }}" method="POST" data-ajax-cart class="space-y-6">
                    @csrf
                    <input type="hidden" name="variant_id" id="pdp-variant-id" value="">

                    {{-- Color Selection --}}
                    <div>
                        <div class="flex items-center justify-between mb-2.5">
                            <span class="text-[10px] tracking-[0.22em] uppercase text-[#743B45]">Colorway</span>
                            <span id="pdp-selected-color-label" class="text-xs uppercase tracking-[0.14em] font-medium"></span>
                        </div>
                        <div id="pdp-color-options" class="flex flex-wrap gap-3"></div>
                    </div>

                    {{-- Size Selection --}}
                    <div>
                        <div class="flex items-center justify-between mb-2.5">
                            <span class="text-[10px] tracking-[0.22em] uppercase text-[#743B45]">Size</span>
                            <button type="button" id="size-guide-open"
                                    class="text-[10px] tracking-[0.18em] uppercase text-[#55232D] underline underline-offset-4 hover:text-[#302621] cursor-pointer">
                                Size Guide
                            </button>
                        </div>
                        <div id="pdp-size-options" class="grid grid-cols-4 sm:grid-cols-5 gap-2"></div>
                        <p id="pdp-stock-status" class="mt-2.5 text-[11px] tracking-[0.14em] uppercase text-[#743B45]"></p>
                    </div>

                    {{-- Quantity & Add to Bag --}}
                    <div class="flex items-stretch gap-3 pt-2">
                        <div class="flex items-center border border-[#302621]/35 bg-[#E5D9C5]">
                            <button type="button" id="qty-minus" class="px-4 py-3.5 text-sm hover:bg-[#302621]/10 cursor-pointer">−</button>
                            <input type="number" id="pdp-quantity" name="quantity" value="1" min="1" max="10"
                                   class="w-12 text-center bg-transparent text-xs font-medium focus:outline-none">
                            <button type="button" id="qty-plus" class="px-4 py-3.5 text-sm hover:bg-[#302621]/10 cursor-pointer">+</button>
                        </div>

                        <button id="pdp-submit-btn" type="submit"
                                class="flex-1 bg-[#55232D] hover:bg-[#302621] disabled:opacity-45 text-[#E5D9C5] text-[11px] tracking-[0.24em] uppercase py-4 px-6 transition cursor-pointer">
                            Add To Bag
                        </button>
                    </div>
                </form>

                {{-- Product Information Accordion --}}
                <div class="border-t border-[#302621]/20 pt-4 divide-y divide-[#302621]/15">
                    <details open class="py-3.5 group">
                        <summary class="flex items-center justify-between cursor-pointer text-[11px] tracking-[0.2em] uppercase font-medium list-none">
                            <span>Fabric &amp; Construction</span>
                            <i data-lucide="plus" class="w-4 h-4 text-[#743B45]"></i>
                        </summary>
                        <div class="mt-3 text-xs leading-relaxed text-[#743B45] whitespace-pre-line">
                            {{ $product->details ?: 'Heavyweight natural fibers. Cut and sewn in small archival batches.' }}
                        </div>
                    </details>

                    <details class="py-3.5 group">
                        <summary class="flex items-center justify-between cursor-pointer text-[11px] tracking-[0.2em] uppercase font-medium list-none">
                            <span>Shipping &amp; Dispatch</span>
                            <i data-lucide="plus" class="w-4 h-4 text-[#743B45]"></i>
                        </summary>
                        <div class="mt-3 text-xs leading-relaxed text-[#743B45]">
                            Dispatched within 1–2 business days in protective unbleached archival packaging. Complimentary standard shipping on orders over $250.
                        </div>
                    </details>

                    <details class="py-3.5 group">
                        <summary class="flex items-center justify-between cursor-pointer text-[11px] tracking-[0.2em] uppercase font-medium list-none">
                            <span>Returns &amp; Exchanges</span>
                            <i data-lucide="plus" class="w-4 h-4 text-[#743B45]"></i>
                        </summary>
                        <div class="mt-3 text-xs leading-relaxed text-[#743B45]">
                            Unworn items with woven archive tags intact may be returned or exchanged within 14 days of receipt.
                        </div>
                    </details>
                </div>
            </div>
        </div>

        {{-- Related Products --}}
        @if ($relatedProducts->isNotEmpty())
            <section class="mt-24 pt-16 border-t border-[#302621]/15">
                <div class="flex items-end justify-between mb-10">
                    <div>
                        <p class="text-[10px] tracking-[0.24em] uppercase text-[#743B45]">Archive Pairing</p>
                        <h2 class="font-display text-3xl sm:text-4xl uppercase mt-1">Complementary Pieces</h2>
                    </div>
                    <a href="{{ route('shop.index') }}" class="text-[11px] tracking-[0.2em] uppercase underline underline-offset-4 hover:text-[#55232D]">
                        Shop All
                    </a>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                    @foreach ($relatedProducts as $related)
                        <x-product-card :product="$related" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>

    {{-- Size Guide Modal --}}
    <div id="size-guide-modal" class="fixed inset-0 z-50 hidden bg-[#302621]/80 flex items-center justify-center p-5">
        <div class="bg-[#E5D9C5] text-[#302621] border border-[#302621]/30 max-w-lg w-full p-8 relative">
            <button id="size-guide-close" type="button" class="absolute top-5 right-5 text-[#302621] hover:text-[#55232D] cursor-pointer">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
            <p class="text-[10px] tracking-[0.24em] uppercase text-[#743B45] mb-1">Garment Measurements</p>
            <h3 class="font-display text-3xl uppercase mb-6">{{ $product->name }} — Size Guide</h3>

            @php
                $guide = $product->size_guide ?? [
                    'unit' => 'cm',
                    'headers' => ['Size', 'Chest', 'Length', 'Shoulder'],
                    'rows' => [
                        ['S', '114', '69', '52'],
                        ['M', '120', '72', '55'],
                        ['L', '126', '75', '58'],
                        ['XL', '132', '78', '61'],
                    ],
                ];
            @endphp

            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left border-collapse">
                    <thead>
                        <tr class="border-b border-[#302621]/30 text-[10px] tracking-[0.2em] uppercase text-[#743B45]">
                            @foreach ($guide['headers'] as $head)
                                <th class="py-3 pr-4">{{ $head }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#302621]/15">
                        @foreach ($guide['rows'] as $row)
                            <tr>
                                @foreach ($row as $cell)
                                    <td class="py-3 pr-4">{{ $cell }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <p class="text-[11px] text-[#743B45] mt-5">All garment measurements are taken flat in {{ $guide['unit'] ?? 'cm' }}. Relaxed boxy streetwear fit.</p>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const variants = @json($variantsJson);
    const colorContainer = document.getElementById('pdp-color-options');
    const sizeContainer = document.getElementById('pdp-size-options');
    const colorLabel = document.getElementById('pdp-selected-color-label');
    const stockStatus = document.getElementById('pdp-stock-status');
    const variantIdInput = document.getElementById('pdp-variant-id');
    const priceEl = document.getElementById('pdp-price');
    const submitBtn = document.getElementById('pdp-submit-btn');
    const qtyInput = document.getElementById('pdp-quantity');

    if (!variants.length) {
        submitBtn.disabled = true;
        submitBtn.textContent = 'Currently Unavailable';
        return;
    }

    const uniqueColors = [];
    variants.forEach((v) => {
        if (!uniqueColors.some((c) => c.name === v.color_name)) {
            uniqueColors.push({ name: v.color_name, hex: v.color_hex });
        }
    });

    const firstAvailable = variants.find((v) => v.stock > 0) || variants[0];
    let selectedColor = firstAvailable.color_name;
    let selectedSize = firstAvailable.size;

    function renderColors() {
        colorContainer.innerHTML = '';
        uniqueColors.forEach((c) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            const active = c.name === selectedColor;
            btn.className = `flex items-center gap-2.5 px-3.5 py-2 border text-[11px] tracking-[0.14em] uppercase cursor-pointer transition ${
                active ? 'border-[#55232D] bg-[#E5D9C5] font-semibold' : 'border-[#302621]/25 hover:border-[#302621]'
            }`;
            btn.innerHTML = `<span class="w-3.5 h-3.5 rounded-full border border-[#302621]/30" style="background-color:${c.hex}"></span><span>${c.name}</span>`;
            btn.addEventListener('click', () => {
                selectedColor = c.name;
                const matching = variants.filter((v) => v.color_name === selectedColor);
                if (!matching.some((v) => v.size === selectedSize && v.stock > 0)) {
                    const avail = matching.find((v) => v.stock > 0) || matching[0];
                    if (avail) selectedSize = avail.size;
                }
                updateState();
            });
            colorContainer.appendChild(btn);
        });
    }

    function renderSizes() {
        sizeContainer.innerHTML = '';
        const colorVariants = variants.filter((v) => v.color_name === selectedColor);
        colorVariants.forEach((v) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            const active = v.size === selectedSize;
            const outOfStock = v.stock <= 0;
            btn.disabled = outOfStock;
            btn.className = `py-3 text-xs tracking-[0.16em] uppercase border transition ${
                outOfStock
                    ? 'border-[#302621]/15 text-[#A18B78] line-through cursor-not-allowed opacity-50'
                    : active
                        ? 'bg-[#55232D] text-[#E5D9C5] border-[#55232D] cursor-pointer'
                        : 'border-[#302621]/30 hover:border-[#302621] cursor-pointer'
            }`;
            btn.textContent = v.size;
            btn.addEventListener('click', () => {
                selectedSize = v.size;
                updateState();
            });
            sizeContainer.appendChild(btn);
        });
    }

    function updateState() {
        renderColors();
        renderSizes();
        colorLabel.textContent = selectedColor;

        const current = variants.find((v) => v.color_name === selectedColor && v.size === selectedSize);
        if (current) {
            variantIdInput.value = current.id;
            priceEl.textContent = '$' + Number(current.price).toFixed(2);
            if (current.stock > 0) {
                stockStatus.textContent = current.stock <= 5
                    ? `Low Archive Stock — Only ${current.stock} remaining (${current.sku})`
                    : `In Stock — Ready for dispatch (${current.sku})`;
                submitBtn.disabled = false;
                submitBtn.textContent = 'Add To Bag';
                qtyInput.max = current.stock;
                if (Number(qtyInput.value) > current.stock) qtyInput.value = current.stock;
            } else {
                stockStatus.textContent = 'Sold out in this combination';
                submitBtn.disabled = true;
                submitBtn.textContent = 'Sold Out';
            }
        }
    }

    document.getElementById('qty-minus')?.addEventListener('click', () => {
        qtyInput.value = Math.max(1, Number(qtyInput.value) - 1);
    });
    document.getElementById('qty-plus')?.addEventListener('click', () => {
        const max = Number(qtyInput.max || 10);
        qtyInput.value = Math.min(max, Number(qtyInput.value) + 1);
    });

    const modal = document.getElementById('size-guide-modal');
    document.getElementById('size-guide-open')?.addEventListener('click', () => modal?.classList.remove('hidden'));
    document.getElementById('size-guide-close')?.addEventListener('click', () => modal?.classList.add('hidden'));
    modal?.addEventListener('click', (e) => {
        if (e.target === modal) modal.classList.add('hidden');
    });

    updateState();
});
</script>
@endpush
