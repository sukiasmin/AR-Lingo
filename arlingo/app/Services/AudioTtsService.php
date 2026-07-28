<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Storage;

class AudioTtsService
{
    public function generate(string $text, string $voice): string
    {
        $text = trim($text);
        if ($text === '') {
            throw new \RuntimeException('Teks kosong, tidak bisa membuat audio.');
        }

        $outDir = Storage::disk('public')->path('audio');
        if (!is_dir($outDir)) {
            mkdir($outDir, 0755, true);
        }

        $filename = uniqid() . '.mp3';
        $outFile  = $outDir . DIRECTORY_SEPARATOR . $filename;
        $script   = base_path('scripts/tts/generate.py');

        $env = [];
        if (PHP_OS_FAMILY === 'Windows') {
            $env['SystemRoot'] = getenv('SystemRoot') ?: getenv('windir') ?: 'C:\\Windows';
        }

        $result = Process::timeout(60)->env($env)->run([
            config('tts.python'),
            $script,
            '--text=' . $text,
            '--voice=' . $voice,
            '--out=' . $outFile,
        ]);

        if (!$result->successful() || !file_exists($outFile)) {
            Log::error('AudioTts gagal untuk "' . $text . '": ' . $result->errorOutput() . ' | stdout: ' . $result->output());
            throw new \RuntimeException(trim($result->errorOutput()) ?: 'Proses TTS gagal dijalankan.');
        }

        return 'audio/' . $filename;
    }
}
