@extends('layouts.app')
@section('title', 'Dashboard Layanan – Piksel')
@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">📋 Daftar Servis</h1>
        <p class="page-subtitle">Semua HP yang masuk untuk servis</p>
    </div>
    <a href="{{ route('layanan.create') }}" class="btn btn-primary">+ Daftarkan HP</a>
</div>

{{-- Search & Filter --}}
<form method="GET" action="{{ route('layanan.dashboard') }}" style="margin-bottom:1rem;">
    <input type="hidden" name="filter_status" value="{{ request('filter_status') }}">
    <div class="filter-bar">
        <input type="text" name="cari" value="{{ request('cari') }}"
            placeholder="🔍 Cari tiket, nama, HP..."
            style="background:var(--surface2);border:1px solid var(--border);border-radius:8px;padding:0.5rem 0.9rem;color:var(--text);font-size:0.875rem;">

        <select name="filter_waktu" style="background:var(--surface2);border:1px solid var(--border);border-radius:8px;padding:0.5rem 0.75rem;color:var(--text);font-size:0.875rem;cursor:pointer;">
            <option value="">Semua Waktu</option>
            <option value="hari_ini"   {{ request('filter_waktu')=='hari_ini'   ? 'selected' : '' }}>Hari Ini</option>
            <option value="minggu_ini" {{ request('filter_waktu')=='minggu_ini' ? 'selected' : '' }}>Minggu Ini</option>
            <option value="bulan_ini"  {{ request('filter_waktu')=='bulan_ini'  ? 'selected' : '' }}>Bulan Ini</option>
        </select>

        <div class="filter-actions">
            <button type="submit" class="btn btn-primary btn-sm">Cari</button>
            @if(request()->hasAny(['cari','filter_waktu','filter_status']))
            <a href="{{ route('layanan.dashboard') }}" class="btn btn-ghost btn-sm">✕ Reset</a>
            @endif
        </div>
    </div>
</form>

@php $statusConfig = \App\Models\ServisHp::$statusConfig; @endphp

<div class="stats-grid">
    @foreach ($statusConfig as $sKey => $s)
        @php
            $isActive = request('filter_status') === $sKey;
            $filterUrl = route('layanan.dashboard', array_merge(
                request()->except(['filter_status', 'page']),
                $isActive ? [] : ['filter_status' => $sKey]
            ));
        @endphp
        <a href="{{ $filterUrl }}" class="card stat-card" style="
            border-top:3px solid {{ $s['color'] }};
            text-decoration:none;
            {{ $isActive ? "box-shadow:0 0 0 2px {$s['color']}88;background:var(--surface2);" : '' }}
        ">
            <div class="card-body" style="text-align:center;padding:0.85rem 0.5rem;">
                <div style="font-size:1.1rem;margin-bottom:2px;">{{ $s['icon'] }}</div>
                <div style="font-size:1.5rem;font-family:'Syne',sans-serif;font-weight:700;color:{{ $isActive ? $s['color'] : 'var(--text)' }};">
                    {{ $statusCounts[$sKey] ?? 0 }}
                </div>
                <div style="color:var(--text-muted);font-size:0.68rem;margin-top:2px;line-height:1.3;">
                    {{ $s['label'] }}
                </div>
            </div>
        </a>
    @endforeach
</div>

