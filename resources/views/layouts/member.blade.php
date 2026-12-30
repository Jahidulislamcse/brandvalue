<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $memberSettings = $settings ?? \App\Models\SiteSetting::allMap();
        $brandName = $memberSettings['brand_name'] ?? 'Brand Value';
        $projectTitle = $memberSettings['project_title'] ?? 'PSP & PSH Entrepreneur Project';
        $waNumber = preg_replace('/\D+/', '', $memberSettings['whatsapp_number'] ?? '');
        $waMessage = urlencode($memberSettings['whatsapp_message'] ?? 'Hello! I am a registered member.');
        $waUrl = $waNumber ? "https://wa.me/{$waNumber}?text={$waMessage}" : '#';
        $authMember = auth()->user();
        $memberPendingPay = \App\Models\PackageRequest::where('user_id', $authMember->id)
            ->where('status', 'awaiting_payment')->count();
        $memberApproved = \App\Models\PackageRequest::where('user_id', $authMember->id)
            ->where('status', 'approved')->count();
        $memberTotalReqs = \App\Models\PackageRequest::where('user_id', $authMember->id)->count();
        $memberProfitBal = (float) \App\Models\DailyProfit::where('user_id', $authMember->id)->sum('amount');
        $memberCommBal = (float) \App\Models\ReferralCommission::where('beneficiary_id', $authMember->id)->sum('amount');
        $memberTotalEarned = $memberProfitBal + $memberCommBal;
        $memberCurrency = $memberSettings['currency_symbol'] ?? '৳';
        $memberInitials = collect(explode(' ', trim($authMember->name)))
            ->filter()
            ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
            ->take(2)
            ->implode('') ?: 'M';
    @endphp
    <title>@yield('title', 'Member Portal') — {{ $brandName }}</title>
    @if(!empty($memberSettings['site_favicon']))
        <link rel="icon" href="{{ route('media.show', $memberSettings['site_favicon']) }}">
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', '"Hind Siliguri"', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        navy: {
                            800: '#102a4e',
                            900: '#0b1d3a',
                            950: '#061124',
                        },
                        gold: {
                            400: '#fbbf24',
                            500: '#f59e0b',
                            600: '#d97706',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', 'Hind Siliguri', system-ui, sans-serif; }
        .profit-3d-scene { perspective: 1200px; }
        .profit-3d-card {
            position: relative;
            transform-style: preserve-3d;
            transition: transform 0.18s ease-out, box-shadow 0.25s ease;
            will-change: transform;
        }
        .profit-3d-card .profit-3d-glare {
            position: absolute;
            inset: 0;
            border-radius: inherit;
            pointer-events: none;
            opacity: 0;
            transition: opacity 0.25s ease;
            background: radial-gradient(circle at var(--gx, 50%) var(--gy, 50%), rgba(255, 255, 255, 0.35), transparent 55%);
        }
        .profit-3d-card:hover .profit-3d-glare { opacity: 1; }
        .profit-3d-depth { transform: translateZ(26px); }
        .profit-3d-depth-lg { transform: translateZ(42px); }

        @keyframes profitShimmer {
            0% { transform: translateX(-120%) skewX(-20deg); }
            100% { transform: translateX(220%) skewX(-20deg); }
        }
        .profit-shimmer::after {
            content: '';
            position: absolute;
            inset: 0;
            width: 45%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.22), transparent);
            animation: profitShimmer 3.8s ease-in-out infinite;
            pointer-events: none;
        }

        @keyframes growBar {
            0%, 100% { transform: scaleY(0.35); opacity: 0.7; }
            50% { transform: scaleY(1); opacity: 1; }
        }
        .growing-eq span {
            display: inline-block;
            width: 3px;
            height: 12px;
            border-radius: 999px;
            background: #6ee7b7;
            transform-origin: bottom;
            animation: growBar 1.1s ease-in-out infinite;
        }
        .growing-eq span:nth-child(2) { animation-delay: 0.18s; }
        .growing-eq span:nth-child(3) { animation-delay: 0.36s; }
        .growing-eq span:nth-child(4) { animation-delay: 0.54s; }

        @keyframes fadeUp3d {
            0% { opacity: 0; transform: translateY(18px) rotateX(10deg); }
            100% { opacity: 1; transform: translateY(0) rotateX(0deg); }
        }
        .animate-3d-enter {
            animation: fadeUp3d 0.65s cubic-bezier(0.22, 1, 0.36, 1) both;
        }
    </style>
    @stack('head')
