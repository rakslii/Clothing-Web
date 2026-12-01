@props(['product', 'aspect' => 'aspect-[3/4]'])

@php
    $primaryImage = $product->primary_image_url;
    $secondaryImage = $product->secondary_image_url;
    $colors = $product->availableColors();
    $defaultVariant = $product->variants->where('is_active', true)->where('stock', '>', 0)->first();
@endphp

<article class="group flex flex-col">
    <div class="relative {{ $aspect }} bg-[#E5D9C5] overflow-hidden border border-[#302621]/15 editorial-image-frame">
        <a href="{{ route('shop.show', $product->slug) }}" class="block w-full h-full relative">
            <img src="{{ $primaryImage }}" alt="{{ $product->name }}"
                 class="primary-img w-full h-full object-cover object-center">
            @if ($secondaryImage !== $primaryImage)
                <img src="{{ $secondaryImage }}" alt="{{ $product->name }} alternate"
                     class="absolute inset-0 w-full h-full object-cover object-center opacity-0 group-hover:opacity-100 transition-opacity duration-500">
            @endif
        </a>

        {{-- Badges --}}
        <div class="absolute top-3 left-3 flex flex-col gap-1.5 pointer-events-none">
            @if ($product->is_limited_edition)
                <span class="bg-[#55232D] text-[#E5D9C5] text-[9px] tracking-[0.22em] uppercase px-2.5 py-1">Limited</span>
            @elseif ($product->is_new_arrival)
                <span class="bg-[#302621] text-[#E5D9C5] text-[9px] tracking-[0.22em] uppercase px-2.5 py-1">New Arrival</span>
            @elseif ($product->is_best_seller)
                <span class="bg-[#E5D9C5] text-[#302621] border border-[#302621]/20 text-[9px] tracking-[0.22em] uppercase px-2.5 py-1">Archive Staple</span>
            @endif
        </div>

        {{-- Quick Add Bar --}}
        @if ($defaultVariant)
            <div class="absolute inset-x-3 bottom-3 translate-y-2 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-300">
                <form action="{{ route('cart.add') }}" method="POST" data-ajax-cart>
                    @csrf
                    <input type="hidden" name="variant_id" value="{{ $defaultVariant->id }}">
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit"
                            class="w-full bg-[#55232D] hover:bg-[#302621] text-[#E5D9C5] text-[10px] tracking-[0.2em] uppercase py-2.5 px-3 transition cursor-pointer flex items-center justify-center gap-2">
                        <span>Quick Add — {{ $defaultVariant->size }}</span>
                    </button>
                </form>
            </div>
        @else
            <div class="absolute inset-x-3 bottom-3">
                <span class="block w-full text-center bg-[#302621]/85 text-[#E5D9C5] text-[10px] tracking-[0.2em] uppercase py-2">Sold Out</span>
            </div>
        @endif
    </div>

    <div class="pt-4 flex items-start justify-between gap-3">
        <div>
            <p class="text-[10px] tracking-[0.2em] uppercase text-[#743B45]">{{ $product->category->name ?? 'Archive' }}</p>
            <h3 class="font-display text-lg leading-snug tracking-[0.04em] uppercase mt-0.5">
                <a href="{{ route('shop.show', $product->slug) }}" class="hover:text-[#55232D] transition">{{ $product->name }}</a>
            </h3>
            @if ($colors->isNotEmpty())
                <div class="flex items-center gap-2 mt-2">
                    @foreach ($colors as $color)
                        <span class="inline-block w-3 h-3 rounded-full border border-[#302621]/30"
                              style="background-color: {{ $color['hex'] }}"
                              title="{{ $color['name'] }}"></span>
                    @endforeach
                    <span class="text-[10px] text-[#743B45] tracking-[0.1em] uppercase">{{ $colors->pluck('name')->implode(' / ') }}</span>
                </div>
            @endif
        </div>
        <div class="text-right shrink-0">
            <p class="text-sm font-medium tracking-wide">${{ number_format((float) $product->price, 0) }}</p>
            @if ($product->compare_at_price)
                <p class="text-[11px] text-[#743B45] line-through">${{ number_format((float) $product->compare_at_price, 0) }}</p>
            @endif
        </div>
    </div>
</article>
