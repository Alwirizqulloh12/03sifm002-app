<!DOCTYPE html>
<html lang="id">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Laporan Data Layanan</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
        .header { text-align: center; border-bottom: 2px solid #0f1c2e; padding-bottom: 8px; margin-bottom: 14px; }
        .header h2 { margin: 0; font-size: 18px; color: #0f1c2e; }
        .header p { margin: 2px 0; font-size: 10px; color: #555; }
        h3 { text-align: center; margin: 10px 0; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #0f1c2e; color: #fff; padding: 6px; border: 1px solid #0f1c2e; text-align: left; }
        td { padding: 5px 6px; border: 1px solid #bbb; vertical-align: top; }
        tr:nth-child(even) td { background: #eef3f7; }
        .right { text-align: right; }
        .center { text-align: center; }
        .footer { margin-top: 18px; font-size: 10px; color: #555; }
    </style>
</head>
<body>
    <div class="header">
        <h2>{{ $profile->name }}</h2>
        <p>{{ $profile->address }} | Telp: {{ $profile->phone }} | {{ $profile->email }}</p>
    </div>

    <h3>LAPORAN DATA LAYANAN PPF JAM TANGAN</h3>

    <table>
        <thead>
            <tr>
                <th class="center" width="5%">No</th>
                <th>Nama Layanan</th>
                <th>Kategori</th>
                <th>Cocok Untuk</th>
                <th class="right">Harga</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($services as $service)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $service->title }}</td>
                    <td>{{ $service->category }}</td>
                    <td>{{ $service->suitable_for }}</td>
                    <td class="right">Rp{{ number_format($service->price, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="center">Belum ada data.</td></tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4" class="right"><strong>Total Layanan</strong></td>
                <td class="right"><strong>{{ $services->count() }} layanan</strong></td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">Dicetak pada: {{ $printedAt }} oleh {{ $admin }}</div>
</body>
</html>
