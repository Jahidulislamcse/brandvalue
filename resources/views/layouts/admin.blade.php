<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php $siteSettings = \App\Models\SiteSetting::allMap(); @endphp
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
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen flex flex-col lg:flex-row">

    <!-- Sidebar -->
    <aside id="admin-sidebar" class="hidden lg:flex lg:w-64 lg:flex-col bg-[#0b1d3a] text-white shrink-0">
        <div class="p-6 border-b border-white/10">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                @if(!empty($siteSettings['site_logo']))
                    <img src="{{ route('media.show', $siteSettings['site_logo']) }}" alt="{{ $siteSettings['brand_name'] ?? 'Logo' }}" class="h-9 w-auto rounded-lg">
                @else
                    <div class="w-9 h-9 rounded-lg bg-amber-400 text-[#0b1d3a] font-extrabold flex items-center justify-center">{{ $siteSettings['logo_initials'] ?? 'BV' }}</div>
                @endif
                <div>
                    <div class="font-bold text-base leading-tight">{{ $siteSettings['brand_name'] ?? 'Admin Panel' }}</div>
                    <div class="text-[11px] text-amber-400">Admin Console</div>
                </div>
            </a>
        </div>

        <nav class="flex-1 p-4 space-y-1 text-sm">
            <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2.5 rounded-xl {{ request()->routeIs('admin.dashboard') ? 'bg-amber-400 text-[#0b1d3a] font-bold' : 'text-slate-300 hover:bg-white/10' }}">
                Dashboard
            </a>
            <a href="{{ route('admin.slides.index') }}" class="block px-4 py-2.5 rounded-xl {{ request()->routeIs('admin.slides.*') ? 'bg-amber-400 text-[#0b1d3a] font-bold' : 'text-slate-300 hover:bg-white/10' }}">
                Hero Slider Banners
            </a>
            <a href="{{ route('admin.companies.index') }}" class="block px-4 py-2.5 rounded-xl {{ request()->routeIs('admin.companies.*') ? 'bg-amber-400 text-[#0b1d3a] font-bold' : 'text-slate-300 hover:bg-white/10' }}">
                Companies & Shares
            </a>
            <a href="{{ route('admin.packages.index') }}" class="block px-4 py-2.5 rounded-xl {{ request()->routeIs('admin.packages.*') ? 'bg-amber-400 text-[#0b1d3a] font-bold' : 'text-slate-300 hover:bg-white/10' }}">
                Investment Packages
            </a>
            <a href="{{ route('admin.payouts.index') }}" class="block px-4 py-2.5 rounded-xl {{ request()->routeIs('admin.payouts.*') ? 'bg-amber-400 text-[#0b1d3a] font-bold' : 'text-slate-300 hover:bg-white/10' }}">
                Marketing Payouts
            </a>
            <a href="{{ route('admin.ranks.index') }}" class="block px-4 py-2.5 rounded-xl {{ request()->routeIs('admin.ranks.*') ? 'bg-amber-400 text-[#0b1d3a] font-bold' : 'text-slate-300 hover:bg-white/10' }}">
                Leadership Ranks
            </a>
            <a href="{{ route('admin.members.index') }}" class="block px-4 py-2.5 rounded-xl {{ request()->routeIs('admin.members.*') ? 'bg-amber-400 text-[#0b1d3a] font-bold' : 'text-slate-300 hover:bg-white/10' }}">
                Members (NID & OTP)
            </a>
            <a href="{{ route('admin.requests.index') }}" class="block px-4 py-2.5 rounded-xl {{ request()->routeIs('admin.requests.*') ? 'bg-amber-400 text-[#0b1d3a] font-bold' : 'text-slate-300 hover:bg-white/10' }}">
                Package Requests
            </a>
            <a href="{{ route('admin.messages.index') }}" class="block px-4 py-2.5 rounded-xl {{ request()->routeIs('admin.messages.*') ? 'bg-amber-400 text-[#0b1d3a] font-bold' : 'text-slate-300 hover:bg-white/10' }}">
                Messages & Attachments
            </a>
            <a href="{{ route('admin.settings.index') }}" class="block px-4 py-2.5 rounded-xl {{ request()->routeIs('admin.settings.*') ? 'bg-amber-400 text-[#0b1d3a] font-bold' : 'text-slate-300 hover:bg-white/10' }}">
                Site & WhatsApp Settings
            </a>
        </nav>

        <div class="p-4 border-t border-white/10 space-y-2">
            <a href="{{ route('home') }}" target="_blank" class="block text-center px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-semibold">
                View Live Welcome Page &rarr;
            </a>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full px-4 py-2 rounded-xl bg-rose-500/20 hover:bg-rose-500/30 text-rose-300 text-xs font-semibold">
                    Sign Out
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Mobile Topbar -->
        <header class="lg:hidden bg-[#0b1d3a] text-white px-4 py-3 flex items-center justify-between">
            <span class="font-bold">Brand Value Admin</span>
            <button onclick="document.getElementById('admin-sidebar').classList.toggle('hidden')" class="px-3 py-1.5 rounded-lg bg-white/10 text-xs font-semibold">
                Menu
            </button>
        </header>

        <main class="flex-1 p-4 sm:p-8 max-w-7xl w-full mx-auto">
            <div class="mb-6">
                <h1 class="text-2xl font-extrabold text-slate-900">@yield('heading', 'Dashboard')</h1>
            </div>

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

</body>
</html>
