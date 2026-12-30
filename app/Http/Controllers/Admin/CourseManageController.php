<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AcademyPreviewDataService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseManageController extends Controller
{
    public function create(AcademyPreviewDataService $previewData): View
    {
        return view('admin.manage.courses.create', [
            'teams' => $previewData->teams(),
            'levels' => $previewData->levels(),
            'courseImages' => $previewData->courseImages(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'team' => ['required', 'in:blue,white,red'],
            'level' => ['required', 'in:Beginner,Intermediate,Advanced'],
            'hours' => ['required', 'integer', 'min:1'],
            'image' => ['required', 'string'],
            'upload' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        return back()
            ->withInput($request->except('upload'))
            ->with('status', 'Preview mode: connect courses migration and Eloquent Course model to save new courses.');
    }

    public function edit(string $course, AcademyPreviewDataService $previewData): View
    {
        $record = $previewData->findCourse($course);
        abort_if($record === null, 404);

        return view('admin.manage.courses.edit', [
            'course' => $record,
            'teams' => $previewData->teams(),
            'levels' => $previewData->levels(),
            'courseImages' => $previewData->courseImages(),
        ]);
    }

    public function update(Request $request, string $course): RedirectResponse
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'team' => ['required', 'in:blue,white,red'],
            'level' => ['required', 'in:Beginner,Intermediate,Advanced'],
            'hours' => ['required', 'integer', 'min:1'],
            'image' => ['required', 'string'],
            'upload' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        return back()
            ->withInput($request->except('upload'))
            ->with('status', 'Preview mode: connect courses migration and Eloquent Course model to update courses.');
    }

    public function destroy(string $course): RedirectResponse
    {
        return redirect()
            ->route('admin.dashboard')
            ->with('status', 'Preview mode: connect soft-delete course logic to archive "' . $course . '".');
    }
}