</head>
<body class="bg-slate-100 text-slate-800 antialiased min-h-screen flex">

    <!-- Mobile Sidebar Backdrop -->
    <div id="member-sidebar-backdrop" onclick="toggleMemberSidebar(false)"
         class="fixed inset-0 z-40 bg-slate-950/60 backdrop-blur-sm hidden lg:hidden"></div>

    <!-- Sidebar -->
    <aside id="member-sidebar"
           class="fixed lg:sticky top-0 left-0 z-50 h-screen w-72 bg-gradient-to-b from-navy-950 via-navy-900 to-navy-950 text-white flex flex-col shrink-0 transform -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-in-out shadow-2xl lg:shadow-none border-r border-white/10">
        <!-- Brand Header -->
        <div class="h-16 sm:h-20 px-5 flex items-center justify-between border-b border-white/10 shrink-0">
            <a href="{{ route('investor.dashboard') }}" class="flex items-center gap-3 min-w-0">
                @if(!empty($memberSettings['site_logo']))
                    <img src="{{ route('media.show', $memberSettings['site_logo']) }}" alt="{{ $brandName }}" class="h-9 w-auto max-w-[120px] rounded-lg object-contain bg-white/10 p-0.5">
                @else
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-gold-400 to-amber-600 text-navy-950 font-extrabold flex items-center justify-center shrink-0">
                        {{ $memberSettings['logo_initials'] ?? 'BV' }}
                    </div>
                @endif
                <div class="min-w-0">
                    <div class="font-extrabold text-sm text-white truncate leading-tight">{{ $brandName }}</div>
                    <div class="text-[11px] text-gold-400 font-semibold truncate">মেম্বার পোর্টাল</div>
                </div>
            </a>
            <button type="button" onclick="toggleMemberSidebar(false)" class="lg:hidden p-1.5 rounded-lg text-slate-300 hover:bg-white/10" aria-label="Close sidebar">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <!-- Member Mini Profile Card with Direct Camera Avatar -->
        <div class="p-4 border-b border-white/10 shrink-0">
            <div class="bg-white/5 border border-white/10 rounded-2xl p-3.5 flex items-center gap-3">
                <button type="button" onclick="openCameraModal()" title="ক্যামেরা দিয়ে প্রোফাইল ছবি তুলুন"
                        class="relative w-12 h-12 rounded-xl overflow-hidden bg-emerald-500/20 border border-emerald-400/40 text-emerald-300 font-extrabold text-sm flex items-center justify-center shrink-0 group">
                    @if($authMember->profile_photo_path)
                        <img src="{{ route('media.show', $authMember->profile_photo_path) }}" alt="{{ $authMember->name }}" class="w-full h-full object-cover">
                    @else
                        <span>{{ $memberInitials }}</span>
                    @endif
                    <span class="absolute inset-x-0 bottom-0 bg-black/65 text-[9px] text-white font-bold py-0.5 text-center opacity-90 group-hover:opacity-100">📷</span>
                </button>
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-bold text-white truncate">{{ $authMember->name }}</p>
                    <p class="text-[11px] text-emerald-300 font-semibold truncate">✓ {{ $authMember->phone ?? 'Verified' }}</p>
                    <button type="button" onclick="openCameraModal()" class="text-[10px] text-gold-400 hover:underline font-bold mt-0.5">
                        ছবি তুলুন / পরিবর্তন করুন
                    </button>
                </div>
            </div>
            <div class="mt-3 px-3.5 py-2 rounded-xl bg-emerald-500/15 border border-emerald-400/25 flex items-center justify-between text-xs">
                <span class="text-emerald-200 font-semibold">মোট আয় (লাভ+কমিশন):</span>
                <span class="font-extrabold text-emerald-300">{{ $memberCurrency }}{{ number_format($memberTotalEarned, 2) }}</span>
            </div>
            @if($authMember->referral_code)
                <div class="mt-2 px-3.5 py-2 rounded-xl bg-amber-400/15 border border-amber-400/30 flex items-center justify-between text-xs">
                    <span class="text-amber-200 font-semibold">রেফারেল কোড:</span>
                    <span class="font-mono font-extrabold text-amber-300">{{ $authMember->referral_code }}</span>
                </div>
            @endif
        </div>

        <!-- Navigation -->
        <nav class="flex-1 overflow-y-auto p-4 space-y-1.5 text-sm font-medium">
            <p class="px-3 pb-1 text-[10px] font-bold uppercase tracking-widest text-slate-400">মেনু (Portal)</p>

            <a href="#overview" onclick="navigateMemberSection('overview')" data-member-nav="overview"
               class="member-nav-link flex items-center gap-3 px-3.5 py-2.5 rounded-xl bg-gold-400 text-navy-950 font-bold transition-colors">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                <span>ড্যাশবোর্ড (Overview)</span>
            </a>

            <a href="#profit-history" onclick="navigateMemberSection('profit-history')" data-member-nav="profit-history"
               class="member-nav-link flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-200 hover:bg-white/10 transition-colors">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                <span>দৈনিক লাভ ও ব্যালেন্স</span>
            </a>

            <a href="#referral-section" onclick="navigateMemberSection('referral-section')" data-member-nav="referral-section"
               class="member-nav-link flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-200 hover:bg-white/10 transition-colors">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span>আমার রেফারেল ও টিম</span>
            </a>

            <a href="#new-request" onclick="navigateMemberSection('new-request')" data-member-nav="new-request"
               class="member-nav-link flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-200 hover:bg-white/10 transition-colors">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>প্যাকেজ রিকোয়েস্ট করুন</span>
            </a>

            <a href="#my-requests" onclick="navigateMemberSection('my-requests', 'all')" data-member-nav="my-requests"
               class="member-nav-link flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-xl text-slate-200 hover:bg-white/10 transition-colors">
                <span class="flex items-center gap-3">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    <span>আমার রিকোয়েস্টসমূহ</span>
                </span>
                <span class="px-2 py-0.5 rounded-full bg-white/15 text-[11px] font-bold">{{ $memberTotalReqs }}</span>
            </a>

            <a href="#my-requests" onclick="navigateMemberSection('my-requests', 'awaiting_payment')" data-member-nav="payment-due"
               class="member-nav-link flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-xl text-slate-200 hover:bg-white/10 transition-colors">
                <span class="flex items-center gap-3">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                    <span>পেমেন্ট বাকি</span>
                </span>
                @if($memberPendingPay > 0)
                    <span class="px-2 py-0.5 rounded-full bg-amber-400 text-navy-950 text-[11px] font-extrabold animate-pulse">{{ $memberPendingPay }}</span>
                @endif
            </a>

            <a href="#my-requests" onclick="navigateMemberSection('my-requests', 'approved')" data-member-nav="receipts"
               class="member-nav-link flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-xl text-slate-200 hover:bg-white/10 transition-colors">
                <span class="flex items-center gap-3">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>অফিসিয়াল রসিদ</span>
                </span>
                @if($memberApproved > 0)
                    <span class="px-2 py-0.5 rounded-full bg-emerald-500/30 text-emerald-300 text-[11px] font-bold">{{ $memberApproved }}</span>
                @endif
            </a>

            <p class="px-3 pt-4 pb-1 text-[10px] font-bold uppercase tracking-widest text-slate-400">দ্রুত লিংক</p>

            <a href="{{ route('home') }}#packages" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-200 hover:bg-white/10 transition-colors">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                <span>সকল প্যাকেজ দেখুন</span>
            </a>

            <a href="{{ route('contact.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-200 hover:bg-white/10 transition-colors">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                <span>সাপোর্ট / যোগাযোগ</span>
            </a>

            @if($waNumber)
                <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl bg-emerald-500/15 text-emerald-300 hover:bg-emerald-500/25 border border-emerald-400/20 transition-colors">
                    <svg class="w-4 h-4 shrink-0 fill-current" viewBox="0 0 24 24"><path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.531.078-1.203.109-1.953-.125-.453-.141-1.047-.344-1.797-.672-3.141-1.359-5.188-4.547-5.344-4.75-.156-.203-1.281-1.703-1.281-3.25s.813-2.313 1.094-2.625c.281-.313.625-.391.828-.391.203 0 .422.016.609.016.188 0 .453-.078.703.531.266.641.891 2.188.969 2.344.078.156.125.344.016.547-.109.203-.156.344-.313.531-.156.188-.328.422-.469.563-.156.156-.313.328-.141.641.172.313.781 1.297 1.672 2.094 1.156 1.031 2.125 1.344 2.438 1.5.313.156.5.125.688-.078.188-.203.781-.906 1-1.219.219-.313.422-.266.703-.156.281.109 1.797.844 2.109 1 .313.156.516.234.594.359.078.125.078.734-.172 1.438z"/></svg>
                    <span>WhatsApp সহায়তা</span>
                </a>
            @endif
        </nav>

        <!-- Bottom Red Logout -->
        <div class="p-4 border-t border-white/10 space-y-2 shrink-0">
            <a href="{{ route('home') }}" class="flex items-center justify-center gap-2 px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-semibold text-slate-100 transition-colors">
                <span>মূল ওয়েবসাইটে যান</span>
                <span>&rarr;</span>
            </a>
            <form action="{{ route('investor.logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold shadow-lg shadow-rose-600/25 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    <span>লগ আউট (Logout)</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Column -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Sticky Top Header -->
        <header class="sticky top-0 z-30 h-16 sm:h-20 bg-white/95 backdrop-blur-md border-b border-slate-200 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4 shadow-sm">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" onclick="toggleMemberSidebar(true)"
                        class="lg:hidden p-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-navy-900" aria-label="Open Menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <div class="min-w-0">
                    <h1 class="text-base sm:text-xl font-extrabold text-navy-900 truncate">@yield('heading', 'ইনভেস্টর ড্যাশবোর্ড')</h1>
                    <p class="hidden sm:block text-xs text-slate-500 truncate">{{ $projectTitle }}</p>
                </div>
            </div>

            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                @if($memberPendingPay > 0)
                    <a href="#my-requests" onclick="navigateMemberSection('my-requests', 'awaiting_payment')"
                       class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-amber-100 text-amber-900 border border-amber-300 text-xs font-extrabold hover:bg-amber-200 transition-colors">
                        <span class="w-2 h-2 rounded-full bg-amber-500 animate-ping"></span>
                        <span>{{ $memberPendingPay }} টি পেমেন্ট বাকি</span>
                    </a>
                @endif

                <span class="hidden md:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-bold">
                    ✓ Phone Verified
                </span>

                @if($waNumber)
                    <a href="{{ $waUrl }}" target="_blank" rel="noopener"
                       class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition-colors">
                        WhatsApp
                    </a>
                @endif

                <form action="{{ route('investor.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-1.5 px-3.5 sm:px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold shadow-sm transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </header>

        <!-- Page Body -->
        <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
            @yield('content')
        </main>

        <!-- Compact Footer -->
        <footer class="px-4 sm:px-6 lg:px-8 py-4 border-t border-slate-200 bg-white text-center sm:text-left text-xs text-slate-500">
            {{ $memberSettings['footer_text'] ?? '© ' . date('Y') . ' ' . $brandName }}
        </footer>
    </div>

    <script>
        function toggleMemberSidebar(open) {
            const sidebar = document.getElementById('member-sidebar');
            const backdrop = document.getElementById('member-sidebar-backdrop');
            if (!sidebar || !backdrop) return;
            if (open) {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
            }
        }

        function navigateMemberSection(sectionId, filterStatus = null) {
            toggleMemberSidebar(false);
            if (filterStatus && typeof filterRequests === 'function') {
                filterRequests(filterStatus);
            }
            const el = document.getElementById(sectionId);
            if (el) {
                el.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
            // Highlight active nav item
            document.querySelectorAll('.member-nav-link').forEach(link => {
                link.classList.remove('bg-gold-400', 'text-navy-950', 'font-bold');
                link.classList.add('text-slate-200');
            });
            let activeKey = sectionId;
            if (filterStatus === 'awaiting_payment') activeKey = 'payment-due';
            if (filterStatus === 'approved') activeKey = 'receipts';
            const activeLink = document.querySelector(`[data-member-nav="${activeKey}"]`);
            if (activeLink) {
                activeLink.classList.add('bg-gold-400', 'text-navy-950', 'font-bold');
                activeLink.classList.remove('text-slate-200');
            }
        }
    </script>
    <!-- Direct Camera Profile Picture Modal -->
    <div id="camera-modal" onclick="closeCameraModal()"
         class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/80 backdrop-blur-sm p-4">
        <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl space-y-4" onclick="event.stopPropagation()">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div>
                    <h3 class="text-base font-extrabold text-navy-900">প্রোফাইল ছবি তুলুন (Direct Camera)</h3>
                    <p class="text-[11px] text-slate-500">ক্যামেরা দিয়ে সরাসরি আপনার ছবি তুলে সংরক্ষণ করুন</p>
                </div>
                <button type="button" onclick="closeCameraModal()" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold">✕</button>
            </div>

            <div id="camera-error" class="hidden p-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-xs font-semibold"></div>

            <!-- Live Video / Captured Preview Stage -->
            <div class="relative aspect-square max-w-[300px] mx-auto rounded-3xl overflow-hidden bg-navy-950 border-4 border-slate-200 shadow-inner flex items-center justify-center">
                <video id="camera-video" autoplay playsinline muted class="w-full h-full object-cover"></video>
                <img id="camera-captured-img" src="" alt="Captured" class="hidden w-full h-full object-cover">
                <canvas id="camera-canvas" class="hidden"></canvas>
                <div id="camera-placeholder" class="hidden text-center p-4 text-slate-300 text-xs">
                    ক্যামেরা চালু করা যায়নি। নিচের বাটন দিয়ে মোবাইল ক্যামেরা/গ্যালারি থেকে ছবি নির্বাচন করুন।
                </div>
            </div>

            <!-- Live Camera Controls -->
            <div id="camera-live-controls" class="flex items-center justify-center gap-2.5">
                <button type="button" onclick="switchCameraFacing()" class="px-3.5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold">
                    🔄 ক্যামেরা বদলান
                </button>
                <button type="button" onclick="captureCameraPhoto()" class="flex-1 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-extrabold shadow">
                    📸 ছবি তুলুন (Capture)
                </button>
            </div>

            <!-- Captured Preview Controls + Save Form -->
            <form id="camera-save-form" action="{{ route('investor.profile-photo') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <input type="hidden" name="profile_photo_data" id="profile-photo-data">

                <div id="camera-captured-controls" class="hidden flex items-center gap-2.5">
                    <button type="button" onclick="retakeCameraPhoto()" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold">
                        🔄 আবার তুলুন
                    </button>
                    <button type="submit" class="flex-1 py-2.5 rounded-xl bg-navy-900 hover:bg-navy-800 text-white text-sm font-extrabold shadow">
                        ✓ ছবি সংরক্ষণ করুন (Save)
                    </button>
                </div>

                <!-- Fallback for devices / HTTP environments without getUserMedia -->
                <div class="pt-3 border-t border-slate-100 space-y-2">
                    <p class="text-[11px] font-semibold text-slate-500 text-center">অথবা মোবাইল ক্যামেরা / গ্যালারি থেকে আপলোড করুন:</p>
                    <input type="file" name="profile_photo" id="fallback-photo-input" accept="image/*" capture="user"
                           onchange="submitFallbackPhoto(this)"
                           class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:font-bold file:bg-slate-800 file:text-white cursor-pointer">
                </div>
            </form>
        </div>
    </div>

    <script>
        let cameraStream = null;
        let cameraFacing = 'user';

        async function startCamera() {
            stopCameraStream();
            const video = document.getElementById('camera-video');
            const errBox = document.getElementById('camera-error');
            const placeholder = document.getElementById('camera-placeholder');
            const capturedImg = document.getElementById('camera-captured-img');
            const liveControls = document.getElementById('camera-live-controls');
            const capturedControls = document.getElementById('camera-captured-controls');

            errBox.classList.add('hidden');
            placeholder.classList.add('hidden');
            capturedImg.classList.add('hidden');
            capturedControls.classList.add('hidden');
            video.classList.remove('hidden');
            liveControls.classList.remove('hidden');
            document.getElementById('profile-photo-data').value = '';

            if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                video.classList.add('hidden');
                liveControls.classList.add('hidden');
                placeholder.classList.remove('hidden');
                errBox.textContent = 'এই ব্রাউজারে সরাসরি লাইভ ক্যামেরা সাপোর্ট করছে না (HTTPS প্রয়োজন হতে পারে)। নিচের ফাইল/ক্যামেরা বাটন ব্যবহার করুন।';
                errBox.classList.remove('hidden');
                return;
            }

            try {
                cameraStream = await navigator.mediaDevices.getUserMedia({
                    video: { facingMode: cameraFacing, width: { ideal: 720 }, height: { ideal: 720 } },
                    audio: false
                });
                video.srcObject = cameraStream;
            } catch (err) {
                video.classList.add('hidden');
                liveControls.classList.add('hidden');
                placeholder.classList.remove('hidden');
                errBox.textContent = 'ক্যামেরা পারমিশন পাওয়া যায়নি। ব্রাউজার সেটিংসে ক্যামেরা Allow করুন অথবা নিচের বাটন দিয়ে ছবি আপলোড করুন।';
                errBox.classList.remove('hidden');
            }
        }

        function stopCameraStream() {
            if (cameraStream) {
                cameraStream.getTracks().forEach(track => track.stop());
                cameraStream = null;
            }
            const video = document.getElementById('camera-video');
            if (video) video.srcObject = null;
        }

        function openCameraModal() {
            toggleMemberSidebar(false);
            const modal = document.getElementById('camera-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            startCamera();
        }

        function closeCameraModal() {
            stopCameraStream();
            const modal = document.getElementById('camera-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function switchCameraFacing() {
            cameraFacing = cameraFacing === 'user' ? 'environment' : 'user';
            startCamera();
        }

        function captureCameraPhoto() {
            const video = document.getElementById('camera-video');
            const canvas = document.getElementById('camera-canvas');
            const capturedImg = document.getElementById('camera-captured-img');
            const liveControls = document.getElementById('camera-live-controls');
            const capturedControls = document.getElementById('camera-captured-controls');

            if (!video.videoWidth || !video.videoHeight) return;

            const size = Math.min(video.videoWidth, video.videoHeight);
            const sx = (video.videoWidth - size) / 2;
            const sy = (video.videoHeight - size) / 2;
            canvas.width = 600;
            canvas.height = 600;

            const ctx = canvas.getContext('2d');
            if (cameraFacing === 'user') {
                ctx.translate(canvas.width, 0);
                ctx.scale(-1, 1);
            }
            ctx.drawImage(video, sx, sy, size, size, 0, 0, 600, 600);

            const dataUrl = canvas.toDataURL('image/jpeg', 0.88);
            document.getElementById('profile-photo-data').value = dataUrl;
            capturedImg.src = dataUrl;

            stopCameraStream();
            video.classList.add('hidden');
            liveControls.classList.add('hidden');
            capturedImg.classList.remove('hidden');
            capturedControls.classList.remove('hidden');
        }

        function retakeCameraPhoto() {
            startCamera();
        }

        function submitFallbackPhoto(input) {
            if (input.files && input.files.length > 0) {
                document.getElementById('profile-photo-data').value = '';
                document.getElementById('camera-save-form').submit();
            }
        }
    </script>

    @include('partials.whatsapp-chat')
    @include('partials.image-preview-script')
    @stack('scripts')
</body>
</html>
