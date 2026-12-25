<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak QR Meja — QRHYTM ORDER</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/rindang.jpg') }}">
    <style>
        * { box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f9fbed; color: #191d15; margin: 0; padding: 16px; }
        .no-print { margin-bottom: 20px; display: flex; flex-wrap: wrap; gap: 10px; align-items: center; }
        .btn { padding: 10px 20px; border-radius: 999px; border: 0; background: #064e3b; color: #fff; font-weight: 700; font-size: 14px; cursor: pointer; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 16px; max-width: 1100px; margin: 0 auto; }
        .card {
            background: #fff;
            border: 2px solid #064e3b;
            border-radius: 20px;
            padding: 20px;
            text-align: center;
            break-inside: avoid;
        }
        .brand { font-size: 11px; letter-spacing: 0.1em; font-weight: 700; color: #006d3b; text-transform: uppercase; }
        .warkop { font-size: 15px; font-weight: 700; color: #064e3b; margin: 2px 0 10px; }
        .meja {
            display: inline-block;
            padding: 6px 18px;
            border-radius: 999px;
            background: #064e3b;
            color: #f3bf46;
            font-size: 16px;
            font-weight: 800;
            margin-bottom: 12px;
        }
        .qr { width: 175px; height: 175px; max-width: 100%; margin: 0 auto 12px; }
        .qr svg { width: 100%; height: 100%; display: block; }
        .hint { font-size: 12px; color: #404944; margin: 0; line-height: 1.4; }
        .grid.single { grid-template-columns: 1fr; max-width: 300px; }
        @media (max-width: 640px) {
            .grid { grid-template-columns: 1fr; max-width: 340px; }
        }
        @media print {
            body { background: #fff; padding: 10px; }
            .no-print { display: none; }
            .grid { grid-template-columns: repeat(3, 1fr); max-width: none; }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button class="btn" onclick="window.print()">Cetak / Simpan PDF</button>
        <span style="font-size:13px;color:#404944;">Gunting per kartu lalu tempel di masing-masing meja.</span>
    </div>

    <div class="grid {{ $tables->count() === 1 ? 'single' : '' }}">
        @foreach ($tables as $table)
            <div class="card">
                <img src="{{ asset('images/rindang.jpg') }}" alt="Logo Warkop Rindang Teduh" style="width:52px;height:52px;border-radius:999px;object-fit:cover;margin:0 auto 8px;display:block;border:2px solid #f3bf46;">
                <div class="brand">QRHYTM ORDER</div>
                <div class="warkop">Warkop Rindang Teduh</div>
                <div class="meja">MEJA {{ $table->table_number }}</div>
                <div class="qr">{!! $table->qrSvg() !!}</div>
                <p class="hint">Scan QR ini untuk pesan &amp; bayar langsung dari mejamu tanpa antre.</p>
            </div>
        @endforeach
    </div>
</body>
</html>
