@extends('layouts.app')

@section('title', 'Create Account — Cyber Academy')

@section('navbar')
    @include('layouts._navbar', ['navVariant' => 'auth'])
@endsection

@section('content')
    <main class="auth">
        <section class="auth-hero">
            <h1 class="hero-title" data-text="title">RED HAT</h1>

            <div class="hero-hats">
                <img class="hero-hat" data-hat-img="blue" src="{{ asset('images/hat-blue.jpg') }}" alt="Blue hat">
                <img class="hero-hat" data-hat-img="white" src="{{ asset('images/hat-white.jpg') }}" alt="White hat">
                <img class="hero-hat" data-hat-img="red" src="{{ asset('images/hat-red.jpg') }}" alt="Red hat">
            </div>

            <p class="auth-eyebrow" data-text="eyebrow">03 / OFFENSIVE &amp; RED HAT</p>
            <h2 class="auth-headline" data-text="headline">Adversarial simulation, recon &amp; active probing.</h2>
        </section>

        <section class="auth-card">
            <h1>Join the academy.</h1>
            <p class="auth-sub">Pick your starting hat — you can switch anytime inside the Academy.</p>

            @if (session('status'))
                <p class="notice">{{ session('status') }}</p>
            @endif

            @if ($errors->any())
                <p class="alert">{{ $errors->first() }}</p>
            @endif

            <form method="POST" action="{{ route('register.submit') }}">
                @csrf

                <label class="field">
                    <span>Full name</span>
                    <input type="text" name="name" placeholder="Your name" value="{{ old('name') }}" required>
                </label>

                <label class="field">
                    <span>Email</span>
                    <input type="email" name="email" placeholder="you@example.com" value="{{ old('email') }}" required>
                </label>

                <label class="field">
                    <span>Password</span>
                    <input type="password" name="password" placeholder="At least 6 characters" minlength="6" required>
                </label>

                <div class="field">
                    <span>Choose your team</span>
                    <div class="segmented segmented-full">
                        <label data-set-hat="blue"><input type="radio" name="team" value="blue" @checked(old('team', 'red') === 'blue')>Blue</label>
                        <label data-set-hat="white"><input type="radio" name="team" value="white" @checked(old('team', 'red') === 'white')>White</label>
                        <label data-set-hat="red"><input type="radio" name="team" value="red" @checked(old('team', 'red') === 'red')>Red</label>
                    </div>
                </div>

                <button class="btn btn-primary btn-block" type="submit">Create Account →</button>
            </form>

            <div class="divider"><span>or</span></div>
            <button class="btn btn-google btn-block" type="button" disabled aria-disabled="true" title="Google OAuth is not connected yet">
                <svg viewBox="0 0 48 48" width="18" height="18" aria-hidden="true">
                    <path fill="#FFC107" d="M43.6 20.5H42V20H24v8h11.3C33.7 32.7 29.2 36 24 36c-6.6 0-12-5.4-12-12s5.4-12 12-12c3.1 0 5.8 1.2 7.9 3.1l5.7-5.7C34 6.1 29.3 4 24 4 12.9 4 4 12.9 4 24s8.9 20 20 20 20-8.9 20-20c0-1.3-.1-2.4-.4-3.5z"/>
                    <path fill="#FF3D00" d="M6.3 14.7l6.6 4.8C14.7 15.1 19 12 24 12c3.1 0 5.8 1.2 7.9 3.1l5.7-5.7C34 6.1 29.3 4 24 4 16.3 4 9.7 8.3 6.3 14.7z"/>
                    <path fill="#4CAF50" d="M24 44c5.2 0 9.9-2 13.4-5.2l-6.2-5.2C29.2 35.1 26.7 36 24 36c-5.2 0-9.6-3.3-11.3-8l-6.5 5C9.5 39.6 16.2 44 24 44z"/>
                    <path fill="#1976D2" d="M43.6 20.5H42V20H24v8h11.3c-.8 2.2-2.2 4.2-4.1 5.6l6.2 5.2C37 39.2 44 34 44 24c0-1.3-.1-2.4-.4-3.5z"/>
                </svg>
                Continue with Google
            </button>

            <p class="auth-switch">Already have an account? <a class="link" href="{{ route('login') }}">Sign in</a></p>
        </section>
    </main>
@endsection
