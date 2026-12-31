@extends('layouts.public')

@section('content')
@php
    $currency = $settings['currency_symbol'] ?? '৳';
    $waNumber = preg_replace('/\D+/', '', $settings['whatsapp_number'] ?? '');
    $waMessage = urlencode($settings['whatsapp_message'] ?? 'Hello!');
    $waUrl = $waNumber ? "https://wa.me/{$waNumber}?text={$waMessage}" : route('contact.index');

    $rankThemes = [
        ['card' => 'from-sky-50 to-white border-sky-200 hover:border-sky-400', 'badge' => 'bg-sky-600 text-white', 'bonus' => 'bg-sky-100 text-sky-800', 'reward' => 'bg-sky-50 border-sky-200 text-sky-900', 'btn' => 'bg-sky-600 hover:bg-sky-700 text-white'],
        ['card' => 'from-teal-50 to-white border-teal-200 hover:border-teal-400', 'badge' => 'bg-teal-600 text-white', 'bonus' => 'bg-teal-100 text-teal-800', 'reward' => 'bg-teal-50 border-teal-200 text-teal-900', 'btn' => 'bg-teal-600 hover:bg-teal-700 text-white'],
        ['card' => 'from-emerald-50 to-white border-emerald-200 hover:border-emerald-400', 'badge' => 'bg-emerald-600 text-white', 'bonus' => 'bg-emerald-100 text-emerald-800', 'reward' => 'bg-emerald-50 border-emerald-200 text-emerald-900', 'btn' => 'bg-emerald-600 hover:bg-emerald-700 text-white'],
        ['card' => 'from-indigo-50 to-white border-indigo-200 hover:border-indigo-400', 'badge' => 'bg-indigo-600 text-white', 'bonus' => 'bg-indigo-100 text-indigo-800', 'reward' => 'bg-indigo-50 border-indigo-200 text-indigo-900', 'btn' => 'bg-indigo-600 hover:bg-indigo-700 text-white'],
        ['card' => 'from-violet-50 to-white border-violet-200 hover:border-violet-400', 'badge' => 'bg-violet-600 text-white', 'bonus' => 'bg-violet-100 text-violet-800', 'reward' => 'bg-violet-50 border-violet-200 text-violet-900', 'btn' => 'bg-violet-600 hover:bg-violet-700 text-white'],
        ['card' => 'from-amber-50 to-white border-amber-300 hover:border-amber-500', 'badge' => 'bg-amber-600 text-white', 'bonus' => 'bg-amber-100 text-amber-900', 'reward' => 'bg-amber-50 border-amber-200 text-amber-950', 'btn' => 'bg-amber-600 hover:bg-amber-700 text-white'],
        ['card' => 'from-rose-50 via-amber-50/40 to-white border-rose-300 hover:border-rose-500', 'badge' => 'bg-gradient-to-r from-rose-600 to-amber-500 text-white', 'bonus' => 'bg-rose-100 text-rose-800', 'reward' => 'bg-rose-50 border-rose-200 text-rose-950', 'btn' => 'bg-gradient-to-r from-rose-600 to-amber-600 hover:opacity-95 text-white'],
    ];
@endphp

<!-- Dynamic Interactive Hero Slider Banner -->
<section id="hero-slider" class="relative overflow-hidden bg-navy-950 text-white" onmouseenter="pauseSlider()" onmouseleave="resumeSlider()">
    @if(isset($slides) && $slides->count() > 0)
        <div class="relative min-h-[420px] sm:min-h-[480px]">
            @foreach($slides as $sIdx => $slide)
                <div data-slide="{{ $sIdx }}"
                     class="hero-slide {{ $sIdx === 0 ? 'opacity-100 z-10 relative' : 'opacity-0 z-0 absolute inset-0 pointer-events-none' }} transition-opacity duration-700 bg-gradient-to-br {{ $slide->bg_gradient ?? 'from-navy-950 via-navy-900 to-indigo-950' }} py-16 sm:py-24 px-4 sm:px-6 min-h-[420px] sm:min-h-[480px] flex items-center">

                    @if($slide->image_path)
                        <img src="{{ route('media.show', $slide->image_path) }}" alt="{{ $slide->title }}"
                             class="absolute inset-0 w-full h-full object-cover opacity-95 pointer-events-none">
                        <div class="absolute inset-0 bg-gradient-to-t from-navy-950/55 via-navy-950/25 to-navy-950/35 pointer-events-none"></div>
                    @endif

                    <div class="relative max-w-5xl mx-auto text-center space-y-5 w-full drop-shadow-[0_2px_10px_rgba(0,0,0,0.65)]">
                        @if($slide->badge)
                            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-gold-500/15 border border-gold-400/30 text-gold-400 text-xs sm:text-sm font-semibold">
                                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                                {{ $slide->badge }}
                            </span>
                        @endif

                        <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight leading-snug">
                            {{ $slide->title }}
                        </h1>

                        @if($slide->subtitle)
                            <p class="text-base sm:text-lg text-slate-200 max-w-2xl mx-auto leading-relaxed">
                                {{ $slide->subtitle }}
                            </p>
                        @endif

                        <div class="flex flex-wrap justify-center gap-3 pt-2 pb-4">
                            @if($slide->cta_text)
                                <a href="{{ $slide->cta_link ?: '#packages' }}" class="px-7 py-3.5 rounded-xl bg-gold-500 hover:bg-gold-400 text-navy-950 font-extrabold text-sm sm:text-base shadow-lg transition-all">
                                    {{ $slide->cta_text }}
                                </a>
                            @endif
                            <a href="#calculator" class="px-7 py-3.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 text-white font-semibold text-sm sm:text-base transition-all">
                                লাভ হিসাব করুন
                            </a>
                            @if($waNumber)
                                <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="px-7 py-3.5 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white font-bold text-sm sm:text-base shadow-lg transition-all">
                                    WhatsApp এ কথা বলুন
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach

            @if($slides->count() > 1)
                <!-- Prev / Next Arrows -->
                <button type="button" onclick="prevSlide()" aria-label="Previous Slide"
                        class="hidden sm:flex absolute left-4 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-white/10 hover:bg-white/25 border border-white/20 items-center justify-center text-white transition-all">
                    &#10094;
                </button>
                <button type="button" onclick="nextSlide()" aria-label="Next Slide"
                        class="hidden sm:flex absolute right-4 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-white/10 hover:bg-white/25 border border-white/20 items-center justify-center text-white transition-all">
                    &#10095;
                </button>

                <!-- Slide Dots -->
                <div class="absolute bottom-12 left-1/2 -translate-x-1/2 z-20 flex items-center gap-2">
                    @foreach($slides as $sIdx => $slide)
                        <button type="button" data-slide-dot="{{ $sIdx }}" onclick="goToSlide({{ $sIdx }})" aria-label="Slide {{ $sIdx + 1 }}"
                                class="h-2.5 rounded-full transition-all {{ $sIdx === 0 ? 'w-8 bg-gold-400' : 'w-2.5 bg-white/40 hover:bg-white/70' }}"></button>
                    @endforeach
                </div>
            @endif
        </div>
    @else
        <!-- Fallback Hero if no slides active -->
        <div class="bg-gradient-to-b from-navy-950 to-navy-900 py-14 sm:py-20 px-4 sm:px-6 text-center space-y-6 max-w-5xl mx-auto">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-gold-500/15 border border-gold-400/30 text-gold-400 text-xs sm:text-sm font-semibold">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                {{ $settings['hero_badge'] ?? 'PSP & PSH Entrepreneur Project' }}
            </span>
            <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight leading-snug">
                {{ $settings['hero_headline'] ?? 'সহজ ও স্বচ্ছ বিনিয়োগে নিয়মিত মাসিক আয়' }}
            </h1>
            <p class="text-base sm:text-lg text-slate-300 max-w-2xl mx-auto leading-relaxed">
                {{ $settings['hero_description'] ?? '' }}
            </p>
        </div>
    @endif
</section>

<!-- 3-Step Simple Guide ("Easy to Get" — Sibling Slide Cards on Mobile) -->
<section class="max-w-6xl mx-auto px-4 sm:px-6 -mt-8 relative z-10">
    <div id="slider-steps" class="mobile-slider grid grid-cols-1 md:grid-cols-3 gap-4 card-3d-scene" data-dots="dots-steps">
        <div class="slide-card reveal-3d card-3d overflow-hidden bg-gradient-to-br from-sky-50 to-white rounded-2xl border-2 border-sky-200 shadow-lg p-3.5 sm:p-5 flex items-start gap-3 sm:gap-4">
            <div class="card-3d-glare"></div>
            <div class="w-9 h-9 sm:w-11 sm:h-11 rounded-xl bg-gradient-to-br from-sky-500 to-blue-600 text-white font-extrabold text-sm sm:text-base flex items-center justify-center shrink-0 shadow-md card-3d-depth">১</div>
            <div class="card-3d-depth">
                <span class="text-[10px] font-extrabold uppercase tracking-wider text-sky-600">ধাপ ১ / ৩ &bull; শুরু করুন</span>
                <h2 class="font-extrabold text-navy-900 text-sm sm:text-base">প্যাকেজ বাছাই করুন</h2>
                <p class="text-xs sm:text-sm text-slate-600 mt-0.5 leading-snug">আপনার বাজেট অনুযায়ী ১,০০০ টাকা থেকে শুরু করে যেকোনো প্যাকেজ বেছে নিন (সর্বনিম্ন মেয়াদ ৬ মাস)।</p>
            </div>
        </div>
        <div class="slide-card reveal-3d card-3d overflow-hidden bg-gradient-to-br from-emerald-50 to-white rounded-2xl border-2 border-emerald-200 shadow-lg p-3.5 sm:p-5 flex items-start gap-3 sm:gap-4" style="animation-delay: 80ms">
            <div class="card-3d-glare"></div>
            <div class="w-9 h-9 sm:w-11 sm:h-11 rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 text-white font-extrabold text-sm sm:text-base flex items-center justify-center shrink-0 shadow-md card-3d-depth">২</div>
            <div class="card-3d-depth">
                <span class="text-[10px] font-extrabold uppercase tracking-wider text-emerald-600">ধাপ ২ / ৩ &bull; নিয়মিত আয়</span>
                <h2 class="font-extrabold text-navy-900 text-sm sm:text-base">মাসিক লাভ ও কমিশন</h2>
                <p class="text-xs sm:text-sm text-slate-600 mt-0.5 leading-snug">প্রতি মাসে ৩% থেকে ১০% পর্যন্ত লাভ এবং টিম ও রেফার বোনাস পান।</p>
            </div>
        </div>
        <div class="slide-card reveal-3d card-3d overflow-hidden bg-gradient-to-br from-amber-50 to-white rounded-2xl border-2 border-amber-300 shadow-lg p-3.5 sm:p-5 flex items-start gap-3 sm:gap-4" style="animation-delay: 160ms">
            <div class="card-3d-glare"></div>
            <div class="w-9 h-9 sm:w-11 sm:h-11 rounded-xl bg-gradient-to-br from-amber-400 to-orange-500 text-navy-950 font-extrabold text-sm sm:text-base flex items-center justify-center shrink-0 shadow-md card-3d-depth">৩</div>
            <div class="card-3d-depth">
                <span class="text-[10px] font-extrabold uppercase tracking-wider text-amber-700">ধাপ ৩ / ৩ &bull; বড় অর্জন</span>
                <h2 class="font-extrabold text-navy-900 text-sm sm:text-base">র‍্যাংক বোনাস ও পুরস্কার</h2>
                <p class="text-xs sm:text-sm text-slate-600 mt-0.5 leading-snug">লক্ষ্য পূরণ করে মাসিক ফিক্সড বোনাস ও গাড়ি-বাড়ি ফান্ড জিতুন।</p>
            </div>
        </div>
    </div>
    <div id="dots-steps" class="md:hidden flex items-center justify-center gap-1.5 mt-1"></div>
</section>

