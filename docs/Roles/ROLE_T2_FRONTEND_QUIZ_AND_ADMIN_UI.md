# Role Guide — Teammate 2 (Frontend B: Quiz, Certificates & Admin UI)

> **Navigation:** [Playbook Index](../README.md) | [01 — Git](../01_GIT_AND_WORKFLOW.md) | [04 — Auth & Security](../04_AUTH_AND_SECURITY.md) | [06 — Frontend](../06_FRONTEND_AND_3D_HERO.md)

## Your Mission in One Sentence
You build the HTML + Tailwind interfaces for the **Student Quiz & Certificate pages** and the **Admin Dashboard & CRUD pages**. You focus strictly on clean layouts, forms, tables, and visual polish—Teammates 3, 4, and 5 handle the PHP logic and JavaScript data wiring behind your pages.

---

## 1. Where You Write Your Code (Exact Files)

Create and edit **ONLY** these files:
* **Student Quiz & Certificate Views (`resources/views/quiz/`):**
  * `take.blade.php` — Multiple-choice quiz screen (questions, radio options, Submit button).
  * `result.blade.php` — Score badge (Pass/Fail), correct vs. wrong summary, per-question explanations, link to certificate.
  * `certificate.blade.php` — Clean, printable certificate design showing student name, course title, date, and verification code.
  * `verify.blade.php` — Public page showing whether a certificate code (`CYB-2026-XXXX`) is valid.
* **Admin Layout & Dashboard (`resources/views/layouts/` & `resources/views/admin/dashboard/`):**
  * `resources/views/layouts/admin.blade.php` — Admin shell with a left sidebar linking to Dashboard, Courses, Lessons, and Quizzes.
  * `resources/views/admin/dashboard/index.blade.php` — 4 KPI summary cards + chart containers with Tailwind loading skeletons.
* **Admin CRUD Views (`resources/views/admin/manage/`):**
  * `courses/index.blade.php`, `courses/create.blade.php`, `courses/edit.blade.php`
  * `lessons/index.blade.php`, `lessons/create.blade.php`, `lessons/edit.blade.php`
  * `quizzes/index.blade.php`, `quizzes/create.blade.php`, `quizzes/edit.blade.php`

> **DO NOT TOUCH:** `database/`, `app/`, `resources/js/landing/`, or `resources/views/academy/`.

---

## 2. What You Need to Build

1. **Quiz UI (`quiz/take.blade.php` & `result.blade.php`):** Clear numbered question cards with large clickable radio labels. Give the Submit button a disabled/loading state look so students cannot double-click.
2. **Printable Certificate (`quiz/certificate.blade.php`):** Framed, clean layout that looks sharp when a student clicks `Print / Save as PDF` (use Tailwind's `print:hidden` class to hide the navbar and print button on paper).
3. **Admin Dashboard Shell (`admin/dashboard/index.blade.php`):**
   * 4 KPI cards (Total Students, Total Attempts, Pass Rate, Certificates Issued) starting with `animate-pulse` Tailwind skeleton bars until Teammate 4's script loads real numbers.
   * Empty `<canvas>` elements wrapped in fixed-height cards for Chart.js.
4. **Admin CRUD Tables & Forms (`admin/manage/`):**
   * `index.blade.php`: Clean table with "New" button, Edit link, Delete button, and a green success banner when `session('success')` exists.
   * `create.blade.php` & `edit.blade.php`: Clear labeled inputs with inline red validation error messages under each field.

---

## 3. How to Write It (Forms, Security & Polish Hints)

* **Wait for Teammate 1's theme classes** (`bg-surface`, `bg-panel`, `text-ink`, `bg-accent`) and extend `layouts.app` (for quiz pages) or `layouts.admin` (for admin pages).
* **Every `<form method="POST">` MUST include `@csrf`** (or Laravel blocks it with error 419):
  ```blade
  <form method="POST" action="{{ route('admin.courses.update', $course) }}">
      @csrf
      @method('PUT')   <!-- Use @method('DELETE') on delete forms -->
      ...
  </form>
  ```
* **Always display validation errors & keep old typed values** so admins don't lose work on a typo:
  ```blade
  <input type="text" name="title" value="{{ old('title', $course->title ?? '') }}">
  @error('title')
      <p class="text-red-500 text-sm">{{ $message }}</p>
  @enderror
  ```
* **Display flash alerts** at the top of `layouts/admin.blade.php`:
  ```blade
  @if(session('success'))
      <div class="p-3 rounded bg-emerald-600 text-white">{{ session('success') }}</div>
  @endif
  ```

---

## 4. Exact IDs & Field Names Required by Backend Teammates

Agree on these exact names so Teammates 3, 4, and 5 can plug right into your HTML:
* **For Teammate 3 (`quiz/take.blade.php`):** Put `id="quiz-form"` and `data-submit-url="{{ route('internal.quizzes.submit', $quiz) }}"` on the `<form>`, and give the submit button `id="quiz-submit-btn"`.
* **For Teammate 4 (`admin/dashboard/index.blade.php`):** Use exact IDs: `kpi-students`, `kpi-attempts`, `kpi-pass-rate`, `kpi-certificates`, and canvas IDs `chart-answers-ratio` and `chart-course-attempts`.
* **For Teammate 5 (`admin/manage/`):** Input `name="..."` attributes must match the database columns in [03 — Database](../03_DATABASE_AND_MIGRATIONS.md) (e.g., `title`, `slug`, `summary`, `difficulty`, `hat_id`, `is_published`, `content_markdown`, `tool_name`, `tool_command_example`).

---

## 5. Before Opening Your Pull Request
- [ ] Every POST/PUT/DELETE form contains `@csrf` (and `@method(...)` where required).
- [ ] All Blade output uses `{{ }}` (never `{!! !!}`).
- [ ] `npm run build` passes cleanly and `git status` only shows your assigned view files.