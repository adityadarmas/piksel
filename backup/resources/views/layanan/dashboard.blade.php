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

@push('styles')
<style>
.badge-batal { background:rgba(255,71,87,0.12); color:#ff4757; border:1px solid rgba(255,71,87,0.3); }
.modal-overlay { display:none; position:fixed; inset:0; background:rgba(0,0,0,0.7); z-index:999; align-items:center; justify-content:center; }
.modal-overlay.open { display:flex; }
.modal-box { background:var(--surface); border:1px solid var(--border); border-radius:14px; padding:2rem; width:100%; max-width:420px; }
.modal-title { font-family:'Syne',sans-serif; font-size:1.1rem; font-weight:700; margin-bottom:0.5rem; }
.modal-sub { color:var(--text-muted); font-size:0.85rem; margin-bottom:1.25rem; }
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
                <tr style="{{ $item->dibatalkan ? 'opacity:0.5;' : '' }}">
                    <td><code style="color:#9b8fff;font-size:0.8rem;">{{ $item->nomor_tiket }}</code></td>
                    <td>
                        <div style="font-weight:500;">{{ $item->nama_pelanggan }}</div>
                        <div style="color:var(--text-muted);font-size:0.78rem;">{{ $item->no_hp_pelanggan }}</div>
                    </td>
                    <td>
                        <div>{{ $item->merk_hp }} {{ $item->model_hp }}</div>
                        @if($item->warna_hp)<div style="color:var(--text-muted);font-size:0.78rem;">{{ $item->warna_hp }}</div>@endif
                    </td>
                    <td style="max-width:180px;">
                        <div style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:180px;">{{ $item->keluhan }}</div>
                    </td>
                    <td>
                        <span class="badge badge-{{ $item->dibatalkan ? 'batal' : $item->status }}">
                            {{ $item->status_label }}
                        </span>
                    </td>
                    <td style="color:var(--text-muted);font-size:0.8rem;">{{ $item->tanggal_masuk->format('d M Y') }}</td>
                    <td>
                        <div style="display:flex;gap:0.35rem;flex-wrap:wrap;">
                            <!-- Nota Order -->
                            <a href="{{ route('layanan.nota-order', $item) }}" class="btn btn-ghost btn-sm" title="Nota Order">📄</a>

                            <!-- Nota Harga (hanya jika selesai) -->
                            @if($item->status === 'selesai' && !$item->dibatalkan)
                            <a href="{{ route('layanan.nota-harga', $item) }}" class="btn btn-sm" style="background:#2ecc71;color:#0f1a14;" title="Nota Harga">💰</a>
                            @endif

                            <!-- Kirim WA -->
                            @if(!$item->dibatalkan)
                            <a href="{{ $item->whatsappLink() }}" target="_blank" class="btn btn-sm" style="background:#25D366;color:white;" title="Kirim WA">📲</a>
                            @endif

                            <!-- Detail -->
                            <a href="{{ route('layanan.show', $item) }}" class="btn btn-ghost btn-sm">Detail</a>

                            <!-- Batal (hanya jika belum selesai/batal) -->
                            @if(!$item->dibatalkan && $item->status !== 'selesai')
                            <button onclick="openBatal('{{ $item->id }}','{{ $item->nomor_tiket }}')" class="btn btn-sm" style="background:#ff6348;color:white;">✕ Batal</button>
                            @endif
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
</script>
@endpush

@endsection
