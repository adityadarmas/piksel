@extends('layouts.app')

@section('title', 'Dashboard Layanan – ServisKu')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">📋 Daftar Servis</h1>
        <p class="page-subtitle">Semua HP yang masuk untuk servis</p>
    </div>
    <a href="{{ route('layanan.create') }}" class="btn btn-primary">+ Daftarkan HP</a>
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
                    <th>Tgl Masuk</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($data as $item)
                <tr>
                    <td>
                        <code style="color:#9b8fff;font-size:0.8rem;">{{ $item->nomor_tiket }}</code>
                    </td>
                    <td>
                        <div style="font-weight:500;">{{ $item->nama_pelanggan }}</div>
                        <div style="color:var(--text-muted);font-size:0.78rem;">{{ $item->no_hp_pelanggan }}</div>
                    </td>
                    <td>
                        <div>{{ $item->merk_hp }} {{ $item->model_hp }}</div>
                        @if($item->warna_hp)<div style="color:var(--text-muted);font-size:0.78rem;">{{ $item->warna_hp }}</div>@endif
                    </td>
                    <td style="max-width:200px;">
                        <div style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:200px;">
                            {{ $item->keluhan }}
                        </div>
                    </td>
                    <td><span class="badge badge-{{ $item->status }}">{{ $item->status_label }}</span></td>
                    <td style="color:var(--text-muted);font-size:0.8rem;">{{ $item->tanggal_masuk->format('d M Y') }}</td>
                    <td>
                        <div style="display:flex;gap:0.4rem;flex-wrap:wrap;">
                            <a href="{{ route('layanan.show', $item) }}" class="btn btn-ghost btn-sm">Detail</a>
                            <form method="POST" action="{{ route('layanan.destroy', $item) }}"
                                  onsubmit="return confirm('Hapus data ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm">Hapus</button>
                            </form>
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
@endsection
