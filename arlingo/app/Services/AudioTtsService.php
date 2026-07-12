<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Storage;

class AudioTtsService
{
    /**
     * Buat berkas MP3 dari teks memakai edge-tts (via skrip Python).
     *
     * Mengembalikan path relatif pada disk "public" (mis. "audio/abc123.mp3")
     * dengan pola yang sama seperti audio hasil unggahan guru, sehingga bisa
     * langsung disimpan ke kolom audio_id_path / audio_en_path.
     *
     * @throws \RuntimeException bila pembuatan audio gagal (mis. tanpa internet).
     */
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

        // Di Windows, `php artisan serve` menyaring environment dan bisa tidak
        // meneruskan SystemRoot ke proses anak. Tanpa itu, inisialisasi Winsock
        // Python gagal ("WinError 10106") saat `import asyncio`. Kita injeksikan
        // ulang secara eksplisit agar TTS tetap jalan di balik web server.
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
