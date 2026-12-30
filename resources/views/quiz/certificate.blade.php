@extends('layouts.app')

@section('title', 'Certificate — Cyber Academy')

@section('navbar')
    <header class="nav no-print">
        <a class="brand" href="{{ route('landing.index') }}">CYBER ACADEMY</a>
        <div class="nav-actions">
            <a class="btn btn-ghost" href="{{ route('academy.index') }}">← Back to courses</a>
            <button class="btn btn-primary" type="button" id="printCertBtn">Print / Save as PDF</button>
        </div>
    </header>
@endsection

@section('content')
    <main class="cert-page">
        <div class="cert">
            <img class="cert-hat" src="{{ asset('images/' . $certificate['hat_image']) }}" alt="{{ $certificate['team_label'] }}">

            <p class="cert-brand">CYBER ACADEMY</p>
            <h1 class="cert-title">Certificate of Completion</h1>

            <p class="cert-text">This certifies that</p>
            <p class="cert-name">{{ $certificate['student_name'] }}</p>
            <p class="cert-text">has successfully completed the <b class="cert-team">{{ $certificate['team_label'] }}</b> track:</p>

            <ul class="cert-courses">
                @foreach ($certificate['courses'] as $courseTitle)
                    <li>{{ $courseTitle }}</li>
                @endforeach
            </ul>

            <div class="cert-foot">
                <div>
                    <span>Issued on</span>
                    <b>{{ $certificate['issued_on'] }}</b>
                </div>
                <div>
                    <span>Certificate ID</span>
                    <b>{{ $certificate['code'] }}</b>
                </div>
            </div>

            <p class="cert-verify">Verify at {{ route('certificates.verify', ['code' => $certificate['code']]) }}</p>
        </div>
    </main>
@endsection

@push('scripts')
    <script>
        document.getElementById('printCertBtn')?.addEventListener('click', () => window.print());
    </script>
@endpush
