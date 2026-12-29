<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Official Receipt {{ $packageRequest->receipt_number }} — {{ $settings['brand_name'] ?? 'Brand Value' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            body { background: #fff !important; }
            .no-print { display: none !important; }
            .receipt-sheet { box-shadow: none !important; border: 1px solid #cbd5e1 !important; }
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 py-8 px-4">
@php
    $currency = $settings['currency_symbol'] ?? '৳';
    $brandName = $settings['brand_name'] ?? 'Brand Value';
@endphp

<div class="max-w-3xl mx-auto space-y-4">
    <div class="no-print flex items-center justify-between">
        <a href="{{ auth()->user()->is_admin ? route('admin.requests.index') : route('investor.dashboard') }}"
           class="px-4 py-2 rounded-xl bg-white border border-slate-300 text-slate-700 text-sm font-bold hover:bg-slate-50">
            &larr; Back
        </a>
        <button type="button" onclick="window.print()"
                class="px-6 py-2.5 rounded-xl bg-[#0b1d3a] hover:bg-[#102a4e] text-white text-sm font-bold shadow">
            🖨️ Print / Save as PDF
        </button>
    </div>

    <div class="receipt-sheet bg-white rounded-2xl border border-slate-200 shadow-xl overflow-hidden">
        <!-- Header -->
        <div class="bg-[#0b1d3a] text-white p-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b-4 border-amber-400">
            <div class="flex items-center gap-4">
                @if(!empty($settings['site_logo']))
                    <img src="{{ route('media.show', $settings['site_logo']) }}" alt="{{ $brandName }}" class="h-12 w-auto rounded-lg bg-white p-1">
                @else
                    <div class="w-12 h-12 rounded-xl bg-amber-400 text-[#0b1d3a] font-extrabold text-xl flex items-center justify-center">
                        {{ $settings['logo_initials'] ?? 'BV' }}
                    </div>
                @endif
                <div>
                    <h1 class="text-2xl font-extrabold">{{ $brandName }}</h1>
                    <p class="text-xs text-amber-400 font-semibold">{{ $settings['project_title'] ?? 'PSP & PSH Entrepreneur Project' }}</p>
                    <p class="text-[11px] text-slate-300 mt-0.5">{{ $settings['contact_address'] ?? '' }} &bull; {{ $settings['contact_phone'] ?? '' }}</p>
                </div>
            </div>
            <div class="sm:text-right">
                <p class="text-xs uppercase tracking-widest text-amber-400 font-bold">Official Payment Receipt</p>
                <p class="text-xl font-mono font-extrabold mt-1">{{ $packageRequest->receipt_number }}</p>
                <p class="text-xs text-slate-300 mt-0.5">Date: {{ ($packageRequest->approved_at ?? $packageRequest->updated_at)->format('d M Y, h:i A') }}</p>
            </div>
        </div>

        <!-- Body -->
        <div class="p-8 space-y-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 bg-slate-50 rounded-xl p-5 border border-slate-200">
                <div>
                    <p class="text-xs uppercase font-bold text-slate-400">Received From (Investor)</p>
                    <p class="text-base font-extrabold text-slate-900 mt-1">{{ $packageRequest->user->name }}</p>
                    <p class="text-sm text-slate-600">Phone: {{ $packageRequest->user->phone }} <span class="text-emerald-600 font-bold">(Verified)</span></p>
                    @if($packageRequest->user->nid_number)
                        <p class="text-sm text-slate-600">NID: {{ $packageRequest->user->nid_number }}</p>
                    @endif
                </div>
                <div>
                    <p class="text-xs uppercase font-bold text-slate-400">Payment Details</p>
                    <p class="text-sm text-slate-700 mt-1"><span class="font-semibold">Method:</span> {{ $packageRequest->payment_method ?? 'Confirmed by Admin' }}</p>
                    @if($packageRequest->member_payment_number)
                        <p class="text-sm text-slate-700"><span class="font-semibold">Account / No:</span> {{ $packageRequest->member_payment_number }}</p>
                    @endif
                    @if($packageRequest->member_transaction_id)
                        <p class="text-sm text-slate-700"><span class="font-semibold">Trx ID:</span> {{ $packageRequest->member_transaction_id }}</p>
                    @endif
                </div>
            </div>

            <table class="w-full text-left border-collapse border border-slate-200 text-sm">
                <thead>
                    <tr class="bg-slate-100 text-slate-700">
                        <th class="py-3 px-4 border-b border-slate-200 font-bold">Package Description</th>
                        <th class="py-3 px-4 border-b border-slate-200 font-bold">Monthly ROI</th>
                        <th class="py-3 px-4 border-b border-slate-200 font-bold text-right">Amount Received</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="py-4 px-4 font-bold text-slate-900">
                            {{ $packageRequest->package->name ?? 'Investment Package' }}
                            <div class="text-xs font-normal text-slate-500 mt-0.5">{{ $packageRequest->package->range_label ?? '' }}</div>
                        </td>
                        <td class="py-4 px-4 font-bold text-emerald-700">{{ $packageRequest->package->roi_label ?? '—' }}</td>
                        <td class="py-4 px-4 font-extrabold text-slate-900 text-right text-base">{{ $currency }}{{ number_format($packageRequest->amount, 2) }}</td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr class="bg-emerald-50">
                        <td colspan="2" class="py-3.5 px-4 font-extrabold text-emerald-900 text-right">Total Confirmed Amount:</td>
                        <td class="py-3.5 px-4 font-extrabold text-emerald-900 text-right text-lg">{{ $currency }}{{ number_format($packageRequest->amount, 2) }}</td>
                    </tr>
                </tfoot>
            </table>

            @if($packageRequest->admin_note)
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-700">
                    <span class="font-bold">Official Remarks:</span> {{ $packageRequest->admin_note }}
                </div>
            @endif

            <div class="pt-6 border-t border-slate-200 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-100 text-emerald-800 border border-emerald-300 font-extrabold text-xs uppercase tracking-wider">
                    ✓ Payment Verified &amp; Officially Approved
                </div>
                <div class="sm:text-right">
                    <div class="border-t border-slate-400 w-44 sm:ml-auto pt-1 text-xs font-bold text-slate-600">
                        Authorized Signature ({{ $brandName }})
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
