@extends('layouts.admin')

@section('title', 'Admin Dashboard — Cyber Academy')

@section('content')
    <main class="dash">
        <div class="dash-head">
            <div>
                <h1 class="dash-title">Dashboard</h1>
                <p class="auth-sub">Hello admin, manage your academy courses.</p>
            </div>
            <a class="btn btn-primary" href="{{ route('admin.courses.create') }}">+ Add Course</a>
        </div>

        @if (session('status'))
            <p class="notice">{{ session('status') }}</p>
        @endif

        <div class="stats">
            <a class="stat stat-link" href="{{ route('admin.students.index') }}">
                <p>Total Students <i></i></p>
                <strong>{{ $kpis['total_students'] }}</strong>
                <span>View all students →</span>
            </a>
            <div class="stat">
                <p>Total Courses <i></i></p>
                <strong>{{ $kpis['total_courses'] }}</strong>
                <span>Blue · White · Red</span>
            </div>
            <div class="stat">
                <p>Certificates Issued <i></i></p>
                <strong>{{ $kpis['certificates_issued'] }}</strong>
                <span>Completed tracks</span>
            </div>
        </div>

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
                                    <img src="{{ asset('images/' . $course['image']) }}" alt="{{ $course['title'] }}">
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
                                    <a class="btn-action" href="{{ route('admin.quizzes.questions', ['quiz' => $course['slug']]) }}">❓ Questions</a>
                                    <a class="btn-action" href="{{ route('admin.courses.edit', ['course' => $course['slug']]) }}">✎ Edit</a>
                                    <form method="POST" action="{{ route('admin.courses.destroy', ['course' => $course['slug']]) }}" data-confirm="Delete this course?">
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
