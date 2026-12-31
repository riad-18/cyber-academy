<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\QuizAttempt;
use App\Models\User;
use App\Services\AnalyticsService;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $courses = Course::with(['hat', 'quiz.questions'])
            ->orderBy('sort_order')
            ->get();

        $passedByQuiz = QuizAttempt::where('passed', true)
            ->selectRaw('quiz_id, COUNT(DISTINCT user_id) as passed_students')
            ->groupBy('quiz_id')
            ->pluck('passed_students', 'quiz_id');

        $courseRows = [];
        $coursesWithoutQuiz = 0;

        foreach ($courses as $course) {
            $questionCount = $course->quiz ? $course->quiz->questions->count() : 0;
            if ($questionCount === 0) {
                $coursesWithoutQuiz++;
            }

            $coverImage = $course->cover_image ?: 'shield.jpg';
            $imageUrl = str_starts_with($coverImage, 'courses/')
                ? asset('storage/'.$coverImage)
                : asset('images/'.$coverImage);

            $courseRows[] = [
                'slug' => $course->slug,
                'title' => $course->title,
                'team' => $course->hat?->slug ?? 'red',
                'team_label' => $course->hat?->name ?? 'Unassigned',
                'level' => ucfirst($course->difficulty),
                'hours' => $course->hours,
                'image_url' => $imageUrl,
                'is_published' => $course->is_published,
                'question_count' => $questionCount,
                'passed_count' => $course->quiz ? (int) ($passedByQuiz[$course->quiz->id] ?? 0) : 0,
            ];
        }

        return view('admin.dashboard.index', [
            'kpis' => [
                'total_students' => User::where('role', 'student')->count(),
                'total_courses' => $courses->count(),
                'certificates_issued' => Certificate::count(),
                'courses_without_quiz' => $coursesWithoutQuiz,
            ],
            'courses' => $courseRows,
        ]);
    }

    public function stats(AnalyticsService $analytics): JsonResponse
    {
        return response()->json($analytics->summary());
    }
}
