<?php

namespace App\Models;

use App\Models\Cash;
use App\Enums\StatusKegiatanEnum;
use App\Models\Attendances;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Activities extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul',
        'foto',
        'keterangan',
        'tanggal',
        'status',
    ];

    protected $casts = [
        'status' => StatusKegiatanEnum::class,
    ];

    public function cash(): BelongsTo
    {
        return $this->belongsTo(Cash::class);
    }

    // 🔥 ganti HasOne jadi HasMany
    public function absensi()
    {
        return $this->hasMany(Attendances::class, 'activity_id', 'id');
    }

    // public function absensi(): hasOne
    // {
    //     return $this->hasOne(Attendances::class, 'activity_id', 'id');
    // }
}
