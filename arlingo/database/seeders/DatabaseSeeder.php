<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Classes;
use App\Models\MindTarget;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $guru = User::create([
            'name'     => 'Guru',
            'username' => 'guru',
            'password' => Hash::make('password'),
            'role'     => 'guru',
        ]);

        $kelas = Classes::create([
            'user_id'    => $guru->id,
            'nama_kelas' => 'Kelas Utama',
            'kode_kelas' => 'KELAS1',
        ]);

        MindTarget::create([
            'class_id'      => $kelas->id,
            'mind_path'     => null,
            'total_targets' => 0,
            'compiled_at'   => null,
        ]);

        Category::create(['nama_kategori' => 'Buah']);
        Category::create(['nama_kategori' => 'Hewan']);
        Category::create(['nama_kategori' => 'Benda']);
    }
}
