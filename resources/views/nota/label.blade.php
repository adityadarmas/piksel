<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Label – {{ $servis->nomor_tiket }}</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }

        @page {
            size: 80mm auto;
            margin: 3mm 4mm;
        }

        body {
            font-family: Arial, sans-serif;
            background: #ddd;
            color: #000;
        }

        /* ── Toolbar ── */
        .toolbar {
            background: #1a1a1a; color: white;
            padding: 0.65rem 1.2rem;
            display: flex; align-items: center; justify-content: space-between; gap: 0.75rem;
        }
        .toolbar-title { font-size: 0.88rem; font-weight: 700; }
        .toolbar-actions { display: flex; gap: 0.5rem; }
        .btn {
            display: inline-flex; align-items: center; gap: 0.3rem;
            padding: 0.38rem 0.85rem; border-radius: 6px; font-size: 0.8rem;
            font-weight: 600; cursor: pointer; border: none;
            text-decoration: none; font-family: Arial, sans-serif;
        }
        .btn-print { background: #6c63ff; color: white; }
        .btn-back  { background: #444; color: white; }

        /* ── Kertas ── */
        .page-wrap {
            max-width: 360px;
            margin: 1rem auto;
            padding: 0 0.5rem 1.5rem;
        }

        /* ── Label ── */
        .label {
            background: white;
            border: 1px solid #bbb;
            width: 100%;
            padding: 5mm 5mm 4mm;
        }

        /* ── Header ── */
        .label-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 2.5mm;
        }
        .label-date {
            font-size: 8pt;
            font-weight: 700;
            letter-spacing: 0.3px;
            text-transform: uppercase;
            line-height: 1.5;
        }
        .label-store {
            font-size: 10pt;
            font-weight: 900;
            letter-spacing: 1px;
            text-transform: uppercase;
            text-align: right;
        }

        /* ── Dotted separator ── */
        .sep {
            border: none;
            border-top: 2px dashed #000;
            margin: 2.5mm 0;
        }

        /* ── Body ── */
        .label-body {
            display: flex;
            gap: 0;
            margin-top: 2.5mm;
        }
        .label-info {
            flex: 1;
            min-width: 0;
        }
        .label-pola {
            width: 21mm;
            flex-shrink: 0;
            padding-left: 2.5mm;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }

        /* ── Info rows ── */
        .info-row {
            display: flex;
            align-items: flex-start;
            margin-bottom: 1.8mm;
            font-size: 7pt;
            text-transform: uppercase;
            line-height: 1.35;
        }
        .info-key {
            min-width: 25mm;
            font-weight: 700;
            flex-shrink: 0;
            letter-spacing: 0.3px;
        }
        .info-sep {
            margin-right: 1mm;
            flex-shrink: 0;
        }
        .info-val {
            flex: 1;
            word-break: break-word;
        }

        /* ── SANDI POLA section ── */
        .pola-title {
            font-size: 7pt;
            font-weight: 700;
            letter-spacing: 0.3px;
            text-transform: uppercase;
            margin-bottom: 2.5mm;
        }
        .pola-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2.5mm;
        }
        .pola-dot {
            width: 5mm;
            height: 5mm;
            border-radius: 50%;
            background: #ddd;
            border: 1px solid #aaa;
        }
        .pola-dot.active {
            background: #111;
            border-color: #111;
        }

        /* ── Footer ── */
        .label-footer {
            margin-top: 2.5mm;
            font-size: 6pt;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: #333;
        }

        @media print {
            .toolbar { display: none !important; }
            body { background: white; }
            .page-wrap { margin: 0; padding: 0; max-width: 100%; }
            .label { border: none; padding: 0; }
        }
    </style>
</head>
<body>

{{-- Toolbar --}}
<div class="toolbar">
    <div class="toolbar-title">🏷️ Label Servis – {{ $servis->nomor_tiket }}</div>
    <div class="toolbar-actions">
        @if(auth()->user()->isTeknisi())
        <a href="{{ route('teknisi.dashboard') }}" class="btn btn-back">← Dashboard</a>
        @else
        <a href="{{ route('layanan.dashboard') }}" class="btn btn-back">← Dashboard</a>
        @endif
        <button onclick="window.print()" class="btn btn-print">🖨️ Cetak Label</button>
    </div>
</div>

