<?php

namespace App\Http\Controllers;

use App\Jobs\RecompileMindJob;
use App\Models\Category;
use App\Models\Classes;
use App\Models\Vocabulary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KontenController extends Controller
{
    private function getKelas(): Classes
    {
        return Classes::where('user_id', session('guru_id'))->firstOrFail();
    }

    // GUNA: Menampilkan daftar kosakata milik kelas guru dalam tabel + pagination.
    public function index()
    {
        $kelas = $this->getKelas();
        $vocabularies = $kelas->vocabularies()->with('category')->orderBy('id')->paginate(10);
        return view('guru.konten.index', compact('vocabularies', 'kelas'));
    }

    // GUNA: Menampilkan form tambah kosakata baru. Ikuti docs/design/07-tambah-konten.png
    public function create()
    {
        $categories = Category::all();
        return view('guru.konten.tambah', compact('categories'));
    }

    // GUNA: Memvalidasi & menyimpan kosakata baru, lalu trigger recompile .mind.
    public function store(Request $request)
    {
        $request->validate([
            'nama_id'      => 'required|string|max:100',
            'nama_en'      => 'required|string|max:100',
            'category_id'  => 'required|exists:categories,id',
            'marker'       => ['required', 'file', 'max:5120', 'extensions:png,jpg,jpeg'],
            'model'        => ['required', 'file', 'max:20480', 'extensions:glb,gltf'],
            'audio_id'     => ['required', 'file', 'max:5120', 'extensions:mp3'],
            'audio_en'     => ['required', 'file', 'max:5120', 'extensions:mp3'],
        ]);

        $kelas = $this->getKelas();

        $markerPath  = $request->file('marker')->storeAs('markers',  uniqid() . '.' . $request->file('marker')->getClientOriginalExtension(), 'public');
        $modelPath   = $request->file('model')->storeAs('models',    uniqid() . '.' . $request->file('model')->getClientOriginalExtension(), 'public');
        $audioIdPath = $request->file('audio_id')->storeAs('audio',  uniqid() . '.' . $request->file('audio_id')->getClientOriginalExtension(), 'public');
        $audioEnPath = $request->file('audio_en')->storeAs('audio',  uniqid() . '.' . $request->file('audio_en')->getClientOriginalExtension(), 'public');

        $kelas->vocabularies()->create([
            'category_id'   => $request->category_id,
            'nama_id'       => $request->nama_id,
            'nama_en'       => $request->nama_en,
            'marker_path'   => $markerPath,
            'model_path'    => $modelPath,
            'audio_id_path' => $audioIdPath,
            'audio_en_path' => $audioEnPath,
            'target_index'  => null,
        ]);

        RecompileMindJob::dispatch($kelas);

        return redirect()->route('guru.konten')->with('success', 'Kosakata berhasil ditambahkan. Kompilasi marker sedang diproses...');
    }

    // GUNA: Menampilkan form edit dengan data terisi otomatis. Ikuti docs/design/08-edit-konten.png
    public function edit($id)
    {
        $kelas = $this->getKelas();
        $vocabulary = $kelas->vocabularies()->findOrFail($id);
        $categories = Category::all();
        return view('guru.konten.edit', compact('vocabulary', 'categories'));
    }

    // GUNA: Memperbarui kosakata. Jika marker diganti, hapus file lama & recompile .mind.
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_id'     => 'required|string|max:100',
            'nama_en'     => 'required|string|max:100',
            'category_id' => 'required|exists:categories,id',
            'marker'      => ['nullable', 'file', 'max:5120', 'extensions:png,jpg,jpeg'],
            'model'       => ['nullable', 'file', 'max:20480', 'extensions:glb,gltf'],
            'audio_id'    => ['nullable', 'file', 'max:5120', 'extensions:mp3'],
            'audio_en'    => ['nullable', 'file', 'max:5120', 'extensions:mp3'],
        ]);

        $kelas = $this->getKelas();
        $vocabulary = $kelas->vocabularies()->findOrFail($id);
        $markerChanged = false;

        $data = [
            'category_id' => $request->category_id,
            'nama_id'     => $request->nama_id,
            'nama_en'     => $request->nama_en,
        ];

        if ($request->hasFile('marker')) {
            Storage::disk('public')->delete($vocabulary->marker_path);
            $data['marker_path'] = $request->file('marker')->storeAs('markers', uniqid() . '.' . $request->file('marker')->getClientOriginalExtension(), 'public');
            $markerChanged = true;
        }
        if ($request->hasFile('model')) {
            Storage::disk('public')->delete($vocabulary->model_path);
            $data['model_path'] = $request->file('model')->storeAs('models', uniqid() . '.' . $request->file('model')->getClientOriginalExtension(), 'public');
        }
        if ($request->hasFile('audio_id')) {
            Storage::disk('public')->delete($vocabulary->audio_id_path);
            $data['audio_id_path'] = $request->file('audio_id')->storeAs('audio', uniqid() . '.' . $request->file('audio_id')->getClientOriginalExtension(), 'public');
        }
        if ($request->hasFile('audio_en')) {
            Storage::disk('public')->delete($vocabulary->audio_en_path);
            $data['audio_en_path'] = $request->file('audio_en')->storeAs('audio', uniqid() . '.' . $request->file('audio_en')->getClientOriginalExtension(), 'public');
        }

        $vocabulary->update($data);

        if ($markerChanged) {
            RecompileMindJob::dispatch($kelas);
        }

        return redirect()->route('guru.konten')->with('success', 'Kosakata berhasil diperbarui.');
    }

    // GUNA: Menghapus kosakata + file fisik, lalu recompile .mind.
    public function destroy($id)
    {
        $kelas = $this->getKelas();
        $vocabulary = $kelas->vocabularies()->findOrFail($id);

        Storage::disk('public')->delete([
            $vocabulary->marker_path,
            $vocabulary->model_path,
            $vocabulary->audio_id_path,
            $vocabulary->audio_en_path,
        ]);

        $vocabulary->delete();
        RecompileMindJob::dispatch($kelas);

        return redirect()->route('guru.konten')->with('success', 'Kosakata berhasil dihapus.');
    }
}
