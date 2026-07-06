<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota Servis #{{ $ticket->id }}</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #333; margin: 0; padding: 20px; font-size: 14px; }
        .container { max-width: 800px; margin: 0 auto; border: 1px solid #ddd; padding: 40px; }
        .header { border-bottom: 2px solid #333; padding-bottom: 20px; margin-bottom: 30px; }
        .header h1 { margin: 0; font-size: 28px; color: #1e40af; }
        .details-table { width: 100%; margin-bottom: 30px; }
        .details-table td { width: 50%; vertical-align: top; border: none; padding: 0; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #f9fafb; font-weight: bold; }
        .total-row td { font-weight: bold; font-size: 16px; background-color: #f3f4f6; }
        .footer { text-align: center; margin-top: 50px; font-size: 12px; color: #666; }
            body { padding: 0; background: white; }
            .container { border: none; padding: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="no-print" style="margin-bottom: 20px; text-align: center;">
        <button onclick="window.print()" style="padding: 10px 20px; background: #1e40af; color: white; border: none; border-radius: 4px; cursor: pointer;">Cetak Nota (PDF)</button>
    </div>
    
    <div class="container">
        <!-- Header using table for layout instead of flex -->
        <table style="border: none; margin-bottom: 30px; border-bottom: 2px solid #333; padding-bottom: 20px;">
            <tr>
                <td style="border: none; padding: 0;">
                    <h1 style="margin: 0; font-size: 28px; color: #1e40af;">FixIt Portal</h1>
                    <p style="margin: 5px 0 0 0; color: #666;">Jl. Teknologi No. 123, Kota Digital<br>Telp: 0812-3456-7890</p>
                </td>
                <td style="border: none; padding: 0; text-align: right; vertical-align: top;">
                    <h2 style="margin: 0; color: #475569;">NOTA SERVIS</h2>
                    <p style="margin: 5px 0 0 0; font-weight: bold; font-size: 16px;">#{{ str_pad($ticket->id, 5, '0', STR_PAD_LEFT) }}</p>
                </td>
            </tr>
        </table>

        <!-- Details using table for layout -->
        <table class="details-table" style="border: none;">
            <tr>
                <td style="border: none; padding: 0;">
                    <h3 style="margin: 0 0 10px 0; font-size: 14px; color: #64748b;">DATA PELANGGAN</h3>
                    <p style="margin: 0 0 5px 0;"><strong>Nama:</strong> {{ $ticket->user->name }}</p>
                    <p style="margin: 0 0 5px 0;"><strong>Email:</strong> {{ $ticket->user->email }}</p>
                    <p style="margin: 0 0 5px 0;"><strong>Tanggal Servis:</strong> {{ $ticket->created_at->format('d M Y') }}</p>
                </td>
                <td style="border: none; padding: 0; text-align: right;">
                    <h3 style="margin: 0 0 10px 0; font-size: 14px; color: #64748b;">DATA PERANGKAT</h3>
                    <p style="margin: 0 0 5px 0;"><strong>Jenis:</strong> {{ $ticket->device_type }}</p>
                    <p style="margin: 0 0 5px 0;"><strong>Merk:</strong> {{ $ticket->brand }}</p>
                    <p style="margin: 0 0 5px 0;"><strong>Status:</strong> <span style="background-color: #e0e7ff; color: #4f46e5; padding: 2px 8px; border-radius: 4px; font-weight: bold;">{{ $ticket->status }}</span></p>
                </td>
            </tr>
        </table>

        <table>
            <thead>
                <tr>
                    <th>Deskripsi Layanan & Sparepart</th>
                    <th style="text-align: right;">Harga</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Biaya Jasa Pengecekan / Perbaikan</td>
                    <td style="text-align: right;">Rp {{ number_format($ticket->service_fee, 0, ',', '.') }}</td>
                </tr>
                @if($ticket->spareparts_used)
                    @foreach($ticket->spareparts_used as $sp)
                        <tr>
                            <td>Sparepart: {{ $sp['name'] }}</td>
                            <td style="text-align: right;">Rp {{ number_format($sp['price'], 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                @endif
                <tr class="total-row">
                    <td style="text-align: right;">GRAND TOTAL</td>
                    <td style="text-align: right; color: #1e40af;">Rp {{ number_format($ticket->grand_total, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        <div class="footer">
            <p>Terima kasih telah menggunakan jasa FixIt Portal.<br>
            Harap simpan nota ini sebagai bukti pembayaran yang sah.</p>
        </div>
    </div>
</body>
</html>
