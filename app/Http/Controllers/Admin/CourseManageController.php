<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Course;
use App\Models\Hat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CourseManageController extends Controller
{
    private const COURSE_IMAGES = ['analyst.jpg', 'red-desk.jpg', 'servers.jpg', 'shield.jpg', 'team.jpg'];

    private const LEVELS = ['Beginner', 'Intermediate', 'Advanced'];

    public function create(): View
    {
        return view('admin.manage.courses.create', [
            'teams' => $this->teamOptions(),
            'levels' => self::LEVELS,
            'courseImages' => self::COURSE_IMAGES,
        ]);
    }

    public function store(StoreCourseRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $hat = Hat::where('slug', $data['team'])->first();

        $coverImage = $request->hasFile('upload')
            ? $request->file('upload')->store('courses', 'public')
            : $data['image'];

        Course::create([
            'hat_id' => $hat?->id,
            'slug' => $this->generateUniqueSlug($data['title']),
            'title' => $data['title'],
            'summary' => $data['description'],
            'difficulty' => Str::lower($data['level']),
            'hours' => $data['hours'],
            'cover_image' => $coverImage,
            'is_published' => $data['is_published'],
            'sort_order' => (int) Course::max('sort_order') + 1,
        ]);

        return redirect()
            ->route('admin.dashboard')
            ->with('status', 'Course created successfully.');
    }

    public function edit(Course $course): View
    {
        $course->load('hat');

        return view('admin.manage.courses.edit', [
            'course' => [
                'slug' => $course->slug,
                'title' => $course->title,
                'description' => $course->summary,
                'team' => $course->hat?->slug ?? 'blue',
                'level' => ucfirst($course->difficulty),
                'hours' => $course->hours,
                'image' => $course->cover_image ?: self::COURSE_IMAGES[0],
                'is_published' => $course->is_published,
            ],
            'teams' => $this->teamOptions(),
            'levels' => self::LEVELS,
            'courseImages' => self::COURSE_IMAGES,
        ]);
    }

    public function update(UpdateCourseRequest $request, Course $course): RedirectResponse
    {
        $data = $request->validated();
        $hat = Hat::where('slug', $data['team'])->first();

        $coverImage = $request->hasFile('upload')
            ? $request->file('upload')->store('courses', 'public')
            : $data['image'];

        $course->update([
            'hat_id' => $hat?->id,
            'title' => $data['title'],
            'summary' => $data['description'],
            'difficulty' => Str::lower($data['level']),
            'hours' => $data['hours'],
            'cover_image' => $coverImage,
            'is_published' => $data['is_published'],
        ]);

        return redirect()
            ->route('admin.dashboard')
            ->with('status', 'Course updated successfully.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        $course->delete();

        return redirect()
            ->route('admin.dashboard')
            ->with('status', 'Course archived successfully.');
    }

    private function teamOptions(): array
    {
        $hats = Hat::orderBy('sort_order')->pluck('name', 'slug')->all();

        return $hats !== [] ? $hats : [
            'blue' => 'Blue Hat',
            'white' => 'White Hat',
            'red' => 'Red Hat',
        ];
    }

    private function generateUniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'course';
        $slug = $base;
        $counter = 2;

        while (Course::withTrashed()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