@php
    // Parse sandi layar
    $sandiRaw   = $servis->sandi_layar ?: '';
    $sandiTipe  = '';
    $sandiNilai = '';
    if (preg_match('/^\[(\w+)\]\s*(.*)$/u', $sandiRaw, $m)) {
        $sandiTipe  = $m[1];
        $sandiNilai = trim($m[2]);
    }

    // Pola sequence
    $polaSeq = [];
    if ($sandiTipe === 'Pola' && $sandiNilai && preg_match('/^\d(-\d)*$/', $sandiNilai)) {
        $polaSeq = array_map('intval', explode('-', $sandiNilai));
    }

    // Kronologi dari riwayat_kerusakan
    $rwyt    = $servis->riwayat_kerusakan ?? [];
    $rwytMap = ['jatuh' => 'HABIS JATUH', 'air' => 'KENA AIR', 'servis_sebelum' => 'PERNAH SERVIS'];
    $kronologiParts = collect($rwyt)->map(fn($k) => $rwytMap[$k] ?? strtoupper($k))->toArray();
    if ($servis->riwayat_kerusakan_lain) {
        $kronologiParts[] = strtoupper($servis->riwayat_kerusakan_lain);
    }
    $kronologi = implode(', ', $kronologiParts);

    // Tampilkan sandi di baris SANDI LAYAR (hanya jika bukan pola)
    if ($sandiTipe === 'Pola') {
        $sandiDisplay = '';
    } elseif ($sandiTipe && $sandiNilai) {
        $sandiDisplay = $sandiNilai;
    } elseif ($sandiRaw) {
        $sandiDisplay = strtoupper($sandiRaw);
    } else {
        $sandiDisplay = '';
    }

    // Format tanggal Indonesia
    $bulanId = ['', 'JANUARI','FEBRUARI','MARET','APRIL','MEI','JUNI',
                     'JULI','AGUSTUS','SEPTEMBER','OKTOBER','NOVEMBER','DESEMBER'];
    $tgl = $bulanId[$servis->tanggal_masuk->month]
         . ' ' . $servis->tanggal_masuk->format('d, Y');
    $jam = $servis->tanggal_masuk->format('H:i');
@endphp

<div class="page-wrap">
<div class="label">

    {{-- Header --}}
    <div class="label-header">
        <div class="label-date">
            {{ $tgl }}<br>
            {{ $jam }}
        </div>
        <div class="label-store">PIKSEL SERVICE</div>
    </div>

    <hr class="sep">

    {{-- Body: info + pola --}}
    <div class="label-body">

        {{-- Info kiri --}}
        <div class="label-info">
            <div class="info-row">
                <span class="info-key">NAMA</span>
                <span class="info-sep">:</span>
                <span class="info-val">{{ strtoupper($servis->nama_pelanggan) }}</span>
            </div>
            <div class="info-row">
                <span class="info-key">MERK &amp; TIPE</span>
                <span class="info-sep">:</span>
                <span class="info-val">{{ strtoupper($servis->merk_hp) }} {{ strtoupper($servis->model_hp) }}</span>
            </div>
            <div class="info-row">
                <span class="info-key">KELUHAN</span>
                <span class="info-sep">:</span>
                <span class="info-val">{{ strtoupper($servis->keluhan) }}</span>
            </div>
            <div class="info-row">
                <span class="info-key">KRONOLOGI AWAL</span>
                <span class="info-sep">:</span>
                <span class="info-val">{{ $kronologi }}</span>
            </div>
            <div class="info-row">
                <span class="info-key">CATATAN</span>
                <span class="info-sep">:</span>
                <span class="info-val">{{ $servis->catatan ? strtoupper($servis->catatan) : '' }}</span>
            </div>
            <div class="info-row">
                <span class="info-key">SANDI LAYAR.</span>
                <span class="info-sep">:</span>
                <span class="info-val">{{ $sandiDisplay }}</span>
            </div>
        </div>

        {{-- Pola kanan --}}
        <div class="label-pola">
            @if($sandiTipe === 'Pola')
            <div class="pola-title">SANDI POLA</div>
            <div class="pola-grid">
                @for($i = 1; $i <= 9; $i++)
                <div class="pola-dot {{ in_array($i, $polaSeq) ? 'active' : '' }}"></div>
                @endfor
            </div>
            @endif
        </div>

    </div>

    <hr class="sep">

    {{-- Footer --}}
    <div class="label-footer">
        JL. AHMAD YANI NO. 20 KEPANJEN KABUPATEN MALANG JAWA TIMUR
    </div>

</div>
</div>

</body>
</html>
