@extends('layouts.app')

@section('content')
<div class="bg-white rounded shadow p-6">
    <h1 class="text-2xl font-bold mb-4">Data Pelanggan</h1>
    
    <form action="{{ route('customers.store') }}" method="POST" class="mb-6 flex gap-4">
        @csrf
        <input type="text" name="name" placeholder="Nama Pelanggan" class="border p-2 rounded w-1/3" required>
        <input type="email" name="email" placeholder="Email" class="border p-2 rounded w-1/3" required>
        <input type="password" name="password" placeholder="Password" class="border p-2 rounded w-1/4" required minlength="8">
        <button type="submit" 
                class="bg-green-500 hover:bg-green-600 active:scale-95 text-white px-4 py-2 rounded font-medium transition-all">
            ➕ Tambah
        </button>
    </form>

    <table class="w-full text-left border-collapse mt-4 text-sm">
        <thead>
            <tr class="bg-gray-100">
                <th class="border p-2">Nama</th>
                <th class="border p-2">Email</th>
                <th class="border p-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($customers as $c)
            <tr>
                <td class="border p-2">{{ $c->name }}</td>
                <td class="border p-2">{{ $c->email }}</td>
                <td class="border p-2 flex gap-3">
                    <button type="button" 
                            onclick="openEditModal('{{ $c->id }}', '{{ addslashes($c->name) }}', '{{ $c->email }}')" 
                            class="text-indigo-600 hover:text-indigo-800 font-medium hover:underline transition-colors">
                        ✏️ Edit
                    </button>
                    <form action="{{ route('customers.destroy', $c) }}" method="POST" class="inline" id="del-cust-{{ $c->id }}">
                        @csrf @method('DELETE')
                        <button type="button"
                                onclick="confirmDeleteCustomer('{{ $c->id }}', '{{ addslashes($c->name) }}')"
                                class="text-red-500 hover:text-red-700 font-medium hover:underline transition-colors">
                            🗑️ Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Edit Modal -->
<div id="editModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm hidden items-center justify-center z-50">
    <div class="bg-white rounded-xl shadow-xl border border-slate-100 max-w-md w-full p-6 mx-4">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-slate-800">Edit Pelanggan</h3>
            <button onclick="closeEditModal()" class="text-slate-400 hover:text-slate-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        <form id="editForm" action="" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Nama</label>
                <input type="text" name="name" id="edit_name" class="border p-2 rounded w-full" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                <input type="email" name="email" id="edit_email" class="border p-2 rounded w-full" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Password Baru (Opsional)</label>
                <input type="password" name="password" class="border p-2 rounded w-full" minlength="8" placeholder="Kosongkan jika tidak ingin mengubah password">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeEditModal()" class="px-4 py-2 border rounded text-slate-600 hover:bg-slate-50">Batal</button>
                <button type="button" onclick="confirmSaveCustomer()" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded font-medium transition-colors">
                    💾 Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditModal(id, name, email) {
        const modal = document.getElementById('editModal');
        const form = document.getElementById('editForm');
        
        form.action = `/admin/customers/${id}`;
        document.getElementById('edit_name').value = name;
        document.getElementById('edit_email').value = email;
        
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeEditModal() {
        const modal = document.getElementById('editModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function confirmSaveCustomer() {
        const name = document.getElementById('edit_name').value;
        showConfirm({
            title: 'Simpan Perubahan',
            message: `Simpan perubahan data pelanggan "${name}"?`,
            type: 'info',
            okText: 'Ya, Simpan',
            onConfirm: () => document.getElementById('editForm').submit()
        });
    }

    function confirmDeleteCustomer(id, name) {
        showConfirm({
            title: 'Hapus Pelanggan',
            message: `Yakin ingin menghapus pelanggan "${name}"? Semua data terkait akan ikut terhapus.`,
            type: 'danger',
            okText: 'Ya, Hapus',
            onConfirm: () => document.getElementById('del-cust-' + id).submit()
        });
    }
</script>
@endsection
