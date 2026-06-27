<?php

namespace App\Http\Controllers;

use App\Models\Classes;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    // GUNA: Menampilkan form input Kode Kelas untuk murid. Ikuti docs/design/02-login-murid.png
    public function showJoin()
    {
        if (session('kelas_id')) {
            return redirect()->route('murid.home');
        }
        return view('murid.gabung');
    }

    // GUNA: Memvalidasi kode_kelas terhadap tabel classes. Jika valid, simpan ke session murid.
    public function join(Request $request)
    {
        $request->validate(['kode_kelas' => 'required|string']);

        $kelas = Classes::where('kode_kelas', strtoupper($request->kode_kelas))->first();

        if (!$kelas) {
            return back()->with('error', 'Kode kelas tidak ditemukan.')->withInput();
        }

        session(['kelas_id' => $kelas->id, 'kode_kelas' => $kelas->kode_kelas, 'nama_kelas' => $kelas->nama_kelas]);
        return redirect()->route('murid.home');
    }

    // GUNA: Menghapus session murid dan kembali ke landing page.
    public function keluar(Request $request)
    {
        $request->session()->forget(['kelas_id', 'kode_kelas', 'nama_kelas']);
        return redirect()->route('landing');
    }
}
