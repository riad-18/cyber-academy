@extends('layouts.app')

@section('title', 'My Courses — Cyber Academy')

@section('navbar')
    @include('layouts._navbar', ['navVariant' => 'academy', 'hatLabel' => $track['name']])
@endsection

@section('content')
    <main class="dash">
        <p class="eyebrow"><span class="eyebrow-dot"></span>{{ $showingAll ? 'ALL HAT TRACKS' : strtoupper($track['name']) . ' TRACK' }}</p>
        <h1 class="dash-title">Welcome, {{ $studentName }}.</h1>
        <p class="auth-sub">{{ $showingAll ? 'Browse published courses from every hat track.' : 'These are your ' . $track['name'] . ' courses. Switch tracks anytime below.' }}</p>

        @if ($hats->isNotEmpty())
            <div class="filters" style="margin-bottom: 22px;">
                <div class="team-tabs" role="tablist" aria-label="Switch hat track">
                    <a class="{{ $activeSelection === 'all' ? 'active' : '' }}" href="{{ route('academy.index', ['hat' => 'all']) }}">All Tracks</a>
                    @foreach ($hats as $hat)
                        <a class="{{ $activeSelection === $hat->slug ? 'active' : '' }}" href="{{ route('academy.index', ['hat' => $hat->slug]) }}">{{ $hat->name }}</a>
                    @endforeach
                </div>
            </div>
        @endif

        @if (session('status'))
            <p class="notice">{{ session('status') }}</p>
        @endif

        <div class="stats">
            <div class="stat">
                <p>Your Courses <i></i></p>
                <strong>{{ $stats['course_count'] }}</strong>
                <span>Available now</span>
            </div>
            <div class="stat">
                <p>Total Hours <i></i></p>
                <strong>{{ $stats['total_hours'] }}</strong>
                <span>Self-paced</span>
            </div>
            <div class="stat">
                <p>Students in your team <i></i></p>
                <strong>{{ $stats['team_students'] }}</strong>
                <span>{{ $track['name'] }}</span>
            </div>
        </div>

        <div class="progress-box">
            <div class="progress-info">
                <p><strong>{{ $progress['passed'] }} / {{ $progress['total'] }}</strong> quizzes passed</p>
                <div class="progress-bar">
                    <span style="width: {{ $progress['percentage'] }}%"></span>
                </div>
            </div>

            @if ($progress['is_complete'])
                <a class="btn btn-primary" href="{{ route('certificates.show', ['certificate' => $certificateId]) }}">View certificate →</a>
            @else
                <p class="progress-hint">Pass every course quiz to unlock your certificate.</p>
            @endif
        </div>

        <div class="courses" id="courses">
            @foreach ($courses as $course)
                <article class="course">
                    <a class="course-img" href="{{ route('academy.courses.show', ['course' => $course['slug']]) }}">
                        <img src="{{ str_starts_with($course['image'], 'courses/') ? asset('storage/' . $course['image']) : asset('images/' . $course['image']) }}" alt="{{ $course['title'] }}">
                        <span class="badge">{{ strtoupper($course['level']) }}</span>
                    </a>
                    <div class="course-body">
                        <p class="course-org">Cyber Academy @if ($showingAll) · <span class="team-badge team-{{ $course['team'] }}">{{ $course['team_label'] }}</span>@endif</p>
                        <p class="course-meta">Career Path · Self-paced</p>
                        <h3><a href="{{ route('academy.courses.show', ['course' => $course['slug']]) }}">{{ $course['title'] }}</a></h3>
                        <p class="course-desc">{{ $course['description'] }}</p>
                        <p class="course-foot">◷ {{ $course['hours'] }} Hours · Free</p>

                        @if ($course['quiz_passed'])
                            <p class="course-done">✓ Quiz passed</p>
                        @elseif ($course['question_count'] > 0)
                            <a class="btn btn-ghost btn-block" href="{{ route('academy.courses.show', ['course' => $course['slug']]) }}">Open course →</a>
                        @else
                            <a class="btn btn-ghost btn-block" href="{{ route('academy.courses.show', ['course' => $course['slug']]) }}">Open lessons →</a>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </main>
@endsection
