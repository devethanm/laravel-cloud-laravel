<?php

namespace App\Http\Controllers;

use App\Jobs\RecordHeartbeat;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Throwable;

class DemoController extends Controller
{
    public function home(): View
    {
        return $this->page('home', [
            'runtime' => 'PHP '.PHP_VERSION.' · Laravel '.app()->version(),
        ]);
    }

    public function performance(): View
    {
        return $this->page('performance', ['status' => $this->collect()]);
    }

    public function resources(): View
    {
        return $this->page('resources');
    }

    public function status(): JsonResponse
    {
        return response()->json($this->collect());
    }

    private function page(string $tab, array $data = []): View
    {
        return view($tab, [
            'site' => $this->site(),
            'tab' => $tab,
            ...$data,
        ]);
    }

    private function site(): array
    {
        static $site;

        return $site ??= json_decode(file_get_contents(base_path('site.json')), true);
    }

    private function collect(): array
    {
        $begin = microtime(true);
        $errors = [];
        $database = config('demo.database_attached');
        $cache = config('demo.cache_attached');

        [$visits, $dbMs] = $database
            ? $this->attempt('db', $errors, fn () => $this->recordVisit(), [null, null])
            : [null, null];
        $cacheMs = $cache ? $this->attempt('cache', $errors, fn () => $this->roundTrip(), null) : null;
        $queue = $database ? $this->attempt('queue', $errors, fn () => $this->queueAndSchedule(), null) : null;

        $status = [
            'app' => $this->site()['repo'],
            'framework' => 'Laravel',
            'framework_version' => app()->version(),
            'language' => 'php',
            'runtime_version' => PHP_VERSION,
            'environment' => config('demo.environment'),
            'commit' => substr((string) config('demo.commit'), 0, 7),
            'instance' => gethostname(),
            'uptime_s' => $this->uptime(),
            'memory_rss_mb' => $this->rssMb(),
            'database' => $database ? 'attached' : 'not attached',
            'cache' => $cache ? 'attached' : 'not attached',
            'timings_ms' => ['request' => null, 'db' => $dbMs, 'cache' => $cacheMs],
            'visits' => $visits,
            'accent' => $queue,
        ];

        if ($errors) {
            $status['errors'] = $errors;
        }

        $status['timings_ms']['request'] = $this->ms($begin);

        return $status;
    }

    private function recordVisit(): array
    {
        $begin = microtime(true);

        DB::insert('insert into visits default values');
        $count = DB::table('visits')->count();

        return [$count, $this->ms($begin)];
    }

    private function roundTrip(): float
    {
        $begin = microtime(true);

        Cache::put(demo_key('ping'), hrtime(true), 60);
        Cache::get(demo_key('ping'));

        return $this->ms($begin);
    }

    private function queueAndSchedule(): array
    {
        $last = Cache::get(demo_key('job:last'));
        $tick = Cache::get(demo_key('schedule:last'));

        RecordHeartbeat::dispatch(microtime(true));

        return [
            'queue_connection' => config('queue.default'),
            'pending_jobs' => config('queue.default') === 'database' ? DB::table('jobs')->count() : null,
            'last_job_latency_ms' => $last['latency_ms'] ?? null,
            'last_job_age_s' => $last ? (int) round(microtime(true) - $last['processed_at']) : null,
            'last_job_worker' => $last['worker'] ?? null,
            'last_schedule_tick_age_s' => $tick ? (int) round(microtime(true) - $tick) : null,
        ];
    }

    private function attempt(string $what, array &$errors, callable $callback, mixed $fallback): mixed
    {
        try {
            return $callback();
        } catch (Throwable $e) {
            $errors[] = $what.': '.$e->getMessage();

            return $fallback;
        }
    }

    private function uptime(): int
    {
        $started = @filemtime('/proc/self');

        return $started ? max(0, time() - $started) : 0;
    }

    private function rssMb(): float
    {
        $statm = @file_get_contents('/proc/self/statm');

        if (! $statm) {
            return round(memory_get_usage(true) / 1048576, 2);
        }

        return round(((int) explode(' ', $statm)[1]) * 4096 / 1048576, 2);
    }

    private function ms(float $begin): float
    {
        return round((microtime(true) - $begin) * 1000, 2);
    }
}
