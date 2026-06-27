<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Classes;
use App\Jobs\RecompileMindJob;
use App\Models\MindTarget;
use App\Models\User;
use App\Models\Vocabulary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $guru = User::create([
            'name'     => 'Guru Demo',
            'username' => 'guru',
            'password' => Hash::make('password'),
            'role'     => 'guru',
        ]);

        $kelas = Classes::create([
            'user_id'    => $guru->id,
            'nama_kelas' => 'Kelas Demo',
            'kode_kelas' => 'DEMO01',
        ]);

        MindTarget::create([
            'class_id'      => $kelas->id,
            'mind_path'     => null,
            'total_targets' => 0,
            'compiled_at'   => null,
        ]);

        Category::create(['nama_kategori' => 'Buah']);
        Category::create(['nama_kategori' => 'Hewan']);

        $kategoryBenda = Category::create(['nama_kategori' => 'Benda']);

        // Gunakan sample marker & model yang tersedia di public/assets/samples/
        Vocabulary::create([
            'class_id'      => $kelas->id,
            'category_id'   => $kategoryBenda->id,
            'nama_id'       => 'Ransel',
            'nama_en'       => 'Backpack',
            'marker_path'   => 'assets/samples/markers/pattern-backpack.png',
            'model_path'    => 'assets/samples/3D/Backpack.glb',
            'audio_id_path' => 'assets/samples/audio/ransel-id.mp3',
            'audio_en_path' => 'assets/samples/audio/ransel-en.mp3',
            'target_index'  => 0,
        ]);

        Vocabulary::create([
            'class_id'      => $kelas->id,
            'category_id'   => $kategoryBenda->id,
            'nama_id'       => 'Buku',
            'nama_en'       => 'Book',
            'marker_path'   => 'assets/samples/markers/pattern-book.png',
            'model_path'    => 'assets/samples/3D/Book.glb',
            'audio_id_path' => 'assets/samples/audio/buku-id.mp3',
            'audio_en_path' => 'assets/samples/audio/buku-en.mp3',
            'target_index'  => 1,
        ]);

        // Trigger kompilasi .mind untuk kelas demo
        RecompileMindJob::dispatch($kelas);
    }
}
