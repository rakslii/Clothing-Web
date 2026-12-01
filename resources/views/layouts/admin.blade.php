<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'VOID DEPT. — ARCHIVE ADMIN')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Manrope:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#D2C1A7] text-[#302621] font-sans antialiased min-h-screen flex flex-col lg:flex-row">

    {{-- Sidebar --}}
    <aside class="w-full lg:w-64 bg-[#302621] text-[#E5D9C5] shrink-0 flex flex-col justify-between border-b lg:border-b-0 lg:border-r border-[#A18B78]/25">
        <div>
            <div class="px-6 py-6 border-b border-[#E5D9C5]/15 flex items-center justify-between">
                <div>
                    <a href="{{ route('admin.dashboard') }}" class="font-display text-2xl tracking-[0.16em] uppercase block">VOID DEPT.</a>
                    <span class="text-[10px] tracking-[0.22em] uppercase text-[#A18B78]">Archive Backoffice</span>
                </div>
                <a href="{{ route('home') }}" title="View Storefront" class="text-[#D2C1A7] hover:text-[#E5D9C5]">
                    <i data-lucide="external-link" class="w-4 h-4"></i>
                </a>
            </div>

            <nav class="p-4 flex lg:flex-col gap-1 overflow-x-auto text-xs tracking-[0.15em] uppercase">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 whitespace-nowrap transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#55232D] text-[#E5D9C5]' : 'text-[#D2C1A7] hover:bg-[#E5D9C5]/10' }}">
                    <i data-lucide="layout-grid" class="w-4 h-4"></i>
                    <span>Overview</span>
                </a>
                <a href="{{ route('admin.products.index') }}" class="flex items-center gap-3 px-4 py-3 whitespace-nowrap transition {{ request()->routeIs('admin.products.*') ? 'bg-[#55232D] text-[#E5D9C5]' : 'text-[#D2C1A7] hover:bg-[#E5D9C5]/10' }}">
                    <i data-lucide="shirt" class="w-4 h-4"></i>
                    <span>Products</span>
                </a>
                <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-3 px-4 py-3 whitespace-nowrap transition {{ request()->routeIs('admin.categories.*') ? 'bg-[#55232D] text-[#E5D9C5]' : 'text-[#D2C1A7] hover:bg-[#E5D9C5]/10' }}">
                    <i data-lucide="layers" class="w-4 h-4"></i>
                    <span>Categories</span>
                </a>
                <a href="{{ route('admin.inventory.index') }}" class="flex items-center gap-3 px-4 py-3 whitespace-nowrap transition {{ request()->routeIs('admin.inventory.*') ? 'bg-[#55232D] text-[#E5D9C5]' : 'text-[#D2C1A7] hover:bg-[#E5D9C5]/10' }}">
                    <i data-lucide="boxes" class="w-4 h-4"></i>
                    <span>Inventory</span>
                </a>
                <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-3 px-4 py-3 whitespace-nowrap transition {{ request()->routeIs('admin.orders.*') ? 'bg-[#55232D] text-[#E5D9C5]' : 'text-[#D2C1A7] hover:bg-[#E5D9C5]/10' }}">
                    <i data-lucide="package" class="w-4 h-4"></i>
                    <span>Orders</span>
                </a>
                <a href="{{ route('admin.customers.index') }}" class="flex items-center gap-3 px-4 py-3 whitespace-nowrap transition {{ request()->routeIs('admin.customers.*') ? 'bg-[#55232D] text-[#E5D9C5]' : 'text-[#D2C1A7] hover:bg-[#E5D9C5]/10' }}">
                    <i data-lucide="users" class="w-4 h-4"></i>
                    <span>Customers</span>
                </a>
                <a href="{{ route('admin.coupons.index') }}" class="flex items-center gap-3 px-4 py-3 whitespace-nowrap transition {{ request()->routeIs('admin.coupons.*') ? 'bg-[#55232D] text-[#E5D9C5]' : 'text-[#D2C1A7] hover:bg-[#E5D9C5]/10' }}">
                    <i data-lucide="ticket-percent" class="w-4 h-4"></i>
                    <span>Coupons</span>
                </a>
            </nav>
        </div>

        <div class="p-6 border-t border-[#E5D9C5]/15 hidden lg:block">
            <p class="text-[10px] tracking-[0.18em] uppercase text-[#A18B78]">Signed in as</p>
            <p class="text-xs font-medium mt-1 truncate">{{ auth()->user()->name }}</p>
            <form method="POST" action="{{ route('logout') }}" class="mt-4">
                @csrf
                <button type="submit" class="w-full py-2 px-3 border border-[#E5D9C5]/30 text-[11px] tracking-[0.18em] uppercase hover:bg-[#55232D] hover:border-[#55232D] transition cursor-pointer">
                    Sign Out
                </button>
            </form>
        </div>
    </aside>

    {{-- Admin Content --}}
    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-[#E5D9C5] border-b border-[#302621]/15 px-6 md:px-10 py-5 flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-[10px] tracking-[0.24em] uppercase text-[#743B45]">VOID DEPT. // MANAGEMENT</p>
                <h1 class="font-display text-2xl md:text-3xl uppercase tracking-[0.06em]">@yield('page_title', 'Overview')</h1>
            </div>
            <div class="flex items-center gap-4">
                <a href="{{ route('home') }}" class="text-[11px] tracking-[0.18em] uppercase border border-[#302621]/30 px-4 py-2 hover:bg-[#302621] hover:text-[#E5D9C5] transition">
                    Return to Storefront
                </a>
            </div>
        </header>

        <main class="flex-1 p-6 md:p-10">
            <x-flash-messages />
            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
