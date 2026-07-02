<?php

namespace App\Http\Controllers;

class PetunjukController extends Controller
{
    // halaman petunjuk
    public function index()
    {
        return view('guru.petunjuk');
    }
}
