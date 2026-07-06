<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FixIt Portal - Servis Elektronik</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex">

<!-- Sidebar -->
@auth
<aside class="w-64 bg-gradient-to-b from-indigo-900 to-blue-800 text-white min-h-screen flex-shrink-0 sticky top-0 h-screen overflow-y-auto hidden md:flex flex-col shadow-xl z-50">
    <div class="p-6 flex items-center gap-3 border-b border-indigo-700/50">
        <!-- Icon SVG -->
        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
        <a href="/" class="text-white text-2xl font-bold tracking-wider">FixIt<span class="font-light text-blue-300">Portal</span></a>
    </div>

    <nav class="flex-grow p-4 space-y-2">
        @auth
            <div class="mb-8 px-2 py-4 bg-indigo-800/50 rounded-xl border border-indigo-700/50 flex flex-col items-center">
                <div class="bg-indigo-600 p-3 rounded-full ring-4 ring-indigo-500/30 mb-3 shadow-inner">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                </div>
                <span class="text-sm font-semibold truncate w-full text-center">{{ Auth::user()->name }}</span>
                <span class="text-xs text-indigo-300 uppercase tracking-wider font-bold mt-1 bg-indigo-900/50 px-2 py-0.5 rounded-full">{{ Auth::user()->role }}</span>
            </div>
            
            <p class="px-2 text-[10px] font-bold text-indigo-300/70 uppercase tracking-widest mb-3">Menu Utama</p>
            
            @if(Auth::user()->role === 'admin')
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-indigo-700 transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-indigo-700 text-white font-medium shadow-md' : 'text-indigo-100 hover:text-white' }}">
                    <svg class="w-5 h-5 opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    Dashboard
                </a>
                <a href="{{ route('customers.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-indigo-700 transition-all duration-200 {{ request()->routeIs('customers.*') ? 'bg-indigo-700 text-white font-medium shadow-md' : 'text-indigo-100 hover:text-white' }}">
                    <svg class="w-5 h-5 opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    Data Pelanggan
                </a>
                <a href="{{ route('spareparts.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-indigo-700 transition-all duration-200 {{ request()->routeIs('spareparts.*') ? 'bg-indigo-700 text-white font-medium shadow-md' : 'text-indigo-100 hover:text-white' }}">
                    <svg class="w-5 h-5 opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                    Data Sparepart
                </a>
                <a href="{{ route('admin.tickets.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-indigo-700 transition-all duration-200 {{ request()->routeIs('admin.tickets.*') ? 'bg-indigo-700 text-white font-medium shadow-md' : 'text-indigo-100 hover:text-white' }}">
                    <svg class="w-5 h-5 opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    Data Servis
                </a>
                <a href="{{ route('admin.profile.edit') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-indigo-700 transition-all duration-200 {{ request()->routeIs('admin.profile.*') ? 'bg-indigo-700 text-white font-medium shadow-md' : 'text-indigo-100 hover:text-white' }}">
                    <svg class="w-5 h-5 opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    Profil Admin
                </a>
            @else
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-indigo-700 transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-indigo-700 text-white font-medium shadow-md' : 'text-indigo-100 hover:text-white' }}">
                    <svg class="w-5 h-5 opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    Dashboard
                </a>
                <a href="{{ route('tickets.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-indigo-700 transition-all duration-200 {{ request()->routeIs('tickets.*') ? 'bg-indigo-700 text-white font-medium shadow-md' : 'text-indigo-100 hover:text-white' }}">
                    <svg class="w-5 h-5 opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    Riwayat Tiket
                </a>
                <a href="{{ route('notifications.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-indigo-700 transition-all duration-200 {{ request()->routeIs('notifications.index') ? 'bg-indigo-700 text-white font-medium shadow-md' : 'text-indigo-100 hover:text-white' }}">
                    <div class="relative">
                        <svg class="w-5 h-5 opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                        @if(Auth::user()->unreadNotifications->count() > 0)
                            <span class="absolute -top-1 -right-1 bg-red-500 text-white text-[9px] font-bold w-4 h-4 rounded-full flex items-center justify-center">{{ Auth::user()->unreadNotifications->count() > 9 ? '9+' : Auth::user()->unreadNotifications->count() }}</span>
                        @endif
                    </div>
                    Notifikasi
                </a>
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-indigo-700 transition-all duration-200 {{ request()->routeIs('profile.*') ? 'bg-indigo-700 text-white font-medium shadow-md' : 'text-indigo-100 hover:text-white' }}">
                    <svg class="w-5 h-5 opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    Profil Saya
                </a>
            @endif

        @else
            <a href="{{ route('login') }}" class="block px-3 py-2 rounded-lg bg-indigo-800 hover:bg-indigo-700 transition-colors text-center font-medium shadow-inner">Login</a>
            <a href="{{ route('register') }}" class="block px-3 py-2 rounded-lg bg-blue-500 hover:bg-blue-400 text-center transition-colors font-bold mt-3 shadow-md">Register</a>
        @endauth
    </nav>
    
    @auth
    <div class="p-4 border-t border-indigo-700/50 bg-indigo-900/30">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="w-full flex items-center justify-center gap-2 bg-rose-500/90 hover:bg-rose-500 py-2.5 rounded-lg text-white font-medium transition-all shadow-md hover:shadow-lg hover:-translate-y-0.5">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                Keluar
            </button>
        </form>
    </div>
    @endauth
