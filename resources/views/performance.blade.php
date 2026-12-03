@extends('layouts.starter')

@section('content')
    @php($s = $status)
    @php($t = $status['timings_ms'])
    <div class="head">
        <h1>Performance</h1>
        <div class="meta"><span>measured on this request</span><span>php <b>{{ $s['runtime_version'] }}</b></span><span>laravel <b>{{ $s['framework_version'] }}</b></span></div>
    </div>

    <section class="grid">
        <div class="stat"><div class="label">request</div><div class="value">{{ $t['request'] }}<span class="unit">ms</span></div></div>
        <div class="stat"><div class="label">db round trip</div>@if ($t['db'] !== null)<div class="value">{{ $t['db'] }}<span class="unit">ms</span></div>@else<div class="value off">{{ $s['database'] }}</div>@endif</div>
        <div class="stat"><div class="label">cache round trip</div>@if ($t['cache'] !== null)<div class="value">{{ $t['cache'] }}<span class="unit">ms</span></div>@else<div class="value off">{{ $s['cache'] }}</div>@endif</div>
        <div class="stat"><div class="label">memory (rss)</div><div class="value">{{ $s['memory_rss_mb'] }}<span class="unit">MB</span></div></div>
        <div class="stat"><div class="label">worker uptime</div><div class="value">{{ $s['uptime_s'] }}<span class="unit">s</span></div></div>
        <div class="stat"><div class="label">visits</div>@if ($s['visits'] !== null)<div class="value">{{ $s['visits'] }}</div>@else<div class="value off">needs a database</div>@endif</div>
    </section>

    @php($q = $s['accent'])
    <section class="panel">
        <div class="panel-head">
            <span class="label">queues &amp; scheduler</span>
            <span class="note">every visit dispatches a job; a worker and the scheduler report back</span>
        </div>
        <div class="panel-body">
            @if ($q)
                <dl class="kv">
                    <dt>queue connection</dt><dd>{{ $q['queue_connection'] }}</dd>
                    <dt>pending jobs</dt><dd>{{ $q['pending_jobs'] ?? 'n/a' }}</dd>
                    <dt>last job: dispatch → processed</dt><dd>{{ $q['last_job_latency_ms'] !== null ? $q['last_job_latency_ms'].' ms' : 'no job processed yet' }}</dd>
                    <dt>last job processed</dt><dd>{{ $q['last_job_age_s'] !== null ? $q['last_job_age_s'].' s ago on '.$q['last_job_worker'] : '—' }}</dd>
                    <dt>last scheduler tick</dt><dd>{{ $q['last_schedule_tick_age_s'] !== null ? $q['last_schedule_tick_age_s'].' s ago' : 'scheduler not running' }}</dd>
                </dl>
            @else
                <p>Attach a database, then turn on the scheduler and add a queue worker, to watch jobs and scheduled tasks run.</p>
            @endif
        </div>
    </section>

    @isset($s['errors'])
        <section class="panel"><div class="panel-head"><span class="label">errors</span></div><div class="panel-body"><pre>{{ implode("\n", $s['errors']) }}</pre></div></section>
    @endisset
@endsection
