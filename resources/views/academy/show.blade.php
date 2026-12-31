@extends('layouts.app')

@section('title', $course->title . ' — Cyber Academy')

@section('navbar')
    @include('layouts._navbar', ['navVariant' => 'academy', 'hatLabel' => $course->hat?->name ?? 'Red Hat'])
@endsection

@section('content')
    <main class="dash quiz">
        <a class="link" href="{{ route('academy.index') }}">← Back to courses</a>

        <div class="syllabus-head">
            @php
                $cover = $course->cover_image ?: 'shield.jpg';
                $coverUrl = str_starts_with($cover, 'courses/') ? asset('storage/' . $cover) : asset('images/' . $cover);
            @endphp
            <img class="syllabus-cover" src="{{ $coverUrl }}" alt="{{ $course->title }}">
            <div>
                <p class="eyebrow">
                    <span class="eyebrow-dot"></span>
                    {{ strtoupper($course->hat?->name ?? 'Cyber Academy') }} · {{ strtoupper($course->difficulty) }}
                </p>
                <h1 class="dash-title">{{ $course->title }}</h1>
                <p class="auth-sub">{{ $course->summary }}</p>
                <p class="course-foot">◷ {{ $course->hours }} Hours · {{ $course->lessons->count() }} {{ \Illuminate\Support\Str::plural('Lesson', $course->lessons->count()) }} · Free</p>
            </div>
        </div>

        <h2 class="section-title">Lessons</h2>

        @forelse ($course->lessons as $index => $lesson)
            <a class="lesson-row" href="{{ route('academy.lessons.show', ['course' => $course->slug, 'lesson' => $lesson->slug]) }}">
                <span class="lesson-num">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                <div class="lesson-row-info">
                    <b>{{ $lesson->title }}</b>
                    @if ($lesson->tool_name)
                        <span class="lesson-tool-tag">{{ $lesson->tool_name }}</span>
                    @endif
                </div>
                <span class="link">Read →</span>
            </a>
        @empty
            <p class="alert">No lessons have been published for this course yet.</p>
        @endforelse

        <div class="lesson-actions">
            @if ($quizId && $questionCount > 0)
                <a class="btn btn-primary" href="{{ route('quiz.show', ['quiz' => $quizId]) }}">Take the quiz →</a>
            @else
                <p class="course-noquiz" style="margin-top: 0; padding: 0 20px;">Quiz coming soon</p>
            @endif
        </div>
    </main>
@endsection
