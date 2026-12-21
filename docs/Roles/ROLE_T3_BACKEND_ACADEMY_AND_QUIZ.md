# Role Guide — Teammate 3 (Backend A: Academy Read, Quiz Scoring & Certificates)

> **Navigation:** [Playbook Index](../README.md) | [03 — Database](../03_DATABASE_AND_MIGRATIONS.md) | [04 — Auth & Security](../04_AUTH_AND_SECURITY.md) | [05 — Backend & API](../05_BACKEND_AND_API.md)

## Your Mission in One Sentence
You build the entire student learning backend: serving published Academy courses/lessons, grading submitted quizzes inside a safe database transaction, issuing verifiable certificates, and writing the Vanilla JS quiz submission script.

---

## 1. Where You Write Your Code (Exact Files)

* `app/Http/Controllers/Academy/CourseController.php` (`index`, `show`)
* `app/Http/Controllers/Academy/LessonController.php` (`show`)
* `app/Http/Controllers/Quiz/QuizController.php` (`show`, `submit`, `result`)
* `app/Http/Controllers/Quiz/CertificateController.php` (`index`, `show`, `verify`)
* `app/Http/Requests/SubmitQuizRequest.php` — Validates submitted `answers` array + UUIDs.
* `app/Services/QuizScoringService.php` — All grading math, `attempt_answers` logging, and certificate creation.
* `resources/js/academy/quiz.js` — Sends `POST /internal/quizzes/{quiz}/submit` via `fetch()`, disables submit button, and redirects to the result page.
* `routes/web.php` — Only add your public/student Academy, Quiz, and Certificate routes.
* `tests/Feature/AcademyCatalogTest.php` & `tests/Feature/QuizSubmissionTest.php`

> **DO NOT TOUCH:** `resources/views/` (coordinate variable names with Teammates 1 & 2 instead), `app/Http/Controllers/Admin/`, or `database/migrations/`.

---

## 2. What Each Class Must Do

1. **`CourseController` & `LessonController`:**
   * Fetch **only** courses where `is_published = true` (if someone visits an unpublished course URL, return `404` via `abort_unless($course->is_published, 404)`).
   * Eager-load relationships (`->with('lessons', 'hat')`) to avoid slow N+1 queries.
   * Pass the exact variable names listed in Teammate 1's guide (`$hats`, `$courses`, `$course`, `$lesson`).
2. **`QuizScoringService`:**
   * Follow the exact scoring blueprint in [05 — Backend & API](../05_BACKEND_AND_API.md).
   * Wrap all inserts (`quiz_attempts`, `attempt_answers`, `certificates`) inside `DB::transaction(...)` so partial saves can never happen.
   * Calculate score server-side—never trust a score sent from the browser.
   * If `score_percentage >= $quiz->pass_percentage`, create (or reuse via `firstOrCreate`) a `Certificate` with a unique `CYB-2026-XXXXXX` code. 3. **`QuizController` & `CertificateController`:** * Keep every method under ~20 lines. * Always enforce `Gate::authorize('view', $attempt)` and `Gate::authorize('view', $certificate)` so Student A gets `403` when trying to open Student B's UUID. * `CertificateController@verify($code)` is public: look up `verification_code` and pass validity status + certificate details to `quiz.verify`.
4. **`resources/js/academy/quiz.js`:**
   * Intercept `submit` on `#quiz-form`, disable `#quiz-submit-btn`, read `<meta name="csrf-token">`, send JSON `answers` to `data-submit-url`, and redirect to `response.redirect_url`. Re-enable the button if an error occurs.

---

## 3. How to Write It (Clean Pattern Reminders)

* **Thin controller check:** If your controller contains `foreach` math or `$request->validate(...)`, move validation to `SubmitQuizRequest` and math to `QuizScoringService`.
* **Security check:** Verify every `option_id` actually belongs to the submitted `question_id` before marking it right, so a student cannot cheat by sending a correct option UUID from a different question.

---

## 4. Required Tests Before Opening Your PR
Run `./vendor/bin/pint`, `php artisan test`, and `npm run build` (see [08 — Testing & Clean Code](../08_TESTS_AND_CLEAN_CODE.md)):
- [ ] Unpublished courses return `404` on `/academy/courses/{slug}`.
- [ ] Guests attempting to open or submit a quiz are redirected to `/login`.
- [ ] Submitting valid passing answers creates a `QuizAttempt`, `AttemptAnswer` rows, and a `Certificate`.
- [ ] Student A receives `403 Forbidden` when opening Student B's quiz result or private certificate.
- [ ] `/certificates/verify/{code}` returns `200` for valid codes.