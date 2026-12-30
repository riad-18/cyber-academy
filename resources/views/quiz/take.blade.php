@extends('layouts.app')

@section('title', 'Quiz — ' . $quiz['title'])

@section('navbar')
    <header class="nav no-print">
        <a class="brand" href="{{ route('landing.index') }}">CYBER ACADEMY</a>
        <div class="nav-actions">
            <span class="hat-pill"><i></i>Hat: <b data-text="label">{{ $quiz['team_label'] }}</b></span>
            <a class="btn btn-ghost" href="{{ route('academy.index') }}">← My courses</a>
        </div>
    </header>
@endsection

@section('content')
    <main class="dash quiz">
        <p class="eyebrow"><span class="eyebrow-dot"></span>COURSE QUIZ</p>
        <h1 class="dash-title">{{ $quiz['title'] }}</h1>
        <p class="auth-sub">Answer the questions. You need {{ $quiz['pass_percentage'] }}% to pass and complete the course.</p>

        @if (session('status'))
            <p class="notice">{{ session('status') }}</p>
        @endif

        @if ($errors->any())
            <p class="alert">{{ $errors->first() }}</p>
        @endif

        @if (empty($quiz['questions']))
            <p class="alert">No quiz questions have been added for this course yet.</p>
        @else
            <form method="POST" action="{{ route('quiz.submit', ['quiz' => $quiz['slug']]) }}">
                @csrf

                @foreach ($quiz['questions'] as $index => $question)
                    <fieldset class="q">
                        <legend><span>{{ $index + 1 }}.</span> {{ $question['text'] }}</legend>

                        @foreach ($question['options'] as $key => $label)
                            <label class="q-option">
                                <input type="radio" name="answer[{{ $question['id'] }}]" value="{{ $key }}" @checked(old('answer.' . $question['id']) === $key) required>
                                {{ $label }}
                            </label>
                        @endforeach
                    </fieldset>
                @endforeach

                <button class="btn btn-primary btn-block" type="submit">Submit answers →</button>
            </form>
        @endif
    </main>
@endsection
