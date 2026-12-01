<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'VOID DEPT. — NOT MADE TO BELONG.')</title>
    <meta name="description" content="@yield('meta_description', 'VOID DEPT. — Independent contemporary streetwear label. Vintage fashion editorial aesthetics and experimental silhouettes.')">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600&family=Manrope:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="void-grain bg-[#D2C1A7] text-[#302621] font-sans antialiased min-h-screen flex flex-col">

    {{-- Announcement Bar --}}
    <div class="bg-[#302621] text-[#E5D9C5] text-[10px] sm:text-[11px] tracking-[0.22em] uppercase py-2.5 px-4 border-b border-[#A18B78]/25">
        <div class="max-w-[1440px] mx-auto flex items-center justify-between gap-4">
            <span class="hidden md:inline text-[#A18B78]">ARCHIVE 04 // AUTUMN–WINTER</span>
            <p class="mx-auto text-center">
                LIMITED DROP 04 NOW LIVE — COMPLIMENTARY PRIVILEGE CODE: <span class="text-[#D2C1A7] font-semibold">UNDEFINED15</span>
            </p>
            <span class="hidden md:inline text-[#A18B78]">WORLDWIDE DISPATCH</span>
        </div>
    </div>

    {{-- Primary Burgundy Navigation --}}
    <header id="void-navbar" class="sticky top-0 z-50 bg-[#55232D] text-[#E5D9C5] transition-all duration-300">
        <div class="max-w-[1440px] mx-auto px-5 md:px-10 h-16 md:h-20 flex items-center justify-between gap-6">

            {{-- Mobile Left Controls --}}
            <div class="flex items-center gap-3 lg:hidden">
                <button id="mobile-menu-toggle" type="button" aria-label="Open menu" class="p-1.5 text-[#E5D9C5] hover:text-[#D2C1A7] transition">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
                <button id="search-overlay-toggle-mobile" type="button" aria-label="Search archive" class="p-1.5 text-[#E5D9C5] hover:text-[#D2C1A7] transition">
                    <i data-lucide="search" class="w-4 h-4"></i>
                </button>
            </div>

            {{-- Left Desktop Links --}}
            <nav class="hidden lg:flex items-center gap-8 text-[11px] tracking-[0.2em] uppercase font-medium">
                <a href="{{ route('shop.index') }}" class="hover:text-[#D2C1A7] transition {{ request()->routeIs('shop.*') ? 'underline underline-offset-8 decoration-[#D2C1A7]' : '' }}">Shop</a>
                <a href="{{ route('collections') }}" class="hover:text-[#D2C1A7] transition {{ request()->routeIs('collections') ? 'underline underline-offset-8 decoration-[#D2C1A7]' : '' }}">Collections</a>
                <a href="{{ route('home') }}#campaign" class="hover:text-[#D2C1A7] transition">Campaign</a>
                <a href="{{ route('about') }}" class="hover:text-[#D2C1A7] transition {{ request()->routeIs('about') ? 'underline underline-offset-8 decoration-[#D2C1A7]' : '' }}">About</a>
            </nav>

            {{-- Center Brand Wordmark --}}
            <a href="{{ route('home') }}" class="font-display text-2xl sm:text-3xl tracking-[0.18em] font-semibold uppercase text-[#E5D9C5] hover:text-[#D2C1A7] transition shrink-0">
                VOID DEPT.
            </a>

            {{-- Right Utility Links --}}
            <div class="flex items-center gap-5 md:gap-7 text-[11px] tracking-[0.18em] uppercase">
                <button id="search-overlay-toggle" type="button" aria-label="Search" class="hidden lg:flex items-center gap-2 hover:text-[#D2C1A7] transition cursor-pointer">
                    <i data-lucide="search" class="w-4 h-4"></i>
                    <span>Search</span>
                </button>

                @auth
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('account.index') }}" class="flex items-center gap-2 hover:text-[#D2C1A7] transition">
                        <i data-lucide="user" class="w-4 h-4"></i>
                        <span class="hidden sm:inline">{{ auth()->user()->isAdmin() ? 'Archive Admin' : 'Account' }}</span>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="flex items-center gap-2 hover:text-[#D2C1A7] transition">
                        <i data-lucide="user" class="w-4 h-4"></i>
                        <span class="hidden sm:inline">Account</span>
                    </a>
                @endauth

                <a href="{{ route('cart.index') }}" class="flex items-center gap-2 hover:text-[#D2C1A7] transition">
                    <i data-lucide="shopping-bag" class="w-4 h-4"></i>
                    <span class="hidden sm:inline">Bag</span>
                    <span class="inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 bg-[#E5D9C5] text-[#55232D] text-[10px] font-bold tracking-normal" data-bag-count>{{ $bagCount ?? 0 }}</span>
                </a>
            </div>
        </div>
    </header>

    {{-- Mobile Navigation Drawer --}}
    <div id="mobile-nav-backdrop" class="fixed inset-0 bg-[#302621]/70 z-50 hidden transition-opacity"></div>
    <aside id="mobile-nav-drawer" class="fixed top-0 left-0 bottom-0 w-80 max-w-[85vw] bg-[#55232D] text-[#E5D9C5] z-50 -translate-x-full transition-transform duration-300 flex flex-col justify-between p-8 border-r border-[#A18B78]/25">
        <div>
            <div class="flex items-center justify-between pb-6 border-b border-[#E5D9C5]/20">
                <span class="font-display text-2xl tracking-[0.18em] uppercase">VOID DEPT.</span>
                <button id="mobile-menu-close" type="button" aria-label="Close menu" class="p-1 text-[#E5D9C5] hover:text-[#D2C1A7]">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <nav class="mt-8 flex flex-col gap-5 text-sm tracking-[0.2em] uppercase">
                <a href="{{ route('home') }}" class="hover:text-[#D2C1A7] transition">Home</a>
                <a href="{{ route('shop.index') }}" class="hover:text-[#D2C1A7] transition">Shop All</a>
                <a href="{{ route('collections') }}" class="hover:text-[#D2C1A7] transition">Collections</a>
                <a href="{{ route('home') }}#campaign" class="hover:text-[#D2C1A7] transition">Campaign</a>
                <a href="{{ route('about') }}" class="hover:text-[#D2C1A7] transition">About Label</a>
            </nav>

            @if(isset($navCategories) && $navCategories->isNotEmpty())
                <div class="mt-8 pt-6 border-t border-[#E5D9C5]/15">
                    <p class="text-[10px] tracking-[0.24em] uppercase text-[#D2C1A7]/70 mb-4">Categories</p>
                    <div class="flex flex-col gap-3 text-xs tracking-[0.16em] uppercase">
                        @foreach($navCategories as $cat)
                            <a href="{{ route('shop.index', ['category' => $cat->slug]) }}" class="text-[#E5D9C5]/85 hover:text-[#D2C1A7]">{{ $cat->name }}</a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <div class="pt-6 border-t border-[#E5D9C5]/20 flex flex-col gap-3 text-xs tracking-[0.18em] uppercase">
            @auth
                <a href="{{ route('account.index') }}" class="hover:text-[#D2C1A7]">My Account ({{ auth()->user()->name }})</a>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="text-[#D2C1A7] font-semibold">Admin Dashboard</a>
                @endif
            @else
                <a href="{{ route('login') }}" class="hover:text-[#D2C1A7]">Sign In / Register</a>
            @endauth
            <p class="text-[10px] text-[#D2C1A7]/60 tracking-[0.2em] mt-2">NOT MADE TO BELONG.</p>
        </div>
    </aside>

    {{-- Search Overlay --}}
    <div id="search-overlay" class="fixed inset-0 z-50 hidden bg-[#302621]/92 backdrop-blur-xs flex items-center justify-center p-6">
        <button id="search-overlay-close" type="button" aria-label="Close search" class="absolute top-6 right-6 md:top-10 md:right-10 text-[#E5D9C5] hover:text-[#D2C1A7] p-2 cursor-pointer">
            <i data-lucide="x" class="w-6 h-6"></i>
        </button>
        <div class="w-full max-w-2xl">
            <p class="text-[11px] tracking-[0.28em] uppercase text-[#A18B78] mb-4">Search Archive Catalog</p>
            <form action="{{ route('shop.index') }}" method="GET" class="relative border-b border-[#E5D9C5]/40 pb-3">
                <input id="search-overlay-input" type="text" name="search" value="{{ request('search') }}"
                       placeholder="Type garment, silhouette, or SKU..."
                       class="w-full bg-transparent text-[#E5D9C5] placeholder-[#A18B78]/70 font-display text-2xl sm:text-4xl focus:outline-none">
                <button type="submit" aria-label="Submit search" class="absolute right-0 bottom-3 text-[#E5D9C5] hover:text-[#D2C1A7] cursor-pointer">
                    <i data-lucide="arrow-right" class="w-6 h-6"></i>
                </button>
            </form>
            <div class="mt-6 flex flex-wrap gap-3 text-[11px] tracking-[0.18em] uppercase text-[#D2C1A7]/80">
                <span>Suggested:</span>
                <a href="{{ route('shop.index', ['search' => 'Jacket']) }}" class="underline underline-offset-4 hover:text-[#E5D9C5]">Work Jacket</a>
                <a href="{{ route('shop.index', ['search' => 'Hoodie']) }}" class="underline underline-offset-4 hover:text-[#E5D9C5]">No Signal Hoodie</a>
                <a href="{{ route('shop.index', ['search' => 'Denim']) }}" class="underline underline-offset-4 hover:text-[#E5D9C5]">Wide Leg Denim</a>
            </div>
        </div>
    </div>

    {{-- Main Content --}}
    <main class="flex-1 void-page-enter">
        <x-flash-messages />
        @yield('content')
    </main>

    {{-- Toast Notification Container --}}
    <div id="void-toast-container" class="fixed bottom-6 right-6 z-50 flex flex-col gap-2 pointer-events-none"></div>

    {{-- Editorial Footer (#302621 background, #E5D9C5 typography) --}}
    <footer class="bg-[#302621] text-[#E5D9C5] border-t border-[#A18B78]/25">
        <div class="max-w-[1440px] mx-auto px-5 md:px-10 py-16 md:py-20">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-12 pb-14 border-b border-[#E5D9C5]/15">
                <div class="md:col-span-5 space-y-5">
                    <a href="{{ route('home') }}" class="font-display text-3xl sm:text-4xl tracking-[0.18em] uppercase inline-block">
                        VOID DEPT.
                    </a>
                    <p class="font-display italic text-lg text-[#D2C1A7]">
                        "Not made to belong. An expression of the undefined."
                    </p>
                    <p class="text-xs leading-relaxed text-[#A18B78] max-w-sm">
                        Independent streetwear label crafting small-batch archival garments, deconstructed silhouettes, and pigment-dyed textures.
                    </p>
                </div>

                <div class="md:col-span-2 space-y-3">
                    <h4 class="text-[11px] tracking-[0.22em] uppercase text-[#A18B78] mb-4">Navigation</h4>
                    <ul class="space-y-2.5 text-xs tracking-[0.12em] uppercase">
                        <li><a href="{{ route('shop.index') }}" class="hover:text-[#D2C1A7] transition">Shop All</a></li>
                        <li><a href="{{ route('collections') }}" class="hover:text-[#D2C1A7] transition">Collections</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-[#D2C1A7] transition">About Label</a></li>
                        <li><a href="{{ route('home') }}#campaign" class="hover:text-[#D2C1A7] transition">Campaign 04</a></li>
                    </ul>
                </div>

                <div class="md:col-span-3 space-y-3">
                    <h4 class="text-[11px] tracking-[0.22em] uppercase text-[#A18B78] mb-4">Customer Service</h4>
                    <ul class="space-y-2.5 text-xs tracking-[0.12em] uppercase">
                        <li><a href="{{ route('info.shipping') }}" class="hover:text-[#D2C1A7] transition">Shipping Information</a></li>
                        <li><a href="{{ route('info.returns') }}" class="hover:text-[#D2C1A7] transition">Returns &amp; Exchanges</a></li>
                        <li><a href="{{ route('account.index') }}" class="hover:text-[#D2C1A7] transition">Order Tracking</a></li>
                        <li><a href="{{ route('info.contact') }}" class="hover:text-[#D2C1A7] transition">Contact Atelier</a></li>
                    </ul>
                </div>

                <div class="md:col-span-2 space-y-3">
                    <h4 class="text-[11px] tracking-[0.22em] uppercase text-[#A18B78] mb-4">Connect</h4>
                    <ul class="space-y-2.5 text-xs tracking-[0.12em] uppercase">
                        <li><a href="https://instagram.com" target="_blank" rel="noopener noreferrer" class="hover:text-[#D2C1A7] transition inline-flex items-center gap-2"><i data-lucide="instagram" class="w-3.5 h-3.5"></i> Instagram</a></li>
                        <li><a href="mailto:atelier@voiddept.com" class="hover:text-[#D2C1A7] transition">atelier@voiddept.com</a></li>
                        <li class="text-[#A18B78] pt-2">Jakarta / Antwerp</li>
                    </ul>
                </div>
            </div>

            <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-[11px] tracking-[0.18em] uppercase text-[#A18B78]">
                <p>&copy; {{ date('Y') }} VOID DEPT. ALL RIGHTS RESERVED.</p>
                <p>INDEPENDENT STREETWEAR ARCHIVE</p>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
