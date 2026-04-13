<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lokasi extends Model
{
    protected $table = 'lokasis';

    protected $fillable = ['nama', 'latitude', 'longitude', 'radius_meter'];

    protected $casts = [
        'latitude'     => 'float',
        'longitude'    => 'float',
        'radius_meter' => 'integer',
    ];

    public function sesis(): HasMany
    {
        return $this->hasMany(Sesi::class);
    }

    // Hitung jarak (meter) dari koordinat tertentu menggunakan Haversine
    public function hitungJarak(float $lat, float $lng): float
    {
        $R      = 6371000;
        $dLat   = deg2rad($lat - $this->latitude);
        $dLng   = deg2rad($lng - $this->longitude);
        $a      = sin($dLat / 2) ** 2
                + cos(deg2rad($this->latitude)) * cos(deg2rad($lat)) * sin($dLng / 2) ** 2;
        return $R * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }

    public function dalamRadius(float $lat, float $lng): bool
    {
        return $this->hitungJarak($lat, $lng) <= $this->radius_meter;
    }
}
