<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota Harga – {{ $servis->nomor_tiket }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root { --accent:#2ecc71; --accent2:#27ae60; }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'DM Sans',sans-serif; background:#f5f5f5; color:#1a1a1a; }

        .toolbar {
            background:#1a1a1a; color:white; padding:0.85rem 1.5rem;
            display:flex; align-items:center; justify-content:space-between; gap:1rem;
        }
        .toolbar-title { font-family:'Syne',sans-serif; font-size:1rem; font-weight:700; }
        .toolbar-actions { display:flex; gap:0.6rem; }
        .btn {
            display:inline-flex; align-items:center; gap:0.35rem;
            padding:0.45rem 1rem; border-radius:7px; font-size:0.85rem;
            font-weight:500; cursor:pointer; border:none; text-decoration:none;
            font-family:'DM Sans',sans-serif; transition:opacity 0.15s;
        }
        .btn:hover { opacity:0.85; }
        .btn-print { background:var(--accent); color:white; }
        .btn-wa    { background:#25D366; color:white; }
        .btn-back  { background:#333; color:white; }

        .nota-wrap { max-width:720px; margin:1.5rem auto; padding:0 1rem; }
        .nota {
            background:white; border:1px solid #ddd; border-radius:8px;
            padding:2rem 2.5rem; position:relative; overflow:hidden;
        }
        .nota::before {
            content:''; position:absolute; top:0; left:0; right:0; height:5px;
            background:linear-gradient(90deg,var(--accent),#a8e6cf);
        }

        .nota-header { display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:1.5rem; padding-bottom:1rem; border-bottom:2px dashed #e0e0e0; }
        .nota-brand { font-family:'Syne',sans-serif; font-size:1.6rem; font-weight:800; }
        .nota-brand span { color:var(--accent); }
        .nota-brand p { font-size:0.78rem; font-weight:400; color:#777; margin-top:2px; font-family:'DM Sans',sans-serif; }
        .nota-tiket { text-align:right; }
        .nota-tiket .tiket-num { font-family:'Syne',sans-serif; font-size:1.3rem; font-weight:800; color:var(--accent2); }
        .nota-tiket .tiket-date { font-size:0.78rem; color:#888; margin-top:2px; }
        .nota-tiket .tiket-type { font-size:0.7rem; background:var(--accent); color:white; padding:2px 8px; border-radius:4px; display:inline-block; margin-top:4px; font-weight:600; letter-spacing:0.5px; text-transform:uppercase; }

        .nota-title { text-align:center; font-size:0.85rem; font-weight:600; letter-spacing:2px; text-transform:uppercase; color:#999; margin-bottom:1.5rem; }

        .info-table { width:100%; border-collapse:collapse; margin-bottom:1.25rem; }
        .info-table tr td { padding:0.45rem 0; font-size:0.875rem; vertical-align:top; }
        .info-table td:first-child { color:#777; width:140px; }
        .info-table td:nth-child(2) { width:10px; color:#ccc; }
        .info-table td:last-child { font-weight:500; }

        .catatan-box { background:#f9f9f9; border:1px solid #eee; border-radius:6px; padding:0.85rem 1rem; margin-bottom:1.25rem; }
        .catatan-box label { font-size:0.75rem; color:#999; text-transform:uppercase; letter-spacing:0.5px; display:block; margin-bottom:4px; }
        .catatan-box p { font-size:0.875rem; }

        /* Tabel biaya */
        .biaya-table { width:100%; border-collapse:collapse; margin:1.25rem 0; }
        .biaya-table th { background:#f5f5f5; padding:0.6rem 0.85rem; text-align:left; font-size:0.78rem; text-transform:uppercase; letter-spacing:0.5px; color:#888; font-weight:600; }
        .biaya-table td { padding:0.6rem 0.85rem; font-size:0.875rem; border-bottom:1px solid #f0f0f0; }
        .biaya-table tr.total-row { background:#f0fff5; }
        .biaya-table tr.total-row td { font-weight:700; font-size:1.1rem; border-bottom:none; padding-top:0.85rem; }
        .biaya-table .right { text-align:right; }

        .selesai-badge {
            display:inline-flex; align-items:center; gap:0.4rem;
            background:#e8fdf0; border:1px solid #b2dfdb; color:#1b5e20;
            padding:4px 12px; border-radius:20px; font-size:0.8rem; font-weight:600;
        }

        .ttd-row { display:flex; justify-content:space-between; margin-top:1.75rem; }
        .ttd-box { text-align:center; width:160px; }
        .ttd-box .ttd-label { font-size:0.75rem; color:#888; margin-bottom:50px; }
        .ttd-box .ttd-line { border-top:1px solid #ccc; padding-top:5px; font-size:0.78rem; color:#555; }

        .nota-footer { text-align:center; margin-top:1.5rem; padding-top:1rem; border-top:1px solid #eee; }
        .nota-footer p { font-size:0.78rem; color:#aaa; line-height:1.6; }

        .wa-banner { background:#e8fdf0; border:1px solid #b2dfdb; border-radius:8px; padding:1rem 1.25rem; margin-bottom:1rem; display:flex; align-items:center; gap:0.75rem; }
        .wa-banner .wa-icon { font-size:1.5rem; }
        .wa-banner p { font-size:0.875rem; color:#1b5e20; }
        .wa-banner strong { color:#0a3d18; }

        @media print {
            .toolbar { display:none !important; }
            .wa-banner { display:none !important; }
            body { background:white; }
            .nota-wrap { margin:0; padding:0; max-width:100%; }
            .nota { border:none; border-radius:0; box-shadow:none; }
        }
    </style>
</head>
<body>

<div class="toolbar">
    <div class="toolbar-title">✅ Nota Harga – {{ $servis->nomor_tiket }}</div>
    <div class="toolbar-actions">
        <a href="{{ route('teknisi.dashboard') }}" class="btn btn-back">← Dashboard</a>
        <a href="{{ $servis->whatsappLinkSelesai() }}" target="_blank" class="btn btn-wa">📲 Notif WA Selesai</a>
        <button onclick="window.print()" class="btn btn-print">🖨️ Cetak</button>
    </div>
</div>

<div class="nota-wrap">

    @if(session('show_wa'))
    <div class="wa-banner">
        <div class="wa-icon">📲</div>
        <p>HP selesai diperbaiki! Klik <strong>Notif WA Selesai</strong> untuk memberitahu pelanggan bahwa HP sudah bisa diambil.</p>
    </div>
    @endif

    <div class="nota">
        <div class="nota-header">
            <div class="nota-brand">
                📱 <span>Servis</span>Ku
                <p>Jl. Contoh No.1, Kota Anda · 08xxxxxxxxxx</p>
            </div>
            <div class="nota-tiket">
                <div class="tiket-num">{{ $servis->nomor_tiket }}</div>
                <div class="tiket-date">Selesai: {{ $servis->tanggal_selesai?->format('d M Y, H:i') ?? now()->format('d M Y, H:i') }}</div>
                <div class="tiket-type">Nota Harga</div>
            </div>
        </div>

        <div class="nota-title">— Nota Pembayaran Servis HP —</div>

        <!-- Status -->
        <div style="margin-bottom:1.25rem;">
            <span class="selesai-badge">✅ Servis Selesai</span>
        </div>

        <!-- Info Pelanggan & HP -->
        <table class="info-table">
            <tr><td>Nama</td><td>:</td><td>{{ $servis->nama_pelanggan }}</td></tr>
            <tr><td>No. WhatsApp</td><td>:</td><td>{{ $servis->no_hp_pelanggan }}</td></tr>
            <tr><td>Merk / Model</td><td>:</td><td>{{ $servis->merk_hp }} {{ $servis->model_hp }}</td></tr>
            <tr><td>Warna</td><td>:</td><td>{{ $servis->warna_hp ?: '-' }}</td></tr>
            <tr><td>Tgl Masuk</td><td>:</td><td>{{ $servis->tanggal_masuk->format('d M Y, H:i') }}</td></tr>
            @if($servis->userTeknisi)
            <tr><td>Teknisi</td><td>:</td><td>{{ $servis->userTeknisi->name }}</td></tr>
            @endif
        </table>

        <!-- Keluhan & Catatan Teknisi -->
        <div class="catatan-box">
            <label>Keluhan Awal</label>
            <p>{{ $servis->keluhan }}</p>
        </div>
        @if($servis->catatan_teknisi)
        <div class="catatan-box">
            <label>Catatan Teknisi / Komponen Diganti</label>
            <p>{{ $servis->catatan_teknisi }}</p>
        </div>
        @endif

        <!-- Tabel Biaya -->
        <table class="biaya-table">
            <thead>
                <tr>
                    <th>Keterangan</th>
                    <th class="right">Biaya</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Jasa Servis – {{ $servis->keluhan }}</td>
                    <td class="right">
                        @if($servis->biaya_final)
                            Rp {{ number_format($servis->biaya_final, 0, ',', '.') }}
                        @else
                            <em style="color:#aaa;">–</em>
                        @endif
                    </td>
                </tr>
                <tr class="total-row">
                    <td>TOTAL PEMBAYARAN</td>
                    <td class="right" style="color:var(--accent2);">
                        @if($servis->biaya_final)
                            Rp {{ number_format($servis->biaya_final, 0, ',', '.') }}
                        @else
                            <span style="font-size:0.875rem;font-weight:400;color:#aaa;">Dikonfirmasi saat pengambilan</span>
                        @endif
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- TTD -->
        <div class="ttd-row">
            <div class="ttd-box">
                <div class="ttd-label">Teknisi</div>
                <div class="ttd-line">{{ $servis->userTeknisi->name ?? auth()->user()->name }}</div>
            </div>
            <div class="ttd-box">
                <div class="ttd-label">Pelanggan</div>
                <div class="ttd-line">{{ $servis->nama_pelanggan }}</div>
            </div>
        </div>

        <div class="nota-footer">
            <p>Terima kasih telah menggunakan layanan <strong>ServisKu</strong> 🙏<br>
            Garansi servis berlaku <strong>7 hari</strong> setelah pengambilan.<br>
            Simpan nota ini sebagai bukti pembayaran.</p>
        </div>
    </div>
</div>

</body>
</html>
