# Quiz Runner & Certificates (Owner: Teammate 3)
* **Files to create here:** `take.blade.php` (quiz UI), `result.blade.php` (score + explanations), `certificate.blade.php` (printable cert), `verify.blade.php` (public code check).
* **Matching backend/JS:** `resources/js/academy/quiz.js`, `app/Http/Controllers/Quiz/`, and `app/Services/QuizScoringService.php`.
* **Rules:** Disable the submit button on click to prevent duplicate attempts. Send `X-CSRF-TOKEN` on `fetch()` POST. Always enforce `Gate::authorize('view', $attempt)`.
* **Reference:** `docs/04_AUTH_AND_SECURITY.md` & `docs/05_BACKEND_AND_API.md`