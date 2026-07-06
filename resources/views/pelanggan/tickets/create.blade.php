@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto bg-white rounded shadow p-6 mt-10">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Mendaftar Kerusakan Baru</h2>
    <form id="ticketForm" action="{{ route('tickets.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Deskripsi Kerusakan</label>
            <textarea name="description" id="ticket_description" class="border rounded w-full py-2 px-3 text-gray-700 h-24" required></textarea>
        </div>
        <div class="mb-6">
            <label class="block text-gray-700 text-sm font-bold mb-2">Unggah Foto (Opsional)</label>
            <input type="file" name="photo" class="border rounded w-full py-2 px-3 text-gray-700" accept="image/*">
            <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG. Maks: 2MB.</p>
        </div>
        <div class="flex justify-end">
            <button type="button" onclick="confirmSubmitTicket()"
                    class="bg-blue-500 hover:bg-blue-600 active:scale-95 text-white font-bold py-2 px-6 rounded transition-all">
                📩 Kirim Tiket
            </button>
        </div>
    </form>
</div>

<script>
function confirmSubmitTicket() {
    const desc = document.getElementById('ticket_description').value.trim();
    if (!desc) {
        showToast('Mohon isi deskripsi kerusakan terlebih dahulu.', 'warning');
        return;
    }
    showConfirm({
        title: 'Kirim Tiket Servis',
        message: 'Yakin ingin mengirim tiket servis ini? Tim teknisi kami akan segera memproses perangkat Anda.',
        type: 'info',
        okText: 'Ya, Kirim Sekarang',
        onConfirm: () => document.getElementById('ticketForm').submit()
    });
}
</script>
@endsection
