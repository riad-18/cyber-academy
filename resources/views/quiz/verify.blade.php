@extends('layouts.app')

@section('title', 'Verify Certificate — Cyber Academy')

@section('content')
    <main class="verify">
        <section class="auth-card">
            <h1>Verify a certificate.</h1>
            <p class="auth-sub">Enter the certificate ID, for example CA-D282861F.</p>

            <form method="GET" action="{{ route('certificates.verify') }}">
                <label class="field">
                    <span>Certificate ID</span>
                    <input type="text" name="code" placeholder="CA-XXXXXXXX" value="{{ $code }}" required>
                </label>
                <button class="btn btn-primary btn-block" type="submit">Verify →</button>
            </form>

            @if ($certificate)
                <div class="verify-ok">
                    <p>✓ Valid certificate</p>
                    <b>{{ $certificate->user?->name ?? 'Student' }}</b>
                    <span>{{ $certificate->course?->hat?->name ?? 'Cyber Academy' }} track · issued {{ $certificate->issued_at->format('F j, Y') }}</span>
                </div>
            @elseif ($searched)
                <p class="alert">No valid certificate was found for code "{{ $code }}".</p>
            @endif
        </section>
    </main>
@endsection
