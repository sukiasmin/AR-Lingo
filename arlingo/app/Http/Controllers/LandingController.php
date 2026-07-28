<?php

namespace App\Http\Controllers;

use App\Models\Classes;

class LandingController extends Controller
{
    // landing page murid
    public function index()
    {
        $kelas = Classes::first();
        return view('landing', compact('kelas'));
    }
}
