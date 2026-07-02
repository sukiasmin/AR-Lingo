<?php

namespace App\Http\Controllers;

use App\Models\Classes;
use App\Models\User;

class HomeController extends Controller
{
    // homepage guru
    public function guru()
    {
        $user = User::find(session('guru_id'));
        $kelas = Classes::where('user_id', $user->id)->with('mindTarget')->first();
        return view('guru.home', compact('user', 'kelas'));
    }

    // homepage murid — tanpa login/enroll, tampilkan kelas yang tersedia
    public function murid()
    {
        $kelasList = Classes::with('mindTarget')->orderBy('nama_kelas')->get();
        return view('murid.home', compact('kelasList'));
    }
}
