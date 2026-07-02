<?php

namespace App\Http\Controllers;

class LandingController extends Controller
{
    // landing page
    public function index()
    {
        return view('landing');
    }
}
