<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Absensi extends Model
{
    protected $table = 'absensis';

    protected $fillable = [
        'sesi_id', 'coach_id', 'checkin_at',
        'latitude_checkin', 'longitude_checkin',
        'jarak_meter', 'status',
    ];

    protected $casts = [
        'checkin_at'        => 'datetime',
        'latitude_checkin'  => 'float',
        'longitude_checkin' => 'float',
        'jarak_meter'       => 'integer',
    ];

    public function sesi(): BelongsTo
    {
        return $this->belongsTo(Sesi::class);
    }

    public function coach(): BelongsTo
    {
        return $this->belongsTo(Coach::class);
    }

    public function isHadir(): bool
    {
        return $this->status === 'HADIR';
    }

    public function isTerlambat(): bool
    {
        return $this->status === 'TERLAMBAT';
    }
}
