@extends('layouts.app')

@section('content')
<div class="bg-white rounded shadow p-6">
    <h1 class="text-2xl font-bold mb-4">Kelola Tiket Servis</h1>
    
    <table class="w-full text-left border-collapse mt-4 text-sm">
        <thead>
            <tr class="bg-gray-100">
                <th class="border p-2">ID</th>
                <th class="border p-2">Pelanggan</th>
                <th class="border p-2">Deskripsi Kerusakan</th>
                <th class="border p-2">Status</th>
                <th class="border p-2">Grand Total</th>
                <th class="border p-2">Aksi Update</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tickets as $t)
            <tr>
                <td class="border p-2">#{{ $t->id }}</td>
                <td class="border p-2">{{ $t->user->name }}</td>
                <td class="border p-2">
                    {{ $t->description }} <br>
                    @if($t->photo_path)
                        <a href="{{ asset('storage/'.$t->photo_path) }}" target="_blank" class="text-blue-500 underline text-xs">Lihat Foto</a>
                    @endif
                </td>
                <td class="border p-2">
                    <span class="px-2 py-1 rounded text-white text-xs 
                        {{ $t->status == 'Pengecekan' ? 'bg-yellow-500' : ($t->status == 'Sedang Diperbaiki' ? 'bg-blue-500' : ($t->status == 'Siap Diambil' ? 'bg-green-500' : 'bg-emerald-600')) }}">
                        {{ $t->status }}
                    </span>
                </td>
                <td class="border p-2 font-bold">Rp {{ number_format($t->grand_total, 0, ',', '.') }}</td>
                <td class="border p-2">
                    <form action="{{ route('admin.tickets.update', $t) }}" method="POST" class="flex flex-col gap-2">
                        @csrf @method('PUT')
                        <select name="status" class="border p-1 text-xs">
                            <option value="Pengecekan" {{ $t->status == 'Pengecekan' ? 'selected' : '' }}>Pengecekan</option>
                            <option value="Sedang Diperbaiki" {{ $t->status == 'Sedang Diperbaiki' ? 'selected' : '' }}>Sedang Diperbaiki</option>
                            <option value="Siap Diambil" {{ $t->status == 'Siap Diambil' ? 'selected' : '' }}>Siap Diambil</option>
                            <option value="Selesai" {{ $t->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                        <input type="number" name="service_fee" placeholder="Biaya Jasa" value="{{ $t->service_fee }}" class="border p-1 text-xs">
                        <div class="text-xs h-20 overflow-y-auto border p-1">
                            <p class="font-bold mb-1">Spareparts:</p>
                            @foreach($spareparts as $sp)
                                @php
                                    $usedIds = $t->spareparts_used ? array_column($t->spareparts_used, 'id') : [];
                                    $isSelected = in_array($sp->id, $usedIds);
                                    $isOutOfStock = $sp->stock <= 0;
                                @endphp
                                <label class="block {{ $isOutOfStock && !$isSelected ? 'text-gray-400 cursor-not-allowed' : '' }}">
                                    <input type="checkbox" name="spareparts[]" value="{{ $sp->id }}" 
                                        {{ $isSelected ? 'checked' : '' }}
                                        {{ $isOutOfStock && !$isSelected ? 'disabled' : '' }}> 
                                    {{ $sp->name }} (Rp {{ number_format($sp->price, 0, ',', '.') }})
                                    @if($isOutOfStock && !$isSelected)
                                        <span class="text-red-500 font-semibold">(Habis)</span>
                                    @endif
                                </label>
                            @endforeach
                        </div>
                        {{-- Tombol Update dengan konfirmasi modal --}}
                        <button type="button" onclick="confirmUpdateTicket(this)"
                                class="bg-blue-500 hover:bg-blue-600 active:scale-95 text-white p-1 text-xs rounded mb-1 transition-all">
                            ✏️ Update Status
                        </button>
                        <div class="flex gap-1">
                            {{-- Tombol Cetak Nota --}}
                            <a href="{{ route('tickets.pdf', $t) }}" target="_blank"
                               onclick="showToast('Membuka nota servis #{{ $t->id }} untuk cetak...', 'info', 3000)"
                               class="flex-1 text-center bg-gray-500 hover:bg-gray-600 text-white p-1 text-xs rounded transition-colors">
                               🖨️ Cetak Nota
                            </a>
                            {{-- Tombol Cetak Garansi --}}
                            <a href="{{ route('tickets.warranty', $t) }}" target="_blank"
                               onclick="showToast('Membuka kartu garansi #{{ $t->id }} untuk cetak...', 'info', 3000)"
                               class="flex-1 text-center bg-teal-500 hover:bg-teal-600 text-white p-1 text-xs rounded transition-colors">
                               🛡️ Garansi
                            </a>
                        </div>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script>
function confirmUpdateTicket(btn) {
    const form = btn.closest('form');
    const statusEl = form.querySelector('select[name="status"]');
    const statusText = statusEl ? statusEl.options[statusEl.selectedIndex].text : 'baru';
    showConfirm({
        title: 'Update Status Tiket',
        message: `Ubah status tiket menjadi "${statusText}"? Pelanggan akan mendapat notifikasi.`,
        type: 'info',
        okText: 'Ya, Update Sekarang',
        onConfirm: () => form.submit()
    });
}
</script>
@endsection
