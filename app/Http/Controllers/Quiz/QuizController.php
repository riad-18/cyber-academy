<?php

namespace App\Http\Controllers\Quiz;

use App\Http\Controllers\Controller;
use App\Services\AcademyPreviewDataService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QuizController extends Controller
{
    public function show(string $quiz, AcademyPreviewDataService $previewData): View
    {
        $course = $previewData->findCourse($quiz);
        abort_if($course === null, 404);

        $questions = $previewData->questionsForCourse($quiz);

        return view('quiz.take', [
            'initialHat' => $course['team'],
            'quiz' => [
                'slug' => $course['slug'],
                'title' => $course['title'],
                'team_label' => $course['team_label'],
                'pass_percentage' => $previewData->defaultPassPercentage(),
                'questions' => $questions,
            ],
        ]);
    }

    public function submit(Request $request, string $quiz): RedirectResponse
    {
        $request->validate([
            'answer' => ['required', 'array', 'min:1'],
            'answer.*' => ['required', 'string'],
        ]);

        return back()
            ->withInput()
            ->with('status', 'Preview mode: connect QuizScoringService and database tables to grade and save attempts.');
    }
}
