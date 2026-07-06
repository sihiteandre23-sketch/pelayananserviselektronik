@extends('layouts.app')

@section('content')
<div class="bg-white rounded shadow p-6 max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold mb-6">Profil Admin</h1>
    
    <form action="{{ route('admin.profile.update') }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')
        
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Nama</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="border p-2 rounded w-full" required>
        </div>
        
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" class="border p-2 rounded w-full" required>
        </div>

        <div class="pt-4 border-t mt-4">
            <h3 class="text-lg font-medium text-slate-800 mb-3">Ubah Password (Opsional)</h3>
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Password Baru</label>
                    <input type="password" name="password" class="border p-2 rounded w-full" minlength="8">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" class="border p-2 rounded w-full" minlength="8">
                </div>
            </div>
        </div>

        <div class="pt-4 flex justify-end">
            <button type="button" onclick="confirmSaveProfile()"
                    class="bg-indigo-600 hover:bg-indigo-700 active:scale-95 text-white px-6 py-2 rounded font-medium transition-all">
                💾 Simpan Perubahan
            </button>
        </div>
    </form>
</div>

<script>
function confirmSaveProfile() {
    showConfirm({
        title: 'Simpan Profil',
        message: 'Simpan perubahan data profil admin?',
        type: 'info',
        okText: 'Ya, Simpan',
        onConfirm: () => document.querySelector('form').submit()
    });
}
</script>
@endsection
