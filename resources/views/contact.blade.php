@extends('layouts.public')

@section('title', 'Contact Us — ' . ($settings['brand_name'] ?? 'Brand Value'))

@section('content')
@php
    $waNumber = preg_replace('/\D+/', '', $settings['whatsapp_number'] ?? '');
    $waMessage = urlencode($settings['whatsapp_message'] ?? 'Hello!');
    $waUrl = $waNumber ? "https://wa.me/{$waNumber}?text={$waMessage}" : '#';
@endphp

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
    <div class="text-center max-w-2xl mx-auto mb-12">
        <span class="inline-block px-3.5 py-1 rounded-full bg-navy-900 text-gold-400 text-xs font-bold uppercase tracking-wider">Get In Touch</span>
        <h1 class="text-3xl sm:text-4xl font-extrabold text-navy-900 mt-3">Contact {{ $settings['brand_name'] ?? 'Us' }}</h1>
        <p class="text-slate-600 mt-2">Have questions about our investment packages, share portfolio, or leadership ranks? Send us a message with an optional image or document, or reach us directly on WhatsApp.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Contact Form -->
        <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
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

            <form action="{{ route('contact.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="name" class="block text-sm font-semibold text-slate-700 mb-1.5">Full Name *</label>
                        <input id="name" name="name" type="text" required value="{{ old('name') }}"
                               class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:border-navy-900 focus:ring-2 focus:ring-navy-900/10 outline-none text-sm"
                               placeholder="Your full name">
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">Email Address *</label>
                        <input id="email" name="email" type="email" required value="{{ old('email') }}"
                               class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:border-navy-900 focus:ring-2 focus:ring-navy-900/10 outline-none text-sm"
                               placeholder="you@example.com">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="phone" class="block text-sm font-semibold text-slate-700 mb-1.5">Phone / WhatsApp Number</label>
                        <input id="phone" name="phone" type="text" value="{{ old('phone') }}"
                               class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:border-navy-900 focus:ring-2 focus:ring-navy-900/10 outline-none text-sm"
                               placeholder="+880 1XXX-XXXXXX">
                    </div>
                    <div>
                        <label for="subject" class="block text-sm font-semibold text-slate-700 mb-1.5">Subject *</label>
                        <input id="subject" name="subject" type="text" required value="{{ old('subject') }}"
                               class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:border-navy-900 focus:ring-2 focus:ring-navy-900/10 outline-none text-sm"
                               placeholder="Investment / Share inquiry">
                    </div>
                </div>

                <div>
                    <label for="message" class="block text-sm font-semibold text-slate-700 mb-1.5">Message *</label>
                    <textarea id="message" name="message" rows="5" required
                              class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:border-navy-900 focus:ring-2 focus:ring-navy-900/10 outline-none text-sm"
                              placeholder="Write your message here...">{{ old('message') }}</textarea>
                </div>

                <div>
                    <label for="attachment" class="block text-sm font-semibold text-slate-700 mb-1.5">Image or Attachment (Optional, max 10MB)</label>
                    <div class="border-2 border-dashed border-slate-300 rounded-xl p-5 text-center hover:border-navy-900 transition-colors bg-slate-50">
                        <input id="attachment" name="attachment" type="file" accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.doc,.docx,.xls,.xlsx,.txt"
                               class="block w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-navy-900 file:text-white hover:file:bg-navy-800 cursor-pointer">
                        <p class="text-xs text-slate-500 mt-2">Supported: JPG, PNG, GIF, WEBP, PDF, DOC, DOCX, XLS, XLSX, TXT</p>
                        <div id="preview-box" class="hidden mt-4">
                            <img id="preview-img" src="" alt="Preview" class="max-h-48 mx-auto rounded-lg shadow border border-slate-200">
                        </div>
                    </div>
                </div>

                <button type="submit" class="w-full sm:w-auto px-8 py-3.5 rounded-xl bg-navy-900 hover:bg-navy-800 text-white font-bold text-sm shadow-lg transition-all">
                    Send Message
                </button>
            </form>
        </div>

        <!-- Direct Contact & WhatsApp Sidebar -->
        <div class="lg:col-span-4 space-y-6">
            <div class="bg-navy-900 text-white rounded-2xl p-6 shadow-lg space-y-4">
                <h2 class="text-xl font-bold text-gold-400">Direct Support</h2>
                <p class="text-sm text-slate-300">Need immediate assistance? Connect with our team directly via WhatsApp or email.</p>

                @if($waNumber)
                    <a href="{{ $waUrl }}" target="_blank" rel="noopener"
                       class="w-full inline-flex items-center justify-center gap-2 px-5 py-3.5 rounded-xl bg-emerald-500 hover:bg-emerald-600 text-white font-bold text-sm shadow-lg transition-all">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M12.031 2c-5.516 0-9.969 4.453-9.969 9.969 0 1.766.469 3.484 1.344 5l-1.406 5.156 5.281-1.375c1.469.797 3.109 1.219 4.75 1.219 5.516 0 9.969-4.453 9.969-9.969S17.547 2 12.031 2zm5.813 14.125c-.25.703-1.438 1.344-2 1.422-.531.078-1.203.109-1.953-.125-.453-.141-1.047-.344-1.797-.672-3.141-1.359-5.188-4.547-5.344-4.75-.156-.203-1.281-1.703-1.281-3.25s.813-2.313 1.094-2.625c.281-.313.625-.391.828-.391.203 0 .422.016.609.016.188 0 .453-.078.703.531.266.641.891 2.188.969 2.344.078.156.125.344.016.547-.109.203-.156.344-.313.531-.156.188-.328.422-.469.563-.156.156-.313.328-.141.641.172.313.781 1.297 1.672 2.094 1.156 1.031 2.125 1.344 2.438 1.5.313.156.5.125.688-.078.188-.203.781-.906 1-1.219.219-.313.422-.266.703-.156.281.109 1.797.844 2.109 1 .313.156.516.234.594.359.078.125.078.734-.172 1.438z"/></svg>
                        <span>{{ $settings['whatsapp_button_label'] ?? 'Chat on WhatsApp' }}</span>
                    </a>
                @endif

                <div class="pt-4 border-t border-white/10 space-y-2.5 text-sm">
                    @if(!empty($settings['contact_email']))
                        <div>
                            <span class="text-slate-400 block text-xs">Email</span>
                            <span class="font-medium">{{ $settings['contact_email'] }}</span>
                        </div>
                    @endif
                    @if(!empty($settings['contact_phone']))
                        <div>
                            <span class="text-slate-400 block text-xs">Phone</span>
                            <span class="font-medium">{{ $settings['contact_phone'] }}</span>
                        </div>
                    @endif
                    @if(!empty($settings['contact_address']))
                        <div>
                            <span class="text-slate-400 block text-xs">Office</span>
                            <span class="font-medium">{{ $settings['contact_address'] }}</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    document.getElementById('attachment')?.addEventListener('change', function (e) {
        const file = e.target.files[0];
        const previewBox = document.getElementById('preview-box');
        const previewImg = document.getElementById('preview-img');

        if (file && file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function (ev) {
                previewImg.src = ev.target.result;
                previewBox.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        } else {
            previewBox.classList.add('hidden');
            previewImg.src = '';
        }
    });
</script>
@endpush
