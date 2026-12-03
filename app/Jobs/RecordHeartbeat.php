<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Cache;

class RecordHeartbeat implements ShouldQueue
{
    use Queueable;

    public function __construct(public float $dispatchedAt) {}

    public function handle(): void
    {
        $processedAt = microtime(true);

        Cache::put(demo_key('job:last'), [
            'dispatched_at' => $this->dispatchedAt,
            'processed_at' => $processedAt,
            'latency_ms' => round(($processedAt - $this->dispatchedAt) * 1000, 2),
            'worker' => gethostname(),
        ], now()->addDay());
    }
}
