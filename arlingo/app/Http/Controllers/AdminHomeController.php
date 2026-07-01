<?php

namespace App\Http\Controllers;

use App\Models\Classes;
use App\Models\User;

class AdminHomeController extends Controller
{
    public function index()
    {
        $totalKelas = Classes::count();
        $totalGuru  = User::where('role', 'guru')->count();
        return view('admin.home', compact('totalKelas', 'totalGuru'));
    }
}
