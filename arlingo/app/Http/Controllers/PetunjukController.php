<?php

namespace App\Http\Controllers;

class PetunjukController extends Controller
{
    // GUNA: Menampilkan halaman petunjuk penggunaan. Ikuti docs/design/09-petunjuk.png
    public function index()
    {
        return view('guru.petunjuk');
    }
}