@push('styles')
<style>
.badge-batal { background:rgba(255,71,87,0.12); color:#ff4757; border:1px solid rgba(255,71,87,0.3); }
.modal-overlay { display:none; position:fixed; inset:0; background:rgba(0,0,0,0.7); z-index:999; align-items:center; justify-content:center; }
.modal-overlay.open { display:flex; }
.modal-box { background:var(--surface); border:1px solid var(--border); border-radius:14px; padding:2rem; width:100%; max-width:420px; margin:1rem; }
.modal-title { font-family:'Syne',sans-serif; font-size:1.1rem; font-weight:700; margin-bottom:0.5rem; }
.modal-sub { color:var(--text-muted); font-size:0.85rem; margin-bottom:1.25rem; }
.modal-danger { border-color: rgba(255,71,87,0.3); }

/* Filter bar responsif */
.filter-bar { display:flex; gap:0.6rem; flex-wrap:wrap; align-items:center; }
.filter-bar input[type=text] { flex:1; min-width:0; }
.filter-bar select { min-width:0; flex:1; }
.filter-actions { display:flex; gap:0.4rem; }

/* Stats grid */
.stats-grid {
    display:grid;
    grid-template-columns:repeat(5,1fr);
    gap:0.75rem;
    margin-bottom:1.5rem;
}
@media(max-width:900px) { .stats-grid { grid-template-columns:repeat(3,1fr); } }
@media(max-width:560px) { .stats-grid { grid-template-columns:repeat(2,1fr); } }
.stat-card { cursor:pointer; transition:transform .15s,box-shadow .15s; }
.stat-card:hover { transform:translateY(-2px); filter:brightness(1.08); }

/* Tabel → card di mobile */
@media(max-width:700px) {
    .filter-bar { flex-direction:column; }
    .filter-bar input[type=text],
    .filter-bar select { width:100%; flex:none; }
    .filter-actions { width:100%; }
    .filter-actions .btn { flex:1; text-align:center; justify-content:center; }

    .table-wrap { overflow-x:visible; }
    .table-wrap table thead { display:none; }
    .table-wrap table, .table-wrap tbody { display:block; }
    .table-wrap tr {
        display:block;
        background:var(--surface2);
        border:1px solid var(--border);
        border-radius:10px;
        margin-bottom:0.75rem;
        padding:0.75rem;
    }
    .table-wrap tr:last-child { border-bottom:1px solid var(--border); }
    .table-wrap td {
        display:flex;
        justify-content:space-between;
        align-items:flex-start;
        padding:0.28rem 0;
        border:none;
        font-size:0.875rem;
        gap:0.5rem;
    }
    .table-wrap td + td { border-top:1px solid rgba(255,255,255,0.04); }
    .table-wrap td::before {
        content:attr(data-label);
        font-size:0.7rem;
        color:var(--text-muted);
        font-weight:600;
        text-transform:uppercase;
        letter-spacing:0.3px;
        flex-shrink:0;
        min-width:72px;
        padding-top:2px;
    }
    .table-wrap td.td-aksi {
        flex-direction:column;
        align-items:stretch;
        padding-top:0.5rem;
        margin-top:0.25rem;
        border-top:1px solid rgba(255,255,255,0.06) !important;
    }
    .table-wrap td.td-aksi::before { content:none; }
    .table-wrap td.td-aksi > div {
        display:grid;
        grid-template-columns:1fr 1fr;
        gap:0.35rem;
    }
    .table-wrap td.td-aksi .btn { justify-content:center; }
}
</style>
@endpush

<div class="card">
    <div class="card-header">Total: {{ $data->total() }} unit</div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No. Tiket</th>
                    <th>Pelanggan</th>
                    <th>HP</th>
                    <th>Keluhan</th>
                    <th>Status</th>
                    <th>Tgl Masuk</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($data as $item)
                <tr style="{{ $item->dibatalkan ? 'opacity:0.55;' : '' }}">
                    <td data-label="Tiket"><code style="color:#9b8fff;font-size:0.8rem;">{{ $item->nomor_tiket }}</code></td>
                    <td data-label="Pelanggan">
                        <div>
                            <div style="font-weight:500;">{{ $item->nama_pelanggan }}</div>
                            <div style="color:var(--text-muted);font-size:0.78rem;">{{ $item->no_hp_pelanggan }}</div>
                        </div>
                    </td>
                    <td data-label="HP">
                        <div>
                            <div>{{ $item->merk_hp }} {{ $item->model_hp }}</div>
                            @if($item->warna_hp)<div style="color:var(--text-muted);font-size:0.78rem;">{{ $item->warna_hp }}</div>@endif
                        </div>
                    </td>
                    <td data-label="Keluhan" style="max-width:180px;">
                        <div style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:180px;">{{ $item->keluhan }}</div>
                    </td>
                    <td data-label="Status">
                        <span class="badge {{ $item->status_css_class }}">
                            {{ $item->status_icon }} {{ $item->status_label }}
                        </span>
                    </td>
                    <td data-label="Tgl Masuk" style="color:var(--text-muted);font-size:0.8rem;">{{ $item->tanggal_masuk->format('d M Y') }}</td>
                    <td class="td-aksi">
                        <div style="display:flex;gap:0.35rem;flex-wrap:wrap;">
                            <a href="{{ route('nota.show', $item) }}" class="btn btn-ghost btn-sm" title="Nota Order">📄 Nota</a>
                            <a href="{{ route('label.show', $item) }}" class="btn btn-ghost btn-sm" title="Cetak Label Servis">🏷️ Label</a>

                            @if($item->status === 'selesai' && !$item->dibatalkan)
                            <a href="{{ route('nota.show', $item) }}" class="btn btn-sm" style="background:#2ecc71;color:#0f1a14;" title="Nota Harga">💰 Lunas</a>
                            @endif

                            @if(!$item->dibatalkan)
                            <a href="{{ $item->whatsappLink() }}" target="_blank" class="btn btn-sm" style="background:#25D366;color:white;" title="Kirim WA">📲 WA</a>
                            @endif

                            <a href="{{ route('layanan.show', $item) }}" class="btn btn-ghost btn-sm">Detail</a>

                            @if(!$item->dibatalkan && $item->status !== 'selesai')
                            <button onclick="openBatal('{{ $item->id }}','{{ $item->nomor_tiket }}')" class="btn btn-sm" style="background:#ff6348;color:white;">✕ Batal</button>
                            @endif

                            <button onclick="openHapus('{{ $item->id }}','{{ $item->nomor_tiket }}')" class="btn btn-sm" style="background:rgba(255,71,87,0.08);border:1px solid rgba(255,71,87,0.3);color:#ff4757;" title="Hapus">🗑</button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center;padding:3rem;color:var(--text-muted);">
                        Belum ada HP yang didaftarkan. <a href="{{ route('layanan.create') }}" style="color:var(--accent);">Daftarkan sekarang →</a>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

{{ $data->links() }}

<!-- Modal Batal Order -->
<div class="modal-overlay" id="modal-batal">
    <div class="modal-box">
        <div class="modal-title">✕ Batalkan Order</div>
        <p class="modal-sub">Tiket: <code id="modal-tiket" style="color:#9b8fff;"></code></p>
        <form method="POST" id="form-batal">
            @csrf
            <div class="form-group">
                <label>Alasan Pembatalan *</label>
                <textarea name="alasan_batal" rows="3" placeholder="Contoh: Pelanggan membatalkan, HP sudah dibawa ke tempat lain, dll..." required></textarea>
            </div>
            <div style="display:flex;gap:0.6rem;margin-top:0.5rem;">
                <button type="submit" class="btn btn-danger">Batalkan Order</button>
                <button type="button" onclick="closeBatal()" class="btn btn-ghost">Tutup</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Hapus Data -->
<div class="modal-overlay modal-danger" id="modal-hapus">
    <div class="modal-box" style="border-color:rgba(255,71,87,0.3);">
        <div class="modal-title" style="color:#ff4757;">🗑 Hapus Data Servis</div>
        <p class="modal-sub">Tiket: <code id="modal-hapus-tiket" style="color:#9b8fff;"></code></p>
        <p style="font-size:0.85rem;color:#ff4757;margin-bottom:1rem;">⚠️ Tindakan ini tidak dapat dibatalkan! Data akan dihapus permanen.</p>
        <form method="POST" id="form-hapus">
            @csrf
            @method('DELETE')
            <div style="display:flex;gap:0.6rem;margin-top:0.5rem;">
                <button type="submit" class="btn btn-sm" style="background:#ff4757;color:white;">Ya, Hapus Permanen</button>
                <button type="button" onclick="closeHapus()" class="btn btn-ghost">Batal</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function openBatal(id, tiket) {
    document.getElementById('modal-tiket').textContent = tiket;
    document.getElementById('form-batal').action = '/layanan/' + id + '/batal';
    document.getElementById('modal-batal').classList.add('open');
}
function closeBatal() {
    document.getElementById('modal-batal').classList.remove('open');
}
document.getElementById('modal-batal').addEventListener('click', function(e) {
    if (e.target === this) closeBatal();
});

function openHapus(id, tiket) {
    document.getElementById('modal-hapus-tiket').textContent = tiket;
    document.getElementById('form-hapus').action = '/layanan/' + id;
    document.getElementById('modal-hapus').classList.add('open');
}
function closeHapus() {
    document.getElementById('modal-hapus').classList.remove('open');
}
document.getElementById('modal-hapus').addEventListener('click', function(e) {
    if (e.target === this) closeHapus();
});
</script>
@endpush

@endsection
