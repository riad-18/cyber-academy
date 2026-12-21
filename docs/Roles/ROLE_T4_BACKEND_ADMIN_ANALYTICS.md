# Role Guide — Teammate 4 (Backend B: Admin Analytics & Charts)

> **Navigation:** [Playbook Index](../README.md) | [03 — Database](../03_DATABASE_AND_MIGRATIONS.md) | [04 — Auth & Security](../04_AUTH_AND_SECURITY.md) | [05 — Backend & API](../05_BACKEND_AND_API.md)

## Your Mission in One Sentence
You power the Admin Analytics Dashboard: querying MySQL for real platform metrics (users, pass rates, correct vs. wrong answer counts, hardest questions), returning them cleanly as JSON, and rendering live **Chart.js** graphs on Teammate 2's dashboard page.

---

## 1. Where You Write Your Code (Exact Files)

* `app/Services/AnalyticsService.php` — All aggregation queries (KPIs, answer ratio, per-course pass rate, hardest questions).
* `app/Http/Controllers/Admin/DashboardController.php` (`index` returns the view; `stats` returns JSON).
* `resources/js/academy/charts.js` — Fetches `GET /internal/admin/analytics`, replaces skeleton placeholders with real numbers, and initializes Chart.js graphs.
* `routes/web.php` — Register your two routes strictly inside the `['auth', 'admin']` middleware group.
* `tests/Feature/AdminAnalyticsTest.php`

> **DO NOT TOUCH:** `resources/views/` (use Teammate 2's agreed element IDs), `database/migrations/`, or Teammate 5's CRUD controllers.

---

## 2. What You Need to Build

1. **`AnalyticsService` Methods (4 Small, Single-Purpose Methods):**
   * `getKpis()`: Total users where `role = 'student'`, total `quiz_attempts`, overall pass rate percentage (safely return `0` when total attempts is `0`—never divide by zero!), and total `certificates`.
   * `getAnswersBreakdown()`: Count of `attempt_answers` where `is_correct = true` vs. `false`.
   * `getAttemptsByCourse()`: Group attempts by course title with total attempts and pass rate per course.
   * `getHardestQuestions(int $limit = 5)`: Top 5 questions ordered by highest percentage of `is_correct = false` answers.
2. **`DashboardController`:**
   * `index()`: Simply returns `view('admin.dashboard.index')`.
   * `stats(AnalyticsService $analytics)`: Returns `response()->json(...)` matching the exact schema in [05 — Backend & API](../05_BACKEND_AND_API.md) (`kpis`, `answers_breakdown`, `attempts_by_course`, `hardest_questions`).
3. **`resources/js/academy/charts.js`:**
   * Only run when the dashboard container exists on the page (so it doesn't throw errors on other pages).
   * Fetch `/internal/admin/analytics`, inject KPI numbers into Teammate 2's IDs (`#kpi-students`, `#kpi-attempts`, `#kpi-pass-rate`, `#kpi-certificates`), remove `animate-pulse` skeleton classes, and draw:
     * A **Doughnut chart** on `#chart-answers-ratio` (Correct vs. Wrong answers).
     * A **Bar chart** on `#chart-course-attempts` (Attempts & Pass Rate per course).

---

## 3. How to Write It (Clean Query & Safety Tips)

* **Let MySQL count, not PHP:** Do **not** load 10,000 rows with `AttemptAnswer::all()` and count them in a PHP loop. Use SQL aggregates via Eloquent:
  ```php
  $correct = AttemptAnswer::where('is_correct', true)->count();
  ```
* **Handle empty databases gracefully:** On a fresh install with 0 attempts, your endpoint must still return `200 OK` with `0` values and empty arrays—never a division-by-zero crash.
* **No raw interpolated SQL:** Use Eloquent or parameterized Query Builder bindings (`selectRaw` with no user variables concatenated).

---

## 4. Required Tests Before Opening Your PR
Run `./vendor/bin/pint`, `php artisan test`, and `npm run build` (see [08 — Testing & Clean Code](../08_TESTS_AND_CLEAN_CODE.md)):
- [ ] Guests visiting `/admin/dashboard` or `/internal/admin/analytics` are redirected/blocked.
- [ ] Logged-in `student` users receive `403 Forbidden` on both routes.
- [ ] Logged-in `admin` users receive `200 OK` with the exact JSON keys (`kpis`, `answers_breakdown`, `attempts_by_course`, `hardest_questions`), including when 0 attempts exist.