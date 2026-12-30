<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AcademyPreviewDataService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QuizManageController extends Controller
{
    public function questions(string $quiz, AcademyPreviewDataService $previewData): View
    {
        $course = $previewData->findCourse($quiz);
        abort_if($course === null, 404);

        return view('admin.manage.quizzes.questions', [
            'course' => $course,
            'questions' => $previewData->questionsForCourse($quiz),
            'passPercentage' => $previewData->defaultPassPercentage(),
        ]);
    }

    public function storeQuestion(Request $request, string $quiz): RedirectResponse
    {
        $request->validate([
            'question' => ['required', 'string', 'max:500'],
            'option_a' => ['required', 'string', 'max:255'],
            'option_b' => ['required', 'string', 'max:255'],
            'option_c' => ['required', 'string', 'max:255'],
            'option_d' => ['required', 'string', 'max:255'],
            'correct' => ['required', 'in:a,b,c,d'],
        ]);

        return back()
            ->withInput()
            ->with('status', 'Preview mode: connect questions and question_options tables to persist new questions.');
    }

    public function destroyQuestion(string $quiz, string $question): RedirectResponse
    {
        return redirect()
            ->route('admin.quizzes.questions', ['quiz' => $quiz])
            ->with('status', 'Preview mode: connect soft-delete logic to remove question #' . $question . '.');
    }
}
