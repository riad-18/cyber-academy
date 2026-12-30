@extends('layouts.app')

@section('title', 'Verify Certificate — Cyber Academy')

@section('content')
    <main class="verify">
        <section class="auth-card">
            <h1>Verify a certificate.</h1>
            <p class="auth-sub">Enter the certificate ID, for example CA-3F9A1C7B.</p>

            <form method="GET" action="{{ route('certificates.verify') }}">
                <label class="field">
                    <span>Certificate ID</span>
                    <input type="text" name="code" placeholder="CA-XXXXXXXX" value="{{ $code }}" required>
                </label>
                <button class="btn btn-primary btn-block" type="submit">Verify →</button>
            </form>

            @if ($result)
                <div class="verify-ok">
                    <p>✓ Valid certificate</p>
                    <b>{{ $result['student_name'] }}</b>
                    <span>{{ $result['team_label'] }} track · issued {{ $result['issued_on'] }}</span>
                </div>
            @elseif ($searched)
                <p class="alert">No valid certificate was found for code "{{ $code }}".</p>
            @endif
        </section>
    </main>
@endsection
