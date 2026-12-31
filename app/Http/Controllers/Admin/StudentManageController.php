<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Hat;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentManageController extends Controller
{
    public function index(Request $request): View
    {
        $hats = Hat::orderBy('sort_order')->get();
        $teams = $hats->pluck('name', 'slug')->all();
        $activeTeam = array_key_exists((string) $request->query('team', ''), $teams)
            ? (string) $request->query('team')
            : '';
        $search = trim((string) $request->query('search', ''));

        $counts = ['all' => User::where('role', 'student')->count()];
        foreach ($hats as $hat) {
            $counts[$hat->slug] = User::where('role', 'student')
                ->where('preferred_hat_id', $hat->id)
                ->count();
        }

        $query = User::where('role', 'student')
            ->with(['preferredHat', 'certificates'])
            ->orderByDesc('created_at');

        if ($activeTeam !== '') {
            $selectedHat = $hats->firstWhere('slug', $activeTeam);
            $query->where('preferred_hat_id', $selectedHat?->id);
        }

        if ($search !== '') {
            $query->where(function ($subQuery) use ($search): void {
                $like = '%'.$search.'%';
                $subQuery->where('name', 'like', $like)
                    ->orWhere('email', 'like', $like);
            });
        }

        $students = $query->get();
        $coursesPerHat = Course::published()
            ->selectRaw('hat_id, COUNT(*) as total_courses')
            ->groupBy('hat_id')
            ->pluck('total_courses', 'hat_id');

        $passedByUser = QuizAttempt::where('passed', true)
            ->selectRaw('user_id, COUNT(DISTINCT quiz_id) as passed_quizzes')
            ->groupBy('user_id')
            ->pluck('passed_quizzes', 'user_id');

        $studentRows = [];
        foreach ($students as $student) {
            $hat = $student->preferredHat;
            $total = $hat ? (int) ($coursesPerHat[$hat->id] ?? 0) : 0;
            $passed = (int) ($passedByUser[$student->id] ?? 0);
            $progressPct = $total > 0 ? min(100, (int) round(($passed / $total) * 100)) : 0;
            $latestCert = $student->certificates->sortByDesc('issued_at')->first();

            $studentRows[] = [
                'id' => $student->id,
                'name' => $student->name,
                'email' => $student->email,
                'team' => $hat?->slug ?? 'red',
                'team_label' => $hat?->name ?? 'Unassigned',
                'passed' => $passed,
                'total' => $total,
                'progress_pct' => $progressPct,
                'certificate_code' => $latestCert?->verification_code,
                'joined_on' => $student->created_at?->format('M j, Y') ?? '—',
            ];
        }

        return view('admin.manage.students.index', [
            'teams' => $teams,
            'counts' => $counts,
            'activeTeam' => $activeTeam,
            'search' => $search,
            'students' => $studentRows,
        ]);
    }

    public function destroy(User $student): RedirectResponse
    {
        abort_if($student->isAdmin(), 403, 'Administrator accounts cannot be deleted here.');
        $student->delete();

        return redirect()
            ->route('admin.students.index')
            ->with('status', 'Student archived successfully.');
    }
}
