@extends('layouts.admin')

@section('title', 'Visitor Messages')
@section('heading', 'Contact Messages & Attachments')

@section('content')
<div class="mb-4 text-sm text-slate-600">
    Unread messages: <span class="font-bold text-amber-600">{{ $unreadCount }}</span>
</div>

<div class="space-y-4">
    @forelse($messages as $msg)
        <div class="bg-white rounded-2xl border {{ $msg->is_read ? 'border-slate-200' : 'border-amber-400 ring-1 ring-amber-400/30' }} shadow-sm p-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-4">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $msg->is_read ? 'bg-slate-100 text-slate-600' : 'bg-amber-100 text-amber-800' }}">
                            {{ $msg->is_read ? 'Read' : 'New' }}
                        </span>
                        <h3 class="text-lg font-bold text-slate-900">{{ $msg->subject }}</h3>
                    </div>
                    <p class="text-xs text-slate-500 mt-1">
                        From: <span class="font-semibold text-slate-700">{{ $msg->name }}</span>
                        &bull; {{ $msg->email }}
                        @if($msg->phone) &bull; {{ $msg->phone }} @endif
                        &bull; {{ $msg->created_at->format('M d, Y h:i A') }}
                    </p>
                </div>

                <div class="flex items-center gap-2">
                    <form action="{{ route('admin.messages.toggle', $msg) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold">
                            Mark as {{ $msg->is_read ? 'Unread' : 'Read' }}
                        </button>
                    </form>
                    <form action="{{ route('admin.messages.destroy', $msg) }}" method="POST" onsubmit="return confirm('Delete this message?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold">
                            Delete
                        </button>
                    </form>
                </div>
            </div>

            <div class="mt-4 text-sm text-slate-700 whitespace-pre-line leading-relaxed">{{ $msg->message }}</div>

            @if($msg->attachment_path)
                <div class="mt-5 pt-4 border-t border-slate-100">
                    <p class="text-xs font-bold text-slate-500 uppercase mb-2">Attachment: {{ $msg->attachment_original_name }}</p>
                    @if($msg->is_image)
                        <a href="{{ route('media.show', $msg->attachment_path) }}" target="_blank" class="inline-block">
                            <img src="{{ route('media.show', $msg->attachment_path) }}" alt="{{ $msg->attachment_original_name }}"
                                 class="max-h-64 rounded-xl border border-slate-200 shadow-sm hover:opacity-90 transition-opacity">
                        </a>
                    @endif
                    <div class="mt-2">
                        <a href="{{ route('media.show', $msg->attachment_path) }}" target="_blank" download="{{ $msg->attachment_original_name }}"
                           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-[#0b1d3a] text-white text-xs font-semibold hover:bg-[#102a4e]">
                            Download / Open Attachment
                        </a>
                    </div>
                </div>
            @endif
        </div>
    @empty
        <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center text-slate-500">
            No visitor messages received yet.
        </div>
    @endforelse
</div>

<div class="mt-6">
    {{ $messages->links() }}
</div>
@endsection
