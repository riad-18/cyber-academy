<?php

namespace App\Http\Controllers\Quiz;

use App\Http\Controllers\Controller;
use App\Http\Requests\SubmitQuizRequest;
use App\Models\Certificate;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Services\QuizScoringService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class QuizController extends Controller
{
    public function show(Quiz $quiz): View
    {
        $quiz->load(['course.hat', 'questions.options']);
        $course = $quiz->course;

        $canViewDraft = auth()->user()?->isAdmin() ?? false;
        abort_unless(($course?->is_published && $quiz->is_published) || $canViewDraft, 404);

        return view('quiz.take', [
            'initialHat' => $course?->hat?->slug ?? 'red',
            'lockHatToServer' => true,
            'quiz' => $quiz,
            'course' => $course,
        ]);
    }

    public function submit(
        SubmitQuizRequest $request,
        Quiz $quiz,
        QuizScoringService $scoringService,
    ): JsonResponse {
        $quiz->load('course');
        $canViewDraft = $request->user()->isAdmin();
        abort_unless(($quiz->course?->is_published && $quiz->is_published) || $canViewDraft, 404);

        $attempt = $scoringService->grade(
            $request->user(),
            $quiz,
            $request->validated('answers'),
        );

        $certificate = Certificate::where('user_id', $request->user()->id)
            ->where('course_id', $quiz->course_id)
            ->first();

        return response()->json([
            'attempt_id' => $attempt->id,
            'score_percentage' => $attempt->score_percentage,
            'correct_count' => $attempt->correct_count,
            'wrong_count' => $attempt->wrong_count,
            'passed' => $attempt->passed,
            'certificate_code' => $certificate?->verification_code,
            'redirect_url' => route('quiz.result', $attempt),
        ]);
    }

    public function result(QuizAttempt $attempt): View
    {
        Gate::authorize('view', $attempt);

        $attempt->load([
            'quiz.course.hat',
            'quiz.questions.options',
            'answers',
        ]);

        $answersByQuestion = [];
        foreach ($attempt->answers as $answer) {
            $answersByQuestion[$answer->question_id] = $answer;
        }

        $certificate = Certificate::where('user_id', $attempt->user_id)
            ->where('course_id', $attempt->quiz->course_id)
            ->first();

        return view('quiz.result', [
            'initialHat' => $attempt->quiz->course?->hat?->slug ?? 'red',
            'lockHatToServer' => true,
            'attempt' => $attempt,
            'quiz' => $attempt->quiz,
            'course' => $attempt->quiz->course,
            'answersByQuestion' => $answersByQuestion,
            'certificate' => $certificate,
        ]);
    }
}
