@extends('layouts.app')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-slate-800">Dashboard Admin</h1>
    <p class="text-slate-500 mt-1">Ikhtisar aktivitas servis elektronik hari ini.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-4 mb-8">
    <!-- Card 1 -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-4 flex flex-col justify-center items-center gap-2 transition-all duration-300 hover:-translate-y-1 hover:shadow-md">
        <div class="bg-blue-100 p-3 rounded-full text-blue-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
        </div>
        <div class="text-center">
            <p class="text-slate-500 text-xs font-medium">Pelanggan</p>
            <p class="text-xl font-bold text-slate-800">{{ $totalCustomers }}</p>
        </div>
    </div>

    <!-- Card 2 -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-4 flex flex-col justify-center items-center gap-2 transition-all duration-300 hover:-translate-y-1 hover:shadow-md">
        <div class="bg-indigo-100 p-3 rounded-full text-indigo-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
        </div>
        <div class="text-center">
            <p class="text-slate-500 text-xs font-medium">Total Tiket</p>
            <p class="text-xl font-bold text-slate-800">{{ $totalTickets }}</p>
        </div>
    </div>
    
    <!-- Card 3 -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-4 flex flex-col justify-center items-center gap-2 transition-all duration-300 hover:-translate-y-1 hover:shadow-md">
        <div class="bg-amber-100 p-3 rounded-full text-amber-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        </div>
        <div class="text-center">
            <p class="text-slate-500 text-xs font-medium">Servis Diproses</p>
            <p class="text-xl font-bold text-slate-800">{{ $inProcess }}</p>
        </div>
    </div>

    <!-- Card 4 -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-4 flex flex-col justify-center items-center gap-2 transition-all duration-300 hover:-translate-y-1 hover:shadow-md">
        <div class="bg-emerald-100 p-3 rounded-full text-emerald-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        </div>
        <div class="text-center">
            <p class="text-slate-500 text-xs font-medium">Servis Selesai</p>
            <p class="text-xl font-bold text-slate-800">{{ $completed }}</p>
        </div>
    </div>

    <!-- Card 5 -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-4 flex flex-col justify-center items-center gap-2 transition-all duration-300 hover:-translate-y-1 hover:shadow-md">
        <div class="bg-green-100 p-3 rounded-full text-green-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        </div>
        <div class="text-center">
            <p class="text-slate-500 text-xs font-medium">Total Pendapatan</p>
            <p class="text-xl font-bold text-slate-800">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
        <h2 class="text-lg font-bold text-slate-800 mb-4">Akses Cepat</h2>
        <div class="flex flex-col gap-3">
            <a href="{{ route('admin.tickets.index') }}" class="flex items-center justify-between p-4 rounded-lg bg-slate-50 hover:bg-indigo-50 border border-slate-100 transition-colors group">
                <div class="flex items-center gap-3">
                    <div class="bg-white p-2 rounded shadow-sm text-indigo-500"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg></div>
                    <span class="font-medium text-slate-700 group-hover:text-indigo-700">Kelola Tiket Servis Masuk</span>
                </div>
                <svg class="w-5 h-5 text-slate-400 group-hover:text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
            <a href="{{ route('spareparts.index') }}" class="flex items-center justify-between p-4 rounded-lg bg-slate-50 hover:bg-indigo-50 border border-slate-100 transition-colors group">
                <div class="flex items-center gap-3">
                    <div class="bg-white p-2 rounded shadow-sm text-indigo-500"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg></div>
                    <span class="font-medium text-slate-700 group-hover:text-indigo-700">Manajemen Stok Sparepart</span>
                </div>
                <svg class="w-5 h-5 text-slate-400 group-hover:text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
        </div>
    </div>
</div>
@endsection
