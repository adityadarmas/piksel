<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <title>Nota Servis – {{ $servis->nomor_tiket }}</title>
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family: Arial, sans-serif; font-size: 9pt; background: #ddd; color: #000; }

        /* ── Toolbar ── */
        .toolbar {
            background: #1a1a1a; color: white;
            padding: 0.65rem 1.2rem;
            display: flex; align-items: center; justify-content: space-between; gap: 0.75rem;
        }
        .toolbar-title { font-size: 0.88rem; font-weight: 700; font-family: Arial, sans-serif; }
        .toolbar-actions { display: flex; gap: 0.5rem; }
        .btn {
            display: inline-flex; align-items: center; gap: 0.3rem;
            padding: 0.38rem 0.85rem; border-radius: 6px; font-size: 0.8rem;
            font-weight: 600; cursor: pointer; border: none;
            text-decoration: none; font-family: Arial, sans-serif;
        }
        .btn-print { background: #6c63ff; color: white; }
        .btn-wa    { background: #25D366; color: white; }
        .btn-back  { background: #444; color: white; }
        .wa-alert {
            background: #e8fdf0; border: 1px solid #b2dfdb;
            padding: 0.65rem 1rem; margin: 0.6rem auto; max-width: 780px;
            border-radius: 6px; font-size: 0.82rem; color: #1b5e20;
            display: flex; gap: 0.5rem; align-items: center;
        }

        /* ── Kertas ── */
        .page-wrap { max-width: 780px; margin: 0.75rem auto; padding: 0 0.5rem 1.5rem; }
        .nota {
            background: white;
            border: 1px solid #bbb;
            page-break-inside: avoid;
        }

        /* ── HEADER ── */
        .nota-header {
            display: grid;
            grid-template-columns: 180px 1fr 220px;
            border-bottom: 2px solid #000;
            min-height: 72px;
        }
        .hdr-logo {
            padding: 8px 10px;
            display: flex; flex-direction: column;
            align-items: flex-start; justify-content: center;
            gap: 3px;
            border-right: 1px solid #ccc;
        }
        .hdr-logo .logo-main { height: 38px; }
        .hdr-logo .logo-sub  { height: 0; }
        .hdr-brand {
            padding: 6px 14px;
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            text-align: center;
            border-right: 1px solid #ccc;
        }
        .hdr-brand .brand-title {
            font-size: 24pt; font-weight: 900; line-height: 1;
            color: #1a1a1a; letter-spacing: -0.5px;
        }
        .hdr-brand .brand-sub {
            font-size: 14pt; font-weight: 700; color: #1a1a1a;
            letter-spacing: 1px; margin-top: 1px;
        }
        .hdr-brand .brand-desc {
            font-size: 7.5pt; color: #555; margin-top: 2px;
        }
        .hdr-info {
            padding: 6px 10px;
            font-size: 8.5pt;
        }
        .hdr-info .info-row {
            display: flex; gap: 0; margin-bottom: 2px; align-items: baseline;
        }
        .hdr-info .lbl { color: #333; min-width: 58px; flex-shrink: 0; }
        .hdr-info .sep { margin: 0 4px; }
        .hdr-info .val { font-weight: 500; flex: 1; }
        .hdr-info .val.nota-no { font-weight: 700; color: #000; }

        /* ── BODY ── */
        .nota-body { padding: 0; }

        /* ── MAIN GRID (kiri + kanan) ── */
        .main-grid {
            display: grid;
            grid-template-columns: 1fr 220px;
            border-bottom: 1px solid #aaa;
        }
        .col-left { border-right: 1px solid #aaa; }
        .col-right { }

        /* ── Section header ── */
        .sec-hdr {
            font-size: 8pt; font-weight: 700;
            background: #e0e0e0; color: #000;
            padding: 2px 7px;
            border-bottom: 1px solid #aaa;
        }
        .sec-body { padding: 5px 7px; }

        /* ── Checkbox ── */
        .cb-grid { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 0 4px; }
        .cb-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 0 4px; }
        .cb-item {
            display: flex; align-items: center; gap: 4px;
            margin-bottom: 3px; font-size: 8.5pt;
        }
        .cb {
            width: 11px; height: 11px;
            border: 1.5px solid #555;
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 8px; flex-shrink: 0;
        }
        .cb.checked { background: #000; color: #fff; }
        .cb.checked::after { content: '✓'; }

        /* ── Riwayat ── */
        .rwyt-body {
            display: grid; grid-template-columns: 1fr 1fr;
            padding: 5px 7px; gap: 0 8px;
        }

        /* ── Detail HP (kanan) ── */
        .detail-table { width: 100%; border-collapse: collapse; }
        .detail-table tr { border-bottom: 1px solid #ddd; }
        .detail-table tr:last-child { border-bottom: none; }
        .detail-table td { padding: 3px 7px; font-size: 8.5pt; vertical-align: top; }
        .detail-table .dk { color: #444; font-weight: 500; background: #f8f8f8; width: 80px; border-right: 1px solid #ddd; }
        .detail-table .dv { font-weight: 400; }
        .detail-table .dv.bold { font-weight: 700; }

        /* ── KONDISI ── */
        .kondisi-section { border-top: 1px solid #aaa; }
        .kondisi-hdr-bar {
            display: grid;
            grid-template-columns: 160px 1fr 1fr;
            background: #e0e0e0;
            border-bottom: 1px solid #aaa;
            font-size: 8pt; font-weight: 700;
        }
        .kondisi-hdr-bar div { padding: 2px 7px; }
        .kondisi-hdr-bar .kh-normal {
            display: flex; align-items: center; gap: 4px;
            border-left: 1px solid #aaa;
        }
        .kondisi-hdr-bar .kh-abnormal {
            display: flex; align-items: center; gap: 4px;
            border-left: 1px solid #aaa;
        }
        .cb-demo {
            width: 11px; height: 11px; border: 1.5px solid #555;
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 8px; flex-shrink: 0;
        }
        .cb-demo.fill { background: #333; color: #fff; }
        .cb-demo.fill::after { content: '✓'; }
        .cb-demo.cross { border-color: #555; }
        .cb-demo.cross::after { content: '✗'; font-size: 8px; }

        .kondisi-body {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            border-bottom: none;
        }
        .kondisi-col {
            border-right: 1px solid #ddd;
            padding: 4px 6px;
        }
        .kondisi-col:last-child { border-right: none; }
        .kondisi-item {
            display: flex; align-items: center; gap: 4px;
            margin-bottom: 3px; font-size: 8pt;
        }

        /* ── CATATAN ── */
        .catatan-row {
            border-top: 1px solid #ddd;
            padding: 3px 7px; font-size: 8pt;
            display: flex; gap: 6px; align-items: flex-start;
        }
        .catatan-row .lbl { color: #555; white-space: nowrap; }

        /* ── FOOTER (QR + Syarat + TTD) ── */
        .footer-section {
            display: grid;
            grid-template-columns: 82px 1fr 100px;
            border-top: 1px solid #aaa;
        }
        .footer-qr {
            border-right: 1px solid #aaa;
            padding: 7px;
            display: flex; flex-direction: column;
            align-items: center; justify-content: center; gap: 3px;
        }
        .footer-qr img { width: 56px; height: 56px; }
        .footer-qr .ql { font-size: 7pt; font-weight: 700; text-align: center; line-height: 1.25; }
        .footer-syarat { padding: 5px 8px; border-right: 1px solid #aaa; }
        .footer-syarat .st { font-weight: 700; font-size: 7.5pt; margin-bottom: 2px; }
        .footer-syarat ol { padding-left: 13px; }
        .footer-syarat ol li { font-size: 6.8pt; margin-bottom: 1px; line-height: 1.35; }
        .footer-ttd {
            padding: 6px 8px;
            display: flex; flex-direction: column;
            align-items: center; justify-content: space-between;
        }
        .ttd-label { font-size: 8pt; font-weight: 700; text-align: center; }
        .ttd-line { border-top: 1px solid #555; width: 80px; text-align: center; padding-top: 3px; font-size: 7.5pt; margin-top: 40px; }

        /* ── Footer bawah ── */
        .nota-footer {
            background: #f0f0f0; border-top: 2px solid #000;
            padding: 4px 10px; font-size: 7.5pt; color: #333;
            display: flex; align-items: center; justify-content: space-between; gap: 8px;
            flex-wrap: wrap;
        }
        .nota-footer span { display: flex; align-items: center; gap: 4px; }

        /* ── Kelengkapan lain ── */
        .klain-row {
            font-size: 8.5pt; padding: 3px 7px 4px;
            border-top: 1px solid #eee;
            color: #555;
        }

        @media print {
            .toolbar, .wa-alert { display: none !important; }
            body { background: white; }
            .page-wrap { margin: 0; padding: 0; max-width: 100%; }
            .nota { border: none; }
        }
    </style>
</head>
<body>

{{-- Toolbar --}}
<div class="toolbar">
    <div class="toolbar-title">📄 Nota Servis – {{ $servis->nomor_tiket }}</div>
    <div class="toolbar-actions">
        @if(auth()->user()->isTeknisi())
        <a href="{{ route('teknisi.dashboard') }}" class="btn btn-back">← Dashboard</a>
        @else
        <a href="{{ route('layanan.dashboard') }}" class="btn btn-back">← Dashboard</a>
        @endif
        <a href="{{ $servis->whatsappLink() }}" target="_blank" class="btn btn-wa">📲 Kirim WA</a>
        <button onclick="window.print()" class="btn btn-print">🖨️ Cetak</button>
    </div>
</div>

@if(session('show_wa'))
<div class="wa-alert">
    <span style="font-size:1.1rem;">📲</span>
    <span>HP berhasil didaftarkan! Klik <strong>Kirim WA</strong> untuk mengirim link tracking ke pelanggan.</span>
</div>
@endif

<div class="page-wrap">
<div class="nota">

    {{-- ══════════════════════ HEADER ══════════════════════ --}}
    <div class="nota-header">
        {{-- Logo piksel --}}
        <div class="hdr-logo">
            <img class="logo-main" src="{{ asset('images/logohitam.png') }}" alt="Logo" style="height:88px; width:auto; ">
            {{-- <img class="logo-main" src="data:image/png;base64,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" alt="Piksel Service"> --}}
        </div>

        {{-- Brand Repair Service --}}
        <div class="hdr-brand">
            <div class="brand-title">Repair</div>
            <div class="brand-sub">Service</div>
            <div class="brand-desc">Android · iPhone · Tablet</div>
        </div>

        {{-- Info Nota --}}
        <div class="hdr-info">
            <div class="info-row">
                <span class="lbl">No. Nota</span>
                <span class="sep">:</span>
                <span class="val nota-no">{{ $servis->nomor_tiket }}</span>
            </div>
            <div class="info-row">
                <span class="lbl">Tanggal</span>
                <span class="sep">:</span>
                <span class="val">{{ $servis->tanggal_masuk->format('d/m/Y H:i:s') }}</span>
            </div>
            <div class="info-row">
                <span class="lbl">Nama</span>
                <span class="sep">:</span>
                <span class="val">{{ $servis->nama_pelanggan }}</span>
            </div>
            <div class="info-row">
                <span class="lbl">No. WA/HP</span>
                <span class="sep">:</span>
                <span class="val">{{ $servis->no_hp_pelanggan }}</span>
            </div>
            <div class="info-row">
                <span class="lbl">Alamat</span>
                <span class="sep">:</span>
                <span class="val">{{ $servis->alamat ?: '' }}</span>
            </div>
        </div>
    </div>

    {{-- ══════════════════════ MAIN GRID ══════════════════════ --}}
    <div class="main-grid">

        {{-- ── KOLOM KIRI ── --}}
        <div class="col-left">

            {{-- Kelengkapan --}}
            @php $klgkp = $servis->kelengkapan ?? []; @endphp
            <div class="sec-hdr">Kelengkapan :</div>
            <div class="sec-body">
                <div class="cb-grid">
                    <div class="cb-item"><span class="cb {{ in_array('sim1',$klgkp)?'checked':'' }}"></span> SIM 1</div>
                    <div class="cb-item"><span class="cb {{ in_array('slot_sim',$klgkp)?'checked':'' }}"></span> Slot SIM</div>
                    <div class="cb-item"><span class="cb {{ in_array('charger',$klgkp)?'checked':'' }}"></span> Charger</div>
                    <div class="cb-item"><span class="cb {{ in_array('sim2',$klgkp)?'checked':'' }}"></span> SIM 2</div>
                    <div class="cb-item"><span class="cb {{ in_array('sim_ejector',$klgkp)?'checked':'' }}"></span> SIM Ejector</div>
                    <div class="cb-item"><span class="cb {{ in_array('dusbok',$klgkp)?'checked':'' }}"></span> Dusbook</div>
                    <div class="cb-item"><span class="cb {{ in_array('sdcard',$klgkp)?'checked':'' }}"></span> SD Card</div>
                    <div class="cb-item"><span class="cb {{ in_array('softcase',$klgkp)?'checked':'' }}"></span> Softcase</div>
                    <div class="cb-item">
                        @if($servis->kelengkapan_lain)
                        <span class="cb checked"></span> {{ $servis->kelengkapan_lain }}
                        @else
                        <span class="cb"></span> <span style="color:#bbb;">–</span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Riwayat Kerusakan --}}
            @php $rwyt = $servis->riwayat_kerusakan ?? []; @endphp
            <div class="sec-hdr" style="background:#c0c0c0;">Riwayat Kerusakan</div>
            <div class="rwyt-body">
                <div>
                    <div class="cb-item"><span class="cb {{ in_array('jatuh',$rwyt)?'checked':'' }}"></span> Pernah Jatuh</div>
                    <div class="cb-item"><span class="cb {{ in_array('air',$rwyt)?'checked':'' }}"></span> Terkena Air</div>
                </div>
                <div>
                    <div class="cb-item"><span class="cb {{ in_array('servis_sebelum',$rwyt)?'checked':'' }}"></span> Pernah Servis</div>
                    @if($servis->riwayat_kerusakan_lain)
                    <div class="cb-item"><span class="cb checked"></span> {{ $servis->riwayat_kerusakan_lain }}</div>
                    @else
                    <div class="cb-item"><span class="cb"></span> <span style="color:#bbb;">–</span></div>
                    @endif
                </div>
            </div>

        </div>

        {{-- ── KOLOM KANAN (Detail HP) ── --}}
        <div class="col-right">
            <table class="detail-table">
                <tr>
                    <td class="dk">Merk &amp; Tipe HP</td>
                    <td class="dv">{{ $servis->merk_hp }} {{ $servis->model_hp }}</td>
                </tr>
                <tr>
                    <td class="dk">IMEI / SN</td>
                    <td class="dv">{{ $servis->imei_sn ?: '' }}</td>
                </tr>
                <tr>
                    <td class="dk">Keluhan Utama</td>
                    <td class="dv">{{ $servis->keluhan }}</td>
                </tr>
                <tr>
                    <td class="dk">Biaya Servis</td>
                    <td class="dv bold">
                        @if($servis->biaya_final)
                            Rp{{ number_format($servis->biaya_final,0,',','.') }}
                        @elseif($servis->estimasi_biaya)
                            Rp{{ number_format($servis->estimasi_biaya,0,',','.') }}
                        @endif
                    </td>
                </tr>
                <tr>
                    <td class="dk">Garansi</td>
                    <td class="dv">{{ $servis->garansi ?: '' }}</td>
                </tr>
                <tr>
                    <td class="dk">Sandi Layar</td>
                    <td class="dv">
                        @php
                            $sandiRaw   = $servis->sandi_layar ?: '';
                            $sandiTipe  = '';
                            $sandiNilai = '';
                            if (preg_match('/^\[(\w+)\]\s*(.*)$/u', $sandiRaw, $m)) {
                                $sandiTipe  = $m[1];
                                $sandiNilai = trim($m[2]);
                            }
                            $dotPos = [
                                1=>[12,12], 2=>[36,12], 3=>[60,12],
                                4=>[12,36], 5=>[36,36], 6=>[60,36],
                                7=>[12,60], 8=>[36,60], 9=>[60,60],
                            ];
                        @endphp
                        @if($sandiTipe === 'Pola')
                            <div style="font-size:7.5pt;color:#555;margin-bottom:2px;">Pola Layar</div>
                            @if($sandiNilai && preg_match('/^\d(-\d)*$/', $sandiNilai))
                            @php $polaSeq = array_map('intval', explode('-', $sandiNilai)); @endphp
                            <svg width="72" height="72" viewBox="0 0 72 72" xmlns="http://www.w3.org/2000/svg" style="display:block;margin-bottom:2px;">
                                {{-- Semua dot (abu = tidak aktif, hitam = aktif) --}}
                                @for($i = 1; $i <= 9; $i++)
                                @php [$cx,$cy] = $dotPos[$i]; @endphp
                                <circle cx="{{ $cx }}" cy="{{ $cy }}" r="5" fill="{{ in_array($i,$polaSeq) ? '#1a1a1a' : '#ddd' }}" />
                                @endfor
                                {{-- Garis antar dot --}}
                                @for($i = 0; $i < count($polaSeq)-1; $i++)
                                @php $a=$dotPos[$polaSeq[$i]]??null; $b=$dotPos[$polaSeq[$i+1]]??null; @endphp
                                @if($a&&$b)
                                <line x1="{{ $a[0] }}" y1="{{ $a[1] }}" x2="{{ $b[0] }}" y2="{{ $b[1] }}" stroke="#555" stroke-width="1.5" stroke-linecap="round"/>
                                @endif
                                @endfor
                                {{-- Nomor urut di atas dot --}}
                                @foreach($polaSeq as $step => $dotNum)
                                @php [$cx,$cy] = $dotPos[$dotNum]; @endphp
                                <text x="{{ $cx }}" y="{{ $cy+3.5 }}" font-size="5.5" fill="white" text-anchor="middle" font-family="Arial">{{ $step+1 }}</text>
                                @endforeach
                            </svg>
                            <div style="font-size:7pt;color:#555;">Urutan: {{ implode(' – ', $polaSeq) }}</div>
                            @else
                            <span style="color:#aaa;">–</span>
                            @endif
                        @elseif($sandiTipe && $sandiNilai)
                            <span style="font-size:7.5pt;color:#555;">{{ $sandiTipe }}:</span> {{ $sandiNilai }}
                        @elseif($sandiTipe)
                            <span style="font-size:7.5pt;color:#555;">{{ $sandiTipe }}</span>
                        @elseif($sandiRaw)
                            {{ $sandiRaw }}
                        @else
                            <span style="color:#aaa;">–</span>
                        @endif
                    </td>
                </tr>
            </table>
        </div>

    </div>{{-- end main-grid --}}

    {{-- ══════════════════════ KONDISI HP ══════════════════════ --}}
    @php
        $kondisi = $servis->kondisi_hp ?? [];
        $daftarK = \App\Models\ServisHp::$daftarKondisi;

        // Bagi 4 kolom sesuai gambar
        $col1 = ['lcd_touch'=>'LCD & Touch','power_button'=>'Power Button','volume_button'=>'Volume Button','home_button'=>'Home Button','fingerprint'=>'Fingerprint'];
        $col2 = ['face_id'=>'Face ID','truetone'=>'Truetone','kamera_depan'=>'Kamera Depan','kamera_belakang'=>'Kamera Belakang','flash'=>'Flash'];
        $col3 = ['signal_sim'=>'Signal Kartu SIM','wifi'=>'Wifi','bluetooth'=>'Bluetooth','gps'=>'GPS','speaker_atas'=>'Speaker Atas'];
        $col4 = ['speaker_bawah'=>'Speaker Bawah','mikrofon'=>'Mikrofon','getar'=>'Vibrate/ Getar','charger_port'=>'Charger'];
    @endphp

    <div class="kondisi-section">
        {{-- Header kondisi --}}
        <div class="kondisi-hdr-bar">
            <div>Kondisi Sebelum Servis</div>
            <div class="kh-normal">
                Normal &nbsp; <span class="cb-demo fill"></span>
            </div>
            <div class="kh-abnormal">
                Abnormal &nbsp; <span class="cb-demo cross">✗</span>
            </div>
        </div>

        {{-- 4 kolom kondisi --}}
        <div class="kondisi-body">
            @foreach([$col1,$col2,$col3,$col4] as $col)
            <div class="kondisi-col">
                @foreach($col as $key => $label)
                @php $val = $kondisi[$key] ?? ''; @endphp
                <div class="kondisi-item">
                    @if($val === 'normal')
                        <span class="cb checked"></span>
                    @elseif($val === 'abnormal')
                        <span class="cb" style="border-color:#c00;color:#c00;font-weight:700;font-size:9px;display:inline-flex;align-items:center;justify-content:center;">✗</span>
                    @else
                        <span class="cb"></span>
                    @endif
                    {{ $label }}
                </div>
                @endforeach
            </div>
            @endforeach
        </div>

        {{-- Catatan --}}
        @if($servis->catatan)
        <div class="catatan-row">
            <span class="lbl">Catatan:</span>
            <span>{{ $servis->catatan }}</span>
        </div>
        @else
        <div class="catatan-row">
            <span class="lbl">Catatan:</span>
            <span style="color:#bbb;">–</span>
        </div>
        @endif
    </div>

    {{-- ══════════════════════ FOOTER ══════════════════════ --}}
    <div class="footer-section">

        {{-- QR --}}
        <div class="footer-qr">
            <a href="{{ url('/tracking?tiket=' . $servis->nomor_tiket) }}" target="_blank" style="display:block;">
                <img src="{{ 'https://api.qrserver.com/v1/create-qr-code/?size=80x80&data=' . urlencode(url('/tracking?tiket=' . $servis->nomor_tiket)) }}" width="80" height="80" alt="QR Cek Status">
            </a>
            <div class="ql">CEK STATUS<br>SERVIS</div>
        </div>

        {{-- Syarat & Ketentuan --}}
        <div class="footer-syarat">
            <div class="st">Syarat &amp; Ketentuan Servis – Piksel Service</div>
            <ol>
                <li>Pengambilan HP wajib menunjukkan nota servis.</li>
                <li>Garansi berlaku sejak tanggal servis selesai dan pelanggan telah dihubungi.</li>
                <li>Kehilangan data selama proses servis bukan tanggung jawab kami.</li>
                <li>Garansi tidak berlaku apabila segel rusak, HP jatuh/retak, terkena air, atau nota servis tidak dapat ditunjukkan.</li>
                <li>Kami tidak menerima komplain kerusakan lain apabila HP datang dalam kondisi mati, tidak bisa booting, atau tidak dapat dicek sebelum servis.</li>
                <li>Pelanggan wajib mengecek HP di tempat sebelum meninggalkan toko. Komplain setelah itu tidak dapat dilayani.</li>
                <li>Servis yang telah dilakukan tidak dapat dibatalkan dan biaya servis tidak dapat dikembalikan, kecuali ada kesepakatan di awal.</li>
                <li>HP yang telah selesai servis namun tidak diambil lebih dari 1 bulan dapat dijual untuk menutupi biaya servis, dan sisa hasil penjualan akan diinfaqkan atas nama pemilik.</li>
                <li>HP dengan status batal servis yang tidak diambil lebih dari 3 bulan menjadi milik toko.</li>
                <li>Dengan menerima nota ini, pelanggan menyetujui seluruh syarat dan ketentuan yang berlaku.</li>
            </ol>
        </div>

        {{-- TTD --}}
        <div class="footer-ttd">
            <div class="ttd-label">TTD Customer</div>
            <div class="ttd-line">{{ $servis->nama_pelanggan }}</div>
        </div>

    </div>

    {{-- Footer bawah --}}
    <div class="nota-footer">
        <span>📍 JL. Ahmad Yani No.20, Ardirejo, Kec. Kepanjen, Kabupaten Malang</span>
        <span>🌐 www.pikselcellular.id</span>
    </div>

</div>{{-- end nota --}}
</div>{{-- end page-wrap --}}

</body>
</html>
