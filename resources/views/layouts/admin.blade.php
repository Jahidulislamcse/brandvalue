<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $siteSettings = \App\Models\SiteSetting::allMap();
        $adminPendingRequests = \App\Models\PackageRequest::whereIn('status', ['pending', 'payment_submitted'])->count();
        $adminUnreadMessages = \App\Models\ContactMessage::where('is_read', false)->count();
        $adminMembersCount = \App\Models\User::where('is_admin', false)->count();
    @endphp
    <title>@yield('title', 'Admin Panel') — {{ $siteSettings['brand_name'] ?? 'Brand Value' }}</title>
    @if(!empty($siteSettings['site_favicon']))
        <link rel="icon" href="{{ route('media.show', $siteSettings['site_favicon']) }}">
    @endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', 'Hind Siliguri', system-ui, sans-serif; }
    </style>
    @stack('head')
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen flex">

    <!-- Mobile Backdrop -->
    <div id="admin-sidebar-backdrop" onclick="toggleAdminSidebar(false)"
         class="fixed inset-0 z-40 bg-slate-950/60 backdrop-blur-sm hidden lg:hidden"></div>

    <!-- Sidebar -->
    <aside id="admin-sidebar"
           class="fixed lg:sticky top-0 left-0 z-50 h-screen w-72 bg-gradient-to-b from-[#061124] via-[#0b1d3a] to-[#061124] text-white flex flex-col shrink-0 transform -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-in-out shadow-2xl lg:shadow-none border-r border-white/10">
        <!-- Brand Header -->
        <div class="h-16 sm:h-20 px-5 border-b border-white/10 flex items-center justify-between shrink-0">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 min-w-0">
                @if(!empty($siteSettings['site_logo']))
                    <img src="{{ route('media.show', $siteSettings['site_logo']) }}" alt="{{ $siteSettings['brand_name'] ?? 'Logo' }}" class="h-9 w-auto max-w-[120px] rounded-lg object-contain bg-white/10 p-0.5">
                @else
                    <div class="w-9 h-9 rounded-xl bg-amber-400 text-[#0b1d3a] font-extrabold flex items-center justify-center shrink-0">{{ $siteSettings['logo_initials'] ?? 'BV' }}</div>
                @endif
                <div class="min-w-0">
                    <div class="font-extrabold text-sm text-white truncate leading-tight">{{ $siteSettings['brand_name'] ?? 'Admin Panel' }}</div>
                    <div class="text-[11px] text-amber-400 font-semibold">Admin Console</div>
                </div>
            </a>
            <button type="button" onclick="toggleAdminSidebar(false)" class="lg:hidden p-1.5 rounded-lg text-slate-300 hover:bg-white/10" aria-label="Close sidebar">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 overflow-y-auto p-4 space-y-1 text-sm font-medium">
            <p class="px-3 pb-1 text-[10px] font-bold uppercase tracking-widest text-slate-400">Overview</p>
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-amber-400 text-[#0b1d3a] font-bold shadow' : 'text-slate-200 hover:bg-white/10' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                <span>Dashboard</span>
            </a>

            <p class="px-3 pt-4 pb-1 text-[10px] font-bold uppercase tracking-widest text-slate-400">Investors &amp; Support</p>
            <a href="{{ route('admin.members.index') }}" class="flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.members.*') ? 'bg-amber-400 text-[#0b1d3a] font-bold shadow' : 'text-slate-200 hover:bg-white/10' }}">
                <span class="flex items-center gap-3">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span>Members (NID &amp; OTP)</span>
                </span>
                <span class="px-2 py-0.5 rounded-full text-[11px] font-bold {{ request()->routeIs('admin.members.*') ? 'bg-[#0b1d3a]/15 text-[#0b1d3a]' : 'bg-white/15 text-slate-200' }}">{{ $adminMembersCount }}</span>
            </a>

            <a href="{{ route('admin.requests.index') }}" class="flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.requests.*') ? 'bg-amber-400 text-[#0b1d3a] font-bold shadow' : 'text-slate-200 hover:bg-white/10' }}">
                <span class="flex items-center gap-3">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>Package Requests</span>
                </span>
                @if($adminPendingRequests > 0)
                    <span class="px-2 py-0.5 rounded-full text-[11px] font-extrabold {{ request()->routeIs('admin.requests.*') ? 'bg-[#0b1d3a] text-amber-400' : 'bg-amber-400 text-[#0b1d3a] animate-pulse' }}">{{ $adminPendingRequests }}</span>
                @endif
            </a>

            <a href="{{ route('admin.payment-options.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.payment-options.*') ? 'bg-amber-400 text-[#0b1d3a] font-bold shadow' : 'text-slate-200 hover:bg-white/10' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                <span>Payment Options</span>
            </a>

            <a href="{{ route('admin.profits.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.profits.*') ? 'bg-amber-400 text-[#0b1d3a] font-bold shadow' : 'text-slate-200 hover:bg-white/10' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                <span>Daily Profits</span>
            </a>

            <a href="{{ route('admin.referrals.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.referrals.*') ? 'bg-amber-400 text-[#0b1d3a] font-bold shadow' : 'text-slate-200 hover:bg-white/10' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/></svg>
                <span>Referrals &amp; Commissions</span>
            </a>

            <a href="{{ route('admin.messages.index') }}" class="flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.messages.*') ? 'bg-amber-400 text-[#0b1d3a] font-bold shadow' : 'text-slate-200 hover:bg-white/10' }}">
                <span class="flex items-center gap-3">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    <span>Messages</span>
                </span>
                @if($adminUnreadMessages > 0)
                    <span class="px-2 py-0.5 rounded-full text-[11px] font-extrabold {{ request()->routeIs('admin.messages.*') ? 'bg-[#0b1d3a] text-amber-400' : 'bg-rose-500 text-white' }}">{{ $adminUnreadMessages }}</span>
                @endif
            </a>

            <p class="px-3 pt-4 pb-1 text-[10px] font-bold uppercase tracking-widest text-slate-400">Plan Setup</p>
            <a href="{{ route('admin.slides.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.slides.*') ? 'bg-amber-400 text-[#0b1d3a] font-bold shadow' : 'text-slate-200 hover:bg-white/10' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <span>Hero Slider Banners</span>
            </a>

            <a href="{{ route('admin.companies.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.companies.*') ? 'bg-amber-400 text-[#0b1d3a] font-bold shadow' : 'text-slate-200 hover:bg-white/10' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                <span>Companies &amp; Shares</span>
            </a>

            <a href="{{ route('admin.packages.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.packages.*') ? 'bg-amber-400 text-[#0b1d3a] font-bold shadow' : 'text-slate-200 hover:bg-white/10' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                <span>Investment Packages</span>
            </a>

            <a href="{{ route('admin.payouts.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.payouts.*') ? 'bg-amber-400 text-[#0b1d3a] font-bold shadow' : 'text-slate-200 hover:bg-white/10' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>Marketing Payouts</span>
            </a>

            <a href="{{ route('admin.ranks.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.ranks.*') ? 'bg-amber-400 text-[#0b1d3a] font-bold shadow' : 'text-slate-200 hover:bg-white/10' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                <span>Leadership Ranks</span>
            </a>

            <p class="px-3 pt-4 pb-1 text-[10px] font-bold uppercase tracking-widest text-slate-400">Configuration</p>
            <a href="{{ route('admin.settings.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-colors {{ request()->routeIs('admin.settings.*') ? 'bg-amber-400 text-[#0b1d3a] font-bold shadow' : 'text-slate-200 hover:bg-white/10' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span>Site, SMS &amp; WhatsApp</span>
            </a>
        </nav>

        <!-- Footer Actions -->
        <div class="p-4 border-t border-white/10 space-y-2 shrink-0">
            <a href="{{ route('home') }}" target="_blank" class="flex items-center justify-center gap-2 px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-semibold transition-colors">
                <span>View Live Website</span>
                <span>&rarr;</span>
            </a>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold shadow-lg shadow-rose-600/20 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    <span>Sign Out</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Column -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Sticky Top Header -->
        <header class="sticky top-0 z-30 h-16 sm:h-20 bg-white/95 backdrop-blur-md border-b border-slate-200 px-4 sm:px-8 flex items-center justify-between gap-4 shadow-sm">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" onclick="toggleAdminSidebar(true)" class="lg:hidden p-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-900" aria-label="Open menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <div class="min-w-0">
                    <h1 class="text-base sm:text-xl font-extrabold text-slate-900 truncate">@yield('heading', 'Dashboard')</h1>
                    <p class="hidden sm:block text-xs text-slate-500 truncate">{{ auth()->user()->name ?? 'Administrator' }} &bull; {{ now()->format('d M Y') }}</p>
                </div>
            </div>

            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                @if($adminPendingRequests > 0)
                    <a href="{{ route('admin.requests.index') }}"
                       class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-amber-100 hover:bg-amber-200 text-amber-900 border border-amber-300 text-xs font-extrabold transition-colors">
                        <span class="w-2 h-2 rounded-full bg-amber-500 animate-ping"></span>
                        <span>{{ $adminPendingRequests }} Requests</span>
                    </a>
                @endif
                @if($adminUnreadMessages > 0)
                    <a href="{{ route('admin.messages.index') }}"
                       class="hidden md:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-bold transition-colors">
                        <span>{{ $adminUnreadMessages }} Unread</span>
                    </a>
                @endif
                <a href="{{ route('home') }}" target="_blank"
                   class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold transition-colors">
                    Live Site ↗
                </a>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold shadow-sm transition-colors">
                        Logout
                    </button>
                </form>
            </div>
        </header>

        <main class="flex-1 p-4 sm:p-8 max-w-7xl w-full mx-auto">
            @if(session('success'))
                <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        function toggleAdminSidebar(open) {
            const sidebar = document.getElementById('admin-sidebar');
            const backdrop = document.getElementById('admin-sidebar-backdrop');
            if (!sidebar || !backdrop) return;
            if (open) {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
            }
        }
    </script>
    @include('partials.image-preview-script')
    @stack('scripts')
</body>
</html>
