@extends('layouts.app')
@section('title', 'Daftarkan HP – ServisKu')

@push('styles')
<style>
/* ── Section wrapper ─────────────────────────────────── */
.section-block {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 12px;
    margin-bottom: 1.25rem;
    overflow: hidden;
}
.section-head {
    display: flex;
    align-items: center;
    gap: 0.6rem;
    padding: 0.85rem 1.25rem;
    border-bottom: 1px solid var(--border);
    background: var(--surface2);
}
.section-head .s-icon { font-size: 1rem; }
.section-head .s-title {
    font-size: 0.78rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    color: var(--text-muted);
}
.section-body { padding: 1.25rem; }

/* ── Checkbox grid ───────────────────────────────────── */
.check-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
    gap: 0.5rem;
}
.check-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.55rem 0.75rem;
    border: 1px solid var(--border);
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.15s;
    user-select: none;
}
.check-item:hover { border-color: var(--accent); background: rgba(108,99,255,0.06); }
.check-item input[type="checkbox"] { display: none; }
.check-item .check-box {
    width: 17px; height: 17px;
    border: 2px solid var(--border);
    border-radius: 4px;
    flex-shrink: 0;
    display: flex; align-items: center; justify-content: center;
    font-size: 10px;
    transition: all 0.15s;
}
.check-item input:checked ~ .check-box {
    background: var(--accent);
    border-color: var(--accent);
    color: white;
}
.check-item input:checked ~ .check-box::after { content: '✓'; }
.check-item input:checked ~ .check-label { color: var(--text); font-weight: 500; }
.check-label { font-size: 0.85rem; color: var(--text-muted); }

