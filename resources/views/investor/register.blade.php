@extends('layouts.public')

@section('title', 'Investor Registration — ' . ($settings['brand_name'] ?? 'Brand Value'))

@section('content')
<section class="max-w-2xl mx-auto px-4 sm:px-6 py-12">
    <div class="bg-white rounded-3xl border border-slate-200 shadow-xl p-6 sm:p-10">
        <div class="text-center mb-8">
            <span class="inline-block px-3.5 py-1 rounded-full bg-navy-900 text-gold-400 text-xs font-bold uppercase tracking-wider">Investor Registration</span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-navy-900 mt-3">নতুন মেম্বার / ইনভেস্টর রেজিস্ট্রেশন</h1>
            <p class="text-sm text-slate-600 mt-1">বৈধ রেফারেল কোড, OTP ভেরিফিকেশন এবং NID ছবি দিয়ে নিরাপদ অ্যাকাউন্ট তৈরি করুন।</p>
        </div>

        <div class="mb-6 p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-950 text-xs sm:text-sm font-semibold">
            ⚠️ <strong>গুরুত্বপূর্ণ:</strong> রেফারেল কোড ছাড়া রেজিস্ট্রেশন করা যাবে না। আপনার স্পন্সরের কাছ থেকে নেওয়া বৈধ রেফারেল কোড অথবা রেফারেল লিংক ব্যবহার করুন।
        </div>

        @if($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('investor.register.submit') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <!-- Mandatory Referral Code Verification -->
            <div class="p-4 rounded-2xl bg-indigo-50 border-2 border-indigo-200 space-y-2.5">
                <label for="referral_code" class="block text-sm font-extrabold text-navy-900">১. রেফারেল কোড (বাধ্যতামূলক / Required) *</label>
                <div class="flex flex-col sm:flex-row gap-2.5">
                    <input id="referral_code" name="referral_code" type="text" required
                           value="{{ old('referral_code', $prefillRef ?? '') }}"
                           oninput="this.value = this.value.toUpperCase().trim()"
                           class="flex-1 px-4 py-3 rounded-xl border border-indigo-300 bg-white text-sm font-extrabold uppercase tracking-wider text-navy-900 focus:border-indigo-700 outline-none"
                           placeholder="e.g. BV-ADMIN01">
                    <button type="button" onclick="verifyReferralCode()"
                            class="px-5 py-3 rounded-xl bg-indigo-700 hover:bg-indigo-800 text-white font-bold text-sm shadow transition-colors shrink-0">
                        কোড যাচাই করুন
                    </button>
                </div>
                <p id="ref-feedback" class="text-xs font-bold {{ !empty($prefillSponsor) ? 'text-emerald-700' : (!empty($prefillRef) ? 'text-rose-600' : 'hidden') }}">
                    @if(!empty($prefillSponsor))
                        ✓ বৈধ রেফারেল কোড! স্পন্সর: {{ $prefillSponsor->name }} ({{ $prefillSponsor->referral_code }})
                    @elseif(!empty($prefillRef))
                        ✗ সঠিক ও সক্রিয় রেফারেল কোড পাওয়া যায়নি।
                    @endif
                </p>
            </div>

            <!-- Phone + Send OTP -->
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
                <label for="phone" class="block text-sm font-bold text-navy-900">২. মোবাইল নম্বর (বাংলাদেশি নম্বর) *</label>
                <div class="flex flex-col sm:flex-row gap-2.5">
                    <input id="phone" name="phone" type="text" required value="{{ old('phone') }}"
                           class="flex-1 px-4 py-3 rounded-xl border border-slate-300 bg-white text-sm font-semibold focus:border-navy-900 outline-none"
                           placeholder="017XXXXXXXX">
                    <button type="button" id="send-otp-btn" onclick="sendOtp()"
                            class="px-5 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm shadow transition-colors shrink-0">
                        OTP পাঠান (Send OTP)
                    </button>
                </div>
                <p id="otp-feedback" class="text-xs font-semibold hidden"></p>

                <div>
                    <label for="otp_code" class="block text-xs font-bold text-slate-700 mb-1">SMS এ পাওয়া ৬ সংখ্যার OTP কোড *</label>
                    <input id="otp_code" name="otp_code" type="text" inputmode="numeric" maxlength="6" required value="{{ old('otp_code') }}"
                           class="w-full px-4 py-3 rounded-xl border border-slate-300 bg-white text-sm font-extrabold tracking-widest focus:border-navy-900 outline-none"
                           placeholder="6-digit OTP">
                </div>
            </div>

            <!-- Name & NID -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="block text-sm font-semibold text-slate-700 mb-1.5">পূর্ণ নাম (Full Name) *</label>
                    <input id="name" name="name" type="text" required value="{{ old('name') }}"
                           class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:border-navy-900 outline-none"
                           placeholder="আপনার পূর্ণ নাম">
                </div>
                <div>
                    <label for="nid_number" class="block text-sm font-semibold text-slate-700 mb-1.5">জাতীয় পরিচয়পত্র নম্বর / NID (ঐচ্ছিক / Optional)</label>
                    <input id="nid_number" name="nid_number" type="text" inputmode="numeric" value="{{ old('nid_number') }}"
                           class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:border-navy-900 outline-none"
                           placeholder="10, 13, or 17 digits (optional)">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">ইমেইল (ঐচ্ছিক / Optional)</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}"
                           class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:border-navy-900 outline-none"
                           placeholder="you@example.com">
                </div>
                <div>
                    <label for="nid_image" class="block text-sm font-semibold text-slate-700 mb-1.5">NID ছবি (বাধ্যতামূলক / Required) *</label>
                    <input id="nid_image" name="nid_image" type="file" accept="image/*" required
                           class="w-full text-xs text-slate-600 file:mr-3 file:py-2.5 file:px-3 file:rounded-xl file:border-0 file:font-semibold file:bg-navy-900 file:text-white cursor-pointer">
                </div>
            </div>

            <!-- Password -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-700 mb-1.5">পাসওয়ার্ড (ন্যূনতম ৬ অক্ষর) *</label>
                    <input id="password" name="password" type="password" required
                           class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:border-navy-900 outline-none"
                           placeholder="••••••••">
                </div>
                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-slate-700 mb-1.5">পাসওয়ার্ড নিশ্চিত করুন *</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required
                           class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm focus:border-navy-900 outline-none"
                           placeholder="••••••••">
                </div>
            </div>

            <button type="submit" class="w-full py-3.5 rounded-xl bg-navy-900 hover:bg-navy-800 text-white font-extrabold text-sm shadow-lg transition-colors">
                রেজিস্ট্রেশন সম্পন্ন করুন (Complete Registration)
            </button>
        </form>

        <p class="text-center text-sm text-slate-600 mt-6">
            ইতিমধ্যে অ্যাকাউন্ট আছে? <a href="{{ route('investor.login') }}" class="text-navy-900 font-bold hover:underline">লগইন করুন (Sign In)</a>
        </p>
    </div>
</section>
@endsection

@push('scripts')
<script>
    let otpCooldown = 0;

    async function verifyReferralCode() {
        const input = document.getElementById('referral_code');
        const feedback = document.getElementById('ref-feedback');
        const code = (input?.value || '').trim().toUpperCase();
        if (input) input.value = code;

        feedback.classList.remove('hidden', 'text-emerald-700', 'text-rose-600');
        if (!code) {
            feedback.textContent = '✗ অনুগ্রহ করে একটি রেফারেল কোড লিখুন।';
            feedback.classList.add('text-rose-600');
            return false;
        }

        try {
            const url = @json(route('investor.check-referral')) + '?code=' + encodeURIComponent(code);
            const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
            const data = await res.json();
            feedback.textContent = (res.ok && data.valid ? '✓ ' : '✗ ') + (data.message || 'Done');
            feedback.classList.add(res.ok && data.valid ? 'text-emerald-700' : 'text-rose-600');
            return res.ok && data.valid;
        } catch (e) {
            feedback.textContent = '✗ নেটওয়ার্ক সমস্যা। আবার চেষ্টা করুন।';
            feedback.classList.add('text-rose-600');
            return false;
        }
    }

    async function sendOtp() {
        if (otpCooldown > 0) return;

        const phone = document.getElementById('phone').value.trim();
        const referralCode = document.getElementById('referral_code').value.trim().toUpperCase();
        const feedback = document.getElementById('otp-feedback');
        const btn = document.getElementById('send-otp-btn');

        feedback.classList.remove('hidden', 'text-emerald-700', 'text-rose-600');

        if (!referralCode) {
            feedback.textContent = 'OTP পাঠানোর আগে একটি বৈধ রেফারেল কোড দিন।';
            feedback.classList.add('text-rose-600');
            document.getElementById('referral_code')?.focus();
            return;
        }

        btn.disabled = true;
        btn.textContent = 'পাঠানো হচ্ছে...';

        try {
            const res = await fetch(@json(route('investor.send-otp')), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ phone, referral_code: referralCode })
            });

            const data = await res.json();
            feedback.textContent = data.message || 'Done';
            feedback.classList.add(res.ok ? 'text-emerald-700' : 'text-rose-600');

            if (res.ok) {
                otpCooldown = 60;
                const timer = setInterval(() => {
                    otpCooldown--;
                    if (otpCooldown <= 0) {
                        clearInterval(timer);
                        btn.disabled = false;
                        btn.textContent = 'আবার OTP পাঠান';
                    } else {
                        btn.textContent = `অপেক্ষা করুন (${otpCooldown}s)`;
                    }
                }, 1000);
            } else {
                btn.disabled = false;
                btn.textContent = 'OTP পাঠান (Send OTP)';
            }
        } catch (e) {
            feedback.textContent = 'Network error. Please try again.';
            feedback.classList.add('text-rose-600');
            btn.disabled = false;
            btn.textContent = 'OTP পাঠান (Send OTP)';
        }
    }
</script>
@endpush
