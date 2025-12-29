<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class FailQueuedJobs extends Command
{
    protected $signature = 'queue:fail-all';
    protected $description = 'Pindahkan semua job antre ke failed_jobs secara manual (Laravel 9 + database driver)';

    public function handle()
    {
        $jobs = DB::table('jobs')->get();

        if ($jobs->isEmpty()) {
            $this->info("✅ Tidak ada job yang sedang antre.");
            return;
        }

        foreach ($jobs as $job) {
            DB::table('failed_jobs')->insert([
                'uuid' => (string) Str::uuid(),
                'connection' => 'database', // ← gunakan fixed string
                'queue' => $job->queue ?? 'default',
                'payload' => $job->payload,
                'exception' => 'Job digagalkan secara manual via queue:fail-all',
                'failed_at' => Carbon::now(),
            ]);

            DB::table('jobs')->where('id', $job->id)->delete();
        }

        $this->info("🚫 Semua job berhasil dipindahkan ke tabel failed_jobs.");
    }
}
