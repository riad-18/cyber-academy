<!DOCTYPE html>
<html lang="en" data-hat="{{ $initialHat ?? 'red' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Cyber Academy</title>
    <script>
        (function () {
            const allowed = ['blue', 'white', 'red'];
            const saved = localStorage.getItem('cyberAcademy.hat');
            document.documentElement.dataset.hat = allowed.includes(saved) ? saved : @json($initialHat ?? 'red');
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Inter+Tight:wght@800;900&display=swap" rel="stylesheet">
    @viteReactRefresh
    @vite(['resources/css/app.css', 'resources/css/style.css', 'resources/js/landing/main.jsx'])
</head>
<body>
    <div id="hat-hero-root" data-hats="{{ json_encode($hats) }}" data-academy-url="{{ route('academy.index') }}" hidden></div>

    <header class="nav">
        <a class="brand" href="{{ route('landing.index') }}">
            <svg class="brand-icon" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M8 6.5c0-1.4 1.8-2.5 4-2.5s4 1.1 4 2.5V13H8z" fill="currentColor"/>
                <path d="M3 15.5c0-1.3 4-2.5 9-2.5s9 1.2 9 2.5S17 18 12 18s-9-1.2-9-2.5z" fill="currentColor"/>
            </svg>
            <span>CYBER ACADEMY</span>
        </a>

        <nav class="nav-links" aria-label="Primary">
            <a class="active" href="{{ route('academy.index') }}">Learning Catalog</a>
            <a href="{{ route('academy.index') }}#courses">Wireshark &amp; Nmap Labs</a>
            <a href="{{ route('certificates.verify') }}">Verify Certificate</a>
        </nav>

        <div class="nav-actions">
            <div class="hat-select">
                <button class="hat-select-btn" id="hatSelectBtn" type="button" aria-haspopup="listbox" aria-expanded="false">
                    <span class="dots"><i class="d-blue"></i><i class="d-white"></i><i class="d-red"></i></span>
                    <span>Hat: <b id="hatSelectLabel">{{ $hats['red']['label'] }}</b></span>
                    <svg class="chev" viewBox="0 0 12 12" aria-hidden="true"><path d="M3 4.5 6 7.5 9 4.5" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </button>
                <ul class="hat-menu" id="hatMenu" role="listbox">
                    @foreach ($hats as $slug => $hat)
                        <li role="option" data-set-hat="{{ $slug }}"><i class="d-{{ $slug }}"></i>{{ $hat['label'] }}</li>
                    @endforeach
                </ul>
            </div>
            <a class="btn btn-ghost" href="{{ route('login') }}">Sign In</a>
        </div>
    </header>

    <main class="hero">
        <div class="hero-stage">
            <h1 class="hero-title" id="heroTitle">{{ $hats['red']['title'] }}</h1>
            <div class="hero-glow"></div>
            <div class="hero-hats">
                @foreach ($hats as $slug => $hat)
                    <img class="hero-hat" data-hat-img="{{ $slug }}" src="{{ asset('images/' . $hat['image']) }}" alt="{{ $hat['label'] }}">
                @endforeach
                <div id="hat-hero-3d" class="hero-hat-3d" aria-hidden="true"></div>
            </div>
        </div>

        <section class="panel">
            <div class="panel-info">
                <p class="eyebrow"><span class="eyebrow-dot"></span><span id="eyebrow">{{ $hats['red']['eyebrow'] }}</span></p>
                <h2 id="headline">{{ $hats['red']['headline'] }}</h2>
                <p class="desc" id="desc">{{ $hats['red']['desc'] }}</p>
            </div>

            <div class="panel-switch">
                <p class="switch-label">SWITCH HAT THEME ANYTIME</p>
                <div class="segmented" role="tablist">
                    @foreach ($hats as $slug => $hat)
                        <button type="button" data-set-hat="{{ $slug }}"><i class="d-{{ $slug }}"></i>{{ $hat['short'] }}</button>
                    @endforeach
                </div>
            </div>

            <div class="panel-cta">
                <a class="btn btn-primary" href="{{ route('register') }}">Enter the Academy <span aria-hidden="true">→</span></a>
                <p class="hint">Theme persists into Academy &amp; Admin</p>
            </div>
        </section>
    </main>

    @include('layouts._footer')
</body>
</html>
