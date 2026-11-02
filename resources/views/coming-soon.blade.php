<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $brandName }} — {{ $tagline }}</title>
    <meta name="description" content="{{ $description }}">

    <!-- OpenGraph / Social Meta Tags -->
    <meta property="og:title" content="{{ $brandName }} — Coming Soon">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:type" content="website">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS (CDN for zero-build cPanel + local compatibility) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                        mono: ['"Space Grotesk"', 'monospace'],
                    },
                    colors: {
                        brand: {
                            50: '#eef2ff',
                            100: '#e0e7ff',
                            200: '#c7d2fe',
                            300: '#a5b4fc',
                            400: '#818cf8',
                            500: '#6366f1',
                            600: '#4f46e5',
                            700: '#4338ca',
                            800: '#3730a3',
                            900: '#312e81',
                            950: '#1e1b4b',
                        },
                    },
                    animation: {
                        'pulse-glow': 'pulseGlow 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'float': 'float 6s ease-in-out infinite',
                        'spin-slow': 'spin 12s linear infinite',
                    },
                    keyframes: {
                        pulseGlow: {
                            '0%, 100%': { opacity: '0.4', transform: 'scale(1)' },
                            '50%': { opacity: '0.8', transform: 'scale(1.08)' },
                        },
                        float: {
                            '0%, 100%': { transform: 'translateY(0px)' },
                            '50%': { transform: 'translateY(-10px)' },
                        }
                    }
                }
            }
        }
    </script>

    <!-- Canvas & Particle Styles -->
    <style>
        * {
            scroll-behavior: smooth;
        }
        .glass-panel {
            background: rgba(255, 255, 255, 0.04);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
        .light .glass-panel {
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(0, 0, 0, 0.08);
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.07);
            transition: all 0.3s cubic-bezier(0.2, 0.8, 0.2, 1);
        }
        .light .glass-card {
            background: rgba(255, 255, 255, 0.85);
            border: 1px solid rgba(0, 0, 0, 0.06);
            box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.05);
        }
        .glass-card:hover {
            transform: translateY(-4px);
            border-color: rgba(99, 102, 241, 0.4);
            box-shadow: 0 20px 40px -15px rgba(99, 102, 241, 0.25);
        }
        .gradient-text {
            background: linear-gradient(135deg, #ffffff 0%, #cbd5e1 40%, #818cf8 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .light .gradient-text {
            background: linear-gradient(135deg, #0f172a 0%, #334155 50%, #4f46e5 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .countdown-number {
            font-variant-numeric: tabular-nums;
        }
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #090d16;
        }
        ::-webkit-scrollbar-thumb {
            background: #1e293b;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #334155;
        }
    </style>
</head>
<body class="bg-[#07090e] light:bg-[#f8fafc] text-slate-100 light:text-slate-800 antialiased font-sans min-h-screen relative overflow-x-hidden selection:bg-brand-500 selection:text-white transition-colors duration-300">

    <!-- Interactive Particle Background -->
    <canvas id="particle-canvas" class="fixed inset-0 pointer-events-none z-0 opacity-70"></canvas>

    <!-- Radial Background Glows -->
    <div class="fixed top-[-10%] left-1/2 -translate-x-1/2 w-[700px] h-[500px] bg-gradient-to-tr from-brand-600/20 via-purple-600/20 to-pink-500/10 rounded-full blur-[120px] pointer-events-none z-0 animate-pulse-glow"></div>
    <div class="fixed bottom-[-10%] right-[-5%] w-[500px] h-[500px] bg-gradient-to-bl from-blue-600/15 to-brand-700/15 rounded-full blur-[100px] pointer-events-none z-0"></div>

    <div class="relative z-10 flex flex-col min-h-screen">

        <!-- Top Navigation Bar -->
        <header class="w-full max-w-7xl mx-auto px-6 py-6 flex items-center justify-between">
            <!-- Brand Logo -->
            <a href="/" class="flex items-center gap-3 group">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-brand-600 to-indigo-500 p-[1px] shadow-lg shadow-brand-500/25 group-hover:scale-105 transition-transform duration-200">
                    <div class="w-full h-full bg-[#0a0d17] light:bg-white rounded-[11px] flex items-center justify-center">
                        <svg class="w-5 h-5 text-brand-400 group-hover:text-brand-300 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                </div>
                <div class="flex flex-col">
                    <span class="text-xl font-bold tracking-tight text-white light:text-slate-900">{{ $brandName }}</span>
                    <span class="text-[10px] uppercase tracking-widest text-brand-400 font-mono font-semibold">Bogura Official</span>
                </div>
            </a>

            <!-- Right Controls: Audio + Theme Toggle + Share -->
            <div class="flex items-center gap-2 sm:gap-3">
                <!-- Sound Toggle -->
                <button id="sound-toggle" aria-label="Toggle UI Audio" title="Toggle Sound Feedback" class="w-10 h-10 rounded-xl glass-panel flex items-center justify-center text-slate-300 hover:text-white light:text-slate-600 light:hover:text-slate-900 hover:border-brand-500/50 transition-all">
                    <svg id="sound-icon-on" class="w-4 h-4 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z" />
                    </svg>
                    <svg id="sound-icon-off" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2" />
                    </svg>
                </button>

                <!-- Theme Toggle -->
                <button id="theme-toggle" aria-label="Toggle Theme" title="Toggle Light/Dark" class="w-10 h-10 rounded-xl glass-panel flex items-center justify-center text-slate-300 hover:text-white light:text-slate-600 light:hover:text-slate-900 hover:border-brand-500/50 transition-all">
                    <svg id="theme-icon-sun" class="w-4 h-4 hidden light:block" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <svg id="theme-icon-moon" class="w-4 h-4 block light:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                    </svg>
                </button>

                <!-- Share Link Button -->
                <button id="share-btn" aria-label="Share Link" title="Copy Website Link" class="px-3.5 h-10 rounded-xl glass-panel flex items-center gap-2 text-xs font-medium text-slate-300 hover:text-white light:text-slate-600 light:hover:text-slate-900 hover:border-brand-500/50 transition-all">
                    <svg class="w-4 h-4 text-brand-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z" />
                    </svg>
                    <span class="hidden sm:inline">Share</span>
                </button>
            </div>
        </header>

        <!-- Main Hero Section -->
        <main class="flex-grow flex flex-col items-center justify-center px-4 sm:px-6 py-8 sm:py-14 text-center max-w-5xl mx-auto w-full">

            <!-- Launch Badge -->
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full glass-panel border border-brand-500/30 text-brand-300 light:text-brand-600 text-xs sm:text-sm font-medium mb-6 animate-float shadow-lg shadow-brand-500/10">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brand-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-brand-500"></span>
                </span>
                <span>Coming Soon &bull; Countdown Initiated</span>
            </div>

            <!-- Headline -->
            <h1 class="text-4xl sm:text-6xl md:text-7xl font-extrabold tracking-tight mb-5 leading-[1.1] max-w-4xl">
                <span class="gradient-text">{{ $headline }}</span>
            </h1>

            <!-- Subtitle -->
            <p class="text-slate-400 light:text-slate-600 text-base sm:text-lg md:text-xl max-w-2xl mx-auto mb-10 leading-relaxed font-normal">
                {{ $description }}
            </p>

            <!-- 10-DAY COUNTDOWN TIMER -->
            <div class="w-full max-w-3xl mb-12">
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4 md:gap-6">

                    <!-- Days -->
                    <div class="glass-card rounded-2xl p-4 sm:p-6 flex flex-col items-center justify-center relative overflow-hidden group">
                        <div class="absolute -top-12 -right-12 w-24 h-24 bg-brand-500/10 rounded-full blur-xl group-hover:bg-brand-500/20 transition-all"></div>
                        <span id="days" class="countdown-number text-4xl sm:text-5xl md:text-6xl font-extrabold font-mono text-white light:text-slate-900 group-hover:scale-105 transition-transform">10</span>
                        <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-widest text-slate-400 light:text-slate-500 mt-2">Days</span>
                    </div>

                    <!-- Hours -->
                    <div class="glass-card rounded-2xl p-4 sm:p-6 flex flex-col items-center justify-center relative overflow-hidden group">
                        <div class="absolute -top-12 -right-12 w-24 h-24 bg-indigo-500/10 rounded-full blur-xl group-hover:bg-indigo-500/20 transition-all"></div>
                        <span id="hours" class="countdown-number text-4xl sm:text-5xl md:text-6xl font-extrabold font-mono text-white light:text-slate-900 group-hover:scale-105 transition-transform">00</span>
                        <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-widest text-slate-400 light:text-slate-500 mt-2">Hours</span>
                    </div>

                    <!-- Minutes -->
                    <div class="glass-card rounded-2xl p-4 sm:p-6 flex flex-col items-center justify-center relative overflow-hidden group">
                        <div class="absolute -top-12 -right-12 w-24 h-24 bg-purple-500/10 rounded-full blur-xl group-hover:bg-purple-500/20 transition-all"></div>
                        <span id="minutes" class="countdown-number text-4xl sm:text-5xl md:text-6xl font-extrabold font-mono text-white light:text-slate-900 group-hover:scale-105 transition-transform">00</span>
                        <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-widest text-slate-400 light:text-slate-500 mt-2">Minutes</span>
                    </div>

                    <!-- Seconds -->
                    <div class="glass-card rounded-2xl p-4 sm:p-6 flex flex-col items-center justify-center relative overflow-hidden group border-brand-500/20">
                        <div class="absolute -top-12 -right-12 w-24 h-24 bg-pink-500/10 rounded-full blur-xl group-hover:bg-pink-500/20 transition-all"></div>
                        <span id="seconds" class="countdown-number text-4xl sm:text-5xl md:text-6xl font-extrabold font-mono text-brand-400 light:text-brand-600 group-hover:scale-105 transition-transform">00</span>
                        <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-widest text-brand-300 light:text-brand-500 mt-2">Seconds</span>
                    </div>

                </div>

                <!-- Live Progress Bar -->
                <div class="mt-4 px-2">
                    <div class="flex items-center justify-between text-xs text-slate-400 light:text-slate-500 mb-1.5 font-mono">
                        <span>Launch Progress</span>
                        <span id="progress-text">0%</span>
                    </div>
                    <div class="w-full h-1.5 bg-slate-800/80 light:bg-slate-200 rounded-full overflow-hidden">
                        <div id="progress-bar" class="h-full bg-gradient-to-r from-brand-500 via-indigo-500 to-pink-500 rounded-full transition-all duration-1000" style="width: 0%"></div>
                    </div>
                </div>
            </div>

            <!-- INTERACTIVE SUBSCRIPTION FORM -->
            <div class="w-full max-w-lg mb-8">
                <form id="subscribe-form" action="{{ route('subscribe') }}" method="POST" class="relative group">
                    @csrf
                    <div class="p-1.5 rounded-2xl glass-panel border border-slate-700/60 light:border-slate-300 flex flex-col sm:flex-row items-center gap-2 shadow-2xl shadow-brand-500/10 group-focus-within:border-brand-500/60 transition-all duration-300">
                        <div class="flex items-center gap-3 pl-3 w-full sm:w-auto flex-grow">
                            <svg class="w-5 h-5 text-slate-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.206" />
                            </svg>
                            <input
                                type="email"
                                name="email"
                                id="email-input"
                                required
                                placeholder="Enter your email address..."
                                class="w-full bg-transparent py-2.5 text-sm sm:text-base text-white light:text-slate-900 placeholder-slate-500 outline-none focus:ring-0"
                            >
                        </div>
                        <button
                            type="submit"
                            id="submit-btn"
                            class="w-full sm:w-auto px-6 py-3 rounded-xl bg-gradient-to-r from-brand-600 to-indigo-600 hover:from-brand-500 hover:to-indigo-500 text-white font-semibold text-sm shadow-lg shadow-brand-500/30 hover:shadow-brand-500/50 hover:scale-[1.02] active:scale-[0.98] transition-all flex items-center justify-center gap-2 flex-shrink-0 disabled:opacity-70 disabled:cursor-not-allowed cursor-pointer"
                        >
                            <span id="btn-text">Notify Me</span>
                            <svg id="btn-spinner" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white hidden" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <svg id="btn-arrow" class="w-4 h-4 group-hover:translate-x-0.5 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </button>
                    </div>

                    <!-- Live Dynamic Feedback Message -->
                    <div id="form-feedback" class="hidden mt-3 p-3 rounded-xl text-xs sm:text-sm font-medium transition-all text-left"></div>
                </form>

                <!-- Subscriber Count Pill -->
                <div class="mt-4 flex items-center justify-center gap-2 text-xs text-slate-400 light:text-slate-500">
                    <span class="inline-flex -space-x-1 overflow-hidden">
                        <span class="inline-block h-5 w-5 rounded-full ring-2 ring-[#07090e] bg-brand-500 flex items-center justify-center text-[9px] text-white font-bold">A</span>
                        <span class="inline-block h-5 w-5 rounded-full ring-2 ring-[#07090e] bg-purple-500 flex items-center justify-center text-[9px] text-white font-bold">R</span>
                        <span class="inline-block h-5 w-5 rounded-full ring-2 ring-[#07090e] bg-pink-500 flex items-center justify-center text-[9px] text-white font-bold">S</span>
                    </span>
                    <span>Join <strong id="subscriber-counter" class="text-white light:text-slate-900 font-bold">{{ $subscriberCount > 0 ? $subscriberCount : 'many' }}</strong> early adopters already waiting</span>
                </div>
            </div>

            <!-- WHAT TO EXPECT / INTERACTIVE FEATURES ACCORDION / SNEAK PEEK -->
            <div class="w-full max-w-4xl mt-10">
                <div class="flex items-center justify-between mb-6 px-1">
                    <h2 class="text-lg sm:text-xl font-bold tracking-tight text-white light:text-slate-900 flex items-center gap-2">
                        <svg class="w-5 h-5 text-brand-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                        </svg>
                        Sneak Peek &bull; What to Expect
                    </h2>
                    <span class="text-xs text-brand-400 light:text-brand-600 font-medium">Interactive Preview</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-left">
                    @foreach($features as $feature)
                        <div class="glass-card rounded-2xl p-5 group cursor-default">
                            <div class="flex items-start gap-4">
                                <div class="w-10 h-10 rounded-xl bg-brand-500/10 border border-brand-500/20 flex items-center justify-center text-brand-400 group-hover:scale-110 group-hover:bg-brand-500 group-hover:text-white transition-all flex-shrink-0">
                                    @if($feature['icon'] === 'bolt')
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                        </svg>
                                    @elseif($feature['icon'] === 'shield-check')
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                        </svg>
                                    @elseif($feature['icon'] === 'sparkles')
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                                        </svg>
                                    @else
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z" />
                                        </svg>
                                    @endif
                                </div>
                                <div>
                                    <h3 class="font-semibold text-white light:text-slate-900 group-hover:text-brand-300 transition-colors text-base mb-1">{{ $feature['title'] }}</h3>
                                    <p class="text-xs sm:text-sm text-slate-400 light:text-slate-600 leading-relaxed">{{ $feature['description'] }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        </main>

        <!-- Footer -->
        <footer class="w-full max-w-7xl mx-auto px-6 py-8 border-t border-slate-800/60 light:border-slate-200 text-xs text-slate-500 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-2">
                <span>&copy; {{ date('Y') }} {{ $brandName }}. All rights reserved.</span>
            </div>

            <!-- Social Links -->
            <div class="flex items-center gap-4">
                <a href="{{ $socials['twitter'] ?? '#' }}" target="_blank" rel="noopener" class="hover:text-brand-400 transition-colors" title="Twitter / X">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                </a>
                <a href="{{ $socials['github'] ?? '#' }}" target="_blank" rel="noopener" class="hover:text-brand-400 transition-colors" title="GitHub">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0024 12c0-6.63-5.37-12-12-12z"/></svg>
                </a>
                <a href="{{ $socials['linkedin'] ?? '#' }}" target="_blank" rel="noopener" class="hover:text-brand-400 transition-colors" title="LinkedIn">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                </a>
                <a href="mailto:{{ $contactEmail }}" class="hover:text-brand-400 transition-colors flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    <span>Contact</span>
                </a>
            </div>
        </footer>

    </div>

    <!-- Toast Notification Container -->
    <div id="toast" class="fixed bottom-6 right-6 z-50 transform translate-y-20 opacity-0 transition-all duration-300 pointer-events-none">
        <div class="glass-panel px-4 py-3 rounded-xl border border-brand-500/40 shadow-xl flex items-center gap-3 text-white text-sm">
            <svg class="w-5 h-5 text-emerald-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            <span id="toast-message">Notification</span>
        </div>
    </div>

    <!-- Client-side Interactive Scripts -->
    <script>
        // Server synchronized values
        const launchTargetTimestamp = {{ $launchTargetTimestamp }};
        const totalWindowSeconds = {{ $totalWindowSeconds }};

        // --- 1. Sound Synthesizer (Web Audio API) ---
        let audioCtx = null;
        let soundEnabled = false;

        function getAudioContext() {
            if (!audioCtx) {
                const AudioContext = window.AudioContext || window.webkitAudioContext;
                if (AudioContext) audioCtx = new AudioContext();
            }
            if (audioCtx && audioCtx.state === 'suspended') {
                audioCtx.resume();
            }
            return audioCtx;
        }

        function playTone(freq, type = 'sine', duration = 0.15) {
            if (!soundEnabled) return;
            try {
                const ctx = getAudioContext();
                if (!ctx) return;
                const osc = ctx.createOscillator();
                const gain = ctx.createGain();
                osc.type = type;
                osc.frequency.setValueAtTime(freq, ctx.currentTime);
                gain.gain.setValueAtTime(0.08, ctx.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + duration);
                osc.connect(gain);
                gain.connect(ctx.destination);
                osc.start();
                osc.stop(ctx.currentTime + duration);
            } catch (e) {}
        }

        const soundToggle = document.getElementById('sound-toggle');
        const soundIconOn = document.getElementById('sound-icon-on');
        const soundIconOff = document.getElementById('sound-icon-off');

        soundToggle.addEventListener('click', () => {
            soundEnabled = !soundEnabled;
            if (soundEnabled) {
                getAudioContext();
                soundIconOn.classList.remove('hidden');
                soundIconOff.classList.add('hidden');
                playTone(587.33); // D5
                showToast('Audio effects enabled');
            } else {
                soundIconOn.classList.add('hidden');
                soundIconOff.classList.remove('hidden');
                showToast('Audio effects muted');
            }
        });

        // --- 2. Dark/Light Mode Toggle ---
        const themeToggle = document.getElementById('theme-toggle');
        const htmlEl = document.documentElement;

        // Check local storage or system preference
        const savedTheme = localStorage.getItem('theme');
        if (savedTheme === 'light') {
            htmlEl.classList.remove('dark');
            htmlEl.classList.add('light');
        } else {
            htmlEl.classList.add('dark');
            htmlEl.classList.remove('light');
        }

        themeToggle.addEventListener('click', () => {
            playTone(440);
            if (htmlEl.classList.contains('dark')) {
                htmlEl.classList.remove('dark');
                htmlEl.classList.add('light');
                localStorage.setItem('theme', 'light');
            } else {
                htmlEl.classList.add('dark');
                htmlEl.classList.remove('light');
                localStorage.setItem('theme', 'dark');
            }
        });

        // --- 3. Share / Copy Link ---
        const shareBtn = document.getElementById('share-btn');
        shareBtn.addEventListener('click', async () => {
            playTone(523.25);
            const url = window.location.href;
            if (navigator.clipboard) {
                try {
                    await navigator.clipboard.writeText(url);
                    showToast('Link copied to clipboard!');
                    return;
                } catch(e) {}
            }
            showToast('Share link: ' + url);
        });

        function showToast(msg) {
            const toast = document.getElementById('toast');
            const toastMsg = document.getElementById('toast-message');
            toastMsg.textContent = msg;
            toast.classList.remove('translate-y-20', 'opacity-0', 'pointer-events-none');
            setTimeout(() => {
                toast.classList.add('translate-y-20', 'opacity-0', 'pointer-events-none');
            }, 3000);
        }

        // --- 4. Interactive Countdown Timer for 10 Days ---
        const daysEl = document.getElementById('days');
        const hoursEl = document.getElementById('hours');
        const minutesEl = document.getElementById('minutes');
        const secondsEl = document.getElementById('seconds');
        const progressBar = document.getElementById('progress-bar');
        const progressText = document.getElementById('progress-text');

        let lastSeconds = null;

        function updateCountdown() {
            const now = Date.now();
            const diff = Math.max(0, launchTargetTimestamp - now);

            const totalSecondsRemaining = Math.floor(diff / 1000);

            const days = Math.floor(totalSecondsRemaining / 86400);
            const hours = Math.floor((totalSecondsRemaining % 86400) / 3600);
            const minutes = Math.floor((totalSecondsRemaining % 3600) / 60);
            const seconds = Math.floor(totalSecondsRemaining % 60);

            daysEl.textContent = String(days).padStart(2, '0');
            hoursEl.textContent = String(hours).padStart(2, '0');
            minutesEl.textContent = String(minutes).padStart(2, '0');
            secondsEl.textContent = String(seconds).padStart(2, '0');

            // Pulse effect when second ticks
            if (lastSeconds !== null && lastSeconds !== seconds) {
                secondsEl.style.transform = 'scale(1.1)';
                setTimeout(() => { secondsEl.style.transform = 'scale(1)'; }, 150);
            }
            lastSeconds = seconds;

            // Calculate progress percentage through the 10 days window
            const elapsedSeconds = Math.max(0, totalWindowSeconds - totalSecondsRemaining);
            const percent = Math.min(100, Math.max(0, ((elapsedSeconds / totalWindowSeconds) * 100))).toFixed(1);
            progressBar.style.width = percent + '%';
            progressText.textContent = percent + '%';
        }

        updateCountdown();
        setInterval(updateCountdown, 1000);

        // --- 5. Interactive AJAX Early Access Form ---
        const form = document.getElementById('subscribe-form');
        const emailInput = document.getElementById('email-input');
        const submitBtn = document.getElementById('submit-btn');
        const btnText = document.getElementById('btn-text');
        const btnSpinner = document.getElementById('btn-spinner');
        const btnArrow = document.getElementById('btn-arrow');
        const formFeedback = document.getElementById('form-feedback');
        const subscriberCounter = document.getElementById('subscriber-counter');

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const email = emailInput.value.trim();
            if (!email) return;

            playTone(392); // G4

            // UI Loading state
            submitBtn.disabled = true;
            btnText.textContent = 'Submitting...';
            btnSpinner.classList.remove('hidden');
            btnArrow.classList.add('hidden');
            formFeedback.classList.add('hidden');

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    },
                    body: JSON.stringify({ email: email })
                });

                const data = await response.json();

                if (response.ok) {
                    if (data.status === 'success') {
                        playTone(659.25); // E5
                        formFeedback.className = 'mt-3 p-3.5 rounded-xl text-xs sm:text-sm font-medium bg-emerald-500/10 border border-emerald-500/30 text-emerald-300 block';
                        formFeedback.innerHTML = '🎉 ' + data.message;
                        emailInput.value = '';
                        if (data.total) subscriberCounter.textContent = data.total;
                        showToast('Welcome to the VIP Early Access List!');
                    } else {
                        // Already registered
                        playTone(493.88); // B4
                        formFeedback.className = 'mt-3 p-3.5 rounded-xl text-xs sm:text-sm font-medium bg-sky-500/10 border border-sky-500/30 text-sky-300 block';
                        formFeedback.innerHTML = 'ℹ️ ' + data.message;
                    }
                } else {
                    playTone(261.63, 'sawtooth'); // Error buzz
                    const errorMsg = data.errors?.email?.[0] || data.message || 'Something went wrong. Please check your email.';
                    formFeedback.className = 'mt-3 p-3.5 rounded-xl text-xs sm:text-sm font-medium bg-rose-500/10 border border-rose-500/30 text-rose-300 block';
                    formFeedback.innerHTML = '⚠️ ' + errorMsg;
                }
            } catch (err) {
                playTone(220, 'sawtooth');
                formFeedback.className = 'mt-3 p-3.5 rounded-xl text-xs sm:text-sm font-medium bg-rose-500/10 border border-rose-500/30 text-rose-300 block';
                formFeedback.innerHTML = '⚠️ Network connection issue. Please try again.';
            } finally {
                submitBtn.disabled = false;
                btnText.textContent = 'Notify Me';
                btnSpinner.classList.add('hidden');
                btnArrow.classList.remove('hidden');
            }
        });

        // --- 6. Interactive Floating Particles Canvas ---
        const canvas = document.getElementById('particle-canvas');
        const ctx = canvas.getContext('2d');
        let particles = [];
        let mouse = { x: null, y: null, radius: 120 };

        function resizeCanvas() {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
            initParticles();
        }

        window.addEventListener('resize', resizeCanvas);
        window.addEventListener('mousemove', (e) => {
            mouse.x = e.x;
            mouse.y = e.y;
        });
        window.addEventListener('mouseout', () => {
            mouse.x = null;
            mouse.y = null;
        });

        class Particle {
            constructor() {
                this.x = Math.random() * canvas.width;
                this.y = Math.random() * canvas.height;
                this.size = Math.random() * 2 + 0.5;
                this.speedX = (Math.random() - 0.5) * 0.4;
                this.speedY = (Math.random() - 0.5) * 0.4;
                this.alpha = Math.random() * 0.5 + 0.2;
            }

            update() {
                this.x += this.speedX;
                this.y += this.speedY;

                if (this.x < 0 || this.x > canvas.width) this.speedX = -this.speedX;
                if (this.y < 0 || this.y > canvas.height) this.speedY = -this.speedY;

                // Mouse interaction
                if (mouse.x !== null && mouse.y !== null) {
                    const dx = mouse.x - this.x;
                    const dy = mouse.y - this.y;
                    const distance = Math.sqrt(dx * dx + dy * dy);
                    if (distance < mouse.radius) {
                        const angle = Math.atan2(dy, dx);
                        this.x -= Math.cos(angle) * 1.5;
                        this.y -= Math.sin(angle) * 1.5;
                    }
                }
            }

            draw() {
                const isLight = htmlEl.classList.contains('light');
                ctx.fillStyle = isLight ? `rgba(99, 102, 241, ${this.alpha * 0.6})` : `rgba(165, 180, 252, ${this.alpha})`;
                ctx.beginPath();
                ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
                ctx.fill();
            }
        }

        function initParticles() {
            particles = [];
            const count = Math.min(Math.floor((canvas.width * canvas.height) / 14000), 75);
            for (let i = 0; i < count; i++) {
                particles.push(new Particle());
            }
        }

        function animateParticles() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            const isLight = htmlEl.classList.contains('light');

            for (let i = 0; i < particles.length; i++) {
                particles[i].update();
                particles[i].draw();

                // Connect nearby particles with subtle lines
                for (let j = i + 1; j < particles.length; j++) {
                    const dx = particles[i].x - particles[j].x;
                    const dy = particles[i].y - particles[j].y;
                    const dist = Math.sqrt(dx * dx + dy * dy);
                    if (dist < 100) {
                        ctx.strokeStyle = isLight
                            ? `rgba(99, 102, 241, ${0.15 * (1 - dist / 100)})`
                            : `rgba(129, 140, 248, ${0.12 * (1 - dist / 100)})`;
                        ctx.lineWidth = 0.6;
                        ctx.beginPath();
                        ctx.moveTo(particles[i].x, particles[i].y);
                        ctx.lineTo(particles[j].x, particles[j].y);
                        ctx.stroke();
                    }
                }
            }
            requestAnimationFrame(animateParticles);
        }

        resizeCanvas();
        animateParticles();
    </script>
</body>
</html>
