@extends('layouts.app')

@section('title', 'VOID DEPT. — NOT MADE TO BELONG.')

@section('content')
    {{-- B/C. Editorial Hero Section --}}
    <section class="relative bg-[#302621] text-[#E5D9C5] overflow-hidden border-b border-[#A18B78]/25">
        <div class="max-w-[1440px] mx-auto grid grid-cols-1 lg:grid-cols-12 min-h-[84vh]">
            {{-- Left Editorial Typography Column --}}
            <div class="lg:col-span-6 flex flex-col justify-between px-6 sm:px-10 lg:px-14 py-12 lg:py-16 z-10 bg-[#302621]">
                <div class="hero-reveal flex items-center justify-between text-[10px] tracking-[0.26em] uppercase text-[#A18B78]">
                    <span>ARCHIVE 04 // AUTUMN–WINTER</span>
                    <span>CAMPAIGN NO. 014</span>
                </div>

                <div class="my-12 lg:my-0 space-y-6">
                    <p class="hero-reveal font-display italic text-lg sm:text-xl text-[#D2C1A7]">
                        An expression of the undefined.
                    </p>
                    <h1 class="hero-reveal font-display text-5xl sm:text-7xl xl:text-[84px] leading-[0.92] tracking-[-0.01em] uppercase font-medium text-[#E5D9C5]">
                        NOT MADE<br>TO BELONG.
                    </h1>
                    <p class="hero-reveal text-sm text-[#D2C1A7]/85 max-w-md leading-relaxed font-light">
                        Independent streetwear sculpted from garment-dyed heavyweight cotton, waxed canvas, and deconstructed vintage tailoring. Crafted in small numbered batches.
                    </p>
                    <div class="hero-reveal pt-3 flex flex-wrap items-center gap-4">
                        <a href="{{ route('shop.index') }}"
                           class="inline-flex items-center gap-3 bg-[#55232D] hover:bg-[#743B45] text-[#E5D9C5] text-[11px] tracking-[0.22em] uppercase px-8 py-4 transition">
                            <span>Discover The Collection</span>
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                        <a href="{{ route('collections') }}"
                           class="inline-flex items-center gap-2 border border-[#E5D9C5]/35 hover:border-[#E5D9C5] text-[#E5D9C5] text-[11px] tracking-[0.22em] uppercase px-6 py-4 transition">
                            <span>Lookbook</span>
                        </a>
                    </div>
                </div>

                <div class="hero-reveal flex items-center justify-between pt-6 border-t border-[#E5D9C5]/15">
                    <div class="flex items-center gap-3 text-[10px] tracking-[0.24em] uppercase text-[#A18B78]">
                        <span class="w-6 h-10 border border-[#A18B78]/40 flex justify-center pt-1.5">
                            <span class="w-[1px] h-4 bg-[#E5D9C5] animate-scroll-line"></span>
                        </span>
                        <span>Scroll to Enter Archive</span>
                    </div>
                    <span class="text-[10px] tracking-[0.24em] uppercase text-[#D2C1A7]">EST. 2024 // JKT–ANT</span>
                </div>
            </div>

            {{-- Right Full-Bleed Fashion Photography --}}
            <div class="lg:col-span-6 relative min-h-[460px] lg:min-h-full bg-[#55232D]/30 overflow-hidden">
                <img src="{{ asset('images/editorial/hero-campaign.png') }}"
                     alt="VOID DEPT. Campaign Editorial"
                     class="w-full h-full object-cover object-center hero-reveal">
                <div class="absolute inset-0 bg-gradient-to-t from-[#302621]/60 via-transparent to-transparent pointer-events-none"></div>
                <div class="absolute bottom-6 left-6 right-6 flex items-end justify-between text-[#E5D9C5] text-[10px] tracking-[0.22em] uppercase">
                    <span>LOOK 01 // DECONSTRUCTED WORK JACKET</span>
                    <span class="hidden sm:inline">35MM ANALOG PRINT</span>
                </div>
            </div>
        </div>
    </section>

    {{-- D. Featured Collection (Asymmetrical Tabs: New Arrivals / Best Sellers / Limited Edition) --}}
    <section class="max-w-[1440px] mx-auto px-5 md:px-10 py-20 md:py-28">
        <div class="reveal-up flex flex-col md:flex-row md:items-end justify-between gap-8 pb-8 border-b border-[#302621]/20">
            <div>
                <p class="text-[11px] tracking-[0.25em] uppercase text-[#743B45] mb-3">Curated Releases</p>
                <h2 class="font-display text-4xl sm:text-5xl uppercase tracking-[0.04em] leading-none">
                    Featured Archive
                </h2>
            </div>

            <div class="flex flex-wrap items-center gap-2 sm:gap-4" role="tablist" aria-label="Collection Tabs">
                <button type="button" data-collection-tab="new"
                        class="collection-tab-btn px-5 py-2.5 text-[11px] tracking-[0.2em] uppercase border border-[#302621] bg-[#55232D] text-[#E5D9C5] transition cursor-pointer">
                    New Arrivals
                </button>
                <button type="button" data-collection-tab="best"
                        class="collection-tab-btn px-5 py-2.5 text-[11px] tracking-[0.2em] uppercase border border-[#302621]/30 text-[#302621] hover:border-[#302621] transition cursor-pointer">
                    Best Sellers
                </button>
                <button type="button" data-collection-tab="limited"
                        class="collection-tab-btn px-5 py-2.5 text-[11px] tracking-[0.2em] uppercase border border-[#302621]/30 text-[#302621] hover:border-[#302621] transition cursor-pointer">
                    Limited Edition
                </button>
            </div>
        </div>

        {{-- New Arrivals Asymmetrical Grid --}}
        <div data-collection-panel="new" class="collection-panel pt-12">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 md:gap-10 items-start">
                @foreach ($newArrivals as $index => $product)
                    @if ($index === 0)
                        <div class="md:col-span-6 reveal-up">
                            <x-product-card :product="$product" aspect="aspect-[4/5]" />
                        </div>
                    @elseif ($index === 1)
                        <div class="md:col-span-6 md:mt-16 reveal-up">
                            <x-product-card :product="$product" aspect="aspect-[4/5]" />
                        </div>
                    @else
                        <div class="md:col-span-6 reveal-up">
                            <x-product-card :product="$product" aspect="aspect-[4/5]" />
                        </div>
                    @endif
                @endforeach
            </div>
        </div>

        {{-- Best Sellers Grid --}}
        <div data-collection-panel="best" class="collection-panel hidden pt-12">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach ($bestSellers as $product)
                    <x-product-card :product="$product" aspect="aspect-[3/4]" />
                @endforeach
            </div>
        </div>

        {{-- Limited Edition Grid --}}
        <div data-collection-panel="limited" class="collection-panel hidden pt-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 md:gap-10">
                @foreach ($limitedEdition as $product)
                    <x-product-card :product="$product" aspect="aspect-[3/4]" />
                @endforeach
            </div>
        </div>

        <div class="mt-14 text-center">
            <a href="{{ route('shop.index') }}"
               class="inline-flex items-center gap-3 border border-[#302621] hover:bg-[#55232D] hover:border-[#55232D] hover:text-[#E5D9C5] text-[#302621] text-[11px] tracking-[0.22em] uppercase px-10 py-4 transition">
                <span>View Complete Catalog</span>
                <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
            </a>
        </div>
    </section>

    {{-- E. Brand Manifesto (#E5D9C5 Secondary Background) --}}
    <section class="bg-[#E5D9C5] border-y border-[#302621]/15 py-24 md:py-32">
        <div class="max-w-[1440px] mx-auto px-5 md:px-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-3 reveal-up space-y-4">
                    <p class="text-[10px] tracking-[0.26em] uppercase text-[#743B45]">02 // Label Philosophy</p>
                    <div class="w-12 h-[1px] bg-[#55232D]"></div>
                    <p class="text-xs leading-relaxed text-[#743B45]">
                        Rejecting sterile minimalism and fleeting hype cycles. Every garment bears deliberate texture, pigment wash, and weight.
                    </p>
                </div>

                <div class="lg:col-span-9 reveal-up">
                    <blockquote class="font-display text-3xl sm:text-5xl md:text-6xl leading-[1.08] tracking-[-0.01em] text-[#302621]">
                        WE DESIGN FOR THE SPACE BETWEEN
                        <span class="italic text-[#55232D]">MEMORY</span> AND
                        <span class="italic text-[#55232D]">REBELLION</span> —
                        GARMENTS AGED BEFORE THEY ARE WORN, CUT FOR THOSE WHO REFUSE UNIFORMITY.
                    </blockquote>
                    <div class="mt-10 flex flex-wrap items-center justify-between gap-6 pt-8 border-t border-[#302621]/15">
                        <p class="text-[11px] tracking-[0.22em] uppercase text-[#743B45]">
                            VOID DEPT. — ARCHIVAL STREETWEAR ATELIER
                        </p>
                        <a href="{{ route('about') }}" class="text-[11px] tracking-[0.2em] uppercase text-[#55232D] underline underline-offset-8 hover:text-[#302621] transition">
                            Read Full Manifesto
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- F. Campaign Section --}}
    <section id="campaign" class="relative bg-[#302621] text-[#E5D9C5] overflow-hidden">
        <div class="relative min-h-[75vh] flex items-end">
            <img src="{{ asset('images/editorial/campaign-banner.png') }}"
                 alt="VOID DEPT. Campaign 04 — An Expression of the Undefined"
                 class="campaign-parallax absolute inset-0 w-full h-full object-cover object-center opacity-75">
            <div class="absolute inset-0 bg-gradient-to-t from-[#302621] via-[#302621]/45 to-transparent"></div>

            <div class="relative z-10 max-w-[1440px] w-full mx-auto px-5 md:px-10 py-16 md:py-24 grid grid-cols-1 lg:grid-cols-12 gap-8 items-end">
                <div class="lg:col-span-8 space-y-5 reveal-up">
                    <p class="text-[11px] tracking-[0.26em] uppercase text-[#D2C1A7]">
                        Editorial Film // Autumn–Winter 2026
                    </p>
                    <h2 class="font-display text-4xl sm:text-6xl md:text-7xl uppercase leading-[0.95] tracking-[0.02em]">
                        AN EXPRESSION<br>OF THE <span class="italic">UNDEFINED.</span>
                    </h2>
                </div>
                <div class="lg:col-span-4 space-y-6 reveal-up">
                    <p class="text-sm text-[#D2C1A7]/90 leading-relaxed font-light">
                        Photographed on medium-format analog film in brutalist concrete corridors. Sun-faded oxbloods, tea-stained denim, and raw wool silhouettes.
                    </p>
                    <a href="{{ route('collections') }}"
                       class="inline-flex items-center gap-3 bg-[#E5D9C5] hover:bg-[#D2C1A7] text-[#302621] text-[11px] tracking-[0.22em] uppercase px-8 py-4 transition font-medium">
                        <span>Explore Campaign</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Category Editorial Directory --}}
    <section class="max-w-[1440px] mx-auto px-5 md:px-10 py-20 border-b border-[#302621]/15">
        <div class="flex items-end justify-between mb-10">
            <div>
                <p class="text-[10px] tracking-[0.25em] uppercase text-[#743B45]">03 // Wardrobe Index</p>
                <h2 class="font-display text-3xl sm:text-4xl uppercase mt-1">Browse by Silhouette</h2>
            </div>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
            @foreach ($categories as $idx => $category)
                <a href="{{ route('shop.index', ['category' => $category->slug]) }}"
                   class="group border border-[#302621]/20 bg-[#E5D9C5]/60 hover:bg-[#55232D] hover:border-[#55232D] p-6 transition duration-300 flex flex-col justify-between min-h-[140px]">
                    <span class="text-[10px] tracking-[0.22em] uppercase text-[#743B45] group-hover:text-[#D2C1A7]">0{{ $idx + 1 }}</span>
                    <div>
                        <h3 class="font-display text-2xl uppercase tracking-[0.04em] group-hover:text-[#E5D9C5]">{{ $category->name }}</h3>
                        <span class="inline-flex items-center gap-1.5 text-[10px] tracking-[0.18em] uppercase text-[#743B45] group-hover:text-[#D2C1A7] mt-2">
                            Explore <i data-lucide="arrow-right" class="w-3 h-3"></i>
                        </span>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    {{-- G. Minimal Newsletter --}}
    <section class="bg-[#E5D9C5] py-20 md:py-24">
        <div class="max-w-2xl mx-auto px-5 text-center reveal-up">
            <p class="text-[10px] tracking-[0.26em] uppercase text-[#743B45] mb-3">Private Dispatch</p>
            <h2 class="font-display text-3xl sm:text-5xl uppercase tracking-[0.04em] mb-4">
                Enter The Inner Archive
            </h2>
            <p class="text-xs sm:text-sm text-[#743B45] mb-8 leading-relaxed">
                Receive early access to numbered drops, editorial zines, and private showroom appointments.
            </p>

            <form id="void-newsletter-form" action="{{ route('newsletter.subscribe') }}" method="POST"
                  class="flex flex-col sm:flex-row border border-[#302621] bg-[#D2C1A7]/40">
                @csrf
                <input type="email" name="email" required placeholder="ENTER YOUR EMAIL ADDRESS"
                       class="flex-1 bg-transparent px-5 py-4 text-xs tracking-[0.15em] uppercase placeholder-[#743B45]/70 text-[#302621] focus:outline-none">
                <button type="submit"
                        class="bg-[#55232D] hover:bg-[#302621] text-[#E5D9C5] text-[11px] tracking-[0.22em] uppercase px-8 py-4 transition cursor-pointer shrink-0">
                    Subscribe
                </button>
            </form>
            <p id="newsletter-feedback" class="hidden mt-4 text-xs tracking-[0.14em] uppercase"></p>
        </div>
    </section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const tabButtons = document.querySelectorAll('.collection-tab-btn');
    const panels = document.querySelectorAll('.collection-panel');

    tabButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const target = btn.getAttribute('data-collection-tab');

            tabButtons.forEach((b) => {
                b.classList.remove('bg-[#55232D]', 'text-[#E5D9C5]', 'border-[#302621]');
                b.classList.add('border-[#302621]/30', 'text-[#302621]');
            });
            btn.classList.add('bg-[#55232D]', 'text-[#E5D9C5]', 'border-[#302621]');
            btn.classList.remove('border-[#302621]/30', 'text-[#302621]');

            panels.forEach((panel) => {
                if (panel.getAttribute('data-collection-panel') === target) {
                    panel.classList.remove('hidden');
                } else {
                    panel.classList.add('hidden');
                }
            });
        });
    });
});
</script>
@endpush
