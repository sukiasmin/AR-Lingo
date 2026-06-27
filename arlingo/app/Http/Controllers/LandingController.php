<?php

namespace App\Http\Controllers;

class LandingController extends Controller
{
    // GUNA: Menampilkan landing page pemilihan peran. Ikuti docs/design/01-landing-page.png
    public function index()
    {
        return view('landing');
    }
}
