@extends('layouts.app')

@section('title', 'SET NEW PASSWORD — VOID DEPT.')

@section('content')
    <div class="max-w-md mx-auto px-5 py-20 md:py-28">
        <div class="bg-[#E5D9C5] border border-[#302621]/20 p-8 sm:p-10 space-y-8">
            <div class="text-center space-y-2 pb-6 border-b border-[#302621]/15">
                <p class="text-[10px] tracking-[0.26em] uppercase text-[#743B45]">Account Recovery</p>
                <h1 class="font-display text-4xl uppercase">New Password</h1>
            </div>

            <form action="{{ route('password.update') }}" method="POST" class="space-y-5">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div>
                    <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-1.5">Email Address</label>
                    <input type="email" name="email" value="{{ old('email', $email) }}" required
                           class="w-full bg-[#D2C1A7]/40 border border-[#302621]/25 px-4 py-3 text-xs focus:outline-none focus:border-[#55232D]">
                </div>

                <div>
                    <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-1.5">New Password</label>
                    <input type="password" name="password" required
                           class="w-full bg-[#D2C1A7]/40 border border-[#302621]/25 px-4 py-3 text-xs focus:outline-none focus:border-[#55232D]">
                </div>

                <div>
                    <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-1.5">Confirm Password</label>
                    <input type="password" name="password_confirmation" required
                           class="w-full bg-[#D2C1A7]/40 border border-[#302621]/25 px-4 py-3 text-xs focus:outline-none focus:border-[#55232D]">
                </div>

                <button type="submit"
                        class="w-full bg-[#55232D] hover:bg-[#302621] text-[#E5D9C5] text-[11px] tracking-[0.24em] uppercase py-4 transition cursor-pointer">
                    Update Password
                </button>
            </form>
        </div>
    </div>
@endsection
