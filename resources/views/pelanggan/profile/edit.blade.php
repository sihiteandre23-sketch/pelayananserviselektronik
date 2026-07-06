@extends('layouts.app')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6 max-w-2xl mx-auto mt-6">
    <div class="flex items-center gap-4 mb-8">
        <div class="bg-indigo-100 p-3 rounded-full text-indigo-600">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
        </div>
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Profil Saya</h1>
            <p class="text-slate-500 text-sm">Kelola data diri dan keamanan akun Anda</p>
        </div>
    </div>
    
    <form action="{{ route('profile.update') }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')
        
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" class="border border-slate-200 p-2.5 rounded-lg w-full focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all" required>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" class="border border-slate-200 p-2.5 rounded-lg w-full focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all" required>
            </div>
        </div>

        <div class="pt-6 border-t border-slate-100 mt-6">
            <h3 class="text-lg font-bold text-slate-800 mb-1">Keamanan Akun</h3>
            <p class="text-sm text-slate-500 mb-4">Biarkan kosong jika Anda tidak ingin mengubah password.</p>
            
            <div class="space-y-4 bg-slate-50 p-4 rounded-xl border border-slate-100">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Password Baru</label>
                    <input type="password" name="password" class="border border-slate-200 p-2.5 rounded-lg w-full bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all" minlength="8" placeholder="Minimal 8 karakter">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" class="border border-slate-200 p-2.5 rounded-lg w-full bg-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all" minlength="8" placeholder="Ulangi password baru">
                </div>
            </div>
        </div>

        <div class="pt-4 flex justify-end">
            <button type="button" onclick="confirmSaveProfile()"
                    class="bg-indigo-600 hover:bg-indigo-700 active:scale-95 text-white px-8 py-2.5 rounded-full font-semibold shadow-md transition-all hover:-translate-y-0.5">
                💾 Simpan Perubahan
            </button>
        </div>
    </form>
</div>

<script>
function confirmSaveProfile() {
    showConfirm({
        title: 'Simpan Profil',
        message: 'Simpan perubahan data profil Anda?',
        type: 'info',
        okText: 'Ya, Simpan',
        onConfirm: () => document.querySelector('form').submit()
    });
}
</script>
@endsection
