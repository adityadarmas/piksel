@extends('layouts.app')

@section('title', 'Detail Servis – Piksel')

@push('styles')
<style>
/* Status badge dinamis */
.status-chip {
    display: inline-flex; align-items: center; gap: 0.4rem;
    padding: 4px 14px; border-radius: 20px;
    font-size: 0.78rem; font-weight: 600; white-space: nowrap;
}

/* Select styled */
.status-select {
    width: 100%;
    background: var(--surface2);
    border: 1px solid var(--border);
    border-radius: 8px;
    padding: 0.6rem 0.9rem;
    color: var(--text);
    font-family: 'DM Sans', sans-serif;
    font-size: 0.9rem;
    cursor: pointer;
    transition: border-color 0.2s;
}
.status-select:focus { outline: none; border-color: var(--accent); }

/* Final status card variants */
.card-selesai      { border-color: #2ecc7155 !important; }
.card-selesai-ambil { border-color: #27ae6055 !important; }
.card-cancel       { border-color: #e74c3c55 !important; }

/* Nota & WA button row */
.action-row {
    display: flex; gap: 0.6rem; flex-wrap: wrap;
    margin-top: 1rem; padding-top: 1rem;
    border-top: 1px solid var(--border);
}

/* Edit info tabs */
.edit-tab {
    background: transparent;
    border: 1px solid var(--border);
    border-radius: 8px;
    padding: 0.4rem 0.9rem;
    font-size: 0.82rem;
    font-family: 'DM Sans', sans-serif;
    color: var(--text-muted);
    cursor: pointer;
    transition: all 0.15s;
}
.edit-tab.active {
    background: var(--accent);
    border-color: var(--accent);
    color: #fff;
}
</style>
@endpush

@section('content')

@php
$allStatus = \App\Models\ServisHp::$statusConfig;

$current      = $allStatus[$servis->status] ?? ['label' => $servis->status, 'color' => '#888', 'icon' => '?'];
$currentColor = $current['color'];

$isSelesai = in_array($servis->status, ['selesai', 'selesai_ambil', 'selesai_belum_ambil']);
$isCancel  = in_array($servis->status, ['cancel_ambil', 'cancel_belum_ambil']);
$isFinal   = $isSelesai || $isCancel;
@endphp

<div class="page-header">
    <div>
        <h1 class="page-title">🔧 Detail Servis</h1>
        <p class="page-subtitle">Tiket: <code style="color:#9b8fff;">{{ $servis->nomor_tiket }}</code></p>
    </div>
    <div style="display:flex;gap:0.5rem;">
        <a href="{{ route('nota.show', $servis) }}" class="btn btn-ghost btn-sm">📄 Nota</a>
        <a href="{{ route('teknisi.dashboard') }}" class="btn btn-ghost">← Kembali</a>
    </div>
</div>

{{-- Info cards --}}
<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.25rem;margin-bottom:1.25rem;">
    <div class="card">
        <div class="card-header">Informasi Pelanggan</div>
        <div class="card-body">
            @include('shared.info-row', ['label' => 'Nama',    'value' => $servis->nama_pelanggan])
            @include('shared.info-row', ['label' => 'No. WA',  'value' => $servis->no_hp_pelanggan])
            @if($servis->alamat)
            @include('shared.info-row', ['label' => 'Alamat',  'value' => $servis->alamat])
            @endif
        </div>
    </div>
    <div class="card">
        <div class="card-header">Informasi HP</div>
        <div class="card-body">
            @include('shared.info-row', ['label' => 'Merk',   'value' => $servis->merk_hp])
            @include('shared.info-row', ['label' => 'Model',  'value' => $servis->model_hp])
            @if($servis->imei_sn)
            @include('shared.info-row', ['label' => 'IMEI/SN','value' => $servis->imei_sn])
            @endif
            @include('shared.info-row', ['label' => 'Warna',  'value' => $servis->warna_hp ?? '-'])
            <div style="margin-top:0.5rem;">
                <span style="font-size:0.78rem;color:var(--text-muted);">Status saat ini</span><br>
                <span class="status-chip" style="background:{{ $currentColor }}22;color:{{ $currentColor }};border:1px solid {{ $currentColor }}55;margin-top:4px;">
                    {{ $current['icon'] }} {{ $current['label'] }}
                </span>
            </div>
        </div>
    </div>
</div>

<div class="card" style="margin-bottom:1.25rem;">
    <div class="card-header">Keluhan & Detail</div>
    <div class="card-body">
        <div style="margin-bottom:0.6rem;">
            <span style="font-size:0.78rem;color:var(--text-muted);">Keluhan Utama</span>
            <p style="font-size:0.9rem;line-height:1.6;margin-top:2px;">{{ $servis->keluhan }}</p>
        </div>
        @if($servis->catatan_teknisi)
        <div style="margin-bottom:0.6rem;">
            <span style="font-size:0.78rem;color:var(--text-muted);">Catatan Teknisi</span>
            <p style="font-size:0.9rem;line-height:1.6;margin-top:2px;">{{ $servis->catatan_teknisi }}</p>
        </div>
        @endif
        <div style="display:flex;gap:1.5rem;flex-wrap:wrap;margin-top:0.5rem;">
            @if($servis->sandi_layar)
            <div><span style="font-size:0.75rem;color:var(--text-muted);">Sandi Layar</span><div style="font-size:0.875rem;font-weight:500;">{{ $servis->sandi_layar }}</div></div>
            @endif
            @if($servis->estimasi_biaya)
            <div><span style="font-size:0.75rem;color:var(--text-muted);">Estimasi Biaya</span><div style="font-size:0.875rem;font-weight:500;">Rp {{ number_format($servis->estimasi_biaya,0,',','.') }}</div></div>
            @endif
            @if($servis->biaya_final)
            <div><span style="font-size:0.75rem;color:var(--text-muted);">Biaya Final</span><div style="font-size:0.95rem;font-weight:700;color:#2ecc71;">Rp {{ number_format($servis->biaya_final,0,',','.') }}</div></div>
            @endif
            @if($servis->garansi)
            <div><span style="font-size:0.75rem;color:var(--text-muted);">Garansi</span><div style="font-size:0.875rem;font-weight:500;">{{ $servis->garansi }}</div></div>
            @endif
        </div>
    </div>
</div>

{{-- ══ FORM EDIT DATA SERVIS ══ --}}
<div class="card" style="margin-bottom:1.25rem;" id="card-edit-info">
    <div class="card-header" style="cursor:pointer;display:flex;justify-content:space-between;align-items:center;"
         onclick="toggleEditInfo()">
        <span>✏️ Edit Data Servis</span>
        <span id="edit-info-toggle-icon" style="font-size:0.8rem;color:var(--text-muted);">▼ Tampilkan</span>
    </div>
    <div id="edit-info-body" style="display:none;">
        <div class="card-body">
            <form method="POST" action="{{ route('teknisi.updateInfo', $servis) }}">
                @csrf

                {{-- Tabs --}}
                <div style="display:flex;gap:0.5rem;margin-bottom:1.25rem;border-bottom:1px solid var(--border);padding-bottom:0.6rem;">
                    <button type="button" class="edit-tab active" data-tab="pelanggan" onclick="switchTab(this,'pelanggan')">👤 Info Pelanggan</button>
                    <button type="button" class="edit-tab" data-tab="hp" onclick="switchTab(this,'hp')">📱 Info HP</button>
                    <button type="button" class="edit-tab" data-tab="keluhan" onclick="switchTab(this,'keluhan')">🔧 Keluhan & Detail</button>
                </div>

                {{-- Tab: Info Pelanggan --}}
                <div id="tab-pelanggan" class="edit-tab-content">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Nama Pelanggan *</label>
                            <input type="text" name="nama_pelanggan" value="{{ old('nama_pelanggan', $servis->nama_pelanggan) }}" required>
                        </div>
                        <div class="form-group">
                            <label>No. WhatsApp *</label>
                            <input type="text" name="no_hp_pelanggan" value="{{ old('no_hp_pelanggan', $servis->no_hp_pelanggan) }}" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Alamat</label>
                        <input type="text" name="alamat" value="{{ old('alamat', $servis->alamat) }}">
                    </div>
                </div>

                {{-- Tab: Info HP --}}
                <div id="tab-hp" class="edit-tab-content" style="display:none;">
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Merk HP *</label>
                            <input type="text" name="merk_hp" value="{{ old('merk_hp', $servis->merk_hp) }}" required>
                        </div>
                        <div class="form-group">
                            <label>Model HP *</label>
                            <input type="text" name="model_hp" value="{{ old('model_hp', $servis->model_hp) }}" required>
                        </div>
                        <div class="form-group">
                            <label>Warna</label>
                            <input type="text" name="warna_hp" value="{{ old('warna_hp', $servis->warna_hp) }}">
                        </div>
                        <div class="form-group">
                            <label>IMEI / Serial Number</label>
                            <input type="text" name="imei_sn" value="{{ old('imei_sn', $servis->imei_sn) }}">
                        </div>
                    </div>
                </div>

                {{-- Tab: Keluhan & Detail --}}
                <div id="tab-keluhan" class="edit-tab-content" style="display:none;">
                    <div class="form-group">
                        <label>Keluhan Utama *</label>
                        <textarea name="keluhan" rows="3" required>{{ old('keluhan', $servis->keluhan) }}</textarea>
                    </div>
                    <div class="form-grid">
                        <div class="form-group">
                            <label>Sandi Layar / PIN</label>
                            <input type="text" name="sandi_layar" value="{{ old('sandi_layar', $servis->sandi_layar) }}" placeholder="Kosongkan jika tidak ada">
                        </div>
                        <div class="form-group">
                            <label>Estimasi Biaya (Rp)</label>
                            <input type="number" name="estimasi_biaya" value="{{ old('estimasi_biaya', $servis->estimasi_biaya) }}" min="0" placeholder="0">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Catatan Tambahan</label>
                        <textarea name="catatan" rows="2" placeholder="Catatan penerimaan, kondisi fisik, dll...">{{ old('catatan', $servis->catatan) }}</textarea>
                    </div>
                </div>

                <div style="margin-top:1rem;padding-top:1rem;border-top:1px solid var(--border);">
                    <button type="submit" class="btn btn-primary">💾 Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ══ FORM UPDATE STATUS ══ --}}
<div class="card" style="margin-bottom:1.25rem;border-color:{{ $currentColor }}44;">
    <div class="card-header" style="color:{{ $currentColor }};">
        ⚙️ Update Status Servis
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('teknisi.updateStatus', $servis) }}">
            @csrf

            <div class="form-grid" style="margin-bottom:1rem;">

                {{-- Dropdown status --}}
                <div class="form-group" style="margin:0;">
                    <label>Status Baru *</label>
                    <select name="status" class="status-select" required id="status-select">
                        <option value="">-- Pilih Status --</option>
                        @foreach($allStatus as $val => $opt)
                        <option value="{{ $val }}"
                            {{ $servis->status === $val ? 'selected' : '' }}
                            data-color="{{ $opt['color'] }}">
                            {{ $opt['icon'] }} {{ $opt['label'] }}
                        </option>
                        @endforeach
                    </select>
                </div>

                {{-- Biaya final --}}
                <div class="form-group" style="margin:0;">
                    <label>Biaya Final (Rp)</label>
                    <input type="number" name="biaya_final"
                        value="{{ $servis->biaya_final }}"
                        placeholder="0" min="0">
                </div>
            </div>

            {{-- Garansi --}}
            <div class="form-group">
                <label>Garansi Servis</label>
                <select name="garansi" style="background:var(--surface2);border:1px solid var(--border);border-radius:8px;padding:0.6rem 0.9rem;color:var(--text);font-family:'DM Sans',sans-serif;font-size:0.9rem;width:100%;">
                    <option value="">-- Tidak Ada Garansi --</option>
                    @foreach(['3 hari','7 hari','14 hari','1 bulan','3 bulan','6 bulan'] as $g)
                    <option value="{{ $g }}" {{ $servis->garansi === $g ? 'selected' : '' }}>{{ $g }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Catatan teknisi --}}
            <div class="form-group">
                <label>Catatan Teknisi</label>
                <textarea name="catatan_teknisi" rows="2"
                    placeholder="Catatan perbaikan, komponen yang diganti, dll...">{{ $servis->catatan_teknisi }}</textarea>
            </div>

            {{-- Keterangan update --}}
            <div class="form-group">
                <label>Keterangan Update</label>
                <input type="text" name="keterangan"
                    placeholder="Contoh: LCD sudah diganti, menunggu uji coba...">
            </div>

            <div style="display:flex;gap:0.6rem;align-items:center;flex-wrap:wrap;">
                <button type="submit" class="btn btn-primary">Update Status →</button>

                {{-- Shortcut buttons --}}
                <span style="font-size:0.75rem;color:var(--text-muted);">atau cepat:</span>

                @foreach([
                    ['antri',            '🔢 Antri',      '#e67e22'],
                    ['proses_cek',       '🔍 Cek',        '#3498db'],
                    ['proses_perbaikan', '🔧 Perbaikan',  '#6c63ff'],
                    ['proses',           '⚙️ Proses',     '#9b59b6'],
                    ['selesai',          '✅ Selesai',     '#2ecc71'],
                ] as [$val, $lbl, $clr])
                @if($servis->status !== $val)
                <button type="button"
                    class="btn btn-sm"
                    style="background:{{ $clr }}22;color:{{ $clr }};border:1px solid {{ $clr }}55;"
                    onclick="quickSet('{{ $val }}')">
                    {{ $lbl }}
                </button>
                @endif
                @endforeach
            </div>
        </form>

        {{-- Tombol Nota & WA --}}
        <div class="action-row">
            <a href="{{ route('nota.show', $servis) }}"
               class="btn btn-sm" style="background:var(--surface2);border:1px solid var(--border);">
                📄 Lihat Nota
            </a>
            <a href="{{ $servis->whatsappLink() }}" target="_blank"
               class="btn btn-sm" style="background:#25D366;color:white;">
                📲 Kirim WA Tracking
            </a>
            @if($isSelesai)
            <a href="{{ $servis->whatsappLinkSelesai() }}" target="_blank"
               class="btn btn-sm" style="background:#128C7E;color:white;">
                📲 WA Notif Selesai
            </a>
            @endif
        </div>
    </div>
