<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Status Servis – Piksel</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=DM+Sans:wght@300;400;500&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --bg: #0f0f13;
            --surface: #18181f;
            --surface2: #22222c;
            --border: #2e2e3a;
            --accent: #6c63ff;
            --text: #e8e8f0;
            --text-muted: #7a7a8c;
            --green: #2ecc71;
            --yellow: #f1c40f;
            --radius: 12px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
        }

        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background: radial-gradient(ellipse 60% 40% at 50% 0%, rgba(108, 99, 255, 0.18), transparent);
            pointer-events: none;
            z-index: 0;
        }

        /* HEADER */
        .site-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1rem 2rem;
            border-bottom: 1px solid var(--border);
            position: relative;
            z-index: 1;
        }

        .brand {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 1.2rem;
            color: var(--text);
            text-decoration: none;
        }

        .brand span {
            color: var(--accent);
        }

        .login-link {
            font-size: 0.85rem;
            color: var(--text-muted);
            text-decoration: none;
            padding: 0.4rem 1rem;
            border: 1px solid var(--border);
            border-radius: 8px;
            transition: all 0.2s;
        }

        .login-link:hover {
            border-color: var(--accent);
            color: var(--accent);
        }

        /* HERO */
        .hero {
            text-align: center;
            padding: 4rem 1rem 2.5rem;
            position: relative;
            z-index: 1;
        }

        .hero h1 {
            font-family: 'Syne', sans-serif;
            font-size: 2.8rem;
            font-weight: 800;
            line-height: 1.15;
            margin-bottom: 0.75rem;
        }

        .hero h1 span {
            color: var(--accent);
        }

        .hero p {
            color: var(--text-muted);
            font-size: 1rem;
            max-width: 450px;
            margin: 0 auto 2rem;
        }

        /* SEARCH BOX */
        .search-box {
            max-width: 520px;
            margin: 0 auto 3rem;
            position: relative;
            z-index: 1;
        }

        .search-inner {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 1.5rem;
        }

        .input-row {
            display: flex;
            gap: 0.6rem;
        }

        .input-row input {
            flex: 1;
            background: var(--surface2);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 0.7rem 1rem;
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            font-size: 1rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            transition: border-color 0.2s;
        }

        .input-row input:focus {
            outline: none;
            border-color: var(--accent);
        }

        .input-row input::placeholder {
            text-transform: none;
            letter-spacing: 0;
        }

        .btn-cek {
            background: var(--accent);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 0.7rem 1.5rem;
            font-family: 'DM Sans', sans-serif;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            transition: background 0.2s;
            white-space: nowrap;
        }

        .btn-cek:hover {
            background: #5a52e0;
        }

        .field-error {
            color: #ff6b7a;
            font-size: 0.82rem;
            margin-top: 0.5rem;
        }

        /* RESULT CARD */
        .result {
            max-width: 620px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
            padding: 0 1rem 3rem;
        }

        .result-header {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius) var(--radius) 0 0;
            padding: 1.25rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 0.75rem;
        }

        .tiket-number {
            font-family: 'Syne', sans-serif;
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--accent);
        }

        .badge {
            display: inline-block;
            padding: 4px 14px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .badge-diterima {
            background: rgba(241, 196, 15, 0.15);
            color: var(--yellow);
            border: 1px solid rgba(241, 196, 15, 0.35);
        }

        .badge-antri {
            background: rgba(230, 126, 34, 0.15);
            color: #e67e22;
            border: 1px solid rgba(230, 126, 34, 0.35);
        }

        .badge-proses_cek {
            background: rgba(52, 152, 219, 0.15);
            color: #3498db;
            border: 1px solid rgba(52, 152, 219, 0.35);
        }

        .badge-proses_perbaikan {
            background: rgba(108, 99, 255, 0.15);
            color: #6c63ff;
            border: 1px solid rgba(108, 99, 255, 0.35);
        }

        .badge-proses {
            background: rgba(108, 99, 255, 0.15);
            color: #9b8fff;
            border: 1px solid rgba(108, 99, 255, 0.35);
        }

        .badge-selesai {
            background: rgba(46, 204, 113, 0.15);
            color: var(--green);
            border: 1px solid rgba(46, 204, 113, 0.35);
        }

        .badge-selesai_ambil {
            background: rgba(39, 174, 96, 0.15);
            color: #27ae60;
            border: 1px solid rgba(39, 174, 96, 0.35);
        }

        .badge-selesai_belum_ambil {
            background: rgba(26, 188, 156, 0.15);
            color: #1abc9c;
            border: 1px solid rgba(26, 188, 156, 0.35);
        }

        .badge-batal {
            background: rgba(231, 76, 60, 0.15);
            color: #e74c3c;
            border: 1px solid rgba(231, 76, 60, 0.35);
        }

        .result-body {
            background: var(--surface);
            border: 1px solid var(--border);
            border-top: none;
            border-radius: 0 0 var(--radius) var(--radius);
            padding: 1.25rem 1.5rem;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.75rem 1.5rem;
            margin-bottom: 1.25rem;
        }

        .info-item label {
            display: block;
            font-size: 0.75rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin-bottom: 3px;
        }

        .info-item p {
            font-size: 0.9rem;
            font-weight: 500;
        }

        /* PROGRESS BAR */
        .progress-section {
            margin-bottom: 1.5rem;
        }

        .progress-section h3 {
            font-size: 0.78rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.85rem;
        }

        .steps {
            display: flex;
            align-items: center;
            gap: 0;
        }

        .step {
            display: flex;
            flex-direction: column;
            align-items: center;
            flex: 1;
            position: relative;
        }

        .step-dot {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            font-weight: 700;
            background: var(--surface2);
            border: 2px solid var(--border);
            color: var(--text-muted);
            transition: all 0.3s;
            z-index: 1;
        }

        .step.active .step-dot {
            background: var(--accent);
            border-color: var(--accent);
            color: white;
            box-shadow: 0 0 16px rgba(108, 99, 255, 0.5);
        }

        .step.done .step-dot {
            background: var(--green);
            border-color: var(--green);
            color: #0f1a14;
        }

        .step-label {
            font-size: 0.75rem;
            margin-top: 6px;
            color: var(--text-muted);
            text-align: center;
        }

        .step.active .step-label,
        .step.done .step-label {
            color: var(--text);
        }

        .step-line {
            position: absolute;
            top: 18px;
            left: 50%;
            right: -50%;
            height: 2px;
            background: var(--border);
            z-index: 0;
        }

        .step.done .step-line {
            background: var(--green);
        }

        .step:last-child .step-line {
            display: none;
        }

        /* TIMELINE */
        .timeline {}

        .timeline h3 {
            font-size: 0.78rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 1rem;
        }

        .timeline-item {
            display: flex;
            gap: 1rem;
            padding-bottom: 1.25rem;
            position: relative;
        }

        .timeline-item:not(:last-child)::before {
            content: '';
            position: absolute;
            left: 15px;
            top: 32px;
            bottom: 0;
            width: 2px;
            background: var(--border);
        }

        .tl-dot {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.85rem;
            z-index: 1;
        }

        .tl-dot.diterima {
            background: rgba(241, 196, 15, 0.15);
            border: 2px solid rgba(241, 196, 15, 0.4);
        }

        .tl-dot.antri {
            background: rgba(230, 126, 34, 0.15);
            border: 2px solid rgba(230, 126, 34, 0.4);
        }

        .tl-dot.proses_cek {
            background: rgba(52, 152, 219, 0.15);
            border: 2px solid rgba(52, 152, 219, 0.4);
        }

        .tl-dot.proses_perbaikan {
            background: rgba(108, 99, 255, 0.15);
            border: 2px solid rgba(108, 99, 255, 0.4);
        }

        .tl-dot.proses {
            background: rgba(108, 99, 255, 0.15);
            border: 2px solid rgba(108, 99, 255, 0.4);
        }

        .tl-dot.selesai {
            background: rgba(46, 204, 113, 0.15);
            border: 2px solid rgba(46, 204, 113, 0.4);
        }

        .tl-dot.selesai_ambil {
            background: rgba(39, 174, 96, 0.15);
            border: 2px solid rgba(39, 174, 96, 0.4);
        }

        .tl-dot.selesai_belum_ambil {
            background: rgba(26, 188, 156, 0.15);
            border: 2px solid rgba(26, 188, 156, 0.4);
        }

        .tl-dot.batal {
            background: rgba(231, 76, 60, 0.15);
            border: 2px solid rgba(231, 76, 60, 0.4);
        }

        .tl-content {
            flex: 1;
        }

        .tl-title {
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 2px;
        }

        .tl-desc {
            font-size: 0.82rem;
            color: var(--text-muted);
            margin-bottom: 3px;
        }

        .tl-time {
            font-size: 0.75rem;
            color: var(--text-muted);
        }

        @media(max-width:520px) {
            .hero h1 {
                font-size: 2rem;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <header class="site-header">
        <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
        <a href="{{ route('tracking.index') }}" class="brand">
        <img src="{{ asset('images/logoputih.png') }}" alt="Logo" style="display:block;margin:0 auto auto;width:120px;">
        <a href="{{ route('login') }}" class="login-link">Login Staff →</a>
    </header>

    <div class="hero">
        <h1>Cek Status<br><span>HP</span> Anda</h1>
        <p>Masukkan nomor tiket yang diberikan saat mendaftarkan HP Anda.</p>
    </div>

    <div class="search-box">
        <div class="search-inner">
            <form method="POST" action="{{ route('tracking.cek') }}">
                @csrf
                <div class="input-row">
                    <input type="text" name="nomor_tiket"
                        value="{{ old('nomor_tiket', $servis->nomor_tiket ?? '') }}"
                        placeholder="Contoh: SHP20240101001" required autofocus>
                    <button type="submit" class="btn-cek">Cek →</button>
                </div>
                @error('nomor_tiket')
                    <p class="field-error">❌ {{ $message }}</p>
                @enderror
            </form>
        </div>
    </div>

    @isset($servis)
        <div class="result">

            {{-- Header --}}
            <div class="result-header">
                <div>
                    <div class="tiket-number">{{ $servis->nomor_tiket }}</div>
                    <div style="color:var(--text-muted);font-size:0.82rem;margin-top:2px;">
                        {{ $servis->merk_hp }} {{ $servis->model_hp }}
                    </div>
                </div>
                <span class="{{ $servis->statusCssClass }} badge">{{ $servis->status_label }}</span>
            </div>

            <div class="result-body">

                {{-- Info pelanggan & HP --}}
                <div class="info-grid">
                    <div class="info-item">
                        <label>Nama Pelanggan</label>
                        <p>{{ $servis->nama_pelanggan }}</p>
                    </div>
                    <div class="info-item">
                        <label>No. HP</label>
                        <p>{{ $servis->no_hp_pelanggan }}</p>
                    </div>
                    <div class="info-item">
                        <label>Tanggal Masuk</label>
                        <p>{{ $servis->tanggal_masuk->format('d M Y, H:i') }}</p>
                    </div>
                    @if ($servis->tanggal_selesai)
                        <div class="info-item">
                            <label>Tanggal Selesai</label>
                            <p>{{ $servis->tanggal_selesai->format('d M Y, H:i') }}</p>
                        </div>
                    @endif
                    @if ($servis->biaya_final)
                        <div class="info-item">
                            <label>Biaya Servis</label>
                            <p style="color:#2ecc71;font-weight:600;">Rp
                                {{ number_format($servis->biaya_final, 0, ',', '.') }}</p>
                        </div>
                    @elseif($servis->estimasi_biaya)
                        <div class="info-item">
                            <label>Estimasi Biaya</label>
                            <p>Rp {{ number_format($servis->estimasi_biaya, 0, ',', '.') }}</p>
                        </div>
                    @endif
                </div>

                {{-- Progress Steps --}}
                <div class="progress-section">
                    <h3>Progress Servis</h3>
                    <div class="steps">
                        @php
                            $steps = [
                                'diterima' => ['icon' => '📥', 'label' => 'Diterima'],
                                'antri' => ['icon' => '🔢', 'label' => 'Antri'],
                                'proses_cek' => ['icon' => '🔍', 'label' => 'Dicek'],
                                'proses_perbaikan' => ['icon' => '🔧', 'label' => 'Diperbaiki'],
                                'proses' => ['icon' => '⚙️', 'label' => 'Proses'],
                                'selesai' => ['icon' => '✅', 'label' => 'Selesai'],
                                'selesai_ambil' => ['icon' => '📦', 'label' => 'Diambil'],
                                'selesai_belum_ambil' => ['icon' => '⏳', 'label' => 'Belum Ambil'],
                            ];
                            $order = array_keys($steps);
                            $currentIdx = array_search($servis->status, $order) ?? 0;
                        @endphp
                        {{-- @php
                    $steps = [
                        'diterima' => ['icon' => '📥', 'label' => 'Diterima'],
                        'proses'   => ['icon' => '🔧', 'label' => 'Diproses'],
                        'selesai'  => ['icon' => '✅', 'label' => 'Selesai'],
                    ];
                    $order = array_keys($steps);
                    $currentIdx = array_search($servis->status, $order);
                @endphp --}}
                        @foreach ($steps as $key => $step)
                            @php
                                $idx = array_search($key, $order);
                                $isDone = $idx < $currentIdx;
                                $isActive = $idx === $currentIdx;
                            @endphp
                            <div class="step {{ $isDone ? 'done' : ($isActive ? 'active' : '') }}">
                                <div class="step-line"></div>
                                <div class="step-dot">
                                    @if ($isDone)
                                        ✓
                                    @else
                                        {{ $step['icon'] }}
                                    @endif
                                </div>
                                <div class="step-label">{{ $step['label'] }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Timeline --}}
                @if ($servis->riwayatStatus->count() > 0)
                    <div class="timeline">
                        <h3>Riwayat Update</h3>
                        @foreach ($servis->riwayatStatus as $riwayat)
                            @php
                                $cfg = \App\Models\ServisHp::$statusConfig[$riwayat->status]
                                    ?? ['icon' => '📋', 'label' => $riwayat->status, 'css' => 'default'];
                            @endphp
                            <div class="timeline-item">
                                <div class="tl-dot {{ $cfg['css'] }}">{{ $cfg['icon'] }}</div>
                                <div class="tl-content">
                                    <div class="tl-title">{{ $cfg['label'] }}</div>
                                    @if ($riwayat->keterangan)
                                        <div class="tl-desc">{{ $riwayat->keterangan }}</div>
                                    @endif
                                    <div class="tl-time">{{ $riwayat->created_at->format('d M Y, H:i') }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

            </div>
        </div>
    @endisset

</body>

</html>
