@extends('layouts.admin')

@section('title', 'Add Course — Cyber Academy Admin')

@section('content')
    <main class="dash">
        <a class="link" href="{{ route('admin.dashboard') }}">← Back to dashboard</a>

        <div class="dash-head">
            <div>
                <h1 class="dash-title" style="margin-top: 10px">Add a course</h1>
                <p class="auth-sub">The course will appear only to students of the chosen team.</p>
            </div>
        </div>

        @if (session('status'))
            <p class="notice">{{ session('status') }}</p>
        @endif

        @include('admin.manage.courses._form', [
            'action' => route('admin.courses.store'),
            'isEdit' => false,
            'course' => null,
            'submitLabel' => 'Add Course →',
        ])
    </main>
@endsection
