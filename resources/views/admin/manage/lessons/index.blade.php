@extends('layouts.admin')

@section('title', 'Lessons — ' . $course->title)

@section('content')
    <main class="dash quiz">
        <a class="link" href="{{ route('admin.dashboard') }}">← Back to dashboard</a> &nbsp;·&nbsp;
        <a class="link" href="{{ route('admin.courses.edit', ['course' => $course->slug]) }}">✎ Edit this course</a>

        <h1 class="dash-title" style="margin-top: 10px">{{ $course->title }} — Lessons</h1>
        <p class="auth-sub">Add reading lessons and optional Wireshark or Nmap command examples.</p>

        @if (session('status'))
            <p class="notice">{{ session('status') }}</p>
        @endif

        @if ($errors->any())
            <p class="alert">{{ $errors->first() }}</p>
        @endif

        @forelse ($lessons as $index => $lesson)
            <div class="q">
                <div class="q-head">
                    <div>
                        <p class="q-title"><span>{{ $index + 1 }}.</span> {{ $lesson->title }}</p>
                        @if ($lesson->tool_name)
                            <span class="lesson-tool-tag">{{ $lesson->tool_name }}</span>
                        @endif
                    </div>
                    <div class="actions">
                        <a class="btn-action" href="{{ route('academy.lessons.show', ['course' => $course->slug, 'lesson' => $lesson->slug]) }}" target="_blank" rel="noopener">Preview</a>
                        <form method="POST" action="{{ route('admin.lessons.destroy', ['course' => $course->slug, 'lesson' => $lesson]) }}" data-confirm="Remove this lesson?">
                            @csrf
                            @method('DELETE')
                            <button class="btn-delete" type="submit">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <p class="alert">No lessons yet for this course. Add the first lesson below.</p>
        @endforelse

        <h2 class="section-title">Add a lesson</h2>

        <form class="auth-card admin-form" method="POST" action="{{ route('admin.lessons.store', ['course' => $course->slug]) }}">
            @csrf

            <label class="field">
                <span>Title</span>
                <input type="text" name="title" value="{{ old('title') }}" placeholder="e.g. Filtering HTTPS Traffic" required>
            </label>

            <label class="field">
                <span>Content (Markdown)</span>
                <textarea name="content_markdown" rows="5" placeholder="Write the lesson text using plain Markdown..." required>{{ old('content_markdown') }}</textarea>
            </label>

            <div class="form-row" style="grid-template-columns: 1fr 2fr;">
                <label class="field">
                    <span>Tool name (optional)</span>
                    <input type="text" name="tool_name" value="{{ old('tool_name') }}" placeholder="e.g. Wireshark">
                </label>

                <label class="field">
                    <span>Command example (optional)</span>
                    <input type="text" name="tool_command_example" value="{{ old('tool_command_example') }}" placeholder="e.g. tcp.port == 443 || http">
                </label>
            </div>

            <button class="btn btn-primary btn-block" type="submit">Add Lesson →</button>
        </form>
    </main>
@endsection
