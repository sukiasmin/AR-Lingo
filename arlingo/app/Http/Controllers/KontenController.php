<?php

namespace App\Http\Controllers;

use App\Jobs\RecompileMindJob;
use App\Models\Category;
use App\Models\Classes;
use App\Models\Vocabulary;
use App\Services\AudioTtsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KontenController extends Controller
{
    private function getKelas(): Classes
    {
        return Classes::where('user_id', session('guru_id'))->firstOrFail();
    }

    // daftar kosakata (pencarian nama, filter kategori, sort abjad)
    public function index(Request $request)
    {
        $kelas = $this->getKelas();
        $q        = $request->query('q');
        $kategori = $request->query('kategori');
        $sort     = in_array($request->query('sort'), ['nama_id', 'nama_en']) ? $request->query('sort') : null;
        $dir      = $request->query('dir') === 'desc' ? 'desc' : 'asc';

        $vocabularies = $kelas->vocabularies()
            ->with('category')
            ->when($q, fn ($query) => $query->where(fn ($w) => $w
                ->where('nama_id', 'like', "%{$q}%")
                ->orWhere('nama_en', 'like', "%{$q}%")))
            ->when($kategori, fn ($query) => $query->where('category_id', $kategori))
            ->when($sort,
                fn ($query) => $query->orderBy($sort, $dir),
                fn ($query) => $query->orderBy('id'))
            ->paginate(10)
            ->withQueryString();

        $categories = Category::all();

        return view('guru.konten.index', compact(
            'vocabularies', 'kelas', 'categories', 'q', 'kategori', 'sort', 'dir'
        ));
    }

    // form tambah kosakata
    public function create()
    {
        $categories = Category::all();
        return view('guru.konten.tambah', compact('categories'));
    }

    // simpan kosakata baru
    public function store(Request $request, AudioTtsService $tts)
    {
        $request->validate([
            'nama_id'      => 'required|string|max:100',
            'nama_en'      => 'required|string|max:100',
            'category_id'  => 'required|exists:categories,id',
            'marker'       => ['required', 'file', 'max:5120', 'extensions:png,jpg,jpeg'],
            'model'        => ['required', 'file', 'max:20480', 'extensions:glb,gltf'],
            'audio_id'     => ['nullable', 'file', 'max:5120', 'extensions:mp3'],
            'audio_en'     => ['nullable', 'file', 'max:5120', 'extensions:mp3'],
        ]);

        $kelas = $this->getKelas();

        $markerPath  = $request->file('marker')->storeAs('markers',  uniqid() . '.' . $request->file('marker')->getClientOriginalExtension(), 'public');
        $modelPath   = $request->file('model')->storeAs('models',    uniqid() . '.' . $request->file('model')->getClientOriginalExtension(), 'public');

        // TTS
        try {
            $audioIdPath = $request->hasFile('audio_id')
                ? $request->file('audio_id')->storeAs('audio', uniqid() . '.mp3', 'public')
                : $tts->generate($request->nama_id, config('tts.voice_id'));

            $audioEnPath = $request->hasFile('audio_en')
                ? $request->file('audio_en')->storeAs('audio', uniqid() . '.mp3', 'public')
                : $tts->generate($request->nama_en, config('tts.voice_en'));
        } catch (\RuntimeException $e) {
            Storage::disk('public')->delete(array_filter([$markerPath, $modelPath, $audioIdPath ?? null]));
            return back()->withInput()->with('error',
                'Audio otomatis gagal dibuat (' . $e->getMessage() . '). Pastikan ada koneksi internet, atau unggah berkas audio secara manual.');
        }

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

    // form edit kosakata
    public function edit($id)
    {
        $kelas = $this->getKelas();
        $vocabulary = $kelas->vocabularies()->findOrFail($id);
        $categories = Category::all();
        return view('guru.konten.edit', compact('vocabulary', 'categories'));
    }

    // update kosakata
    public function update(Request $request, AudioTtsService $tts, $id)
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
        
        // TTS
        $oldAudioToDelete = [];
        try {
            if ($request->hasFile('audio_id')) {
                $data['audio_id_path'] = $request->file('audio_id')->storeAs('audio', uniqid() . '.mp3', 'public');
                $oldAudioToDelete[] = $vocabulary->audio_id_path;
            } elseif ($vocabulary->nama_id !== $request->nama_id) {
                $data['audio_id_path'] = $tts->generate($request->nama_id, config('tts.voice_id'));
                $oldAudioToDelete[] = $vocabulary->audio_id_path;
            }

            if ($request->hasFile('audio_en')) {
                $data['audio_en_path'] = $request->file('audio_en')->storeAs('audio', uniqid() . '.mp3', 'public');
                $oldAudioToDelete[] = $vocabulary->audio_en_path;
            } elseif ($vocabulary->nama_en !== $request->nama_en) {
                $data['audio_en_path'] = $tts->generate($request->nama_en, config('tts.voice_en'));
                $oldAudioToDelete[] = $vocabulary->audio_en_path;
            }
        } catch (\RuntimeException $e) {
            // bersihkan berkas baru yang terlanjur tersimpan sebelum kegagalan
            Storage::disk('public')->delete(array_filter([
                $markerChanged ? ($data['marker_path'] ?? null) : null,
                $data['model_path'] ?? null,
                $data['audio_id_path'] ?? null,
            ]));
            return back()->withInput()->with('error',
                'Audio otomatis gagal diperbarui (' . $e->getMessage() . '). Pastikan ada koneksi internet, atau unggah berkas audio secara manual.');
        }

        $vocabulary->update($data);
        Storage::disk('public')->delete($oldAudioToDelete);

        if ($markerChanged) {
            RecompileMindJob::dispatch($kelas);
        }

        return redirect()->route('guru.konten')->with('success', 'Kosakata berhasil diperbarui.');
    }

    // hapus kosakata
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
