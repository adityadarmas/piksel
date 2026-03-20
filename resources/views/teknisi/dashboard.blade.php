@extends('layouts.app')

@section('title', 'Dashboard Teknisi – ServisKu')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">🔧 Antrian Servis</h1>
        <p class="page-subtitle">HP yang perlu ditangani</p>
    </div>
</div>

{{-- Stats --}}
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:1rem;margin-bottom:1.5rem;">
    @php
        $counts = $data->groupBy('status');
    @endphp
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
</div>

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
                    <th>Proses</th>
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
                        <div style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:180px;">{{ $item->keluhan }}</div>
                    </td>
                    <td><span class="badge badge-{{ $item->status }}">{{ $item->status_label }}</span></td>
                    <td style="color:var(--text-muted);font-size:0.8rem;">{{ $item->tanggal_masuk->format('d M') }}</td>
                    <td>
                        <div style="display:flex;gap:0.35rem;flex-wrap:wrap;align-items:center;">
                            @if($item->status !== 'proses' && $item->status !== 'selesai')
                            <form method="POST" action="{{ route('teknisi.updateStatus', $item) }}">
                                @csrf
                                <input type="hidden" name="status" value="proses">
                                <input type="hidden" name="keterangan" value="HP mulai diproses oleh teknisi.">
                                <button class="btn btn-sm" style="background:#6c63ff;color:white;">▶ Proses</button>
                            </form>
                            @endif

                            @if($item->status === 'proses')
                            <form method="POST" action="{{ route('teknisi.updateStatus', $item) }}">
                                @csrf
                                <input type="hidden" name="status" value="selesai">
                                <input type="hidden" name="keterangan" value="Perbaikan selesai. HP siap diambil.">
                                <button class="btn btn-sm" style="background:#2ecc71;color:#0f1a14;">✓ Selesai</button>
                            </form>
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
            </tbody>
        </table>
    </div>
</div>

{{ $data->links() }}
@endsection
