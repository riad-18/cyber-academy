# 08 — Automated Testing & Clean Code Standards

> **Navigation:** [← 07 — DevOps & CI/CD](./07_DEVOPS_DOCKER_CICD.md) | [Index](./README.md)

## What This File Is For
Writing code that "kind of works today" is easy. Writing code that 5 teammates can read, fix, and extend 3 weeks from now without breaking the site is real software engineering. Every teammate **must** follow these clean-code rules and run the 4 local checks below before pushing any branch.

## Watch Before Writing Your First Test or PR
* **Laravel Testing (Zero to Confident):** [Laravel Testing Crash Course: From Zero to Pest v4 (The Codeholic)](https://www.youtube.com/watch?v=qfN-rJ-K5WI) *(Watch the first 35 minutes)*
* **Quick PHPUnit Overview:** [How To Create A Laravel Unit Test (PHPUnit) (Develop & Design)](https://www.youtube.com/watch?v=aTS7nA_0YOg)
* **Auto-Formatting PHP in 2 Minutes:** [Pint - Code formatting. Zero config (Laravel)](https://www.youtube.com/watch?v=YMQEmBKwfhA) & [New Laravel Pint: Code Styling Made Easier (Laravel Daily)](https://www.youtube.com/watch?v=5khyIHIYIK4)
* **Clean Naming & Functions:** [Naming Things in Code (Bran van der Meer)](https://www.youtube.com/watch?v=K9ohUuZhWnY) & [How to name functions - Uncle Bob (Dev Tools Made Simple)](https://www.youtube.com/watch?v=yLtZopHDwLU)

---

## Strict Directory Map for Tests & Quality Config

| Directory / File | What Belongs Here | Example |
| :--- | :--- | :--- |
| `tests/Unit/` | Fast, isolated PHP logic tests (no HTTP routes) | `tests/Unit/QuizScoringServiceTest.php` |
| `tests/Feature/` | End-to-end HTTP request, Auth/403, Validation, & DB tests | `tests/Feature/AdminAccessTest.php` |
| `pint.json` | Team PHP formatting preset (Tech Lead managed) | Enforces standard Laravel PSR-12 style |

---

## The Mandatory 4-Command Pre-PR Ritual

Run these **4 commands in order** every single time before running `git push`. If any command fails, fix it locally—do not push broken code to GitHub:

```bash
# 1. Auto-format your PHP files (fixes spacing, indentation, and imports)
./vendor/bin/pint

# 2. Run the full automated test suite (must show 100% PASS)
php artisan test

# 3. Prove Vite, Tailwind, and JS bundle with zero syntax errors
npm run build

# 4. Inspect EVERY file you modified (make sure you stayed inside your assigned folders!)
git status
```

---

## Minimum Required Tests by Role

Every feature PR must include at least **one passing test** covering both the **happy path** (normal use) and the **blocked/invalid path** (wrong role or bad input):

| Teammate / Owner | Test File to Write | Minimum Assertions Required |
| :--- | :--- | :--- |
| **Tech Lead** | `tests/Feature/AuthAndLandingTest.php` | `/` returns `200`; login works; invalid password fails; rate limiter blocks brute force |
| **Teammates 1 & 2 (Academy)** | `tests/Feature/AcademyCatalogTest.php` | `/academy` returns `200`; published courses appear; unpublished draft courses return `404` |
| **Teammate 3 (Quiz & Certs)** | `tests/Feature/QuizSubmissionTest.php` | Guest is redirected to login; passing submission creates `QuizAttempt` + `Certificate`; Student A gets `403` viewing Student B's attempt; `/certificates/verify/{code}` returns `200` |
| **Teammate 4 (Admin Analytics)** | `tests/Feature/AdminAnalyticsTest.php` | Normal student gets `403` on `/internal/admin/analytics`; Admin gets `200` with keys `kpis`, `answers_breakdown`, `attempts_by_course`, `hardest_questions` |
| **Teammate 5 (Admin CRUD)** | `tests/Feature/AdminCourseCrudTest.php` | Normal student gets `403` on `POST /admin/manage/courses`; Admin creates, updates, and deletes a course; missing title returns validation error (`302` with session errors) |

---

## Copy-Paste Example Feature Test (`tests/Feature/AdminAccessTest.php`)

Use this exact **Arrange → Act → Assert** pattern in every test you write:

```php
<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_cannot_access_admin_dashboard(): void
    {
        // Arrange: create a normal student account
        $student = User::factory()->create(['role' => 'student']);

        // Act: attempt to visit the protected admin dashboard
        $response = $this->actingAs($student)->get('/admin/dashboard');

        // Assert: Laravel blocks the request with 403 Forbidden
        $response->assertForbidden();
    }

    public function test_admin_can_access_admin_analytics_json(): void
    {
        // Arrange: create an admin account
        $admin = User::factory()->create(['role' => 'admin']);

        // Act: request the internal analytics endpoint
        $response = $this->actingAs($admin)->getJson('/internal/admin/analytics');

        // Assert: response succeeds with our agreed JSON contract
        $response->assertOk()
            ->assertJsonStructure([
                'kpis' => ['total_students', 'total_attempts', 'overall_pass_rate', 'certificates_issued'],
                'answers_breakdown' => ['correct', 'wrong'],
                'attempts_by_course',
                'hardest_questions',
            ]);
    }
}
```

---

## Clean Code Rules (Understandable, Sustainable, Maintainable)

We follow **Pragmatic SOLID**—meaning clean structure without unnecessary boilerplate. Every PR is reviewed against these 6 rules:

### 1. Name Variables & Functions Like Plain English
If a teammate has to read 20 lines to guess what a variable holds, rename it.

| Bad (Rejected in PR) | Good (Approved) | Why |
| :--- | :--- | :--- |
| `$d`, `$arr`, `$x`, `$data2` | `$publishedCourses`, `$submittedAnswers` | Immediately reveals type and intent |
| `function check($u, $q)` | `function hasStudentPassedQuiz(User $student, Quiz $quiz): bool` | Verb phrase + explicit PHP type hints |
| `$flag = true;` | `$isPublished = true;` | Booleans always start with `is`, `has`, or `can` |

### 2. Keep Functions Short & Single-Purpose
* Aim for **under 25 lines per method**.
* Every function should do **one job**. If you have to describe a method using the word *"and"* (e.g., *"validates the quiz AND calculates the score AND generates a PDF"*), split it: validation goes in a `FormRequest`, grading goes in `QuizScoringService`, and the Controller simply coordinates them (see [05 — Backend & API](./05_BACKEND_AND_API.md)).

### 3. Use Guard Clauses (Avoid Deeply Nested `if` Pyramids)
Return early when something is invalid instead of indenting 4 levels deep:

```php
// BAD: Hard to read arrow-shaped nesting
public function publishCourse(User $user, Course$course): bool
{
    if ($user->role === 'admin') {
        if ($course->lessons()->count() > 0) {
            if (! $course->is_published) {
                return $course->update(['is_published' => true]);
            }
        }
    }
    return false;
}

// GOOD: Flat, scannable guard clauses
public function publishCourse(User $user, Course$course): bool
{
    if ($user->role !== 'admin') {
        return false;
    }

    if ($course->lessons()->count() === 0 \vert{}\vert{}$course->is_published) {
        return false;
    }

    return $course->update(['is_published' => true]);
}
```

### 4. Zero Magic Numbers or Hardcoded Theme Colors
* **PHP:** Never hardcode `if ($score >= 70)`—read `$quiz->pass_percentage` from the database or define a named constant (`private const DEFAULT_PASS_PERCENTAGE = 70;`).
* **Blade / Tailwind:** Never hardcode hex values like `bg-[#e11d48]`—always use our semantic theme classes (`bg-surface`, `bg-panel`, `text-ink`, `bg-accent`) defined in [06 — Frontend & 3D Hero](./06_FRONTEND_AND_3D_HERO.md).

### 5. Zero Leftover Debug Code or Dead Comments
* Delete all `dd()`, `dump()`, `var_dump()`, and `console.log()` calls before committing.
* Delete commented-out blocks of old code—Git already remembers our history.
* Comment **why** a non-obvious decision exists (e.g., `// Lock button for 850ms so double-clicks cannot reset the GSAP spin`), never **what** obvious syntax does (`// loop through courses`).

### 6. Respect the Architecture & Security Boundaries
* Zero HTML in Migrations or Controllers; zero SQL in Blade views (see [02 — Architecture & Roles](./02_ARCHITECTURE_AND_ROLES.md)).
* Every form has `@csrf`, every Blade variable uses `{{ }}`, and every private resource checks a Policy (see [04 — Auth & Security](./04_AUTH_AND_SECURITY.md)).

---

## Pull Request Self-Review Checklist (Paste Into Every GitHub PR)

Copy this checklist into your GitHub Pull Request description and tick every box before requesting a review from the Tech Lead:

```markdown
### PR Pre-Flight Checklist
- [ ] I wrote this code myself and can explain every line in review.
- [ ] Every file I added/edited is in its correct folder (checked via `git status`).
- [ ] `./vendor/bin/pint` passed with zero formatting issues.
- [ ] `php artisan test` passed 100%, including new test(s) for my feature.
- [ ] `npm run build` compiled cleanly with zero errors.
- [ ] No `dd()`, `console.log()`, hardcoded colors, or `.env` secrets are included.
- [ ] All forms include `@csrf`, validation uses a `FormRequest`, and protected routes check Auth/Policies.
```

---
**Related Docs:** [01 — Git & Workflow](./01_GIT_AND_WORKFLOW.md) · [02 — Architecture & Roles](./02_ARCHITECTURE_AND_ROLES.md) · [04 — Auth & Security](./04_AUTH_AND_SECURITY.md) · [07 — DevOps & CI/CD](./07_DEVOPS_DOCKER_CICD.md)