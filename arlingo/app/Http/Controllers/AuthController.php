<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // GUNA: Menampilkan form login guru (username + password). Ikuti docs/design/03-login-guru.png
    public function showLogin()
    {
        if (session('guru_id')) {
            return session('role') === 'admin'
                ? redirect()->route('admin.home')
                : redirect()->route('guru.home');
        }
        return view('guru.login');
    }

    // GUNA: Memvalidasi kredensial guru, membuat session, redirect ke /guru/home.
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('username', $request->username)->whereIn('role', ['guru', 'admin'])->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Username atau password salah.')->withInput();
        }

        session(['guru_id' => $user->id, 'guru_name' => $user->name, 'role' => $user->role]);

        if ($user->role === 'admin') {
            return redirect()->route('admin.home');
        }
        return redirect()->route('guru.home');
    }

    // GUNA: Menghapus session guru dan kembali ke landing page.
    public function logout(Request $request)
    {
        $request->session()->forget(['guru_id', 'guru_name', 'role']);
        return redirect()->route('landing');
    }
}
