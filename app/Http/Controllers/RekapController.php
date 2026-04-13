<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Coach;
use App\Models\Sesi;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RekapController extends Controller
{
    public function index(Request $request)
    {
        $totalHadir     = Absensi::where('status', 'HADIR')->count();
        $totalTerlambat = Absensi::where('status', 'TERLAMBAT')->count();
        $totalSesi      = Sesi::count();
        $totalAbsensi   = Absensi::count();
        $totalTerlewat  = $totalSesi - $totalAbsensi;
        $persentaseKeseluruhan = $totalSesi > 0
            ? round(($totalAbsensi / $totalSesi) * 100)
            : 0;

        // Per coach stats
        $coaches   = Coach::all();
        $perCoach  = $coaches->map(function ($coach) {
            $abs      = Absensi::where('coach_id', $coach->id);
            $total    = Sesi::where('coach_id', $coach->id)->count();
            $hadir    = (clone $abs)->where('status', 'HADIR')->count();
            $terlambat= (clone $abs)->where('status', 'TERLAMBAT')->count();
            $persen   = $total > 0 ? round((($hadir + $terlambat) / $total) * 100) : 0;
            return (object) compact('coach', 'total', 'hadir', 'terlambat', 'persen');
        })->filter(fn($i) => $i->total > 0);

        // Log dengan filter
        $query = Absensi::with(['coach', 'sesi.lokasi'])->latest('checkin_at');
        if ($request->coach_id) $query->where('coach_id', $request->coach_id);
        if ($request->status)   $query->where('status', $request->status);
        $logs = $query->paginate(20)->withQueryString();

        return view('admin.rekap.index', compact(
            'totalHadir', 'totalTerlambat', 'totalTerlewat',
            'persentaseKeseluruhan', 'perCoach', 'coaches', 'logs'
        ));
    }

    public function export(): StreamedResponse
    {
        $absensis = Absensi::with(['coach', 'sesi.lokasi'])->latest('checkin_at')->get();

        return response()->streamDownload(function () use ($absensis) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Coach', 'Lokasi', 'Waktu Sesi', 'Check-in', 'Status', 'Jarak (m)']);
            foreach ($absensis as $a) {
                fputcsv($file, [
                    $a->coach->nama,
                    $a->sesi->lokasi->nama,
                    $a->sesi->waktu_sesi->format('Y-m-d H:i'),
                    $a->checkin_at->format('Y-m-d H:i'),
                    $a->status,
                    $a->jarak_meter,
                ]);
            }
            fclose($file);
        }, 'rekap-absensi-' . now()->format('Ymd') . '.csv');
    }
}
