@extends('layouts.app')

@section('title', 'Detail Servis – Teknisi')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">🔧 Detail Servis</h1>
        <p class="page-subtitle">Tiket: <code style="color:#9b8fff;">{{ $servis->nomor_tiket }}</code></p>
    </div>
    <a href="{{ route('teknisi.dashboard') }}" class="btn btn-ghost">← Kembali</a>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.25rem;margin-bottom:1.25rem;">
    <div class="card">
        <div class="card-header">Informasi Pelanggan</div>
        <div class="card-body">
            @include('_partials.info-row', ['label' => 'Nama', 'value' => $servis->nama_pelanggan])
            @include('_partials.info-row', ['label' => 'No. HP', 'value' => $servis->no_hp_pelanggan])
        </div>
    </div>
    <div class="card">
        <div class="card-header">Informasi HP</div>
        <div class="card-body">
            @include('_partials.info-row', ['label' => 'Merk', 'value' => $servis->merk_hp])
            @include('_partials.info-row', ['label' => 'Model', 'value' => $servis->model_hp])
            @include('_partials.info-row', ['label' => 'Warna', 'value' => $servis->warna_hp ?? '-'])
            @include('_partials.info-row', ['label' => 'Status', 'value' => ''])
            <span class="badge badge-{{ $servis->status }}">{{ $servis->status_label }}</span>
        </div>
    </div>
</div>

<div class="card" style="margin-bottom:1.25rem;">
    <div class="card-header">Keluhan Pelanggan</div>
    <div class="card-body">
        <p style="font-size:0.9rem;line-height:1.6;">{{ $servis->keluhan }}</p>
    </div>
</div>

{{-- Form Update Status --}}
@if($servis->status !== 'selesai')
<div class="card" style="margin-bottom:1.25rem;border-color:#6c63ff55;">
    <div class="card-header" style="color:#9b8fff;">⚙️ Update Status Servis</div>
    <div class="card-body">
        <form method="POST" action="{{ route('teknisi.updateStatus', $servis) }}">
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label>Status Baru *</label>
                    <select name="status" required>
                        <option value="">-- Pilih Status --</option>
                        @if($servis->status === 'diterima')
                            <option value="proses">▶ Sedang Diproses</option>
                        @endif
                        @if(in_array($servis->status, ['diterima', 'proses']))
                            <option value="selesai">✓ Selesai</option>
                        @endif
                    </select>
                </div>
                <div class="form-group">
                    <label>Biaya Final (Rp)</label>
                    <input type="number" name="biaya_final" value="{{ $servis->biaya_final }}" placeholder="0" min="0">
                </div>
            </div>
            <div class="form-group">
                <label>Catatan Teknisi</label>
                <textarea name="catatan_teknisi" rows="2" placeholder="Catatan perbaikan, komponen yang diganti, dll...">{{ $servis->catatan_teknisi }}</textarea>
            </div>
            <div class="form-group">
                <label>Keterangan Update</label>
                <input type="text" name="keterangan" placeholder="Contoh: LCD sudah diganti, menunggu uji coba...">
            </div>
            <button type="submit" class="btn btn-primary">Update Status →</button>
        </form>
    </div>
</div>
@else
<div class="card" style="margin-bottom:1.25rem;border-color:#2ecc7155;">
    <div class="card-body" style="text-align:center;padding:1.5rem;color:#2ecc71;">
        ✅ Servis ini telah <strong>selesai</strong> pada {{ $servis->tanggal_selesai->format('d M Y H:i') }}.
        @if($servis->biaya_final)
            <div style="margin-top:0.5rem;font-size:1.1rem;font-weight:600;">
                Biaya: Rp {{ number_format($servis->biaya_final, 0, ',', '.') }}
            </div>
        @endif
    </div>
</div>
@endif

{{-- Timeline --}}
@include('_partials.timeline', ['riwayat' => $servis->riwayatStatus])

@endsection
