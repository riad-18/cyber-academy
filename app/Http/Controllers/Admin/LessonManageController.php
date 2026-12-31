<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLessonRequest;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class LessonManageController extends Controller
{
    public function index(Course $course): View
    {
        $course->load(['hat', 'lessons']);

        return view('admin.manage.lessons.index', [
            'course' => $course,
            'lessons' => $course->lessons,
        ]);
    }

    public function store(StoreLessonRequest $request, Course $course): RedirectResponse
    {
        $data = $request->validated();

        Lesson::create([
            'course_id' => $course->id,
            'slug' => $this->generateUniqueSlug($course, $data['title']),
            'title' => $data['title'],
            'content_markdown' => $data['content_markdown'],
            'tool_name' => $data['tool_name'] ?: null,
            'tool_command_example' => $data['tool_command_example'] ?: null,
            'sort_order' => (int) $course->lessons()->max('sort_order') + 1,
        ]);

        return redirect()
            ->route('admin.lessons.index', ['course' => $course->slug])
            ->with('status', 'Lesson added successfully.');
    }

    public function destroy(Course $course, Lesson $lesson): RedirectResponse
    {
        abort_unless($lesson->course_id === $course->id, 404);
        $lesson->delete();

        return redirect()
            ->route('admin.lessons.index', ['course' => $course->slug])
            ->with('status', 'Lesson removed successfully.');
    }

    private function generateUniqueSlug(Course $course, string $title): string
    {
        $base = Str::slug($title) ?: 'lesson';
        $slug = $base;
        $counter = 2;

        while (Lesson::withTrashed()->where('course_id', $course->id)->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
