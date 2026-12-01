@extends('layouts.app')

@section('title', 'SIGN IN — VOID DEPT.')

@section('content')
    <div class="max-w-md mx-auto px-5 py-20 md:py-28">
        <div class="bg-[#E5D9C5] border border-[#302621]/20 p-8 sm:p-10 space-y-8">
            <div class="text-center space-y-2 pb-6 border-b border-[#302621]/15">
                <p class="text-[10px] tracking-[0.26em] uppercase text-[#743B45]">Member Access</p>
                <h1 class="font-display text-4xl uppercase">Sign In</h1>
            </div>

            <form action="{{ route('login.submit') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-1.5">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                           class="w-full bg-[#D2C1A7]/40 border border-[#302621]/25 px-4 py-3 text-xs focus:outline-none focus:border-[#55232D]">
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="text-[10px] tracking-[0.2em] uppercase text-[#743B45]">Password</label>
                        <a href="{{ route('password.request') }}" class="text-[10px] tracking-[0.16em] uppercase text-[#55232D] underline underline-offset-4">
                            Forgot?
                        </a>
                    </div>
                    <input type="password" name="password" required
                           class="w-full bg-[#D2C1A7]/40 border border-[#302621]/25 px-4 py-3 text-xs focus:outline-none focus:border-[#55232D]">
                </div>

                <label class="inline-flex items-center gap-2 text-xs text-[#743B45] cursor-pointer">
                    <input type="checkbox" name="remember" class="accent-[#55232D]">
                    <span>Keep session active</span>
                </label>

                <button type="submit"
                        class="w-full bg-[#55232D] hover:bg-[#302621] text-[#E5D9C5] text-[11px] tracking-[0.24em] uppercase py-4 transition cursor-pointer">
                    Enter Archive
                </button>
            </form>

            <div class="pt-6 border-t border-[#302621]/15 text-center space-y-3">
                <p class="text-xs text-[#743B45]">New to VOID DEPT.?</p>
                <a href="{{ route('register') }}" class="inline-block border border-[#302621]/40 hover:bg-[#302621] hover:text-[#E5D9C5] text-[11px] tracking-[0.2em] uppercase px-6 py-3 transition">
                    Create Membership
                </a>
            </div>
        </div>
    </div>
@endsection
