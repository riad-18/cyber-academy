@extends('layouts.admin')

@section('title', 'Students — Cyber Academy Admin')

@section('content')
    <main class="dash">
        <h1 class="dash-title">Students</h1>
        <p class="auth-sub">Everyone registered in the academy, their team, quiz progress and certificate.</p>

        @if (session('status'))
            <p class="notice">{{ session('status') }}</p>
        @endif

        <form class="filters" method="GET" action="{{ route('admin.students.index') }}">
            <div class="team-tabs">
                <a class="{{ $activeTeam === '' ? 'active' : '' }}" href="{{ route('admin.students.index', array_filter(['search' => $search])) }}">
                    All ({{ $counts['all'] }})
                </a>
                @foreach ($teams as $slug => $label)
                    <a class="{{ $activeTeam === $slug ? 'active' : '' }}" href="{{ route('admin.students.index', array_filter(['team' => $slug, 'search' => $search])) }}">
                        {{ $label }} ({{ $counts[$slug] ?? 0 }})
                    </a>
                @endforeach
            </div>

            <input type="hidden" name="team" value="{{ $activeTeam }}">
            <input class="search" type="search" name="search" value="{{ $search }}" placeholder="Search by name or email…">
            <button class="btn btn-ghost" type="submit">Search</button>
        </form>

        <div class="table-box">
            <table class="table">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Team</th>
                        <th>Quizzes passed</th>
                        <th>Certificate</th>
                        <th>Joined</th>
                        <th class="th-actions">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($students as $student)
                        <tr>
                            <td>
                                <b class="t-name">{{ $student['name'] }}</b>
                                <span class="t-email">{{ $student['email'] }}</span>
                            </td>
                            <td><span class="team-badge team-{{ $student['team'] }}">{{ $student['team_label'] }}</span></td>
                            <td>
                                <div class="mini-progress">
                                    <span>{{ $student['passed'] }} / {{ $student['total'] }}</span>
                                    <div class="progress-bar team-bar-{{ $student['team'] }}">
                                        <span style="width: {{ $student['progress_pct'] }}%"></span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if ($student['certificate_code'])
                                    <a class="cert-code" href="{{ route('certificates.verify', ['code' => $student['certificate_code']]) }}" target="_blank" rel="noopener">
                                        🎓 {{ $student['certificate_code'] }}
                                    </a>
                                @else
                                    <span class="t-email">—</span>
                                @endif
                            </td>
                            <td class="t-email">{{ $student['joined_on'] }}</td>
                            <td>
                                <div class="actions">
                                    <form method="POST" action="{{ route('admin.students.destroy', ['student' => $student['id']]) }}" data-confirm="Delete this student? Their progress and certificate will be deleted too.">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn-delete" type="submit">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="t-empty">No students match the current filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
@endsection
