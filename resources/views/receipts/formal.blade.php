<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Official Payment Receipt {{ $packageRequest->receipt_number }} — {{ $settings['brand_name'] ?? 'Brand Value' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }
        .font-receipt {
            font-family: 'Courier New', Courier, monospace;
        }
        .paid-stamp {
            display: inline-block;
            border: 2px solid #0f766e;
            color: #0f766e;
            padding: 3px 12px;
            font-weight: 800;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            transform: rotate(-6deg);
            font-size: 13px;
            border-radius: 3px;
            opacity: 0.88;
        }
        .barcode-strip {
            height: 36px;
            background: repeating-linear-gradient(
                90deg,
                #111827 0px, #111827 2px,
                transparent 2px, transparent 4px,
                #111827 4px, #111827 5px,
                transparent 5px, transparent 8px,
                #111827 8px, #111827 11px,
                transparent 11px, transparent 13px,
                #111827 13px, #111827 14px,
                transparent 14px, transparent 17px
            );
        }
        @media print {
            body {
                background: #ffffff !important;
                padding: 0 !important;
            }
            .no-print {
                display: none !important;
            }
            .print-sheet {
                box-shadow: none !important;
                border-color: #94a3b8 !important;
                margin: 0 auto !important;
            }
            .thermal-sheet {
                width: 80mm !important;
                border: none !important;
                padding: 4mm !important;
            }
        }
    </style>
</head>
<body class="bg-slate-200/80 text-slate-900 py-8 px-4">
@php
    $currency = $settings['currency_symbol'] ?? '৳';
    $brandName = $settings['brand_name'] ?? 'Brand Value';
    $projectTitle = $settings['project_title'] ?? 'PSP & PSH Entrepreneur Project';
    $issuedAt = $packageRequest->approved_at ?? $packageRequest->updated_at;
    $amountNum = (float) $packageRequest->amount;

    // Simple integer to English words helper for realistic bank receipt
    $toWords = function (int $num) use (&$toWords): string {
        $ones = ['', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine', 'Ten',
                 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'];
        $tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];

        if ($num === 0) return 'Zero';
        if ($num < 20) return $ones[$num];
        if ($num < 100) return trim($tens[intdiv($num, 10)] . ' ' . $ones[$num % 10]);
        if ($num < 1000) return trim($ones[intdiv($num, 100)] . ' Hundred ' . ($num % 100 ? $toWords($num % 100) : ''));
        if ($num < 100000) return trim($toWords(intdiv($num, 1000)) . ' Thousand ' . ($num % 1000 ? $toWords($num % 1000) : ''));
        if ($num < 10000000) return trim($toWords(intdiv($num, 100000)) . ' Lakh ' . ($num % 100000 ? $toWords($num % 100000) : ''));
        return trim($toWords(intdiv($num, 10000000)) . ' Crore ' . ($num % 10000000 ? $toWords($num % 10000000) : ''));
    };
    $wholeAmount = (int) floor($amountNum);
    $amountInWords = $toWords($wholeAmount) . ' Taka Only';
@endphp

<!-- Toolbar -->
<div class="no-print max-w-3xl mx-auto mb-5 flex flex-wrap items-center justify-between gap-3">
    <a href="{{ auth()->user()->is_admin ? route('admin.requests.index') : route('investor.dashboard') }}"
       class="px-4 py-2 rounded-lg bg-white border border-slate-300 text-slate-700 text-xs font-semibold hover:bg-slate-50 shadow-sm">
        &larr; Back
    </a>

    <div class="flex items-center gap-2">
        <div class="inline-flex rounded-lg bg-white border border-slate-300 p-0.5 shadow-sm">
            <button type="button" id="btn-bank-mode" onclick="setReceiptMode('bank')"
                    class="px-3 py-1.5 rounded-md text-xs font-bold bg-slate-900 text-white">
                Bank Receipt
            </button>
            <button type="button" id="btn-thermal-mode" onclick="setReceiptMode('thermal')"
                    class="px-3 py-1.5 rounded-md text-xs font-bold text-slate-600 hover:bg-slate-100">
                Thermal (80mm)
            </button>
        </div>

        <button type="button" onclick="window.print()"
                class="px-5 py-2 rounded-lg bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold shadow-sm">
            Print / Save PDF
        </button>
    </div>
</div>

<!-- 1. REALISTIC BANK / MONEY RECEIPT (Default) -->
<div id="bank-receipt" class="print-sheet max-w-3xl mx-auto bg-white border border-slate-400 shadow-lg p-8 sm:p-10 text-[13px] leading-relaxed">
    <!-- Top Header -->
    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 pb-4 border-b-2 border-slate-900">
        <div class="flex items-start gap-3">
            @if(!empty($settings['site_logo']))
                <img src="{{ route('media.show', $settings['site_logo']) }}" alt="{{ $brandName }}" class="h-12 w-auto object-contain">
            @else
                <div class="w-11 h-11 border-2 border-slate-900 flex items-center justify-center font-black text-base text-slate-900 shrink-0">
                    {{ $settings['logo_initials'] ?? 'BV' }}
                </div>
            @endif
            <div>
                <h1 class="text-xl font-bold tracking-tight text-slate-950 uppercase">{{ $brandName }}</h1>
                <p class="text-[11px] font-medium text-slate-700">{{ $projectTitle }}</p>
                <p class="text-[11px] text-slate-600">
                    {{ $settings['contact_address'] ?? '' }}
                    @if(!empty($settings['contact_phone'])) &bull; Tel: {{ $settings['contact_phone'] }} @endif
                    @if(!empty($settings['contact_email'])) &bull; {{ $settings['contact_email'] }} @endif
                </p>
            </div>
        </div>

        <div class="sm:text-right shrink-0">
            <div class="inline-block border-2 border-slate-900 px-3 py-1 font-extrabold text-xs tracking-widest uppercase text-slate-950">
                Official Payment Receipt
            </div>
            <p class="text-[11px] text-slate-600 mt-1.5">Receipt No: <strong class="font-mono text-slate-950">{{ $packageRequest->receipt_number }}</strong></p>
            <p class="text-[11px] text-slate-600">Date: <strong class="text-slate-900">{{ $issuedAt->format('d/m/Y h:i A') }}</strong></p>
        </div>
    </div>

    <!-- Reference Details Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-0 border border-slate-300 mt-5 text-[12px]">
        <div class="p-3.5 border-b sm:border-b-0 sm:border-r border-slate-300 space-y-1">
            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Depositor / Investor Details</p>
            <p><span class="text-slate-500">Name:</span> <strong class="text-slate-950">{{ $packageRequest->user->name }}</strong></p>
            <p><span class="text-slate-500">Mobile:</span> <span class="font-mono text-slate-900">{{ $packageRequest->user->phone ?? 'N/A' }}</span></p>
            @if($packageRequest->user->nid_number)
                <p><span class="text-slate-500">NID No:</span> <span class="font-mono text-slate-900">{{ $packageRequest->user->nid_number }}</span></p>
            @endif
        </div>
        <div class="p-3.5 space-y-1">
            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Payment Information</p>
            <p><span class="text-slate-500">Method:</span> <strong class="text-slate-950">{{ $packageRequest->payment_method ?? 'Verified Deposit' }}</strong></p>
            @if($packageRequest->member_payment_number)
                <p><span class="text-slate-500">A/C / Mobile:</span> <span class="font-mono text-slate-900">{{ $packageRequest->member_payment_number }}</span></p>
            @endif
            @if($packageRequest->member_transaction_id)
                <p><span class="text-slate-500">Trx ID / Ref:</span> <span class="font-mono font-bold text-slate-950">{{ $packageRequest->member_transaction_id }}</span></p>
            @endif
            <p><span class="text-slate-500">Status:</span> <strong class="text-teal-800 uppercase">PAID / VERIFIED</strong></p>
        </div>
    </div>

    <!-- Line Items Table -->
    <table class="w-full border-collapse border border-slate-300 mt-5 text-[12px]">
        <thead>
            <tr class="bg-slate-100 text-slate-800 uppercase text-[11px] tracking-wide">
                <th class="border border-slate-300 py-2 px-3 w-12 text-center">SL</th>
                <th class="border border-slate-300 py-2 px-3 text-left">Particulars / Package</th>
                <th class="border border-slate-300 py-2 px-3 text-center w-28">Monthly ROI</th>
                <th class="border border-slate-300 py-2 px-3 text-right w-36">Amount ({{ $currency }})</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="border border-slate-300 py-3 px-3 text-center align-top">01</td>
                <td class="border border-slate-300 py-3 px-3">
                    <div class="font-bold text-slate-950">{{ $packageRequest->package->name ?? 'Investment Package' }}</div>
                    @if(!empty($packageRequest->package->range_label))
                        <div class="text-[11px] text-slate-500 mt-0.5">Range: {{ $packageRequest->package->range_label }}</div>
                    @endif
                    <div class="text-[11px] font-semibold text-amber-800 mt-0.5">Term: {{ $packageRequest->duration_months ?: 6 }} Months (Minimum 6 Months)</div>
                </td>
                <td class="border border-slate-300 py-3 px-3 text-center font-semibold text-slate-800 align-top">
                    {{ $packageRequest->package->roi_label ?? '—' }}
                </td>
                <td class="border border-slate-300 py-3 px-3 text-right font-mono font-bold text-slate-950 align-top">
                    {{ number_format($amountNum, 2) }}
                </td>
            </tr>
        </tbody>
        <tfoot>
            <tr class="bg-slate-50">
                <td colspan="3" class="border border-slate-300 py-2.5 px-3 text-right font-bold uppercase text-[11px] text-slate-800">
                    Total Received Amount
                </td>
                <td class="border border-slate-300 py-2.5 px-3 text-right font-mono font-extrabold text-sm text-slate-950">
                    {{ $currency }} {{ number_format($amountNum, 2) }}
                </td>
            </tr>
        </tfoot>
    </table>

    <!-- Amount in Words -->
    <div class="mt-3 px-3 py-2 border border-dashed border-slate-400 bg-slate-50/70 text-[12px]">
        <span class="font-bold text-slate-700">In Words:</span>
        <span class="italic text-slate-950 font-medium">{{ $amountInWords }}</span>
    </div>

    @if($packageRequest->admin_note)
        <div class="mt-3 text-[12px] text-slate-700">
            <span class="font-bold text-slate-900">Remarks:</span> {{ $packageRequest->admin_note }}
        </div>
    @endif

    <!-- Stamp & Signatures -->
    <div class="mt-12 pt-2 flex flex-col sm:flex-row sm:items-end justify-between gap-8">
        <div class="text-center sm:text-left">
            <div class="border-t border-slate-500 w-44 pt-1 text-[11px] font-semibold text-slate-700">
                Depositor / Member Signature
            </div>
        </div>

        <div class="text-center">
            <span class="paid-stamp">PAID &bull; VERIFIED</span>
        </div>

        <div class="text-center sm:text-right">
            <div class="border-t border-slate-500 w-48 sm:ml-auto pt-1 text-[11px] font-semibold text-slate-700">
                Authorized Officer ({{ $brandName }})
            </div>
        </div>
    </div>

    <!-- Bottom Computerized Note + Subtle Barcode -->
    <div class="mt-8 pt-3 border-t border-dashed border-slate-300 flex flex-col sm:flex-row items-center justify-between gap-3 text-[10px] text-slate-500">
        <p>This is a computer-generated payment receipt. Retain this copy for future reference.</p>
        <div class="w-36">
            <div class="barcode-strip h-6 opacity-80"></div>
            <p class="font-mono text-center text-[9px] tracking-widest mt-0.5">{{ $packageRequest->receipt_number }}</p>
        </div>
    </div>
</div>

<!-- 2. CLASSIC 80MM THERMAL POS RECEIPT -->
<div id="thermal-receipt" class="hidden print-sheet thermal-sheet font-receipt w-[320px] max-w-full mx-auto bg-white border border-slate-300 shadow-lg p-5 text-[12px] leading-snug text-slate-900">
    <div class="text-center space-y-0.5">
        <p class="font-bold text-base uppercase tracking-wide">{{ $brandName }}</p>
        <p class="text-[11px]">{{ $projectTitle }}</p>
        @if(!empty($settings['contact_address']))
            <p class="text-[10px]">{{ $settings['contact_address'] }}</p>
        @endif
        @if(!empty($settings['contact_phone']))
            <p class="text-[10px]">TEL: {{ $settings['contact_phone'] }}</p>
        @endif
    </div>

    <div class="border-t border-dashed border-slate-800 my-3"></div>
    <p class="text-center font-bold uppercase tracking-widest text-[11px]">*** PAYMENT RECEIPT ***</p>
    <div class="border-t border-dashed border-slate-800 my-3"></div>

    <div class="space-y-1 text-[11px]">
        <div class="flex justify-between"><span>RCPT NO :</span><span class="font-bold">{{ $packageRequest->receipt_number }}</span></div>
        <div class="flex justify-between"><span>DATE    :</span><span>{{ $issuedAt->format('d/m/Y H:i') }}</span></div>
        <div class="flex justify-between"><span>MEMBER  :</span><span class="text-right font-bold">{{ $packageRequest->user->name }}</span></div>
        <div class="flex justify-between"><span>PHONE   :</span><span>{{ $packageRequest->user->phone ?? 'N/A' }}</span></div>
        @if($packageRequest->user->nid_number)
            <div class="flex justify-between"><span>NID     :</span><span>{{ $packageRequest->user->nid_number }}</span></div>
        @endif
    </div>

    <div class="border-t border-dashed border-slate-800 my-3"></div>

    <div class="flex justify-between text-[11px] font-bold pb-1">
        <span>ITEM / PACKAGE</span>
        <span>AMOUNT</span>
    </div>
    <div class="flex justify-between gap-2 text-[11px]">
        <div>
            <p class="font-bold">{{ $packageRequest->package->name ?? 'Package' }}</p>
            <p class="text-[10px]">ROI: {{ $packageRequest->package->roi_label ?? '—' }}</p>
            <p class="text-[10px]">TERM: {{ $packageRequest->duration_months ?: 6 }} MONTHS (MIN 6)</p>
        </div>
        <span class="font-bold shrink-0">{{ number_format($amountNum, 2) }}</span>
    </div>

    <div class="border-t border-dashed border-slate-800 my-3"></div>

    <div class="space-y-1 text-[12px]">
        <div class="flex justify-between font-bold text-sm">
            <span>TOTAL PAID</span>
            <span>{{ $currency }}{{ number_format($amountNum, 2) }}</span>
        </div>
        <div class="flex justify-between text-[11px]">
            <span>METHOD :</span>
            <span>{{ $packageRequest->payment_method ?? 'VERIFIED' }}</span>
        </div>
        @if($packageRequest->member_transaction_id)
            <div class="flex justify-between text-[11px]">
                <span>TRX ID :</span>
                <span>{{ $packageRequest->member_transaction_id }}</span>
            </div>
        @endif
        <div class="flex justify-between text-[11px]">
            <span>STATUS :</span>
            <span class="font-bold">PAID / APPROVED</span>
        </div>
    </div>

    @if($packageRequest->admin_note)
        <div class="border-t border-dashed border-slate-800 my-3"></div>
        <p class="text-[10px]">NOTE: {{ $packageRequest->admin_note }}</p>
    @endif

    <div class="border-t border-dashed border-slate-800 my-3"></div>
    <div class="barcode-strip mx-2"></div>
    <p class="text-center text-[10px] tracking-widest mt-1">{{ $packageRequest->receipt_number }}</p>
    <p class="text-center text-[10px] mt-2">THANK YOU FOR YOUR TRUST<br>{{ $brandName }}</p>
</div>

<script>
    function setReceiptMode(mode) {
        const bank = document.getElementById('bank-receipt');
        const thermal = document.getElementById('thermal-receipt');
        const btnBank = document.getElementById('btn-bank-mode');
        const btnThermal = document.getElementById('btn-thermal-mode');

        const isThermal = mode === 'thermal';
        bank.classList.toggle('hidden', isThermal);
        thermal.classList.toggle('hidden', !isThermal);

        btnBank.classList.toggle('bg-slate-900', !isThermal);
        btnBank.classList.toggle('text-white', !isThermal);
        btnBank.classList.toggle('text-slate-600', isThermal);

        btnThermal.classList.toggle('bg-slate-900', isThermal);
        btnThermal.classList.toggle('text-white', isThermal);
        btnThermal.classList.toggle('text-slate-600', !isThermal);
    }
</script>
</body>
</html>
