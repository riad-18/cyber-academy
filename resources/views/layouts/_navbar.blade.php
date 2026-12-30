@php
    $navVariant = $navVariant ?? 'public';
@endphp

<header class="nav no-print">
    <a class="brand" href="{{ route('landing.index') }}">
        <svg class="brand-icon" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M8 6.5c0-1.4 1.8-2.5 4-2.5s4 1.1 4 2.5V13H8z" fill="currentColor"/>
            <path d="M3 15.5c0-1.3 4-2.5 9-2.5s9 1.2 9 2.5S17 18 12 18s-9-1.2-9-2.5z" fill="currentColor"/>
        </svg>
        <span>CYBER ACADEMY</span>
    </a>

    <nav class="nav-links" aria-label="Primary">
        <a href="{{ route('academy.index') }}" class="{{ request()->routeIs('academy.*') ? 'active' : '' }}">Learning Catalog</a>
        <a href="{{ route('academy.index') }}#courses">Wireshark &amp; Nmap Labs</a>
        <a href="{{ route('certificates.verify') }}" class="{{ request()->routeIs('certificates.verify') ? 'active' : '' }}">Verify Certificate</a>
    </nav>

    <div class="nav-actions">
        @if ($navVariant === 'auth')
            <span class="hat-pill"><i></i>Hat: <b data-text="label">Red Hat</b></span>
        @elseif ($navVariant === 'academy')
            <span class="hat-pill"><i></i>Hat: <b data-text="label">{{ $hatLabel ?? 'Red Hat' }}</b></span>
            @auth
                <form class="nav-logout-form" method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-ghost" type="submit">Log Out</button>
                </form>
            @else
                <a class="btn btn-ghost" href="{{ route('login') }}">Sign In</a>
            @endauth
        @else
            <a class="btn btn-ghost" href="{{ route('login') }}">Sign In</a>
        @endif
    </div>
</header>