</div>

{{-- Timeline riwayat --}}
@include('shared.timeline', ['riwayat' => $servis->riwayatStatus])

@endsection

@push('scripts')
<script>
// Quick set: klik tombol shortcut → isi select + submit langsung
function quickSet(val) {
    const sel = document.getElementById('status-select');
    sel.value = val;
    if (confirm('Ubah status ke "' + sel.options[sel.selectedIndex].text.trim() + '"?')) {
        sel.closest('form').submit();
    }
}

// Warnai border select sesuai status yang dipilih
document.getElementById('status-select').addEventListener('change', function() {
    const opt = this.options[this.selectedIndex];
    const color = opt.dataset.color || 'var(--border)';
    this.style.borderColor = color;
});

// Init warna border dari status saat ini
(function(){
    const sel = document.getElementById('status-select');
    const opt = sel.options[sel.selectedIndex];
    if (opt && opt.dataset.color) sel.style.borderColor = opt.dataset.color;
})();

// Toggle form edit info
function toggleEditInfo() {
    const body = document.getElementById('edit-info-body');
    const icon = document.getElementById('edit-info-toggle-icon');
    const visible = body.style.display !== 'none';
    body.style.display = visible ? 'none' : 'block';
    icon.textContent = visible ? '▼ Tampilkan' : '▲ Sembunyikan';
}

// Tab switching
function switchTab(btn, tab) {
    document.querySelectorAll('.edit-tab').forEach(b => b.classList.remove('active'));
    document.querySelectorAll('.edit-tab-content').forEach(el => el.style.display = 'none');
    btn.classList.add('active');
    document.getElementById('tab-' + tab).style.display = 'block';
}

// Buka form edit jika ada validation error dari update-info
@if($errors->any())
toggleEditInfo();
@endif
</script>
@endpush
