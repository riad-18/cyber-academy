# 05 — Backend Architecture, Services & Internal JSON API

> **Navigation:** [← 04 — Auth & Security](./04_AUTH_AND_SECURITY.md) | [Index](./README.md) | [06 — Frontend & 3D Hero →](./06_FRONTEND_AND_3D_HERO.md)

## What This File Is For
This document defines every URL route in our app, how Controllers, FormRequests, and Services split responsibilities (Pragmatic SOLID), and the exact JSON contracts used by our interactive Quiz Runner and Admin Analytics charts.

## Watch Before Writing Backend Code
* **Resource Controllers & CRUD:** [Laravel Controller Resource Methods Step-by-Step (Dani Krossing)](https://www.youtube.com/watch?v=XAwQUUr1obM)
* **Clean Form Validation:** [Laravel Form Request Validation (Code With ERaufi)](https://www.youtube.com/watch?v=8Wc3bAzwbik)
* **Moving Logic to Services:** [Laravel Code from Controller into Service: The Right Way (Laravel Daily)](https://www.youtube.com/watch?v=Lf_ftXDkWv0)
* **Dynamic Charts with JSON:** [Create Dynamic Charts with JSON, JavaScript, and Chart.js (Digital Fox)](https://www.youtube.com/watch?v=XPOSEf40SkQ)

---

## Strict Directory & File Rules

| File Responsibility | Exact Directory | Naming Convention | Strict Rule |
| :--- | :--- | :--- | :--- |
| **Route Definitions** | `routes/web.php` | Single file (grouped by prefix) | Never write SQL or logic inside route closures |
| **Academy Controllers** | `app/Http/Controllers/Academy/` | `CourseController.php`, `LessonController.php` | Read-only display methods; max ~20 lines per method |
| **Quiz & Cert Controllers** | `app/Http/Controllers/Quiz/` | `QuizController.php`, `CertificateController.php` | Delegate all math & scoring to `QuizScoringService` |
| **Admin Controllers** | `app/Http/Controllers/Admin/` | `DashboardController.php`, `CourseManageController.php` | Protected by `['auth', 'admin']` middleware |
| **Validation Rules** | `app/Http/Requests/` | `StoreCourseRequest.php`, `SubmitQuizRequest.php` | All `$request->validate()` rules live here |
| **Business Logic** | `app/Services/` | `QuizScoringService.php`, `AnalyticsService.php` | Pure PHP/Eloquent logic — never call `return view()` |

---

## Complete Route Map (`routes/web.php`)

### 1. Public & Student Blade Routes
| Method | URL | Controller Method | Purpose |
| :--- | :--- | :--- | :--- |
| `GET` | `/` | `LandingController@index` | Renders Blade shell hosting the 3D React Hat Island |
| `GET` | `/academy` | `Academy\CourseController@index` | Hat intro + published Course catalog |
| `GET` | `/academy/courses/{course:slug}` | `Academy\CourseController@show` | Course syllabus & lesson list |
| `GET` | `/academy/courses/{course:slug}/{lesson:slug}` | `Academy\LessonController@show` | Lesson reader + Wireshark/Nmap tool card |
| `GET` | `/quiz/{quiz}` | `Quiz\QuizController@show` | Interactive quiz page (`auth` required) |
| `GET` | `/quiz/attempts/{attempt}` | `Quiz\QuizController@result` | Score breakdown & explanations (`auth` + Policy) |
| `GET` | `/my-certificates` | `Quiz\CertificateController@index` | Logged-in student's earned certificates |
| `GET` | `/certificates/{certificate}` | `Quiz\CertificateController@show` | Printable / PDF certificate view (`auth` + Policy) |
| `GET` | `/certificates/verify/{code}` | `Quiz\CertificateController@verify` | Public verification page (checks `CYB-2026-XXXX`) |

### 2. Admin Blade Routes (`middleware(['auth', 'admin'])`, prefix `/admin`)
| Method | URL | Controller Method | Purpose |
| :--- | :--- | :--- | :--- |
| `GET` | `/admin/dashboard` | `Admin\DashboardController@index` | KPI summary cards + Chart.js containers |
| `RESOURCE` | `/admin/manage/courses` | `Admin\CourseManageController` | Full CRUD (`index, create, store, edit, update, destroy`) |
| `RESOURCE` | `/admin/manage/lessons` | `Admin\LessonManageController` | Full CRUD for lessons & tool examples |
| `RESOURCE` | `/admin/manage/quizzes` | `Admin\QuizManageController` | Full CRUD for quizzes & questions |

### 3. Internal JSON Endpoints (Same Session Auth + CSRF — No Separate API Tokens)
We keep these inside `routes/web.php` under `/internal/` so Vanilla JS `fetch()` calls automatically share the user's Laravel login session and CSRF protection (see [04 — Auth & Security](./04_AUTH_AND_SECURITY.md)):

| Method | URL | Middleware | Purpose |
| :--- | :--- | :--- | :--- |
| `POST` | `/internal/quizzes/{quiz}/submit` | `auth` | Grades answers via `QuizScoringService`, saves attempt + certificate, returns JSON result |
| `GET` | `/internal/admin/analytics` | `auth`, `admin` | Returns aggregated KPIs, right/wrong ratios, and hardest questions for Chart.js |

---

## Exact JSON Contracts (Frontend & Backend Must Match)

### Endpoint A: Submit Quiz (`POST /internal/quizzes/{quiz}/submit`)
**Request Body (sent by `resources/js/academy/quiz.js`):**
```json
{
  "answers": [
    { "question_id": "9d4e2a10-...", "option_id": "9d4e2b88-..." },
    { "question_id": "9d4e2c11-...", "option_id": "9d4e2d99-..." }
  ]
}
```
**Success Response (`200 OK`):**
```json
{
  "attempt_id": "9d4e9f01-...",
  "score_percentage": 80,
  "correct_count": 4,
  "wrong_count": 1,
  "passed": true,
  "certificate_code": "CYB-2026-8F4A",
  "redirect_url": "/quiz/attempts/9d4e9f01-..."
}
```

### Endpoint B: Admin Analytics (`GET /internal/admin/analytics`)
**Success Response (`200 OK` — consumed by `resources/js/academy/charts.js`):**
```json
{
  "kpis": {
    "total_students": 48,
    "total_attempts": 132,
    "overall_pass_rate": 74.2,
    "certificates_issued": 39
  },
  "answers_breakdown": {
    "correct": 490,
    "wrong": 170
  },
  "attempts_by_course": [
    { "course": "Wireshark Basics", "attempts": 54, "pass_rate": 81.5 },
    { "course": "Nmap Reconnaissance", "attempts": 42, "pass_rate": 66.7 }
  ],
  "hardest_questions": [
    { "question": "Which Nmap flag runs a TCP SYN stealth scan?", "wrong_rate": 58.3 }
  ]
}
```

---

## Pragmatic SOLID Code Pattern (Copy This Structure)

### 1. Validation Class (`app/Http/Requests/SubmitQuizRequest.php`)
```php
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubmitQuizRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'answers' => ['required', 'array', 'min:1'],
            'answers.*.question_id' => ['required', 'uuid', 'exists:questions,id'],
            'answers.*.option_id' => ['required', 'uuid', 'exists:question_options,id'],
        ];
    }
}
```

### 2. Service Class (`app/Services/QuizScoringService.php`)
All database writes happen inside `DB::transaction()` so a server crash halfway through never leaves a broken half-saved attempt:
```php
<?php

namespace App\Services;

use App\Models\Certificate;
use App\Models\QuestionOption;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class QuizScoringService
{
    public function grade(User $user, Quiz $quiz, array$submittedAnswers): QuizAttempt
    {
        return DB::transaction(function () use ($user,$quiz, $submittedAnswers) {$totalQuestions = $quiz->questions()->count();$correctCount = 0;
            $rowsToInsert = [];

            foreach ($submittedAnswers as$answer) {
                $option = QuestionOption::where('id',$answer['option_id'])
                    ->where('question_id', $answer['question_id'])
                    ->firstOrFail();

                if ($option->is_correct) {$correctCount++;
                }

                $rowsToInsert[] = [
                    'question_id' => $answer['question_id'],
                    'selected_option_id' => $option->id,
                    'is_correct' => $option->is_correct,
                ];
            }

            $wrongCount = max(0, $totalQuestions -$correctCount);
            $scorePercentage =$totalQuestions > 0
                ? (int) round(($correctCount / $totalQuestions) * 100)
                : 0;
            $passed = $scorePercentage >=$quiz->pass_percentage;

            $attempt = QuizAttempt::create([
                'user_id' => $user->id,
                'quiz_id' => $quiz->id,
                'score_percentage' => $scorePercentage,
                'correct_count' => $correctCount,
                'wrong_count' => $wrongCount,
                'passed' => $passed,
                'completed_at' => now(),
            ]);

            foreach ($rowsToInsert as$row) {
                $attempt->answers()->create($row);
            }

            if ($passed) {
                Certificate::firstOrCreate(
                    ['user_id' => $user->id, 'course_id' =>$quiz->course_id],
                    [
                        'quiz_attempt_id' => $attempt->id,
                        'verification_code' => 'CYB-' . now()->year . '-' . strtoupper(Str::random(6)),
                        'issued_at' => now(),
                    ]
                );
            }

            return $attempt->load('certificate');
        });
    }
}
```

### 3. Thin Controller (`app/Http/Controllers/Quiz/QuizController.php`)
Notice how clean and readable the controller stays—zero math, zero validation clutter:
```php
<?php

namespace App\Http\Controllers\Quiz;

use App\Http\Controllers\Controller;
use App\Http\Requests\SubmitQuizRequest;
use App\Models\Quiz;
use App\Services\QuizScoringService;
use Illuminate\Http\JsonResponse;

class QuizController extends Controller
{
    public function submit(
        SubmitQuizRequest $request,
        Quiz $quiz,
        QuizScoringService $scoringService
    ): JsonResponse {
        $attempt = $scoringService->grade($request->user(),
            $quiz,$request->validated('answers')
        );

        return response()->json([
            'attempt_id' => $attempt->id,
            'score_percentage' => $attempt->score_percentage,
            'correct_count' => $attempt->correct_count,
            'wrong_count' => $attempt->wrong_count,
            'passed' => $attempt->passed,
            'certificate_code' => $attempt->certificate?->verification_code,
            'redirect_url' => route('quiz.result', $attempt),
        ]);
    }
}
```

---
**Related Docs:** [03 — Database & Migrations](./03_DATABASE_AND_MIGRATIONS.md) · [04 — Auth & Security](./04_AUTH_AND_SECURITY.md) · [06 — Frontend & 3D Hero](./06_FRONTEND_AND_3D_HERO.md) · [08 — Testing & Clean Code](./08_TESTS_AND_CLEAN_CODE.md)