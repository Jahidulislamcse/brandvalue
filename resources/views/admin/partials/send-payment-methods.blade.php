@if(isset($paymentOptions) && $paymentOptions->isNotEmpty())
    <form action="{{ route('admin.requests.payment-info', $req) }}" method="POST" class="space-y-2.5">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2">
            @foreach($paymentOptions as $opt)
                @php
                    $isChecked = in_array((int) $opt->id, $alreadySentIds, true);
                @endphp
                <label title="{{ $opt->details }}"
                       class="flex items-start gap-2.5 p-2.5 rounded-xl bg-white border border-amber-300 hover:border-[#0b1d3a] cursor-pointer select-none shadow-sm transition-colors">
                    <input type="checkbox" name="payment_option_ids[]" value="{{ $opt->id }}"
                           {{ $isChecked ? 'checked' : '' }}
                           class="mt-0.5 rounded border-slate-300 text-[#0b1d3a] focus:ring-[#0b1d3a]">
                    <div class="min-w-0">
                        <span class="px-1.5 py-0.5 rounded text-[9px] font-extrabold uppercase {{ $typeBadgeMap[$opt->type] ?? 'bg-slate-700 text-white' }}">{{ $opt->type }}</span>
                        <p class="text-xs font-extrabold text-slate-900 mt-0.5 truncate">{{ $opt->name }}</p>
                        <p class="text-[10px] text-slate-500 truncate">{{ $opt->details }}</p>
                    </div>
                </label>
            @endforeach
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <button type="submit"
                    class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold shadow-sm transition-colors">
                ✓ Send Selected Option(s)
            </button>
            @if($paymentOptions->count() > 1)
                <button type="submit" name="send_all_options" value="1"
                        class="px-4 py-2 rounded-xl bg-[#0b1d3a] hover:bg-[#102a4e] text-amber-400 text-xs font-extrabold shadow-sm transition-colors">
                    Send All Options ({{ $paymentOptions->count() }})
                </button>
            @endif
        </div>
    </form>
@else
    <p class="text-xs text-amber-900">
        No saved payment options yet. <a href="{{ route('admin.payment-options.index') }}" class="font-bold underline">Create saved Payment Options</a> or enter custom details below.
    </p>
@endif

<details class="text-xs pt-1">
    <summary class="cursor-pointer font-semibold text-slate-600 hover:text-slate-900 select-none">
        Or send custom payment details manually
    </summary>
    <form action="{{ route('admin.requests.payment-info', $req) }}" method="POST" class="mt-2.5 space-y-2 bg-white p-3 rounded-xl border border-amber-200">
        @csrf
        <div class="flex flex-wrap gap-1.5">
            <button type="button" onclick="insertTemplate('pi-input-{{ $req->id }}', 'bKash Personal/Merchant: \nReference: {{ $req->user->phone }}')"
                    class="px-2 py-0.5 rounded bg-amber-50 border border-amber-300 text-[11px] font-bold text-amber-900 hover:bg-amber-100">+ bKash</button>
            <button type="button" onclick="insertTemplate('pi-input-{{ $req->id }}', 'Nagad Personal/Merchant: \nReference: {{ $req->user->phone }}')"
                    class="px-2 py-0.5 rounded bg-amber-50 border border-amber-300 text-[11px] font-bold text-amber-900 hover:bg-amber-100">+ Nagad</button>
            <button type="button" onclick="insertTemplate('pi-input-{{ $req->id }}', 'Bank Name: \nBranch: \nAccount Name: \nAccount Number: ')"
                    class="px-2 py-0.5 rounded bg-amber-50 border border-amber-300 text-[11px] font-bold text-amber-900 hover:bg-amber-100">+ Bank</button>
        </div>
        <textarea id="pi-input-{{ $req->id }}" name="payment_instructions" rows="2" required
                  placeholder="Enter Bank / bKash / Nagad / Rocket account details..."
                  class="w-full px-3 py-2 rounded-lg border border-slate-300 text-xs">{{ $req->payment_instructions }}</textarea>
        <div class="flex flex-col sm:flex-row gap-2">
            <input name="admin_note" type="text" value="{{ $req->admin_note }}" placeholder="Optional note to member"
                   class="flex-1 px-3 py-2 rounded-lg border border-slate-300 text-xs">
            <button type="submit" class="px-4 py-2 rounded-lg bg-amber-500 hover:bg-amber-600 text-slate-950 font-extrabold text-xs">
                Send Custom Details
            </button>
        </div>
    </form>
</details>
