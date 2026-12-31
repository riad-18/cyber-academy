@extends('layouts.app')

@section('title', 'Quiz — ' . ($course?->title ?? $quiz->title))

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
        <p class="eyebrow"><span class="eyebrow-dot"></span>COURSE QUIZ</p>
        <h1 class="dash-title">{{ $course?->title ?? $quiz->title }}</h1>
        <p class="auth-sub">Answer the questions. You need {{ $quiz->pass_percentage }}% to pass and complete the course.</p>

        <p class="alert" id="quiz-error" role="alert" hidden></p>

        @if ($quiz->questions->isEmpty())
            <p class="alert">No quiz questions have been added for this course yet.</p>
        @else
            <form id="quiz-form" data-submit-url="{{ route('internal.quizzes.submit', $quiz) }}" data-no-loading>
                @csrf

                @foreach ($quiz->questions as $index => $question)
                    <fieldset class="q" data-question-id="{{ $question->id }}">
                        <legend><span>{{ $index + 1 }}.</span> {{ $question->question_text }}</legend>

                        @foreach ($question->options as $option)
                            <label class="q-option">
                                <input type="radio" name="answer[{{ $question->id }}]" value="{{ $option->id }}" required>
                                {{ $option->option_text }}
                            </label>
                        @endforeach
                    </fieldset>
                @endforeach

                <button class="btn btn-primary btn-block" id="quiz-submit-btn" type="submit">Submit answers →</button>
            </form>
        @endif
    </main>
@endsection

@push('scripts')
    @vite(['resources/js/academy/quiz.js'])
@endpush