/* ── Kondisi grid ────────────────────────────────────── */
.kondisi-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 0.5rem;
}
.kondisi-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0.5rem 0.75rem;
    border: 1px solid var(--border);
    border-radius: 8px;
    gap: 0.5rem;
}
.kondisi-label { font-size: 0.82rem; color: var(--text); flex: 1; }
.kondisi-toggle {
    display: flex;
    gap: 0.3rem;
}
.kondisi-btn {
    padding: 3px 10px;
    border-radius: 5px;
    font-size: 0.72rem;
    font-weight: 600;
    cursor: pointer;
    border: 1px solid var(--border);
    background: transparent;
    color: var(--text-muted);
    transition: all 0.15s;
    font-family: 'DM Sans', sans-serif;
}
.kondisi-btn:hover { opacity: 0.8; }
.kondisi-btn.normal.active  { background: rgba(46,204,113,0.2); border-color: #2ecc71; color: #2ecc71; }
.kondisi-btn.abnormal.active { background: rgba(255,71,87,0.2); border-color: #ff4757; color: #ff4757; }
input.kondisi-val { display: none; }

/* ── Teknisi multi-check ─────────────────────────────── */
.teknisi-check {
    display: flex;
    align-items: center;
    gap: 0.6rem;
    padding: 0.65rem 0.9rem;
    border: 1px solid var(--border);
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.15s;
}
.teknisi-check:hover { border-color: var(--accent); }
.teknisi-check input { accent-color: var(--accent); width: 16px; height: 16px; cursor: pointer; }
.teknisi-check .tek-name { font-size: 0.875rem; font-weight: 500; }
.teknisi-check .tek-role { font-size: 0.75rem; color: var(--text-muted); }

/* ── Misc ────────────────────────────────────────────── */
.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
.form-row-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem; }
.input-icon-wrap { position: relative; }
.input-icon-wrap .icon { position: absolute; left: 0.85rem; top: 50%; transform: translateY(-50%); font-size: 0.9rem; pointer-events: none; }
.input-icon-wrap input { padding-left: 2.25rem; }
.sticky-footer {
    position: sticky;
    bottom: 0;
    background: var(--bg);
    border-top: 1px solid var(--border);
    padding: 1rem 0;
    margin-top: 1.5rem;
    display: flex;
    gap: 0.75rem;
    align-items: center;
}

@media(max-width:640px) {
    .form-row, .form-row-3 { grid-template-columns: 1fr; }
    .check-grid { grid-template-columns: 1fr 1fr; }
    .kondisi-grid { grid-template-columns: 1fr; }
}
</style>
@endpush

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">➕ Daftarkan HP Baru</h1>
        <p class="page-subtitle">Isi formulir penerimaan servis HP secara lengkap</p>
    </div>
    <a href="{{ route('layanan.dashboard') }}" class="btn btn-ghost">← Kembali</a>
</div>

<form method="POST" action="{{ route('layanan.store') }}" id="form-servis">
@csrf

{{-- ① DATA PELANGGAN ──────────────────────────────────────────────── --}}
<div class="section-block">
    <div class="section-head">
        <span class="s-icon">👤</span>
        <span class="s-title">Data Pelanggan</span>
    </div>
    <div class="section-body">
        <div class="form-row" style="margin-bottom:1rem;">
            <div class="form-group" style="margin:0;">
                <label>Nama Customer *</label>
                <input type="text" name="nama_pelanggan" value="{{ old('nama_pelanggan') }}" placeholder="Nama lengkap pelanggan" required>
                @error('nama_pelanggan')<p class="form-error">{{ $message }}</p>@enderror
            </div>
            <div class="form-group" style="margin:0;">
                <label>Nomor WhatsApp / HP *</label>
                <div class="input-icon-wrap">
                    <span class="icon">📱</span>
                    <input type="text" name="no_hp_pelanggan" value="{{ old('no_hp_pelanggan') }}" placeholder="08xxxxxxxxxx" required>
                </div>
                <p style="font-size:0.72rem;color:var(--text-muted);margin-top:3px;">⚡ Link tracking akan dikirim ke nomor ini</p>
                @error('no_hp_pelanggan')<p class="form-error">{{ $message }}</p>@enderror
            </div>
        </div>
        <div class="form-group" style="margin:0;">
            <label>Alamat</label>
            <input type="text" name="alamat" value="{{ old('alamat') }}" placeholder="Jl. Contoh No.1, Kelurahan, Kecamatan, Kota">
        </div>
    </div>
</div>

{{-- ② DATA HP ────────────────────────────────────────────────────── --}}
<div class="section-block">
    <div class="section-head">
        <span class="s-icon">📱</span>
        <span class="s-title">Identitas HP</span>
    </div>
    <div class="section-body">
        <div class="form-row" style="margin-bottom:1rem;">
            <div class="form-group" style="margin:0;">
                <label>Merk *</label>
                <input type="text" name="merk_hp" value="{{ old('merk_hp') }}" placeholder="Samsung, Xiaomi, iPhone, dll" required>
                @error('merk_hp')<p class="form-error">{{ $message }}</p>@enderror
            </div>
            <div class="form-group" style="margin:0;">
                <label>Tipe / Model *</label>
                <input type="text" name="model_hp" value="{{ old('model_hp') }}" placeholder="Galaxy A53, Redmi Note 12, dll" required>
                @error('model_hp')<p class="form-error">{{ $message }}</p>@enderror
            </div>
        </div>
        <div class="form-row">
            <div class="form-group" style="margin:0;">
                <label>IMEI / Serial Number</label>
                <input type="text" name="imei_sn" value="{{ old('imei_sn') }}" placeholder="15–17 digit IMEI atau SN">
            </div>
            <div class="form-group" style="margin:0;">
                <label>Warna</label>
                <input type="text" name="warna_hp" value="{{ old('warna_hp') }}" placeholder="Hitam, Putih, Biru, dll">
            </div>
        </div>
    </div>
</div>

{{-- ③ KELENGKAPAN ─────────────────────────────────────────────────── --}}
<div class="section-block">
    <div class="section-head">
        <span class="s-icon">📦</span>
        <span class="s-title">Kelengkapan HP</span>
    </div>
    <div class="section-body">
        <div class="check-grid" style="margin-bottom:0.85rem;">
            @foreach(\App\Models\ServisHp::$daftarKelengkapan as $key => $label)
            <label class="check-item">
                <input type="checkbox" name="kelengkapan[]" value="{{ $key }}"
                    {{ in_array($key, old('kelengkapan', [])) ? 'checked' : '' }}>
                <span class="check-box"></span>
                <span class="check-label">{{ $label }}</span>
            </label>
            @endforeach
        </div>
        <div class="form-group" style="margin:0;">
            <label>Kelengkapan Lain</label>
            <input type="text" name="kelengkapan_lain" value="{{ old('kelengkapan_lain') }}" placeholder="Contoh: headset, powerbank, dll">
        </div>
    </div>
</div>

{{-- ④ KELUHAN & RIWAYAT ───────────────────────────────────────────── --}}
<div class="section-block">
    <div class="section-head">
        <span class="s-icon">🔧</span>
        <span class="s-title">Keluhan & Riwayat Kerusakan</span>
    </div>
    <div class="section-body">
        <div class="form-group">
            <label>Keluhan Utama *</label>
            <textarea name="keluhan" rows="3" placeholder="Deskripsikan keluhan utama pelanggan secara detail..." required>{{ old('keluhan') }}</textarea>
            @error('keluhan')<p class="form-error">{{ $message }}</p>@enderror
        </div>
        <label style="font-size:0.82rem;color:var(--text-muted);display:block;margin-bottom:0.5rem;">Riwayat Kerusakan</label>
        <div class="check-grid" style="margin-bottom:0.85rem;">
            @foreach(\App\Models\ServisHp::$daftarRiwayat as $key => $label)
            <label class="check-item">
                <input type="checkbox" name="riwayat_kerusakan[]" value="{{ $key }}"
                    {{ in_array($key, old('riwayat_kerusakan', [])) ? 'checked' : '' }}>
                <span class="check-box"></span>
                <span class="check-label">{{ $label }}</span>
            </label>
            @endforeach
        </div>
        <div class="form-group" style="margin:0;">
            <label>Riwayat Kerusakan Lain</label>
            <input type="text" name="riwayat_kerusakan_lain" value="{{ old('riwayat_kerusakan_lain') }}" placeholder="Contoh: pernah dimodifikasi, dll">
        </div>
    </div>
</div>

{{-- ⑤ SANDI & BIAYA ──────────────────────────────────────────────── --}}
<div class="section-block">
    <div class="section-head">
        <span class="s-icon">💰</span>
        <span class="s-title">Sandi Layar & Biaya</span>
    </div>
    <div class="section-body">
        <div class="form-row">
            <div class="form-group" style="margin:0;">
                <label>Sandi / PIN Layar</label>
                <input type="text" name="sandi_layar" value="{{ old('sandi_layar') }}" placeholder="Contoh: 1234 / pola / tidak ada">
            </div>
            <div class="form-group" style="margin:0;">
                <label>Estimasi Biaya Servis (Rp)</label>
                <input type="number" name="estimasi_biaya" value="{{ old('estimasi_biaya') }}" placeholder="0" min="0">
            </div>
        </div>
        {{-- <div class="form-group" style="margin-top:1rem;margin-bottom:0;">
            <label>Garansi Servis</label>
            <input type="text" name="garansi" value="{{ old('garansi') }}" placeholder="Contoh: 7 hari, 1 bulan, tidak ada garansi">
        </div> --}}
    </div>
</div>

{{-- ⑥ TEKNISI ─────────────────────────────────────────────────────── --}}
@if($teknisiList->count() > 0)
<div class="section-block">
    <div class="section-head">
        <span class="s-icon">👨‍🔧</span>
        <span class="s-title">Penugasan Teknisi</span>
    </div>
    <div class="section-body">
        <div style="display:flex;flex-wrap:wrap;gap:0.6rem;">
            @foreach($teknisiList as $tek)
            <label class="teknisi-check">
                <input type="checkbox" name="teknisi_ids[]" value="{{ $tek->id }}"
                    {{ in_array($tek->id, old('teknisi_ids', [])) ? 'checked' : '' }}>
                <div>
                    <div class="tek-name">{{ $tek->name }}</div>
                    <div class="tek-role">Teknisi</div>
                </div>
            </label>
            @endforeach
        </div>
    </div>
</div>
@endif

{{-- ⑦ KONDISI HP ──────────────────────────────────────────────────── --}}
<div class="section-block">
    <div class="section-head">
        <span class="s-icon">🔍</span>
        <span class="s-title">Kondisi HP Sebelum Servis</span>
    </div>
    <div class="section-body">
        <p style="font-size:0.8rem;color:var(--text-muted);margin-bottom:1rem;">Tandai setiap komponen sebagai <span style="color:#2ecc71;font-weight:600;">Normal</span> atau <span style="color:#ff4757;font-weight:600;">Abnormal</span>.</p>
        <div class="kondisi-grid">
            @foreach(\App\Models\ServisHp::$daftarKondisi as $key => $label)
            <div class="kondisi-row" id="row-{{ $key }}">
                <span class="kondisi-label">{{ $label }}</span>
                <div class="kondisi-toggle">
                    <button type="button" class="kondisi-btn normal"
                        onclick="setKondisi('{{ $key }}','normal')"
                        id="btn-normal-{{ $key }}">Normal</button>
                    <button type="button" class="kondisi-btn abnormal"
                        onclick="setKondisi('{{ $key }}','abnormal')"
                        id="btn-abnormal-{{ $key }}">Abnormal</button>
                </div>
                <input type="hidden" name="kondisi_hp[{{ $key }}]" class="kondisi-val"
                    id="val-{{ $key }}" value="{{ old('kondisi_hp.'.$key, '') }}">
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- ⑧ CATATAN ──────────────────────────────────────────────────────── --}}
<div class="section-block">
    <div class="section-head">
        <span class="s-icon">📝</span>
        <span class="s-title">Catatan Tambahan</span>
    </div>
    <div class="section-body">
        <div class="form-group" style="margin:0;">
            <label>Catatan</label>
            <textarea name="catatan" rows="3" placeholder="Catatan khusus, permintaan pelanggan, dll...">{{ old('catatan') }}</textarea>
        </div>
    </div>
