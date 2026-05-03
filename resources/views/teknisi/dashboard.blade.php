@extends('layouts.app')
@section('title', 'Dashboard Teknisi – Piksel')

@push('styles')
<style>
/* Filter bar responsif */
.filter-bar { display:flex; gap:0.6rem; flex-wrap:wrap; align-items:center; }
.filter-bar input[type=text] { flex:1; min-width:0; }
.filter-bar select { min-width:0; flex:1; }
.filter-actions { display:flex; gap:0.4rem; }

/* Stats grid responsif */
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
        display:flex;
        flex-wrap:wrap;
        gap:0.35rem;
    }
    .table-wrap td.td-aksi .btn { flex:1; justify-content:center; min-width:80px; }
    .table-wrap td.td-aksi select { width:100%; margin-bottom:0.35rem; }
}
</style>
@endpush

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">🔧 Antrian Servis</h1>
            <p class="page-subtitle">HP yang perlu ditangani</p>
        </div>
    </div>

    {{-- Search & Filter --}}
    <form method="GET" action="{{ route('teknisi.dashboard') }}" style="margin-bottom:1rem;">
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
                <a href="{{ route('teknisi.dashboard') }}" class="btn btn-ghost btn-sm">✕ Reset</a>
                @endif
            </div>
        </div>
    </form>

    @php $statusConfig = \App\Models\ServisHp::$statusConfig; @endphp

    <div class="stats-grid">
        @foreach ($statusConfig as $sKey => $s)
            @php
                $isActive = request('filter_status') === $sKey;
                $filterUrl = route('teknisi.dashboard', array_merge(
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

    {{-- <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:1rem;margin-bottom:1.5rem;">
    <div class="card" style="border-top:3px solid #f1c40f;">
        <div class="card-body" style="text-align:center;">
            <div style="font-size:1.8rem;font-family:'Syne',sans-serif;font-weight:700;">{{ $data->where('status','diterima')->count() }}</div>
            <div style="color:var(--text-muted);font-size:0.82rem;margin-top:4px;">Menunggu</div>
        </div>
    </div>
    <div class="card" style="border-top:3px solid #6c63ff;">
        <div class="card-body" style="text-align:center;">
            <div style="font-size:1.8rem;font-family:'Syne',sans-serif;font-weight:700;">{{ $data->where('status','proses')->count() }}</div>
            <div style="color:var(--text-muted);font-size:0.82rem;margin-top:4px;">Diproses</div>
        </div>
    </div>
    <div class="card" style="border-top:3px solid #2ecc71;">
        <div class="card-body" style="text-align:center;">
            <div style="font-size:1.8rem;font-family:'Syne',sans-serif;font-weight:700;">{{ $data->where('status','selesai')->count() }}</div>
            <div style="color:var(--text-muted);font-size:0.82rem;margin-top:4px;">Selesai</div>
        </div>
    </div>
</div> --}}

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
                        <th>Masuk</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $item)
                        <tr>
                            <td><code style="color:#9b8fff;font-size:0.8rem;">{{ $item->nomor_tiket }}</code></td>
                            <td>
                                <div style="font-weight:500;">{{ $item->nama_pelanggan }}</div>
                                <div style="color:var(--text-muted);font-size:0.78rem;">{{ $item->no_hp_pelanggan }}</div>
                            </td>
                            <td>{{ $item->merk_hp }} {{ $item->model_hp }}</td>
                            <td style="max-width:180px;">
                                <div style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:180px;">
                                    {{ $item->keluhan }}</div>
                            </td>

                            {{-- Badge status --}}
                            <td>
                                <span class="badge {{ $item->status_css_class }}">{{ $item->status_icon }} {{ $item->status_label }}</span>
                            </td>

                            <td style="color:var(--text-muted);font-size:0.8rem;">{{ $item->tanggal_masuk->format('d M') }}
                            </td>

                            {{-- Aksi --}}
                            <td>
                                <div style="display:flex;gap:0.35rem;flex-wrap:wrap;align-items:center;">

                                    {{-- Dropdown ubah status --}}
                                    <form method="POST" action="{{ route('teknisi.updateStatus', $item) }}"
                                        id="form-status-{{ $item->id }}">
                                        @csrf
                                        <select name="status"
                                            onchange="document.getElementById('form-status-{{ $item->id }}').submit()"
                                            style="
                        background:var(--surface2);border:1px solid var(--border);
                        border-radius:7px;padding:4px 8px;font-size:0.78rem;
                        color:var(--text);font-family:'DM Sans',sans-serif;cursor:pointer;
                    ">
                                            @foreach ($statusConfig as $val => $opt)
                                                <option value="{{ $val }}"
                                                    {{ $item->status === $val ? 'selected' : '' }}>
                                                    {{ $opt['icon'] }} {{ $opt['label'] }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </form>

                                    {{-- Nota, Label & WA --}}
                                    <a href="{{ route('nota.show', $item) }}" class="btn btn-sm"
                                        style="background:#2ecc71;color:#0f1a14;">💰 Nota</a>
                                    <a href="{{ route('label.show', $item) }}" class="btn btn-ghost btn-sm" title="Cetak Label Servis">🏷️ Label</a>
                                    <a href="{{ $item->whatsappLinkSelesai() }}" target="_blank" class="btn btn-sm"
                                        style="background:#25D366;color:white;">📲 WA</a>

                                    <a href="{{ route('teknisi.show', $item) }}" class="btn btn-ghost btn-sm">Detail</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align:center;padding:3rem;color:var(--text-muted);">
                                Tidak ada antrian servis saat ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                {{-- <tbody>
            @forelse($data as $item)
                <tr>
                    <td><code style="color:#9b8fff;font-size:0.8rem;">{{ $item->nomor_tiket }}</code></td>
                    <td>
                        <div style="font-weight:500;">{{ $item->nama_pelanggan }}</div>
                        <div style="color:var(--text-muted);font-size:0.78rem;">{{ $item->no_hp_pelanggan }}</div>
                    </td>
                    <td>{{ $item->merk_hp }} {{ $item->model_hp }}</td>
                    <td style="max-width:180px;">
                        <div style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:180px;">{{ $item->keluhan }}</div>
                    </td>
                    <td><span class="badge badge-{{ $item->status }}">{{ $item->status_label }}</span></td>
                    <td style="color:var(--text-muted);font-size:0.8rem;">{{ $item->tanggal_masuk->format('d M') }}</td>
                    <td>
                        <div style="display:flex;gap:0.35rem;flex-wrap:wrap;align-items:center;">
                            @if ($item->status !== 'proses' && $item->status !== 'selesai')
                            <form method="POST" action="{{ route('teknisi.updateStatus', $item) }}">
                                @csrf
                                <input type="hidden" name="status" value="proses">
                                <button class="btn btn-sm" style="background:#6c63ff;color:white;">▶ Proses</button>
                            </form>
                            @endif

                            @if ($item->status === 'proses')
                            <a href="{{ route('teknisi.show', $item) }}" class="btn btn-sm" style="background:#2ecc71;color:#0f1a14;">✓ Selesai</a>
                            @endif

                            @if ($item->status === 'selesai')
                            <a href="{{ route('teknisi.nota-harga', $item) }}" class="btn btn-sm" style="background:#2ecc71;color:#0f1a14;">💰 Nota</a>
                            <a href="{{ $item->whatsappLinkSelesai() }}" target="_blank" class="btn btn-sm" style="background:#25D366;color:white;">📲 WA</a>
                            @endif

                            <a href="{{ route('teknisi.show', $item) }}" class="btn btn-ghost btn-sm">Detail</a>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center;padding:3rem;color:var(--text-muted);">
                        Tidak ada antrian servis saat ini.
                    </td>
                </tr>
            @endforelse
            </tbody> --}}
            </table>
        </div>
    </div>

    {{ $data->links() }}
@endsection
