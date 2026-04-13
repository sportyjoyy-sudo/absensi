<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Coach extends Model
{
    protected $fillable = ['nama', 'no_hp', 'foto', 'aktif'];

    protected $casts = [
        'aktif' => 'boolean',
    ];

    public function sesis(): HasMany
    {
        return $this->hasMany(Sesi::class);
    }

    public function absensis(): HasMany
    {
        return $this->hasMany(Absensi::class);
    }

    // Persentase kehadiran coach
    public function persentaseKehadiran(): int
    {
        $total = $this->absensis()->count();
        if ($total === 0) return 0;
        $hadir = $this->absensis()->whereIn('status', ['HADIR', 'TERLAMBAT'])->count();
        return (int) round(($hadir / $total) * 100);
    }
}