</aside>
@endauth

<!-- Main Content Area -->
<div class="flex-1 flex flex-col min-h-screen overflow-x-hidden">
    <!-- Top Header -->
    @auth
    <header class="bg-white shadow-sm border-b border-slate-200 p-4 flex items-center justify-between sticky top-0 z-40">
        <!-- Mobile Logo (hidden on md) -->
        <div class="flex items-center gap-2 md:hidden">
            <svg class="w-6 h-6 text-indigo-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path></svg>
            <span class="font-bold text-indigo-900 text-lg">FixIt<span class="font-light">Portal</span></span>
        </div>
        
        <!-- Desktop empty space to push notification to right -->
        <div class="hidden md:block flex-1"></div>

        <!-- Notifications & Menu toggle -->
        <div class="flex items-center gap-4">
            <!-- Info Role -->
            @if(Auth::user()->role === 'admin')
            <div class="hidden sm:flex items-center gap-2 text-xs font-bold text-rose-700 uppercase tracking-wide bg-rose-50 px-3 py-1.5 rounded-full border border-rose-200">
                Admin
            </div>
            @elseif(Auth::user()->role === 'pelanggan')
            <div class="hidden sm:flex items-center gap-2 text-xs font-bold text-indigo-700 uppercase tracking-wide bg-indigo-50 px-3 py-1.5 rounded-full border border-indigo-100">
                Pelanggan
            </div>
            @endif

            <!-- Notification Dropdown -->
            <div class="relative x-dropdown">
                <button onclick="toggleDropdown()" class="relative p-2 text-slate-500 hover:bg-slate-100 rounded-full transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                    @if(Auth::user()->unreadNotifications->count() > 0)
                        <span class="absolute top-1 right-1 flex h-3 w-3">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-3 w-3 bg-red-500"></span>
                        </span>
                    @endif
                </button>

                <!-- Dropdown Menu -->
                <div id="notifDropdown" class="hidden absolute right-0 mt-2 w-80 bg-white rounded-xl shadow-lg border border-slate-100 overflow-hidden z-50">
                    <div class="p-4 border-b border-slate-100 bg-slate-50 flex justify-between items-center">
                        <h3 class="font-bold text-slate-800">Notifikasi</h3>
                        <span class="text-xs bg-indigo-100 text-indigo-700 px-2 py-0.5 rounded-full font-medium">{{ Auth::user()->unreadNotifications->count() }} Baru</span>
                    </div>
                    <div class="max-h-80 overflow-y-auto">
                        @forelse(Auth::user()->unreadNotifications as $notification)
                            <a href="{{ route('notifications.read', $notification->id) }}" class="block p-4 border-b border-slate-50 hover:bg-slate-50 transition-colors">
                                <p class="text-sm text-slate-700">{{ $notification->data['message'] }}</p>
                                <span class="text-xs text-slate-400 mt-1 block">{{ $notification->created_at->diffForHumans() }}</span>
                            </a>
                        @empty
                            <div class="p-6 text-center text-slate-500 text-sm">
                                Tidak ada notifikasi baru.
                            </div>
                        @endforelse
                    </div>
                    <a href="{{ route('notifications.index') }}" class="block text-center text-xs font-semibold text-indigo-600 hover:text-indigo-800 p-3 border-t border-slate-100 hover:bg-indigo-50 transition-colors">
                        Lihat Semua Notifikasi &rarr;
                    </a>
                </div>
            </div>

            <!-- Mobile menu toggle -->
            <button class="md:hidden text-slate-500 p-2 hover:bg-slate-100 rounded-md">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
            </button>
        </div>
    </header>
    <script>
        function toggleDropdown() {
            document.getElementById('notifDropdown').classList.toggle('hidden');
        }
        window.addEventListener('click', function(e) {
            if (!e.target.closest('.x-dropdown')) {
                const dd = document.getElementById('notifDropdown');
                if(dd && !dd.classList.contains('hidden')) dd.classList.add('hidden');
            }
        });
    </script>
    @endauth

    <!-- Content -->
    <main class="flex-grow w-full mx-auto px-4 sm:px-6 lg:px-10 py-8 md:py-10 bg-slate-50/50">
        @if($errors->any())
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded shadow-sm mb-6 animate-fade-in-down">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-white border-t border-slate-200 py-6 mt-auto">
        <div class="mx-auto px-6 text-slate-500 text-sm flex flex-col md:flex-row justify-between items-center gap-3">
            <span>&copy; {{ date('Y') }} FixIt Portal. Solusi Servis Elektronik.</span>
            <span class="text-xs bg-slate-100 text-slate-600 px-3 py-1 rounded-full font-medium border border-slate-200 shadow-sm">Versi 1.1 UI</span>
        </div>
    </footer>
