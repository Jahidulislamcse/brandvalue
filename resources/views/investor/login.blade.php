@extends('layouts.public')

@section('title', 'Investor Sign In — ' . ($settings['brand_name'] ?? 'Brand Value'))

@section('content')
<section class="max-w-md mx-auto px-4 sm:px-6 py-16">
    <div class="bg-white rounded-3xl border border-slate-200 shadow-xl p-6 sm:p-8">
        <div class="text-center mb-6">
            <span class="inline-block px-3.5 py-1 rounded-full bg-navy-900 text-gold-400 text-xs font-bold uppercase tracking-wider">Member Portal</span>
            <h1 class="text-2xl font-extrabold text-navy-900 mt-3">ইনভেস্টর লগইন (Sign In)</h1>
            <p class="text-sm text-slate-600 mt-1">আপনার ভেরিফাইড মোবাইল নম্বর ও পাসওয়ার্ড দিয়ে লগইন করুন।</p>
        </div>

        @if($errors->any())
            <div class="mb-4 p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('investor.login.submit') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="login" class="block text-sm font-semibold text-slate-700 mb-1.5">মোবাইল নম্বর অথবা ইমেইল</label>
                <input id="login" name="login" type="text" required value="{{ old('login') }}"
                       class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:border-navy-900 outline-none"
                       placeholder="017XXXXXXXX">
            </div>
            <div>
                <label for="password" class="block text-sm font-semibold text-slate-700 mb-1.5">পাসওয়ার্ড</label>
                <input id="password" name="password" type="password" required
                       class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:border-navy-900 outline-none"
                       placeholder="••••••••">
            </div>
            <label class="inline-flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="remember" class="rounded border-slate-300">
                <span>মনে রাখুন (Remember me)</span>
            </label>
            <button type="submit" class="w-full py-3.5 rounded-xl bg-navy-900 hover:bg-navy-800 text-white font-extrabold text-sm shadow transition-colors">
                লগইন করুন (Sign In)
            </button>
        </form>

        <p class="text-center text-sm text-slate-600 mt-6">
            নতুন মেম্বার? <a href="{{ route('investor.register') }}" class="text-navy-900 font-bold hover:underline">রেজিস্ট্রেশন করুন (Register)</a>
        </p>
    </div>
</section>
@endsection
