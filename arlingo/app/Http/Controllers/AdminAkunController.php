<?php

namespace App\Http\Controllers;

use App\Models\Classes;
use App\Models\MindTarget;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminAkunController extends Controller
{
    public function index()
    {
        $gurus = User::where('role', 'guru')->with('kelas')->orderBy('id')->get();
        return view('admin.akun.index', compact('gurus'));
    }

    public function create()
    {
        return view('admin.akun.tambah');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:100',
            'username'   => 'required|string|max:50|unique:users,username',
            'password'   => 'required|string|min:6|confirmed',
            'nama_kelas' => 'required|string|max:100',
            'kode_kelas' => 'required|string|max:20|unique:classes,kode_kelas',
        ]);

        $guru = User::create([
            'name'     => $request->name,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role'     => 'guru',
        ]);

        $kelas = Classes::create([
            'user_id'    => $guru->id,
            'nama_kelas' => $request->nama_kelas,
            'kode_kelas' => strtoupper($request->kode_kelas),
        ]);

        MindTarget::create([
            'class_id'      => $kelas->id,
            'mind_path'     => null,
            'total_targets' => 0,
            'compiled_at'   => null,
        ]);

        return redirect()->route('admin.akun')->with('success', "Akun guru {$guru->name} berhasil dibuat.");
    }

    public function edit(int $id)
    {
        $guru = User::where('role', 'guru')->findOrFail($id);
        return view('admin.akun.edit', compact('guru'));
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'password' => 'required|string|min:6|confirmed',
        ]);

        $guru = User::where('role', 'guru')->findOrFail($id);
        $guru->update(['password' => Hash::make($request->password)]);

        return redirect()->route('admin.akun')->with('success', "Password {$guru->name} berhasil diubah.");
    }

    public function destroy(int $id)
    {
        $guru = User::where('role', 'guru')->findOrFail($id);
        $name = $guru->name;
        $guru->delete(); // cascade: classes → vocabularies → mind_targets

        return redirect()->route('admin.akun')->with('success', "Akun guru {$name} berhasil dihapus.");
    }
}
