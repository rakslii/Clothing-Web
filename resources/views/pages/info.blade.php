@extends('layouts.app')

@section('title', $title . ' — VOID DEPT.')

@section('content')
    <div class="max-w-4xl mx-auto px-5 md:px-10 py-16 md:py-24">
        <p class="text-[10px] tracking-[0.26em] uppercase text-[#743B45] mb-3">{{ $eyebrow }}</p>
        <h1 class="font-display text-4xl sm:text-6xl uppercase tracking-[0.03em] pb-8 border-b border-[#302621]/20">
            {{ $title }}
        </h1>

        <div class="mt-12 space-y-10">
            @foreach ($sections as $section)
                <div class="grid grid-cols-1 md:grid-cols-12 gap-4 pb-8 border-b border-[#302621]/15">
                    <h2 class="md:col-span-4 font-display text-2xl uppercase text-[#55232D]">{{ $section['heading'] }}</h2>
                    <p class="md:col-span-8 text-sm leading-relaxed text-[#302621]/90">{{ $section['body'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
@endsection
