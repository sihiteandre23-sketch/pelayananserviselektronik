<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Garansi Servis #{{ $ticket->id }}</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #333; margin: 0; padding: 20px; font-size: 14px; }
        .container { max-width: 800px; margin: 0 auto; border: 2px solid #14b8a6; padding: 40px; position: relative; background-image: radial-gradient(#e5e7eb 1px, transparent 1px); background-size: 20px 20px; }
        .header { text-align: center; border-bottom: 2px dashed #14b8a6; padding-bottom: 20px; margin-bottom: 30px; }
        .header h1 { margin: 0; font-size: 32px; color: #0f766e; text-transform: uppercase; letter-spacing: 2px; }
        .header h2 { margin: 10px 0 0 0; color: #14b8a6; }
        .details { background: white; padding: 20px; border: 1px solid #ddd; border-radius: 8px; margin-bottom: 30px; }
        .details h3 { margin-top: 0; color: #0f766e; }
        .details-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .terms { background: #f0fdfa; padding: 20px; border: 1px solid #ccfbf1; border-radius: 8px; font-size: 13px; line-height: 1.6; }
        .terms h3 { margin-top: 0; color: #0f766e; }
        .footer { display: flex; justify-content: space-between; margin-top: 50px; }
        .signature-box { width: 200px; text-align: center; }
        .signature-line { border-bottom: 1px solid #333; height: 60px; margin-bottom: 10px; }
        .badge { position: absolute; top: 40px; right: 40px; border: 3px solid #14b8a6; color: #14b8a6; padding: 10px 20px; font-weight: bold; font-size: 20px; transform: rotate(15deg); border-radius: 4px; }
        
        @media print {
            body { padding: 0; background: white; }
            .container { border: 2px solid #14b8a6; padding: 40px; }
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="no-print" style="margin-bottom: 20px; text-align: center;">
        <button onclick="window.print()" style="padding: 10px 20px; background: #0f766e; color: white; border: none; border-radius: 4px; cursor: pointer;">Cetak Garansi (PDF)</button>
    </div>
    
    <div class="container">
        <div class="badge">RESMI</div>
        <div class="header">
            <h1>KARTU GARANSI SERVIS</h1>
            <h2>FixIt Portal</h2>
            <p>Jl. Servis Elektronik No. 123, Jakarta | Telp: 0812-3456-7890</p>
        </div>

        <div class="details">
            <h3 style="margin-top: 0; color: #0f766e;">Detail Servis & Garansi</h3>
            <table style="width: 100%; border: none; padding: 0;">
                <tr>
                    <td style="width: 50%; vertical-align: top; border: none; padding: 0;">
                        <p><strong>Nama Pelanggan:</strong> {{ $ticket->user->name }}</p>
                        <p><strong>Perangkat:</strong> {{ $ticket->device_type }} ({{ $ticket->brand }})</p>
                        <p><strong>Keluhan:</strong> {{ $ticket->description }}</p>
                    </td>
                    <td style="width: 50%; vertical-align: top; border: none; padding: 0;">
                        <p><strong>Tanggal Selesai:</strong> {{ $ticket->updated_at->format('d M Y') }}</p>
                        <p><strong>Masa Garansi:</strong> 30 Hari</p>
                        <p><strong>Berlaku Sampai:</strong> <span style="color: #0f766e; font-weight: bold;">{{ $ticket->updated_at->addDays(30)->format('d M Y') }}</span></p>
                    </td>
                </tr>
            </table>
        </div>

        <div class="terms">
            <h3>Syarat dan Ketentuan Garansi:</h3>
            <ol>
                <li>Garansi hanya berlaku untuk jenis kerusakan yang sama dengan perbaikan sebelumnya.</li>
                <li>Garansi meliputi perbaikan jasa dan penggantian komponen yang rusak akibat perbaikan sebelumnya.</li>
                <li>Garansi <strong>TIDAK BERLAKU</strong> apabila:
                    <ul>
                        <li>Kerusakan disebabkan oleh kelalaian pengguna (jatuh, kena air, tegangan listrik tidak stabil).</li>
                        <li>Segel garansi (jika ada) telah rusak atau sobek.</li>
                        <li>Unit telah dibongkar oleh pihak lain atau diservis di tempat lain.</li>
                        <li>Masa berlaku garansi (30 hari) telah habis.</li>
                    </ul>
                </li>
                <li>Kartu garansi ini wajib dibawa saat melakukan klaim garansi.</li>
            </ol>
        </div>

        <div class="footer" style="margin-top: 50px;">
            <div style="width: 100%; clear: both;">
                <div style="float: left; width: 45%; text-align: center;">
                    <p>Pelanggan</p>
                    <div style="margin: 60px auto 10px; width: 150px; border-bottom: 1px solid #333;"></div>
                    <p>({{ $ticket->user->name }})</p>
                </div>
                <div style="float: right; width: 45%; text-align: center;">
                    <p>Teknisi FixIt Portal</p>
                    <div style="margin: 60px auto 10px; width: 150px; border-bottom: 1px solid #333;"></div>
                    <p>(Stempel & Tanda Tangan)</p>
                </div>
            </div>
            <div style="clear: both;"></div>
        </div>
    </div>
</body>
</html>
