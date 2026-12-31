@extends('layouts.admin')

@section('title', 'Admin Dashboard — Cyber Academy')

@section('content')
    <main class="dash">
        <div class="dash-head">
            <div>
                <h1 class="dash-title">Dashboard</h1>
                <p class="auth-sub">Hello admin, manage your academy courses and track quiz performance.</p>
            </div>
            <a class="btn btn-primary" href="{{ route('admin.courses.create') }}">+ Add Course</a>
        </div>

        @if (session('status'))
            <p class="notice">{{ session('status') }}</p>
        @endif

        <section id="admin-analytics" data-analytics-url="{{ route('internal.admin.analytics') }}">
            <div class="stats stats-4">
                <a class="stat stat-link" href="{{ route('admin.students.index') }}">
                    <p>Total Students <i></i></p>
                    <strong id="kpi-students" class="animate-pulse skeleton-bar">{{ $kpis['total_students'] }}</strong>
                    <span>View all students →</span>
                </a>
                <div class="stat">
                    <p>Quiz Attempts <i></i></p>
                    <strong id="kpi-attempts" class="animate-pulse skeleton-bar">—</strong>
                    <span>All submissions</span>
                </div>
                <div class="stat">
                    <p>Overall Pass Rate <i></i></p>
                    <strong id="kpi-pass-rate" class="animate-pulse skeleton-bar">—</strong>
                    <span>Across all quizzes</span>
                </div>
                <div class="stat">
                    <p>Certificates Issued <i></i></p>
                    <strong id="kpi-certificates" class="animate-pulse skeleton-bar">{{ $kpis['certificates_issued'] }}</strong>
                    <span>{{ $kpis['total_courses'] }} total courses</span>
                </div>
            </div>

            <p class="alert" id="analytics-empty" hidden>No quiz attempts recorded yet. Charts will appear once students submit quizzes.</p>

            <div class="charts-grid">
                <div class="chart-card">
                    <h3>Correct vs. Wrong Answers</h3>
                    <div class="chart-box">
                        <canvas id="chart-answers-ratio"></canvas>
                    </div>
                </div>
                <div class="chart-card">
                    <h3>Attempts &amp; Pass Rate by Course</h3>
                    <div class="chart-box">
                        <canvas id="chart-course-attempts"></canvas>
                    </div>
                </div>
            </div>

            <div class="chart-card" style="margin-bottom: 28px;">
                <h3>Hardest Questions</h3>
                <ul class="hardest-list" id="hardest-questions">
                    <li class="t-email">Loading analytics…</li>
                </ul>
            </div>
        </section>

        @if ($kpis['courses_without_quiz'] > 0)
            <p class="alert">⚠ {{ $kpis['courses_without_quiz'] }} course(s) have no quiz questions, so students cannot complete them. Click <b>❓ Questions</b> to add some.</p>
        @endif

        <div class="table-box">
            <table class="table">
                <thead>
                    <tr>
                        <th>Course</th>
                        <th>Team</th>
                        <th>Level</th>
                        <th>Hours</th>
                        <th>Quiz questions</th>
                        <th>Passed by</th>
                        <th class="th-actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($courses as $course)
                        <tr>
                            <td>
                                <div class="t-course">
                                    <img src="{{ $course['image_url'] }}" alt="{{ $course['title'] }}">
                                    <b>{{ $course['title'] }}</b>
                                </div>
                            </td>
                            <td><span class="team-badge team-{{ $course['team'] }}">{{ $course['team_label'] }}</span></td>
                            <td>{{ $course['level'] }}</td>
                            <td>{{ $course['hours'] }}</td>
                            <td>
                                @if ($course['question_count'] > 0)
                                    {{ $course['question_count'] }}
                                @else
                                    <span class="quiz-empty">⚠ None</span>
                                @endif
                            </td>
                            <td>{{ $course['passed_count'] }} {{ \Illuminate\Support\Str::plural('student', $course['passed_count']) }}</td>
                            <td>
                                <div class="actions">
                                    <a class="btn-action" href="{{ route('admin.lessons.index', ['course' => $course['slug']]) }}">Lessons</a>
                                    <a class="btn-action" href="{{ route('admin.quizzes.questions', ['course' => $course['slug']]) }}">❓ Questions</a>
                                    <a class="btn-action" href="{{ route('admin.courses.edit', ['course' => $course['slug']]) }}">✎ Edit</a>
                                    <form method="POST" action="{{ route('admin.courses.destroy', ['course' => $course['slug']]) }}" data-confirm="Archive this course?">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn-delete" type="submit">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="t-empty">No courses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
@endsection

@push('scripts')
    @vite(['resources/js/academy/charts.js'])
@endpush
