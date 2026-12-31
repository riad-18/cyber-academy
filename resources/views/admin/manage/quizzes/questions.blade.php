@extends('layouts.admin')

@section('title', 'Questions — Cyber Academy Admin')

@section('content')
    <main class="dash quiz">
        <a class="link" href="{{ route('admin.dashboard') }}">← Back to dashboard</a> &nbsp;·&nbsp;
        <a class="link" href="{{ route('admin.courses.edit', ['course' => $course->slug]) }}">✎ Edit this course</a>

        <h1 class="dash-title" style="margin-top: 10px">{{ $course->title }}</h1>
        <p class="auth-sub">
            @if ($course->hat)
                <span class="team-badge team-{{ $course->hat->slug }}">{{ $course->hat->name }}</span>
            @endif
            &nbsp; {{ $questions->count() }} {{ \Illuminate\Support\Str::plural('question', $questions->count()) }} · students need {{ $passPercentage }}% to pass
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
                    <p class="q-title"><span>{{ $index + 1 }}.</span> {{ $question->question_text }}</p>
                    <div class="actions">
                        <form method="POST" action="{{ route('admin.quizzes.questions.destroy', ['course' => $course->slug, 'question' => $question]) }}" data-confirm="Delete this question?">
                            @csrf
                            @method('DELETE')
                            <button class="btn-delete" type="submit">Delete</button>
                        </form>
                    </div>
                </div>

                @foreach ($question->options as $option)
                    <p class="q-option {{ $option->is_correct ? 'q-correct' : '' }}">
                        <b>{{ strtoupper($option->option_key) }}</b> {{ $option->option_text }}
                    </p>
                @endforeach

                @if ($question->explanation)
                    <p class="t-email" style="margin-top: 10px;">Explanation: {{ $question->explanation }}</p>
                @endif
            </div>
        @empty
            <p class="alert">No questions yet for this course. Add the first question below.</p>
        @endforelse

        <h2 class="section-title" id="question-form">Add a question</h2>

        <form class="auth-card admin-form" method="POST" action="{{ route('admin.quizzes.questions.store', ['course' => $course->slug]) }}">
            @csrf

            <label class="field">
                <span>Question</span>
                <input type="text" name="question" value="{{ old('question') }}" placeholder="e.g. What does a firewall do?" required>
            </label>

            <label class="field">
                <span>Explanation (optional, shown after submission)</span>
                <input type="text" name="explanation" value="{{ old('explanation') }}" placeholder="Short reason why the right answer is correct">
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