</div>

<!-- ===== TOAST NOTIFICATION SYSTEM ===== -->
<div id="toast-container" class="fixed top-5 right-5 z-[9999] flex flex-col gap-3 pointer-events-none" style="min-width:320px;"></div>

<!-- ===== CONFIRM MODAL ===== -->
<div id="confirmModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm hidden items-center justify-center z-[9998]">
    <div class="bg-white rounded-2xl shadow-2xl border border-slate-100 max-w-sm w-full mx-4 overflow-hidden animate-fade-in-down">
        <div id="confirmModalHeader" class="p-5 pb-0 flex items-start gap-4">
            <div id="confirmModalIcon" class="flex-shrink-0 w-12 h-12 rounded-full flex items-center justify-center">
            </div>
            <div class="flex-1 pt-1">
                <h3 id="confirmModalTitle" class="text-base font-bold text-slate-800"></h3>
                <p id="confirmModalMsg" class="text-sm text-slate-500 mt-1"></p>
            </div>
        </div>
        <div class="flex gap-3 p-5 pt-4 justify-end">
            <button id="confirmModalCancel" onclick="closeConfirmModal()" class="px-5 py-2 rounded-xl border border-slate-200 text-slate-600 text-sm font-medium hover:bg-slate-50 transition-colors">Batal</button>
            <button id="confirmModalOk" class="px-5 py-2 rounded-xl text-white text-sm font-bold transition-all hover:opacity-90 active:scale-95">Ya, Lanjutkan</button>
        </div>
    </div>
</div>

<style>
    @keyframes fadeInDown {
        0% { opacity: 0; transform: translateY(-10px); }
        100% { opacity: 1; transform: translateY(0); }
    }
    @keyframes toastSlideIn {
        0% { opacity: 0; transform: translateX(60px) scale(0.95); }
        100% { opacity: 1; transform: translateX(0) scale(1); }
    }
    @keyframes toastSlideOut {
        0% { opacity: 1; transform: translateX(0) scale(1); }
        100% { opacity: 0; transform: translateX(60px) scale(0.95); }
    }
    .animate-fade-in-down { animation: fadeInDown 0.4s ease-out forwards; }
    .toast-in  { animation: toastSlideIn 0.35s cubic-bezier(.21,1.02,.73,1) forwards; }
    .toast-out { animation: toastSlideOut 0.3s ease-in forwards; }
</style>

