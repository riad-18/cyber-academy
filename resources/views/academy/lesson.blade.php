@extends('layouts.app')

@section('title', $lesson->title . ' — ' . $course->title)

@section('navbar')
    @include('layouts._navbar', ['navVariant' => 'academy', 'hatLabel' => $course->hat?->name ?? 'Red Hat'])
@endsection

@section('content')
    <main class="dash quiz">
        <a class="link" href="{{ route('academy.courses.show', ['course' => $course->slug]) }}">← Back to {{ $course->title }}</a>

        <p class="eyebrow" style="margin-top: 18px;">
            <span class="eyebrow-dot"></span>
            {{ strtoupper($course->title) }}
        </p>
        <h1 class="dash-title">{{ $lesson->title }}</h1>

        <article class="lesson-card">
            <div class="lesson-prose">
                {!! $lessonHtml !!}
            </div>

            @if ($lesson->tool_command_example)
                <div class="tool-card">
                    <div class="tool-card-head">
                        <span>{{ $lesson->tool_name ?: 'Command Example' }}</span>
                        <button class="btn-action" type="button" data-copy-target="tool-cmd">Copy command</button>
                    </div>
                    <pre class="tool-cmd"><code id="tool-cmd">{{ $lesson->tool_command_example }}</code></pre>
                </div>
            @endif
        </article>

        <nav class="lesson-nav" aria-label="Lesson navigation">
            <div>
                @if ($previousLesson)
                    <a class="btn btn-ghost" href="{{ route('academy.lessons.show', ['course' => $course->slug, 'lesson' => $previousLesson->slug]) }}">
                        ← {{ $previousLesson->title }}
                    </a>
                @endif
            </div>

            <div>
                @if ($nextLesson)
                    <a class="btn btn-primary" href="{{ route('academy.lessons.show', ['course' => $course->slug, 'lesson' => $nextLesson->slug]) }}">
                        Next: {{ $nextLesson->title }} →
                    </a>
                @elseif ($quizId && $hasQuiz)
                    <a class="btn btn-primary" href="{{ route('quiz.show', ['quiz' => $quizId]) }}">
                        Take the quiz →
                    </a>
                @endif
            </div>
        </nav>
    </main>
@endsection
