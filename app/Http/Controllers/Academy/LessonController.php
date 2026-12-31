<?php

namespace App\Http\Controllers\Academy;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class LessonController extends Controller
{
    public function show(Request $request, Course $course, Lesson $lesson): View
    {
        $canViewDraft = $request->user()?->isAdmin() ?? false;
        abort_unless($course->is_published || $canViewDraft, 404);
        abort_unless($lesson->course_id === $course->id, 404);

        $course->load(['hat', 'quiz.questions']);
        $lessons = $course->lessons()->get();

        $previousLesson = null;
        $nextLesson = null;

        foreach ($lessons as $index => $item) {
            if ($item->id === $lesson->id) {
                $previousLesson = $index > 0 ? $lessons[$index - 1] : null;
                $nextLesson = $index < $lessons->count() - 1 ? $lessons[$index + 1] : null;
                break;
            }
        }

        // Strip raw HTML and unsafe links so admin Markdown cannot introduce XSS.
        $lessonHtml = Str::markdown($lesson->content_markdown, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);

        return view('academy.lesson', [
            'initialHat' => $course->hat?->slug ?? 'red',
            'lockHatToServer' => true,
            'course' => $course,
            'lesson' => $lesson,
            'lessonHtml' => $lessonHtml,
            'previousLesson' => $previousLesson,
            'nextLesson' => $nextLesson,
            'quizId' => $course->quiz?->id,
            'hasQuiz' => $course->quiz !== null && $course->quiz->questions->count() > 0,
        ]);
    }
}
