<?php

namespace App\Http\Controllers;

use App\Jobs\RecompileMindJob;
use App\Models\Category;
use App\Models\Classes;
use App\Models\Vocabulary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminKontenController extends Controller
{
    private function getKelas(int $kelasId): Classes
    {
        return Classes::with(['mindTarget', 'user'])->findOrFail($kelasId);
    }

    // Daftar semua kelas
    public function index()
    {
        $kelasList = Classes::with(['user', 'mindTarget'])
            ->withCount('vocabularies')
            ->orderBy('id')
            ->get();
        return view('admin.konten.index', compact('kelasList'));
    }

    // Daftar kosakata satu kelas
    public function show(int $kelasId)
    {
        $kelas        = $this->getKelas($kelasId);
        $vocabularies = $kelas->vocabularies()->with('category')->orderBy('id')->paginate(10);
        return view('admin.konten.show', compact('kelas', 'vocabularies'));
    }

    public function create(int $kelasId)
    {
        $kelas      = $this->getKelas($kelasId);
        $categories = Category::all();
        return view('admin.konten.tambah', compact('kelas', 'categories'));
    }

    public function store(Request $request, int $kelasId)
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

        $kelas = $this->getKelas($kelasId);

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
        return redirect()->route('admin.konten.show', $kelasId)->with('success', 'Kosakata berhasil ditambahkan.');
    }

    public function edit(int $kelasId, int $vocabId)
    {
        $kelas      = $this->getKelas($kelasId);
        $vocabulary = $kelas->vocabularies()->findOrFail($vocabId);
        $categories = Category::all();
        return view('admin.konten.edit', compact('kelas', 'vocabulary', 'categories'));
    }

    public function update(Request $request, int $kelasId, int $vocabId)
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

        $kelas         = $this->getKelas($kelasId);
        $vocabulary    = $kelas->vocabularies()->findOrFail($vocabId);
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

        return redirect()->route('admin.konten.show', $kelasId)->with('success', 'Kosakata berhasil diperbarui.');
    }

    public function destroy(int $kelasId, int $vocabId)
    {
        $kelas      = $this->getKelas($kelasId);
        $vocabulary = $kelas->vocabularies()->findOrFail($vocabId);

        Storage::disk('public')->delete([
            $vocabulary->marker_path,
            $vocabulary->model_path,
            $vocabulary->audio_id_path,
            $vocabulary->audio_en_path,
        ]);

        $vocabulary->delete();
        RecompileMindJob::dispatch($kelas);

        return redirect()->route('admin.konten.show', $kelasId)->with('success', 'Kosakata berhasil dihapus.');
    }
}
