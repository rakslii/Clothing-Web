@extends('layouts.app')

@section('title', 'FORGOT PASSWORD — VOID DEPT.')

@section('content')
    <div class="max-w-md mx-auto px-5 py-20 md:py-28">
        <div class="bg-[#E5D9C5] border border-[#302621]/20 p-8 sm:p-10 space-y-8">
            <div class="text-center space-y-2 pb-6 border-b border-[#302621]/15">
                <p class="text-[10px] tracking-[0.26em] uppercase text-[#743B45]">Account Recovery</p>
                <h1 class="font-display text-4xl uppercase">Reset Password</h1>
            </div>

            @if (session('status'))
                <div class="bg-[#D2C1A7] border-l-4 border-[#55232D] p-4 text-xs space-y-2">
                    <p>{{ session('status') }}</p>
                    @if (session('dev_reset_url'))
                        <a href="{{ session('dev_reset_url') }}" class="block underline font-semibold text-[#55232D] break-all">
                            Open Local Reset Link
                        </a>
                    @endif
                </div>
            @endif

            <form action="{{ route('password.email') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-[10px] tracking-[0.2em] uppercase text-[#743B45] mb-1.5">Registered Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           class="w-full bg-[#D2C1A7]/40 border border-[#302621]/25 px-4 py-3 text-xs focus:outline-none focus:border-[#55232D]">
                </div>

                <button type="submit"
                        class="w-full bg-[#55232D] hover:bg-[#302621] text-[#E5D9C5] text-[11px] tracking-[0.24em] uppercase py-4 transition cursor-pointer">
                    Send Reset Link
                </button>
            </form>

            <div class="pt-4 text-center">
                <a href="{{ route('login') }}" class="text-xs text-[#743B45] underline underline-offset-4">Back to Sign In</a>
            </div>
        </div>
    </div>
@endsection
