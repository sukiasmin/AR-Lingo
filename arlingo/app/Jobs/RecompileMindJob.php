<?php

namespace App\Jobs;

use App\Models\Classes;
use App\Services\MindCompilerService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class RecompileMindJob implements ShouldQueue
{
    use Queueable;

    public function __construct(public Classes $kelas) {}

    // GUNA: Menjalankan recompile .mind di background queue agar guru tidak menunggu.
    public function handle(MindCompilerService $compiler): void
    {
        $compiler->recompile($this->kelas);
    }
}

