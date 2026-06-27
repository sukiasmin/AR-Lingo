<?php

namespace App\Http\Controllers;

use App\Models\Classes;

class ARController extends Controller
{
    // GUNA: Menyajikan halaman Mode AR untuk murid: load .mind kelas + daftar kosakata.
    public function show($kode_kelas)
    {
        $kelas = Classes::where('kode_kelas', strtoupper($kode_kelas))
            ->with(['vocabularies.category', 'mindTarget'])
            ->firstOrFail();

        $vocabularies = $kelas->vocabularies()->orderBy('target_index')->get();
        $mindTarget   = $kelas->mindTarget;

        return view('ar.show', compact('kelas', 'vocabularies', 'mindTarget'));
    }

    // GUNA: Mode AR untuk tamu memakai konten demo (kelas DEMO01).
    public function guest()
    {
        $kelas = Classes::where('kode_kelas', 'DEMO01')
            ->with(['vocabularies.category', 'mindTarget'])
            ->first();

        if (!$kelas) {
            return redirect()->route('landing')->with('error', 'Konten demo belum tersedia.');
        }

        $vocabularies = $kelas->vocabularies()->orderBy('target_index')->get();
        $mindTarget   = $kelas->mindTarget;

        return view('ar.show', compact('kelas', 'vocabularies', 'mindTarget'));
    }
}
