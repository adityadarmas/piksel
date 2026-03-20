<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ServisHp extends Model
{
    protected $table = 'servis_hp';

    protected $fillable = [
        'nomor_tiket', 'nama_pelanggan', 'no_hp_pelanggan',
        'merk_hp', 'model_hp', 'warna_hp', 'keluhan',
        'catatan_teknisi', 'status', 'estimasi_biaya',
        'biaya_final', 'user_layanan_id', 'user_teknisi_id',
        'tanggal_masuk', 'tanggal_selesai',
    ];

    protected $casts = [
        'tanggal_masuk'  => 'datetime',
        'tanggal_selesai' => 'datetime',
        'estimasi_biaya' => 'decimal:2',
        'biaya_final'    => 'decimal:2',
    ];

    public static function generateNomorTiket(): string
    {
        $prefix = 'SHP';
        $date   = now()->format('Ymd');
        $last   = static::whereDate('created_at', today())->count() + 1;
        return $prefix . $date . str_pad($last, 4, '0', STR_PAD_LEFT);
    }

    public function userLayanan(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_layanan_id');
    }

    public function userTeknisi(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_teknisi_id');
    }

    public function riwayatStatus(): HasMany
    {
        return $this->hasMany(RiwayatStatus::class, 'servis_hp_id')->orderBy('created_at', 'asc');
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'diterima' => 'badge-diterima',
            'proses'   => 'badge-proses',
            'selesai'  => 'badge-selesai',
            default    => 'badge-default',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'diterima' => 'Diterima',
            'proses'   => 'Sedang Diproses',
            'selesai'  => 'Selesai',
            default    => 'Unknown',
        };
    }
}
