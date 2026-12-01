@extends('layouts.app')

@section('title', 'MY ACCOUNT — VOID DEPT.')

@section('content')
    <div class="max-w-[1440px] mx-auto px-5 md:px-10 py-14 md:py-20">
        <div class="pb-8 border-b border-[#302621]/20 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <p class="text-[10px] tracking-[0.26em] uppercase text-[#743B45]">Member Dossier</p>
                <h1 class="font-display text-4xl sm:text-6xl uppercase mt-1">{{ $user->name }}</h1>
            </div>

            <div class="flex items-center gap-4">
                @if ($user->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="bg-[#55232D] text-[#E5D9C5] text-[11px] tracking-[0.2em] uppercase px-5 py-3">
                        Admin Backoffice
                    </a>
                @endif
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="border border-[#302621] hover:bg-[#302621] hover:text-[#E5D9C5] text-[11px] tracking-[0.2em] uppercase px-5 py-3 transition cursor-pointer">
                        Sign Out
                    </button>
                </form>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 mt-10">
            {{-- Left: Profile & Addresses --}}
            <div class="lg:col-span-5 space-y-10">
                <div class="bg-[#E5D9C5] border border-[#302621]/20 p-6 sm:p-8 space-y-5">
                    <h2 class="font-display text-2xl uppercase pb-3 border-b border-[#302621]/15">Profile Details</h2>
                    <form action="{{ route('account.profile.update') }}" method="POST" class="space-y-4">
                        @csrf
                        @method('PATCH')
                        <div>
                            <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-1">Full Name</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                                   class="w-full bg-[#D2C1A7]/40 border border-[#302621]/25 px-3.5 py-2.5 text-xs focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-1">Email</label>
                            <input type="email" value="{{ $user->email }}" disabled
                                   class="w-full bg-[#D2C1A7]/20 border border-[#302621]/15 px-3.5 py-2.5 text-xs text-[#743B45]">
                        </div>
                        <div>
                            <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-1">Phone</label>
                            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                                   class="w-full bg-[#D2C1A7]/40 border border-[#302621]/25 px-3.5 py-2.5 text-xs focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-1">New Password (Leave blank to keep current)</label>
                            <input type="password" name="new_password"
                                   class="w-full bg-[#D2C1A7]/40 border border-[#302621]/25 px-3.5 py-2.5 text-xs focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-1">Confirm New Password</label>
                            <input type="password" name="new_password_confirmation"
                                   class="w-full bg-[#D2C1A7]/40 border border-[#302621]/25 px-3.5 py-2.5 text-xs focus:outline-none">
                        </div>
                        <button type="submit" class="w-full bg-[#55232D] hover:bg-[#302621] text-[#E5D9C5] text-[11px] tracking-[0.2em] uppercase py-3.5 transition cursor-pointer">
                            Save Profile
                        </button>
                    </form>
                </div>

                {{-- Saved Addresses --}}
                <div class="bg-[#E5D9C5] border border-[#302621]/20 p-6 sm:p-8 space-y-6">
                    <h2 class="font-display text-2xl uppercase pb-3 border-b border-[#302621]/15">Address Book</h2>

                    @if ($user->addresses->isNotEmpty())
                        <div class="space-y-3">
                            @foreach ($user->addresses as $addr)
                                <div class="p-4 border border-[#302621]/20 bg-[#D2C1A7]/35 flex items-start justify-between gap-4 text-xs">
                                    <div>
                                        <p class="text-[10px] tracking-[0.18em] uppercase font-semibold text-[#55232D]">
                                            {{ $addr->label }} @if($addr->is_default) &bull; DEFAULT @endif
                                        </p>
                                        <p class="font-medium mt-1">{{ $addr->recipient_name }}</p>
                                        <p class="text-[#743B45]">{{ $addr->street_address }}, {{ $addr->city }} {{ $addr->postal_code }}</p>
                                        <p class="text-[#743B45]">{{ $addr->country }} &bull; {{ $addr->phone }}</p>
                                    </div>
                                    <div class="flex flex-col items-end gap-2 text-[10px] uppercase tracking-[0.14em]">
                                        @if (! $addr->is_default)
                                            <form action="{{ route('account.addresses.default', $addr) }}" method="POST">
                                                @csrf @method('PATCH')
                                                <button type="submit" class="underline cursor-pointer">Set Default</button>
                                            </form>
                                        @endif
                                        <form action="{{ route('account.addresses.destroy', $addr) }}" method="POST">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-[#743B45] hover:text-[#55232D] underline cursor-pointer">Remove</button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <form action="{{ route('account.addresses.store') }}" method="POST" class="space-y-3 pt-4 border-t border-[#302621]/15">
                        @csrf
                        <p class="text-[10px] tracking-[0.2em] uppercase text-[#743B45]">Add New Address</p>
                        <div class="grid grid-cols-2 gap-3">
                            <input type="text" name="label" placeholder="Label (e.g. Studio)" required class="bg-[#D2C1A7]/40 border border-[#302621]/25 px-3 py-2 text-xs">
                            <input type="text" name="recipient_name" placeholder="Recipient Name" required class="bg-[#D2C1A7]/40 border border-[#302621]/25 px-3 py-2 text-xs">
                            <input type="text" name="phone" placeholder="Phone" required class="bg-[#D2C1A7]/40 border border-[#302621]/25 px-3 py-2 text-xs">
                            <input type="text" name="city" placeholder="City" required class="bg-[#D2C1A7]/40 border border-[#302621]/25 px-3 py-2 text-xs">
                            <input type="text" name="street_address" placeholder="Street Address" required class="col-span-2 bg-[#D2C1A7]/40 border border-[#302621]/25 px-3 py-2 text-xs">
                            <input type="text" name="postal_code" placeholder="Postal Code" required class="bg-[#D2C1A7]/40 border border-[#302621]/25 px-3 py-2 text-xs">
                            <input type="text" name="country" value="Indonesia" required class="bg-[#D2C1A7]/40 border border-[#302621]/25 px-3 py-2 text-xs">
                        </div>
                        <button type="submit" class="w-full bg-[#302621] hover:bg-[#55232D] text-[#E5D9C5] text-[10px] tracking-[0.2em] uppercase py-3 transition cursor-pointer">
                            Save Address
                        </button>
                    </form>
                </div>
            </div>

            {{-- Right: Order History --}}
            <div class="lg:col-span-7">
                <h2 class="font-display text-3xl uppercase pb-4 border-b border-[#302621]/20">Order History</h2>

                @if ($user->orders->isEmpty())
                    <div class="mt-6 bg-[#E5D9C5]/60 border border-[#302621]/15 p-12 text-center space-y-4">
                        <p class="font-display text-2xl uppercase">No Orders Placed Yet</p>
                        <a href="{{ route('shop.index') }}" class="inline-block bg-[#55232D] text-[#E5D9C5] text-[10px] tracking-[0.2em] uppercase px-6 py-3">
                            Browse Archive
                        </a>
                    </div>
                @else
                    <div class="mt-6 space-y-4">
                        @foreach ($user->orders as $order)
                            <div class="bg-[#E5D9C5] border border-[#302621]/20 p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                <div class="space-y-1">
                                    <div class="flex items-center gap-3">
                                        <span class="text-xs font-semibold tracking-[0.14em] uppercase">{{ $order->order_number }}</span>
                                        <span class="bg-[#55232D] text-[#E5D9C5] text-[9px] tracking-[0.2em] uppercase px-2.5 py-0.5">{{ $order->status }}</span>
                                    </div>
                                    <p class="text-[11px] text-[#743B45]">
                                        Placed {{ $order->placed_at->format('M d, Y') }} &bull; {{ $order->items->sum('quantity') }} item(s)
                                    </p>
                                </div>
                                <div class="flex items-center gap-6">
                                    <span class="font-display text-2xl font-semibold">${{ number_format((float) $order->grand_total, 2) }}</span>
                                    <a href="{{ route('account.orders.show', $order->order_number) }}"
                                       class="border border-[#302621] hover:bg-[#302621] hover:text-[#E5D9C5] text-[10px] tracking-[0.18em] uppercase px-4 py-2.5 transition">
                                        Inspect
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
