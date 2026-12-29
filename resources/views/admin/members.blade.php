@extends('layouts.admin')

@section('title', 'Registered Members')
@section('heading', 'Registered Investors / Members')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="bg-[#0b1d3a] text-white">
                    <th class="py-3.5 px-5 font-bold">Member</th>
                    <th class="py-3.5 px-5 font-bold">Phone (OTP Verified)</th>
                    <th class="py-3.5 px-5 font-bold">NID Number & Photo</th>
                    <th class="py-3.5 px-5 font-bold">Requests</th>
                    <th class="py-3.5 px-5 font-bold">Status</th>
                    <th class="py-3.5 px-5 font-bold text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($members as $member)
                    <tr class="hover:bg-slate-50">
                        <td class="py-4 px-5">
                            <p class="font-bold text-slate-900">{{ $member->name }}</p>
                            @if($member->email)
                                <p class="text-xs text-slate-500">{{ $member->email }}</p>
                            @endif
                            <p class="text-[11px] text-slate-400">Joined {{ $member->created_at->format('d M Y') }}</p>
                        </td>
                        <td class="py-4 px-5">
                            <div class="font-bold text-slate-800">{{ $member->phone ?? 'N/A' }}</div>
                            @if($member->phone_verified_at)
                                <span class="inline-block mt-1 px-2 py-0.5 rounded bg-emerald-100 text-emerald-700 text-[11px] font-bold">✓ Verified</span>
                            @else
                                <span class="inline-block mt-1 px-2 py-0.5 rounded bg-amber-100 text-amber-700 text-[11px] font-bold">Unverified</span>
                            @endif
                        </td>
                        <td class="py-4 px-5">
                            <p class="font-mono font-semibold text-slate-800">{{ $member->nid_number ?? 'N/A' }}</p>
                            @if($member->nid_image_path)
                                <a href="{{ route('media.show', $member->nid_image_path) }}" target="_blank" class="inline-block mt-1 text-xs font-bold text-indigo-600 hover:underline">
                                    View NID Photo
                                </a>
                            @endif
                        </td>
                        <td class="py-4 px-5 font-bold text-slate-800">
                            {{ $member->package_requests_count }}
                        </td>
                        <td class="py-4 px-5">
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $member->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                {{ $member->is_active ? 'Active' : 'Blocked' }}
                            </span>
                        </td>
                        <td class="py-4 px-5 text-right space-x-2">
                            @if($member->phone)
                                <a href="https://wa.me/{{ preg_replace('/\D+/', '', $member->phone) }}" target="_blank"
                                   class="inline-block px-3 py-1.5 rounded-lg bg-emerald-600 text-white text-xs font-bold">WhatsApp</a>
                            @endif
                            <form action="{{ route('admin.members.toggle', $member) }}" method="POST" class="inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-slate-200 hover:bg-slate-300 text-slate-800 text-xs font-bold">
                                    {{ $member->is_active ? 'Block' : 'Activate' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-slate-500">No members registered yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6">
    {{ $members->links() }}
</div>
@endsection
