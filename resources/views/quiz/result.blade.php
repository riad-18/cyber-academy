@extends('layouts.app')

@section('title', 'Quiz Result — ' . ($course?->title ?? $quiz->title))

@section('navbar')
    <header class="nav no-print">
        <a class="brand" href="{{ route('landing.index') }}">CYBER ACADEMY</a>
        <div class="nav-actions">
            <span class="hat-pill"><i></i>Hat: <b data-text="label">{{ $course?->hat?->name ?? 'Red Hat' }}</b></span>
            <a class="btn btn-ghost" href="{{ route('academy.index') }}">← My courses</a>
        </div>
    </header>
@endsection

@section('content')
    <main class="dash quiz">
        <p class="eyebrow"><span class="eyebrow-dot"></span>QUIZ RESULT</p>
        <h1 class="dash-title">{{ $course?->title ?? $quiz->title }}</h1>

        <div class="result {{ $attempt->passed ? 'result-pass' : 'result-fail' }}">
            <strong>{{ $attempt->score_percentage }}%</strong>
            <div>
                <b>{{ $attempt->passed ? 'You passed!' : 'Not quite yet' }}</b>
                <span>{{ $attempt->correct_count }} correct · {{ $attempt->wrong_count }} wrong · {{ $quiz->pass_percentage }}% required</span>
            </div>

            @if ($certificate)
                <a class="btn btn-primary" href="{{ route('certificates.show', $certificate) }}">View certificate →</a>
            @else
                <a class="btn btn-ghost" href="{{ route('quiz.show', $quiz) }}">Retake quiz →</a>
            @endif
        </div>

        @foreach ($quiz->questions as $index => $question)
            @php
                $answer = $answersByQuestion[$question->id] ?? null;
                $isCorrect = $answer?->is_correct ?? false;
            @endphp

            <div class="q {{ $isCorrect ? 'q-right' : 'q-wrong' }}">
                <p class="q-title"><span>{{ $index + 1 }}.</span> {{ $question->question_text }}</p>

                @foreach ($question->options as $option)
                    @php
                        $picked = $answer && $answer->selected_option_id === $option->id;
                    @endphp
                    <p class="q-option {{ $option->is_correct ? 'q-correct' : '' }}">
                        <b>{{ strtoupper($option->option_key) }}</b>
                        {{ $option->option_text }}
                        @if ($picked && ! $option->is_correct)
                            <span class="t-email">(Your choice)</span>
                        @endif
                    </p>
                @endforeach

                <p class="q-note">
                    {{ $isCorrect ? '✓ Correct' : '✗ Incorrect' }}
                    @if ($question->explanation)
                        — {{ $question->explanation }}
                    @endif
                </p>
            </div>
        @endforeach
    </main>
@endsection
