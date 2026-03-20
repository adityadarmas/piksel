@extends('layouts.app')

@section('title', 'Detail Servis – ServisKu')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Detail Servis</h1>
        <p class="page-subtitle">Tiket: <code style="color:#9b8fff;">{{ $servis->nomor_tiket }}</code></p>
    </div>
    <a href="{{ route('layanan.dashboard') }}" class="btn btn-ghost">← Kembali</a>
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
        </div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.25rem;margin-bottom:1.25rem;">
    <div class="card">
        <div class="card-header">Status & Biaya</div>
        <div class="card-body">
            <div style="margin-bottom:0.75rem;">
                <span style="font-size:0.8rem;color:var(--text-muted);">Status</span>
                <div style="margin-top:4px;"><span class="badge badge-{{ $servis->status }}">{{ $servis->status_label }}</span></div>
            </div>
            @include('_partials.info-row', ['label' => 'Estimasi Biaya', 'value' => $servis->estimasi_biaya ? 'Rp '.number_format($servis->estimasi_biaya,0,',','.') : '-'])
            @include('_partials.info-row', ['label' => 'Biaya Final', 'value' => $servis->biaya_final ? 'Rp '.number_format($servis->biaya_final,0,',','.') : '-'])
            @include('_partials.info-row', ['label' => 'Tgl Masuk', 'value' => $servis->tanggal_masuk->format('d M Y H:i')])
            @if($servis->tanggal_selesai)
                @include('_partials.info-row', ['label' => 'Tgl Selesai', 'value' => $servis->tanggal_selesai->format('d M Y H:i')])
            @endif
        </div>
    </div>
    <div class="card">
        <div class="card-header">Keluhan & Catatan</div>
        <div class="card-body">
            <p style="font-size:0.78rem;color:var(--text-muted);margin-bottom:4px;">Keluhan</p>
            <p style="font-size:0.9rem;margin-bottom:1rem;">{{ $servis->keluhan }}</p>
            @if($servis->catatan_teknisi)
                <p style="font-size:0.78rem;color:var(--text-muted);margin-bottom:4px;">Catatan Teknisi</p>
                <p style="font-size:0.9rem;">{{ $servis->catatan_teknisi }}</p>
            @endif
        </div>
    </div>
</div>

{{-- Timeline Riwayat --}}
@include('_partials.timeline', ['riwayat' => $servis->riwayatStatus])

@endsection