</div>

{{-- SUBMIT ───────────────────────────────────────────────────────────── --}}
<div class="sticky-footer">
    <button type="submit" class="btn btn-primary" style="padding:0.65rem 2rem;font-size:0.95rem;">
        Daftarkan HP & Cetak Nota →
    </button>
    <a href="{{ route('layanan.dashboard') }}" class="btn btn-ghost">Batal</a>
    <span style="margin-left:auto;font-size:0.78rem;color:var(--text-muted);" id="kondisi-counter">
        Kondisi: 0 / {{ count(\App\Models\ServisHp::$daftarKondisi) }} terisi
    </span>
</div>

</form>
@endsection

@push('scripts')
<script>
// Restore old kondisi values on validation error
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.kondisi-val').forEach(function(input) {
        if (input.value) {
            var key = input.id.replace('val-', '');
            setKondisi(key, input.value, false);
        }
    });
    updateKondisiCounter();
});

function setKondisi(key, val, updateInput = true) {
    var btnN = document.getElementById('btn-normal-' + key);
    var btnA = document.getElementById('btn-abnormal-' + key);
    var inp  = document.getElementById('val-' + key);
    var row  = document.getElementById('row-' + key);

    btnN.classList.toggle('active', val === 'normal');
    btnA.classList.toggle('active', val === 'abnormal');

    if (updateInput) {
        // toggle: klik lagi pada yang aktif = reset
        if (inp.value === val) {
            inp.value = '';
            btnN.classList.remove('active');
            btnA.classList.remove('active');
            row.style.borderColor = '';
        } else {
            inp.value = val;
            row.style.borderColor = val === 'normal' ? '#2ecc71' : '#ff4757';
        }
    } else {
        if (val) row.style.borderColor = val === 'normal' ? '#2ecc71' : '#ff4757';
    }
    updateKondisiCounter();
}

function updateKondisiCounter() {
    var filled = document.querySelectorAll('.kondisi-val[value]:not([value=""])').length;
    var total  = document.querySelectorAll('.kondisi-val').length;
    document.getElementById('kondisi-counter').textContent =
        'Kondisi: ' + filled + ' / ' + total + ' terisi';
}
</script>
@endpush