<!-- Section 1: Clean, Color-Accented Investment Packages -->
<section id="packages" class="max-w-6xl mx-auto px-3 sm:px-6 pt-10 sm:pt-16">
    <div class="text-center max-w-2xl mx-auto mb-5 sm:mb-10">
        <h2 class="text-2xl sm:text-3xl font-extrabold text-navy-900">
            {{ $settings['packages_section_title'] ?? '১. ইনভেস্টমেন্ট প্যাকেজ এবং মাসিক আর.ও.আই (Monthly ROI)' }}
        </h2>
        <p class="text-sm sm:text-base text-slate-600 mt-2">প্রতিটি প্যাকেজে কত টাকা বিনিয়োগে মাসে কত লাভ পাবেন তা সহজভাবে দেওয়া হলো:</p>
        <div class="mt-6 flex flex-col sm:flex-row items-center justify-center gap-4">
            <div class="relative inline-flex">
                <span class="absolute -inset-1.5 rounded-full bg-amber-400/35 blur-md animate-pulse pointer-events-none"></span>
                <button type="button" onclick="playOverviewVoice()" data-voice-btn="overview"
                        class="btn-voice-3d relative inline-flex items-center gap-3 px-7 py-4 rounded-2xl bg-gradient-to-b from-amber-300 via-amber-400 to-orange-500 text-navy-950 text-sm sm:text-base font-extrabold border-t border-white/70 cursor-pointer">
                    <span class="w-9 h-9 rounded-xl bg-navy-900 text-amber-300 flex items-center justify-center shadow-inner text-base shrink-0">🔊</span>
                    <span class="text-left leading-tight">
                        <span class="voice-label block">পুরো প্ল্যান ভয়েসে শুনুন (Listen Overview)</span>
                        <span class="block text-[11px] font-bold text-navy-900/80">লাভ, কমিশন, দৈনিক আয় ও রেজিস্ট্রেশন গাইড</span>
                    </span>
                </button>
            </div>
            <button type="button" id="voice-lang-toggle" onclick="toggleVoiceLang()"
                    class="px-4 py-3 rounded-2xl bg-white hover:bg-slate-100 text-slate-800 text-xs font-extrabold border-2 border-slate-200 shadow-sm transition-colors">
                Voice: বাংলা
            </button>
        </div>
    </div>

    @if($packages->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center text-slate-500">
            No packages configured yet.
        </div>
    @else
        <div class="md:hidden flex justify-center mb-3">
            <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-100 border border-amber-300 text-amber-950 text-[11px] font-extrabold shadow-sm">
                <span class="swipe-arrow-l">&larr;</span>
                <span class="swipe-hand">👆</span>
                <span>সোয়াইপ করে সব প্যাকেজ দেখুন</span>
                <span class="swipe-arrow-r">&rarr;</span>
            </span>
        </div>
        <div id="slider-packages" class="mobile-slider grid grid-cols-1 md:grid-cols-3 gap-6 card-3d-scene" data-dots="dots-packages">
            @foreach($packages as $idx => $pkg)
                @php
                    $sampleAmount = max(1000, (float) $pkg->min_amount);
                    $sampleMinProfit = ($sampleAmount * (float) $pkg->min_roi) / 100;
                    $sampleMaxProfit = ($sampleAmount * (float) $pkg->max_roi) / 100;
                    $pkgWaText = urlencode("আসসালামু আলাইকুম, আমি {$pkg->name} ({$pkg->range_label}, ROI: {$pkg->roi_label}) সম্পর্কে জানতে চাই।");
                    $pkgWaUrl = $waNumber ? "https://wa.me/{$waNumber}?text={$pkgWaText}" : route('contact.index');
                    $pkgThemes = [
                        ['card' => 'border-sky-300 bg-gradient-to-b from-sky-50 via-white to-white shadow-md', 'top' => 'from-sky-500 to-blue-600', 'roi' => 'from-sky-600 to-blue-700', 'tag' => 'bg-sky-100 text-sky-800', 'why' => 'নতুন বিনিয়োগকারীদের জন্য সেরা শুরু'],
                        ['card' => 'border-amber-400 bg-gradient-to-b from-amber-50 via-white to-white shadow-2xl', 'top' => 'from-amber-400 via-orange-500 to-amber-500', 'roi' => 'from-amber-500 to-orange-600', 'tag' => 'bg-amber-100 text-amber-900', 'why' => 'সেরা ব্যালেন্স ও সবচেয়ে জনপ্রিয়'],
                        ['card' => 'border-emerald-400 bg-gradient-to-b from-emerald-50 via-white to-white shadow-lg', 'top' => 'from-emerald-500 to-teal-600', 'roi' => 'from-emerald-600 to-teal-700', 'tag' => 'bg-emerald-100 text-emerald-800', 'why' => 'সর্বোচ্চ মাসিক মুনাফার প্রিমিয়াম প্যাকেজ'],
                    ];
                    $pt = $pkgThemes[$idx % count($pkgThemes)];
                @endphp

                <div data-package-card="{{ $pkg->id }}"
                     style="animation-delay: {{ $idx * 90 }}ms"
                     onclick="selectPackage({{ $pkg->id }}, {{ (float) $pkg->min_amount }})"
                     class="slide-card reveal-3d package-card card-3d {{ $pkg->is_featured ? 'card-shimmer' : '' }} relative rounded-2xl sm:rounded-3xl overflow-hidden border-2 transition-all duration-300 hover:shadow-2xl cursor-pointer flex flex-col justify-between {{ $pt['card'] }}">
                    <div class="card-3d-glare"></div>
                    <div class="h-2 sm:h-2.5 w-full bg-gradient-to-r {{ $pt['top'] }}"></div>

                    <div class="p-4 sm:p-7 flex-1 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-1.5 sm:mb-2 card-3d-depth">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold {{ $pt['tag'] }}">
                                    প্যাকেজ {{ $idx + 1 }} / {{ $packages->count() }}
                                </span>
                                @if($pkg->is_featured)
                                    <span class="px-2 py-0.5 rounded-full bg-amber-400 text-navy-950 text-[10px] font-extrabold shadow-sm">
                                        ★ সবচেয়ে জনপ্রিয়
                                    </span>
                                @endif
                            </div>

                            <h3 class="text-lg sm:text-xl font-extrabold text-navy-900 card-3d-depth leading-tight">{{ $pkg->name }}</h3>
                            <p class="text-[11px] font-bold text-slate-500 mt-0.5">💡 {{ $pt['why'] }}</p>

                            <div class="mt-2.5 sm:mt-4 p-3 sm:p-4 rounded-xl sm:rounded-2xl bg-gradient-to-br {{ $pt['roi'] }} text-white shadow-lg card-3d-depth flex sm:block items-center justify-between gap-2">
                                <p class="text-[11px] font-semibold text-white/85">মাসিক লাভ (Monthly ROI)</p>
                                <p class="text-2xl sm:text-3xl font-extrabold sm:mt-0.5">{{ $pkg->roi_label }}</p>
                            </div>

                            <div class="mt-2.5 sm:mt-4 space-y-2 sm:space-y-3 text-xs sm:text-base">
                                <div class="flex justify-between items-center py-1.5 sm:py-2 border-b border-slate-200/70">
                                    <span class="text-slate-600 text-xs sm:text-sm">বিনিয়োগ সীমা:</span>
                                    <span class="font-extrabold text-navy-900 text-xs sm:text-sm">{{ $pkg->range_label }}</span>
                                </div>
                                <div class="flex justify-between items-center py-1 sm:py-1.5 border-b border-slate-200/70">
                                    <span class="text-slate-600 text-xs sm:text-sm">ন্যূনতম মেয়াদ:</span>
                                    <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-900 border border-amber-300 font-extrabold text-[11px] sm:text-xs">সর্বনিম্ন ৬ মাস</span>
                                </div>
                                <div class="p-2.5 sm:p-3.5 rounded-xl bg-emerald-50 border border-emerald-200">
                                    <p class="text-[10px] sm:text-[11px] text-emerald-800 font-bold">সহজ উদাহরণ (Significance):</p>
                                    <p class="text-xs sm:text-sm font-extrabold text-emerald-950 mt-0.5">
                                        {{ $currency }}{{ number_format($sampleAmount) }} দিলে মাসে {{ $currency }}{{ number_format($sampleMinProfit) }} – {{ $currency }}{{ number_format($sampleMaxProfit) }}
                                    </p>
                                </div>
                                @if($pkg->description)
                                    <p class="text-[11px] sm:text-sm text-slate-600 leading-snug sm:leading-relaxed line-clamp-2 sm:line-clamp-none">{{ $pkg->description }}</p>
                                @endif
                            </div>
                        </div>

                        <div class="mt-3 sm:mt-6 space-y-1.5 sm:space-y-2.5 card-3d-depth">
                            <button type="button"
                                    data-voice-btn="pkg-{{ $pkg->id }}"
                                    onclick="event.stopPropagation(); playPackageVoice({{ $pkg->id }})"
                                    class="w-full py-2 sm:py-2.5 rounded-xl bg-amber-400 hover:bg-amber-300 text-navy-950 font-extrabold text-xs sm:text-sm shadow-sm transition-colors flex items-center justify-center gap-1.5 sm:gap-2">
                                <span>🔊</span>
                                <span class="voice-label">ভয়েস শুনুন (Play Voice Guide)</span>
                            </button>
                            <a href="{{ auth()->check() && !auth()->user()->is_admin ? route('investor.dashboard', ['package' => $pkg->id]) : route('investor.register') }}"
                               onclick="event.stopPropagation()"
                               class="block w-full text-center py-2.5 sm:py-3 rounded-xl font-extrabold text-xs sm:text-sm transition-colors bg-emerald-600 hover:bg-emerald-700 text-white shadow-sm">
                                প্যাকেজ রিকোয়েস্ট করুন (Apply Now)
                            </a>
                            <div class="grid grid-cols-2 sm:grid-cols-1 gap-1.5 sm:gap-2.5">
                                <a href="#calculator"
                                   onclick="event.stopPropagation(); selectPackage({{ $pkg->id }}, {{ (float) $pkg->min_amount }})"
                                   class="block w-full text-center py-2 sm:py-2.5 px-2 rounded-xl font-bold text-[11px] sm:text-xs transition-colors bg-navy-900 hover:bg-navy-800 text-white">
                                    <span class="sm:hidden">লাভ হিসাব করুন</span>
                                    <span class="hidden sm:inline">এই প্যাকেজের লাভ হিসাব করুন</span>
                                </a>
                                @if($waNumber)
                                    <a href="{{ $pkgWaUrl }}" target="_blank" rel="noopener" onclick="event.stopPropagation()"
                                       class="block w-full text-center py-2 px-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-semibold text-[11px] sm:text-xs transition-colors border border-emerald-200/70 sm:border-0">
                                        <span class="sm:hidden">WhatsApp</span>
                                        <span class="hidden sm:inline">WhatsApp এ বিস্তারিত জানুন</span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div id="dots-packages" class="md:hidden flex items-center justify-center gap-1.5 mt-2"></div>
    @endif
</section>

<!-- Clean, Easy-to-Use Profit Calculator (Vibrant Color + 3D Effect) -->
<section id="calculator" class="max-w-6xl mx-auto px-3 sm:px-6 pt-10 sm:pt-14 card-3d-scene">
    <div class="reveal-3d relative overflow-hidden bg-gradient-to-br from-emerald-50 via-white to-indigo-50 rounded-2xl sm:rounded-3xl border-2 border-emerald-200 shadow-[0_18px_45px_-12px_rgba(16,185,129,0.28),0_6px_0_rgba(15,39,71,0.08)]">
        <div class="h-2 sm:h-2.5 w-full bg-gradient-to-r from-emerald-500 via-amber-400 to-indigo-600"></div>
        <div class="absolute -top-20 -right-20 w-56 h-56 bg-amber-300/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -left-16 w-56 h-56 bg-emerald-400/20 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative p-4 sm:p-10 grid grid-cols-1 lg:grid-cols-12 gap-4 sm:gap-8 items-center">
            <div class="lg:col-span-6 space-y-3.5 sm:space-y-6">
                <div>
                    <span class="inline-flex items-center gap-1.5 px-3 py-0.5 sm:py-1 rounded-full bg-emerald-600 text-white text-[10px] sm:text-xs font-extrabold uppercase tracking-wider shadow-sm">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-300 animate-pulse"></span>
                        সহজ লাভ ক্যালকুলেটর
                    </span>
                    <h2 class="text-xl sm:text-3xl font-extrabold text-navy-900 mt-1.5 sm:mt-2 leading-tight">কত টাকায় কত লাভ পাবেন?</h2>
                    <p class="text-xs sm:text-sm text-slate-600 mt-0.5 sm:mt-1">নিচের বাটন বা স্লাইডার ব্যবহার করে সাথে সাথে হিসাব দেখুন।</p>
                </div>

                <div>
                    <label class="block text-xs sm:text-sm font-extrabold text-navy-900 mb-1.5 sm:mb-2">১. অ্যামাউন্ট বাছাই করুন:</label>
                    <div class="grid grid-cols-3 sm:flex sm:flex-wrap gap-1.5 sm:gap-2 mb-2 sm:mb-3">
                        @foreach([10000 => '৳১০,০০০', 25000 => '৳২৫,০০০', 50000 => '৳৫০,০০০', 100000 => '৳১ লক্ষ', 200000 => '৳২ লক্ষ', 500000 => '৳৫ লক্ষ'] as $presetVal => $presetLabel)
                            <button type="button" onclick="setCalculatorAmount({{ $presetVal }})"
                                    class="px-2 py-1.5 sm:px-3.5 sm:py-2 rounded-lg sm:rounded-xl bg-white hover:bg-gradient-to-r hover:from-navy-900 hover:to-indigo-700 hover:text-white text-navy-900 border border-indigo-200/80 shadow-[0_3px_0_rgba(79,70,229,0.16)] active:translate-y-0.5 active:shadow-none text-[11px] sm:text-sm font-extrabold transition-all text-center">
                                {{ $presetLabel }}
                            </button>
                        @endforeach
                    </div>

                    <input id="calc-slider" type="range" min="1000" max="500000" step="1000" value="50000"
                           class="w-full accent-emerald-600 cursor-pointer mb-1.5 sm:mb-2">

                    <div class="relative">
                        <span class="absolute left-3.5 sm:left-4 top-1/2 -translate-y-1/2 font-extrabold text-emerald-700 text-sm sm:text-base">{{ $currency }}</span>
                        <input id="calc-amount" type="number" min="1000" step="500" value="50000"
                               class="w-full pl-8 sm:pl-9 pr-3 sm:pr-4 py-2 sm:py-3 rounded-xl bg-white border-2 border-emerald-300 text-navy-900 font-extrabold text-base sm:text-lg shadow-inner focus:outline-none focus:border-indigo-600 focus:ring-2 focus:ring-indigo-200 transition-all">
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between gap-2 mb-1.5 sm:mb-2">
                        <label class="block text-xs sm:text-sm font-extrabold text-navy-900">২. সময়কাল (কত মাস):</label>
                        <span class="px-2 py-0.5 rounded-full bg-amber-100 border border-amber-300 text-amber-900 text-[10px] sm:text-[11px] font-extrabold">সর্বনিম্ন ৬ মাস</span>
                    </div>
                    <div class="grid grid-cols-4 gap-1.5 sm:gap-2">
                        @foreach([6 => '৬ মাস', 12 => '১২ মাস', 18 => '১৮ মাস', 24 => '২৪ মাস'] as $mVal => $mLabel)
                            <button type="button" data-months="{{ $mVal }}" onclick="setCalculatorMonths({{ $mVal }})"
                                    class="month-pill py-1.5 sm:py-2.5 rounded-lg sm:rounded-xl text-[11px] sm:text-sm font-extrabold border-2 shadow-[0_3px_0_rgba(15,39,71,0.12)] active:translate-y-0.5 active:shadow-none transition-all {{ $mVal === 6 ? 'bg-navy-900 text-white border-navy-900' : 'bg-white text-slate-700 border-slate-200 hover:border-indigo-300 hover:bg-indigo-50' }}">
                                {{ $mLabel }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="lg:col-span-6 card-3d card-shimmer relative overflow-hidden bg-gradient-to-br from-navy-950 via-navy-900 to-indigo-950 rounded-2xl sm:rounded-3xl p-3.5 sm:p-8 border-2 border-amber-400/40 shadow-[0_20px_40px_-14px_rgba(11,29,58,0.55),0_6px_0_rgba(11,29,58,0.35)] space-y-2.5 sm:space-y-5 text-white">
                <div class="card-3d-glare"></div>
                <div class="absolute -top-16 -right-16 w-40 h-40 bg-emerald-500/20 rounded-full blur-2xl pointer-events-none"></div>
                <div class="absolute -bottom-16 -left-16 w-40 h-40 bg-amber-400/20 rounded-full blur-2xl pointer-events-none"></div>

                <div class="relative flex items-center justify-between gap-2 border-b border-white/15 pb-2 sm:pb-3 card-3d-depth">
                    <span class="text-xs sm:text-sm font-semibold text-slate-200 shrink-0">আপনার প্যাকেজ:</span>
                    <span id="calc-pkg-name" class="px-2.5 sm:px-3.5 py-0.5 sm:py-1 rounded-full bg-gradient-to-r from-amber-300 to-amber-500 text-navy-950 text-[10px] sm:text-xs font-extrabold text-right leading-tight shadow-md">—</span>
                </div>

                <div class="relative space-y-2 sm:space-y-4 card-3d-depth">
                    <div class="bg-gradient-to-r from-emerald-500 to-teal-500 rounded-xl sm:rounded-2xl p-2.5 sm:p-4 border border-emerald-300/40 shadow-[0_6px_0_rgba(4,120,87,0.45),0_12px_22px_rgba(16,185,129,0.28)] flex sm:block items-center justify-between gap-2">
                        <p class="text-[11px] sm:text-xs font-bold text-emerald-50">প্রতি মাসে লাভ পাবেন</p>
                        <p id="calc-monthly-roi" class="text-base sm:text-3xl font-extrabold text-white sm:mt-1 drop-shadow-sm">—</p>
                    </div>

                    <div class="grid grid-cols-2 gap-2 sm:gap-4">
                        <div class="bg-white/10 backdrop-blur-sm rounded-xl sm:rounded-2xl p-2.5 sm:p-4 border border-white/20 shadow-inner">
                            <p class="text-[10px] sm:text-xs font-semibold text-sky-200"><span id="calc-months-label">৬</span> মাসে মোট লাভ</p>
                            <p id="calc-total-roi" class="text-xs sm:text-xl font-extrabold text-amber-300 mt-0.5 sm:mt-1 leading-tight">—</p>
                        </div>
                        <div class="bg-gradient-to-br from-amber-400 to-orange-500 text-navy-950 rounded-xl sm:rounded-2xl p-2.5 sm:p-4 border border-white/40 shadow-[0_5px_0_rgba(180,83,9,0.5)]">
                            <p class="text-[10px] sm:text-xs text-navy-950/80 font-extrabold">মোট ফেরত (মূলধন+লাভ)</p>
                            <p id="calc-grand-total" class="text-xs sm:text-xl font-extrabold mt-0.5 sm:mt-1 leading-tight">—</p>
                        </div>
                    </div>
                </div>

                <div class="relative grid grid-cols-1 gap-1.5 sm:gap-2.5 card-3d-depth">
                    <button type="button" data-voice-btn="calculator" onclick="playCalculatorVoice()"
                            class="w-full py-2 sm:py-3 rounded-xl bg-gradient-to-b from-amber-300 via-amber-400 to-orange-500 hover:brightness-105 text-navy-950 font-extrabold text-xs sm:text-sm shadow-[0_4px_0_#b45309] active:translate-y-0.5 active:shadow-none transition-all flex items-center justify-center gap-1.5 sm:gap-2">
                        <span>🔊</span>
                        <span class="voice-label">এই লাভের হিসাব ভয়েসে শুনুন</span>
                    </button>
                    @if($waNumber)
                        <a href="{{ $waUrl }}" target="_blank" rel="noopener"
                           class="block w-full text-center py-2.5 sm:py-3.5 rounded-xl bg-gradient-to-b from-emerald-400 to-emerald-600 hover:brightness-105 text-white font-extrabold text-xs sm:text-sm shadow-[0_4px_0_#047857] active:translate-y-0.5 active:shadow-none transition-all">
                            WhatsApp এ এই প্ল্যান নিয়ে কথা বলুন
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Highlighted Portfolio Companies & Share Growth -->
<section id="companies" class="max-w-6xl mx-auto px-3 sm:px-6 pt-10 sm:pt-16">
    <div class="relative overflow-hidden rounded-2xl sm:rounded-3xl bg-gradient-to-br from-navy-950 via-navy-900 to-indigo-950 px-3 py-4 sm:p-10 shadow-2xl border border-gold-400/25">
        <div class="absolute -top-24 -right-24 w-72 h-72 bg-gold-500/15 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -left-24 w-72 h-72 bg-emerald-500/15 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative flex flex-col sm:flex-row sm:items-end justify-between gap-2.5 sm:gap-4 mb-4 sm:mb-8">
            <div>
                <span class="inline-flex items-center gap-1.5 sm:gap-2 px-3 py-0.5 sm:px-3.5 sm:py-1 rounded-full bg-gold-500/20 border border-gold-400/40 text-gold-400 text-[10px] sm:text-xs font-extrabold uppercase tracking-wider">
                    <span class="w-1.5 h-1.5 sm:w-2 sm:h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    হাইলাইটেড শেয়ার পোর্টফোলিও
                </span>
                <h2 class="text-lg sm:text-3xl font-extrabold text-white mt-1.5 sm:mt-2 leading-snug">
                    {{ $settings['companies_section_title'] ?? 'পোর্টফোলিও কোম্পানি ও শেয়ার পারফরম্যান্স' }}
                </h2>
                <p class="text-xs sm:text-base text-slate-300 mt-0.5 sm:mt-1">আমাদের সক্রিয় কোম্পানিগুলোর বর্তমান শেয়ার মূল্য, বিক্রি এবং গ্রোথ:</p>
            </div>
            <div class="bg-white/10 border border-white/15 rounded-xl sm:rounded-2xl px-3 py-1.5 sm:px-4 sm:py-2.5 text-white shrink-0 flex sm:block items-center justify-between gap-2">
                <span class="text-[11px] sm:text-xs text-slate-300 sm:block">মোট বিক্রিত শেয়ার</span>
                <span class="text-sm sm:text-lg font-extrabold text-gold-400">{{ number_format($companies->sum('shares_sold')) }} টি</span>
            </div>
        </div>

        @if($companies->isEmpty())
            <div class="relative bg-white/10 rounded-2xl border border-white/15 p-8 text-center text-slate-300">
                No companies added yet.
            </div>
        @else
            @php
                $companyAccents = [
                    'from-amber-400 to-orange-500',
                    'from-emerald-400 to-teal-500',
                    'from-sky-400 to-indigo-500',
                ];
            @endphp
            <div class="md:hidden relative flex justify-center mb-3">
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/15 border border-white/25 text-amber-300 text-[11px] font-extrabold backdrop-blur-sm">
                    <span class="swipe-arrow-l">&larr;</span>
                    <span class="swipe-hand">👆</span>
                    <span>সোয়াইপ করে সব কোম্পানি দেখুন</span>
                    <span class="swipe-arrow-r">&rarr;</span>
                </span>
            </div>
            <div id="slider-companies" class="mobile-slider relative grid grid-cols-1 md:grid-cols-3 gap-6 card-3d-scene" data-dots="dots-companies">
                @foreach($companies as $cIdx => $company)
                    @php
                        $accent = $companyAccents[$cIdx % count($companyAccents)];
                        $compWaText = urlencode("স্যার, আমি {$company->name} (শেয়ার মূল্য: {$currency}" . number_format($company->share_value, 2) . ") এর শেয়ার সম্পর্কে বিস্তারিত জানতে চাই।");
                        $compWaUrl = $waNumber ? "https://wa.me/{$waNumber}?text={$compWaText}" : route('contact.index');
                    @endphp
                    <div style="animation-delay: {{ $cIdx * 90 }}ms"
                         class="slide-card reveal-3d card-3d card-shimmer bg-white rounded-2xl sm:rounded-3xl overflow-hidden shadow-xl hover:shadow-2xl transition-all duration-300 flex flex-col justify-between border border-white/20">
                        <div class="card-3d-glare"></div>
                        <div class="h-2 sm:h-2.5 w-full bg-gradient-to-r {{ $accent }}"></div>
                        <div class="p-3.5 sm:p-6 flex-1 flex flex-col justify-between min-w-0">
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-1 sm:mb-1.5">
                                    <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">কোম্পানি {{ $cIdx + 1 }} / {{ $companies->count() }}</span>
                                    <span class="shrink-0 px-2 py-0.5 rounded-xl text-[10px] sm:text-[11px] font-extrabold {{ $company->growth_percent >= 0 ? 'bg-emerald-100 text-emerald-700 ring-1 ring-emerald-300' : 'bg-rose-100 text-rose-700 ring-1 ring-rose-300' }}">
                                        {{ $company->growth_percent >= 0 ? '▲ +' : '▼ ' }}{{ number_format($company->growth_percent, 2) }}% গ্রোথ
                                    </span>
                                </div>
                                <div class="card-3d-depth">
                                    @if($company->sector)
                                        <span class="inline-block px-2 py-0.5 rounded-md bg-navy-900/5 text-amber-700 text-[10px] sm:text-[11px] font-extrabold uppercase tracking-wide">{{ $company->sector }}</span>
                                    @endif
                                    <h3 class="text-base sm:text-xl font-extrabold text-navy-900 mt-1 sm:mt-1.5 leading-snug">{{ $company->name }}</h3>
                                </div>
                                @if($company->description)
                                    <p class="text-xs sm:text-sm text-slate-600 mt-1.5 sm:mt-3 leading-snug sm:leading-relaxed line-clamp-2 sm:line-clamp-none">{{ $company->description }}</p>
                                @endif
                            </div>

                            <div class="mt-3 sm:mt-5 pt-2.5 sm:pt-4 border-t border-slate-100 space-y-2 sm:space-y-3.5 card-3d-depth">
                                <div class="grid grid-cols-2 gap-2 sm:gap-3">
                                    <div class="bg-slate-50 rounded-xl sm:rounded-2xl p-2 sm:p-3 border border-slate-200/70">
                                        <span class="text-[10px] sm:text-[11px] text-slate-500 block font-semibold">শেয়ার মূল্য</span>
                                        <span class="text-sm sm:text-lg font-extrabold text-navy-900">{{ $currency }}{{ number_format($company->share_value, 2) }}</span>
                                    </div>
                                    <div class="bg-slate-50 rounded-xl sm:rounded-2xl p-2 sm:p-3 border border-slate-200/70">
                                        <span class="text-[10px] sm:text-[11px] text-slate-500 block font-semibold">বিক্রিত শেয়ার</span>
                                        <span class="text-sm sm:text-lg font-extrabold text-navy-900">{{ number_format($company->shares_sold) }} টি</span>
                                    </div>
                                </div>

                                @if($company->total_shares > 0)
                                    <div>
                                        <div class="flex justify-between text-[11px] sm:text-xs text-slate-600 mb-1 sm:mb-1.5">
                                            <span class="font-semibold">বিক্রি সম্পন্ন</span>
                                            <span class="font-extrabold text-navy-900">{{ $company->sold_percent }}%</span>
                                        </div>
                                        <div class="w-full h-2 sm:h-2.5 bg-slate-100 rounded-full overflow-hidden">
                                            <div class="h-full bg-gradient-to-r {{ $accent }} rounded-full" style="width: {{ $company->sold_percent }}%"></div>
                                        </div>
                                    </div>
                                @endif

                                @if($waNumber)
                                    <a href="{{ $compWaUrl }}" target="_blank" rel="noopener"
                                       class="block w-full text-center py-2 sm:py-2.5 rounded-xl bg-navy-900 hover:bg-navy-800 text-white font-bold text-xs transition-colors">
                                        শেয়ার সম্পর্কে জানুন (WhatsApp)
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div id="dots-companies" class="md:hidden relative flex items-center justify-center gap-1.5 mt-2"></div>
        @endif
    </div>
</section>

<!-- Section 2: Unified Referral Commission (One-Time on Investment & Monthly on Investment Profit) -->
<section id="payouts" class="max-w-6xl mx-auto px-3 sm:px-6 pt-10 sm:pt-16">
    @php
        $initSales = 100000;
        $initPkg = $packages->first(fn ($p) => $initSales >= (float) $p->min_amount && ($p->max_amount === null || $initSales <= (float) $p->max_amount))
            ?? $packages->last();
        $initAvgRoi = $initPkg ? (((float) $initPkg->min_roi + (float) ($initPkg->max_roi ?: $initPkg->min_roi)) / 2) : 6;
        $initMonthlyProfit = round(($initSales * $initAvgRoi) / 100);
    @endphp
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 sm:gap-4 mb-4 sm:mb-8">
        <div>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-navy-900">
                {{ $settings['payouts_section_title'] ?? '২. রেফার কমিশন (Referral Commission)' }}
            </h2>
            <p class="text-sm sm:text-base text-slate-600 mt-1">বাম পাশে বিনিয়োগের উপর <strong>এককালীন</strong> রেফার কমিশন এবং ডান পাশে বিনিয়োগ লাভের উপর <strong>মাসিক</strong> রেফার কমিশন।</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <button type="button" data-voice-btn="payout-all" onclick="playPayoutVoice('all')"
                    class="px-4 py-2.5 rounded-2xl bg-amber-400 hover:bg-amber-300 text-navy-950 font-extrabold text-xs sm:text-sm shadow-sm transition-colors flex items-center gap-2 shrink-0">
                <span>🔊</span>
                <span class="voice-label">রেফার কমিশন ভয়েসে শুনুন</span>
            </button>
            <div class="bg-white border border-slate-200 rounded-2xl px-4 py-2.5 flex items-center gap-3 shadow-sm">
                <label for="comm-amount" class="text-xs sm:text-sm font-bold text-slate-700">উদাহরণ বিনিয়োগ ({{ $currency }}):</label>
                <input id="comm-amount" type="number" min="1000" step="5000" value="100000"
                       class="w-28 px-3 py-1.5 rounded-lg bg-slate-50 border border-slate-300 text-sm font-extrabold text-navy-900 outline-none focus:border-navy-900">
            </div>
        </div>
    </div>

    <div class="md:hidden flex justify-center mb-3">
        <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-indigo-50 border border-indigo-200 text-indigo-900 text-[11px] font-extrabold shadow-sm">
            <span class="swipe-arrow-l">&larr;</span>
            <span class="swipe-hand">👆</span>
            <span>এককালীন ও মাসিক রেফার কমিশন সোয়াইপ করুন</span>
            <span class="swipe-arrow-r">&rarr;</span>
        </span>
    </div>
    <div id="slider-payouts" class="mobile-slider grid grid-cols-1 md:grid-cols-2 gap-6 card-3d-scene" data-dots="dots-payouts">
        <div class="slide-card reveal-3d card-3d bg-white rounded-2xl sm:rounded-3xl border-2 border-indigo-200 shadow-lg overflow-hidden">
            <div class="card-3d-glare"></div>
            <div class="bg-gradient-to-r from-navy-900 to-indigo-800 text-white px-4 py-3 sm:px-6 sm:py-4 flex items-center justify-between gap-2">
                <div>
                    <span class="text-[10px] text-amber-300 font-extrabold uppercase tracking-wider">রেফার কমিশন ১ / ২ &bull; এককালীন</span>
                    <h3 class="font-bold text-sm sm:text-lg">এককালীন রেফার কমিশন (On Investment)</h3>
                </div>
                <span class="text-[11px] sm:text-xs bg-amber-400 text-navy-950 font-extrabold px-2.5 py-0.5 sm:py-1 rounded-full shrink-0">মোট {{ $teamPayouts->sum('percentage') }}%</span>
            </div>
            <div class="px-4 py-2 sm:px-6 bg-indigo-50 border-b border-indigo-100 text-[11px] sm:text-xs font-bold text-indigo-900">
                💰 বিনিয়োগ অনুমোদনের সময় মূল টাকার উপর <strong>একবার</strong> পাবেন:
            </div>
            <div class="p-3.5 sm:p-6 divide-y divide-slate-100 card-3d-depth">
                @forelse($teamPayouts as $payout)
                    <div class="py-2 sm:py-3 flex items-center justify-between text-xs sm:text-base">
                        <span class="font-semibold text-slate-800">{{ $payout->level_label }}</span>
                        <div class="flex items-center gap-2 sm:gap-3">
                            <span class="comm-preview text-[11px] sm:text-xs font-bold text-indigo-700 bg-indigo-50 px-2 sm:px-2.5 py-0.5 sm:py-1 rounded-lg" data-comm-kind="onetime" data-pct="{{ (float) $payout->percentage }}">
                                {{ $currency }}{{ number_format($initSales * (float) $payout->percentage / 100) }}
                            </span>
                            <span class="font-extrabold text-navy-900 w-12 sm:w-14 text-right">{{ $payout->percentage_label }}</span>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-slate-500 py-4">No one-time referral commission tiers configured.</p>
                @endforelse
                <div class="pt-3 sm:pt-4 mt-1 sm:mt-2 border-t-0">
                    <button type="button"
                            data-voice-btn="payout-team"
                            onclick="playPayoutVoice('team')"
                            class="w-full py-2 sm:py-2.5 rounded-xl bg-amber-400 hover:bg-amber-300 text-navy-950 font-extrabold text-xs sm:text-sm shadow-sm transition-colors flex items-center justify-center gap-2">
                        <span>🔊</span>
                        <span class="voice-label">এককালীন রেফার কমিশন শুনুন</span>
                    </button>
                </div>
            </div>
        </div>

        <div class="slide-card reveal-3d card-3d bg-white rounded-2xl sm:rounded-3xl border-2 border-emerald-200 shadow-lg overflow-hidden" style="animation-delay: 100ms">
            <div class="card-3d-glare"></div>
            <div class="bg-gradient-to-r from-emerald-800 to-teal-700 text-white px-4 py-3 sm:px-6 sm:py-4 flex items-center justify-between gap-2">
                <div>
                    <span class="text-[10px] text-emerald-200 font-extrabold uppercase tracking-wider">রেফার কমিশন ২ / ২ &bull; মাসিক লাভের উপর</span>
                    <h3 class="font-bold text-sm sm:text-lg">মাসিক রেফার কমিশন (On Investment Profit)</h3>
                </div>
                <span class="text-[11px] sm:text-xs bg-white text-emerald-900 font-extrabold px-2.5 py-0.5 sm:py-1 rounded-full shrink-0">মোট {{ $referralPayouts->sum('percentage') }}%</span>
            </div>
            <div class="px-4 py-2 sm:px-6 bg-emerald-50 border-b border-emerald-100 text-[11px] sm:text-xs font-bold text-emerald-900">
                📈 মাসিক লাভ (<span id="comm-profit-base">{{ $currency }}{{ number_format($initMonthlyProfit) }}</span>, গড় <span id="comm-roi-avg">{{ $initAvgRoi }}%</span> ROI) এর উপর <strong>প্রতি মাসে</strong> পাবেন:
            </div>
            <div class="p-3.5 sm:p-6 divide-y divide-slate-100 card-3d-depth">
                @forelse($referralPayouts as $payout)
                    <div class="py-2 sm:py-3 flex items-center justify-between text-xs sm:text-base">
                        <span class="font-semibold text-slate-800">{{ $payout->level_label }}</span>
                        <div class="flex items-center gap-2 sm:gap-3">
                            <span class="comm-preview text-[11px] sm:text-xs font-bold text-emerald-700 bg-emerald-50 px-2 sm:px-2.5 py-0.5 sm:py-1 rounded-lg" data-comm-kind="profit" data-pct="{{ (float) $payout->percentage }}">
                                {{ $currency }}{{ number_format($initMonthlyProfit * (float) $payout->percentage / 100) }}/মাস
                            </span>
                            <span class="font-extrabold text-navy-900 w-12 sm:w-14 text-right">{{ $payout->percentage_label }}</span>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-slate-500 py-4">No monthly profit referral commission tiers configured.</p>
                @endforelse
                <div class="pt-3 sm:pt-4 mt-1 sm:mt-2 border-t-0">
                    <button type="button"
                            data-voice-btn="payout-referral"
                            onclick="playPayoutVoice('referral')"
                            class="w-full py-2 sm:py-2.5 rounded-xl bg-amber-400 hover:bg-amber-300 text-navy-950 font-extrabold text-xs sm:text-sm shadow-sm transition-colors flex items-center justify-center gap-2">
                        <span>🔊</span>
                        <span class="voice-label">মাসিক রেফার কমিশন শুনুন</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div id="dots-payouts" class="md:hidden flex items-center justify-center gap-1.5 mt-2"></div>
</section>

<!-- Section 3: Bangla-Explained, Color-Coded Leadership Ranks with Detail Modal -->
<section id="ranks" class="max-w-6xl mx-auto px-3 sm:px-6 pt-10 sm:pt-16">
    <div class="text-center max-w-3xl mx-auto mb-4 sm:mb-8">
        <h2 class="text-xl sm:text-3xl font-extrabold text-navy-900">
            {{ $settings['ranks_section_title'] ?? '৩. নেতৃত্ব পদমর্যাদা, বোনাস এবং ইনসেন্টিভ (Leadership Ranks)' }}
        </h2>
        <p class="text-xs sm:text-base text-slate-600 mt-1 sm:mt-2">সহজ কথায়: আপনার ২টি টিমের (Leg A + Leg B) মোট সেলস লক্ষ্য পূরণ হলেই আপনি প্রতি মাসে ফিক্সড বেতন/বোনাস ও বিশেষ পুরস্কার পাবেন।</p>
    </div>

    <!-- Plain Bangla Guide Box -->
    <div class="bg-gradient-to-r from-navy-900 to-indigo-900 text-white rounded-2xl p-3.5 sm:p-6 mb-4 sm:mb-8 shadow-md">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-2 sm:gap-4 text-xs sm:text-sm">
            <div class="bg-white/10 rounded-xl p-2.5 sm:p-4">
                <p class="font-bold text-gold-400">১. ২টি টিম (২.৫L + ২.৫L মানে কী?)</p>
                <p class="text-slate-200 mt-0.5 sm:mt-1 leading-snug">আপনার ২টি টিম (A ও B) থাকবে। যেমন ৫ লক্ষ লক্ষ্যে প্রতিটি টিম থেকে ২.৫ লক্ষ টাকা সেলস হতে হবে।</p>
            </div>
            <div class="bg-white/10 rounded-xl p-2.5 sm:p-4">
                <p class="font-bold text-emerald-300">২. মাসিক ফিক্সড বোনাস (Key Profit)</p>
                <p class="text-slate-200 mt-0.5 sm:mt-1 leading-snug">একবার র‍্যাংক অর্জন করলে প্রতি মাসে ১,৫০০ টাকা থেকে ১,০০,০০০ টাকা পর্যন্ত ফিক্সড আয় পাবেন।</p>
            </div>
            <div class="bg-white/10 rounded-xl p-2.5 sm:p-4">
                <p class="font-bold text-sky-300">৩. এককালীন পুরস্কার ও ফান্ড</p>
                <p class="text-slate-200 mt-0.5 sm:mt-1 leading-snug">প্রতিটি ধাপে পাবেন স্মার্টফোন, কক্সবাজার ট্যুর, গাড়ি-বাড়ি ফান্ড এবং কোম্পানির প্রফিট শেয়ার।</p>
            </div>
        </div>
    </div>

    @if($ranks->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center text-slate-500">
            No leadership ranks configured.
        </div>
    @else
        <div class="md:hidden flex justify-center mb-3">
            <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-purple-50 border border-purple-200 text-purple-900 text-[11px] font-extrabold shadow-sm">
                <span class="swipe-arrow-l">&larr;</span>
                <span class="swipe-hand">👆</span>
                <span>সোয়াইপ করে সব র‍্যাংক দেখুন ({{ $ranks->count() }} টি)</span>
                <span class="swipe-arrow-r">&rarr;</span>
            </span>
        </div>
        <div id="slider-ranks" class="mobile-slider grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 card-3d-scene" data-dots="dots-ranks">
            @foreach($ranks as $idx => $rank)
                @php
                    $theme = $rankThemes[$idx % count($rankThemes)];
                    $yearlyBonus = (float) $rank->monthly_bonus * 12;
                @endphp
                <div onclick="openRankModal({{ $idx }})"
                     style="animation-delay: {{ min(350, $idx * 60) }}ms"
                     class="slide-card reveal-3d card-3d overflow-hidden bg-gradient-to-br {{ $theme['card'] }} rounded-2xl sm:rounded-3xl border-2 shadow-md hover:shadow-2xl transition-all duration-300 p-4 sm:p-6 flex flex-col justify-between cursor-pointer">
                    <div class="card-3d-glare"></div>
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-1.5 sm:mb-2">
                            <span class="text-[10px] font-extrabold uppercase text-slate-500 tracking-wider">র‍্যাংক ধাপ {{ $idx + 1 }} / {{ $ranks->count() }}</span>
                            <span class="px-2 py-0.5 rounded-xl text-[10px] sm:text-[11px] font-extrabold {{ $theme['bonus'] }}">
                                মাসে {{ $rank->bonus_label }}
                            </span>
                        </div>
                        <div class="flex items-center gap-2 mb-2 sm:mb-3 card-3d-depth">
                            <span class="px-2.5 py-0.5 sm:px-3 sm:py-1 rounded-xl text-[11px] sm:text-xs font-extrabold shrink-0 {{ $theme['badge'] }}">
                                {{ $rank->rank_code }}
                            </span>
                            <h3 class="text-base sm:text-lg font-extrabold text-navy-900 leading-tight">{{ $rank->rank_name }}</h3>
                        </div>

                        <!-- Key Profit Highlight -->
                        <div class="mt-2 sm:mt-3 p-2.5 sm:p-3 rounded-xl bg-white/95 border border-slate-200/80 shadow-sm card-3d-depth">
                            <p class="text-[10px] sm:text-[11px] font-semibold text-slate-500">মূল লাভ — বাৎসরিক ফিক্সড আয় (Key Profit):</p>
                            <p class="text-sm sm:text-base font-extrabold text-emerald-700 mt-0.5">
                                বছরে {{ $currency }}{{ number_format($yearlyBonus) }} (মাসে {{ $rank->bonus_label }})
                            </p>
                        </div>

                        <div class="mt-2 sm:mt-3 text-xs sm:text-sm text-slate-700">
                            <p class="font-bold text-navy-900">কীভাবে পাবেন (লক্ষ্য):</p>
                            <p class="mt-0.5 leading-snug">{{ $rank->target_label }}</p>
                        </div>
                    </div>

                    <div class="mt-3 sm:mt-5 space-y-1.5 sm:space-y-2.5 card-3d-depth">
                        <div class="p-2 sm:p-3 rounded-xl border text-xs sm:text-sm font-bold {{ $theme['reward'] }}">
                            🎁 পুরস্কার: {{ $rank->incentive }}
                        </div>
                        <div class="grid grid-cols-2 sm:grid-cols-1 gap-1.5 sm:gap-2.5">
                            <button type="button" data-voice-btn="rank-{{ $idx }}" onclick="event.stopPropagation(); playRankVoice({{ $idx }})"
                                    class="w-full py-2 sm:py-2.5 px-2 rounded-xl bg-amber-400 hover:bg-amber-300 text-navy-950 font-extrabold text-[11px] sm:text-xs transition-all flex items-center justify-center gap-1">
                                <span>🔊</span>
                                <span class="voice-label">ভয়েস শুনুন</span>
                            </button>
                            <button type="button" onclick="event.stopPropagation(); openRankModal({{ $idx }})"
                                    class="w-full py-2 sm:py-2.5 px-2 rounded-xl text-[11px] sm:text-xs font-bold transition-all {{ $theme['btn'] }}">
                                <span class="sm:hidden">বিস্তারিত দেখুন &rarr;</span>
                                <span class="hidden sm:inline">বিস্তারিত ব্যাখ্যা দেখুন (View Details) &rarr;</span>
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div id="dots-ranks" class="md:hidden flex items-center justify-center gap-1.5 mt-2"></div>
    @endif
</section>

<!-- Complete Investment Journey: Register → Request → Authority Process → Daily Profit -->
<section id="process" class="max-w-6xl mx-auto px-3 sm:px-6 pt-10 sm:pt-16">
    <div class="text-center max-w-3xl mx-auto mb-4 sm:mb-8">
        <span class="inline-block px-3 py-0.5 sm:px-3.5 sm:py-1 rounded-full bg-indigo-100 text-indigo-800 text-[10px] sm:text-xs font-extrabold uppercase tracking-wider">সম্পূর্ণ প্রক্রিয়া গাইড</span>
        <h2 class="text-xl sm:text-3xl font-extrabold text-navy-900 mt-1.5 sm:mt-2 leading-tight">
            কীভাবে রেজিস্ট্রেশন, বিনিয়োগ ও প্রতিদিন লাভ পাবেন?
        </h2>
        <p class="text-xs sm:text-base text-slate-600 mt-1">স্বচ্ছ ৪টি ধাপে আপনার বিনিয়োগ অনুমোদন থেকে শুরু করে প্রতিদিন ব্যালেন্সে লাভ যুক্ত হওয়ার সম্পূর্ণ প্রক্রিয়া:</p>
    </div>

    <div class="md:hidden flex justify-center mb-2">
        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-sky-50 border border-sky-200 text-sky-900 text-[11px] font-extrabold shadow-sm">
            <span class="swipe-arrow-l">&larr;</span>
            <span class="swipe-hand">👆</span>
            <span>৪টি ধাপ দেখতে সোয়াইপ করুন</span>
            <span class="swipe-arrow-r">&rarr;</span>
        </span>
    </div>
    <div id="slider-process" class="mobile-slider grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 card-3d-scene" data-dots="dots-process">
        <div class="slide-card reveal-3d card-3d overflow-hidden bg-gradient-to-br from-sky-50 to-white rounded-2xl sm:rounded-3xl border-2 border-sky-200 shadow-md p-4 sm:p-6 space-y-2 sm:space-y-3">
            <div class="card-3d-glare"></div>
            <span class="inline-flex px-2.5 py-0.5 sm:px-3 sm:py-1 rounded-xl bg-sky-600 text-white text-[10px] sm:text-xs font-extrabold card-3d-depth">ধাপ ১ / ৪</span>
            <h3 class="text-base sm:text-lg font-extrabold text-navy-900 card-3d-depth">OTP ও NID দিয়ে রেজিস্ট্রেশন</h3>
            <p class="text-xs sm:text-sm text-slate-600 leading-snug sm:leading-relaxed">সঠিক মোবাইল নম্বরে SMS OTP ভেরিফিকেশন ও জাতীয় পরিচয়পত্রের ছবি দিয়ে নিরাপদ মেম্বার অ্যাকাউন্ট তৈরি করুন।</p>
        </div>

        <div class="slide-card reveal-3d card-3d overflow-hidden bg-gradient-to-br from-indigo-50 to-white rounded-2xl sm:rounded-3xl border-2 border-indigo-200 shadow-md p-4 sm:p-6 space-y-2 sm:space-y-3" style="animation-delay: 80ms">
            <div class="card-3d-glare"></div>
            <span class="inline-flex px-2.5 py-0.5 sm:px-3 sm:py-1 rounded-xl bg-indigo-600 text-white text-[10px] sm:text-xs font-extrabold card-3d-depth">ধাপ ২ / ৪</span>
            <h3 class="text-base sm:text-lg font-extrabold text-navy-900 card-3d-depth">রিকোয়েস্ট ও কর্তৃপক্ষের রেসপন্স</h3>
            <p class="text-xs sm:text-sm text-slate-600 leading-snug sm:leading-relaxed">পছন্দের প্যাকেজ, অ্যামাউন্ট ও সর্বনিম্ন ৬ মাসের মেয়াদ দিয়ে রিকোয়েস্ট পাঠান। কর্তৃপক্ষ ফোন/হোয়াটসঅ্যাপে যোগাযোগ করে পোর্টালে ব্যাংক বা মোবাইল ব্যাংকিং কার্ড পাঠাবে ও বাংলা SMS দেবে।</p>
        </div>

        <div class="slide-card reveal-3d card-3d overflow-hidden bg-gradient-to-br from-amber-50 to-white rounded-2xl sm:rounded-3xl border-2 border-amber-300 shadow-md p-4 sm:p-6 space-y-2 sm:space-y-3" style="animation-delay: 160ms">
            <div class="card-3d-glare"></div>
            <span class="inline-flex px-2.5 py-0.5 sm:px-3 sm:py-1 rounded-xl bg-amber-500 text-navy-950 text-[10px] sm:text-xs font-extrabold card-3d-depth">ধাপ ৩ / ৪</span>
            <h3 class="text-base sm:text-lg font-extrabold text-navy-900 card-3d-depth">রসিদ আপলোড ও অফিসিয়াল রসিদ</h3>
            <p class="text-xs sm:text-sm text-slate-600 leading-snug sm:leading-relaxed">নির্ধারিত মাধ্যমে পেমেন্ট করে শুধু রসিদ/স্ক্রিনশট আপলোড করুন। যাচাই শেষে কর্তৃপক্ষ আপনাকে প্রিন্টযোগ্য অফিসিয়াল ব্যাংক ও থার্মাল রসিদ দেবে।</p>
        </div>

        <div class="slide-card reveal-3d card-3d overflow-hidden bg-gradient-to-br from-emerald-50 to-white rounded-2xl sm:rounded-3xl border-2 border-emerald-300 shadow-md p-4 sm:p-6 space-y-2 sm:space-y-3" style="animation-delay: 240ms">
            <div class="card-3d-glare"></div>
            <span class="inline-flex px-2.5 py-0.5 sm:px-3 sm:py-1 rounded-xl bg-emerald-600 text-white text-[10px] sm:text-xs font-extrabold card-3d-depth">ধাপ ৪ / ৪</span>
            <h3 class="text-base sm:text-lg font-extrabold text-navy-900 card-3d-depth">প্রতিদিন ব্যালেন্সে লাভ যোগ</h3>
            <p class="text-xs sm:text-sm text-slate-600 leading-snug sm:leading-relaxed">অনুমোদনের পর থেকে প্রতিদিন প্যাকেজের গড় মাসিক লাভ ÷ ৩০ হারে স্বয়ংক্রিয়ভাবে ব্যালেন্সে লাভ যোগ হয় — যা লাইভ গ্রাফ ও আলাদা প্যাকেজ কার্ডে দেখা যাবে।</p>
        </div>
    </div>
    <div id="dots-process" class="md:hidden flex items-center justify-center gap-1.5 mt-2"></div>

    <div class="mt-8 text-center">
        <a href="{{ auth()->check() && !auth()->user()->is_admin ? route('investor.dashboard') : route('investor.register') }}"
           class="inline-flex items-center gap-2 px-8 py-4 rounded-2xl bg-gradient-to-r from-navy-900 to-emerald-700 hover:opacity-95 text-white font-extrabold text-sm sm:text-base shadow-xl transition-all">
            <span>{{ auth()->check() && !auth()->user()->is_admin ? 'মেম্বার পোর্টালে যান' : 'এখনই রেজিস্ট্রেশন শুরু করুন' }}</span>
            <span>&rarr;</span>
        </a>
    </div>
</section>

<!-- Rank Detail Modal (Bangla Explanation + Key Profit) -->
<div id="rank-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-navy-950/75 backdrop-blur-sm p-4" onclick="closeRankModal()">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl space-y-5 relative" onclick="event.stopPropagation()">
        <button type="button" onclick="closeRankModal()" aria-label="Close" class="absolute top-4 right-4 w-9 h-9 rounded-full bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-600 font-bold">✕</button>

        <div>
            <span id="modal-rank-code" class="inline-block px-3 py-1 rounded-xl bg-navy-900 text-gold-400 text-xs font-extrabold"></span>
            <h3 id="modal-rank-name" class="text-2xl font-extrabold text-navy-900 mt-2"></h3>
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200">
                <p class="text-xs text-emerald-700 font-semibold">মাসিক ফিক্সড বোনাস</p>
                <p id="modal-monthly-bonus" class="text-lg font-extrabold text-emerald-900 mt-0.5"></p>
            </div>
            <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200">
                <p class="text-xs text-amber-800 font-semibold">বাৎসরিক আয় (১২ মাস)</p>
                <p id="modal-yearly-bonus" class="text-lg font-extrabold text-amber-950 mt-0.5"></p>
            </div>
        </div>

        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-1.5 text-sm">
            <p class="font-bold text-navy-900">লক্ষ্য ও শর্ত (Target Explanation):</p>
            <p id="modal-target" class="font-semibold text-slate-700"></p>
            <p class="text-xs text-slate-600 leading-relaxed pt-1">
                আপনার অধীনে থাকা ২টি টিমের (লেগ A এবং লেগ B) সম্মিলিত সেলস এই লক্ষ্যে পৌঁছালেই আপনি এই পদবি ও মাসিক বোনাস অর্জন করবেন।
            </p>
        </div>

        <div class="p-4 rounded-2xl bg-indigo-50 border border-indigo-200">
            <p class="text-xs font-semibold text-indigo-700">বিশেষ ইনসেন্টিভ ও পুরস্কার</p>
            <p id="modal-incentive" class="text-base font-extrabold text-indigo-950 mt-0.5"></p>
        </div>

        <button id="modal-voice-btn" type="button" data-voice-btn="rank-modal" onclick="playModalRankVoice()"
                class="w-full py-3 rounded-xl bg-amber-400 hover:bg-amber-300 text-navy-950 font-extrabold text-sm shadow transition-colors flex items-center justify-center gap-2">
            <span>🔊</span>
            <span class="voice-label">এই র‍্যাংক সম্পর্কে ভয়েসে শুনুন</span>
        </button>

        @if($waNumber)
            <a id="modal-wa-link" href="{{ $waUrl }}" target="_blank" rel="noopener"
               class="block w-full text-center py-3.5 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white font-bold text-sm shadow transition-colors">
                WhatsApp এ এই র‍্যাংক সম্পর্কে জানুন
            </a>
        @endif
    </div>
</div>

<!-- Floating Voice Status Bar (Visible while speaking) -->
<div id="voice-status-bar" class="fixed bottom-5 left-5 z-50 hidden items-center gap-3 bg-navy-900 text-white px-4 py-3 rounded-2xl shadow-2xl border border-gold-400/40 max-w-xs sm:max-w-sm">
    <span class="w-3 h-3 rounded-full bg-emerald-400 animate-ping shrink-0"></span>
    <div class="min-w-0 flex-1">
        <p class="text-[11px] text-gold-400 font-bold uppercase tracking-wider">Voice Guide Playing</p>
        <p id="voice-status-text" class="text-xs font-semibold truncate">Playing...</p>
    </div>
    <button type="button" onclick="stopVoice()" class="px-3 py-1.5 rounded-lg bg-rose-500 hover:bg-rose-600 text-white text-xs font-bold shrink-0">
        Stop
    </button>
</div>
@endsection

@push('scripts')
<script>
    const packagesData = @json($packages->values());
    const ranksData = @json($ranks->values());
    const teamPayoutsData = @json($teamPayouts->values());
    const referralPayoutsData = @json($referralPayouts->values());
    const currencySymbol = @json($currency);
    const waNumberBase = @json($waNumber);
    let selectedMonths = 6;

    // Hero Slider Logic
    const totalSlides = document.querySelectorAll('.hero-slide').length;
    let currentSlide = 0;
    let sliderTimer = null;

    function goToSlide(idx) {
        if (totalSlides <= 1) return;
        currentSlide = (idx + totalSlides) % totalSlides;

        document.querySelectorAll('.hero-slide').forEach((el, i) => {
            const active = i === currentSlide;
            el.classList.toggle('opacity-100', active);
            el.classList.toggle('z-10', active);
            el.classList.toggle('relative', active);
            el.classList.toggle('opacity-0', !active);
            el.classList.toggle('z-0', !active);
            el.classList.toggle('absolute', !active);
            el.classList.toggle('inset-0', !active);
            el.classList.toggle('pointer-events-none', !active);
        });

        document.querySelectorAll('[data-slide-dot]').forEach((dot, i) => {
            const active = i === currentSlide;
            dot.classList.toggle('w-8', active);
            dot.classList.toggle('bg-gold-400', active);
            dot.classList.toggle('w-2.5', !active);
            dot.classList.toggle('bg-white/40', !active);
        });
    }

    function nextSlide() { goToSlide(currentSlide + 1); }
    function prevSlide() { goToSlide(currentSlide - 1); }
    function pauseSlider() { if (sliderTimer) clearInterval(sliderTimer); }
    function resumeSlider() {
        pauseSlider();
        if (totalSlides > 1) sliderTimer = setInterval(nextSlide, 5000);
    }
    resumeSlider();

    function formatBD(num) {
        return Math.round(num).toLocaleString('en-IN');
    }

    let activeRankModalIdx = 0;

    function openRankModal(idx) {
        const rank = ranksData[idx];
        if (!rank) return;
        activeRankModalIdx = idx;

        const yearly = parseFloat(rank.monthly_bonus || 0) * 12;
        document.getElementById('modal-rank-code').textContent = rank.rank_code;
        document.getElementById('modal-rank-name').textContent = rank.rank_name;
        document.getElementById('modal-monthly-bonus').textContent = rank.bonus_label;
        document.getElementById('modal-yearly-bonus').textContent = `${currencySymbol}${formatBD(yearly)}`;
        document.getElementById('modal-target').textContent = rank.target_label;
        document.getElementById('modal-incentive').textContent = `🎁 ${rank.incentive}`;

        const waLink = document.getElementById('modal-wa-link');
        if (waLink && waNumberBase) {
            const msg = encodeURIComponent(`আসসালামু আলাইকুম, আমি ${rank.rank_code} (${rank.rank_name}) র‍্যাংক, বোনাস (${rank.bonus_label}) এবং পুরস্কার (${rank.incentive}) সম্পর্কে বিস্তারিত জানতে চাই।`);
            waLink.href = `https://wa.me/${waNumberBase}?text=${msg}`;
        }

        const modal = document.getElementById('rank-modal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeRankModal() {
        const modal = document.getElementById('rank-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function selectPackage(pkgId, minAmount) {
        document.querySelectorAll('.package-card').forEach(card => {
            card.classList.remove('ring-4', 'ring-amber-400');
        });
        const activeCard = document.querySelector(`[data-package-card="${pkgId}"]`);
        if (activeCard) {
            activeCard.classList.add('ring-4', 'ring-amber-400');
        }
        setCalculatorAmount(minAmount > 0 ? minAmount : 1000);
    }

    function setCalculatorAmount(amount) {
        const input = document.getElementById('calc-amount');
        const slider = document.getElementById('calc-slider');
        if (input) input.value = amount;
        if (slider) slider.value = Math.min(500000, amount);
        calculateRoi();
    }

    function setCalculatorMonths(months) {
        selectedMonths = months;
        document.querySelectorAll('.month-pill').forEach(btn => {
            const isSelected = parseInt(btn.dataset.months, 10) === months;
            btn.classList.toggle('bg-navy-900', isSelected);
            btn.classList.toggle('text-white', isSelected);
            btn.classList.toggle('border-navy-900', isSelected);
            btn.classList.toggle('bg-white', !isSelected);
            btn.classList.toggle('text-slate-700', !isSelected);
            btn.classList.toggle('border-slate-200', !isSelected);
        });
        calculateRoi();
    }

    function calculateRoi() {
        const amount = parseFloat(document.getElementById('calc-amount')?.value || 0);
        const pkgNameEl = document.getElementById('calc-pkg-name');
        const monthlyEl = document.getElementById('calc-monthly-roi');
        const totalEl = document.getElementById('calc-total-roi');
        const monthsLabel = document.getElementById('calc-months-label');
        const grandTotalEl = document.getElementById('calc-grand-total');

        if (monthsLabel) monthsLabel.textContent = selectedMonths;

        if (!packagesData.length || amount <= 0) {
            pkgNameEl.textContent = 'প্যাকেজ নির্বাচন করুন';
            monthlyEl.textContent = '—';
            totalEl.textContent = '—';
            grandTotalEl.textContent = '—';
            return;
        }

        let matched = packagesData.find(p => {
            const min = parseFloat(p.min_amount || 0);
            const max = p.max_amount !== null ? parseFloat(p.max_amount) : Infinity;
            return amount >= min && amount <= max;
        });

        if (!matched) {
            matched = packagesData[packagesData.length - 1];
        }

        const minRoi = parseFloat(matched.min_roi || 0);
        const maxRoi = parseFloat(matched.max_roi || 0);

        const monthlyMin = (amount * minRoi) / 100;
        const monthlyMax = (amount * maxRoi) / 100;
        const totalMin = monthlyMin * selectedMonths;
        const totalMax = monthlyMax * selectedMonths;
        const grandMin = amount + totalMin;
        const grandMax = amount + totalMax;

        pkgNameEl.textContent = `${matched.name} (${matched.roi_label})`;
        monthlyEl.textContent = `${currencySymbol}${formatBD(monthlyMin)} – ${currencySymbol}${formatBD(monthlyMax)}`;
        totalEl.textContent = `${currencySymbol}${formatBD(totalMin)} – ${currencySymbol}${formatBD(totalMax)}`;
        grandTotalEl.textContent = `${currencySymbol}${formatBD(grandMin)} – ${currencySymbol}${formatBD(grandMax)}`;
    }

    document.getElementById('calc-slider')?.addEventListener('input', function (e) {
        document.getElementById('calc-amount').value = e.target.value;
        calculateRoi();
    });

    document.getElementById('calc-amount')?.addEventListener('input', function (e) {
        const slider = document.getElementById('calc-slider');
        if (slider) slider.value = Math.min(500000, parseFloat(e.target.value || 0));
        calculateRoi();
    });

    function getAvgProfitForAmount(baseAmount) {
        let matched = packagesData.find(p => {
            const min = parseFloat(p.min_amount || 0);
            const max = p.max_amount !== null ? parseFloat(p.max_amount) : Infinity;
            return baseAmount >= min && baseAmount <= max;
        }) || packagesData[packagesData.length - 1];
        const minRoi = parseFloat(matched?.min_roi || 5);
        const maxRoi = parseFloat(matched?.max_roi || minRoi);
        const avgRoi = maxRoi > 0 ? (minRoi + maxRoi) / 2 : minRoi;
        return { avgRoi, monthlyProfit: (baseAmount * avgRoi) / 100 };
    }

    document.getElementById('comm-amount')?.addEventListener('input', function (e) {
        const base = parseFloat(e.target.value || 0);
        const { avgRoi, monthlyProfit } = getAvgProfitForAmount(base);
        const profitBaseEl = document.getElementById('comm-profit-base');
        const roiAvgEl = document.getElementById('comm-roi-avg');
        if (profitBaseEl) profitBaseEl.textContent = `${currencySymbol}${formatBD(monthlyProfit)}`;
        if (roiAvgEl) roiAvgEl.textContent = `${avgRoi}%`;

        document.querySelectorAll('.comm-preview').forEach(el => {
            const pct = parseFloat(el.dataset.pct || 0);
            const isProfit = el.dataset.commKind === 'profit';
            const val = isProfit ? (monthlyProfit * pct) / 100 : (base * pct) / 100;
            el.textContent = `${currencySymbol}${formatBD(val)}${isProfit ? '/মাস' : ''}`;
        });
    });

    calculateRoi();

    // Convincing Voice Script Engine (Bangla Default + Web Speech API)
    const brandTitle = @json($settings['brand_name'] ?? 'Brand Value');
    let voiceLangMode = 'bn'; // Default to Bangla script
    let activeVoiceBtnKey = null;

    if ('speechSynthesis' in window) {
        window.speechSynthesis.getVoices();
        window.speechSynthesis.onvoiceschanged = () => window.speechSynthesis.getVoices();
    }

    function toggleVoiceLang() {
        const btn = document.getElementById('voice-lang-toggle');
        if (voiceLangMode === 'bn') {
            voiceLangMode = 'en';
            if (btn) btn.textContent = 'Voice: English';
        } else {
            voiceLangMode = 'bn';
            if (btn) btn.textContent = 'Voice: বাংলা';
        }
        stopVoice();
    }

    function getBestVoice(preferBangla) {
        if (!('speechSynthesis' in window)) return null;
        const voices = window.speechSynthesis.getVoices();
        if (preferBangla) {
            return voices.find(v => v.lang.toLowerCase() === 'bn-bd' || v.lang.toLowerCase() === 'bn_bd')
                || voices.find(v => v.name.toLowerCase().includes('bangladesh') || v.name.toLowerCase().includes('nabanita') || v.name.toLowerCase().includes('pradeep'))
                || voices.find(v => v.lang.toLowerCase().startsWith('bn'))
                || voices.find(v => v.name.toLowerCase().includes('bengali') || v.name.toLowerCase().includes('bangla'))
                || null;
        }
        return voices.find(v => v.lang.toLowerCase().startsWith('en')) || voices[0] || null;
    }

    let currentAudio = null;
    let audioCancelled = false;
    let voiceRunId = 0;
    const ttsEndpoint = @json(route('tts.speak'));
    window.__mobileSliders = window.__mobileSliders || {};

    function clearVoiceTourHighlight() {
        document.querySelectorAll('.voice-tour-active').forEach(el => el.classList.remove('voice-tour-active'));
    }

    let lastTourTarget = null;
    function navigateForVoiceTour(step) {
        if (!step) return;
        const target = step.target ? document.querySelector(step.target) : null;
        if (target && target !== lastTourTarget) {
            clearVoiceTourHighlight();
            target.classList.add('voice-tour-active');
            lastTourTarget = target;

            const headerH = document.querySelector('header')?.offsetHeight || 72;
            const y = target.getBoundingClientRect().top + window.pageYOffset - headerH - 12;
            window.scrollTo({ top: Math.max(0, y), behavior: 'smooth' });
        }

        if (step.slide && window.innerWidth < 768) {
            const ctrl = window.__mobileSliders[step.slide.sliderId];
            if (ctrl && typeof ctrl.slideTo === 'function') {
                ctrl.slideTo(step.slide.index);
            }
        }

        const statusText = document.getElementById('voice-status-text');
        if (statusText && step.title) {
            statusText.textContent = step.title;
        }
    }

    function splitIntoSpeechChunks(text, maxLen = 170) {
        const sentences = text.split(/(?<=[।.!?])\s+/).filter(Boolean);
        const chunks = [];
        let current = '';

        for (const s of sentences) {
            if ((current + ' ' + s).trim().length <= maxLen) {
                current = (current + ' ' + s).trim();
            } else {
                if (current) chunks.push(current);
                if (s.length <= maxLen) {
                    current = s;
                } else {
                    const words = s.split(/\s+/);
                    current = '';
                    for (const w of words) {
                        if ((current + ' ' + w).trim().length <= maxLen) {
                            current = (current + ' ' + w).trim();
                        } else {
                            if (current) chunks.push(current);
                            current = w;
                        }
                    }
                }
            }
        }
        if (current) chunks.push(current);
        return chunks;
    }

    function resetVoiceButtons() {
        document.querySelectorAll('[data-voice-btn]').forEach(btn => {
            const label = btn.querySelector('.voice-label');
            if (!label) return;
            const key = btn.dataset.voiceBtn;
            if (key === 'overview') label.textContent = 'পুরো প্ল্যান ভয়েসে শুনুন (Listen Overview)';
            else if (key === 'calculator') label.textContent = 'এই লাভের হিসাব ভয়েসে শুনুন';
            else if (key === 'payout-all') label.textContent = 'রেফার কমিশন ভয়েসে শুনুন';
            else if (key === 'payout-team') label.textContent = 'এককালীন রেফার কমিশন শুনুন';
            else if (key === 'payout-referral') label.textContent = 'মাসিক রেফার কমিশন শুনুন';
            else if (key === 'rank-modal') label.textContent = 'এই র‍্যাংক সম্পর্কে ভয়েসে শুনুন';
            else if (key.startsWith('rank-')) label.textContent = 'ভয়েস শুনুন (Play Voice)';
            else label.textContent = 'ভয়েস শুনুন (Play Voice Guide)';
        });
        document.getElementById('voice-status-bar')?.classList.add('hidden');
        document.getElementById('voice-status-bar')?.classList.remove('flex');
        clearVoiceTourHighlight();
        lastTourTarget = null;
        activeVoiceBtnKey = null;
    }

    function stopVoice() {
        audioCancelled = true;
        voiceRunId++;
        if (currentAudio) {
            currentAudio.pause();
            currentAudio.src = '';
            currentAudio = null;
        }
        if ('speechSynthesis' in window) {
            window.speechSynthesis.cancel();
        }
        resetVoiceButtons();
    }

    function speakWithBrowserFallback(text, useBangla, onDone = null, runId = voiceRunId) {
        if (!('speechSynthesis' in window)) {
            if (runId === voiceRunId) {
                if (onDone) onDone();
                else resetVoiceButtons();
            }
            return;
        }
        const utterance = new SpeechSynthesisUtterance(text);
        utterance.lang = useBangla ? 'bn-BD' : 'en-US';
        utterance.rate = 0.98;
        utterance.pitch = 1.0;

        const chosenVoice = getBestVoice(useBangla);
        if (chosenVoice) utterance.voice = chosenVoice;

        const finish = () => {
            if (runId !== voiceRunId || audioCancelled) return;
            if (onDone) onDone();
            else resetVoiceButtons();
        };
        utterance.onend = finish;
        utterance.onerror = finish;
        window.speechSynthesis.speak(utterance);
    }

    function playTourSteps(btnKey, steps) {
        if (activeVoiceBtnKey === btnKey) {
            stopVoice();
            return;
        }
        if (!steps || !steps.length) return;

        stopVoice();
        audioCancelled = false;
        const runId = ++voiceRunId;
        const useBangla = voiceLangMode === 'bn';
        const langCode = useBangla ? 'bn' : 'en-US';

        activeVoiceBtnKey = btnKey;
        const btn = document.querySelector(`[data-voice-btn="${btnKey}"]`);
        const label = btn?.querySelector('.voice-label');
        if (label) label.textContent = '⏹️ ভয়েস থামান (Stop Voice)';

        const statusBar = document.getElementById('voice-status-bar');
        statusBar?.classList.remove('hidden');
        statusBar?.classList.add('flex');

        const nativeVoice = getBestVoice(useBangla);
        const useNative = Boolean(nativeVoice && (!useBangla || nativeVoice.lang.toLowerCase().startsWith('bn') || nativeVoice.name.toLowerCase().includes('bengali') || nativeVoice.name.toLowerCase().includes('bangla')));

        let stepIdx = 0;

        function playStep() {
            if (audioCancelled || runId !== voiceRunId) return;
            if (stepIdx >= steps.length) {
                resetVoiceButtons();
                return;
            }
            const step = steps[stepIdx++];
            navigateForVoiceTour(step);

            const raw = useBangla ? step.bn : step.en;
            const text = useBangla ? cleanBanglaForSpeech(raw) : raw;
            if (!text) {
                playStep();
                return;
            }

            if (useNative) {
                speakWithBrowserFallback(text, useBangla, playStep, runId);
                return;
            }

            const chunks = splitIntoSpeechChunks(text);
            let chunkIdx = 0;

            function playNextChunk() {
                if (audioCancelled || runId !== voiceRunId) return;
                if (chunkIdx >= chunks.length) {
                    playStep();
                    return;
                }
                const chunk = chunks[chunkIdx++];
                const url = `${ttsEndpoint}?tl=${encodeURIComponent(langCode)}&q=${encodeURIComponent(chunk)}`;
                currentAudio = new Audio(url);
                currentAudio.onended = playNextChunk;
                currentAudio.onerror = function () {
                    if (!audioCancelled && runId === voiceRunId) {
                        speakWithBrowserFallback(chunks.slice(chunkIdx - 1).join(' '), useBangla, playStep, runId);
                    }
                };
                currentAudio.play().catch(() => {
                    if (!audioCancelled && runId === voiceRunId) {
                        speakWithBrowserFallback(chunks.slice(chunkIdx - 1).join(' '), useBangla, playStep, runId);
                    }
                });
            }

            playNextChunk();
        }

        playStep();
    }

    function speakScript(btnKey, title, bnScript, enScript) {
        if (activeVoiceBtnKey === btnKey) {
            stopVoice();
            return;
        }

        stopVoice();
        audioCancelled = false;
        const runId = ++voiceRunId;

        const useBangla = voiceLangMode === 'bn';
        const text = useBangla ? cleanBanglaForSpeech(bnScript) : enScript;
        const langCode = useBangla ? 'bn' : 'en-US';

        activeVoiceBtnKey = btnKey;
        const btn = document.querySelector(`[data-voice-btn="${btnKey}"]`);
        const label = btn?.querySelector('.voice-label');
        if (label) label.textContent = '⏹️ ভয়েস থামান (Stop Voice)';

        const statusBar = document.getElementById('voice-status-bar');
        const statusText = document.getElementById('voice-status-text');
        if (statusText) statusText.textContent = title;
        statusBar?.classList.remove('hidden');
        statusBar?.classList.add('flex');

        // Prefer native browser Bangla voice (e.g. Microsoft Nabanita / Google Bangla) when available for smooth, gap-free speech
        const nativeVoice = getBestVoice(useBangla);
        if (nativeVoice && (!useBangla || nativeVoice.lang.toLowerCase().startsWith('bn') || nativeVoice.name.toLowerCase().includes('bengali') || nativeVoice.name.toLowerCase().includes('bangla'))) {
            speakWithBrowserFallback(text, useBangla, null, runId);
            return;
        }

        const chunks = splitIntoSpeechChunks(text);
        let idx = 0;

        function playNextChunk() {
            if (audioCancelled || runId !== voiceRunId || idx >= chunks.length) {
                if (!audioCancelled && runId === voiceRunId) resetVoiceButtons();
                return;
            }
            const chunk = chunks[idx++];
            const url = `${ttsEndpoint}?tl=${encodeURIComponent(langCode)}&q=${encodeURIComponent(chunk)}`;
            currentAudio = new Audio(url);
            currentAudio.onended = playNextChunk;
            currentAudio.onerror = function () {
                if (!audioCancelled && runId === voiceRunId) {
                    speakWithBrowserFallback(chunks.slice(idx - 1).join(' '), useBangla, null, runId);
                }
            };
            currentAudio.play().catch(() => {
                if (!audioCancelled && runId === voiceRunId) {
                    speakWithBrowserFallback(chunks.slice(idx - 1).join(' '), useBangla, null, runId);
                }
            });
        }

        playNextChunk();
    }

    function cleanBanglaForSpeech(str) {
        return String(str || '')
            .replace(/\([^)]*\)/g, '') // Remove English parentheticals like (Package 1)
            .replace(/Brand\s*Value/gi, 'ব্র্যান্ড ভ্যালু')
            .replace(/PSP/gi, 'পি এস পি')
            .replace(/PSH/gi, 'পি এস এইচ')
            .replace(/ROI/gi, 'মাসিক লাভ')
            .replace(/\bMO\b/g, 'এম ও')
            .replace(/\bMEx\b/gi, 'এম ই এক্স')
            .replace(/\bMM\b/g, 'এম এম')
            .replace(/\bAGM\b/g, 'এ জি এম')
            .replace(/\bDGD\b/g, 'ডি জি ডি')
            .replace(/\bEDC\b/g, 'ই ডি সি')
            .replace(/\bGM\b/g, 'জি এম')
            .replace(/S\.O/gi, 'এস ও')
            .replace(/T\.S\.M/gi, 'টি এস এম')
            .replace(/S\.M/gi, 'এস এম')
            .replace(/R\.M/gi, 'আর এম')
            .replace(/N\.S\.M/gi, 'এন এস এম')
            .replace(/G\.M/gi, 'জি এম')
            .replace(/E\.D/gi, 'ই ডি')
            .replace(/মাসিক/g, 'মাশিক')
            .replace(/হিসাব/g, 'হিশাব')
            .replace(/স্মার্টফোন/g, 'স্মার্ট ফোন')
            .replace(/হোয়াটসঅ্যাপ/g, 'হোয়াটস অ্যাপ')
            .replace(/[&•★🎁🔊⏹️]/g, ' ')
            .replace(/\s+/g, ' ')
            .trim();
    }

    function formatSpokenBanglaAmount(num) {
        const n = Math.round(parseFloat(num || 0));
        if (n <= 0) return '০ টাকা';

        const parts = [];
        const crore = Math.floor(n / 10000000);
        const lakh = Math.floor((n % 10000000) / 100000);
        const thousand = Math.floor((n % 100000) / 1000);
        const rest = n % 1000;

        if (crore > 0) parts.push(`${crore} কোটি`);
        if (lakh > 0) parts.push(`${lakh} লক্ষ`);
        if (thousand > 0) parts.push(`${thousand} হাজার`);
        if (rest > 0) parts.push(`${rest}`);

        return `${parts.join(' ')} টাকা`;
    }

    function formatSpokenBanglaRoi(minRoi, maxRoi) {
        const min = parseFloat(minRoi || 0);
        const max = parseFloat(maxRoi || 0);
        if (min === max || max <= 0) {
            return `${min} শতাংশ`;
        }
        return `${min} শতাংশ থেকে ${max} শতাংশ`;
    }

    function formatSpokenBanglaRange(minAmt, maxAmt) {
        const minText = formatSpokenBanglaAmount(minAmt);
        if (maxAmt === null || maxAmt === undefined || maxAmt === '' || parseFloat(maxAmt) <= 0) {
            return `${minText} বা তার বেশি`;
        }
        return `${minText} থেকে ${formatSpokenBanglaAmount(maxAmt)}`;
    }

    function formatSpokenBanglaPercent(pct) {
        const val = parseFloat(pct || 0);
        if (Math.abs(val - 0.5) < 0.001) return 'শূন্য দশমিক পাঁচ শতাংশ';
        if (Number.isInteger(val)) return `${val} শতাংশ`;
        const [whole, frac] = val.toFixed(2).replace(/0+$/, '').split('.');
        return frac ? `${whole} দশমিক ${frac} শতাংশ` : `${whole} শতাংশ`;
    }

    function buildPayoutSpokenList(items, kind, baseAmount) {
        const bnParts = [];
        const enParts = [];
        const totalPct = items.reduce((sum, it) => sum + parseFloat(it.percentage || 0), 0);
        const totalAmt = (baseAmount * totalPct) / 100;

        items.forEach((item, idx) => {
            const pct = parseFloat(item.percentage || 0);
            const amt = (baseAmount * pct) / 100;
            const spokenLabel = kind === 'team'
                ? `${idx + 1} নম্বর লেয়ারে`
                : `জেনারেশন ${idx + 1} এ`;
            const enLabel = kind === 'team' ? `Layer ${idx + 1}` : `Generation ${idx + 1}`;
            bnParts.push(`${spokenLabel} ${formatSpokenBanglaPercent(pct)}, অর্থাৎ ${formatSpokenBanglaAmount(amt)}`);
            enParts.push(`${pct} percent (${formatBD(amt)} Taka) at ${enLabel}`);
        });

        return {
            bnList: bnParts.join(', '),
            enList: enParts.join(', '),
            totalPct,
            totalAmt,
        };
    }

    function playPayoutVoice(type = 'all') {
        const rawBase = parseFloat(document.getElementById('comm-amount')?.value || 100000);
        const baseAmount = rawBase > 0 ? rawBase : 100000;
        const spokenBase = formatSpokenBanglaAmount(baseAmount);
        const { avgRoi, monthlyProfit } = getAvgProfitForAmount(baseAmount);
        const spokenProfit = formatSpokenBanglaAmount(monthlyProfit);

        const oneTimeInfo = buildPayoutSpokenList(teamPayoutsData, 'team', baseAmount);
        const profitInfo = buildPayoutSpokenList(referralPayoutsData, 'referral', monthlyProfit);

        if (type === 'team') {
            if (!teamPayoutsData.length) return;
            const bn = `স্যার, আপনি শুনছেন এককালীন রেফার কমিশনের বিস্তারিত বিবরণ। এটি বিনিয়োগ অনুমোদনের সময় মূল টাকার উপর একবার প্রদান করা হয়। মোট ${teamPayoutsData.length}টি লেয়ারে মোট ${formatSpokenBanglaPercent(oneTimeInfo.totalPct)}। ধরুন আপনার রেফারেল কোডে ${spokenBase} বিনিয়োগ হলো। তাহলে একবারে আপনি পাবেন: ${oneTimeInfo.bnList}। অর্থাৎ মোট এককালীন রেফার কমিশন দাঁড়াবে ${formatSpokenBanglaAmount(oneTimeInfo.totalAmt)}।`;
            const en = `Sir, here is the One-Time Referral Commission paid once when an investment is approved across ${teamPayoutsData.length} layers totaling ${oneTimeInfo.totalPct} percent. On a ${formatBD(baseAmount)} Taka investment, you earn: ${oneTimeInfo.enList}, totaling ${formatBD(oneTimeInfo.totalAmt)} Taka one-time!`;
            speakScript('payout-team', 'এককালীন রেফার কমিশন (On Investment)', bn, en);
            return;
        }

        if (type === 'referral') {
            if (!referralPayoutsData.length) return;
            const bn = `স্যার, আপনি শুনছেন মাসিক রেফার কমিশনের বিস্তারিত বিবরণ। এটি আপনার রেফারেল টিমের মাসিক বিনিয়োগ লাভের উপর প্রতি মাসে প্রদান করা হয়। মোট ${referralPayoutsData.length}টি জেনারেশনে মোট ${formatSpokenBanglaPercent(profitInfo.totalPct)}। ধরুন ${spokenBase} বিনিয়োগে গড় ${avgRoi} শতাংশ হারে মাসিক লাভ হলো ${spokenProfit}। তাহলে প্রতি মাসে আপনি পাবেন: ${profitInfo.bnList}। অর্থাৎ প্রতি মাসে মোট কমিশন দাঁড়াবে ${formatSpokenBanglaAmount(profitInfo.totalAmt)}।`;
            const en = `Sir, here is the Monthly Referral Commission based on investment profit across ${referralPayoutsData.length} generations totaling ${profitInfo.totalPct} percent. On ${formatBD(baseAmount)} Taka earning ${formatBD(monthlyProfit)} Taka monthly profit (${avgRoi} percent avg ROI), you earn monthly: ${profitInfo.enList}, totaling ${formatBD(profitInfo.totalAmt)} Taka per month!`;
            speakScript('payout-referral', 'মাসিক রেফার কমিশন (On Profit)', bn, en);
            return;
        }

        const bn = `স্যার, এখন আপনি শুনছেন রেফার কমিশনের সম্পূর্ণ হিসাব। আমাদের রেফার কমিশন দুই ধরনের। প্রথমত, এককালীন রেফার কমিশন: ধরুন ${spokenBase} বিনিয়োগ অনুমোদিত হলো, তাহলে মূল টাকার উপর একবার মোট ${formatSpokenBanglaPercent(oneTimeInfo.totalPct)} হিসেবে পাবেন: ${oneTimeInfo.bnList}; মোট ${formatSpokenBanglaAmount(oneTimeInfo.totalAmt)}। দ্বিতীয়ত, মাসিক রেফার কমিশন: ওই বিনিয়োগের মাসিক লাভ ${spokenProfit} ধরে প্রতি মাসে মোট ${formatSpokenBanglaPercent(profitInfo.totalPct)} হিসেবে পাবেন: ${profitInfo.bnList}; প্রতি মাসে মোট ${formatSpokenBanglaAmount(profitInfo.totalAmt)}। বিস্তারিত জানতে হোয়াটসঅ্যাপে যোগাযোগ করুন স্যার।`;
        const en = `Sir, here is the complete Referral Commission structure. One-time commission on a ${formatBD(baseAmount)} Taka investment totals ${oneTimeInfo.totalPct} percent (${formatBD(oneTimeInfo.totalAmt)} Taka): ${oneTimeInfo.enList}. Monthly commission on the ${formatBD(monthlyProfit)} Taka monthly investment profit totals ${profitInfo.totalPct} percent (${formatBD(profitInfo.totalAmt)} Taka per month): ${profitInfo.enList}.`;
        speakScript('payout-all', 'রেফার কমিশন (One-Time & Monthly)', bn, en);
    }

    function playOverviewVoice() {
        const overviewOneTime = buildPayoutSpokenList(teamPayoutsData, 'team', 100000);
        const { monthlyProfit: overviewProfit } = getAvgProfitForAmount(100000);
        const overviewMonthly = buildPayoutSpokenList(referralPayoutsData, 'referral', overviewProfit);

        const steps = [
            {
                target: '#packages',
                title: 'স্বাগতম — পুরো প্ল্যান গাইড',
                bn: `স্যার, ${brandTitle} এর পি এস পি এবং পি এস এইচ এন্ট্রাপ্রেনার প্রজেক্টে আপনাকে আন্তরিক স্বাগতম। উল্লেখ্য, আমাদের প্রতিটি বিনিয়োগ সর্বনিম্ন ৬ মাস মেয়াদের জন্য হতে হবে। এখন আমি আপনাকে পুরো বিনিয়োগ প্ল্যান, উদাহরণ, দৈনিক লাভ যোগ হওয়ার নিয়ম এবং রেজিস্ট্রেশন প্রক্রিয়াটি ধাপে ধাপে স্ক্রিনে দেখিয়ে সহজভাবে বুঝিয়ে বলছি।`,
                en: `Hello Sir! Welcome to ${brandTitle}, PSP and PSH Entrepreneur Project. Please note that every investment requires a minimum term of 6 months. Let me guide you through every section of the plan right on screen.`,
            },
            {
                target: '#packages',
                slide: { sliderId: 'slider-packages', index: 0 },
                title: '১. প্যাকেজ ১ (Investment Package 1)',
                bn: `প্রথমে আসি ইনভেস্টমেন্ট প্যাকেজ ও লাভের উদাহরণে। আমাদের রয়েছে ৩টি প্যাকেজ। প্যাকেজ ১: বিনিয়োগ সীমা ১ হাজার টাকা থেকে ৫০ হাজার টাকা, মাসিক লাভ ৩ শতাংশ থেকে ৫ শতাংশ। উদাহরণস্বরূপ, আপনি ১০ হাজার টাকা বিনিয়োগ করলে প্রতি মাসে ৩০০ টাকা থেকে ৫০০ টাকা, অর্থাৎ প্রতিদিন গড়ে প্রায় ১৩ টাকা করে লাভ পাবেন।`,
                en: `First, Investment Packages with examples. Package 1 (1,000 to 50,000 Taka) earns 3 to 5 percent monthly. Investing 10,000 Taka gives 300 to 500 Taka monthly, about 13 Taka per day.`,
            },
            {
                target: '#packages',
                slide: { sliderId: 'slider-packages', index: 1 },
                title: '১. প্যাকেজ ২ (Investment Package 2)',
                bn: `প্যাকেজ ২: বিনিয়োগ সীমা ৫০ হাজার টাকা থেকে ১ লক্ষ ৫০ হাজার টাকা, মাসিক লাভ ৫ শতাংশ থেকে ৭ শতাংশ। উদাহরণস্বরূপ, আপনি ৫০ হাজার টাকা বিনিয়োগ করলে প্রতি মাসে ২ হাজার ৫০০ টাকা থেকে ৩ হাজার ৫০০ টাকা, অর্থাৎ প্রতিদিন গড়ে প্রায় ১০০ টাকা করে লাভ পাবেন।`,
                en: `Package 2 (50,000 to 150,000 Taka) earns 5 to 7 percent monthly. Investing 50,000 Taka gives 2,500 to 3,500 Taka monthly, about 100 Taka per day.`,
            },
            {
                target: '#packages',
                slide: { sliderId: 'slider-packages', index: 2 },
                title: '১. প্যাকেজ ৩ (Investment Package 3)',
                bn: `প্যাকেজ ৩: বিনিয়োগ সীমা ১ লক্ষ ৫০ হাজার টাকা বা তার বেশি, মাসিক লাভ ৭ শতাংশ থেকে ১০ শতাংশ। উদাহরণস্বরূপ, আপনি ২ লক্ষ টাকা বিনিয়োগ করলে প্রতি মাসে ১৪ হাজার টাকা থেকে ২০ হাজার টাকা, অর্থাৎ প্রতিদিন গড়ে প্রায় ৫৬৭ টাকা করে লাভ পাবেন।`,
                en: `Package 3 (150,000 Taka and above) earns 7 to 10 percent monthly. Investing 200,000 Taka gives 14,000 to 20,000 Taka monthly, about 567 Taka per day.`,
            },
            {
                target: '#payouts',
                slide: { sliderId: 'slider-payouts', index: 0 },
                title: '২. এককালীন রেফার কমিশন',
                bn: `এবার আসি রেফার কমিশনের উদাহরণে। ধরুন আপনার রেফারেল কোডে ১ লক্ষ টাকার বিনিয়োগ হলো। তাহলে মূল টাকার উপর একবার এককালীন রেফার কমিশন হিসেবে মোট ${formatSpokenBanglaPercent(overviewOneTime.totalPct)} হারে পাবেন: ${overviewOneTime.bnList}।`,
                en: `Second, One-Time Referral Commission on a 100,000 Taka investment: ${overviewOneTime.enList}, totaling ${overviewOneTime.totalPct} percent.`,
            },
            {
                target: '#payouts',
                slide: { sliderId: 'slider-payouts', index: 1 },
                title: '২. মাসিক রেফার কমিশন (লাভের উপর)',
                bn: `আর মাসিক রেফার কমিশনে ওই বিনিয়োগের মাসিক লাভ ${formatSpokenBanglaAmount(overviewProfit)} ধরে প্রতি মাসে মোট ${formatSpokenBanglaPercent(overviewMonthly.totalPct)} হারে পাবেন: ${overviewMonthly.bnList}।`,
                en: `And Monthly Referral Commission based on the ${formatBD(overviewProfit)} Taka monthly investment profit pays: ${overviewMonthly.enList}, totaling ${overviewMonthly.totalPct} percent per month.`,
            },
            {
                target: '#ranks',
                slide: { sliderId: 'slider-ranks', index: 0 },
                title: '৩. লিডারশিপ র‍্যাংক ও পুরস্কার',
                bn: `পাশাপাশি ৭টি লিডারশিপ র‍্যাংকে লক্ষ্য পূরণ করলে প্রতি মাসে ১ হাজার ৫০০ টাকা থেকে ১ লক্ষ টাকা পর্যন্ত ফিক্সড মাসিক বোনাস, এবং স্মার্ট ফোন, কক্সবাজার ট্যুর, গাড়ি ফান্ড, বাড়ি ফান্ড ও কোম্পানির প্রফিট শেয়ারের মতো বড় পুরস্কার জিততে পারবেন।`,
                en: `Plus, across 7 leadership ranks, hitting targets unlocks fixed monthly bonuses from 1,500 to 100,000 Taka, along with smartphone, tour, car fund, home fund, and profit share rewards.`,
            },
            {
                target: '#process',
                slide: { sliderId: 'slider-process', index: 3 },
                title: 'প্রতিদিন ব্যালেন্সে লাভ যোগ',
                bn: `এখন বলছি প্রতিদিন লাভ কীভাবে আপনার ব্যালেন্সে যোগ হয়। আপনার বিনিয়োগ অনুমোদিত হওয়ার পর থেকে প্রতি রাতে স্বয়ংক্রিয়ভাবে প্যাকেজের গড় মাসিক লাভকে ৩০ দিয়ে ভাগ করে আপনার মেম্বার পোর্টাল ব্যালেন্সে দৈনিক লাভ যোগ হতে থাকে। আপনি আপনার পোর্টালে মোট ব্যালেন্স, প্রতিদিনের লাভের হিসাব, গ্রাফ এবং প্রতিটি প্যাকেজের আলাদা লাভ লাইভ দেখতে পারবেন।`,
                en: `Daily Profit Balance: Once approved, every day your package's average monthly profit divided by 30 is automatically added to your Member Portal balance with live per-package cards and growth charts.`,
            },
            {
                target: '#process',
                slide: { sliderId: 'slider-process', index: 0 },
                title: 'রেজিস্ট্রেশন ও বিনিয়োগ প্রক্রিয়া',
                bn: `সবশেষে বলছি কীভাবে রেজিস্ট্রেশন ও বিনিয়োগ করবেন এবং কর্তৃপক্ষ কীভাবে সেটি প্রসেস করে। প্রথম ধাপ: ওয়েবসাইটের রেজিস্ট্রেশন পেজে গিয়ে আপনার সঠিক মোবাইল নম্বর দিয়ে ওটিপি ভেরিফিকেশন করুন এবং জাতীয় পরিচয়পত্রের ছবি আপলোড করে অ্যাকাউন্ট খুলুন। দ্বিতীয় ধাপ: মেম্বার পোর্টালে লগইন করে আপনার পছন্দের প্যাকেজ ও অ্যামাউন্ট লিখে রিকোয়েস্ট পাঠান। তৃতীয় ধাপ: আমাদের কর্তৃপক্ষ আপনার রিকোয়েস্ট পর্যালোচনা করে ফোনে বা হোয়াটস অ্যাপে আপনার সাথে যোগাযোগ করবে এবং আপনার মেম্বার পোর্টালে ব্যাংক অথবা মোবাইল ব্যাংকিং তথ্য পাঠাবে। প্রতিটি ধাপে আপনার মোবাইলে বাংলা এস এম এস নোটিফিকেশন চলে যাবে। চতুর্থ ধাপ: আপনি সেই তথ্যে পেমেন্ট সম্পন্ন করে শুধু রসিদ বা স্ক্রিনশট আপলোড করলেই কর্তৃপক্ষ পেমেন্ট যাচাই করে আপনাকে প্রিন্টযোগ্য অফিসিয়াল ব্যাংক ও থার্মাল রসিদ প্রদান করবে এবং এস এম এস দিয়ে নিশ্চিত করবে। আজই রেজিস্ট্রেশন করুন অথবা নিচের হোয়াটস অ্যাপ চ্যাট বাটনে ক্লিক করে আমাদের সাথে সরাসরি কথা বলুন। ধন্যবাদ স্যার।`,
                en: `Finally, how to register and invest: Step 1: Register with your valid Bangladeshi phone number via OTP verification and upload your NID photo. Step 2: Log in to the Member Portal and submit a request for your preferred package and amount. Step 3: Our authority reviews your request, contacts you personally, and sends Bank or Mobile Banking payment cards directly to your portal, notifying you via Bangla SMS at every step. Step 4: Pay using the provided method and upload only your receipt or screenshot. Once verified, the authority confirms payment, issues your printable official bank and thermal receipt, and starts your daily profit balance. Thank you, Sir!`,
            },
        ];

        playTourSteps('overview', steps);
    }

    function playPackageVoice(pkgId) {
        const pkg = packagesData.find(p => p.id === pkgId);
        if (!pkg) return;

        const sampleAmount = Math.max(1000, parseFloat(pkg.min_amount || 1000));
        const minProfit = (sampleAmount * parseFloat(pkg.min_roi || 0)) / 100;
        const maxProfit = (sampleAmount * parseFloat(pkg.max_roi || 0)) / 100;
        const yearlyMin = minProfit * 12;
        const yearlyMax = maxProfit * 12;

        const spokenRange = formatSpokenBanglaRange(pkg.min_amount, pkg.max_amount);
        const spokenRoi = formatSpokenBanglaRoi(pkg.min_roi, pkg.max_roi);
        const spokenSample = formatSpokenBanglaAmount(sampleAmount);
        const spokenMinProfit = formatSpokenBanglaAmount(minProfit);
        const spokenMaxProfit = formatSpokenBanglaAmount(maxProfit);
        const spokenYearlyMin = formatSpokenBanglaAmount(yearlyMin);
        const spokenYearlyMax = formatSpokenBanglaAmount(yearlyMax);

        const bn = `স্যার, আপনি এখন শুনছেন ${pkg.name} এর বিস্তারিত বিবরণ। যারা নিয়মিত ও নিরাপদ মাসিক আয় গড়ে তুলতে চান, তাদের জন্য ${pkg.name} একটি অত্যন্ত চমৎকার প্যাকেজ। এই প্যাকেজে আপনি ${spokenRange} পর্যন্ত সর্বনিম্ন ৬ মাসের জন্য বিনিয়োগ করতে পারবেন। এতে আপনার মাসিক লাভের হার থাকবে ${spokenRoi}। একটি সহজ উদাহরণ দিচ্ছি স্যার: আপনি যদি এই প্যাকেজে ${spokenSample} বিনিয়োগ করেন, তবে প্রতি মাসে আপনার সম্ভাব্য লাভ হবে ${spokenMinProfit} থেকে ${spokenMaxProfit} পর্যন্ত। অর্থাৎ, এক বছরে বা ১২ মাসে আপনার মোট সম্ভাব্য মুনাফা দাঁড়াবে ${spokenYearlyMin} থেকে ${spokenYearlyMax} পর্যন্ত, এবং মেয়াদ শেষে আপনার মূল টাকা সম্পূর্ণ সুরক্ষিত থাকবে। এর সাথে আপনি যদি টিম তৈরি করেন, তবে ৫টি লেয়ার থেকে বাড়তি টিম কমিশন ও রেফারেল বোনাসও পাবেন। তাই দেরি না করে আজই আপনার আর্থিক উন্নতির যাত্রা শুরু করুন স্যার, অথবা নিচের হোয়াটসঅ্যাপ বাটনে ক্লিক করে আমাদের প্রতিনিধির সাথে কথা বলুন।`;
        const en = `Introducing ${pkg.name}! With an investment range of ${pkg.range_label} and a minimum term of 6 months, you earn a monthly ROI of ${pkg.min_roi} percent to ${pkg.max_roi} percent. For example, investing ${formatBD(sampleAmount)} Taka can generate ${formatBD(minProfit)} to ${formatBD(maxProfit)} Taka every month. Start growing your wealth with ${pkg.name} today!`;

        speakScript(`pkg-${pkg.id}`, pkg.name, bn, en);
    }

    function playCalculatorVoice() {
        const amount = parseFloat(document.getElementById('calc-amount')?.value || 0);
        if (amount <= 0) return;

        let matched = packagesData.find(p => {
            const min = parseFloat(p.min_amount || 0);
            const max = p.max_amount !== null ? parseFloat(p.max_amount) : Infinity;
            return amount >= min && amount <= max;
        }) || packagesData[packagesData.length - 1];

        if (!matched) return;

        const monthlyMin = (amount * parseFloat(matched.min_roi || 0)) / 100;
        const monthlyMax = (amount * parseFloat(matched.max_roi || 0)) / 100;
        const totalMin = monthlyMin * selectedMonths;
        const totalMax = monthlyMax * selectedMonths;
        const grandMin = amount + totalMin;
        const grandMax = amount + totalMax;

        const spokenAmt = formatSpokenBanglaAmount(amount);
        const spokenRoi = formatSpokenBanglaRoi(matched.min_roi, matched.max_roi);
        const spokenMonthlyMin = formatSpokenBanglaAmount(monthlyMin);
        const spokenMonthlyMax = formatSpokenBanglaAmount(monthlyMax);
        const spokenTotalMin = formatSpokenBanglaAmount(totalMin);
        const spokenTotalMax = formatSpokenBanglaAmount(totalMax);
        const spokenGrandMin = formatSpokenBanglaAmount(grandMin);
        const spokenGrandMax = formatSpokenBanglaAmount(grandMax);

        const bn = `স্যার, আপনার হিসাব অনুযায়ী, আপনি যদি ${spokenAmt} ${selectedMonths} মাসের জন্য বিনিয়োগ করেন, তবে আপনার বিনিয়োগটি ${matched.name} এর আওতায় পড়বে, যেখানে মাসিক লাভের হার ${spokenRoi}। সেক্ষেত্রে প্রতি মাসে আপনি সম্ভাব্য লাভ পাবেন ${spokenMonthlyMin} থেকে ${spokenMonthlyMax}। ${selectedMonths} মাসে আপনার মোট লাভ হবে ${spokenTotalMin} থেকে ${spokenTotalMax}। আর মেয়াদ শেষে আপনার মূলধন ও লাভ মিলিয়ে মোট প্রাপ্তি হবে ${spokenGrandMin} থেকে ${spokenGrandMax}। এই পরিকল্পনাটি শুরু করতে চাইলে এখনই হোয়াটসঅ্যাপে আমাদের সাথে যোগাযোগ করুন স্যার।`;
        const en = `If you invest ${formatBD(amount)} Taka for ${selectedMonths} months under ${matched.name}, you will earn ${formatBD(monthlyMin)} to ${formatBD(monthlyMax)} Taka per month. Over ${selectedMonths} months, your total profit is ${formatBD(totalMin)} to ${formatBD(totalMax)} Taka, giving you a grand total of ${formatBD(grandMin)} to ${formatBD(grandMax)} Taka!`;

        speakScript('calculator', `Profit for ${currencySymbol}${formatBD(amount)}`, bn, en);
    }

    function playRankVoice(idx, btnKeyOverride = null) {
        const rank = ranksData[idx];
        if (!rank) return;

        const monthly = parseFloat(rank.monthly_bonus || 0);
        const yearly = monthly * 12;
        const spokenMonthly = formatSpokenBanglaAmount(monthly);
        const spokenYearly = formatSpokenBanglaAmount(yearly);
        const cleanTarget = String(rank.target_label || '').replace(/\+/g, 'এবং').replace(/L/g, ' লক্ষ');

        const bn = `স্যার, আপনি শুনছেন ${rank.rank_name} পদমর্যাদার বিস্তারিত বিবরণ। এটি আমাদের লিডারশিপ র‍্যাংকের একটি গুরুত্বপূর্ণ ধাপ। আপনার ২টি টিমের সম্মিলিত সেলস যখন ${cleanTarget} পূরণ করবে, তখনই আপনি ${rank.rank_name} র‍্যাংক অর্জন করবেন। এই র‍্যাংক অর্জন করলে আপনি প্রতি মাসে ${spokenMonthly} করে ফিক্সড বোনাস পাবেন, যা এক বছরে মোট ${spokenYearly}। শুধু তাই নয় স্যার, এর সাথে বিশেষ পুরস্কার ও ইনসেন্টিভ হিসেবে পাবেন ${rank.incentive}। তাই আজই আপনার টিম গড়ে তুলুন এবং স্থায়ী আয়ের পথে এগিয়ে যান।`;
        const en = `Welcome to the ${rank.rank_name} leadership rank! Once your two teams achieve the target of ${rank.target_label}, you unlock a fixed monthly bonus of ${formatBD(monthly)} Taka, which equals ${formatBD(yearly)} Taka per year, plus an exclusive reward of ${rank.incentive}!`;

        const key = btnKeyOverride || `rank-${idx}`;
        speakScript(key, `${rank.rank_code} (${rank.rank_name})`, bn, en);
    }

    function playModalRankVoice() {
        playRankVoice(activeRankModalIdx, 'rank-modal');
    }

    // Interactive 3D Parallax Tilt + Glare for Welcome Cards
    document.querySelectorAll('.card-3d').forEach(card => {
        card.addEventListener('pointermove', function (e) {
            if (e.pointerType !== 'mouse') return;
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            const cx = rect.width / 2;
            const cy = rect.height / 2;
            const rx = ((y - cy) / cy) * -7;
            const ry = ((x - cx) / cx) * 7;
            card.style.transform = `rotateX(${rx.toFixed(2)}deg) rotateY(${ry.toFixed(2)}deg) scale3d(1.015, 1.015, 1.015)`;
            card.style.setProperty('--gx', `${((x / rect.width) * 100).toFixed(1)}%`);
            card.style.setProperty('--gy', `${((y / rect.height) * 100).toFixed(1)}%`);
        });
        card.addEventListener('pointerleave', function () {
            card.style.transform = 'rotateX(0deg) rotateY(0deg) scale3d(1, 1, 1)';
        });
    });

    // Smooth 3D Scroll Reveal
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });
        document.querySelectorAll('.reveal-3d').forEach(el => observer.observe(el));
    } else {
        document.querySelectorAll('.reveal-3d').forEach(el => el.classList.add('is-visible'));
    }

    // Mobile Sibling Card Slider Indicator Dots + Touch-Aware Auto-Slide
    document.querySelectorAll('.mobile-slider[data-dots]').forEach(slider => {
        const dotsWrap = document.getElementById(slider.dataset.dots);
        const cards = slider.querySelectorAll(':scope > .slide-card');
        if (!dotsWrap || cards.length <= 1) return;

        let activeIdx = 0;
        let autoTimer = null;
        let resumeTimeout = null;
        let isTouching = false;
        let isInView = false;

        const isDarkContainer = slider.id === 'slider-companies';
        dotsWrap.className = 'md:hidden mini-preview-strip mt-2.5';

        function getCardPreviewLabel(card, idx) {
            const heading = card.querySelector('h3, h2, h4');
            let text = heading ? heading.textContent.trim() : `কার্ড ${idx + 1}`;
            text = text.replace(/\s+/g, ' ');
            // Keep tiny preview label concise
            if (text.length > 18) text = text.slice(0, 17).trim() + '…';
            return text;
        }

        function updateDots(idx) {
            activeIdx = idx;
            const nextIdx = cards.length > 1 ? (activeIdx + 1) % cards.length : -1;
            dotsWrap.querySelectorAll('.mini-preview-card').forEach((chip, i) => {
                const active = i === activeIdx;
                const isNext = i === nextIdx && !active;
                chip.classList.toggle('is-active', active);
                chip.classList.toggle('is-next-bump', isNext);
                if (isDarkContainer) {
                    chip.classList.toggle('border-amber-400', active);
                    chip.classList.toggle('bg-white', active);
                    chip.classList.toggle('text-navy-950', active);
                    chip.classList.toggle('shadow-lg', active);
                    chip.classList.toggle('border-white/25', !active);
                    chip.classList.toggle('bg-white/10', !active);
                    chip.classList.toggle('text-slate-100', !active);
                } else {
                    chip.classList.toggle('border-navy-900', active);
                    chip.classList.toggle('bg-navy-900', active);
                    chip.classList.toggle('text-white', active);
                    chip.classList.toggle('shadow-md', active);
                    chip.classList.toggle('border-slate-200', !active);
                    chip.classList.toggle('bg-white', !active);
                    chip.classList.toggle('text-slate-700', !active);
                }
            });
            // Keep active thumbnail visible in strip
            const activeChip = dotsWrap.querySelectorAll('.mini-preview-card')[activeIdx];
            if (activeChip && isInView) {
                const stripCenter = dotsWrap.clientWidth / 2;
                const chipCenter = activeChip.offsetLeft + activeChip.offsetWidth / 2;
                dotsWrap.scrollTo({ left: Math.max(0, chipCenter - stripCenter), behavior: 'smooth' });
            }
        }

        function slideToCard(idx, smooth = true) {
            const target = cards[idx];
            if (!target) return;
            const left = Math.max(0, target.offsetLeft - (slider.clientWidth - target.offsetWidth) / 2);
            slider.scrollTo({ left, behavior: smooth ? 'smooth' : 'auto' });
            updateDots(idx);
        }

        if (slider.id) {
            window.__mobileSliders[slider.id] = {
                slideTo: (idx) => {
                    stopAutoSlide();
                    slideToCard(idx);
                    startAutoSlide(10000);
                },
            };
        }

        function stopAutoSlide() {
            if (autoTimer) {
                clearInterval(autoTimer);
                autoTimer = null;
            }
            if (resumeTimeout) {
                clearTimeout(resumeTimeout);
                resumeTimeout = null;
            }
        }

        function startAutoSlide(initialDelay = 4500) {
            stopAutoSlide();
            if (window.innerWidth >= 768 || isTouching || !isInView) return;

            resumeTimeout = setTimeout(() => {
                if (window.innerWidth >= 768 || isTouching || !isInView) return;
                slideToCard((activeIdx + 1) % cards.length);
                autoTimer = setInterval(() => {
                    if (window.innerWidth >= 768 || isTouching || !isInView) {
                        stopAutoSlide();
                        return;
                    }
                    slideToCard((activeIdx + 1) % cards.length);
                }, 5000);
            }, initialDelay);
        }

        cards.forEach((card, i) => {
            const label = getCardPreviewLabel(card, i);
            const chip = document.createElement('button');
            chip.type = 'button';
            chip.setAttribute('aria-label', `Show card ${i + 1}: ${label}`);
            chip.className = `mini-preview-card rounded-xl border-2 px-2.5 py-2 text-left cursor-pointer ${
                i === 0
                    ? (isDarkContainer ? 'is-active border-amber-400 bg-white text-navy-950 shadow-lg' : 'is-active border-navy-900 bg-navy-900 text-white shadow-md')
                    : (isDarkContainer ? 'border-white/25 bg-white/10 text-slate-100' : 'border-slate-200 bg-white text-slate-700')
            }${i === 1 && cards.length > 1 ? ' is-next-bump' : ''}`;
            chip.innerHTML = `<span class="block text-[9px] font-extrabold uppercase opacity-75">কার্ড ${i + 1}/${cards.length}</span>`
                + `<span class="block text-[11px] font-extrabold leading-tight truncate mt-0.5">${label}</span>`;
            chip.addEventListener('click', () => {
                stopAutoSlide();
                slideToCard(i);
                startAutoSlide(10000);
            });
            dotsWrap.appendChild(chip);
        });

        slider.addEventListener('scroll', () => {
            const center = slider.scrollLeft + slider.clientWidth / 2;
            let nearest = 0;
            let minDiff = Infinity;
            cards.forEach((card, i) => {
                const cardCenter = card.offsetLeft + card.offsetWidth / 2;
                const diff = Math.abs(center - cardCenter);
                if (diff < minDiff) {
                    minDiff = diff;
                    nearest = i;
                }
            });
            updateDots(nearest);
        }, { passive: true });

        // Pause immediately when user touches/holds, stay paused for 10s after release
        const onHoldStart = () => {
            isTouching = true;
            stopAutoSlide();
        };
        const onHoldEnd = () => {
            isTouching = false;
            startAutoSlide(10000);
        };

        slider.addEventListener('touchstart', onHoldStart, { passive: true });
        slider.addEventListener('pointerdown', onHoldStart, { passive: true });
        slider.addEventListener('touchend', onHoldEnd, { passive: true });
        slider.addEventListener('touchcancel', onHoldEnd, { passive: true });
        slider.addEventListener('pointerup', onHoldEnd, { passive: true });
        slider.addEventListener('pointercancel', onHoldEnd, { passive: true });

        // Only auto-slide while the slider is visible on screen
        if ('IntersectionObserver' in window) {
            const io = new IntersectionObserver(entries => {
                entries.forEach(entry => {
                    isInView = entry.isIntersecting;
                    if (isInView) {
                        startAutoSlide(4500);
                    } else {
                        stopAutoSlide();
                    }
                });
            }, { threshold: 0.4 });
            io.observe(slider);
        } else {
            isInView = true;
            startAutoSlide(4500);
        }

        window.addEventListener('resize', () => {
            if (window.innerWidth >= 768) {
                stopAutoSlide();
            } else if (isInView && !isTouching) {
                startAutoSlide(4500);
            }
        });
    });
</script>
@endpush
