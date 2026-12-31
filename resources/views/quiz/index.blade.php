@extends('layouts.app')

@section('title', 'My Certificates — Cyber Academy')

@section('navbar')
    @include('layouts._navbar', ['navVariant' => 'academy'])
@endsection

@section('content')
    <main class="dash">
        <p class="eyebrow"><span class="eyebrow-dot"></span>ACHIEVEMENTS</p>
        <h1 class="dash-title">My Certificates</h1>
        <p class="auth-sub">Every certificate you have earned by passing a course quiz.</p>

        <div class="table-box">
            <table class="table">
                <thead>
                    <tr>
                        <th>Course</th>
                        <th>Team</th>
                        <th>Verification Code</th>
                        <th>Issued On</th>
                        <th class="th-actions">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($certificates as $certificate)
                        <tr>
                            <td><b>{{ $certificate->course?->title ?? 'Course' }}</b></td>
                            <td>
                                @if ($certificate->course?->hat)
                                    <span class="team-badge team-{{ $certificate->course->hat->slug }}">{{ $certificate->course->hat->name }}</span>
                                @else
                                    <span class="t-email">—</span>
                                @endif
                            </td>
                            <td>
                                <a class="cert-code" href="{{ route('certificates.verify', ['code' => $certificate->verification_code]) }}">
                                    {{ $certificate->verification_code }}
                                </a>
                            </td>
                            <td class="t-email">{{ $certificate->issued_at->format('M j, Y') }}</td>
                            <td>
                                <div class="actions">
                                    <a class="btn-action" href="{{ route('certificates.show', $certificate) }}">Open PDF view →</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="t-empty">No certificates yet. Pass a course quiz to earn your first one.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
@endsection
