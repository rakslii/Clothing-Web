@extends('layouts.app')

@section('title', 'ABOUT — VOID DEPT.')

@section('content')
    <section class="bg-[#E5D9C5] border-b border-[#302621]/15 py-20 md:py-28">
        <div class="max-w-[1440px] mx-auto px-5 md:px-10 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-7 space-y-6">
                <p class="text-[10px] tracking-[0.28em] uppercase text-[#743B45]">Label Identity // Est. 2024</p>
                <h1 class="font-display text-5xl sm:text-7xl uppercase leading-[0.95]">
                    NOT MADE<br>TO <span class="italic text-[#55232D]">BELONG.</span>
                </h1>
                <p class="text-sm sm:text-base leading-relaxed text-[#302621]/85 max-w-xl">
                    VOID DEPT. operates in the quiet margin between independent European atelier craft and underground streetwear culture. We reject disposable trends in favor of tactile weight, pigment-dyed surfaces, and silhouettes that age with character.
                </p>
            </div>
            <div class="lg:col-span-5 aspect-[4/5] bg-[#302621] overflow-hidden border border-[#302621]/20">
                <img src="{{ asset('images/editorial/hero-campaign.png') }}" alt="VOID DEPT. Studio" class="w-full h-full object-cover">
            </div>
        </div>
    </section>

    <section class="max-w-[1440px] mx-auto px-5 md:px-10 py-20 grid grid-cols-1 md:grid-cols-3 gap-10">
        <div class="border-t border-[#302621]/25 pt-6 space-y-3">
            <span class="text-[10px] tracking-[0.24em] uppercase text-[#743B45]">01 // Materiality</span>
            <h2 class="font-display text-2xl uppercase">Heavyweight Textiles</h2>
            <p class="text-xs leading-relaxed text-[#743B45]">
                From 290GSM enzyme-washed jersey to 14oz waxed duck canvas and tea-dyed Japanese selvedge denim, every mill choice prioritizes longevity.
            </p>
        </div>
        <div class="border-t border-[#302621]/25 pt-6 space-y-3">
            <span class="text-[10px] tracking-[0.24em] uppercase text-[#743B45]">02 // Philosophy</span>
            <h2 class="font-display text-2xl uppercase">Small-Batch Production</h2>
            <p class="text-xs leading-relaxed text-[#743B45]">
                We produce deliberately restrained runs with zero restocks on numbered Limited Archive garments, eliminating excess and preserving rarity.
            </p>
        </div>
        <div class="border-t border-[#302621]/25 pt-6 space-y-3">
            <span class="text-[10px] tracking-[0.24em] uppercase text-[#743B45]">03 // Aesthetic</span>
            <h2 class="font-display text-2xl uppercase">An Expression of the Undefined</h2>
            <p class="text-xs leading-relaxed text-[#743B45]">
                Warm oxbloods, aged creams, and espresso shadows replace harsh digital contrasts with a timeless analog sensibility.
            </p>
        </div>
    </section>
@endsection
