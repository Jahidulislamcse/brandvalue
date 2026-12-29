@php
    $waSettings = $settings ?? \App\Models\SiteSetting::allMap();
    $waNum = preg_replace('/\D+/', '', $waSettings['whatsapp_number'] ?? '');
    $waBrand = $waSettings['brand_name'] ?? 'Brand Value';
    $waDefaultMsg = $waSettings['whatsapp_message'] ?? 'Hello! I want to learn more.';
    $waBtnLabel = $waSettings['whatsapp_button_label'] ?? 'Chat on WhatsApp';
    $waGreetingName = auth()->check() ? auth()->user()->name : 'স্যার';
    $waInitials = $waSettings['logo_initials'] ?? 'BV';
@endphp

@if($waNum)
    <div id="wa-chat-widget" class="fixed bottom-5 right-5 z-50 flex flex-col items-end gap-3 print:hidden">
        <!-- Popup Chat Box -->
        <div id="wa-chat-box"
             class="hidden w-[calc(100vw-2.5rem)] max-w-[340px] rounded-2xl overflow-hidden shadow-2xl border border-emerald-200 bg-white transition-all duration-200">
            <!-- Header -->
            <div class="bg-[#075E54] text-white px-4 py-3.5 flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="relative w-10 h-10 rounded-full bg-white/15 border border-white/25 flex items-center justify-center font-extrabold text-sm shrink-0 overflow-hidden">
                        @if(!empty($waSettings['site_logo']))
                            <img src="{{ route('media.show', $waSettings['site_logo']) }}" alt="{{ $waBrand }}" class="w-full h-full object-cover">
                        @else
                            <span>{{ $waInitials }}</span>
                        @endif
                        <span class="absolute bottom-0 right-0 w-2.5 h-2.5 rounded-full bg-emerald-400 border-2 border-[#075E54]"></span>
                    </div>
                    <div class="min-w-0">
                        <p class="font-bold text-sm truncate leading-tight">{{ $waBrand }} Support</p>
                        <p class="text-[11px] text-emerald-100 truncate">অনলাইনে আছি &bull; দ্রুত উত্তর দেওয়া হয়</p>
                    </div>
                </div>
                <button type="button" onclick="toggleWaChat(false)" aria-label="Close WhatsApp Chat"
                        class="w-7 h-7 rounded-full hover:bg-white/15 flex items-center justify-center text-white text-sm font-bold shrink-0">
                    ✕
                </button>
            </div>

            <!-- Chat Body -->
            <div class="p-4 space-y-3" style="background-color: #ece5dd;">
                <div class="bg-white rounded-2xl rounded-tl-sm p-3 shadow-sm max-w-[88%] space-y-1">
                    <p class="text-[11px] font-bold text-[#075E54]">{{ $waBrand }}</p>
                    <p class="text-xs text-slate-800 leading-relaxed">
                        হ্যালো {{ $waGreetingName }}! 👋<br>
                        ইনভেস্টমেন্ট প্যাকেজ, পেমেন্ট অথবা দৈনিক লাভ সম্পর্কে যেকোনো প্রশ্ন করতে পারেন। আমরা আপনাকে সাহায্য করতে প্রস্তুত।
                    </p>
                    <p class="text-[10px] text-slate-400 text-right">{{ now()->format('h:i A') }}</p>
                </div>

                <!-- Quick Reply Chips -->
                <div class="flex flex-wrap gap-1.5">
                    @foreach([
                        'প্যাকেজ ও লাভ সম্পর্কে জানতে চাই',
                        'পেমেন্ট ও রসিদ বিষয়ে সহায়তা চাই',
                        'অ্যাকাউন্ট / রেজিস্ট্রেশন সাহায্য',
                    ] as $chip)
                        <button type="button" onclick="sendWaQuickMessage(@js($chip))"
                                class="px-2.5 py-1.5 rounded-full bg-white hover:bg-emerald-50 border border-emerald-200 text-[11px] font-semibold text-emerald-800 shadow-sm transition-colors">
                            {{ $chip }}
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Input Footer -->
            <form onsubmit="submitWaChat(event)" class="p-3 bg-white border-t border-slate-200 flex items-center gap-2">
                <input id="wa-chat-input" type="text"
                       placeholder="আপনার মেসেজ লিখুন..."
                       class="flex-1 px-3.5 py-2.5 rounded-full bg-slate-100 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                <button type="submit" aria-label="Send on WhatsApp"
                        class="w-10 h-10 rounded-full bg-[#25D366] hover:bg-emerald-600 text-white flex items-center justify-center shadow shrink-0 transition-colors">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/></svg>
                </button>
            </form>

            <!-- Direct Link Fallback -->
            <div class="px-3 pb-2.5 text-center bg-white">
                <a href="https://wa.me/{{ $waNum }}?text={{ urlencode($waDefaultMsg) }}" target="_blank" rel="noopener"
                   class="text-[10px] font-semibold text-emerald-700 hover:underline">
                    {{ $waBtnLabel }} (+{{ $waNum }}) &rarr;
                </a>
            </div>
        </div>

        <!-- Floating Trigger Button -->
        <button type="button" onclick="toggleWaChat()"
                aria-label="Open WhatsApp Chat"
                title="{{ $waBtnLabel }}"
                class="relative flex items-center gap-2.5 px-4 py-3 rounded-full bg-[#25D366] hover:bg-emerald-600 text-white shadow-2xl shadow-emerald-600/40 hover:scale-105 transition-all">
            <span class="absolute -top-1 -right-1 flex h-3.5 w-3.5">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-400 opacity-80"></span>
                <span class="relative inline-flex rounded-full h-3.5 w-3.5 bg-rose-500 border-2 border-white"></span>
            </span>
            <svg class="w-6 h-6 fill-current shrink-0" viewBox="0 0 24 24"><path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.531.078-1.203.109-1.953-.125-.453-.141-1.047-.344-1.797-.672-3.141-1.359-5.188-4.547-5.344-4.75-.156-.203-1.281-1.703-1.281-3.25s.813-2.313 1.094-2.625c.281-.313.625-.391.828-.391.203 0 .422.016.609.016.188 0 .453-.078.703.531.266.641.891 2.188.969 2.344.078.156.125.344.016.547-.109.203-.156.344-.313.531-.156.188-.328.422-.469.563-.156.156-.313.328-.141.641.172.313.781 1.297 1.672 2.094 1.156 1.031 2.125 1.344 2.438 1.5.313.156.5.125.688-.078.188-.203.781-.906 1-1.219.219-.313.422-.266.703-.156.281.109 1.797.844 2.109 1 .313.156.516.234.594.359.078.125.078.734-.172 1.438z"/></svg>
            <span class="hidden sm:inline text-sm font-extrabold">{{ $waBtnLabel }}</span>
        </button>
    </div>

    <script>
        const __waNumber = @json($waNum);
        const __waDefaultMessage = @json($waDefaultMsg);

        function toggleWaChat(forceState = null) {
            const box = document.getElementById('wa-chat-box');
            if (!box) return;
            const shouldOpen = forceState !== null ? forceState : box.classList.contains('hidden');
            box.classList.toggle('hidden', !shouldOpen);
            if (shouldOpen) {
                setTimeout(() => document.getElementById('wa-chat-input')?.focus(), 100);
            }
        }

        function sendWaQuickMessage(text) {
            const input = document.getElementById('wa-chat-input');
            if (input) input.value = text;
            const url = `https://wa.me/${__waNumber}?text=${encodeURIComponent(text)}`;
            window.open(url, '_blank', 'noopener');
        }

        function submitWaChat(event) {
            event.preventDefault();
            const input = document.getElementById('wa-chat-input');
            const msg = (input?.value || '').trim() || __waDefaultMessage;
            const url = `https://wa.me/${__waNumber}?text=${encodeURIComponent(msg)}`;
            window.open(url, '_blank', 'noopener');
            if (input) input.value = '';
        }
    </script>
@endif
