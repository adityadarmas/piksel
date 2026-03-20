@extends('layouts.app')

@section('title', 'Daftarkan HP – ServisKu')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">➕ Daftarkan HP Baru</h1>
        <p class="page-subtitle">Isi identitas HP dan keluhan pelanggan</p>
    </div>
    <a href="{{ route('layanan.dashboard') }}" class="btn btn-ghost">← Kembali</a>
</div>

<div class="card" style="max-width:700px;">
    <div class="card-body">
        <form method="POST" action="{{ route('layanan.store') }}">
            @csrf

            <p style="font-size:0.8rem;font-weight:600;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:1rem;">
                Data Pelanggan
            </p>
            <div class="form-grid">
                <div class="form-group">
                    <label>Nama Pelanggan *</label>
                    <input type="text" name="nama_pelanggan" value="{{ old('nama_pelanggan') }}" placeholder="Budi Santoso" required>
                    @error('nama_pelanggan') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div class="form-group">
                    <label>No. HP Pelanggan *</label>
                    <input type="text" name="no_hp_pelanggan" value="{{ old('no_hp_pelanggan') }}" placeholder="08xxxxxxxxxx" required>
                    @error('no_hp_pelanggan') <p class="form-error">{{ $message }}</p> @enderror
                </div>
            </div>

            <p style="font-size:0.8rem;font-weight:600;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.5px;margin:1.25rem 0 1rem;">
                Identitas HP
            </p>
            <div class="form-grid">
                <div class="form-group">
                    <label>Merk HP *</label>
                    <input type="text" name="merk_hp" value="{{ old('merk_hp') }}" placeholder="Samsung / Xiaomi / dll" required>
                    @error('merk_hp') <p class="form-error">{{ $message }}</p> @enderror
                </div>
                <div class="form-group">
                    <label>Model / Tipe *</label>
                    <input type="text" name="model_hp" value="{{ old('model_hp') }}" placeholder="Galaxy A53 / Redmi Note 12" required>
                    @error('model_hp') <p class="form-error">{{ $message }}</p> @enderror
                </div>
            </div>
            <div class="form-grid">
                <div class="form-group">
                    <label>Warna</label>
                    <input type="text" name="warna_hp" value="{{ old('warna_hp') }}" placeholder="Hitam, Putih, dll">
                </div>
                <div class="form-group">
                    <label>Estimasi Biaya (Rp)</label>
                    <input type="number" name="estimasi_biaya" value="{{ old('estimasi_biaya') }}" placeholder="0" min="0">
                </div>
            </div>

            <div class="form-group">
                <label>Keluhan Pelanggan *</label>
                <textarea name="keluhan" rows="3" placeholder="Layar retak, baterai tidak mau charge, dll..." required>{{ old('keluhan') }}</textarea>
                @error('keluhan') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div style="display:flex;gap:0.75rem;margin-top:0.5rem;">
                <button type="submit" class="btn btn-primary">Daftarkan HP →</button>
                <a href="{{ route('layanan.dashboard') }}" class="btn btn-ghost">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
