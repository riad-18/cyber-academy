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
        $hats = Hat::orderBy('sort_order')->get();
        $activeSelection = $this->resolveSelection($request, $hats);
        $showingAll = $activeSelection === 'all';
        $activeHat = $showingAll ? null : $hats->firstWhere('slug', $activeSelection);

        $coursesQuery = Course::published()->with(['hat', 'quiz.questions'])->orderBy('sort_order');
        if (! $showingAll && $activeHat) {
            $coursesQuery->where('hat_id', $activeHat->id);
        } elseif (! $showingAll && ! $activeHat) {
            $coursesQuery->whereRaw('1 = 0');
        }
        $courses = $coursesQuery->get();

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
                'team' => $course->hat?->slug ?? 'red',
                'team_label' => $course->hat?->name ?? 'General',
                'quiz_id' => $quiz?->id,
                'question_count' => $questionCount,
                'quiz_passed' => $quizPassed,
            ];
        }

        $totalCourses = count($courseCards);
        $percentage = $totalCourses > 0 ? (int) round(($passedCount / $totalCourses) * 100) : 0;

        $teamStudentsQuery = User::where('role', 'student');
        if (! $showingAll && $activeHat) {
            $teamStudentsQuery->where('preferred_hat_id', $activeHat->id);
        }
        $teamStudents = $teamStudentsQuery->count();

        $latestCertificate = $user
            ? Certificate::where('user_id', $user->id)
                ->latest('issued_at')
                ->first()
            : null;

        $themeHat = $activeHat?->slug ?? ($user?->preferredHat?->slug ?? 'red');

        return view('academy.index', [
            'initialHat' => $themeHat,
            'lockHatToServer' => ! $showingAll,
            'studentName' => $user?->name ?? 'Explorer',
            'hats' => $hats,
            'activeSelection' => $activeSelection,
            'showingAll' => $showingAll,
            'track' => [
                'slug' => $showingAll ? 'all' : ($activeHat?->slug ?? 'red'),
                'name' => $showingAll ? 'All Tracks' : ($activeHat?->name ?? 'Red Hat'),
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
            'lockHatToServer' => true,
            'course' => $course,
            'quizId' => $course->quiz?->id,
            'questionCount' => $course->quiz ? $course->quiz->questions->count() : 0,
        ]);
    }

    private function resolveSelection(Request $request, $hats): string
    {
        $validSlugs = $hats->pluck('slug')->all();
        $requested = (string) $request->query('hat', '');

        if ($requested === 'all' || in_array($requested, $validSlugs, true)) {
            $request->session()->put('active_hat', $requested);

            return $requested;
        }

        $sessionHat = (string) $request->session()->get('active_hat', '');
        if ($sessionHat === 'all' || in_array($sessionHat, $validSlugs, true)) {
            return $sessionHat;
        }

        $userHatSlug = $request->user()?->preferredHat?->slug;
        if ($userHatSlug && in_array($userHatSlug, $validSlugs, true)) {
            return $userHatSlug;
        }

        if (in_array('red', $validSlugs, true)) {
            return 'red';
        }

        return $validSlugs[0] ?? 'red';
    }
}
