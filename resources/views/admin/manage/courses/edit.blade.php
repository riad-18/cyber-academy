@extends('layouts.admin')

@section('title', 'Edit Course — Cyber Academy Admin')

@section('content')
    <main class="dash">
        <a class="link" href="{{ route('admin.dashboard') }}">← Back to dashboard</a>

        <div class="dash-head">
            <div>
                <h1 class="dash-title" style="margin-top: 10px">Edit course</h1>
                <p class="auth-sub">Update course details, difficulty, hours, or cover artwork.</p>
            </div>
            <a class="btn btn-ghost" href="{{ route('admin.quizzes.questions', ['quiz' => $course['slug']]) }}">❓ Manage questions</a>
        </div>

        @if (session('status'))
            <p class="notice">{{ session('status') }}</p>
        @endif

        @include('admin.manage.courses._form', [
            'action' => route('admin.courses.update', ['course' => $course['slug']]),
            'isEdit' => true,
            'course' => $course,
            'submitLabel' => 'Save Changes →',
        ])
    </main>
@endsection
