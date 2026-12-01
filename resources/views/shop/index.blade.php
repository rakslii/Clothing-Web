@extends('layouts.app')

@section('title', 'SHOP ARCHIVE — VOID DEPT.')

@section('content')
    <section class="border-b border-[#302621]/15 bg-[#E5D9C5]">
        <div class="max-w-[1440px] mx-auto px-5 md:px-10 py-14 md:py-18 flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div>
                <p class="text-[10px] tracking-[0.26em] uppercase text-[#743B45] mb-2">VOID DEPT. // CATALOG</p>
                <h1 class="font-display text-4xl sm:text-6xl uppercase tracking-[0.04em] leading-none">
                    Archive Ready-to-Wear
                </h1>
            </div>
            <p class="text-xs tracking-[0.14em] uppercase text-[#743B45]">
                Showing {{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }} of {{ $products->total() }} garments
            </p>
        </div>
    </section>

    <section class="max-w-[1440px] mx-auto px-5 md:px-10 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            {{-- Filter Sidebar --}}
            <aside class="lg:col-span-3 space-y-8">
                <form action="{{ route('shop.index') }}" method="GET" class="space-y-7 border border-[#302621]/20 bg-[#E5D9C5]/60 p-6">
                    <div class="flex items-center justify-between pb-3 border-b border-[#302621]/15">
                        <h2 class="text-[11px] tracking-[0.22em] uppercase font-semibold">Refine Archive</h2>
                        <a href="{{ route('shop.index') }}" class="text-[10px] tracking-[0.16em] uppercase text-[#743B45] underline underline-offset-4 hover:text-[#55232D]">Reset</a>
                    </div>

                    {{-- Search --}}
                    <div>
                        <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-2">Keyword</label>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search garment..."
                               class="w-full bg-[#D2C1A7]/40 border border-[#302621]/25 px-3.5 py-2.5 text-xs text-[#302621] placeholder-[#743B45]/70 focus:outline-none focus:border-[#55232D]">
                    </div>

                    {{-- Categories --}}
                    <div>
                        <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-2">Category</label>
                        <select name="category" class="w-full bg-[#D2C1A7]/40 border border-[#302621]/25 px-3.5 py-2.5 text-xs text-[#302621] focus:outline-none focus:border-[#55232D]">
                            <option value="">All Categories</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Release Tag --}}
                    <div>
                        <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-2">Edit</label>
                        <select name="tag" class="w-full bg-[#D2C1A7]/40 border border-[#302621]/25 px-3.5 py-2.5 text-xs text-[#302621] focus:outline-none focus:border-[#55232D]">
                            <option value="">All Releases</option>
                            <option value="new" @selected(request('tag') === 'new')>New Arrivals</option>
                            <option value="limited" @selected(request('tag') === 'limited')>Limited Edition</option>
                            <option value="bestseller" @selected(request('tag') === 'bestseller')>Best Sellers</option>
                        </select>
                    </div>

                    {{-- Size --}}
                    <div>
                        <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-2">Size</label>
                        <div class="grid grid-cols-5 gap-1.5">
                            @foreach ($availableSizes as $sz)
                                <label class="cursor-pointer">
                                    <input type="radio" name="size" value="{{ $sz }}" class="sr-only peer" @checked(request('size') === $sz)>
                                    <span class="block text-center py-2 text-[10px] tracking-[0.15em] uppercase border border-[#302621]/25 peer-checked:bg-[#55232D] peer-checked:text-[#E5D9C5] peer-checked:border-[#55232D] hover:border-[#302621] transition">
                                        {{ $sz }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Color --}}
                    <div>
                        <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-2">Colorway</label>
                        <select name="color" class="w-full bg-[#D2C1A7]/40 border border-[#302621]/25 px-3.5 py-2.5 text-xs text-[#302621] focus:outline-none focus:border-[#55232D]">
                            <option value="">All Colorways</option>
                            @foreach ($availableColors as $clr)
                                <option value="{{ $clr->color_name }}" @selected(request('color') === $clr->color_name)>
                                    {{ $clr->color_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Price Range --}}
                    <div>
                        <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-2">Price Range (USD)</label>
                        <div class="grid grid-cols-2 gap-2">
                            <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min" min="0"
                                   class="bg-[#D2C1A7]/40 border border-[#302621]/25 px-3 py-2 text-xs text-[#302621] focus:outline-none focus:border-[#55232D]">
                            <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max" min="0"
                                   class="bg-[#D2C1A7]/40 border border-[#302621]/25 px-3 py-2 text-xs text-[#302621] focus:outline-none focus:border-[#55232D]">
                        </div>
                    </div>

                    <input type="hidden" name="sort" value="{{ $sort }}">

                    <button type="submit"
                            class="w-full bg-[#55232D] hover:bg-[#302621] text-[#E5D9C5] text-[11px] tracking-[0.22em] uppercase py-3.5 transition cursor-pointer">
                        Apply Filters
                    </button>
                </form>
            </aside>

            {{-- Catalog Grid --}}
            <div class="lg:col-span-9">
                {{-- Top Sorting Bar --}}
                <div class="flex flex-wrap items-center justify-between gap-4 pb-6 mb-8 border-b border-[#302621]/15">
                    <div class="flex flex-wrap items-center gap-2">
                        <a href="{{ route('shop.index') }}"
                           class="px-3.5 py-1.5 text-[10px] tracking-[0.18em] uppercase border {{ !request('category') ? 'bg-[#302621] text-[#E5D9C5] border-[#302621]' : 'border-[#302621]/25 hover:border-[#302621]' }}">
                            All
                        </a>
                        @foreach ($categories as $cat)
                            <a href="{{ route('shop.index', array_merge(request()->except('page'), ['category' => $cat->slug])) }}"
                               class="px-3.5 py-1.5 text-[10px] tracking-[0.18em] uppercase border {{ request('category') === $cat->slug ? 'bg-[#302621] text-[#E5D9C5] border-[#302621]' : 'border-[#302621]/25 hover:border-[#302621]' }}">
                                {{ $cat->name }}
                            </a>
                        @endforeach
                    </div>

                    <form action="{{ route('shop.index') }}" method="GET" class="flex items-center gap-3">
                        @foreach (request()->except(['sort', 'page']) as $key => $val)
                            <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                        @endforeach
                        <label for="sort-select" class="text-[10px] tracking-[0.2em] uppercase text-[#743B45]">Sort:</label>
                        <select id="sort-select" name="sort" onchange="this.form.submit()"
                                class="bg-[#E5D9C5] border border-[#302621]/25 px-3 py-2 text-[11px] tracking-[0.14em] uppercase focus:outline-none">
                            <option value="newest" @selected($sort === 'newest')>Newest</option>
                            <option value="popularity" @selected($sort === 'popularity')>Popularity</option>
                            <option value="price_asc" @selected($sort === 'price_asc')>Price: Low to High</option>
                            <option value="price_desc" @selected($sort === 'price_desc')>Price: High to Low</option>
                        </select>
                    </form>
                </div>

                @if ($products->isEmpty())
                    <div class="border border-[#302621]/20 bg-[#E5D9C5]/60 p-16 text-center space-y-4">
                        <p class="font-display text-3xl uppercase">No Garments Found</p>
                        <p class="text-xs text-[#743B45]">Adjust your archive filters or search keyword to explore available silhouettes.</p>
                        <a href="{{ route('shop.index') }}" class="inline-block bg-[#55232D] text-[#E5D9C5] text-[11px] tracking-[0.2em] uppercase px-6 py-3">
                            Reset Catalog
                        </a>
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-x-8 gap-y-12">
                        @foreach ($products as $product)
                            <x-product-card :product="$product" />
                        @endforeach
                    </div>

                    <div class="mt-14 pt-8 border-t border-[#302621]/15">
                        {{ $products->links() }}
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
