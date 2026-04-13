<?php

namespace App\Http\Controllers;

use App\Models\Coach;
use Illuminate\Http\Request;

class CoachController extends Controller
{
    public function index()
    {
        $coaches = Coach::latest()->paginate(20);
        return view('admin.coaches.index', compact('coaches'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'  => 'required|string|max:100',
            'no_hp' => 'nullable|string|max:20',
            'aktif' => 'required|boolean',
        ]);

        Coach::create($request->only('nama', 'no_hp', 'aktif'));

        return back()->with('success', 'Coach berhasil ditambahkan!');
    }

    public function destroy(Coach $coach)
    {
        $coach->delete();
        return back()->with('success', 'Coach berhasil dihapus.');
    }
}
