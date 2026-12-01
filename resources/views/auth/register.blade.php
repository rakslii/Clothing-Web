@extends('layouts.app')

@section('title', 'REGISTER — VOID DEPT.')

@section('content')
    <div class="max-w-md mx-auto px-5 py-20 md:py-24">
        <div class="bg-[#E5D9C5] border border-[#302621]/20 p-8 sm:p-10 space-y-8">
            <div class="text-center space-y-2 pb-6 border-b border-[#302621]/15">
                <p class="text-[10px] tracking-[0.26em] uppercase text-[#743B45]">Archive Membership</p>
                <h1 class="font-display text-4xl uppercase">Register</h1>
            </div>

            <form action="{{ route('register.submit') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-1.5">Full Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                           class="w-full bg-[#D2C1A7]/40 border border-[#302621]/25 px-4 py-3 text-xs focus:outline-none focus:border-[#55232D]">
                </div>

                <div>
                    <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-1.5">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           class="w-full bg-[#D2C1A7]/40 border border-[#302621]/25 px-4 py-3 text-xs focus:outline-none focus:border-[#55232D]">
                </div>

                <div>
                    <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-1.5">Phone Number (Optional)</label>
                    <input type="text" name="phone" value="{{ old('phone') }}"
                           class="w-full bg-[#D2C1A7]/40 border border-[#302621]/25 px-4 py-3 text-xs focus:outline-none focus:border-[#55232D]">
                </div>

                <div>
                    <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-1.5">Password (Min. 8 characters)</label>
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
                    Create Account
                </button>
            </form>

            <div class="pt-6 border-t border-[#302621]/15 text-center">
                <a href="{{ route('login') }}" class="text-xs text-[#55232D] underline underline-offset-4">
                    Already registered? Sign In
                </a>
            </div>
        </div>
    </div>
@endsection
