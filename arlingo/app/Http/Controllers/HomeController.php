<?php

namespace App\Http\Controllers;

use App\Models\Classes;
use App\Models\User;

class HomeController extends Controller
{
    // GUNA: Menampilkan homepage guru. Ikuti docs/design/05-homepage-guru.png
    public function guru()
    {
        $user = User::find(session('guru_id'));
        $kelas = Classes::where('user_id', $user->id)->with('mindTarget')->first();
        return view('guru.home', compact('user', 'kelas'));
    }

    // GUNA: Menampilkan homepage murid. Ikuti docs/design/04-homepage-murid.png
    public function murid()
    {
        $kelas = Classes::find(session('kelas_id'));
        return view('murid.home', compact('kelas'));
    }
}