<script>
// ===== TOAST SYSTEM =====
function showToast(message, type = 'success', duration = 4000) {
    const icons = {
        success: `<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>`,
        error:   `<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>`,
        warning: `<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>`,
        info:    `<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>`,
    };
    const colors = {
        success: { bg: 'bg-emerald-500', ring: 'ring-emerald-200', progress: 'bg-emerald-300' },
        error:   { bg: 'bg-rose-500',    ring: 'ring-rose-200',    progress: 'bg-rose-300'    },
        warning: { bg: 'bg-amber-400',   ring: 'ring-amber-200',   progress: 'bg-amber-300'   },
        info:    { bg: 'bg-indigo-500',  ring: 'ring-indigo-200',  progress: 'bg-indigo-300'  },
    };
    const c = colors[type] || colors.info;
    const id = 'toast-' + Date.now();
    const toast = document.createElement('div');
    toast.id = id;
    toast.className = `pointer-events-auto toast-in flex items-start gap-3 bg-white rounded-xl shadow-xl ring-1 ${c.ring} overflow-hidden max-w-sm w-full`;
    toast.innerHTML = `
        <div class="${c.bg} flex-shrink-0 flex items-center justify-center text-white p-4 self-stretch">${icons[type]||icons.info}</div>
        <div class="flex-1 py-3 pr-2">
            <p class="text-sm font-semibold text-slate-800 leading-snug">${message}</p>
        </div>
        <button onclick="dismissToast('${id}')" class="p-3 text-slate-400 hover:text-slate-600 self-start flex-shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
        <div class="absolute bottom-0 left-0 h-1 ${c.progress} rounded-full" style="width:100%;transition:width ${duration}ms linear;"></div>
    `;
    toast.style.position = 'relative';
    document.getElementById('toast-container').appendChild(toast);
    // shrink progress bar
    requestAnimationFrame(() => {
        const bar = toast.querySelector('[style*="width:100%"]');
        if (bar) { requestAnimationFrame(() => { bar.style.width = '0%'; }); }
    });
    const timer = setTimeout(() => dismissToast(id), duration);
    toast._timer = timer;
    return id;
}
function dismissToast(id) {
    const toast = document.getElementById(id);
    if (!toast) return;
    clearTimeout(toast._timer);
    toast.classList.remove('toast-in');
    toast.classList.add('toast-out');
    setTimeout(() => toast.remove(), 320);
}

// ===== CONFIRM MODAL =====
let _confirmCallback = null;
function showConfirm(options) {
    const { title = 'Konfirmasi', message = 'Apakah Anda yakin?', type = 'danger', okText = 'Ya, Lanjutkan', onConfirm } = options;
    const modal = document.getElementById('confirmModal');
    const iconWrap = document.getElementById('confirmModalIcon');
    const okBtn = document.getElementById('confirmModalOk');
    const icons = {
        danger:  { bg: 'bg-rose-100',   text: 'text-rose-600',   btn: 'bg-rose-500 hover:bg-rose-600',   icon: `<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>` },
        warning: { bg: 'bg-amber-100',  text: 'text-amber-600',  btn: 'bg-amber-500 hover:bg-amber-600', icon: `<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>` },
        info:    { bg: 'bg-indigo-100', text: 'text-indigo-600', btn: 'bg-indigo-600 hover:bg-indigo-700', icon: `<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>` },
    };
    const cfg = icons[type] || icons.danger;
    iconWrap.className = `flex-shrink-0 w-12 h-12 rounded-full flex items-center justify-center ${cfg.bg} ${cfg.text}`;
    iconWrap.innerHTML = cfg.icon;
    okBtn.className = `px-5 py-2 rounded-xl text-white text-sm font-bold transition-all hover:opacity-90 active:scale-95 ${cfg.btn}`;
    okBtn.textContent = okText;
    document.getElementById('confirmModalTitle').textContent = title;
    document.getElementById('confirmModalMsg').textContent = message;
    _confirmCallback = onConfirm;
    okBtn.onclick = function() { closeConfirmModal(); if(_confirmCallback) _confirmCallback(); };
    modal.classList.remove('hidden'); modal.classList.add('flex');
}
function closeConfirmModal() {
    const modal = document.getElementById('confirmModal');
    modal.classList.add('hidden'); modal.classList.remove('flex');
}
// Close on backdrop click
document.getElementById('confirmModal').addEventListener('click', function(e) {
    if (e.target === this) closeConfirmModal();
});

// ===== AUTO-SHOW FLASH TOASTS FROM SESSION =====
@if(session('success'))
    document.addEventListener('DOMContentLoaded', () => showToast(@json(session('success')), 'success'));
@endif
@if(session('error'))
    document.addEventListener('DOMContentLoaded', () => showToast(@json(session('error')), 'error'));
@endif
@if(session('warning'))
    document.addEventListener('DOMContentLoaded', () => showToast(@json(session('warning')), 'warning'));
@endif
@if(session('info'))
    document.addEventListener('DOMContentLoaded', () => showToast(@json(session('info')), 'info'));
@endif
</script>
</body>
</html>
