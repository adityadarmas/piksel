<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatStatus extends Model
{
    protected $table = 'riwayat_status';

    protected $fillable = ['servis_hp_id', 'status', 'keterangan', 'user_id'];

    public function servisHp(): BelongsTo
    {
        return $this->belongsTo(ServisHp::class, 'servis_hp_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
