<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', ($settings['brand_name'] ?? 'Brand Value') . ' — ' . ($settings['project_title'] ?? 'Investment Plan'))</title>
    <meta name="description" content="{{ $settings['hero_description'] ?? '' }}">
    @if(!empty($settings['site_favicon']))
        <link rel="icon" href="{{ route('media.show', $settings['site_favicon']) }}">
    @endif

    <!-- Fonts: Plus Jakarta Sans & Hind Siliguri (Bangla + English) -->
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

        /* 3D Interactive Card System */
        .card-3d-scene { perspective: 1200px; }
        .card-3d {
            position: relative;
            transform-style: preserve-3d;
            transition: transform 0.2s ease-out, box-shadow 0.3s ease;
            will-change: transform;
        }
        .card-3d .card-3d-glare {
            position: absolute;
            inset: 0;
            border-radius: inherit;
            pointer-events: none;
            opacity: 0;
            transition: opacity 0.25s ease;
            background: radial-gradient(circle at var(--gx, 50%) var(--gy, 50%), rgba(255, 255, 255, 0.32), transparent 58%);
            z-index: 5;
        }
        .card-3d:hover .card-3d-glare { opacity: 1; }
        .card-3d-depth { transform: translateZ(20px); }

        @keyframes softShimmer {
            0% { transform: translateX(-140%) skewX(-20deg); }
            100% { transform: translateX(240%) skewX(-20deg); }
        }
        .card-shimmer::after {
            content: '';
            position: absolute;
            inset: 0;
            width: 40%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.26), transparent);
            animation: softShimmer 4.5s ease-in-out infinite;
            pointer-events: none;
            z-index: 2;
        }

        @keyframes reveal3d {
            0% { opacity: 0; transform: translateY(22px) rotateX(9deg); }
            100% { opacity: 1; transform: translateY(0) rotateX(0deg); }
        }
        .reveal-3d {
            opacity: 0;
        }
        .reveal-3d.is-visible {
            animation: reveal3d 0.65s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        /* 3D Raised Bumping Voice Overview CTA */
        @keyframes btnBump3d {
            0%, 100% { transform: translateY(0) scale(1); box-shadow: 0 8px 0 #b45309, 0 14px 28px rgba(245, 158, 11, 0.42); }
            50% { transform: translateY(-5px) scale(1.03); box-shadow: 0 13px 0 #b45309, 0 22px 38px rgba(245, 158, 11, 0.58); }
        }
        .btn-voice-3d {
            position: relative;
            animation: btnBump3d 2.1s ease-in-out infinite;
            transition: transform 0.12s ease, box-shadow 0.12s ease;
        }
        .btn-voice-3d:hover {
            animation-play-state: paused;
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 11px 0 #b45309, 0 18px 34px rgba(245, 158, 11, 0.6);
        }
        .btn-voice-3d:active {
            animation-play-state: paused;
            transform: translateY(4px) scale(0.99);
            box-shadow: 0 3px 0 #b45309, 0 6px 14px rgba(245, 158, 11, 0.4);
        }

        /* Mobile Sibling Card Slider — Dead-Center Each Card With Zero Cropping */
        @media (max-width: 767px) {
            .mobile-slider {
                display: flex !important;
                flex-wrap: nowrap !important;
                overflow-x: auto;
                scroll-snap-type: x mandatory;
                -webkit-overflow-scrolling: touch;
                gap: 0.75rem;
                width: 100%;
                box-sizing: border-box;
                padding: 0 0 0.75rem 0;
                scrollbar-width: none;
            }
            .mobile-slider::-webkit-scrollbar { display: none; }
            .mobile-slider > .slide-card {
                flex: 0 0 100%;
                width: 100%;
                min-width: 100%;
                max-width: 100%;
                box-sizing: border-box;
                scroll-snap-align: center;
                scroll-snap-stop: always;
                opacity: 1 !important;
            }
        }

        /* Floating Swipe Hand Animation Over Card */
        @keyframes cardSwipeOverlay {
            0% { transform: translateX(36px) rotate(10deg); opacity: 0; }
            20% { opacity: 0.95; }
            75% { opacity: 0.95; }
            100% { transform: translateX(-36px) rotate(-10deg); opacity: 0; }
        }
        .swipe-card-overlay {
            position: absolute;
            top: 44%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 30;
            pointer-events: none;
            transition: opacity 0.4s ease;
        }
        .swipe-card-overlay .swipe-ghost-hand {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: 999px;
            background: rgba(11, 29, 58, 0.82);
            color: #fbbf24;
            font-size: 12px;
            font-weight: 800;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.35);
            animation: cardSwipeOverlay 2.4s ease-in-out infinite;
            backdrop-filter: blur(4px);
        }

        /* Tiny Card Preview Strip Below Mobile Sliders */
        .mini-preview-strip {
            display: flex;
            gap: 0.5rem;
            overflow-x: auto;
            padding: 0.35rem 0.15rem 0.25rem;
            scrollbar-width: none;
            -webkit-overflow-scrolling: touch;
            justify-content: flex-start;
        }
        .mini-preview-strip::-webkit-scrollbar { display: none; }
        .mini-preview-card {
            flex: 0 0 auto;
            min-width: 82px;
            max-width: 120px;
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease, opacity 0.2s ease;
        }
        .mini-preview-card.is-active {
            transform: translateY(-3px) scale(1.04);
            opacity: 1;
        }
        .mini-preview-card:not(.is-active) {
            opacity: 0.72;
        }
        @keyframes miniNextBump {
            0%, 100% { transform: translateY(0) scale(1); }
            45% { transform: translateY(-5px) scale(1.06); }
            70% { transform: translateY(-1px) scale(1.02); }
        }
        .mini-preview-card.is-next-bump {
            opacity: 0.96;
            border-color: #f59e0b !important;
            box-shadow: 0 6px 14px rgba(245, 158, 11, 0.35);
            animation: miniNextBump 1.35s ease-in-out infinite;
        }

        /* Animated Swipe Indicator */
        @keyframes swipeArrowLeft {
            0%, 100% { transform: translateX(0); opacity: 0.7; }
            50% { transform: translateX(-5px); opacity: 1; }
        }
        @keyframes swipeArrowRight {
            0%, 100% { transform: translateX(0); opacity: 0.7; }
            50% { transform: translateX(5px); opacity: 1; }
        }
        @keyframes swipeHandGlide {
            0%, 100% { transform: translateX(-6px) rotate(-6deg); }
            50% { transform: translateX(6px) rotate(6deg); }
        }
        .swipe-arrow-l { display: inline-block; animation: swipeArrowLeft 1.2s ease-in-out infinite; }
        .swipe-arrow-r { display: inline-block; animation: swipeArrowRight 1.2s ease-in-out infinite; }
        .swipe-hand { display: inline-block; animation: swipeHandGlide 1.5s ease-in-out infinite; }
    </style>
    @stack('head')
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex flex-col">

    @php
        $brandName = $settings['brand_name'] ?? 'Brand Value';
        $projectTitle = $settings['project_title'] ?? 'PSP & PSH Entrepreneur Project';
        $waNumber = preg_replace('/\D+/', '', $settings['whatsapp_number'] ?? '');
        $waMessage = urlencode($settings['whatsapp_message'] ?? 'Hello!');
        $waUrl = $waNumber ? "https://wa.me/{$waNumber}?text={$waMessage}" : '#';
    @endphp

    <!-- Top Navigation -->
    <header class="sticky top-0 z-40 bg-navy-900/95 backdrop-blur-md border-b border-white/10 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 sm:h-20">
                <!-- Brand -->
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    @if(!empty($settings['site_logo']))
                        <img src="{{ route('media.show', $settings['site_logo']) }}" alt="{{ $brandName }}" class="h-10 w-auto max-w-[160px] object-contain rounded-lg">
                    @else
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-gold-400 to-amber-600 flex items-center justify-center text-navy-950 font-extrabold text-lg shadow-md group-hover:scale-105 transition-transform">
                            {{ $settings['logo_initials'] ?? 'BV' }}
                        </div>
                    @endif
                    <div>
                        <span class="block text-lg sm:text-xl font-extrabold tracking-tight text-white leading-tight">{{ $brandName }}</span>
                        <span class="block text-[11px] text-gold-400 font-medium tracking-wide">{{ $projectTitle }}</span>
                    </div>
                </a>

                <!-- Desktop Nav -->
                <nav class="hidden md:flex items-center gap-6 text-sm font-semibold text-slate-200">
                    <a href="{{ route('home') }}#packages" class="hover:text-gold-400 transition-colors">প্যাকেজ</a>
                    <a href="{{ route('home') }}#calculator" class="hover:text-gold-400 transition-colors">লাভ হিসাব</a>
                    <a href="{{ route('home') }}#companies" class="hover:text-gold-400 transition-colors">কোম্পানি</a>
                    <a href="{{ route('home') }}#payouts" class="hover:text-gold-400 transition-colors">কমিশন</a>
                    <a href="{{ route('home') }}#ranks" class="hover:text-gold-400 transition-colors">র‍্যাংক</a>
                    <a href="{{ route('contact.index') }}" class="hover:text-gold-400 transition-colors {{ request()->routeIs('contact.*') ? 'text-gold-400' : '' }}">যোগাযোগ</a>
                </nav>

                <!-- Desktop Actions -->
                <div class="hidden md:flex items-center gap-2.5">
                    @auth
                        @if(!auth()->user()->is_admin)
                            <a href="{{ route('investor.dashboard') }}" class="px-3.5 py-2 rounded-xl bg-gold-500 hover:bg-gold-400 text-navy-950 text-xs font-extrabold transition-colors">
                                মেম্বার পোর্টাল
                            </a>
                        @endif
                    @else
                        <a href="{{ route('investor.register') }}" class="px-3.5 py-2 rounded-xl bg-gold-500 hover:bg-gold-400 text-navy-950 text-xs font-extrabold transition-colors">
                            রেজিস্ট্রেশন
                        </a>
                        <a href="{{ route('investor.login') }}" class="px-3 py-2 rounded-xl border border-white/25 hover:border-gold-400 text-xs font-semibold text-white transition-colors">
                            লগইন
                        </a>
                    @endauth
                    @if($waNumber)
                        <a href="{{ $waUrl }}" target="_blank" rel="noopener"
                           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-semibold shadow-md transition-all">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.531.078-1.203.109-1.953-.125-.453-.141-1.047-.344-1.797-.672-3.141-1.359-5.188-4.547-5.344-4.75-.156-.203-1.281-1.703-1.281-3.25s.813-2.313 1.094-2.625c.281-.313.625-.391.828-.391.203 0 .422.016.609.016.188 0 .453-.078.703.531.266.641.891 2.188.969 2.344.078.156.125.344.016.547-.109.203-.156.344-.313.531-.156.188-.328.422-.469.563-.156.156-.313.328-.141.641.172.313.781 1.297 1.672 2.094 1.156 1.031 2.125 1.344 2.438 1.5.313.156.5.125.688-.078.188-.203.781-.906 1-1.219.219-.313.422-.266.703-.156.281.109 1.797.844 2.109 1 .313.156.516.234.594.359.078.125.078.734-.172 1.438z"/></svg>
                            <span>WhatsApp</span>
                        </a>
                    @endif
                    <a href="{{ route('admin.login') }}" class="px-3 py-2 rounded-xl border border-white/20 hover:border-gold-400 text-xs font-semibold text-slate-200 hover:text-gold-400 transition-colors">
                        Admin
                    </a>
                </div>

                <!-- Mobile Menu Button -->
                <button id="mobile-menu-btn" type="button" class="md:hidden p-2 rounded-lg text-slate-200 hover:bg-white/10 focus:outline-none" aria-label="Toggle Menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-navy-950 border-t border-white/10 px-4 py-4 space-y-2 text-sm">
            <a href="{{ route('home') }}#packages" class="block py-2.5 px-3 rounded-lg hover:bg-white/5 text-slate-200 font-medium">ইনভেস্টমেন্ট প্যাকেজ</a>
            <a href="{{ route('home') }}#calculator" class="block py-2.5 px-3 rounded-lg hover:bg-white/5 text-slate-200 font-medium">সহজ লাভ ক্যালকুলেটর</a>
            <a href="{{ route('home') }}#companies" class="block py-2.5 px-3 rounded-lg hover:bg-white/5 text-slate-200 font-medium">কোম্পানি ও শেয়ার</a>
            <a href="{{ route('home') }}#payouts" class="block py-2.5 px-3 rounded-lg hover:bg-white/5 text-slate-200 font-medium">টিম ও রেফার কমিশন</a>
            <a href="{{ route('home') }}#ranks" class="block py-2.5 px-3 rounded-lg hover:bg-white/5 text-slate-200 font-medium">লিডারশিপ র‍্যাংক</a>
            <a href="{{ route('contact.index') }}" class="block py-2.5 px-3 rounded-lg hover:bg-white/5 text-gold-400 font-semibold">যোগাযোগ করুন</a>
            <div class="pt-2 flex flex-wrap gap-2">
                @auth
                    @if(!auth()->user()->is_admin)
                        <a href="{{ route('investor.dashboard') }}" class="flex-1 text-center py-2.5 rounded-xl bg-gold-500 text-navy-950 font-bold">মেম্বার পোর্টাল</a>
                    @endif
                @else
                    <a href="{{ route('investor.register') }}" class="flex-1 text-center py-2.5 rounded-xl bg-gold-500 text-navy-950 font-bold">রেজিস্ট্রেশন</a>
                    <a href="{{ route('investor.login') }}" class="px-4 py-2.5 rounded-xl border border-white/20 text-white font-semibold">লগইন</a>
                @endauth
                @if($waNumber)
                    <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="flex-1 text-center py-2.5 rounded-xl bg-emerald-500 text-white font-semibold">WhatsApp</a>
                @endif
                <a href="{{ route('admin.login') }}" class="px-4 py-2.5 rounded-xl border border-white/20 text-slate-200 font-semibold">Admin</a>
            </div>
        </div>
    </header>

    <!-- Page Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-navy-950 text-slate-300 border-t border-white/10 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-start">
                <div>
                    <h3 class="text-lg font-bold text-white">{{ $brandName }}</h3>
                    <p class="text-sm text-gold-400 mt-1">{{ $projectTitle }}</p>
                    <p class="text-xs text-slate-400 mt-2">{{ $settings['project_subtitle'] ?? '' }}</p>
                </div>
                <div class="text-sm space-y-1.5">
                    <h4 class="font-semibold text-white mb-2">Contact Information</h4>
                    @if(!empty($settings['contact_email']))
                        <p>Email: <a href="mailto:{{ $settings['contact_email'] }}" class="text-gold-400 hover:underline">{{ $settings['contact_email'] }}</a></p>
                    @endif
                    @if(!empty($settings['contact_phone']))
                        <p>Phone: {{ $settings['contact_phone'] }}</p>
                    @endif
                    @if(!empty($settings['contact_address']))
                        <p>Address: {{ $settings['contact_address'] }}</p>
                    @endif
                </div>
                <div class="flex flex-col sm:flex-row md:flex-col gap-3 md:items-end">
                    <a href="{{ route('contact.index') }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-gold-500 hover:bg-gold-600 text-navy-950 text-sm font-bold transition-colors">
                        Send Message / Attachment
                    </a>
                    @if($waNumber)
                        <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-semibold transition-colors">
                            {{ $settings['whatsapp_button_label'] ?? 'Chat on WhatsApp' }}
                        </a>
                    @endif
                </div>
            </div>
            <div class="border-t border-white/10 mt-8 pt-6 text-center text-xs text-slate-400">
                {{ $settings['footer_text'] ?? '© ' . date('Y') . ' ' . $brandName }}
            </div>
        </div>
    </footer>

    <!-- Interactive Floating WhatsApp Chat Widget (Dynamic) -->
    @include('partials.whatsapp-chat')

    <script>
        document.getElementById('mobile-menu-btn')?.addEventListener('click', function () {
            document.getElementById('mobile-menu')?.classList.toggle('hidden');
        });
    </script>
    @include('partials.image-preview-script')
    @stack('scripts')
</body>
</html>
