<!DOCTYPE html>
<html lang="en" data-hat="{{ $initialHat ?? 'red' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin — Cyber Academy')</title>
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
    @vite(['resources/css/app.css', 'resources/css/style.css', 'resources/css/auth.css', 'resources/js/academy/theme-sync.js'])
    @stack('head')
</head>
<body>
    @hasSection('navbar')
        @yield('navbar')
    @else
        @include('layouts._admin_navbar')
    @endif

    @yield('content')

    @include('layouts._footer')

    @stack('scripts')
</body>
</html>
