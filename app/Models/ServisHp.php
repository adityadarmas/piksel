<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ServisHp extends Model
{
    protected $table = 'servis_hp';

    protected $fillable = [
        'nomor_tiket', 'nama_pelanggan', 'no_hp_pelanggan', 'alamat',
        'merk_hp', 'model_hp', 'warna_hp', 'imei_sn',
        'kelengkapan', 'kelengkapan_lain',
        'keluhan', 'riwayat_kerusakan', 'riwayat_kerusakan_lain',
        'sandi_layar', 'catatan_teknisi', 'catatan',
        'status', 'estimasi_biaya', 'biaya_final', 'garansi',
        'kondisi_hp', 'teknisi_ids',
        'user_layanan_id', 'user_teknisi_id',
        'tanggal_masuk', 'tanggal_selesai',
        'dibatalkan', 'alasan_batal', 'tanggal_batal',
    ];

    protected $casts = [
        'tanggal_masuk'       => 'datetime',
        'tanggal_selesai'     => 'datetime',
        'tanggal_batal'       => 'datetime',
        'estimasi_biaya'      => 'decimal:2',
        'biaya_final'         => 'decimal:2',
        'dibatalkan'          => 'boolean',
        'kelengkapan'         => 'array',
        'riwayat_kerusakan'   => 'array',
        'kondisi_hp'          => 'array',
        'teknisi_ids'         => 'array',
    ];

    // Daftar kelengkapan yang tersedia
    public static array $daftarKelengkapan = [
        'sim1'        => 'SIM 1',
        'sim2'        => 'SIM 2',
        'sdcard'      => 'SD Card',
        'slot_sim'    => 'Slot SIM',
        'sim_ejector' => 'SIM Ejector',
        'softcase'    => 'Softcase',
        'charger'     => 'Charger',
        'dusbok'      => 'Dusbok',
    ];

    // Daftar riwayat kerusakan
    public static array $daftarRiwayat = [
        'jatuh'          => 'Pernah Jatuh',
        'air'            => 'Terkena Air',
        'servis_sebelum' => 'Pernah Servis Sebelumnya',
    ];

    // Daftar kondisi HP
    public static array $daftarKondisi = [
        'lcd_touch'      => 'LCD & Touch',
        'power_button'   => 'Power Button',
        'volume_button'  => 'Volume Button',
        'home_button'    => 'Home Button',
        'fingerprint'    => 'Fingerprint',
        'face_id'        => 'Face ID',
        'truetone'       => 'True Tone',
        'kamera_depan'   => 'Kamera Depan',
        'kamera_belakang'=> 'Kamera Belakang',
        'flash'          => 'Flash',
        'signal_sim'     => 'Signal Kartu SIM',
        'wifi'           => 'WiFi',
        'bluetooth'      => 'Bluetooth',
        'gps'            => 'GPS',
        'speaker_atas'   => 'Speaker Atas',
        'speaker_bawah'  => 'Speaker Bawah',
        'mikrofon'       => 'Mikrofon',
        'getar'          => 'Getar (Vibrate)',
        'charger_port'   => 'Port Charger',
    ];

    public static function generateNomorTiket(): string
    {
        $prefix = 'SVC';
        $date   = now()->format('Ymd');
        $last   = static::whereDate('created_at', today())->count() + 1;
        return $prefix . $date . str_pad($last, 4, '0', STR_PAD_LEFT);
    }

    public static function formatWhatsapp(string $no): string
    {
        $no = preg_replace('/\D/', '', $no);
        if (str_starts_with($no, '0')) {
            $no = '62' . substr($no, 1);
        }
        return $no;
    }

    public function whatsappLink(): string
    {
        $no  = self::formatWhatsapp($this->no_hp_pelanggan);
        $url = url('/tracking?tiket=' . $this->nomor_tiket);
        $msg = "Halo *{$this->nama_pelanggan}*, terima kasih telah mempercayakan servis HP Anda kepada kami 🙏\n\n"
             . "*Detail Servis:*\n"
             . "📋 No. Tiket : *{$this->nomor_tiket}*\n"
             . "📱 HP        : {$this->merk_hp} {$this->model_hp}\n"
             . "🔧 Keluhan   : {$this->keluhan}\n\n"
             . "Pantau status servis Anda secara real-time di:\n{$url}\n\n"
             . "Piksel - Kembalikan Ponselmu Menjadi Lebih Baik";
        return 'https://wa.me/' . $no . '?text=' . urlencode($msg);
    }

    public function whatsappLinkSelesai(): string
    {
        $no    = self::formatWhatsapp($this->no_hp_pelanggan);
        $biaya = $this->biaya_final
            ? 'Rp ' . number_format($this->biaya_final, 0, ',', '.')
            : 'Akan dikonfirmasi saat pengambilan';
        $msg = "Halo *{$this->nama_pelanggan}* 👋\n\n"
             . "HP Anda sudah *SELESAI* diperbaiki dan siap diambil! ✅\n\n"
             . "*Detail:*\n"
             . "📋 No. Tiket : *{$this->nomor_tiket}*\n"
             . "📱 HP        : {$this->merk_hp} {$this->model_hp}\n"
             . "💰 Biaya     : *{$biaya}*\n\n"
             . "Silakan datang ke toko kami untuk mengambil HP.\n"
             . "Harap tunjukkan nomor tiket ini kepada petugas.\n\n"
             . "_Terima kasih telah percaya kepada Piksel_🙏";
        return 'https://wa.me/' . $no . '?text=' . urlencode($msg);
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

    public static array $statusConfig = [
        'diterima'            => ['icon' => '📥', 'label' => 'Diterima',            'color' => '#f1c40f', 'css' => 'diterima'],
        'antri'               => ['icon' => '🔢', 'label' => 'Antri',               'color' => '#e67e22', 'css' => 'antri'],
        'proses_cek'          => ['icon' => '🔍', 'label' => 'Sedang Dicek',        'color' => '#3498db', 'css' => 'proses_cek'],
        'proses_perbaikan'    => ['icon' => '🔧', 'label' => 'Sedang Diperbaiki',   'color' => '#6c63ff', 'css' => 'proses_perbaikan'],
        'proses'              => ['icon' => '⚙️', 'label' => 'Sedang Diproses',     'color' => '#9b59b6', 'css' => 'proses'],
        'selesai'             => ['icon' => '✅', 'label' => 'Selesai',             'color' => '#2ecc71', 'css' => 'selesai'],
        'selesai_ambil'       => ['icon' => '📦', 'label' => 'Selesai & Diambil',   'color' => '#27ae60', 'css' => 'selesai_ambil'],
        'selesai_belum_ambil' => ['icon' => '⏳', 'label' => 'Selesai, Blm Ambil',  'color' => '#1abc9c', 'css' => 'selesai_belum_ambil'],
        'cancel_ambil'        => ['icon' => '✕',  'label' => 'Dibatalkan',          'color' => '#e74c3c', 'css' => 'batal'],
        'cancel_belum_ambil'  => ['icon' => '✕',  'label' => 'Dibatalkan',          'color' => '#c0392b', 'css' => 'batal'],
    ];

    public function getStatusLabelAttribute(): string
    {
        if ($this->dibatalkan) return 'Dibatalkan';
        return self::$statusConfig[$this->status]['label'] ?? 'Unknown';
    }

    public function getStatusIconAttribute(): string
    {
        if ($this->dibatalkan) return '✕';
        return self::$statusConfig[$this->status]['icon'] ?? '?';
    }

    public function getStatusCssClassAttribute(): string
    {
        if ($this->dibatalkan) return 'badge-batal';
        return 'badge-' . (self::$statusConfig[$this->status]['css'] ?? 'default');
    }

    // Label kondisi untuk ditampilkan
    public function kondisiLabel(string $key): string
    {
        $kondisi = $this->kondisi_hp ?? [];
        $val = $kondisi[$key] ?? null;
        if (!$val) return '–';
        return $val === 'normal' ? '✅ Normal' : '⚠️ Abnormal';
    }
}
