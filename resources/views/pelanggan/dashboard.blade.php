@extends('layouts.app')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-slate-800">Halo, {{ Auth::user()->name }}!</h1>
    <p class="text-slate-500 mt-1">Selamat datang di portal layanan pelanggan FixIt. Apa yang bisa kami bantu hari ini?</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <!-- Card 1: Total Tiket -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6 flex items-center gap-4 transition-all duration-300 hover:-translate-y-1 hover:shadow-md">
        <div class="bg-indigo-100 p-4 rounded-full text-indigo-600">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
        </div>
        <div>
            <p class="text-slate-500 text-sm font-medium">Total Tiket Servis</p>
            <p class="text-2xl font-bold text-slate-800">{{ $totalTickets }}</p>
        </div>
    </div>
    
    <!-- Card 2: Sedang Diproses -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6 flex items-center gap-4 transition-all duration-300 hover:-translate-y-1 hover:shadow-md">
        <div class="bg-amber-100 p-4 rounded-full text-amber-600">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        </div>
        <div>
            <p class="text-slate-500 text-sm font-medium">Sedang Diproses</p>
            <p class="text-2xl font-bold text-slate-800">{{ $inProgress }}</p>
        </div>
    </div>

    <!-- Card 3: Siap Diambil -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6 flex items-center gap-4 transition-all duration-300 hover:-translate-y-1 hover:shadow-md">
        <div class="bg-emerald-100 p-4 rounded-full text-emerald-600">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        </div>
        <div>
            <p class="text-slate-500 text-sm font-medium">Siap Diambil</p>
            <p class="text-2xl font-bold text-slate-800">{{ $readyForPickup }}</p>
        </div>
    </div>
</div>

<h2 class="text-xl font-bold text-slate-800 mb-4">Aksi Cepat</h2>
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <!-- Card Ajukan Servis -->
    <div class="bg-gradient-to-br from-indigo-500 to-blue-600 rounded-2xl shadow-lg p-6 text-white relative overflow-hidden transition-all duration-300 hover:-translate-y-1 hover:shadow-xl">
        <div class="absolute -right-4 -bottom-4 opacity-10">
            <svg class="w-40 h-40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
        </div>
        <div class="relative z-10">
            <div class="bg-white/20 w-12 h-12 rounded-full flex items-center justify-center backdrop-blur-sm mb-4">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
            </div>
            <h2 class="text-xl font-bold mb-2">Ajukan Servis Baru</h2>
            <p class="text-indigo-100 text-sm mb-6">Punya perangkat elektronik yang rusak? Daftarkan keluhan Anda dan tim kami akan segera mengeceknya.</p>
            <a href="{{ route('tickets.create') }}" class="inline-block bg-white text-indigo-600 font-semibold px-5 py-2.5 rounded-full hover:bg-blue-50 transition-colors shadow-sm">
                Buat Tiket Servis &rarr;
            </a>
        </div>
    </div>

    <!-- Card Lacak Riwayat -->
    <div class="bg-white border border-slate-100 rounded-2xl shadow-sm p-6 relative overflow-hidden transition-all duration-300 hover:-translate-y-1 hover:shadow-md">
        <div class="bg-slate-50 w-12 h-12 rounded-full flex items-center justify-center mb-4 text-indigo-500 border border-slate-100">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
        </div>
        <h2 class="text-xl font-bold text-slate-800 mb-2">Pantau Proses Servis</h2>
        <p class="text-slate-500 text-sm mb-6">Lacak status perangkat Anda mulai dari pengecekan hingga siap untuk diambil kembali.</p>
        <a href="{{ route('tickets.index') }}" class="inline-block border-2 border-indigo-100 text-indigo-600 font-semibold px-5 py-2.5 rounded-full hover:bg-indigo-50 transition-colors">
            Lihat Riwayat &rarr;
        </a>
    </div>
</div>
@endsection
