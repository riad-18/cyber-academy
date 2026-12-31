<?php

namespace App\Services;

use App\Models\Certificate;
use App\Models\QuestionOption;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class QuizScoringService
{
    /**
     * @param  array<int, array{question_id: string, option_id: string}>  $submittedAnswers
     */
    public function grade(User $user, Quiz $quiz, array $submittedAnswers): QuizAttempt
    {
        return DB::transaction(function () use ($user, $quiz, $submittedAnswers): QuizAttempt {
            $totalQuestions = $quiz->questions()->count();
            $correctCount = 0;
            $seenQuestionIds = [];
            $answerRows = [];

            foreach ($submittedAnswers as $answer) {
                $questionId = $answer['question_id'];
                if (isset($seenQuestionIds[$questionId])) {
                    continue;
                }
                $seenQuestionIds[$questionId] = true;

                // Ensure the chosen option belongs to this question and this quiz.
                $option = QuestionOption::where('id', $answer['option_id'])
                    ->where('question_id', $questionId)
                    ->whereHas('question', fn ($query) => $query->where('quiz_id', $quiz->id))
                    ->first();

                if (! $option) {
                    throw ValidationException::withMessages([
                        'answers' => 'One or more submitted answers do not belong to this quiz.',
                    ]);
                }

                if ($option->is_correct) {
                    $correctCount++;
                }

                $answerRows[] = [
                    'question_id' => $questionId,
                    'selected_option_id' => $option->id,
                    'is_correct' => $option->is_correct,
                ];
            }

            $wrongCount = max(0, $totalQuestions - $correctCount);
            $scorePercentage = $totalQuestions > 0
                ? (int) round(($correctCount / $totalQuestions) * 100)
                : 0;
            $passed = $totalQuestions > 0 && $scorePercentage >= $quiz->pass_percentage;

            $attempt = QuizAttempt::create([
                'user_id' => $user->id,
                'quiz_id' => $quiz->id,
                'score_percentage' => $scorePercentage,
                'correct_count' => $correctCount,
                'wrong_count' => $wrongCount,
                'passed' => $passed,
                'completed_at' => now(),
            ]);

            foreach ($answerRows as $row) {
                $attempt->answers()->create($row);
            }

            if ($passed) {
                Certificate::firstOrCreate(
                    ['user_id' => $user->id, 'course_id' => $quiz->course_id],
                    [
                        'quiz_attempt_id' => $attempt->id,
                        'verification_code' => $this->generateUniqueCode(),
                        'issued_at' => now(),
                    ],
                );
            }

            return $attempt->load('certificate');
        });
    }

    private function generateUniqueCode(): string
    {
        do {
            $code = 'CA-'.strtoupper(Str::random(8));
        } while (Certificate::withTrashed()->where('verification_code', $code)->exists());

        return $code;
    }
}
