# 04 — Authentication, Authorization (RBAC) & Security Rules

> **Navigation:** [← 03 — Database & Migrations](./03_DATABASE_AND_MIGRATIONS.md) | [Index](./README.md) | [05 — Backend & API →](./05_BACKEND_AND_API.md)

## What This File Is For
Because this is a **cybersecurity project**, our professors will test whether our own site follows basic security engineering. This guide explains who is allowed to access what, where authorization code lives, and the 6 security rules every Pull Request must pass.

## Watch Before Writing Auth or Form Code
* **Roles & Permissions Concepts:** [Laravel Roles and Permissions: All CORE Things You Need To Know (Laravel Daily)](https://www.youtube.com/watch?v=kZOgH3-0Bko)
* **Model Policies in Action:** [Laravel Policy Tutorial | Full Guide to Model-Based Authorization](https://www.youtube.com/watch?v=3KTM8D7Du50)
* **Core Web Attacks to Prevent:** [OWASP Top 10 Explained: XSS, CSRF & SQL Injection + How to Stop Them](https://www.youtube.com/watch?v=sE7PFSl3K-M)

---

## Authentication vs. Authorization (Know the Difference)
* **Authentication ("Who are you?"):** Logging in with email + password using Laravel's built-in session auth (`auth` middleware).
* **Authorization ("What are you allowed to do?"):** Checking whether a logged-in user is a `student` or an `admin`, and whether they own a specific resource (`EnsureUserIsAdmin` middleware + Laravel Policies).

---

## Role-Based Access Control (RBAC) Matrix

| Route Group | Guest (Not Logged In) | Student (`role = student`) | Admin (`role = admin`) |
| :--- | :---: | :---: | :---: |
| `/` (3D Hat Landing Page) | Allow | Allow | Allow |
| `/academy`, `/academy/courses/{slug}` | Allow | Allow | Allow |
| `/certificates/verify/{code}` (Public Check) | Allow | Allow | Allow |
| `/quiz/{quiz}` & Submit Quiz | Redirect to Login | Allow | Allow |
| `/my-certificates` & Download Own PDF | Redirect to Login | Own Records Only | All |
| `/admin/dashboard` (Analytics & Charts) | Redirect to Login | **403 Forbidden** | Allow |
| `/admin/manage/*` (CRUD Courses/Lessons/Quizzes) | Redirect to Login | **403 Forbidden** | Allow |

---

## Strict Directory Rules for Security Code
* **`app/Http/Middleware/EnsureUserIsAdmin.php`** — Blocks non-admins from hitting any `/admin/*` route.
* **`bootstrap/app.php`** — Registers our `'admin'` middleware alias (Laravel 11+ / 13 does **not** use `app/Http/Kernel.php`).
* **`app/Policies/`** — Fine-grained ownership and CRUD checks (`CoursePolicy.php`, `QuizAttemptPolicy.php`, `CertificatePolicy.php`).
* **`app/Http/Requests/`** — Input validation rules (never trust raw browser input inside Controllers).

---

## Implementation Blueprint

### 1. Admin Middleware (`app/Http/Middleware/EnsureUserIsAdmin.php`)
```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || $request->user()->role !== 'admin') {
            abort(403, 'Administrator access required.');
        }

        return $next($request);
    }
}
```
Register the alias inside `bootstrap/app.php`:
```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
        'admin' => \App\Http\Middleware\EnsureUserIsAdmin::class,
    ]);
})
```
Apply it to the entire admin route group in `routes/web.php`:
```php
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // All Admin Dashboard & CRUD routes live inside this block
});
```

### 2. Ownership Policy (`app/Policies/QuizAttemptPolicy.php`)
Prevents Student A from viewing Student B's quiz results by changing the UUID in the URL:
```php
<?php

namespace App\Policies;

use App\Models\QuizAttempt;
use App\Models\User;

class QuizAttemptPolicy
{
    public function view(User $user, QuizAttempt $attempt): bool
    {
        return $user->id === $attempt->user_id || $user->role === 'admin';
    }
}
```
Call it as the **first line** of your controller method:
```php
Gate::authorize('view', $attempt);
```

---

## The 6 Non-Negotiable Security Rules (Checked on Every PR)

1. **Zero SQL Injection**
   * **DO:** Use Eloquent (`Course::where('slug', $slug)->firstOrFail()`) or parameterized Query Builder calls.
   * **NEVER:** Concatenate PHP variables into raw SQL like `DB::select("SELECT * FROM users WHERE email = '$email'")`.
2. **Zero XSS (Cross-Site Scripting)**
   * **DO:** Always output variables in Blade using double curly braces `{{ $lesson->title }}` (automatically escapes `<script>` tags). * **NEVER:** Use `{!! $variable !!}` on user-submitted data. When rendering Markdown lessons from admins, pass the output through a strict HTML sanitizer (`allow_unsafe_links => false`, `html_input => 'strip'`).
3. **CSRF Protection on Every State Change**
   * **DO:** Put `@csrf` inside every HTML `<form method="POST">` (and `@method('PUT')` or `@method('DELETE')` for updates/deletes).
   * **DO (Vanilla JS):** When sending `fetch()` POST requests from `resources/js/academy/quiz.js`, always attach the `X-CSRF-TOKEN` header read from `<meta name="csrf-token">`.
4. **No Mass Assignment Vulnerabilities**
   * **DO:** Define `$fillable` explicitly on every Model and save validated input only: `Course::create($request->validated())`. * **NEVER:** Run `User::create($request->all())`—an attacker could inject `role=admin` into the registration form!
5. **No IDOR (Broken Object Level Authorization)**
   * Always verify `$user->id ===$record->user_id` via a Laravel Policy before showing private quiz attempts or certificates, in addition to using UUID primary keys (see [03 — Database & Migrations](./03_DATABASE_AND_MIGRATIONS.md)).
6. **Protect Credentials & Secrets**
   * **NEVER** commit `.env`, database passwords, or SSH keys to GitHub (confirm `.env` stays inside `.gitignore`).
   * Keep passwords hashed with Laravel's default bcrypt/argon2 (`'password' => 'hashed'` cast on `User`) and apply login rate limiting (`throttle:5,1`) to stop brute-force attempts.

---
**Related Docs:** [03 — Database & Migrations](./03_DATABASE_AND_MIGRATIONS.md) · [05 — Backend & API](./05_BACKEND_AND_API.md) · [08 — Testing & Clean Code](./08_TESTS_AND_CLEAN_CODE.md)