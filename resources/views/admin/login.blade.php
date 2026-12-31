@extends('layouts.admin')

@section('title', 'Admin Sign In — Cyber Academy')

@section('navbar')
    <header class="nav">
        <a class="brand" href="{{ route('landing.index') }}">CYBER ACADEMY <span class="admin-tag">ADMIN</span></a>
    </header>
@endsection

@section('content')
    <main class="verify">
        <section class="auth-card">
            <h1>Admin panel.</h1>
            <p class="auth-sub">Sign in to manage courses.</p>

            @if (session('status'))
                <p class="notice">{{ session('status') }}</p>
            @endif

            @if ($errors->any())
                <p class="alert">{{ $errors->first() }}</p>
            @endif

            <form method="POST" action="{{ route('admin.login.submit') }}">
                @csrf

                <label class="field">
                    <span>Username</span>
                    <input type="text" name="username" value="{{ old('username') }}" placeholder="admin@gmail.com" autocomplete="username" required>
                </label>
                <label class="field">
                    <span>Password</span>
                    <input type="password" name="password" required>
                </label>
                <button class="btn btn-primary btn-block" type="submit">Sign In →</button>
            </form>
        </section>
    </main>
@endsection
