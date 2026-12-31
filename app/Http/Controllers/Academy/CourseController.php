<?php

namespace App\Http\Controllers\Academy;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\Hat;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $activeHat = $this->resolveActiveHat($request);

        $courses = $activeHat
            ? Course::published()
                ->where('hat_id', $activeHat->id)
                ->with(['quiz.questions'])
                ->orderBy('sort_order')
                ->get()
            : collect();

        $passedQuizIds = $user
            ? QuizAttempt::where('user_id', $user->id)
                ->where('passed', true)
                ->pluck('quiz_id')
                ->all()
            : [];

        $courseCards = [];
        $totalHours = 0;
        $passedCount = 0;

        foreach ($courses as $course) {
            $quiz = $course->quiz;
            $questionCount = $quiz ? $quiz->questions->count() : 0;
            $quizPassed = $quiz !== null && in_array($quiz->id, $passedQuizIds, true);

            $totalHours += $course->hours;
            if ($quizPassed) {
                $passedCount++;
            }

            $courseCards[] = [
                'slug' => $course->slug,
                'title' => $course->title,
                'description' => $course->summary,
                'level' => ucfirst($course->difficulty),
                'hours' => $course->hours,
                'image' => $course->cover_image ?: 'shield.jpg',
                'quiz_id' => $quiz?->id,
                'question_count' => $questionCount,
                'quiz_passed' => $quizPassed,
            ];
        }

        $totalCourses = count($courseCards);
        $percentage = $totalCourses > 0 ? (int) round(($passedCount / $totalCourses) * 100) : 0;

        $teamStudents = $activeHat
            ? User::where('role', 'student')
                ->where('preferred_hat_id', $activeHat->id)
                ->count()
            : 0;

        $latestCertificate = $user
            ? Certificate::where('user_id', $user->id)
                ->latest('issued_at')
                ->first()
            : null;

        return view('academy.index', [
            'initialHat' => $activeHat?->slug ?? 'red',
            'studentName' => $user?->name ?? 'Explorer',
            'track' => [
                'slug' => $activeHat?->slug ?? 'red',
                'name' => $activeHat?->name ?? 'Red Hat',
            ],
            'stats' => [
                'course_count' => $totalCourses,
                'total_hours' => $totalHours,
                'team_students' => $teamStudents,
            ],
            'progress' => [
                'passed' => $passedCount,
                'total' => $totalCourses,
                'percentage' => $percentage,
                'is_complete' => $latestCertificate !== null && $totalCourses > 0 && $passedCount >= $totalCourses,
            ],
            'certificateId' => $latestCertificate?->id,
            'certificateCode' => $latestCertificate?->verification_code,
            'courses' => $courseCards,
        ]);
    }

    public function show(Request $request, Course $course): View
    {
        $canViewDraft = $request->user()?->isAdmin() ?? false;
        abort_unless($course->is_published || $canViewDraft, 404);

        $course->load(['hat', 'lessons', 'quiz.questions']);

        return view('academy.show', [
            'initialHat' => $course->hat?->slug ?? 'red',
            'course' => $course,
            'quizId' => $course->quiz?->id,
            'questionCount' => $course->quiz ? $course->quiz->questions->count() : 0,
        ]);
    }

    private function resolveActiveHat(Request $request): ?Hat
    {
        $user = $request->user();
        if ($user && $user->preferredHat) {
            return $user->preferredHat;
        }

        $requestedSlug = (string) $request->query('hat', 'red');
        $hat = Hat::where('slug', $requestedSlug)->first();

        return $hat ?? Hat::orderBy('sort_order')->first();
    }
}
