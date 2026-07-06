@extends('layouts.app')

@section('content')
<div class="bg-white rounded shadow p-6">
    <h1 class="text-2xl font-bold mb-4">Kelola Sparepart</h1>
    
    <form action="{{ route('spareparts.store') }}" method="POST" enctype="multipart/form-data" class="mb-6 flex gap-4 items-end">
        @csrf
        <div class="flex-1">
            <input type="text" name="name" placeholder="Nama Sparepart" class="border p-2 rounded w-full" required>
        </div>
        <div class="flex-1">
            <input type="number" name="price" placeholder="Harga (Rp)" class="border p-2 rounded w-full" required>
        </div>
        <div class="w-24">
            <input type="number" name="stock" placeholder="Stok" class="border p-2 rounded w-full" required>
        </div>
        <div class="flex-1">
            <input type="file" name="photo" class="border p-2 rounded w-full text-sm" accept="image/*">
        </div>
        <div>
            <button type="submit" 
                    class="bg-green-500 hover:bg-green-600 active:scale-95 text-white px-4 py-2 rounded font-medium transition-all">
                ➕ Tambah
            </button>
        </div>
    </form>

    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-gray-100">
                <th class="border p-2">Foto</th>
                <th class="border p-2">Nama</th>
                <th class="border p-2">Harga</th>
                <th class="border p-2">Stok</th>
                <th class="border p-2">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($spareparts as $sp)
            <tr>
                <td class="border p-2 text-center">
                    @if($sp->photo_path)
                        <img src="{{ asset('storage/'.$sp->photo_path) }}" alt="{{ $sp->name }}" class="w-16 h-16 object-cover rounded mx-auto">
                    @else
                        <span class="text-xs text-gray-400">Tidak ada</span>
                    @endif
                </td>
                <td class="border p-2">{{ $sp->name }}</td>
                <td class="border p-2">Rp {{ number_format($sp->price, 0, ',', '.') }}</td>
                <td class="border p-2">{{ $sp->stock }}</td>
                <td class="border p-2 flex gap-3 h-full items-center">
                    <button type="button" 
                            onclick="openEditModal('{{ $sp->id }}', '{{ addslashes($sp->name) }}', '{{ $sp->price }}', '{{ $sp->stock }}')" 
                            class="text-indigo-600 hover:text-indigo-800 font-medium hover:underline transition-colors">
                        ✏️ Edit
                    </button>
                    <form action="{{ route('spareparts.destroy', $sp) }}" method="POST" class="inline" id="del-sp-{{ $sp->id }}">
                        @csrf @method('DELETE')
                        <button type="button"
                                onclick="confirmDeleteSparepart('{{ $sp->id }}', '{{ addslashes($sp->name) }}')"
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
            <h3 class="text-lg font-bold text-slate-800">Edit Sparepart</h3>
            <button onclick="closeEditModal()" class="text-slate-400 hover:text-slate-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        </div>
        <form id="editForm" action="" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Nama Sparepart</label>
                <input type="text" name="name" id="edit_name" class="border p-2 rounded w-full" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Harga (Rp)</label>
                <input type="number" name="price" id="edit_price" class="border p-2 rounded w-full" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Stok</label>
                <input type="number" name="stock" id="edit_stock" class="border p-2 rounded w-full" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Ganti Foto (Opsional)</label>
                <input type="file" name="photo" class="border p-2 rounded w-full text-sm" accept="image/*">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeEditModal()" class="px-4 py-2 border rounded text-slate-600 hover:bg-slate-50">Batal</button>
                <button type="button" onclick="confirmSaveSparepart()" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded font-medium transition-colors">
                    💾 Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditModal(id, name, price, stock) {
        const modal = document.getElementById('editModal');
        const form = document.getElementById('editForm');
        
        form.action = `/admin/spareparts/${id}`;
        document.getElementById('edit_name').value = name;
        document.getElementById('edit_price').value = price;
        document.getElementById('edit_stock').value = stock;
        
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeEditModal() {
        const modal = document.getElementById('editModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function confirmSaveSparepart() {
        const name = document.getElementById('edit_name').value;
        showConfirm({
            title: 'Simpan Perubahan',
            message: `Simpan perubahan data sparepart "${name}"?`,
            type: 'info',
            okText: 'Ya, Simpan',
            onConfirm: () => document.getElementById('editForm').submit()
        });
    }

    function confirmDeleteSparepart(id, name) {
        showConfirm({
            title: 'Hapus Sparepart',
            message: `Yakin ingin menghapus sparepart "${name}"? Tindakan ini tidak bisa dibatalkan.`,
            type: 'danger',
            okText: 'Ya, Hapus',
            onConfirm: () => document.getElementById('del-sp-' + id).submit()
        });
    }
</script>
@endsection
