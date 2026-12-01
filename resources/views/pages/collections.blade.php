@extends('layouts.app')

@section('title', 'COLLECTIONS — VOID DEPT.')

@section('content')
    <section class="bg-[#302621] text-[#E5D9C5] py-20 md:py-28 border-b border-[#A18B78]/25">
        <div class="max-w-[1440px] mx-auto px-5 md:px-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-end">
            <div class="lg:col-span-8">
                <p class="text-[10px] tracking-[0.28em] uppercase text-[#A18B78] mb-3">Seasonal Lookbook // Autumn–Winter</p>
                <h1 class="font-display text-5xl sm:text-7xl uppercase leading-[0.95]">
                    Archive Collections
                </h1>
            </div>
            <div class="lg:col-span-4">
                <p class="text-xs sm:text-sm text-[#D2C1A7]/85 leading-relaxed">
                    Each capsule explores the tension between utilitarian workwear, nocturnal tailoring, and sun-faded vintage patina.
                </p>
            </div>
        </div>
    </section>

    <div class="max-w-[1440px] mx-auto px-5 md:px-10 py-16 space-y-24">
        @foreach ($collections as $collectionName => $products)
            <section class="space-y-8">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-5 border-b border-[#302621]/20">
                    <div>
                        <p class="text-[10px] tracking-[0.24em] uppercase text-[#743B45]">Capsule</p>
                        <h2 class="font-display text-3xl sm:text-5xl uppercase mt-1">{{ $collectionName }}</h2>
                    </div>
                    <span class="text-xs tracking-[0.18em] uppercase text-[#743B45]">{{ $products->count() }} Silhouettes</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                    @foreach ($products as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>
            </section>
        @endforeach
    </div>
@endsection
