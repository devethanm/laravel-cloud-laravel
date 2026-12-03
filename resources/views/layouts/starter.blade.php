<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $tab === 'home' ? $site['title'] : ucfirst($tab).' · '.$site['title'] }}</title>
    <meta name="description" content="{{ $site['tagline'] }}">
    <link rel="icon" href="/icon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="/demo.css">
</head>
<body style="--accent: {{ $site['accent'] }}; --on-accent: {{ $site['on_accent'] }}">
<main class="wrap">
    <header class="bar">
        <a class="brand" href="/"><img src="/icon.svg" alt="">{{ $site['repo'] }}</a>
        <nav class="tabs">
            <a href="/" @if ($tab === 'home') aria-current="page" @endif>Home</a>
            <a href="/performance" @if ($tab === 'performance') aria-current="page" @endif>Performance</a>
            <a href="/resources" @if ($tab === 'resources') aria-current="page" @endif>Resources</a>
        </nav>
    </header>

    @yield('content')

    <footer class="foot">
        <span>{{ config('demo.environment').'@'.substr((string) config('demo.commit'), 0, 7).' · '.gethostname() }}</span>
        <a href="{{ $site['repo_url'] }}">source on GitHub</a>
    </footer>
</main>
</body>
</html>
