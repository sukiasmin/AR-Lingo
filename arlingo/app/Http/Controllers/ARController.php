<?php

namespace App\Http\Controllers;

use App\Models\Classes;
use App\Models\Vocabulary;
use Illuminate\Http\Request;

class ARController extends Controller
{
    // GUNA: Menyajikan halaman Mode AR untuk murid: load .mind kelas + daftar kosakata.
    public function show($kode_kelas)
    {
        $kelas = Classes::where('kode_kelas', strtoupper($kode_kelas))
            ->with(['vocabularies.category', 'mindTarget'])
            ->firstOrFail();

        $isAdmin = session('role') === 'admin';
        $isGuru  = session('guru_id') && $kelas->user_id == session('guru_id');
        $isMurid = session('kelas_id') && $kelas->id == session('kelas_id');

        if (!$isAdmin && !$isGuru && !$isMurid) {
            return redirect()->route('landing')->with('error', 'Akses ditolak. Silakan login atau gabung ke kelas terlebih dahulu.');
        }

        $vocabularies = $kelas->vocabularies()->orderBy('target_index')->get();
        $mindTarget   = $kelas->mindTarget;
        $canSave      = $isAdmin || $isGuru;

        return view('ar.show', compact('kelas', 'vocabularies', 'mindTarget', 'canSave'));
    }

    // GUNA: Menyimpan default scale objek AR untuk satu kosakata.
    public function savePosition(Request $request, $id)
    {
        if (!session('guru_id')) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $request->validate([
            'scale' => 'required|numeric|min:0.01|max:2',
        ]);

        $vocab = Vocabulary::findOrFail($id);

        // Admin bisa simpan scale untuk vocab kelas manapun
        if (session('role') !== 'admin') {
            $kelas = Classes::where('user_id', session('guru_id'))->firstOrFail();
            if ($vocab->class_id !== $kelas->id) {
                return response()->json(['error' => 'Forbidden'], 403);
            }
        }

        $vocab->update([
            'default_scale' => $request->scale,
        ]);

        return response()->json(['success' => true]);
    }
}
