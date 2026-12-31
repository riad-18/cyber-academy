<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreQuestionRequest;
use App\Models\Course;
use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class QuizManageController extends Controller
{
    private const DEFAULT_PASS_PERCENTAGE = 70;

    public function questions(Course $course): View
    {
        $course->load(['hat', 'quiz.questions.options']);
        $questions = $course->quiz?->questions ?? collect();

        return view('admin.manage.quizzes.questions', [
            'course' => $course,
            'questions' => $questions,
            'passPercentage' => $course->quiz?->pass_percentage ?? self::DEFAULT_PASS_PERCENTAGE,
        ]);
    }

    public function storeQuestion(StoreQuestionRequest $request, Course $course): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($course, $data): void {
            $quiz = Quiz::withTrashed()->firstOrCreate(
                ['course_id' => $course->id],
                [
                    'title' => $course->title.' Quiz',
                    'pass_percentage' => self::DEFAULT_PASS_PERCENTAGE,
                    'is_published' => true,
                ],
            );

            if ($quiz->trashed()) {
                $quiz->restore();
            }

            $question = Question::create([
                'quiz_id' => $quiz->id,
                'question_text' => $data['question'],
                'explanation' => $data['explanation'] ?? null,
                'sort_order' => (int) $quiz->questions()->max('sort_order') + 1,
            ]);

            $order = 1;
            foreach (['a', 'b', 'c', 'd'] as $key) {
                $question->options()->create([
                    'option_key' => $key,
                    'option_text' => $data['option_'.$key],
                    'is_correct' => $data['correct'] === $key,
                    'sort_order' => $order++,
                ]);
            }
        });

        return redirect()
            ->route('admin.quizzes.questions', ['course' => $course->slug])
            ->with('status', 'Question added successfully.');
    }

    public function destroyQuestion(Course $course, Question $question): RedirectResponse
    {
        $question->load('quiz');
        abort_unless($question->quiz?->course_id === $course->id, 404);

        $question->delete();

        return redirect()
            ->route('admin.quizzes.questions', ['course' => $course->slug])
            ->with('status', 'Question removed successfully.');
    }
}
