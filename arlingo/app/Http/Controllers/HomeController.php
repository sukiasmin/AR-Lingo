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
}
