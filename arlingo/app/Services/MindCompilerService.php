<?php

namespace App\Services;

use App\Models\Classes;
use App\Models\MindTarget;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Storage;

class MindCompilerService
{
    // GUNA: Mengompilasi ulang seluruh image marker milik satu kelas menjadi satu file .mind multi-target.
    public function recompile(Classes $kelas): void
    {
        $vocabularies = $kelas->vocabularies()->orderBy('id')->get();

        if ($vocabularies->isEmpty()) {
            $mindTarget = MindTarget::firstOrCreate(['class_id' => $kelas->id]);
            $mindTarget->update(['mind_path' => null, 'total_targets' => 0, 'compiled_at' => null]);
            return;
        }

        // Tentukan path fisik marker — assets/ dari public/, sisanya dari storage
        $resolvePath = fn($markerPath) => str_starts_with($markerPath, 'assets/')
            ? public_path($markerPath)
            : Storage::disk('public')->path($markerPath);

        // Filter ke vocab yang file marker-nya ada, pertahankan urutan
        $validVocabs = $vocabularies->filter(fn($v) => file_exists($resolvePath($v->marker_path)))->values();

        if ($validVocabs->isEmpty()) {
            return;
        }

        $imagePaths = $validVocabs->map(fn($v) => $resolvePath($v->marker_path));

        $outDir  = Storage::disk('public')->path('mind');
        if (!is_dir($outDir)) {
            mkdir($outDir, 0755, true);
        }
        $outFile = $outDir . DIRECTORY_SEPARATOR . $kelas->kode_kelas . '.mind';
        $scriptPath = base_path('scripts/mind-compiler/compile.js');
        $imagesArg  = implode(',', $imagePaths->toArray());

        $result = Process::timeout(360)->run(['node', $scriptPath, '--images=' . $imagesArg, '--out=' . $outFile]);

        if (!$result->successful()) {
            Log::error('MindCompiler failed for kelas ' . $kelas->kode_kelas . ': ' . $result->errorOutput() . ' | stdout: ' . $result->output());
            return;
        }

        $output = json_decode(trim($result->output()), true);
        $totalTargets = $output['total_targets'] ?? $validVocabs->count();
        // order[targetIndex] = imageIndex — petakan posisi gambar ke target_index
        $order = $output['order'] ?? $validVocabs->keys()->toArray();

        foreach ($order as $targetIndex => $imageIndex) {
            $vocab = $validVocabs->get($imageIndex);
            $vocab?->update(['target_index' => $targetIndex]);
        }

        $mindPath   = 'mind/' . $kelas->kode_kelas . '.mind';
        $mindTarget = MindTarget::firstOrCreate(['class_id' => $kelas->id]);
        $mindTarget->update([
            'mind_path'     => $mindPath,
            'total_targets' => $totalTargets,
            'compiled_at'   => now(),
        ]);

        Log::info('MindCompiler OK: ' . $kelas->kode_kelas . ' — ' . $totalTargets . ' target(s)');
    }
}
