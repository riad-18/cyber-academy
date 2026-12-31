<?php

namespace App\Services;

use App\Models\AttemptAnswer;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\Question;
use App\Models\QuizAttempt;
use App\Models\User;

class AnalyticsService
{
    public function getKpis(): array
    {
        $totalStudents = User::where('role', 'student')->count();
        $totalAttempts = QuizAttempt::count();
        $passedAttempts = QuizAttempt::where('passed', true)->count();
        $certificatesIssued = Certificate::count();

        $overallPassRate = $totalAttempts > 0
            ? round(($passedAttempts / $totalAttempts) * 100, 1)
            : 0;

        return [
            'total_students' => $totalStudents,
            'total_attempts' => $totalAttempts,
            'overall_pass_rate' => $overallPassRate,
            'certificates_issued' => $certificatesIssued,
        ];
    }

    public function getAnswersBreakdown(): array
    {
        return [
            'correct' => AttemptAnswer::where('is_correct', true)->count(),
            'wrong' => AttemptAnswer::where('is_correct', false)->count(),
        ];
    }

    public function getAttemptsByCourse(): array
    {
        $courses = Course::with(['quiz.attempts'])->orderBy('sort_order')->get();
        $result = [];

        foreach ($courses as $course) {
            $attempts = $course->quiz?->attempts ?? collect();
            $total = $attempts->count();
            if ($total === 0) {
                continue;
            }

            $passed = $attempts->where('passed', true)->count();
            $result[] = [
                'course' => $course->title,
                'attempts' => $total,
                'pass_rate' => round(($passed / $total) * 100, 1),
            ];
        }

        return $result;
    }

    public function getHardestQuestions(int $limit = 5): array
    {
        $questions = Question::withCount([
            'attemptAnswers as total_answers_count',
            'attemptAnswers as wrong_answers_count' => fn ($query) => $query->where('is_correct', false),
        ])->get();

        $items = [];
        foreach ($questions as $question) {
            if ($question->total_answers_count === 0) {
                continue;
            }

            $wrongRate = round(($question->wrong_answers_count / $question->total_answers_count) * 100, 1);
            $items[] = [
                'question' => $question->question_text,
                'wrong_rate' => $wrongRate,
            ];
        }

        usort($items, fn (array $a, array $b): int => $b['wrong_rate'] <=> $a['wrong_rate']);

        return array_slice($items, 0, $limit);
    }

    public function summary(): array
    {
        return [
            'kpis' => $this->getKpis(),
            'answers_breakdown' => $this->getAnswersBreakdown(),
            'attempts_by_course' => $this->getAttemptsByCourse(),
            'hardest_questions' => $this->getHardestQuestions(),
        ];
    }
}
