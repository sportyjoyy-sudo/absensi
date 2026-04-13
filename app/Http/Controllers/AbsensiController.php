<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Sesi;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class AbsensiController extends Controller
{
    // Coach buka link QR → tampilkan halaman absen
    public function scan(string $token)
    {
        $sesi = Sesi::where('qr_token', $token)
            ->with(['coach', 'lokasi'])
            ->firstOrFail();

        if ($sesi->sudahKadaluarsa()) {
            return view('absensi.kadaluarsa');
        }

        if ($sesi->selesai) {
            return view('absensi.sudah-absen', compact('sesi'));
        }

        return view('absensi.scan', compact('sesi'));
    }

    // Coach submit absensi (POST dari halaman scan)
    public function checkin(Request $request, string $token): JsonResponse
    {
        $request->validate([
            'latitude'  => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        $sesi = Sesi::where('qr_token', $token)
            ->with('lokasi')
            ->firstOrFail();

        // Validasi QR masih aktif
        if ($sesi->sudahKadaluarsa()) {
            return response()->json(['error' => 'QR Code sudah kadaluarsa.'], 422);
        }

        if ($sesi->selesai) {
            return response()->json(['error' => 'Absensi sesi ini sudah dicatat.'], 422);
        }

        $lat  = (float) $request->latitude;
        $lng  = (float) $request->longitude;
        $lok  = $sesi->lokasi;

        // Verifikasi lokasi
        $jarak = $lok->hitungJarak($lat, $lng);

        if (!$lok->dalamRadius($lat, $lng)) {
            return response()->json([
                'error'    => 'Anda berada di luar lokasi latihan.',
                'jarak'    => (int) round($jarak),
                'required' => $lok->radius_meter,
                'lokasi'   => $lok->nama,
            ], 422);
        }

        // Cek keterlambatan
        $diffMenit = now()->diffInMinutes($sesi->waktu_sesi, false) * -1;
        $status    = $diffMenit > $sesi->toleransi_menit ? 'TERLAMBAT' : 'HADIR';

        // Simpan absensi
        $absensi = Absensi::create([
            'sesi_id'           => $sesi->id,
            'coach_id'          => $sesi->coach_id,
            'checkin_at'        => now(),
            'latitude_checkin'  => $lat,
            'longitude_checkin' => $lng,
            'jarak_meter'       => (int) round($jarak),
            'status'            => $status,
        ]);

        // Tandai sesi selesai
        $sesi->update(['selesai' => true]);

        return response()->json([
            'success'    => true,
            'status'     => $status,
            'diff_menit' => (int) $diffMenit,
            'jarak'      => (int) round($jarak),
            'checkin_at' => $absensi->checkin_at->format('H:i'),
        ]);
    }
}
