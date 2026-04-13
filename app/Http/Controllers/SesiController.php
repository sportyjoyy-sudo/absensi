<?php

namespace App\Http\Controllers;

use App\Models\Coach;
use App\Models\Lokasi;
use App\Models\Sesi;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class SesiController extends Controller
{
    public function index()
    {
        $sesis   = Sesi::with(['coach', 'lokasi', 'absensi'])->latest()->paginate(20);
        $coaches = Coach::where('aktif', true)->get();
        $lokasis = Lokasi::all();

        return view('admin.sesi.index', compact('sesis', 'coaches', 'lokasis'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'coach_id'        => 'required|exists:coaches,id',
            'lokasi_id'       => 'required|exists:lokasis,id',
            'waktu_sesi'      => 'required|date',
            'toleransi_menit' => 'required|integer|min:0|max:60',
        ]);

        $token = Sesi::buatToken();

        $sesi = Sesi::create([
            'coach_id'        => $request->coach_id,
            'lokasi_id'       => $request->lokasi_id,
            'waktu_sesi'      => $request->waktu_sesi,
            'toleransi_menit' => $request->toleransi_menit,
            'qr_token'        => $token,
            'expire_at'       => now()->addMinutes(30),
        ]);

        return redirect()->route('admin.sesis.qr', $sesi->id)
            ->with('success', 'Sesi berhasil dibuat!');
    }

    // Tampilkan halaman QR code
    public function qr(Sesi $sesi)
    {
        $url = route('absensi.scan', $sesi->qr_token);

        // Generate QR (pakai package simplesoftwareio/simple-qrcode)
        $qrCode = QrCode::size(250)->generate($url);

        return view('admin.sesi.qr', compact('sesi', 'qrCode', 'url'));
    }

    public function destroy(Sesi $sesi)
    {
        $sesi->delete();
        return back()->with('success', 'Sesi dihapus.');
    }
}
