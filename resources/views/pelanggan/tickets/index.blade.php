@extends('layouts.app')

@section('content')
<div class="bg-white rounded shadow p-6">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">Riwayat Servis Saya</h1>
        <a href="{{ route('tickets.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded">Buat Tiket Baru</a>
    </div>
    
    <table class="w-full text-left border-collapse mt-4">
        <thead>
            <tr class="bg-gray-100">
                <th class="border p-2">ID</th>
                <th class="border p-2">Deskripsi Kerusakan</th>
                <th class="border p-2">Status</th>
                <th class="border p-2">Grand Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tickets as $t)
            <tr class="hover:bg-slate-50/50">
                <td class="border p-3 font-semibold text-slate-600">#{{ $t->id }}</td>
                <td class="border p-3">
                    <div class="font-medium text-slate-800 mb-2">{{ $t->description }}</div>
                    
                    <div class="text-xs bg-slate-50 p-3 rounded-lg border border-slate-100 space-y-2 max-w-lg">
                        @if($t->photo_path)
                            <div class="mb-2">
                                <span class="font-semibold text-slate-500 block mb-1">Foto Perangkat:</span>
                                <a href="{{ asset('storage/'.$t->photo_path) }}" target="_blank" class="inline-block">
                                    <img src="{{ asset('storage/'.$t->photo_path) }}" class="h-16 rounded border hover:scale-105 transition-transform duration-200 shadow-sm" alt="Foto Kerusakan">
                                </a>
                            </div>
                        @endif
                        
                        @if($t->status !== 'Pengecekan')
                            <div>
                                <span class="font-semibold text-slate-600 block mb-1">Rincian Biaya Servis:</span>
                                <div class="grid grid-cols-2 gap-x-4 gap-y-1 text-[11px] max-w-md">
                                    <span class="text-slate-500">Biaya Jasa (Service Fee):</span>
                                    <span class="font-medium text-slate-700 text-right">Rp {{ number_format($t->service_fee, 0, ',', '.') }}</span>
                                    
                                    @if($t->spareparts_used)
                                        @foreach($t->spareparts_used as $sp)
                                            <span class="text-slate-500">Sparepart: {{ $sp['name'] }}</span>
                                            <span class="font-medium text-slate-700 text-right">Rp {{ number_format($sp['price'], 0, ',', '.') }}</span>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        @else
                            <p class="text-amber-600 italic font-medium">Perangkat Anda sedang dicek oleh teknisi kami. Rincian biaya akan diperbarui setelah pengecekan selesai.</p>
                        @endif
                    </div>
                </td>
                <td class="border p-3">
                    <!-- Visual Progress Tracker -->
                    @php
                        $statuses = ['Pengecekan', 'Sedang Diperbaiki', 'Siap Diambil', 'Selesai'];
                        $currentIndex = array_search($t->status, $statuses);
                        if ($currentIndex === false) $currentIndex = 0;
                    @endphp
                    <div class="flex flex-col gap-2">
                        <div class="flex items-center gap-1">
                            @foreach($statuses as $index => $s)
                                <div class="h-2 w-8 rounded-full {{ $index <= $currentIndex ? 'bg-indigo-500' : 'bg-slate-200' }}" title="{{ $s }}"></div>
                            @endforeach
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-white text-[10px] font-semibold tracking-wide text-center uppercase shadow-sm mt-1 w-max
                            {{ $t->status == 'Pengecekan' ? 'bg-amber-500' : ($t->status == 'Sedang Diperbaiki' ? 'bg-blue-500' : ($t->status == 'Siap Diambil' ? 'bg-emerald-400' : 'bg-emerald-600')) }}">
                            {{ $t->status }}
                        </span>
                    </div>
                </td>
                <td class="border p-3">
                    <div class="font-bold text-slate-800 text-lg mb-3">Rp {{ number_format($t->grand_total, 0, ',', '.') }}</div>
                    
                    @if($t->status === 'Selesai')
                        <div class="flex flex-col gap-2">
                            <a href="{{ route('tickets.pdf', $t) }}" target="_blank" class="flex items-center justify-center gap-1 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold py-1.5 px-3 rounded border border-slate-200 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                Unduh Nota
                            </a>
                            <a href="{{ route('tickets.warranty', $t) }}" target="_blank" class="flex items-center justify-center gap-1 bg-teal-50 hover:bg-teal-100 text-teal-700 text-xs font-semibold py-1.5 px-3 rounded border border-teal-200 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                                Unduh Garansi
                            </a>
                        </div>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center p-4">Belum ada riwayat servis.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
