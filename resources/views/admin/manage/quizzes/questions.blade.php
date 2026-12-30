@extends('layouts.admin')

@section('title', 'Questions — Cyber Academy Admin')

@section('content')
    <main class="dash quiz">
        <a class="link" href="{{ route('admin.dashboard') }}">← Back to dashboard</a> &nbsp;·&nbsp;
        <a class="link" href="{{ route('admin.courses.edit', ['course' => $course['slug']]) }}">✎ Edit this course</a>

        <h1 class="dash-title" style="margin-top: 10px">{{ $course['title'] }}</h1>
        <p class="auth-sub">
            <span class="team-badge team-{{ $course['team'] }}">{{ $course['team_label'] }}</span>
            &nbsp; {{ count($questions) }} {{ \Illuminate\Support\Str::plural('question', count($questions)) }} · students need {{ $passPercentage }}% to pass
        </p>

        @if (session('status'))
            <p class="notice">{{ session('status') }}</p>
        @endif

        @if ($errors->any())
            <p class="alert">{{ $errors->first() }}</p>
        @endif

        @forelse ($questions as $index => $question)
            <div class="q">
                <div class="q-head">
                    <p class="q-title"><span>{{ $index + 1 }}.</span> {{ $question['text'] }}</p>
                    <div class="actions">
                        <a class="btn-action" href="#question-form">✎ Edit</a>
                        <form method="POST" action="{{ route('admin.quizzes.questions.destroy', ['quiz' => $course['slug'], 'question' => $question['id']]) }}" data-confirm="Delete this question?">
                            @csrf
                            @method('DELETE')
                            <button class="btn-delete" type="submit">Delete</button>
                        </form>
                    </div>
                </div>

                @foreach ($question['options'] as $key => $label)
                    <p class="q-option {{ $question['correct'] === $key ? 'q-correct' : '' }}">
                        <b>{{ strtoupper($key) }}</b> {{ $label }}
                    </p>
                @endforeach
            </div>
        @empty
            <p class="alert">No questions yet for this course. Add the first question below.</p>
        @endforelse

        <h2 class="section-title" id="question-form">Add a question</h2>

        <form class="auth-card admin-form" method="POST" action="{{ route('admin.quizzes.questions.store', ['quiz' => $course['slug']]) }}">
            @csrf

            <label class="field">
                <span>Question</span>
                <input type="text" name="question" value="{{ old('question') }}" placeholder="e.g. What does a firewall do?" required>
            </label>

            @foreach (['a', 'b', 'c', 'd'] as $opt)
                <div class="field">
                    <span>Option {{ strtoupper($opt) }}</span>
                    <div class="option-row">
                        <input type="text" name="option_{{ $opt }}" value="{{ old('option_' . $opt) }}" required>
                        <label class="check">
                            <input type="radio" name="correct" value="{{ $opt }}" @checked(old('correct', 'a') === $opt)> Correct
                        </label>
                    </div>
                </div>
            @endforeach

            <button class="btn btn-primary btn-block" type="submit">Add Question →</button>
        </form>
    </main>
@endsection
