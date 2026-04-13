<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Sesi extends Model
{
    protected $table = 'sesis';

    protected $fillable = [
        'coach_id', 'lokasi_id', 'waktu_sesi',
        'toleransi_menit', 'qr_token', 'expire_at', 'selesai',
    ];

    protected $casts = [
        'waktu_sesi'       => 'datetime',
        'expire_at'        => 'datetime',
        'selesai'          => 'boolean',
        'toleransi_menit'  => 'integer',
    ];

    public function coach(): BelongsTo
    {
        return $this->belongsTo(Coach::class);
    }

    public function lokasi(): BelongsTo
    {
        return $this->belongsTo(Lokasi::class);
    }

    public function absensi(): HasOne
    {
        return $this->hasOne(Absensi::class);
    }

    // Generate token unik untuk QR
    public static function buatToken(): string
    {
        do {
            $token = Str::random(40);
        } while (self::where('qr_token', $token)->exists());

        return $token;
    }

    public function sudahKadaluarsa(): bool
    {
        return now()->isAfter($this->expire_at);
    }

    public function masihAktif(): bool
    {
        return !$this->selesai && !$this->sudahKadaluarsa();
    }
}
