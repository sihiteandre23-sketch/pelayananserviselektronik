@extends('layouts.app')

@section('content')
<div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <h1 class="text-3xl font-bold text-slate-800">Notifikasi Saya</h1>
        <p class="text-slate-500 mt-1">Pantau semua pemberitahuan terkait tiket servis Anda.</p>
    </div>
    @if(Auth::user()->unreadNotifications->count() > 0)
    <form action="{{ route('pelanggan.notifications.markAllRead') }}" method="POST">
        @csrf
        <button type="submit"
            class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-5 py-2.5 rounded-full shadow transition-all hover:-translate-y-0.5 hover:shadow-md">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            Tandai Semua Dibaca
        </button>
    </form>
    @endif
</div>

{{-- Stats Bar --}}
<div class="grid grid-cols-2 sm:grid-cols-3 gap-4 mb-8">
    <div class="bg-white rounded-xl border border-slate-100 shadow-sm p-4 flex items-center gap-3">
        <div class="bg-indigo-100 p-3 rounded-full text-indigo-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
            </svg>
        </div>
        <div>
            <p class="text-xs text-slate-500 font-medium">Total</p>
            <p class="text-xl font-bold text-slate-800">{{ $notifications->count() }}</p>
        </div>
    </div>
    <div class="bg-white rounded-xl border border-slate-100 shadow-sm p-4 flex items-center gap-3">
        <div class="bg-red-100 p-3 rounded-full text-red-500">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
        </div>
        <div>
            <p class="text-xs text-slate-500 font-medium">Belum Dibaca</p>
            <p class="text-xl font-bold text-slate-800">{{ Auth::user()->unreadNotifications->count() }}</p>
        </div>
    </div>
    <div class="bg-white rounded-xl border border-slate-100 shadow-sm p-4 flex items-center gap-3 col-span-2 sm:col-span-1">
        <div class="bg-emerald-100 p-3 rounded-full text-emerald-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <div>
            <p class="text-xs text-slate-500 font-medium">Sudah Dibaca</p>
            <p class="text-xl font-bold text-slate-800">{{ Auth::user()->readNotifications->count() }}</p>
        </div>
    </div>
</div>

{{-- Notification List --}}
<div class="space-y-3">
    @forelse($notifications as $notif)
        @php
            $isUnread = is_null($notif->read_at);
            $type     = $notif->data['type'] ?? 'status_updated';
            $status   = $notif->data['status'] ?? null;

            // Icon & color logic
            if ($type === 'ticket_created') {
                $iconBg   = 'bg-indigo-100';
                $iconText = 'text-indigo-600';
                $dot      = 'bg-indigo-500';
                $label    = 'Tiket Dibuat';
                $labelBg  = 'bg-indigo-100 text-indigo-700';
                $iconSvg  = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>';
            } elseif ($status === 'Siap Diambil') {
                $iconBg   = 'bg-emerald-100';
                $iconText = 'text-emerald-600';
                $dot      = 'bg-emerald-500';
                $label    = 'Siap Diambil';
                $labelBg  = 'bg-emerald-100 text-emerald-700';
                $iconSvg  = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>';
            } elseif ($status === 'Selesai') {
                $iconBg   = 'bg-teal-100';
                $iconText = 'text-teal-600';
                $dot      = 'bg-teal-500';
                $label    = 'Selesai';
                $labelBg  = 'bg-teal-100 text-teal-700';
                $iconSvg  = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>';
            } elseif ($status === 'Sedang Diperbaiki') {
                $iconBg   = 'bg-amber-100';
                $iconText = 'text-amber-600';
                $dot      = 'bg-amber-500';
                $label    = 'Diperbaiki';
                $labelBg  = 'bg-amber-100 text-amber-700';
                $iconSvg  = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>';
            } else {
                $iconBg   = 'bg-blue-100';
                $iconText = 'text-blue-600';
                $dot      = 'bg-blue-500';
                $label    = 'Status Update';
                $labelBg  = 'bg-blue-100 text-blue-700';
                $iconSvg  = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>';
            }
        @endphp
        <a href="{{ route('notifications.read', $notif->id) }}"
           class="group flex items-start gap-4 p-5 rounded-2xl border transition-all duration-200 hover:shadow-md hover:-translate-y-0.5
                  {{ $isUnread ? 'bg-indigo-50/60 border-indigo-200 shadow-sm' : 'bg-white border-slate-100' }}">

            {{-- Icon --}}
            <div class="flex-shrink-0 {{ $iconBg }} {{ $iconText }} p-3 rounded-xl mt-0.5 shadow-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    {!! $iconSvg !!}
                </svg>
            </div>

            {{-- Body --}}
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2 flex-wrap mb-1">
                    <span class="text-[11px] font-bold px-2 py-0.5 rounded-full {{ $labelBg }}">{{ $label }}</span>
                    @if($isUnread)
                        <span class="flex items-center gap-1 text-[11px] text-red-600 font-semibold">
                            <span class="w-1.5 h-1.5 rounded-full {{ $dot }} inline-block animate-pulse"></span>
                            Baru
                        </span>
                    @endif
                </div>
                <p class="text-sm text-slate-700 {{ $isUnread ? 'font-semibold' : '' }} leading-snug">
                    {{ $notif->data['message'] }}
                </p>
                <p class="text-xs text-slate-400 mt-1.5">
                    {{ $notif->created_at->locale('id')->diffForHumans() }}
                    &middot; {{ $notif->created_at->format('d M Y, H:i') }}
                </p>
            </div>

            {{-- Arrow --}}
            <div class="flex-shrink-0 text-slate-300 group-hover:text-indigo-400 transition-colors mt-1">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </div>
        </a>
    @empty
        <div class="flex flex-col items-center justify-center py-24 bg-white rounded-2xl border border-slate-100 shadow-sm">
            <div class="bg-slate-100 p-6 rounded-full mb-5">
                <svg class="w-12 h-12 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
            </div>
            <h3 class="text-lg font-bold text-slate-700 mb-1">Tidak Ada Notifikasi</h3>
            <p class="text-slate-500 text-sm text-center max-w-xs">Anda belum memiliki notifikasi apa pun. Notifikasi akan muncul saat ada pembaruan pada tiket servis Anda.</p>
        </div>
    @endforelse
</div>

@if($notifications->count() > 0)
<div class="mt-6 text-center text-xs text-slate-400">
    Menampilkan {{ $notifications->count() }} notifikasi (terbaru di atas)
</div>
@endif
@endsection
